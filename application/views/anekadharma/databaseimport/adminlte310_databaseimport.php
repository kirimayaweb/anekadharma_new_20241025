<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Import Database - Aneka Dharma</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/AdminLTE310/plugins/fontawesome-free/css/all.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/AdminLTE310/dist/css/adminlte.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/offline-vendor/sweetalert2/11.26.25/sweetalert2.min.css'); ?>">
    <script src="<?php echo base_url('assets/offline-vendor/sweetalert2/11.26.25/sweetalert2.all.min.js'); ?>"></script>
</head>
<body class="hold-transition">
<div class="wrapper">
<div class="content-wrapper" style="margin-left:0;">
    <section class="content">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-import"></i> Import Database</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Database saat ini:</strong> <?php echo html_escape($database_name); ?><br>
                        File dari fitur backup dapat berupa satu atau beberapa file <code>.sql</code>, atau satu atau beberapa file <code>.zip</code>.
                        Setiap ZIP kecil dari proses backup akan dibaca dan urutannya diproses otomatis.
                    </div>

                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h4 class="card-title"><i class="fas fa-cloud-download-alt"></i> Sinkronkan data dari server live</h4>
                        </div>
                        <div class="card-body">
                            <p>
                                Record yang identik dilewati; record yang berubah diperbarui, record baru ditambahkan,
                                dan record lokal dalam rentang terpilih yang tidak ada di live dihapus.
                                Tabel yang hanya ada di lokal tetap dipertahankan. Database live hanya dibaca.
                            </p>
                            <div class="form-group">
                                <label for="syncRange"><strong>Rentang record yang diperbarui</strong></label>
                                <select id="syncRange" class="form-control">
                                    <option value="last_day">1 hari terakhir (24 jam)</option>
                                    <option value="last_7_days">7 hari terakhir</option>
                                    <option value="this_month">Bulan ini</option>
                                    <option value="all">Semua record</option>
                                </select>
                                <small class="text-muted">
                                    Zona waktu Asia/Jakarta. Kolom DATE memakai hari kalender; DATETIME/TIMESTAMP memakai rentang waktu berjalan.
                                    Tabel tanpa key unik mengganti isi dalam cakupan karena record tidak dapat dicocokkan satu per satu.
                                    Untuk hasil konsisten, jalankan saat data live tidak sedang berubah; perubahan jumlah record selama proses akan dilaporkan.
                                </small>
                            </div>
                            <?php if (!empty($live_sync_configured)): ?>
                                <div class="form-group">
                                    <label for="liveTable"><strong>Tabel pada server live</strong></label>
                                    <select id="liveTable" class="form-control">
                                        <option value="">Memuat daftar tabel dari server live...</option>
                                    </select>
                                </div>
                                <div class="form-group" id="singleDateColumnGroup">
                                    <label for="singleDateColumn"><strong>Kolom tanggal untuk tabel terpilih</strong></label>
                                    <select id="singleDateColumn" class="form-control">
                                        <option value="">Pilih tabel terlebih dahulu</option>
                                    </select>
                                </div>
                                <button type="button" id="btnSyncLiveTable" class="btn btn-info" disabled>
                                    <i class="fas fa-sync-alt"></i> Update tabel lokal terpilih
                                </button>
                                <div class="form-group mt-4" id="bulkDateMappingGroup">
                                    <label><strong>Kolom tanggal per tabel untuk update semua tabel</strong></label>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr><th>Tabel live</th><th>Kolom tanggal</th></tr>
                                            </thead>
                                            <tbody id="bulkDateMapping"></tbody>
                                        </table>
                                    </div>
                                    <small class="text-muted">Tabel tanpa kolom tanggal akan dilewati untuk rentang terbatas. Tabel dengan beberapa kolom tanggal memerlukan pilihan.</small>
                                </div>
                                <button type="button" id="btnSyncAllTables" class="btn btn-warning" disabled>
                                    <i class="fas fa-database"></i> Update seluruh tabel lokal
                                </button>
                                <div id="liveSyncStatus" class="mt-3" role="status"></div>
                            <?php else: ?>
                                <div class="alert alert-warning mb-0">
                                    Sinkronisasi belum dikonfigurasi. Atur <code>ANEKA_DB_SYNC_URL</code> dan
                                    token bersama <code>ANEKA_DB_SYNC_TOKEN</code> (minimal 32 karakter) pada
                                    aplikasi lokal dan server live.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div id="importAlert" class="alert" style="display:none;"></div>

                    <form id="databaseImportForm">
                        <div class="form-group">
                            <label for="targetDatabase"><strong>Database lokal target</strong></label>
                            <input type="text"
                                class="form-control"
                                id="targetDatabase"
                                name="target_database"
                                list="databaseList"
                                value="<?php echo html_escape($database_name); ?>"
                                placeholder="Contoh: anekadharma_db"
                                autocomplete="off"
                                required>
                            <datalist id="databaseList">
                                <?php foreach ($databases as $database): ?>
                                    <option value="<?php echo html_escape($database); ?>">
                                <?php endforeach; ?>
                            </datalist>
                            <small class="text-muted">
                                Database memakai koneksi host, user, dan password MySQL dari konfigurasi aplikasi lokal.
                            </small>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="createDatabase" name="create_database" value="1" checked>
                                <label class="custom-control-label" for="createDatabase">
                                    Buat database otomatis jika belum ada
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="backupFiles"><strong>File SQL atau ZIP hasil backup</strong></label>
                            <button type="button" id="btnChooseFolder" class="btn btn-outline-primary mb-2">
                                <i class="fas fa-folder-open"></i> Pilih Folder Backup
                            </button>
                            <div id="folderSelection" class="mb-2 text-muted" style="display:none;"></div>
                            <input type="file"
                                class="form-control-file"
                                id="backupFiles"
                                name="backup_files[]"
                                accept=".sql,.zip,application/sql,text/plain,application/zip"
                                multiple>
                            <small class="text-muted">
                                Pilih folder yang berisi file SQL/ZIP hasil backup, atau pilih berkas manual.
                                Urutan import disusun otomatis berdasarkan nama file.
                                Jika tidak memilih file, tombol di bawah akan memperbarui database lokal dari server live sesuai rentang yang dipilih.
                            </small>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="confirmOverwrite" required>
                                <label class="custom-control-label" for="confirmOverwrite">
                                    Saya memahami bahwa struktur tabel dan data pada database target dapat ditimpa atau diperbarui
                                </label>
                            </div>
                        </div>

                        <button type="submit" id="btnImportDatabase" class="btn btn-danger btn-lg">
                            <i class="fas fa-file-import"></i> Import Database / Update lokal
                        </button>
                    </form>

                    <div id="importProgress" class="mt-3" style="display:none;">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                role="progressbar"
                                style="width:100%;">
                                Memproses import...
                            </div>
                        </div>
                    </div>

                    <div id="importErrors" class="mt-3" style="display:none;">
                        <h6 class="text-danger"><i class="fas fa-exclamation-triangle"></i> File yang tidak berhasil diimport</h6>
                        <ul id="importErrorList" class="mb-0"></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    var tableSelect = document.getElementById('liveTable');
    var syncButton = document.getElementById('btnSyncLiveTable');
    var syncAllButton = document.getElementById('btnSyncAllTables');
    var syncStatus = document.getElementById('liveSyncStatus');
    var syncRange = document.getElementById('syncRange');
    var singleDateColumn = document.getElementById('singleDateColumn');
    var singleDateColumnGroup = document.getElementById('singleDateColumnGroup');
    var bulkDateMappingGroup = document.getElementById('bulkDateMappingGroup');
    var bulkDateMapping = document.getElementById('bulkDateMapping');
    if (!tableSelect || !syncButton || !syncStatus) {
        return;
    }
    var sourceTables = [];
    var isBusy = false;

    function setSyncStatus(type, message) {
        syncStatus.className = message ? 'alert alert-' + type + ' mt-3' : 'mt-3';
        syncStatus.textContent = message;
    }

    function updateControls() {
        var table = sourceTables.find(function (item) {
            return item.name === tableSelect.value;
        });
        var needsDate = syncRange.value !== 'all';
        singleDateColumnGroup.style.display = needsDate ? 'block' : 'none';
        bulkDateMappingGroup.style.display = needsDate ? 'block' : 'none';
        singleDateColumn.disabled = !needsDate || !table || isBusy;
        syncButton.disabled = isBusy || !table || (needsDate && !singleDateColumn.value);
        syncAllButton.disabled = isBusy || sourceTables.length === 0;
        syncRange.disabled = isBusy;
        tableSelect.disabled = isBusy;
    }

    function populateDateSelect(select, columns, placeholder, autoSelectSingle) {
        select.innerHTML = '';
        var option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;
        select.appendChild(option);

        (columns || []).forEach(function (column) {
            var columnOption = document.createElement('option');
            columnOption.value = column;
            columnOption.textContent = column;
            select.appendChild(columnOption);
        });
        if (autoSelectSingle && columns && columns.length === 1) {
            select.value = columns[0];
        }
    }

    function renderBulkDateMapping() {
        bulkDateMapping.innerHTML = '';
        sourceTables.forEach(function (table) {
            var row = document.createElement('tr');
            var nameCell = document.createElement('td');
            var dateCell = document.createElement('td');
            nameCell.textContent = table.name;

            if (!table.date_columns || table.date_columns.length === 0) {
                dateCell.textContent = 'Dilewati (tidak ada kolom tanggal)';
                dateCell.className = 'text-muted';
            } else {
                var select = document.createElement('select');
                select.className = 'form-control form-control-sm';
                select.dataset.tableName = table.name;
                populateDateSelect(
                    select,
                    table.date_columns,
                    table.date_columns.length === 1 ? table.date_columns[0] : 'Pilih kolom tanggal',
                    true
                );
                dateCell.appendChild(select);
            }

            row.appendChild(nameCell);
            row.appendChild(dateCell);
            bulkDateMapping.appendChild(row);
        });
    }

    async function readJson(response) {
        var data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error('Server lokal mengirim respons yang tidak valid.');
        }
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Permintaan sinkronisasi gagal.');
        }
        return data;
    }

    function refreshSingleDateColumn() {
        var table = sourceTables.find(function (item) {
            return item.name === tableSelect.value;
        });
        populateDateSelect(
            singleDateColumn,
            table ? table.date_columns : [],
            table && table.date_columns && table.date_columns.length === 0
                ? 'Tabel ini tidak memiliki kolom tanggal'
                : 'Pilih kolom tanggal',
            true
        );
        updateControls();
    }

    fetch(<?php echo json_encode(site_url('databaseimport/source_tables')); ?>, {
        credentials: 'same-origin'
    })
        .then(readJson)
        .then(function (data) {
            sourceTables = data.tables || [];
            tableSelect.innerHTML = '';
            var placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Pilih tabel dari ' + (data.database || 'server live');
            tableSelect.appendChild(placeholder);

            sourceTables.forEach(function (table) {
                var option = document.createElement('option');
                option.value = table.name;
                option.textContent = table.name + ' (' + Number(table.row_count || 0).toLocaleString() + ' baris)';
                tableSelect.appendChild(option);
            });
            if (sourceTables.length === 0) {
                placeholder.textContent = 'Tidak ada tabel pada server live';
            }
            renderBulkDateMapping();
            refreshSingleDateColumn();
        })
        .catch(function (error) {
            tableSelect.innerHTML = '';
            var failedOption = document.createElement('option');
            failedOption.value = '';
            failedOption.textContent = 'Gagal memuat daftar tabel';
            tableSelect.appendChild(failedOption);
            syncAllButton.disabled = true;
            setSyncStatus('danger', error.message);
        });

    tableSelect.addEventListener('change', refreshSingleDateColumn);
    syncRange.addEventListener('change', updateControls);

    syncButton.addEventListener('click', async function () {
        var table = tableSelect.value;
        if (!table) {
            setSyncStatus('warning', 'Pilih tabel yang akan disinkronkan.');
            return;
        }
        if (syncRange.value !== 'all' && !singleDateColumn.value) {
            setSyncStatus('warning', 'Pilih kolom tanggal untuk tabel yang dipilih.');
            return;
        }
        var rangeLabel = syncRange.options[syncRange.selectedIndex].textContent;
        if (!window.confirm(
            'Rekonsiliasi tabel "' + table + '" untuk cakupan "' + rangeLabel + '". '
            + 'Record identik dilewati; record lokal dalam cakupan yang tidak ada di live dihapus. '
            + 'Database live tidak diubah. Lanjutkan?'
        )) {
            return;
        }

        isBusy = true;
        updateControls();
        setSyncStatus('info', 'Merekonsiliasi tabel "' + table + '" untuk ' + rangeLabel + '. Mohon tunggu...');
        try {
            var formData = new FormData();
            formData.append('table', table);
            formData.append('sync_range', syncRange.value);
            formData.append('date_column', singleDateColumn.value);
            var response = await fetch(<?php echo json_encode(site_url('databaseimport/sync_table')); ?>, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });
            var result = await readJson(response);
            setSyncStatus(
                'success',
                result.message + ' Rentang: ' + rangeLabel + '; database lokal: ' + result.database
                    + '; record live: ' + Number(result.row_count).toLocaleString()
                    + '; ditambah: ' + result.inserted
                    + '; diubah: ' + result.updated
                    + '; dihapus: ' + result.deleted
                    + '; identik/dilewati: ' + result.unchanged + '.'
            );
        } catch (error) {
            setSyncStatus('danger', error.message);
        } finally {
            isBusy = false;
            updateControls();
        }
    });

    if (syncAllButton) {
        syncAllButton.addEventListener('click', async function () {
            var range = syncRange.value;
            var dateColumns = {};
            if (range !== 'all') {
                var missingSelection = false;
                var mappingSelects = bulkDateMapping.querySelectorAll('select[data-table-name]');
                Array.prototype.forEach.call(mappingSelects, function (select) {
                    if (!select.value) {
                        missingSelection = true;
                    } else {
                        dateColumns[select.dataset.tableName] = select.value;
                    }
                });
                if (missingSelection) {
                    setSyncStatus('warning', 'Pilih kolom tanggal untuk setiap tabel bertanggal sebelum menjalankan update semua.');
                    return;
                }
            }
            var rangeLabel = syncRange.options[syncRange.selectedIndex].textContent;
            if (!window.confirm(
                'Rekonsiliasi semua tabel server live untuk cakupan "' + rangeLabel + '". '
                + 'Record identik dilewati; record lokal dalam cakupan yang tidak ada di live dihapus. '
                + 'Tabel tanpa kolom tanggal akan dilewati untuk rentang terbatas. '
                + 'Tabel yang hanya ada di lokal tetap ada. Database live tidak diubah. Lanjutkan?'
            )) {
                return;
            }

            isBusy = true;
            updateControls();
            setSyncStatus('info', 'Merekonsiliasi semua tabel lokal untuk ' + rangeLabel + '. Jangan tutup halaman ini...');
            try {
                var formData = new FormData();
                formData.append('sync_range', range);
                formData.append('date_columns', JSON.stringify(dateColumns));
                var response = await fetch(<?php echo json_encode(site_url('databaseimport/sync_all')); ?>, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });
                var result;
                try {
                    result = await response.json();
                } catch (error) {
                    throw new Error('Server lokal mengirim respons yang tidak valid.');
                }
                if (!response.ok) {
                    throw new Error(result.message || 'Update seluruh database lokal gagal.');
                }

                var updatedCount = (result.updated || []).length;
                var failed = result.failed || [];
                var skipped = result.skipped || [];
                var summary = (result.message || 'Update selesai.')
                    + ' Rentang: ' + rangeLabel + '.'
                    + ' Database lokal: ' + (result.database || '')
                    + ' Tabel berhasil: ' + updatedCount + '; gagal: ' + failed.length
                    + '; dilewati: ' + skipped.length + '.';
                setSyncStatus(failed.length > 0 ? 'warning' : (skipped.length > 0 ? 'info' : 'success'), summary);

                if (updatedCount > 0) {
                    var completed = document.createElement('details');
                    completed.className = 'mt-2';
                    var completedSummary = document.createElement('summary');
                    completedSummary.textContent = 'Tabel berhasil diperbarui (' + updatedCount + ')';
                    completed.appendChild(completedSummary);
                    var completedList = document.createElement('ul');
                    completedList.className = 'mb-0';
                    result.updated.forEach(function (item) {
                        var entry = document.createElement('li');
                        entry.textContent = item.table
                            + ' — tambah ' + item.inserted
                            + ', ubah ' + item.updated
                            + ', hapus ' + item.deleted
                            + ', identik/dilewati ' + item.unchanged + '.';
                        completedList.appendChild(entry);
                    });
                    completed.appendChild(completedList);
                    syncStatus.appendChild(completed);
                }

                if (failed.length > 0) {
                    var list = document.createElement('ul');
                    list.className = 'mb-0 mt-2';
                    failed.forEach(function (item) {
                        var entry = document.createElement('li');
                        entry.textContent = item.table + ': ' + item.message;
                        list.appendChild(entry);
                    });
                    syncStatus.appendChild(list);
                }
                if (skipped.length > 0) {
                    var skippedList = document.createElement('ul');
                    skippedList.className = 'mb-0 mt-2';
                    skipped.forEach(function (item) {
                        var entry = document.createElement('li');
                        entry.textContent = item.table + ': ' + item.message;
                        skippedList.appendChild(entry);
                    });
                    syncStatus.appendChild(skippedList);
                }
            } catch (error) {
                setSyncStatus('danger', error.message || 'Update seluruh database lokal gagal.');
            } finally {
                isBusy = false;
                updateControls();
            }
        });
    }
})();

