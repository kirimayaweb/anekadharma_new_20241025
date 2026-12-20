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

    // echo $Get_date_akhir;
    // echo "<br/>";
    // echo "<br/>";

    $excel_export_ids = array();
    if (!empty($Tbl_pembelian_data)) {
        foreach ($Tbl_pembelian_data as $row_export) {
            if (!empty($row_export->id)) {
                $excel_export_ids[] = (int) $row_export->id;
            }
        }
    }
    $excel_export_ids_str = implode(',', $excel_export_ids);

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
        $pembelian_active_tab = 'tab-pembelian-data';
    }
    if (!isset($rekap_kode_barang) || !is_array($rekap_kode_barang)) {
        $rekap_kode_barang = array(
            'jumlah_sudah_kode' => 0,
            'jumlah_belum_kode' => 0,
        );
    }

    $pembelian_main_tabs = array(
        array(
            'tab_id' => 'tab-pembelian-data',
            'link_id' => 'tab-pembelian-data-link',
            'label' => 'Data Pembelian',
            'count' => count($Tbl_pembelian_data),
            'badge_class' => 'badge-secondary',
        ),
    );
    $pembelian_main_tabs[] = array(
        'tab_id' => 'tab-kode-barang',
        'link_id' => 'tab-kode-barang-link',
        'label' => 'Kode Barang',
        'count' => '',
        'badge_class' => 'badge-success',
        'kode_sudah' => 0,
        'kode_belum' => 0,
    );
    if ($pembelian_can_view_verifikasi) {
        $pembelian_main_tabs[] = array(
            'tab_id' => 'tab-pembelian-verifikasi',
            'link_id' => 'tab-pembelian-verifikasi-link',
            'label' => 'Data Verifikasi',
            'count' => (int) $pembelian_count_belum_persediaan,
            'badge_class' => 'badge-warning',
        );
    }

    ?>

        <div class="box box-warning box-solid">

            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">

                        <div class="row align-items-center">
                            <div class="col-md-3" text-align="left">
                                <strong>DATA PEMBELIAN</strong>
                            </div>
                            <div class="col-md-2" text-align="left" align="left">
                                <?php echo anchor(site_url('tbl_pembelian/create'), 'Input Pembelian', 'class="btn btn-danger"'); ?>
                            </div>

                            <div class="col-md-4 d-flex justify-content-center">
                                <?php
                                $action_cari_between_date = site_url('tbl_pembelian/cari_between_date');
                                ?>

                                <?php
                                $__ts_filter_bulan = false;
                                if (!empty($date_awal)) {
                                    $__ts_filter_bulan = strtotime($date_awal);
                                } elseif (!empty($Get_date_awal)) {
                                    $__ts_filter_bulan = strtotime(str_replace('/', '-', $Get_date_awal));
                                }
                                if ($__ts_filter_bulan === false) {
                                    $__ts_filter_bulan = time();
                                }
                                $Get_filter_bulan = date('m/Y', $__ts_filter_bulan);
                                $Get_date_awal_hidden = date('d-m-Y', strtotime(date('Y-m-01', $__ts_filter_bulan)));
                                $Get_date_akhir_hidden = date('d-m-Y', strtotime(date('Y-m-t', $__ts_filter_bulan)));
                                ?>
                                <form id="form-cari-pembelian" action="<?php echo $action_cari_between_date; ?>" method="post" class="mb-0" style="width: 100%; max-width: 360px;">
                                    <input type="hidden" name="pembelian_active_tab" id="pembelian_active_tab_input" value="<?php echo htmlspecialchars($pembelian_active_tab, ENT_QUOTES, 'UTF-8'); ?>" />
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="input-group date" id="filter_bulan" data-target-input="nearest" style="width: 70%; min-width: 168px;">
                                            <input type="text" class="form-control datetimepicker-input" data-target="#filter_bulan" id="filter_bulan_input" name="filter_bulan" value="<?php echo htmlspecialchars($Get_filter_bulan, ENT_QUOTES, 'UTF-8'); ?>" placeholder="MM/YYYY" required autocomplete="off" />
                                            <div class="input-group-append" data-target="#filter_bulan" data-toggle="datetimepicker">
                                                <div class="input-group-text">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="tgl_awal" id="tgl_awal_hidden" value="<?php echo htmlspecialchars($Get_date_awal_hidden, ENT_QUOTES, 'UTF-8'); ?>" />
                                        <input type="hidden" name="tgl_akhir" id="tgl_akhir_hidden" value="<?php echo htmlspecialchars($Get_date_akhir_hidden, ENT_QUOTES, 'UTF-8'); ?>" />
                                        <button type="submit" class="btn btn-danger btn-flat ml-2"><i class="fa fa-sign-in" aria-hidden="true"></i> Cari</button>
                                    </div>
                                </form>
                            </div>

                            <div class="col-md-3 text-right">
                                <input type="hidden" id="excel-export-source" value="tbl_pembelian" />
                                <input type="hidden" id="excel-export-ids" value="<?php echo htmlspecialchars($excel_export_ids_str, ENT_QUOTES, 'UTF-8'); ?>" />
                                <button type="button" class="btn btn-success btn-block" onclick="cetakExcelPembelian(); return false;">
                                    <i class="fa fa-file-excel-o" aria-hidden="true"></i> Cetak ke Excel
                                </button>
                            </div>
                        </div>

                    </div>



                    <div class="card-body">

                        <style type="text/css">
                            #pembelian-main-tabs .nav-link.active {
                                font-weight: 700;
                                border-bottom: 3px solid #dc3545;
                            }
                            #pembelian-persediaan-subtabs .nav-link.active {
                                color: #fff !important;
                                font-weight: 700;
                                background: #0b3d91 !important;
                                border: 2px solid #ffc107 !important;
                            }
                            table.pembelian-persediaan-dt-table tfoot .pem-persediaan-total-row th {
                                background-color: #fff3cd;
                                font-weight: 700;
                                border-top: 2px solid #ffc107;
                            }
                            #modal-pem-isi-jumlah-refered { z-index: 1065 !important; }
                        </style>

                        <ul class="nav nav-tabs mb-3" id="pembelian-main-tabs" role="tablist">
                            <?php foreach ($pembelian_main_tabs as $tab_cfg) :
                                $tab_nav_active = ($pembelian_active_tab === $tab_cfg['tab_id']) ? ' active' : '';
                            ?>
                                <li class="nav-item">
                                    <a class="nav-link<?php echo $tab_nav_active; ?>" id="<?php echo htmlspecialchars($tab_cfg['link_id'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-toggle="tab" href="#<?php echo htmlspecialchars($tab_cfg['tab_id'], ENT_QUOTES, 'UTF-8'); ?>" role="tab">
                                        <?php echo htmlspecialchars($tab_cfg['label'], ENT_QUOTES, 'UTF-8'); ?>
                                        <?php if ($tab_cfg['tab_id'] === 'tab-kode-barang') : ?>
                                            <span class="badge badge-success badge-count ml-1" id="kode-barang-count-sudah"><?php echo (int) $rekap_kode_barang['jumlah_sudah_kode']; ?></span>
                                            <span class="badge badge-danger badge-count ml-1" id="kode-barang-count-belum"><?php echo (int) $rekap_kode_barang['jumlah_belum_kode']; ?></span>
                                        <?php else : ?>
                                        <span class="badge <?php echo htmlspecialchars($tab_cfg['badge_class'], ENT_QUOTES, 'UTF-8'); ?> badge-count ml-1"><?php echo (int) $tab_cfg['count']; ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="tab-content" id="pembelian-main-tabs-content">
                            <div class="tab-pane fade<?php echo ($pembelian_active_tab === 'tab-pembelian-data') ? ' show active' : ''; ?>" id="tab-pembelian-data" role="tabpanel">

                        <div class="pembelian-list-table-hint d-md-none">
                            <i class="fa fa-arrows-alt-h" aria-hidden="true"></i>
                            Geser tabel ke samping untuk melihat semua kolom.
                        </div>
                        <table id="tglSPOPFreeze" class="display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th style="text-align:center" width="10px">No</th>
                                    <th style="text-align:center">Tgl Po</th>
                                    <th style="text-align:center">Spop</th>
                                    <th style="text-align:center">Kategori</th>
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
                                $compare_spop = 0;
                                $compare_uuid_spop = 0;
                                $start = isset($start) ? $start : 0;
                                $Total_per_SPOP = 0;
                                $TOTAL_JUMLAH_BARANG = 0;
                                $TOTAL_LUNAS = 0;
                                $TOTAL_HUTANG = 0;
                                $list_spop_status_lu = "";
                                $x_button = 0;
                                foreach ($Tbl_pembelian_data as $list_data) {

                                    // $list_spop_status_lu = $list_data->statuslu; // untuk cek kondisi di baris terakhir (SPOP)
                                    // if (($compare_spop <> $list_data->spop) and ($start >= 1)) {
                                    if (($compare_uuid_spop <> $list_data->uuid_spop) and ($start >= 1)) {
                                        // Buat 1 baris untuk total dan background = KUNING
                                ?>
                                        <tr class="row-pembelian-subtotal">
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
                                                // echo anchor(site_url('tbl_pembelian/update_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');

                                                // echo anchor(site_url('tbl_pembelian/delete_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">HAPUS</i>', 'class="btn btn-danger btn-xs"');
                                                // }
                                                ?>

                                            </td>
                                            <td><?php echo $compare_spop; ?></td>
                                            <td></td>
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

                                                $result_pengajuan_by_uuid_spop = $this->Tbl_pembelian_pengajuan_bayar_model->get_by_uuid_spop($compare_uuid_spop);

                                                $TOTAL_Nominal_pengajuan = $this->Tbl_pembelian_pengajuan_bayar_model->get_sumNominal_by_uuid_spop($compare_uuid_spop)->total_pengajuan;

                                                if ($result_pengajuan_by_uuid_spop) {
                                                    $startx = 0;
                                                    $total_nominal_pengajuan = 0;
                                                    foreach ($result_pengajuan_by_uuid_spop as $list_data_pengajuan) {
                                                        echo anchor(site_url('tbl_pembelian/cetak_pengajuan_bayar_per_spop/' . $list_data_pengajuan->uuid_pengajuan_bayar), '<i class="fa fa-pencil-square-o" aria-hidden="true">Cetak Pengajuan ' . ++$startx . '</i>', 'class="btn btn-success btn-xs" target="_blank"');

                                                        $total_nominal_pengajuan = $total_nominal_pengajuan + $list_data_pengajuan->nominal_pengajuan;
                                                    }

                                                    if ($TOTAL_Nominal_pengajuan < $Total_per_SPOP) {

                                                        if ($list_spop_status_lu == "Hutang"  or $list_spop_status_lu == "U") {
                                                            echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $compare_uuid_spop . '/pembelian'), '<i class="fa fa-pencil-square-o" aria-hidden="true">Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs"');
                                                        }
                                                    }
                                                } else {

                                                    if ($list_spop_status_lu == "Hutang"  or $list_spop_status_lu == "U") {
                                                        echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $compare_uuid_spop . '/pembelian'), '<i class="fa fa-pencil-square-o" aria-hidden="true">Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs"');
                                                    }
                                                }

                                                $list_spop_status_lu = $list_data->statuslu; // untuk cek kondisi di baris terakhir (SPOP) ==> Ubah status_lu dengan status data record yang baru.

                                                ?>
                                            </td>
                                            <td></td>
                                            <td></td>

                                        </tr>
                                    <?php
                                    }
                                    ?>
                                    <tr class="row-pembelian-data" data-pembelian-id="<?php echo (int) $list_data->id; ?>">
                                        <?php
                                        if ($compare_uuid_spop == $list_data->uuid_spop) {
                                        ?>
                                            <td><?php echo ++$start ?></td>
                                            <td>

                                                <?php

                                                // echo $list_data->spop;


                                                if (($compare_uuid_spop == $list_data->uuid_spop) and $x_button == 1) {
                                                    // echo anchor(site_url('tbl_pembelian/update_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');

                                                    // echo anchor(site_url('tbl_pembelian/delete_per_spop/' . $list_data->spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">HAPUS</i>', 'class="btn btn-danger btn-xs"');
                                                    $x_button_show = 1;
                                                    $x_button = $x_button + 1;

                                                    // echo "jghjghjghhhhh";
                                                } else {
                                                    // echo "oooooooooooo";
                                                    echo date("d M Y", strtotime($list_data->tgl_po));
                                                    echo "<br/>";
                                                    echo anchor(site_url('tbl_pembelian/create_add_uraian_update/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');

                                                    // echo " ";

                                                    // echo anchor(site_url('Tbl_pembelian/delete_per_spop/' . $list_data->uuid_spop), '<i class="fa fa-trash-o" aria-hidden="true">HAPUS SPOP</i>', 'class="btn btn-danger btn-sm" Delete', 'onclick="javasciprt: return confirm(\'Anda Yakin akan Menghapus data SPOP ini?\')"');

                                                }
                                                ?>
                                            </td>
                                            <td><?php echo $list_data->spop; ?></td>
                                            <td align="left"><?php echo isset($list_data->kategori) ? htmlspecialchars($list_data->kategori, ENT_QUOTES, 'UTF-8') : ''; ?></td>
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

                                                echo anchor(site_url('Tbl_pembelian/create_add_uraian_update/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');


                                                // echo " ";

                                                // echo anchor(site_url('Tbl_pembelian/delete_per_spop/' . $list_data->uuid_spop), '<i class="fa fa-trash-o" aria-hidden="true">HAPUS SPOP</i>', 'class="btn btn-danger btn-sm" Delete', 'onclick="javasciprt: return confirm(\'Anda Yakin akan Menghapus data SPOP ini?\')"');


                                                ?>


                                            </td>
                                            <td align="left">
                                                <?php
                                                echo $list_data->spop;
                                                $x_button = $x_button + 1;

                                                // echo "  ";
                                                // if ($list_data->status_spop) {
                                                //     echo anchor(site_url('tbl_pembelian/update_status_per_spop/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">' . $list_data->status_spop . '</i>', 'class="btn btn-success btn-xs"');
                                                // } else {
                                                //     echo anchor(site_url('tbl_pembelian/update_status_per_spop/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">STATUS</i>', 'class="btn btn-danger btn-xs"');
                                                // }

                                                ?>
                                            </td>

                                            <td align="left"><?php echo isset($list_data->kategori) ? htmlspecialchars($list_data->kategori, ENT_QUOTES, 'UTF-8') : ''; ?></td>

                                            <td align="center"><?php echo $list_data->nmrfakturkwitansi; ?></td>

                                            <td align="left"><?php echo $list_data->supplier_nama; ?></td>

                                        <?php
                                        }
                                        ?>



                                        <td align="center"><?php echo $list_data->kode_barang; ?></td>
                                        <td align="left"><?php echo $list_data->uraian; ?></td>
                                        <td align="right">
                                            <?php
                                            echo nominal($list_data->jumlah);
                                            $TOTAL_JUMLAH_BARANG = $TOTAL_JUMLAH_BARANG + $list_data->jumlah;
                                            ?>
                                            </td>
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

                                <?php if (!empty($Tbl_pembelian_data)) { ?>
                                <!-- TOTAL SPOP AKHIR -->
                                <tr class="row-pembelian-subtotal">
                                    <td><?php echo ++$start ?></td>
                                    <td>
                                        <?php
                                        // if ($x_button == 1) {
                                        //     echo anchor(site_url('tbl_pembelian/update_per_spop/' . $compare_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH</i>', 'class="btn btn-warning btn-xs"');

                                        //     echo anchor(site_url('tbl_pembelian/delete_per_spop/' . $compare_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">HAPUS</i>', 'class="btn btn-danger btn-xs"');
                                        // }
                                        ?>
                                    </td>
                                    <!-- <td></td> -->
                                    <!-- <td></td> -->
                                    <td><?php echo $compare_spop; ?></td>
                                    <td></td>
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
                                        // if ($list_spop_status_lu == "U") {
                                        //     echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $compare_uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs"');
                                        // }


                                        $result_pengajuan_by_uuid_spop = $this->Tbl_pembelian_pengajuan_bayar_model->get_by_uuid_spop($compare_uuid_spop);

                                        $TOTAL_Nominal_pengajuan = $this->Tbl_pembelian_pengajuan_bayar_model->get_sumNominal_by_uuid_spop($compare_uuid_spop)->total_pengajuan;

                                        if ($result_pengajuan_by_uuid_spop) {
                                            $startx = 0;
                                            $total_nominal_pengajuan = 0;
                                            foreach ($result_pengajuan_by_uuid_spop as $list_data_pengajuan) {
                                                // echo $list_data_pengajuan->uuid_pengajuan_bayar;
                                                echo anchor(site_url('tbl_pembelian/cetak_pengajuan_bayar_per_spop/' . $list_data_pengajuan->uuid_pengajuan_bayar), '<i class="fa fa-pencil-square-o" aria-hidden="true">Cetak Pengajuan ' . ++$startx . '</i>', 'class="btn btn-success btn-xs" target="_blank"');

                                                $total_nominal_pengajuan = $total_nominal_pengajuan + $list_data_pengajuan->nominal_pengajuan;
                                            }
                                            // echo $TOTAL_Nominal_pengajuan;
                                            // echo " : ";
                                            // echo $Total_per_SPOP;
                                            // echo " : ";
                                            if ($TOTAL_Nominal_pengajuan < $Total_per_SPOP) {
                                                if ($list_spop_status_lu == "Hutang"  or $list_spop_status_lu == "U") {
                                                    echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $compare_uuid_spop . '/pembelian'), '<i class="fa fa-pencil-square-o" aria-hidden="true">Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs"');
                                                }
                                            }
                                        } else {
                                            // if ($total_nominal_pengajuan < $Total_per_SPOP) {


                                            if ($list_spop_status_lu == "Hutang"  or $list_spop_status_lu == "U") {

                                                echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $compare_uuid_spop . '/pembelian'), '<i class="fa fa-pencil-square-o" aria-hidden="true">Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs"');
                                            }

                                            // }else{
                                            //     echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $compare_uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs" disabled');
                                            // }

                                        }


                                        ?>
                                    </td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <?php } ?>
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right">


                                    <?php
                                        // echo nominal($TOTAL_LUNAS);
                                        echo number_format($TOTAL_JUMLAH_BARANG, 0, ',', '.');
                                        ?>

                                </th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right">TOTAL LUNAS</th>
                                    <th style="text-align:right">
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
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right"><?php echo "<font color='red'>TOTAL HUTANG</font>"; ?></th>
                                    <th style="text-align:right">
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
                            <div class="tab-pane fade<?php echo ($pembelian_active_tab === 'tab-pembelian-verifikasi') ? ' show active' : ''; ?>" id="tab-pembelian-verifikasi" role="tabpanel">
                                <div class="alert alert-warning py-2 px-3 small mb-3">
                                    <strong>Verifikasi Persediaan Pembelian</strong> — sub-tab:
                                    <strong>Belum Terverifikasi</strong> (<code>verified_persediaan</code> kosong),
                                    <strong>Terverifikasi Manual</strong> (<code>refered manual</code>),
                                    <strong>Verifikasi Otomatis</strong> (<code>refered</code>).
                                    Klik <strong>Referensi</strong> untuk hubungkan ke persediaan bulan filter (menambah <code>beli</code> &amp; <code>total_10</code>).
                                    <?php
                                    if (!empty($pembelian_verified_sync) && is_array($pembelian_verified_sync) && !empty($pembelian_verified_sync['ok'])) {
                                        echo ' <span class="text-muted">Sync otomatis: refered='
                                            . (int) (isset($pembelian_verified_sync['refered']) ? $pembelian_verified_sync['refered'] : 0)
                                            . ', belum='
                                            . (int) (isset($pembelian_verified_sync['belum']) ? $pembelian_verified_sync['belum'] : 0)
                                            . '.</span>';
                                    }
                                    ?>
                                </div>
                                <?php
                                $pembelian_verifikasi_ns = 'pembelian';
                                $pembelian_table_prefix = '';
                                include __DIR__ . '/_adminlte310_tbl_pembelian_verifikasi_persediaan_fragment.php';
                                ?>
                            </div>
                            <?php endif; ?>
                            <div class="tab-pane fade<?php echo ($pembelian_active_tab === 'tab-kode-barang') ? ' show active' : ''; ?>" id="tab-kode-barang" role="tabpanel">
                                <div id="kode-barang-loading" class="text-center py-4 text-muted" style="display:none;">
                                    <i class="fa fa-spinner fa-spin fa-2x"></i>
                                    <div class="mt-2">Memuat daftar kode barang...</div>
                                </div>
                                <div class="pembelian-list-table-hint d-md-none">
                                    <i class="fa fa-arrows-alt-h" aria-hidden="true"></i>
                                    Geser tabel ke samping untuk melihat barcode dan QR Code.
                                </div>
                                <table id="tbl-kode-barang" class="display nowrap" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Nomor</th>
                                            <th class="text-center">Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Satuan</th>
                                            <th class="text-center">Kode Barcode</th>
                                            <th class="text-center">QR Code</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
        </div>
    </section>

