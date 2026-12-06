<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"> </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <!-- <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard v1</li> -->
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <section class="content">

        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="menu-management-tab" data-toggle="pill" href="#menu-management-panel" role="tab" aria-controls="menu-management-panel" aria-selected="true">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="menu-tab-access-tab" data-toggle="pill" href="#menu-tab-access-panel" role="tab" aria-controls="menu-tab-access-panel" aria-selected="false">Menu Tab</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="menu-management-panel" role="tabpanel" aria-labelledby="menu-management-tab">
        <div class="box box-warning box-solid">

            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <div class="row">
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <div class="col-12" text-align="center"> <strong>LIST MENU</strong></div>
                            </div>
                            <div class="col-6">
                                <?php echo anchor(site_url('Menu/create'), 'Input Menu Baru', 'class="btn btn-danger"');
                                ?>
                            </div>
                            <div class="col-2">
                                <?php //echo anchor(site_url('Tbl_neraca_data/create'), 'Input Pembelian (Belanja Perusahaan)', 'class="btn btn-danger"');
                                ?>
                            </div>



                        </div>
                        <div class="row">
                            <div class="col-6">

                            </div>
                            <div class="col-4">

                            </div>
                            <div class="col-2">
                                <?php //echo anchor(site_url('Tbl_neraca_data/excel'), 'Cetak ke Excel', 'class="btn btn-success"'); 
                                ?>
                            </div>



                        </div>



                    </div>
                    <br />



                    <div class="card-body">


                        <!-- <table class="table table-bordered" style="margin-bottom: 10px"> -->
                        <!-- <table id="example9" class="table table-bordered" style="width:100%"> -->
                        <table id="ExampleOnFile" class="table table-bordered" style="width:100%">
                            <!-- <table class="table table-bordered table-striped" id="mytable"> -->
                            <thead>
                                <tr>
                                    <th width="10px">No</th>
                                    <th>Nama Menu</th>
                                    <th>Link</th>
                                    <th width="30">Icon</th>
                                    <th>Aktif</th>
                                    <th>Parent</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $start = 0;
                                foreach ($menu_data as $menu) {
                                    $active = $menu->is_active == 1 ? 'AKTIF' : 'TIDAK AKTIF';
                                    $parent = $menu->is_parent < 1 ? 'MAINMENU' : 'SUBMENU'
                                ?>
                                    <tr>
                                        <td><?php echo ++$start ?></td>
                                        <td><?php echo $menu->name ?></td>
                                        <td><?php echo $menu->link ?></td>
                                        <td><i class='<?php echo $menu->icon ?>'></i></td>
                                        <td><?php echo $active ?></td>
                                        <td><?php echo $parent ?></td>
                                        <td style="text-align:center" width="140px">
                                            <?php
                                            // echo anchor(site_url('menu/read/' . $menu->id), '<i class="fa fa-eye"></i>', array('title' => 'detail', 'class' => 'btn btn-danger btn-sm'));
                                            // echo '  ';
                                            echo anchor(site_url('menu/update/' . $menu->id), '<i class="fa fa-pencil-square-o">Update</i>', array('title' => 'edit', 'class' => 'btn btn-warning btn-sm'));
                                            echo '  ';
                                            echo anchor(site_url('menu/delete/' . $menu->id), '<i class="fa fa-trash-o">Hapus</i>', 'title="delete" class="btn btn-danger btn-sm" onclick="javasciprt: return confirm(\'Are You Sure ?\')"');
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
        </div>
                    </div>

                    <div class="tab-pane fade" id="menu-tab-access-panel" role="tabpanel" aria-labelledby="menu-tab-access-tab">
                        <div class="card card-outline card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Pengaturan Hak Akses Tab Persediaan</h3>
                            </div>
                            <div class="card-body">
                                <?php if (empty($menu_tab_access_admin)) : ?>
                                    <div class="alert alert-warning">Hanya admin yang dapat mengubah hak akses tab.</div>
                                <?php endif; ?>
                                <?php if (empty($menu_tab_access_available) || !is_array($menu_tab_access_statuses)) : ?>
                                    <div class="alert alert-danger">Pengaturan hak akses tab tidak dapat dimuat dari database. Periksa log aplikasi dan konfigurasi database.</div>
                                <?php else : ?>
                                    <div class="form-group">
                                        <label for="menu-tab-access-level">Level pengguna</label>
                                        <select id="menu-tab-access-level" class="form-control" style="max-width:420px;"<?php echo empty($menu_tab_access_admin) ? ' disabled' : ''; ?>>
                                            <?php foreach ($menu_tab_levels as $level) : ?>
                                                <option value="<?php echo (int) $level->id_user_level; ?>"<?php echo ((int) $menu_tab_selected_level === (int) $level->id_user_level) ? ' selected' : ''; ?>>
                                                    <?php echo html_escape($level->nama_level); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <p class="text-muted">Pengaturan berlaku untuk semua akun pada level yang dipilih. Status hijau berarti tab dan aksinya diizinkan; merah berarti dinonaktifkan.</p>
                                    <div id="menu-tab-access-message" class="alert d-none" role="alert"></div>
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Nama Tab</th>
                                                <th>Keterangan</th>
                                                <th style="width:160px;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($menu_tab_definitions as $tab_key => $definition) : ?>
                                                <?php $enabled = !empty($menu_tab_access_statuses[$tab_key]); ?>
                                                <tr>
                                                    <td><?php echo html_escape($definition['label']); ?></td>
                                                    <td><?php echo html_escape($definition['description']); ?></td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm menu-tab-access-toggle <?php echo $enabled ? 'btn-success' : 'btn-danger'; ?>"
                                                            data-tab-key="<?php echo html_escape($tab_key); ?>"
                                                            data-enabled="<?php echo $enabled ? '1' : '0'; ?>"
                                                            <?php echo empty($menu_tab_access_admin) ? ' disabled' : ''; ?>>
                                                            <?php echo $enabled ? 'Tampil' : 'Tidak Tampil'; ?>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<link rel="stylesheet" href="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/css/jquery.dataTables.min.css">
<style type="text/css">
    div.dataTables_wrapper {
        width: 100%;
        margin: 0 auto;
    }
</style>

<script src="<?php echo base_url();?>assets/offline-vendor/jquery/3.5.1/jquery.js"></script>
<script src="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#example').DataTable({
            "scrollY": 250,
            "scrollX": true
        });
    });



    $(document).ready(function() {
        var table = $('#ExampleOnFile').DataTable({
            scrollX: true,
            scrollY: "400px",
            scrollCollapse: true,
            paging: true,
            // columnDefs: [
            //     { orderable: false, targets: 0 },
            //      { orderable: false, targets: -1 }
            //  ],
            //  ordering: [[ 1, 'asc' ]],
            // colReorder: {
            //     fixedColumnsLeft: 1,
            //      fixedColumnsRight: 1
            // }
        });

        new $.fn.dataTable.FixedColumns(table, {
            leftColumns: 3,
            // rightColumns: 1
        });
    });
