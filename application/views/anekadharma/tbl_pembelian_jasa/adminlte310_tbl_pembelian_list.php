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

        <?php
        // echo $date_awal; 
        // echo "<br/>";

        if (date("Y", strtotime($date_awal)) < 2020) {
            $Get_date_awal = date("d-m-Y");
        } else {
            $Get_date_awal = date("d-m-Y", strtotime($date_awal));
        }

        // echo $Get_date_awal;
        // echo "<br/>";
        // echo "<br/>";


        // echo $date_akhir; 
        // echo "<br/>";

        if (date("Y", strtotime($date_akhir)) < 2020) {
            $Get_date_akhir = date("d-m-Y");
        } else {
            $Get_date_akhir = date("d-m-Y", strtotime($date_akhir));
        }

        if (!isset($excel_export_ids_str)) {
            $excel_export_ids_str = '';
        }
        if (!isset($row_count)) {
            $row_count = !empty($Tbl_pembelian_data) ? count($Tbl_pembelian_data) : 0;
        }

        if (!isset($Tbl_pembelian_data_belum_persediaan)) {
            $Tbl_pembelian_data_belum_persediaan = array();
        }
        if (!isset($Tbl_pembelian_data_persediaan_manual)) {
            $Tbl_pembelian_data_persediaan_manual = array();
        }
        if (!isset($Tbl_pembelian_data_persediaan_otomatis)) {
            $Tbl_pembelian_data_persediaan_otomatis = array();
        }
        if (!isset($pembelian_count_belum_persediaan)) {
            $pembelian_count_belum_persediaan = count($Tbl_pembelian_data_belum_persediaan);
        }
        if (!isset($pembelian_count_persediaan_manual)) {
            $pembelian_count_persediaan_manual = count($Tbl_pembelian_data_persediaan_manual);
        }
        if (!isset($pembelian_count_persediaan_otomatis)) {
            $pembelian_count_persediaan_otomatis = count($Tbl_pembelian_data_persediaan_otomatis);
        }
        if (!isset($pembelian_can_view_verifikasi)) {
            $pembelian_can_view_verifikasi = false;
        }
        if (!isset($pembelian_active_tab) || $pembelian_active_tab === '') {
            $pembelian_active_tab = 'tab-pembelian-jasa-data';
        }

        $pembelian_jasa_main_tabs = array(
            array(
                'tab_id' => 'tab-pembelian-jasa-data',
                'link_id' => 'tab-pembelian-jasa-data-link',
                'label' => 'Data Pembelian Jasa',
                'count' => (int) $row_count,
                'badge_class' => 'badge-secondary',
            ),
        );
        if ($pembelian_can_view_verifikasi) {
            $pembelian_jasa_main_tabs[] = array(
                'tab_id' => 'tab-pembelian-jasa-verifikasi',
                'link_id' => 'tab-pembelian-jasa-verifikasi-link',
                'label' => 'Data Verifikasi',
                'count' => (int) $pembelian_count_belum_persediaan,
                'badge_class' => 'badge-warning',
            );
        }

        ?>

        <div class="box box-warning box-solid">

            <div class="col-md-12">
                <div class="card card-primary pembelian-jasa-data-card">
                    <div class="card-header">

                        <div class="row align-items-center">
                            <div class="col-md-2" text-align="left">
                                <strong>DATA PEMBELIAN JASA</strong>
                            </div>

                            <div class="col-md-4" text-align="left" align="left">
                                <?php echo anchor(site_url('tbl_pembelian_jasa/create'), 'Input Pembelian Jasa', 'class="btn btn-danger"'); ?>
                            </div>

                            <div class="col-md-4 text-center">
                                <?php
                                $action_cari_between_date = site_url('tbl_pembelian_jasa/cari_between_date');
                                $__ts_filter_bulan = false;
                                if (!empty($date_awal)) {
                                    $__ts_filter_bulan = strtotime($date_awal);
                                } elseif (!empty($Get_date_awal)) {
                                    $__ts_filter_bulan = strtotime(str_replace('/', '-', $Get_date_awal));
                                }
                                if ($__ts_filter_bulan === false) {
                                    $__ts_filter_bulan = time();
                                }
                                $Get_date_awal_hidden = date('d-m-Y', strtotime(date('Y-m-01', $__ts_filter_bulan)));
                                $Get_date_akhir_hidden = date('d-m-Y', strtotime(date('Y-m-t', $__ts_filter_bulan)));
                                ?>
                                <form id="form-cari-pembelian-jasa" action="<?php echo $action_cari_between_date; ?>" method="post" class="mb-0" style="display: inline-block; width: 100%; max-width: 360px;">
                                    <input type="hidden" name="pembelian_active_tab" id="pembelian_jasa_active_tab_input" value="<?php echo htmlspecialchars($pembelian_active_tab, ENT_QUOTES, 'UTF-8'); ?>" />
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="input-group date mr-2" id="filter_bulan" data-target-input="nearest" style="width: 170px;">
                                            <input type="text" class="form-control datetimepicker-input" data-target="#filter_bulan" id="filter_bulan_input" name="filter_bulan" value="<?php echo htmlspecialchars(date('m/Y', $__ts_filter_bulan), ENT_QUOTES, 'UTF-8'); ?>" placeholder="MM/YYYY" required autocomplete="off" />
                                            <div class="input-group-append" data-target="#filter_bulan" data-toggle="datetimepicker">
                                                <div class="input-group-text">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="tgl_awal" id="tgl_awal_hidden" value="<?php echo htmlspecialchars($Get_date_awal_hidden, ENT_QUOTES, 'UTF-8'); ?>" />
                                        <input type="hidden" name="tgl_akhir" id="tgl_akhir_hidden" value="<?php echo htmlspecialchars($Get_date_akhir_hidden, ENT_QUOTES, 'UTF-8'); ?>" />
                                        <button type="submit" class="btn btn-danger btn-flat">
                                            <i class="fa fa-sign-in" aria-hidden="true"></i> Cari
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="col-md-2 text-right" align="right">
                                <input type="hidden" id="excel-export-source" value="tbl_pembelian_jasa" />
                                <input type="hidden" id="excel-export-ids" value="<?php echo htmlspecialchars($excel_export_ids_str, ENT_QUOTES, 'UTF-8'); ?>" />
                                <button type="button" class="btn btn-success btn-block" onclick="cetakExcelPembelianJasa(); return false;">
                                    <i class="fa fa-file-excel-o" aria-hidden="true"></i> Cetak ke Excel
                                </button>
                            </div>
                        </div>

                    </div>



                    <div class="card-body">
                        <div id="pembelian-jasa-loading" class="text-center py-3" style="display:none;">
                            <i class="fa fa-spinner fa-spin fa-2x text-danger"></i>
                            <p class="mt-2 mb-0">Memuat data pembelian jasa...</p>
                        </div>

                        <ul class="nav nav-tabs mb-3" id="pembelian-jasa-main-tabs" role="tablist">
                            <?php foreach ($pembelian_jasa_main_tabs as $tab_cfg) :
                                $tab_nav_active = ($pembelian_active_tab === $tab_cfg['tab_id']) ? ' active' : '';
                            ?>
                                <li class="nav-item">
                                    <a class="nav-link<?php echo $tab_nav_active; ?>" id="<?php echo htmlspecialchars($tab_cfg['link_id'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-toggle="tab" href="#<?php echo htmlspecialchars($tab_cfg['tab_id'], ENT_QUOTES, 'UTF-8'); ?>" role="tab">
                                        <?php echo htmlspecialchars($tab_cfg['label'], ENT_QUOTES, 'UTF-8'); ?>
                                        <span class="badge <?php echo htmlspecialchars($tab_cfg['badge_class'], ENT_QUOTES, 'UTF-8'); ?> badge-count ml-1"><?php echo (int) $tab_cfg['count']; ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="tab-content" id="pembelian-jasa-main-tabs-content">
                            <div class="tab-pane fade<?php echo ($pembelian_active_tab === 'tab-pembelian-jasa-data') ? ' show active' : ''; ?>" id="tab-pembelian-jasa-data" role="tabpanel">
                        <p class="text-muted mb-2"><small>Menampilkan <strong><?php echo (int) $row_count; ?></strong> baris data.</small></p>
                        <div class="pembelian-jasa-table-hint" role="note">
                            <i class="fa fa-arrows-h mr-1" aria-hidden="true"></i> Geser tabel ke samping untuk melihat semua kolom.
                        </div>

                        <table id="tblPembelianJasaList" class="display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th style="text-align:center" width="10px">No</th>
                                    <th style="text-align:center">Tgl Po</th>
                                    <th style="text-align:center">Spop</th>
                                    <th style="text-align:center">No. faktur/ kwitansi</th>
                                    <th style="text-align:center">Supplier</th>
                                    <th style="text-align:center">Kode Barang</th>
                                    <th style="text-align:center">Nama Barang</th>
                                    <th style="text-align:center">Jumlah</th>
                                    <th style="text-align:center">Satuan</th>
                                    <th style="text-align:center">Konsumen</th>
                                    <th style="text-align:center">Harga Satuan</th>
                                    <th style="text-align:center">Harga Total</th>
                                    <th style="text-align:center">Statuslu</th>
                                    <th style="text-align:center">Kas / Bank</th>
                                    <th style="text-align:center">Tgl Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!isset($pengajuan_by_uuid_spop)) {
                                    $pengajuan_by_uuid_spop = array();
                                }
                                if (!isset($pengajuan_sum_by_uuid_spop)) {
                                    $pengajuan_sum_by_uuid_spop = array();
                                }
                                if (!function_exists('render_pengajuan_pembelian_jasa_cell')) {
                                    function render_pengajuan_pembelian_jasa_cell($uuid_spop, $compare_uuid_spop, $Total_per_SPOP, $list_spop_status_lu, $pengajuan_by_uuid_spop, $pengajuan_sum_by_uuid_spop)
                                    {
                                        $result_pengajuan_by_uuid_spop = isset($pengajuan_by_uuid_spop[$uuid_spop]) ? $pengajuan_by_uuid_spop[$uuid_spop] : array();
                                        $TOTAL_Nominal_pengajuan = isset($pengajuan_sum_by_uuid_spop[$uuid_spop]) ? $pengajuan_sum_by_uuid_spop[$uuid_spop] : 0;
                                        $url_pengajuan = site_url('tbl_pembelian_jasa/create_pembayaran/' . $compare_uuid_spop . '/pembelian');

                                        if ($result_pengajuan_by_uuid_spop) {
                                            $startx = 0;
                                            foreach ($result_pengajuan_by_uuid_spop as $list_data_pengajuan) {
                                                echo anchor(site_url('tbl_pembelian_jasa/cetak_pengajuan_bayar_per_spop/' . $list_data_pengajuan->uuid_pengajuan_bayar), '<i class="fa fa-pencil-square-o" aria-hidden="true">Cetak Pengajuan ' . ++$startx . '</i>', 'class="btn btn-success btn-xs" target="_blank"');
                                            }

                                            if ($TOTAL_Nominal_pengajuan < $Total_per_SPOP) {
                                                if ($list_spop_status_lu == "Hutang" or $list_spop_status_lu == "U") {
                                                    echo anchor($url_pengajuan, '<i class="fa fa-pencil-square-o" aria-hidden="true">Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs" target="_blank"');
                                                }
                                            }
                                        } elseif ($list_spop_status_lu == "Hutang" or $list_spop_status_lu == "U") {
                                            echo anchor($url_pengajuan, '<i class="fa fa-pencil-square-o" aria-hidden="true">Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs" target="_blank"');
                                        }
                                    }
                                }
                                $compare_spop = 0;
                                $compare_uuid_spop = 0;
                                $start = isset($start) ? $start : 0;
                                $Total_per_SPOP = 0;
                                $TOTAL_LUNAS = 0;
                                $TOTAL_HUTANG = 0;
                                $TOTAL_JUMLAH = 0;
                                $TOTAL_HARGA = 0;
                                $list_spop_status_lu = "";
                                $x_button = 0;
                                foreach ($Tbl_pembelian_data as $list_data) {

                                    // $list_spop_status_lu = $list_data->statuslu; // untuk cek kondisi di baris terakhir (SPOP)
                                    // if (($compare_spop <> $list_data->spop) and ($start >= 1)) {
                                    if (($compare_uuid_spop <> $list_data->uuid_spop) and ($start >= 1)) {
                                        // Buat 1 baris untuk total dan background = KUNING
                                ?>
                                        <tr class="pj-spop-total-row">
                                            <td><?php
                                                echo ++$start;
                                                // echo "-compare : ";
                                                // echo $compare_spop;
                                                // echo "- spop : ";
                                                // echo $list_data->spop;
                                                // echo " ---- : ";
                                                // echo $list_spop_status_lu;
                                                // echo " ---- : ";
                                                // echo $list_data->statuslu;
                                                ?></td>
                                            <td>
                                                <?php
                                                // echo $compare_spop . " - " . $list_data->spop;


                                                // echo "baris x";
                                                // if ($x_button == 1) {
                                                // echo anchor(site_url('tbl_pembelian_jasa/update_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');

                                                // echo anchor(site_url('tbl_pembelian_jasa/delete_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">HAPUS</i>', 'class="btn btn-danger btn-xs"');
                                                // }
                                                ?>

                                            </td>
                                            <td><?php echo $compare_spop; ?></td>
                                            <td></td>
                                            <!-- <td></td> -->
                                            <!-- <td></td> -->
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td style="background-color:yellow;" align="right">
                                                <?php
                                                // echo "<font color='red'><strong>" . nominal($Total_per_SPOP) . "</strong></font>"; 
                                                echo "<font color='red'><strong>" . number_format($Total_per_SPOP, 2, ',', '.')  . "</strong></font>";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                render_pengajuan_pembelian_jasa_cell($compare_uuid_spop, $compare_uuid_spop, $Total_per_SPOP, $list_spop_status_lu, $pengajuan_by_uuid_spop, $pengajuan_sum_by_uuid_spop);
                                                $list_spop_status_lu = $list_data->statuslu; // untuk cek kondisi di baris terakhir (SPOP) ==> Ubah status_lu dengan status data record yang baru.

                                                ?>
                                            </td>
                                            <td></td>
                                            <td></td>

                                        </tr>
                                    <?php
                                    }
                                    ?>
                                    <tr class="pj-data-row" data-statuslu="<?php echo htmlspecialchars((string) $list_data->statuslu, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php
                                        if ($compare_uuid_spop == $list_data->uuid_spop) {
                                        ?>
                                            <td><?php echo ++$start ?></td>
                                            <td>

                                                <?php

                                                // echo $list_data->spop;


                                                if (($compare_uuid_spop == $list_data->uuid_spop) and $x_button == 1) {
                                                    // echo anchor(site_url('tbl_pembelian_jasa/update_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');

                                                    // echo anchor(site_url('tbl_pembelian_jasa/delete_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">HAPUS</i>', 'class="btn btn-danger btn-xs"');
                                                    $x_button_show = 1;
                                                    $x_button = $x_button + 1;

                                                    // echo "jghjghjghhhhh";
                                                } else {
                                                    // echo "oooooooooooo";
                                                    echo date("d M Y", strtotime($list_data->tgl_po));
                                                    echo "<br/>";
                                                    echo anchor(site_url('tbl_pembelian_jasa/create_add_uraian_update/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');

                                                    // echo " ";

                                                    // echo anchor(site_url('tbl_pembelian_jasa/delete_per_spop/' . $list_data->uuid_spop), '<i class="fa fa-trash-o" aria-hidden="true">HAPUS SPOP</i>', 'class="btn btn-danger btn-sm" Delete', 'onclick="javasciprt: return confirm(\'Anda Yakin akan Menghapus data SPOP ini?\')"');

                                                }
                                                ?>
                                            </td>
                                            <td><?php echo $list_data->spop; ?></td>
                                            <td align="center"><?php echo $list_data->nmrfakturkwitansi; ?></td>


                                            <td align="left"><?php echo $list_data->supplier_nama; ?></td>
                                            <!-- <td></td>
                                            <td></td> -->
                                        <?php
                                        } else {
                                            // SPOP baru , me NOL kan total SPOP
                                            $Total_per_SPOP = 0;
                                            $x_button = 0;
                                            $x_button_show = 0;
                                        ?>
                                            <td><?php echo ++$start ?></td>
                                            <td><?php
                                                echo date("d M Y", strtotime($list_data->tgl_po));
                                                echo "<br/>";

                                                echo anchor(site_url('tbl_pembelian_jasa/create_add_uraian_update/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');


                                                // echo " ";

                                                // echo anchor(site_url('tbl_pembelian_jasa/delete_per_spop/' . $list_data->uuid_spop), '<i class="fa fa-trash-o" aria-hidden="true">HAPUS SPOP</i>', 'class="btn btn-danger btn-sm" Delete', 'onclick="javasciprt: return confirm(\'Anda Yakin akan Menghapus data SPOP ini?\')"');


                                                ?>


                                            </td>
                                            <td align="left">
                                                <?php
                                                echo $list_data->spop;
                                                $x_button = $x_button + 1;

                                                // echo "  ";
                                                // if ($list_data->status_spop) {
                                                //     echo anchor(site_url('tbl_pembelian_jasa/update_status_per_spop/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">' . $list_data->status_spop . '</i>', 'class="btn btn-success btn-xs"');
                                                // } else {
                                                //     echo anchor(site_url('tbl_pembelian_jasa/update_status_per_spop/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">STATUS</i>', 'class="btn btn-danger btn-xs"');
                                                // }

                                                ?>
                                            </td>

                                            <td align="center"><?php echo $list_data->nmrfakturkwitansi; ?></td>

                                            <td align="left"><?php echo $list_data->supplier_nama; ?></td>

                                        <?php
                                        }
                                        ?>



                                        <td align="center"><?php echo $list_data->kode_barang; ?></td>
                                        <td align="left"><?php echo $list_data->uraian; ?></td>
                                        <td align="right"><?php
                                            echo nominal($list_data->jumlah);
                                            $TOTAL_JUMLAH = $TOTAL_JUMLAH + (float) $list_data->jumlah;
                                        ?></td>
                                        <td align="left"><?php echo $list_data->satuan; ?></td>
                                        <td align="left"><?php echo $list_data->konsumen; ?></td>
                                        <td align="right">
                                            <?php

                                            echo number_format($list_data->harga_satuan, 2, ',', '.');

                                            ?>
                                        </td>
                                        <td align="right">
                                            <?php
                                            $total_per_uraian = $list_data->jumlah * $list_data->harga_satuan;

                                            echo number_format($total_per_uraian, 2, ',', '.');

                                            $Total_per_SPOP = $Total_per_SPOP + $total_per_uraian;
                                            $TOTAL_HARGA = $TOTAL_HARGA + $total_per_uraian;

                                            ?>
                                        </td>
                                        <td align="center">
                                            <?php
                                            if ($list_data->statuslu == "U") {
                                                echo "<font color='red'>" . $list_data->statuslu . "</font>";
                                                $TOTAL_HUTANG = $TOTAL_HUTANG + $total_per_uraian;
                                            } else {
                                                echo $list_data->statuslu;
                                                $TOTAL_LUNAS = $TOTAL_LUNAS + $total_per_uraian;
                                            }


                                            ?>
                                        </td>

                                        <td align="center">
                                            <?php

                                            if ($list_data->statuslu == "Lunas"  or $list_data->statuslu == "L") {
                                                echo $list_data->kas_bank;
                                            }

                                            ?>
                                        </td>

                                        <td align="center">
                                            <?php


                                            if (date("Y", strtotime($this->input->post('tgl_po', TRUE))) < 2020) {
                                                echo "";
                                            } else {
                                                echo $list_data->tgl_bayar;
                                            }

                                            ?>
                                        </td>
                                        <?php
                                        $compare_spop = $list_data->spop;
                                        $compare_uuid_spop = $list_data->uuid_spop;
                                        $list_spop_status_lu = $list_data->statuslu;
                                        ?>
                                    </tr>
                                <?php
                                }
                                ?>

                                <?php if (!empty($Tbl_pembelian_data) && isset($list_data) && is_object($list_data)) { ?>
                                <!-- TOTAL SPOP AKHIR -->
                                <tr class="pj-spop-total-row">
                                    <td><?php echo ++$start ?></td>
                                    <td>
                                        <?php
                                        // if ($x_button == 1) {
                                        //     echo anchor(site_url('tbl_pembelian_jasa/update_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');

                                        //     echo anchor(site_url('tbl_pembelian_jasa/delete_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">HAPUS</i>', 'class="btn btn-danger btn-xs"');
                                        // }
                                        ?>
                                    </td>
                                    <!-- <td></td> -->
                                    <!-- <td></td> -->
                                    <td><?php echo isset($list_data->spop) ? $list_data->spop : ''; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="background-color:yellow;" align="right">
                                        <?php
                                        // echo "<font color='red'><strong>" . nominal($Total_per_SPOP) . "</strong></font>";
                                        echo "<font color='red'><strong>" . number_format($Total_per_SPOP, 2, ',', '.') . "</strong></font>";
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        render_pengajuan_pembelian_jasa_cell($list_data->uuid_spop, $compare_uuid_spop, $Total_per_SPOP, $list_spop_status_lu, $pengajuan_by_uuid_spop, $pengajuan_sum_by_uuid_spop);
                                        ?>
                                    </td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <?php } ?>
                            </tbody>

                            <tfoot>
                                <tr style="background-color:#fff3cd;">
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right">TOTAL</th>
                                    <th style="text-align:right" class="js-pj-total-jumlah">
                                        <?php echo "<strong>" . nominal($TOTAL_JUMLAH) . "</strong>"; ?>
                                    </th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right" class="js-pj-total-harga">
                                        <?php echo "<strong>" . number_format($TOTAL_HARGA, 2, ',', '.') . "</strong>"; ?>
                                    </th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <!-- <th></th> -->
                                    <!-- <th></th> -->
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right">TOTAL LUNAS</th>
                                    <th style="text-align:right" class="js-pj-total-lunas">
                                        <?php
                                        // echo nominal($TOTAL_LUNAS);
                                        echo number_format($TOTAL_LUNAS, 2, ',', '.');
                                        ?>
                                    </th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <!-- <th></th> -->
                                    <!-- <th></th> -->
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right"><?php echo "<font color='red'>TOTAL HUTANG</font>"; ?></th>
                                    <th style="text-align:right" class="js-pj-total-hutang">
                                        <?php
                                        // echo "<font color='red'>" . nominal($TOTAL_HUTANG) . "</font>"; 
                                        echo "<font color='red'>" . number_format($TOTAL_HUTANG, 2, ',', '.') . "</font>";
                                        ?>
                                    </th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </tfoot>

                        </table>

                            </div>
                            <?php if ($pembelian_can_view_verifikasi) : ?>
                            <div class="tab-pane fade<?php echo ($pembelian_active_tab === 'tab-pembelian-jasa-verifikasi') ? ' show active' : ''; ?>" id="tab-pembelian-jasa-verifikasi" role="tabpanel">
                                <div class="alert alert-warning py-2 px-3 small mb-3">
                                    <strong>Verifikasi Persediaan Jasa</strong> — sub-tab Belum / Manual / Otomatis.
                                    Referensi persediaan dari tab <strong>Jasa</strong> di menu Persediaan.
                                    <?php
                                    if (!empty($pembelian_verified_sync) && is_array($pembelian_verified_sync) && !empty($pembelian_verified_sync['ok'])) {
                                        echo ' <span class="text-muted">Sync: refered='
                                            . (int) (isset($pembelian_verified_sync['refered']) ? $pembelian_verified_sync['refered'] : 0)
                                            . ', belum='
                                            . (int) (isset($pembelian_verified_sync['belum']) ? $pembelian_verified_sync['belum'] : 0)
                                            . '.</span>';
                                    }
                                    ?>
                                </div>
                                <div class="pembelian-jasa-table-hint" role="note">
                                    <i class="fa fa-arrows-h mr-1" aria-hidden="true"></i> Geser tabel ke samping untuk melihat semua kolom.
                                </div>
                                <?php
                                $pembelian_verifikasi_ns = 'pembelian-jasa';
                                $pembelian_table_prefix = 'Jasa';
                                include dirname(__DIR__) . '/tbl_pembelian/_adminlte310_tbl_pembelian_verifikasi_persediaan_fragment.php';
                                ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
        </div>
    </section>

<?php if ($pembelian_can_view_verifikasi) : ?>
<?php include dirname(__DIR__) . '/tbl_pembelian/_adminlte310_pembelian_verifikasi_referensi_modals.php'; ?>
<?php endif; ?>

</div>

<link rel="stylesheet" href="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/css/jquery.dataTables.min.css">
<style type="text/css">
    .pembelian-jasa-data-card {
        border: 2px solid #ffc107 !important;
        box-shadow: none;
    }

    .pembelian-jasa-data-card > .card-header {
        border-bottom: 1px solid #ffc107 !important;
    }

    #tblPembelianJasaList {
        border: 1px solid #ffc107;
    }

    #tblPembelianJasaList th,
    #tblPembelianJasaList td {
        border-color: #ffe082 !important;
    }

    .pembelian-jasa-table-hint {
        display: none;
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        body.purchase-jasa-list-page .content-header {
            display: none;
        }

        body.purchase-jasa-list-page .content {
            padding: 0.75rem 0.5rem;
        }

        body.purchase-jasa-list-page .content > .box {
            margin-bottom: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
        }

        body.purchase-jasa-list-page .content > .box > .col-md-12 {
            padding: 0;
        }

        body.purchase-jasa-list-page .pembelian-jasa-data-card {
            margin: 0;
            overflow: hidden;
            border: 1px solid #e1eaf5 !important;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(34, 66, 112, 0.12);
        }

        body.purchase-jasa-list-page .pembelian-jasa-data-card > .card-header {
            padding: 0.85rem;
            border-bottom: 1px solid #dce7f5 !important;
            background: linear-gradient(135deg, #f8fbff 0%, #e8f1ff 100%);
        }

        body.purchase-jasa-list-page .pembelian-jasa-data-card > .card-header > .row > [class*="col-"] {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            margin-bottom: 0.7rem;
            text-align: left !important;
        }

        body.purchase-jasa-list-page .pembelian-jasa-data-card > .card-header > .row > [class*="col-"]:last-child {
            margin-bottom: 0;
        }

        body.purchase-jasa-list-page .pembelian-jasa-data-card > .card-header strong {
            color: #233a5b;
            font-size: 1.05rem;
        }

        body.purchase-jasa-list-page .pembelian-jasa-data-card > .card-header .btn {
            min-height: 44px;
            border-radius: 10px;
            white-space: normal;
        }

        body.purchase-jasa-list-page #form-cari-pembelian-jasa {
            display: block !important;
            max-width: none !important;
        }

        body.purchase-jasa-list-page #form-cari-pembelian-jasa .d-flex {
            flex-wrap: wrap;
            justify-content: stretch !important;
            gap: 0.5rem;
        }

        body.purchase-jasa-list-page #form-cari-pembelian-jasa .input-group.date {
            flex: 1 1 100%;
            width: 100% !important;
            margin-right: 0 !important;
        }

        body.purchase-jasa-list-page #form-cari-pembelian-jasa .form-control,
        body.purchase-jasa-list-page #form-cari-pembelian-jasa .btn {
            min-height: 44px;
            border-radius: 9px;
        }

        body.purchase-jasa-list-page #form-cari-pembelian-jasa button[type="submit"] {
            width: 100%;
        }

        body.purchase-jasa-list-page .pembelian-jasa-data-card > .card-body {
            padding: 0.85rem;
        }

        body.purchase-jasa-list-page #pembelian-jasa-main-tabs,
        body.purchase-jasa-list-page #pembelian-jasa-persediaan-subtabs {
            display: flex;
            flex-wrap: nowrap;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            white-space: nowrap;
        }

        body.purchase-jasa-list-page #pembelian-jasa-main-tabs .nav-item,
        body.purchase-jasa-list-page #pembelian-jasa-persediaan-subtabs .nav-item {
            flex: 0 0 auto;
        }

        body.purchase-jasa-list-page #pembelian-jasa-main-tabs .nav-link,
        body.purchase-jasa-list-page #pembelian-jasa-persediaan-subtabs .nav-link {
            min-height: 42px;
            border-radius: 10px 10px 0 0;
        }

        body.purchase-jasa-list-page #pembelian-jasa-persediaan-subtabs .nav-link {
            border-radius: 20px;
        }

        body.purchase-jasa-list-page .tab-content,
        body.purchase-jasa-list-page .tab-pane {
            min-width: 0;
        }

        body.purchase-jasa-list-page .pembelian-jasa-table-hint {
            display: block;
            margin: 0 0 0.65rem;
            padding: 0.6rem 0.75rem;
            border: 1px solid #d8e6fb;
            border-radius: 10px;
            background: #f3f8ff;
            color: #3e5b7c;
            font-size: 0.82rem;
        }

        body.purchase-jasa-list-page .dataTables_wrapper {
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }

        body.purchase-jasa-list-page .dataTables_wrapper > .row {
            margin-right: 0;
            margin-left: 0;
        }

        body.purchase-jasa-list-page .dataTables_wrapper > .row > [class*="col-"] {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            padding-right: 0;
            padding-left: 0;
        }

        body.purchase-jasa-list-page .dataTables_length,
        body.purchase-jasa-list-page .dataTables_filter {
            margin-bottom: 0.65rem;
            text-align: left !important;
        }

        body.purchase-jasa-list-page .dataTables_length select,
        body.purchase-jasa-list-page .dataTables_filter input {
            min-height: 40px;
            max-width: 100%;
            border: 1px solid #ced8e6;
            border-radius: 8px;
        }

        body.purchase-jasa-list-page .dataTables_filter input {
            width: 100%;
            margin-left: 0 !important;
        }

        body.purchase-jasa-list-page .dataTables_scroll {
            max-width: 100%;
            border: 1px solid #e2eaf5;
            border-radius: 10px;
        }

        body.purchase-jasa-list-page .dataTables_scrollHead,
        body.purchase-jasa-list-page .dataTables_scrollBody {
            max-width: 100%;
        }

        body.purchase-jasa-list-page .dataTables_scrollBody {
            height: auto !important;
            max-height: 52vh !important;
            -webkit-overflow-scrolling: touch;
        }

        body.purchase-jasa-list-page .dataTables_scroll table {
            min-width: 1050px;
        }

        body.purchase-jasa-list-page .dataTables_info {
            padding-top: 0.7rem !important;
            white-space: normal;
        }

        body.purchase-jasa-list-page .dataTables_paginate {
            padding-top: 0.5rem !important;
            overflow-x: auto;
            white-space: nowrap;
        }

        body.purchase-jasa-list-page .dataTables_paginate .paginate_button {
            min-height: 38px;
            padding: 0.45rem 0.65rem !important;
        }

        body.purchase-jasa-list-page .table-responsive {
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        body.purchase-jasa-list-page .btn-cetak-excel-pembelian-persediaan-section {
            min-height: 42px;
            width: 100%;
            margin-bottom: 0.5rem;
            border-radius: 9px;
        }
    }
