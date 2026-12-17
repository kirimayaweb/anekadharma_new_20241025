<!-- <script type="text/javascript" src="js/jquery-1.8.2.min.js"></script> -->
<script src="<?php echo base_url() ?>js/jquery-1.8.2.min.js"></script>
<script src="<?php echo base_url();?>assets/offline-vendor/sweetalert2/11.26.25/sweetalert2.all.min.js"></script>

<?php
$this->load->helper('pembelian_persediaan');
$filter_bulan_pembelian = pembelian_get_filter_tanggal($this);
$data_barang = pembelian_get_barang_list_rows($this);

$x_list_data = "";
foreach ($data_barang as $list_data) {
    $x = $list_data->nama_barang;
    $x_list_data_X = "<option value='$x'>$x</option>";
    $x_list_data = $x_list_data . $x_list_data_X;
}

// print_r($x_list_data);
// die;

$get_list_data = $x_list_data;

?>

<script language="javascript">
    // <script type="text/javascript">
    function tambahuraian() {
        // var get_id_awal = <?php //echo $get_list_data; 
                                ?>; //ID AWAL
        // var list_data ="<option value='Buku'>Buku</option><option value='Elektronik'>Elektronik</option>";
        var list_data = "<?php echo $get_list_data; ?>";
        var iduraian = document.getElementById("iduraian").value;
        var stre;
        // stre = "<p id='srow" + iduraian + "'><select><option value=''>- Pilih Kategori -</option><option value='1'>Buku</option><option value='2'>Elektronik</option></select><input type='text' size='40' name='uraian[]' placeholder='uraian' /><input type='text' size='10' name='jumlah[]' placeholder='Jumlah' /><input type='text' size='10' name='satuan[]' placeholder='Satuan' /><input type='text' size='20' name='hargasatuan[]' placeholder='HargaSatuan' /><a href='#' style=\"color:#3399FD;\" onclick='hapusElemen(\"#srow" + iduraian + "\"); return false;'>Hapus</a></p>";

        stre = "<p id='srow" + iduraian + "'><select name='uraian[]'><option value=''>- Pilih Nama Barang -</option>" + list_data + "</select><input type='text' size='10' name='jumlah[]' placeholder='Jumlah' /><input type='text' size='10' name='satuan[]' placeholder='Satuan' /><input type='text' size='20' name='hargasatuan[]' placeholder='HargaSatuan' /><a href='#' style=\"color:#3399FD;\" onclick='hapusElemen(\"#srow" + iduraian + "\"); return false;'>Hapus</a></p>";

        $("#divuraian").append(stre);


        iduraian = (iduraian - 1) + 2;
        document.getElementById("iduraian").value = iduraian;



    }

    function hapusElemen(iduraian) {
        $(iduraian).remove();
    }
