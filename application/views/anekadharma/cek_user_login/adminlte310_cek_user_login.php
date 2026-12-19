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
