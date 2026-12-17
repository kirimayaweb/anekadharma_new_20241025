<script src="<?php echo base_url();?>assets/offline-vendor/sweetalert2/11.26.25/sweetalert2.all.min.js"></script>
<?php $this->load->helper('pembelian_persediaan'); ?>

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
                        <div class="row">
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <div class="row">
                                    <div class="col-12" text-align="center"> <strong>
                                            Ubah Data Pembelian per SPOP
                                        </strong></div>

                                </div>


                            </div>
                            <div class="col-6">

                            </div>



                        </div>



                    </div>
                    <!-- <br /> -->


                    <?php

                    // if (date("Y", strtotime($this->input->post('tgl_po', TRUE))) < 2020) {
                    //     // print_r("Tahun kurang dari 2020");
                    //     $date_po = date("Y-m-d H:i:s");
                    // } else {
                    //     // print_r("Tahun lebih dari 2020");
                    //     $date_po = date("Y-m-d H:i:s", strtotime($this->input->post('tgl_po', TRUE)));
                    // }
                    // print_r($tgl_po);
                    // print_r("<br/>");
                    // $date_po = $tgl_po;
                    $date_po_X = date("d m Y", strtotime($tgl_po));
                    // print_r($date_po);
                    // print_r("<br/>");
                    // print_r($date_po_X);
                    // die;
                    ?>


                    <div class="card-body">


                        <form action="<?php echo $action_ubah_detail_spop; ?>" id="form_update_spop" method="post">
                            <div class="form-group">
                                <label for="datetime">Tgl Po <?php echo form_error('tgl_po') ?></label>
                                <div class="col-3">
                                    <!-- <div class="input-group date" id="tgl_po" name="tgl_po" data-target-input="nearest">
                                        <input type="text" class="form-control" rows="3" name="tgl_po" id="tgl_po" placeholder="tgl_po" value="<?php //echo $date_po_X;
                                                                                                                                                ?>" >
                                    </div> -->

                                    <div class="input-group date" id="tgl_po_picker" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" data-target="#tgl_po_picker" id="tgl_po" name="tgl_po" value="<?php echo $date_po_X; ?>" required />
                                        <div class="input-group-append" data-target="#tgl_po_picker" data-toggle="datetimepicker">
                                            <div class="input-group-text">
                                                <i class="fa fa-calendar"></i>
                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-3">
                                        <label for="supplier_nama">Nama Supplier <?php echo form_error('supplier_nama') ?></label>

                                        <!-- <input type="text" class="form-control" rows="3" name="Supplier" id="Supplier" placeholder="Supplier" value="<?php //echo $supplier_nama;
                                                                                                                                                            ?>" disabled> -->


                                        <select name="uuid_supplier" id="uuid_supplier" class="form-control select2" style="width: 100%; height: 40px;" required>
                                            <option value="<?php echo $uuid_supplier; ?>"><?php echo $supplier_nama; ?></option>
                                            <?php

                                            $sql = "select * from sys_supplier  order by  nama_supplier ASC ";


                                            foreach ($this->db->query($sql)->result() as $m) {
                                                // foreach ($data_produk as $m) {
                                                echo "<option value='$m->uuid_supplier' ";
                                                echo ">  " . strtoupper($m->nama_supplier) . " ==> ( " . strtoupper($m->alamat_supplier) . ")</option>";
                                            }
                                            ?>
                                        </select>


                                    </div>

                                    <div class="col-2">
                                        <label for="statuslu">Status <?php echo form_error('statuslu') ?></label>

                                        <select name="statuslu" id="statuslu" class="form-control select2" style="width: 100%; height: 40px;">
                                            <option value="<?php echo $statuslu; ?>">
                                                <?php
                                                if ($statuslu == "U") {
                                                    echo "Hutang";
                                                } else {
                                                    echo "Lunas";
                                                }
                                                ?>
                                            </option>
                                            <option value="L">Lunas</option>
                                            <option value="U">Hutang</option>
                                        </select>


                                    </div>
                                    <div class="col-2">
                                        <label for="kas_bank">Kas / Bank <?php echo form_error('kas_bank') ?></label>

                                        <!-- <input type="text" class="form-control" rows="3" name="kas_bank" id="kas_bank" placeholder="kas_bank" value="<?php echo $kas_bank; ?>" required> -->

                                        <select name="kas_bank" id="kas_bank" class="form-control select2" style="width: 100%; height: 40px;">
                                            <option value="<?php echo $kas_bank; ?>"><?php echo $kas_bank; ?></option>
                                            <option value="kas">Kas</option>
                                            <option value="bank">Bank</option>
                                        </select>
                                    </div>


                                </div>

                            </div>


                            <div class="form-group">

                                <div class="row">
                                    <div class="col-4">
                                        <label for="nmrsj">Nomor SPOP <?php echo form_error('spop') ?></label>

                                        <input type="text" class="form-control" rows="3" name="spop" id="spop" placeholder="spop" value="<?php echo $spop; ?>" required>

                                        <p id="info_spop"></p>
                                    </div>

                                    <div class="col-4">
                                        <label for="nmrfakturkwitansi">Nomor faktur / kwitansi <?php echo form_error('nmrfakturkwitansi') ?></label>
                                        <input type="text" class="form-control" rows="3" name="nmrfakturkwitansi" id="nmrfakturkwitansi" placeholder="nmrfakturkwitansi" value="<?php echo $nmrfakturkwitansi; ?>">

                                    </div>

                                    <div class="col-4 d-none d-md-block">
                                        <!-- <label for="int">Nomor bpb <?php //echo form_error('nmrbpb')
                                                                        ?></label>
                                        <input type="text" class="form-control" name="nmrbpb" id="nmrbpb" placeholder="Nmrbpb" value="<?php //echo $nmrbpb;
                                                                                                                                        ?>" /> -->
                                    </div>

                                </div>

                            </div>


                            <input type="hidden" name="id" value="<?php echo $id; ?>" />
                            <input type="hidden" name="uuid_spop_proses" id="uuid_spop_proses" value="<?php echo $uuid_spop; ?>" />
                            <input type="hidden" name="spop_proses" id="spop_proses" value="<?php echo $spop; ?>" />

                            <div class="row purchase-spop-submit-row">
                                <div class="col-4"></div>
                                <div class="col-4">
                                    <button type="submit" onclick="confirmUbahSPOP(event)" class="btn btn-primary"><?php echo $button; ?></button>
                                </div>
                                <div class="col-4"></div>
                            </div>


                            <!-- <button type="submit" onclick="myFunction()" class="btn btn-primary"><?php //echo $button;
                                                                                                        ?></button> -->
                            <!-- <button type="submit" onclick="confirmCancel()" class="btn btn-primary"><?php //echo $button;
                                                                                                            ?></button> -->

                            <!-- <a href="edit.php?id=1" onclick="return  confirm('do you want to delete Y/N')">Edit </a> -->

                            <!-- <button onclick="myFunction()">Try it</button> -->
                            <!-- <button onclick="CekKondisi()">Simpan Perubahan Detail SPOP</button> -->





                            <!-- Disabled button tombol setelah di klik -->
                            <!-- <script>
                                function disableButton() {
                                    var btn = document.getElementById('btn');
                                    btn.disabled = true;
                                    btn.innerText = 'Posting...'
                                }
                            </script> -->
                            <!-- End if Disabled button tombol setelah di klik -->






                            <script>
                                // function CekKondisi() {
                                //     Swal.fire({
                                //         title: "Do you want to save the changes?",
                                //         showDenyButton: true,
                                //         showCancelButton: true,
                                //         confirmButtonText: "Save",
                                //         denyButtonText: `Don't save`
                                //     }).then((result) => {
                                //         /* Read more about isConfirmed, isDenied below */
                                //         if (result.isConfirmed) {
                                //             Swal.fire("Saved!", "", "success");
                                //         } else if (result.isDenied) {
                                //             Swal.fire("Changes are not saved", "", "info");
                                //         }
                                //     });
                                // }

                                function myFunction() {




                                    // cek uuid_spop dan input text spop = apakah beda ?

                                    let input_spop = document.getElementById("spop").value;
                                    let input_spop_proses = document.getElementById("spop_proses").value;
                                    // let value = inputField.value;
                                    // alert("Input SPOP: " + input_spop);

                                    // var numbers = <?php //echo $get_awal
                                                        ?>;

                                    if (input_spop != input_spop_proses) {
                                        let text = "SPOP terjadi perbedaan: \n SPOP awal:" + input_spop_proses + "\n SPOP baru: " + input_spop + "\n Apakah Tetap diproses ubah SPOP? ";


                                        if (confirm(text) === true) {
                                            text = "SPOP BERBEDA!<br/> dan di Proses? " + input_spop;
                                            document.getElementById("form_update_spop").submit();
                                        } else {
                                            // text = "SPOP tidak boleh beda";
                                            // alert("CANCEL");
                                            // window.fail;
                                            // document.getElementById("form_update_spop").submit();
                                            // history.back(-1);
                                            // break;
                                            document.getElementById("info_spop").innerHTML = text;
                                        }
                                        // document.getElementById("info_spop").innerHTML = text;
                                    }


                                }


                                function confirmUbahSPOP(e) {

                                    let input_spop = document.getElementById("spop").value;
                                    let input_spop_proses = document.getElementById("spop_proses").value;

                                    if (input_spop != input_spop_proses) {
                                        let text = "SPOP terjadi perbedaan: \n SPOP awal:" + input_spop_proses + "\n SPOP baru: " + input_spop + "\n Apakah Tetap diproses ubah SPOP? ";

                                        if (confirm(text))
                                            // alert('Proses Ubah SPOP !');
                                            // e.preventDefault();
                                            document.getElementById("form_update_spop").submit();
                                        else {
                                            // alert('Cancelled! \n harap SPOP dikembalikan ke: ' + input_spop_proses);
                                            e.preventDefault();
                                        }

                                    }


                                }

                                // function confirmCancel() {
                                //     var msj = 'Are you sure that you want to delete this comment?';
                                //     if (!confirm(msj)) {
                                //         return false;
                                //     } else {
                                //         window.location = $base_url() + 'index.php/Tbl_pembelian/create_action_detail_uuid_spop_update/' + input_spop;
                                //     }
                                // }
                            </script>















                        </form>






                        <br />


                        <div class="card card-success">
                            <div class="card-header">

                                <div class="row align-items-center">
                                    <div class="col-12">
                                        <strong class="mr-3">Detail Barang</strong>
                                    </div>
                                </div>

                            </div>


                            <div class="card-body">

                                <div class="row align-items-start mb-3">
                                    <div class="col-12 col-md-6 d-flex justify-content-start mb-3 mb-md-0">
                                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modal-xl-input-barang">
                                            <i class="fa fa-plus mr-1"></i> Tambah Barang
                                        </button>
                                    </div>
                                <?php if (!empty($can_scan_barcode)) { ?>
                                    <div class="col-12 col-md-6 d-flex justify-content-end">
                                        <div class="pembelian-spop-scan-card w-100">
                                            <div class="pembelian-spop-scan-heading">
                                                <label for="pembelian-kode-scan" class="mb-0 font-weight-bold">
                                                    <i class="fa fa-barcode mr-1"></i> Scan Barcode / QR Code
                                                </label>
                                                <small id="pembelian-kode-status" class="text-muted" aria-live="polite">Arahkan kamera ke kode atau masukkan kode barang.</small>
                                            </div>
                                            <div class="input-group">
                                                <input type="text" id="pembelian-kode-scan" class="form-control" placeholder="Pindai atau ketik kode barang" autocomplete="off" maxlength="128">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-primary" id="btn-cari-kode-pembelian">Cari</button>
                                                    <button type="button" class="btn btn-outline-primary" id="btn-pembelian-start-camera"><i class="fa fa-camera mr-1"></i> Kamera</button>
                                                    <button type="button" class="btn btn-outline-secondary" id="btn-pembelian-stop-camera" style="display:none;">Tutup</button>
                                                </div>
                                            </div>
                                            <div class="form-group mt-2 mb-1">
                                                <label for="pembelian-camera-facing" class="small mb-1">Sumber kamera</label>
                                                <select id="pembelian-camera-facing" class="form-control form-control-sm pembelian-camera-facing" data-camera-context="page">
                                                    <option value="environment" selected>Kamera belakang</option>
                                                    <option value="user">Kamera depan</option>
                                                </select>
                                            </div>
                                            <div id="pembelian-camera-panel" class="pembelian-spop-camera-panel" style="display:none;">
                                                <div class="pembelian-spop-camera-toolbar">
                                                    <span class="font-weight-bold">Pemindai Barcode / QR</span>
                                                    <div>
                                                        <button type="button" class="btn btn-sm btn-light" id="btn-pembelian-camera-fullscreen">Fullscreen</button>
                                                        <button type="button" class="btn btn-sm btn-light" id="btn-pembelian-camera-exit-fullscreen" style="display:none;">Kembali</button>
                                                    </div>
                                                </div>
                                                <div class="pembelian-spop-camera-viewport">
                                                    <video id="pembelian-camera-video" autoplay muted playsinline></video>
                                                    <div class="pembelian-spop-camera-guide" aria-hidden="true"><span>Posisikan barcode atau QR di dalam kotak</span></div>
                                                </div>
                                            </div>
                                            <div id="pembelian-scan-results" class="pembelian-spop-scan-results" aria-live="polite"></div>
                                        </div>
                                    </div>
                                <?php } ?>
                                </div>

                                <div class="pembelian-spop-table-hint d-md-none">
                                    <i class="fa fa-arrows-alt-h" aria-hidden="true"></i>
                                    Geser tabel ke samping untuk melihat semua kolom.
                                </div>
                                <table id="tglSPOPFreeze" class="display nowrap" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="text-align:left" width="30px">No</th>
                                            <th style="text-align:left">Action</th>

                                            <th style="text-align:left">Gudang</th>
                                            <th style="text-align:left">Kategori</th>
                                            <th style="text-align:left">Uraian</th>
                                            <th style="text-align:center">Jumlah</th>
                                            <th style="text-align:center">Satuan</th>
                                            <!-- <th>Konsumen</th> -->
                                            <th style="text-align:right">Harga Satuan</th>
                                            <th style="text-align:right">Harga Total</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $compare_spop = 0;
                                        $Total_per_SPOP = 0;
                                        $TOTAL_LUNAS = 0;
                                        $TOTAL_HUTANG = 0;
                                        // $TOTAL_HARGA=0;
                                        $start = 0;
                                        $jumlah_barang = 0;
                                        foreach ($data_ALL_per_SPOP as $list_data) {

                                            // CEK dipersediaan apakah sisa stock masih ada, jika masih ada  bisa di ubah / dihapus, jika sudah terjual tidak bisa di ubah / hapus
                                            // cek jumlah barang beli , jika lebih dari jumlah sisa stock , maka tombol ubah dan hapus bisa tampil

                                            $this->db->where('uuid_persediaan', $list_data->uuid_persediaan);
                                            //$this->db->where('password',  $test);
                                            $Get_data_barang_dipersediaan = $this->db->get('persediaan')->row();


                                            $GET_Sisa_Stock = $Get_data_barang_dipersediaan->total_10 - ($Get_data_barang_dipersediaan->penjualan + $Get_data_barang_dipersediaan->pecah_satuan + $Get_data_barang_dipersediaan->bahan_produksi);


                                        ?>


                                            <tr>

                                                <td style="text-align:center">
                                                    <?php
                                                    echo ++$start;
                                                    // echo "<br/>";
                                                    // // echo $list_data->uuid_persediaan;
                                                    // echo $Get_data_barang_dipersediaan->total_10;
                                                    // echo "<br/>";
                                                    // echo $Get_data_barang_dipersediaan->penjualan;
                                                    // echo "<br/>";
                                                    // echo $Get_data_barang_dipersediaan->pecah_satuan;
                                                    // echo "<br/>";
                                                    // echo $Get_data_barang_dipersediaan->bahan_produksi;
                                                    // echo "<br/>";
                                                    // echo $GET_Sisa_Stock;
                                                    ?></td>

                                                <td align="left">
                                                    <?php

                                                    // if ($GET_Sisa_Stock > 0) {
                                                    ?>

                                                        <button type="button" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#modal-xl-input-barang_<?php echo $list_data->id ?>" onclick="setTimeout(function(){ if (window.initSelect2BarangSearch) { window.initSelect2BarangSearch('#modal-xl-input-barang_<?php echo $list_data->id ?>'); } }, 300);">
                                                            UBAH <?php //echo $list_data->id
                                                                    ?>
                                                        </button>

                                                        <?php
                                                        echo anchor(site_url('tbl_pembelian/delete_by_uuid_pembelian_from_per_spop_update/' . $list_data->uuid_pembelian . '/' . $list_data->uuid_spop), 'Hapus DATA', 'onclick="javascript: return confirm(\'Anda Yakin akan Menghapus Pembelian Barang ini ?\')"');
                                                        ?>


                                                    <?php
                                                    // } else {
                                                    //     echo "SOLD";
                                                    // }
                                                    ?>



                                                </td>
                                                <td align="left"><?php echo $list_data->nama_gudang; ?></td>
                                                <td align="left">
                                                    <?php
                                                    $kategori_barang_detail = '';
                                                    echo $kategori_barang_detail;
                                                    ?>
                                                </td>
                                                <td align="left"><?php echo $list_data->uraian; ?></td>
                                                <td align="center">
                                                    <?php
                                                    // echo nominal($list_data->jumlah);
                                                    echo number_format($list_data->jumlah, 0, ',', '.');
                                                    $jumlah_barang = $jumlah_barang + $list_data->jumlah;

                                                    ?>
                                                </td>
                                                <td align="center"><?php echo $list_data->satuan; ?></td>

                                                <td align="right">
                                                    <?php
                                                    // echo nominal($list_data->harga_satuan);
                                                    echo number_format($list_data->harga_satuan, 2, ',', '.');
                                                    ?>
                                                </td>
                                                <td align="right">
                                                    <?php
                                                    $total_per_uraian = $list_data->jumlah * $list_data->harga_satuan;

                                                    // echo nominal($total_per_uraian);

                                                    echo number_format($total_per_uraian, 2, ',', '.');

                                                    $Total_per_SPOP = $Total_per_SPOP + $total_per_uraian;


                                                    ?>
                                                </td>

                                            </tr>





                                        <?php
                                        }
                                        ?>

                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th style="text-align:left" width="30px"></th>
                                            <th style="text-align:left"></th>
                                            <th style="text-align:left"></th>
                                            <th style="text-align:left"></th>
                                            <th style="text-align:right">TOTAL</th>
                                            <th style="text-align:center"><?php
                                                                            // echo $jumlah_barang;
                                                                            echo number_format($jumlah_barang, 0, ',', '.');
                                                                            ?></th>
                                            <th style="text-align:center">

                                            </th>
                                            <th style="text-align:right"></th>
                                            <th style="text-align:right">
                                                <?php
                                                // echo $Total_per_SPOP;
                                                echo number_format($Total_per_SPOP, 2, ',', '.');
                                                ?>
                                            </th>
                                        </tr>
                                    </tfoot>


                                </table>
                            </div>


                            <!-- <div class="card-body">

                                <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modal-xl-input-barang">
                                    Tambah Barang
                                </button>

                            </div> -->

                        </div>



                        <br />






                        <!-- <br /> -->





                        <div class="row purchase-spop-back-row">
                            <div class="col-4"></div>
                            <div class="col-4">
                                <a href="<?php echo site_url('tbl_pembelian') ?>" class="btn btn-success">Kembali ke data pembelian</a>
                            </div>
                            <div class="col-4"></div>
                        </div>


                    </div>

                    <!-- /.card-body -->
                </div>

            </div>

        </div>

    </section>
