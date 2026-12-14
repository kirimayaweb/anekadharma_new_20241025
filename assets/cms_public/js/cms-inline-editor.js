(function () {
    'use strict';

    var modalElement = document.getElementById('cmsInlineEditor');
    var form = document.getElementById('cmsInlineEditorForm');
    if (!modalElement || !form || !window.bootstrap) {
        return;
    }

    var modal = window.bootstrap.Modal.getOrCreateInstance(modalElement);
    var fieldsElement = document.getElementById('cmsInlineEditorFields');
    var alertElement = document.getElementById('cmsInlineEditorAlert');
    var alertMessageElement = document.getElementById('cmsInlineEditorAlertMessage');
    var titleElement = document.getElementById('cmsInlineEditorTitle');
    var toolbarElement = document.getElementById('cmsInlineEditorToolbar');
    var deleteButton = document.getElementById('cmsInlineEditorDelete');
    var saveButton = document.getElementById('cmsInlineEditorSave');
    var savingProgressElement = document.getElementById('cmsInlineEditorProgress');
    var savingProgressBar = document.getElementById('cmsInlineEditorProgressBar');
    var savingProgressLabel = document.getElementById('cmsInlineEditorProgressLabel');
    var savingProgressPercent = document.getElementById('cmsInlineEditorProgressPercent');
    var successActionsElement = document.getElementById('cmsInlineEditorSuccessActions');
    var successProgressBar = document.getElementById('cmsInlineEditorSuccessProgressBar');
    var successCountdownElement = document.getElementById('cmsInlineEditorSuccessCountdown');
    var successOkButton = document.getElementById('cmsInlineEditorSuccessOk');
    var sliderPickerElement = document.getElementById('cmsInlineEditorSliderPicker');
    var sliderSelectElement = document.getElementById('cmsInlineEditorSliderSelect');
    var addSliderButton = document.getElementById('cmsInlineEditorAddSlider');
    var addSliderModalElement = document.getElementById('cmsInlineEditorAddSliderModal');
    var addSliderForm = document.getElementById('cmsInlineEditorAddSliderForm');
    var addSliderModal = addSliderModalElement
        ? window.bootstrap.Modal.getOrCreateInstance(addSliderModalElement)
        : null;
    var addSliderAlert = document.getElementById('cmsInlineEditorAddSliderAlert');
    var addSliderSaveButton = document.getElementById('cmsInlineEditorAddSliderSave');
    var currentType = '';
    var currentId = '';
    var activeEditor = null;
    var requestId = 0;
    var saveTimeout = null;
    var successProgressInterval = null;
    var isSaving = false;
    var saveCompletionStarted = false;
    var isCreatingSlider = false;
    var openAddSliderAfterParent = false;
    var returnToParentAfterAddSlider = false;
    var createdSliderId = null;

    function clearSuccessTimers() {
        if (saveTimeout !== null) {
            window.clearTimeout(saveTimeout);
            saveTimeout = null;
        }
        if (successProgressInterval !== null) {
            window.clearInterval(successProgressInterval);
            successProgressInterval = null;
        }
    }

    function showMessage(message, isError) {
        clearSuccessTimers();
        alertMessageElement.textContent = message;
        alertElement.className = 'alert ' + (isError ? 'alert-danger' : 'alert-success');
        successActionsElement.classList.add('d-none');
        successActionsElement.classList.remove('d-flex');
    }

    function hideMessage() {
        clearSuccessTimers();
        alertMessageElement.textContent = '';
        alertElement.className = 'alert d-none';
        successActionsElement.classList.add('d-none');
        successActionsElement.classList.remove('d-flex');
    }

    function setSavingProgress(percent, label) {
        savingProgressElement.classList.remove('d-none');
        savingProgressLabel.textContent = label;
        savingProgressPercent.textContent = percent + '%';
        savingProgressBar.style.width = percent + '%';
        savingProgressBar.setAttribute('aria-valuenow', String(percent));
    }

    function finishSaveSuccess() {
        if (saveCompletionStarted) {
            return;
        }
        saveCompletionStarted = true;
        clearSuccessTimers();
        modal.hide();
        window.setTimeout(function () { window.location.reload(); }, 150);
    }

    function showSaveSuccess(message) {
        var startedAt = Date.now();
        alertMessageElement.textContent = message + ' Klik OK atau tunggu 2 detik untuk refresh halaman.';
        alertElement.className = 'alert alert-success';
        successActionsElement.classList.remove('d-none');
        successActionsElement.classList.add('d-flex');
        successProgressBar.style.width = '0%';
        successProgressBar.setAttribute('aria-valuenow', '0');
        successCountdownElement.textContent = 'Refresh dalam 2 detik';

        successProgressInterval = window.setInterval(function () {
            var elapsed = Date.now() - startedAt;
            var progress = Math.min(100, Math.round((elapsed / 2000) * 100));
            var remainingSeconds = Math.ceil(Math.max(0, 2000 - elapsed) / 1000);
            successProgressBar.style.width = progress + '%';
            successProgressBar.setAttribute('aria-valuenow', String(progress));
            successCountdownElement.textContent = remainingSeconds > 0
                ? 'Refresh dalam ' + remainingSeconds + ' detik'
                : 'Memuat ulang...';
        }, 50);
        saveTimeout = window.setTimeout(finishSaveSuccess, 2000);
    }

    function saveForm(url, formData) {
        return new Promise(function (resolve, reject) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', url, true);
            xhr.upload.addEventListener('progress', function (event) {
                if (event.lengthComputable) {
                    var percent = Math.min(90, Math.round((event.loaded / event.total) * 90));
                    setSavingProgress(percent, 'Mengunggah dan menyimpan...');
                }
            });
            xhr.upload.addEventListener('load', function () {
                setSavingProgress(95, 'File terkirim, menyimpan perubahan...');
            });
            xhr.addEventListener('load', function () {
                var payload;
                try {
                    payload = JSON.parse(xhr.responseText);
                } catch (error) {
                    reject(new Error('Respons server tidak dapat dibaca.'));
                    return;
                }
                if (xhr.status < 200 || xhr.status >= 300 || !payload.success) {
                    reject(new Error(payload.message || 'Penyimpanan gagal.'));
                    return;
                }
                resolve(payload);
            });
            xhr.addEventListener('error', function () {
                reject(new Error('Koneksi gagal. Periksa jaringan lalu coba lagi.'));
            });
            xhr.addEventListener('abort', function () {
                reject(new Error('Penyimpanan dibatalkan.'));
            });
            xhr.send(formData);
        });
    }

    function appendField(field) {
        var wrapper = document.createElement('div');
        wrapper.className = field.type === 'textarea' || field.type === 'richtext' || field.type === 'image'
            ? 'col-12'
            : 'col-md-6';

        var label = document.createElement('label');
        label.className = 'form-label fw-semibold';
        label.textContent = field.label;

        if (field.type === 'checkbox') {
            var checkWrap = document.createElement('div');
            checkWrap.className = 'form-check form-switch pt-2';
            var checkbox = document.createElement('input');
            checkbox.className = 'form-check-input';
            checkbox.type = 'checkbox';
            checkbox.name = field.name;
            checkbox.checked = String(field.value) === '1';
            checkbox.id = 'cms-inline-' + field.name;
            label.htmlFor = checkbox.id;
            checkWrap.appendChild(checkbox);
            checkWrap.appendChild(label);
            wrapper.appendChild(checkWrap);
            fieldsElement.appendChild(wrapper);
            return;
        }

        label.htmlFor = 'cms-inline-' + field.name;
        wrapper.appendChild(label);

        if (field.type === 'image') {
            var imageValue = String(field.value || '');
            var preview;
            var previewObjectUrl = '';
            var galleryMediaType = fieldsElement.querySelector('[name="media_type"]');
            var isVideo = field.name === 'file_path' && galleryMediaType && galleryMediaType.value === 'video';

            function updatePreview(value, objectUrl) {
                if (previewObjectUrl && previewObjectUrl !== objectUrl) {
                    window.URL.revokeObjectURL(previewObjectUrl);
                }
                previewObjectUrl = objectUrl || '';
                preview.hidden = !value;
                if (!value) {
                    return;
                }
                preview.src = objectUrl || (/^https?:\/\//i.test(value) || value.charAt(0) === '/'
                    ? value
                    : modalElement.getAttribute('data-upload-url') + value.replace(/^\/+/, ''));
            }

            preview = document.createElement(isVideo ? 'video' : 'img');
            preview.className = 'cms-inline-image-preview mb-2';
            preview.alt = isVideo ? 'Media saat ini' : 'Foto saat ini';
            if (isVideo) {
                preview.controls = true;
            }
            preview.onerror = function () { preview.hidden = true; };
            wrapper.appendChild(preview);
            updatePreview(imageValue, '');

            var imageUrl = document.createElement('input');
            imageUrl.className = 'form-control mb-2';
            imageUrl.type = 'text';
            imageUrl.name = field.name;
            imageUrl.id = 'cms-inline-' + field.name;
            imageUrl.value = imageValue;
            imageUrl.placeholder = 'URL media (atau pilih file di bawah)';
            wrapper.appendChild(imageUrl);

            var fileInput = document.createElement('input');
            fileInput.className = 'form-control';
            fileInput.type = 'file';
            fileInput.name = field.name + '_upload';
            fileInput.accept = isVideo ? 'video/*' : (field.accept || 'image/*');
            wrapper.appendChild(fileInput);

            var fileHelp = document.createElement('div');
            fileHelp.className = 'form-text mb-2';
            fileHelp.textContent = isVideo
                ? (field.video_upload_help || 'Pilih file video untuk mengganti media saat ini.')
                : (field.upload_help || 'Pilih file gambar untuk mengganti media saat ini.');
            if (field.name === 'file_path') {
                fileHelp.setAttribute('data-upload-help-for', field.name);
                fileHelp.setAttribute('data-image-help', field.upload_help || '');
                fileHelp.setAttribute('data-video-help', field.video_upload_help || '');
            }
            wrapper.appendChild(fileHelp);

            var removeLabel = document.createElement('label');
            removeLabel.className = 'form-check mt-2';
            var removeInput = document.createElement('input');
            removeInput.className = 'form-check-input';
            removeInput.type = 'checkbox';
            removeInput.name = 'remove_' + field.name;
            removeInput.value = '1';
            removeInput.disabled = !imageValue;
            var removeText = document.createElement('span');
            removeText.className = 'form-check-label';
            removeText.textContent = isVideo ? 'Hapus media saat ini' : 'Hapus foto saat ini';
            removeLabel.appendChild(removeInput);
            removeLabel.appendChild(removeText);
            wrapper.appendChild(removeLabel);

            imageUrl.addEventListener('input', function () {
                if (!removeInput.checked && !fileInput.files.length) {
                    updatePreview(imageUrl.value, '');
                }
            });
            fileInput.addEventListener('change', function () {
                removeInput.checked = false;
                removeInput.disabled = !imageValue;
                if (fileInput.files.length) {
                    var selectedFile = fileInput.files[0];
                    var extension = selectedFile.name.split('.').pop().toLowerCase();
                    if (field.allowed_extensions && field.allowed_extensions.indexOf(extension) === -1) {
                        fileInput.value = '';
                        showMessage('Pilih file JPG, JPEG, atau PNG untuk foto slider.', true);
                        updatePreview(imageUrl.value, '');
                        return;
                    }
                    hideMessage();
                    var objectUrl = URL.createObjectURL(fileInput.files[0]);
                    updatePreview(objectUrl, objectUrl);
                } else {
                    updatePreview(imageUrl.value, '');
                }
            });
            removeInput.addEventListener('change', function () {
                if (removeInput.checked) {
                    fileInput.value = '';
                    imageUrl.value = '';
                    updatePreview('', '');
                } else {
                    imageUrl.value = imageValue;
                    updatePreview(imageValue, '');
                }
            });
            fieldsElement.appendChild(wrapper);
            return;
        }

        var input;
        if (field.type === 'richtext') {
            toolbarElement.classList.remove('d-none');
            input = document.createElement('div');
            input.className = 'cms-inline-richtext';
            input.contentEditable = 'true';
            input.setAttribute('role', 'textbox');
            input.setAttribute('aria-multiline', 'true');
            input.setAttribute('aria-label', field.label);
            input.innerHTML = field.value || '';
            input.addEventListener('input', function () {
                hiddenInput.value = input.innerHTML;
            });
            var hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = field.name;
            hiddenInput.value = field.value || '';
            activeEditor = input;
            wrapper.appendChild(input);
            wrapper.appendChild(hiddenInput);
            fieldsElement.appendChild(wrapper);
            return;
        } else if (field.type === 'textarea') {
            input = document.createElement('textarea');
            input.rows = field.name === 'content' || field.name === 'embed_code' ? 8 : 4;
            input.value = field.value || '';
        } else if (field.type === 'select') {
            input = document.createElement('select');
            Object.keys(field.options || {}).forEach(function (value) {
                var option = document.createElement('option');
                option.value = value;
                option.textContent = field.options[value];
                input.appendChild(option);
            });
            input.value = field.value === null ? '' : String(field.value);
        } else {
            input = document.createElement('input');
            input.type = field.type;
            input.value = field.type === 'datetime-local' && field.value
                ? (String(field.value).indexOf('0000-00-00') === 0 ? '' : String(field.value).replace(' ', 'T').substring(0, 16))
                : (field.value === null ? '' : String(field.value));
        }
        input.className = 'form-control';
        input.name = field.name;
        input.id = 'cms-inline-' + field.name;
        input.required = Boolean(field.required);
        if (field.min !== undefined) {
            input.min = field.min;
        }
        if (field.max !== undefined) {
            input.max = field.max;
        }
        if (field.step !== undefined) {
            input.step = field.step;
        }
        if (field.name === 'media_type' && field.type === 'select') {
            input.addEventListener('change', function () {
                var mediaFile = fieldsElement.querySelector('[name="file_path_upload"]');
                if (mediaFile) {
                    mediaFile.accept = input.value === 'video' ? 'video/*' : 'image/*';
                }
                var mediaHelp = fieldsElement.querySelector('[data-upload-help-for="file_path"]');
                if (mediaHelp) {
                    var helpAttribute = input.value === 'video' ? 'data-video-help' : 'data-image-help';
                    mediaHelp.textContent = mediaHelp.getAttribute(helpAttribute);
                }
            });
        }
        wrapper.appendChild(input);
        fieldsElement.appendChild(wrapper);
    }

    function safeHttpUrl(value) {
        try {
            var url = new URL(value, window.location.href);
            return url.protocol === 'http:' || url.protocol === 'https:';
        } catch (error) {
            return false;
        }
    }

    toolbarElement.addEventListener('mousedown', function (event) {
        if (event.target.closest('button')) {
            event.preventDefault();
        }
    });

    toolbarElement.addEventListener('click', function (event) {
        var button = event.target.closest('[data-editor-command]');
        if (!button || !activeEditor) {
            return;
        }
        event.preventDefault();
        activeEditor.focus();
        var command = button.getAttribute('data-editor-command');
        var value = button.getAttribute('data-editor-value') || null;
        if (command === 'createLink' || command === 'insertImage') {
            value = window.prompt(command === 'createLink' ? 'Masukkan URL tautan:' : 'Masukkan URL gambar:');
            if (!value) {
                return;
            }
            value = value.trim();
            if (!safeHttpUrl(value)) {
                showMessage('Gunakan URL gambar atau tautan yang valid (HTTP/HTTPS).', true);
                return;
            }
        }
        document.execCommand(command, false, value);
        activeEditor.dispatchEvent(new Event('input', { bubbles: true }));
    });

    function requestJson(url, options) {
        return fetch(url, options).then(function (response) {
            return response.json().catch(function () {
                throw new Error('Respons server tidak dapat dibaca.');
            }).then(function (payload) {
                if (!response.ok || !payload.success) {
                    throw new Error(payload.message || 'Permintaan gagal.');
                }
                return payload;
            });
        });
    }

    function renderSliderPicker(items, selectedId) {
        sliderSelectElement.replaceChildren();
        items.forEach(function (item) {
            var option = document.createElement('option');
            option.value = String(item.id);
            option.dataset.sortOrder = String(item.sort_order);
            option.textContent = '#' + item.id + ' · ' + (item.title || 'Slider tanpa judul')
                + ' · urutan ' + item.sort_order
                + ' · ' + (Number(item.is_active) === 1 ? 'Aktif' : 'Nonaktif');
            sliderSelectElement.appendChild(option);
        });
        sliderSelectElement.value = String(selectedId);
        sliderPickerElement.classList.toggle('d-none', items.length === 0);
        sliderSelectElement.disabled = false;
    }

    function loadEditorItem(type, id, postType) {
        currentType = type;
        currentId = String(id);
        var thisRequest = ++requestId;
        hideMessage();
        fieldsElement.replaceChildren();
        activeEditor = null;
        toolbarElement.classList.add('d-none');
        titleElement.textContent = 'Memuat konten...';
        saveButton.disabled = true;
        deleteButton.hidden = currentType === 'settings' || (currentType === 'post' && currentId === '0');
        document.getElementById('cmsInlineEditorType').value = currentType;
        document.getElementById('cmsInlineEditorId').value = currentId;
        if (currentType === 'slider') {
            sliderPickerElement.classList.remove('d-none');
            sliderSelectElement.disabled = true;
        } else {
            sliderPickerElement.classList.add('d-none');
        }

        var url = modalElement.getAttribute('data-item-url')
            + '?type=' + encodeURIComponent(currentType)
            + '&id=' + encodeURIComponent(currentId);
        if (postType) {
            url += '&post_type=' + encodeURIComponent(postType);
        }
        requestJson(url, { credentials: 'same-origin' }).then(function (payload) {
            if (thisRequest !== requestId) {
                return;
            }
            titleElement.textContent = payload.item.is_new
                ? 'Tambah: ' + payload.item.title
                : 'Ubah: ' + payload.item.title;
            document.getElementById('cmsInlineEditorType').value = payload.item.type;
            document.getElementById('cmsInlineEditorId').value = payload.item.id;
            if (currentType === 'slider') {
                renderSliderPicker(payload.slider_items || [], payload.item.id);
            }
            payload.item.fields.forEach(appendField);
            saveButton.disabled = false;
        }).catch(function (error) {
            if (thisRequest !== requestId) {
                return;
            }
            titleElement.textContent = 'Ubah konten';
            sliderSelectElement.disabled = false;
            showMessage(error.message, true);
        });
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest('.cms-inline-edit');
        if (!button) {
            return;
        }
        event.preventDefault();
        event.stopPropagation();
        modal.show();
        loadEditorItem(
            button.getAttribute('data-cms-editor-type'),
            button.getAttribute('data-cms-editor-id'),
            button.getAttribute('data-cms-editor-post-type')
        );
    });

    sliderSelectElement.addEventListener('change', function () {
        if (currentType === 'slider' && this.value) {
            loadEditorItem('slider', this.value);
        }
    });

    if (addSliderButton && addSliderModal && addSliderForm) {
        function showAddSliderAlert(message) {
            addSliderAlert.textContent = message;
            addSliderAlert.className = 'alert alert-danger';
        }

        modalElement.addEventListener('hidden.bs.modal', function () {
            if (openAddSliderAfterParent) {
                openAddSliderAfterParent = false;
                addSliderForm.reset();
                addSliderAlert.textContent = '';
                addSliderAlert.className = 'alert d-none';
                var maxOrder = 0;
                Array.prototype.forEach.call(sliderSelectElement.options, function (option) {
                    maxOrder = Math.max(maxOrder, Number(option.dataset.sortOrder) || 0);
                });
                addSliderForm.elements.sort_order.value = String(maxOrder + 1);
                addSliderSaveButton.disabled = false;
                addSliderSaveButton.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan slider';
                addSliderModal.show();
            }
        });

        addSliderModalElement.addEventListener('hidden.bs.modal', function () {
            if (!returnToParentAfterAddSlider) {
                return;
            }
            returnToParentAfterAddSlider = false;
            modal.show();
            if (createdSliderId !== null) {
                var newSliderId = createdSliderId;
                createdSliderId = null;
                modalElement.addEventListener('shown.bs.modal', function onParentShown() {
                    modalElement.removeEventListener('shown.bs.modal', onParentShown);
                    loadEditorItem('slider', newSliderId);
                });
            }
        });

        addSliderModalElement.addEventListener('hide.bs.modal', function (event) {
            if (isCreatingSlider) {
                event.preventDefault();
            }
        });

        addSliderButton.addEventListener('click', function () {
            if (currentType !== 'slider') {
                return;
            }
            returnToParentAfterAddSlider = true;
            openAddSliderAfterParent = true;
            modal.hide();
        });

        addSliderForm.addEventListener('submit', function (event) {
            event.preventDefault();
            if (isCreatingSlider) {
                return;
            }

            addSliderAlert.textContent = '';
            addSliderAlert.className = 'alert d-none';
            isCreatingSlider = true;
            addSliderSaveButton.disabled = true;
            addSliderSaveButton.textContent = 'Menyimpan...';

            var formData = new FormData(addSliderForm);
            var imageInput = addSliderForm.elements.image_upload;
            if (imageInput.files && imageInput.files.length) {
                var image = imageInput.files[0];
                var extension = image.name.split('.').pop().toLowerCase();
                if (['jpg', 'jpeg', 'png'].indexOf(extension) === -1) {
                    isCreatingSlider = false;
                    addSliderSaveButton.disabled = false;
                    addSliderSaveButton.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan slider';
                    showAddSliderAlert('Pilih file JPG, JPEG, atau PNG untuk foto slider.');
                    return;
                }
                formData.set('upload_expected_image', '1');
            }

            requestJson(modalElement.getAttribute('data-save-url'), {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            }).then(function (payload) {
                if (imageInput.files && imageInput.files.length
                    && (!Array.isArray(payload.uploaded_fields) || payload.uploaded_fields.indexOf('image') === -1)) {
                    throw new Error('Server belum mengonfirmasi file foto yang dipilih. Silakan coba unggah ulang.');
                }
                var newId = Number(payload.new_id);
                if (!newId) {
                    throw new Error('Slider tersimpan, tetapi ID slider baru tidak diterima. Muat ulang halaman untuk memeriksa hasilnya.');
                }
                isCreatingSlider = false;
                createdSliderId = String(newId);
                addSliderModal.hide();
            }).catch(function (error) {
                isCreatingSlider = false;
                addSliderSaveButton.disabled = false;
                addSliderSaveButton.innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan slider';
                showAddSliderAlert(error.message);
            });
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (isSaving) {
            return;
        }
        hideMessage();
        saveCompletionStarted = false;
        isSaving = true;
        saveButton.disabled = true;
        deleteButton.disabled = true;
        setSavingProgress(0, 'Menyiapkan penyimpanan...');
        if (activeEditor) {
            var richTextInput = fieldsElement.querySelector('input[type="hidden"][name]');
            if (richTextInput) {
                richTextInput.value = activeEditor.innerHTML;
            }
        }
        var formData = new FormData(form);
        var selectedUploadFields = [];
        fieldsElement.querySelectorAll('input[type="file"]').forEach(function (fileInput) {
            if (!fileInput.files || !fileInput.files.length) {
                return;
            }
            var file = fileInput.files[0];
            var fieldName = fileInput.name.replace(/_upload$/, '');
            formData.delete(fileInput.name);
            formData.append(fileInput.name, file, file.name);
            formData.set('upload_expected_' + fieldName, '1');
            selectedUploadFields.push(fieldName);
        });
        fieldsElement.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
            if (!checkbox.name) {
                return;
            }
            formData.delete(checkbox.name);
            formData.append(checkbox.name, checkbox.checked ? '1' : '0');
        });

        saveForm(modalElement.getAttribute('data-save-url'), formData).then(function (payload) {
            var uploadedFields = Array.isArray(payload.uploaded_fields) ? payload.uploaded_fields : [];
            var unconfirmedUpload = selectedUploadFields.some(function (fieldName) {
                return uploadedFields.indexOf(fieldName) === -1;
            });
            if (unconfirmedUpload) {
                throw new Error('Server belum mengonfirmasi file foto yang dipilih. Silakan coba unggah ulang.');
            }
            isSaving = false;
            savingProgressElement.classList.add('d-none');
            showSaveSuccess(payload.message);
        }).catch(function (error) {
            isSaving = false;
            savingProgressElement.classList.add('d-none');
            showMessage(error.message, true);
            saveButton.disabled = false;
            deleteButton.disabled = false;
        });
    });

    successOkButton.addEventListener('click', finishSaveSuccess);

    deleteButton.addEventListener('click', function () {
        if (currentType === 'settings' || (currentType === 'post' && currentId === '0') || !window.confirm('Hapus objek ini beserta foto yang diunggah? Tindakan ini tidak dapat dibatalkan.')) {
            return;
        }
        hideMessage();
        deleteButton.disabled = true;
        var formData = new FormData();
        formData.append('type', currentType);
        formData.append('id', currentId);
        formData.append('cms_csrf_token', form.querySelector('[name="cms_csrf_token"]').value);
        requestJson(modalElement.getAttribute('data-delete-url'), {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        }).then(function (payload) {
            showMessage(payload.message, false);
            window.setTimeout(function () { window.location.reload(); }, 500);
        }).catch(function (error) {
            showMessage(error.message, true);
            deleteButton.disabled = false;
        });
    });
}());
