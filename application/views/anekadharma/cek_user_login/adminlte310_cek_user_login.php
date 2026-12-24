<style>
    .cek-user-login-page {
        min-height: calc(100vh - 57px);
        padding-bottom: 24px;
        overflow-x: hidden;
        background: #f4f7fb;
    }

    .cek-user-login-page .content-header {
        padding: 22px 24px 10px;
    }

    .cek-user-login-page .cek-login-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .cek-user-login-page .cek-login-heading {
        margin: 0;
        color: #1d2b3a;
        font-size: 25px;
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .cek-user-login-page .cek-login-subtitle {
        margin: 5px 0 0;
        color: #718096;
        font-size: 14px;
    }

    .cek-user-login-page .cek-login-server-time {
        flex: 0 0 auto;
        padding: 8px 12px;
        border-radius: 999px;
        background: #e8f4ff;
        color: #1769aa;
        font-size: 12px;
        font-weight: 700;
    }

    .cek-user-login-page .content {
        padding: 8px 24px 24px;
    }

    .cek-user-login-page .card {
        margin-bottom: 20px;
        overflow: hidden;
        border: 1px solid #e5ebf2;
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(31, 52, 77, .07);
    }

    .cek-user-login-page .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        min-height: 58px;
        padding: 14px 18px;
    }

    .cek-user-login-page .card-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.4;
    }

    .cek-user-login-page .card-tools {
        margin: 0;
    }

    .cek-user-login-page #presence-refresh-status {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 999px;
        color: #38556f;
        font-size: 11px;
        font-weight: 600;
        white-space: normal;
    }

    .cek-user-login-page .cek-login-table-scroll {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .cek-user-login-page .cek-login-presence-table {
        min-width: 860px;
        margin: 0;
        color: #334155;
        font-size: 13px;
    }

    .cek-user-login-page .table thead th {
        padding: 11px 12px;
        border-top: 0;
        border-bottom: 1px solid #e4eaf1;
        background: #f3f6fa;
        color: #34465a;
        font-size: 12px;
        font-weight: 700;
        vertical-align: middle;
        white-space: nowrap;
    }

    .cek-user-login-page .table tbody td {
        padding: 10px 12px;
        vertical-align: middle;
    }

    .cek-user-login-page .cek-login-presence-table code {
        display: inline-block;
        max-width: 280px;
        color: #285c88;
        overflow-wrap: anywhere;
        white-space: normal;
    }

    .cek-user-login-page .cek-login-history-body {
        padding: 16px 18px;
    }

    .cek-user-login-page .cek-login-history-table {
        width: 100% !important;
        margin: 0 !important;
        color: #334155;
        font-size: 13px;
    }

    .cek-user-login-page .cek-login-history-table td {
        overflow-wrap: anywhere;
    }

    .cek-user-login-page .cek-login-history-table code {
        color: #285c88;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .cek-user-login-page .table tbody tr.child {
        background: #f8fafc;
    }

    .cek-user-login-page .table tbody tr.child ul.dtr-details {
        display: block;
        width: 100%;
    }

    .cek-user-login-page .table tbody tr.child ul.dtr-details > li {
        display: grid;
        grid-template-columns: minmax(110px, 32%) minmax(0, 1fr);
        gap: 8px;
        padding: 7px 4px;
        border-bottom: 1px solid #e5ebf2;
        white-space: normal;
    }

    .cek-user-login-page .table tbody tr.child ul.dtr-details > li:last-child {
        border-bottom: 0;
    }

    .cek-user-login-page .table tbody tr.child .dtr-title {
        color: #526174;
        font-weight: 700;
        white-space: normal;
    }

    .cek-user-login-page .table tbody tr.child .dtr-data {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .cek-user-login-page .table.dataTable.dtr-column > tbody > tr > td.dtr-control,
    .cek-user-login-page .table.dataTable.dtr-column > tbody > tr > th.dtr-control {
        cursor: pointer;
    }

    .cek-user-login-page .reset-login-device {
        min-width: 145px;
        max-width: 100%;
    }

    .cek-user-login-page .dataTables_wrapper {
        width: 100%;
    }

    .cek-user-login-page .dataTables_wrapper .row {
        align-items: center;
        margin-right: 0;
        margin-left: 0;
    }

    .cek-user-login-page .dataTables_wrapper .row > [class*="col-"] {
        min-width: 0;
    }

    .cek-user-login-page .dataTables_wrapper label {
        margin-bottom: 0;
    }

    .cek-user-login-page .dataTables_wrapper .dataTables_length,
    .cek-user-login-page .dataTables_wrapper .dataTables_filter,
    .cek-user-login-page .dataTables_wrapper .dataTables_info,
    .cek-user-login-page .dataTables_wrapper .dataTables_paginate {
        padding: 8px 0;
        color: #526174;
        font-size: 13px;
    }

    .cek-user-login-page .dataTables_wrapper .dataTables_filter input {
        max-width: 220px;
        margin-left: 7px;
        border: 1px solid #ccd6e2;
        border-radius: 7px;
        padding: 6px 9px;
        box-sizing: border-box;
    }

    .cek-user-login-page .dataTables_wrapper .dataTables_length select {
        margin: 0 5px;
        border: 1px solid #ccd6e2;
        border-radius: 7px;
        padding: 5px 24px 5px 8px;
    }

    .cek-user-login-page .dataTables_wrapper .pagination {
        margin: 0;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .cek-user-login-page .card-footer {
        padding: 12px 18px;
        background: #fbfcfe;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    @media (max-width: 767.98px) {
        .cek-user-login-page {
            padding-bottom: 12px;
        }

        .cek-user-login-page .content-header {
            padding: 16px 14px 8px;
        }

        .cek-user-login-page .cek-login-header-row {
            align-items: flex-start;
            flex-direction: column;
            gap: 9px;
        }

        .cek-user-login-page .cek-login-heading {
            font-size: 22px;
        }

        .cek-user-login-page .cek-login-subtitle {
            font-size: 13px;
        }

        .cek-user-login-page .cek-login-server-time {
            max-width: 100%;
            padding: 6px 10px;
            border-radius: 8px;
        }

        .cek-user-login-page .content {
            padding: 6px 12px 16px;
        }

        .cek-user-login-page .card {
            margin-bottom: 15px;
            border-radius: 11px;
        }

        .cek-user-login-page .card-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
            min-height: 0;
            padding: 13px 14px;
        }

        .cek-user-login-page .card-title {
            font-size: 15px;
        }

        .cek-user-login-page .card-tools {
            width: 100%;
        }

        .cek-user-login-page .cek-login-presence-table {
            min-width: 760px;
            font-size: 12px;
        }

        .cek-user-login-page .cek-login-history-body {
            padding: 10px 12px;
        }

        .cek-user-login-page .table thead th {
            padding: 9px 10px;
            font-size: 11px;
        }

        .cek-user-login-page .table tbody td {
            padding: 8px 10px;
            font-size: 12px;
        }

        .cek-user-login-page .dataTables_wrapper .row {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        .cek-user-login-page .dataTables_wrapper .row > [class*="col-"] {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .cek-user-login-page .dataTables_wrapper .dataTables_length,
        .cek-user-login-page .dataTables_wrapper .dataTables_filter,
        .cek-user-login-page .dataTables_wrapper .dataTables_info,
        .cek-user-login-page .dataTables_wrapper .dataTables_paginate {
            width: 100%;
            padding: 5px 0;
            text-align: left;
        }

        .cek-user-login-page .dataTables_wrapper .dataTables_filter label {
            display: block;
            width: 100%;
            margin: 0;
        }

        .cek-user-login-page .dataTables_wrapper .dataTables_filter input {
            display: block;
            width: 100%;
            max-width: none;
            margin: 5px 0 0;
        }

        .cek-user-login-page .dataTables_wrapper .pagination {
            justify-content: flex-start;
        }

        .cek-user-login-page .dataTables_wrapper .pagination .page-link {
            padding: 6px 9px;
            font-size: 12px;
        }

        .cek-user-login-page .table tbody tr.child ul.dtr-details > li {
            grid-template-columns: minmax(92px, 34%) minmax(0, 1fr);
            gap: 6px;
            font-size: 12px;
        }

        .cek-user-login-page .reset-login-device {
            min-width: 125px;
            font-size: 12px;
        }

        .cek-user-login-page .card-footer {
            padding: 11px 14px;
            font-size: 11px;
        }
    }

    @media (max-width: 575.98px) {
        .cek-user-login-page .cek-login-heading {
            font-size: 20px;
        }

        .cek-user-login-page .cek-login-server-time {
            font-size: 11px;
        }

        .cek-user-login-page .card-header {
            padding: 12px;
        }

        .cek-user-login-page .cek-login-history-body {
            padding: 8px;
        }

        .cek-user-login-page .dataTables_wrapper .dataTables_length select {
            max-width: 82px;
        }

        .cek-user-login-page .dataTables_wrapper .pagination .page-item {
            margin-bottom: 3px;
        }
    }
</style>

<div class="content-wrapper cek-user-login-page">
    <section class="content-header">
        <div class="container-fluid">
            <div class="cek-login-header-row">
                <div>
                    <h1 class="cek-login-heading">Cek User Login</h1>
                    <p class="cek-login-subtitle">Pantau aktivitas halaman dan riwayat percobaan login.</p>
                </div>
                <span class="cek-login-server-time">Waktu server: <?php echo html_escape($server_time); ?></span>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title"><i class="fa fa-desktop"></i> Halaman yang Sedang Dibuka</h3>
                <div class="card-tools">
                    <span class="badge badge-light" id="presence-refresh-status">Diperbarui otomatis tiap 30 detik</span>
                </div>
            </div>
            <div class="cek-login-table-scroll">
                <table class="table table-bordered table-striped table-hover cek-login-presence-table" aria-label="Halaman yang sedang dibuka">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Halaman Terbuka</th>
                            <th>User Login</th>
                            <th>Perangkat / Browser</th>
                            <th>IP Address</th>
                            <th>Terakhir Terpantau</th>
                            <th>Heartbeat</th>
                        </tr>
                    </thead>
                    <tbody id="presence-tbody">
                        <?php if (empty($presence_rows)) : ?>
                            <tr><td colspan="7" class="text-center text-muted">Belum ada halaman yang aktif dalam 90 detik terakhir.</td></tr>
                        <?php else : ?>
                            <?php foreach ($presence_rows as $index => $row) : ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><code><?php echo html_escape($row['last_uri'] ?: '-'); ?></code></td>
                                    <td>
                                        <strong><?php echo html_escape($row['full_name']); ?></strong><br>
                                        <small><?php echo html_escape($row['email']); ?></small>
                                        <?php if ($row['anonymous']) : ?><span class="badge badge-warning">Belum login</span><?php endif; ?>
                                    </td>
                                    <td><?php echo html_escape(trim($row['device_label'] . ' / ' . $row['browser_label'], ' /')); ?></td>
                                    <td><?php echo html_escape($row['ip_address'] ?: '-'); ?></td>
                                    <td><?php echo html_escape($row['last_seen_at'] ?: '-'); ?></td>
                                    <td><?php echo (int) $row['heartbeat_count']; ?> kali</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-muted">
                Data memuat akses halaman login tanpa user dan halaman user yang menerima heartbeat dalam 90 detik terakhir. Setiap tab aktif mengirim nilai 1 tiap 60 detik. Geser tabel ke samping pada layar kecil.
            </div>
        </div>

        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fa fa-list-alt"></i> Riwayat Akses Halaman &amp; Login</h3>
                <div class="card-tools">
                    <span class="badge badge-light">Maksimal 1.000 kejadian terbaru</span>
                </div>
            </div>
            <div class="card-body cek-login-history-body">
                <table class="table table-bordered table-striped table-hover cek-login-history-table" id="tbl-access-history" aria-label="Riwayat akses halaman dan login">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Aktivitas</th>
                            <th>Halaman / Endpoint</th>
                            <th>User / Username</th>
                            <th>Hasil</th>
                            <th>IP Address</th>
                            <th>Perangkat / Browser</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($access_history_rows)) : ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada riwayat akses.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($access_history_rows as $row) : ?>
                                <tr>
                                    <td data-order="<?php echo (int) $row['accessed_at_sort']; ?>"><?php echo html_escape($row['accessed_at']); ?></td>
                                    <td><?php echo html_escape($row['event']); ?></td>
                                    <td><code><?php echo html_escape($row['request_uri'] ?: '-'); ?></code></td>
                                    <td><?php echo html_escape($row['user']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo html_escape($row['badge']); ?>"><?php echo html_escape($row['result']); ?></span>
                                        <?php if ($row['details'] !== '') : ?><br><small><?php echo html_escape($row['details']); ?></small><?php endif; ?>
                                    </td>
                                    <td><?php echo html_escape($row['ip_address'] ?: '-'); ?></td>
                                    <td><?php echo html_escape($row['device'] ?: '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                Riwayat mencatat setiap permintaan aplikasi non-AJAX beserta hasil percobaan login. Password tidak ditampilkan atau disimpan sebagai teks.
            </div>
        </div>

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fa fa-history"></i> Riwayat Login Berurutan Per Device</h3>
            </div>
            <div class="card-body cek-login-history-body">
                <table class="table table-bordered table-striped table-hover cek-login-history-table" id="tbl-cek-user-login" aria-label="Riwayat login berurutan per perangkat">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Waktu Pertama</th>
                            <th>Waktu Terakhir</th>
                            <th>Reset bisa login lagi</th>
                            <th>Nama Device</th>
                            <th>Hasil</th>
                            <th>Jumlah Berurutan</th>
                            <th>Pernah Login Berhasil</th>
                            <th>Username Dicoba</th>
                            <th>Device / Browser</th>
                            <th>IP Address</th>
                            <th>Status Reset</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($login_groups)) : ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted">Belum ada riwayat login.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($login_groups as $group) : ?>
                                <?php
                                $is_failed = $group['outcome'] === 'failed';
                                $device_label = $group['device_name'] !== '' ? $group['device_name'] : 'Device tanpa nama';
                                $device_detail = trim($group['browser'] . ' ' . $group['browser_version'] . ' / ' . $group['os'] . ' / ' . $group['platform']);
                                $reset_selected = login_reset_status_is_reset($group['reset_status']) ? 'reset' : '';
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $group['first_at'] ? html_escape(date('d-m-Y H:i:s', strtotime($group['first_at']))) : '-'; ?></td>
                                    <td><?php echo $group['last_at'] ? html_escape(date('d-m-Y H:i:s', strtotime($group['last_at']))) : '-'; ?></td>
                                    <td class="text-center">
                                        <?php if ($is_failed) : ?>
                                            <select class="form-control form-control-sm reset-login-device" data-device-token="<?php echo html_escape($group['device_token']); ?>">
                                                <option value="">Pilih aksi</option>
                                                <option value="reset" <?php echo $reset_selected === 'reset' ? 'selected' : ''; ?>>Reset bisa login lagi</option>
                                            </select>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo html_escape($device_label); ?></strong></td>
                                    <td>
                                        <?php if ($group['outcome'] === 'pending') : ?>
                                            <span class="badge badge-warning">Menunggu verifikasi</span>
                                        <?php elseif ($is_failed) : ?>
                                            <span class="badge badge-danger">Tidak berhasil</span>
                                        <?php else : ?>
                                            <span class="badge badge-success">Berhasil</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo (int) $group['count']; ?> kali</td>
                                    <td><?php echo (int) $group['success_total']; ?> kali</td>
                                    <td><?php echo empty($group['usernames']) ? '-' : html_escape(implode(', ', $group['usernames'])); ?></td>
                                    <td>
                                        <?php echo html_escape($device_detail !== '' ? $device_detail : $group['device_type']); ?>
                                    </td>
                                    <td><?php echo html_escape($group['ip_address'] ?: '-'); ?></td>
                                    <td>
                                        <?php if ($reset_selected === 'reset') : ?>
                                            <span class="badge badge-warning">Sudah direset</span>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    var presenceUrl = <?php echo json_encode($presence_data_url); ?>;
    var presenceTbody = document.getElementById('presence-tbody');

    function escapeHtml(value) {
        return String(value === null || value === undefined ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function refreshPresence() {
        fetch(presenceUrl, { credentials: 'same-origin' })
            .then(function (response) {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.json();
            })
            .then(function (data) {
                if (!data || !data.ok || !presenceTbody) return;
                if (!data.rows.length) {
                    presenceTbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">Belum ada halaman yang aktif dalam 90 detik terakhir.</td></tr>';
                    return;
                }

                var html = '';
                data.rows.forEach(function (row, index) {
                    var device = [row.device_label, row.browser_label].filter(Boolean).join(' / ');
                    html += '<tr><td>' + (index + 1) + '</td><td><code>' + escapeHtml(row.last_uri || '-') + '</code></td>';
                    html += '<td><strong>' + escapeHtml(row.full_name) + '</strong><br><small>' + escapeHtml(row.email) + '</small>';
                    if (row.anonymous) html += ' <span class="badge badge-warning">Belum login</span>';
                    html += '</td><td>' + escapeHtml(device) + '</td><td>' + escapeHtml(row.ip_address || '-') + '</td>';
                    html += '<td>' + escapeHtml(row.last_seen_at || '-') + '</td><td>' + escapeHtml(row.heartbeat_count) + ' kali</td></tr>';
                });
                presenceTbody.innerHTML = html;
            })
            .catch(function () {
                var status = document.getElementById('presence-refresh-status');
                if (status) status.textContent = 'Gagal memperbarui data';
            });
    }

    window.setInterval(refreshPresence, 30000);

    $(function () {
        var $table = $('#tbl-cek-user-login');
        if (!$.fn.DataTable) {
            return;
        }

        var language = {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada riwayat login.',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Selanjutnya',
                    previous: 'Sebelumnya'
                }
            };

        if ($table.length && !$.fn.DataTable.isDataTable($table[0])) {
            $table.DataTable({
                order: [[0, 'asc']],
                pageLength: 25,
                lengthMenu: [25, 50, 100],
                autoWidth: false,
                responsive: {
                    details: {
                        type: 'column',
                        target: 0
                    }
                },
                columnDefs: [
                    { className: 'dtr-control', responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: [1, 2] },
                    { responsivePriority: 3, targets: [4, 5] },
                    { responsivePriority: 4, targets: [3, 8] },
                    { responsivePriority: 5, targets: 9 },
                    { responsivePriority: 6, targets: [6, 10] },
                    { responsivePriority: 8, targets: [7, 11] }
                ],
                language: language
            });
        }

        var $accessTable = $('#tbl-access-history');
        if ($accessTable.length && !$.fn.DataTable.isDataTable($accessTable[0])) {
            $accessTable.DataTable({
                order: [[0, 'desc']],
                pageLength: 25,
                lengthMenu: [25, 50, 100],
                autoWidth: false,
                responsive: {
                    details: {
                        type: 'column',
                        target: 0
                    }
                },
                columnDefs: [
                    { className: 'dtr-control', responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: 4 },
                    { responsivePriority: 3, targets: 1 },
                    { responsivePriority: 4, targets: 2 },
                    { responsivePriority: 5, targets: 3 },
                    { responsivePriority: 6, targets: [5, 6] }
                ],
                language: $.extend(true, {}, language, {
                    emptyTable: 'Belum ada riwayat akses.'
                })
            });
        }
    }

    $(document).on('change', '.reset-login-device', function () {
        var select = $(this);
        if (select.val() !== 'reset') return;

        var deviceToken = select.data('device-token');
        if (!deviceToken) {
            alert('Device tidak memiliki token.');
            select.val('');
            return;
        }

        if (!confirm('Reset device ini agar dapat login kembali?')) {
            select.val('');
            return;
        }

        select.prop('disabled', true);
        $.ajax({
            url: '<?php echo site_url('Cek_user_login/reset_device'); ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                device_token: deviceToken,
                <?php echo json_encode(login_csrf_token_name()); ?>: '<?php echo html_escape(login_csrf_get_hash()); ?>'
            },
            success: function (response) {
                if (response.ok) {
                    location.reload();
                } else {
                    alert(response.message || 'Reset gagal.');
                    select.prop('disabled', false);
                    select.val('');
                }
            },
            error: function () {
                alert('Reset gagal diproses.');
                select.prop('disabled', false);
                select.val('');
            }
        });
    });
})();
</script>