</style>

<script>
    function parsePembelianJasaNominal(value) {
        if (typeof value === 'number') {
            return value;
        }
        var text = jQuery('<div>').html(value == null ? '' : value).text();
        text = text.replace(/\./g, '').replace(',', '.').replace(/[^0-9.-]/g, '');
        var number = parseFloat(text);
        return isNaN(number) ? 0 : number;
    }

    function formatPembelianJasaNominal(value, decimals) {
        return Number(value || 0).toLocaleString('id-ID', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        });
    }

    function updatePembelianJasaFooterTotals(api) {
        var totalJumlah = 0;
        var totalHarga = 0;
        var totalLunas = 0;
        var totalHutang = 0;

        api.rows({ search: 'applied' }).every(function() {
            var rowNode = this.node();
            if (!rowNode || !jQuery(rowNode).hasClass('pj-data-row')) {
                return;
            }

            var $td = jQuery(rowNode).children('td');
            var jumlah = parsePembelianJasaNominal($td.eq(7).text());
            var harga = parsePembelianJasaNominal($td.eq(11).text());
            var statuslu = (jQuery(rowNode).attr('data-statuslu') || $td.eq(12).text() || '').toString().trim().toUpperCase();

            totalJumlah += jumlah;
            totalHarga += harga;

            if (statuslu.indexOf('U') === 0) {
                totalHutang += harga;
            } else {
                totalLunas += harga;
            }
        });

        var $wrapper = jQuery(api.table().container());
        $wrapper.find('.js-pj-total-jumlah').html('<strong>' + formatPembelianJasaNominal(totalJumlah, 0) + '</strong>');
        $wrapper.find('.js-pj-total-harga').html('<strong>' + formatPembelianJasaNominal(totalHarga, 2) + '</strong>');
        $wrapper.find('.js-pj-total-lunas').html(formatPembelianJasaNominal(totalLunas, 2));
        $wrapper.find('.js-pj-total-hutang').html('<font color="red">' + formatPembelianJasaNominal(totalHutang, 2) + '</font>');
    }

    function initPembelianJasaDataTable() {
        var tableSel = '#tblPembelianJasaList';
        if (!window.jQuery || !jQuery.fn.DataTable || !jQuery(tableSel).length) {
            return;
        }
        if (jQuery.fn.DataTable.isDataTable(tableSel)) {
            jQuery(tableSel).DataTable().destroy();
        }
        jQuery(tableSel).DataTable({
            deferRender: true,
            processing: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, 250, -1], [10, 25, 50, 100, 250, 'Semua']],
            scrollY: 520,
            scrollX: true,
            scrollCollapse: true,
            order: [],
            language: {
                processing: 'Memproses...',
                lengthMenu: 'Tampilkan _MENU_ baris',
                zeroRecords: 'Data tidak ditemukan',
                info: 'Baris _START_ s/d _END_ dari _TOTAL_',
                infoEmpty: 'Tidak ada data',
                search: 'Cari:',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            },
            footerCallback: function() {
                updatePembelianJasaFooterTotals(this.api());
            }
        });
    }

    if (document.readyState === 'complete') {
        initPembelianJasaDataTable();
    } else {
        window.addEventListener('load', initPembelianJasaDataTable);
    }

    function cetakExcelPembelianJasa() {
        if (window.syncFilterBulanHiddenDates) { window.syncFilterBulanHiddenDates(); }
        var tglAwalEl = document.querySelector('#form-cari-pembelian-jasa input[name="tgl_awal"]');
        var tglAkhirEl = document.querySelector('#form-cari-pembelian-jasa input[name="tgl_akhir"]');
        var tglAwal = tglAwalEl ? tglAwalEl.value : '';
        var tglAkhir = tglAkhirEl ? tglAkhirEl.value : '';
        if (!tglAwal || !tglAkhir) {
            alert('Pilih bulan terlebih dahulu.');
            return;
        }
        var sourceEl = document.getElementById('excel-export-source');
        var idsEl = document.getElementById('excel-export-ids');
        var source = sourceEl ? sourceEl.value : 'tbl_pembelian_jasa';
        var ids = idsEl ? idsEl.value : '';
        var url = '<?php echo site_url('Tbl_pembelian_jasa/excel'); ?>?source=' + encodeURIComponent(source) + '&ids=' + encodeURIComponent(ids) + '&tgl_awal=' + encodeURIComponent(tglAwal) + '&tgl_akhir=' + encodeURIComponent(tglAkhir);
        window.location.href = url;
    }

    (function() {
        function syncPembelianJasaActiveTabInput() {
            var tabInput = document.getElementById('pembelian_jasa_active_tab_input');
            if (!tabInput || !window.jQuery) return;
            jQuery('#pembelian-jasa-main-tabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                var href = jQuery(e.target).attr('href') || '';
                if (href.charAt(0) === '#') {
                    tabInput.value = href.slice(1);
                }
            });
        }
        if (document.readyState === 'complete') {
            syncPembelianJasaActiveTabInput();
        } else {
            window.addEventListener('load', syncPembelianJasaActiveTabInput);
        }
    })();
