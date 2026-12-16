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
        if (!empty($tgl_awal_display)) {
            $Get_date_awal = $tgl_awal_display;
        } elseif (date("Y", strtotime($date_awal)) < 2020) {
            $Get_date_awal = date("d-m-Y");
        } else {
            $Get_date_awal = date("d-m-Y", strtotime($date_awal));
        }

        if (!empty($tgl_akhir_display)) {
            $Get_date_akhir = $tgl_akhir_display;
        } elseif (date("Y", strtotime($date_akhir)) < 2020) {
            $Get_date_akhir = date("d-m-Y");
        } else {
            $Get_date_akhir = date("d-m-Y", strtotime($date_akhir));
        }

        $excel_export_ids = array();
        if (!empty($Tbl_penjualan_data)) {
            foreach ($Tbl_penjualan_data as $row_export) {
                if (!empty($row_export->id)) {
                    $excel_export_ids[] = (int) $row_export->id;
                }
            }
        }
        $excel_export_ids_str = implode(',', $excel_export_ids);

        if (!isset($Tbl_penjualan_data_belum_persediaan) || !is_array($Tbl_penjualan_data_belum_persediaan)) {
            $Tbl_penjualan_data_belum_persediaan = array();
        }
        if (!isset($Tbl_penjualan_data_persediaan_manual) || !is_array($Tbl_penjualan_data_persediaan_manual)) {
            $Tbl_penjualan_data_persediaan_manual = array();
        }
        if (!isset($Tbl_penjualan_data_persediaan_otomatis) || !is_array($Tbl_penjualan_data_persediaan_otomatis)) {
            $Tbl_penjualan_data_persediaan_otomatis = array();
        }
        if (!isset($penjualan_count_belum_persediaan)) {
            $penjualan_count_belum_persediaan = count($Tbl_penjualan_data_belum_persediaan);
        }
        if (!isset($penjualan_can_view_belum_persediaan)) {
            $penjualan_can_view_belum_persediaan = false;
        }
        if (!isset($penjualan_active_tab) || $penjualan_active_tab === '') {
            $penjualan_active_tab = 'tab-penjualan-jasa-semua';
        }

        ?>



        <!-- DATA PENJUALAN JASA -->

        <div class="box box-warning box-solid">

            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <div class="row">
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <div class="row">
                                    <!-- <div class="col-5" text-align="center"> <strong>DATA PENJUALAN JASA</strong></div> -->
                                    <div class="col-12" text-align="center"> <strong><a href="<?php echo site_url('tbl_penjualan_jasa/create'); ?>" id="btn-input-penjualan-baru" class="btn btn-danger">Input Penjualan Jasa</a></strong></div>
                                </div>
                            </div>
                            <div class="col-md-5">

                                <?php
                                // $action_cari_between_date="cari_between_date" ;
                                $action_cari_between_date = site_url('tbl_penjualan_jasa/cari_between_date');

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
                                <form id="form-cari-penjualan" action="<?php echo $action_cari_between_date; ?>" method="post" class="mb-0">
                                    <input type="hidden" name="penjualan_active_tab" id="penjualan_active_tab_input" value="<?php echo htmlspecialchars($penjualan_active_tab, ENT_QUOTES, 'UTF-8'); ?>" />
                                    <div class="d-flex align-items-center justify-content-start flex-wrap">
                                        <div class="input-group date mr-2" id="filter_bulan" data-target-input="nearest" style="width: 170px;">
                                            <input type="text" class="form-control datetimepicker-input" data-target="#filter_bulan" id="filter_bulan_input" name="filter_bulan" value="<?php echo htmlspecialchars($Get_filter_bulan, ENT_QUOTES, 'UTF-8'); ?>" placeholder="MM/YYYY" required autocomplete="off" />
                                            <div class="input-group-append" data-target="#filter_bulan" data-toggle="datetimepicker">
                                                <div class="input-group-text">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="tgl_awal" id="tgl_awal_hidden" value="<?php echo htmlspecialchars($Get_date_awal_hidden, ENT_QUOTES, 'UTF-8'); ?>" />
                                        <input type="hidden" name="tgl_akhir" id="tgl_akhir_hidden" value="<?php echo htmlspecialchars($Get_date_akhir_hidden, ENT_QUOTES, 'UTF-8'); ?>" />
                                        <button type="submit" class="btn btn-danger btn-flat"><i class="fa fa-sign-in" aria-hidden="true"></i> Cari</button>
                                    </div>
                                </form>

                            </div>

                            <div class="col-md-5" text-align="right" align="right">
                                <input type="hidden" id="excel-export-source" value="tbl_penjualan_jasa" />
                                <input type="hidden" id="excel-export-ids" value="<?php echo htmlspecialchars($excel_export_ids_str, ENT_QUOTES, 'UTF-8'); ?>" />
                                <button type="button" class="btn btn-success" onclick="cetakExcelPenjualan(); return false;">
                                    <i class="fa fa-file-excel-o" aria-hidden="true"></i> Cetak ke Excel
                                </button>
                            </div>


                        </div>




                    </div>




                    <div class="card-body">

                        <style>
                            #penjualan-jasa-tabs .nav-link { color: #212529; font-weight: 500; }
                            #penjualan-jasa-tabs .nav-link.active { color: #fff !important; font-weight: 700; background: linear-gradient(180deg, #2b7cff 0%, #0056d6 100%) !important; border: 2px solid #ffc107 !important; }
                            #jasa-persediaan-subtabs .nav-link.active { color: #fff !important; font-weight: 700; background: #0b3d91 !important; border: 2px solid #ffc107 !important; }
                            table.penjualan-persediaan-dt-table tfoot .pj-persediaan-total-row th { background-color: #fff3cd; font-weight: 700; border-top: 2px solid #ffc107; }
                            table.penjualan-persediaan-dt-table tfoot .pj-persediaan-foot-jumlah,
                            table.penjualan-persediaan-dt-table tfoot .pj-persediaan-foot-harga-total { color: #c82333; font-family: Consolas, Monaco, monospace; }

                            @media (max-width: <?php echo mobile_view_max_width(); ?>) {
                                body.penjualan-jasa-list-page {
                                    overflow-x: hidden;
                                }

                                body.penjualan-jasa-list-page .content-wrapper {
                                    margin-left: 0;
                                    min-height: calc(100vh - 64px);
                                }

                                body.penjualan-jasa-list-page .content-header {
                                    padding: 0.75rem 0.75rem 0;
                                }

                                body.penjualan-jasa-list-page section.content {
                                    padding: 0.75rem 0.5rem;
                                }

                                body.penjualan-jasa-list-page section.content > .box {
                                    margin: 0;
                                    border: 0;
                                    background: transparent;
                                    box-shadow: none;
                                }

                                body.penjualan-jasa-list-page section.content > .box > .col-md-12 {
                                    width: 100%;
                                    max-width: 100%;
                                    padding: 0;
                                }

                                body.penjualan-jasa-list-page .card.card-primary {
                                    margin-bottom: 0.75rem;
                                    border-radius: 12px;
                                }

                                body.penjualan-jasa-list-page .card.card-primary > .card-header {
                                    padding: 0.75rem;
                                }

                                body.penjualan-jasa-list-page .card.card-primary > .card-header > .row.align-items-center {
                                    display: flex;
                                    flex-direction: column;
                                    gap: 0.625rem;
                                    margin-right: 0;
                                    margin-left: 0;
                                }

                                body.penjualan-jasa-list-page .card.card-primary > .card-header > .row.align-items-center > [class*="col-"] {
                                    flex: 0 0 100%;
                                    width: 100%;
                                    max-width: 100%;
                                    padding-right: 0;
                                    padding-left: 0;
                                    text-align: left !important;
                                }

                                body.penjualan-jasa-list-page #btn-input-penjualan-baru,
                                body.penjualan-jasa-list-page .card-header .btn-success {
                                    display: block;
                                    width: 100%;
                                    white-space: normal;
                                }

                                body.penjualan-jasa-list-page #form-cari-penjualan .d-flex {
                                    flex-direction: column;
                                    align-items: stretch !important;
                                    gap: 0.5rem;
                                }

                                body.penjualan-jasa-list-page #filter_bulan {
                                    width: 100% !important;
                                    margin-right: 0 !important;
                                }

                                body.penjualan-jasa-list-page #form-cari-penjualan .btn {
                                    width: 100%;
                                }

                                body.penjualan-jasa-list-page .card.card-primary > .card-body {
                                    min-width: 0;
                                    padding: 0.75rem;
                                }

                                body.penjualan-jasa-list-page #penjualan-jasa-tabs,
                                body.penjualan-jasa-list-page #jasa-persediaan-subtabs {
                                    width: 100%;
                                    flex-wrap: nowrap;
                                    overflow-x: auto;
                                    overflow-y: hidden;
                                    -webkit-overflow-scrolling: touch;
                                }

                                body.penjualan-jasa-list-page #penjualan-jasa-tabs .nav-item,
                                body.penjualan-jasa-list-page #jasa-persediaan-subtabs .nav-item {
                                    flex: 0 0 auto;
                                }

                                body.penjualan-jasa-list-page #penjualan-jasa-tabs .nav-link,
                                body.penjualan-jasa-list-page #jasa-persediaan-subtabs .nav-link {
                                    padding: 0.55rem 0.7rem;
                                    white-space: nowrap;
                                    font-size: 0.9rem;
                                }

                                body.penjualan-jasa-list-page #penjualan-jasa-tabs-content,
                                body.penjualan-jasa-list-page #penjualan-jasa-tabs-content .tab-pane,
                                body.penjualan-jasa-list-page #jasa-persediaan-subtabs-content,
                                body.penjualan-jasa-list-page #jasa-persediaan-subtabs-content .tab-pane {
                                    min-width: 0;
                                    max-width: 100%;
                                }

                                body.penjualan-jasa-list-page .table-responsive {
                                    max-width: 100%;
                                    -webkit-overflow-scrolling: touch;
                                }

                                body.penjualan-jasa-list-page .btn-cetak-excel-persediaan-section {
                                    width: 100%;
                                }

                                body.penjualan-jasa-list-page .dataTables_wrapper {
                                    width: 100%;
                                    max-width: 100%;
                                    min-width: 0;
                                }

                                body.penjualan-jasa-list-page .dataTables_wrapper > .row {
                                    width: 100%;
                                    margin-right: 0;
                                    margin-left: 0;
                                    gap: 0.5rem;
                                }

                                body.penjualan-jasa-list-page .dataTables_wrapper > .row > [class*="col-"] {
                                    width: 100%;
                                    max-width: 100%;
                                    padding-right: 0;
                                    padding-left: 0;
                                }

                                body.penjualan-jasa-list-page .dataTables_length,
                                body.penjualan-jasa-list-page .dataTables_filter,
                                body.penjualan-jasa-list-page .dataTables_info,
                                body.penjualan-jasa-list-page .dataTables_paginate {
                                    width: 100%;
                                    text-align: left !important;
                                }

                                body.penjualan-jasa-list-page .dataTables_length label {
                                    display: flex;
                                    align-items: center;
                                    gap: 0.35rem;
                                    margin-bottom: 0;
                                }

                                body.penjualan-jasa-list-page .dataTables_filter label {
                                    display: block;
                                    margin-bottom: 0;
                                }

                                body.penjualan-jasa-list-page .dataTables_filter input {
                                    display: block;
                                    width: 100%;
                                    margin: 0.25rem 0 0 !important;
                                }

                                body.penjualan-jasa-list-page .dataTables_paginate .pagination {
                                    flex-wrap: wrap;
                                    justify-content: flex-start;
                                }

                                body.penjualan-jasa-list-page .dataTables_scroll,
                                body.penjualan-jasa-list-page .dataTables_scrollHead,
                                body.penjualan-jasa-list-page .dataTables_scrollBody {
                                    width: 100% !important;
                                    max-width: 100%;
                                }

                                body.penjualan-jasa-list-page .dataTables_scrollBody {
                                    overflow-x: auto !important;
                                    -webkit-overflow-scrolling: touch;
                                }

                                body.penjualan-jasa-list-page .dataTables_scroll table thead th,
                                body.penjualan-jasa-list-page .dataTables_scroll table tbody td {
                                    padding: 0.45rem 0.5rem;
                                    font-size: 0.78rem;
                                    white-space: nowrap;
                                }

                                body.penjualan-jasa-list-page #penjualan-jasa-tabs-content .btn {
                                    min-height: 34px;
                                    margin: 0.1rem;
                                }

                                body.penjualan-jasa-list-page .modal-dialog,
                                body.penjualan-jasa-list-page .modal-dialog.modal-lg,
                                body.penjualan-jasa-list-page .modal-dialog.modal-xl {
                                    width: auto;
                                    max-width: calc(100vw - 1rem);
                                    margin: 0.5rem auto;
                                }

                                body.penjualan-jasa-list-page .modal-content {
                                    max-height: calc(100vh - 1rem);
                                    display: flex;
                                    flex-direction: column;
                                }

                                body.penjualan-jasa-list-page .modal-body {
                                    min-height: 0;
                                    overflow: auto;
                                }

                                body.penjualan-jasa-list-page .modal-footer {
                                    flex-wrap: wrap;
                                    gap: 0.35rem;
                                }
                            }
                        </style>

                        <ul class="nav nav-tabs mb-3" id="penjualan-jasa-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link<?php echo ($penjualan_active_tab === 'tab-penjualan-jasa-semua') ? ' active' : ''; ?>" data-toggle="tab" href="#tab-penjualan-jasa-semua" role="tab">Penjualan Jasa <span class="badge badge-secondary badge-count"><?php echo count($Tbl_penjualan_data); ?></span></a>
                            </li>
                            <?php if ($penjualan_can_view_belum_persediaan) : ?>
                            <li class="nav-item">
                                <a class="nav-link<?php echo ($penjualan_active_tab === 'tab-penjualan-jasa-belum-persediaan') ? ' active' : ''; ?>" id="tab-penjualan-jasa-belum-persediaan-link" data-toggle="tab" href="#tab-penjualan-jasa-belum-persediaan" role="tab">Belum ke Persediaan <span class="badge badge-warning badge-count"><?php echo (int) $penjualan_count_belum_persediaan; ?></span></a>
                            </li>
                            <?php endif; ?>
                        </ul>

                        <div class="tab-content" id="penjualan-jasa-tabs-content">
                            <div class="tab-pane fade<?php echo ($penjualan_active_tab === 'tab-penjualan-jasa-semua') ? ' show active' : ''; ?>" id="tab-penjualan-jasa-semua" role="tabpanel">

                        <table id="tglSPOPFreeze" class="display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="text-align:center" width="10px">No</th>
                                    <!-- <th style="text-align:center" width="100px">Action</th> -->
                                    <th rowspan="2">Tgl Jual</th>
                                    <th rowspan="2">nmrkirim</th>
                                    <th rowspan="2">nmrpesan</th>

                                    <th rowspan="2">Konsumen</th>
                                    <th rowspan="2">Kode</th>
                                    <th rowspan="2">NAMA JASA</th>
                                    <th rowspan="2">Unit</th>
                                    <th rowspan="2">Satuan</th>
                                    <th rowspan="2">Harga Satuan</th>
                                    <th rowspan="2">Jumlah</th>
                                    <th rowspan="2">Nilai Kontrak</th>

                                    <!-- Colspan -->
                                    <th colspan="2" style="text-align:center" width="50px">Debit</th>
                                    <th colspan="2" style="text-align:center" width="50px">Kredit</th>
                                </tr>
                                <tr>
                                    <th width="25px">11301 <br/> Piutang</th>
                                    <th>51132 <br/> BPP OS</th>
                                    <th width="25px">41131 <br/> Penjualan Jasa Outsourcing</th>
                                    <th>21204 <br/> Utang PPH 23 (2%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $compare_tgl_jual = 0;
                                $compare_nmr_pesan = 0;
                                $compare_nmr_kirim = 0;
                                $compare_uuid_penjualan = 0;

                                $Total_Jumlah_per_nmrkirim = 0;
                                $Total_UMPPHPSL22_per_nmrkirim = 0;
                                $Total_piutang_per_nmrkirim = 0;
                                $Total_penjualandpp_per_nmrkirim = 0;
                                $Total_utangppn_per_nmrkirim = 0;

                                $TOTAL_ALL_JUMLAH = 0;
                                $TOTAL_ALL_UMPPHPSL22 = 0;
                                $TOTAL_ALL_piutang = 0;
                                $TOTAL_ALL_penjualandpp = 0;
                                $TOTAL_ALL_utangppn = 0;
                                $start = 0;
                                foreach ($Tbl_penjualan_data as $list_data) {

                                    $GET_tgl_jual = date("d-m-Y", strtotime($list_data->tgl_jual));

                                    if (($start >= 1) and (($compare_nmr_kirim <> $list_data->nmrkirim)  or ($compare_tgl_jual <> $list_data->tgl_jual))) {
                                        // Buat 1 baris untuk total dan background = KUNING

                                ?>


                                        <!-- // Buat 1 baris untuk total dan background = KUNING -->
                                        <tr class="row-penjualan-subtotal">
                                            <!-- BARIS TOTAL -->
                                            <td><?php echo ++$start; ?></td>
                                            <td style="background-color:yellow;" align="right"><?php
                                                                                                // echo date("d M Y", strtotime($list_data->tgl_jual));
                                                                                                // echo $GET_tgl_jual;

                                                                                                echo "<font color='red'><strong>TOTAL</strong></font>"

                                                                                                ?>
                                            </td>

                                            <!-- Kolom Nomor Kirim -->
                                            <td style="background-color:yellow;" align="left"><?php echo "<font color='red'><strong>" . $compare_nmr_kirim . "</strong></font>"; ?></td>

                                            <!-- kolom Nomor pesan -->
                                            <td style="background-color:yellow;" align="left"><?php //echo  "<font color='red'><strong>" . $compare_nmr_pesan . "</strong></font>";  
                                                                                                ?></td>

                                            <td></td>
                                            <td></td>
                                            <td>
                                                <?php //echo $list_data->nama_barang; 
                                                ?>
                                            </td>
                                            <td>
                                                <?php //echo $list_data->unit; 
                                                ?>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>


                                            <td style="background-color:yellow;" align="right">
                                                <?php
                                                // echo "<font color='red'><strong>" . nominal($Total_Jumlah_per_nmrkirim) . "</strong></font>"; 
                                                echo "<font color='red'><strong>" . number_format($Total_Jumlah_per_nmrkirim, 2, ',', '.') . "</strong></font>";
                                                ?>
                                            </td>
                                            <td style="background-color:yellow;" align="right">
                                                <?php
                                                //echo "<font color='red'><strong>" . nominal($Total_UMPPHPSL22_per_nmrkirim) . "</strong></font>"; 
                                                echo "<font color='red'><strong>" . number_format($Total_UMPPHPSL22_per_nmrkirim, 2, ',', '.') . "</strong></font>";
                                                ?>
                                            </td>
                                            <td style="background-color:yellow;" align="right">
                                                <?php
                                                // echo "<font color='red'><strong>" . nominal($Total_piutang_per_nmrkirim) . "</strong></font>" 
                                                echo "<font color='red'><strong>" . number_format($Total_piutang_per_nmrkirim, 2, ',', '.') . "</strong></font>"
                                                ?>
                                            </td>
                                            <td style="background-color:yellow;" align="right">
                                                <?php
                                                // echo "<font color='red'><strong>" . nominal($Total_penjualandpp_per_nmrkirim) . "</strong></font>";
                                                echo "<font color='red'><strong>" . number_format($Total_penjualandpp_per_nmrkirim, 2, ',', '.') . "</strong></font>";
                                                ?>
                                            </td>
                                            <td style="background-color:yellow;" align="right">
                                                <?php
                                                // echo "<font color='red'><strong>" . nominal($Total_utangppn_per_nmrkirim) . "</strong></font>" 
                                                echo "<font color='red'><strong>" . number_format($Total_utangppn_per_nmrkirim, 2, ',', '.') . "</strong></font>"
                                                ?>
                                            </td>
                                            <?php
                                            // nmrkirim baru , me NOL kan total nmrkirim
                                            $Total_Jumlah_per_nmrkirim = 0;
                                            $Total_UMPPHPSL22_per_nmrkirim = 0;
                                            $Total_piutang_per_nmrkirim = 0;
                                            $Total_penjualandpp_per_nmrkirim = 0;
                                            $Total_utangppn_per_nmrkirim = 0;
                                            ?>
                                            <!-- END OF BARIS TOTAL -->
                                        </tr>

                                        <!-- Tgl Jual & nmrpesan baru -->

                                        <tr class="row-penjualan-data" data-penjualan-id="<?php echo (int) $list_data->id; ?>">

                                            <td><?php echo ++$start; ?></td>
                                            <td>
                                                <?php
                                                echo date("d M Y", strtotime($list_data->tgl_jual));
                                                // echo $GET_tgl_jual;

                                                echo "<br/>";

                                                $date_tgl_jual = date("Y-m-d", strtotime($list_data->tgl_jual));




                                                ?>
                                            </td>

                                            <!-- Kolom Nomor Kirim -->
                                            <td>
                                                <?php
                                                echo $list_data->nmrkirim;

                                                echo "<br/>";

                                                echo anchor(site_url('tbl_penjualan_jasa/cetak_penjualan_per_uuid_penjualan/' . $list_data->uuid_penjualan . '/' . $date_tgl_jual . '/' . $list_data->nmrkirim), '<i class="fa fa-pencil-square-o" aria-hidden="true">Cetak </i>', 'class="btn btn-success btn-xs"  target="_blank"');

                                                // echo anchor(site_url('tbl_penjualan_jasa/kasir_penjualan/' . $list_data->uuid_penjualan . '/' . $date_tgl_jual . '/' . $list_data->nmrkirim), '<i class="fa fa-pencil-square-o" aria-hidden="true">Tambah </i>', 'class="btn btn-danger btn-xs"  target="_blank"');

                                                echo anchor(site_url('tbl_penjualan_jasa/kasir_penjualan/' . $list_data->uuid_penjualan), '<i class="fa fa-pencil-square-o" aria-hidden="true">Ubah Data</i>', 'class="btn btn-warning btn-xs"  ');


                                                ?>
                                            </td>

                                            <td align="left">
                                                <?php
                                                echo $list_data->nmrpesan;
                                                echo "<br/>";

                                                // echo anchor(site_url('tbl_penjualan_jasa/update_penjualan/' . $list_data->uuid_penjualan_proses), '<i class="fa fa-pencil-square-o" aria-hidden="true">Ubah</i>', 'class="btn btn-warning btn-xs"  ');
                                                // echo "";
                                                // HAPUS
                                                // echo anchor(site_url('tbl_penjualan_jasa/delete/' . $list_data->id), 'Hapus', 'onclick="javasciprt: return confirm(\'Anda Yakin Akan Menghapus DATA PENJUALAN JASA ini ?\')" ');
                                                ?>
                                            </td>

                                            <td align="left"> <?php echo $list_data->konsumen_nama; ?> </td>


                                            <td align="left"><?php echo $list_data->kode_barang; ?></td>
                                            <td align="left"><?php echo $list_data->nama_barang; ?></td>
                                            <td align="left"><?php echo $list_data->unit; ?></td>
                                            <td align="left"><?php echo $list_data->satuan; ?></td>
                                            <td align="right">
                                                <?php
                                                // echo number_to_amount('123,456,789,012', 2, 'de_DE'); // Returns 123,46 billion
                                                // echo "<br/>";
                                                // echo nominal($list_data->harga_satuan); 
                                                echo number_format($list_data->harga_satuan, 2, ',', '.');

                                                ?>

                                            </td>


                                            <td align="right">
                                                <?php

                                                $jumlah_per_nmrkirim = $list_data->jumlah * $list_data->harga_satuan;

                                                // echo nominal($jumlah_per_nmrkirim);
                                                echo nominal($list_data->jumlah);

                                                $Total_Jumlah_per_nmrkirim = $Total_Jumlah_per_nmrkirim + $jumlah_per_nmrkirim;
                                                $TOTAL_ALL_JUMLAH = $TOTAL_ALL_JUMLAH + $jumlah_per_nmrkirim;

                                                // 51132 BPP OS = 10500; 11301 Piutang = Nilai Kontrak - 51132
                                                $nilai_bpp_os = 10500;
                                                $piutang_per_nmrkirim = $nilai_bpp_os;
                                                $umpphpsl22_per_nmrkirim = $jumlah_per_nmrkirim - $nilai_bpp_os;
                                                $Total_UMPPHPSL22_per_nmrkirim = $Total_UMPPHPSL22_per_nmrkirim + $umpphpsl22_per_nmrkirim;
                                                $TOTAL_ALL_UMPPHPSL22 = $TOTAL_ALL_UMPPHPSL22 + $umpphpsl22_per_nmrkirim;

                                                $Total_piutang_per_nmrkirim = $Total_piutang_per_nmrkirim + $piutang_per_nmrkirim;
                                                $TOTAL_ALL_piutang = $TOTAL_ALL_piutang + $piutang_per_nmrkirim;

                                                // 21204 Utang PPH 23 (2%) = 2% Nilai Kontrak; 41131 = Nilai Kontrak - 2%
                                                $utangppn_per_nmrkirim = ($jumlah_per_nmrkirim * 2) / 100;
                                                $penjualandpp_per_nmrkirim = $jumlah_per_nmrkirim - $utangppn_per_nmrkirim;
                                                $Total_penjualandpp_per_nmrkirim = $Total_penjualandpp_per_nmrkirim + $penjualandpp_per_nmrkirim;
                                                $TOTAL_ALL_penjualandpp = $TOTAL_ALL_penjualandpp + $penjualandpp_per_nmrkirim;

                                                $Total_utangppn_per_nmrkirim = $Total_utangppn_per_nmrkirim + $utangppn_per_nmrkirim;
                                                $TOTAL_ALL_utangppn = $TOTAL_ALL_utangppn + $utangppn_per_nmrkirim;

                                                ?>

                                            </td>

                                            <td align="right"> <?php echo nominal($jumlah_per_nmrkirim); ?> </td>
                                            <td align="right">
                                                <?php
                                                // 11301 Piutang = Nilai Kontrak - 51132 BPP OS
                                                echo number_format($umpphpsl22_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>

                                            <td align="right">
                                                <?php
                                                // 51132 BPP OS
                                                echo number_format($piutang_per_nmrkirim, 2, ',', '.');
                                                ?></td>

                                            <td align="right">
                                                <?php
                                                // 41131 Penjualan Jasa Outsourcing
                                                echo number_format($penjualandpp_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>
                                            <td align="right">
                                                <?php
                                                // 21204 Utang PPH 23 (2%)
                                                echo number_format($utangppn_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>



                                            <!-- END OF Tgl Jual & nmrpesan baru -->

                                        </tr>


                                    <?php

                                        $compare_nmr_pesan = $list_data->nmrpesan;
                                        $compare_nmr_kirim = $list_data->nmrkirim;
                                        $compare_tgl_jual = $list_data->tgl_jual;
                                    } else {
                                    ?>

                                        <tr class="row-penjualan-data" data-penjualan-id="<?php echo (int) $list_data->id; ?>">

                                            <td><?php echo ++$start; ?></td>
                                            <td>
                                                <?php
                                                echo date("d M Y", strtotime($list_data->tgl_jual));
                                                // echo $GET_tgl_jual;

                                                echo "<br/>";

                                                $date_tgl_jual = date("Y-m-d", strtotime($list_data->tgl_jual));





                                                ?>
                                            </td>

                                            <td>
                                                <?php
                                                echo $list_data->nmrkirim;
                                                echo "<br/>";

                                                echo anchor(site_url('tbl_penjualan_jasa/cetak_penjualan_per_uuid_penjualan/' . $list_data->uuid_penjualan . '/' . $date_tgl_jual . '/' . $list_data->nmrkirim), '<i class="fa fa-pencil-square-o" aria-hidden="true">Cetak </i>', 'class="btn btn-success btn-xs"  target="_blank"');

                                                // echo anchor(site_url('tbl_penjualan_jasa/kasir_penjualan/' . $list_data->uuid_penjualan . '/' . $date_tgl_jual . '/' . $list_data->nmrkirim), '<i class="fa fa-pencil-square-o" aria-hidden="true">Tambah </i>', 'class="btn btn-danger btn-xs"  target="_blank"');

                                                // echo "<br/>";

                                                echo anchor(site_url('tbl_penjualan_jasa/kasir_penjualan/' . $list_data->uuid_penjualan), '<i class="fa fa-pencil-square-o" aria-hidden="true">Ubah Data</i>', 'class="btn btn-warning btn-xs"  ');
                                                // echo "";
                                                //    HAPUS
                                                // echo anchor(site_url('tbl_penjualan_jasa/delete/' . $list_data->id), 'Hapus', 'onclick="javasciprt: return confirm(\'Anda Yakin Akan Menghapus DATA PENJUALAN JASA ini ?\')" ');
                                                ?>
                                            </td>
                                            <td align="left">
                                                <?php
                                                echo $list_data->nmrpesan;
                                                ?>
                                            </td>

                                            <td align="left"> <?php echo $list_data->konsumen_nama; ?> </td>


                                            <td align="left"><?php echo $list_data->kode_barang; ?></td>
                                            <td align="left"><?php echo $list_data->nama_barang; ?></td>
                                            <td align="left"><?php echo $list_data->unit; ?></td>
                                            <td align="left"><?php echo $list_data->satuan; ?></td>
                                            <td align="right">
                                                <?php
                                                // echo number_to_amount('123,456,789,012', 2, 'de_DE'); // Returns 123,46 billion
                                                // echo "<br/>";
                                                // echo nominal($list_data->harga_satuan); 
                                                echo number_format($list_data->harga_satuan, 2, ',', '.');
                                                ?>
                                            </td>


                                            <td align="right">
                                                <?php

                                                $jumlah_per_nmrkirim = $list_data->jumlah * $list_data->harga_satuan;

                                                // echo nominal($jumlah_per_nmrkirim);
                                                echo nominal($list_data->jumlah);

                                                $Total_Jumlah_per_nmrkirim = $Total_Jumlah_per_nmrkirim + $jumlah_per_nmrkirim;
                                                $TOTAL_ALL_JUMLAH = $TOTAL_ALL_JUMLAH + $jumlah_per_nmrkirim;

                                                // 51132 BPP OS = 10500; 11301 Piutang = Nilai Kontrak - 51132
                                                $nilai_bpp_os = 10500;
                                                $piutang_per_nmrkirim = $nilai_bpp_os;
                                                $umpphpsl22_per_nmrkirim = $jumlah_per_nmrkirim - $nilai_bpp_os;
                                                $Total_UMPPHPSL22_per_nmrkirim = $Total_UMPPHPSL22_per_nmrkirim + $umpphpsl22_per_nmrkirim;
                                                $TOTAL_ALL_UMPPHPSL22 = $TOTAL_ALL_UMPPHPSL22 + $umpphpsl22_per_nmrkirim;

                                                $Total_piutang_per_nmrkirim = $Total_piutang_per_nmrkirim + $piutang_per_nmrkirim;
                                                $TOTAL_ALL_piutang = $TOTAL_ALL_piutang + $piutang_per_nmrkirim;

                                                // 21204 Utang PPH 23 (2%) = 2% Nilai Kontrak; 41131 = Nilai Kontrak - 2%
                                                $utangppn_per_nmrkirim = ($jumlah_per_nmrkirim * 2) / 100;
                                                $penjualandpp_per_nmrkirim = $jumlah_per_nmrkirim - $utangppn_per_nmrkirim;
                                                $Total_penjualandpp_per_nmrkirim = $Total_penjualandpp_per_nmrkirim + $penjualandpp_per_nmrkirim;
                                                $TOTAL_ALL_penjualandpp = $TOTAL_ALL_penjualandpp + $penjualandpp_per_nmrkirim;

                                                $Total_utangppn_per_nmrkirim = $Total_utangppn_per_nmrkirim + $utangppn_per_nmrkirim;
                                                $TOTAL_ALL_utangppn = $TOTAL_ALL_utangppn + $utangppn_per_nmrkirim;

                                                ?>

                                            </td>

                                            <td align="right">
                                                <?php
                                                // Nilai Kontrak
                                                echo number_format($jumlah_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>
                                            <td align="right">
                                                <?php
                                                // 11301 Piutang = Nilai Kontrak - 51132 BPP OS
                                                echo number_format($umpphpsl22_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>

                                            <td align="right">
                                                <?php
                                                // 51132 BPP OS
                                                echo number_format($piutang_per_nmrkirim, 2, ',', '.');
                                                ?></td>

                                            <td align="right">
                                                <?php
                                                // 41131 Penjualan Jasa Outsourcing
                                                echo number_format($penjualandpp_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>
                                            <td align="right">
                                                <?php
                                                // 21204 Utang PPH 23 (2%)
                                                echo number_format($utangppn_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>



                                        </tr>

                                    <?php

                                        $compare_nmr_pesan = $list_data->nmrpesan;
                                        $compare_nmr_kirim = $list_data->nmrkirim;
                                        $compare_tgl_jual = $list_data->tgl_jual;
                                    }
                                    ?>



                                    <!-- ================================ -->



                                <?php

                                    // $compare_nmr_kirim = $list_data->nmrkirim;
                                    // $compare_tgl_jual = $list_data->tgl_jual;
                                    // $compare_uuid_penjualan = $list_data->uuid_penjualan;
                                }
                                ?>





                                <!-- TOTAL nmrkirim AKHIR -->
                                <tr class="row-penjualan-subtotal">
                                    <td><?php echo ++$start; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>

                                    <td style="background-color:yellow; text-align: right" align="right">
                                        <?php
                                        // echo "<font color='red'><strong>" . nominal($Total_Jumlah_per_nmrkirim) . "</strong></font>"; 
                                        echo "<font color='red'><strong>" . number_format($Total_Jumlah_per_nmrkirim, 2, ',', '.') . "</strong></font>";
                                        ?>
                                    </td>
                                    <td style="background-color:yellow; text-align: right" align="right">
                                        <?php
                                        // echo "<font color='red'><strong>" . nominal($Total_UMPPHPSL22_per_nmrkirim) . "</strong></font>"; 
                                        echo "<font color='red'><strong>" . number_format($Total_UMPPHPSL22_per_nmrkirim, 2, ',', '.') . "</strong></font>";
                                        ?>
                                    </td>
                                    <td style="background-color:yellow;" align="right">
                                        <?php
                                        //  echo "<font color='red'><strong>" . nominal($Total_piutang_per_nmrkirim) . "</strong></font>"; 
                                        echo "<font color='red'><strong>" . number_format($Total_piutang_per_nmrkirim, 2, ',', '.') . "</strong></font>";
                                        ?>
                                    </td>
                                    <td style="background-color:yellow;" align="right">
                                        <?php
                                        // echo "<font color='red'><strong>" . nominal($Total_penjualandpp_per_nmrkirim) . "</strong></font>"; 
                                        echo "<font color='red'><strong>" . number_format($Total_penjualandpp_per_nmrkirim, 2, ',', '.') . "</strong></font>";
                                        ?>
                                    </td>
                                    <td style="background-color:yellow;" align="right">
                                        <?php
                                        // echo "<font color='red'><strong>" . nominal($Total_utangppn_per_nmrkirim) . "</strong></font>"; 
                                        echo "<font color='red'><strong>" . number_format($Total_utangppn_per_nmrkirim, 2, ',', '.') . "</strong></font>";
                                        ?>
                                    </td>



                                </tr>
                            </tbody>

                            <tfoot>

                                <tr>
                                    <th>No</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right">TOTAL</th>
                                    <th style="text-align:right" align="right">
                                        <?php
                                        // echo nominal($TOTAL_ALL_JUMLAH); 
                                        echo number_format($TOTAL_ALL_JUMLAH, 2, ',', '.');
                                        ?>
                                    </th>
                                    <th style="text-align:right" align="right">
                                        <?php
                                        // echo nominal($TOTAL_ALL_UMPPHPSL22); 
                                        echo number_format($TOTAL_ALL_UMPPHPSL22, 2, ',', '.');
                                        ?>
                                    </th>
                                    <th style="text-align:right" align="right">
                                        <?php
                                        // echo nominal($TOTAL_ALL_piutang); 
                                        echo number_format($TOTAL_ALL_piutang, 2, ',', '.');
                                        ?>
                                    </th>
                                    <th style="text-align:right" align="right">
                                        <?php
                                        // echo nominal($TOTAL_ALL_penjualandpp); 
                                        echo number_format($TOTAL_ALL_penjualandpp, 2, ',', '.');
                                        ?>
                                    </th>
                                    <th style="text-align:right" align="right">
                                        <?php
                                        // echo nominal($TOTAL_ALL_utangppn); 
                                        echo number_format($TOTAL_ALL_utangppn, 2, ',', '.');
                                        ?>
                                    </th>

                                </tr>

                            </tfoot>

                        </table>

                            </div>
                            <?php if ($penjualan_can_view_belum_persediaan) : ?>
                            <div class="tab-pane fade<?php echo ($penjualan_active_tab === 'tab-penjualan-jasa-belum-persediaan') ? ' show active' : ''; ?>" id="tab-penjualan-jasa-belum-persediaan" role="tabpanel">
                                <div class="alert alert-warning py-2 px-3 small mb-3">
                                    <strong>Verifikasi Persediaan Jasa</strong> — sub-tab:
                                    <strong>Belum Terverifikasi</strong> (<code>verified_persediaan</code> kosong),
                                    <strong>Terverifikasi Manual</strong> (<code>refered manual</code>),
                                    <strong>Verifikasi Otomatis</strong> (<code>refered</code>).
                                    Referensi persediaan dari tab <strong>Jasa</strong> di menu Persediaan.
                                </div>
                                <?php
                                $persediaan_subtab_ns = 'jasa';
                                $persediaan_table_prefix = 'Jasa';
                                include dirname(__DIR__) . '/tbl_penjualan/_adminlte310_tbl_penjualan_belum_persediaan_fragment.php';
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

<?php if ($penjualan_can_view_belum_persediaan) : ?>
<?php include dirname(__DIR__) . '/tbl_penjualan/_adminlte310_penjualan_belum_persediaan_referensi_modals.php'; ?>
<?php endif; ?>

</div>



<script>
    function isDataTablePenjualanAktif() {
        return !!(window.jQuery && jQuery.fn.DataTable && jQuery.fn.DataTable.isDataTable('#tglSPOPFreeze'));
    }

    function ambilIdDariBarisPenjualan(tr) {
        if (!tr) {
            return 0;
        }
        var rawId = tr.getAttribute('data-penjualan-id');
        if (!rawId && tr.id) {
            var clone = document.getElementById(tr.id);
            if (clone) {
                rawId = clone.getAttribute('data-penjualan-id');
            }
        }
        var id = parseInt(rawId, 10);
        return (!isNaN(id) && id > 0) ? id : 0;
    }

    function kumpulkanIdPenjualanDariDataTable() {
        var ids = [];
        if (!isDataTablePenjualanAktif()) {
            return ids;
        }

        var table = jQuery('#tglSPOPFreeze').DataTable();
        var nodes = table.rows({ search: 'applied', order: 'applied', page: 'all' }).nodes();
        for (var i = 0; i < nodes.length; i++) {
            var tr = nodes[i];
            var id = ambilIdDariBarisPenjualan(tr);
            if (id > 0) {
                ids.push(id);
            }
        }

        if (!ids.length) {
            table.rows({ search: 'applied', order: 'applied', page: 'all' }).every(function() {
                var id = ambilIdDariBarisPenjualan(this.node());
                if (id > 0) {
                    ids.push(id);
                }
            });
        }

        return ids;
    }

    function kumpulkanIdPenjualanDariDomUrutanTabel() {
        var ids = [];
        var tbody = document.querySelector('#tglSPOPFreeze tbody');
        if (!tbody) {
            return ids;
        }
        Array.prototype.forEach.call(tbody.querySelectorAll('tr.row-penjualan-data'), function(tr) {
            var id = ambilIdDariBarisPenjualan(tr);
            if (id > 0) {
                ids.push(id);
            }
        });
        return ids;
    }

    function cetakExcelPenjualan() {
        if (window.syncFilterBulanHiddenDates) { window.syncFilterBulanHiddenDates(); }
        var tglAwalEl = document.querySelector('#form-cari-penjualan input[name="tgl_awal"]');
        var tglAkhirEl = document.querySelector('#form-cari-penjualan input[name="tgl_akhir"]');
        var tglAwal = tglAwalEl ? tglAwalEl.value : '';
        var tglAkhir = tglAkhirEl ? tglAkhirEl.value : '';
        if (!tglAwal || !tglAkhir) {
            alert('Pilih bulan terlebih dahulu.');
            return;
        }

        var ids = kumpulkanIdPenjualanDariDataTable();
        if (!ids.length && !isDataTablePenjualanAktif()) {
            var idsEl = document.getElementById('excel-export-ids');
            if (idsEl && idsEl.value) {
                ids = idsEl.value.split(',').map(function(v) {
                    return parseInt(v, 10);
                }).filter(function(v) {
                    return !isNaN(v) && v > 0;
                });
            }
            if (!ids.length) {
                ids = kumpulkanIdPenjualanDariDomUrutanTabel();
            }
        }

        if (!ids.length) {
            alert('Tidak ada DATA PENJUALAN JASA untuk diekspor. Periksa filter/search DataTable atau rentang tanggal.');
            return;
        }

        var seenId = {};
        ids = ids.filter(function(id) {
            if (seenId[id]) {
                return false;
            }
            seenId[id] = true;
            return true;
        });

        var sourceEl = document.getElementById('excel-export-source');
        var source = sourceEl ? sourceEl.value : 'tbl_penjualan_jasa';
        var url = <?php echo json_encode(site_url('tbl_penjualan_jasa/excel')); ?>
            + '?source=' + encodeURIComponent(source)
            + '&from_datatable=1'
            + '&ids=' + encodeURIComponent(ids.join(','))
            + '&tgl_awal=' + encodeURIComponent(tglAwal)
            + '&tgl_akhir=' + encodeURIComponent(tglAkhir);
        window.location.href = url;
    }

(function() {
    var FILTER_STORAGE_KEY = 'anekadharma_tbl_penjualan_jasa_filter_tanggal';
    var filterRestoreAttempted = false;
    var skipFilterRestore = <?php echo (isset($skip_filter_restore) && $skip_filter_restore) ? 'true' : 'false'; ?>;

    function parseTanggalInputKey(val) {
        if (!val) {
            return null;
        }
        var parts = String(val).trim().split(/[-/.]/);
        if (parts.length !== 3) {
            return null;
        }
        var d = parseInt(parts[0], 10);
        var m = parseInt(parts[1], 10);
        var y = parseInt(parts[2], 10);
        if (isNaN(d) || isNaN(m) || isNaN(y) || d <= 0 || m <= 0) {
            return null;
        }
        if (y < 100) {
            y += 2000;
        }
        return (y * 10000) + (m * 100) + d;
    }

    function tanggalInputSama(a, b) {
        var keyA = parseTanggalInputKey(a);
        var keyB = parseTanggalInputKey(b);
        return keyA !== null && keyB !== null && keyA === keyB;
    }

    function saveFilterTanggalSession(awal, akhir) {
        if (!window.sessionStorage || !awal || !akhir) {
            return;
        }
        try {
            sessionStorage.setItem(FILTER_STORAGE_KEY, JSON.stringify({
                tgl_awal: awal,
                tgl_akhir: akhir
            }));
        } catch (eStorage) {}
    }

    function loadFilterTanggalSession() {
        if (!window.sessionStorage) {
            return null;
        }
        try {
            var raw = sessionStorage.getItem(FILTER_STORAGE_KEY);
            if (!raw) {
                return null;
            }
            var parsed = JSON.parse(raw);
            if (parsed && parsed.tgl_awal && parsed.tgl_akhir) {
                return parsed;
            }
        } catch (eParse) {}
        return null;
    }

    function restoreFilterTanggalDariSession() {
        if (filterRestoreAttempted || skipFilterRestore) {
            return;
        }
        filterRestoreAttempted = true;

        var stored = loadFilterTanggalSession();
        if (!stored) {
            return;
        }

        var inpAwal = document.querySelector('#form-cari-penjualan input[name="tgl_awal"]');
        var inpAkhir = document.querySelector('#form-cari-penjualan input[name="tgl_akhir"]');
        var form = document.getElementById('form-cari-penjualan');
        if (!inpAwal || !inpAkhir || !form) {
            return;
        }

        if (tanggalInputSama(inpAwal.value, stored.tgl_awal) && tanggalInputSama(inpAkhir.value, stored.tgl_akhir)) {
            return;
        }

        inpAwal.value = stored.tgl_awal;
        inpAkhir.value = stored.tgl_akhir;
        form.submit();
    }

    function getTanggalFilterPenjualan() {
        var tglAwal = document.querySelector('#form-cari-penjualan input[name="tgl_awal"]');
        var tglAkhir = document.querySelector('#form-cari-penjualan input[name="tgl_akhir"]');
        return {
            awal: tglAwal ? tglAwal.value : '',
            akhir: tglAkhir ? tglAkhir.value : ''
        };
    }

    function buildUrlInputPenjualanBaru() {
        var baseCreate = <?php echo json_encode(site_url('tbl_penjualan_jasa/create')); ?>;
        var tgl = getTanggalFilterPenjualan();
        if (tgl.awal && tgl.akhir) {
            return baseCreate
                + '?tgl_awal=' + encodeURIComponent(tgl.awal)
                + '&tgl_akhir=' + encodeURIComponent(tgl.akhir);
        }
        return baseCreate;
    }

    function initLinkInputPenjualanBaru() {
        var btn = document.getElementById('btn-input-penjualan-baru');
        if (!btn) {
            return;
        }
        btn.href = buildUrlInputPenjualanBaru();
        btn.addEventListener('click', function(e) {
            btn.href = buildUrlInputPenjualanBaru();
            var tgl = getTanggalFilterPenjualan();
            if (!tgl.awal || !tgl.akhir) {
                e.preventDefault();
                alert('Pilih tanggal awal dan tanggal akhir terlebih dahulu.');
            }
        });
    }

    var submitTimer = null;
    function submitCariPenjualanOtomatis() {
        clearTimeout(submitTimer);
        submitTimer = setTimeout(function() {
            var form = document.getElementById('form-cari-penjualan');
            if (!form) {
                return;
            }
            var tgl = getTanggalFilterPenjualan();
            if (tgl.awal && tgl.akhir) {
                saveFilterTanggalSession(tgl.awal, tgl.akhir);
                form.submit();
            }
        }, 400);
    }

    function initAutoCariPenjualan() {
        var form = document.getElementById('form-cari-penjualan');
        if (!form) {
            return;
        }
        form.querySelectorAll('input[name="tgl_awal"], input[name="tgl_akhir"]').forEach(function(el) {
            el.addEventListener('change', function() {
                var tgl = getTanggalFilterPenjualan();
                if (tgl.awal && tgl.akhir) {
                    saveFilterTanggalSession(tgl.awal, tgl.akhir);
                }
                submitCariPenjualanOtomatis();
            });
        });
        if (window.jQuery) {
            jQuery('#tgl_awal, #tgl_akhir').on('change.datetimepicker hide.datetimepicker', function() {
                var tgl = getTanggalFilterPenjualan();
                if (tgl.awal && tgl.akhir) {
                    saveFilterTanggalSession(tgl.awal, tgl.akhir);
                }
                submitCariPenjualanOtomatis();
            });
        }
        var tglInit = getTanggalFilterPenjualan();
        if (tglInit.awal && tglInit.akhir) {
            saveFilterTanggalSession(tglInit.awal, tglInit.akhir);
        }
        restoreFilterTanggalDariSession();
    }

    function getActiveTabIdFromDomJasa() {
        var activeTab = document.querySelector('#penjualan-jasa-tabs .nav-link.active');
        if (activeTab) {
            var href = activeTab.getAttribute('href') || '';
            if (href.charAt(0) === '#') {
                return href.substring(1);
            }
        }
        var tabInput = document.getElementById('penjualan_active_tab_input');
        return tabInput && tabInput.value ? tabInput.value : 'tab-penjualan-jasa-semua';
    }

    function setPenjualanActiveTabInput(tabId) {
        var tabInput = document.getElementById('penjualan_active_tab_input');
        if (tabInput && tabId) {
            tabInput.value = tabId;
        }
    }

    function initPenjualanJasaTabs() {
        if (!window.jQuery) {
            return;
        }
        jQuery('#penjualan-jasa-tabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
            var href = e.target.getAttribute('href') || '';
            var tabId = href.charAt(0) === '#' ? href.substring(1) : href;
            setPenjualanActiveTabInput(tabId);
        });
    }

    var formCariPenjualan = document.getElementById('form-cari-penjualan');
    if (formCariPenjualan) {
        formCariPenjualan.addEventListener('submit', function() {
            var tgl = getTanggalFilterPenjualan();
            if (tgl.awal && tgl.akhir) {
                saveFilterTanggalSession(tgl.awal, tgl.akhir);
            }
            setPenjualanActiveTabInput(getActiveTabIdFromDomJasa());
        });
    }

    if (document.readyState === 'complete') {
        initAutoCariPenjualan();
        initLinkInputPenjualanBaru();
        initPenjualanJasaTabs();
    } else {
        window.addEventListener('load', function() {
            initAutoCariPenjualan();
            initLinkInputPenjualanBaru();
            initPenjualanJasaTabs();
        });
    }
})();
</script>

<?php if ($penjualan_can_view_belum_persediaan) : ?>
<?php
$pj_ref_cfg = array(
    'table_sel' => '#tglSPOPFreezeJasaBelumPersediaan',
    'subtabs_content' => '#jasa-persediaan-subtabs-content',
    'subtabs_ul' => '#jasa-persediaan-subtabs',
    'main_tab_href' => '#tab-penjualan-jasa-belum-persediaan',
    'main_tabs' => '#penjualan-jasa-tabs',
    'badge_link' => '#tab-penjualan-jasa-belum-persediaan-link',
    'session_subtab_key' => 'pj_jasa_persediaan_subtab',
    'subtab_manual_id' => 'jasa-persediaan-manual',
);
include dirname(__DIR__) . '/tbl_penjualan/_adminlte310_penjualan_belum_persediaan_referensi_init.php';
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
        var form = document.getElementById('form-cari-penjualan');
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
    function submitCariPenjualanOtomatis() {
        clearTimeout(submitTimer);
        submitTimer = setTimeout(function() {
            var form = document.getElementById('form-cari-penjualan');
            if (!form) return;
            if (!syncHiddenFromBulan()) return;
            form.submit();
        }, 350);
    }
    window.submitCariPenjualanOtomatis = submitCariPenjualanOtomatis;
    function initFilterBulanPicker() {
        var form = document.getElementById('form-cari-penjualan');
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
            submitCariPenjualanOtomatis();
        });
        var inp = form.querySelector('input[name="filter_bulan"]');
        if (inp) inp.addEventListener('change', submitCariPenjualanOtomatis);
    }
    if (document.readyState === 'complete') initFilterBulanPicker();
    else window.addEventListener('load', initFilterBulanPicker);
})();
</script>