<?php if ($pembelian_can_view_verifikasi) : ?>
<?php include __DIR__ . '/_adminlte310_pembelian_verifikasi_referensi_modals.php'; ?>
<?php endif; ?>

<div class="modal fade" id="modal-detail-kode-barang" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-barcode mr-2"></i>Detail Barang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="kode-barang-detail-row-key">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nama Barang</label>
                        <input type="text" id="kode-barang-detail-nama" class="form-control" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Satuan</label>
                        <input type="text" id="kode-barang-detail-satuan" class="form-control" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Kode</label>
                        <input type="text" id="kode-barang-detail-kode" class="form-control" maxlength="128" autocomplete="off">
                    </div>
                </div>
                <div class="row" id="kode-barang-detail-preview-row" style="display:none;">
                    <div class="col-md-6 text-center">
                        <label>Barcode</label>
                        <div id="kode-barang-detail-barcode" class="border rounded p-2 bg-white" style="display:none;"></div>
                    </div>
                    <div class="col-md-6 text-center">
                        <label>QR Code</label>
                        <div id="kode-barang-detail-qrcode" class="border rounded p-2 bg-white" style="display:none;"></div>
                    </div>
                </div>
                <hr>
                <div class="pembelian-scan-card">
                    <label for="kode-barang-detail-kode-scan" class="mb-2 font-weight-bold">
                        <i class="fa fa-barcode mr-1"></i> Scan Barcode / QR Code
                    </label>
                    <div class="input-group">
                        <input type="text" id="kode-barang-detail-kode-scan" class="form-control" placeholder="Pindai atau ketik kode barang" autocomplete="off" maxlength="128">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" id="kode-barang-scan-cari">Cari</button>
                            <button type="button" class="btn btn-outline-primary" id="kode-barang-start-camera"><i class="fa fa-camera mr-1"></i> Kamera</button>
                        </div>
                    </div>
                    <small id="kode-barang-camera-status" class="form-text text-muted" aria-live="polite">Arahkan kamera ke kode atau masukkan kode barang.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success" id="kode-barang-save"><i class="fa fa-save mr-1"></i>Update Kode</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade pembelian-camera-modal" id="kode-barang-camera-modal" tabindex="-1" role="dialog" aria-labelledby="kode-barang-camera-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kode-barang-camera-modal-title">Scan Barcode / QR Code</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup kamera"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label for="kode-barang-camera-facing" class="small mb-1">Sumber kamera</label>
                    <select id="kode-barang-camera-facing" class="form-control form-control-sm">
                        <option value="environment" selected>Kamera belakang</option>
                        <option value="user">Kamera depan</option>
                    </select>
                </div>
                <small id="kode-barang-camera-modal-status" class="form-text text-muted">Arahkan kamera ke kode atau masukkan kode barang.</small>
                <div id="kode-barang-camera-panel" class="pembelian-camera-panel" style="display:none;">
                    <div class="pembelian-camera-toolbar">
                        <span class="pembelian-camera-instruction">Posisikan barcode atau QR di dalam kotak</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-light" id="kode-barang-camera-flash" aria-pressed="false" style="display:none;">Nyalakan flash</button>
                            <button type="button" class="btn btn-sm btn-light" id="kode-barang-stop-camera">Tutup kamera</button>
                            <button type="button" class="btn btn-sm btn-light" id="kode-barang-camera-fullscreen">Fullscreen</button>
                        </div>
                    </div>
                    <div class="pembelian-camera-viewport">
                        <video id="kode-barang-camera-video" autoplay muted playsinline></video>
                        <div class="pembelian-camera-guide" aria-hidden="true"></div>
                        <div class="pembelian-camera-guide-text" aria-hidden="true">Silahkan scan barcode atau QR code di dalam kotak kuning</div>
                        <div class="kode-barang-fullscreen-controls">
                            <button type="button" class="btn btn-light btn-sm" id="kode-barang-exit-fullscreen">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-preview-kode-barang" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="preview-kode-barang-title">Preview Kode</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body text-center bg-light">
                <img id="preview-kode-barang-image" alt="Preview kode" style="max-width:100%; max-height:70vh; width:auto; height:auto;">
            </div>
            <div class="modal-footer">
                <a id="preview-kode-barang-download" class="btn btn-success" download="kode-barang.svg"><i class="fa fa-download mr-1"></i>Download SVG</a>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

