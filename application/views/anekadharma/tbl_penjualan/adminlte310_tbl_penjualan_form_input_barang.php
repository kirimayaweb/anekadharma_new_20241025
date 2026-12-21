<script src="<?php echo base_url();?>assets/offline-vendor/sweetalert2/11.26.25/sweetalert2.all.min.js"></script>
<?php
$this->load->helper('pembelian_persediaan');
if (!isset($filter_bulan_penjualan)) {
	$filter_bulan_penjualan = penjualan_sync_filter_bulan_from_tgl_jual($this, isset($tgl_jual) ? $tgl_jual : null);
}
if (!isset($Data_stock)) {
	$Data_stock = penjualan_get_stock_persediaan_rows(
		$this,
		isset($tgl_jual) ? $tgl_jual : null,
		isset($uuid_unit) ? $uuid_unit : null
	);
}
if (!isset($jumlah_barang_penjualan)) {
	$jumlah_barang_penjualan = 0;
}
if (!isset($penjualan_bulan_key)) {
	$penjualan_bulan_key = penjualan_get_bulan_key_from_tgl(isset($tgl_jual) ? $tgl_jual : null);
}
if (!isset($uuid_penjualan)) {
	$uuid_penjualan = '';
}
if (!isset($penjualan_list_bulan_key)) {
	$list_ctx_penjualan = penjualan_get_list_bulan_context($this);
	$penjualan_list_bulan_key = $list_ctx_penjualan['bulan_key'];
	$penjualan_list_bulan_label = $list_ctx_penjualan['bulan_label'];
}
if (!isset($penjualan_list_bulan_label)) {
	$penjualan_list_bulan_label = penjualan_get_bulan_label_from_key(isset($penjualan_list_bulan_key) ? $penjualan_list_bulan_key : '');
}
if (!isset($penjualan_redirect_list_url)) {
	$penjualan_redirect_list_url = penjualan_build_redirect_list_url($this, isset($tgl_jual) ? $tgl_jual : null);
}
if (!isset($action_ubah_detail_nomor_kirim) || trim((string) $action_ubah_detail_nomor_kirim) === '') {
	$action_ubah_detail_nomor_kirim = site_url('tbl_penjualan/action_ubah_detail_nomor_kirim');
}
if (!isset($action_hapus_group_penjualan)) {
	$action_hapus_group_penjualan = site_url('tbl_penjualan/hapus_group_detail_penjualan');
}
if (!isset($action_ubah_group_penjualan)) {
	$action_ubah_group_penjualan = site_url('tbl_penjualan/ubah_group_detail_penjualan/');
}
$tgl_jual_X_modal = isset($tgl_jual) ? penjualan_format_tgl_jual_tampil($tgl_jual) : date('d-m-Y');
$render_modal_pilih_barang = penjualan_render_modal_pilih_barang($this, array(
	'Data_stock' => $Data_stock,
	'tgl_jual' => isset($tgl_jual) ? $tgl_jual : null,
	'tgl_jual_X' => $tgl_jual_X_modal,
	'uuid_penjualan' => $uuid_penjualan,
	'action' => isset($action) ? $action : site_url('tbl_penjualan/create_action_simpan_barang/'),
	'uuid_unit' => isset($uuid_unit) ? $uuid_unit : '',
	'uuid_konsumen' => isset($uuid_konsumen) ? $uuid_konsumen : '',
	'nmrpesan' => isset($nmrpesan) ? $nmrpesan : '',
	'nmrkirim' => isset($nmrkirim) ? $nmrkirim : '',
));
?>
<style>
	.penjualan-recalculate-progress {
		height: 8px;
		margin: 12px 0 8px;
		overflow: hidden;
		border-radius: 4px;
		background: #e9ecef;
	}
	.penjualan-recalculate-progress-bar {
		width: 38%;
		height: 100%;
		background: #17a2b8;
		animation: penjualan-recalculate-progress 1.2s ease-in-out infinite;
	}
	.penjualan-barcode-camera {
		display: none;
		position: relative;
		margin-top: 12px;
		overflow: hidden;
		border-radius: 8px;
		background: #10231f;
	}
	.penjualan-scan-card { position: relative; }
	.penjualan-barcode-camera.is-open:not(.is-fullscreen) {
		position: absolute;
		top: 42px;
		right: 8px;
		left: 8px;
		z-index: 1200;
		margin-top: 0;
	}
	.penjualan-barcode-camera video {
		display: block;
		width: 100%;
		height: 100%;
		object-fit: contain;
		background: #10231f;
	}
	.penjualan-barcode-viewport {
		position: relative;
		width: 100%;
		height: 320px;
		overflow: hidden;
		background: #10231f;
	}
	.penjualan-barcode-guide {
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
	.penjualan-barcode-guide span {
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
	.penjualan-barcode-camera .penjualan-camera-action {
		position: absolute;
		top: 8px;
		z-index: 3;
	}
	.penjualan-barcode-camera .penjualan-camera-fullscreen { left: 8px; }
	.penjualan-barcode-camera .penjualan-camera-close { right: 8px; }
	.penjualan-barcode-camera.is-fullscreen {
		position: fixed;
		inset: 0;
		z-index: 2000;
		width: 100vw;
		height: 100vh;
		height: 100dvh;
		margin: 0;
		border-radius: 0;
		background: #000;
		display: flex !important;
		flex-direction: column;
	}
	.penjualan-barcode-camera.is-fullscreen .penjualan-barcode-viewport {
		height: auto;
		min-height: 0;
		flex: 1;
	}
	.penjualan-barcode-camera.is-fullscreen video {
		width: 100%;
		height: 100%;
		object-fit: contain;
		background: #000;
	}
	@media (max-width: 576px) {
		.penjualan-barcode-viewport { height: 280px; }
	}
	#penjualan-barcode-status { display: block; margin-top: 8px; }
	.penjualan-scan-controls {
		display: flex;
		gap: 4px;
	}
	.penjualan-scan-controls .btn { white-space: nowrap; }
	.penjualan-scan-input { min-width: 0; }
	@media (max-width: 576px) {
		.penjualan-barcode-camera video { height: 100%; }
	}
	@media (max-width: 400px) {
		.penjualan-scan-input-row { display: block; }
		.penjualan-scan-input-row > * {
			width: 100%;
			max-width: 100%;
		}
		.penjualan-scan-controls { margin-top: 8px; }
		.penjualan-scan-controls .btn { flex: 1 1 0; }
	}
	@keyframes penjualan-recalculate-progress {
		from { transform: translateX(-110%); }
		to { transform: translateX(290%); }
	}

	/* Modal pilih barang: ~1 cm dari pinggir layar (kiri/kanan/atas/bawah) */
	#modal-xl.modal-pilih-barang-penjualan {
		padding: 1cm !important;
	}
	#modal-xl.modal-pilih-barang-penjualan .modal-dialog.modal-pilih-barang-wide {
		max-width: calc(100vw - 2cm);
		width: calc(100vw - 2cm);
		max-height: calc(100vh - 2cm);
		height: calc(100vh - 2cm);
		margin: 0 auto;
	}
	#modal-xl.modal-pilih-barang-penjualan .modal-content {
		height: 100%;
		max-height: 100%;
		display: flex;
		flex-direction: column;
	}
	#modal-xl.modal-pilih-barang-penjualan .modal-header {
		flex: 0 0 auto;
		padding: 0.5rem 0.75rem;
	}
	#modal-xl.modal-pilih-barang-penjualan .modal-body {
		flex: 1 1 auto;
		min-height: 0;
		overflow: auto;
		padding: 0.5rem 0.65rem;
		display: flex;
		flex-direction: column;
	}
	#modal-xl.modal-pilih-barang-penjualan .modal-pilih-barang-table-wrap {
		flex: 1 1 auto;
		min-height: 0;
		overflow: auto;
	}
	#modal-xl.modal-pilih-barang-penjualan #table-pilih-barang-penjualan {
		width: 100% !important;
	}
	#modal-xl.modal-pilih-barang-penjualan .dataTables_wrapper {
		width: 100%;
		height: 100%;
		display: flex;
		flex-direction: column;
	}
	#modal-xl.modal-pilih-barang-penjualan .dataTables_wrapper .row:first-child {
		flex: 0 0 auto;
	}
	#modal-xl.modal-pilih-barang-penjualan .dataTables_filter {
		text-align: right;
		width: 100%;
	}
	#modal-xl.modal-pilih-barang-penjualan .dataTables_filter label {
		font-weight: 600;
		margin-bottom: 0;
	}
	#modal-xl.modal-pilih-barang-penjualan .dataTables_filter input {
		display: inline-block;
		width: min(320px, 55vw);
		margin-left: 0.35rem;
	}
	#modal-xl.modal-pilih-barang-penjualan .dataTables_length select {
		min-width: 4.5rem;
	}
	#modal-xl.modal-pilih-barang-penjualan div.dataTables_scrollBody {
		max-height: none !important;
		overflow: auto !important;
	}
	#container-modal-pilih-barang-nested .modal,
	.modal.modal-isi-jumlah-barang-host,
	body > .modal[id^="modal-xl_1_"] {
		z-index: 1065;
	}
	#container-modal-pilih-barang-nested .modal-dialog.modal-isi-jumlah-barang,
	body > .modal[id^="modal-xl_1_"] .modal-dialog.modal-isi-jumlah-barang {
		max-width: min(720px, 96vw);
	}
	#container-modal-pilih-barang-nested .penjualan-label-info-jumlah,
	body > .modal[id^="modal-xl_1_"] .penjualan-label-info-jumlah {
		display: block;
		width: 100%;
		min-width: 0;
		margin-bottom: 0.4rem;
		padding: 0;
		color: #dc3545 !important;
		font-size: 0.95rem;
		font-weight: 600;
		line-height: 1.35;
		white-space: nowrap;
		overflow-x: auto;
		overflow-y: hidden;
	}

	@media (max-width: <?php echo mobile_view_max_width(); ?>) {
		body.penjualan-input-barang-page {
			background: #f1f5fb;
		}

		body.penjualan-input-barang-page .content-wrapper {
			background:
				radial-gradient(circle at 90% 2%, rgba(200, 223, 255, 0.45), transparent 26rem),
				linear-gradient(180deg, #f5f8fd 0%, #eef3fa 100%);
		}

		body.penjualan-input-barang-page .content-header {
			display: none;
		}

		body.penjualan-input-barang-page section.content {
			padding: 0.75rem 0.5rem 1.25rem;
		}

		body.penjualan-input-barang-page section.content > .box {
			margin-bottom: 0;
			border: 0;
			background: transparent;
			box-shadow: none;
		}

		body.penjualan-input-barang-page section.content > .box > .col-md-12 {
			width: 100%;
			min-width: 0;
			padding: 0;
		}

		body.penjualan-input-barang-page .card-warning {
			margin: 0;
			overflow: hidden;
			border: 0;
			border-radius: 16px;
			box-shadow: 0 8px 22px rgba(24, 55, 96, 0.1);
		}

		body.penjualan-input-barang-page .card-warning > .card-header {
			padding: 1rem;
			border-bottom: 1px solid #dce7f5;
			background: linear-gradient(135deg, #f8fbff 0%, #e8f1ff 100%);
		}

		body.penjualan-input-barang-page .card-warning > .card-header > .row:nth-child(2) > .col-4 {
			width: 100%;
			max-width: 100%;
			flex: 0 0 100%;
		}

		body.penjualan-input-barang-page .card-warning > .card-header strong {
			color: #233a5b;
			font-size: 1.1rem;
		}

		body.penjualan-input-barang-page .card-warning > .card-body {
			min-width: 0;
			padding: 0.8rem;
			background: #f7f9fc;
		}

		body.penjualan-input-barang-page #form_update_nmrkirim > .form-group {
			margin-bottom: 0.8rem;
			padding: 0.8rem;
			border: 1px solid #e2eaf5;
			border-radius: 13px;
			background: #fff;
		}

		body.penjualan-input-barang-page #form_update_nmrkirim > .form-group > .col-4 {
			width: 100%;
			max-width: 100%;
			padding: 0;
		}

		body.penjualan-input-barang-page #form_update_nmrkirim > .form-group > .row {
			margin-right: 0;
			margin-left: 0;
		}

		body.penjualan-input-barang-page #form_update_nmrkirim > .form-group > .row > [class*="col-"] {
			width: 100%;
			max-width: 100%;
			flex: 0 0 100%;
			margin-bottom: 0.7rem;
			padding-right: 0;
			padding-left: 0;
		}

		body.penjualan-input-barang-page #form_update_nmrkirim > .form-group > .row > [class*="col-"]:last-child {
			margin-bottom: 0;
		}

		body.penjualan-input-barang-page #input_tgl_jual_penjualan,
		body.penjualan-input-barang-page #form_update_nmrkirim .form-control {
			min-height: 44px;
			border-radius: 9px;
		}

		body.penjualan-input-barang-page #form_update_nmrkirim .select2-container {
			width: 100% !important;
			max-width: 100%;
		}

		body.penjualan-input-barang-page #btn-simpan-detail-nmrkirim {
			width: 100%;
			min-height: 44px;
		}

		body.penjualan-input-barang-page .card-success {
			margin-bottom: 0.9rem;
			overflow: hidden;
			border: 1px solid #dce9e3;
			border-radius: 15px;
			box-shadow: 0 5px 16px rgba(28, 91, 63, 0.08);
		}

		body.penjualan-input-barang-page .card-success > .card-header {
			padding: 0.8rem;
			background: linear-gradient(135deg, #edf9f2 0%, #e0f2e8 100%);
		}

		body.penjualan-input-barang-page #btn-input-detail-barang-penjualan {
			width: 100%;
			min-height: 46px;
			margin-top: 0.55rem;
			white-space: normal;
		}

		body.penjualan-input-barang-page .card-success > .card-body {
			min-width: 0;
			padding: 0.75rem;
			overflow-x: auto;
			-webkit-overflow-scrolling: touch;
		}

		body.penjualan-input-barang-page .penjualan-scan-controls {
			display: grid;
			grid-template-columns: minmax(0, 1fr);
			gap: 0.5rem;
			padding: 0;
		}

		body.penjualan-input-barang-page #penjualan-barcode-input,
		body.penjualan-input-barang-page #penjualan-barcode-search,
		body.penjualan-input-barang-page #penjualan-camera-start {
			width: 100%;
			min-height: 44px;
		}

		body.penjualan-input-barang-page #example1 {
			min-width: 850px;
		}

		body.penjualan-input-barang-page #example1_wrapper,
		body.penjualan-input-barang-page .dataTables_wrapper {
			width: 100%;
			max-width: 100%;
		}

		body.penjualan-input-barang-page #example1_wrapper .dataTables_scroll,
		body.penjualan-input-barang-page #example1_wrapper .dataTables_scrollHead,
		body.penjualan-input-barang-page #example1_wrapper .dataTables_scrollBody {
			max-width: 100%;
			overflow-x: auto !important;
			-webkit-overflow-scrolling: touch;
		}

		body.penjualan-input-barang-page #btn-kembali-halaman-penjualan,
		body.penjualan-input-barang-page a.btn-primary[target="_blank"] {
			width: 100%;
			min-height: 44px;
			margin: 0 0 0.55rem;
			white-space: normal;
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan {
			padding: 0.5rem !important;
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan .modal-dialog.modal-pilih-barang-wide {
			width: calc(100vw - 1rem);
			max-width: none;
			height: calc(100vh - 1rem);
			max-height: calc(100vh - 1rem);
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan .modal-header {
			align-items: flex-start;
			gap: 0.5rem;
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan .modal-title {
			font-size: 1rem;
			line-height: 1.35;
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan .modal-body {
			padding: 0.55rem;
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan .dataTables_filter {
			width: 100%;
			margin: 0.4rem 0;
			text-align: left;
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan .dataTables_filter label {
			display: block;
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan .dataTables_filter input {
			display: block;
			width: 100%;
			margin: 0.25rem 0 0;
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan #filter-bulan-persediaan-penjualan {
			width: 100% !important;
			margin: 0 0 0.5rem;
		}

		body.penjualan-input-barang-page #modal-xl.modal-pilih-barang-penjualan #btn-refresh-pilih-barang {
			width: 100%;
			min-height: 40px;
			margin-bottom: 0.5rem;
		}

		body.penjualan-input-barang-page #table-pilih-barang-penjualan {
			min-width: 680px;
		}

		body.penjualan-input-barang-page #container-modal-pilih-barang-nested .modal-dialog,
		body.penjualan-input-barang-page > .modal[id^="modal-xl_1_"] .modal-dialog,
		body.penjualan-input-barang-page .modal-dialog.modal-xl {
			width: calc(100vw - 1rem);
			max-width: none !important;
			margin: 0.5rem auto;
		}

		body.penjualan-input-barang-page .modal-content {
			max-height: calc(100vh - 1rem);
			overflow: hidden;
			border-radius: 14px;
		}

		body.penjualan-input-barang-page .modal-body {
			min-height: 0;
			overflow-x: hidden;
			overflow-y: auto;
			-webkit-overflow-scrolling: touch;
		}

		body.penjualan-input-barang-page .modal-body .row > [class*="col-"] {
			width: 100%;
			max-width: 100%;
			flex: 0 0 100%;
			margin-bottom: 0.65rem;
		}

		body.penjualan-input-barang-page .modal-body .form-control {
			min-height: 44px;
		}

		body.penjualan-input-barang-page .modal-footer {
			gap: 0.5rem;
			flex-wrap: wrap;
		}

		body.penjualan-input-barang-page .modal-footer .btn {
			min-height: 44px;
			margin: 0;
		}
	}
</style>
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
                                            Input Penjualan
                                        </strong></div>

                                </div>


                            </div>
                            <div class="col-6">

                            </div>



                        </div>



                    </div>
                    <br />

                    <?php
                    $flash_penjualan = $this->session->flashdata('message');
                    if (!empty($flash_penjualan)) {
                        echo '<div class="alert alert-info alert-dismissible fade show mx-3" role="alert">'
                            . htmlspecialchars($flash_penjualan, ENT_QUOTES, 'UTF-8')
                            . '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>'
                            . '</div>';
                    }
                    ?>

                    <div class="card-body">


                        <!-- <form action="<?php //echo $action; 
                                            ?>" method="post"> -->



                        <form action="<?php echo htmlspecialchars($action_ubah_detail_nomor_kirim, ENT_QUOTES, 'UTF-8'); ?>" id="form_update_nmrkirim" method="post">

                            <div class="form-group">
                                <label for="datetime">Tgl Jual <?php echo form_error('tgl_jual') ?></label>
                                <div class="col-4">
                                    <?php
                                    $tgl_jual_X = penjualan_format_tgl_jual_tampil($tgl_jual);
                                    ?>
                                    <div class="input-group date" id="dt_tgl_jual_penjualan" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" data-target="#dt_tgl_jual_penjualan" id="input_tgl_jual_penjualan" name="tgl_jual" value="<?php echo htmlspecialchars($tgl_jual_X, ENT_QUOTES, 'UTF-8'); ?>" required autocomplete="off" />
                                        <div class="input-group-append" data-target="#dt_tgl_jual_penjualan" data-toggle="datetimepicker">
                                            <div class="input-group-text">
                                                <i class="fa fa-calendar"></i>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                                <small class="text-muted d-block mt-1" id="info-bulan-persediaan-penjualan">
                                    Stok mengikuti bulan persediaan yang dipilih, dikurangi penjualan pada bulan-bulan sesudahnya sampai hari ini; jasa tidak ditampilkan.
                                </small>
                                <?php if ((int) $jumlah_barang_penjualan > 0) { ?>
                                <small class="text-danger d-block mt-1" id="info-tgl-jual-terkunci">
                                    Tgl Jual tidak boleh diubah ke bulan lain karena sudah ada data barang penjualan pada bulan ini. Hapus semua barang terlebih dahulu jika ingin memindahkan transaksi ke bulan persediaan lain.
                                </small>
                                <?php } ?>

                            </div>

                            <div class="form-group">
                                <div class="row">

                                    <!-- Unit -->
                                    <div class="col-3">
                                        <label for="unit_nama">Unit <?php echo form_error('unit') ?></label>
                                        <select name="uuid_unit" id="uuid_unit" class="form-control select2" style="width: 100%; height: 40px;" required>
                                            <option value="">Pilih Unit</option>
                                            <?php
                                            $sql = "select * from sys_unit order by nama_unit ASC ";
                                            foreach ($this->db->query($sql)->result() as $m) {
                                                $sel_unit = (isset($uuid_unit) && (string) $uuid_unit === (string) $m->uuid_unit) ? ' selected="selected"' : '';
                                                echo "<option value='" . htmlspecialchars($m->uuid_unit, ENT_QUOTES, 'UTF-8') . "'{$sel_unit}>" . strtoupper($m->nama_unit) . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <!-- Konsumen -->
                                    <div class="col-3">
                                        <label for="konsumen_nama">Konsumen <?php echo form_error('konsumen_nama') ?></label>
                                        <select name="uuid_konsumen" id="uuid_konsumen" class="form-control select2" style="width: 100%; height: 40px;" required>
                                            <option value="">Pilih Konsumen</option>
                                            <?php
                                            $sql = "select * from sys_unit order by nama_unit ASC ";
                                            foreach ($this->db->query($sql)->result() as $m) {
                                                $sel_konsumen = (isset($uuid_konsumen) && (string) $uuid_konsumen === (string) $m->uuid_unit) ? ' selected="selected"' : '';
                                                echo "<option value='" . htmlspecialchars($m->uuid_unit, ENT_QUOTES, 'UTF-8') . "'{$sel_konsumen}>" . strtoupper($m->nama_unit) . "  ==> [UNIT]</option>";
                                            }
                                            $sql = "select * from sys_konsumen order by nama_konsumen ASC ";
                                            foreach ($this->db->query($sql)->result() as $m) {
                                                $sel_konsumen = (isset($uuid_konsumen) && (string) $uuid_konsumen === (string) $m->uuid_konsumen) ? ' selected="selected"' : '';
                                                echo "<option value='" . htmlspecialchars($m->uuid_konsumen, ENT_QUOTES, 'UTF-8') . "'{$sel_konsumen}>" . strtoupper($m->nama_konsumen) . strtoupper($m->nmr_kontak_konsumen) . strtoupper($m->alamat_konsumen) . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-3">
                                        <label for="nmrpesan">Nomor Pesan <?php echo form_error('nmrpesan') ?></label>
                                        <input type="text" class="form-control" rows="3" name="nmrpesan" id="nmrpesan" value="<?php echo $nmrpesan ?>" placeholder="nmrpesan">
                                    </div>

                                    <div class="col-3">
                                        <label for="nmrkirim">Nomor Kirim <?php echo form_error('nmrkirim') ?></label>
                                        <input type="text" class="form-control" rows="3" name="nmrkirim" id="nmrkirim" value="<?php echo $nmrkirim ?>" placeholder="nmrkirim">
                                    </div>


                                </div>

                            </div>


                            <div class="form-group">
                                <div class="row">
                                    <div class="col-4">
                                    </div>
                                    <div class="col-4">


                                        <!-- <input type="text" name="id" value="<?php //echo $id; 
                                                                                    ?>" /> -->
                                        <input type="hidden" name="uuid_penjualan_proses" id="uuid_penjualan_proses" value="<?php echo $uuid_penjualan; ?>" />
                                        <input type="hidden" name="nmrkirim_proses" id="nmrkirim_proses" value="<?php echo $nmrkirim; ?>" />

                                        <button type="button" id="btn-simpan-detail-nmrkirim" class="btn btn-primary"><?php echo $button_detail_nomor_kirim; ?></button>
                                    </div>
                                    <div class="col-4">
                                    </div>
                                </div>
                            </div>



                        </form>

                        <form id="form-reload-penjualan-inisiasi" method="post" action="<?php echo site_url('tbl_penjualan/create_action_inisiasi/new'); ?>" class="d-none" aria-hidden="true">
                            <input type="hidden" name="tgl_jual" id="reload_penjualan_tgl_jual" value="<?php echo htmlspecialchars($tgl_jual_X_modal, ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="uuid_unit" id="reload_penjualan_uuid_unit" value="<?php echo htmlspecialchars(isset($uuid_unit) ? $uuid_unit : '', ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="uuid_konsumen" id="reload_penjualan_uuid_konsumen" value="<?php echo htmlspecialchars(isset($uuid_konsumen) ? $uuid_konsumen : '', ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="nmrpesan" id="reload_penjualan_nmrpesan" value="<?php echo htmlspecialchars(isset($nmrpesan) ? $nmrpesan : '', ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="nmrkirim" id="reload_penjualan_nmrkirim" value="<?php echo htmlspecialchars(isset($nmrkirim) ? $nmrkirim : '', ENT_QUOTES, 'UTF-8'); ?>">
                        </form>

                        <br />

                        <div class="card card-success">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-12" text-align="center"> <strong>Detail Barang</strong> <button type="button" class="btn btn-warning btn-lg" id="btn-input-detail-barang-penjualan">
                                            Input Detail Barang
                                        </button></div>

                                </div>
                            </div>
                            <div class="card-body">

                                <?php if (!empty($show_camera_scanner)) { ?>
                                <div class="row justify-content-end">
                                <div class="col-12 col-lg-6">
                                <div class="card card-info card-outline shadow-sm mb-3 penjualan-scan-card">
                                    <div class="card-header py-2">
                                        <strong><i class="fas fa-barcode mr-1"></i> Scan Barcode atau QR Barang</strong>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="form-row align-items-end mb-2">
                                            <div class="col-md-7">
                                                <label for="penjualan-barcode-input" class="small mb-1">Kode atau nama barang</label>
                                            </div>
                                            <div class="form-group col-md-5 mb-0">
                                                <label for="penjualan-camera-facing" class="small mb-1">Sumber kamera</label>
                                                <select id="penjualan-camera-facing" class="form-control form-control-sm">
                                                    <option value="environment" selected>Kamera belakang</option>
                                                    <option value="user">Kamera depan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row align-items-center penjualan-scan-input-row">
                                            <div class="col penjualan-scan-input">
                                                <input type="text" class="form-control form-control-sm" id="penjualan-barcode-input" autocomplete="off" placeholder="Scan atau ketik kode/nama barang, termasuk spasi">
                                            </div>
                                            <div class="col-auto penjualan-scan-controls">
                                                <button type="button" class="btn btn-sm btn-primary" id="penjualan-barcode-search">
                                                    <i class="fas fa-search mr-1"></i> Cari barang
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success" id="penjualan-camera-start">
                                                    <i class="fas fa-camera mr-1"></i> Buka kamera
                                                </button>
                                            </div>
                                        </div>
                                        <div class="penjualan-barcode-camera" id="penjualan-camera-box">
                                            <button type="button" class="btn btn-light penjualan-camera-action penjualan-camera-fullscreen" id="penjualan-camera-fullscreen">Layar penuh</button>
                                            <button type="button" class="btn btn-light penjualan-camera-action penjualan-camera-close" id="penjualan-camera-close">Tutup kamera</button>
                                            <div class="penjualan-barcode-viewport">
                                                <video id="penjualan-camera-video" playsinline muted></video>
                                                <div class="penjualan-barcode-guide" aria-hidden="true"><span>Posisikan barcode atau QR di dalam kotak</span></div>
                                            </div>
                                        </div>
                                        <small class="text-muted" id="penjualan-barcode-status" role="status" aria-live="polite">
                                            Pindai dengan kamera atau ketik kode/nama barang, lalu klik Cari barang.
                                        </small>
                                    </div>
                                </div>
                                </div>
                                </div>
                                <?php } ?>

                                <?php

                                if (isset($data_penjualan_per_uuid_penjualan)) {
                                ?>

                                    <table id="example1" class="table table-bordered table-striped table-hover w-100" data-skip-layout-datatable="true">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center">No</th>
                                                <th style="text-align:center">Update</th>
                                                <th style="text-align:left">Tanggal Beli</th>
                                                <th style="text-align:left">Tgl Jual</th>
                                                <th style="text-align:center">Nama Barang</th>
                                                <th style="text-align:left">SPOP</th>
                                                <!-- <th style="text-align:center">Unit</th> -->

                                                <th style="text-align:center">Satuan</th>
                                                <th style="text-align:right">HPP Beli</th>
                                                <th style="text-align:right">Jumlah</th>
                                                <th style="text-align:right">Harga Satuan Jual</th>
                                                <th style="text-align:right">Total</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            $start = 0;
                                            $get_jumlah_barang = 0;
                                            $get_total_harga = 0;
                                            foreach ($data_penjualan_per_uuid_penjualan as $list_data) {
                                                $hpp_beli_nilai = isset($list_data->hpp_beli) && trim((string) $list_data->hpp_beli) !== ''
                                                    ? persediaan_parse_angka($list_data->hpp_beli)
                                                    : null;
                                            ?>
                                                <tr>
                                                    <td><?php echo ++$start; ?></td>

                                                    <!-- Ubah dan hapus -->
                                                    <td>
                                                        <!-- <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-xl-update_<?php //echo $list_data->id; 
                                                                                                                                                                    ?>">
                                                            Ubah Barang <?php //echo $list_data->id; 
                                                                        ?>
                                                        </button> -->
                                                        <form action="<?php echo $action_hapus_group_penjualan; ?>" method="post" class="d-inline" onsubmit="return confirm('Anda yakin akan menghapus seluruh jumlah pada kelompok barang ini?');">
                                                            <input type="hidden" name="uuid_penjualan" value="<?php echo htmlspecialchars($uuid_penjualan, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" name="id_penjualan" value="<?php echo (int) $list_data->id; ?>">
                                                            <?php foreach ($list_data->group_ids as $group_id) { ?>
                                                                <input type="hidden" name="group_ids[]" value="<?php echo (int) $group_id; ?>">
                                                            <?php } ?>
                                                            <button type="submit" class="btn btn-danger btn-xs">HAPUS</button>
                                                        </form>

                                                        <button type="button" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#modal-xl-input-barang_<?php echo $list_data->id ?>">
                                                            UBAH <?php //echo $list_data->id 
                                                                    ?>
                                                        </button>

                                                        <!-- <button type="button"  class="btn btn-outline-info btn-block btn-flat"> <i class="fa fa-book"></i> <?php // $button; 
                                                                                                                                                                ?></button> -->
                                                    </td>


                                                    <td data-order="<?php echo !empty($list_data->tanggal_beli) ? htmlspecialchars($list_data->tanggal_beli, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                        <?php
                                                        if (!empty($list_data->tanggal_beli)) {
                                                            $ts_tanggal_beli = strtotime($list_data->tanggal_beli);
                                                            echo $ts_tanggal_beli !== false ? date('d M Y', $ts_tanggal_beli) : htmlspecialchars($list_data->tanggal_beli, ENT_QUOTES, 'UTF-8');
                                                        } else {
                                                            echo '-';
                                                        }
                                                        ?>
                                                    </td>

                                                    <td>
                                                        <?php
                                                        // echo $list_data->tgl_po; 

                                                        echo date("d M Y", strtotime($list_data->tgl_jual));

                                                        ?>
                                                    </td>



                                                    <td><?php echo $list_data->nama_barang; ?></td>
                                                    <td style="text-align:left"><?php echo htmlspecialchars(isset($list_data->spop) ? trim((string) $list_data->spop) : '', ENT_QUOTES, 'UTF-8') ?: '-'; ?></td>
                                                    <!-- <td><?php //echo $list_data->unit; 
                                                                ?></td> -->

                                                    <td style="text-align:center"><?php echo $list_data->satuan; ?></td>
                                                    <td style="text-align:right" data-order="<?php echo $hpp_beli_nilai !== null ? htmlspecialchars((string) $hpp_beli_nilai, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                        <?php
                                                        if ($hpp_beli_nilai !== null) {
                                                            echo number_format((float) $hpp_beli_nilai, 2, ',', '.');
                                                        } else {
                                                            echo '-';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td style="text-align:right" data-order="<?php echo (int) $list_data->jumlah; ?>">
                                                        <?php
                                                        echo nominal($list_data->jumlah);
                                                        $get_jumlah_barang = $get_jumlah_barang + $list_data->jumlah;
                                                        ?>
                                                    </td>
                                                    <td style="text-align:right" data-order="<?php echo (float) $list_data->harga_satuan; ?>">
                                                        <?php
                                                        // echo nominal($list_data->harga_satuan); 
                                                        // echo "<br/>";
                                                        echo number_format($list_data->harga_satuan, 2, ',', '.');
                                                        ?>
                                                    </td>
                                                    <td style="text-align:right" data-order="<?php echo (float) $list_data->jumlah * (float) $list_data->harga_satuan; ?>">
                                                        <?php
                                                        // echo nominal($list_data->jumlah * $list_data->harga_satuan);
                                                        echo number_format($list_data->jumlah * $list_data->harga_satuan, 2, ',', '.');
                                                        $get_total_harga = $get_total_harga + ($list_data->jumlah * $list_data->harga_satuan);
                                                        ?>
                                                    </td>









                                                </tr>



                                            <?php
                                            }
                                            ?>


                                        </tbody>


                                        <tfoot>
                                            <tr>
                                                <th style="text-align:center"></th>
                                                <th style="text-align:left"></th>
                                                <th style="text-align:center"></th>
                                                <th style="text-align:center"></th>
                                                <th style="text-align:center"></th>
                                                <th style="text-align:center"></th>
                                                <th style="text-align:center"></th>
                                                <th style="text-align:center"></th>

                                                <th style="text-align:right"><?php echo nominal($get_jumlah_barang);  ?></th>
                                                <th style="text-align:right"></th>
                                                <th style="text-align:right">
                                                    <?php
                                                    // echo nominal($get_total_harga); 
                                                    echo number_format($get_total_harga, 2, ',', '.');
                                                    ?>
                                                </th>

                                            </tr>
                                        </tfoot>



                                    </table>


                                <?php
                                }
                                ?>



                            </div>
                        </div>







                        <!-- <input type="hidden" name="id" value="<?php //echo $id; 
                                                                    ?>" /> -->



                        <!-- <button type="submit" class="btn btn-primary"><?php //echo $button 
                                                                            ?></button> -->
                        <button type="button" class="btn btn-default" id="btn-kembali-halaman-penjualan">Kembali ke Halaman Data Penjualan</button>
                        <?php
                        if (isset($uuid_penjualan)) {
                        ?>

                            <a href="<?php echo site_url('tbl_penjualan/cetak_penjualan_per_uuid_penjualan/' . $uuid_penjualan) ?>" class="btn btn-primary" target="_blank">Cetak Penjualan</a>

                        <?php
                        }
                        ?>

                        <!-- <a href="<?php //echo site_url('tbl_penjualan') 
                                        ?>" class="btn btn-default">Cancel</a> -->
                        <!-- </form> -->


                    </div>

                    <!-- /.card-body -->
                </div>

            </div>

        </div>
    </section>
</div>




<!-- /.modal -->

<div class="modal fade modal-pilih-barang-penjualan" id="modal-xl" tabindex="-1">
    <div class="modal-dialog modal-pilih-barang-wide">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Pilih Barang <small class="text-muted" id="modal-pilih-barang-bulan-label">(Stok total_10 sesuai bulan Tgl Jual)</small></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-pilih-barang-table-wrap card-body p-0">
                    <div id="modal-pilih-barang-loading" class="penjualan-stock-loading d-none" role="status" aria-live="polite">
                        <span class="penjualan-stock-loading-spinner"></span>
                        <span>Memuat data persediaan...</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2 px-2 pt-2">
                        <div class="d-flex align-items-center flex-wrap">
                            <label for="filter-bulan-persediaan-penjualan" class="mb-0 mr-2">Bulan persediaan (sesuai Tgl Jual):</label>
                            <input type="month" id="filter-bulan-persediaan-penjualan" class="form-control form-control-sm mr-3" style="width:180px" disabled>
                            <small class="text-muted" id="modal-pilih-barang-cache-status">Stok mengikuti bulan dan tahun pada Tgl Jual.</small>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="btn-refresh-pilih-barang">
                            <i class="fas fa-sync-alt"></i> Refresh data terbaru
                        </button>
                    </div>

                    <table id="table-pilih-barang-penjualan" class="display nowrap table table-bordered table-sm" style="width:100%">
                        <!-- <table id="example" class="display nowrap" style="width:100%"> -->
                        <thead>
                            <tr>
                                <th style="text-align:center">No</th>
                                <th style="text-align:center">Pilih</th>
                                <th style="text-align:center">Bulan Persediaan</th>
                                <th style="text-align:center">Tanggal beli</th>
                                <th style="text-align:center">SPOP</th>
                                <th style="text-align:center">Kode Barang</th>
                                <th style="text-align:center">Nama barang</th>
                                <th style="text-align:right">Harga satuan</th>
                                <th style="text-align:right">satuan</th>
                                <th style="text-align:center">Sisa Stock</th>
                                <th style="text-align:left">Pilih</th>
                                <th class="d-none">Kode scan</th>
                                <th class="d-none">ID persediaan</th>

                            </tr>
                        </thead>
                        <tbody id="tbody-pilih-barang-penjualan">
                        </tbody>



                    </table>
                </div>
                <div id="container-modal-pilih-barang-nested"></div>

            </div>

        </div>
    </div>
</div>

<!-- /.modal -->

<!-- ============== -->




<?php

if (isset($data_penjualan_per_uuid_penjualan) && is_array($data_penjualan_per_uuid_penjualan)) {
foreach ($data_penjualan_per_uuid_penjualan as $list_data) {
?>
    <!-- MODAL EXTRA LARGE UPDATE PER ID -->
    <form action="<?php echo $action_ubah_group_penjualan; ?>" method="post" class="penjualan-form-ubah-barang">
        <input type="hidden" name="uuid_penjualan" value="<?php echo htmlspecialchars($uuid_penjualan, ENT_QUOTES, 'UTF-8'); ?>">
        <?php foreach ($list_data->group_ids as $group_id) { ?>
            <input type="hidden" name="group_ids[]" value="<?php echo (int) $group_id; ?>">
        <?php } ?>
        <div class="modal fade" id="modal-xl-input-barang_<?php echo $list_data->id ?>">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Update Kelompok Barang</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <?php
                    $row_data_barang_jual = $list_data;
                    $id_persediaan_barang = (int) $list_data->id_persediaan_barang;
                    $penjualan_kolom_unit_modal = penjualan_resolve_kolom_persediaan_unit($this, isset($uuid_unit) ? $uuid_unit : '');
                    $row_persediaan = null;

                    if ($id_persediaan_barang > 0 && !empty($Data_stock)) {
                        foreach ($Data_stock as $stock_row) {
                            if ((int) $stock_row->id === $id_persediaan_barang) {
                                $row_persediaan = $stock_row;
                                break;
                            }
                        }
                    }
                    if ($row_persediaan === null && $id_persediaan_barang > 0) {
                        $row_persediaan = $this->Persediaan_model->get_by_id($id_persediaan_barang);
                    }
                    if ($row_persediaan === null && !empty($list_data->uuid_persediaan)) {
                        $row_persediaan = $this->Persediaan_model->get_by_uuid_persediaan($list_data->uuid_persediaan);
                    }

                    $jumlah_jual_saat_ini = (int) $row_data_barang_jual->jumlah;
                    if ($row_persediaan !== null) {
                        $Get_stock_di_persediaan = penjualan_get_sisa_stock_penjualan($row_persediaan, $penjualan_kolom_unit_modal) + $jumlah_jual_saat_ini;
                    } else {
                        $Get_stock_di_persediaan = max($jumlah_jual_saat_ini, 1);
                    }
                    if ($Get_stock_di_persediaan < 1) {
                        $Get_stock_di_persediaan = max($jumlah_jual_saat_ini, 1);
                    }
                    ?>

                    <div class="modal-body">

                        <div class="form-group">
                            <div class="row">
                                <div class="col-12">
                                    <label for="konsumen_nama">Barang</label>
                                    <input type="text" class="form-control" rows="3" name="nama_barang" id="nama_barang" placeholder="nama_barang" value="<?php echo $row_data_barang_jual->nama_barang ?>" disabled>
                                </div>
                            </div>



                            <div class="row">
                                <div class="col-4">
                                    <label for="harga_satuan_<?php echo (int) $row_data_barang_jual->id; ?>">Harga Satuan Jual</label>
                                    <!-- <input type="text" class="form-control" rows="3" name="harga_satuan_beli" id="harga_satuan_beli" value="<?php // echo number_format($row_data_barang_jual->harga_satuan, 2, ',', '.'); 
                                                                                                                                                    ?>" placeholder="<?php // echo nominal($list_data->harga_satuan_persediaan);  echo number_format($list_data->harga_satuan_persediaan, 2, ',', '.'); 
                                                                                                                                                                        ?>"> -->
                                </div>
                                <div class="col-4">
                                    <label style="color:red" for="nmrkirim">Jumlah Maks= <?php echo $Get_stock_di_persediaan; ?></label>
                                </div>
                            </div>
                            <div class="row">


                                <div class="col-4">
                                    <?php
                                    $harga_awal_tampil_kasir = number_format($row_data_barang_jual->harga_satuan, 2, ',', '.');
                                    ?>
                                    <input type="text" class="form-control input-harga-satuan-ubah" id="harga_satuan_<?php echo (int) $row_data_barang_jual->id; ?>" name="harga_satuan" value="<?php echo $harga_awal_tampil_kasir; ?>" placeholder="<?php echo $harga_awal_tampil_kasir; ?>">
                                </div>
                                <div class="col-4">
                                    <!-- <input type="text" class="form-control" rows="3" name="jumlah" id="jumlah" min="1" max="5" placeholder="jumlah"> -->
                                    <input type="number" class="form-control" id="jumlah" name="jumlah" value="<?php echo $row_data_barang_jual->jumlah; ?>" min="1" max="<?php echo $Get_stock_di_persediaan ?>">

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
}
?>

<?php $this->load->view('anekadharma/tbl_penjualan/_penjualan_form_ubah_barang_js'); ?>





<style type="text/css">
    div.dataTables_wrapper {
        width: 100%;
        margin: 0 auto;
    }

    .modal-pilih-barang-table-wrap {
        position: relative;
        min-height: 230px;
    }

    .penjualan-stock-loading {
        position: absolute;
        inset: 0;
        z-index: 20;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 14px;
        color: #344054;
        font-weight: 600;
        background: rgba(255, 255, 255, .94);
        backdrop-filter: blur(3px);
    }

    .penjualan-stock-loading.d-none {
        display: none !important;
    }

    .penjualan-stock-loading-spinner {
        width: 52px;
        height: 52px;
        border: 4px solid #dbeafe;
        border-top-color: #2563eb;
        border-right-color: #7c3aed;
        border-radius: 50%;
        animation: penjualan-stock-spin .8s linear infinite;
        box-shadow: 0 0 22px rgba(37, 99, 235, .2);
    }

    @keyframes penjualan-stock-spin {
        to { transform: rotate(360deg); }
    }

    #table-pilih-barang-penjualan_processing {
        display: none !important;
    }
</style>

<script>
/* Inisialisasi setelah jQuery layout (AdminLTE) dimuat */
window.penjualanDtPilihBarang = null;
window.penjualanTablePilihBarangId = '#table-pilih-barang-penjualan';
window.penjualanPilihBarangCachePrefix = 'penjualan-pilih-barang-cache-v4:';
window.penjualanStockCacheById = {};
window.penjualanBulanPersediaanAktif = '';
window.penjualanPilihBarangConfig = {
    url: <?php echo json_encode(site_url('tbl_penjualan/list_persediaan_penjualan_ajax')); ?>,
    urlSimpanBarang: <?php echo json_encode(site_url('tbl_penjualan/create_action_simpan_barang/')); ?>,
    uuidPenjualan: <?php echo json_encode($uuid_penjualan); ?>
};

window.clearPenjualanPilihBarangCache = function() {
    try {
        var storage = window.localStorage;
        var keys = [];
        for (var i = 0; i < storage.length; i++) {
            var key = storage.key(i);
            if (key && key.indexOf(window.penjualanPilihBarangCachePrefix) === 0) {
                keys.push(key);
            }
        }
        for (var keyIndex = 0; keyIndex < keys.length; keyIndex++) {
            storage.removeItem(keys[keyIndex]);
        }
        return true;
    } catch (error) {
        console.warn('Cache persediaan tidak dapat dibersihkan:', error);
        return false;
    }
};

window.clearPenjualanPilihBarangFilters = function(table) {
    table = table || window.penjualanDtPilihBarang;
    if (!table) {
        return;
    }

    table.search('');
    table.columns().search('');
    $(table.table().container()).find('.dataTables_filter input').val('');
};

window.updatePenjualanPilihBarangRangeLabel = function(payload) {
    var month = payload && payload.bulanPersediaan ? payload.bulanPersediaan : '';
    var count = payload && payload.recordsTotal ? payload.recordsTotal : 0;
    var monthLabel = month;
    var monthMatch = String(month).match(/^(\d{4})-(\d{2})$/);
    if (monthMatch) {
        monthLabel = monthMatch[2] + '/' + monthMatch[1];
    }
    $('#modal-pilih-barang-bulan-label').text(
        '(Stok total_10 ' + monthLabel + ', ' + count + ' barang)'
    );
};

window.penjualanBulanDariTanggalJual = function(tanggalJual) {
    var match = String(tanggalJual || '').match(/^(\d{1,2})[-\/\.](\d{1,2})[-\/\.](\d{4})$/);
    if (!match) {
        return '';
    }
    return match[3] + '-' + ('0' + parseInt(match[2], 10)).slice(-2);
};

window.penjualanHitungTanggalAkhirPersediaan = function(tanggalJual, bulanPersediaan) {
    var saleDateMatch = String(tanggalJual || '').match(/^(\d{1,2})[-\/\.](\d{1,2})[-\/\.](\d{4})$/);
    var monthMatch = String(bulanPersediaan || '').match(/^(\d{4})-(0[1-9]|1[0-2])$/);
    if (!saleDateMatch || !monthMatch) {
        return '';
    }
    var saleDate = new Date(
        parseInt(saleDateMatch[3], 10),
        parseInt(saleDateMatch[2], 10) - 1,
        parseInt(saleDateMatch[1], 10)
    );
    if (isNaN(saleDate.getTime())
        || saleDate.getFullYear() !== parseInt(saleDateMatch[3], 10)
        || saleDate.getMonth() + 1 !== parseInt(saleDateMatch[2], 10)
        || saleDate.getDate() !== parseInt(saleDateMatch[1], 10)) {
        return '';
    }
    var monthEnd = new Date(parseInt(monthMatch[1], 10), parseInt(monthMatch[2], 10), 0);
    var effectiveEnd = saleDate < monthEnd ? saleDate : monthEnd;
    return effectiveEnd.getFullYear() + '-' +
        ('0' + (effectiveEnd.getMonth() + 1)).slice(-2) + '-' +
        ('0' + effectiveEnd.getDate()).slice(-2);
};

window.penjualanEscapeHtml = function(value) {
    return String(value == null ? '' : value).replace(/[&<>"']/g, function(character) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[character];
    });
};

window.openPenjualanPilihBarangModal = function(id) {
    var $ = window.jQuery;
    var item = window.penjualanStockCacheById[String(id)];
    if (!item || !item.sisa || item.sisa < 1) {
        penjualanAlertPesan('Stok tidak tersedia', 'Perbarui daftar persediaan sebelum memilih barang ini.', 'warning');
        return;
    }

    var modalId = 'modal-xl_1_' + parseInt(item.id, 10);
    var uuid = window.penjualanPilihBarangConfig.uuidPenjualan || 'new';
    var action = window.penjualanPilihBarangConfig.urlSimpanBarang + uuid + '/' + parseInt(item.id, 10);
    var nama = window.penjualanEscapeHtml(item.namabarang);
    var satuan = window.penjualanEscapeHtml(item.satuan);
    var harga = parseFloat(item.hpp) || 0;
    var hargaTampil = harga.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    var stok = Math.floor(parseFloat(item.sisa) || 0);
    var labelJumlah = 'Jumlah Maks= ' + stok;
    var labelUnit = '';
    if (window.penjualanPilihBarangConfig.labelUnit) {
        labelUnit = window.penjualanEscapeHtml(window.penjualanPilihBarangConfig.labelUnit);
        labelJumlah += ' | Unit ' + labelUnit + ': ' +
            Math.floor(parseFloat(item.nilai_unit || 0));
    }
    $('#' + modalId).remove();
    var modalHtml = '<div class="modal fade" id="' + modalId + '" tabindex="-1">' +
        '<div class="modal-dialog modal-lg modal-isi-jumlah-barang"><div class="modal-content">' +
        '<form class="form-simpan-jumlah-barang-penjualan" action="' + action + '" method="post">' +
        '<div class="modal-header"><h4 class="modal-title">Isi Jumlah Barang</h4>' +
        '<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>' +
        '<div class="modal-body"><div class="form-group"><label>Barang</label>' +
        '<input type="text" class="form-control" value="' + nama + '" disabled></div>' +
        '<div class="row"><div class="col-md-5 col-12"><div class="form-group mb-md-0">' +
        '<label>Harga Satuan</label><input type="text" class="form-control" name="harga_satuan_beli" value="' + hargaTampil + '">' +
        '</div></div><div class="col-md-7 col-12"><div class="form-group mb-0">' +
        '<label class="penjualan-label-info-jumlah d-block" for="jumlah_barang_' + item.id + '">' +
        window.penjualanEscapeHtml(labelJumlah) + '</label>' +
        '<input type="number" class="form-control" id="jumlah_barang_' + item.id + '" name="jumlah" min="1" max="' + stok + '" placeholder="Isi jumlah barang" required>' +
        '</div></div></div></div><div class="modal-footer justify-content-between">' +
        '<input type="hidden" name="ajax" value="1">' +
        '<input type="hidden" name="tgl_jual" value="' + window.penjualanEscapeHtml($('#input_tgl_jual_penjualan').val()) + '">' +
        '<input type="hidden" name="bulan_persediaan" value="' + window.penjualanEscapeHtml($('#filter-bulan-persediaan-penjualan').val()) + '">' +
        '<input type="hidden" name="uuid_unit" value="' + window.penjualanEscapeHtml($('#uuid_unit').val()) + '">' +
        '<input type="hidden" name="uuid_konsumen" value="' + window.penjualanEscapeHtml($('#uuid_konsumen').val()) + '">' +
        '<input type="hidden" name="uuid_persediaan" value="' + window.penjualanEscapeHtml(item.uuid_persediaan) + '">' +
        '<input type="hidden" name="id_persediaan_barang" value="' + parseInt(item.id, 10) + '">' +
        '<input type="hidden" name="uuid_penjualan" value="' + window.penjualanEscapeHtml(uuid) + '">' +
        '<input type="hidden" name="uuid_penjualan_proses" value="' + window.penjualanEscapeHtml(uuid) + '">' +
        '<input type="hidden" name="nmrpesan" value="' + window.penjualanEscapeHtml($('#nmrpesan').val()) + '">' +
        '<input type="hidden" name="nmrkirim" value="' + window.penjualanEscapeHtml($('#nmrkirim').val()) + '">' +
        '<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>' +
        '<button type="submit" class="btn btn-primary btn-simpan-jumlah-barang">SIMPAN</button>' +
        '</div></form></div></div></div>';
    $('body').append(modalHtml);
    $('#' + modalId).modal('show');
};

window.destroyDataTablePilihBarang = function() {
    var $ = window.jQuery;
    if (!$ || !$.fn.DataTable) {
        return;
    }
    var $table = $(window.penjualanTablePilihBarangId);
    if ($table.length && $.fn.DataTable.isDataTable($table)) {
        try {
            $table.DataTable().clear().destroy();
        } catch (e1) {
            try {
                $table.DataTable().destroy();
            } catch (e2) {}
        }
    }
    window.penjualanDtPilihBarang = null;
};

window.hitungScrollYPilihBarangPenjualan = function() {
    var $modal = $('#modal-xl.modal-pilih-barang-penjualan');
    if (!$modal.length) {
        return Math.max(360, Math.floor(window.innerHeight * 0.62));
    }
    var tinggiModal = $modal.find('.modal-dialog').innerHeight() || (window.innerHeight - Math.round(2 * 37.8));
    var headerH = $modal.find('.modal-header').outerHeight(true) || 52;
    var toolH = 72;
    var footDt = 56;
    return Math.max(340, Math.floor(tinggiModal - headerH - toolH - footDt - 18));
};

window.initDataTablePilihBarang = function(onReady, onFinish) {
    var $ = window.jQuery;
    if (!$ || !$.fn.DataTable) {
        $('#modal-pilih-barang-loading').addClass('d-none');
        penjualanAlertPesan('Gagal memuat data', 'Library DataTables belum siap.', 'error');
        if (typeof onFinish === 'function') {
            onFinish();
        }
        return;
    }
    window.destroyDataTablePilihBarang();
    var $table = $(window.penjualanTablePilihBarangId);
    if (!$table.length) {
        $('#modal-pilih-barang-loading').addClass('d-none');
        penjualanAlertPesan('Gagal memuat data', 'Tabel pilih barang tidak ditemukan.', 'error');
        if (typeof onFinish === 'function') {
            onFinish();
        }
        return;
    }
    try {
        if (!$table.data('penjualan-loading-bound')) {
            $table.on('processing.dt', function(event, settings, processing) {
                $('#modal-pilih-barang-loading').toggleClass('d-none', !processing);
            });
            $table.data('penjualan-loading-bound', true);
        }
        window.penjualanDtPilihBarang = $table.DataTable({
            scrollY: window.hitungScrollYPilihBarangPenjualan(),
            scrollX: true,
            scrollCollapse: true,
            destroy: true,
            processing: true,
            serverSide: false,
            paging: true,
            searching: true,
            lengthChange: true,
            info: true,
            autoWidth: false,
            order: [[6, 'asc'], [2, 'asc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            dom: '<"row align-items-center mb-2"<"col-sm-6"l><"col-sm-6"f>>rt<"row mt-2"<"col-sm-5"i><"col-sm-7"p>>',
            ajax: function(data, callback) {
                data.tgl_jual = $('#input_tgl_jual_penjualan').val() || '';
                data.bulan_persediaan = $('#filter-bulan-persediaan-penjualan').val() || '';
                data.tanggal_akhir_persediaan = window.penjualanHitungTanggalAkhirPersediaan(
                    data.tgl_jual,
                    data.bulan_persediaan
                );
                if (data.bulan_persediaan < '2026-01') {
                    var oldDateMessage = 'Tidak ada persediaan sebelum 1 Januari 2026. Silakan pilih bulan mulai Januari 2026.';
                    callback({
                        draw: data.draw,
                        recordsTotal: 0,
                        recordsFiltered: 0,
                        data: []
                    });
                    $('#modal-pilih-barang-cache-status').text(oldDateMessage);
                    $('#modal-pilih-barang-loading').addClass('d-none');
                    penjualanAlertPesan('Bulan persediaan tidak tersedia', oldDateMessage, 'warning');
                    return;
                }
                if (!data.tanggal_akhir_persediaan) {
                    var invalidDateMessage = 'Bulan persediaan atau tanggal input penjualan tidak valid.';
                    callback({
                        draw: data.draw,
                        recordsTotal: 0,
                        recordsFiltered: 0,
                        data: []
                    });
                    $('#modal-pilih-barang-cache-status').text(invalidDateMessage);
                    $('#modal-pilih-barang-loading').addClass('d-none');
                    penjualanAlertPesan('Tanggal tidak valid', invalidDateMessage, 'warning');
                    return;
                }

                window.penjualanForceRefreshPilihBarang = false;
                $('#modal-pilih-barang-cache-status').text('Mengambil data terbaru langsung dari tabel persediaan...');
                data.all_records = 1;
                data.search = { value: '', regex: false };
                data.start = 0;
                data.length = -1;
                data.uuid_penjualan = window.penjualanPilihBarangConfig.uuidPenjualan;
                data.uuid_unit = $('#uuid_unit').val() || '';
                data.uuid_konsumen = $('#uuid_konsumen').val() || '';
                data.nmrpesan = $('#nmrpesan').val() || '';
                data.nmrkirim = $('#nmrkirim').val() || '';
                $.ajax({
                    url: window.penjualanPilihBarangConfig.url,
                    type: 'POST',
                    dataType: 'json',
                    data: data
                }).done(function(json) {
                    if (!json || json.error) {
                        $('#modal-pilih-barang-loading').addClass('d-none');
                        window.penjualanForceRefreshPilihBarangDone = false;
                        var errorPayload = json || {};
                        errorPayload.draw = data.draw;
                        errorPayload.recordsTotal = errorPayload.recordsTotal || 0;
                        errorPayload.recordsFiltered = errorPayload.recordsFiltered || 0;
                        errorPayload.data = errorPayload.data || [];
                        callback(errorPayload);
                        var oldDateNotice = errorPayload.error &&
                            errorPayload.error.indexOf('Tidak ada persediaan sebelum 1 Januari 2026') === 0;
                        penjualanAlertPesan(
                            oldDateNotice ? 'Bulan persediaan tidak tersedia' : 'Gagal memuat data',
                            errorPayload.error || 'Tidak dapat memuat daftar persediaan.',
                            oldDateNotice ? 'warning' : 'error'
                        );
                        return;
                    }
                    window.penjualanStockCacheById = json.stockData || {};
                    $('#container-modal-pilih-barang-nested').empty();
                    $('#modal-pilih-barang-cache-status').text(
                        'Menampilkan nilai total_10 dari persediaan dengan bulan dan tahun yang sama dengan Tgl Jual.'
                    );
                    window.updatePenjualanPilihBarangRangeLabel(json);
                    json.draw = data.draw;
                    callback(json);
                    if (window.penjualanForceRefreshPilihBarangDone) {
                        window.penjualanForceRefreshPilihBarangDone = false;
                        penjualanAlertPesan('Data diperbarui', 'Daftar persediaan terbaru sudah dimuat.', 'success', 2000);
                    }
                }).fail(function(xhr) {
                    $('#modal-pilih-barang-loading').addClass('d-none');
                    var message = 'Tidak dapat memuat daftar persediaan.';
                    if (xhr && xhr.responseJSON && xhr.responseJSON.error) {
                        message = xhr.responseJSON.error;
                    }
                    window.penjualanForceRefreshPilihBarangDone = false;
                    var oldDateNotice = message.indexOf('Tidak ada persediaan sebelum 1 Januari 2026') === 0;
                    penjualanAlertPesan(
                        oldDateNotice ? 'Bulan persediaan tidak tersedia' : 'Gagal memuat data',
                        message,
                        oldDateNotice ? 'warning' : 'error'
                    );
                    $('#modal-pilih-barang-cache-status').text('Gagal memuat data terbaru dari server.');
                    callback({
                        draw: data.draw,
                        recordsTotal: 0,
                        recordsFiltered: 0,
                        data: [],
                        error: message
                    });
                    if (typeof onFinish === 'function') {
                        onFinish();
                    }
                }
                );
            },
            columns: [
                { data: 0, orderable: false, searchable: false, className: 'text-center' },
                { data: 1, orderable: false, searchable: false, className: 'text-center' },
                {
                    data: 2,
                    render: function(data, type) {
                        if (type === 'sort' || type === 'type') {
                            var match = String(data || '').match(/data-order="([^"]*)"/);
                            return match ? match[1] : '';
                        }
                        if (type === 'filter') {
                            return $('<div>').html(data || '').text();
                        }
                        return data;
                    }
                },
                {
                    data: 3,
                    render: function(data, type) {
                        if (type === 'sort' || type === 'type') {
                            var match = String(data || '').match(/data-order="([^"]*)"/);
                            return match ? match[1] : '';
                        }
                        if (type === 'filter') {
                            return $('<div>').html(data || '').text();
                        }
                        return data;
                    }
                },
                { data: 4 },
                { data: 5 },
                { data: 6 },
                { data: 7, className: 'text-right' },
                { data: 8 },
                { data: 9, className: 'text-right' },
                { data: 10, orderable: false, searchable: false, className: 'text-center' },
                { data: 11, orderable: false, searchable: true, visible: false },
                { data: 12, orderable: false, searchable: true, visible: false }
            ],
            language: {
                processing: 'Memuat...',
                search: 'Cari:',
                searchPlaceholder: 'Nama barang, kode, SPOP, kategori...',
                lengthMenu: 'Tampil _MENU_ baris',
                info: 'Baris _START_–_END_ dari _TOTAL_ barang',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(filter dari _MAX_ barang)',
                zeroRecords: 'Tidak ada barang yang cocok',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: '›',
                    previous: '‹'
                }
            },
            initComplete: function(settings, json) {
                $('#modal-pilih-barang-loading').addClass('d-none');
                if (json && json.error) {
                    penjualanAlertPesan('Gagal memuat data', json.error, 'error');
                } else {
                    window.updatePenjualanPilihBarangRangeLabel(json);
                    if (typeof Swal !== 'undefined' && !window.penjualanPilihBarangScanSearch) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Data siap',
                            text: 'Daftar barang berhasil dimuat dan siap dipilih.',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: true,
                            confirmButtonText: 'OK'
                        });
                    }
                    if (typeof onReady === 'function') {
                        onReady(json);
                    }
                    if (typeof window.penjualanApplyPendingBarcodeSearch === 'function') {
                        window.penjualanApplyPendingBarcodeSearch();
                    }
                }
                if (typeof onFinish === 'function') {
                    onFinish();
                }
            }
        });
    } catch (errDt) {
        console.error('DataTable pilih barang:', errDt);
        $('#modal-pilih-barang-loading').addClass('d-none');
        penjualanAlertPesan('Gagal memuat data', 'DataTable persediaan tidak dapat diinisialisasi.', 'error');
        if (typeof onFinish === 'function') {
            onFinish();
        }
    }
};

window.sesuaikanDataTablePilihBarang = function() {
    if (!window.penjualanDtPilihBarang) {
        window.initDataTablePilihBarang();
        return;
    }
    try {
        var y = window.hitungScrollYPilihBarangPenjualan();
        window.penjualanDtPilihBarang.columns.adjust();
        if (window.penjualanDtPilihBarang.settings()[0].oScroll) {
            $(window.penjualanDtPilihBarang.table().container())
                .find('div.dataTables_scrollBody')
                .css({ 'max-height': y + 'px', 'height': y + 'px', 'overflow': 'auto' });
        }
        window.penjualanDtPilihBarang.draw(false);
    } catch (eAdj) {
        console.warn('Sesuaikan DataTable pilih barang:', eAdj);
    }
};

function penjualanAlertPesan(judul, pesan, icon, timer) {
    if (typeof Swal !== 'undefined') {
        var options = { icon: icon || 'info', title: judul, text: pesan };
        if (timer > 0) {
            options.timer = timer;
            options.timerProgressBar = true;
            options.showConfirmButton = true;
            options.confirmButtonText = 'OK';
        }
        Swal.fire(options);
    } else {
        alert(judul + (pesan ? '\n' + pesan : ''));
    }
}

function penjualanInitInputBarangScript() {
    var $ = window.jQuery;
    if (!$) {
        setTimeout(penjualanInitInputBarangScript, 80);
        return;
    }

(function($) {
    var cfg = {
        urlListPersediaan: <?php echo json_encode(site_url('tbl_penjualan/list_persediaan_penjualan_ajax')); ?>,
        urlUbahDetailNomorKirim: <?php echo json_encode($action_ubah_detail_nomor_kirim); ?>,
        urlKasirPenjualan: <?php echo json_encode($uuid_penjualan !== '' ? site_url('tbl_penjualan/kasir_penjualan/' . $uuid_penjualan) : site_url('tbl_penjualan')); ?>,
        bulanKeyAwal: <?php echo json_encode($penjualan_bulan_key); ?>,
        bulanLabelAwal: <?php echo json_encode(isset($filter_bulan_penjualan['bulan_label']) ? $filter_bulan_penjualan['bulan_label'] : ''); ?>,
        listBulanKey: <?php echo json_encode(isset($penjualan_list_bulan_key) ? $penjualan_list_bulan_key : ''); ?>,
        listBulanLabel: <?php echo json_encode(isset($penjualan_list_bulan_label) ? $penjualan_list_bulan_label : ''); ?>,
        redirectListBase: <?php echo json_encode(site_url('tbl_penjualan')); ?>,
        jumlahBarang: <?php echo (int) $jumlah_barang_penjualan; ?>,
        uuidPenjualan: <?php echo json_encode($uuid_penjualan); ?>
    };

    var tglJualTimer = null;
    var tglJualBulanKey = cfg.bulanKeyAwal;
    var tglJualNilaiAktif = '';
    var sedangBlokirBulan = false;

    function getInputTglJual() {
        var $el = $('#input_tgl_jual_penjualan');
        if ($el.length) {
            return $el;
        }
        return $('#form_update_nmrkirim input[name="tgl_jual"]').first();
    }

    function getTglJualVal() {
        return $.trim(getInputTglJual().val() || '');
    }

    function parseBulanKey(tglStr) {
        var p = tglStr.split(/[-\/\.]/);
        if (p.length === 3) {
            var d = parseInt(p[0], 10), m = parseInt(p[1], 10), y = parseInt(p[2], 10);
            if (y < 100) {
                y += 2000;
            }
            if (m >= 1 && m <= 12 && d >= 1 && d <= 31) {
                return y + '-' + ('0' + m).slice(-2);
            }
        }
        return '';
    }

    function bulanLabelFromKey(bulanKey) {
        var parts = String(bulanKey || '').split('-');
        if (parts.length === 2) {
            return parts[1] + '/' + parts[0];
        }
        return bulanKey || '';
    }

    function buildRedirectListUrlDariTglJual(tglStr) {
        var bulanKey = parseBulanKey(tglStr);
        if (!bulanKey) {
            return cfg.redirectListBase;
        }
        var parts = bulanKey.split('-');
        var y = parseInt(parts[0], 10);
        var m = parseInt(parts[1], 10);
        var lastDay = new Date(y, m, 0).getDate();
        var awal = '1-' + m + '-' + y;
        var akhir = lastDay + '-' + m + '-' + y;
        return cfg.redirectListBase
            + '?tgl_awal=' + encodeURIComponent(awal)
            + '&tgl_akhir=' + encodeURIComponent(akhir);
    }

    function navigasiKembaliKeHalamanPenjualan() {
        var tgl = getTglJualVal();
        var url = buildRedirectListUrlDariTglJual(tgl);
        var bulanInput = parseBulanKey(tgl);
        var bulanList = cfg.listBulanKey || '';

        if (bulanList && bulanInput && bulanInput !== bulanList) {
            var labelList = cfg.listBulanLabel || bulanLabelFromKey(bulanList);
            var labelInput = bulanLabelFromKey(bulanInput);
            var pesan = 'Bekerja di halaman penjualan bulan <strong>' + labelList + '</strong>, '
                + 'tetapi input data penjualan pada bulan <strong>' + labelInput + '</strong>.<br><br>'
                + 'Data penjualan akan ditampilkan sesuai bulan Tgl Jual (<strong>' + labelInput + '</strong>). Lanjutkan?';
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perbedaan bulan penjualan',
                    html: pesan,
                    showCancelButton: true,
                    confirmButtonText: 'OK, tampilkan data',
                    cancelButtonText: 'Batal'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
                return;
            }
            if (!confirm('Bulan halaman penjualan (' + labelList + ') berbeda dengan Tgl Jual (' + labelInput + '). Lanjutkan?')) {
                return;
            }
        }

        window.location.href = url;
    }

    function syncReloadFormFields() {
        $('#reload_penjualan_tgl_jual').val(getTglJualVal());
        $('#reload_penjualan_uuid_unit').val($('#form_update_nmrkirim select[name="uuid_unit"]').val() || '');
        $('#reload_penjualan_uuid_konsumen').val($('#form_update_nmrkirim select[name="uuid_konsumen"]').val() || '');
        $('#reload_penjualan_nmrpesan').val($('#form_update_nmrkirim #nmrpesan').val() || '');
        $('#reload_penjualan_nmrkirim').val($('#form_update_nmrkirim #nmrkirim').val() || '');
    }

    function prepareFormUpdateNmrkirimForSubmit() {
        var $form = $('#form_update_nmrkirim');
        if (!$form.length) {
            return;
        }

        $form.find('select.select2').each(function() {
            var $sel = $(this);
            if ($sel.data('select2')) {
                var val = $sel.val();
                if (val !== null && val !== undefined) {
                    $sel.val(val);
                }
            }
        });

        var $tgl = getInputTglJual();
        if ($tgl.length) {
            $tgl.prop('disabled', false).prop('readonly', false);
            if (!$tgl.val()) {
                $tgl.val(tglJualNilaiAktif || '');
            }
        }
    }

    function simpanDetailNomorKirimPenjualan() {
        var $form = $('#form_update_nmrkirim');
        if (!$form.length) {
            return;
        }

        prepareFormUpdateNmrkirimForSubmit();

        var kirimBaru = $.trim($('#form_update_nmrkirim #nmrkirim').val() || '');
        var kirimAwal = $.trim($('#form_update_nmrkirim #nmrkirim_proses').val() || '');
        if (kirimBaru !== kirimAwal) {
            var text = 'Nomor Kirim terjadi PERBEDAAN:\n\nNomor Kirim awal: ' + kirimAwal
                + '\nNomor Kirim baru: ' + kirimBaru
                + '\n\nApakah tetap diproses PERUBAHAN Nomor Kirim?';
            if (!confirm(text)) {
                return;
            }
        }

        var $btn = $('#btn-simpan-detail-nmrkirim');
        $btn.prop('disabled', true);

        $.ajax({
            url: cfg.urlUbahDetailNomorKirim,
            type: 'POST',
            dataType: 'json',
            data: $form.serialize()
        }).done(function(res) {
            if (res && res.ok) {
                window.location.href = (res.redirect || cfg.urlKasirPenjualan);
                return;
            }
            penjualanAlertPesan('Gagal menyimpan', (res && res.message) ? res.message : 'Perubahan tidak dapat disimpan.', 'error');
            $btn.prop('disabled', false);
        }).fail(function(xhr) {
            var msg = 'Tidak dapat menyimpan perubahan detail penjualan.';
            if (xhr && xhr.responseText) {
                try {
                    var parsed = JSON.parse(xhr.responseText);
                    if (parsed && parsed.message) {
                        msg = parsed.message;
                    }
                } catch (ignoreJson) {
                    if (xhr.status === 303 || xhr.status === 302) {
                        window.location.href = cfg.urlKasirPenjualan;
                        return;
                    }
                }
            }
            penjualanAlertPesan('Gagal menyimpan', msg, 'error');
            $btn.prop('disabled', false);
        });
    }

    function submitReloadHalaman() {
        syncReloadFormFields();
        $('#form-reload-penjualan-inisiasi').submit();
    }

    function muatModalPilihBarang(callback, onFinish) {
        var tgl = getTglJualVal();
        if (!tgl) {
            penjualanAlertPesan('Tgl Jual belum diisi', 'Isi tanggal jual terlebih dahulu.', 'warning');
            if (typeof onFinish === 'function') {
                onFinish();
            }
            return;
        }

        var bulanJual = window.penjualanBulanDariTanggalJual(tgl);
        var $bulanPersediaan = $('#filter-bulan-persediaan-penjualan');
        if (bulanJual) {
            $bulanPersediaan.attr('max', bulanJual);
        }
        if (!bulanJual) {
            penjualanAlertPesan('Tanggal tidak valid', 'Pilih Tgl Jual yang valid sebelum mencari barang.', 'warning');
            if (typeof onFinish === 'function') {
                onFinish();
            }
            return;
        }
        $bulanPersediaan.val(bulanJual).prop('disabled', true);
        window.penjualanBulanPersediaanAktif = $bulanPersediaan.val();

        $('#modal-pilih-barang-loading').removeClass('d-none');
        window.destroyDataTablePilihBarang();
        tglJualNilaiAktif = tgl;
        window.initDataTablePilihBarang(callback, onFinish);
    }

    function getPickerTglJual() {
        return $('#dt_tgl_jual_penjualan');
    }

    function initDatepickerTglJualPenjualan() {
        var $picker = getPickerTglJual();
        if (!$picker.length) {
            return;
        }
        if ($picker.data('DateTimePicker')) {
            return;
        }
        $picker.datetimepicker({
            format: 'D-M-YYYY',
            useCurrent: false,
            widgetPositioning: {
                vertical: 'bottom'
            }
        });
    }

    function revertTglJualPicker() {
        getInputTglJual().val(tglJualNilaiAktif);
        var $picker = getPickerTglJual();
        if ($picker.length && $picker.data('DateTimePicker') && typeof moment !== 'undefined') {
            var m = moment(tglJualNilaiAktif, 'D-M-YYYY', true);
            if (!m.isValid()) {
                m = moment(tglJualNilaiAktif, 'DD-MM-YYYY', true);
            }
            if (m.isValid()) {
                $picker.datetimepicker('date', m);
            }
        }
    }

    function tampilkanBlokirUbahBulan() {
        var labelBulan = cfg.bulanLabelAwal || tglJualBulanKey;
        var pesan = 'Tidak boleh mengubah Tgl Jual ke bulan lain karena sudah ada data barang penjualan pada bulan <strong>' + labelBulan + '</strong>.<br><br>' +
            'Data persediaan berbeda per bulan dan transaksi penjualan harus sesuai bulan persediaan yang dipakai.<br><br>' +
            'Hapus semua barang di Detail Barang terlebih dahulu jika ingin bertransaksi di bulan lain.';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Tgl Jual tidak dapat diubah',
                html: pesan
            });
        } else {
            alert('Tidak boleh mengubah Tgl Jual ke bulan lain karena sudah ada data barang penjualan pada bulan ini.');
        }
    }

    function setKunciTglJual(terkunci) {
        var $input = getInputTglJual();
        var $picker = getPickerTglJual();
        $input.prop('readonly', !!terkunci);
        if ($picker.length && $picker.data('DateTimePicker')) {
            if (!terkunci) {
                $picker.datetimepicker('enable');
            }
        }
        $picker.find('[data-toggle="datetimepicker"]').css('pointer-events', terkunci ? 'none' : '');
    }

    function onTglJualBerubah() {
        if (sedangBlokirBulan) {
            return;
        }
        var tglBaru = getTglJualVal();
        if (!tglBaru) {
            return;
        }
        var bulanKeyBaru = parseBulanKey(tglBaru);
        if (!bulanKeyBaru || bulanKeyBaru === tglJualBulanKey) {
            return;
        }

        if (cfg.jumlahBarang > 0) {
            sedangBlokirBulan = true;
            revertTglJualPicker();
            tampilkanBlokirUbahBulan();
            setTimeout(function() {
                sedangBlokirBulan = false;
            }, 300);
            return;
        }

        tglJualBulanKey = bulanKeyBaru;
        tglJualNilaiAktif = tglBaru;
    }

    function initPenjualanInputBarang() {
        initDatepickerTglJualPenjualan();
        tglJualNilaiAktif = getTglJualVal();
        getInputTglJual().off('change.penjualanTgl hide.penjualanTgl')
            .on('change.datetimepicker.penjualanTgl hide.datetimepicker.penjualanTgl change.penjualanTgl', function() {
                clearTimeout(tglJualTimer);
                tglJualTimer = setTimeout(onTglJualBerubah, 400);
            });
        getPickerTglJual().off('change.datetimepicker.penjualanTglDp hide.datetimepicker.penjualanTglDp')
            .on('change.datetimepicker.penjualanTglDp hide.datetimepicker.penjualanTglDp', function() {
                clearTimeout(tglJualTimer);
                tglJualTimer = setTimeout(onTglJualBerubah, 400);
            });

        if (cfg.jumlahBarang > 0) {
            setKunciTglJual(true);
        }

        $(document).off('click.penjualanSimpanDetail', '#btn-simpan-detail-nmrkirim')
            .on('click.penjualanSimpanDetail', '#btn-simpan-detail-nmrkirim', function(e) {
                e.preventDefault();
                simpanDetailNomorKirimPenjualan();
            });
    }

    $('#modal-xl.modal-pilih-barang-penjualan').on('shown.bs.modal', function() {
        setTimeout(function() {
            window.sesuaikanDataTablePilihBarang();
        }, 60);
    });

    $(document).on('change', '#filter-bulan-persediaan-penjualan', function() {
        var $picker = $(this);
        var bulanBaru = $.trim($picker.val() || '');
        var bulanJual = window.penjualanBulanDariTanggalJual(getTglJualVal());
        if (!/^\d{4}-(0[1-9]|1[0-2])$/.test(bulanBaru)) {
            return;
        }
        if (bulanJual && bulanBaru !== bulanJual) {
            penjualanAlertPesan(
                'Bulan persediaan mengikuti Tgl Jual',
                'Data persediaan hanya ditampilkan untuk bulan dan tahun Tgl Jual yang dipilih.',
                'warning'
            );
            $picker.val(bulanJual);
            return;
        }
        if (bulanBaru < '2026-01') {
            var pesanTanggalLama = 'Tidak ada persediaan sebelum 1 Januari 2026. Silakan pilih bulan mulai Januari 2026.';
            penjualanAlertPesan('Bulan persediaan tidak tersedia', pesanTanggalLama, 'warning');
            $picker.val(window.penjualanBulanPersediaanAktif || bulanJual || '2026-01');
            return;
        }
        if (bulanBaru === window.penjualanBulanPersediaanAktif) {
            return;
        }
        window.penjualanBulanPersediaanAktif = bulanBaru;
        $('#modal-pilih-barang-loading').removeClass('d-none');
        if (window.penjualanDtPilihBarang) {
            window.penjualanDtPilihBarang.ajax.reload(null, true);
        } else {
            window.initDataTablePilihBarang();
        }
    });

    $(document).on('click', '#btn-refresh-pilih-barang', function() {
        var $button = $(this);
        if ($button.prop('disabled')) {
            return;
        }
        window.clearPenjualanPilihBarangCache();
        window.penjualanForceRefreshPilihBarang = true;
        window.penjualanForceRefreshPilihBarangDone = true;
        window.clearPenjualanPilihBarangFilters();
        $button.prop('disabled', true);
        $('#modal-pilih-barang-loading').removeClass('d-none');
        if (window.penjualanDtPilihBarang) {
            window.penjualanDtPilihBarang.ajax.reload(function() {
                $button.prop('disabled', false);
            }, true);
        } else {
            window.initDataTablePilihBarang(null, function() {
                $button.prop('disabled', false);
            });
        }
    });

    $(document).on('click', '#table-pilih-barang-penjualan .btn-pilih-barang-penjualan', function() {
        window.openPenjualanPilihBarangModal($(this).attr('data-id'));
    });

    // Nested modal "Isi Jumlah" dipindah ke body agar submit & fokus tidak tertahan parent modal
    $(document).on('show.bs.modal', '#container-modal-pilih-barang-nested .modal', function() {
        var $m = $(this);
        if (!$m.parent().is('body')) {
            $m.appendTo('body');
        }
    });

    $(window).on('resize.penjualanPilihBarang', function() {
        if ($('#modal-xl.modal-pilih-barang-penjualan').hasClass('show')) {
            window.sesuaikanDataTablePilihBarang();
        }
    });

    $(document).on('click', '#btn-input-detail-barang-penjualan', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $btn = $(this);
        if ($btn.prop('disabled')) {
            return;
        }

        var tgl = getTglJualVal();
        if (!tgl) {
            penjualanAlertPesan('Tgl Jual belum diisi', 'Isi tanggal jual terlebih dahulu.', 'warning');
            return;
        }

        $btn.prop('disabled', true);
        $('#modal-pilih-barang-loading').removeClass('d-none');
        $('#modal-xl').modal('show');

        muatModalPilihBarang(function() {
            /* data sudah dimuat di dalam modal */
        }, function() {
            $btn.prop('disabled', false);
        });
    });

    // Simpan jumlah barang via AJAX: tutup modal → animasi proses → sukses → reload kasir
    $(document).on('submit', '.form-simpan-jumlah-barang-penjualan', function(e) {
        e.preventDefault();
        e.stopPropagation();

        var $form = $(this);
        var $btn = $form.find('.btn-simpan-jumlah-barang');
        var $modalIsi = $form.closest('.modal');
        var uuid = cfg.uuidPenjualan || '';
        if (!uuid) {
            uuid = 'new';
        }

        $form.find('input[name="ajax"]').val('1');
        $form.find('input[name="uuid_penjualan"]').val(uuid);
        $form.find('input[name="uuid_penjualan_proses"]').val(uuid);
        $form.find('input[name="tgl_jual"]').val(getTglJualVal());
        $form.find('input[name="uuid_unit"]').val($('#uuid_unit').val() || '');
        $form.find('input[name="uuid_konsumen"]').val($('#uuid_konsumen').val() || '');
        $form.find('input[name="nmrpesan"]').val($('#nmrpesan').val() || '');
        $form.find('input[name="nmrkirim"]').val($('#nmrkirim').val() || '');

        var jumlahVal = $.trim($form.find('input[name="jumlah"]').val() || '');
        if (!jumlahVal || parseInt(jumlahVal, 10) <= 0) {
            penjualanAlertPesan('Jumlah belum diisi', 'Isi jumlah barang terlebih dahulu.', 'warning');
            return;
        }

        var postData = $form.serialize();
        var postUrl = $form.attr('action');
        var namaBarang = $.trim($form.find('.modal-body input.form-control:disabled').val() || 'barang');

        $btn.prop('disabled', true).text('Menyimpan...');

        // Tutup modal Isi Jumlah + Pilih Barang segera setelah klik Simpan
        if ($modalIsi.length) {
            $modalIsi.modal('hide');
        }
        $('#modal-xl').modal('hide');
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('padding-right', '');

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Menyimpan dan menghitung ulang stok',
                html: 'Memproses penjualan <strong>' + $('<div>').text(namaBarang).html() + '</strong>, '
                    + 'lalu menyesuaikan record persediaan bulan berikutnya sampai bulan ini atau stok habis.'
                    + '<div class="penjualan-recalculate-progress"><div class="penjualan-recalculate-progress-bar"></div></div>'
                    + '<small>Mohon tunggu, jangan tutup halaman ini.</small>',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function() {
                    Swal.showLoading();
                }
            });
        }

        $.ajax({
            url: postUrl,
            type: 'POST',
            dataType: 'json',
            data: postData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).done(function(res) {
            if (res && res.ok) {
                window.clearPenjualanPilihBarangCache();
                $('#penjualan-barcode-input').val('');
                var redirectUrl = res.redirect || cfg.urlKasirPenjualan;
                var recalculate = res.recalculate || {};
                var recalculateMessage = 'Record persediaan bulan lanjutan yang disesuaikan: '
                    + (parseInt(recalculate.record_diperbarui, 10) || 0) + '.';
                if (recalculate.berhenti_total_nol) {
                    recalculateMessage += ' Proses dihentikan karena total_10 mencapai 0.';
                } else if (recalculate.bulan_sampai) {
                    recalculateMessage += ' Pemeriksaan dilakukan sampai bulan ' + recalculate.bulan_sampai + '.';
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: (res.message || 'Barang berhasil ditambahkan ke list penjualan.') + ' ' + recalculateMessage,
                        confirmButtonText: 'OK',
                        timer: 2000,
                        timerProgressBar: true
                    }).then(function() {
                        window.location.href = redirectUrl;
                    });
                    setTimeout(function() {
                        window.location.href = redirectUrl;
                    }, 2100);
                } else {
                    alert((res.message || 'Barang berhasil ditambahkan.'));
                    window.location.href = redirectUrl;
                }
                return;
            }

            $btn.prop('disabled', false).text('SIMPAN');
            penjualanAlertPesan('Gagal menyimpan', (res && res.message) ? res.message : 'Barang tidak dapat ditambahkan.', 'error');
        }).fail(function(xhr) {
            var msg = 'Tidak dapat menyimpan barang penjualan.';
            if (xhr && xhr.responseText) {
                try {
                    var parsed = JSON.parse(xhr.responseText);
                    if (parsed && parsed.message) {
                        msg = parsed.message;
                    }
                } catch (ignoreJson) {
                    if (xhr.responseText.indexOf('Database Error') !== -1) {
                        msg = 'Error database saat menyimpan penjualan.';
                    }
                }
            }
            $btn.prop('disabled', false).text('SIMPAN');
            penjualanAlertPesan('Gagal menyimpan', msg, 'error');
        });
    });

    <?php if (!empty($show_camera_scanner)) { ?>
    (function() {
        var $scanInput = $('#penjualan-barcode-input');
        if (!$scanInput.length) {
            return;
        }

        var video = document.getElementById('penjualan-camera-video');
        var cameraBox = document.getElementById('penjualan-camera-box');
        var startButton = document.getElementById('penjualan-camera-start');
        var closeButton = document.getElementById('penjualan-camera-close');
        var fullscreenButton = document.getElementById('penjualan-camera-fullscreen');
        var cameraFacingSelect = document.getElementById('penjualan-camera-facing');
        var status = document.getElementById('penjualan-barcode-status');
        var scanning = false;
        var scanLocked = false;
        var cameraFullscreenNative = false;
        var reader = null;
        var controls = null;
        var scannerLibraryPromise = null;
        var pendingPickerCode = '';

        function setStatus(message, isError) {
            status.textContent = message;
            status.className = isError ? 'text-danger d-block mt-2' : 'text-muted d-block mt-2';
        }

        function updateFullscreenState(enabled) {
            if (enabled) {
                cameraBox.classList.add('is-fullscreen');
                fullscreenButton.textContent = 'Kembali';
                fullscreenButton.setAttribute('aria-label', 'Kembali ke ukuran kamera standar');
            } else {
                cameraBox.classList.remove('is-fullscreen');
                fullscreenButton.textContent = 'Layar penuh';
                fullscreenButton.setAttribute('aria-label', 'Perbesar kamera ke layar penuh');
            }
        }

        function enterFullscreen() {
            updateFullscreenState(true);
            if (typeof cameraBox.requestFullscreen !== 'function') {
                return;
            }
            try {
                var request = cameraBox.requestFullscreen();
                cameraFullscreenNative = true;
                if (request && typeof request.catch === 'function') {
                    request.catch(function(error) {
                        cameraFullscreenNative = false;
                        console.warn('Fullscreen browser tidak tersedia; menggunakan mode layar penuh dalam halaman:', error);
                        setStatus('Fullscreen browser tidak tersedia; tampilan kamera tetap diperbesar.', false);
                    });
                }
            } catch (error) {
                cameraFullscreenNative = false;
                console.warn('Fullscreen browser tidak tersedia; menggunakan mode layar penuh dalam halaman:', error);
                setStatus('Fullscreen browser tidak tersedia; tampilan kamera tetap diperbesar.', false);
            }
        }

        function exitFullscreen() {
            updateFullscreenState(false);
            if (!cameraFullscreenNative || document.fullscreenElement !== cameraBox) {
                cameraFullscreenNative = false;
                return;
            }
            cameraFullscreenNative = false;
            var exit = document.exitFullscreen();
            if (exit && typeof exit.catch === 'function') {
                exit.catch(function(error) {
                    console.error('Gagal keluar dari fullscreen kamera penjualan:', error);
                    setStatus('Gagal keluar dari fullscreen kamera: ' + error.message, true);
                });
            }
        }

        document.addEventListener('fullscreenchange', function() {
            if (cameraFullscreenNative && document.fullscreenElement !== cameraBox) {
                cameraFullscreenNative = false;
                updateFullscreenState(false);
            }
        });

        function stopScanner() {
            scanning = false;
            scanLocked = false;
            if (controls) {
                try {
                    controls.stop();
                } catch (error) {
                    console.error('Gagal menghentikan kamera penjualan:', error);
                }
                controls = null;
            }
            exitFullscreen();
            if (video.srcObject && typeof video.srcObject.getTracks === 'function') {
                video.srcObject.getTracks().forEach(function(track) {
                    track.stop();
                });
            }
            video.pause();
            video.srcObject = null;
            cameraBox.style.display = 'none';
            cameraBox.classList.remove('is-open');
            startButton.disabled = false;
            startButton.textContent = 'Buka kamera';
        }

        function loadScannerLibrary() {
            if (window.ZXingBrowser && window.ZXingBrowser.BrowserMultiFormatReader) {
                return Promise.resolve();
            }
            if (scannerLibraryPromise) {
                return scannerLibraryPromise;
            }
            var sources = [
                'https://unpkg.com/@zxing/browser@0.1.5/umd/zxing-browser.min.js',
                'https://cdn.jsdelivr.net/npm/@zxing/browser@0.1.5/umd/zxing-browser.min.js'
            ];
            function loadSource(index) {
                if (index >= sources.length) {
                    return Promise.reject(new Error('Library pemindai ZXing tidak dapat dimuat. Periksa koneksi internet.'));
                }
                return new Promise(function(resolve, reject) {
                    var script = document.createElement('script');
                    script.src = sources[index];
                    script.async = true;
                    script.onload = function() {
                        if (window.ZXingBrowser && window.ZXingBrowser.BrowserMultiFormatReader) {
                            resolve();
                        } else {
                            reject(new Error('Library pemindai ZXing gagal dimuat dengan benar.'));
                        }
                    };
                    script.onerror = function() {
                        reject(new Error('Gagal mengunduh library pemindai ZXing.'));
                    };
                    document.head.appendChild(script);
                }).catch(function() {
                    return loadSource(index + 1);
                });
            }
            scannerLibraryPromise = loadSource(0).catch(function(error) {
                scannerLibraryPromise = null;
                throw error;
            });
            return scannerLibraryPromise;
        }

        function createReader() {
            var hints = null;
            var hintApi = window.ZXingBrowser.DecodeHintType || (window.ZXingCore && window.ZXingCore.DecodeHintType);
            if (hintApi) {
                hints = new Map();
                if (hintApi.TRY_HARDER !== undefined) hints.set(hintApi.TRY_HARDER, true);
                if (hintApi.ALSO_INVERTED !== undefined) hints.set(hintApi.ALSO_INVERTED, true);
                if (hintApi.PURE_BARCODE !== undefined) hints.set(hintApi.PURE_BARCODE, false);
            }
            var readerOptions = {
                delayBetweenScanAttempts: 120,
                delayBetweenScanSuccess: 120
            };
            return new window.ZXingBrowser.BrowserMultiFormatReader(hints, readerOptions);
        }

        function enablePenjualanCameraFocus() {
            if (!video.srcObject || typeof video.srcObject.getVideoTracks !== 'function') {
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
                    console.warn('Fokus otomatis kamera penjualan tidak tersedia:', error);
                });
            }
        }

        function applyPickerSearch(code) {
            var table = window.penjualanDtPilihBarang;
            if (!table) {
                setStatus('Daftar persediaan belum siap untuk pencarian.', true);
                return;
            }
            window.clearPenjualanPilihBarangFilters(table);
            var normalizedCode = String(code || '').trim().toLocaleLowerCase();
            var exactIds = Object.keys(window.penjualanStockCacheById || {}).filter(function(id) {
                var item = window.penjualanStockCacheById[id] || {};
                return Array.isArray(item.scan_codes) && item.scan_codes.some(function(scanCode) {
                    return String(scanCode || '').trim().toLocaleLowerCase() === normalizedCode;
                });
            });
            if (exactIds.length) {
                var exactIdPattern = exactIds.map(function(id) {
                    return String(parseInt(id, 10));
                }).filter(function(id) {
                    return /^\d+$/.test(id);
                }).join('|');
                if (!exactIdPattern) {
                    console.error('Kode barang cocok, tetapi ID persediaan tidak valid untuk filter tabel.');
                    setStatus('Barang cocok, tetapi data tabel tidak dapat difilter.', true);
                    return;
                }
                table.column(12).search('^(?:' + exactIdPattern + ')$', true, false, true).draw();
            } else {
                table.column(11).search(code, false, false, true).draw();
            }
            var filteredRows = table.rows({search: 'applied'});
            var count = filteredRows.count();
            if (!code) {
                setStatus('Filter scan dihapus; daftar persediaan ditampilkan kembali.', false);
            } else if (exactIds.length && count > 0) {
                setStatus('Ditemukan ' + count + ' barang dengan kode persis "' + code + '". Pilih barang pada tabel.', false);
            } else if (count > 0) {
                setStatus('Kode persis tidak ditemukan. Ditemukan ' + count + ' barang yang mirip dengan "' + code + '". Pilih barang pada tabel.', false);
            } else {
                setStatus('Tidak ada persediaan yang cocok dengan kode/nama "' + code + '".', true);
            }
        }

        function filterPickerForCode(code) {
            if (!getTglJualVal()) {
                setStatus('Isi tanggal jual terlebih dahulu sebelum mencari barang.', true);
                penjualanAlertPesan('Tgl Jual belum diisi', 'Isi tanggal jual terlebih dahulu.', 'warning');
                return;
            }
            code = String(code || '').trim();
            if (!code) {
                setStatus('Masukkan kode atau nama barang terlebih dahulu.', true);
                penjualanAlertPesan('Kode barang belum diisi', 'Scan atau masukkan kode/nama barang, lalu klik Cari barang.', 'warning');
                return;
            }

            pendingPickerCode = code;
            window.penjualanPilihBarangScanSearch = true;
            var $pickerModal = $('#modal-xl');
            if (!$pickerModal.hasClass('show')) {
                $pickerModal.modal('show');
            }
            $('#modal-pilih-barang-loading').removeClass('d-none');
            setStatus('Mencari kode/nama "' + code + '" pada stok bulan Tgl Jual...', false);
            muatModalPilihBarang(null, function() {
                if (window.penjualanPilihBarangScanSearch) {
                    window.penjualanPilihBarangScanSearch = false;
                    pendingPickerCode = '';
                }
            });
        }

        window.penjualanApplyPendingBarcodeSearch = function() {
            if (pendingPickerCode) {
                var code = pendingPickerCode;
                pendingPickerCode = '';
                window.penjualanPilihBarangScanSearch = false;
                applyPickerSearch(code);
            }
        };

        function acceptScannedCode(value) {
            if (!scanning || scanLocked) {
                return;
            }
            var code = String(value || '').trim();
            if (!code) {
                return;
            }
            if (typeof window.playBarcodeScanBeep === 'function') {
                window.playBarcodeScanBeep();
            }
            scanLocked = true;
            stopScanner();
            $scanInput.val(code);
            setStatus('Kode terbaca: "' + code + '". Memfilter daftar persediaan...', false);
            filterPickerForCode(code);
        }

        function startScanner() {
            if (scanning) {
                return;
            }
            if (typeof window.primeBarcodeScanAudio === 'function') {
                window.primeBarcodeScanAudio();
            }
            if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                setStatus('Kamera memerlukan HTTPS atau localhost dan izin kamera dari browser.', true);
                return;
            }
            scanning = true;
            startButton.disabled = true;
            startButton.textContent = 'Memulai kamera...';
            cameraBox.classList.add('is-open');
            cameraBox.style.display = 'block';
            setStatus('Meminta akses kamera...', false);
            var cameraStream = null;
            var facing = cameraFacingSelect.value === 'user' ? 'user' : 'environment';
            window.requestBarcodeCameraStream(facing).then(function(stream) {
                cameraStream = stream;
                return window.enableBarcodeCameraTorch(cameraStream).then(function() {
                    return loadScannerLibrary();
                });
            }).then(function() {
                reader = createReader();
                return reader.decodeFromStream(cameraStream, video, function(result) {
                    if (result) {
                        acceptScannedCode(result.getText());
                    }
                });
            }).then(function(scannerControls) {
                if (!scanning) {
                    scannerControls.stop();
                    return;
                }
                controls = scannerControls;
                enablePenjualanCameraFocus();
                startButton.disabled = false;
                startButton.textContent = 'Kamera aktif';
                setStatus('Arahkan QR atau barcode ke kamera. Perbesar tampilan bila kode sulit terbaca.', false);
            }).catch(function(error) {
                window.stopBarcodeCameraStream(cameraStream);
                stopScanner();
                setStatus('Kamera tidak dapat dijalankan: ' + (error.message || 'kesalahan tidak diketahui'), true);
                penjualanAlertPesan('Kamera tidak dapat dijalankan', error.message || 'Periksa izin kamera dan koneksi.', 'error');
            });
        }

        startButton.addEventListener('click', startScanner);
        cameraFacingSelect.addEventListener('change', function() {
            if (scanning) {
                stopScanner();
                setStatus('Pilihan kamera diubah. Tekan Buka kamera untuk menggunakan kamera ' +
                    (this.value === 'user' ? 'depan.' : 'belakang.'), false);
            }
        });
        closeButton.addEventListener('click', function() {
            stopScanner();
            setStatus('Kamera ditutup.', false);
        });
        fullscreenButton.addEventListener('click', function() {
            if (cameraBox.classList.contains('is-fullscreen')) {
                exitFullscreen();
            } else {
                enterFullscreen();
            }
        });
        $('#penjualan-barcode-search').on('click', function() {
            var code = $.trim($scanInput.val() || '');
            stopScanner();
            filterPickerForCode(code);
        });
        $scanInput.on('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                $('#penjualan-barcode-search').trigger('click');
            }
        });
        $('#modal-xl').on('show.bs.modal.penjualanBarcodeScan', function() {
            if (scanning) {
                stopScanner();
            }
        });
        $('#modal-xl').on('hidden.bs.modal.penjualanBarcodeScan', function() {
            pendingPickerCode = '';
            window.penjualanPilihBarangScanSearch = false;
            stopScanner();
        });
        window.addEventListener('pagehide', stopScanner);
    })();
    <?php } ?>

    initPenjualanInputBarang();

    $(document).on('click', '#btn-kembali-halaman-penjualan', function(e) {
        e.preventDefault();
        navigasiKembaliKeHalamanPenjualan();
    });
})(jQuery);

    if ($('#example1').length && $.fn.DataTable && !$.fn.DataTable.isDataTable('#example1')) {
        $('#example1').DataTable({
            responsive: true,
            autoWidth: false,
            order: [[0, 'asc']],
            columnDefs: [{
                orderable: false,
                searchable: false,
                targets: 1
            }]
        });
    }
}

if (document.readyState === 'complete') {
    penjualanInitInputBarangScript();
} else {
    window.addEventListener('load', penjualanInitInputBarangScript);
}
</script>