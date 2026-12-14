(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var modalElement = document.getElementById('cmsMediaEmbedManager');
        if (!modalElement || !window.bootstrap) {
            return;
        }

        var modal = window.bootstrap.Modal.getOrCreateInstance(modalElement);
        var itemsElement = document.getElementById('cmsMediaEmbedManagerItems');
        var messageElement = document.getElementById('cmsMediaEmbedManagerMessage');
        var editAfterClose = null;

        function setMessage(text, isError) {
            messageElement.textContent = text;
            messageElement.className = 'alert ' + (isError ? 'alert-danger' : 'alert-success');
        }

        function hideMessage() {
            messageElement.textContent = '';
            messageElement.className = 'alert d-none';
        }

        function loadItems() {
            itemsElement.textContent = 'Memuat konten...';
            return fetch(modalElement.getAttribute('data-items-url'), {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(function (response) {
                return response.json().catch(function () {
                    throw new Error('Respons server tidak dapat dibaca.');
                }).then(function (payload) {
                    if (!response.ok || !payload.success) {
                        throw new Error(payload.message || 'Konten gagal dimuat.');
                    }
                    return payload;
                });
            }).then(function (payload) {
                renderItems(payload.items || []);
            }).catch(function (error) {
                itemsElement.textContent = '';
                setMessage(error.message, true);
            });
        }

        function renderItems(items) {
            itemsElement.replaceChildren();
            if (!items.length) {
                var empty = document.createElement('div');
                empty.className = 'alert alert-light border text-center mb-0';
                empty.textContent = 'Belum ada konten video atau media sosial.';
                itemsElement.appendChild(empty);
                return;
            }

            var list = document.createElement('div');
            list.className = 'list-group';
            items.forEach(function (item) {
                var row = document.createElement('div');
                row.className = 'list-group-item d-flex flex-wrap justify-content-between align-items-center gap-3';

                var details = document.createElement('div');
                details.className = 'flex-grow-1';

                var title = document.createElement('div');
                title.className = 'fw-semibold text-break';
                title.textContent = item.title || 'Tanpa judul';
                details.appendChild(title);

                var metadata = document.createElement('div');
                metadata.className = 'small text-muted';
                metadata.textContent = (item.platform || 'Media') + ' · ' + (item.category || 'Umum')
                    + ' · ' + (Number(item.is_active) === 1 ? 'Aktif' : 'Sembunyi')
                    + ' · ' + (Number(item.is_published) === 1 ? 'Publish' : 'Draft');
                details.appendChild(metadata);
                row.appendChild(details);

                var editButton = document.createElement('button');
                editButton.type = 'button';
                editButton.className = 'btn btn-outline-primary btn-sm cms-media-embed-manager-edit';
                editButton.textContent = 'Ubah detail';
                editButton.setAttribute('data-media-embed-id', String(item.id));
                row.appendChild(editButton);
                list.appendChild(row);
            });
            itemsElement.appendChild(list);
        }

        document.addEventListener('click', function (event) {
            var openButton = event.target.closest('.cms-media-embed-manager-open');
            if (!openButton) {
                return;
            }
            event.preventDefault();
            hideMessage();
            modal.show();
        });

        itemsElement.addEventListener('click', function (event) {
            var editButton = event.target.closest('.cms-media-embed-manager-edit');
            if (!editButton) {
                return;
            }
            editAfterClose = editButton.getAttribute('data-media-embed-id');
            modal.hide();
        });

        modalElement.addEventListener('shown.bs.modal', function () {
            hideMessage();
            loadItems();
        });

        modalElement.addEventListener('hidden.bs.modal', function () {
            if (editAfterClose === null) {
                return;
            }
            var itemId = editAfterClose;
            editAfterClose = null;
            var trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'cms-inline-edit';
            trigger.setAttribute('data-cms-editor-type', 'media_embed');
            trigger.setAttribute('data-cms-editor-id', itemId);
            trigger.hidden = true;
            document.body.appendChild(trigger);
            trigger.click();
            trigger.parentNode.removeChild(trigger);
        });
    });
})();