</div>




<?php

foreach ($data_ALL_per_SPOP as $list_data) {
?>
    <!-- MODAL EXTRA LARGE UPDATE PER ID -->
    <form action="<?php echo $action_ubah_per_id . $list_data->id; ?>" method="post">
        <div class="modal fade" id="modal-xl-input-barang_<?php echo $list_data->id ?>">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Update Barang <?php echo $list_data->id ?></h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <?php
                    // echo $action_ubah_per_id . $list_data->id;

                    $row = $this->Tbl_pembelian_model->get_by_id($list_data->id);

                    // print_r($row);

                    // if ($row) {
                    $data = array(
                        'id' => $row->id,
                        'tgl_po' => $row->tgl_po,
                        'nmrsj' => $row->nmrsj,
                        'nmrfakturkwitansi' => $row->nmrfakturkwitansi,
                        'nmrbpb' => $row->nmrbpb,
                        'spop' => $row->spop,
                        'supplier_kode' => $row->supplier_kode,
                        'supplier_nama' => $row->supplier_nama,
                        'uraian' => $row->uraian,
                        'jumlah' => $row->jumlah,
                        'satuan' => $row->satuan,
                        'konsumen' => $row->konsumen,
                        'harga_satuan' => $row->harga_satuan,
                        'harga_total' => $row->harga_total,
                        'statuslu' => $row->statuslu,
                        'kas_bank' => $row->kas_bank,
                        'tgl_bayar' => $row->tgl_bayar,
                        'id_usr' => $row->id_usr,
                    );


                    // `id`, `proses_input`, `date_input`, `uuid_pembelian`, `uuid_persediaan`, `id_persediaan_barang`, `uuid_barang`, `tgl_po`, `nmrsj`, `nmrfakturkwitansi`, `nmrbpb`, `uuid_spop`, `spop`, `status_spop`, `uuid_supplier`, `supplier_kode`, `supplier_nama`, `kode_barang`, `uraian`, `jumlah`, `satuan`, `uuid_konsumen`, `konsumen`, `uuid_gudang`, `nama_gudang`, `harga_satuan`, `harga_total`, `statuslu`, `kas_bank`, `tgl_bayar`, `id_usr`, `tgl_pengajuan_1`, `nominal_pengajuan_1`, `tgl_pengajuan_2`, `nominal_pengajuan_2`, `kode_akun`, `proses_transaksi`


                    ?>

                    <div class="modal-body">
                        <div class="form-group">


                            <div class="row">
                                <div class="col-4">
                                    <label for="konsumen_nama">Unit <?php echo form_error('konsumen_nama') ?></label>
                                    <select name="uuid_konsumen" id="uuid_konsumen_<?php echo $list_data->id; ?>" class="form-control select2 select2-pembelian-unit" style="width: 100%; height: 40px;" required>
                                        <option value="<?php echo $row->uuid_konsumen; ?>"><?php echo $row->konsumen; ?> </option>
                                        <!-- <option value="">Pilih Konsumen/Unit </option> -->
                                        <?php

                                        // $sql = "select * from sys_konsumen order by nama_konsumen ASC ";
                                        $sql = "select * from sys_unit order by nama_unit ASC ";
                                        foreach ($this->db->query($sql)->result() as $m) {
                                            echo "<option value='$m->uuid_unit' ";
                                            echo ">  " . strtoupper($m->nama_unit) .  "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-4">
                                </div>
                                <div class="col-4">
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-5">
                                    <label for="uuid_barang">Barang <?php echo form_error('uuid_barang') ?></label>

                                    <select name="uuid_barang" id="uuid_barang" class="form-control select2 select2-update-barang" style="width: 100%; height: 80px;" onchange="if (window.loadDetailBarangPembelianSpopReady) { loadDetailBarangPembelianSpopReady(this); }" required>
                                        <?php
                                        $kategori_row = '';
                                        $label_row_barang = strtoupper($row->uraian);
                                        ?>
                                        <option value="<?php echo htmlspecialchars($row->uuid_barang, ENT_QUOTES, 'UTF-8'); ?>" data-kategori="<?php echo htmlspecialchars($kategori_row, ENT_QUOTES, 'UTF-8'); ?>" data-satuan="<?php echo htmlspecialchars($row->satuan, ENT_QUOTES, 'UTF-8'); ?>" data-harga-satuan="<?php echo htmlspecialchars($row->harga_satuan, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $label_row_barang; ?> </option>
                                        <!-- <option value="">Pilih Barang</option> -->
                                        <?php

                                        foreach (pembelian_get_barang_combobox_modal_rows($this) as $m) {
                                            $harga_satuan_barang = isset($m->harga_satuan) ? $m->harga_satuan : '';
                                            $opt_uuid = !empty($m->uuid_persediaan) ? trim((string) $m->uuid_persediaan) : trim((string) $m->uuid_barang);
                                            $label_barang = pembelian_format_barang_combobox_label(
                                                $m->nama_barang,
                                                $m->satuan,
                                                $harga_satuan_barang
                                            );
                                            echo "<option value='" . htmlspecialchars($opt_uuid, ENT_QUOTES, 'UTF-8') . "' data-uuid-persediaan='" . htmlspecialchars(isset($m->uuid_persediaan) ? $m->uuid_persediaan : '', ENT_QUOTES, 'UTF-8') . "' data-satuan='" . htmlspecialchars($m->satuan, ENT_QUOTES, 'UTF-8') . "' data-harga-satuan='" . htmlspecialchars($harga_satuan_barang, ENT_QUOTES, 'UTF-8') . "' data-kode-barang='" . htmlspecialchars(isset($m->kode_barang) ? $m->kode_barang : '', ENT_QUOTES, 'UTF-8') . "' data-nama-barang='" . htmlspecialchars($m->nama_barang, ENT_QUOTES, 'UTF-8') . "' ";
                                            echo ">  " . htmlspecialchars($label_barang, ENT_QUOTES, 'UTF-8') . "</option>";
                                        }
                                        ?>
                                    </select>

                                    <div class="row">
                                        <div class="col-8">
                                            <button type="button" class="btn btn-block btn-danger" onclick="openModalInputBarangBaruPembelianDariModal('#modal-xl-input-barang_<?php echo $list_data->id ?>'); return false;">
                                                Input Barang Baru
                                            </button>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-2">
                                    <label for="kategori_barang_info">Kategori</label>
                                    <input type="text" name="kategori_barang_info" id="kategori_barang_info" placeholder="kategori" class="form-control" value="<?php echo htmlspecialchars($kategori_row, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                </div>
                                <div class="col-2">
                                    <label for="satuan">Satuan <?php echo form_error('satuan') ?></label>
                                    <input type="text" name="satuan" id="satuan" placeholder="satuan" class="form-control" value="<?php echo $row->satuan; ?>" required>
                                </div>
                                <div class="col-3">
                                    <label for="satuan">Harga Satuan <?php echo form_error('harga_satuan') ?></label>
                                    <?php
                                    $get_format_rupiah_harga_satuan = number_format($row->harga_satuan, 2, ',', '.');
                                    ?>
                                    <input type="text" name="harga_satuan" id="harga_satuan" placeholder="contoh: 1.250,50" class="form-control" value="<?php echo $get_format_rupiah_harga_satuan; ?>" inputmode="decimal" autocomplete="off" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-4">
                                    <label for="jumlah">Jumlah <?php //echo form_error('nmrpesan')
                                                                ?></label>
                                    <!-- <input type="text" class="form-control" rows="3" name="jumlah" id="jumlah" placeholder="Jumlah" required> -->
                                    <?php
                                    // $get_format_rupiah_jumlah = number_format($row->jumlah, 0, ',', '.');
                                    ?>

                                    <input type="text" name="jumlah" id="jumlah" placeholder="Jumlah" class="form-control" value="<?php echo $row->jumlah; ?>" required>
                                </div>
                                <div class="col-4">
                                    <label for="uuid_gudang">Gudang <?php echo form_error('uuid_gudang') ?></label>
                                    <select name="uuid_gudang" id="uuid_gudang" class="form-control select2" style="width: 100%; height: 80px;" required>
                                        <option value="<?php echo $row->uuid_gudang; ?>"><?php echo $row->nama_gudang; ?></option>
                                        <?php

                                        $sql = "SELECT `uuid_gudang`,`kode_gudang`,`nama_gudang` FROM `sys_gudang` ORDER by `nama_gudang` ASC";
                                        foreach ($this->db->query($sql)->result() as $m) {
                                            echo "<option value='$m->uuid_gudang' ";
                                            echo ">  " . strtoupper($m->kode_gudang) . strtoupper($m->nama_gudang)  . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-4">
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <!-- <button type="button" class="btn btn-primary">Simpan</button> -->
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
    </form>
    <!-- END OF MODAL EXTRA LARGE -->
<?php
}
?>




<!-- SOLUSI MODAL DI TARUH DI PALING BAWAH HALAMAN PHP ==> AGAR MUNCUL SEARCH COMBO SELECT2 DI MODAL , SOLUSI SEMENTARA : MODAL TARUH DI PALING BAWAH FILE PHP-->

<!-- TAMBAH BARANG MODAL EXTRA LARGE -->
<form action="<?php echo $action_tambah_barang_per_spop . $uuid_spop; ?>" method="post">
    <div class="modal fade" id="modal-xl-input-barang" role="dialog">
        <div class="modal-dialog modal-xl modal-dialog-pembelian-tambah-barang">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Barang Beli</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <?php if (!empty($can_scan_barcode)) { ?>
                    <input type="hidden" name="kode_barang_scan" id="pembelian-kode-scan-hidden" value="">
                    <?php } ?>
                    <input type="hidden" name="nama_barang_scan" id="pembelian-nama-barang-scan" value="">
                    <input type="hidden" name="kategori_barang_info" id="kategori_barang_info" value="">
                    <div class="form-group">
                        <div class="row pembelian-unit-scan-row">
                            <div class="col-12 col-md-4">
                                <label for="konsumen_nama">Unit <?php echo form_error('konsumen_nama') ?></label>
                                <select name="uuid_konsumen" id="uuid_konsumen_tambah" class="form-control select2 select2-pembelian-unit" style="width: 100%;" required>
                                    <option value="">Pilih Konsumen/Unit </option>
                                    <?php

                                    // $sql = "select * from sys_konsumen order by nama_konsumen ASC ";
                                    $sql = "select * from sys_unit order by nama_unit ASC ";
                                    foreach ($this->db->query($sql)->result() as $m) {
                                        echo "<option value='$m->uuid_unit' ";
                                        echo ">  " . strtoupper($m->nama_unit) .  "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row pembelian-row-barang-harga">
                            <div class="col-12 col-md-5 pembelian-barang-combobox-wrap">
                                <label for="uuid_barang">Barang <?php echo form_error('uuid_barang') ?></label>
                                <div class="pembelian-barang-select2-anchor">
                                    <select name="uuid_barang" id="uuid_barang" class="form-control select2" style="width: 100%;" onchange="if (window.loadDetailBarangPembelianSpopReady) { loadDetailBarangPembelianSpopReady(this); }" required>
                                        <option value="">Pilih Barang</option>
                                        <?php

                                        foreach (pembelian_get_barang_combobox_modal_rows($this) as $m) {
                                            $harga_satuan_barang = isset($m->harga_satuan) ? $m->harga_satuan : '';
                                            $opt_uuid = !empty($m->uuid_persediaan) ? trim((string) $m->uuid_persediaan) : trim((string) $m->uuid_barang);
                                            $label_barang = pembelian_format_barang_combobox_label(
                                                $m->nama_barang,
                                                $m->satuan,
                                                $harga_satuan_barang
                                            );
                                            echo "<option value='" . htmlspecialchars($opt_uuid, ENT_QUOTES, 'UTF-8') . "' data-satuan='" . htmlspecialchars($m->satuan, ENT_QUOTES, 'UTF-8') . "' data-harga-satuan='" . htmlspecialchars($harga_satuan_barang, ENT_QUOTES, 'UTF-8') . "' data-kode-barang='" . htmlspecialchars(isset($m->kode_barang) ? $m->kode_barang : '', ENT_QUOTES, 'UTF-8') . "' data-nama-barang='" . htmlspecialchars($m->nama_barang, ENT_QUOTES, 'UTF-8') . "' ";
                                            echo ">  " . htmlspecialchars($label_barang, ENT_QUOTES, 'UTF-8') . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <small class="text-muted d-block mt-1 mb-1" id="info-bulan-persediaan-modal">
                                    Daftar barang dari seluruh data persediaan (group: nama, satuan, harga satuan)
                                </small>
                            </div>
                            <div class="pembelian-spop-item-fields">
                                <div class="col-6 col-md-2 pembelian-row-input-baru">
                                    <label class="d-block">&nbsp;</label>
                                    <button type="button" class="btn btn-sm btn-danger text-nowrap" onclick="openModalInputBarangBaruPembelianDariModal('#modal-xl-input-barang'); return false;">
                                        Input Barang Baru
                                    </button>
                                </div>
                                <div class="col-6 col-md-1 pembelian-col-satuan">
                                    <label for="satuan">Satuan <?php echo form_error('satuan') ?></label>
                                    <input type="text" name="satuan" id="satuan" placeholder="satuan" class="form-control" required>
                                </div>
                                <div class="col-6 col-md-2 pembelian-col-hpp">
                                    <label for="satuan">Harga Satuan <?php echo form_error('harga_satuan') ?></label>
                                    <input type="text" name="harga_satuan" id="harga_satuan" placeholder="1.250,50" class="form-control pembelian-harga-satuan-compact" inputmode="decimal" autocomplete="off" required>
                                </div>
                                <div class="col-6 col-md-2 pembelian-row-jumlah-wrap">
                                    <label for="jumlah">Jumlah</label>
                                    <input type="text" name="jumlah" id="jumlah" placeholder="Jumlah" class="form-control" inputmode="numeric" required>
                                    <div class="pembelian-row-gudang-wrap mt-2">
                                        <label for="uuid_gudang">Gudang <?php echo form_error('uuid_gudang') ?></label>
                                        <select name="uuid_gudang" id="uuid_gudang" class="form-control select2" style="width: 100%;" required>
                                            <option value="">Pilih Gudang</option>
                                            <?php

                                            $sql = "SELECT `uuid_gudang`,`kode_gudang`,`nama_gudang` FROM `sys_gudang` ORDER by `nama_gudang` ASC";
                                            foreach ($this->db->query($sql)->result() as $m) {
                                                echo "<option value='$m->uuid_gudang' ";
                                                echo ">  " . strtoupper($m->kode_gudang) . strtoupper($m->nama_gudang)  . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            </div>
                            <?php if (!empty($can_scan_barcode)) { ?>
                            <div id="pembelian-modal-scan-wrap" class="pembelian-spop-scan-card pembelian-spop-modal-scan-wrap">
                                <div class="pembelian-spop-scan-heading">
                                    <label for="pembelian-modal-kode-scan" class="mb-0 font-weight-bold">
                                        <i class="fa fa-barcode mr-1"></i> Scan Barcode / QR Code
                                    </label>
                                    <small id="pembelian-modal-kode-status" class="text-muted" aria-live="polite">Arahkan kamera ke kode barang atau ketik kode.</small>
                                </div>
                                <div class="input-group">
                                    <input type="text" id="pembelian-modal-kode-scan" class="form-control" placeholder="Pindai atau ketik kode barang" autocomplete="off" maxlength="128">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-primary" id="btn-cari-kode-pembelian-modal">Cari</button>
                                        <button type="button" class="btn btn-outline-primary" id="btn-pembelian-start-camera-modal"><i class="fa fa-camera mr-1"></i> Kamera</button>
                                        <button type="button" class="btn btn-outline-secondary" id="btn-pembelian-stop-camera-modal" style="display:none;">Tutup</button>
                                    </div>
                                </div>
                                <div class="form-group mt-2 mb-1">
                                    <label for="pembelian-modal-camera-facing" class="small mb-1">Sumber kamera</label>
                                    <select id="pembelian-modal-camera-facing" class="form-control form-control-sm pembelian-camera-facing" data-camera-context="modal">
                                        <option value="environment" selected>Kamera belakang</option>
                                        <option value="user">Kamera depan</option>
                                    </select>
                                </div>
                                <div id="pembelian-modal-camera-panel" class="pembelian-spop-camera-panel" style="display:none;">
                                    <div class="pembelian-spop-camera-toolbar">
                                        <span class="font-weight-bold">Pemindai Barcode / QR</span>
                                        <div>
                                            <button type="button" class="btn btn-sm btn-light" id="btn-pembelian-camera-fullscreen-modal">Fullscreen</button>
                                            <button type="button" class="btn btn-sm btn-light" id="btn-pembelian-camera-exit-fullscreen-modal" style="display:none;">Kembali</button>
                                        </div>
                                    </div>
                                    <div class="pembelian-spop-camera-viewport">
                                        <video id="pembelian-modal-camera-video" autoplay muted playsinline></video>
                                        <div class="pembelian-spop-camera-guide" aria-hidden="true"><span>Posisikan barcode atau QR di dalam kotak</span></div>
                                    </div>
                                </div>
                                <div id="pembelian-modal-scan-results" class="pembelian-spop-scan-results" aria-live="polite"></div>
                                <div id="pembelian-link-existing-panel" class="pembelian-spop-link-existing" style="display:none;">
                                    <label for="pembelian-link-existing-select" class="font-weight-bold mb-1">Pilih barang persediaan untuk dihubungkan</label>
                                    <select id="pembelian-link-existing-select" class="form-control select2" style="width:100%;">
                                        <option value="">Pilih nama barang dan satuan</option>
                                        <?php foreach (pembelian_get_barang_kode_link_rows($this) as $link_row) {
                                            $link_uuid_persediaan = trim((string) $link_row->uuid_persediaan);
                                            $link_label = pembelian_format_barang_combobox_label(
                                                $link_row->nama_barang,
                                                $link_row->satuan,
                                                $link_row->harga_satuan
                                            );
                                            echo "<option value='" . htmlspecialchars($link_uuid_persediaan, ENT_QUOTES, 'UTF-8') . "' data-uuid-persediaan='" . htmlspecialchars($link_uuid_persediaan, ENT_QUOTES, 'UTF-8') . "' data-uuid-barang='" . htmlspecialchars($link_row->uuid_barang, ENT_QUOTES, 'UTF-8') . "' data-kode-barang='" . htmlspecialchars($link_row->kode_barang, ENT_QUOTES, 'UTF-8') . "' data-nama-barang='" . htmlspecialchars($link_row->nama_barang, ENT_QUOTES, 'UTF-8') . "' data-satuan='" . htmlspecialchars($link_row->satuan, ENT_QUOTES, 'UTF-8') . "' data-harga-satuan='" . htmlspecialchars($link_row->harga_satuan, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($link_label, ENT_QUOTES, 'UTF-8') . "</option>";
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <?php } ?>
                            <?php if (!empty($can_scan_barcode)) { ?>
                            <div id="pembelian-kode-preview-row" class="pembelian-spop-kode-preview-row" style="display:none;">
                                <div id="pembelian-kode-opsional-wrap" class="pembelian-spop-code-wrap" style="display:none;">
                                    <label for="pembelian-kode-opsional" class="mb-1">Kode Barang (opsional)</label>
                                    <div class="pembelian-spop-code-row">
                                        <input type="text" name="kode_barang_opsional" id="pembelian-kode-opsional" class="form-control pembelian-kode-opsional-input" placeholder="Kode barang" maxlength="128" autocomplete="off">
                                    </div>
                                </div>
                                <div id="pembelian-barcode-preview" class="pembelian-spop-barcode-preview" style="display:none;">
                                    <div id="pembelian-barcode-images" class="pembelian-spop-barcode-images" style="display:none;">
                                        <div class="pembelian-spop-barcode-item">
                                            <strong class="small mb-1">Barcode</strong>
                                            <img id="pembelian-barcode-svg" alt="Barcode kode barang">
                                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="btn-download-pembelian-barcode">Unduh Barcode SVG</button>
                                        </div>
                                        <div class="pembelian-spop-barcode-item">
                                            <strong class="small mb-1">QR Code</strong>
                                            <img id="pembelian-qrcode-svg" alt="QR code barang">
                                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="btn-download-pembelian-qrcode">Unduh QR Code SVG</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <!-- <button type="button" class="btn btn-primary">Simpan</button> -->
                    <button type="submit" class="btn btn-primary">Simpan Tambah Barang Beli</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</form>
<!-- END OF MODAL EXTRA LARGE -->

<div class="modal fade" id="modal-input-barang-baru" tabindex="-1" role="dialog" aria-labelledby="modalInputBarangBaruLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h4 class="modal-title" id="modalInputBarangBaruLabel">Input Barang Baru</h4>
                <button type="button" class="close" onclick="closeModalInputBarangBaruPembelian(); return false;" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-input-barang-baru-body">
                <div class="text-center text-muted py-4">Memuat form...</div>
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

    .select2-search--dropdown {
        display: block !important;
    }

    .pembelian-spop-scan-card {
        max-width: none;
        margin-left: auto;
        padding: 0.9rem;
        border: 1px solid #dbe5f0;
        border-radius: 0.85rem;
        background: linear-gradient(145deg, #f8fbff, #eef5ff);
        box-shadow: 0 8px 20px rgba(28, 57, 91, 0.08);
    }

    .pembelian-spop-modal-scan-wrap {
        max-width: none;
        margin: 0.75rem 0 0;
    }

    .pembelian-spop-link-existing {
        margin-top: 0.75rem;
        padding: 0.75rem;
        border: 1px solid #b7dfc3;
        border-radius: 0.65rem;
        background: #f0fff4;
    }

    .pembelian-spop-scan-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: nowrap;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .pembelian-spop-scan-heading label {
        flex: 0 0 auto;
        margin: 0;
        font-size: 16px;
        white-space: nowrap;
    }

    .pembelian-spop-scan-heading small {
        flex: 1 1 auto;
        min-width: 0;
        text-align: right;
        font-size: 13px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .pembelian-spop-scan-card .input-group {
        flex-wrap: nowrap;
    }

    .pembelian-spop-scan-card .form-control {
        min-width: 0;
        height: 42px;
    }

    .pembelian-spop-scan-card .input-group-append {
        display: flex;
    }

    .pembelian-spop-scan-card .btn {
        white-space: nowrap;
    }

    .pembelian-spop-scan-results {
        margin-top: 0.6rem;
    }

    .pembelian-spop-scan-result {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-top: 0.5rem;
        padding: 0.75rem;
        border: 1px solid #d8e2ee;
        border-radius: 0.65rem;
        background: #fff;
    }

    .pembelian-spop-scan-not-found {
        margin-top: 0.6rem;
        padding: 0.85rem;
        border: 1px solid #f2d293;
        border-radius: 0.65rem;
        background: #fff8e6;
        color: #664d03;
    }

    .pembelian-spop-camera-panel {
        margin-top: 0.75rem;
        padding: 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.7rem;
        background: #111827;
        color: #fff;
    }

    .pembelian-spop-camera-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .pembelian-spop-camera-viewport {
        position: relative;
        width: 100%;
        height: 320px;
        max-height: 55vh;
        min-height: 220px;
        overflow: hidden;
        border-radius: 0.45rem;
        background: #000;
    }

    .pembelian-spop-camera-viewport video {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        background: #000;
    }

    .pembelian-spop-camera-guide {
        position: absolute;
        z-index: 2;
        top: 50%;
        left: 8%;
        width: 84%;
        height: 74%;
        transform: translateY(-50%);
        border: 2px solid #d9f36a;
        border-radius: 12px;
        box-shadow: 0 0 0 999px rgba(0, 0, 0, 0.16);
        pointer-events: none;
    }

    .pembelian-spop-camera-guide span {
        position: absolute;
        top: 5px;
        left: 50%;
        transform: translateX(-50%);
        padding: 3px 8px;
        border-radius: 7px;
        background: rgba(16, 35, 31, 0.88);
        color: #fff;
        font-size: 11px;
        text-align: center;
        white-space: nowrap;
    }

    #pembelian-camera-panel:fullscreen {
        position: fixed;
        inset: 0;
        z-index: 20000;
        display: flex !important;
        flex-direction: column;
        justify-content: center;
        padding: 1rem;
        background: #000;
    }

    #pembelian-camera-panel:fullscreen .pembelian-spop-camera-viewport,
    #pembelian-modal-camera-panel:fullscreen .pembelian-spop-camera-viewport {
        flex: 1;
        height: auto;
        max-height: none;
        min-height: 0;
    }

    #pembelian-modal-camera-panel:fullscreen {
        position: fixed;
        inset: 0;
        z-index: 20000;
        display: flex !important;
        flex-direction: column;
        justify-content: center;
        padding: 1rem;
        background: #000;
    }

    @media (max-width: 576px) {
        .pembelian-spop-camera-viewport {
            height: 280px;
            max-height: 50vh;
            min-height: 200px;
        }
    }

    .pembelian-spop-kode-preview-row {
        display: flex;
        align-items: stretch;
        gap: 0.75rem;
        width: 85%;
        max-width: none;
        min-width: 0;
        margin-top: 0.75rem;
    }

    .pembelian-spop-code-wrap {
        flex: 0 0 220px;
        width: 220px;
        min-width: 0;
    }

    .pembelian-spop-code-wrap > label {
        white-space: nowrap;
    }

    .pembelian-spop-code-row {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
    }

    .pembelian-spop-code-row > input {
        flex: 1 1 100%;
        width: 100%;
        min-width: 0;
        max-width: none;
    }

    .pembelian-spop-barcode-preview {
        flex: 1 1 0;
        width: auto;
        min-width: 0;
        margin-top: 0;
        padding: 0.5rem;
        border: 1px solid #d6dce3;
        border-radius: 0.5rem;
        background: #f7f9fc;
    }

    .pembelian-spop-barcode-images {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 0.5rem;
    }

    .pembelian-spop-barcode-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 0;
        padding: 0.5rem;
        border: 1px solid #e1e6ed;
        border-radius: 0.4rem;
        background: #fff;
    }

    #pembelian-barcode-svg {
        display: block;
        width: 100%;
        height: auto;
        max-height: 140px;
        object-fit: contain;
    }

    #pembelian-qrcode-svg {
        display: block;
        width: min(100%, 220px);
        aspect-ratio: 1 / 1;
        object-fit: contain;
    }

    #modal-xl-input-barang .modal-dialog,
    .modal[id^="modal-xl-input-barang_"] .modal-dialog {
        max-width: 95vw;
    }

    #modal-xl-input-barang {
        z-index: 1055 !important;
        overflow-x: hidden !important;
        padding-left: 15px !important;
        padding-right: 15px !important;
    }

    #modal-xl-input-barang .modal-dialog {
        margin-left: auto !important;
        margin-right: auto !important;
        left: auto !important;
        right: auto !important;
        transform: none !important;
        position: relative;
        max-height: calc(100vh - 2rem);
    }

    #modal-xl-input-barang .modal-dialog-pembelian-tambah-barang {
        max-width: 1440px;
        width: 98%;
    }

    #modal-xl-input-barang .modal-content {
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 2rem);
        overflow: hidden;
        position: relative;
    }

    #modal-xl-input-barang .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-x: auto;
        overflow-y: auto;
        position: relative;
        padding: 1.25rem 1.75rem;
    }

    #modal-xl-input-barang .modal-footer {
        position: relative;
        flex: 0 0 auto;
        z-index: 1;
        background: #fff;
    }

    #modal-xl-input-barang .pembelian-unit-scan-row {
        margin-bottom: 1rem;
    }

    #modal-xl-input-barang .pembelian-barang-combobox-wrap {
        min-width: 0;
        position: relative;
        z-index: 2;
    }

    #modal-xl-input-barang .pembelian-barang-select2-anchor {
        position: relative;
        width: 100%;
    }

    #modal-xl-input-barang .pembelian-row-barang-harga,
    #modal-xl-input-barang .pembelian-row-jumlah-wrap,
    #modal-xl-input-barang .pembelian-row-gudang-wrap {
        position: relative;
        z-index: 1;
    }

    #modal-xl-input-barang .pembelian-row-barang-harga {
        display: grid;
        grid-template-columns: minmax(240px, 1fr) minmax(440px, 1.7fr);
        gap: 0.5rem;
        min-width: 720px;
        margin-right: 0;
        margin-left: 0;
    }

    #modal-xl-input-barang .pembelian-row-barang-harga > * {
        flex: initial;
        width: auto;
        max-width: none;
        min-width: 0;
        padding-right: 0;
        padding-left: 0;
    }

    #modal-xl-input-barang .pembelian-spop-item-fields {
        display: grid;
        grid-template-columns: minmax(120px, 1.35fr) minmax(64px, 0.75fr) minmax(100px, 1.2fr) minmax(92px, 1fr);
        gap: 0.5rem;
        min-width: 0;
    }

    #modal-xl-input-barang .pembelian-spop-item-fields > * {
        flex: initial;
        width: auto;
        max-width: none;
        min-width: 0;
        padding-right: 0;
        padding-left: 0;
    }

    #modal-xl-input-barang .pembelian-row-input-baru .btn {
        padding: 0.375rem 0.45rem;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    #modal-xl-input-barang #jumlah {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    #modal-xl-input-barang .pembelian-harga-satuan-compact {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding-left: 0.25rem;
        padding-right: 0.25rem;
        font-size: 0.75rem;
    }

    #modal-xl-input-barang .pembelian-row-gudang-wrap {
        width: 220px;
        max-width: 100%;
        margin-left: 0;
    }

    @media (min-width: <?php echo desktop_view_min_width(); ?>) {
        #modal-xl-input-barang .pembelian-row-input-baru .btn {
            padding: 0.2rem 0.25rem;
            font-size: 0.7rem;
        }
    }

    #modal-xl-input-barang .select2-pembelian-unit-wrap .select2-selection--single,
    .modal[id^="modal-xl-input-barang_"] .select2-pembelian-unit-wrap .select2-selection--single {
        min-height: 52px;
        height: auto;
    }

    #modal-xl-input-barang .select2-pembelian-unit-wrap .select2-selection__rendered,
    .modal[id^="modal-xl-input-barang_"] .select2-pembelian-unit-wrap .select2-selection__rendered {
        line-height: 1.35;
        padding-top: 8px;
        white-space: normal;
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        .pembelian-spop-kode-preview-row {
            width: 100%;
        }

        .pembelian-spop-code-wrap {
            flex-basis: 200px;
            width: 200px;
        }

        .pembelian-spop-scan-heading {
            align-items: center;
        }

        .pembelian-spop-scan-card .input-group {
            flex-wrap: wrap;
        }

        .pembelian-spop-scan-card .input-group > .form-control {
            flex: 1 1 100%;
            width: 100%;
            border-radius: 0.35rem;
        }

        .pembelian-spop-scan-card .input-group-append {
            width: 100%;
            margin-top: 0.5rem;
        }

        .pembelian-spop-scan-card .input-group-append .btn {
            flex: 1 1 auto;
        }

        .pembelian-spop-scan-result {
            align-items: flex-start;
            flex-direction: column;
        }

        .pembelian-spop-code-row {
            gap: 0.4rem;
        }

        .pembelian-spop-code-row > input {
            flex-basis: 100%;
            width: 100%;
            max-width: none;
        }
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        body.purchase-uraian-page {
            background: #eef3fa;
        }

        body.purchase-uraian-page .content-wrapper {
            background:
                radial-gradient(circle at 90% 2%, rgba(198, 220, 255, 0.42), transparent 25rem),
                linear-gradient(180deg, #f5f8fd 0%, #edf2f9 100%);
        }

        body.purchase-uraian-page .content-header {
            display: none;
        }

        body.purchase-uraian-page section.content {
            padding: 12px 10px 24px;
        }

        body.purchase-uraian-page section.content > .box {
            margin-bottom: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
        }

        body.purchase-uraian-page section.content > .box > .col-md-12 {
            padding-right: 0;
            padding-left: 0;
        }

        body.purchase-uraian-page .card {
            overflow: hidden;
            border: 0;
            border-radius: 16px;
            box-shadow: 0 9px 24px rgba(27, 55, 92, 0.1);
        }

        body.purchase-uraian-page .card-warning > .card-header {
            padding: 15px 16px;
            color: #fff;
            background: linear-gradient(135deg, #e3a72d 0%, #c78318 100%);
        }

        body.purchase-uraian-page .card-warning > .card-header > .row:first-child,
        body.purchase-uraian-page .card-warning > .card-header > .row:nth-child(2) > .col-6 {
            display: none;
        }

        body.purchase-uraian-page .card-warning > .card-header > .row:nth-child(2) > .col-4 {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
        }

        body.purchase-uraian-page .card-success > .card-header {
            padding: 14px 16px;
            color: #fff;
            background: linear-gradient(135deg, #2eaa79 0%, #167a58 100%);
        }

        body.purchase-uraian-page .card-body {
            padding: 14px;
            background: #fff;
        }

        body.purchase-uraian-page #form_update_spop .form-group {
            margin-bottom: 15px;
        }

        body.purchase-uraian-page #form_update_spop .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #34445c;
            font-size: 13px;
            font-weight: 700;
        }

        body.purchase-uraian-page #form_update_spop .form-group > .col-3 {
            width: 100%;
            max-width: 100%;
            padding: 0;
        }

        body.purchase-uraian-page #form_update_spop .form-group > .row {
            margin-right: 0;
            margin-left: 0;
        }

        body.purchase-uraian-page #form_update_spop .form-group > .row > .col-2,
        body.purchase-uraian-page #form_update_spop .form-group > .row > .col-3,
        body.purchase-uraian-page #form_update_spop .form-group > .row > .col-4 {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            padding: 0 0 12px;
        }

        body.purchase-uraian-page #form_update_spop .form-control,
        body.purchase-uraian-page #form_update_spop .select2-selection--single {
            min-height: 44px;
            font-size: 16px;
        }

        body.purchase-uraian-page #form_update_spop .select2-container {
            width: 100% !important;
        }

        body.purchase-uraian-page #form_update_spop .select2-selection--single {
            display: flex;
            align-items: center;
        }

        body.purchase-uraian-page #form_update_spop .select2-selection__rendered {
            line-height: 1.35;
        }

        body.purchase-uraian-page .purchase-spop-submit-row,
        body.purchase-uraian-page .purchase-spop-back-row {
            margin-right: 0;
            margin-left: 0;
        }

        body.purchase-uraian-page .purchase-spop-submit-row > .col-4:first-child,
        body.purchase-uraian-page .purchase-spop-submit-row > .col-4:last-child,
        body.purchase-uraian-page .purchase-spop-back-row > .col-4:first-child,
        body.purchase-uraian-page .purchase-spop-back-row > .col-4:last-child {
            display: none;
        }

        body.purchase-uraian-page .purchase-spop-submit-row > .col-4,
        body.purchase-uraian-page .purchase-spop-back-row > .col-4 {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            padding: 0;
        }

        body.purchase-uraian-page .purchase-spop-submit-row .btn,
        body.purchase-uraian-page .purchase-spop-back-row .btn {
            display: flex;
            width: 100%;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-weight: 700;
        }

        body.purchase-uraian-page .card-success .card-body {
            padding: 12px;
        }

        body.purchase-uraian-page .card-success .card-body > .row:first-child {
            gap: 12px;
        }

        body.purchase-uraian-page .card-success .card-body > .row:first-child > [class*="col-"] {
            padding-right: 0;
            padding-left: 0;
        }

        body.purchase-uraian-page .card-success .card-body > .row:first-child > .col-12:first-child .btn {
            width: 100%;
            min-height: 46px;
            border-radius: 11px;
            font-weight: 700;
        }

        body.purchase-uraian-page .pembelian-spop-scan-card {
            max-width: none;
            margin: 0;
            padding: 12px;
            border-radius: 13px;
            box-shadow: 0 5px 15px rgba(28, 57, 91, 0.07);
        }

        body.purchase-uraian-page .pembelian-spop-scan-heading {
            flex-direction: row;
            gap: 6px;
        }

        body.purchase-uraian-page .pembelian-spop-scan-heading small {
            text-align: right;
            font-size: 9.5px;
        }

        body.purchase-uraian-page .pembelian-spop-scan-heading label {
            font-size: 11px;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper {
            width: 100%;
            max-width: 100%;
            margin-top: 6px;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_length,
        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_filter,
        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_info,
        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_paginate {
            float: none !important;
            width: 100%;
            margin: 0 0 10px !important;
            text-align: left !important;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_length label {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_length select {
            min-height: 40px;
            border: 1px solid #d5deea;
            border-radius: 9px;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_filter label {
            display: block;
            margin: 0;
            font-weight: 600;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_filter input {
            display: block;
            width: 100% !important;
            min-height: 42px;
            margin: 5px 0 0 !important;
            border: 1px solid #d5deea;
            border-radius: 10px;
            box-sizing: border-box;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_scroll {
            max-width: 100%;
            overflow: hidden;
            border: 1px solid #dfe7f1;
            border-radius: 12px;
            background: #fff;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_scrollHead,
        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_scrollFoot {
            overflow: hidden !important;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_scrollBody {
            height: auto !important;
            max-height: 52vh !important;
            overflow: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper table.dataTable {
            margin: 0 !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper table.dataTable thead th {
            padding: 11px 12px !important;
            border-bottom: 2px solid #4f80c5;
            background: linear-gradient(180deg, #f1f6fd 0%, #e2ebf7 100%);
            color: #294668;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper table.dataTable tbody td,
        body.purchase-uraian-page #tglSPOPFreeze_wrapper table.dataTable tfoot th {
            padding: 11px 12px !important;
            border-top: 1px solid #edf1f6;
            color: #34445c;
            font-size: 13px;
            vertical-align: middle;
            white-space: nowrap;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper table.dataTable tbody tr:nth-child(even) {
            background: #f8fafd;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper table.dataTable tfoot th {
            background: #f4f8fc;
            font-weight: 700;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper tbody td:nth-child(2) {
            min-width: 120px;
            white-space: normal !important;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper tbody td:nth-child(2) .btn {
            min-height: 36px;
            margin-bottom: 6px;
            border-radius: 8px;
            font-weight: 700;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper tbody td:nth-child(2) a {
            display: inline-block;
            padding: 5px 3px;
            color: #bf3543;
            font-size: 12px;
            font-weight: 600;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_info {
            padding-top: 2px;
            color: #66778d;
            font-size: 12px;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .dataTables_paginate {
            overflow-x: auto;
            white-space: nowrap;
        }

        body.purchase-uraian-page #tglSPOPFreeze_wrapper .paginate_button {
            min-width: 36px;
            min-height: 36px;
            margin: 2px;
            border-radius: 8px !important;
        }

        body.purchase-uraian-page .pembelian-spop-table-hint {
            margin: 10px 0 6px;
            color: #6a7e98;
            font-size: 12px;
            line-height: 1.45;
        }

        body.purchase-uraian-page .pembelian-spop-table-hint i {
            margin-right: 4px;
            color: #4a78b6;
        }

        body.purchase-uraian-page .main-footer {
            padding: 14px 12px;
            font-size: 12px;
        }
    }
</style>





<script src="<?php echo base_url();?>assets/offline-vendor/jquery/3.5.1/jquery.js"></script>
<script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/select2/js/select2.full.js"></script>
<script src="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#example').DataTable({
            "scrollY": 500,
            "scrollX": true
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('#example9').DataTable({
            "scrollY": 500,
            "scrollX": true
        });
    });
</script>
<script>
    (function($) {
        var modalFormLoaded = false;
        var sourceModalSelector = '';
        var shouldReopenSourceModal = false;
        var manualBackdropId = 'modal-input-barang-baru-backdrop';
        var canScanPembelian = <?php echo !empty($can_scan_barcode) ? 'true' : 'false'; ?>;
        var scanCandidatesPembelian = {page: [], modal: []};
        var activeCameraContext = 'page';
        var pendingLinkScanCode = '';
        var pendingScanNewItemCode = '';
        var pendingScanNewItemCandidate = null;
        var pendingScanNewItemContext = 'page';
        var zxingLibraryPromise = null;
        var zxingReader = null;
        var zxingControls = null;
        var cameraRunning = false;
        var barcodePreviewTimer = null;
        var barcodePreviewRequest = 0;
        var barcodeSvgBase64 = '';
        var qrcodeSvgBase64 = '';

        function getTopModalZIndex() {
            var maxZIndex = 1050;
            $('.modal.show:visible').each(function() {
                var zIndex = parseInt($(this).css('z-index'), 10);
                if (!isNaN(zIndex) && zIndex >= maxZIndex) {
                    maxZIndex = zIndex + 20;
                }
            });
            return maxZIndex;
        }

        function showModalManual(selector) {
            var modal = $(selector);
            if (!modal.length) {
                return;
            }

            var zIndex = getTopModalZIndex();
            $('#' + manualBackdropId).remove();
            $('<div/>', {
                id: manualBackdropId,
                class: 'modal-backdrop fade show'
            }).css('z-index', zIndex - 10).appendTo(document.body);

            modal.css({
                display: 'block',
                'z-index': zIndex
            }).addClass('show').attr({
                'aria-modal': 'true'
            }).removeAttr('aria-hidden');

            $('body').addClass('modal-open');
        }

        function hideModalManual(selector) {
            var modal = $(selector);
            modal.removeClass('show').css('display', 'none').attr('aria-hidden', 'true').removeAttr('aria-modal');
            $('#' + manualBackdropId).remove();

            if ($('.modal.show:visible').length) {
                $('body').addClass('modal-open');
            } else {
                $('body').removeClass('modal-open');
            }
        }

        function showBootstrapOrManual(selector) {
            if ($.fn.modal) {
                $(selector).modal('show');
            } else {
                showModalManual(selector);
            }
        }

        function hideBootstrapOrManual(selector) {
            if ($.fn.modal) {
                $(selector).modal('hide');
            } else {
                hideModalManual(selector);
            }
        }

        function showInputBarangInfo(message, type) {
            var info = $('#input_barang_baru_info');
            if (!info.length) {
                return;
            }
            info.removeClass('d-none alert-success alert-danger alert-warning')
                .addClass('alert-' + type)
                .text(message);
        }

        function getTanggalPoUntukFilter() {
            var val = $('#form_update_spop input[name="tgl_po"]').val();
            if (val && String(val).trim() !== '') {
                return String(val).trim();
            }
            return ($('input[name="tgl_po"]').val() || '').trim();
        }
        window.getTanggalPoUntukFilter = getTanggalPoUntukFilter;

        function refreshUnitOptions(modalSelector, selectedUuid) {
            var $modal = modalSelector ? $(modalSelector) : $('#modal-xl-input-barang');
            if (!$modal.length) {
                return $.Deferred().resolve().promise();
            }

            var $select = $modal.find('select[name="uuid_konsumen"]');
            var currentValue = selectedUuid || $select.val() || '';

            return $.ajax({
                url: "<?php echo site_url('tbl_pembelian/list_unit_ajax'); ?>",
                type: 'GET',
                dataType: 'json',
                cache: false,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(res) {
                if (!res || !res.success) {
                    return;
                }

                $select.empty().append($('<option>', {
                    value: '',
                    text: 'Pilih Konsumen/Unit'
                }));

                $.each(res.data || [], function(_, row) {
                    $select.append($('<option>', {
                        value: row.uuid_unit,
                        text: (row.nama_unit || '').toUpperCase()
                    }));
                });

                if (currentValue) {
                    $select.val(currentValue);
                }
            });
        }
        window.refreshUnitOptions = refreshUnitOptions;

        function refreshBarangOptions(modalSelector, selectedUuid) {
            modalSelector = modalSelector || '#modal-xl-input-barang';
            var $modal = $(modalSelector);
            if (!$modal.length) {
                return $.Deferred().resolve().promise();
            }

            var select = $modal.find('select[name="uuid_barang"]');
            var currentValue = selectedUuid || select.val() || '';

            return $.ajax({
                url: "<?php echo site_url('persediaan/list_barang_combobox_modal_ajax'); ?>",
                type: 'GET',
                dataType: 'json',
                cache: false,
                data: {
                    tanggal_po: getTanggalPoUntukFilter()
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(res) {
                if (!res || !res.success) {
                    return;
                }

                var valueToSelect = selectedUuid || select.val() || currentValue;
                var selectedOption = select.find('option:selected').clone();
                select.empty().append($('<option>', {
                    value: '',
                    text: 'Pilih Barang'
                }));

                $.each(res.data || [], function(_, row) {
                    var optUuid = (row.uuid_persediaan && String(row.uuid_persediaan).trim() !== '')
                        ? row.uuid_persediaan : row.uuid_barang;
                    var optionText = row.label_barang || '';
                    if (!optionText) {
                        var nama = String(row.nama_barang || '').toUpperCase();
                        var satuan = row.satuan || '';
                        var harga = row.harga_satuan || '';
                        optionText = nama + ' ( satuan : ' + satuan + ', harga satuan : ' + harga + ' )';
                    }
                    select.append($('<option>', {
                        value: optUuid,
                        text: optionText
                    }).attr({
                        'data-uuid-persediaan': row.uuid_persediaan || '',
                        'data-satuan': row.satuan || '',
                        'data-harga-satuan': row.harga_satuan || '',
                        'data-kode-barang': row.kode_barang || '',
                        'data-nama-barang': row.nama_barang || ''
                    }));
                });

                if (valueToSelect) {
                    if (!select.find('option').filter(function() {
                        return String($(this).val()) === String(valueToSelect);
                    }).length && String(selectedOption.val()) === String(valueToSelect)) {
                        select.append(selectedOption);
                    }
                    select.val(valueToSelect);
                }
                select.trigger('change');
            });
        }
        window.refreshBarangOptions = refreshBarangOptions;

        function refreshModalPembelianData(modalSelector) {
            var selector = modalSelector || '#modal-xl-input-barang';
            var $modal = $(selector);
            if (!$modal.length) {
                return $.Deferred().resolve().promise();
            }

            var selectedUnit = $modal.find('select[name="uuid_konsumen"]').val() || '';
            var selectedBarang = $modal.find('select[name="uuid_barang"]').val() || '';

            return $.when(
                refreshUnitOptions(selector, selectedUnit),
                refreshBarangOptions(selector, selectedBarang)
            ).always(function() {
                initSelect2BarangSearch(selector);
                var uuidBarang = $modal.find('select[name="uuid_barang"]').val();
                if (uuidBarang) {
                    loadDetailBarangPembelianSpopReady($modal.find('select[name="uuid_barang"]')[0]);
                }
            });
        }
        window.refreshModalPembelianData = refreshModalPembelianData;

        /**
         * Format harga satuan gaya Indonesia: titik = ribuan, koma = desimal.
         * Contoh tampilan: 6.826,75 (= 6826.75)
         * @param {*} value
         * @param {boolean} fromDatabase - true jika nilai dari DB/API (desimal titik Inggris)
         */
        function formatHargaSatuanPembelianSpopReady(value, fromDatabase) {
            if (value === null || typeof value === 'undefined') {
                return '';
            }

            var raw = String(value).trim();
            if (raw === '') {
                return '';
            }

            // Dari DB/API: 6826.75 → 6.826,75
            if (fromDatabase === true && /^\d+(\.\d+)?$/.test(raw)) {
                var partsDb = raw.split('.');
                var intDb = partsDb[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                if (partsDb.length > 1 && partsDb[1] !== '') {
                    var decDb = partsDb[1].substring(0, 4).replace(/0+$/, '');
                    return decDb !== '' ? (intDb + ',' + decDb) : intDb;
                }
                return intDb;
            }

            // Input pengguna: titik selalu pemisah ribuan, koma selalu desimal
            var trailingComma = /,$/.test(raw.replace(/\s/g, ''));
            var cleaned = raw.replace(/[^\d.,]/g, '');
            var intPart = '';
            var decPart = '';

            if (cleaned.indexOf(',') !== -1) {
                var commaIdx = cleaned.indexOf(',');
                intPart = cleaned.substring(0, commaIdx).replace(/\./g, '').replace(/[^\d]/g, '');
                decPart = cleaned.substring(commaIdx + 1).replace(/[^\d]/g, '').substring(0, 4);
            } else {
                intPart = cleaned.replace(/\./g, '').replace(/[^\d]/g, '');
            }

            intPart = intPart.replace(/^0+(?=\d)/, '');
            if (intPart === '') {
                intPart = '0';
            }

            var intFmt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            if (trailingComma && decPart === '') {
                return intFmt + ',';
            }
            if (decPart !== '') {
                return intFmt + ',' + decPart;
            }
            return intFmt;
        }

        function applyFormatHargaSatuanPembelianSpopReady(input) {
            var inputElement = $(input);
            var el = inputElement.get(0);
            var oldVal = inputElement.val();
            var oldLen = oldVal.length;
            var selStart = el && typeof el.selectionStart === 'number' ? el.selectionStart : oldLen;
            var newVal = formatHargaSatuanPembelianSpopReady(oldVal, false);
            inputElement.val(newVal);
            if (el && typeof el.setSelectionRange === 'function') {
                var newPos = Math.max(0, newVal.length - (oldLen - selStart));
                try {
                    el.setSelectionRange(newPos, newPos);
                } catch (e) {}
            }
        }

        function getBarangFormFromSelect(selectElement) {
            return $(selectElement).closest('form');
        }

        function setDetailBarangToForm(form, kategori, satuan, hargaSatuan) {
            form.find('input[name="kategori_barang_info"]').val(kategori || '');
            form.find('input[name="satuan"]').val(satuan || '');
            form.find('input[name="harga_satuan"]').val(formatHargaSatuanPembelianSpopReady(hargaSatuan, true));
        }

        function loadDetailBarangPembelianSpopReady(selectElement) {
            var select = $(selectElement);
            var uuidBarang = select.val();
            var form = getBarangFormFromSelect(selectElement);

            if (!uuidBarang) {
                setDetailBarangToForm(form, '', '', '');
                return;
            }

            var selectedOption = select.find('option:selected');
            var kategoriOption = selectedOption.attr('data-kategori') || '';
            var satuanOption = selectedOption.attr('data-satuan') || '';
            var hargaSatuanOption = selectedOption.attr('data-harga-satuan') || '';
            if (kategoriOption !== '' || satuanOption !== '' || hargaSatuanOption !== '') {
                setDetailBarangToForm(form, kategoriOption, satuanOption, hargaSatuanOption);
            }

            $.ajax({
                url: "<?php echo site_url('sys_nama_barang/detail_barang_ajax'); ?>",
                type: "GET",
                dataType: "json",
                data: {
                    uuid_barang: uuidBarang,
                    tanggal_po: getTanggalPoUntukFilter()
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(res) {
                if (!res || !res.success || !res.data) {
                    return;
                }
                setDetailBarangToForm(form, res.data.kategori, res.data.satuan, res.data.harga_satuan);
            });
        }
        window.loadDetailBarangPembelianSpopReady = loadDetailBarangPembelianSpopReady;

        function getPembelianScanUi(context) {
            if (context === 'modal') {
                return {
                    input: '#pembelian-modal-kode-scan',
                    status: '#pembelian-modal-kode-status',
                    results: '#pembelian-modal-scan-results',
                    panel: '#pembelian-modal-camera-panel',
                    video: '#pembelian-modal-camera-video',
                    facing: '#pembelian-modal-camera-facing',
                    start: '#btn-pembelian-start-camera-modal',
                    stop: '#btn-pembelian-stop-camera-modal',
                    fullscreen: '#btn-pembelian-camera-fullscreen-modal',
                    exitFullscreen: '#btn-pembelian-camera-exit-fullscreen-modal'
                };
            }
            return {
                input: '#pembelian-kode-scan',
                status: '#pembelian-kode-status',
                results: '#pembelian-scan-results',
                panel: '#pembelian-camera-panel',
                video: '#pembelian-camera-video',
                facing: '#pembelian-camera-facing',
                start: '#btn-pembelian-start-camera',
                stop: '#btn-pembelian-stop-camera',
                fullscreen: '#btn-pembelian-camera-fullscreen',
                exitFullscreen: '#btn-pembelian-camera-exit-fullscreen'
            };
        }

        function setPembelianScanStatus(message, type, context) {
            var ui = getPembelianScanUi(context || 'page');
            $(ui.status)
                .removeClass('text-muted text-success text-warning text-danger')
                .addClass(type ? 'text-' + type : 'text-muted')
                .text(message || '');
        }

        function applyScanCandidatePembelian(candidate, scannedCode, context) {
            context = context || 'page';
            var ui = getPembelianScanUi(context);
            var uuid = String(candidate && candidate.uuid_select ? candidate.uuid_select : '');
            if (!uuid) {
                setPembelianScanStatus('Barang ditemukan tetapi tidak memiliki identitas persediaan yang dapat dipilih.', 'danger', context);
                return;
            }

            var $modal = $('#modal-xl-input-barang');
            var $select = $modal.find('select[name="uuid_barang"]');
            var $option = $select.find('option').filter(function() {
                return String($(this).val()) === uuid;
            }).first();
            if (!$option.length) {
                $option = $('<option>', {
                    value: uuid,
                    text: (candidate.nama_barang || '').toUpperCase()
                }).appendTo($select);
            }
            $option.text(candidate.label_barang || candidate.nama_barang || scannedCode).attr({
                'data-uuid-persediaan': candidate.uuid_persediaan || '',
                'data-satuan': candidate.satuan || '',
                'data-harga-satuan': candidate.harga_satuan || '',
                'data-kode-barang': candidate.kode_barang || scannedCode,
                'data-nama-barang': candidate.nama_barang || ''
            });

            $modal.find('input[name="kode_barang_scan"]').val(candidate.kode_barang || scannedCode);
            $modal.find('input[name="kode_barang_opsional"]').val(candidate.kode_barang || scannedCode);
            $modal.find('input[name="nama_barang_scan"]').val(candidate.nama_barang || '');
            $modal.find('input[name="jumlah"]').val('');
            $modal.find('select[name="uuid_konsumen"], select[name="uuid_gudang"]').val('').trigger('change');
            $select.val(uuid).trigger('change');
            $(ui.input).val(candidate.kode_barang || scannedCode);
            $(ui.results).empty();
            updatePembelianBarcodePreview();
            setPembelianScanStatus('Barang ditemukan: ' + (candidate.nama_barang || scannedCode) + '. Satuan dan HPP sudah diisi.', 'success', context);
            if (context !== 'modal') {
                showBootstrapOrManual('#modal-xl-input-barang');
            }
        }

        function renderScanCandidatesPembelian(candidates, code, context) {
            context = context || 'page';
            var ui = getPembelianScanUi(context);
            scanCandidatesPembelian[context] = candidates || [];
            var $results = $(ui.results).empty();
            $('<div>', {class: 'alert alert-info py-2 mb-2'})
                .text('Kode ' + code + ' ditemukan pada beberapa barang. Pilih salah satu record yang sesuai.')
                .appendTo($results);

            scanCandidatesPembelian[context].forEach(function(candidate, index) {
                var $row = $('<div>', {class: 'pembelian-spop-scan-result'});
                var $details = $('<div>');
                $('<div>', {class: 'font-weight-bold'})
                    .text(candidate.nama_barang || 'Nama barang tidak tersedia')
                    .appendTo($details);
                $('<div>', {class: 'small text-muted'})
                    .text('Satuan: ' + (candidate.satuan || '-') + ' · HPP: ' + formatHargaSatuanPembelianSpopReady(candidate.harga_satuan || '', true))
                    .appendTo($details);
                $('<button>', {
                    type: 'button',
                    class: 'btn btn-sm btn-primary btn-pilih-hasil-scan-spop',
                    'data-index': index,
                    'data-scan-context': context
                }).text('Pilih barang').appendTo($row);
                $row.prepend($details).appendTo($results);
            });

            setPembelianScanStatus('Pilih salah satu barang dari daftar hasil scan.', 'warning', context);
            if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
                Swal.fire({
                    icon: 'info',
                    title: 'Pilih barang',
                    text: 'Ada beberapa record dengan kode yang sama. Pilih salah satunya pada daftar di bawah pemindai.',
                    confirmButtonText: 'OK',
                    timer: 2000,
                    timerProgressBar: true
                });
            }
        }

        function showUnknownScanCodePembelian(code, context) {
            context = context || 'page';
            var ui = getPembelianScanUi(context);
            var $box = $('<div>', {class: 'pembelian-spop-scan-not-found'});
            $('<div>', {class: 'font-weight-bold mb-1'})
                .text('Kode barang belum ada di aplikasi/sistem.')
                .appendTo($box);
            $('<div>', {class: 'mb-2'})
                .text('- Klik tombol merah untuk menambahkan barang baru dengan kode: ' + code + '.')
                .appendTo($box);
            $('<div>', {class: 'mb-2'})
                .text('- Klik tombol hijau untuk memperbarui barang yang sudah ada di aplikasi dengan kode: ' + code + '.')
                .appendTo($box);
            $('<button>', {
                type: 'button',
                class: 'btn btn-sm btn-danger mr-2 btn-scan-input-barang-baru-spop',
                'data-scan-context': context
            }).text('Input Barang Baru').appendTo($box);
            $('<button>', {
                type: 'button',
                class: 'btn btn-sm btn-success mr-2 btn-scan-link-existing-spop',
                'data-scan-context': context
            }).text('Hubungkan ke barang yang sudah ada').appendTo($box);
            $('<button>', {
                type: 'button',
                class: 'btn btn-sm btn-outline-secondary btn-scan-cancel-spop',
                'data-scan-context': context
            }).text('Cancel').appendTo($box);
            $(ui.results).empty().append($box);
            setPembelianScanStatus('Kode barang belum ada di aplikasi/sistem. Tombol merah: tambah barang baru dengan kode ' + code + '. Tombol hijau: perbarui barang yang sudah ada dengan kode ' + code + '.', 'warning', context);
        }

        function startLinkExistingScan(code, context) {
            context = context || 'page';
            code = $.trim(code || '');
            if (!code) {
                setPembelianScanStatus('Kode hasil scan tidak tersedia.', 'warning', context);
                return;
            }
            pendingLinkScanCode = code;

            function showLinkPicker() {
                var $linkPanel = $('#pembelian-link-existing-panel');
                var $linkSelect = $('#pembelian-link-existing-select');
                $linkSelect.val('').trigger('change');
                $linkPanel.show();
                setPembelianScanStatus('Pilih barang persediaan dengan nama dan satuan yang sesuai.', 'warning', 'modal');
                if ($linkSelect.data('select2')) {
                    $linkSelect.select2('open');
                }
            }

            if (context === 'page') {
                showBootstrapOrManual('#modal-xl-input-barang');
                window.setTimeout(showLinkPicker, 350);
            } else {
                showLinkPicker();
            }
        }

        function linkScannedCodeToExisting(uuidPersediaan) {
            var code = pendingLinkScanCode;
            if (!code || !uuidPersediaan) {
                setPembelianScanStatus('Pilih barang persediaan untuk menghubungkan kode.', 'warning', 'modal');
                return;
            }

            var $select = $('#pembelian-link-existing-select');
            var $option = $select.find('option:selected');
            var $linkPanel = $('#pembelian-link-existing-panel');
            setPembelianScanStatus('Menghubungkan kode ke barang persediaan...', 'muted', 'modal');
            $select.prop('disabled', true);
            $.ajax({
                url: "<?php echo site_url('tbl_pembelian/hubungkan_kode_barang_ajax'); ?>",
                type: 'POST',
                dataType: 'json',
                data: {
                    uuid_persediaan: uuidPersediaan,
                    kode_barang: code
                },
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            }).done(function(res) {
                if (!res || !res.success || !res.data) {
                    setPembelianScanStatus((res && res.message) ? res.message : 'Kode barang gagal dihubungkan.', 'danger', 'modal');
                    return;
                }

                pendingLinkScanCode = '';
                $linkPanel.hide();
                $select.val('').trigger('change');
                applyScanCandidatePembelian(res.data, code, 'modal');
                refreshBarangOptions('#modal-xl-input-barang', res.data.uuid_select);
            }).fail(function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Kode barang gagal dihubungkan. Silakan coba lagi.';
                setPembelianScanStatus(message, 'danger', 'modal');
            }).always(function() {
                $select.prop('disabled', false);
            });
        }

        function findPembelianByScanCode(code, context) {
            if (!canScanPembelian) {
                return;
            }
            context = context || 'page';
            var ui = getPembelianScanUi(context);
            code = $.trim(code || $(ui.input).val() || '');
            if (!code) {
                setPembelianScanStatus('Masukkan atau scan kode barang terlebih dahulu.', 'warning', context);
                $(ui.input).trigger('focus');
                return;
            }

            $(ui.input).val(code);
            $(ui.results).empty();
            if (context === 'modal') {
                pendingLinkScanCode = '';
                $('#pembelian-link-existing-panel').hide();
            }
            setPembelianScanStatus('Mencari barang dengan kode ' + code + '...', 'muted', context);
            $.ajax({
                url: "<?php echo site_url('tbl_pembelian/cari_barang_by_kode_ajax'); ?>",
                type: 'POST',
                dataType: 'json',
                data: {kode_barang: code},
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            }).done(function(res) {
                if (!res || !res.success) {
                    setPembelianScanStatus((res && res.message) ? res.message : 'Pencarian barang gagal.', 'danger', context);
                    return;
                }
                if (res.found && res.candidates && res.candidates.length > 1) {
                    renderScanCandidatesPembelian(res.candidates, code, context);
                } else if (res.found && res.candidates && res.candidates.length === 1) {
                    applyScanCandidatePembelian(res.candidates[0], code, context);
                } else if (res.found && res.data) {
                    applyScanCandidatePembelian(res.data, code, context);
                } else {
                    showUnknownScanCodePembelian(code, context);
                }
            }).fail(function() {
                setPembelianScanStatus('Pencarian kode barang gagal. Periksa koneksi lalu coba lagi.', 'danger', context);
            });
        }

        function loadPembelianZXingLibrary() {
            if (window.ZXingBrowser && window.ZXingBrowser.BrowserMultiFormatReader) {
                return Promise.resolve();
            }
            if (zxingLibraryPromise) {
                return zxingLibraryPromise;
            }

            var sources = [
                'https://unpkg.com/@zxing/browser@0.1.5/umd/zxing-browser.min.js',
                'https://cdn.jsdelivr.net/npm/@zxing/browser@0.1.5/umd/zxing-browser.min.js'
            ];
            function loadSource(index) {
                if (index >= sources.length) {
                    return Promise.reject(new Error('Library pemindai ZXing gagal dimuat.'));
                }
                return new Promise(function(resolve, reject) {
                    var script = document.createElement('script');
                    script.src = sources[index];
                    script.async = true;
                    script.onload = function() {
                        if (window.ZXingBrowser && window.ZXingBrowser.BrowserMultiFormatReader) {
                            resolve();
                        } else {
                            reject(new Error('Library pemindai ZXing tidak tersedia.'));
                        }
                    };
                    script.onerror = function() {
                        reject(new Error('Library pemindai ZXing gagal dimuat.'));
                    };
                    document.head.appendChild(script);
                }).catch(function() {
                    return loadSource(index + 1);
                });
            }
            zxingLibraryPromise = loadSource(0).catch(function(error) {
                zxingLibraryPromise = null;
                throw error;
            });
            return zxingLibraryPromise;
        }

        function createPembelianZXingReader() {
            var hintApi = window.ZXingBrowser.DecodeHintType
                || (window.ZXingCore && window.ZXingCore.DecodeHintType);
            if (!hintApi) {
                return new window.ZXingBrowser.BrowserMultiFormatReader();
            }
            var hints = new Map();
            if (hintApi.TRY_HARDER !== undefined) hints.set(hintApi.TRY_HARDER, true);
            if (hintApi.ALSO_INVERTED !== undefined) hints.set(hintApi.ALSO_INVERTED, true);
            if (hintApi.PURE_BARCODE !== undefined) hints.set(hintApi.PURE_BARCODE, false);
            return new window.ZXingBrowser.BrowserMultiFormatReader(hints, 180);
        }

        function enablePembelianCameraFocus(video) {
            if (!video || !video.srcObject || typeof video.srcObject.getVideoTracks !== 'function') {
                return;
            }
            var tracks = video.srcObject.getVideoTracks();
            if (!tracks.length || typeof tracks[0].getCapabilities !== 'function'
                || typeof tracks[0].applyConstraints !== 'function') {
                return;
            }
            var capabilities = tracks[0].getCapabilities();
            if (capabilities.focusMode && capabilities.focusMode.indexOf('continuous') !== -1) {
                tracks[0].applyConstraints({advanced: [{focusMode: 'continuous'}]}).catch(function(error) {
                    console.warn('Fokus otomatis kamera pembelian tidak tersedia:', error);
                });
            }
        }

        function stopPembelianCamera(hidePanel, context) {
            context = context || activeCameraContext;
            var ui = getPembelianScanUi(context);
            cameraRunning = false;
            if (zxingControls && typeof zxingControls.stop === 'function') {
                zxingControls.stop();
            }
            zxingControls = null;
            if (zxingReader && typeof zxingReader.reset === 'function') {
                zxingReader.reset();
            }
            var video = document.querySelector(ui.video);
            if (video) {
                if (video.srcObject && video.srcObject.getTracks) {
                    video.srcObject.getTracks().forEach(function(track) {
                        track.stop();
                    });
                }
                video.pause();
                video.srcObject = null;
            }
            $(ui.start).show();
            $(ui.stop).hide();
            if (hidePanel) {
                $(ui.panel).hide();
            }
        }

        function startPembelianCamera(context) {
            if (!canScanPembelian) {
                return;
            }
            if (typeof window.primeBarcodeScanAudio === 'function') {
                window.primeBarcodeScanAudio();
            }
            context = context || 'page';
            if (cameraRunning) {
                stopPembelianCamera(true, activeCameraContext);
            }
            activeCameraContext = context;
            var ui = getPembelianScanUi(context);
            var panel = document.querySelector(ui.panel);
            var video = document.querySelector(ui.video);
            if (!panel || !video) {
                setPembelianScanStatus('Panel kamera tidak tersedia.', 'danger', context);
                return;
            }
            $(panel).show();
            setPembelianScanStatus('Menghubungkan kamera...', 'muted', context);
            loadPembelianZXingLibrary().then(function() {
                return window.ZXingBrowser.BrowserCodeReader.listVideoInputDevices();
            }).then(function(cameras) {
                if (!cameras || !cameras.length) {
                    throw new Error('Kamera tidak ditemukan. Periksa kamera dan izin browser.');
                }
                var facingSelect = document.querySelector(ui.facing);
                var facing = facingSelect && facingSelect.value === 'user' ? 'user' : 'environment';
                var camera = cameras.find(function(device) {
                    var label = device.label || '';
                    return facing === 'user'
                        ? /front|user|depan/i.test(label)
                        : /back|rear|environment|belakang/i.test(label);
                });
                var videoConstraints = {
                    width: {ideal: 1920},
                    height: {ideal: 1080},
                    frameRate: {ideal: 30},
                    facingMode: {ideal: facing}
                };
                if (camera) {
                    videoConstraints.deviceId = {exact: camera.deviceId};
                }
                zxingReader = createPembelianZXingReader();
                cameraRunning = true;
                $(ui.start).hide();
                $(ui.stop).show();
                return zxingReader.decodeFromConstraints({
                    video: videoConstraints,
                    audio: false
                }, video, function(result) {
                    if (!result || !cameraRunning) {
                        return;
                    }
                    var code = $.trim(result.getText() || '');
                    if (!code) {
                        return;
                    }
                    if (typeof window.playBarcodeScanBeep === 'function') {
                        window.playBarcodeScanBeep();
                    }
                    stopPembelianCamera(true, context);
                    if (document.fullscreenElement && document.exitFullscreen) {
                        document.exitFullscreen();
                    }
                    findPembelianByScanCode(code, context);
                }).then(function(controls) {
                    zxingControls = controls;
                    enablePembelianCameraFocus(video);
                    setPembelianScanStatus('Arahkan kamera ke barcode atau QR code barang.', 'success', context);
                });
            }).catch(function(error) {
                stopPembelianCamera(false, context);
                setPembelianScanStatus(error && error.message ? error.message : 'Kamera tidak dapat dijalankan.', 'danger', context);
            });
        }

        function updatePembelianBarcodePreview() {
            if (!canScanPembelian) {
                return;
            }
            var code = $.trim($('#pembelian-kode-opsional').val() || '');
            var name = $.trim($('#pembelian-nama-barang-scan').val() || '');
            var requestId = ++barcodePreviewRequest;
            window.clearTimeout(barcodePreviewTimer);
            barcodeSvgBase64 = '';
            qrcodeSvgBase64 = '';
            if (!code || !name) {
                $('#pembelian-barcode-preview, #pembelian-barcode-images').hide();
                return;
            }
            $('#pembelian-barcode-preview').show();
            $('#pembelian-barcode-images').hide();
            barcodePreviewTimer = window.setTimeout(function() {
                $.ajax({
                    url: "<?php echo site_url('tbl_pembelian/barcode_barang_preview_ajax'); ?>",
                    type: 'POST',
                    dataType: 'json',
                    data: {kode_barang: code, nama_barang: name},
                    headers: {'X-Requested-With': 'XMLHttpRequest'}
                }).done(function(res) {
                    if (requestId !== barcodePreviewRequest) {
                        return;
                    }
                    if (!res || !res.success) {
                        $('#pembelian-barcode-preview, #pembelian-barcode-images').hide();
                        setPembelianScanStatus((res && res.message) ? res.message : 'Barcode/QR code gagal dibuat.', 'danger', 'modal');
                        return;
                    }
                    barcodeSvgBase64 = res.barcode_svg;
                    qrcodeSvgBase64 = res.qrcode_svg;
                    $('#pembelian-barcode-svg').attr('src', 'data:image/svg+xml;base64,' + res.barcode_svg);
                    $('#pembelian-qrcode-svg').attr('src', 'data:image/svg+xml;base64,' + res.qrcode_svg);
                    $('#pembelian-barcode-images').css('display', 'grid');
                }).fail(function() {
                    if (requestId === barcodePreviewRequest) {
                        $('#pembelian-barcode-preview, #pembelian-barcode-images').hide();
                        setPembelianScanStatus('Barcode/QR code gagal dimuat. Silakan coba lagi.', 'danger', 'modal');
                    }
                });
            }, 200);
        }

        function downloadPembelianSvg(svgBase64, filename) {
            if (!svgBase64) {
                setPembelianScanStatus('Barcode/QR code belum siap diunduh.', 'warning', 'modal');
                return;
            }
            var binary = window.atob(svgBase64);
            var bytes = new Uint8Array(binary.length);
            for (var i = 0; i < binary.length; i++) {
                bytes[i] = binary.charCodeAt(i);
            }
            var url = window.URL.createObjectURL(new Blob([bytes], {type: 'image/svg+xml;charset=utf-8'}));
            var link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.setTimeout(function() {
                window.URL.revokeObjectURL(url);
            }, 1000);
        }

        function getPembelianKodeFilename() {
            return $.trim($('#pembelian-kode-opsional').val() || 'barang')
                .replace(/[^a-zA-Z0-9_-]+/g, '-')
                .replace(/^-+|-+$/g, '') || 'barang';
        }

        function applyPendingScannedNewItem() {
            if (!pendingScanNewItemCandidate) {
                return;
            }
            var candidate = pendingScanNewItemCandidate;
            var code = pendingScanNewItemCode || candidate.kode_barang || '';
            var context = pendingScanNewItemContext;
            pendingScanNewItemCandidate = null;
            pendingScanNewItemCode = '';
            pendingScanNewItemContext = 'page';
            applyScanCandidatePembelian(candidate, code, context);
        }

        function initSelect2BarangSearch(scopeSelector) {
            if (!$.fn.select2) {
                return;
            }

            var scope = scopeSelector ? $(scopeSelector) : $('.modal');
            scope.find('select.select2').each(function() {
                var select = $(this);
                var parentModal = select.closest('.modal');
                var isUnit = select.hasClass('select2-pembelian-unit');
                var options = {
                    width: '100%',
                    minimumResultsForSearch: 0,
                    placeholder: select.find('option:first').text() || 'Pilih',
                    allowClear: false
                };

                if (parentModal.length) {
                    options.dropdownParent = parentModal;
                }

                if (isUnit) {
                    options.containerCssClass = 'select2-pembelian-unit-wrap';
                    options.dropdownCssClass = 'select2-pembelian-unit-dropdown';
                }

                if (select.data('select2')) {
                    select.select2('destroy');
                }
                select.next('.select2-container').remove();
                select.removeClass('select2-hidden-accessible').removeAttr('data-select2-id').removeAttr('aria-hidden').removeAttr('tabindex');
                select.select2(options);
            });
        }

        window.initSelect2BarangSearch = initSelect2BarangSearch;

        function initSelect2InModal() {
            if ($.fn.select2) {
                $('#modal-input-barang-baru .select2').select2({
                    dropdownParent: $('#modal-input-barang-baru')
                });
            }
        }

        function loadInputBarangForm(callback) {
            if (modalFormLoaded) {
                if (callback) {
                    callback();
                }
                return;
            }

            $('#modal-input-barang-baru-body').html('<div class="text-center text-muted py-4">Memuat form...</div>');
            $.ajax({
                url: "<?php echo site_url('sys_nama_barang/pembelian_modal_form'); ?>",
                type: "GET",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(html) {
                $('#modal-input-barang-baru-body').html(html);
                modalFormLoaded = true;
                initSelect2InModal();
                if (callback) {
                    callback();
                }
            }).fail(function() {
                $('#modal-input-barang-baru-body').html('<div class="alert alert-danger mb-0">Form input barang baru gagal dimuat.</div>');
                if (callback) {
                    callback();
                }
            });
        }

        window.openModalInputBarangBaruPembelianDariModal = function(modalSelector, scannedCode) {
            sourceModalSelector = modalSelector || '';
            shouldReopenSourceModal = sourceModalSelector !== '';
            if (scannedCode) {
                pendingScanNewItemCode = scannedCode;
            }

            function showNewItemModal() {
                loadInputBarangForm(function() {
                    if (scannedCode) {
                        $('#modal_kode_barang').val(scannedCode);
                    }
                    showBootstrapOrManual('#modal-input-barang-baru');
                });
            }

            if ($.fn.modal && sourceModalSelector && $(sourceModalSelector).hasClass('show')) {
                $(sourceModalSelector).one('hidden.bs.modal', function() {
                    showNewItemModal();
                }).modal('hide');
                return;
            }

            showNewItemModal();
        };

        window.closeModalInputBarangBaruPembelian = function() {
            hideBootstrapOrManual('#modal-input-barang-baru');
            if (shouldReopenSourceModal && sourceModalSelector && !$(sourceModalSelector).hasClass('show') && !$.fn.modal) {
                showBootstrapOrManual(sourceModalSelector);
                window.setTimeout(applyPendingScannedNewItem, 100);
            }
        };

        $('#modal-input-barang-baru').on('hidden.bs.modal', function(e) {
            if (e.target.id !== 'modal-input-barang-baru') {
                return;
            }
            if (!pendingScanNewItemCandidate) {
                pendingScanNewItemCode = '';
                pendingScanNewItemContext = 'page';
            }
            if (shouldReopenSourceModal && sourceModalSelector) {
                showBootstrapOrManual(sourceModalSelector);
            }
        });

        $(document).on('submit', '#form-input-barang-baru-modal', function(e) {
            e.preventDefault();

            var form = $(this);
            var submitButton = $('#btn-submit-input-barang-baru');
            var submitButtonText = submitButton.data('original-text') || submitButton.text();
            var tglPo = getTanggalPoUntukFilter();

            if (!tglPo) {
                showInputBarangInfo('Silakan pilih <strong>Tgl PO</strong> di form pembelian terlebih dahulu.', 'warning');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tgl PO belum dipilih',
                        text: 'Pilih tanggal PO (datepicker) agar bulan persediaan ditentukan sebelum menyimpan barang baru.'
                    });
                }
                $('#form_update_spop input[name="tgl_po"]').focus();
                return false;
            }

            submitButton.data('original-text', submitButtonText);
            submitButton.prop('disabled', true).text('Menyimpan...');
            showInputBarangInfo('Menyimpan barang baru...', 'warning');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize() + '&tanggal_po=' + encodeURIComponent(tglPo),
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(res) {
                if (res && res.success && res.data) {
                    var modalAsal = sourceModalSelector || '#modal-xl-input-barang';
                    if (pendingScanNewItemCode) {
                        pendingScanNewItemCandidate = {
                            uuid_select: res.data.uuid_persediaan || res.data.uuid_barang || '',
                            uuid_barang: res.data.uuid_barang || '',
                            uuid_persediaan: res.data.uuid_persediaan || '',
                            kode_barang: res.data.kode_barang || pendingScanNewItemCode,
                            nama_barang: res.data.nama_barang || '',
                            satuan: res.data.satuan || '',
                            harga_satuan: res.data.harga_satuan || ''
                        };
                    }
                    refreshBarangOptions(modalAsal, res.data.uuid_persediaan || res.data.uuid_barang).always(function() {
                        showInputBarangInfo(res.message || 'Barang berhasil ditambahkan.', 'success');
                        form[0].reset();
                        window.closeModalInputBarangBaruPembelian();
                    });
                    return;
                }

                if (res && res.duplicate && res.data) {
                    refreshBarangOptions(sourceModalSelector || '#modal-xl-input-barang', res.data.uuid_barang);
                }
                showInputBarangInfo((res && res.message) ? res.message : 'Barang baru gagal disimpan.', 'danger');
            }).fail(function() {
                showInputBarangInfo('Terjadi kesalahan saat menyimpan barang baru.', 'danger');
            }).always(function() {
                submitButton.prop('disabled', false).text(submitButtonText);
            });
        });

        $(document).on('change', 'select[name="uuid_barang"]', function() {
            loadDetailBarangPembelianSpopReady(this);
        });

        $(document).on('input keyup paste', '#modal-xl-input-barang input[name="harga_satuan"], .modal[id^="modal-xl-input-barang_"] input[name="harga_satuan"]', function() {
            var input = this;
            setTimeout(function() {
                applyFormatHargaSatuanPembelianSpopReady(input);
            }, 0);
        });

        $(document).ready(function() {
            initSelect2BarangSearch('#form_update_spop');
        });

        $('#modal-xl-input-barang').on('show.bs.modal', function() {
            refreshModalPembelianData('#modal-xl-input-barang');
            var selected = !!$(this).find('select[name="uuid_barang"]').val();
            $('#pembelian-modal-scan-wrap').toggle(!selected);
            $('#pembelian-kode-preview-row').css('display', selected ? 'flex' : 'none');
            if (!selected) {
                $('#pembelian-modal-kode-scan').val('');
                $('#pembelian-modal-scan-results').empty();
                $('#pembelian-link-existing-panel').hide();
                $('#pembelian-link-existing-select').val('').trigger('change');
                setPembelianScanStatus('Arahkan kamera ke kode barang atau ketik kode.', 'muted', 'modal');
            }
        });
        $('#modal-xl-input-barang').on('shown.bs.modal.pembelianScanNewItem', function() {
            applyPendingScannedNewItem();
        });
        $('#modal-xl-input-barang').on('hidden.bs.modal.pembelianScan', function() {
            if (activeCameraContext === 'modal') {
                stopPembelianCamera(true, 'modal');
            }
            if ($('#pembelian-link-existing-panel').is(':hidden')) {
                pendingLinkScanCode = '';
            }
            if (document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen();
            }
        });

        $(document).on('click', '#btn-cari-kode-pembelian', function() {
            findPembelianByScanCode();
        });
        $(document).on('keydown', '#pembelian-kode-scan', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                findPembelianByScanCode();
            }
        });
        $(document).on('click', '#btn-pembelian-start-camera', function() {
            startPembelianCamera();
        });
        $(document).on('click', '#btn-pembelian-stop-camera', function() {
            stopPembelianCamera(true, 'page');
            if (document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen();
            }
            setPembelianScanStatus('Kamera ditutup.', 'muted', 'page');
        });
        $(document).on('click', '#btn-pembelian-camera-fullscreen, #btn-pembelian-camera-fullscreen-modal', function() {
            var context = this.id.indexOf('-modal') !== -1 ? 'modal' : 'page';
            var ui = getPembelianScanUi(context);
            var panel = document.querySelector(ui.panel);
            if (!panel || !panel.requestFullscreen) {
                setPembelianScanStatus('Mode fullscreen tidak didukung browser ini.', 'warning', context);
                return;
            }
            panel.requestFullscreen().catch(function() {
                setPembelianScanStatus('Mode fullscreen tidak dapat dibuka.', 'warning', context);
            });
        });
        $(document).on('click', '#btn-pembelian-camera-exit-fullscreen, #btn-pembelian-camera-exit-fullscreen-modal', function() {
            if (document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen();
            }
        });
        document.addEventListener('fullscreenchange', function() {
            ['page', 'modal'].forEach(function(context) {
                var ui = getPembelianScanUi(context);
                var isFullscreen = document.fullscreenElement === document.querySelector(ui.panel);
                $(ui.fullscreen).toggle(!isFullscreen);
                $(ui.exitFullscreen).toggle(isFullscreen);
            });
        });
        $(document).on('click', '.btn-pilih-hasil-scan-spop', function() {
            var context = $(this).attr('data-scan-context') || 'page';
            var index = parseInt($(this).attr('data-index'), 10);
            var candidate = scanCandidatesPembelian[context][index];
            if (candidate) {
                var ui = getPembelianScanUi(context);
                applyScanCandidatePembelian(candidate, $(ui.input).val(), context);
            }
        });
        $(document).on('click', '.btn-scan-input-barang-baru-spop', function() {
            var context = $(this).attr('data-scan-context') || 'page';
            var ui = getPembelianScanUi(context);
            var code = $.trim($(ui.input).val() || '');
            if (code) {
                pendingScanNewItemContext = context;
                window.openModalInputBarangBaruPembelianDariModal('#modal-xl-input-barang', code);
            }
        });
        $(document).on('click', '.btn-scan-link-existing-spop', function() {
            var context = $(this).attr('data-scan-context') || 'page';
            var ui = getPembelianScanUi(context);
            startLinkExistingScan($(ui.input).val(), context);
        });
        $(document).on('click', '.btn-scan-cancel-spop', function() {
            var context = $(this).attr('data-scan-context') || 'page';
            var ui = getPembelianScanUi(context);
            $(ui.results).empty();
            $(ui.input).val('');
            if (context === 'modal') {
                pendingLinkScanCode = '';
                $('#pembelian-link-existing-panel').hide();
            }
            setPembelianScanStatus('Pemindaian dibatalkan.', 'muted', context);
        });
        $(document).on('click', '#btn-cari-kode-pembelian-modal', function() {
            findPembelianByScanCode('', 'modal');
        });
        $(document).on('keydown', '#pembelian-modal-kode-scan', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                findPembelianByScanCode('', 'modal');
            }
        });
        $(document).on('click', '#btn-pembelian-start-camera-modal', function() {
            startPembelianCamera('modal');
        });
        $(document).on('change', '.pembelian-camera-facing', function() {
            var context = $(this).attr('data-camera-context') || 'page';
            if (cameraRunning && activeCameraContext === context) {
                stopPembelianCamera(true, context);
                setPembelianScanStatus('Pilihan kamera diubah. Tekan Kamera untuk membuka kamera ' +
                    (this.value === 'user' ? 'depan.' : 'belakang.'), 'muted', context);
            }
        });
        $(document).on('click', '#btn-pembelian-stop-camera-modal', function() {
            stopPembelianCamera(true, 'modal');
            if (document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen();
            }
            setPembelianScanStatus('Kamera ditutup.', 'muted', 'modal');
        });
        $(document).on('change', '#pembelian-link-existing-select', function() {
            var uuidPersediaan = $(this).val();
            if (uuidPersediaan && pendingLinkScanCode) {
                linkScannedCodeToExisting(uuidPersediaan);
            }
        });
        $(document).on('input', '#pembelian-kode-opsional', function() {
            var code = $.trim($(this).val() || '');
            $('#modal-xl-input-barang input[name="kode_barang_scan"]').val(code);
            barcodeSvgBase64 = '';
            qrcodeSvgBase64 = '';
            $('#pembelian-barcode-images').hide();
            updatePembelianBarcodePreview();
        });
        $(document).on('click', '#btn-download-pembelian-barcode', function() {
            downloadPembelianSvg(barcodeSvgBase64, 'barcode-' + getPembelianKodeFilename() + '.svg');
        });
        $(document).on('click', '#btn-download-pembelian-qrcode', function() {
            downloadPembelianSvg(qrcodeSvgBase64, 'qrcode-' + getPembelianKodeFilename() + '.svg');
        });
        $('#modal-xl-input-barang').on('change.pembelianBarcode', 'select[name="uuid_barang"]', function() {
            if (!canScanPembelian) {
                return;
            }
            var selected = !!$(this).val();
            var $option = $(this).find('option:selected');
            var code = $option.attr('data-kode-barang') || '';
            var name = $option.attr('data-nama-barang') || '';
            $('#pembelian-modal-scan-wrap').toggle(!selected);
            $('#pembelian-kode-preview-row').css('display', selected ? 'flex' : 'none');
            $('#pembelian-kode-opsional-wrap').toggle(selected);
            $('#pembelian-kode-opsional').val(code);
            $('#modal-xl-input-barang input[name="kode_barang_scan"]').val(code);
            $('#modal-xl-input-barang input[name="nama_barang_scan"]').val(selected ? name : '');
            $('#pembelian-kode-scan').val(code);
            if (!selected) {
                $('#pembelian-modal-scan-results').empty();
                $('#pembelian-link-existing-panel').hide();
                $('#pembelian-modal-kode-scan').val('');
                setPembelianScanStatus('Arahkan kamera ke kode barang atau ketik kode.', 'muted', 'modal');
            } else {
                pendingLinkScanCode = '';
                $('#pembelian-link-existing-panel').hide();
                if (cameraRunning && activeCameraContext === 'modal') {
                    stopPembelianCamera(true, 'modal');
                }
            }
            if (selected && code) {
                updatePembelianBarcodePreview();
            } else {
                $('#pembelian-barcode-preview, #pembelian-barcode-images').hide();
            }
        });

        $(document).on('show.bs.modal', '.modal[id^="modal-xl-input-barang_"]', function() {
            refreshModalPembelianData('#' + this.id);
        });

        $(document).on('shown.bs.modal', '.modal[id^="modal-xl-input-barang"]', function() {
            initSelect2BarangSearch('#' + this.id);
        });

        $('#form_update_spop input[name="tgl_po"]').on('change blur', function() {
            refreshBarangOptions('#modal-xl-input-barang');
        });
    })(jQuery);
</script>