(function () {
    var form = document.getElementById('databaseImportForm');
    var btn = document.getElementById('btnImportDatabase');
    var progress = document.getElementById('importProgress');
    var alertBox = document.getElementById('importAlert');
    var progressBar = progress.querySelector('.progress-bar');
    var folderSelection = document.getElementById('folderSelection');
    var btnChooseFolder = document.getElementById('btnChooseFolder');
    var importErrors = document.getElementById('importErrors');
    var importErrorList = document.getElementById('importErrorList');
    var folderFiles = [];
    var folderName = '';
    var isRunning = false;
    var checkNotificationClosed = false;
    var liveSyncConfigured = <?php echo !empty($live_sync_configured) ? 'true' : 'false'; ?>;
    var configuredDatabase = <?php echo json_encode((string) $database_name); ?>;

    function showAlert(type, message) {
        alertBox.className = 'alert alert-' + type;
        alertBox.style.display = 'block';
        alertBox.textContent = message;
    }

    function naturalCompare(a, b) {
        return a.name.localeCompare(b.name, undefined, { numeric: true, sensitivity: 'base' });
    }

    function getFileName(item) {
        return (item.name || '').replace(/\\/g, '/').split('/').pop();
    }

    function isChunkFile(item) {
        return /_(\d+)\.(sql|zip)$/i.test(getFileName(item));
    }

    function prepareImportFiles(files) {
        var zipStems = {};
        var prepared = [];

        for (var i = 0; i < files.length; i++) {
            var name = getFileName(files[i]).toLowerCase();
            if (name.endsWith('.zip')) {
                zipStems[name.substring(0, name.length - 4)] = true;
            }
        }

        for (var j = 0; j < files.length; j++) {
            var sqlName = getFileName(files[j]).toLowerCase();
            if (sqlName.endsWith('.sql')) {
                var sqlStem = sqlName.substring(0, sqlName.length - 4);
                if (zipStems[sqlStem]) {
                    continue;
                }
            }
            prepared.push(files[j]);
        }

        prepared.sort(function (a, b) {
            var aChunk = isChunkFile(a);
            var bChunk = isChunkFile(b);
            if (aChunk !== bChunk) {
                return aChunk ? 1 : -1;
            }
            return naturalCompare(a, b);
        });

        return prepared;
    }

    async function collectFolderFiles(directoryHandle, relativePath) {
        var collected = [];
        for await (var entry of directoryHandle.values()) {
            if (entry.kind === 'file') {
                var lowerName = entry.name.toLowerCase();
                if (lowerName.endsWith('.sql') || lowerName.endsWith('.zip')) {
                    var file = await entry.getFile();
                    collected.push({
                        name: relativePath ? relativePath + '/' + entry.name : entry.name,
                        file: file
                    });
                }
            } else if (entry.kind === 'directory') {
                var childPath = relativePath ? relativePath + '/' + entry.name : entry.name;
                var childFiles = await collectFolderFiles(entry, childPath);
                collected = collected.concat(childFiles);
            }
        }
        return collected;
    }

    btnChooseFolder.addEventListener('click', async function () {
        if (!window.showDirectoryPicker) {
            showAlert('warning', 'Pemilihan folder membutuhkan Chrome atau Edge. Gunakan pilih file sebagai alternatif.');
            return;
        }

        try {
            var rootHandle = await window.showDirectoryPicker({ mode: 'read' });
            folderName = rootHandle.name || 'Folder backup';
            btnChooseFolder.disabled = true;
            folderSelection.style.display = 'block';
            folderSelection.textContent = 'Membaca daftar file dari folder ' + folderName + '...';
            folderFiles = await collectFolderFiles(rootHandle, '');
            folderFiles.sort(naturalCompare);

            if (folderFiles.length === 0) {
                folderFiles = [];
                folderSelection.textContent = 'Folder tidak berisi file .sql atau .zip.';
                showAlert('warning', 'Folder tidak berisi file .sql atau .zip.');
            } else {
                folderSelection.textContent = folderFiles.length + ' file SQL/ZIP ditemukan di folder ' + folderName + '.';
                showAlert('info', 'Folder siap diproses: ' + folderFiles.length + ' file SQL/ZIP.');
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                showAlert('danger', 'Gagal membuka folder: ' + (error.message || error.name));
            }
        } finally {
            btnChooseFolder.disabled = false;
        }
    });

    async function processSingleFile(file, fileName, targetDatabase, createDatabase) {
        var formData = new FormData();
        formData.append('target_database', targetDatabase);
        if (createDatabase) {
            formData.append('create_database', '1');
        }
        formData.append('backup_files[]', file, fileName);

        var response = await fetch(<?php echo json_encode(site_url('databaseimport/process')); ?>, {
            method: 'POST',
            body: formData
        });
        var text = await response.text();
        var data;

        try {
            data = JSON.parse(text);
        } catch (error) {
            return {
                success: false,
                message: 'Respons server tidak valid: ' + text.substring(0, 300)
            };
        }
        return data;
    }

    function setProgress(current, total, detail) {
        var percent = total > 0 ? Math.round((current / total) * 100) : 0;
        progressBar.style.width = percent + '%';
        progressBar.textContent = percent + '% - ' + detail;
        if (!checkNotificationClosed) {
            checkNotificationClosed = true;
            if (window.Swal) {
                Swal.close();
            }
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (isRunning) {
            return;
        }

        var selectedFiles = [];
        if (folderFiles.length > 0) {
            for (var fi = 0; fi < folderFiles.length; fi++) {
                selectedFiles.push({
                    name: folderFiles[fi].name,
                    file: folderFiles[fi].file
                });
            }
        } else {
            var fileInput = document.getElementById('backupFiles');
            for (var ii = 0; ii < fileInput.files.length; ii++) {
                selectedFiles.push({
                    name: fileInput.files[ii].name,
                    file: fileInput.files[ii]
                });
            }
        }

        if (selectedFiles.length === 0) {
            if (!liveSyncConfigured) {
                showAlert(
                    'warning',
                    'Sinkronisasi server live belum dikonfigurasi. Atur ANEKA_DB_SYNC_URL dan ANEKA_DB_SYNC_TOKEN pada aplikasi lokal dan server live.'
                );
                return;
            }
            if (document.getElementById('targetDatabase').value.trim() !== configuredDatabase) {
                showAlert(
                    'warning',
                    'Update server live hanya menulis database yang sedang digunakan aplikasi lokal: ' + configuredDatabase + '.'
                );
                return;
            }
            var syncAllButton = document.getElementById('btnSyncAllTables');
            if (!syncAllButton || syncAllButton.disabled) {
                showAlert('warning', 'Daftar tabel live belum siap. Tunggu hingga daftar tabel selesai dimuat.');
                return;
            }
            syncAllButton.click();
            return;
        }

        isRunning = true;
        btn.disabled = true;
        progress.style.display = 'block';
        alertBox.style.display = 'none';
        selectedFiles = prepareImportFiles(selectedFiles);
        checkNotificationClosed = false;

        if (window.Swal) {
            Swal.fire({
                title: 'Sedang memeriksa folder',
                html: 'Memeriksa <strong>' + selectedFiles.length + '</strong> file backup sebelum proses import.',
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () {
                    Swal.showLoading();
                }
            });
        }

        var targetDatabase = document.getElementById('targetDatabase').value.trim();
        var createDatabase = document.getElementById('createDatabase').checked;
        var importedFiles = 0;
        var executedQueries = 0;
        var successfulFiles = 0;
        var errors = [];
        importErrors.style.display = 'none';
        importErrorList.innerHTML = '';

        (async function () {
            try {
                await new Promise(function (resolve) {
                    setTimeout(resolve, 700);
                });

                for (var si = 0; si < selectedFiles.length; si++) {
                    setProgress(si, selectedFiles.length, 'Memproses ' + selectedFiles[si].name);
                    try {
                        var result = await processSingleFile(
                            selectedFiles[si].file,
                            selectedFiles[si].name,
                            targetDatabase,
                            createDatabase
                        );
                        if (!result.success) {
                            if (result.errors && result.errors.length > 0) {
                                for (var ri = 0; ri < result.errors.length; ri++) {
                                    errors.push({
                                        name: selectedFiles[si].name + ' / ' + result.errors[ri].file,
                                        message: result.errors[ri].message
                                    });
                                }
                            } else {
                                errors.push({
                                    name: selectedFiles[si].name,
                                    message: result.message || 'Gagal mengimpor file.'
                                });
                            }
                        } else {
                            successfulFiles++;
                            importedFiles += parseInt(result.imported_files, 10) || 0;
                            executedQueries += parseInt(result.executed_queries, 10) || 0;
                        }
                    } catch (error) {
                        errors.push({
                            name: selectedFiles[si].name,
                            message: error.message || 'Gagal mengimpor file.'
                        });
                    }
                }

                setProgress(selectedFiles.length, selectedFiles.length, 'Selesai');

                if (errors.length > 0) {
                    importErrorList.innerHTML = '';
                    for (var ei = 0; ei < errors.length; ei++) {
                        var li = document.createElement('li');
                        li.textContent = errors[ei].name + ': ' + errors[ei].message;
                        importErrorList.appendChild(li);
                    }
                    importErrors.style.display = 'block';
                    showAlert(
                        errors.length === selectedFiles.length ? 'danger' : 'warning',
                        'Import selesai dengan catatan. Database: ' + targetDatabase
                            + '. Berkas berhasil: ' + successfulFiles
                            + '. Berkas gagal: ' + errors.length
                            + '. File SQL berhasil: ' + importedFiles
                            + '. Query dieksekusi: ' + executedQueries + '.'
                    );
                    if (window.Swal) {
                        Swal.fire({
                            title: 'Import selesai dengan catatan',
                            html:
                                '<strong>Database:</strong> ' + targetDatabase
                                + '<br><strong>Berkas berhasil:</strong> ' + successfulFiles
                                + '<br><strong>Berkas gagal:</strong> ' + errors.length
                                + '<br><strong>Query dieksekusi:</strong> ' + executedQueries,
                            icon: 'warning',
                            confirmButtonText: 'Lihat daftar error',
                            confirmButtonColor: '#d33'
                        });
                    }
                } else {
                    showAlert(
                        'success',
                        'Import database selesai. Database: ' + targetDatabase
                            + '. Berkas diproses: ' + selectedFiles.length
                            + '. File SQL berhasil: ' + importedFiles
                            + '. Query dieksekusi: ' + executedQueries + '.'
                    );
                    if (window.Swal) {
                        Swal.fire({
                            title: 'Import database berhasil',
                            html:
                                '<strong>Database:</strong> ' + targetDatabase
                                + '<br><strong>Berkas diproses:</strong> ' + selectedFiles.length
                                + '<br><strong>File SQL berhasil:</strong> ' + importedFiles
                                + '<br><strong>Query dieksekusi:</strong> ' + executedQueries,
                            icon: 'success',
                            timer: 5000,
                            timerProgressBar: true,
                            showConfirmButton: false
                        });
                    }
                }
            } catch (error) {
                showAlert('danger', error.message || 'Import database gagal.');
                if (window.Swal) {
                    Swal.fire({
                        title: 'Import database gagal',
                        text: error.message || 'Import database gagal.',
                        icon: 'error',
                        confirmButtonText: 'Tutup'
                    });
                }
            } finally {
                isRunning = false;
                btn.disabled = false;
                progress.style.display = 'none';
            }
        })();
    });
})();
</script>
</div>
</div>
</body>
</html>
