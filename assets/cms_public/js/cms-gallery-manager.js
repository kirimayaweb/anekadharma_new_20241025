(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var modalElement = document.getElementById('cmsGalleryManager');
        if (!modalElement || !window.bootstrap) {
            return;
        }

        var modal = window.bootstrap.Modal.getOrCreateInstance(modalElement);
        var grid = document.getElementById('cmsGalleryManagerGrid');
        var message = document.getElementById('cmsGalleryManagerMessage');
        var addButton = document.getElementById('cmsGalleryManagerAdd');
        var fileInput = document.getElementById('cmsGalleryManagerFiles');
        var csrfInput = modalElement.querySelector('[name="cms_csrf_token"]');
        var progressElement = document.getElementById('cmsGalleryManagerProgress');
        var progressBar = document.getElementById('cmsGalleryManagerProgressBar');
        var progressLabel = document.getElementById('cmsGalleryManagerProgressLabel');
        var progressPercent = document.getElementById('cmsGalleryManagerProgressPercent');
        var changed = false;
        var busy = false;
        var editAfterClose = null;

        function setMessage(text, isError) {
            message.textContent = text;
            message.className = 'alert ' + (isError ? 'alert-danger' : 'alert-success');
        }

        function hideMessage() {
            message.textContent = '';
            message.className = 'alert d-none';
        }

        function clearElement(element) {
            while (element.firstChild) {
                element.removeChild(element.firstChild);
            }
        }

        function requestJson(method, url, formData, onProgress) {
            return new Promise(function (resolve, reject) {
                var request = new XMLHttpRequest();
                request.open(method, url, true);
                request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                request.onreadystatechange = function () {
                    if (request.readyState !== 4) {
                        return;
                    }
                    var payload;
                    try {
                        payload = JSON.parse(request.responseText);
                    } catch (error) {
                        reject(new Error('Respons server tidak dapat dibaca.'));
                        return;
                    }
                    if (request.status < 200 || request.status >= 300 || !payload.success) {
                        reject(new Error(payload.message || 'Permintaan gagal.'));
                        return;
                    }
                    resolve(payload);
                };
                request.onerror = function () {
                    reject(new Error('Koneksi ke server gagal.'));
                };
                if (onProgress && request.upload) {
                    request.upload.onprogress = onProgress;
                }
                request.send(formData || null);
            });
        }

        function makeAction(label, className, itemId) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-sm ' + className;
            button.textContent = label;
            button.setAttribute('data-gallery-item-id', String(itemId));
            return button;
        }

        function renderItems(items) {
            clearElement(grid);
            if (!items.length) {
                var empty = document.createElement('div');
                empty.className = 'alert alert-light border text-center mb-0';
                empty.textContent = 'Belum ada item galeri. Gunakan “Tambah gambar” untuk mengunggah foto.';
                grid.appendChild(empty);
                return;
            }

            items.forEach(function (item) {
                var card = document.createElement('article');
                card.className = 'card cms-gallery-manager-card';

                var image = document.createElement('img');
                image.className = 'card-img-top';
                image.src = item.image_url;
                image.alt = item.title || 'Foto galeri';
                image.loading = 'lazy';
                card.appendChild(image);

                var body = document.createElement('div');
                body.className = 'card-body';

                var title = document.createElement('h6');
                title.className = 'card-title text-break';
                title.textContent = item.title || 'Tanpa judul';
                body.appendChild(title);

                var type = document.createElement('div');
                type.className = 'small text-muted mb-3';
                type.textContent = 'Jenis: ' + (item.media_type || 'image');
                body.appendChild(type);

                var actions = document.createElement('div');
                actions.className = 'd-flex flex-wrap gap-2';
                actions.appendChild(makeAction('Ubah detail', 'btn-outline-primary cms-gallery-manager-edit', item.id));
                actions.appendChild(makeAction('Hapus', 'btn-outline-danger cms-gallery-manager-delete', item.id));
                body.appendChild(actions);
                card.appendChild(body);
                grid.appendChild(card);
            });
        }

        function loadItems() {
            grid.textContent = 'Memuat galeri...';
            return requestJson('GET', modalElement.getAttribute('data-items-url'))
                .then(function (payload) {
                    renderItems(payload.items || []);
                })
                .catch(function (error) {
                    grid.textContent = '';
                    setMessage(error.message, true);
                });
        }

        function setProgress(percent, label) {
            progressElement.classList.remove('d-none');
            progressLabel.textContent = label;
            progressPercent.textContent = percent + '%';
            progressBar.style.width = percent + '%';
            progressBar.setAttribute('aria-valuenow', String(percent));
        }

        function setBusy(value) {
            busy = value;
            addButton.disabled = value;
            modalElement.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (button) {
                button.disabled = value;
            });
        }

        function uploadFiles(files) {
            var failed = [];
            var completed = 0;
            setBusy(true);
            hideMessage();

            function uploadNext(index) {
                if (index >= files.length) {
                    setBusy(false);
                    progressElement.classList.add('d-none');
                    fileInput.value = '';
                    loadItems().then(function () {
                        if (failed.length) {
                            setMessage(completed + ' gambar berhasil ditambahkan. ' + failed.join(' '), true);
                        } else {
                            setMessage(completed + ' gambar berhasil ditambahkan.');
                        }
                    });
                    return;
                }

                var file = files[index];
                var data = new FormData();
                data.append('cms_csrf_token', csrfInput.value);
                data.append('gallery_image', file);
                setProgress(Math.round((index / files.length) * 100), 'Mengunggah ' + (index + 1) + ' dari ' + files.length + ': ' + file.name);

                requestJson('POST', modalElement.getAttribute('data-upload-url'), data, function (event) {
                    if (event.lengthComputable) {
                        var percent = Math.round(((index + event.loaded / event.total) / files.length) * 100);
                        setProgress(percent, 'Mengunggah ' + (index + 1) + ' dari ' + files.length + ': ' + file.name);
                    }
                }).then(function () {
                    completed += 1;
                    changed = true;
                    uploadNext(index + 1);
                }).catch(function (error) {
                    failed.push(file.name + ': ' + error.message);
                    uploadNext(index + 1);
                });
            }

            uploadNext(0);
        }

        document.addEventListener('click', function (event) {
            var openButton = event.target.closest('.cms-gallery-manager-open');
            if (!openButton) {
                return;
            }
            event.preventDefault();
            modal.show();
        });

        addButton.addEventListener('click', function () {
            fileInput.click();
        });

        fileInput.addEventListener('change', function () {
            if (fileInput.files && fileInput.files.length) {
                uploadFiles(Array.prototype.slice.call(fileInput.files));
            }
        });

        grid.addEventListener('click', function (event) {
            var editButton = event.target.closest('.cms-gallery-manager-edit');
            if (editButton) {
                editAfterClose = editButton.getAttribute('data-gallery-item-id');
                modal.hide();
                return;
            }

            var deleteButton = event.target.closest('.cms-gallery-manager-delete');
            if (!deleteButton || busy) {
                return;
            }
            var itemId = deleteButton.getAttribute('data-gallery-item-id');
            if (!window.confirm('Hapus item galeri ini?')) {
                return;
            }

            var data = new FormData();
            data.append('cms_csrf_token', csrfInput.value);
            data.append('type', 'gallery');
            data.append('id', itemId);
            setBusy(true);
            hideMessage();
            requestJson('POST', modalElement.getAttribute('data-delete-url'), data)
                .then(function (payload) {
                    changed = true;
                    setMessage(payload.message || 'Item galeri berhasil dihapus.');
                    return loadItems();
                })
                .catch(function (error) {
                    setMessage(error.message, true);
                })
                .then(function () {
                    setBusy(false);
                });
        });

        modalElement.addEventListener('shown.bs.modal', function () {
            hideMessage();
            loadItems();
        });

        modalElement.addEventListener('hide.bs.modal', function (event) {
            if (busy) {
                event.preventDefault();
            }
        });

        modalElement.addEventListener('hidden.bs.modal', function () {
            if (editAfterClose !== null) {
                var itemId = editAfterClose;
                editAfterClose = null;
                var editorModal = document.getElementById('cmsInlineEditor');
                if (changed && editorModal) {
                    editorModal.addEventListener('hidden.bs.modal', function () {
                        window.location.reload();
                    }, { once: true });
                }
                var trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'cms-inline-edit';
                trigger.setAttribute('data-cms-editor-type', 'gallery');
                trigger.setAttribute('data-cms-editor-id', itemId);
                trigger.hidden = true;
                document.body.appendChild(trigger);
                trigger.click();
                trigger.parentNode.removeChild(trigger);
                return;
            }
            if (changed) {
                window.location.reload();
            }
        });
    });
})();