</script>

<script>
    $(function() {
        var accessUrl = <?php echo json_encode(isset($menu_tab_access_status_url) ? $menu_tab_access_status_url : ''); ?>;
        var toggleUrl = <?php echo json_encode(isset($menu_tab_access_toggle_url) ? $menu_tab_access_toggle_url : ''); ?>;
        var csrfName = <?php echo json_encode(login_csrf_token_name()); ?>;
        var csrfValue = <?php echo json_encode(isset($menu_tab_access_csrf) ? $menu_tab_access_csrf : ''); ?>;

        function showAccessMessage(message, isError) {
            $('#menu-tab-access-message')
                .removeClass('d-none alert-success alert-danger')
                .addClass(isError ? 'alert-danger' : 'alert-success')
                .text(message);
        }

        function renderAccessStatuses(statuses) {
            $('.menu-tab-access-toggle').each(function() {
                var button = $(this);
                var enabled = statuses[button.data('tab-key')] === true;
                button.data('enabled', enabled ? '1' : '0')
                    .attr('data-enabled', enabled ? '1' : '0')
                    .toggleClass('btn-success', enabled)
                    .toggleClass('btn-danger', !enabled)
                    .text(enabled ? 'Tampil' : 'Tidak Tampil');
            });
        }

        $('#menu-tab-access-level').on('change', function() {
            $('#menu-tab-access-message').addClass('d-none');
            var request = { id_user_level: $(this).val() };
            request[csrfName] = csrfValue;
            $.ajax({
                url: accessUrl,
                method: 'POST',
                dataType: 'json',
                data: request
            }).done(function(response) {
                if (!response || !response.ok || !response.statuses) {
                    showAccessMessage(response && response.message ? response.message : 'Status hak akses gagal dimuat.', true);
                    return;
                }
                renderAccessStatuses(response.statuses);
            }).fail(function(xhr) {
                var response = xhr.responseJSON || {};
                showAccessMessage(response.message || 'Status hak akses gagal dimuat.', true);
            });
        });

        $('.menu-tab-access-toggle').on('click', function() {
            var button = $(this);
            var nextEnabled = button.attr('data-enabled') === '1' ? '0' : '1';
            button.prop('disabled', true);
            $('#menu-tab-access-message').addClass('d-none');

            var request = {
                id_user_level: $('#menu-tab-access-level').val(),
                tab_key: button.data('tab-key'),
                is_enabled: nextEnabled
            };
            request[csrfName] = csrfValue;

            $.ajax({
                url: toggleUrl,
                method: 'POST',
                dataType: 'json',
                data: request
            }).done(function(response) {
                if (!response || !response.ok) {
                    showAccessMessage(response && response.message ? response.message : 'Perubahan hak akses gagal disimpan.', true);
                    return;
                }
                button.attr('data-enabled', response.is_enabled ? '1' : '0')
                    .data('enabled', response.is_enabled ? '1' : '0')
                    .toggleClass('btn-success', response.is_enabled)
                    .toggleClass('btn-danger', !response.is_enabled)
                    .text(response.is_enabled ? 'Tampil' : 'Tidak Tampil');
                showAccessMessage('Hak akses berhasil diperbarui.', false);
            }).fail(function(xhr) {
                var response = xhr.responseJSON || {};
                showAccessMessage(response.message || 'Perubahan hak akses gagal disimpan.', true);
            }).always(function() {
                button.prop('disabled', false);
            });
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#example9').DataTable({
            "scrollY": 900,
            "scrollX": true
        });
    });
</script>