</script>

<?php if ($pembelian_can_view_verifikasi) : ?>
<?php
$pem_ref_cfg = array(
    'table_sel' => '#tglSPOPFreezeJasaBelumPersediaan',
    'subtabs_content' => '#pembelian-jasa-persediaan-subtabs-content',
    'subtabs_ul' => '#pembelian-jasa-persediaan-subtabs',
    'main_tab_href' => '#tab-pembelian-jasa-verifikasi',
    'main_tabs' => '#pembelian-jasa-main-tabs',
    'main_data_tab_href' => '#tab-pembelian-jasa-data',
    'badge_link' => '#tab-pembelian-jasa-verifikasi-link',
    'session_subtab_key' => 'pem_jasa_persediaan_subtab',
    'subtab_manual_id' => 'pembelian-jasa-persediaan-manual',
    'tabel' => 'tbl_pembelian_jasa',
    'want_jasa' => '1',
);
include dirname(__DIR__) . '/tbl_pembelian/_adminlte310_pembelian_verifikasi_referensi_init.php';
?>
<?php endif; ?>
<script>
(function() {
    function parseBulanToRange(bulanStr) {
        var s = String(bulanStr || '').trim();
        var m = s.match(/^(\d{1,2})[\/\-](\d{4})$/);
        if (!m) return null;
        var month = parseInt(m[1], 10);
        var year = parseInt(m[2], 10);
        if (month < 1 || month > 12 || year < 2000) return null;
        var lastDay = new Date(year, month, 0).getDate();
        function pad(n) { return (n < 10 ? '0' : '') + n; }
        return {
            awal: pad(1) + '-' + pad(month) + '-' + year,
            akhir: pad(lastDay) + '-' + pad(month) + '-' + year,
            label: pad(month) + '/' + year
        };
    }
    function syncHiddenFromBulan() {
        var form = document.getElementById('form-cari-pembelian-jasa');
        if (!form) return null;
        var inpBulan = form.querySelector('input[name="filter_bulan"]');
        var inpAwal = form.querySelector('input[name="tgl_awal"]');
        var inpAkhir = form.querySelector('input[name="tgl_akhir"]');
        if (!inpBulan || !inpAwal || !inpAkhir) return null;
        var range = parseBulanToRange(inpBulan.value);
        if (!range) return null;
        inpAwal.value = range.awal;
        inpAkhir.value = range.akhir;
        return range;
    }
    window.syncFilterBulanHiddenDates = syncHiddenFromBulan;
    var submitTimer = null;
    function submitCariPembelianJasaOtomatis() {
        clearTimeout(submitTimer);
        submitTimer = setTimeout(function() {
            var form = document.getElementById('form-cari-pembelian-jasa');
            if (!form) return;
            if (!syncHiddenFromBulan()) return;
            form.submit();
        }, 350);
    }
    window.submitCariPembelianJasaOtomatis = submitCariPembelianJasaOtomatis;
    function initFilterBulanPicker() {
        var form = document.getElementById('form-cari-pembelian-jasa');
        if (!form || !window.jQuery || !jQuery.fn.datetimepicker) return;
        var $picker = jQuery('#filter_bulan');
        if (!$picker.length) return;
        if ($picker.data('DateTimePicker') || $picker.data('datetimepicker')) {
            try { $picker.datetimepicker('destroy'); } catch (e) {}
        }
        $picker.datetimepicker({
            format: 'MM/YYYY',
            viewMode: 'months',
            minViewMode: 'months',
            useCurrent: false
        });
        syncHiddenFromBulan();
        $picker.off('change.datetimepicker.filterBulan');
        $picker.on('change.datetimepicker.filterBulan', function(e) {
            if (e && e.date) {
                var m = e.date.month() + 1;
                var y = e.date.year();
                var pad = function(n) { return (n < 10 ? '0' : '') + n; };
                form.querySelector('input[name="filter_bulan"]').value = pad(m) + '/' + y;
            }
            submitCariPembelianJasaOtomatis();
        });
        var inp = form.querySelector('input[name="filter_bulan"]');
        if (inp) inp.addEventListener('change', submitCariPembelianJasaOtomatis);
    }
    if (document.readyState === 'complete') initFilterBulanPicker();
    else window.addEventListener('load', initFilterBulanPicker);
})();
</script>