</div>

<link rel="stylesheet" href="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/css/jquery.dataTables.min.css">
<style type="text/css">
    div.dataTables_wrapper {
        width: 100%;
        margin: 0 auto;
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        body.purchase-list-page {
            background: #eef3fa;
        }

        body.purchase-list-page .content-wrapper {
            background:
                radial-gradient(circle at 90% 2%, rgba(198, 220, 255, 0.42), transparent 25rem),
                linear-gradient(180deg, #f5f8fd 0%, #edf2f9 100%);
        }

        body.purchase-list-page .content-header {
            display: none;
        }

        body.purchase-list-page section.content {
            padding: 12px 10px 24px;
        }

        body.purchase-list-page section.content > .box {
            margin-bottom: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
        }

        body.purchase-list-page section.content > .box > .col-md-12 {
            padding-right: 0;
            padding-left: 0;
        }

        body.purchase-list-page .card-primary {
            overflow: hidden;
            border: 0;
            border-radius: 16px;
            box-shadow: 0 9px 24px rgba(27, 55, 92, 0.1);
        }

        body.purchase-list-page .card-primary > .card-header {
            padding: 14px;
            color: #fff;
            background: linear-gradient(135deg, #347bc8 0%, #245a9f 100%);
        }

        body.purchase-list-page .card-primary > .card-header > .row {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-right: 0;
            margin-left: 0;
        }

        body.purchase-list-page .card-primary > .card-header > .row > [class*="col-"] {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            padding: 0;
            text-align: left !important;
        }

        body.purchase-list-page .card-primary > .card-header strong {
            display: block;
            font-size: 17px;
            letter-spacing: 0.3px;
        }

        body.purchase-list-page .card-primary > .card-header .btn {
            min-height: 44px;
            border-radius: 10px;
            font-weight: 700;
        }

        body.purchase-list-page #form-cari-pembelian {
            max-width: none !important;
        }

        body.purchase-list-page #form-cari-pembelian > .d-flex {
            justify-content: stretch !important;
            gap: 8px;
        }

        body.purchase-list-page #filter_bulan {
            flex: 1 1 auto;
            width: auto !important;
            min-width: 0 !important;
        }

        body.purchase-list-page #filter_bulan_input {
            min-height: 44px;
            border-radius: 9px 0 0 9px;
        }

        body.purchase-list-page #form-cari-pembelian .input-group-text {
            min-height: 44px;
            border-radius: 0 9px 9px 0;
        }

        body.purchase-list-page #form-cari-pembelian button {
            min-width: 82px;
            min-height: 44px;
            margin-left: 0 !important;
            border-radius: 9px;
            font-weight: 700;
        }

        body.purchase-list-page .card-primary > .card-header .btn-block {
            width: 100%;
        }

        body.purchase-list-page .card-primary > .card-body {
            padding: 12px;
            background: #fff;
        }

        body.purchase-list-page #pembelian-main-tabs,
        body.purchase-list-page #pembelian-persediaan-subtabs {
            display: flex;
            max-width: 100%;
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
        }

        body.purchase-list-page #pembelian-main-tabs .nav-link,
        body.purchase-list-page #pembelian-persediaan-subtabs .nav-link {
            min-height: 42px;
            padding: 10px 12px;
            border-radius: 10px 10px 0 0;
            white-space: nowrap;
        }

        body.purchase-list-page .tab-content,
        body.purchase-list-page .tab-pane {
            min-width: 0;
        }

        body.purchase-list-page .pembelian-list-table-hint {
            margin: 0 0 8px;
            color: #6a7e98;
            font-size: 12px;
            line-height: 1.45;
        }

        body.purchase-list-page .pembelian-list-table-hint i {
            margin-right: 4px;
            color: #4a78b6;
        }

        body.purchase-list-page .dataTables_wrapper {
            width: 100%;
            max-width: 100%;
        }

        body.purchase-list-page .dataTables_wrapper > .row {
            margin-right: 0;
            margin-left: 0;
            gap: 8px;
        }

        body.purchase-list-page .dataTables_wrapper > .row > [class*="col-"] {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            padding-right: 0;
            padding-left: 0;
        }

        body.purchase-list-page .dataTables_length,
        body.purchase-list-page .dataTables_filter,
        body.purchase-list-page .dataTables_info,
        body.purchase-list-page .dataTables_paginate {
            float: none !important;
            width: 100%;
            margin: 0 0 10px !important;
            text-align: left !important;
        }

        body.purchase-list-page .dataTables_length label {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0;
        }

        body.purchase-list-page .dataTables_length select {
            min-height: 40px;
            border: 1px solid #d5deea;
            border-radius: 9px;
        }

        body.purchase-list-page .dataTables_filter label {
            display: block;
            margin: 0;
            font-weight: 600;
        }

        body.purchase-list-page .dataTables_filter input {
            display: block;
            width: 100% !important;
            min-height: 42px;
            margin: 5px 0 0 !important;
            border: 1px solid #d5deea;
            border-radius: 10px;
            box-sizing: border-box;
        }

        body.purchase-list-page .dataTables_scroll {
            max-width: 100%;
            overflow: hidden;
            border: 1px solid #dfe7f1;
            border-radius: 12px;
            background: #fff;
        }

        body.purchase-list-page .dataTables_scrollHead,
        body.purchase-list-page .dataTables_scrollFoot {
            overflow: hidden !important;
        }

        body.purchase-list-page .dataTables_scrollBody {
            height: auto !important;
            max-height: 55vh !important;
            overflow: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        body.purchase-list-page table.dataTable {
            margin: 0 !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        body.purchase-list-page table.dataTable thead th {
            padding: 11px 12px !important;
            border-bottom: 2px solid #4f80c5;
            background: linear-gradient(180deg, #f1f6fd 0%, #e2ebf7 100%);
            color: #294668;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        body.purchase-list-page table.dataTable tbody td,
        body.purchase-list-page table.dataTable tfoot th {
            padding: 10px 12px !important;
            border-top: 1px solid #edf1f6;
            color: #34445c;
            font-size: 12px;
            vertical-align: middle;
            white-space: nowrap;
        }

        body.purchase-list-page #tglSPOPFreeze tbody tr.row-pembelian-subtotal td {
            background: #fff8df;
            font-weight: 700;
        }

        body.purchase-list-page #tglSPOPFreeze tbody td:nth-child(2) a {
            display: inline-flex;
            min-height: 34px;
            align-items: center;
            justify-content: center;
            margin-top: 4px;
            padding: 5px 10px;
            border-radius: 8px;
            font-weight: 700;
        }

        body.purchase-list-page .dataTables_paginate {
            overflow-x: auto;
            white-space: nowrap;
        }

        body.purchase-list-page .dataTables_paginate .paginate_button {
            min-width: 36px;
            min-height: 36px;
            margin: 2px;
            border-radius: 8px !important;
        }

        body.purchase-list-page .btn-cetak-excel-pembelian-persediaan-section {
            width: 100%;
            min-height: 42px;
            border-radius: 9px;
            font-weight: 700;
        }

        body.purchase-list-page .alert {
            line-height: 1.55;
        }

        body.purchase-list-page .main-footer {
            padding: 14px 12px;
            font-size: 12px;
        }
    }
</style>


<script>
    /**
     * Ambil id tbl_pembelian dari baris yang tampil di DataTable (urutan sort + filter search sama seperti layar).
     */
    function kumpulkanIdPembelianDariDataTable() {
        var ids = [];
        if (!window.jQuery || !jQuery.fn.DataTable || !jQuery.fn.DataTable.isDataTable('#tglSPOPFreeze')) {
            return ids;
        }
        var table = jQuery('#tglSPOPFreeze').DataTable();
        table.rows({ search: 'applied', order: 'applied' }).every(function() {
            var node = this.node();
            if (!node) {
                return;
            }
            var rawId = node.getAttribute('data-pembelian-id');
            if (!rawId) {
                return;
            }
            var id = parseInt(rawId, 10);
            if (!isNaN(id) && id > 0) {
                ids.push(id);
            }
        });
        return ids;
    }

    function cetakExcelPembelian() {
        if (window.syncFilterBulanHiddenDates) { window.syncFilterBulanHiddenDates(); }
        var tglAwalEl = document.querySelector('#form-cari-pembelian input[name="tgl_awal"]');
        var tglAkhirEl = document.querySelector('#form-cari-pembelian input[name="tgl_akhir"]');
        var tglAwal = tglAwalEl ? tglAwalEl.value : '';
        var tglAkhir = tglAkhirEl ? tglAkhirEl.value : '';
        if (!tglAwal || !tglAkhir) {
            alert('Pilih bulan terlebih dahulu.');
            return;
        }

        var ids = kumpulkanIdPembelianDariDataTable();
        if (!ids.length) {
            var idsEl = document.getElementById('excel-export-ids');
            if (idsEl && idsEl.value) {
                ids = idsEl.value.split(',').map(function(v) {
                    return parseInt(v, 10);
                }).filter(function(v) {
                    return !isNaN(v) && v > 0;
                });
            }
        }

        if (!ids.length) {
            alert('Tidak ada data pembelian untuk diekspor. Periksa filter/search DataTable atau rentang tanggal.');
            return;
        }

        var sourceEl = document.getElementById('excel-export-source');
        var source = sourceEl ? sourceEl.value : 'tbl_pembelian';
        var url = '<?php echo site_url('Tbl_pembelian/excel'); ?>'
            + '?source=' + encodeURIComponent(source)
            + '&from_datatable=1'
            + '&ids=' + encodeURIComponent(ids.join(','))
            + '&tgl_awal=' + encodeURIComponent(tglAwal)
            + '&tgl_akhir=' + encodeURIComponent(tglAkhir);
        window.location.href = url;
    }

    (function() {
        function syncPembelianActiveTabInput() {
            var tabInput = document.getElementById('pembelian_active_tab_input');
            if (!tabInput || !window.jQuery) return;
            jQuery('#pembelian-main-tabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                var href = jQuery(e.target).attr('href') || '';
                if (href.charAt(0) === '#') {
                    tabInput.value = href.slice(1);
                }
            });
        }
        if (document.readyState === 'complete') {
            syncPembelianActiveTabInput();
        } else {
            window.addEventListener('load', syncPembelianActiveTabInput);
        }
    })();
