(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var modalElement = document.getElementById('cmsProfileEditor');
        if (!modalElement || !window.bootstrap) {
            return;
        }

        var modal = window.bootstrap.Modal.getOrCreateInstance(modalElement);
        var editor = document.getElementById('cmsProfileEditorContent');
        var toolbar = modalElement.querySelector('.cms-profile-editor-toolbar');
        var documentsElement = document.getElementById('cmsProfileEditorDocuments');
        var documentInput = document.getElementById('cmsProfileEditorDocumentFiles');
        var imageInput = document.getElementById('cmsProfileEditorImageFile');
        var saveButton = document.getElementById('cmsProfileEditorSave');
        var uploadDocumentButton = document.getElementById('cmsProfileEditorUploadDocument');
        var uploadImageButton = document.getElementById('cmsProfileEditorUploadImage');
        var csrfInput = modalElement.querySelector('[name="cms_csrf_token"]');
        var progressElement = document.getElementById('cmsProfileEditorProgress');
        var progressBar = document.getElementById('cmsProfileEditorProgressBar');
        var progressLabel = document.getElementById('cmsProfileEditorProgressLabel');
        var progressPercent = document.getElementById('cmsProfileEditorProgressPercent');
        var documents = [];
        var changed = false;
        var busy = false;
        var descriptionDirty = false;
        var confirmingClose = false;
        var allowClose = false;

        function notify(options) {
            if (window.Swal && typeof window.Swal.fire === 'function') {
                return window.Swal.fire(options);
            }
            if (options.showCancelButton) {
                return Promise.resolve({ isConfirmed: window.confirm(options.text || options.title || 'Lanjutkan?') });
            }
            window.alert(options.text || options.title || 'Terjadi kesalahan.');
            return Promise.resolve({ isConfirmed: true });
        }

        function clearElement(element) {
            while (element.firstChild) {
                element.removeChild(element.firstChild);
            }
        }

        function requestJson(method, url, data, onProgress) {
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
                request.send(data || null);
            });
        }

        function setProgress(percent, label) {
            progressElement.classList.remove('d-none');
            progressLabel.textContent = label;
            progressPercent.textContent = percent + '%';
            progressBar.style.width = percent + '%';
            progressBar.setAttribute('aria-valuenow', String(percent));
        }

        function hideProgress() {
            progressElement.classList.add('d-none');
        }

        function setBusy(value) {
            busy = value;
            saveButton.disabled = value;
            uploadDocumentButton.disabled = value;
            uploadImageButton.disabled = value;
            modalElement.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (button) {
                button.disabled = value;
            });
        }

        function formatFileSize(size) {
            var bytes = Number(size) || 0;
            if (bytes < 1024 * 1024) {
                return Math.max(1, Math.round(bytes / 1024)) + ' KB';
            }
            return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
        }

        function renderDocuments() {
            clearElement(documentsElement);
            if (!documents.length) {
                var empty = document.createElement('p');
                empty.className = 'text-muted small mb-0';
                empty.textContent = 'Belum ada dokumen profil.';
                documentsElement.appendChild(empty);
                return;
            }

            var list = document.createElement('div');
            list.className = 'list-group';
            documents.forEach(function (documentItem) {
                var row = document.createElement('div');
                row.className = 'list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2';

                var link = document.createElement('a');
                link.href = documentItem.url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.className = 'text-break';
                link.textContent = documentItem.title || documentItem.original_name;
                row.appendChild(link);

                var actions = document.createElement('div');
                actions.className = 'd-flex align-items-center gap-2';
                var fileInfo = document.createElement('small');
                fileInfo.className = 'text-muted';
                fileInfo.textContent = formatFileSize(documentItem.file_size);
                actions.appendChild(fileInfo);

                var deleteButton = document.createElement('button');
                deleteButton.type = 'button';
                deleteButton.className = 'btn btn-outline-danger btn-sm cms-profile-document-delete';
                deleteButton.setAttribute('data-document-id', String(documentItem.id));
                deleteButton.setAttribute('aria-label', 'Hapus ' + (documentItem.title || 'dokumen'));
                deleteButton.innerHTML = '<i class="bi bi-trash" aria-hidden="true"></i>';
                actions.appendChild(deleteButton);
                row.appendChild(actions);
                list.appendChild(row);
            });
            documentsElement.appendChild(list);
        }

        function loadProfile() {
            editor.textContent = 'Memuat deskripsi profil...';
            return requestJson('GET', modalElement.getAttribute('data-content-url'))
                .then(function (payload) {
                    editor.innerHTML = payload.description_html || '';
                    documents = payload.documents || [];
                    renderDocuments();
                    changed = false;
                    descriptionDirty = false;
                })
                .catch(function (error) {
                    editor.textContent = '';
                    notify({ icon: 'error', title: 'Gagal memuat profil', text: error.message });
                });
        }

        function insertNodeAtCursor(node) {
            editor.focus();
            var selection = window.getSelection();
            if (selection && selection.rangeCount) {
                var range = selection.getRangeAt(0);
                if (editor.contains(range.commonAncestorContainer)) {
                    range.deleteContents();
                    range.insertNode(node);
                    range.setStartAfter(node);
                    range.collapse(true);
                    selection.removeAllRanges();
                    selection.addRange(range);
                    return;
                }
            }
            editor.appendChild(node);
        }

        function insertImage(url, alt) {
            var image = document.createElement('img');
            image.src = url;
            image.alt = alt || '';
            insertNodeAtCursor(image);
            descriptionDirty = true;
        }

        function appendToken(data) {
            data.append('cms_csrf_token', csrfInput.value);
        }

        function uploadDocuments(files) {
            var failures = [];
            var uploaded = 0;
            setBusy(true);

            function uploadNext(index) {
                if (index >= files.length) {
                    setBusy(false);
                    hideProgress();
                    documentInput.value = '';
                    if (failures.length) {
                        notify({
                            icon: uploaded ? 'warning' : 'error',
                            title: uploaded ? 'Unggahan sebagian berhasil' : 'Dokumen gagal diunggah',
                            text: (uploaded ? uploaded + ' dokumen berhasil diunggah. ' : '') + failures.join(' '),
                        });
                    } else {
                        notify({ icon: 'success', title: 'Dokumen tersimpan', text: uploaded + ' dokumen berhasil diunggah.' });
                    }
                    return;
                }

                var file = files[index];
                var data = new FormData();
                appendToken(data);
                data.append('profile_document', file);
                setProgress(Math.round((index / files.length) * 100), 'Mengunggah dokumen ' + (index + 1) + ' dari ' + files.length);
                requestJson('POST', modalElement.getAttribute('data-document-upload-url'), data, function (event) {
                    if (event.lengthComputable) {
                        var percent = Math.round(((index + event.loaded / event.total) / files.length) * 100);
                        setProgress(percent, 'Mengunggah dokumen ' + (index + 1) + ' dari ' + files.length);
                    }
                }).then(function (payload) {
                    documents.unshift(payload.document);
                    uploaded += 1;
                    changed = true;
                    renderDocuments();
                    uploadNext(index + 1);
                }).catch(function (error) {
                    failures.push(file.name + ': ' + error.message);
                    uploadNext(index + 1);
                });
            }

            uploadNext(0);
        }

        function uploadEditorImage(file) {
            var data = new FormData();
            appendToken(data);
            data.append('profile_image', file);
            setBusy(true);
            setProgress(0, 'Mengunggah gambar untuk editor...');
            requestJson('POST', modalElement.getAttribute('data-image-upload-url'), data, function (event) {
                if (event.lengthComputable) {
                    setProgress(Math.round((event.loaded / event.total) * 100), 'Mengunggah gambar untuk editor...');
                }
            }).then(function (payload) {
                insertImage(payload.url, payload.alt || file.name);
                imageInput.value = '';
                setBusy(false);
                hideProgress();
                notify({ icon: 'success', title: 'Gambar siap digunakan', text: 'Gambar telah dimasukkan ke editor. Klik Simpan perubahan untuk menerapkan.' });
            }).catch(function (error) {
                imageInput.value = '';
                setBusy(false);
                hideProgress();
                notify({ icon: 'error', title: 'Gambar gagal diunggah', text: error.message });
            });
        }

        document.addEventListener('click', function (event) {
            var button = event.target.closest('.cms-profile-editor-open');
            if (!button) {
                return;
            }
            event.preventDefault();
            modal.show();
        });

        modalElement.addEventListener('shown.bs.modal', function () {
            loadProfile();
        });

        modalElement.addEventListener('hide.bs.modal', function (event) {
            if (busy) {
                event.preventDefault();
                return;
            }
            if (descriptionDirty && !allowClose) {
                event.preventDefault();
                if (confirmingClose) {
                    return;
                }
                confirmingClose = true;
                notify({
                    icon: 'warning',
                    title: 'Perubahan belum disimpan',
                    text: 'Tutup editor dan buang perubahan deskripsi?',
                    showCancelButton: true,
                    confirmButtonText: 'Tutup editor',
                    cancelButtonText: 'Lanjut mengedit',
                }).then(function (result) {
                    confirmingClose = false;
                    if (result && result.isConfirmed) {
                        descriptionDirty = false;
                        allowClose = true;
                        modal.hide();
                    }
                });
            }
        });

        modalElement.addEventListener('hidden.bs.modal', function () {
            allowClose = false;
            if (changed) {
                window.location.reload();
            }
        });

        toolbar.addEventListener('click', function (event) {
            var button = event.target.closest('[data-profile-command]');
            if (!button || busy) {
                return;
            }
            event.preventDefault();
            var command = button.getAttribute('data-profile-command');
            editor.focus();
            if (command === 'createLink') {
                var link = window.prompt('Masukkan URL tautan:');
                if (link) {
                    document.execCommand('createLink', false, link);
                    descriptionDirty = true;
                }
            } else if (command === 'insertImage') {
                var imageUrl = window.prompt('Masukkan URL gambar:');
                if (imageUrl && /^(https?:\/\/|\/)/i.test(imageUrl)) {
                    insertImage(imageUrl, '');
                }
            } else {
                document.execCommand(command, false, null);
                descriptionDirty = true;
            }
        });

        editor.addEventListener('input', function () {
            descriptionDirty = true;
        });

        uploadDocumentButton.addEventListener('click', function () {
            documentInput.click();
        });
        documentInput.addEventListener('change', function () {
            if (documentInput.files && documentInput.files.length) {
                uploadDocuments(Array.prototype.slice.call(documentInput.files));
            }
        });

        uploadImageButton.addEventListener('click', function () {
            imageInput.click();
        });
        imageInput.addEventListener('change', function () {
            if (imageInput.files && imageInput.files.length) {
                uploadEditorImage(imageInput.files[0]);
            }
        });

        documentsElement.addEventListener('click', function (event) {
            var button = event.target.closest('.cms-profile-document-delete');
            if (!button || busy) {
                return;
            }
            var confirmDelete = window.Swal && window.Swal.fire
                ? window.Swal.fire({
                    icon: 'warning',
                    title: 'Hapus dokumen?',
                    text: 'Dokumen ini akan dihapus dari profil.',
                    showCancelButton: true,
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545',
                })
                : Promise.resolve({ isConfirmed: window.confirm('Hapus dokumen ini?') });

            confirmDelete.then(function (result) {
                if (!result.isConfirmed) {
                    return;
                }
                var data = new FormData();
                appendToken(data);
                data.append('id', button.getAttribute('data-document-id'));
                setBusy(true);
                requestJson('POST', modalElement.getAttribute('data-document-delete-url'), data)
                    .then(function () {
                        documents = documents.filter(function (documentItem) {
                            return String(documentItem.id) !== button.getAttribute('data-document-id');
                        });
                        changed = true;
                        renderDocuments();
                        setBusy(false);
                        notify({ icon: 'success', title: 'Dokumen dihapus', text: 'Dokumen profil berhasil dihapus.' });
                    })
                    .catch(function (error) {
                        setBusy(false);
                        notify({ icon: 'error', title: 'Gagal menghapus dokumen', text: error.message });
                    });
            });
        });

        saveButton.addEventListener('click', function () {
            if (busy) {
                return;
            }
            var data = new FormData();
            appendToken(data);
            data.append('description_html', editor.innerHTML);
            setBusy(true);
            setProgress(0, 'Menyimpan deskripsi profil...');
            requestJson('POST', modalElement.getAttribute('data-save-url'), data, function (event) {
                if (event.lengthComputable) {
                    setProgress(Math.min(95, Math.round((event.loaded / event.total) * 95)), 'Menyimpan deskripsi profil...');
                }
            }).then(function (payload) {
                setProgress(100, 'Perubahan berhasil disimpan.');
                changed = true;
                descriptionDirty = false;
                return notify({
                    icon: 'success',
                    title: 'Berhasil disimpan',
                    text: payload.message || 'Deskripsi profil berhasil disimpan.',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                });
            }).then(function () {
                setBusy(false);
                modal.hide();
            }).catch(function (error) {
                setBusy(false);
                hideProgress();
                notify({ icon: 'error', title: 'Gagal menyimpan profil', text: error.message });
            });
        });
    });
})();