</script>
<!-- ===== -->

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
                                            Input Pembelian
                                        </strong></div>

                                </div>


                            </div>
                            <div class="col-6">

                            </div>



                        </div>



                    </div>
                    <!-- <br /> -->



                    <div class="card-body">


                        <form action="<?php echo $action; ?>" method="post" id="form-pembelian-create" novalidate>





                            <div class="form-group">
                                <label for="datetime">Tgl Po <?php echo form_error('tgl_po') ?></label>
                                <div class="col-3">
                                    <!-- <input type="text" class="form-control" name="tgl_po" id="tgl_po" placeholder="Tgl Po" value="<?php echo $tgl_po; ?>" /> -->
                                    <div class="input-group date" id="tgl_po" name="tgl_po" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" data-target="#tgl_po" name="tgl_po" value="<?php echo htmlspecialchars(isset($tgl_po) ? $tgl_po : '', ENT_QUOTES, 'UTF-8'); ?>" required />
                                        <div class="input-group-append" data-target="#tgl_po" data-toggle="datetimepicker">
                                            <div class="input-group-text">
                                                <i class="fa fa-calendar"></i>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                                <small class="text-muted d-block mt-1" id="info-bulan-persediaan-barang">
                                    Daftar barang (persediaan) bulan: <strong><?php echo htmlspecialchars($filter_bulan_pembelian['bulan_label'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                    — mengikuti <em>Tgl PO</em>
                                </small>

                            </div>



                            <div class="form-group">
                                <div class="row">
                                    <div class="col-3">
                                        <label for="supplier_nama">Nama Supplier <?php echo form_error('supplier_nama') ?></label>

                                        <!-- <textarea class="form-control" rows="3" name="supplier_nama" id="supplier_nama" placeholder="Supplier Nama"><?php //echo $supplier_nama; 
                                                                                                                                                            ?></textarea> -->


                                        <select name="uuid_supplier" id="uuid_supplier" class="form-control select2" style="width: 100%; height: 40px;" required>
                                            <option value="">Pilih Supplier</option>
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
                                        <!-- <input type="text" class="form-control" rows="3" name="statuslu" id="statuslu" placeholder="Statuslu"><?php //echo $statuslu; 
                                                                                                                                                    ?></textarea> -->


                                        <select name="statuslu" id="statuslu" class="form-control select2" style="width: 100%; height: 40px;">
                                            <option value="">Pilih Status</option>
                                            <option value="L">Lunas</option>
                                            <option value="U">Hutang</option>
                                        </select>
                                    </div>
                                    <div class="col-2">
                                        <label for="kas_bank">Kas / Bank <?php echo form_error('kas_bank') ?></label>
                                        <!-- <input type="text" class="form-control" rows="3" name="kas_bank" id="kas_bank" placeholder="Kas Bank"><?php echo $kas_bank; ?></textarea> -->
                                        <select name="kas_bank" id="kas_bank" class="form-control select2" style="width: 100%; height: 40px;">
                                            <option value="">Pilih Status</option>
                                            <option value="kas">Kas</option>
                                            <option value="bank">Bank</option>
                                        </select>
                                    </div>

                                    <div class="col-4">
                                        <!-- <label for="supplier_nama">Konsumen <?php //echo form_error('supplier_nama') 
                                                                                    ?></label>

                                        <select name="uuid_konsumen" id="uuid_konsumen" class="form-control select2" style="width: 100%; height: 40px;" required>
                                            <option value="">Pilih Konsumen</option>
                                            <?php
                                            // $sql = "select * from sys_konsumen order by nama_konsumen ASC ";
                                            // foreach ($this->db->query($sql)->result() as $m) {
                                            //     echo "<option value='$m->uuid_konsumen' ";
                                            //     echo ">  " . strtoupper($m->nama_konsumen) . strtoupper($m->nmr_kontak_konsumen) . strtoupper($m->alamat_konsumen) . "</option>";
                                            // }
                                            ?>
                                        </select>
                                        -->

                                    </div>

                                </div>

                            </div>


                            <div class="form-group">

                                <div class="row">
                                    <div class="col-4">
                                        <label for="nmrsj">Nomor SPOP <?php echo form_error('spop') ?></label>
                                        <input type="text" class="form-control" rows="3" name="spop" id="spop" placeholder="Nomor SPOP" required><?php //echo $spop; 
                                                                                                                                                    ?>
                                    </div>

                                    <div class="col-4">
                                        <label for="nmrfakturkwitansi">Nomor faktur / kwitansi <?php echo form_error('nmrfakturkwitansi') ?></label>
                                        <input type="text" class="form-control" rows="3" name="nmrfakturkwitansi" id="nmrfakturkwitansi" placeholder="Nmrfakturkwitansi"><?php //echo $nmrfakturkwitansi; 
                                                                                                                                                                            ?>
                                    </div>

                                    <div class="col-4">
                                        <!-- <label for="int">Nomor bpb <?php //echo form_error('nmrbpb') 
                                                                        ?></label>
                                        <input type="text" class="form-control" name="nmrbpb" id="nmrbpb" placeholder="Nmrbpb" value="<?php //echo $nmrbpb; 
                                                                                                                                        ?>" /> -->
                                    </div>

                                </div>

                            </div>




                            <!-- <div class="form-group">
                                <div class="row">
                                    <div class="col-4">
                                        <label for="statuslu">Status <?php //echo form_error('statuslu') 
                                                                        ?></label>
                                        <input type="text" class="form-control" rows="3" name="statuslu" id="statuslu" placeholder="Statuslu"><?php //echo $statuslu; 
                                                                                                                                                ?></textarea>
                                    </div>
                                    <div class="col-4">
                                        <label for="kas_bank">Cash / Bank <?php //echo form_error('kas_bank') 
                                                                            ?></label>
                                        <input type="text" class="form-control" rows="3" name="kas_bank" id="kas_bank" placeholder="Kas Bank"><?php //echo $kas_bank; 
                                                                                                                                                ?></textarea>
                                    </div>
                                </div>
                            </div> -->

                            <div class="card card-success">
                                <div class="card-header">

                                    <div class="row">
                                        
                                    <div class="col-4" text-align="center"> </div>
                                        
                                        <div class="col-4" text-align="center">
                                            <strong>Detail Barang</strong>
                                        </div>



                                        <div class="col-2" text-align="center">
                                            <button type="button" class="btn btn-block btn-warning" id="btn-open-modal-barang-baru-halaman" onclick="openModalInputBarangBaruPembelianDariHalaman(); return false;">
                                                Input Barang Baru
                                            </button>
                                        </div>

                                        <div class="col-2" text-align="center"> </div>

                                    </div>



                                </div>
                                <div class="card-body">
                                    <div class="row align-items-start">
                                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                                            <button type="button" class="btn btn-danger btn-lg" data-toggle="modal" data-target="#modal-xl-input-barang">
                                                <i class="fa fa-plus mr-1"></i> Tambah Barang Pembelian
                                            </button>
                                            <div class="small text-muted mt-2">Pilih barang secara manual melalui form pembelian.</div>
                                        </div>
                                        <?php if (!empty($can_scan_barcode)) { ?>
                                        <div class="col-12 col-md-6">
                                            <div class="pembelian-scan-card">
                                                <label for="pembelian-kode-scan" class="mb-2 font-weight-bold">
                                                    <i class="fa fa-barcode mr-1"></i> Scan Barcode / QR Code
                                                </label>
                                                <div class="input-group">
                                                    <input type="text" name="kode_barang_scan" id="pembelian-kode-scan" class="form-control" placeholder="Pindai atau ketik kode barang" autocomplete="off" maxlength="128">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-primary" id="btn-cari-kode-pembelian">Cari</button>
                                                        <button type="button" class="btn btn-outline-primary" id="btn-pembelian-start-camera"><i class="fa fa-camera mr-1"></i> Kamera</button>
                                                    </div>
                                                </div>
                                                <div id="pembelian-camera-modal" class="modal fade pembelian-camera-modal" tabindex="-1" role="dialog" aria-labelledby="pembelian-camera-modal-title" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="pembelian-camera-modal-title">Scan Barcode / QR Code</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup kamera">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="form-group mb-2">
                                                                    <label for="pembelian-camera-facing" class="small mb-1">Sumber kamera</label>
                                                                    <select id="pembelian-camera-facing" class="form-control form-control-sm pembelian-camera-facing" data-camera-context="page">
                                                                        <option value="environment" selected>Kamera belakang</option>
                                                                        <option value="user">Kamera depan</option>
                                                                    </select>
                                                                </div>
                                                                <small id="pembelian-kode-status" class="form-text text-muted" aria-live="polite">Arahkan kamera ke kode atau masukkan kode barang.</small>
                                                                <div id="pembelian-camera-panel" class="pembelian-camera-panel" style="display:none;">
                                                                    <div class="pembelian-camera-toolbar">
                                                                        <span class="pembelian-camera-instruction">Posisikan barcode atau QR di dalam kotak</span>
                                                                        <div>
                                                                            <button type="button" class="btn btn-sm btn-light pembelian-camera-flash" id="btn-pembelian-camera-flash" aria-pressed="false" style="display:none;">Nyalakan flash</button>
                                                                            <button type="button" class="btn btn-sm btn-light" id="btn-pembelian-stop-camera" style="display:none;">Tutup kamera</button>
                                                                            <button type="button" class="btn btn-sm btn-light" id="btn-pembelian-camera-fullscreen">Fullscreen</button>
                                                                            <button type="button" class="btn btn-sm btn-light" id="btn-pembelian-camera-exit-fullscreen" style="display:none;">Kembali</button>
                                                                        </div>
                                                                    </div>
                                                                    <div class="pembelian-camera-viewport">
                                                                        <video id="pembelian-camera-video" autoplay muted playsinline></video>
                                                                        <div class="pembelian-camera-guide" aria-hidden="true"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="pembelian-scan-results" class="pembelian-scan-results" aria-live="polite"></div>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>



                            <br />




                            <!-- MODAL EXTRA LARGE -->

                            <div class="modal fade" id="modal-xl-input-barang">
                                <div class="modal-dialog modal-xl modal-dialog-pembelian-tambah-barang">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Tambah Barang Beli</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="form-group">


                                                <div class="row pembelian-unit-scan-row">
                                                    <div class="col-12 col-md-4">
                                                        <label for="konsumen_nama">Unit <?php echo form_error('konsumen_nama') ?></label>
                                                        <select name="uuid_konsumen" id="uuid_konsumen_beli" class="form-control select2-pembelian-beli-unit" style="width: 100%;" required>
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
                                                        <select name="uuid_barang" id="uuid_barang_beli" class="form-control select2" style="width: 100%;" required>
                                                            <option value="">Pilih Barang</option>
                                                            <?php

                                                            foreach (pembelian_get_barang_combobox_modal_rows($this) as $m) {
                                                                $harga_satuan_barang = isset($m->harga_satuan) ? $m->harga_satuan : '';
                                                                $opt_uuid = !empty($m->uuid_persediaan) ? trim((string) $m->uuid_persediaan) : trim((string) $m->uuid_barang);
                                                                $kode_barang_option = isset($m->kode_barang) ? trim((string) $m->kode_barang) : '';
                                                                $label_barang = pembelian_format_barang_combobox_label(
                                                                    $m->nama_barang,
                                                                    isset($m->satuan) ? $m->satuan : '',
                                                                    $harga_satuan_barang
                                                                );
                                                                echo "<option value='" . htmlspecialchars($opt_uuid, ENT_QUOTES, 'UTF-8') . "' data-uuid-persediaan='" . htmlspecialchars(isset($m->uuid_persediaan) ? $m->uuid_persediaan : '', ENT_QUOTES, 'UTF-8') . "' data-satuan='" . htmlspecialchars($m->satuan, ENT_QUOTES, 'UTF-8') . "' data-harga-satuan='" . htmlspecialchars($harga_satuan_barang, ENT_QUOTES, 'UTF-8') . "' data-kode-barang='" . htmlspecialchars($kode_barang_option, ENT_QUOTES, 'UTF-8') . "' data-nama-barang='" . htmlspecialchars($m->nama_barang, ENT_QUOTES, 'UTF-8') . "' ";
                                                                echo ">  " . htmlspecialchars($label_barang, ENT_QUOTES, 'UTF-8') . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                        <small class="text-muted d-block mt-1 mb-1" id="info-bulan-persediaan-modal">
                                                            Daftar barang dari seluruh data persediaan (group: nama, satuan, harga satuan)
                                                        </small>
                                                        <?php if (!empty($can_scan_barcode)) { ?>
                                                        <div id="pembelian-modal-scan-wrap" class="pembelian-scan-card mt-2">
                                                            <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                                                                <strong><i class="fa fa-barcode mr-1"></i> Scan Barcode / QR Code</strong>
                                                                <small id="pembelian-modal-kode-status" class="text-muted" aria-live="polite">Arahkan kamera ke kode barang atau ketik kode.</small>
                                                            </div>
                                                            <div class="input-group pembelian-scan-kode-row">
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
                                                            <div id="pembelian-modal-camera-panel" class="pembelian-camera-panel" style="display:none;">
                                                                <div class="pembelian-camera-toolbar">
                                                                    <span class="pembelian-camera-instruction">Posisikan barcode atau QR di dalam kotak</span>
                                                                    <div>
                                                                        <button type="button" class="btn btn-sm btn-light pembelian-camera-flash" id="btn-pembelian-camera-flash-modal" aria-pressed="false" style="display:none;">Nyalakan flash</button>
                                                                        <button type="button" class="btn btn-sm btn-light" id="btn-pembelian-camera-fullscreen-modal">Fullscreen</button>
                                                                        <button type="button" class="btn btn-sm btn-light" id="btn-pembelian-camera-exit-fullscreen-modal" style="display:none;">Kembali</button>
                                                                    </div>
                                                                </div>
                                                                <div class="pembelian-camera-viewport">
                                                                    <video id="pembelian-modal-camera-video" autoplay muted playsinline></video>
                                                                    <div class="pembelian-camera-guide" aria-hidden="true"></div>
                                                                </div>
                                                            </div>
                                                            <div id="pembelian-modal-scan-results" class="pembelian-scan-results" aria-live="polite"></div>
                                                        </div>
                                                        <div id="pembelian-kode-opsional-wrap" class="pembelian-kode-opsional" style="display:none;">
                                                            <label for="pembelian-kode-opsional" class="mb-1">Kode Barang (opsional)</label>
                                                            <div class="pembelian-kode-opsional-row">
                                                                <input type="text" name="kode_barang_opsional" id="pembelian-kode-opsional" class="form-control pembelian-kode-opsional-input" placeholder="Kode barang" maxlength="128" autocomplete="off">
                                                                <div id="pembelian-barcode-preview" class="pembelian-barcode-preview" style="display:none;">
                                                                    <div id="pembelian-barcode-images" class="pembelian-barcode-images" style="display:none;">
                                                                        <div class="pembelian-barcode-item">
                                                                            <div class="font-weight-bold small mb-1">Barcode</div>
                                                                            <img id="pembelian-barcode-svg" alt="Barcode kode barang">
                                                                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="btn-download-pembelian-barcode">Unduh Barcode SVG</button>
                                                                        </div>
                                                                        <div class="pembelian-barcode-item">
                                                                            <div class="font-weight-bold small mb-1">QR Code</div>
                                                                            <div class="pembelian-qr-wrap">
                                                                                <img id="pembelian-qrcode-svg" alt="QR code barang">
                                                                            </div>
                                                                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="btn-download-pembelian-qrcode">Unduh QR Code SVG</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php } ?>

                                                        <input type="hidden" name="nama_barang_scan" id="pembelian-nama-barang-scan" value="">
                                                    </div>
                                                    <div class="col-6 col-md-2 pembelian-row-input-baru">
                                                        <label class="d-block">&nbsp;</label>
                                                        <button type="button" class="btn btn-sm btn-danger text-nowrap" id="btn-open-modal-barang-baru" onclick="openModalInputBarangBaruPembelian(); return false;">
                                                            Input Barang Baru
                                                        </button>
                                                    </div>
                                                    <div class="col-6 col-md-1 pembelian-col-satuan">
                                                        <label for="satuan">Satuan <?php echo form_error('satuan') ?></label>
                                                        <input type="text" name="satuan" id="satuan_beli" placeholder="satuan" class="form-control" required>
                                                    </div>
                                                    <div class="col-6 col-md-2 pembelian-col-hpp">
                                                        <label for="satuan">Harga Satuan <?php echo form_error('harga_satuan') ?></label>
                                                        <input type="text" name="harga_satuan" id="harga_satuan_beli" placeholder="1.250,50" class="form-control pembelian-harga-satuan-compact" inputmode="decimal" autocomplete="off" required>
                                                    </div>
                                                    <div class="col-6 col-md-2 pembelian-row-jumlah-wrap">
                                                        <label for="jumlah">Jumlah <?php //echo form_error('nmrpesan') 
                                                                                    ?></label>
                                                        <input type="text" name="jumlah" id="jumlah_beli" placeholder="Jumlah" class="form-control" inputmode="numeric" required>
                                                        <div class="pembelian-row-gudang-wrap mt-2">
                                                            <label for="uuid_gudang_beli">Gudang <?php echo form_error('uuid_gudang') ?></label>
                                                            <select name="uuid_gudang" id="uuid_gudang_beli" class="form-control select2-pembelian-beli-gudang" style="width: 100%;" required>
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

                                        </div>

                                        <div class="modal-footer justify-content-between">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                            <!-- <button type="button" class="btn btn-primary">Simpan</button> -->
                                            <button type="button" class="btn btn-primary" id="btn-simpan-tambah-barang-beli"><?php echo $button ?></button>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>

                            <!-- END OF MODAL EXTRA LARGE -->


                            <br />

                            <input type="hidden" name="id" value="<?php echo $id; ?>" />
                            <!-- <button type="submit" class="btn btn-primary"><?php //echo $button 
                                                                                ?></button> -->
                            <a href="<?php echo site_url('tbl_pembelian') ?>" class="btn btn-default">Cancel</a>
                        </form>

                        <?php if (!empty($can_scan_barcode)) { ?>
                        <div class="modal fade" id="pembelian-link-existing-modal" tabindex="-1" role="dialog" aria-labelledby="pembelian-link-existing-modal-title" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="pembelian-link-existing-modal-title">Pilih Nama Barang untuk Kode Hasil Scan</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p id="pembelian-link-existing-code-label" class="alert alert-info py-2 mb-2"></p>
                                        <p class="text-muted">Pilih nama barang. Kode hasil scan akan diterapkan pada semua record dengan nama yang sama di persediaan, pembelian, dan penjualan.</p>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-sm w-100" id="pembelian-link-existing-table">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Gunakan Kode</th>
                                                        <th>Nama Barang</th>
                                                        <th>Satuan</th>
                                                        <th>Harga Satuan</th>
                                                        <th>Kode Barang</th>
                                                        <th>Sumber Data</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="pembelian-linked-items-modal" tabindex="-1" role="dialog" aria-labelledby="pembelian-linked-items-modal-title" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="pembelian-linked-items-modal-title">Pilih Detail Barang untuk Pembelian</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p id="pembelian-linked-items-code-label" class="alert alert-info py-2 mb-2"></p>
                                        <p class="text-muted">Silakan pilih detail barang dengan kode tersebut untuk melanjutkan proses pembelian.</p>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-sm w-100" id="pembelian-linked-items-table">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Proses</th>
                                                        <th>Nama Barang</th>
                                                        <th>Satuan</th>
                                                        <th>Harga Satuan</th>
                                                        <th>Kode</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>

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

                        <div class="modal fade" id="modalBarangDuplikatPersediaan" tabindex="-1" role="dialog" aria-labelledby="modalBarangDuplikatPersediaanLabel" aria-hidden="true" data-backdrop="true" data-keyboard="true">
                            <div class="modal-dialog modal-dialog-pembelian-referensi modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bg-info">
                                        <h5 class="modal-title" id="modalBarangDuplikatPersediaanLabel">Nama Barang Sudah Ada di Sistem</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="alert alert-info mb-2" id="modal_barang_duplikat_info">
                                            Nama barang belum ada di bulan terpilih (sesuai <strong>Tgl PO</strong>), tetapi sudah ada di sistem pada bulan lain. Pilih <strong>Pilih dan gunakan</strong> pada salah satu baris untuk menyalin Nama, Satuan, dan HPP ke form Input Barang Baru.
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm table-striped mb-0" id="tabel_barang_duplikat_persediaan">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th style="width:50px;">No</th>
                                                        <th style="width:90px;">Bulan</th>
                                                        <th>Nama Barang</th>
                                                        <th style="width:100px;">Satuan</th>
                                                        <th style="width:120px;">HPP</th>
                                                        <th style="width:150px;">Pilih dan gunakan</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    </div>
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

    #modal-input-barang-baru .modal-kategori-select-wrap {
        width: 100%;
        min-width: 0;
    }

    #modal-input-barang-baru .modal-kategori-select-wrap .select2-container {
        width: 100% !important;
        max-width: 100%;
    }

    /* Modal Input Barang Baru: di atas modal Tambah Barang Beli & backdrop agar semua field bisa diklik */
    #modal-input-barang-baru {
        z-index: 10060 !important;
    }

    #modal-input-barang-baru .modal-dialog,
    #modal-input-barang-baru .modal-content,
    #modal-input-barang-baru-body,
    #modal-input-barang-baru input,
    #modal-input-barang-baru textarea,
    #modal-input-barang-baru select,
    #modal-input-barang-baru button,
    #modal-input-barang-baru .select2-container {
        pointer-events: auto !important;
    }

    #modal-input-barang-baru .select2-dropdown {
        z-index: 10070 !important;
    }

    #modal-input-barang-baru .select2-container--open {
        z-index: 10069 !important;
    }

    #modalBarangTambahKategori,
    #modalBarangDaftarKategori {
        z-index: 10090 !important;
    }

    /* Modal referensi nama barang: di depan semua modal, lebar hampir penuh, tinggi dikurangi */
    #modalBarangDuplikatPersediaan {
        z-index: 10080 !important;
        padding-left: 2vw !important;
        padding-right: 2vw !important;
    }

    #modalBarangDuplikatPersediaan .modal-dialog-pembelian-referensi {
        max-width: 96vw;
        width: 96vw;
        margin: 4vh auto;
        max-height: 72vh;
    }

    #modalBarangDuplikatPersediaan .modal-content {
        max-height: 72vh;
        display: flex;
        flex-direction: column;
    }

    #modalBarangDuplikatPersediaan .modal-body {
        overflow-y: auto;
        flex: 1 1 auto;
        max-height: calc(72vh - 8rem);
    }

    body.modal-pembelian-duplikat-open .modal-backdrop:last-of-type {
        z-index: 10070 !important;
        opacity: 0.35;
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

    #modal-xl-input-barang .modal-footer {
        position: relative;
        flex: 0 0 auto;
        z-index: 1;
        background: #fff;
    }

    #modal-xl-input-barang .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-x: hidden;
        overflow-y: auto;
        position: relative;
        padding: 1.25rem 1.75rem;
    }

    #modal-xl-input-barang .pembelian-barang-combobox-wrap {
        min-width: 0;
        position: relative;
        z-index: 2;
    }

    #modal-xl-input-barang .pembelian-barang-combobox-wrap.is-select2-barang-open {
        z-index: 20;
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

    #modal-xl-input-barang .pembelian-row-input-baru .btn {
        padding: 0.375rem 0.45rem;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    #modal-xl-input-barang #jumlah_beli {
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

    @media (min-width: <?php echo desktop_view_min_width(); ?>) {
        #modal-xl-input-barang .pembelian-row-barang-harga {
            margin-right: calc(-15px - 0.75rem);
        }

        #modal-xl-input-barang .pembelian-row-barang-harga > .pembelian-barang-combobox-wrap {
            flex: 0 0 49%;
            max-width: 49%;
        }

        #modal-xl-input-barang .pembelian-row-barang-harga > .pembelian-row-input-baru {
            flex: 0 0 15%;
            max-width: 15%;
        }

        #modal-xl-input-barang .pembelian-row-barang-harga > .pembelian-col-satuan {
            flex: 0 0 12%;
            max-width: 12%;
        }

        #modal-xl-input-barang .pembelian-row-barang-harga > .pembelian-col-satuan label {
            white-space: nowrap;
        }

        #modal-xl-input-barang .pembelian-row-barang-harga > .pembelian-col-satuan .form-control {
            padding-right: 0.25rem;
            padding-left: 0.25rem;
        }

        #modal-xl-input-barang .pembelian-row-barang-harga > .pembelian-col-hpp,
        #modal-xl-input-barang .pembelian-row-barang-harga > .pembelian-row-jumlah-wrap {
            flex: 0 0 12%;
            max-width: 12%;
        }

        #modal-xl-input-barang .pembelian-row-input-baru .btn {
            padding: 0.2rem 0.25rem;
            font-size: 0.7rem;
        }
    }

    @media (min-width: <?php echo desktop_view_min_width(); ?>) {
        #modal-xl-input-barang .pembelian-row-gudang-wrap {
            width: 220px;
            max-width: calc(100vw - 2rem);
            margin-left: calc(100% - 220px);
        }
    }

    #modal-xl-input-barang .select2-container {
        width: 100% !important;
    }

    #modal-xl-input-barang .select2-pembelian-barang-wrap.select2-container--open {
        z-index: 1061 !important;
    }

    #modal-xl-input-barang .select2-pembelian-barang-dropdown {
        z-index: 1062 !important;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.12);
        background: #fff;
    }

    #modal-xl-input-barang.is-barang-dropdown-open .pembelian-row-gudang-wrap .select2-container,
    #modal-xl-input-barang.is-barang-dropdown-open .select2-pembelian-gudang-wrap {
        z-index: 1 !important;
    }

    /* Combobox Unit: tinggi ~1.3x agar teks nama unit tidak terpotong */
    #modal-xl-input-barang .select2-pembelian-unit-wrap .select2-selection--single {
        min-height: 52px;
        height: auto !important;
        display: flex;
        align-items: center;
    }

    #modal-xl-input-barang .select2-pembelian-unit-wrap .select2-selection__rendered {
        line-height: 1.35;
        padding: 10px 34px 10px 12px;
        white-space: normal;
        word-break: break-word;
        overflow: visible;
    }

    #modal-xl-input-barang .select2-pembelian-unit-wrap .select2-selection__arrow {
        height: 100%;
        top: 0;
        display: flex;
        align-items: center;
    }

    #modal-xl-input-barang .select2-pembelian-unit-dropdown .select2-results__option {
        padding: 10px 12px;
        line-height: 1.35;
        white-space: normal;
        word-break: break-word;
    }

    /* Combobox Pilih Barang — tampilan standar Select2, nyaman dibaca */
    #modal-xl-input-barang .select2-pembelian-barang-wrap .select2-selection--single {
        min-height: calc(2.25rem + 2px);
        height: auto !important;
        display: flex;
        align-items: center;
        font-size: 1rem;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
    }

    #modal-xl-input-barang .select2-pembelian-barang-wrap .select2-selection__rendered {
        line-height: 1.5;
        padding: 0.375rem 2rem 0.375rem 0.75rem;
        font-size: 0.9rem;
        white-space: nowrap;
        word-break: normal;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #modal-xl-input-barang .select2-pembelian-barang-wrap .select2-selection__arrow {
        height: 100%;
        top: 0;
        display: flex;
        align-items: center;
    }

    #modal-xl-input-barang .select2-pembelian-barang-dropdown .select2-search--dropdown,
    #modal-xl-input-barang .select2-pembelian-barang-dropdown .select2-search--dropdown.select2-search--hide {
        display: block !important;
        padding: 10px;
        border-bottom: 1px solid #dee2e6;
        background: #f8f9fa;
    }

    #modal-xl-input-barang .select2-pembelian-barang-dropdown .select2-search__field {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        padding: 10px 14px !important;
        height: 42px !important;
        min-height: 42px !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important;
        font-size: 1rem !important;
        line-height: 1.5 !important;
        margin: 0 !important;
    }

    #modal-xl-input-barang .select2-pembelian-barang-dropdown .select2-results > .select2-results__options {
        max-height: 300px;
        overflow-y: auto;
    }

    #modal-xl-input-barang .select2-pembelian-barang-dropdown .select2-results__option {
        padding: 8px 12px;
        line-height: 1.5;
        font-size: 1rem;
        white-space: normal;
        word-break: break-word;
    }

    #modal-xl-input-barang .select2-pembelian-barang-wrap {
        width: 100% !important;
        display: block;
    }

    .select2-search--dropdown {
        display: block !important;
    }

    .pembelian-scan-card {
        padding: 1rem;
        border: 1px solid #dbe5f0;
        border-radius: 0.85rem;
        background: linear-gradient(145deg, #f8fbff, #eef5ff);
        box-shadow: 0 8px 20px rgba(28, 57, 91, 0.08);
    }

    .pembelian-scan-card .input-group {
        flex-wrap: nowrap;
    }

    .pembelian-scan-card .form-control {
        min-width: 0;
        height: 42px;
    }

    .pembelian-scan-card .input-group-append {
        display: flex;
    }

    .pembelian-scan-card .btn {
        white-space: nowrap;
    }

    .pembelian-scan-results {
        margin-top: 0.6rem;
    }

    .pembelian-scan-result {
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

    .pembelian-scan-result-name {
        font-weight: 700;
        color: #23364d;
    }

    .pembelian-scan-result-meta {
        color: #64748b;
        font-size: 0.85rem;
    }

    .pembelian-scan-not-found {
        margin-top: 0.6rem;
        padding: 0.85rem;
        border: 1px solid #f2d293;
        border-radius: 0.65rem;
        background: #fff8e6;
        color: #664d03;
    }

    .pembelian-camera-panel {
        margin-top: 0.75rem;
        padding: 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.7rem;
        background: #111827;
        color: #fff;
    }

    .pembelian-camera-modal .modal-dialog {
        width: calc(100% - 1rem);
        max-width: 98vw;
        max-width: min(98vw, 1600px);
        height: calc(100vh - 1rem);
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

    #pembelian-camera-panel.is-open {
        display: flex !important;
        flex: 1 1 auto;
        flex-direction: column;
        min-height: 0;
        margin-top: 0.5rem;
    }

    #pembelian-camera-modal .pembelian-camera-viewport {
        flex: 1 1 auto;
        width: 100%;
        height: auto;
        max-height: none;
        min-height: 0;
    }

    .pembelian-camera-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .pembelian-camera-instruction {
        font-size: 0.75rem;
        font-weight: 600;
    }

    .pembelian-camera-toolbar > div {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.35rem;
    }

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

    #pembelian-camera-panel:fullscreen {
        position: fixed;
        inset: 0;
        z-index: 20000;
        display: flex !important;
        flex-direction: column;
        justify-content: stretch;
        margin: 0;
        padding: 0;
        overflow: hidden;
        border: 0;
        border-radius: 0;
        background: #000;
    }

    #pembelian-camera-panel:fullscreen .pembelian-camera-viewport,
    #pembelian-modal-camera-panel:fullscreen .pembelian-camera-viewport {
        position: absolute;
        inset: 0;
        flex: 1;
        width: 100%;
        height: 100%;
        max-height: none;
        min-height: 0;
        border-radius: 0;
    }

    #pembelian-camera-panel:fullscreen .pembelian-camera-toolbar {
        position: absolute;
        z-index: 3;
        top: env(safe-area-inset-top, 0.5rem);
        right: 0;
        left: 0;
        margin: 0;
        padding: 0.75rem;
        background: linear-gradient(rgba(0, 0, 0, 0.72), transparent);
    }

    #modal-xl-input-barang .pembelian-unit-scan-row {
        margin-bottom: 1rem;
    }

    #modal-xl-input-barang .pembelian-scan-kode-row .input-group {
        flex-wrap: nowrap;
    }

    #modal-xl-input-barang .pembelian-scan-kode-row .form-control {
        min-width: 0;
    }

    #modal-xl-input-barang .pembelian-scan-kode-row .input-group-append {
        display: flex;
        flex-wrap: nowrap;
    }

    #modal-xl-input-barang .pembelian-scan-kode-row .btn {
        white-space: nowrap;
    }

    #modal-xl-input-barang .pembelian-camera-panel {
        margin: 0 0 1rem;
        padding: 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        background: #111827;
        color: #fff;
    }

    #modal-xl-input-barang .pembelian-camera-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    #modal-xl-input-barang .pembelian-camera-viewport {
        height: 420px;
        max-height: 60vh;
        min-height: 220px;
        border-radius: 0.35rem;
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
        .pembelian-camera-viewport {
            height: 280px;
            max-height: 50vh;
            min-height: 200px;
        }
    }

    @media (max-width: 767.98px) {
        .pembelian-camera-modal .modal-dialog {
            width: 100%;
            height: 100vh;
            height: 100dvh;
            max-width: none;
            margin: 0;
        }

        .pembelian-camera-modal .modal-content {
            border-radius: 0;
        }

        .pembelian-camera-modal .modal-header {
            padding-top: max(0.75rem, env(safe-area-inset-top));
        }

        .pembelian-camera-modal .modal-body {
            padding-bottom: max(0.5rem, env(safe-area-inset-bottom));
        }

        #pembelian-camera-modal .pembelian-camera-viewport {
            height: auto;
            max-height: none;
            min-height: 0;
        }
    }



    #modal-xl-input-barang .pembelian-barcode-preview {
        flex: 1 1 0;
        width: 0;
        min-width: 0;
        margin-top: 0;
        padding: 0.5rem;
        border: 1px solid #d6dce3;
        border-radius: 0.5rem;
        background: #f7f9fc;
    }

    #modal-xl-input-barang .pembelian-kode-opsional {
        margin-top: 0.5rem;
    }

    #modal-xl-input-barang .pembelian-kode-opsional-row {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    #modal-xl-input-barang .pembelian-kode-opsional-input {
        flex: 0 1 10.25em;
        width: 10.25em;
        min-width: 0;
        max-width: 10.25em;
        height: calc(2.25rem + 2px) !important;
        min-height: calc(2.25rem + 2px);
        max-height: calc(2.25rem + 2px);
    }

    #modal-xl-input-barang .pembelian-barcode-images {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
        align-items: stretch;
        gap: 0.5rem;
    }

    #modal-xl-input-barang .pembelian-barcode-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 0;
        padding: 0.5rem;
        border: 1px solid #e1e6ed;
        border-radius: 0.4rem;
        background: #fff;
    }

    #modal-xl-input-barang #pembelian-barcode-svg {
        display: block;
        width: 100%;
        height: auto;
        max-height: 80px;
        object-fit: contain;
        background: #fff;
    }

    #modal-xl-input-barang .pembelian-qr-wrap {
        width: min(100%, 160px);
        aspect-ratio: 1 / 1;
        background: #fff;
    }

    #modal-xl-input-barang #pembelian-qrcode-svg {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    #modal-xl-input-barang .pembelian-barcode-item .btn {
        max-width: 100%;
        margin-top: 0.25rem !important;
        padding: 0.2rem 0.35rem;
        font-size: 0.65rem;
        line-height: 1.2;
        white-space: nowrap;
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        body.purchase-create-page {
            overflow-x: hidden;
            font-size: 0.94rem;
        }

        body.purchase-create-page .content-header {
            display: none;
        }

        body.purchase-create-page .content {
            padding: 0.75rem 0.5rem;
        }

        body.purchase-create-page .content > .box {
            margin-bottom: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
        }

        body.purchase-create-page .content > .box > .col-md-12 {
            padding: 0;
        }

        body.purchase-create-page .card.card-warning {
            margin: 0;
            overflow: hidden;
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(34, 66, 112, 0.12);
        }

        body.purchase-create-page .card.card-warning > .card-header {
            padding: 1rem;
            background: linear-gradient(135deg, #f8fbff 0%, #e8f1ff 100%);
        }

        body.purchase-create-page .card.card-warning > .card-header > .row:first-child {
            display: none;
        }

        body.purchase-create-page .card.card-warning > .card-header > .row:last-child > .col-4 {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            text-align: center;
        }

        body.purchase-create-page .card.card-warning > .card-header > .row:last-child > .col-6 {
            display: none;
        }

        body.purchase-create-page .card.card-warning > .card-header strong {
            color: #233a5b;
            font-size: 1.1rem;
        }

        body.purchase-create-page .card.card-warning > .card-body {
            padding: 0.85rem;
            background: #f7f9fc;
        }

        body.purchase-create-page #form-pembelian-create > .form-group {
            margin-bottom: 0.85rem;
            padding: 0.85rem;
            border: 1px solid #e2eaf5;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(34, 66, 112, 0.05);
        }

        body.purchase-create-page #form-pembelian-create label {
            margin-bottom: 0.35rem;
            color: #34445a;
            font-size: 0.86rem;
            font-weight: 600;
            line-height: 1.35;
        }

        body.purchase-create-page #form-pembelian-create > .form-group > .col-3,
        body.purchase-create-page #form-pembelian-create > .form-group > .row > [class*="col-"] {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            margin-bottom: 0.65rem;
        }

        body.purchase-create-page #form-pembelian-create > .form-group > .row > [class*="col-"]:last-child {
            margin-bottom: 0;
        }

        body.purchase-create-page #form-pembelian-create .form-control,
        body.purchase-create-page #form-pembelian-create .select2-container {
            max-width: 100%;
        }

        body.purchase-create-page #form-pembelian-create .form-control {
            min-height: 44px;
            border-radius: 9px;
            font-size: 0.95rem;
        }

        body.purchase-create-page #form-pembelian-create .input-group-text {
            min-height: 44px;
        }

        body.purchase-create-page #form-pembelian-create .select2-selection--single {
            min-height: 44px;
            height: auto;
            display: flex;
            align-items: center;
            border-radius: 9px;
        }

        body.purchase-create-page #form-pembelian-create .select2-selection__rendered {
            line-height: 1.35;
            white-space: normal;
            word-break: break-word;
        }

        body.purchase-create-page #form-pembelian-create .select2-selection__arrow {
            height: 100%;
        }

        body.purchase-create-page #form-pembelian-create .select2-container {
            width: 100% !important;
        }

        body.purchase-create-page #info-bulan-persediaan-barang {
            line-height: 1.5;
        }

        body.purchase-create-page #form-pembelian-create > .card-success {
            margin-bottom: 0;
            overflow: hidden;
            border: 1px solid #dce9e3;
            border-radius: 16px;
            box-shadow: 0 5px 16px rgba(28, 91, 63, 0.08);
        }

        body.purchase-create-page #form-pembelian-create > .card-success > .card-header {
            padding: 0.85rem;
            background: linear-gradient(135deg, #edf9f2 0%, #e0f2e8 100%);
        }

        body.purchase-create-page #form-pembelian-create > .card-success > .card-header strong {
            display: block;
            margin-bottom: 0.65rem;
            color: #24543b;
            font-size: 1rem;
        }

        body.purchase-create-page #form-pembelian-create > .card-success > .card-header > .row > .col-4:first-child,
        body.purchase-create-page #form-pembelian-create > .card-success > .card-header > .row > .col-2:last-child {
            display: none;
        }

        body.purchase-create-page #form-pembelian-create > .card-success > .card-header > .row > .col-4:nth-child(2),
        body.purchase-create-page #form-pembelian-create > .card-success > .card-header > .row > .col-2 {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            text-align: left;
        }

        body.purchase-create-page #form-pembelian-create > .card-success > .card-header .btn,
        body.purchase-create-page #form-pembelian-create > .card-success > .card-body .btn {
            min-height: 46px;
            border-radius: 10px;
            white-space: normal;
            font-size: 0.9rem;
        }

        body.purchase-create-page #form-pembelian-create > .card-success > .card-header .btn {
            width: 100%;
        }

        body.purchase-create-page #form-pembelian-create > .card-success > .card-body {
            padding: 0.85rem;
        }

        body.purchase-create-page #form-pembelian-create > .card-success > .card-body .row > [class*="col-"] {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
        }

        body.purchase-create-page .pembelian-scan-card {
            margin-top: 0.75rem;
            padding: 0.85rem;
            border-radius: 13px;
        }

        body.purchase-create-page .pembelian-scan-card > label,
        body.purchase-create-page .pembelian-scan-card > .d-flex strong {
            font-size: 0.92rem;
        }

        body.purchase-create-page .pembelian-scan-card .form-control {
            min-height: 44px;
            font-size: 0.92rem;
        }

        body.purchase-create-page .pembelian-scan-card .input-group-append {
            gap: 0.35rem;
        }

        body.purchase-create-page .pembelian-scan-card .input-group-append .btn {
            min-height: 44px;
            padding: 0.45rem 0.55rem;
            font-size: 0.84rem;
        }

        body.purchase-create-page .pembelian-camera-panel {
            padding: 0.55rem;
            border-radius: 12px;
        }

        body.purchase-create-page .pembelian-camera-toolbar {
            align-items: flex-start;
            font-size: 0.84rem;
        }

        body.purchase-create-page .pembelian-camera-viewport {
            height: 250px;
            max-height: 45vh;
            min-height: 190px;
        }

        body.purchase-create-page .pembelian-scan-not-found {
            padding: 0.7rem;
            font-size: 0.88rem;
            line-height: 1.45;
        }

        body.purchase-create-page .pembelian-scan-not-found .btn {
            width: 100%;
            min-height: 42px;
            margin: 0 0 0.45rem !important;
            white-space: normal;
            font-size: 0.86rem;
        }

        body.purchase-create-page #modal-xl-input-barang {
            padding-right: 0.25rem !important;
            padding-left: 0.25rem !important;
        }

        body.purchase-create-page #modal-xl-input-barang .modal-dialog-pembelian-tambah-barang {
            width: calc(100vw - 0.5rem);
            max-width: none;
            margin: 0.5rem auto !important;
        }

        body.purchase-create-page #modal-xl-input-barang .modal-content {
            max-height: calc(100vh - 1rem);
            max-height: calc(100dvh - 1rem);
            border-radius: 14px;
        }

        body.purchase-create-page #modal-xl-input-barang .modal-header,
        body.purchase-create-page #modal-xl-input-barang .modal-footer {
            padding: 0.75rem;
        }

        body.purchase-create-page #modal-xl-input-barang .modal-body {
            padding: 0.75rem;
        }

        body.purchase-create-page #modal-xl-input-barang .modal-title {
            font-size: 1.05rem;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-camera-viewport {
            height: 230px;
            max-height: 42vh;
            min-height: 180px;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-camera-toolbar {
            font-size: 0.82rem;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-camera-toolbar .btn {
            min-height: 38px;
            padding: 0.35rem 0.5rem;
            font-size: 0.78rem;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-row-barang-harga > [class*="col-"] {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
            margin-bottom: 0.75rem;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-row-input-baru label {
            display: none !important;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-row-input-baru .btn {
            width: 100%;
            min-height: 44px;
            font-size: 0.9rem;
        }

        body.purchase-create-page #modal-xl-input-barang .modal-footer .btn {
            min-height: 44px;
        }

        body.purchase-create-page #modal-xl-input-barang .modal-footer {
            display: flex;
            gap: 0.5rem;
        }

        body.purchase-create-page #modal-xl-input-barang .modal-footer .btn {
            flex: 1 1 0;
            margin: 0;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-kode-opsional-row {
            flex-direction: column;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-kode-opsional-input {
            width: 100%;
            max-width: 100%;
            flex: 1 1 auto;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-barcode-preview {
            width: 100%;
            flex: 1 1 auto;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-barcode-images {
            grid-template-columns: 1fr 1fr;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-barcode-item .btn {
            min-height: 40px;
            padding: 0.35rem;
            font-size: 0.72rem;
            white-space: normal;
        }

        body.purchase-create-page .dataTables_wrapper,
        body.purchase-create-page .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        body.purchase-create-page .dataTables_wrapper table,
        body.purchase-create-page #tabel_barang_duplikat_persediaan {
            min-width: 620px;
        }

        body.purchase-create-page #modal-input-barang-baru {
            padding-right: 0.25rem !important;
            padding-left: 0.25rem !important;
        }

        body.purchase-create-page #modal-input-barang-baru .modal-dialog {
            width: calc(100vw - 0.5rem);
            max-width: none;
            margin: 0.5rem auto;
        }

        body.purchase-create-page #modal-input-barang-baru .modal-content {
            max-height: calc(100vh - 1rem);
            max-height: calc(100dvh - 1rem);
            overflow: hidden;
            border-radius: 14px;
        }

        body.purchase-create-page #modal-input-barang-baru .modal-body {
            overflow-y: auto;
            padding: 0.75rem;
        }

        body.purchase-create-page #modalBarangDuplikatPersediaan {
            padding: 0 !important;
        }

        body.purchase-create-page #modalBarangDuplikatPersediaan .modal-dialog-pembelian-referensi {
            width: calc(100vw - 1rem);
            max-width: none;
            margin: 0.5rem auto;
        }

        body.purchase-create-page #modalBarangDuplikatPersediaan .modal-content {
            max-height: calc(100vh - 1rem);
            max-height: calc(100dvh - 1rem);
        }

        body.purchase-create-page #modalBarangDuplikatPersediaan .modal-body {
            max-height: calc(100dvh - 8rem);
            padding: 0.65rem;
            overflow: auto;
        }

        body.purchase-create-page #modalBarangDuplikatPersediaan .alert {
            font-size: 0.82rem;
            line-height: 1.4;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-scan-kode-row {
            margin-top: 0.75rem;
        }

        body.purchase-create-page .pembelian-scan-card .input-group {
            flex-wrap: wrap;
        }

        body.purchase-create-page .pembelian-scan-card .input-group > .form-control {
            flex: 1 1 100%;
            width: 100%;
            border-radius: 0.35rem;
        }

        body.purchase-create-page .pembelian-scan-card .input-group-append {
            width: 100%;
            margin-top: 0.5rem;
        }

        body.purchase-create-page .pembelian-scan-card .input-group-append .btn {
            flex: 1 1 auto;
        }

        body.purchase-create-page .pembelian-scan-result {
            align-items: flex-start;
            flex-direction: column;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-row-gudang-wrap {
            width: 100%;
            margin-left: 0;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-scan-kode-row .input-group {
            flex-wrap: wrap;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-scan-kode-row .input-group > .form-control {
            flex: 1 1 100%;
            width: 100%;
            border-radius: 0.25rem;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-scan-kode-row .input-group-append {
            width: 100%;
            margin-top: 0.5rem;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-scan-kode-row .input-group-append .btn {
            flex: 1 1 auto;
            min-height: 44px;
            padding: 0.4rem 0.5rem;
            font-size: 0.84rem;
            white-space: normal;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-camera-viewport {
            min-height: 220px;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-kode-opsional-row {
            gap: 0.5rem;
        }

        body.purchase-create-page #modal-xl-input-barang .pembelian-qr-wrap {
            width: min(100%, 120px);
        }

        body.purchase-create-page .pembelian-scan-result-meta {
            font-size: 0.8rem;
            line-height: 1.4;
        }
    }
</style>





<script src="<?php echo base_url();?>assets/offline-vendor/jquery/3.5.1/jquery.js"></script>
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
        var shouldReopenBarangBeliModal = false;
        var manualBackdropId = 'modal-input-barang-baru-backdrop';
        var skipBackdropCloseAll = false;

        /* Jangan pindahkan modal-xl-input-barang ke body — field harus tetap di dalam form-pembelian-create */
        jQuery('#modal-input-barang-baru, #modalBarangDuplikatPersediaan').appendTo('body');

        function tutupSemuaModalPembelian() {
            skipBackdropCloseAll = true;
            shouldReopenBarangBeliModal = false;
            jQuery('#modalBarangDuplikatPersediaan').modal('hide');
            jQuery('#modal-input-barang-baru').modal('hide');
            jQuery('#modal-xl-input-barang').modal('hide');
            jQuery('.modal-backdrop').remove();
            jQuery('body').removeClass('modal-open modal-pembelian-duplikat-open').css({
                paddingRight: '',
                overflow: ''
            });
            window.setTimeout(function() {
                skipBackdropCloseAll = false;
            }, 350);
        }
        window.tutupSemuaModalPembelian = tutupSemuaModalPembelian;

        jQuery(document).on('click.pembelianTutupSemuaModal', '.modal-backdrop', function() {
            if (skipBackdropCloseAll || jQuery('.select2-container--open').length) {
                return;
            }
            tutupSemuaModalPembelian();
        });

        jQuery('#modalBarangDuplikatPersediaan').on('click.pembelianTutupSemuaModal', function(e) {
            if (e.target === this) {
                tutupSemuaModalPembelian();
            }
        });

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

        function aktifkanSemuaInputModalBarangBaru() {
            var $wrap = jQuery('#modal-input-barang-baru');
            $wrap.find('input, textarea, select, button').each(function() {
                var $el = jQuery(this);
                if ($el.attr('type') === 'hidden') {
                    return;
                }
                $el.prop('disabled', false).prop('readonly', false).removeAttr('aria-disabled');
            });
            $wrap.find('.select2-container').css('pointer-events', 'auto');
            jQuery('#modal-input-barang-baru-body').find('input, textarea, select').prop('disabled', false).prop('readonly', false);
        }
        window.aktifkanSemuaInputModalBarangBaru = aktifkanSemuaInputModalBarangBaru;

        function tampilkanModalInputBarangBaru() {
            jQuery(document).off('focusin.modal');
            var $m = jQuery('#modal-input-barang-baru');
            $m.appendTo('body');
            jQuery('#modalBarangTambahKategori, #modalBarangDaftarKategori').appendTo('body');

            if (jQuery.fn.modal) {
                $m.modal({
                    backdrop: true,
                    keyboard: true,
                    show: true
                });
            } else {
                showModalManual('#modal-input-barang-baru');
            }

            window.setTimeout(function() {
                aktifkanSemuaInputModalBarangBaru();
                initSelect2KategoriModal();
                var elNama = document.getElementById('modal_nama_barang');
                if (elNama) {
                    elNama.focus();
                }
            }, 80);
        }

        function showBootstrapOrManual(selector) {
            if (selector === '#modal-input-barang-baru') {
                tampilkanModalInputBarangBaru();
                return;
            }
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
                .html(message);
        }
        window.showInputBarangInfo = showInputBarangInfo;

        function getTanggalPoUntukFilter() {
            return $('input[name="tgl_po"]').val() || '';
        }
        window.getTanggalPoUntukFilter = getTanggalPoUntukFilter;

        function simpanTglPoCreateSession() {
            var tgl = getTanggalPoUntukFilter();
            if (!jQuery.trim(tgl)) {
                return;
            }
            jQuery.ajax({
                url: "<?php echo site_url('tbl_pembelian/save_tgl_po_create_ajax'); ?>",
                type: "POST",
                dataType: "json",
                data: {
                    tanggal_po: tgl
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(res) {
                if (res && res.success && res.bulan_label) {
                    updateInfoBulanPersediaan(res.bulan_label);
                }
            });
        }
        window.simpanTglPoCreateSession = simpanTglPoCreateSession;

        function simpanTambahBarangBeliDariModal() {
            var $form = jQuery('#form-pembelian-create');
            var $modal = jQuery('#modal-xl-input-barang');
            var pesan = [];

            if (!jQuery.trim(jQuery('input[name="tgl_po"]').val())) {
                pesan.push('Tgl PO (datepicker)');
            }
            if (!jQuery.trim(jQuery('#spop').val())) {
                pesan.push('Nomor SPOP');
            }
            if (!jQuery('#uuid_supplier').val()) {
                pesan.push('Supplier');
            }
            if (!$modal.find('select[name="uuid_konsumen"]').val()) {
                pesan.push('Unit');
            }
            if (!$modal.find('select[name="uuid_barang"]').val()) {
                pesan.push('Barang');
            }
            if (!jQuery.trim($modal.find('input[name="satuan"]').val())) {
                pesan.push('Satuan');
            }
            if (!jQuery.trim($modal.find('input[name="harga_satuan"]').val())) {
                pesan.push('Harga Satuan');
            }
            if (!jQuery.trim($modal.find('input[name="jumlah"]').val())) {
                pesan.push('Jumlah');
            }
            if (!$modal.find('select[name="uuid_gudang"]').val()) {
                pesan.push('Gudang');
            }

            if (pesan.length) {
                var teks = 'Lengkapi data berikut: <ul style="text-align:left;margin:8px 0 0;padding-left:18px;">'
                    + pesan.map(function(p) {
                        return '<li>' + p + '</li>';
                    }).join('') + '</ul>';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data belum lengkap',
                        html: teks
                    });
                } else {
                    alert('Lengkapi: ' + pesan.join(', '));
                }
                return false;
            }

            skipBackdropCloseAll = true;
            $modal.modal('hide');
            window.setTimeout(function() {
                skipBackdropCloseAll = false;
                if ($form.length) {
                    $form[0].submit();
                }
            }, 200);

            return false;
        }
        window.simpanTambahBarangBeliDariModal = simpanTambahBarangBeliDariModal;

        jQuery(document).on('click', '#btn-simpan-tambah-barang-beli', function(e) {
            e.preventDefault();
            e.stopPropagation();
            simpanTambahBarangBeliDariModal();
            return false;
        });

        function updateInfoBulanPersediaan(bulanLabel) {
            if (!bulanLabel) {
                return;
            }
            $('#info-bulan-persediaan-barang').html(
                'Daftar barang (persediaan) bulan: <strong>' + bulanLabel + '</strong> — mengikuti <em>Tgl PO</em>'
            );
        }

        function getJqPembelianModal() {
            return window.jQuery || window.$;
        }

        function destroySelect2Element($select) {
            if (!$select || !$select.length) {
                return;
            }
            try {
                if ($select.data('select2')) {
                    $select.select2('destroy');
                }
            } catch (e) {}
            $select.next('.select2-container').remove();
            $select.removeClass('select2-hidden-accessible').removeAttr('data-select2-id').removeAttr('aria-hidden').removeAttr('tabindex');
        }

        function sesuaikanDropdownBarangBeliModal($select) {
            var $ = getJqPembelianModal();
            if (!$ || !$select || !$select.length) {
                return;
            }
            var $container = $select.next('.select2-pembelian-barang-wrap');
            if (!$container.length) {
                $container = $select.next('.select2-container');
            }
            var lebar = $container.outerWidth();
            if (!lebar) {
                return;
            }

            var $dropdown = $('.select2-pembelian-barang-dropdown');
            if (!$dropdown.length) {
                return;
            }

            $dropdown.css({
                width: lebar + 'px',
                minWidth: lebar + 'px'
            });

            $dropdown.find('.select2-search__field').css({
                width: '100%',
                maxWidth: '100%',
                boxSizing: 'border-box',
                height: '42px',
                minHeight: '42px',
                fontSize: '1rem',
                padding: '10px 14px'
            });
        }

        function initSelect2BarangBeliModal(attempt) {
            attempt = attempt || 0;
            var $ = getJqPembelianModal();
            if (!$ || !$.fn || !$.fn.select2) {
                if (attempt < 30) {
                    window.setTimeout(function() {
                        initSelect2BarangBeliModal(attempt + 1);
                    }, 100);
                }
                return;
            }

            var $modal = $('#modal-xl-input-barang');
            var $select = $('#uuid_barang_beli');
            if (!$modal.length || !$select.length) {
                return;
            }

            destroySelect2Element($select);

            $select.select2({
                dropdownParent: $modal,
                width: '100%',
                minimumResultsForSearch: 0,
                placeholder: 'Pilih Barang',
                allowClear: false,
                containerCssClass: 'select2-pembelian-barang-wrap',
                dropdownCssClass: 'select2-pembelian-barang-dropdown',
                language: {
                    noResults: function() {
                        return 'Nama barang tidak ditemukan';
                    },
                    searching: function() {
                        return 'Mencari...';
                    }
                }
            });

            $select.off('select2:open.barangSearchFix select2:close.barangSearchFix select2:select.pembelianBarang change.pembelianBarang');
            $select.on('select2:open.barangSearchFix', function() {
                $modal.addClass('is-barang-dropdown-open');
                $select.closest('.pembelian-barang-combobox-wrap').addClass('is-select2-barang-open');
                window.setTimeout(function() {
                    sesuaikanDropdownBarangBeliModal($select);
                    var $searchWrap = $modal.find('.select2-pembelian-barang-dropdown .select2-search--dropdown');
                    $searchWrap.removeClass('select2-search--hide').show();
                    var $field = $modal.find('.select2-pembelian-barang-dropdown .select2-search__field');
                    if ($field.length) {
                        $field.attr('placeholder', 'Ketik nama barang untuk mencari...').trigger('focus');
                    }
                }, 0);
            });
            $select.on('select2:close.barangSearchFix', function() {
                $modal.removeClass('is-barang-dropdown-open');
                $select.closest('.pembelian-barang-combobox-wrap').removeClass('is-select2-barang-open');
            });
            $select.on('change.pembelianBarang select2:select.pembelianBarang', function() {
                var selectedUuid = String(jQuery(this).val() || '');
                if (selectedUuid !== pembelianCurrentSelectedUuid) {
                    pembelianManualCodeEditedUuid = '';
                }
                pembelianCurrentSelectedUuid = selectedUuid;
                if (selectedUuid) {
                    pembelianKodeManualOverride = false;
                }
                loadDetailBarangPembelian(selectedUuid);
                var selectedText = jQuery.trim($select.find('option:selected').text() || '');
                $select.next('.select2-container').find('.select2-selection__rendered').attr('title', selectedText);
            });
        }

        function initSelect2UnitGudangBeliModal() {
            var $ = getJqPembelianModal();
            if (!$ || !$.fn || !$.fn.select2) {
                return;
            }

            var $modal = $('#modal-xl-input-barang');
            if (!$modal.length) {
                return;
            }

            var $dropdownParentUnit = $modal;
            $('#uuid_konsumen_beli, #uuid_gudang_beli').each(function() {
                var $select = $(this);
                var isGudang = $select.attr('id') === 'uuid_gudang_beli';
                destroySelect2Element($select);
                $select.select2({
                    dropdownParent: $dropdownParentUnit,
                    width: '100%',
                    minimumResultsForSearch: 0,
                    placeholder: $select.find('option:first').text() || 'Pilih',
                    allowClear: false,
                    containerCssClass: isGudang ? 'select2-pembelian-gudang-wrap' : 'select2-pembelian-unit-wrap',
                    dropdownCssClass: isGudang ? 'select2-pembelian-gudang-dropdown' : 'select2-pembelian-unit-dropdown'
                });
            });
        }

        function initSelect2ModalTambahBarangBeli() {
            initSelect2UnitGudangBeliModal();
            initSelect2BarangBeliModal(0);
        }
        window.initSelect2ModalTambahBarangBeli = initSelect2ModalTambahBarangBeli;

        function resetSelect2ModalBeliAwal() {
            var $ = getJqPembelianModal();
            if (!$) {
                return;
            }
            destroySelect2Element($('#uuid_barang_beli'));
            destroySelect2Element($('#uuid_konsumen_beli'));
            destroySelect2Element($('#uuid_gudang_beli'));
        }

        function formatLabelBarangComboboxModal(row) {
            if (row && row.label_barang) {
                return row.label_barang;
            }
            var nama = (row.nama_barang || '').toUpperCase();
            var satuan = jQuery.trim(row.satuan || '');
            var harga = formatHargaSatuanPembelian(row.harga_satuan || '', true);
            return nama + ' ( satuan : ' + satuan + ', harga satuan : ' + harga + ' )';
        }

        function refreshBarangOptions(selectedUuid) {
            var jq = getJqPembelianModal();
            if (!jq) {
                return jq;
            }
            return jq.ajax({
                url: "<?php echo site_url('persediaan/list_barang_combobox_modal_ajax'); ?>",
                type: "GET",
                dataType: "json",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(res) {
                if (!res || !res.success) {
                    return;
                }

                var $modal = jQuery('#modal-xl-input-barang');
                var select = $modal.find('select[name="uuid_barang"]');
                var currentValue = selectedUuid || select.val() || '';
                var selectedOption = select.find('option:selected').clone();
                select.empty().append(jQuery('<option>', {
                    value: '',
                    text: 'Pilih Barang'
                }));

                jQuery.each(res.data || [], function(_, row) {
                    var optUuid = (row.uuid_persediaan && String(row.uuid_persediaan).trim() !== '')
                        ? row.uuid_persediaan : row.uuid_barang;
                    var label = formatLabelBarangComboboxModal(row);
                    select.append(jQuery('<option>', {
                        value: optUuid,
                        text: label
                    }).attr({
                        'data-uuid-persediaan': row.uuid_persediaan || '',
                        'data-satuan': row.satuan || '',
                        'data-harga-satuan': row.harga_satuan || '',
                        'data-kode-barang': row.kode_barang || '',
                        'data-nama-barang': row.nama_barang || ''
                    }));
                });

                if (currentValue) {
                    if (!select.find('option').filter(function() {
                        return String(jQuery(this).val()) === String(currentValue);
                    }).length && String(selectedOption.val()) === String(currentValue)) {
                        select.append(selectedOption);
                    }
                    select.val(currentValue);
                }
                initSelect2ModalTambahBarangBeli();
                if (currentValue) {
                    loadDetailBarangPembelian(currentValue);
                }
            });
        }
        window.refreshBarangOptions = refreshBarangOptions;

        /**
         * Format harga satuan gaya Indonesia: titik = ribuan, koma = desimal.
         * Contoh tampilan: 6.826,75 (= 6826.75)
         * @param {*} value
         * @param {boolean} fromDatabase - true jika nilai dari DB/API (desimal titik Inggris)
         */
        function formatHargaSatuanPembelian(value, fromDatabase) {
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
                // Semua titik = ribuan (jangan anggap desimal Inggris)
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
        window.formatHargaSatuanPembelian = formatHargaSatuanPembelian;

        var pembelianKodeManualOverride = false;
        var pembelianCanScanBarcode = <?php echo !empty($can_scan_barcode) ? 'true' : 'false'; ?>;
        var pembelianBarcodePreviewTimer = null;
        var pembelianBarcodePreviewRequest = 0;
        var pembelianCurrentSelectedUuid = '';
        var pembelianManualCodeEditedUuid = '';
        var pembelianBarcodeSvgBase64 = '';
        var pembelianQrCodeSvgBase64 = '';
        var pembelianZXingLibraryPromise = null;
        var pembelianZXingReader = null;
        var pembelianZXingControls = null;
        var pembelianCameraRunning = false;
        var pembelianCameraStartRequest = 0;
        var pembelianActiveCameraContext = 'page';
        var pembelianLastCameraCode = '';
        var pembelianLastCameraCodeAt = 0;
        var pembelianScanCandidates = {page: [], modal: []};
        var pendingGroupedLinkCode = '';
        var pembelianUnassignedNameRows = [];
        var pembelianLinkedInventoryRows = [];
        var pendingScannedNewItemCode = '';
        var pendingScannedNewItemContext = 'page';
        var pendingScannedNewItemCandidate = null;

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
                    exitFullscreen: '#btn-pembelian-camera-exit-fullscreen-modal',
                    flash: '#btn-pembelian-camera-flash-modal',
                    cameraModal: null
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
                exitFullscreen: '#btn-pembelian-camera-exit-fullscreen',
                flash: '#btn-pembelian-camera-flash',
                cameraModal: '#pembelian-camera-modal'
            };
        }

        function setPembelianKodeStatus(message, type, context) {
            var ui = getPembelianScanUi(context || 'page');
            var $status = jQuery(ui.status);
            $status.removeClass('text-muted text-success text-warning text-danger')
                .addClass(type ? 'text-' + type : 'text-muted')
                .text(message || '');
        }

        function setPembelianModeBarangDipilih(isSelected) {
            if (!pembelianCanScanBarcode) {
                return;
            }
            jQuery('#pembelian-kode-opsional-wrap').toggle(!!isSelected);
            jQuery('#pembelian-modal-scan-wrap').toggle(!isSelected);
            if (isSelected) {
                if (pembelianCameraRunning && pembelianActiveCameraContext === 'modal') {
                    stopPembelianBarcodeCamera(true, 'modal');
                }
            } else {
                jQuery('#pembelian-modal-kode-scan').val('');
                jQuery('#pembelian-modal-scan-results').empty();
                setPembelianKodeStatus('Arahkan kamera ke kode barang atau ketik kode.', 'muted', 'modal');
            }
        }

        function updatePembelianBarcodePreview() {
            if (!pembelianCanScanBarcode) {
                return;
            }
            var code = jQuery.trim(jQuery('#pembelian-kode-opsional').val() || '');
            var $preview = jQuery('#pembelian-barcode-preview');
            var $images = jQuery('#pembelian-barcode-images');
            var requestId = ++pembelianBarcodePreviewRequest;

            window.clearTimeout(pembelianBarcodePreviewTimer);
            pembelianBarcodeSvgBase64 = '';
            pembelianQrCodeSvgBase64 = '';
            if (code === '') {
                $preview.hide();
                $images.hide();
                return;
            }

            $preview.show();
            $images.hide();
            var nama = jQuery.trim(jQuery('#pembelian-nama-barang-scan').val() || '');
            pembelianBarcodePreviewTimer = window.setTimeout(function() {
                jQuery.ajax({
                    url: "<?php echo site_url('tbl_pembelian/barcode_barang_preview_ajax'); ?>",
                    type: 'POST',
                    dataType: 'json',
                    data: {kode_barang: code, nama_barang: nama},
                    headers: {'X-Requested-With': 'XMLHttpRequest'}
                }).done(function(res) {
                    if (requestId !== pembelianBarcodePreviewRequest) {
                        return;
                    }
                    if (!res || !res.success) {
                        $preview.hide();
                        $images.hide();
                        setPembelianKodeStatus((res && res.message) ? res.message : 'Barcode/QR code gagal dibuat.', 'danger', 'modal');
                        return;
                    }

                    pembelianBarcodeSvgBase64 = res.barcode_svg;
                    pembelianQrCodeSvgBase64 = res.qrcode_svg;
                    var barcodeSource = 'data:image/svg+xml;base64,' + res.barcode_svg;
                    var qrcodeSource = 'data:image/svg+xml;base64,' + res.qrcode_svg;
                    jQuery('#pembelian-barcode-svg').attr('src', barcodeSource);
                    jQuery('#pembelian-qrcode-svg').attr('src', qrcodeSource);
                    $images.css('display', 'grid');
                }).fail(function() {
                    if (requestId !== pembelianBarcodePreviewRequest) {
                        return;
                    }
                    $preview.hide();
                    $images.hide();
                    setPembelianKodeStatus('Barcode/QR code gagal dimuat. Silakan coba lagi.', 'danger', 'modal');
                });
            }, 250);
        }

        function downloadPembelianSvg(svgBase64, filename) {
            if (!svgBase64) {
                setPembelianKodeStatus('Barcode/QR code belum siap diunduh.', 'warning', 'modal');
                return;
            }
            var binary = window.atob(svgBase64);
            var bytes = new Uint8Array(binary.length);
            for (var i = 0; i < binary.length; i++) {
                bytes[i] = binary.charCodeAt(i);
            }
            var blob = new Blob([bytes], {type: 'image/svg+xml;charset=utf-8'});
            var url = window.URL.createObjectURL(blob);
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
            var code = jQuery.trim(jQuery('#pembelian-kode-opsional').val() || '');
            var safeCode = code.replace(/[^a-z0-9._-]+/gi, '_').replace(/^_+|_+$/g, '');
            return safeCode || 'barang';
        }

        jQuery(document).on('click', '#btn-download-pembelian-barcode', function() {
            downloadPembelianSvg(pembelianBarcodeSvgBase64, 'barcode-' + getPembelianKodeFilename() + '.svg');
        });
        jQuery(document).on('click', '#btn-download-pembelian-qrcode', function() {
            downloadPembelianSvg(pembelianQrCodeSvgBase64, 'qrcode-' + getPembelianKodeFilename() + '.svg');
        });

        jQuery(document).on('blur', '#pembelian-kode-opsional', function() {
            updatePembelianBarcodePreview();
        });
        jQuery(document).on('input', '#pembelian-kode-opsional', function() {
            pembelianManualCodeEditedUuid = String(jQuery('#uuid_barang_beli').val() || '');
            pembelianBarcodeSvgBase64 = '';
            pembelianQrCodeSvgBase64 = '';
            jQuery('#pembelian-barcode-images').hide();
            updatePembelianBarcodePreview();
        });

        function applyScannedBarangCandidate(data, scannedCode, context) {
            context = context || 'page';
            var ui = getPembelianScanUi(context);
            var uuid = String(data && data.uuid_select ? data.uuid_select : '');
            if (!uuid) {
                setPembelianKodeStatus('Barang ditemukan tetapi tidak memiliki identitas persediaan yang dapat dipilih.', 'danger', context);
                return;
            }

            var $select = jQuery('#uuid_barang_beli');
            var $option = $select.find('option').filter(function() {
                return String(jQuery(this).val()) === uuid;
            }).first();
            var label = formatLabelBarangComboboxModal(data);

            if (!$option.length) {
                $option = jQuery('<option>', {value: uuid, text: label});
                $select.append($option);
            } else {
                $option.text(label);
            }
            $option.attr({
                'data-uuid-persediaan': data.uuid_persediaan || '',
                'data-satuan': data.satuan || '',
                'data-harga-satuan': data.harga_satuan || '',
                'data-kode-barang': data.kode_barang || scannedCode,
                'data-nama-barang': data.nama_barang || ''
            });

            pembelianKodeManualOverride = false;
            $select.val(uuid).trigger('change');
            jQuery('#pembelian-kode-scan').val(data.kode_barang || scannedCode);
            jQuery('#pembelian-modal-kode-scan').val(data.kode_barang || scannedCode);
            jQuery('#pembelian-kode-opsional').val(data.kode_barang || scannedCode);
            jQuery('#pembelian-nama-barang-scan').val(data.nama_barang || '');
            updatePembelianBarcodePreview();
            setPembelianKodeStatus('Barang ditemukan: ' + (data.nama_barang || scannedCode) + '. Satuan dan harga satuan sudah diisi.', 'success', context);
            jQuery(ui.results).empty();
            if (context === 'page') {
                jQuery('#jumlah_beli').val('');
                jQuery('#uuid_konsumen_beli, #uuid_gudang_beli').val('').trigger('change');
                showBootstrapOrManual('#modal-xl-input-barang');
            }
        }

        function tampilkanPilihanHasilScan(candidates, scannedCode, context) {
            context = context || 'page';
            var ui = getPembelianScanUi(context);
            pembelianScanCandidates[context] = candidates || [];
            var $results = jQuery(ui.results).empty();
            var $notice = jQuery('<div>', {
                class: 'alert alert-info py-2 mb-2'
            }).text('Kode ' + scannedCode + ' ditemukan pada beberapa barang. Pilih salah satu record yang sesuai.');
            $results.append($notice);

            pembelianScanCandidates[context].forEach(function(candidate, index) {
                var $row = jQuery('<div>', {class: 'pembelian-scan-result'});
                var $details = jQuery('<div>');
                jQuery('<div>', {class: 'pembelian-scan-result-name'})
                    .text(candidate.nama_barang || 'Nama barang tidak tersedia')
                    .appendTo($details);
                jQuery('<div>', {class: 'pembelian-scan-result-meta'})
                    .text('Satuan: ' + (candidate.satuan || '-') + ' · HPP: ' + formatHargaSatuanPembelian(candidate.harga_satuan || '', true))
                    .appendTo($details);
                jQuery('<button>', {
                    type: 'button',
                    class: 'btn btn-sm btn-primary btn-pilih-hasil-scan-pembelian',
                    'data-index': index,
                    'data-scan-context': context
                }).text('Pilih barang').appendTo($row);
                $row.prepend($details);
                $results.append($row);
            });

            setPembelianKodeStatus('Pilih salah satu barang dari daftar hasil scan.', 'warning', context);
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

        jQuery(document).on('click', '.btn-pilih-hasil-scan-pembelian', function() {
            var context = jQuery(this).attr('data-scan-context') || 'page';
            var index = parseInt(jQuery(this).attr('data-index'), 10);
            var candidate = pembelianScanCandidates[context][index];
            if (candidate) {
                var ui = getPembelianScanUi(context);
                applyScannedBarangCandidate(candidate, jQuery(ui.input).val(), context);
            }
        });

        function tampilkanKodeBarangBelumAda(kode, context) {
            context = context || 'page';
            var ui = getPembelianScanUi(context);
            var $results = jQuery(ui.results).empty();
            var $box = jQuery('<div>', {class: 'pembelian-scan-not-found'});
            jQuery('<div>', {class: 'font-weight-bold mb-1'})
                .text('Kode barang belum ada di aplikasi/sistem.')
                .appendTo($box);
            jQuery('<div>', {class: 'mb-2'})
                .text('- Klik tombol merah untuk menambahkan barang baru dengan kode: ' + kode + '.')
                .appendTo($box);
            jQuery('<div>', {class: 'mb-2'})
                .text('- Klik tombol hijau untuk memperbarui barang yang sudah ada di aplikasi dengan kode: ' + kode + '.')
                .appendTo($box);
            jQuery('<button>', {
                type: 'button',
                class: 'btn btn-sm btn-danger mr-2 btn-scan-input-barang-baru',
                'data-scan-context': context
            }).text('Input Barang Baru').appendTo($box);
            jQuery('<button>', {
                type: 'button',
                class: 'btn btn-sm btn-success mr-2 btn-scan-link-existing',
                'data-scan-context': context
            }).text('Hubungkan ke barang yang sudah ada').appendTo($box);
            jQuery('<button>', {
                type: 'button',
                class: 'btn btn-sm btn-outline-secondary btn-scan-cancel',
                'data-scan-context': context
            }).text('Cancel').appendTo($box);
            $results.append($box);
            setPembelianKodeStatus('Kode barang belum ada di aplikasi/sistem. Tombol merah: tambah barang baru dengan kode ' + kode + '. Tombol hijau: perbarui barang yang sudah ada dengan kode ' + kode + '.', 'warning', context);
        }

        jQuery(document).on('click', '.btn-scan-input-barang-baru', function() {
            var context = jQuery(this).attr('data-scan-context') || 'page';
            var ui = getPembelianScanUi(context);
            var code = jQuery.trim(jQuery(ui.input).val() || '');
            if (code) {
                openModalInputBarangBaruDariScan(code, context);
            }
        });

        jQuery(document).on('click', '.btn-scan-cancel', function() {
            var context = jQuery(this).attr('data-scan-context') || 'page';
            var ui = getPembelianScanUi(context);
            jQuery(ui.results).empty();
            jQuery(ui.input).val('');
            setPembelianKodeStatus('Pemindaian dibatalkan.', 'muted', context);
        });

        function resetPembelianLinkTable(selector) {
            if (jQuery.fn.DataTable && jQuery.fn.DataTable.isDataTable(selector)) {
                jQuery(selector).DataTable().clear().destroy();
            }
            jQuery(selector).find('tbody').empty();
        }

        function initPembelianLinkTable(selector, orderColumn) {
            if (!jQuery.fn.DataTable) {
                window.Swal.fire({
                    icon: 'error',
                    title: 'Tabel tidak dapat dimuat',
                    text: 'Library DataTables tidak tersedia. Muat ulang halaman lalu coba lagi.'
                });
                return;
            }
            jQuery(selector).DataTable({
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                autoWidth: false,
                order: [[orderColumn, 'asc']],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: {
                        first: 'Pertama',
                        last: 'Terakhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });
        }

        function addPembelianLinkCell($row, value) {
            jQuery('<td>').text(value === null || typeof value === 'undefined' ? '' : String(value)).appendTo($row);
        }

        function loadUnassignedBarangForScannedCode(code, context) {
            var $purchaseModal = jQuery('#modal-xl-input-barang');
            var loadRows = function() {
                jQuery.ajax({
                    url: "<?php echo site_url('tbl_pembelian/daftar_barang_kode_kosong_ajax'); ?>",
                    type: 'POST',
                    dataType: 'json',
                    headers: {'X-Requested-With': 'XMLHttpRequest'}
                }).done(function(response) {
                    if (!response || !response.success) {
                        window.Swal.fire({
                            icon: 'error',
                            title: 'Daftar barang gagal dimuat',
                            text: response && response.message ? response.message : 'Silakan coba lagi.'
                        });
                        return;
                    }

                    pembelianUnassignedNameRows = response.data || [];
                    if (!pembelianUnassignedNameRows.length) {
                        window.Swal.fire({
                            icon: 'info',
                            title: 'Tidak ada barang tanpa kode',
                            text: 'Tidak ditemukan nama barang tanpa kode pada persediaan atau riwayat pembelian.'
                        });
                        return;
                    }

                    var $modal = jQuery('#pembelian-link-existing-modal').appendTo('body');
                    jQuery('#pembelian-link-existing-code-label').text('Kode hasil scan: ' + code);
                    resetPembelianLinkTable('#pembelian-link-existing-table');
                    var $tbody = $modal.find('#pembelian-link-existing-table tbody');
                    pembelianUnassignedNameRows.forEach(function(item, index) {
                        var $row = jQuery('<tr>');
                        var $action = jQuery('<td>');
                        jQuery('<button>', {
                            type: 'button',
                            class: 'btn btn-sm btn-success btn-gunakan-kode-scan-untuk-nama',
                            'data-index': index
                        }).text('Kode ' + code + ' digunakan untuk barang ini').appendTo($action);
                        $row.append($action);
                        addPembelianLinkCell($row, item.nama_barang);
                        addPembelianLinkCell($row, item.satuan);
                        addPembelianLinkCell($row, formatHargaSatuanPembelian(item.harga_satuan || '', true));
                        addPembelianLinkCell($row, item.kode_barang || '');
                        var sources = [];
                        if (Number(item.jumlah_persediaan) > 0) {
                            sources.push('Persediaan: ' + item.jumlah_persediaan);
                        }
                        if (Number(item.jumlah_pembelian) > 0) {
                            sources.push('Pembelian: ' + item.jumlah_pembelian);
                        }
                        addPembelianLinkCell($row, sources.join(' | '));
                        $row.appendTo($tbody);
                    });

                    $modal.one('shown.bs.modal.pembelianGroupedLink', function() {
                        initPembelianLinkTable('#pembelian-link-existing-table', 1);
                    });
                    $modal.modal('show');
                }).fail(function(xhr) {
                    var message = xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Silakan periksa koneksi lalu coba lagi.';
                    window.Swal.fire({icon: 'error', title: 'Daftar barang gagal dimuat', text: message});
                });
            };

            if (context === 'modal' && $purchaseModal.hasClass('show')) {
                $purchaseModal.one('hidden.bs.modal.pembelianGroupedLink', loadRows).modal('hide');
            } else {
                loadRows();
            }
        }

        function startGroupedLinkForScannedCode(code, context) {
            code = jQuery.trim(code || '');
            if (!code) {
                window.Swal.fire({
                    icon: 'warning',
                    title: 'Kode hasil scan tidak tersedia',
                    text: 'Scan atau masukkan kode barang terlebih dahulu.'
                });
                return;
            }
            pendingGroupedLinkCode = code;
            loadUnassignedBarangForScannedCode(code, context || 'page');
        }

        function loadPersediaanByScannedCode(code) {
            jQuery.ajax({
                url: "<?php echo site_url('tbl_pembelian/daftar_persediaan_by_kode_ajax'); ?>",
                type: 'POST',
                dataType: 'json',
                data: {kode_barang: code},
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            }).done(function(response) {
                if (!response || !response.success) {
                    window.Swal.fire({
                        icon: 'error',
                        title: 'Persediaan gagal dimuat',
                        text: response && response.message ? response.message : 'Silakan coba lagi.'
                    });
                    return;
                }
                pembelianLinkedInventoryRows = response.data || [];
                if (!pembelianLinkedInventoryRows.length) {
                    window.Swal.fire({
                        icon: 'info',
                        title: 'Persediaan belum tersedia',
                        text: 'Kode berhasil diperbarui pada riwayat transaksi, tetapi nama barang ini belum memiliki record persediaan. Buat barang melalui tombol Input Barang Baru sebelum melanjutkan pembelian.'
                    });
                    return;
                }

                var $modal = jQuery('#pembelian-linked-items-modal').appendTo('body');
                jQuery('#pembelian-linked-items-code-label').text('Kode hasil scan: ' + code);
                resetPembelianLinkTable('#pembelian-linked-items-table');
                var $tbody = $modal.find('#pembelian-linked-items-table tbody');
                pembelianLinkedInventoryRows.forEach(function(item, index) {
                    var $row = jQuery('<tr>');
                    var $action = jQuery('<td>');
                    jQuery('<button>', {
                        type: 'button',
                        class: 'btn btn-sm btn-primary btn-proses-pembelian-kode-terhubung',
                        'data-index': index
                    }).text('Proses Pembelian').appendTo($action);
                    $row.append($action);
                    addPembelianLinkCell($row, item.nama_barang);
                    addPembelianLinkCell($row, item.satuan);
                    addPembelianLinkCell($row, formatHargaSatuanPembelian(item.harga_satuan || '', true));
                    addPembelianLinkCell($row, item.kode_barang || code);
                    $row.appendTo($tbody);
                });

                $modal.one('shown.bs.modal.pembelianLinkedItems', function() {
                    initPembelianLinkTable('#pembelian-linked-items-table', 1);
                });
                $modal.modal('show');
            }).fail(function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Silakan periksa koneksi lalu coba lagi.';
                window.Swal.fire({icon: 'error', title: 'Persediaan gagal dimuat', text: message});
            });
        }

        function hubungkanKodeUntukNamaBarang(namaBarang, button) {
            var code = pendingGroupedLinkCode;
            if (!code || !namaBarang) {
                window.Swal.fire({
                    icon: 'warning',
                    title: 'Data barang tidak lengkap',
                    text: 'Pilih nama barang dan pastikan kode hasil scan tersedia.'
                });
                return;
            }

            jQuery('.btn-gunakan-kode-scan-untuk-nama').prop('disabled', true);
            jQuery(button).text('Memproses...');
            jQuery.ajax({
                url: "<?php echo site_url('tbl_pembelian/hubungkan_kode_barang_by_nama_ajax'); ?>",
                type: 'POST',
                dataType: 'json',
                data: {nama_barang: namaBarang, kode_barang: code},
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            }).done(function(response) {
                if (!response || !response.success) {
                    window.Swal.fire({
                        icon: 'error',
                        title: 'Kode gagal dihubungkan',
                        text: response && response.message ? response.message : 'Silakan coba lagi.'
                    });
                    jQuery('.btn-gunakan-kode-scan-untuk-nama').prop('disabled', false);
                    jQuery(button).text('Kode ' + code + ' digunakan untuk barang ini');
                    return;
                }

                jQuery('#pembelian-link-existing-modal').modal('hide');
                window.Swal.fire({
                    icon: 'success',
                    title: 'SUKSES',
                    text: 'SUKSES update kode barang ke sistem',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then(function() {
                    loadPersediaanByScannedCode(code);
                });
            }).fail(function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Silakan periksa koneksi lalu coba lagi.';
                window.Swal.fire({icon: 'error', title: 'Kode gagal dihubungkan', text: message});
                jQuery('.btn-gunakan-kode-scan-untuk-nama').prop('disabled', false);
                jQuery(button).text('Kode ' + code + ' digunakan untuk barang ini');
            });
        }

        jQuery(document).on('click', '.btn-gunakan-kode-scan-untuk-nama', function() {
            var index = parseInt(jQuery(this).attr('data-index'), 10);
            var item = pembelianUnassignedNameRows[index];
            if (item) {
                hubungkanKodeUntukNamaBarang(item.nama_barang, this);
            }
        });

        jQuery(document).on('click', '.btn-proses-pembelian-kode-terhubung', function() {
            var index = parseInt(jQuery(this).attr('data-index'), 10);
            var item = pembelianLinkedInventoryRows[index];
            if (!item || !item.uuid_select || !pendingGroupedLinkCode) {
                window.Swal.fire({
                    icon: 'error',
                    title: 'Detail barang tidak lengkap',
                    text: 'Record persediaan tidak memiliki identitas untuk diproses.'
                });
                return;
            }
            var code = pendingGroupedLinkCode;
            jQuery('#pembelian-linked-items-modal')
                .one('hidden.bs.modal.pembelianOpenPurchase', function() {
                    applyScannedBarangCandidate(item, code, 'page');
                })
                .modal('hide');
        });

        function cariBarangPembelianDenganKode(kode, context) {
            if (!pembelianCanScanBarcode) {
                return;
            }
            context = context || 'page';
            var ui = getPembelianScanUi(context);
            kode = jQuery.trim(kode || jQuery(ui.input).val() || '');
            if (kode === '') {
                setPembelianKodeStatus('Masukkan atau scan kode barang terlebih dahulu.', 'warning', context);
                jQuery(ui.input).trigger('focus');
                return;
            }

            jQuery(ui.input).val(kode);
            if (context === 'page') {
                pembelianKodeManualOverride = true;
            }
            jQuery(ui.results).empty();
            setPembelianKodeStatus('Mencari barang dengan kode ' + kode + '...', 'muted', context);

            jQuery.ajax({
                url: "<?php echo site_url('tbl_pembelian/cari_barang_by_kode_ajax'); ?>",
                type: 'POST',
                dataType: 'json',
                data: {kode_barang: kode},
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            }).done(function(res) {
                if (!res || !res.success) {
                    setPembelianKodeStatus((res && res.message) ? res.message : 'Pencarian barang gagal.', 'danger', context);
                    return;
                }
                if (res.found && res.candidates && res.candidates.length > 1) {
                    tampilkanPilihanHasilScan(res.candidates, kode, context);
                    return;
                }
                if (res.found && res.candidates && res.candidates.length === 1) {
                    applyScannedBarangCandidate(res.candidates[0], kode, context);
                    return;
                }
                if (res.found && res.data) {
                    applyScannedBarangCandidate(res.data, kode, context);
                    return;
                }
                tampilkanKodeBarangBelumAda(kode, context);
            }).fail(function() {
                setPembelianKodeStatus('Pencarian kode barang gagal. Periksa koneksi lalu coba lagi.', 'danger', context);
            });
        }

        function loadPembelianZXingLibrary() {
            if (window.ZXingBrowser && window.ZXingBrowser.BrowserMultiFormatReader) {
                return Promise.resolve();
            }
            if (pembelianZXingLibraryPromise) {
                return pembelianZXingLibraryPromise;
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

            pembelianZXingLibraryPromise = loadSource(0).catch(function(error) {
                pembelianZXingLibraryPromise = null;
                throw error;
            });
            return pembelianZXingLibraryPromise;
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

        function preparePembelianCameraFlash(video, ui) {
            var $flashButton = jQuery(ui.flash);
            $flashButton.hide().prop('disabled', false).attr('aria-pressed', 'false').text('Nyalakan flash');
            if (!video || !video.srcObject || typeof video.srcObject.getVideoTracks !== 'function') {
                return;
            }
            var tracks = video.srcObject.getVideoTracks();
            if (!tracks.length || typeof tracks[0].getCapabilities !== 'function'
                || typeof tracks[0].applyConstraints !== 'function') {
                return;
            }
            try {
                var capabilities = tracks[0].getCapabilities();
                if (capabilities.torch === true) {
                    $flashButton.show();
                }
            } catch (error) {
                console.warn('Dukungan flash kamera pembelian tidak dapat diperiksa:', error);
            }
        }

        function stopPembelianBarcodeCamera(hidePanel, context) {
            context = context || pembelianActiveCameraContext;
            var ui = getPembelianScanUi(context);
            pembelianCameraStartRequest++;
            pembelianCameraRunning = false;
            if (pembelianZXingControls && typeof pembelianZXingControls.stop === 'function') {
                pembelianZXingControls.stop();
            }
            pembelianZXingControls = null;
            if (pembelianZXingReader && typeof pembelianZXingReader.reset === 'function') {
                try {
                    pembelianZXingReader.reset();
                } catch (error) {
                    console.warn('Pemindai pembelian tidak dapat direset:', error);
                }
            }

            var video = document.querySelector(ui.video);
            jQuery(ui.flash).hide().prop('disabled', false).attr('aria-pressed', 'false').text('Nyalakan flash');
            if (video) {
                if (video.srcObject && video.srcObject.getTracks) {
                    video.srcObject.getTracks().forEach(function(track) {
                        track.stop();
                    });
                }
                video.pause();
                video.srcObject = null;
            }
            jQuery(ui.start).show();
            jQuery(ui.stop).hide();
            if (hidePanel) {
                if (ui.cameraModal) {
                    jQuery(ui.panel).removeClass('is-open');
                }
                jQuery(ui.panel).hide();
                if (ui.cameraModal) {
                    jQuery(ui.cameraModal).modal('hide');
                }
            }
        }

        function mulaiKameraBarcodePembelian(context) {
            if (!pembelianCanScanBarcode) {
                return;
            }
            if (typeof window.primeBarcodeScanAudio === 'function') {
                window.primeBarcodeScanAudio();
            }
            context = context || 'page';
            if (pembelianCameraRunning) {
                stopPembelianBarcodeCamera(true, pembelianActiveCameraContext);
            }
            var startRequest = ++pembelianCameraStartRequest;
            pembelianActiveCameraContext = context;
            var ui = getPembelianScanUi(context);
            var panel = document.querySelector(ui.panel);
            var video = document.querySelector(ui.video);
            if (!panel || !video) {
                setPembelianKodeStatus('Panel kamera tidak tersedia.', 'danger', context);
                return;
            }
            if (ui.cameraModal) {
                jQuery(ui.cameraModal).modal('show');
                jQuery(panel).addClass('is-open');
            }
            jQuery(panel).show();
            setPembelianKodeStatus('Menghubungkan kamera...', 'muted', context);

            return loadPembelianZXingLibrary().then(function() {
                if (startRequest !== pembelianCameraStartRequest) {
                    return null;
                }
                return window.ZXingBrowser.BrowserCodeReader.listVideoInputDevices();
            }).then(function(cameras) {
                if (startRequest !== pembelianCameraStartRequest) {
                    return null;
                }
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
                pembelianZXingReader = createPembelianZXingReader();
                pembelianCameraRunning = true;
                jQuery(ui.start).hide();
                jQuery(ui.stop).show();
                return pembelianZXingReader.decodeFromConstraints({
                    video: videoConstraints,
                    audio: false
                }, video, function(result) {
                    if (!result || !pembelianCameraRunning) {
                        return;
                    }
                    var code = jQuery.trim(result.getText() || '');
                    if (!code) {
                        return;
                    }
                    var now = Date.now();
                    if (code === pembelianLastCameraCode && now - pembelianLastCameraCodeAt < 1800) {
                        return;
                    }
                    pembelianLastCameraCode = code;
                    pembelianLastCameraCodeAt = now;
                    if (typeof window.playBarcodeScanBeep === 'function') {
                        window.playBarcodeScanBeep();
                    }
                    stopPembelianBarcodeCamera(true, context);
                    if (document.fullscreenElement && document.exitFullscreen) {
                        document.exitFullscreen();
                    }
                    cariBarangPembelianDenganKode(code, context);
                }).then(function(controls) {
                    if (!controls) {
                        return;
                    }
                    if (startRequest !== pembelianCameraStartRequest || !pembelianCameraRunning
                        || pembelianActiveCameraContext !== context) {
                        controls.stop();
                        return;
                    }
                    pembelianZXingControls = controls;
                    enablePembelianCameraFocus(video);
                    preparePembelianCameraFlash(video, ui);
                    setPembelianKodeStatus('Arahkan kamera ke barcode atau QR code barang.', 'success', context);
                });
            }).catch(function(error) {
                stopPembelianBarcodeCamera(false, context);
                setPembelianKodeStatus(error && error.message ? error.message : 'Kamera tidak dapat dijalankan.', 'danger', context);
            });
        }

        function applyFormatHargaSatuanPembelian(input) {
            var inputElement = $(input);
            var el = inputElement.get(0);
            var oldVal = inputElement.val();
            var oldLen = oldVal.length;
            var selStart = el && typeof el.selectionStart === 'number' ? el.selectionStart : oldLen;
            var newVal = formatHargaSatuanPembelian(oldVal, false);
            inputElement.val(newVal);
            if (el && typeof el.setSelectionRange === 'function') {
                var newPos = Math.max(0, newVal.length - (oldLen - selStart));
                try {
                    el.setSelectionRange(newPos, newPos);
                } catch (e) {}
            }
        }

        function isiSatuanHargaDariOpsiBarang($modal, uuidBarang) {
            var $select = $modal.find('select[name="uuid_barang"]');
            var $opt = $select.find('option:selected');

            if (uuidBarang) {
                var $byVal = $select.find('option').filter(function() {
                    return jQuery(this).val() === uuidBarang;
                });
                if ($byVal.length) {
                    $opt = $byVal.first();
                }
            }

            var satuan = jQuery.trim($opt.attr('data-satuan') || '');
            var harga = jQuery.trim($opt.attr('data-harga-satuan') || '');
            var kode = jQuery.trim($opt.attr('data-kode-barang') || '');
            var nama = jQuery.trim($opt.attr('data-nama-barang') || '');
            var preserveManualCode = uuidBarang && pembelianManualCodeEditedUuid === String(uuidBarang);
            var currentCode = jQuery.trim($modal.find('#pembelian-kode-opsional').val() || '');

            $modal.find('input[name="satuan"]').val(satuan);
            $modal.find('input[name="harga_satuan"]').val(harga ? formatHargaSatuanPembelian(harga, true) : '');
            $modal.find('#pembelian-nama-barang-scan').val(nama);

            $modal.find('#pembelian-kode-opsional').val(preserveManualCode ? currentCode : kode);
            updatePembelianBarcodePreview();
        }

        function loadDetailBarangPembelian(uuidBarang) {
            var $modal = jQuery('#modal-xl-input-barang');
            uuidBarang = jQuery.trim(uuidBarang || '');

            if (!uuidBarang) {
                setPembelianModeBarangDipilih(false);
                $modal.find('input[name="satuan"]').val('');
                $modal.find('input[name="harga_satuan"]').val('');
                $modal.find('#pembelian-nama-barang-scan').val('');
                $modal.find('#pembelian-kode-opsional').val('');
                updatePembelianBarcodePreview();
                return;
            }

            setPembelianModeBarangDipilih(true);
            isiSatuanHargaDariOpsiBarang($modal, uuidBarang);
        }

        window.loadDetailBarangPembelian = loadDetailBarangPembelian;

        function destroySelect2IfAny($select) {
            if ($select.data('select2')) {
                $select.select2('destroy');
            }
            $select.next('.select2-container').remove();
            $select.removeClass('select2-hidden-accessible').removeAttr('data-select2-id').removeAttr('aria-hidden').removeAttr('tabindex');
        }

        function initSelect2KategoriModal() {
            if (!$.fn.select2) {
                return;
            }

            var $modal = $('#modal-input-barang-baru');
            var $select = $('#modal_kategori');
            if (!$select.length) {
                return;
            }

            destroySelect2IfAny($select);

            $select.select2({
                dropdownParent: $modal,
                width: '100%',
                minimumResultsForSearch: 0,
                placeholder: '-- Pilih Kategori --',
                allowClear: true
            });
        }
        window.initSelect2KategoriModal = initSelect2KategoriModal;

        function initSelect2InModal() {
            initSelect2KategoriModal();
        }

        var cekNamaBarangAjaxPending = false;
        var pilihGunakanBarangInProgress = false;
        window.barangDuplikatPersediaanCache = [];

        function renderTabelBarangDuplikatPersediaanParent(rows, bulanLabel) {
            window.barangDuplikatPersediaanCache = rows || [];
            var tbody = document.querySelector('#tabel_barang_duplikat_persediaan tbody');
            if (!tbody) {
                return;
            }
            tbody.innerHTML = '';
            window.barangDuplikatPersediaanCache.forEach(function(row, idx) {
                var hppTampil = formatHargaSatuanPembelian(row.harga_satuan || '', true);
                var tr = document.createElement('tr');
                var tdNo = document.createElement('td');
                tdNo.textContent = String(idx + 1);
                var tdBulan = document.createElement('td');
                tdBulan.textContent = row.bulan_label || '';
                var tdNama = document.createElement('td');
                tdNama.textContent = row.nama_barang || '';
                var tdSatuan = document.createElement('td');
                tdSatuan.textContent = row.satuan || '';
                var tdHpp = document.createElement('td');
                tdHpp.className = 'text-right';
                tdHpp.textContent = hppTampil;
                var tdAksi = document.createElement('td');
                var btnPilih = document.createElement('button');
                btnPilih.type = 'button';
                btnPilih.className = 'btn btn-primary btn-sm btn-pilih-gunakan-barang-persediaan';
                btnPilih.setAttribute('data-idx', String(idx));
                btnPilih.setAttribute('title', 'Salin nama, satuan, dan HPP ke form');
                btnPilih.textContent = 'Pilih dan gunakan';
                tdAksi.appendChild(btnPilih);
                tr.appendChild(tdNo);
                tr.appendChild(tdBulan);
                tr.appendChild(tdNama);
                tr.appendChild(tdSatuan);
                tr.appendChild(tdHpp);
                tr.appendChild(tdAksi);
                tbody.appendChild(tr);
            });
            var info = document.getElementById('modal_barang_duplikat_info');
            if (info) {
                info.innerHTML = 'Nama barang belum ada di bulan <strong>' + (bulanLabel || '-') + '</strong>, tetapi sudah tercatat di bulan lain. Klik <strong>Pilih dan gunakan</strong> untuk menyalin Nama, Satuan, dan HPP ke form.';
            }
        }

        function aturZIndexModalDuplikatDiDepan() {
            var $m = jQuery('#modalBarangDuplikatPersediaan');
            if (!$m.length || !$m.hasClass('show')) {
                return;
            }
            var maxZ = 1050;
            jQuery('.modal.show').each(function() {
                var z = parseInt(jQuery(this).css('z-index'), 10);
                if (!isNaN(z) && z >= maxZ) {
                    maxZ = z;
                }
            });
            var zModal = Math.max(maxZ + 50, 10080);
            $m.css('z-index', zModal);
            jQuery('body').addClass('modal-pembelian-duplikat-open');
            jQuery('.modal-backdrop').each(function(i, el) {
                var $bd = jQuery(el);
                if (i === jQuery('.modal-backdrop').length - 1) {
                    $bd.css('z-index', zModal - 15);
                }
            });
        }

        function bukaModalDuplikatBarang() {
            var el = document.getElementById('modalBarangDuplikatPersediaan');
            if (!el || !window.jQuery || !jQuery.fn.modal) {
                return;
            }
            var $m = jQuery(el);
            $m.appendTo('body');
            $m.off('shown.bs.modal.pembelianDuplikat').on('shown.bs.modal.pembelianDuplikat', function() {
                aturZIndexModalDuplikatDiDepan();
            });
            $m.modal({
                backdrop: true,
                keyboard: true,
                show: true
            });
            window.setTimeout(aturZIndexModalDuplikatDiDepan, 80);
            window.setTimeout(aturZIndexModalDuplikatDiDepan, 250);
        }

        function tutupModalDuplikatBarang(callback) {
            var el = document.getElementById('modalBarangDuplikatPersediaan');
            if (!el || !window.jQuery || !jQuery.fn.modal) {
                if (callback) {
                    callback();
                }
                return;
            }
            var $m = jQuery(el);
            if (!$m.hasClass('show')) {
                if (callback) {
                    callback();
                }
                return;
            }
            if (callback) {
                var selesai = false;
                var selesaiFn = function() {
                    if (selesai) {
                        return;
                    }
                    selesai = true;
                    callback();
                };
                $m.one('hidden.bs.modal', selesaiFn);
                $m.modal('hide');
                window.setTimeout(selesaiFn, 450);
                return;
            }
            $m.modal('hide');
            jQuery('body').removeClass('modal-pembelian-duplikat-open');
        }

        function normalizeNamaBarangInput(val) {
            return String(val || '')
                .replace(/[\r\n\t]+/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function cekNamaBarangPersediaanModal() {
            if (window.skipCekNamaBarangModalPilih || pilihGunakanBarangInProgress) {
                return;
            }
            var elNama = document.getElementById('modal_nama_barang');
            if (!elNama) {
                return;
            }
            var nama = normalizeNamaBarangInput(elNama.value);
            if (nama !== elNama.value) {
                elNama.value = nama;
            }
            if (nama === '' || cekNamaBarangAjaxPending) {
                return;
            }

            cekNamaBarangAjaxPending = true;

            jQuery.ajax({
                url: "<?php echo site_url('persediaan/cek_nama_barang_persediaan_ajax'); ?>",
                type: 'GET',
                dataType: 'json',
                timeout: 20000,
                data: {
                    nama_barang: nama,
                    tanggal_po: getTanggalPoUntukFilter()
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(res) {
                if (!res || !res.success) {
                    return;
                }

                if (res.exists_in_month) {
                    if (res.data_in_month) {
                        window.skipCekNamaBarangModalPilih = true;
                        applyPilihGunakanBarangKeFormInput({
                            id: res.data_in_month.id || '',
                            uuid_barang: res.data_in_month.uuid_barang || '',
                            kode_barang: res.data_in_month.kode_barang || '',
                            nama_barang: res.data_in_month.nama_barang || nama,
                            satuan: res.data_in_month.satuan || '',
                            harga_satuan: res.data_in_month.harga_satuan || '',
                            bulan_label: res.bulan_label || ''
                        });
                        window.setTimeout(function() {
                            window.skipCekNamaBarangModalPilih = false;
                        }, 2000);
                        showInputBarangInfo(
                            (res.message || ('Nama barang sudah ada di persediaan bulan ' + (res.bulan_label || 'terpilih') + '.'))
                            + ' <strong>Satuan</strong> dan <strong>Harga Satuan (HPP)</strong> diisi otomatis dari record terakhir di bulan yang sama.'
                            + ' Silakan sesuaikan satuan dan HPP untuk input barang baru ini dengan nilai yang sesuai — boleh berbeda dengan referensi yang sudah dimasukkan.',
                            'warning'
                        );
                    } else {
                        showInputBarangInfo(res.message || 'Nama barang sudah ada di bulan terpilih.', 'warning');
                    }
                    return;
                }

                if (res.show_referensi_modal && res.data && res.data.length > 0) {
                    renderTabelBarangDuplikatPersediaanParent(res.data, res.bulan_label);
                    window.setTimeout(function() {
                        bukaModalDuplikatBarang();
                    }, 50);
                    showInputBarangInfo(res.message || 'Pilih referensi barang di daftar.', 'warning');
                    return;
                }

                showInputBarangInfo(res.message || ('Nama barang dapat digunakan untuk bulan ' + (res.bulan_label || '') + '.'), 'success');
            }).fail(function() {
                showInputBarangInfo('Gagal mengecek nama barang. Silakan coba lagi.', 'danger');
            }).always(function() {
                cekNamaBarangAjaxPending = false;
            });
        }
        window.initCekNamaBarangModalInput = function() {
            window.barangDuplikatPersediaanCache = [];
            var u = document.getElementById('modal_uuid_barang_referensi');
            var p = document.getElementById('modal_persediaan_id_referensi');
            if (u) {
                u.value = '';
            }
            if (p) {
                p.value = '';
            }
        };

        function applyPilihGunakanBarangKeFormInput(data) {
            if (!data) {
                return;
            }
            var elNama = document.getElementById('modal_nama_barang');
            var elSatuan = document.getElementById('modal_satuan_barang');
            var elHpp = document.getElementById('modal_harga_satuan_barang');
            var elKode = document.getElementById('modal_kode_barang');
            var elUuid = document.getElementById('modal_uuid_barang_referensi');
            var elId = document.getElementById('modal_persediaan_id_referensi');

            if (elNama) {
                elNama.value = data.nama_barang || '';
            }
            if (elSatuan) {
                elSatuan.value = data.satuan || '';
            }
            if (elHpp) {
                elHpp.value = formatHargaSatuanPembelian(data.harga_satuan || '', true);
            }
            if (elKode && data.kode_barang) {
                elKode.value = data.kode_barang;
            }
            if (elUuid) {
                elUuid.value = data.uuid_barang || '';
            }
            if (elId) {
                elId.value = data.id ? String(data.id) : '';
            }
        }

        function tampilkanSwalPilihGunakanBerhasil(bulanLabel) {
            if (typeof Swal === 'undefined') {
                return;
            }
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Pilih dan gunakan berhasil',
                text: 'Nama barang, Satuan, dan Harga Satuan (HPP) sudah disalin ke form.'
                    + (bulanLabel ? ' Referensi dari bulan ' + bulanLabel + '.' : ''),
                showConfirmButton: false,
                timer: 1500
            });
        }

        function lakukanPilihGunakanBarang(data) {
            applyPilihGunakanBarangKeFormInput(data);
            var elSatuan = document.getElementById('modal_satuan_barang');
            var elHpp = document.getElementById('modal_harga_satuan_barang');
            if (elSatuan) {
                elSatuan.focus();
            } else if (elHpp) {
                elHpp.focus();
            }
            showInputBarangInfo(
                'Data referensi disalin: <strong>' + (data.nama_barang || '') + '</strong>'
                + (data.bulan_label ? ' (bulan ' + data.bulan_label + ')' : '')
                + '. Satuan dan Harga Satuan (HPP) sudah diisi. Lengkapi jika perlu lalu klik Simpan.',
                'success'
            );
            window.setTimeout(function() {
                tampilkanSwalPilihGunakanBerhasil(data.bulan_label);
            }, 80);
            pilihGunakanBarangInProgress = false;
            window.setTimeout(function() {
                window.skipCekNamaBarangModalPilih = false;
            }, 2000);
        }

        function pilihDanGunakanBarangDariPersediaan(btn) {
            if (pilihGunakanBarangInProgress) {
                return false;
            }

            var idx = parseInt(btn.getAttribute('data-idx'), 10);
            var data = window.barangDuplikatPersediaanCache[idx];
            if (!data) {
                return false;
            }

            pilihGunakanBarangInProgress = true;
            window.skipCekNamaBarangModalPilih = true;
            cekNamaBarangAjaxPending = false;

            var payload = {
                id: data.id || '',
                uuid_barang: data.uuid_barang || '',
                kode_barang: data.kode_barang || '',
                nama_barang: data.nama_barang || '',
                satuan: data.satuan || '',
                harga_satuan: data.harga_satuan || '',
                bulan_label: data.bulan_label || ''
            };

            var modalDuplikat = document.getElementById('modalBarangDuplikatPersediaan');
            if (modalDuplikat && modalDuplikat.classList.contains('show')) {
                tutupModalDuplikatBarang(function() {
                    lakukanPilihGunakanBarang(payload);
                });
            } else {
                lakukanPilihGunakanBarang(payload);
            }

            return false;
        }
        window.pilihDanGunakanBarangDariPersediaan = pilihDanGunakanBarangDariPersediaan;

        jQuery(document).on('mousedown', '.btn-pilih-gunakan-barang-persediaan', function() {
            window.skipCekNamaBarangModalPilih = true;
        });

        jQuery(document).on('click', '.btn-pilih-gunakan-barang-persediaan', function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            pilihDanGunakanBarangDariPersediaan(this);
            return false;
        });

        window.applyFormatHargaSatuanPembelianModal = applyFormatHargaSatuanPembelian;

        function loadInputBarangForm(callback) {
            if (modalFormLoaded) {
                jQuery('#modalBarangTambahKategori, #modalBarangDaftarKategori').appendTo('body');
                aktifkanSemuaInputModalBarangBaru();
                if (callback) {
                    callback();
                }
                return;
            }

            $('#modal-input-barang-baru-body').html('<div class="text-center text-muted py-4">Memuat form...</div>');
            $.ajax({
                url: "<?php echo site_url('persediaan/pembelian_modal_form'); ?>",
                type: "GET",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(html) {
                $('#modal-input-barang-baru-body').html(html);
                modalFormLoaded = true;
                jQuery('#modalBarangTambahKategori, #modalBarangDaftarKategori').appendTo('body');
                initSelect2InModal();
                aktifkanSemuaInputModalBarangBaru();
                if (window.initCekNamaBarangModalInput) {
                    window.initCekNamaBarangModalInput();
                }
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

        window.openModalInputBarangBaruPembelian = function() {
            shouldReopenBarangBeliModal = true;

            if ($.fn.modal) {
                jQuery('#modal-xl-input-barang').one('hidden.bs.modal.pembelianInputBaru', function() {
                    jQuery('body').removeClass('modal-open');
                    jQuery('.modal-backdrop').remove();
                    loadInputBarangForm(function() {
                        tampilkanModalInputBarangBaru();
                    });
                }).modal('hide');
                return;
            }

            loadInputBarangForm(function() {
                tampilkanModalInputBarangBaru();
            });
        };

        function openModalInputBarangBaruDariScan(kode, context) {
            context = context || 'page';
            pendingScannedNewItemCode = kode;
            pendingScannedNewItemContext = context;
            shouldReopenBarangBeliModal = true;
            jQuery(getPembelianScanUi(context).results).empty();
            stopPembelianBarcodeCamera(true, context);

            function showNewItemModal() {
                loadInputBarangForm(function() {
                    var kodeInput = document.getElementById('modal_kode_barang');
                    if (kodeInput) {
                        kodeInput.value = kode;
                    }
                    showBootstrapOrManual('#modal-input-barang-baru');
                });
            }

            var $purchaseModal = jQuery('#modal-xl-input-barang');
            if ($.fn.modal && $purchaseModal.hasClass('show')) {
                $purchaseModal.one('hidden.bs.modal.pembelianScanNewItem', showNewItemModal).modal('hide');
            } else {
                showNewItemModal();
            }
        }

        window.openModalInputBarangBaruPembelianDariHalaman = function() {
            shouldReopenBarangBeliModal = false;

            loadInputBarangForm(function() {
                showBootstrapOrManual('#modal-input-barang-baru');
            });
        };

        window.closeModalInputBarangBaruPembelian = function() {
            hideBootstrapOrManual('#modal-input-barang-baru');
            if (shouldReopenBarangBeliModal && !$('#modal-xl-input-barang').hasClass('show') && !$.fn.modal) {
                showBootstrapOrManual('#modal-xl-input-barang');
                window.setTimeout(terapkanBarangBaruHasilScanJikaAda, 100);
            }
        };

        function terapkanBarangBaruHasilScanJikaAda() {
            if (!pendingScannedNewItemCandidate) {
                return;
            }
            var candidate = pendingScannedNewItemCandidate;
            var code = pendingScannedNewItemCode || candidate.kode_barang || '';
            var context = pendingScannedNewItemContext;
            pendingScannedNewItemCandidate = null;
            pendingScannedNewItemCode = '';
            pendingScannedNewItemContext = 'page';
            applyScannedBarangCandidate(candidate, code, context);
        }

        jQuery('#modal-input-barang-baru').on('shown.bs.modal', function(e) {
            if (e.target.id !== 'modal-input-barang-baru') {
                return;
            }
            jQuery(document).off('focusin.modal');
            aktifkanSemuaInputModalBarangBaru();
            window.setTimeout(function() {
                initSelect2KategoriModal();
            }, 0);
        });

        $('#modal-input-barang-baru').on('hidden.bs.modal', function(e) {
            if (e.target.id !== 'modal-input-barang-baru') {
                return;
            }
            if (!pendingScannedNewItemCandidate) {
                pendingScannedNewItemCode = '';
                pendingScannedNewItemContext = 'page';
            }
            if (shouldReopenBarangBeliModal) {
                jQuery(document).off('focusin.modal');
                if ($.fn.modal) {
                    jQuery('#modal-xl-input-barang').modal('show');
                } else {
                    showModalManual('#modal-xl-input-barang');
                }
                window.setTimeout(function() {
                    jQuery('#modal-xl-input-barang').on('shown.bs.modal', function() {
                        jQuery(document).off('focusin.modal');
                        initSelect2ModalTambahBarangBeli();
                    });
                }, 0);
            }
        });

        $(document).on('submit', '#form-input-barang-baru-modal', function(e) {
            e.preventDefault();

            var form = $(this);
            var submitButton = $('#btn-submit-input-barang-baru');
            var submitButtonText = submitButton.data('original-text') || submitButton.text();
            var tglPo = getTanggalPoUntukFilter();
            var namaBarang = normalizeNamaBarangInput($('#modal_nama_barang').val());

            if (!tglPo || String(tglPo).trim() === '') {
                showInputBarangInfo('Silakan pilih <strong>Tgl PO</strong> di form pembelian terlebih dahulu.', 'warning');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tgl PO belum dipilih',
                        text: 'Pilih tanggal PO (datepicker) agar bulan persediaan ditentukan sebelum menyimpan barang baru.'
                    });
                }
                $('input[name="tgl_po"]').focus();
                return false;
            }

            if (!namaBarang) {
                showInputBarangInfo('Nama barang wajib diisi.', 'warning');
                $('#modal_nama_barang').focus();
                return false;
            }

            $('#modal_nama_barang').val(namaBarang);
            // Input Barang Baru = record persediaan baru; referensi hanya untuk mengisi form, bukan uuid yang dipakai ulang
            $('#modal_uuid_barang_referensi').val('');
            $('#modal_persediaan_id_referensi').val('');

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
                    if (pendingScannedNewItemCode) {
                        pendingScannedNewItemCandidate = {
                            uuid_select: res.data.uuid_persediaan || res.data.uuid_barang || '',
                            uuid_barang: res.data.uuid_barang || '',
                            uuid_persediaan: res.data.uuid_persediaan || '',
                            kode_barang: res.data.kode_barang || pendingScannedNewItemCode,
                            nama_barang: res.data.nama_barang || '',
                            satuan: res.data.satuan || '',
                            harga_satuan: res.data.harga_satuan || ''
                        };
                    }
                    refreshBarangOptions(res.data.uuid_persediaan || res.data.uuid_barang).always(function() {
                        showInputBarangInfo(res.message || 'Barang berhasil ditambahkan.', 'success');
                        form[0].reset();
                        window.closeModalInputBarangBaruPembelian();
                    });
                    return;
                }

                showInputBarangInfo((res && res.message) ? res.message : 'Barang baru gagal disimpan.', 'danger');
            }).fail(function() {
                showInputBarangInfo('Terjadi kesalahan saat menyimpan barang baru.', 'danger');
            }).always(function() {
                submitButton.prop('disabled', false).text(submitButtonText);
            });

            return false;
        });

        var cekNamaBarangBlurTimer = null;
        jQuery(document).on('blur', '#modal_nama_barang', function(e) {
            if (window.skipCekNamaBarangModalPilih || pilihGunakanBarangInProgress) {
                return;
            }
            var target = e.relatedTarget || document.activeElement;
            if (target && jQuery(target).closest('#modalBarangDuplikatPersediaan, .btn-pilih-gunakan-barang-persediaan').length) {
                return;
            }
            window.clearTimeout(cekNamaBarangBlurTimer);
            cekNamaBarangBlurTimer = window.setTimeout(function() {
                cekNamaBarangPersediaanModal();
            }, 350);
        });

        jQuery('#tgl_po').on('change.datetimepicker hide.datetimepicker', function() {
            simpanTglPoCreateSession();
        });
        jQuery('input[name="tgl_po"]').on('change blur', function() {
            simpanTglPoCreateSession();
        });

        jQuery(document).on('input keyup paste', '#modal-xl-input-barang input[name="harga_satuan"]', function() {
            var input = this;
            setTimeout(function() {
                applyFormatHargaSatuanPembelian(input);
            }, 0);
        });

        jQuery(document).on('click', '#btn-cari-kode-pembelian', function() {
            cariBarangPembelianDenganKode('', 'page');
        });
        jQuery(document).on('keydown', '#pembelian-kode-scan', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                cariBarangPembelianDenganKode('', 'page');
            }
        });
        jQuery(document).on('input', '#pembelian-kode-scan', function() {
            pembelianKodeManualOverride = true;
            updatePembelianBarcodePreview();
            if (!jQuery.trim(this.value)) {
                setPembelianKodeStatus('Masukkan atau scan kode barang terlebih dahulu.', 'muted');
            }
        });
        jQuery(document).on('click', '#btn-cari-kode-pembelian-modal', function() {
            cariBarangPembelianDenganKode('', 'modal');
        });
        jQuery(document).on('keydown', '#pembelian-modal-kode-scan', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                cariBarangPembelianDenganKode('', 'modal');
            }
        });
        jQuery(document).on('click', '#btn-pembelian-start-camera', function() {
            mulaiKameraBarcodePembelian('page');
        });
        jQuery(document).on('click', '#btn-pembelian-start-camera-modal', function() {
            mulaiKameraBarcodePembelian('modal');
        });
        jQuery(document).on('change', '.pembelian-camera-facing', function() {
            var context = jQuery(this).attr('data-camera-context') || 'page';
            if (pembelianCameraRunning && pembelianActiveCameraContext === context) {
                if (context === 'page') {
                    stopPembelianBarcodeCamera(false, context);
                    mulaiKameraBarcodePembelian(context);
                    return;
                }
                stopPembelianBarcodeCamera(true, context);
                setPembelianKodeStatus('Pilihan kamera diubah. Tekan Kamera untuk membuka kamera ' +
                    (this.value === 'user' ? 'depan.' : 'belakang.'), 'muted', context);
            }
        });
        jQuery(document).on('click', '#btn-pembelian-stop-camera', function() {
            stopPembelianBarcodeCamera(true, 'page');
            if (document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen();
            }
            setPembelianKodeStatus('Kamera ditutup.', 'muted', 'page');
        });
        jQuery(document).on('click', '#btn-pembelian-stop-camera-modal', function() {
            stopPembelianBarcodeCamera(true, 'modal');
            if (document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen();
            }
            setPembelianKodeStatus('Kamera ditutup.', 'muted', 'modal');
        });
        jQuery('#pembelian-camera-modal').on('hidden.bs.modal.pembelianCamera', function() {
            if (pembelianActiveCameraContext === 'page') {
                var wasCameraRunning = pembelianCameraRunning;
                stopPembelianBarcodeCamera(false, 'page');
                if (wasCameraRunning) {
                    setPembelianKodeStatus('Kamera ditutup.', 'muted', 'page');
                }
            }
        });
        jQuery(document).on('click', '#btn-pembelian-camera-fullscreen, #btn-pembelian-camera-fullscreen-modal', function() {
            var context = this.id.indexOf('-modal') !== -1 ? 'modal' : 'page';
            var ui = getPembelianScanUi(context);
            var panel = document.querySelector(ui.panel);
            if (!panel || !panel.requestFullscreen) {
                setPembelianKodeStatus('Mode fullscreen tidak didukung browser ini.', 'warning', context);
                return;
            }
            panel.requestFullscreen().catch(function() {
                setPembelianKodeStatus('Mode fullscreen tidak dapat dibuka.', 'warning', context);
            });
        });
        jQuery(document).on('click', '#btn-pembelian-camera-exit-fullscreen, #btn-pembelian-camera-exit-fullscreen-modal', function() {
            if (document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen();
            }
        });
        jQuery(document).on('click', '#btn-pembelian-camera-flash, #btn-pembelian-camera-flash-modal', function() {
            var context = this.id.indexOf('-modal') !== -1 ? 'modal' : 'page';
            var ui = getPembelianScanUi(context);
            var video = document.querySelector(ui.video);
            var tracks = video && video.srcObject && typeof video.srcObject.getVideoTracks === 'function'
                ? video.srcObject.getVideoTracks()
                : [];
            var track = tracks.length ? tracks[0] : null;
            if (!track || typeof track.applyConstraints !== 'function') {
                setPembelianKodeStatus('Flash tidak tersedia pada kamera ini.', 'warning', context);
                jQuery(ui.flash).hide();
                return;
            }
            var enableFlash = jQuery(this).attr('aria-pressed') !== 'true';
            var $button = jQuery(this);
            $button.prop('disabled', true);
            track.applyConstraints({advanced: [{torch: enableFlash}]}).then(function() {
                $button.attr('aria-pressed', enableFlash ? 'true' : 'false')
                    .text(enableFlash ? 'Matikan flash' : 'Nyalakan flash')
                    .prop('disabled', false);
                setPembelianKodeStatus(enableFlash ? 'Flash kamera dinyalakan.' : 'Flash kamera dimatikan.', 'success', context);
            }).catch(function(error) {
                $button.prop('disabled', false);
                setPembelianKodeStatus('Flash tidak dapat ' + (enableFlash ? 'dinyalakan' : 'dimatikan') +
                    ' pada kamera ini.', 'warning', context);
                console.warn('Flash kamera pembelian tidak dapat diubah:', error);
            });
        });
        document.addEventListener('fullscreenchange', function() {
            ['page', 'modal'].forEach(function(context) {
                var ui = getPembelianScanUi(context);
                var isFullscreen = document.fullscreenElement === document.querySelector(ui.panel);
                jQuery(ui.fullscreen).toggle(!isFullscreen);
                jQuery(ui.exitFullscreen).toggle(isFullscreen);
            });
        });
        jQuery(document).on('click', '.btn-scan-link-existing', function() {
            var context = jQuery(this).attr('data-scan-context') || 'page';
            var ui = getPembelianScanUi(context);
            startGroupedLinkForScannedCode(jQuery(ui.input).val(), context);
        });
        jQuery('#modal-xl-input-barang').on('show.bs.modal.pembelianFlow', function() {
            var $select = jQuery('#uuid_barang_beli');
            var hasSelection = !!jQuery.trim($select.val() || '');
            setPembelianModeBarangDipilih(hasSelection);
            if (!hasSelection) {
                pembelianKodeManualOverride = false;
                jQuery('#pembelian-kode-opsional').val('');
                jQuery('#pembelian-modal-kode-scan').val('');
                jQuery('#pembelian-modal-scan-results').empty();
                setPembelianKodeStatus('Arahkan kamera ke kode barang atau ketik kode.', 'muted', 'modal');
                updatePembelianBarcodePreview();
            }
        });
        jQuery('#modal-xl-input-barang').on('shown.bs.modal.pembelianScanNewItem', function() {
            terapkanBarangBaruHasilScanJikaAda();
        });
        jQuery('#modal-xl-input-barang').on('hidden.bs.modal', function() {
            if (pembelianActiveCameraContext === 'modal') {
                stopPembelianBarcodeCamera(true, 'modal');
            }
            if (document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen();
            }
        });
    })(jQuery);
</script>
<script>
    /* Select2 modal: init setelah jQuery + Select2 dari layout AdminLTE dimuat */
    (function bootSelect2ModalPembelianBeli() {
        var jq = window.jQuery;
        if (!jq || !jq.fn || !jq.fn.select2) {
            window.setTimeout(bootSelect2ModalPembelianBeli, 50);
            return;
        }

        jq(document).off('shown.bs.modal.pembelianSelect2', '#modal-xl-input-barang');
        jq(document).on('shown.bs.modal.pembelianSelect2', '#modal-xl-input-barang', function() {
            jq(document).off('focusin.modal');
            jq('body').css({
                paddingRight: '',
                overflow: 'hidden'
            });
            jq('#modal-xl-input-barang').css('padding-right', '');

            if (typeof window.initSelect2ModalTambahBarangBeli === 'function') {
                window.initSelect2ModalTambahBarangBeli();
            }

            if (typeof window.refreshBarangOptions === 'function') {
                window.refreshBarangOptions().always(function() {
                    if (typeof window.initSelect2ModalTambahBarangBeli === 'function') {
                        window.initSelect2ModalTambahBarangBeli();
                    }
                });
            }
        });

        /* Hancurkan init default layout (tanpa dropdownParent) pada select modal */
        jq('#modal-xl-input-barang select.select2').each(function() {
            var $el = jq(this);
            if ($el.data('select2')) {
                try {
                    $el.select2('destroy');
                } catch (e) {}
            }
            $el.next('.select2-container').remove();
        });
    })();
</script>