</script>

<script>
(function() {
    function parseBulanToRange(bulanStr) {
        var s = String(bulanStr || '').trim();
        var m = s.match(/^(\d{1,2})[\/\-](\d{4})$/);
        if (!m) {
            return null;
        }
        var month = parseInt(m[1], 10);
        var year = parseInt(m[2], 10);
        if (month < 1 || month > 12 || year < 2000) {
            return null;
        }
        var lastDay = new Date(year, month, 0).getDate();
        function pad(n) { return (n < 10 ? '0' : '') + n; }
        return {
            awal: pad(1) + '-' + pad(month) + '-' + year,
            akhir: pad(lastDay) + '-' + pad(month) + '-' + year,
            label: pad(month) + '/' + year
        };
    }

    function syncHiddenFromBulan() {
        var form = document.getElementById('form-cari-pembelian');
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
    function submitCariPembelianOtomatis() {
        clearTimeout(submitTimer);
        submitTimer = setTimeout(function() {
            var form = document.getElementById('form-cari-pembelian');
            if (!form) return;
            if (!syncHiddenFromBulan()) return;
            form.submit();
        }, 350);
    }
    window.submitCariPembelianOtomatis = submitCariPembelianOtomatis;

    function initFilterBulanPicker() {
        var form = document.getElementById('form-cari-pembelian');
        if (!form || !window.jQuery || !jQuery.fn.datetimepicker) {
            return;
        }
        var $picker = jQuery('#filter_bulan');
        if (!$picker.length) return;

        if ($picker.data('DateTimePicker') || $picker.data('datetimepicker')) {
            try { $picker.datetimepicker('destroy'); } catch (e) {}
        }

        $picker.datetimepicker({
            format: 'MM/YYYY',
            viewMode: 'months',
            minViewMode: 'months',
            useCurrent: false,
            icons: {
                time: 'far fa-clock',
                date: 'far fa-calendar',
                up: 'fas fa-arrow-up',
                down: 'fas fa-arrow-down',
                previous: 'fas fa-chevron-left',
                next: 'fas fa-chevron-right',
                today: 'fas fa-calendar-check',
                clear: 'far fa-trash-alt',
                close: 'far fa-times-circle'
            }
        });

        syncHiddenFromBulan();

        $picker.off('change.datetimepicker.filterBulan hide.datetimepicker.filterBulan');
        $picker.on('change.datetimepicker.filterBulan', function(e) {
            if (e && e.date) {
                var m = e.date.month() + 1;
                var y = e.date.year();
                var pad = function(n) { return (n < 10 ? '0' : '') + n; };
                form.querySelector('input[name="filter_bulan"]').value = pad(m) + '/' + y;
            }
            submitCariPembelianOtomatis();
        });

        var inp = form.querySelector('input[name="filter_bulan"]');
        if (inp) {
            inp.addEventListener('change', submitCariPembelianOtomatis);
        }
    }

    if (document.readyState === 'complete') {
        initFilterBulanPicker();
    } else {
        window.addEventListener('load', initFilterBulanPicker);
    }
})();
</script>
<?php if ($pembelian_can_view_verifikasi) : ?>
<?php include __DIR__ . '/_adminlte310_pembelian_verifikasi_referensi_init.php'; ?>
<?php endif; ?>
<style type="text/css">
    #tbl-kode-barang img.kode-barang-thumb { width: 92px; max-height: 58px; object-fit: contain; cursor: zoom-in; }
    #tbl-kode-barang td { vertical-align: middle !important; }
    #tab-kode-barang { min-width: 0; overflow: visible; }
    #tab-kode-barang .dataTables_wrapper,
    #tab-kode-barang .dataTables_scroll,
    #tab-kode-barang .dataTables_scrollBody {
        max-width: 100%;
    }
    #tab-kode-barang .dataTables_scroll {
        width: 100%;
    }
    #tab-kode-barang .dataTables_scrollBody {
        overflow-x: auto !important;
        overflow-y: visible;
        -webkit-overflow-scrolling: touch;
        touch-action: pan-x pan-y;
    }
    #tbl-kode-barang th:nth-child(1),
    #tbl-kode-barang td:nth-child(1),
    #tbl-kode-barang th:nth-child(2),
    #tbl-kode-barang td:nth-child(2) {
        position: static;
        z-index: auto;
        background: transparent;
    }
    #kode-barang-detail-barcode img, #kode-barang-detail-qrcode img { max-width: 100%; max-height: 150px; }
    #tbl-kode-barang .kode-barang-edit { min-width: 78px; }
    .pembelian-scan-card {
        padding: 1rem;
        border: 1px solid #dbe5f0;
        border-radius: 0.85rem;
        background: linear-gradient(145deg, #f8fbff, #eef5ff);
        box-shadow: 0 8px 20px rgba(28, 57, 91, 0.08);
    }
    .pembelian-scan-card .input-group { flex-wrap: nowrap; }
    .pembelian-scan-card .form-control { min-width: 0; height: 42px; }
    .pembelian-scan-card .input-group-append { display: flex; }
    .pembelian-scan-card .btn { white-space: nowrap; }
    .pembelian-camera-modal { z-index: 1065; }
    .pembelian-camera-modal .modal-dialog {
        width: calc(100% - 1rem);
        max-width: min(98vw, 1600px);
        height: calc(100dvh - 1rem);
        margin: 0.5rem auto;
    }
    .pembelian-camera-modal .modal-content {
        display: flex;
        flex-direction: column;
        height: 100%;
        border: 0;
        border-radius: 0.75rem;
    }
    .pembelian-camera-modal .modal-body {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        min-height: 0;
        overflow: hidden;
        padding: 0.75rem;
    }
    .pembelian-camera-panel {
        margin-top: 0.75rem;
        padding: 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.7rem;
        background: #111827;
        color: #fff;
    }
    #kode-barang-camera-panel.is-open {
        display: flex !important;
        flex: 1 1 auto;
        flex-direction: column;
        min-height: 0;
        margin-top: 0.5rem;
    }
    .pembelian-camera-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }
    .pembelian-camera-instruction { font-size: 0.75rem; font-weight: 600; }
    .pembelian-camera-toolbar > div { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 0.35rem; }
    .pembelian-camera-viewport {
        position: relative;
        width: 100%;
        height: 320px;
        max-height: 55vh;
        min-height: 220px;
        overflow: hidden;
        border-radius: 0.45rem;
        background: #000;
    }
    .pembelian-camera-viewport video {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        background: #000;
    }
    .pembelian-camera-guide {
        position: absolute;
        z-index: 2;
        top: 50%;
        left: 8%;
        width: 84%;
        height: 38%;
        transform: translateY(-50%);
        border: 2px solid #d9f36a;
        border-radius: 12px;
        box-shadow: 0 0 0 999px rgba(0, 0, 0, 0.16);
        pointer-events: none;
    }
    .pembelian-camera-guide-text {
        position: absolute;
        z-index: 4;
        top: 8px;
        left: 50%;
        width: max-content;
        max-width: calc(100% - 20px);
        transform: translateX(-50%);
        padding: 4px 8px;
        border-radius: 6px;
        background: rgba(17, 24, 39, 0.58);
        color: rgba(255, 255, 255, 0.78);
        font-size: 10px;
        line-height: 1.25;
        text-align: center;
        pointer-events: none;
    }
    .kode-barang-fullscreen-controls {
        display: none;
    }
    #kode-barang-camera-panel:fullscreen {
        position: fixed;
        inset: 0;
        z-index: 20000;
        display: flex !important;
        flex-direction: column;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: #000;
    }
    #kode-barang-camera-panel:fullscreen .pembelian-camera-viewport {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        max-height: none;
        min-height: 0;
        border-radius: 0;
    }
    #kode-barang-camera-panel:fullscreen .pembelian-camera-toolbar {
        display: none;
    }
    #kode-barang-camera-panel:fullscreen .pembelian-camera-guide {
        height: 38%;
        border: 3px solid #d9f36a;
        box-shadow: 0 0 0 999px rgba(0, 0, 0, 0.20);
    }
    #kode-barang-camera-panel:fullscreen .pembelian-camera-guide-text {
        top: max(12px, env(safe-area-inset-top));
    }
    #kode-barang-camera-panel:fullscreen .kode-barang-fullscreen-controls {
        position: absolute;
        z-index: 6;
        bottom: max(18px, env(safe-area-inset-bottom));
        left: 50%;
        display: block;
        transform: translateX(-50%);
    }
    #kode-barang-camera-panel:fullscreen #kode-barang-exit-fullscreen {
        min-height: 42px;
        padding: 8px 16px;
        border: 1px solid rgba(255, 255, 255, 0.45);
        background: rgba(17, 24, 39, 0.82);
        color: #fff;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
    }
    @media (max-width: 767.98px) {
        #tab-kode-barang .dataTables_wrapper {
            width: 100%;
            max-width: calc(100vw - 24px);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        #tab-kode-barang table.dataTable {
            min-width: 680px;
            width: 680px !important;
        }
        #tbl-kode-barang th,
        #tbl-kode-barang td {
            white-space: nowrap;
            padding: 4px 6px !important;
            font-size: 11px;
        }
        #tbl-kode-barang .kode-barang-edit {
            min-width: 0;
            height: 24px;
            padding: 2px 6px;
            font-size: 10px;
            line-height: 18px;
        }
        #tbl-kode-barang img.kode-barang-thumb {
            width: 72px;
            max-height: 44px;
        }
        .pembelian-scan-card { padding: 0.85rem; border-radius: 13px; }
        .pembelian-scan-card .input-group { flex-wrap: wrap; }
        .pembelian-scan-card .input-group > .form-control { flex: 1 1 100%; width: 100%; border-radius: 0.35rem; }
        .pembelian-scan-card .input-group-append { width: 100%; margin-top: 0.5rem; gap: 0.35rem; }
        .pembelian-scan-card .input-group-append .btn { flex: 1 1 auto; min-height: 44px; }
        .pembelian-camera-modal .modal-dialog { width: 100%; height: 100vh; height: 100dvh; margin: 0; }
        .pembelian-camera-modal .modal-content { border-radius: 0; }
        .pembelian-camera-viewport { height: 250px; max-height: 45vh; min-height: 190px; }
    }
