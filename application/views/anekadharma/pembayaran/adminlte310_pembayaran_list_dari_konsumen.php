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
                        <div class="d-flex align-items-center">
                            <i class="fas fa-file-invoice-dollar mr-2" aria-hidden="true"></i>
                            <strong>DATA PENJUALAN KE KONSUMEN</strong>
                        </div>
                    </div>
                    <br />



                    <div class="card-body">

                        <table id="example" class="table table-hover table-striped w-100">
                            <thead>
                                <tr>
                                    <th style="text-align:center" width="10px">No</th>
                                    <!-- <th style="text-align:center" width="100px">Action</th> -->
                                    <th style="text-align:center">Nama KONSUMEN/UNIT</th>
                                    <th style="text-align:center">Action</th>
                                    <th style="text-align:center">Total Pembayaran</th>
                                    <th style="text-align:center">Total Belanja</th>
                                    <th style="text-align:center">Total Accounting</th>
                                    <th style="text-align:center">Kekurangan</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $start = 0;
                                foreach ($Data_konsumen_tagihan as $list_data) {

                                    $uuid_konsumen_proses = $list_data->uuid_konsumen;

                                    $sql = "SELECT uuid_konsumen, SUM(tbl_penjualan_pembayaran.nominal_bayar) as nominal_bayar FROM tbl_penjualan_pembayaran WHERE tbl_penjualan_pembayaran.uuid_konsumen='$uuid_konsumen_proses' GROUP BY tbl_penjualan_pembayaran.uuid_konsumen";

                                    $Data_konsumen_pembayaran = $this->db->query($sql)->row();
                                    $nominal_bayar_pembayaran = ($Data_konsumen_pembayaran) ? $Data_konsumen_pembayaran->nominal_bayar : 0;

                                    // CEK PENJUALAN ACCOUNTING
                                    $GET_KONSUMEN = $list_data->uuid_konsumen;
                                    $this->db->where('uuid_konsumen', $GET_KONSUMEN);
                                    //$this->db->where('password',  $test);
                                    $GET_tbl_penjualan_accounting = $this->db->get('tbl_penjualan_accounting');

                                    if ($GET_tbl_penjualan_accounting->num_rows() > 0) {

                                        $sql = "SELECT SUM( tbl_penjualan_accounting_a.jumlah *  tbl_penjualan_accounting_a.harga_satuan) as total_belanja_accounting, 
                                                        tbl_penjualan_accounting_a.uuid_konsumen as uuid_konsumen, 
                                                        tbl_penjualan_accounting_a.konsumen_nama as nama_konsumen                                                        
                                                        FROM  tbl_penjualan_accounting  tbl_penjualan_accounting_a
                                                        WHERE uuid_konsumen = '$GET_KONSUMEN' ";

                                        $row_tagihan_accounting = $this->db->query($sql)->row();
                                        $Data_konsumen_tagihan_accounting = ($row_tagihan_accounting) ? $row_tagihan_accounting->total_belanja_accounting : 0;

                                        // echo $Data_konsumen_tagihan_accounting;
                                    } else {
                                        $Data_konsumen_tagihan_accounting = 0;
                                        // echo "0";
                                    }
                                    // CEK PENJUALAN ACCOUNTING



                                    // PEMBAYARAN ACCOUNTING

                                    // $uuid_konsumen_proses = $list_data->uuid_konsumen;

                                    $sql = "SELECT uuid_konsumen, SUM(tbl_penjualan_accounting_pembayaran.nominal_bayar) as nominal_bayar FROM tbl_penjualan_accounting_pembayaran WHERE tbl_penjualan_accounting_pembayaran.uuid_konsumen='$uuid_konsumen_proses' GROUP BY tbl_penjualan_accounting_pembayaran.uuid_konsumen";

                                    $Data_konsumen_pembayaran_accounting = $this->db->query($sql)->row();
                                    $nominal_bayar_accounting = ($Data_konsumen_pembayaran_accounting) ? $Data_konsumen_pembayaran_accounting->nominal_bayar : 0;

                                    // END OF PEMBAYARAN ACCOUNTING

                                    // TERBAYAR
                                    $Total_terbayar = $nominal_bayar_pembayaran + $nominal_bayar_accounting;

                                    $x_kekurangan = ($list_data->total_belanja + $Data_konsumen_tagihan_accounting) - ($nominal_bayar_pembayaran + $nominal_bayar_accounting);
                                ?>
                                    <tr>
                                        <td><?php echo ++$start ?></td>
                                        <td align="left">
                                            <?php
                                            echo $list_data->nama_konsumen;
                                            // echo "&nbsp &nbsp";
                                            // echo anchor(site_url('tbl_pembelian/pembayaran'), '<i class="fa fa-pencil-square-o" aria-hidden="true">PEMBAYARAN</i>', 'class="btn btn-warning btn-xs"');
                                            ?>
                                        </td>
                                        <td align="left">
                                            <?php

                                            if ($x_kekurangan <= 0) {
                                                echo anchor(site_url('tbl_pembelian/tagihan_per_uuid_konsumen/' . $list_data->uuid_konsumen), '<i class="fa fa-pencil-square-o" aria-hidden="true">LUNAS</i>', 'class="btn btn-success btn-xs"');
                                            } else {
                                                echo anchor(site_url('tbl_pembelian/tagihan_per_uuid_konsumen/' . $list_data->uuid_konsumen), '<i class="fa fa-pencil-square-o" aria-hidden="true">PEMBAYARAN</i>', 'class="btn btn-warning btn-xs"');
                                            }

                                            // echo $list_data->nama_konsumen;
                                            // echo "&nbsp &nbsp";

                                            ?>
                                        </td>
                                        <!-- <td align="left"><?php //echo $list_data->jumlah_belanja; 
                                                                ?></td> -->
                                        <td align="right"><?php
                                                            echo '<span style="color:green;text-align:right;"> ' . number_format($Total_terbayar, 2, ',', '.') . '</span>';
                                                            ?></td>

                                        <td align="right"><?php
                                                            // echo nominal($list_data->total_belanja); 
                                                            echo number_format($list_data->total_belanja, 2, ',', '.');
                                                            ?>
                                        </td>


                                        <td align="right">
                                            <?php
                                            // echo $Data_konsumen_tagihan_accounting;
                                            echo number_format($Data_konsumen_tagihan_accounting, 2, ',', '.');
                                            ?>
                                        </td>

                                        <td align="right">
                                            <?php


                                            if ($x_kekurangan > 0) {
                                                echo '<span style="color:red;text-align:right;"> -' . number_format($x_kekurangan, 2, ',', '.') . '</span>';
                                            } else {
                                                echo '<span style="color:green;text-align:right;"> ' . number_format($x_kekurangan, 2, ',', '.') . '</span>';
                                            }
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
    </section>
</div>

<link rel="stylesheet" href="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/css/jquery.dataTables.min.css">
<style type="text/css">
    div.dataTables_wrapper {
        width: 100%;
        margin: 0 auto;
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        body.customer-payment-list-page {
            background: #f1f5fb;
        }

        body.customer-payment-list-page .content-wrapper {
            background: linear-gradient(180deg, #f5f8fd 0%, #eef3fa 100%);
        }

        body.customer-payment-list-page .content-header {
            display: none;
        }

        body.customer-payment-list-page section.content {
            padding: 12px 10px 24px;
        }

        body.customer-payment-list-page section.content > .box,
        body.customer-payment-list-page section.content > .box > .col-md-12 {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        body.customer-payment-list-page .card-primary {
            overflow: hidden;
            margin-bottom: 14px;
            border: 0;
            border-radius: 15px;
            box-shadow: 0 8px 22px rgba(24, 55, 96, 0.1);
        }

        body.customer-payment-list-page .card-header {
            padding: 14px;
            font-size: 15px;
            line-height: 1.4;
        }

        body.customer-payment-list-page .card-body {
            padding: 12px 10px;
        }

        body.customer-payment-list-page .dataTables_wrapper .row:first-child {
            display: flex;
            margin: 0 0 12px;
            row-gap: 8px;
        }

        body.customer-payment-list-page .dataTables_wrapper .row:first-child > div {
            flex: 0 0 100%;
            max-width: 100%;
            padding: 0;
        }

        body.customer-payment-list-page .dataTables_length label,
        body.customer-payment-list-page .dataTables_filter label {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            white-space: nowrap;
        }

        body.customer-payment-list-page .dataTables_filter {
            text-align: left;
        }

        body.customer-payment-list-page .dataTables_filter input {
            flex: 1 1 auto;
            width: auto !important;
            min-width: 0;
            margin: 0 !important;
        }

        body.customer-payment-list-page .dataTables_length select {
            margin: 0 !important;
        }

        body.customer-payment-list-page table.dataTable {
            width: 100% !important;
            margin: 0 !important;
        }

        body.customer-payment-list-page table.dataTable thead th,
        body.customer-payment-list-page table.dataTable tbody td {
            padding: 9px 7px;
            vertical-align: middle;
        }

        body.customer-payment-list-page table.dataTable tbody td {
            overflow-wrap: anywhere;
        }

        body.customer-payment-list-page table.dataTable .btn {
            white-space: nowrap;
        }

        body.customer-payment-list-page .dataTables_info {
            padding-top: 12px;
            font-size: 12px;
        }

        body.customer-payment-list-page .dataTables_paginate {
            padding-top: 8px;
        }

        body.customer-payment-list-page .dataTables_paginate .pagination {
            flex-wrap: wrap;
            justify-content: center;
            margin: 0;
        }

        body.customer-payment-list-page table.dataTable.dtr-inline.collapsed > tbody > tr > td:first-child:before,
        body.customer-payment-list-page table.dataTable.dtr-inline.collapsed > tbody > tr > th:first-child:before {
            top: 50%;
            transform: translateY(-50%);
        }

        body.customer-payment-list-page table.dataTable > tbody > tr.child ul.dtr-details {
            display: block;
            width: 100%;
        }

        body.customer-payment-list-page table.dataTable > tbody > tr.child ul.dtr-details > li {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 8px;
            padding: 8px 0;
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
                    "targets": 1
                },
                {
                    "responsivePriority": 2,
                    "targets": 2
                },
                {
                    "responsivePriority": 3,
                    "targets": 6
                },
                {
                    "responsivePriority": 4,
                    "targets": 0
                },
                {
                    "responsivePriority": 5,
                    "targets": 3
                },
                {
                    "responsivePriority": 6,
                    "targets": 4
                },
                {
                    "responsivePriority": 7,
                    "targets": 5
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