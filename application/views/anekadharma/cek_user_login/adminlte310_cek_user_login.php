<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-8">
                    <h1>Cek User Login</h1>
                </div>
                <div class="col-sm-4 text-right">
                    <span class="badge badge-info">Server: <?php echo html_escape($server_time); ?></span>
                </div>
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
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-striped table-hover mb-0">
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
                Data memuat akses halaman login tanpa user dan halaman user yang menerima heartbeat dalam 90 detik terakhir. Setiap tab aktif mengirim nilai 1 tiap 60 detik.
            </div>
        </div>

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fa fa-history"></i> Riwayat Login Berurutan Per Device</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-striped table-hover mb-0" id="tbl-cek-user-login">
                    <thead>
                        <tr>
                            <th>Reset bisa login lagi</th>
                            <th>No</th>
                            <th>Nama Device</th>
                            <th>Hasil</th>
                            <th>Jumlah Berurutan</th>
                            <th>Pernah Login Berhasil</th>
                            <th>Username Dicoba</th>
                            <th>Device / Browser</th>
                            <th>IP Address</th>
                            <th>Waktu Pertama</th>
                            <th>Waktu Terakhir</th>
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
                                    <td><?php echo $no++; ?></td>
                                    <td><strong><?php echo html_escape($device_label); ?></strong></td>
                                    <td>
                                        <?php if ($is_failed) : ?>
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
                                    <td><?php echo $group['first_at'] ? html_escape(date('d-m-Y H:i:s', strtotime($group['first_at']))) : '-'; ?></td>
                                    <td><?php echo $group['last_at'] ? html_escape(date('d-m-Y H:i:s', strtotime($group['last_at']))) : '-'; ?></td>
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

    if (window.jQuery && $.fn.DataTable) {
        $('#tbl-cek-user-login').DataTable({
            order: [[1, 'asc']],
            pageLength: 25,
            lengthMenu: [25, 50, 100],
            autoWidth: false
        });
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
