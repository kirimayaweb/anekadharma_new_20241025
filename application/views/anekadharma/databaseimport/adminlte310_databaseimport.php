<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Import Database - Aneka Dharma</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/AdminLTE310/plugins/fontawesome-free/css/all.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/AdminLTE310/dist/css/adminlte.min.css'); ?>">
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
                                <input type="checkbox" class="custom-control-input" id="createDatabase" name="create_database" value="1">
                                <label class="custom-control-label" for="createDatabase">
                                    Buat database otomatis jika belum ada
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="backupFiles"><strong>File SQL atau ZIP hasil backup</strong></label>
                            <input type="file"
                                class="form-control-file"
                                id="backupFiles"
                                name="backup_files[]"
                                accept=".sql,.zip,application/sql,text/plain,application/zip"
                                multiple
                                required>
                            <small class="text-muted">
                                Pilih seluruh file SQL hasil backup, atau pilih ZIP per chunk. Urutan import akan disusun otomatis berdasarkan nama file.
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
                            <i class="fas fa-file-import"></i> Proses Import Database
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
                </div>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    var form = document.getElementById('databaseImportForm');
    var btn = document.getElementById('btnImportDatabase');
    var progress = document.getElementById('importProgress');
    var alertBox = document.getElementById('importAlert');
    var isRunning = false;

    function showAlert(type, message) {
        alertBox.className = 'alert alert-' + type;
        alertBox.style.display = 'block';
        alertBox.textContent = message;
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (isRunning) {
            return;
        }

        var files = document.getElementById('backupFiles').files;
        if (!files || files.length === 0) {
            showAlert('danger', 'Pilih file .sql atau .zip terlebih dahulu.');
            return;
        }

        isRunning = true;
        btn.disabled = true;
        progress.style.display = 'block';
        alertBox.style.display = 'none';

        var formData = new FormData(form);

        fetch(<?php echo json_encode(site_url('databaseimport/process')); ?>, {
            method: 'POST',
            body: formData
        }).then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Import database gagal.');
                }
                return data;
            });
        }).then(function (data) {
            showAlert('success',
                data.message
                + ' Database: ' + data.database
                + '. File SQL diproses: ' + data.imported_files
                + '. Query dieksekusi: ' + data.executed_queries + '.'
            );
        }).catch(function (error) {
            showAlert('danger', error.message || 'Import database gagal.');
        }).finally(function () {
            isRunning = false;
            btn.disabled = false;
            progress.style.display = 'none';
        });
    });
})();
</script>
</div>
</div>
</body>
</html>
