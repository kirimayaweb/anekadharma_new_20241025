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



        <div class="box box-warning box-solid">

            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <div class="bea-operasional-header">
                            <strong class="bea-operasional-title">
                                <i class="fas fa-money-bill-wave mr-2" aria-hidden="true"></i>
                                PEMBAYARAN BEA OPERASIONAL
                            </strong>
                            <div class="bea-operasional-actions">
                                <?php echo anchor(
                                    site_url('Tbl_bea_operasional/input_saldo'),
                                    '<i class="fas fa-plus-circle" aria-hidden="true"></i> Input Saldo',
                                    'class="btn btn-danger"'
                                ); ?>
                                <?php echo anchor(
                                    site_url('Tbl_bea_operasional/pembayaran'),
                                    '<i class="fas fa-money-check-alt" aria-hidden="true"></i> Pembayaran',
                                    'class="btn btn-success"'
                                ); ?>
                                <?php echo anchor(
                                    site_url('Tbl_bea_operasional/excel'),
                                    '<i class="fas fa-file-excel" aria-hidden="true"></i> Cetak ke Excel',
                                    'class="btn btn-success"'
                                ); ?>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-sm-12">
                                <div class="card card-primary card-tabs">

                                    <div class="card-body">
                                        <div class="tab-content" id="custom-tabs-one-tabContent">
                                            <div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">

                                                <div class="row">
                                                    <!-- <div class="col-1"></div> -->
                                                    <div class="col-6">
                                                        <?php //echo anchor(site_url('Sys_unit_produk/create_unit/'.$uuid_unit_selected), 'Input Hasil / Produk Unit: ' . $nama_unit, 'class="btn btn-success"'); 
                                                        ?>
                                                    </div>
                                                </div>

                                                <p class="bea-operasional-mobile-hint d-md-none">
                                                    Ketuk ikon tambah pada baris untuk melihat rincian transaksi.
                                                </p>

                                                <table id="example" class="table table-hover table-striped w-100">
                                                    <thead>
                                                        <tr>
                                                            <th width="80px">No</th>
                                                            <th width="200px">Action</th>
                                                            <th>Tanggal</th>
                                                            <th>Unit</th>
                                                            <th>Keterangan</th>
                                                            <th>Debet</th>
                                                            <th>Kredit</th>
                                                            <th>Saldo</th>
                                                            <!-- <th>Id Usr</th> -->

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $start = 0;
                                                        $get_saldo = 0;
                                                        $get_Total_debet = 0;
                                                        $get_Total_kredit = 0;

                                                        foreach ($Tbl_bea_operasional_data as $list_data) {
                                                        ?>
                                                            <tr>
                                                                <td style="text-align:center"><?php echo ++$start ?></td>
                                                                <td style="text-align:left">
                                                                    <?php
                                                                    if ($list_data->debet > 0) {
                                                                        echo anchor(site_url('Tbl_bea_operasional/pembayaran_update/' . $list_data->id), '<i class="fa fa-pencil-square-o">Ubah</i>', array('title' => 'edit', 'class' => 'btn btn-warning btn-sm'));
                                                                    } else {
                                                                        if ($list_data->uuid_spop) {
                                                                            echo anchor(site_url('Tbl_bea_operasional/pembayaran_update/' . $list_data->id .'/'. $list_data->uuid_spop), '<i class="fa fa-pencil-square-o">Ubah</i>', array('title' => 'edit', 'class' => 'btn btn-warning btn-sm'));
                                                                        } else {
                                                                            echo anchor(site_url('Tbl_bea_operasional/pembayaran_update/' . $list_data->id), '<i class="fa fa-pencil-square-o">Ubah</i>', array('title' => 'edit', 'class' => 'btn btn-warning btn-sm'));
                                                                        }
                                                                    }
                                                                    echo ' ';
                                                                    echo anchor(site_url('Tbl_bea_operasional/delete/' . $list_data->id), '<i class="fa fa-trash-o">Hapus</i>', 'title="delete" class="btn btn-danger btn-sm" onclick="javasciprt: return confirm(\'Are You Sure ?\')"');
                                                                    ?>
                                                                </td>
                                                                <td style="text-align:center">
                                                                    <?php
                                                                    echo date("d-m-Y", strtotime($list_data->tanggal));
                                                                    ?>
                                                                </td>
                                                                <td style="text-align:left"><?php echo $list_data->unit; ?> </td>
                                                                <td style="text-align:left"><?php echo $list_data->keterangan; ?> </td>
                                                                <td style="text-align:right">
                                                                    <?php
                                                                    // echo nominal($list_data->debet);
                                                                    echo number_format($list_data->debet, 2, ',', '.');
                                                                    $get_Total_debet = $get_Total_debet + $list_data->debet;
                                                                    ?>
                                                                </td>
                                                                <td style="text-align:right">
                                                                    <?php
                                                                    // echo nominal($list_data->kredit);
                                                                    echo number_format($list_data->kredit, 2, ',', '.');
                                                                    $get_Total_kredit = $get_Total_kredit + $list_data->kredit;
                                                                    ?>
                                                                </td>
                                                                <td style="text-align:right">
                                                                    <?php
                                                                    if ($get_saldo == 0) {
                                                                        // echo nominal($list_data->debet - $list_data->kredit);
                                                                        $get_saldo = $list_data->debet - $list_data->kredit;
                                                                    } else {
                                                                        // echo nominal($get_saldo + $list_data->debet - $list_data->kredit);
                                                                        $get_saldo = $get_saldo + $list_data->debet - $list_data->kredit;
                                                                    }
                                                                    // echo nominal($get_saldo);
                                                                    echo number_format($get_saldo, 2, ',', '.');
                                                                    ?>
                                                                </td>


                                                            </tr>
                                                        <?php
                                                        }
                                                        ?>


                                                    </tbody>

                                                    <tfoot>
                                                        <tr>
                                                            <th width="80px"></th>
                                                            <!-- <th>Uuid Kas Kecil</th> -->
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th style="font-size:1.5vw;font-weight: bold;text-align:right;color:black;">TOTAL</th>
                                                            <th class="bea-operasional-total"><?php echo number_format($get_Total_debet, 2, ',', '.'); ?></th>
                                                            <th class="bea-operasional-total"><?php echo number_format($get_Total_kredit, 2, ',', '.'); ?></th>
                                                            <th class="bea-operasional-total"><?php echo number_format($get_saldo, 2, ',', '.'); ?></th>
                                                            <!-- <th>Id Usr</th> -->
                                                            <!-- <th width="200px"></th> -->
                                                        </tr>

                                                    </tfoot>



                                                </table>

                                                <div class="bea-operasional-mobile-summary d-md-none" aria-label="Ringkasan total biaya operasional">
                                                    <div>
                                                        <span>Total Debet</span>
                                                        <strong><?php echo number_format($get_Total_debet, 2, ',', '.'); ?></strong>
                                                    </div>
                                                    <div>
                                                        <span>Total Kredit</span>
                                                        <strong><?php echo number_format($get_Total_kredit, 2, ',', '.'); ?></strong>
                                                    </div>
                                                    <div>
                                                        <span>Saldo Akhir</span>
                                                        <strong><?php echo number_format($get_saldo, 2, ',', '.'); ?></strong>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                    <!-- /.card -->
                                </div>
                            </div>

                        </div>



                    </div>
                    <!-- /.card-body -->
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

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        body.bea-operasional-list-page {
            background: #f1f5fb;
        }

        body.bea-operasional-list-page .content-wrapper {
            background: linear-gradient(180deg, #f5f8fd 0%, #eef3fa 100%);
        }

        body.bea-operasional-list-page .content-header {
            display: none;
        }

        body.bea-operasional-list-page section.content {
            padding: 12px 10px 24px;
        }

        body.bea-operasional-list-page section.content > .box,
        body.bea-operasional-list-page section.content > .box > .col-md-12 {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        body.bea-operasional-list-page .card-primary {
            overflow: hidden;
            margin-bottom: 14px;
            border: 0;
            border-radius: 15px;
            box-shadow: 0 8px 22px rgba(24, 55, 96, 0.1);
        }

        body.bea-operasional-list-page .card-header {
            padding: 14px;
        }

        body.bea-operasional-list-page .bea-operasional-header {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        body.bea-operasional-list-page .bea-operasional-title {
            font-size: 15px;
            line-height: 1.4;
        }

        body.bea-operasional-list-page .bea-operasional-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        body.bea-operasional-list-page .bea-operasional-actions .btn {
            display: inline-flex;
            min-width: 0;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px;
            font-size: 13px;
            white-space: nowrap;
        }

        body.bea-operasional-list-page .card-body {
            padding: 12px 10px;
        }

        body.bea-operasional-list-page .card-tabs {
            border: 0;
            box-shadow: none;
        }

        body.bea-operasional-list-page .bea-operasional-mobile-hint {
            margin: 0 0 8px;
            color: #64748b;
            font-size: 12px;
        }

        body.bea-operasional-list-page .dataTables_wrapper .row:first-child {
            display: flex;
            margin: 0 0 12px;
            row-gap: 8px;
        }

        body.bea-operasional-list-page .dataTables_wrapper .row:first-child > div {
            flex: 0 0 100%;
            max-width: 100%;
            padding: 0;
        }

        body.bea-operasional-list-page .dataTables_length label,
        body.bea-operasional-list-page .dataTables_filter label {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            white-space: nowrap;
        }

        body.bea-operasional-list-page .dataTables_filter {
            text-align: left;
        }

        body.bea-operasional-list-page .dataTables_filter input {
            flex: 1 1 auto;
            width: auto !important;
            min-width: 0;
            margin: 0 !important;
        }

        body.bea-operasional-list-page .dataTables_length select {
            margin: 0 !important;
        }

        body.bea-operasional-list-page table.dataTable {
            width: 100% !important;
            margin: 0 !important;
        }

        body.bea-operasional-list-page table.dataTable thead th,
        body.bea-operasional-list-page table.dataTable tbody td {
            padding: 9px 7px;
            vertical-align: middle;
        }

        body.bea-operasional-list-page table.dataTable tbody td {
            overflow-wrap: anywhere;
        }

        body.bea-operasional-list-page table.dataTable .btn {
            margin: 2px;
            white-space: nowrap;
        }

        body.bea-operasional-list-page table.dataTable tfoot th {
            font-size: 12px !important;
            white-space: nowrap;
        }

        body.bea-operasional-list-page .dataTables_info {
            padding-top: 12px;
            font-size: 12px;
        }

        body.bea-operasional-list-page .dataTables_paginate {
            padding-top: 8px;
        }

        body.bea-operasional-list-page .dataTables_paginate .pagination {
            flex-wrap: wrap;
            justify-content: center;
            margin: 0;
        }

        body.bea-operasional-list-page table.dataTable.dtr-inline.collapsed > tbody > tr > td:first-child:before,
        body.bea-operasional-list-page table.dataTable.dtr-inline.collapsed > tbody > tr > th:first-child:before {
            top: 50%;
            transform: translateY(-50%);
        }

        body.bea-operasional-list-page table.dataTable > tbody > tr.child ul.dtr-details {
            display: block;
            width: 100%;
        }

        body.bea-operasional-list-page table.dataTable > tbody > tr.child ul.dtr-details > li {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 8px;
            padding: 8px 0;
        }

        body.bea-operasional-list-page .bea-operasional-mobile-summary {
            display: grid;
            gap: 8px;
            margin-top: 12px;
            padding: 12px;
            border: 1px solid #e3eaf3;
            border-radius: 12px;
            background: #f8fafc;
        }

        body.bea-operasional-list-page .bea-operasional-mobile-summary > div {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: #526277;
            font-size: 13px;
        }

        body.bea-operasional-list-page .bea-operasional-mobile-summary strong {
            color: #20344d;
            text-align: right;
            overflow-wrap: anywhere;
        }
    }
</style>

<script src="<?php echo base_url();?>assets/offline-vendor/jquery/3.5.1/jquery.js"></script>
<script src="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#example').DataTable({
            "responsive": true,
            "autoWidth": false,
            "columnDefs": [{
                    "responsivePriority": 1,
                    "targets": 2
                },
                {
                    "responsivePriority": 2,
                    "targets": 3
                },
                {
                    "responsivePriority": 3,
                    "targets": 4
                },
                {
                    "responsivePriority": 4,
                    "targets": 7
                },
                {
                    "responsivePriority": 5,
                    "targets": 1
                },
                {
                    "responsivePriority": 6,
                    "targets": 0
                },
                {
                    "responsivePriority": 7,
                    "targets": [5, 6]
                }
            ]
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