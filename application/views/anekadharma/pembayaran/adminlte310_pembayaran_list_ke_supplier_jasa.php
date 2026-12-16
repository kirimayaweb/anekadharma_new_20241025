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
                <div class="card card-warning">
                    <div class="card-header">
                        <strong class="supplier-jasa-payment-title">
                            <i class="fas fa-file-invoice-dollar mr-2" aria-hidden="true"></i>
                            DATA BELANJA (PEMBAYARAN JASA)
                        </strong>
                    </div>

                    <div class="card-body">
                        <p class="supplier-jasa-payment-mobile-hint d-md-none">
                            Ketuk ikon tambah pada baris untuk melihat rincian pembayaran.
                        </p>
                        <table id="tglSPOPFreeze" class="table table-hover table-striped w-100">
                            <thead>
                                <tr>
                                    <th style="text-align:center" width="10px">No</th>
                                    <th>Tanggal</th>
                                    <th>SPOP</th>
                                    <th>Nama SUPPLIER</th>
                                    <th>Jumlah Tagihan</th>
                                    <th>Transfer</th>
                                    <th>Kas Kecil</th>
                                    <th>Kekurangan</th>
                                    <!-- <th>Kas/Bank</th> -->
                                    <th>Action</th>

                                </tr>
                            </thead>



                            <?php

                            ?>
                            <tbody>
                                <?php
                                $start = 0;
                                $Total_pembelian = 0;
                                $Total_pembayaran = 0;
                                $Total_kekurangan = 0;
                                $TOTAL_BAYAR_TRANSFER = 0;
                                $TOTAL_BAYAR_KAS_KECIL = 0;
                                foreach ($Data_supplier_tagihan as $list_data) {

                                    $data_pembelian_per_spop = $this->Tbl_pembelian_model->get_by_uuid_spop($list_data->uuid_spop);

                                    // print_r($data_pembelian_per_spop);

                                    // PEMBAYARAN TRANSFER PER UID_SPOP
                                    $this->db->where('uuid_spop', $list_data->uuid_spop);
                                    $Query_data_pengajuan_bayar_by_uuid_spop = $this->db->get('tbl_pembelian_pengajuan_bayar');
                                    $Get_data_TERBAYAR_VIA_TRANSFER_by_uuid_spop = $Query_data_pengajuan_bayar_by_uuid_spop->result();


                                    // PEMBAYARAN KAS PER UUID_SPOP

                                    $this->db->where('uuid_spop', $list_data->uuid_spop);
                                    $Query_data_KAS_KECIL_by_uuid_spop = $this->db->get('tbl_kas_kecil');
                                    $Get_data_TERBAYAR_VIA_KAS_ECIL_by_uuid_spop = $Query_data_KAS_KECIL_by_uuid_spop->result();


                                ?>

                                    <tr>
                                        <td><?php echo ++$start ?></td>
                                        <td>
                                            <?php
                                            echo date("d M Y", strtotime($data_pembelian_per_spop->tgl_po));


                                            ?>
                                        </td>
                                        <td><?php echo $data_pembelian_per_spop->spop ?></td>
                                        <td align="left"><?php echo $list_data->supplier_nama; ?></td>

                                        <!-- KOLOM PEMBELIAN -->
                                        <td align="right">
                                            <?php



                                            //   if ($list_data->nominal_pengajuan > 0) {
                                            //                 echo nominal($list_data->nominal_pengajuan);
                                            //                 $Total_pembelian = $Total_pembelian + $list_data->nominal_pengajuan;
                                            //             } else {
                                            echo nominal($list_data->total_pembelian);
                                            $Total_pembelian = $Total_pembelian + $list_data->total_pembelian;
                                            // }
                                            // echo "<br/>";
                                            // echo $Total_pembelian;

                                            ?>
                                        </td>


                                        <!-- KOLOM PEMBAYARAN TRANSFER -->

                                        <!-- CEK DATA PEMBAYARAN DI TABEL KAS KECIL, PEMBAYARAN PEMBELIAN, JIKA JUMLAH = TOTAL PEMBELIAN MAKA = LUNAS 
                                         
                                        ==> JUMLAH TOTAL PEMBAYARAN:

                                        
                                        -->

                                        <?php

                                        $sql_pembayaran = "SELECT `uuid_spop`, sum(`nominal_pengajuan`) as total_sudah_terbayar FROM `tbl_pembelian_pengajuan_bayar` WHERE `uuid_spop`='" . $list_data->uuid_spop . "' GROUP by `uuid_spop`";

                                        $Data_Pembayaran_uuid_spop = $this->db->query($sql_pembayaran)->row();

                                        ?>

                                        <td align="right">
                                            <?php
                                            // if ($list_data->statuslu == "U") {
                                            //     // echo nominal($list_data->nominal_pengajuan);

                                            //     // cek di tabel pengajuan bayar , apakah ada proses pembayaran dari fiel tanggal bayar

                                            //     // print_r($Query_data_pengajuan_bayar_by_uuid_spop->num_rows());

                                            //     if ($Query_data_pengajuan_bayar_by_uuid_spop->num_rows() > 0) {

                                            //         foreach ($Query_data_pengajuan_bayar_by_uuid_spop->result() as $list_data_pengajuan_bayar) {
                                            //             $Total_pengajuan_bayar = 0;
                                            //             if ($list_data_pengajuan_bayar->tgl_pembayaran) {
                                            //                 // echo "ada pembayaran";
                                            //                 // echo "<br/>";
                                            //                 $Total_pengajuan_bayar = $Total_pengajuan_bayar + $list_data_pengajuan_bayar->nominal_pengajuan;

                                            //                 echo $Total_pengajuan_bayar;
                                            //             }
                                            //         }
                                            //     }


                                            //     // echo number_format($list_data->nominal_pengajuan, 2, ',', '.');
                                            //     // $Total_pembayaran = $Total_pembayaran + $Total_pengajuan_bayar;

                                            // } elseif ($list_data->statuslu == "L" and $list_data->kas_bank == "kas") {

                                            //     // echo nominal($list_data->total_pembelian);
                                            //     // if ($list_data->nominal_pengajuan > 0) {
                                            //     //     echo number_format($list_data->nominal_pengajuan, 2, ',', '.');
                                            //     //     $Total_pembayaran = $Total_pembayaran + $list_data->nominal_pengajuan;
                                            //     // } else {
                                            //     echo number_format($list_data->total_pembelian, 2, ',', '.');
                                            //     $Total_pembayaran = $Total_pembayaran + $list_data->total_pembelian;
                                            //     // }

                                            // } elseif ($list_data->statuslu == "L" and $list_data->kas_bank == "bank") {

                                            //     // echo nominal($list_data->total_pembelian);
                                            //     // if ($list_data->nominal_pengajuan > 0) {
                                            //     //     echo number_format($list_data->nominal_pengajuan, 2, ',', '.');
                                            //     //     $Total_pembayaran = $Total_pembayaran + $list_data->nominal_pengajuan;
                                            //     // } else {
                                            //     echo number_format($list_data->total_pembelian, 2, ',', '.');
                                            //     $Total_pembayaran = $Total_pembayaran + $list_data->total_pembelian;
                                            //     // }

                                            // } elseif ($list_data->statuslu == "L") {

                                            //     // echo nominal($list_data->total_pembelian);
                                            //     // if ($list_data->nominal_pengajuan > 0) {
                                            //     //     echo number_format($list_data->nominal_pengajuan, 2, ',', '.');
                                            //     //     $Total_pembayaran = $Total_pembayaran + $list_data->nominal_pengajuan;
                                            //     // } else {
                                            //     echo number_format($list_data->total_pembelian, 2, ',', '.');
                                            //     $Total_pembayaran = $Total_pembayaran + $list_data->total_pembelian;
                                            //     // }
                                            // }

                                            // NOTE:
                                            //  L KAS ==> DARI TABEL KAS KECIL
                                            //  L BANK ?  ==> DARI FORM MANA ?
                                            // L ??? tanpa kas/bank
                                            $start_TRANSFER = 0;
                                            $uuid_SPOP_TRANSFER = 0;
                                            foreach ($Get_data_TERBAYAR_VIA_TRANSFER_by_uuid_spop as $list_data_TRANSFER) {
                                                if ($start_TRANSFER > 0) {
                                                    echo "<br/>";
                                                }

                                                // echo $list_data_TRANSFER->nominal_pengajuan;
                                                echo number_format($list_data_TRANSFER->nominal_pengajuan, 2, ',', '.');

                                                $uuid_SPOP_TRANSFER = $uuid_SPOP_TRANSFER + $list_data_TRANSFER->nominal_pengajuan;
                                                $TOTAL_BAYAR_TRANSFER = $TOTAL_BAYAR_TRANSFER + $list_data_TRANSFER->nominal_pengajuan;


                                                // echo "<br/>";

                                                echo anchor(site_url('tbl_pembelian_jasa/update_pembayaran_ke_supplier/' . $list_data_TRANSFER->id), '<i class="fa fa-pencil-square-o" aria-hidden="true">UBAH  </i>', 'class="btn btn-warning btn-xs"');

                                                // echo anchor(site_url('tbl_pembelian/delete_pembayaran_dari_supplier/' . $list_data->uuid_spop), '<i class="fa fa-trash-o" aria-hidden="true">HAPUS</i>', 'class="btn btn-danger btn-sm" Delete', 'onclick="javasciprt: return confirm(\'Are You Sure ?\')"');

                                                echo anchor(site_url('tbl_pembelian_jasa/delete_pembayaran_dari_supplier/' . $list_data_TRANSFER->id), '<i class="fa fa-trash-o">HAPUS</i>', 'title="delete" class="btn btn-danger btn-sm" onclick="javasciprt: return confirm(\'Anda Yakin Akan MENGHAPUS Data ini ?\')"');
                                           
                                                ++$start_TRANSFER;
                                            }


                                            ?>
                                        </td>

                                        <!-- Pembayaran kas kecil -->
                                        <td align="right">



                                            <?php
                                            $start_KAS_KECIL = 0;
                                            $UUID_SPOP_KAS_KECIL = 0;
                                            foreach ($Get_data_TERBAYAR_VIA_KAS_ECIL_by_uuid_spop as $list_data_KAS_KECIL) {
                                                if ($start_KAS_KECIL > 0) {
                                                    echo "<br/>";
                                                }

                                                // echo $list_data_KAS_KECIL->kredit;
                                                echo number_format($list_data_KAS_KECIL->kredit, 2, ',', '.');

                                                $UUID_SPOP_KAS_KECIL = $UUID_SPOP_KAS_KECIL + $list_data_KAS_KECIL->kredit;
                                                $TOTAL_BAYAR_KAS_KECIL = $TOTAL_BAYAR_KAS_KECIL + $list_data_KAS_KECIL->kredit;

                                                ++$start_KAS_KECIL;
                                            }

                                            ?>

                                        </td>

                                        <!-- KOLOM HUTANG -->
                                        <td align="right">
                                            <?php

                                            // if ($list_data->statuslu == "U") {

                                            //     // echo nominal($list_data->total_pembelian);
                                            //     // echo "&nbsp &nbsp";

                                            //     $TOTAL_Nominal_pengajuan = $this->Tbl_pembelian_pengajuan_bayar_model->get_sumNominal_by_uuid_spop($list_data->uuid_spop)->total_pengajuan;

                                            //     // echo $TOTAL_Nominal_pengajuan;
                                            //     // if($list_data->nominal_pengajuan > 0){

                                            //     if ($list_data->nominal_pengajuan > 0) {
                                            //         // echo anchor(site_url('tbl_pembelian/cetak_pengajuan_bayar_per_spop/' . $list_data->uuid_pengajuan_bayar), '<i class="fa fa-pencil-square-o" aria-hidden="true">CETAK PENGAJUAN</i>', 'class="btn btn-success btn-xs" target="_blank"');
                                            //         if ($TOTAL_Nominal_pengajuan < $list_data->total_pembelian) {
                                            //             // echo "&nbsp &nbsp";
                                            //             // echo $TOTAL_Nominal_pengajuan;
                                            //             // echo "&nbsp &nbsp";
                                            //             // echo $list_data->total_pembelian;
                                            //             // echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">Buat Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs"');
                                            //             // echo "&nbsp &nbsp";
                                            //             // echo "-" . nominal($list_data->total_pembelian - $TOTAL_Nominal_pengajuan);
                                            //             echo "<font color='red'> -" .  number_format($list_data->total_pembelian - $TOTAL_Nominal_pengajuan, 2, ',', '.') . "</font>";

                                            //             // $Total_kekurangan = $Total_kekurangan + ($list_data->total_pembelian - $TOTAL_Nominal_pengajuan);
                                            //         }
                                            //     } else {
                                            //         // echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">Buat Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs"');
                                            //         // echo "&nbsp &nbsp";
                                            //         echo "<font color='red'> -" .  number_format($list_data->total_pembelian - $TOTAL_Nominal_pengajuan, 2, ',', '.') . "</font>";

                                            //         // $Total_kekurangan = $Total_kekurangan + $list_data->total_pembelian - $TOTAL_Nominal_pengajuan;
                                            //     }
                                            // } else {
                                            //     echo "LUNAS";
                                            // }

                                            $GET_KEKURANGAN = $list_data->total_pembelian - ($uuid_SPOP_TRANSFER + $UUID_SPOP_KAS_KECIL);
                                            if ($GET_KEKURANGAN > 0) {
                                                // echo $GET_KEKURANGAN;
                                                echo "<font color='red'> -" .  number_format($GET_KEKURANGAN, 2, ',', '.') . "</font>";
                                                $Total_kekurangan = $Total_kekurangan + $GET_KEKURANGAN;
                                                // echo $Total_kekurangan;
                                            } else {
                                                echo "LUNAS";
                                            }
                                            ?>
                                        </td>

                                        <!-- KOLOM STATUS KAS/BANK  -->
                                        <!-- <td align="left">
                                            <?php
                                            // echo $list_data->kas_bank;
                                            ?>
                                        </td> -->

                                        <!-- KOLOM CETAK PENGAJUAN -->
                                        <td align="right">
                                            <?php

                                            // if ($list_data->statuslu == "U") {


                                            //     if ($Query_data_pengajuan_bayar_by_uuid_spop->num_rows() > 0) {

                                            //         foreach ($Query_data_pengajuan_bayar_by_uuid_spop->result() as $list_data_pengajuan_bayar) {
                                            //             $Total_pengajuan_bayar = 0;
                                            //             if ($list_data_pengajuan_bayar->tgl_pembayaran) {
                                            //                 // echo "ada cetak pengajuan";
                                            //                 // echo "<br/>";
                                            //                 $Total_pengajuan_bayar = $Total_pengajuan_bayar + $list_data_pengajuan_bayar->nominal_pengajuan;

                                            //                 // echo $Total_pengajuan_bayar;
                                            //                 // echo "<br/>";

                                            //                 echo anchor(site_url('tbl_pembelian/cetak_pengajuan_bayar_per_spop/' . $list_data->uuid_pengajuan_bayar), '<i class="fa fa-pencil-square-o" aria-hidden="true">CETAK PENGAJUAN ' . number_format($Total_pengajuan_bayar, 2, ',', '.') . '</i>', 'class="btn btn-success btn-xs" target="_blank"');
                                            //             }
                                            //         }
                                            //     }




                                            //     if ($list_data->nominal_pengajuan > 0) {
                                            //         echo anchor(site_url('tbl_pembelian/cetak_pengajuan_bayar_per_spop/' . $list_data->uuid_pengajuan_bayar), '<i class="fa fa-pencil-square-o" aria-hidden="true">CETAK PENGAJUAN</i>', 'class="btn btn-success btn-xs" target="_blank"');
                                            //         if ($TOTAL_Nominal_pengajuan < $list_data->total_pembelian) {
                                            //             echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">Buat Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs"');
                                            //         }
                                            //     } else {
                                            //         echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">Buat Pengajuan Pembayaran</i>', 'class="btn btn-warning btn-xs"');
                                            //     }
                                            // }


                                            if ($GET_KEKURANGAN > 0) {


                                                if ($Query_data_pengajuan_bayar_by_uuid_spop->num_rows() > 0) {

                                                    foreach ($Query_data_pengajuan_bayar_by_uuid_spop->result() as $list_data_pengajuan_bayar) {
                                                        $Total_pengajuan_bayar = 0;
                                                        if ($list_data_pengajuan_bayar->tgl_pembayaran) {
                                                            // echo "ada cetak pengajuan";
                                                            // echo "<br/>";
                                                            $Total_pengajuan_bayar = $Total_pengajuan_bayar + $list_data_pengajuan_bayar->nominal_pengajuan;

                                                            // echo $Total_pengajuan_bayar;
                                                            // echo "<br/>";

                                                            echo anchor(site_url('tbl_pembelian_jasa/cetak_pengajuan_bayar_per_spop/' . $list_data_pengajuan_bayar->uuid_pengajuan_bayar), '<i class="fa fa-pencil-square-o" aria-hidden="true">CETAK PENGAJUAN ' . number_format($Total_pengajuan_bayar, 2, ',', '.') . '</i>', 'class="btn btn-success btn-xs" target="_blank"');
                                                        }
                                                    }
                                                }

                                                if ($list_data->uuid_spop) {
                                                    $this->load->helper('pembelian_persediaan');
                                                    $url_form_pembayaran_spop = pembelian_jasa_url_pengajuan_pembayaran_per_uuid_spop($this, $list_data->uuid_spop);
                                                    if ($url_form_pembayaran_spop !== '') {
                                                        echo anchor(
                                                            $url_form_pembayaran_spop,
                                                            '<i class="fa fa-pencil-square-o" aria-hidden="true">Buat Pengajuan Pembayaran (SPOP)</i>',
                                                            'class="btn btn-warning btn-xs" target="_blank"'
                                                        );
                                                    }
                                                }

                                                // echo $list_data->nominal_pengajuan;

                                                // if ($list_data->nominal_pengajuan > 0) {

                                                //     // echo anchor(site_url('tbl_pembelian/cetak_pengajuan_bayar_per_spop/' . $list_data->uuid_pengajuan_bayar), '<i class="fa fa-pencil-square-o" aria-hidden="true">CETAK PENGAJUAN</i>', 'class="btn btn-success btn-xs" target="_blank"');

                                                //     if ($TOTAL_Nominal_pengajuan < $list_data->total_pembelian) {
                                                //         echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">Buat Pengajuan Pembayaran X</i>', 'class="btn btn-warning btn-xs" target="_blank"');
                                                //     }
                                                // } else {
                                                //     echo anchor(site_url('tbl_pembelian/create_pembayaran/' . $list_data->uuid_spop), '<i class="fa fa-pencil-square-o" aria-hidden="true">Buat Pengajuan Pembayaran YY</i>', 'class="btn btn-warning btn-xs" target="_blank"');
                                                // }
                                            }



                                            ?>
                                        </td>


                                    </tr>
                                <?php
                                }
                                ?>


                            </tbody>

                            <tfoot>
                                <tr>
                                    <th style="text-align:center" width="10px"></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right"><?php echo number_format($Total_pembelian, 2, ',', '.'); ?> </th>
                                    <th style="text-align:right"><?php echo number_format($TOTAL_BAYAR_TRANSFER, 2, ',', '.'); ?></th>
                                    <th style="text-align:right"><?php echo number_format($TOTAL_BAYAR_KAS_KECIL, 2, ',', '.'); ?></th>
                                    <th style="text-align:right"><?php echo "<font color='red'> -" .  number_format($Total_kekurangan, 2, ',', '.') . "</font>"; ?></th>
                                    <!-- <th style="text-align:right"></th> -->
                                    <th></th>
                                </tr>

                            </tfoot>
                        </table>

                        <div class="supplier-jasa-payment-mobile-summary d-md-none" aria-label="Ringkasan pembayaran jasa">
                            <div>
                                <span>Jumlah Tagihan</span>
                                <strong><?php echo number_format($Total_pembelian, 2, ',', '.'); ?></strong>
                            </div>
                            <div>
                                <span>Transfer</span>
                                <strong><?php echo number_format($TOTAL_BAYAR_TRANSFER, 2, ',', '.'); ?></strong>
                            </div>
                            <div>
                                <span>Kas Kecil</span>
                                <strong><?php echo number_format($TOTAL_BAYAR_KAS_KECIL, 2, ',', '.'); ?></strong>
                            </div>
                            <div>
                                <span>Kekurangan</span>
                                <strong class="text-danger">-<?php echo number_format($Total_kekurangan, 2, ',', '.'); ?></strong>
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
        body.purchase-jasa-payment-supplier-page {
            background: #f1f5fb;
        }

        body.purchase-jasa-payment-supplier-page .content-wrapper {
            background: linear-gradient(180deg, #f5f8fd 0%, #eef3fa 100%);
        }

        body.purchase-jasa-payment-supplier-page .content-header {
            display: none;
        }

        body.purchase-jasa-payment-supplier-page section.content {
            padding: 12px 10px 24px;
        }

        body.purchase-jasa-payment-supplier-page section.content > .box,
        body.purchase-jasa-payment-supplier-page section.content > .box > .col-md-12 {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        body.purchase-jasa-payment-supplier-page .card-warning {
            overflow: hidden;
            margin-bottom: 14px;
            border: 0;
            border-radius: 15px;
            box-shadow: 0 8px 22px rgba(24, 55, 96, 0.1);
        }

        body.purchase-jasa-payment-supplier-page .card-header {
            padding: 14px;
            font-size: 15px;
            line-height: 1.4;
        }

        body.purchase-jasa-payment-supplier-page .card-body {
            padding: 12px 10px;
        }

        body.purchase-jasa-payment-supplier-page .supplier-jasa-payment-mobile-hint {
            margin: 0 0 8px;
            color: #64748b;
            font-size: 12px;
        }

        body.purchase-jasa-payment-supplier-page .dataTables_wrapper .row:first-child {
            display: flex;
            margin: 0 0 12px;
            row-gap: 8px;
        }

        body.purchase-jasa-payment-supplier-page .dataTables_wrapper .row:first-child > div {
            flex: 0 0 100%;
            max-width: 100%;
            padding: 0;
        }

        body.purchase-jasa-payment-supplier-page .dataTables_length label,
        body.purchase-jasa-payment-supplier-page .dataTables_filter label {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            white-space: nowrap;
        }

        body.purchase-jasa-payment-supplier-page .dataTables_filter {
            text-align: left;
        }

        body.purchase-jasa-payment-supplier-page .dataTables_filter input {
            flex: 1 1 auto;
            width: auto !important;
            min-width: 0;
            margin: 0 !important;
        }

        body.purchase-jasa-payment-supplier-page .dataTables_length select {
            margin: 0 !important;
        }

        body.purchase-jasa-payment-supplier-page table.dataTable {
            width: 100% !important;
            margin: 0 !important;
        }

        body.purchase-jasa-payment-supplier-page table.dataTable thead th,
        body.purchase-jasa-payment-supplier-page table.dataTable tbody td {
            padding: 9px 7px;
            vertical-align: middle;
        }

        body.purchase-jasa-payment-supplier-page table.dataTable tbody td {
            overflow-wrap: anywhere;
        }

        body.purchase-jasa-payment-supplier-page table.dataTable .btn {
            display: inline-flex;
            min-height: 34px;
            align-items: center;
            justify-content: center;
            margin: 3px 2px;
            white-space: normal;
        }

        body.purchase-jasa-payment-supplier-page table.dataTable tfoot {
            display: none !important;
        }

        body.purchase-jasa-payment-supplier-page .dataTables_info {
            padding-top: 12px;
            font-size: 12px;
        }

        body.purchase-jasa-payment-supplier-page .dataTables_paginate {
            padding-top: 8px;
        }

        body.purchase-jasa-payment-supplier-page .dataTables_paginate .pagination {
            flex-wrap: wrap;
            justify-content: center;
            margin: 0;
        }

        body.purchase-jasa-payment-supplier-page table.dataTable.dtr-inline.collapsed > tbody > tr > td:first-child:before,
        body.purchase-jasa-payment-supplier-page table.dataTable.dtr-inline.collapsed > tbody > tr > th:first-child:before {
            top: 50%;
            transform: translateY(-50%);
        }

        body.purchase-jasa-payment-supplier-page table.dataTable > tbody > tr.child ul.dtr-details {
            display: block;
            width: 100%;
        }

        body.purchase-jasa-payment-supplier-page table.dataTable > tbody > tr.child ul.dtr-details > li {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 8px;
            padding: 8px 0;
        }

        body.purchase-jasa-payment-supplier-page .supplier-jasa-payment-mobile-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-top: 12px;
        }

        body.purchase-jasa-payment-supplier-page .supplier-jasa-payment-mobile-summary > div {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 5px;
            padding: 11px;
            border: 1px solid #e3eaf3;
            border-radius: 12px;
            background: #f8fafc;
        }

        body.purchase-jasa-payment-supplier-page .supplier-jasa-payment-mobile-summary span {
            color: #64748b;
            font-size: 12px;
        }

        body.purchase-jasa-payment-supplier-page .supplier-jasa-payment-mobile-summary strong {
            color: #20344d;
            font-size: 13px;
            overflow-wrap: anywhere;
        }
    }
</style>

<script src="<?php echo base_url();?>assets/offline-vendor/jquery/3.5.1/jquery.js"></script>
<script src="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#example').DataTable({
            "scrollY": 300,
            "scrollX": true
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