</style>
<script>
(function() {
    var $ = window.jQuery;
    if (!$) return;

    var listUrl = <?php echo json_encode(site_url('Tbl_pembelian/daftar_kode_barang_ajax')); ?>;
    var updateUrl = <?php echo json_encode(site_url('Tbl_pembelian/update_kode_barang_list_ajax')); ?>;
    var previewUrl = <?php echo json_encode(site_url('Tbl_pembelian/barcode_barang_preview_ajax')); ?>;
    var kodeTable = null;
    var kodeLoaded = false;
    var previewMap = {};
    var zxingPromise = null;
    var zxingReader = null;
    var zxingControls = null;

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function rowKey(nama, satuan) {
        return String(nama || '') + '\u0001' + String(satuan || '');
    }

    function svgDataUrl(base64) {
        return 'data:image/svg+xml;base64,' + base64;
    }

    function updateKodeBarangCounts(summary) {
        if (!summary) return;
        $('#kode-barang-count-sudah').text(parseInt(summary.sudah || 0, 10));
        $('#kode-barang-count-belum').text(parseInt(summary.belum || 0, 10));
    }

    function loadPreviewForRow(row) {
        if (!row.kode_barang) {
            return Promise.resolve(null);
        }
        var key = row.kode_barang + '|' + row.nama_barang;
        if (previewMap[key]) return Promise.resolve(previewMap[key]);
        return $.ajax({
            url: previewUrl,
            type: 'POST',
            dataType: 'json',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: {kode_barang: row.kode_barang, nama_barang: row.nama_barang}
        }).then(function(response) {
            if (response && response.success) {
                previewMap[key] = response;
                return response;
            }
            return null;
        });
    }

    function openSvgPreview(base64, title, downloadName) {
        var url = svgDataUrl(base64);
        $('#preview-kode-barang-title').text(title);
        $('#preview-kode-barang-image').attr('src', url);
        $('#preview-kode-barang-download').attr('href', url).attr('download', downloadName);
        $('#modal-preview-kode-barang').modal('show');
    }

    function loadKodeBarangTable() {
        if (kodeLoaded) return;
        kodeLoaded = true;
        $('#kode-barang-loading').show();
        $('#tbl-kode-barang').hide();

        $.ajax({
            url: listUrl,
            type: 'POST',
            dataType: 'json',
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        }).done(function(response) {
            if (!response || !response.success) {
                kodeLoaded = false;
                $('#kode-barang-loading').html('<span class="text-danger">' + escapeHtml(response && response.message ? response.message : 'Daftar gagal dimuat.') + '</span>');
                return;
            }
            updateKodeBarangCounts(response.summary);
            var rows = response.data || [];
            var tableBody = $('#tbl-kode-barang tbody');
            tableBody.empty();
            rows.forEach(function(row) {
                var key = rowKey(row.nama_barang, row.satuan);
                var barcodeImg = row.kode_barang
                    ? '<img class="kode-barang-thumb kode-barang-barcode" data-key="' + escapeHtml(key) + '" data-kind="barcode" alt="Barcode">'
                    : '<span class="text-muted">-</span>';
                var qrImg = row.kode_barang
                    ? '<img class="kode-barang-thumb kode-barang-qrcode" data-key="' + escapeHtml(key) + '" data-kind="qrcode" alt="QR Code">'
                    : '<span class="text-muted">-</span>';
                var buttonClass = row.kode_barang ? 'btn-success' : 'btn-danger';
                var buttonText = row.kode_barang ? 'Ubah' : 'Setting Kode';
                tableBody.append(
                    '<tr data-row-key="' + escapeHtml(key) + '">' +
                    '<td class="text-center">' + row.nomor + '</td>' +
                    '<td class="text-center">' +
                        '<div>' + escapeHtml(row.kode_barang || '') + '</div>' +
                        '<button type="button" class="btn ' + buttonClass + ' btn-sm kode-barang-edit mt-1" data-nama="' + escapeHtml(row.nama_barang) + '" data-satuan="' + escapeHtml(row.satuan) + '" data-kode="' + escapeHtml(row.kode_barang || '') + '">' + buttonText + '</button>' +
                    '</td>' +
                    '<td>' + escapeHtml(row.nama_barang) + '</td>' +
                    '<td>' + escapeHtml(row.satuan) + '</td>' +
                    '<td class="text-center">' + barcodeImg + '</td>' +
                    '<td class="text-center">' + qrImg + '</td>' +
                    '</tr>'
                );
            });
            $('#kode-barang-loading').hide();
            $('#tbl-kode-barang').show();
            if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#tbl-kode-barang')) {
                kodeTable = $('#tbl-kode-barang').DataTable({
                    pageLength: 25,
                    lengthMenu: [10, 25, 50, 100],
                    order: [[0, 'asc']],
                    scrollX: true,
                    scrollY: false,
                    scrollCollapse: true,
                    autoWidth: false,
                    language: {
                        search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan',
                        paginate: {first:'Pertama', last:'Terakhir', next:'Selanjutnya', previous:'Sebelumnya'}
                    }
                });
            } else {
                kodeTable = $('#tbl-kode-barang').DataTable();
                kodeTable.draw(false);
            }

            $('#tbl-kode-barang tbody tr').each(function() {
                var $tr = $(this);
                var rowIndex = kodeTable ? kodeTable.row($tr).index() : null;
                var rowData = rowIndex != null ? kodeTable.row(rowIndex).data() : null;
                var nama = $tr.find('.kode-barang-edit').attr('data-nama') || '';
                var satuan = $tr.find('.kode-barang-edit').attr('data-satuan') || '';
                var kode = $tr.find('.kode-barang-edit').attr('data-kode') || '';
                if (!kode) return;
                loadPreviewForRow({nama_barang:nama, satuan:satuan, kode_barang:kode}).then(function(preview) {
                    if (!preview) return;
                    $tr.find('.kode-barang-barcode').attr('src', svgDataUrl(preview.barcode_svg));
                    $tr.find('.kode-barang-qrcode').attr('src', svgDataUrl(preview.qrcode_svg));
                });
            });
            restoreKodeBarangFocus();
        }).fail(function(xhr) {
            kodeLoaded = false;
            var response = xhr && xhr.responseJSON ? xhr.responseJSON : null;
            var message = response && response.message
                ? response.message
                : (xhr && xhr.status === 403
                    ? 'Sesi login tidak memiliki akses daftar kode barang.'
                    : 'Daftar kode barang gagal dimuat. Periksa sesi login atau hubungi administrator.');
            $('#kode-barang-loading').html('<span class="text-danger">' + escapeHtml(message) + '</span>');
        });
    }

    function restoreKodeBarangFocus() {
        var focusKey = localStorage.getItem('pembelianKodeBarangFocus');
        if (!focusKey || !kodeTable) return;
        var $tr = $('#tbl-kode-barang tbody tr[data-row-key="' + escapeHtml(focusKey) + '"]');
        if (!$tr.length) {
            var noIndex = 0;
            $('#tbl-kode-barang tbody tr').each(function(index) {
                if ($(this).attr('data-row-key') === focusKey) noIndex = index;
            });
        }
        if ($tr.length) {
            var row = kodeTable.row($tr);
            var displayIndex = row.index();
            var pageSize = kodeTable.page.info().length;
            var targetPage = Math.floor(displayIndex / pageSize);
            kodeTable.page(targetPage).draw(false);
            setTimeout(function() {
                $tr = $('#tbl-kode-barang tbody tr[data-row-key="' + escapeHtml(focusKey) + '"]');
                if ($tr.length) {
                    $tr[0].scrollIntoView({block:'center', behavior:'smooth'});
                    $tr.addClass('table-success');
                    localStorage.removeItem('pembelianKodeBarangFocus');
                }
            }, 150);
        }
    }

    function loadDetailPreview() {
        var kode = $.trim($('#kode-barang-detail-kode').val());
        var nama = $.trim($('#kode-barang-detail-nama').val());
        if (!kode) {
            $('#kode-barang-detail-preview-row').hide();
            $('#kode-barang-detail-barcode').hide().empty();
            $('#kode-barang-detail-qrcode').hide().empty();
            return;
        }
        $('#kode-barang-detail-preview-row').show();
        $('#kode-barang-detail-barcode').show();
        $('#kode-barang-detail-qrcode').show();
        $('#kode-barang-detail-barcode').html('<i class="fa fa-spinner fa-spin"></i>');
        $('#kode-barang-detail-qrcode').html('<i class="fa fa-spinner fa-spin"></i>');
        $.ajax({url:previewUrl, type:'POST', dataType:'json',
            headers:{'X-Requested-With':'XMLHttpRequest'},
            data:{kode_barang:kode, nama_barang:nama}
        }).done(function(response) {
            if (!response || !response.success) return;
            $('#kode-barang-detail-barcode').html('<img class="kode-detail-preview" data-kind="barcode" data-base64="' + escapeHtml(response.barcode_svg) + '" src="' + svgDataUrl(response.barcode_svg) + '" alt="Barcode">');
            $('#kode-barang-detail-qrcode').html('<img class="kode-detail-preview" data-kind="qrcode" data-base64="' + escapeHtml(response.qrcode_svg) + '" src="' + svgDataUrl(response.qrcode_svg) + '" alt="QR Code">');
        });
    }

    function stopCamera() {
        var activeTrack = getKodeBarangVideoTrack();
        if (activeTrack && typeof activeTrack.applyConstraints === 'function') {
            activeTrack.applyConstraints({advanced: [{torch: false}]}).catch(function() {});
        }
        if (zxingControls && zxingControls.stop) {
            try { zxingControls.stop(); } catch(e) {}
        }
        zxingControls = null;
        $('#kode-barang-camera-panel').hide().removeClass('is-open');
        if (zxingReader && zxingReader.reset) {
            try { zxingReader.reset(); } catch(e) {}
        }
        zxingReader = null;
    }

    function loadZXing() {
        if (window.ZXingBrowser && window.ZXingBrowser.BrowserMultiFormatReader) return Promise.resolve();
        if (zxingPromise) return zxingPromise;
        zxingPromise = new Promise(function(resolve, reject) {
            var script = document.createElement('script');
            var localUrl = <?php echo json_encode(base_url('assets/offline-vendor/zxing/0.1.5/zxing-browser.min.js')); ?>;
            var cdnUrl = 'https://cdn.jsdelivr.net/npm/@zxing/browser@0.1.5/umd/zxing-browser.min.js';
            script.src = localUrl;
            script.onload = function() {
                if (window.ZXingBrowser) resolve(); else reject(new Error('ZXing tidak tersedia'));
            };
            script.onerror = function() {
                var fallback = document.createElement('script');
                fallback.src = cdnUrl;
                fallback.onload = function() {
                    if (window.ZXingBrowser) resolve(); else reject(new Error('ZXing tidak tersedia'));
                };
                fallback.onerror = function() { reject(new Error('Library kamera gagal dimuat')); };
                document.head.appendChild(fallback);
            };
            document.head.appendChild(script);
        });
        return zxingPromise;
    }

    function getKodeBarangVideoTrack() {
        var video = document.getElementById('kode-barang-camera-video');
        if (!video || !video.srcObject || typeof video.srcObject.getVideoTracks !== 'function') {
            return null;
        }
        var tracks = video.srcObject.getVideoTracks();
        return tracks.length ? tracks[0] : null;
    }

    function prepareKodeBarangCamera() {
        var video = document.getElementById('kode-barang-camera-video');
        var $flash = $('#kode-barang-camera-flash');
        $flash.hide().prop('disabled', false).attr('aria-pressed', 'false').text('Nyalakan flash');

        if (video && typeof video.setAttribute === 'function') {
            video.setAttribute('playsinline', 'true');
        }

        var track = getKodeBarangVideoTrack();
        if (!track) return;

        if (typeof track.getCapabilities === 'function' && typeof track.applyConstraints === 'function') {
            try {
                var capabilities = track.getCapabilities();
                if (capabilities.focusMode && capabilities.focusMode.indexOf('continuous') !== -1) {
                    track.applyConstraints({advanced: [{focusMode: 'continuous'}]}).catch(function() {});
                }
                var torchSupported = capabilities.torch === true
                    || (Array.isArray(capabilities.torch) && capabilities.torch.indexOf(true) !== -1)
                    || (Array.isArray(capabilities.torch) && capabilities.torch.indexOf(false) !== -1);
                if (torchSupported) {
                    $flash.show();
                    track.applyConstraints({advanced: [{torch: true}]}).then(function() {
                        $flash.attr('aria-pressed', 'true').text('Matikan flash');
                        $('#kode-barang-camera-modal-status').text('Lampu flash menyala. Posisikan kode di dalam kotak kuning.');
                    }).catch(function(error) {
                        $flash.attr('aria-pressed', 'false').text('Nyalakan flash');
                        $('#kode-barang-camera-modal-status').text('Lampu flash tidak dapat dinyalakan otomatis. Gunakan tombol flash.');
                    });
                }
            } catch (error) {}
        }
    }

    function startCamera() {
        if (typeof window.primeBarcodeScanAudio === 'function') {
            window.primeBarcodeScanAudio();
        }
        stopCamera();
        $('#kode-barang-camera-modal').modal('show');
        $('#kode-barang-camera-modal-status').text('Meminta izin akses kamera...');
        var cameraStream = null;
        var facing = $('#kode-barang-camera-facing').val() || 'environment';
        window.requestBarcodeCameraStream(facing).then(function(stream) {
            cameraStream = stream;
            return loadZXing();
        }).then(function() {
            if (!window.ZXingBrowser.BrowserMultiFormatReader) throw new Error('Reader tidak tersedia');
            zxingReader = new window.ZXingBrowser.BrowserMultiFormatReader(undefined, {
                delayBetweenScanAttempts: 120,
                delayBetweenScanSuccess: 120
            });
            $('#kode-barang-camera-panel').show().addClass('is-open');
            $('#kode-barang-camera-modal-status').text('Mengaktifkan kamera...');
            return zxingReader.decodeFromStream(
                cameraStream,
                document.getElementById('kode-barang-camera-video'),
                function(result, error) {
                    if (result) {
                        var code = $.trim(result.getText());
                        if (!code) return;
                        $('#kode-barang-detail-kode').val(code);
                        $('#kode-barang-detail-kode-scan').val(code);
                        $('#kode-barang-camera-modal-status').text('Kode berhasil dipindai: ' + code);
                        if (typeof window.playBarcodeScanBeep === 'function') {
                            window.playBarcodeScanBeep();
                        }
                        stopCamera();
                        loadDetailPreview();
                        $('#kode-barang-camera-modal').modal('hide');
                    }
                }
            );
        }).then(function(controls) {
            zxingControls = controls;
            setTimeout(prepareKodeBarangCamera, 300);
            setTimeout(prepareKodeBarangCamera, 900);
            setTimeout(prepareKodeBarangCamera, 1800);
        }).catch(function(error) {
            window.stopBarcodeCameraStream(cameraStream);
            $('#kode-barang-camera-status').text(error.message || 'Kamera tidak dapat digunakan.');
            $('#kode-barang-camera-modal-status').text(error.message || 'Kamera tidak dapat digunakan.');
            $('#kode-barang-camera-panel').hide().removeClass('is-open');
        });
    }

    $(document).on('shown.bs.tab', '#pembelian-main-tabs a[data-toggle="tab"]', function(e) {
        if ($(e.target).attr('href') === '#tab-kode-barang') {
            loadKodeBarangTable();
        } else {
            stopCamera();
        }
    });

    $(document).on('click', '#pembelian-main-tabs a[data-toggle="tab"]', function() {
        var href = $(this).attr('href') || '';
        if (href.indexOf('#') === 0) {
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, '', window.location.pathname + window.location.search + href);
            }
        }
    });

    $(document).on('click', '.kode-barang-edit', function() {
        var $button = $(this);
        var nama = $button.attr('data-nama');
        var satuan = $button.attr('data-satuan');
        var kode = $button.attr('data-kode');
        $('#kode-barang-detail-nama').val(nama);
        $('#kode-barang-detail-satuan').val(satuan);
        $('#kode-barang-detail-kode').val(kode);
        $('#kode-barang-detail-kode-scan').val(kode);
        $('#kode-barang-detail-row-key').val(rowKey(nama, satuan));
        $('#modal-detail-kode-barang').modal('show');
        loadDetailPreview();
    });

    $('#modal-detail-kode-barang').on('hidden.bs.modal', stopCamera);
    $('#kode-barang-detail-kode').on('input', function() {
        clearTimeout(window.__kodePreviewTimer);
        window.__kodePreviewTimer = setTimeout(loadDetailPreview, 350);
    });
    $('#kode-barang-detail-kode-scan').on('input', function() {
        $('#kode-barang-detail-kode').val($.trim($(this).val()));
    }).on('keydown', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            $('#kode-barang-scan-cari').trigger('click');
        }
    });
    $('#kode-barang-scan-cari').on('click', function() {
        var code = $.trim($('#kode-barang-detail-kode-scan').val());
        if (!code) {
            $('#kode-barang-camera-status').text('Masukkan atau scan kode barang terlebih dahulu.');
            $('#kode-barang-detail-kode-scan').trigger('focus');
            return;
        }
        $('#kode-barang-detail-kode').val(code);
        $('#kode-barang-camera-status').text('Kode berhasil dipilih: ' + code);
        loadDetailPreview();
    });
    $('#kode-barang-start-camera').on('click', startCamera);
    $('#kode-barang-stop-camera').on('click', function() {
        stopCamera();
        $('#kode-barang-camera-modal').modal('hide');
    });
    $('#kode-barang-camera-modal').on('hidden.bs.modal', stopCamera);
    $('#kode-barang-camera-facing').on('change', function() {
        if ($('#kode-barang-camera-modal').hasClass('show')) startCamera();
    });
    $('#kode-barang-camera-flash').on('click', function() {
        var track = getKodeBarangVideoTrack();
        if (!track || typeof track.applyConstraints !== 'function') {
            $('#kode-barang-camera-modal-status').text('Flash tidak didukung oleh kamera ini.');
            return;
        }
        var $button = $(this);
        var enableFlash = $button.attr('aria-pressed') !== 'true';
        $button.prop('disabled', true);
        track.applyConstraints({advanced: [{torch: enableFlash}]}).then(function() {
            $button.attr('aria-pressed', enableFlash ? 'true' : 'false')
                .text(enableFlash ? 'Matikan flash' : 'Nyalakan flash')
                .prop('disabled', false);
            $('#kode-barang-camera-modal-status').text(enableFlash ? 'Flash kamera dinyalakan.' : 'Flash kamera dimatikan.');
        }).catch(function() {
            $button.prop('disabled', false);
            $('#kode-barang-camera-modal-status').text('Flash tidak dapat diubah pada kamera ini.');
        });
    });
    $('#kode-barang-camera-fullscreen').on('click', function() {
        var panel = document.getElementById('kode-barang-camera-panel');
        if (panel && panel.requestFullscreen) panel.requestFullscreen();
        else if (panel && panel.webkitRequestFullscreen) panel.webkitRequestFullscreen();
    });
    $('#kode-barang-exit-fullscreen').on('click', function() {
        if (document.exitFullscreen) document.exitFullscreen();
        else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
    });

    $(document).on('click', '.kode-barang-barcode, .kode-barang-qrcode, .kode-detail-preview', function() {
        var $img = $(this);
        var base64 = $img.attr('data-base64') || $img.attr('src').replace(/^.*base64,/, '');
        var kind = $img.attr('data-kind');
        var title = kind === 'barcode' ? 'Preview Barcode' : 'Preview QR Code';
        openSvgPreview(base64, title, (kind === 'barcode' ? 'barcode-' : 'qrcode-') + 'kode-barang.svg');
    });

    $('#kode-barang-save').on('click', function() {
        var nama = $.trim($('#kode-barang-detail-nama').val());
        var satuan = $.trim($('#kode-barang-detail-satuan').val());
        var kode = $.trim($('#kode-barang-detail-kode').val());
        var focusKey = $('#kode-barang-detail-row-key').val();
        if (!kode) {
            Swal.fire({icon:'warning', title:'Kode belum diisi', text:'Masukkan atau scan kode barang terlebih dahulu.'});
            return;
        }
        $(this).prop('disabled', true);
        $.ajax({
            url:updateUrl, type:'POST', dataType:'json',
            headers:{'X-Requested-With':'XMLHttpRequest'},
            data:{nama_barang:nama, satuan:satuan, kode_barang:kode}
        }).done(function(response) {
            if (!response || !response.success) {
                Swal.fire({icon:'error', title:'Update gagal', text:response && response.message ? response.message : 'Silakan coba lagi.'});
                return;
            }
            updateKodeBarangCounts(response.summary);
            localStorage.setItem('pembelianKodeBarangFocus', focusKey);
            $('#modal-detail-kode-barang').modal('hide');
            Swal.fire({icon:'success', title:'Kode barang berhasil diupdate', timer:1000, timerProgressBar:true, showConfirmButton:false});
            setTimeout(function() { window.location.reload(); }, 1000);
        }).fail(function(xhr) {
            var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Kode barang gagal diperbarui.';
            Swal.fire({icon:'error', title:'Update gagal', text:msg});
        }).always(function() {
            $('#kode-barang-save').prop('disabled', false);
        });
    });

    var restoreTabKey = localStorage.getItem('pembelianKodeBarangFocus');
    var requestedHash = window.location.hash || '';
    if (requestedHash === '#tab-kode-barang') {
        setTimeout(function() {
            $('#tab-kode-barang-link').tab('show');
            loadKodeBarangTable();
        }, 100);
    } else if (restoreTabKey) {
        setTimeout(function() {
            $('#tab-kode-barang-link').tab('show');
            loadKodeBarangTable();
        }, 100);
    } else if ($('#tab-kode-barang').hasClass('active')) {
        setTimeout(loadKodeBarangTable, 100);
    }
})();
</script>
