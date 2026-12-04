<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Persediaan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right"></ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="col-md-12">
            <div class="card card-primary card-tabs">
                <div class="card-header p-0 pt-1">
                    <ul class="nav nav-tabs" id="persediaan-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-data-persediaan" data-toggle="pill" href="#panel-data-persediaan" role="tab" aria-controls="panel-data-persediaan" aria-selected="true">Data Persediaan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-rekap" data-toggle="pill" href="#panel-rekap" role="tab" aria-controls="panel-rekap" aria-selected="false">Rekap</a>
                        </li>
                        <?php if (!empty($can_view_persediaan_restricted_tabs)) : ?>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-generate-persediaan" data-toggle="pill" href="#panel-generate-persediaan" role="tab" aria-controls="panel-generate-persediaan" aria-selected="false">Generate Persediaan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-compare-manual" data-toggle="pill" href="#panel-compare-manual" role="tab" aria-controls="panel-compare-manual" aria-selected="false">Compare Data Manual - Online</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-cek-data" data-toggle="pill" href="#panel-cek-data" role="tab" aria-controls="panel-cek-data" aria-selected="false">Cek Data</a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="persediaan-tabs-content">

                        <!-- TAB 1: DATA PERSEDIAAN -->
                        <div class="tab-pane fade show active" id="panel-data-persediaan" role="tabpanel" aria-labelledby="tab-data-persediaan">
                            <?php
                            $action_cari_form = isset($action_cari) && $action_cari ? $action_cari : site_url('persediaan/search');
                            $Persediaan_data = isset($Persediaan_data) && is_array($Persediaan_data) ? $Persediaan_data : array();
                            $this->load->helper('persediaan_display');
                            $Persediaan_data_barang = persediaan_filter_rows_by_kategori_tab($Persediaan_data, false);
                            $Persediaan_data_jasa = persediaan_filter_rows_by_kategori_tab($Persediaan_data, true);
                            $Persediaan_data_verifikasi = persediaan_filter_rows_verifikasi_tanpa_sumber($Persediaan_data);
                            $can_view_persediaan_restricted_tabs = !empty($can_view_persediaan_restricted_tabs);
                            if (isset($Persediaan_data_barang_stock) && is_array($Persediaan_data_barang_stock)) {
                                $Persediaan_data_barang = $Persediaan_data_barang_stock;
                            }
                            $Persediaan_data_draft_referensi = isset($Persediaan_data_draft_referensi) && is_array($Persediaan_data_draft_referensi)
                                ? $Persediaan_data_draft_referensi
                                : array();
                            $bulan_tampil = isset($bulan_persediaan_selected) && $bulan_persediaan_selected !== ''
                                ? $bulan_persediaan_selected
                                : date('Y-m');
                            $bulan_label_tampil = htmlspecialchars(date('m/Y', strtotime($bulan_tampil . '-01')), ENT_QUOTES, 'UTF-8');
                            $draft_referensi_bulan_sumber = isset($draft_referensi_bulan_sumber) ? trim((string) $draft_referensi_bulan_sumber) : '';
                            if ($draft_referensi_bulan_sumber === '' || !preg_match('/^\d{4}-\d{2}$/', $draft_referensi_bulan_sumber)) {
                                $ts_draft_src = strtotime($bulan_tampil . '-01');
                                $draft_referensi_bulan_sumber = ($ts_draft_src !== false)
                                    ? date('Y-m', strtotime('-1 month', $ts_draft_src))
                                    : '';
                            }
                            $draft_referensi_label = ($draft_referensi_bulan_sumber !== '')
                                ? date('m/Y', strtotime($draft_referensi_bulan_sumber . '-01'))
                                : 'bulan sebelumnya';
                            ?>
                            <?php if ($this->session->flashdata('pesan_persediaan')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($this->session->flashdata('pesan_persediaan'), ENT_QUOTES, 'UTF-8'); ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($Persediaan_data_barang_stock_error)) : ?>
                            <div class="alert alert-warning" role="alert">
                                <?php echo htmlspecialchars($Persediaan_data_barang_stock_error, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($persediaan_page_error)) : ?>
                            <div class="alert alert-warning" role="alert">
                                <?php echo htmlspecialchars($persediaan_page_error, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <?php endif; ?>

                            <form action="<?php echo $action_cari_form; ?>" method="post" id="form-persediaan-bulan">
                                <div class="row mb-2 align-items-center">
                                    <div class="col-md-12 d-flex align-items-center flex-wrap">
                                        <strong class="mb-0">DATA PERSEDIAAN</strong>
                                        <button type="button" class="btn btn-success btn-sm ml-2" id="btn-tambah-persediaan" title="Tambah barang/jasa ke persediaan bulan terpilih">
                                            <i class="fas fa-plus"></i> Tambah Persediaan
                                        </button>
                                    </div>
                                </div>
                                <div class="row mb-3 align-items-end">
                                    <div class="col-md-12">
                                        <label for="bulan_persediaan">Bulan:</label>
                                        <input type="month" id="bulan_persediaan" name="bulan_persediaan" class="form-control d-inline-block" style="width:auto;vertical-align:middle;" value="<?php echo htmlspecialchars($bulan_tampil); ?>">
                                        <button type="submit" class="btn btn-danger ml-1 btn-cari-persediaan">Cari</button>
                                        <span class="ml-2 text-muted small" id="info-jumlah-persediaan-bulan">
                                            Bulan <?php echo $bulan_label_tampil; ?> —
                                            <?php echo (isset($Persediaan_data_barang_stock) && is_array($Persediaan_data_barang_stock)) ? 'Stok siap jual' : 'Barang'; ?>:
                                            <strong><?php echo count($Persediaan_data_barang); ?></strong> baris,
                                            Jasa: <strong><?php echo count($Persediaan_data_jasa); ?></strong> baris
                                            <?php if ($can_view_persediaan_restricted_tabs) : ?>
                                            , Verifikasi: <strong class="text-danger"><?php echo count($Persediaan_data_verifikasi); ?></strong> anomali
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>
                            </form>

                            <ul class="nav nav-pills mb-2" id="persediaan-data-subtabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="tab-persediaan-barang" data-toggle="pill" href="#panel-persediaan-barang" role="tab" aria-controls="panel-persediaan-barang" aria-selected="true">
                                        <?php echo (isset($Persediaan_data_barang_stock) && is_array($Persediaan_data_barang_stock)) ? 'Stok Siap Jual' : 'Barang'; ?>
                                        <span class="badge badge-primary" id="badge-persediaan-barang"><?php echo count($Persediaan_data_barang); ?></span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-persediaan-jasa" data-toggle="pill" href="#panel-persediaan-jasa" role="tab" aria-controls="panel-persediaan-jasa" aria-selected="false">
                                        Jasa <span class="badge badge-info" id="badge-persediaan-jasa"><?php echo count($Persediaan_data_jasa); ?></span>
                                    </a>
                                </li>
                                <?php if ($can_view_persediaan_restricted_tabs) : ?>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-persediaan-draft-referensi" data-toggle="pill" href="#panel-persediaan-draft-referensi" role="tab" aria-controls="panel-persediaan-draft-referensi" aria-selected="false">
                                        persediaan_draft_bulan_referensi (bulan sebelumnya)
                                        <span class="badge badge-secondary" id="badge-persediaan-draft-referensi"><?php echo count($Persediaan_data_draft_referensi); ?></span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-persediaan-verifikasi" data-toggle="pill" href="#panel-persediaan-verifikasi" role="tab" aria-controls="panel-persediaan-verifikasi" aria-selected="false">
                                        Verifikasi Data
                                        <span class="badge badge-danger" id="badge-persediaan-verifikasi"><?php echo count($Persediaan_data_verifikasi); ?></span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-persediaan-tracking" data-toggle="pill" href="#panel-persediaan-tracking" role="tab" aria-controls="panel-persediaan-tracking" aria-selected="false">
                                        Tracking Data Barang
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>

                            <div class="tab-content" id="persediaan-data-subtabs-content">
                                <div class="tab-pane fade show active" id="panel-persediaan-barang" role="tabpanel" aria-labelledby="tab-persediaan-barang">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span class="text-muted small mr-auto">
                                            <?php if (isset($Persediaan_data_barang_stock) && is_array($Persediaan_data_barang_stock)) { ?>
                                                Data stok dari modal Pilih Barang (Januari 2026 sampai akhir bulan terpilih), dengan baris dan jumlah yang sama; kolom lanjutan berisi rincian tabel persediaan.
                                            <?php } else { ?>
                                                Data persediaan kategori <strong>bukan Jasa</strong>
                                            <?php } ?>
                                        </span>
                                        <button type="button" class="btn btn-primary btn-sm btn-cetak-excel-persediaan-tab" data-filter="barang">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <?php $this->load->view('anekadharma/persediaan/_persediaan_tab_data_table', array(
                                        'Persediaan_rows' => $Persediaan_data_barang,
                                        'table_id' => 'table-persediaan-barang',
                                        'bulan_tampil' => $bulan_tampil,
                                        'tab_mode' => (isset($Persediaan_data_barang_stock) && is_array($Persediaan_data_barang_stock)) ? 'stock_barang' : 'barang',
                                    )); ?>
                                </div>
                                <div class="tab-pane fade" id="panel-persediaan-jasa" role="tabpanel" aria-labelledby="tab-persediaan-jasa">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span class="text-muted small mr-auto">Data persediaan kategori <strong>Jasa</strong></span>
                                        <button type="button" class="btn btn-primary btn-sm btn-cetak-excel-persediaan-tab" data-filter="jasa">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <?php $this->load->view('anekadharma/persediaan/_persediaan_tab_data_table', array(
                                        'Persediaan_rows' => $Persediaan_data_jasa,
                                        'table_id' => 'table-persediaan-jasa',
                                        'bulan_tampil' => $bulan_tampil,
                                        'tab_mode' => 'jasa',
                                    )); ?>
                                </div>
                                <?php if ($can_view_persediaan_restricted_tabs) : ?>
                                <div class="tab-pane fade" id="panel-persediaan-draft-referensi" role="tabpanel" aria-labelledby="tab-persediaan-draft-referensi">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span class="text-muted small mr-auto">
                                            History referensi generate dari bulan <strong><?php echo htmlspecialchars($draft_referensi_label, ENT_QUOTES, 'UTF-8'); ?></strong>
                                            untuk target <strong><?php echo $bulan_label_tampil; ?></strong>
                                            (tabel <code>persediaan_draft_bulan_referensi</code>)
                                        </span>
                                        <button type="button" class="btn btn-primary btn-sm" id="btn-cetak-excel-draft-referensi" title="Export DataTable draft referensi ke Excel">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <?php if (empty($Persediaan_data_draft_referensi)) { ?>
                                        <div class="alert alert-light border small mb-2">
                                            Belum ada history draft referensi untuk bulan ini.
                                            Jalankan <strong>Generate Persediaan</strong> di tab Generate Persediaan terlebih dahulu.
                                        </div>
                                    <?php } ?>
                                    <?php $this->load->view('anekadharma/persediaan/_persediaan_tab_data_table', array(
                                        'Persediaan_rows' => $Persediaan_data_draft_referensi,
                                        'table_id' => 'table-persediaan-draft-referensi',
                                        'bulan_tampil' => $draft_referensi_bulan_sumber !== '' ? $draft_referensi_bulan_sumber : $bulan_tampil,
                                        'tab_mode' => 'draft_referensi',
                                    )); ?>
                                </div>
                                <div class="tab-pane fade" id="panel-persediaan-verifikasi" role="tabpanel" aria-labelledby="tab-persediaan-verifikasi">
                                    <div class="alert alert-danger py-2 px-3 small mb-2">
                                        <strong>Verifikasi Data — Tanpa Sumber Stok</strong><br>
                                        Menampilkan baris dengan <code>SA = 0</code> dan <code>Beli = 0</code>, tetapi ada
                                        <code>total_10 &gt; 0</code> atau <code>penjualan &gt; 0</code> atau <code>pecah_satuan &gt; 0</code> atau <code>bahan_produksi &gt; 0</code>.
                                        Rumus normal: <code>total_10 = (SA + Beli) − (Penjualan + Pecah Satuan + Bahan Produksi)</code>.
                                        Baris kuning = selisih antara nilai <strong>total_10 DB</strong> vs <strong>kalkulasi</strong>.
                                    </div>
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span class="text-muted small mr-auto">
                                            Ditemukan <strong class="text-danger"><?php echo count($Persediaan_data_verifikasi); ?></strong> baris kemungkinan tidak normal (Barang + Jasa).
                                        </span>
                                        <button type="button" class="btn btn-primary btn-sm btn-cetak-excel-persediaan-tab" data-filter="verifikasi" data-table="#table-persediaan-verifikasi">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <?php if (empty($Persediaan_data_verifikasi)) { ?>
                                        <div class="alert alert-success border small mb-2">
                                            Tidak ada data anomali untuk bulan <?php echo $bulan_label_tampil; ?> — semua baris dengan SA=0 &amp; Beli=0 tidak memiliki stok/keluar.
                                        </div>
                                    <?php } ?>
                                    <?php $this->load->view('anekadharma/persediaan/_persediaan_tab_verifikasi_data_table', array(
                                        'Persediaan_rows' => $Persediaan_data_verifikasi,
                                        'table_id' => 'table-persediaan-verifikasi',
                                        'bulan_tampil' => $bulan_tampil,
                                    )); ?>
                                </div>
                                <div class="tab-pane fade" id="panel-persediaan-tracking" role="tabpanel" aria-labelledby="tab-persediaan-tracking">
                                    <div class="alert alert-info py-2 px-3 small mb-2">
                                        Riwayat dikelompokkan berdasarkan nama barang dan satuan tanpa membedakan huruf besar/kecil. Saldo akhir dihitung dari saldo awal + pembelian - penjualan.
                                    </div>
                                    <?php $this->load->view('anekadharma/persediaan/_persediaan_tab_tracking_data_barang'); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <script>
                            (function() {
                                try {
                                    var subTab = localStorage.getItem('persediaan_active_data_subtab');
                                    if (subTab !== 'jasa' && subTab !== 'draft_referensi' && subTab !== 'verifikasi' && subTab !== 'tracking') {
                                        return;
                                    }
                                    var tabBarang = document.getElementById('tab-persediaan-barang');
                                    var tabJasa = document.getElementById('tab-persediaan-jasa');
                                    var tabDraft = document.getElementById('tab-persediaan-draft-referensi');
                                    var tabVerifikasi = document.getElementById('tab-persediaan-verifikasi');
                                    var tabTracking = document.getElementById('tab-persediaan-tracking');
                                    var panelBarang = document.getElementById('panel-persediaan-barang');
                                    var panelJasa = document.getElementById('panel-persediaan-jasa');
                                    var panelDraft = document.getElementById('panel-persediaan-draft-referensi');
                                    var panelVerifikasi = document.getElementById('panel-persediaan-verifikasi');
                                    var panelTracking = document.getElementById('panel-persediaan-tracking');
                                    if (!tabBarang || !panelBarang) {
                                        return;
                                    }
                                    tabBarang.classList.remove('active');
                                    tabBarang.setAttribute('aria-selected', 'false');
                                    panelBarang.classList.remove('show', 'active');
                                    if (tabJasa) {
                                        tabJasa.classList.remove('active');
                                        tabJasa.setAttribute('aria-selected', 'false');
                                    }
                                    if (panelJasa) {
                                        panelJasa.classList.remove('show', 'active');
                                    }
                                    if (tabDraft) {
                                        tabDraft.classList.remove('active');
                                        tabDraft.setAttribute('aria-selected', 'false');
                                    }
                                    if (panelDraft) {
                                        panelDraft.classList.remove('show', 'active');
                                    }
                                    if (tabVerifikasi) {
                                        tabVerifikasi.classList.remove('active');
                                        tabVerifikasi.setAttribute('aria-selected', 'false');
                                    }
                                    if (panelVerifikasi) {
                                        panelVerifikasi.classList.remove('show', 'active');
                                    }
                                    if (tabTracking) {
                                        tabTracking.classList.remove('active');
                                        tabTracking.setAttribute('aria-selected', 'false');
                                    }
                                    if (panelTracking) {
                                        panelTracking.classList.remove('show', 'active');
                                    }
                                    if (subTab === 'draft_referensi' && tabDraft && panelDraft) {
                                        tabDraft.classList.add('active');
                                        tabDraft.setAttribute('aria-selected', 'true');
                                        panelDraft.classList.add('show', 'active');
                                    } else if (subTab === 'verifikasi' && tabVerifikasi && panelVerifikasi) {
                                        tabVerifikasi.classList.add('active');
                                        tabVerifikasi.setAttribute('aria-selected', 'true');
                                        panelVerifikasi.classList.add('show', 'active');
                                    } else if (subTab === 'tracking' && tabTracking && panelTracking) {
                                        tabTracking.classList.add('active');
                                        tabTracking.setAttribute('aria-selected', 'true');
                                        panelTracking.classList.add('show', 'active');
                                    } else if (tabJasa && panelJasa) {
                                        tabJasa.classList.add('active');
                                        tabJasa.setAttribute('aria-selected', 'true');
                                        panelJasa.classList.add('show', 'active');
                                    }
                                } catch (eSubTab) {}
                            })();
                            </script>

                            <div class="modal fade" id="modal-ubah-persediaan-jasa" tabindex="-1" role="dialog" aria-labelledby="modalUbahPersediaanJasaLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title" id="modalUbahPersediaanJasaLabel">Ubah Data Jasa</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="form-ubah-persediaan-jasa" autocomplete="off">
                                            <div class="modal-body">
                                                <input type="hidden" name="id" id="ubah_jasa_id" value="">
                                                <div class="form-group">
                                                    <label for="ubah_jasa_namabarang">Nama Jasa <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="ubah_jasa_namabarang" name="namabarang" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="ubah_jasa_satuan">Satuan <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="ubah_jasa_satuan" name="satuan" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="ubah_jasa_hpp">HPP</label>
                                                    <input type="text" class="form-control text-right" id="ubah_jasa_hpp" name="hpp">
                                                </div>
                                                <div class="form-group">
                                                    <label for="ubah_jasa_sa">SA</label>
                                                    <input type="text" class="form-control text-right" id="ubah_jasa_sa" name="sa">
                                                </div>
                                                <div class="form-group">
                                                    <label for="ubah_jasa_spop">SPOP</label>
                                                    <input type="text" class="form-control" id="ubah_jasa_spop" name="spop">
                                                </div>
                                                <div class="form-group">
                                                    <label for="ubah_jasa_beli">Beli</label>
                                                    <input type="text" class="form-control text-right" id="ubah_jasa_beli" name="beli">
                                                </div>
                                                <div class="form-group">
                                                    <label for="ubah_jasa_tuj">Tuj</label>
                                                    <input type="text" class="form-control text-right" id="ubah_jasa_tuj" name="tuj">
                                                </div>
                                                <div class="form-group">
                                                    <label for="ubah_jasa_total_10">Total 10</label>
                                                    <input type="text" class="form-control text-right" id="ubah_jasa_total_10" name="total_10">
                                                </div>
                                                <div class="form-group mb-0">
                                                    <label for="ubah_jasa_nilai_persediaan">Nilai Persediaan</label>
                                                    <input type="text" class="form-control text-right" id="ubah_jasa_nilai_persediaan" name="nilai_persediaan">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-warning" id="btn-submit-ubah-persediaan-jasa">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modal-tambah-persediaan" tabindex="-1" role="dialog" aria-labelledby="modalTambahPersediaanLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title" id="modalTambahPersediaanLabel">Tambah Persediaan</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="form-tambah-persediaan" autocomplete="off">
                                            <div class="modal-body">
                                                <p class="text-muted small mb-3" id="info-bulan-tambah-persediaan">
                                                    Bulan persediaan: <strong><?php echo htmlspecialchars(date('m/Y', strtotime($bulan_tampil . '-01')), ENT_QUOTES, 'UTF-8'); ?></strong>
                                                    — <em>tanggal beli otomatis tanggal 1 bulan tersebut</em>
                                                </p>
                                                <div class="form-group">
                                                    <label for="tambah_namabarang">Nama Barang / Jasa <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="tambah_namabarang" name="namabarang" placeholder="Nama barang atau jasa" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="tambah_satuan">Satuan <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="tambah_satuan" name="satuan" placeholder="Contoh: PCS, KG, LITER" required>
                                                </div>
                                                <div class="form-group mb-0">
                                                    <label for="tambah_harga_satuan">Harga Satuan (HPP) <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="tambah_harga_satuan" name="harga_satuan" placeholder="0" inputmode="numeric" autocomplete="off" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success" id="btn-submit-tambah-persediaan">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 2: REKAP -->
                        <div class="tab-pane fade" id="panel-rekap" role="tabpanel" aria-labelledby="tab-rekap">
                            <div class="row mb-2 align-items-end">
                                <div class="col-md-12">
                                    <strong>REKAP PERSEDIAAN</strong>
                                </div>
                                <div class="col-md-12 mt-2">
                                    <label for="bulan_rekap">Bulan:</label>
                                    <input type="month" id="bulan_rekap" class="form-control d-inline-block" style="width:auto;vertical-align:middle;" value="<?php echo htmlspecialchars($bulan_tampil); ?>">
                                    <span id="rekap-status" class="ml-2 text-muted"></span>
                                </div>
                            </div>

                            <!-- Sub-tab navigasi -->
                            <ul class="nav nav-pills mb-2 flex-wrap" id="rekap-subtabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="rekap-subtab-data" data-toggle="pill" href="#rekap-panel-data" role="tab" aria-selected="true">Data</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="rekap-subtab-penjualan-per-unit" data-toggle="pill" href="#rekap-panel-penjualan-per-unit" role="tab" aria-selected="false">Penjualan per Unit</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="rekap-subtab-produksi" data-toggle="pill" href="#rekap-panel-produksi" role="tab" aria-selected="false">Detail Produksi</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="rekap-subtab-pecah-satuan" data-toggle="pill" href="#rekap-panel-pecah-satuan" role="tab" aria-selected="false">Detail Pecah Satuan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="rekap-subtab-pembelian-barang" data-toggle="pill" href="#rekap-panel-pembelian-barang" role="tab" aria-selected="false">Detail Pembelian Barang</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="rekap-subtab-pembelian-jasa" data-toggle="pill" href="#rekap-panel-pembelian-jasa" role="tab" aria-selected="false">Detail Pembelian Jasa</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="rekap-subtab-penjualan-barang" data-toggle="pill" href="#rekap-panel-penjualan-barang" role="tab" aria-selected="false">Detail Penjualan Barang</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="rekap-subtab-penjualan-jasa" data-toggle="pill" href="#rekap-panel-penjualan-jasa" role="tab" aria-selected="false">Detail Penjualan Jasa</a>
                                </li>
                            </ul>

                            <!-- Sub-tab konten -->
                            <div class="tab-content" id="rekap-subtabs-content">

                                <!-- Sub-tab 1: Data (rekap ringkasan) -->
                                <div class="tab-pane fade show active" id="rekap-panel-data" role="tabpanel" aria-labelledby="rekap-subtab-data">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span class="text-muted small mr-auto">Ringkasan rekap bulan terpilih</span>
                                        <button type="button" id="btn-cetak-excel-rekap" class="btn btn-primary btn-sm" data-url="<?php echo isset($url_rekap_excel) ? $url_rekap_excel : site_url('Persediaan/excel_rekap'); ?>">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <div id="rekap-table-wrap" class="table-responsive persediaan-dt-area persediaan-dt-area-scroll">
                                    <table id="table-rekap" class="table table-bordered table-striped table-sm mb-0" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th width="60px">Nomor</th>
                                                <th>Deskripsi</th>
                                                <th class="text-right">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr class="font-weight-bold bg-light">
                                                <td colspan="2" class="text-right">Total (baris 8-21)</td>
                                                <td id="rekap-total-detail" class="text-right">0</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="rekap-panel-penjualan-per-unit" role="tabpanel" aria-labelledby="rekap-subtab-penjualan-per-unit">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span id="rekap-penjualan-per-unit-status" class="text-muted small mr-auto"></span>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table-rekap-penjualan-per-unit" class="table table-bordered table-striped table-sm mb-0" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Unit</th>
                                                    <th>Kolom Persediaan</th>
                                                    <th class="text-right">Total Penjualan Barang</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr><td colspan="3" class="text-center text-muted">Pilih tab untuk memuat data</td></tr>
                                            </tbody>
                                            <tfoot>
                                                <tr class="font-weight-bold bg-light">
                                                    <td colspan="2" class="text-right">Total Penjualan Barang</td>
                                                    <td id="rekap-penjualan-per-unit-grand-total" class="text-right">0,00</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <!-- Sub-tab 2: Detail Produksi -->
                                <div class="tab-pane fade" id="rekap-panel-produksi" role="tabpanel" aria-labelledby="rekap-subtab-produksi">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span id="rekap-detail-produksi-status" class="text-muted small mr-auto"></span>
                                        <button type="button" id="btn-cetak-excel-produksi" class="btn btn-success btn-sm" data-url="<?php echo isset($url_rekap_detail_produksi_excel) ? $url_rekap_detail_produksi_excel : site_url('Persediaan/excel_rekap_detail_produksi'); ?>">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <div class="table-responsive persediaan-dt-area persediaan-dt-area-scroll">
                                    <table id="table-rekap-produksi" class="table table-bordered table-striped table-sm mb-0" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th width="40px">No</th>
                                                <th width="170px">Status Persediaan</th>
                                                <th>Tanggal</th>
                                                <th>Nama Unit</th>
                                                <th>Nama Barang</th>
                                                <th class="text-right">Jumlah</th>
                                                <th>Satuan</th>
                                                <th class="text-right">Harga Satuan</th>
                                                <th class="text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr class="font-weight-bold bg-light">
                                                <td colspan="8" class="text-right">Grand Total</td>
                                                <td id="rekap-produksi-grand-total" class="text-right">0</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    </div>
                                </div>

                                <!-- Sub-tab 3: Detail Pecah Satuan -->
                                <div class="tab-pane fade" id="rekap-panel-pecah-satuan" role="tabpanel" aria-labelledby="rekap-subtab-pecah-satuan">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span id="rekap-detail-pecah-satuan-status" class="text-muted small mr-auto"></span>
                                        <button type="button" id="btn-cetak-excel-pecah-satuan" class="btn btn-success btn-sm" data-url="<?php echo isset($url_rekap_detail_pecah_satuan_excel) ? $url_rekap_detail_pecah_satuan_excel : site_url('Persediaan/excel_rekap_detail_pecah_satuan'); ?>">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <div class="table-responsive persediaan-dt-area persediaan-dt-area-scroll">
                                    <table id="table-rekap-pecah-satuan" class="table table-bordered table-striped table-sm mb-0" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th width="40px">No</th>
                                                <th>Tanggal</th>
                                                <th>SPOP</th>
                                                <th>Uraian Asal</th>
                                                <th class="text-right">Jumlah</th>
                                                <th>Satuan</th>
                                                <th class="text-right">HPP</th>
                                                <th class="text-right">Total</th>
                                                <th>Barang Baru</th>
                                                <th>Satuan Baru</th>
                                                <th class="text-right">HPP Baru</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr class="font-weight-bold bg-light">
                                                <td colspan="7" class="text-right">Grand Total</td>
                                                <td id="rekap-pecah-satuan-grand-total" class="text-right">0</td>
                                                <td colspan="3"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    </div>
                                </div>

                                <!-- Sub-tab 4: Detail Pembelian Barang -->
                                <div class="tab-pane fade" id="rekap-panel-pembelian-barang" role="tabpanel" aria-labelledby="rekap-subtab-pembelian-barang">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span id="rekap-detail-pembelian-barang-status" class="text-muted small mr-auto"></span>
                                        <button type="button" id="btn-cetak-excel-pembelian-barang" class="btn btn-success btn-sm" data-url="<?php echo isset($url_rekap_detail_pembelian_barang_excel) ? $url_rekap_detail_pembelian_barang_excel : site_url('Persediaan/excel_rekap_detail_pembelian_barang'); ?>">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <div class="table-responsive persediaan-dt-area persediaan-dt-area-scroll">
                                    <table id="table-rekap-pembelian-barang" class="table table-bordered table-striped table-sm mb-0" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th width="40px">No</th>
                                                <th>Tanggal</th>
                                                <th>SPOP</th>
                                                <th>Uraian</th>
                                                <th class="text-right">Jumlah</th>
                                                <th>Satuan</th>
                                                <th class="text-right">Harga Satuan</th>
                                                <th class="text-right">Total</th>
                                                <th>Supplier</th>
                                                <th>Konsumen/Unit</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr class="font-weight-bold bg-light">
                                                <td colspan="7" class="text-right">Grand Total</td>
                                                <td id="rekap-pembelian-barang-grand-total" class="text-right">0</td>
                                                <td colspan="2"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    </div>
                                </div>

                                <!-- Sub-tab 5: Detail Pembelian Jasa -->
                                <div class="tab-pane fade" id="rekap-panel-pembelian-jasa" role="tabpanel" aria-labelledby="rekap-subtab-pembelian-jasa">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span id="rekap-detail-pembelian-jasa-status" class="text-muted small mr-auto"></span>
                                        <button type="button" id="btn-cetak-excel-pembelian-jasa" class="btn btn-success btn-sm" data-url="<?php echo isset($url_rekap_detail_pembelian_jasa_excel) ? $url_rekap_detail_pembelian_jasa_excel : site_url('Persediaan/excel_rekap_detail_pembelian_jasa'); ?>">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <div class="table-responsive persediaan-dt-area persediaan-dt-area-scroll">
                                    <table id="table-rekap-pembelian-jasa" class="table table-bordered table-striped table-sm mb-0" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th width="40px">No</th>
                                                <th>Tanggal</th>
                                                <th>SPOP</th>
                                                <th>Uraian</th>
                                                <th class="text-right">Jumlah</th>
                                                <th>Satuan</th>
                                                <th class="text-right">Harga Satuan</th>
                                                <th class="text-right">Total</th>
                                                <th>Supplier</th>
                                                <th>Konsumen/Unit</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr class="font-weight-bold bg-light">
                                                <td colspan="7" class="text-right">Grand Total</td>
                                                <td id="rekap-pembelian-jasa-grand-total" class="text-right">0</td>
                                                <td colspan="2"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    </div>
                                </div>

                                <!-- Sub-tab 6: Detail Penjualan Barang -->
                                <div class="tab-pane fade" id="rekap-panel-penjualan-barang" role="tabpanel" aria-labelledby="rekap-subtab-penjualan-barang">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span id="rekap-detail-penjualan-barang-status" class="text-muted small mr-auto"></span>
                                        <button type="button" id="btn-cetak-excel-penjualan-barang" class="btn btn-success btn-sm" data-url="<?php echo isset($url_rekap_detail_penjualan_barang_excel) ? $url_rekap_detail_penjualan_barang_excel : site_url('Persediaan/excel_rekap_detail_penjualan_barang'); ?>">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <div class="table-responsive persediaan-dt-area persediaan-dt-area-scroll">
                                    <table id="table-rekap-penjualan-barang" class="table table-bordered table-striped table-sm mb-0" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th width="40px">No</th>
                                                <th>Tanggal</th>
                                                <th>No. Kirim</th>
                                                <th>Nama Barang</th>
                                                <th>Konsumen</th>
                                                <th class="text-right">Jumlah</th>
                                                <th>Satuan</th>
                                                <th class="text-right">Harga Satuan</th>
                                                <th class="text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr class="font-weight-bold bg-light">
                                                <td colspan="8" class="text-right">Grand Total</td>
                                                <td id="rekap-penjualan-barang-grand-total" class="text-right">0</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    </div>
                                </div>

                                <!-- Sub-tab 7: Detail Penjualan Jasa -->
                                <div class="tab-pane fade" id="rekap-panel-penjualan-jasa" role="tabpanel" aria-labelledby="rekap-subtab-penjualan-jasa">
                                    <div class="d-flex align-items-center flex-wrap mb-2">
                                        <span id="rekap-detail-penjualan-jasa-status" class="text-muted small mr-auto"></span>
                                        <button type="button" id="btn-cetak-excel-penjualan-jasa" class="btn btn-success btn-sm" data-url="<?php echo isset($url_rekap_detail_penjualan_jasa_excel) ? $url_rekap_detail_penjualan_jasa_excel : site_url('Persediaan/excel_rekap_detail_penjualan_jasa'); ?>">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                    <div class="table-responsive persediaan-dt-area persediaan-dt-area-scroll">
                                    <table id="table-rekap-penjualan-jasa" class="table table-bordered table-striped table-sm mb-0" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th width="40px">No</th>
                                                <th>Tanggal</th>
                                                <th>No. Kirim</th>
                                                <th>Nama Barang/Jasa</th>
                                                <th>Konsumen</th>
                                                <th class="text-right">Jumlah</th>
                                                <th>Satuan</th>
                                                <th class="text-right">Harga Satuan</th>
                                                <th class="text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr class="font-weight-bold bg-light">
                                                <td colspan="8" class="text-right">Grand Total</td>
                                                <td id="rekap-penjualan-jasa-grand-total" class="text-right">0</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    </div>
                                </div>

                            </div><!-- /.tab-content rekap-subtabs -->
                        </div>
                        <!-- TAB 3: GENERATE PERSEDIAAN BULAN BARU -->
                        <?php
                        $gen_bulan_default = isset($gen_bulan_default) ? (int) $gen_bulan_default : (int) date('n');
                        $gen_tahun_default = isset($gen_tahun_default) ? (int) $gen_tahun_default : (int) date('Y');
                        $gen_tahun_min = isset($gen_tahun_min) ? (int) $gen_tahun_min : 2020;
                        $gen_tahun_max = isset($gen_tahun_max) ? (int) $gen_tahun_max : ((int) date('Y') + 2);
                        $nama_bulan_id = array(
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                        );
                        ?>
                        <?php if (!empty($can_view_persediaan_restricted_tabs)) : ?>
                        <div class="tab-pane fade" id="panel-generate-persediaan" role="tabpanel" aria-labelledby="tab-generate-persediaan">
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <h5 class="mb-2">Generate Persediaan Bulanan</h5>
                                    <p class="text-muted small mb-3">
                                        Untuk Januari 2026, proses mengganti data Januari hanya di <code>persediaan</code>, menyalin seluruh saldo dari
                                        <code>persediaan_12_2025_master</code>, lalu memperbarui beli dan penjualan berdasarkan transaksi bulan Januari.
                                        Tabel <code>tbl_pembelian</code> dan <code>tbl_penjualan</code> hanya dibaca dan tidak diubah.
                                        <em>Hanya user <strong>iwanesia.id@gmail.com</strong>.</em>
                                    </p>
                                    <?php if (empty($can_generate_persediaan)) { ?>
                                    <div class="alert alert-warning py-2">
                                        Akun Anda tidak memiliki akses Generate Persediaan.
                                        Hanya login <strong>iwanesia.id@gmail.com</strong>.
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="gen-recalc-toolbar mb-3">
                                <div class="gen-recalc-toolbar-row">
                                    <div class="gen-recalc-field gen-recalc-field-bulan">
                                        <label for="gen_bulan_persediaan" class="gen-recalc-label">Bulan target</label>
                                        <select id="gen_bulan_persediaan" class="form-control gen-recalc-select-bulan">
                                            <?php foreach ($nama_bulan_id as $num => $label_bulan) { ?>
                                                <option value="<?php echo (int) $num; ?>"<?php echo ((int) $num === $gen_bulan_default) ? ' selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($label_bulan, ENT_QUOTES, 'UTF-8'); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="gen-recalc-field gen-recalc-field-tahun">
                                        <label for="gen_tahun_persediaan" class="gen-recalc-label">Tahun target</label>
                                        <select id="gen_tahun_persediaan" class="form-control gen-recalc-select-tahun">
                                            <?php for ($th = $gen_tahun_max; $th >= $gen_tahun_min; $th--) { ?>
                                                <option value="<?php echo (int) $th; ?>"<?php echo ((int) $th === $gen_tahun_default) ? ' selected' : ''; ?>>
                                                    <?php echo (int) $th; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="gen-recalc-actions">
                                        <button type="button" id="btn-copy-only-persediaan-januari" class="btn btn-warning gen-recalc-btn d-none"<?php echo ((int) $gen_bulan_default === 1 && (int) $gen_tahun_default === 2026) ? '' : ' disabled'; ?>>
                                            <i class="fas fa-copy"></i> Copy Saja (Desember 2025 → Januari 2026)
                                        </button>
                                        <button type="button" id="btn-generate-persediaan-bulan" class="btn btn-secondary gen-recalc-btn" disabled>
                                            <i class="fas fa-sync-alt"></i> Generate Persediaan
                                        </button>
                                        <button type="button" id="btn-cetak-excel-generate" class="btn btn-primary gen-recalc-btn d-none" title="Export semua tabel ke Excel (multi-sheet)">
                                            <i class="fas fa-file-excel"></i> Excel Semua Tabel
                                        </button>
                                        <button type="button" id="btn-cetak-excel-rekonsiliasi-transaksi" class="btn btn-success gen-recalc-btn d-none" title="Rekonsiliasi persediaan vs pembelian, penjualan, produksi, pecah satuan">
                                            <i class="fas fa-file-excel"></i> Excel Rekonsiliasi TRANSAKSI
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-secondary" id="gen-persediaan-info-sumber">
                                <strong>Bulan sumber:</strong> <span id="gen-label-bulan-sumber">—</span>
                                &nbsp;|&nbsp;
                                <strong>Record sumber:</strong> <span id="gen-count-sumber">—</span>
                                &nbsp;|&nbsp;
                                <strong>Record target (sudah ada):</strong> <span id="gen-count-target">—</span>
                                <span id="gen-count-pembelian-barang" class="d-none" aria-hidden="true">0</span>
                                <span id="gen-count-pembelian-jasa" class="d-none" aria-hidden="true">0</span>
                                <span id="gen-count-unit-produk" class="d-none" aria-hidden="true">0</span>
                                <span id="gen-count-penjualan-bulan" class="d-none" aria-hidden="true">0</span>
                            </div>
                            <div class="alert alert-info" id="gen-persediaan-status">
                                Pilih bulan dan tahun target, lalu sistem akan mengecek ketersediaan data.
                            </div>
                            <div class="card card-outline card-success d-none" id="gen-rekap-bulanan-baru">
                                <div class="card-header">
                                    <h3 class="card-title mb-0">Rekap Generate <span id="gen-rekap-bulanan-label"></span></h3>
                                </div>
                                <div class="card-body">
                                    <div class="mb-4">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                            <h5 class="mb-2">1. Saldo <span id="gen-rekap-saldo-label"></span></h5>
                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify mb-2" data-table="#tbl-gen-rekap-saldo" data-filename="Saldo_Bulan_Sebelumnya">
                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="tbl-gen-rekap-saldo" class="table table-sm table-bordered table-striped table-hover display nowrap" style="width:100%;">
                                                <thead><tr>
                                                    <th>ID</th><th>Tanggal Beli</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th>
                                                    <th>SA</th><th>Beli</th><th>Tuj</th><th>Total 10</th><th>Nilai Persediaan</th>
                                                </tr></thead>
                                                <tbody></tbody>
                                                <tfoot><tr>
                                                    <th>TOTAL</th><th></th><th></th><th></th><th></th>
                                                    <th></th><th></th><th></th><th></th><th></th>
                                                </tr></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                            <h5 class="mb-2">2. Data Pembelian <span id="gen-rekap-pembelian-label"></span></h5>
                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify mb-2" data-table="#tbl-gen-rekap-pembelian" data-filename="Rekap_Pembelian">
                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="tbl-gen-rekap-pembelian" class="table table-sm table-bordered table-striped table-hover display nowrap" style="width:100%;">
                                                <thead><tr>
                                                    <th>ID</th><th>Tgl PO</th><th>SPOP</th><th>Supplier</th><th>Uraian</th>
                                                    <th>Jumlah</th><th>Satuan</th><th>Harga Satuan</th><th>Harga Total</th><th>UUID Persediaan</th><th>Status</th>
                                                </tr></thead>
                                                <tbody></tbody>
                                                <tfoot><tr>
                                                    <th>TOTAL</th><th></th><th></th><th></th><th></th>
                                                    <th></th><th></th><th></th><th></th><th></th><th></th>
                                                </tr></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                            <h5 class="mb-2">3. Hasil Pembelian ke Persediaan <span class="gen-rekap-target-label"></span></h5>
                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify mb-2" data-table="#tbl-gen-rekap-pembelian-updated" data-filename="Persediaan_Setelah_Pembelian">
                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="tbl-gen-rekap-pembelian-updated" class="table table-sm table-bordered table-striped table-hover display nowrap" style="width:100%;">
                                                <thead><tr>
                                                    <th>ID</th><th>Tanggal</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th>
                                                    <th>SA</th><th>Beli</th><th>Total 10</th><th>Nilai Persediaan</th>
                                                </tr></thead>
                                                <tbody></tbody>
                                                <tfoot><tr>
                                                    <th>TOTAL</th><th></th><th></th><th></th><th></th>
                                                    <th></th><th></th><th></th><th></th>
                                                </tr></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                            <h5 class="mb-2">4. Data Penjualan <span id="gen-rekap-penjualan-label"></span></h5>
                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify mb-2" data-table="#tbl-gen-rekap-penjualan" data-filename="Data_Penjualan">
                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="tbl-gen-rekap-penjualan" class="table table-sm table-bordered table-striped table-hover display nowrap" style="width:100%;">
                                                <thead><tr>
                                                    <th>ID</th><th>Tgl Jual</th><th>No. Kirim</th><th>Konsumen</th><th>Nama Barang</th>
                                                    <th>Jumlah</th><th>Satuan</th><th>Harga Satuan</th><th>Total Nominal</th><th>Unit</th><th>UUID Persediaan</th><th>HPP Persediaan</th><th>Status</th>
                                                </tr></thead>
                                                <tbody></tbody>
                                                <tfoot><tr>
                                                    <th>TOTAL</th><th></th><th></th><th></th><th></th>
                                                    <th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>
                                                </tr></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                            <h5 class="mb-2">5. Hasil Update Penjualan ke Persediaan <span class="gen-rekap-target-label"></span></h5>
                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify mb-2" data-table="#tbl-gen-rekap-penjualan-updated" data-filename="Persediaan_Setelah_Penjualan">
                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="tbl-gen-rekap-penjualan-updated" class="table table-sm table-bordered table-striped table-hover display nowrap" style="width:100%;">
                                                <thead></thead><tbody></tbody><tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mt-4 d-none" id="gen-rekap-penjualan-unmatched-wrap">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                            <h5 class="mb-2">6. Data Penjualan Belum Masuk ke Persediaan <span class="gen-rekap-target-label"></span></h5>
                                            <span id="gen-rekap-penjualan-unmatched-count" class="badge badge-warning mb-2"></span>
                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify mb-2" data-table="#tbl-gen-rekap-penjualan-unmatched" data-filename="Penjualan_Belum_Masuk_Persediaan">
                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                            </button>
                                        </div>
                                        <div class="alert alert-info py-2 small">
                                            Proses manual hanya memperbarui tabel <code>persediaan</code>. Tabel <code>tbl_penjualan</code> dan <code>tbl_pembelian</code> hanya dibaca. Generate ulang Januari akan membangun ulang data persediaan; proses manual yang belum tercakup otomatis perlu diterapkan kembali.
                                        </div>
                                        <div class="table-responsive">
                                            <table id="tbl-gen-rekap-penjualan-unmatched" class="table table-sm table-bordered table-striped table-hover display nowrap" style="width:100%;">
                                                <thead><tr>
                                                    <th>ID</th><th>Aksi</th><th>Tgl Jual</th><th>No. Kirim</th><th>Nama Barang</th><th>Jumlah</th>
                                                    <th>Satuan</th><th>HPP Persediaan</th><th>Unit</th><th>UUID Persediaan</th><th>Status</th><th>Masalah / Detail</th>
                                                </tr></thead>
                                                <tbody></tbody>
                                                <tfoot><tr>
                                                    <th>TOTAL</th><th></th><th></th><th></th><th></th><th></th>
                                                    <th></th><th></th><th></th><th></th><th></th><th></th>
                                                </tr></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card card-outline card-warning d-none" id="gen-persediaan-link-wrap">
                                <div class="card-body py-2">
                                    <span class="text-muted small">URL proses generate:</span>
                                    <a href="#" id="gen-persediaan-url-link" target="_blank" rel="noopener"></a>
                                </div>
                            </div>
                            <div class="alert alert-info small mb-3" id="gen-recalc-mode-notice">
                                Januari 2026: data target dihapus dan diperbarui hanya pada tabel <code>persediaan</code>. Data
                                <code>tbl_pembelian</code> dan <code>tbl_penjualan</code> bersifat read-only.
                            </div>

                            <div class="card card-outline card-info mb-3 d-none" id="gen-rekon-nilai-wrap">
                                <div class="card-header py-2 d-flex flex-wrap align-items-center justify-content-between">
                                    <h3 class="card-title mb-0">
                                        Rekon Nilai Persediaan: Bulan Sebelumnya vs Hasil Generate
                                    </h3>
                                    <span class="badge badge-secondary" id="gen-rekon-nilai-badge">—</span>
                                </div>
                                <div class="card-body p-2">
                                    <div class="alert alert-light border small py-2 mb-2" id="gen-rekon-nilai-summary">
                                        Ringkasan perbandingan total nilai_persediaan akan tampil di sini.
                                    </div>
                                    <div class="gen-recalc-table-scroll d-none" id="gen-rekon-nilai-table-wrap" style="min-height:180px;max-height:420px;">
                                        <table id="tbl-gen-rekon-nilai" class="table table-sm table-bordered table-hover gen-recalc-dt mb-0" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Masalah</th>
                                                    <th>Nama Barang</th>
                                                    <th>Satuan</th>
                                                    <th>HPP</th>
                                                    <th>Total10 Sumber</th>
                                                    <th>Total10 Target</th>
                                                    <th>Selisih Total10</th>
                                                    <th>Nilai Sumber</th>
                                                    <th>Nilai Target</th>
                                                    <th>Selisih Nilai</th>
                                                    <th>ID Sumber</th>
                                                    <th>ID Target</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-outline card-primary mb-3" id="gen-history-generate-wrap">
                                <div class="card-header py-2">
                                    <h3 class="card-title mb-0">History Generate — Semua bulan (klik Muat untuk cek hasil)</h3>
                                </div>
                                <div class="card-body p-2">
                                    <p class="text-muted small mb-2 px-1" id="gen-history-generate-intro">
                                        Riwayat proses lama tersimpan di database server. Proses baru menampilkan empat datatable hasil copy dan pembelian langsung di bawah tombol Generate.
                                    </p>
                                    <div class="gen-history-generate-dt-wrap table-responsive">
                                        <table id="tbl-gen-history-generate" class="table table-sm table-bordered table-hover gen-recalc-dt mb-0 w-100">
                                            <thead>
                                                <tr>
                                                    <th>Bulan Generate</th>
                                                    <th>Tanggal Klik Generate</th>
                                                    <th>Selesai</th>
                                                    <th>Hapus Target</th>
                                                    <th>Generate</th>
                                                    <th>Pembelian</th>
                                                    <th>Status</th>
                                                    <th>User</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="gen-history-generate-tbody">
                                                <tr><td colspan="9" class="text-muted text-center small">Memuat history...</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-outline card-success" id="gen-recalc-result-wrap">
                                <div class="card-header bg-gradient-success">
                                    <h3 class="card-title text-white mb-0"><i class="fas fa-box-open mr-2"></i>Persediaan Proses Generate</h3>
                                </div>
                                <div class="card-body gen-proses-card-body">
                                    <div id="gen-recalc-summary" class="alert alert-light border mb-3 small text-muted">
                                        Belum ada proses. Klik <strong>Generate Persediaan</strong> untuk menyalin stock bulan sebelumnya dan memproses pembelian bulan target saja.
                                    </div>

                                    <div id="gen-proses-persediaan-mount" class="gen-proses-persediaan-mount">
                                        <div class="d-none" id="gen-copy-sumber-wrap">
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                                <h5 class="mb-0" id="gen-copy-sumber-title">Data Persediaan Bulan Sebelumnya</h5>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge badge-success mr-2" id="gen-copy-sumber-badge">0 record</span>
                                                    <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-copy-bulan-sebelumnya" data-filename="Persediaan_Bulan_Sebelumnya">
                                                        <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="alert alert-light border small py-2 mb-2" id="gen-copy-sumber-summary">
                                                Hasil copy dan pembelian akan tampil di sini setelah Generate Persediaan.
                                            </div>
                                            <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                <table id="tbl-gen-copy-bulan-sebelumnya" class="table table-sm table-bordered table-striped table-hover gen-recalc-dt display nowrap" style="width:100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Nama Barang</th>
                                                            <th>Satuan</th>
                                                            <th>HPP</th>
                                                            <th>SA</th>
                                                            <th>Beli</th>
                                                            <th>Penjualan</th>
                                                            <th>Pecah</th>
                                                            <th>Bahan Prod.</th>
                                                            <th>Total 10 Lama</th>
                                                            <th>Total 10 Hitung</th>
                                                            <th>Total 10 Final</th>
                                                            <th>Tgl Beli</th>
                                                            <th>Status</th>
                                                            <th>Keterangan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th>TOTAL</th>
                                                            <th></th><th></th><th></th><th></th><th></th>
                                                            <th></th><th></th><th></th><th></th><th></th>
                                                            <th></th><th></th><th></th><th></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                        <p class="text-muted text-center py-4 mb-0" id="gen-proses-persediaan-placeholder">
                                            <i class="fas fa-info-circle mr-1"></i>Hasil proses generate akan muncul di sini setelah selesai.
                                        </p>
                                    </div>

                                    <div class="card card-outline card-primary mt-4" id="gen-proses-pembelian-wrap">
                                        <div class="card-header bg-gradient-primary">
                                            <h3 class="card-title text-white mb-0"><i class="fas fa-shopping-cart mr-2"></i>Proses Pembelian</h3>
                                        </div>
                                        <div class="card-body gen-proses-pembelian-card-body">
                                            <div id="gen-proses-pembelian-mount" class="gen-proses-pembelian-mount">
                                                <div class="alert alert-light border small py-2 mb-2" id="gen-pembelian-barang-summary">
                                                    Data <code>tbl_pembelian</code> hasil generate akan tampil di tab di bawah.
                                                </div>
                                                <ul class="nav nav-pills gen-proses-subtabs mb-2" role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" id="tab-gen-pem-barang-match" data-toggle="pill" href="#panel-gen-pem-barang-match" role="tab">
                                                            Pembelian di persediaan <span class="badge badge-light" id="badge-gen-pem-barang-match">0</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="tab-gen-pem-barang-unmatch" data-toggle="pill" href="#panel-gen-pem-barang-unmatch" role="tab">
                                                            Pembelian tidak ada di persediaan <span class="badge badge-light" id="badge-gen-pem-barang-unmatch">0</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane fade show active" id="panel-gen-pem-barang-match" role="tabpanel">
                                                        <div class="d-flex justify-content-end mb-2">
                                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-pembelian-barang-matched" data-filename="Pembelian_Barang_Di_Persediaan">
                                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                            </button>
                                                        </div>
                                                        <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                            <table id="tbl-gen-pembelian-barang-matched" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Tgl PO</th>
                                                                        <th>SPOP</th>
                                                                        <th>Uraian</th>
                                                                        <th>Jumlah</th>
                                                                        <th>Satuan</th>
                                                                        <th>Harga Satuan</th>
                                                                        <th>Harga Total</th>
                                                                        <th>UUID Persediaan</th>
                                                                        <th>ID Persediaan</th>
                                                                        <th>Beli Baru</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody></tbody>
                                                                <tfoot>
                                                                    <tr>
                                                                        <th>TOTAL</th>
                                                                        <th></th><th></th><th></th><th></th><th></th>
                                                                        <th></th><th></th><th></th><th></th><th></th><th></th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="panel-gen-pem-barang-unmatch" role="tabpanel">
                                                        <div class="d-flex justify-content-end mb-2">
                                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-pembelian-barang-unmatched" data-filename="Pembelian_Barang_Belum_Ada">
                                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                            </button>
                                                        </div>
                                                        <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                            <table id="tbl-gen-pembelian-barang-unmatched" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Tgl PO</th>
                                                                        <th>SPOP</th>
                                                                        <th>Uraian</th>
                                                                        <th>Jumlah</th>
                                                                        <th>Satuan</th>
                                                                        <th>Harga Satuan</th>
                                                                        <th>Harga Total</th>
                                                                        <th>UUID Persediaan</th>
                                                                        <th>Keterangan</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card card-outline card-info mt-4" id="gen-proses-pembelian-jasa-wrap">
                                        <div class="card-header bg-gradient-info">
                                            <h3 class="card-title text-white mb-0"><i class="fas fa-concierge-bell mr-2"></i>Proses Pembelian Jasa</h3>
                                        </div>
                                        <div class="card-body">
                                            <div id="gen-proses-pembelian-jasa-mount">
                                                <div class="alert alert-light border small py-2 mb-2" id="gen-pembelian-jasa-summary">
                                                    Data <code>tbl_pembelian_jasa</code> hasil generate akan tampil di tab di bawah.
                                                </div>
                                                <ul class="nav nav-pills gen-proses-subtabs mb-2" role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" id="tab-gen-pem-jasa-match" data-toggle="pill" href="#panel-gen-pem-jasa-match" role="tab">
                                                            Pembelian jasa di persediaan <span class="badge badge-light" id="badge-gen-pem-jasa-match">0</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="tab-gen-pem-jasa-unmatch" data-toggle="pill" href="#panel-gen-pem-jasa-unmatch" role="tab">
                                                            Pembelian jasa tidak ada di persediaan <span class="badge badge-light" id="badge-gen-pem-jasa-unmatch">0</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane fade show active" id="panel-gen-pem-jasa-match" role="tabpanel">
                                                        <div class="d-flex justify-content-end mb-2">
                                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-pembelian-jasa-matched" data-filename="Pembelian_Jasa_Di_Persediaan">
                                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                            </button>
                                                        </div>
                                                        <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                            <table id="tbl-gen-pembelian-jasa-matched" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Tgl PO</th>
                                                                        <th>SPOP</th>
                                                                        <th>Uraian</th>
                                                                        <th>Jumlah</th>
                                                                        <th>Satuan</th>
                                                                        <th>Harga Satuan</th>
                                                                        <th>Harga Total</th>
                                                                        <th>UUID Persediaan</th>
                                                                        <th>ID Persediaan</th>
                                                                        <th>Beli Baru</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody></tbody>
                                                                <tfoot>
                                                                    <tr>
                                                                        <th>TOTAL</th>
                                                                        <th></th><th></th><th></th><th></th><th></th>
                                                                        <th></th><th></th><th></th><th></th><th></th><th></th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="panel-gen-pem-jasa-unmatch" role="tabpanel">
                                                        <div class="d-flex justify-content-end mb-2">
                                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-pembelian-jasa-unmatched" data-filename="Pembelian_Jasa_Belum_Ada">
                                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                            </button>
                                                        </div>
                                                        <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                            <table id="tbl-gen-pembelian-jasa-unmatched" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Tgl PO</th>
                                                                        <th>SPOP</th>
                                                                        <th>Uraian</th>
                                                                        <th>Jumlah</th>
                                                                        <th>Satuan</th>
                                                                        <th>Harga Satuan</th>
                                                                        <th>Harga Total</th>
                                                                        <th>UUID Persediaan</th>
                                                                        <th>Keterangan</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card card-outline card-warning mt-4" id="gen-proses-produksi-wrap">
                                        <div class="card-header bg-gradient-warning">
                                            <h3 class="card-title text-white mb-0"><i class="fas fa-industry mr-2"></i>Proses Produksi</h3>
                                        </div>
                                        <div class="card-body gen-proses-produksi-card-body">
                                            <div id="gen-proses-produksi-mount" class="gen-proses-produksi-mount">
                                                <ul class="nav nav-pills mb-3" id="tabs-gen-produksi" role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" id="tab-gen-prod-hasil" data-toggle="pill" href="#panel-gen-prod-hasil" role="tab">
                                                            Produksi (sys_unit_produk → persediaan) <span class="badge badge-light" id="badge-gen-prod-hasil">0</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="tab-gen-prod-bahan" data-toggle="pill" href="#panel-gen-prod-bahan" role="tab">
                                                            Bahan produksi <span class="badge badge-light" id="badge-gen-prod-bahan">0</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane fade show active" id="panel-gen-prod-hasil" role="tabpanel">
                                                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                                            <div class="alert alert-light border small py-2 mb-0 flex-grow-1 mr-2" id="gen-produksi-summary">
                                                                Hasil insert produksi dari <code>sys_unit_produk</code> akan tampil di sini setelah Generate &amp; Recalculate.
                                                            </div>
                                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-produksi-insert" data-filename="Produksi_Persediaan">
                                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                            </button>
                                                        </div>
                                                        <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                            <table id="tbl-gen-produksi-insert" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Tgl Transaksi</th>
                                                                        <th>Nama Barang</th>
                                                                        <th>Satuan</th>
                                                                        <th>HPP</th>
                                                                        <th>SA</th>
                                                                        <th>Total 10</th>
                                                                        <th>Nilai Persediaan</th>
                                                                        <th>UUID Persediaan</th>
                                                                        <th>ID Persediaan</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody></tbody>
                                                                <tfoot>
                                                                    <tr>
                                                                        <th>TOTAL</th>
                                                                        <th></th><th></th><th></th><th></th>
                                                                        <th></th><th></th><th></th><th></th><th></th><th></th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="panel-gen-prod-bahan" role="tabpanel">
                                                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                                            <div class="alert alert-light border small py-2 mb-0 flex-grow-1 mr-2" id="gen-bahan-produksi-summary">
                                                                Update bahan produksi dari <code>sys_unit_produk_bahan</code> akan tampil di sini setelah Generate &amp; Recalculate.
                                                            </div>
                                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-bahan-produksi" data-filename="Bahan_Produksi_Persediaan">
                                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                            </button>
                                                        </div>
                                                        <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                            <table id="tbl-gen-bahan-produksi" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Tgl Transaksi</th>
                                                                        <th>Nama Bahan</th>
                                                                        <th>Satuan</th>
                                                                        <th>Jumlah Bahan</th>
                                                                        <th>Bahan Produksi</th>
                                                                        <th>Total 10</th>
                                                                        <th>UUID Persediaan</th>
                                                                        <th>ID Persediaan</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody></tbody>
                                                                <tfoot>
                                                                    <tr>
                                                                        <th>TOTAL</th>
                                                                        <th></th><th></th><th></th><th></th>
                                                                        <th></th><th></th><th></th><th></th><th></th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card card-outline card-purple mt-4" id="gen-proses-pecah-satuan-wrap">
                                        <div class="card-header bg-gradient-purple">
                                            <h3 class="card-title text-white mb-0"><i class="fas fa-cut mr-2"></i>Proses Pecah Satuan</h3>
                                        </div>
                                        <div class="card-body gen-proses-pecah-satuan-card-body">
                                            <div id="gen-proses-pecah-satuan-mount" class="gen-proses-pecah-satuan-mount">
                                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                                    <h5 class="mb-0">Pecah Satuan (tbl_pembelian_pecah_satuan → persediaan)</h5>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge badge-purple mr-2" id="gen-pecah-badge" style="background:#6f42c1;">0 record</span>
                                                        <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-pecah-satuan" data-filename="Pecah_Satuan_Persediaan">
                                                            <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="alert alert-light border small py-2 mb-2" id="gen-pecah-summary">
                                                    Hasil update pecah satuan dari <code>tbl_pembelian_pecah_satuan</code> akan tampil di sini setelah Generate &amp; Recalculate.
                                                </div>
                                                <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                    <table id="tbl-gen-pecah-satuan" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Tgl PO</th>
                                                                <th>Uraian</th>
                                                                <th>Satuan</th>
                                                                <th>Jumlah</th>
                                                                <th>Pecah Satuan</th>
                                                                <th>Total 10</th>
                                                                <th>SPOP</th>
                                                                <th>UUID Persediaan</th>
                                                                <th>ID Persediaan</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th>TOTAL</th>
                                                                <th></th><th></th><th></th><th></th>
                                                                <th></th><th></th><th></th><th></th><th></th><th></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card card-outline card-info mt-4" id="gen-proses-penjualan-wrap">
                                        <div class="card-header bg-gradient-info">
                                            <h3 class="card-title text-white mb-0"><i class="fas fa-cash-register mr-2"></i>Proses Penjualan</h3>
                                        </div>
                                        <div class="card-body gen-proses-penjualan-card-body">
                                            <div id="gen-proses-penjualan-mount" class="gen-proses-penjualan-mount">
                                                <div class="alert alert-light border small py-2 mb-2" id="gen-penjualan-summary">
                                                    Hasil proses <code>tbl_penjualan</code> akan tampil di sini setelah Generate &amp; Recalculate.
                                                </div>
                                                <ul class="nav nav-pills mb-3" id="tabs-gen-penjualan" role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" id="tab-gen-pj-match" data-toggle="pill" href="#panel-gen-pj-match" role="tab">
                                                            Penjualan terproses ke persediaan <span class="badge badge-light" id="badge-gen-pj-match">0</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="tab-gen-pj-unmatch" data-toggle="pill" href="#panel-gen-pj-unmatch" role="tab">
                                                            Belum terproses <span class="badge badge-light" id="badge-gen-pj-unmatch">0</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane fade show active" id="panel-gen-pj-match" role="tabpanel">
                                                        <div class="d-flex justify-content-end mb-2">
                                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-penjualan-matched" data-filename="Penjualan_Terproses_Persediaan">
                                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                            </button>
                                                        </div>
                                                        <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                            <table id="tbl-gen-penjualan-matched" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Tgl Jual</th>
                                                                        <th>Nama Barang</th>
                                                                        <th>Satuan</th>
                                                                        <th>Jumlah</th>
                                                                        <th>Konsumen</th>
                                                                        <th>Kolom Unit</th>
                                                                        <th>Penjualan</th>
                                                                        <th>Total 10</th>
                                                                        <th>UUID Persediaan</th>
                                                                        <th>ID Persediaan</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody></tbody>
                                                                <tfoot>
                                                                    <tr>
                                                                        <th>TOTAL</th>
                                                                        <th></th><th></th><th></th><th></th><th></th>
                                                                        <th></th><th></th><th></th><th></th><th></th><th></th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="panel-gen-pj-unmatch" role="tabpanel">
                                                        <div class="d-flex justify-content-end mb-2">
                                                            <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-penjualan-unmatched" data-filename="Penjualan_Belum_Terproses">
                                                                <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel
                                                            </button>
                                                        </div>
                                                        <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">
                                                            <table id="tbl-gen-penjualan-unmatched" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Referensi</th>
                                                                        <th>Tgl Jual</th>
                                                                        <th>Nama Barang</th>
                                                                        <th>Satuan</th>
                                                                        <th>Jumlah</th>
                                                                        <th>Konsumen</th>
                                                                        <th>Unit</th>
                                                                        <th>UUID Persediaan</th>
                                                                        <th>Keterangan</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody></tbody>
                                                                <tfoot>
                                                                    <tr>
                                                                        <th>TOTAL</th>
                                                                        <th></th><th></th><th></th><th></th>
                                                                        <th></th><th></th><th></th><th></th><th></th><th></th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card card-outline card-secondary mt-4" id="gen-proses-persediaan-full-wrap">
                                        <div class="card-header bg-gradient-secondary">
                                            <h3 class="card-title text-white mb-0"><i class="fas fa-clipboard-list mr-2"></i>Verifikasi Persediaan Lengkap</h3>
                                        </div>
                                        <div class="card-body gen-proses-persediaan-full-card-body">
                                            <div id="gen-proses-persediaan-full-mount" class="gen-proses-persediaan-full-mount">
                                                <p class="text-muted text-center py-4 mb-0"><i class="fas fa-info-circle mr-1"></i>Rekap verifikasi persediaan setelah semua proses akan muncul di sini setelah generate selesai.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="gen-recalc-legacy-tables" class="d-none" aria-hidden="true">
                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>1. Data Persediaan — Semua Record Generate <span id="gen-count-persediaan-all" class="badge badge-secondary">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="persediaan_all" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-persediaan-all" class="table table-bordered table-striped gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>Aksi</th><th>ID</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>SA</th><th>Beli</th><th>Total_10</th><th>Keterangan</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>2. Generate — Update Record <span id="gen-count-update" class="badge badge-info">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="generate_update" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-generate-update" class="table table-bordered gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>ID</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>SA</th><th>Beli</th><th>Total_10</th><th>Keterangan</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>3. Generate — Record Baru (Insert) <span id="gen-count-insert" class="badge badge-success">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="generate_insert" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-4">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-generate-insert" class="table table-bordered gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>ID</th><th>UUID</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>SA</th><th>Total_10</th><th>Keterangan</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>Verifikasi Generate vs Bulan Sumber <span id="gen-count-verifikasi" class="badge badge-warning">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="generate_verifikasi" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <p class="small text-muted mb-2">Bandingkan kolom <code>total_10</code> bulan sumber (&gt; 0) dengan record bulan target hasil generate. Status <strong>COCOK</strong> = SA target = total_10 sumber, beli=0, penjualan=0, total_10=SA.</p>
                                    <div class="gen-recalc-dt-block mb-4" id="gen-recalc-verifikasi-wrap">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-verifikasi" class="table table-bordered table-striped gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>Status</th><th>ID Sumber</th><th>ID Target</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SPOP</th>
                                                <th>SA Sumber</th><th>Total_10 Field Sumber</th><th>SA Target</th><th>Beli Target</th><th>Penjualan Target</th><th>Total_10 Target</th><th>Keterangan</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>History Data Bermasalah / Tidak Di-generate <span id="gen-count-masalah" class="badge badge-danger">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="generate_masalah" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <p class="small text-muted mb-2">Catatan proses generate: nilai <code>total_10</code> minus, record dilewati (total_10 &le; 0), dan hasil verifikasi yang tidak cocok — disimpan dengan tanggal/waktu klik Generate.</p>
                                    <div class="gen-recalc-dt-block mb-4" id="gen-recalc-masalah-wrap">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-masalah" class="table table-bordered table-striped gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>Waktu Generate</th><th>Status</th><th>ID Sumber</th><th>ID Target</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Total_10 Sumber</th><th>Keterangan</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <div id="gen-recalc-phase-lanjut" class="d-none">
                                    <hr/>
                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>4. Semua Data Pembelian Diproses <span id="gen-count-pembelian" class="badge badge-secondary">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="pembelian" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-pembelian" class="table table-bordered table-striped gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>Aksi</th><th>Tabel</th><th>ID Pembelian</th><th>ID Persediaan</th><th>Nama</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Jumlah</th><th>Beli Baru</th><th>Keterangan</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>5. Rekap Update Beli (Pembelian → Persediaan) <span id="gen-count-pembelian-update" class="badge badge-info">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="pembelian_update" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-pembelian-update" class="table table-bordered gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>ID Pembelian</th><th>ID Persediaan</th><th>Nama</th><th>Jumlah</th><th>Beli Lama</th><th>Beli Baru</th><th>Total_10</th><th>Keterangan</th><th>Check Total_10</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>6. Record Persediaan Baru dari Pembelian <span id="gen-count-pembelian-baru" class="badge badge-success">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="pembelian_baru" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-4">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-pembelian-baru" class="table table-bordered gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>ID Pembelian</th><th>ID Persediaan</th><th>Nama</th><th>Satuan</th><th>HPP</th><th>Beli</th><th>Keterangan</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <div id="gen-recalc-phase-produksi" class="d-none">
                                    <hr/>
                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>7. Semua Data Produk Jadi Diproses (sys_unit_produk) <span id="gen-count-unit-produk" class="badge badge-secondary">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="unit_produk" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-unit-produk" class="table table-bordered table-striped gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>Aksi</th><th>ID Unit Produk</th><th>ID Persediaan</th><th>Nama</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Unit</th><th>Jumlah Produksi</th><th>SA Baru</th><th>Total_10</th><th>Keterangan</th><th>Check Total_10</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>8. Rekap Insert/Update Produk Jadi → Persediaan <span id="gen-count-unit-produk-update" class="badge badge-info">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="unit_produk_update" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-4">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-unit-produk-update" class="table table-bordered gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>ID Unit Produk</th><th>ID Persediaan</th><th>Nama</th><th>Unit</th><th>Jumlah Produksi</th><th>SA Lama</th><th>SA Baru</th><th>Total_10</th><th>Keterangan</th><th>Check Total_10</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>9. Semua Data Bahan Produksi Diproses (sys_unit_produk_bahan) <span id="gen-count-produksi" class="badge badge-secondary">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="produksi" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-produksi" class="table table-bordered table-striped gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>Aksi</th><th>ID Bahan</th><th>ID Persediaan</th><th>Nama</th><th>Satuan</th><th>HPP</th><th>Unit Produksi</th><th>Jumlah Bahan</th><th>Bahan Produksi Baru</th><th>Total_10</th><th>Keterangan</th><th>Check Total_10</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>10. Rekap Update Bahan Produksi → Persediaan <span id="gen-count-produksi-update" class="badge badge-info">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="produksi_update" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-4">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-produksi-update" class="table table-bordered gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>ID Bahan</th><th>ID Persediaan</th><th>Nama</th><th>Unit Produksi</th><th>Jumlah Bahan</th><th>Bahan Lama</th><th>Bahan Baru</th><th>Total_10</th><th>Sisa Stock</th><th>Keterangan</th><th>Check Total_10</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                    </div><!-- /gen-recalc-phase-produksi -->

                                    <div id="gen-recalc-phase-penjualan" class="d-none">
                                    <hr/>
                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>11. Semua Data Penjualan Diproses (tbl_penjualan) <span id="gen-count-penjualan" class="badge badge-secondary">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="penjualan" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <p class="small text-muted mb-2 px-1">Cocokkan <code>uuid_persediaan</code> di tbl_penjualan ke persediaan bulan target; jika tidak ditemukan, fallback <strong>nama_barang + satuan</strong>. Update: <strong>unit</strong> += jumlah, <strong>penjualan</strong> += jumlah, <strong>total_10</strong> -= jumlah.</p>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-penjualan" class="table table-bordered table-striped gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>Aksi</th><th>ID Penjualan</th><th>ID Persediaan</th><th>UUID Persediaan</th><th>Nama</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Unit</th><th>Jumlah</th><th>Penjualan Baru</th><th>Total_10</th><th>Keterangan</th><th>Check Total_10</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>12. Rekap Update Penjualan Berhasil → Persediaan <span id="gen-count-penjualan-update" class="badge badge-success">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="penjualan_update" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-4">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-penjualan-update" class="table table-bordered gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>ID Penjualan</th><th>ID Persediaan</th><th>UUID Persediaan</th><th>Nama</th><th>Unit</th><th>Jumlah</th><th>Penjualan Lama</th><th>Penjualan Baru</th><th>Unit Lama</th><th>Unit Baru</th><th>Total_10</th><th>Keterangan</th><th>Check Total_10</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                    </div><!-- /gen-recalc-phase-penjualan -->

                                    <div id="gen-recalc-phase-full-only">
                                    <hr/>
                                    <h6 class="mt-4 d-flex align-items-center flex-wrap">
                                        <span>13. Pecah Satuan — Semua Record <span id="gen-count-pecah-satuan" class="badge badge-secondary">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="pecah_satuan" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-pecah-satuan" class="table table-bordered table-striped gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>Aksi</th><th>ID Pecah</th><th>ID Sumber</th><th>ID Target</th><th>Nama Sumber</th><th>Satuan</th><th>HPP</th><th>Jumlah Pecah</th><th>Pecah Baru</th><th>Total_10 Sumber</th><th>Nama Baru</th><th>Satuan Baru</th><th>HPP Baru</th><th>Jumlah Baru</th><th>SA Target</th><th>Total_10 Target</th><th>Keterangan</th><th>Check Total_10</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="mt-2 d-flex align-items-center flex-wrap">
                                        <span>14. Pecah Satuan — Update Record <span id="gen-count-pecah-satuan-update" class="badge badge-info">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="pecah_satuan_update" title="Cetak tabel ini ke Excel"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll">
                                        <table id="tbl-gen-recalc-pecah-satuan-update" class="table table-bordered gen-recalc-dt">
                                            <thead><tr>
                                                <th>No</th><th>ID Pecah</th><th>ID Sumber</th><th>ID Target</th><th>Nama Sumber</th><th>Nama Baru</th><th>Jumlah Pecah</th><th>Jumlah Baru</th><th>Pecah Baru</th><th>Total_10 Sumber</th><th>SA Target</th><th>Total_10 Target</th><th>Keterangan</th><th>Check Total_10</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                    </div><!-- /gen-recalc-phase-full-only -->
                                    </div><!-- /gen-recalc-phase-lanjut -->
                                    </div><!-- /gen-recalc-legacy-tables -->
                                </div>
                            </div>

                            <div class="card card-outline card-success mt-3 d-none" id="gen-recalc-summary-wrap">
                                <div class="card-header">
                                    <h3 class="card-title">Rekap Hasil Generate &amp; Recalculate Pembelian</h3>
                                </div>
                                <div class="card-body p-2">
                                    <p class="text-muted small mb-3 px-1" id="gen-recalc-summary-intro">
                                        Tabel rekap di bawah menampilkan hasil generate dan recalculate pembelian untuk bulan target yang dipilih.
                                    </p>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>1. Persediaan Asli Bulan Sebelumnya <span id="gen-sum-count-persediaan-lalu" class="badge badge-secondary">0</span></span>
                                        <span class="text-muted small ml-2" id="gen-sum-label-persediaan-lalu"></span>
                                        <button type="button" class="btn btn-xs btn-outline-success btn-gen-recalc-summary-excel ml-2 mb-1" data-jenis="persediaan_bulan_lalu"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-sum-persediaan-lalu" class="table table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt">
                                            <thead><tr><th>No</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SA</th><th>SPOP</th><th>Beli</th><th>Total 10</th><th>Nilai Persediaan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>2. Persediaan Total Bulan Target (Barang &amp; Jasa) <span id="gen-sum-count-persediaan-target" class="badge badge-primary">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-success btn-gen-recalc-summary-excel ml-2 mb-1" data-jenis="persediaan_total_target"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-sum-persediaan-target" class="table table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt">
                                            <thead><tr><th>No</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SA</th><th>SPOP</th><th>Beli</th><th>Total 10</th><th>Nilai Persediaan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>3. Pembelian Masuk ke Persediaan (Semua) <span id="gen-sum-count-pembelian-semua" class="badge badge-info">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-success btn-gen-recalc-summary-excel ml-2 mb-1" data-jenis="pembelian_semua"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-sum-pembelian-semua" class="table table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt">
                                            <thead><tr><th>No</th><th>Uraian</th><th>Satuan</th><th>Harga Satuan</th><th>Jumlah</th><th>SPOP</th><th>Tgl PO</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>4. Pembelian — Update Beli di Persediaan <span id="gen-sum-count-pembelian-update" class="badge badge-warning">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-success btn-gen-recalc-summary-excel ml-2 mb-1" data-jenis="pembelian_update_beli"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-sum-pembelian-update" class="table table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt">
                                            <thead><tr><th>No</th><th>Aksi</th><th>ID Pembelian</th><th>ID Persediaan</th><th>Nama</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Jumlah</th><th>Record Grup</th><th>Beli Lama</th><th>Beli Baru</th><th>Total 10</th><th>Keterangan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>5. Pembelian — Record Persediaan Baru <span id="gen-sum-count-pembelian-baru" class="badge badge-success">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-success btn-gen-recalc-summary-excel ml-2 mb-1" data-jenis="pembelian_insert_baru"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-sum-pembelian-baru" class="table table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt">
                                            <thead><tr><th>No</th><th>Aksi</th><th>ID Pembelian</th><th>ID Persediaan</th><th>Nama</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Jumlah</th><th>Record Grup</th><th>Beli Baru</th><th>Total 10</th><th>Keterangan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>6. Persediaan Bulan Lalu Tidak Masuk ke Bulan Ini <span id="gen-sum-count-persediaan-tidak-masuk" class="badge badge-danger">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-success btn-gen-recalc-summary-excel ml-2 mb-1" data-jenis="persediaan_sumber_tidak_masuk"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-sum-persediaan-tidak-masuk" class="table table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt">
                                            <thead><tr><th>No</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SA</th><th>SPOP</th><th>Beli</th><th>Total 10</th><th>Nilai Persediaan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>7. Pembelian — SPOP Lebih dari 1 Record <span id="gen-sum-count-pembelian-spop-multi" class="badge badge-dark">0</span></span>
                                        <span class="text-muted small ml-2" id="gen-sum-label-pembelian-spop-multi"></span>
                                        <button type="button" class="btn btn-xs btn-outline-success btn-gen-recalc-summary-excel ml-2 mb-1" data-jenis="pembelian_spop_multi"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-sum-pembelian-spop-multi" class="table table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt">
                                            <thead><tr><th>No</th><th>Status Persediaan</th><th>ID Pembelian</th><th>Uraian</th><th>Satuan</th><th>Harga Satuan</th><th>Jumlah</th><th>SPOP</th><th>Tgl PO</th><th>Jumlah Record SPOP</th><th>Keterangan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>8. Pembelian — SPOP 1 Record Saja <span id="gen-sum-count-pembelian-spop-single" class="badge badge-secondary">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-success btn-gen-recalc-summary-excel ml-2 mb-1" data-jenis="pembelian_spop_single"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-sum-pembelian-spop-single" class="table table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt">
                                            <thead><tr><th>No</th><th>Status Persediaan</th><th>ID Pembelian</th><th>Uraian</th><th>Satuan</th><th>Harga Satuan</th><th>Jumlah</th><th>SPOP</th><th>Tgl PO</th><th>Jumlah Record SPOP</th><th>Keterangan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-outline card-warning mt-3 d-none" id="gen-recalc-gagal-persediaan-wrap">
                                <div class="card-header py-2 bg-warning">
                                    <h3 class="card-title mb-0">
                                        Gagal Memasukan ke Persediaan
                                        <span id="gen-count-gagal-persediaan" class="badge badge-dark ml-1">0</span>
                                    </h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-xs btn-dark btn-gen-recalc-excel" data-jenis="gagal_insert_persediaan" title="Export tabel gagal insert persediaan ke Excel">
                                            <i class="fas fa-file-excel"></i> Excel
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-2">
                                    <p class="text-muted small mb-2 px-1" id="gen-recalc-gagal-persediaan-intro">
                                        Record produk jadi, pembelian baru, atau bahan produksi yang gagal di-insert/update ke tabel persediaan.
                                        Lihat kolom <strong>Masalah / Error</strong> untuk detail penyebabnya.
                                    </p>
                                    <div class="gen-recalc-dt-block mb-0">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll" style="min-height:200px;max-height:480px;">
                                        <table id="tbl-gen-recalc-gagal-persediaan" class="table table-sm table-bordered table-striped gen-recalc-dt mb-0">
                                            <thead><tr>
                                                <th>No</th><th>Fase</th><th>Aksi</th><th>Tabel</th><th>ID Sumber</th><th>ID Target</th>
                                                <th>Nama</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Jumlah</th><th>Masalah / Error</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-outline card-danger mt-3 d-none" id="gen-recalc-gagal-wrap">
                                <div class="card-header py-2 bg-danger">
                                    <h3 class="card-title text-white mb-0">
                                        Gagal Generate atau Recalculate
                                        <span id="gen-count-gagal" class="badge badge-light ml-1">0</span>
                                    </h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-xs btn-light btn-gen-recalc-excel" data-jenis="gagal_generate_recalculate" title="Export tabel gagal ke Excel">
                                            <i class="fas fa-file-excel"></i> Excel
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-2">
                                    <p class="text-muted small mb-2 px-1" id="gen-recalc-gagal-intro">
                                        Record yang gagal diproses saat generate atau recalculate. Lihat kolom <strong>Keterangan</strong> untuk penyebab
                                        (mis. uraian/satuan kosong, sudah ada di persediaan, error database insert).
                                    </p>
                                    <div class="gen-recalc-dt-block mb-0">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll" style="min-height:200px;max-height:480px;">
                                        <table id="tbl-gen-recalc-gagal" class="table table-sm table-bordered table-striped gen-recalc-dt mb-0">
                                            <thead><tr>
                                                <th>No</th><th>Action</th><th>Fase</th><th>Aksi</th><th>Tabel</th><th>ID Sumber</th><th>ID Target</th>
                                                <th>Nama</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Jumlah</th><th>Keterangan</th>
                                            </tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modal-gagal-cek-persediaan" tabindex="-1" role="dialog" aria-labelledby="modalGagalCekPersediaanLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document" style="max-width:96%;">
                                    <div class="modal-content">
                                        <div class="modal-header bg-info text-white py-2">
                                            <h5 class="modal-title" id="modalGagalCekPersediaanLabel">
                                                <i class="fas fa-clipboard-check"></i> Cek ke Persediaan
                                            </h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body pb-2">
                                            <div id="gagal-cek-persediaan-alert" class="mb-2"></div>
                                            <p class="text-muted small mb-2" id="gagal-cek-persediaan-meta">Memuat data...</p>
                                            <div id="gagal-cek-persediaan-loading" class="text-center py-4 text-muted d-none">
                                                <i class="fas fa-spinner fa-spin"></i> Memuat preview persediaan...
                                            </div>
                                            <div id="gagal-cek-persediaan-view">
                                                <div class="gagal-cek-persediaan-dt-wrap">
                                                    <table id="tbl-gagal-cek-persediaan-fields" class="table table-sm table-bordered table-striped mb-0" style="width:100%;font-size:12px;">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th style="width:48px">No</th>
                                                                <th style="width:180px">Field</th>
                                                                <th>Nilai</th>
                                                                <th style="width:88px">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="gagal-cek-persediaan-tbody"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div id="gagal-cek-persediaan-edit" class="d-none">
                                                <form id="form-gagal-cek-persediaan-edit" class="gagal-cek-persediaan-edit-form"></form>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-success btn-sm d-none" id="btn-gagal-cek-persediaan-simpan">
                                                <i class="fas fa-save"></i> Simpan ke Tabel Persediaan
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modal-gen-pj-solusi" tabindex="-1" role="dialog" aria-labelledby="modalGenPjSolusiLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document" style="max-width:96%;">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white py-2">
                                            <h5 class="modal-title" id="modalGenPjSolusiLabel"><i class="fas fa-wrench"></i> Solusi — Pilih Record Persediaan</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body pb-2">
                                            <div id="gen-pj-solusi-alert" class="mb-2"></div>
                                            <p class="text-muted small mb-2" id="gen-pj-solusi-meta"></p>
                                            <div id="gen-pj-solusi-loading" class="text-center py-4 text-muted d-none"><i class="fas fa-spinner fa-spin"></i> Mencari record mirip...</div>
                                            <div class="table-responsive" id="gen-pj-solusi-table-wrap">
                                                <table class="table table-sm table-bordered table-striped mb-0" id="tbl-gen-pj-solusi-mirip">
                                                    <thead class="thead-light"><tr>
                                                        <th>Pilih</th><th>Score</th><th>ID</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SA</th><th>Beli</th><th>Total_10</th><th>Penjualan</th>
                                                    </tr></thead>
                                                    <tbody id="gen-pj-solusi-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-primary btn-sm" id="btn-gen-pj-solusi-proses" disabled><i class="fas fa-check"></i> Proses ke Record Terpilih</button>
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modal-gen-jan-penjualan-manual" tabindex="-1" role="dialog" aria-labelledby="modalGenJanPenjualanManualLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document" style="max-width:96%;">
                                    <div class="modal-content">
                                        <div class="modal-header bg-info text-white py-2">
                                            <h5 class="modal-title" id="modalGenJanPenjualanManualLabel"><i class="fas fa-hand-pointer"></i> Pilih Record Persediaan Januari 2026</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body pb-2">
                                            <div id="gen-jan-penjualan-manual-alert" class="mb-2"></div>
                                            <p class="text-muted small mb-2" id="gen-jan-penjualan-manual-meta"></p>
                                            <div class="alert alert-warning py-2 small">
                                                Pilihan menampilkan nama barang dan satuan yang sama atau mirip tanpa membedakan huruf besar/kecil. Pilih record dengan HPP persediaan lebih kecil dari harga jual dan tanggal beli pada atau sebelum tanggal jual. Pemrosesan tidak mengubah data penjualan/pembelian.
                                            </div>
                                            <div id="gen-jan-penjualan-candidates-loading" class="text-center py-4 text-muted d-none"><i class="fas fa-spinner fa-spin"></i> Memuat data persediaan...</div>
                                            <div class="form-group mb-2">
                                                <input type="search" class="form-control form-control-sm" id="gen-jan-penjualan-candidate-search" placeholder="Cari nama barang, satuan, HPP, atau ID persediaan">
                                            </div>
                                            <div class="table-responsive" style="max-height:55vh;">
                                                <table class="table table-sm table-bordered table-striped mb-0" id="tbl-gen-jan-penjualan-candidates">
                                                    <thead class="thead-light"><tr>
                                                        <th>Pilih</th><th>Score</th><th>ID</th><th>Nama Barang</th><th>Satuan</th><th>Tanggal Beli</th><th>HPP</th><th>SA</th><th>Beli</th><th>Total_10</th><th>Penjualan</th>
                                                    </tr></thead>
                                                    <tbody id="gen-jan-penjualan-candidates-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-primary btn-sm" id="btn-gen-jan-penjualan-manual-apply" disabled><i class="fas fa-check"></i> Proses ke Persediaan Terpilih</button>
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modal-gen-pj-referensi" tabindex="-1" role="dialog" aria-labelledby="modalGenPjReferensiLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document" style="max-width:96%;">
                                    <div class="modal-content">
                                        <div class="modal-header bg-info text-white py-2">
                                            <h5 class="modal-title" id="modalGenPjReferensiLabel"><i class="fas fa-link"></i> Referensi Persediaan</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body pb-2">
                                            <div id="gen-pj-referensi-alert" class="mb-2"></div>
                                            <p class="text-muted small mb-2" id="gen-pj-referensi-meta"></p>
                                            <div id="gen-pj-referensi-loading" class="text-center py-4 text-muted d-none"><i class="fas fa-spinner fa-spin"></i> Memuat persediaan bulan terpilih...</div>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered table-striped mb-0" id="tbl-gen-pj-referensi-persediaan" style="width:100%;">
                                                    <thead class="thead-light"><tr>
                                                        <th>Referensi</th><th>ID</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SA</th><th>Beli</th><th>Penjualan</th><th>Total 10</th><th>UUID</th>
                                                    </tr></thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modal-gen-pj-penyesuaian" tabindex="-1" role="dialog" aria-labelledby="modalGenPjPenyesuaianLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document" style="max-width:96%;">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning py-2">
                                            <h5 class="modal-title" id="modalGenPjPenyesuaianLabel"><i class="fas fa-sliders-h"></i> Penyesuaian Penjualan</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body pb-2">
                                            <div id="gen-pj-penyesuaian-alert" class="mb-2"></div>
                                            <p class="text-muted small mb-2" id="gen-pj-penyesuaian-meta"></p>
                                            <div class="form-group mb-3">
                                                <label class="d-block font-weight-bold small">Jenis penyesuaian</label>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="gen-pj-penyesuaian-tipe-produksi" name="gen_pj_penyesuaian_tipe" class="custom-control-input" value="produksi" checked>
                                                    <label class="custom-control-label" for="gen-pj-penyesuaian-tipe-produksi">Produksi (tambah SA)</label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="gen-pj-penyesuaian-tipe-pecah" name="gen_pj_penyesuaian_tipe" class="custom-control-input" value="pecah">
                                                    <label class="custom-control-label" for="gen-pj-penyesuaian-tipe-pecah">Pecah satuan</label>
                                                </div>
                                            </div>
                                            <div id="gen-pj-penyesuaian-loading" class="text-center py-4 text-muted d-none"><i class="fas fa-spinner fa-spin"></i> Memuat data...</div>
                                            <div id="gen-pj-penyesuaian-pane-mirip">
                                                <p class="small font-weight-bold mb-1">Record persediaan mirip (nama / satuan / hpp)</p>
                                                <div class="table-responsive mb-3">
                                                    <table class="table table-sm table-bordered table-striped mb-0">
                                                        <thead class="thead-light"><tr>
                                                            <th>Pilih</th><th>Score</th><th>ID</th><th>Nama</th><th>Satuan</th><th>HPP</th><th>SA</th><th>Total_10</th>
                                                        </tr></thead>
                                                        <tbody id="gen-pj-penyesuaian-mirip-tbody"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div id="gen-pj-penyesuaian-pane-produksi" class="border rounded p-3 bg-light mb-2">
                                                <div class="form-row">
                                                    <div class="form-group col-md-4 mb-2">
                                                        <label class="small mb-0">Jumlah produksi (SA)</label>
                                                        <input type="number" min="1" class="form-control form-control-sm" id="gen-pj-penyesuaian-jumlah-produksi" value="1">
                                                    </div>
                                                </div>
                                                <p class="text-muted small mb-0">Jumlah produksi harus &ge; jumlah penjualan agar stok cukup sebelum kolom penjualan di-update.</p>
                                            </div>
                                            <div id="gen-pj-penyesuaian-pane-pecah" class="border rounded p-3 bg-light mb-2 d-none">
                                                <div class="form-row">
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small mb-0">ID Pers. Sumber</label>
                                                        <input type="text" class="form-control form-control-sm" id="gen-pj-penyesuaian-id-sumber" readonly>
                                                    </div>
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small mb-0">Jumlah pecah (dari sumber)</label>
                                                        <input type="number" min="1" class="form-control form-control-sm" id="gen-pj-penyesuaian-jumlah-pecah" value="1">
                                                    </div>
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small mb-0">Nama barang baru</label>
                                                        <input type="text" class="form-control form-control-sm" id="gen-pj-penyesuaian-nama-baru" readonly>
                                                    </div>
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small mb-0">Satuan baru</label>
                                                        <input type="text" class="form-control form-control-sm" id="gen-pj-penyesuaian-satuan-baru" readonly>
                                                    </div>
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small mb-0">HPP baru</label>
                                                        <input type="text" class="form-control form-control-sm" id="gen-pj-penyesuaian-hpp-baru">
                                                    </div>
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small mb-0">Jumlah barang baru</label>
                                                        <input type="number" min="1" class="form-control form-control-sm" id="gen-pj-penyesuaian-jumlah-baru" value="1">
                                                    </div>
                                                </div>
                                                <p class="text-muted small mb-0">Nama/satuan baru harus sama dengan penjualan; jumlah baru &ge; jumlah penjualan; unit penjualan harus sesuai satuan.</p>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-warning btn-sm" id="btn-gen-pj-penyesuaian-simpan"><i class="fas fa-save"></i> Simpan &amp; Proses Penjualan</button>
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modal-gen-pecah-proses" tabindex="-1" role="dialog" aria-labelledby="modalGenPecahProsesLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document" style="max-width:96%;">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning py-2">
                                            <h5 class="modal-title" id="modalGenPecahProsesLabel"><i class="fas fa-cut"></i> Proses Record Pecah Satuan</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body pb-2">
                                            <div id="gen-pecah-proses-alert" class="mb-2"></div>
                                            <p class="text-muted small mb-1" id="gen-pecah-proses-meta"></p>
                                            <p class="text-muted small mb-2" id="gen-pecah-proses-bulan-info"></p>
                                            <div id="gen-pecah-proses-loading" class="text-center py-4 text-muted d-none"><i class="fas fa-spinner fa-spin"></i> Memuat data persediaan bulan terpilih...</div>
                                            <div class="table-responsive mb-2">
                                                <table class="table table-sm table-bordered table-striped mb-0" id="tbl-gen-pecah-proses-persediaan">
                                                    <thead class="thead-light"><tr>
                                                        <th>Pilih</th><th>Score</th><th>ID</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SA</th><th>Beli</th><th>Penjualan</th><th>Pecah</th><th>Total_10</th>
                                                    </tr></thead>
                                                    <tbody id="gen-pecah-proses-tbody"></tbody>
                                                </table>
                                            </div>
                                            <p class="text-muted small mb-0">Pilih data persediaan sumber sesuai bulan/tahun terpilih agar sistem menyimpan uuid_persediaan ke record pecah satuan dan tidak gagal berulang.</p>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-warning btn-sm" id="btn-gen-pecah-proses-simpan" disabled><i class="fas fa-save"></i> Proses Record</button>
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-outline card-info mt-3 d-none" id="gen-recalc-extra-wrap">
                                <div class="card-header py-2 bg-info">
                                    <h3 class="card-title text-white mb-0">Rekap Pembelian SPOP &amp; Penjualan ke Persediaan</h3>
                                </div>
                                <div class="card-body p-2">
                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>8. Pembelian — SPOP Lebih dari 1 Record <span id="gen-count-pembelian-spop-multi" class="badge badge-dark">0</span></span>
                                        <span class="text-muted small ml-2" id="gen-label-pembelian-spop-multi"></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="pembelian_spop_multi_status"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-recalc-pembelian-spop-multi" class="table table-sm table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt mb-0">
                                            <thead><tr><th>No</th><th>Status Persediaan</th><th>ID Pembelian</th><th>Uraian</th><th>Satuan</th><th>Harga Satuan</th><th>Jumlah</th><th>SPOP</th><th>Tgl PO</th><th>Jumlah Record SPOP</th><th>Keterangan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>9. Pembelian — SPOP 1 Record Saja <span id="gen-count-pembelian-spop-single" class="badge badge-secondary">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="pembelian_spop_single_status"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-recalc-pembelian-spop-single" class="table table-sm table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt mb-0">
                                            <thead><tr><th>No</th><th>Status Persediaan</th><th>ID Pembelian</th><th>Uraian</th><th>Satuan</th><th>Harga Satuan</th><th>Jumlah</th><th>SPOP</th><th>Tgl PO</th><th>Jumlah Record SPOP</th><th>Keterangan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>10. Penjualan — Berhasil Update ke Persediaan <span id="gen-count-penjualan-berhasil" class="badge badge-success">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="penjualan_berhasil"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-recalc-penjualan-berhasil" class="table table-sm table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt mb-0">
                                            <thead><tr><th>No</th><th>Status Persediaan</th><th>ID Penjualan</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>UUID</th><th>Unit</th><th>Jumlah</th><th>Tgl Jual</th><th>ID Persediaan</th><th>Penjualan Lama</th><th>Penjualan Baru</th><th>Total_10</th><th>Keterangan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>11. Penjualan — Tidak Bisa Update ke Persediaan <span id="gen-count-penjualan-gagal" class="badge badge-danger">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="penjualan_gagal"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <div class="gen-recalc-dt-block mb-3">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-recalc-penjualan-gagal" class="table table-sm table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt mb-0">
                                            <thead><tr><th>No</th><th>Status Persediaan</th><th>ID Penjualan</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>UUID</th><th>Unit</th><th>Jumlah</th><th>Tgl Jual</th><th>Aksi Proses</th><th>Keterangan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>

                                    <h6 class="d-flex align-items-center flex-wrap px-1">
                                        <span>12. Penjualan — UUID Tidak Ada di Pembelian &amp; Persediaan <span id="gen-count-penjualan-uuid-orphan" class="badge badge-warning">0</span></span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-gen-recalc-excel ml-2 mb-1" data-jenis="penjualan_uuid_orphan"><i class="fas fa-file-excel"></i> Excel</button>
                                    </h6>
                                    <p class="text-muted small px-1 mb-2">
                                        Semua record <strong>tbl_penjualan</strong> bulan target yang <strong>uuid_persediaan</strong>-nya tidak ditemukan di
                                        <strong>tbl_pembelian</strong>/<strong>tbl_pembelian_jasa</strong> maupun tabel <strong>persediaan</strong>
                                        (termasuk uuid kosong).
                                    </p>
                                    <div class="gen-recalc-dt-block mb-0">
                                        <div class="gen-recalc-table-scroll gen-recalc-summary-scroll">
                                        <table id="tbl-gen-recalc-penjualan-uuid-orphan" class="table table-sm table-bordered table-striped gen-recalc-dt gen-recalc-summary-dt mb-0">
                                            <thead><tr><th>No</th><th>Status Referensi</th><th>ID Penjualan</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>UUID</th><th>Unit</th><th>Jumlah</th><th>Tgl Jual</th><th>Ada di Pembelian</th><th>Ada di Persediaan</th><th>Keterangan</th></tr></thead>
                                            <tbody></tbody>
                                            <tfoot><tr></tr></tfoot>
                                        </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-outline card-success mt-3" id="gen-rekap-pembelian-bulanan-wrap">
                                <div class="card-header py-2 d-flex flex-wrap align-items-center justify-content-between">
                                    <h3 class="card-title mb-0">Rekonsiliasi Pembelian tbl_pembelian dan persediaan <span id="gen-rekap-pembelian-bulanan-tahun" class="text-muted"></span></h3>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span id="gen-rekap-pembelian-bulanan-status" class="text-muted small mr-2"></span>
                                        <button type="button" id="btn-cetak-excel-gen-rekap-pembelian-bulanan" class="btn btn-success btn-sm">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-2">
                                    <p class="text-muted small mb-2">
                                        Membandingkan jumlah dan nominal pembelian dengan kolom <code>beli</code> persediaan.
                                        Pembelian jasa dikecualikan; periode Januari sampai November (Desember tidak termasuk).
                                    </p>
                                    <div class="table-responsive">
                                        <table id="table-gen-rekap-pembelian-bulanan" class="table table-sm table-bordered table-striped table-hover mb-0" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Bulan-Tahun</th>
                                                    <th class="text-center">Bulan Ke</th>
                                                    <th class="text-right">Jumlah tbl_pembelian</th>
                                                    <th class="text-right">Jumlah persediaan</th>
                                                    <th class="text-right">Selisih jumlah</th>
                                                    <th class="text-right">Nominal tbl_pembelian</th>
                                                    <th class="text-right">Nominal persediaan</th>
                                                    <th class="text-right">Selisih nominal</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                            <tfoot>
                                                <tr class="font-weight-bold bg-light">
                                                    <td colspan="2" class="text-right">Grand Total</td>
                                                    <td id="gen-rekap-pembelian-bulanan-grand-jumlah-pembelian" class="text-right">0</td>
                                                    <td id="gen-rekap-pembelian-bulanan-grand-jumlah-persediaan" class="text-right">0</td>
                                                    <td id="gen-rekap-pembelian-bulanan-grand-selisih-jumlah" class="text-right">0</td>
                                                    <td id="gen-rekap-pembelian-bulanan-grand-nominal-pembelian" class="text-right">0</td>
                                                    <td id="gen-rekap-pembelian-bulanan-grand-nominal-persediaan" class="text-right">0</td>
                                                    <td id="gen-rekap-pembelian-bulanan-grand-selisih-nominal" class="text-right">0</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card card-outline card-info mt-3" id="gen-rekap-pembelian-barang-total-wrap">
                                <div class="card-header py-2 d-flex flex-wrap align-items-center justify-content-between">
                                    <h3 class="card-title mb-0">Pemeriksaan Total Pembelian Barang <span id="gen-rekap-pembelian-barang-total-periode" class="text-muted"></span></h3>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span id="gen-rekap-pembelian-barang-total-status" class="text-muted small mr-2"></span>
                                        <button type="button" id="btn-cetak-excel-gen-rekap-pembelian-barang-total" class="btn btn-success btn-sm">
                                            <i class="fas fa-file-excel"></i> Cetak ke Excel
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-2">
                                    <p class="text-muted small mb-2">
                                        Hanya bulan dan tahun target Generate; record jasa dikecualikan dari <code>tbl_pembelian</code> dan <code>persediaan</code>.
                                    </p>
                                    <div class="table-responsive">
                                        <table id="table-gen-rekap-pembelian-barang-total" class="table table-sm table-bordered table-striped table-hover mb-0" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Periode</th>
                                                    <th class="text-right">Jumlah tbl_pembelian</th>
                                                    <th class="text-right">Jumlah persediaan</th>
                                                    <th class="text-right">Selisih jumlah</th>
                                                    <th class="text-right">Nominal tbl_pembelian</th>
                                                    <th class="text-right">Nominal persediaan</th>
                                                    <th class="text-right">Selisih nominal</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- TAB 4: COMPARE DATA MANUAL - ONLINE -->
                        <?php if (!empty($can_view_persediaan_restricted_tabs)) : ?>
                        <?php
                        $compare_bulan_default = isset($bulan_tampil) && preg_match('/^\d{4}-\d{2}$/', $bulan_tampil)
                            ? $bulan_tampil
                            : date('Y-m');
                        $compare_parts = explode('-', $compare_bulan_default);
                        $compare_bulan_num = isset($compare_parts[1]) ? (int) $compare_parts[1] : (int) date('n');
                        $compare_tahun_num = isset($compare_parts[0]) ? (int) $compare_parts[0] : (int) date('Y');
                        ?>
                        <div class="tab-pane fade" id="panel-compare-manual" role="tabpanel" aria-labelledby="tab-compare-manual">
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <h5 class="mb-2">Compare Data Manual — Online</h5>
                                    <p class="text-muted small mb-0">
                                        Bandingkan data <strong>persediaan</strong> bulan terpilih dengan tabel manual di database.
                                        Cocokkan berdasarkan <strong>nama barang + satuan + hpp + spop</strong>.
                                        Kolom kosong = record tidak ada di sisi tersebut.
                                    </p>
                                    <?php if (empty($can_compare_persediaan)) { ?>
                                    <div class="alert alert-warning py-2">
                                        Akun Anda tidak memiliki akses Compare.
                                        Hanya login <strong>iwanesia.id@gmail.com</strong>.
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="compare_db_tabel_cek" class="mb-1">Pilih tabel database (semua tabel di sistem)</label>
                                    <select id="compare_db_tabel_cek" class="form-control form-control-sm compare-db-tabel-select mb-2"<?php echo empty($can_compare_persediaan) ? ' disabled' : ''; ?>>
                                        <option value="">— Muat daftar tabel —</option>
                                    </select>
                                    <div id="compare-db-tabel-info" class="compare-db-tabel-info d-none mb-3">
                                        <div class="small mb-2">
                                            <span class="text-muted">Nama tabel:</span>
                                            <strong id="compare-db-tabel-nama" class="text-primary">—</strong>
                                        </div>
                                        <button type="button" id="btn-compare-db-cek-data" class="btn btn-outline-info btn-sm"<?php echo empty($can_compare_persediaan) ? ' disabled' : ''; ?>>
                                            <i class="fas fa-search"></i> Cek Data
                                        </button>
                                        <button type="button" id="btn-compare-db-insert-persediaan" class="btn btn-sm ml-1 d-none btn-compare-db-insert-persediaan"<?php echo empty($can_compare_persediaan) ? ' disabled' : ''; ?>>
                                            <i class="fas fa-database"></i> Insert ke tabel Persediaan
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-12">
                                    <small class="text-muted d-block mb-1">Minimal kolom: nama barang, satuan, hpp/harga_satuan, spop</small>
                                    <small class="text-muted d-block mb-2">
                                        Rekomendasi: beri nama file yang jelas dan mudah dikenali,
                                        contoh: <code>persediaan_manual_2025_01.xlsx</code> atau <code>persediaan_manual_2025.csv</code>.
                                        Tabel database dibuat dari <strong>nama file</strong> (tanpa .csv/.xlsx).
                                        Jika nama tabel sudah ada, sistem menambahkan urutan di belakang: <code>_1</code>, <code>_2</code>, dan seterusnya.
                                    </small>
                                    <label for="compare_csv_file" class="mb-1">Pilih file CSV atau Excel XLSX (untuk di-upload menjadi tabel data)</label>
                                    <div class="d-flex flex-wrap align-items-end compare-csv-upload-row">
                                        <div class="custom-file custom-file-sm mb-0 compare-csv-file-wrap">
                                            <input type="file" class="custom-file-input" id="compare_csv_file" accept=".csv,.xlsx,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"<?php echo empty($can_compare_persediaan) ? ' disabled' : ''; ?>>
                                            <label class="custom-file-label" for="compare_csv_file" data-browse="Pilih">Cari / pilih file CSV atau XLSX...</label>
                                        </div>
                                        <div id="compare-csv-upload-info" class="compare-csv-upload-info d-none ml-3 mb-1">
                                            <div class="small mb-1">
                                                <span class="text-muted">File:</span>
                                                <strong id="compare-csv-filename" class="text-dark">—</strong>
                                            </div>
                                            <div class="small mb-1">
                                                <span class="text-muted">Tabel DB:</span>
                                                <strong id="compare-csv-tablename" class="text-primary">—</strong>
                                                <span class="text-muted" id="compare-csv-rowcount"></span>
                                            </div>
                                            <button type="button" id="btn-compare-csv-lihat" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-table"></i> Lihat Data
                                            </button>
                                            <button type="button" id="btn-compare-csv-insert-persediaan" class="btn btn-outline-success btn-sm ml-1">
                                                <i class="fas fa-database"></i> Insert ke Persediaan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3 align-items-end compare-toolbar-row flex-nowrap">
                                <div class="col-auto mb-2">
                                    <label for="compare_bulan_persediaan" class="small mb-1">Bulan</label>
                                    <select id="compare_bulan_persediaan" class="form-control form-control-sm compare-toolbar-control">
                                        <?php foreach ($nama_bulan_id as $num => $label_bulan) { ?>
                                            <option value="<?php echo (int) $num; ?>"<?php echo ((int) $num === $compare_bulan_num) ? ' selected' : ''; ?>>
                                                <?php echo htmlspecialchars($label_bulan, ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-auto mb-2">
                                    <label for="compare_tahun_persediaan" class="small mb-1">Tahun</label>
                                    <select id="compare_tahun_persediaan" class="form-control form-control-sm compare-toolbar-control">
                                        <?php for ($th = $gen_tahun_max; $th >= $gen_tahun_min; $th--) { ?>
                                            <option value="<?php echo (int) $th; ?>"<?php echo ((int) $th === $compare_tahun_num) ? ' selected' : ''; ?>>
                                                <?php echo (int) $th; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-auto mb-2">
                                    <label for="compare_tabel_pilihan" class="small mb-1">pilih tabel untuk di bandingkan / comparing</label>
                                    <select id="compare_tabel_pilihan" class="form-control form-control-sm compare-toolbar-control compare-toolbar-tabel">
                                        <option value="">— Muat daftar tabel —</option>
                                    </select>
                                </div>
                                <div class="col-auto mb-2">
                                    <label class="small mb-1 d-block">&nbsp;</label>
                                    <button type="button" id="btn-compare-tabel" class="btn btn-info btn-sm"<?php echo empty($can_compare_persediaan) ? ' disabled' : ''; ?>>
                                        <i class="fas fa-columns"></i> Compare
                                    </button>
                                    <button type="button" id="btn-compare-excel-all" class="btn btn-success btn-sm ml-1"<?php echo empty($can_compare_persediaan) ? ' disabled' : ''; ?>>
                                        <i class="fas fa-file-excel"></i> Cetak Excel ALL
                                    </button>
                                </div>
                            </div>
                            <div class="alert alert-secondary py-2" id="compare-info-ringkas">
                                <strong>Bulan:</strong> <span id="compare-label-bulan">—</span>
                                &nbsp;|&nbsp; <strong>Tabel:</strong> <span id="compare-label-tabel">—</span>
                                &nbsp;|&nbsp; <strong>Total_10 kosong:</strong> <span id="compare-count-total10">—</span>
                                &nbsp;|&nbsp; <strong>Tidak di tabel manual:</strong> <span id="compare-count-tidak">—</span>
                                &nbsp;|&nbsp; <strong>Tidak di persediaan:</strong> <span id="compare-count-hanya">—</span>
                                &nbsp;|&nbsp; <strong>Cocok:</strong> <span id="compare-count-cocok">—</span>
                            </div>
                            <div class="alert alert-info py-2 mb-3" id="compare-status">
                                Pilih bulan, tahun, dan tabel — lalu klik <strong>Compare</strong>.
                            </div>
                            <div class="card card-outline card-primary d-none mb-3" id="compare-total-summary-card">
                                <div class="card-header py-2">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-calculator mr-1"></i>Ringkasan Total Manual vs Aplikasi
                                    </h6>
                                </div>
                                <div class="card-body py-2">
                                    <div class="table-responsive mb-0">
                                        <table class="table table-bordered table-sm mb-0" style="font-size:13px">
                                            <thead class="thead-light">
                                                <tr><th>Kolom</th><th class="text-right">Manual Excel/CSV</th><th class="text-right">Aplikasi</th><th class="text-right">Selisih</th><th>Hasil</th></tr>
                                            </thead>
                                            <tbody id="compare-total-summary-body">
                                                <tr><td colspan="5" class="text-muted">Belum ada hasil compare.</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <?php
                            $compare_unit_sales_view_columns = array(
                                'sekret' => 'Sekret', 'cetak' => 'Cetak', 'grafikita' => 'Grafikita',
                                'dinas_umum' => 'Dinas Umum', 'atk_rsud' => 'ATK RSUD', 'ppbmp_kbs' => 'PPBMP KBS',
                                'kbs' => 'KBS', 'ppbmp' => 'PPBMP', 'medis' => 'Medis',
                                'siiplah_bosda' => 'Siiplah BOSDA', 'sembako' => 'Sembako', 'fc_gose' => 'FC Gose',
                                'fc_manding' => 'FC Manding', 'fc_psamya' => 'FC Psamya', 'kop_mp' => 'Kop MP',
                                'pu_outsor' => 'PU Outsor', 'pu_buku' => 'PU Buku',
                            );
                            ?>
                            <h6 class="d-flex align-items-center flex-wrap mt-3">
                                <span>Hasil Compare Manual &amp; Persediaan <span id="compare-badge-detail" class="badge badge-primary">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="detail"><i class="fas fa-file-excel"></i> Excel Hasil Compare</button>
                            </h6>
                            <p class="text-muted small mb-2">
                                Urutan nama barang A-Z; baris tanpa pasangan diletakkan setelahnya dan nama kosong di urutan terakhir. Klik header kolom untuk mengurutkan berdasarkan kolom tersebut.
                            </p>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-detail" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Status</th><th>Field Berbeda</th><th>ID Manual</th><th>Nama Manual</th><th>Satuan Manual</th><th>HPP Manual</th><th>SPOP Manual</th><th>SA Manual</th><th>Beli Manual</th><th>TUJ Manual</th>
                                        <?php foreach ($compare_unit_sales_view_columns as $compare_unit_sales_label) { ?><th><?php echo html_escape($compare_unit_sales_label); ?> Manual</th><?php } ?>
                                        <th>Total_10 Manual</th><th>Nilai Manual</th>
                                        <th>ID Persediaan</th><th>Nama Persediaan</th><th>Satuan Persediaan</th><th>HPP Persediaan</th><th>SPOP Persediaan</th><th>SA Persediaan</th><th>Beli Persediaan</th><th>TUJ Persediaan</th>
                                        <?php foreach ($compare_unit_sales_view_columns as $compare_unit_sales_label) { ?><th><?php echo html_escape($compare_unit_sales_label); ?> Persediaan</th><?php } ?>
                                        <th>Total_10 Persediaan</th><th>Nilai Persediaan</th>
                                        <th>Urutan Status</th><th>Urutan Nama</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><?php for ($compare_detail_col = 0; $compare_detail_col < 59; $compare_detail_col++) { ?><th></th><?php } ?></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap mt-3">
                                <span>Perbandingan Penjualan Per Unit <span id="compare-badge-detail-unit-sales" class="badge badge-primary">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="detail_per_unit"><i class="fas fa-file-excel"></i> Excel Penjualan Per Unit</button>
                            </h6>
                            <div class="form-group row align-items-center mb-2">
                                <label for="compare_detail_unit_sales_filter" class="col-auto col-form-label col-form-label-sm">Unit</label>
                                <div class="col-auto">
                                    <select id="compare_detail_unit_sales_filter" class="form-control form-control-sm">
                                        <option value="">Semua unit</option>
                                        <?php foreach ($compare_unit_sales_view_columns as $compare_unit_sales_key => $compare_unit_sales_label) { ?>
                                            <option value="<?php echo html_escape($compare_unit_sales_key); ?>"><?php echo html_escape($compare_unit_sales_label); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <p class="text-muted small mb-2">
                                Pilih unit untuk menampilkan nilai unit tersebut. Kolom Konsumen merangkum konsumen unik dari transaksi untuk barang dan unit terpilih; “Semua unit” menampilkan semua nilai unit.
                            </p>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-detail-unit-sales" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Unit</th><th>Konsumen</th><th>Nama Barang</th>
                                        <?php foreach ($compare_unit_sales_view_columns as $compare_unit_sales_label) {
                                            echo '<th>' . $compare_unit_sales_label . ' Manual</th>';
                                            echo '<th>' . $compare_unit_sales_label . ' Persediaan</th>';
                                            echo '<th>' . $compare_unit_sales_label . ' Nominal Manual</th>';
                                            echo '<th>' . $compare_unit_sales_label . ' Nominal Persediaan</th>';
                                        }
                                        ?>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><?php for ($compare_unit_col = 0; $compare_unit_col < 72; $compare_unit_col++) { ?><th></th><?php } ?></tr></tfoot>
                                </table>
                            </div>
                            <h6 class="d-flex align-items-center flex-wrap mt-3">
                                <span>Hasil Pembanding Penjualan Per Unit: Excel vs tbl_penjualan vs Persediaan <span id="compare-badge-sales-unit-summary" class="badge badge-primary">0</span></span>
                                <button type="button" id="btn-compare-sales-unit-summary-excel" class="btn btn-xs btn-outline-primary ml-2 mb-1" disabled>
                                    <i class="fas fa-file-excel"></i> Cetak Excel Ringkasan Unit
                                </button>
                            </h6>
                            <p class="text-muted small mb-2">
                                Ringkasan per unit dan nama barang. Nilai Excel/Manual, nilai transaksi <code>tbl_penjualan</code>, dan nilai persediaan ditampilkan berdampingan. Selisih diberi warna biru muda dengan font hitam tebal.
                            </p>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-sales-unit-summary" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Status</th><th>Nama Unit</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th>
                                        <th>Jumlah Excel/Manual</th><th>Jumlah tbl_penjualan</th><th>Jumlah Persediaan</th>
                                        <th>Selisih Excel - tbl_penjualan</th><th>Selisih tbl_penjualan - Persediaan</th><th>Field Berbeda</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>
                            <h6 class="d-flex align-items-center flex-wrap mt-3">
                                <span>Perbandingan Transaksi Penjualan <span id="compare-badge-sales-detail" class="badge badge-primary">0</span></span>
                                <button type="button" id="btn-compare-sales-excel" class="btn btn-xs btn-outline-primary ml-2 mb-1" disabled>
                                    <i class="fas fa-file-excel"></i> Excel Compare Penjualan
                                </button>
                            </h6>
                            <p class="text-muted small mb-2">
                                Data transaksi penjualan dibandingkan dengan nilai manual dan persediaan. Perbedaan nama unit, nama konsumen, dan nilai diberi warna.
                            </p>
                            <div id="compare-sales-status" class="alert alert-info py-2" role="status">
                                Jalankan Compare untuk menampilkan snapshot transaksi penjualan.
                            </div>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-sales-detail" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Status</th><th>Nama Unit</th><th>Unit Master</th><th>Nama Konsumen</th><th>Konsumen Master</th>
                                        <th>Nama Barang Transaksi</th><th>Nama Barang Manual</th><th>Nama Barang Persediaan</th>
                                        <th>HPP Transaksi</th><th>HPP Manual</th><th>HPP Persediaan</th>
                                        <th>Satuan Transaksi</th><th>Satuan Manual</th><th>Satuan Persediaan</th>
                                        <th>SPOP</th><th>Tanggal Jual</th><th>Nomor Kirim</th>
                                        <th>Jumlah Transaksi</th><th>Harga Jual</th><th>Total Transaksi</th><th>Jumlah Transaksi per Barang</th><th>Jumlah Manual</th><th>Jumlah Persediaan</th><th>Field Berbeda</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><?php for ($compare_sales_col = 0; $compare_sales_col < 25; $compare_sales_col++) { ?><th></th><?php } ?></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap mt-3">
                                <span>1. Persediaan Total_10 Kosong / 0 <span id="compare-badge-total10" class="badge badge-secondary">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="total10_kosong"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-total10" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Namabarang</th><th>Satuan</th><th>HPP</th><th>SPOP</th><th>Sa</th><th>Beli</th><th>Total_10</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>2. Persediaan Tidak Ada di Tabel Manual <span id="compare-badge-tidak" class="badge badge-warning">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="tidak_di_tabel"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-tidak" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>P_Namabarang</th><th>P_Satuan</th><th>P_HPP</th><th>P_SPOP</th><th>P_SA</th><th>P_Beli</th><th>P_Total_10</th>
                                        <th>C_Nama</th><th>C_Satuan</th><th>C_HPP</th><th>C_SPOP</th><th>C_SA</th><th>C_Beli</th><th>C_Total_10</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>3. Tabel Manual Tidak Ada di Persediaan <span id="compare-badge-hanya" class="badge badge-info">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="hanya_tabel"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-hanya" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Insert ke Persediaan</th><th>P_Namabarang</th><th>P_Satuan</th><th>P_HPP</th><th>P_SPOP</th><th>P_SA</th><th>P_Beli</th><th>P_Total_10</th>
                                        <th>C_Nama</th><th>C_Satuan</th><th>C_HPP</th><th>C_SPOP</th><th>C_SA</th><th>C_Beli</th><th>C_Total_10</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>4. Data Cocok (Persediaan &amp; Tabel Manual) <span id="compare-badge-cocok" class="badge badge-success">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="cocok"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-cocok" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>P_Namabarang</th><th>P_Satuan</th><th>P_HPP</th><th>P_SPOP</th><th>P_SA</th><th>P_Beli</th><th>P_Total_10</th>
                                        <th>C_Nama</th><th>C_Satuan</th><th>C_HPP</th><th>C_SPOP</th><th>C_SA</th><th>C_Beli</th><th>C_Total_10</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap mt-3">
                                <span>5. Pembelian Tidak Ada di Tabel Manual <span id="compare-badge-pembelian-tidak" class="badge badge-danger">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="pembelian_tidak_manual"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-pembelian-tidak" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Tgl PO</th><th>Nama Barang</th><th>SPOP</th><th>Satuan</th><th>Harga Satuan</th><th>Jumlah</th><th>Keterangan</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>6. Penjualan Tidak Ada di Tabel Manual <span id="compare-badge-penjualan-tidak" class="badge badge-danger">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="penjualan_tidak_manual"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-penjualan-tidak" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Tgl Jual</th><th>Nama Barang</th><th>SPOP</th><th>Satuan</th><th>Harga Satuan</th><th>Jumlah</th><th>Keterangan</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>7. Produksi Tidak Ada di Tabel Manual <span id="compare-badge-produksi-tidak" class="badge badge-danger">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="produksi_tidak_manual"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-produksi-tidak" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Nama Barang Bahan</th><th>Satuan Bahan</th><th>Harga Satuan Bahan</th><th>SPOP</th><th>Jumlah Bahan</th><th>Tgl Transaksi</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>8. Pecah Satuan Tidak Ada di Tabel Manual <span id="compare-badge-pecah-tidak" class="badge badge-danger">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="pecah_tidak_manual"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-pecah-tidak" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Uraian</th><th>Satuan</th><th>Harga Satuan</th><th>SPOP</th><th>Jumlah</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>9. Pembelian Manual Tidak Ada di Persediaan <span id="compare-badge-pembelian-manual-tidak-persediaan" class="badge badge-danger">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="pembelian_manual_tidak_persediaan"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-pembelian-manual-tidak-persediaan" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Aksi</th><th>Tgl PO</th><th>Nama Barang</th><th>SPOP</th><th>Satuan</th><th>Harga Satuan</th><th>Jumlah</th><th>Sumber</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <div class="alert alert-info py-2">
                                Tabel 10–12 menampilkan record dari file CSV yang tidak ditemukan di persediaan. Karena CSV tidak memiliki kolom jenis transaksi, record yang sama ditampilkan pada ketiga tabel; kolom sumber menunjukkan tabel CSV yang dipilih.
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>10. Penjualan Manual Tidak Ada di Persediaan <span id="compare-badge-penjualan-manual-tidak-persediaan" class="badge badge-danger">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="penjualan_manual_tidak_persediaan"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-penjualan-manual-tidak-persediaan" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Nama Barang CSV</th><th>Satuan CSV</th><th>HPP CSV</th><th>SPOP CSV</th><th>SA CSV</th><th>Beli CSV</th><th>Total_10 CSV</th><th>Sumber CSV</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>11. Produksi Manual Tidak Ada di Persediaan <span id="compare-badge-produksi-manual-tidak-persediaan" class="badge badge-danger">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="produksi_manual_tidak_persediaan"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-produksi-manual-tidak-persediaan" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Nama Barang CSV</th><th>Satuan CSV</th><th>HPP CSV</th><th>SPOP CSV</th><th>SA CSV</th><th>Beli CSV</th><th>Total_10 CSV</th><th>Sumber CSV</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>

                            <h6 class="d-flex align-items-center flex-wrap">
                                <span>12. Pecah Satuan Manual Tidak Ada di Persediaan <span id="compare-badge-pecah-satuan-manual-tidak-persediaan" class="badge badge-danger">0</span></span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-compare-excel ml-2 mb-1" data-jenis="pecah_satuan_manual_tidak_persediaan"><i class="fas fa-file-excel"></i> Excel</button>
                            </h6>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-compare-pecah-satuan-manual-tidak-persediaan" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Nama Barang CSV</th><th>Satuan CSV</th><th>HPP CSV</th><th>SPOP CSV</th><th>SA CSV</th><th>Beli CSV</th><th>Total_10 CSV</th><th>Sumber CSV</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="panel-cek-data" role="tabpanel" aria-labelledby="tab-cek-data">
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <h5 class="mb-2">Cek Data Persediaan</h5>
                                    <p class="text-muted small mb-0">
                                        Menampilkan hasil Generate terakhir dan hasil Compare yang tersimpan untuk bulan terpilih. Tab ini hanya membaca history dan tidak menjalankan proses.
                                    </p>
                                </div>
                            </div>
                            <div class="row align-items-end mb-3">
                                <div class="col-auto mb-2">
                                    <label for="cekdata_bulan_persediaan" class="small mb-1">Bulan</label>
                                    <select id="cekdata_bulan_persediaan" class="form-control form-control-sm compare-toolbar-control">
                                        <?php foreach ($nama_bulan_id as $num => $label_bulan) { ?>
                                            <option value="<?php echo (int) $num; ?>"<?php echo ((int) $num === $compare_bulan_num) ? ' selected' : ''; ?>>
                                                <?php echo htmlspecialchars($label_bulan, ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-auto mb-2">
                                    <label for="cekdata_tahun_persediaan" class="small mb-1">Tahun</label>
                                    <select id="cekdata_tahun_persediaan" class="form-control form-control-sm compare-toolbar-control">
                                        <?php for ($th = $gen_tahun_max; $th >= $gen_tahun_min; $th--) { ?>
                                            <option value="<?php echo (int) $th; ?>"<?php echo ((int) $th === $compare_tahun_num) ? ' selected' : ''; ?>>
                                                <?php echo (int) $th; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-auto mb-2">
                                    <button type="button" id="btn-cekdata-excel" class="btn btn-success btn-sm" disabled>
                                        <i class="fas fa-file-excel"></i> Cetak Excel
                                    </button>
                                </div>
                            </div>
                            <div id="cekdata-load-progress" class="alert alert-info py-2 mb-3 d-none" role="status" aria-live="polite">
                                <span id="cekdata-load-progress-message"></span>
                                <div class="progress mt-2" style="height:10px;" aria-label="Progress pemuatan data">
                                    <div id="cekdata-load-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-info" role="progressbar" style="width:100%;" aria-valuemin="0" aria-valuemax="100" aria-valuetext="Sedang memuat data"></div>
                                </div>
                            </div>
                            <h5 class="mb-2">Hasil Generate Persediaan</h5>
                            <div id="cekdata-generate-status" class="alert alert-info py-2" role="status">
                                Hasil Generate terakhir akan dimuat berdasarkan bulan dan tahun yang dipilih.
                            </div>
                            <div id="cekdata-generate-results" class="mb-4"></div>
                            <hr class="my-4">
                            <h5 class="mb-2">Compare Data Manual - Online</h5>
                            <div id="cekdata-compare-status" class="alert alert-info py-2" role="status">
                                Hasil compare terakhir akan dimuat berdasarkan bulan dan tahun yang dipilih.
                            </div>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-cekdata-compare-detail" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Status</th><th>Field Berbeda</th><th>ID Manual</th><th>Nama Manual</th><th>Satuan Manual</th><th>HPP Manual</th><th>SPOP Manual</th><th>SA Manual</th><th>Beli Manual</th><th>TUJ Manual</th><th>Total_10 Manual</th><th>Nilai Manual</th>
                                        <th>ID Persediaan</th><th>Nama Persediaan</th><th>Satuan Persediaan</th><th>HPP Persediaan</th><th>SPOP Persediaan</th><th>SA Persediaan</th><th>Beli Persediaan</th><th>TUJ Persediaan</th><th>Total_10 Persediaan</th><th>Nilai Persediaan</th>
                                        <th>Urutan Status</th><th>Urutan Nama</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><?php for ($cekdata_detail_col = 0; $cekdata_detail_col < 25; $cekdata_detail_col++) { ?><th></th><?php } ?></tr></tfoot>
                                </table>
                            </div>
                            <h5 class="mb-2 d-flex align-items-center flex-wrap">
                                <span>Perbandingan Penjualan Per Unit <span id="cekdata-badge-detail-unit-sales" class="badge badge-primary">0</span></span>
                                <button type="button" id="btn-cekdata-detail-unit-sales-excel" class="btn btn-xs btn-outline-primary ml-2 mb-1" disabled>
                                    <i class="fas fa-file-excel"></i> Cetak Excel Per Unit
                                </button>
                            </h5>
                            <div class="form-group row align-items-center mb-2">
                                <label for="cekdata_detail_unit_sales_filter" class="col-auto col-form-label col-form-label-sm">Unit</label>
                                <div class="col-auto">
                                    <select id="cekdata_detail_unit_sales_filter" class="form-control form-control-sm">
                                        <option value="">Semua unit</option>
                                        <?php foreach ($compare_unit_sales_view_columns as $compare_unit_sales_key => $compare_unit_sales_label) { ?>
                                            <option value="<?php echo html_escape($compare_unit_sales_key); ?>"><?php echo html_escape($compare_unit_sales_label); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div id="cekdata-unit-sales-status" class="alert alert-info py-2" role="status">
                                Hasil compare penjualan akan dimuat berdasarkan bulan dan tahun yang dipilih.
                            </div>
                            <p class="text-muted small mb-2">
                                Nilai per unit diambil dari history compare. Kolom Konsumen merangkum konsumen unik dari snapshot transaksi pada barang dan unit terkait.
                            </p>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-cekdata-detail-unit-sales" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Unit</th><th>Konsumen</th><th>Nama Barang</th>
                                        <?php foreach ($compare_unit_sales_view_columns as $compare_unit_sales_label) {
                                            echo '<th>' . html_escape($compare_unit_sales_label) . ' Manual</th>';
                                            echo '<th>' . html_escape($compare_unit_sales_label) . ' Persediaan</th>';
                                            echo '<th>' . html_escape($compare_unit_sales_label) . ' Nominal Manual</th>';
                                            echo '<th>' . html_escape($compare_unit_sales_label) . ' Nominal Persediaan</th>';
                                        } ?>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><?php for ($cekdata_unit_col = 0; $cekdata_unit_col < 72; $cekdata_unit_col++) { ?><th></th><?php } ?></tr></tfoot>
                                </table>
                            </div>
                            <hr class="my-4">
                            <div class="row align-items-end mb-2">
                                <div class="col-md-8">
                                    <h5 class="mb-1">Compare Penjualan dari tbl_penjualan</h5>
                                    <p class="text-muted small mb-2">
                                        Snapshot membandingkan transaksi tbl_penjualan dengan kolom unit pada tabel manual dan persediaan.
                                        Filter perusahaan konsumen dan unit penjual dapat digunakan sendiri-sendiri atau bersamaan.
                                    </p>
                                </div>
                                <div class="col-auto mb-2">
                                    <label for="cekdata_sales_consumer" class="small mb-1">Perusahaan Konsumen</label>
                                    <select id="cekdata_sales_consumer" class="form-control form-control-sm compare-toolbar-control" disabled>
                                        <option value="">— Memuat daftar perusahaan —</option>
                                    </select>
                                </div>
                                <div class="col-auto mb-2">
                                    <label for="cekdata_sales_unit" class="small mb-1">Unit Penjual</label>
                                    <select id="cekdata_sales_unit" class="form-control form-control-sm compare-toolbar-control" disabled>
                                        <option value="">— Memuat daftar unit —</option>
                                    </select>
                                </div>
                                <div class="col-auto mb-2">
                                    <button type="button" id="btn-cekdata-sales-excel" class="btn btn-success btn-sm" disabled>
                                        <i class="fas fa-file-excel"></i> Cetak Excel Compare Penjualan
                                    </button>
                                </div>
                            </div>
                            <div id="cekdata-sales-compare-status" class="alert alert-info py-2" role="status">
                                Hasil compare penjualan tersimpan akan dimuat untuk semua perusahaan dan unit.
                            </div>
                            <div class="compare-dt-wrap mb-4">
                                <table id="table-cekdata-sales-detail" class="table table-bordered table-striped table-sm compare-dt" style="width:100%;font-size:13px;">
                                    <thead><tr>
                                        <th>No</th><th>Status</th><th>Nama Unit</th><th>Unit Master</th><th>Nama Konsumen</th><th>Konsumen Master</th>
                                        <th>Nama Barang Transaksi</th><th>Nama Barang Manual</th><th>Nama Barang Persediaan</th>
                                        <th>HPP Transaksi</th><th>HPP Manual</th><th>HPP Persediaan</th>
                                        <th>Satuan Transaksi</th><th>Satuan Manual</th><th>Satuan Persediaan</th>
                                        <th>SPOP</th><th>Tanggal Jual</th><th>Nomor Kirim</th>
                                        <th>Jumlah Transaksi</th><th>Harga Jual</th><th>Total Transaksi</th><th>Jumlah Transaksi per Barang</th><th>Jumlah Manual</th><th>Jumlah Persediaan</th><th>Field Berbeda</th>
                                    </tr></thead>
                                    <tbody></tbody>
                                    <tfoot><tr><?php for ($cekdata_sales_col = 0; $cekdata_sales_col < 25; $cekdata_sales_col++) { ?><th></th><?php } ?></tr></tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="modal fade" id="modal-compare-csv-preview" tabindex="-1" role="dialog" aria-labelledby="modalCompareCsvPreviewLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document" style="max-width:95%;">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white py-2">
                                        <h5 class="modal-title" id="modalCompareCsvPreviewLabel">Data Tabel Database</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body pb-2">
                                        <p class="text-muted small mb-2" id="compare-csv-preview-meta">
                                            Memuat informasi tabel...
                                        </p>
                                        <div id="compare-csv-preview-loading" class="text-center py-4 text-muted d-none">
                                            <i class="fas fa-spinner fa-spin"></i> Memuat data tabel...
                                        </div>
                                        <div class="compare-csv-preview-dt-wrap">
                                            <table id="table-compare-csv-preview" class="table table-bordered table-striped table-sm" style="width:100%;font-size:12px;">
                                                <thead><tr></tr></thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer py-2">
                                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<link rel="stylesheet" href="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/css/jquery.dataTables.min.css">
<style type="text/css">
    div.dataTables_wrapper { width: 100%; margin: 0 auto; }
    .tab-pane { padding-top: 10px; }
    #swal-excel-progress, #swal-rekap-progress {
        height: 100%;
        width: 0%;
        background: #007bff;
        border-radius: 5px;
        transition: width 0.25s ease;
    }
    #swal-rekap-log {
        max-height: 160px;
        overflow-y: auto;
        font-size: 12px;
        text-align: left;
        margin-top: 10px;
        padding: 8px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }
    #swal-rekap-log .rekap-log-ok { color: #155724; }
    #swal-rekap-log .rekap-log-run { color: #004085; font-weight: bold; }
    .gen-recalc-toolbar-row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 18px 24px;
    }
    .gen-recalc-label {
        display: block;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #343a40;
        white-space: nowrap;
        line-height: 1.25;
    }
    .gen-recalc-field {
        flex: 0 0 auto;
    }
    .gen-recalc-select-bulan {
        width: 222px;
        min-width: 222px;
        max-width: 222px;
        font-size: 21px;
        padding: 9px 15px;
        height: calc(3.375rem + 2px);
    }
    .gen-recalc-select-tahun {
        width: 144px;
        min-width: 144px;
        max-width: 144px;
        font-size: 21px;
        padding: 9px 15px;
        height: calc(3.375rem + 2px);
    }
    .gen-recalc-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 15px;
        flex: 1 1 auto;
        min-width: 0;
    }
    .gen-recalc-actions .gen-recalc-btn {
        white-space: nowrap;
        font-size: 21px;
        font-weight: 600;
        padding: 12px 21px;
        line-height: 1.4;
    }
    .gen-recalc-actions .gen-recalc-btn .fas {
        font-size: 0.95em;
    }
    @media (min-width: 1400px) {
        .gen-recalc-toolbar-row {
            flex-wrap: nowrap;
        }
        .gen-recalc-actions {
            flex-wrap: nowrap;
            justify-content: flex-start;
        }
    }
    @media (min-width: 992px) and (max-width: 1399.98px) {
        .gen-recalc-actions {
            width: 100%;
        }
    }
    /* Tab Generate Persediaan — box lebar penuh, scroll di dalam DataTable */
    #panel-generate-persediaan .gen-recalc-dt-block {
        margin-bottom: 1rem;
        width: 100%;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll {
        display: block;
        width: 100%;
        min-height: 0;
        max-height: none;
        overflow: hidden;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #ffd54f;
        border-radius: 4px;
        background: #fff;
        margin-bottom: 0;
        box-shadow: 0 0 5px rgba(255, 193, 7, 0.65), 0 0 1px rgba(255, 215, 0, 0.95);
    }
    #panel-generate-persediaan .gen-recalc-summary-scroll {
        width: 100%;
        min-height: 0;
        max-height: none;
        overflow: hidden;
    }
    #panel-generate-persediaan .gen-recalc-dt-paging-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.35rem 0.5rem 0.5rem;
        border: 1px solid #ffd54f;
        border-top: none;
        border-radius: 0 0 4px 4px;
        background: #fffef5;
        font-size: 14px;
        box-shadow: 0 0 4px rgba(255, 193, 7, 0.35);
    }
    #panel-generate-persediaan .gen-recalc-dt-paging-bar .dataTables_info,
    #panel-generate-persediaan .gen-recalc-dt-paging-bar .dataTables_paginate {
        margin: 0;
        padding: 0;
        float: none;
    }
    #panel-generate-persediaan .gen-recalc-summary-scroll + .gen-recalc-dt-paging-bar {
        margin-top: 0;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_wrapper .dataTables_info,
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_wrapper .dataTables_paginate {
        display: none;
    }
    #panel-generate-persediaan .gen-recalc-summary-scroll .dataTables_wrapper .dataTables_info,
    #panel-generate-persediaan .gen-recalc-summary-scroll .dataTables_wrapper .dataTables_paginate {
        display: none;
    }
    #panel-generate-persediaan #gen-recalc-summary-wrap .card-body {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    #panel-generate-persediaan table.gen-recalc-summary-dt tr.gen-recalc-row-subtotal td,
    #panel-generate-persediaan table.gen-recalc-summary-dt tr.gen-recalc-row-subtotal th {
        background: #c8e6c9 !important;
        font-weight: 700;
        border-top: 2px solid #66bb6a;
    }
    #panel-generate-persediaan table.gen-recalc-summary-dt tfoot th {
        position: sticky;
        bottom: 0;
        z-index: 2;
        background: #e8f5e9;
        font-weight: 700;
        border-top: 2px solid #81c784;
        white-space: nowrap;
    }
    #panel-generate-persediaan table.gen-recalc-dt tfoot th {
        position: sticky;
        bottom: 0;
        z-index: 2;
        background: #e8f5e9;
        font-weight: 700;
        border-top: 2px solid #81c784;
        white-space: nowrap;
    }
    #panel-generate-persediaan table.gen-recalc-dt tfoot th.gen-recalc-foot-total-label,
    #panel-generate-persediaan table.gen-recalc-summary-dt tfoot th.gen-recalc-foot-total-label {
        text-align: left;
    }
    #panel-generate-persediaan table.gen-recalc-dt tfoot th.gen-recalc-foot-num,
    #panel-generate-persediaan table.gen-recalc-summary-dt tfoot th.gen-recalc-foot-num {
        text-align: right;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_scrollFoot {
        overflow: hidden !important;
    }
    #panel-generate-persediaan .gen-recalc-dt-block.mb-4 {
        margin-bottom: 1.5rem;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_wrapper {
        width: 100%;
        max-width: 100%;
        margin-bottom: 0;
        font-size: 15px;
        overflow: hidden;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_scroll {
        width: 100% !important;
        overflow: hidden;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_scrollHead {
        overflow: hidden !important;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_scrollBody {
        overflow: auto !important;
        border-bottom: 1px solid #dee2e6;
    }
    #panel-generate-persediaan table.gen-recalc-dt {
        width: 100% !important;
        min-width: 100%;
        margin-bottom: 0;
        font-size: 15px;
        line-height: 1.5;
    }
    #panel-generate-persediaan table.gen-recalc-dt thead th {
        position: sticky;
        top: 0;
        z-index: 3;
        background: #e9ecef;
        color: #212529;
        font-size: 15px;
        font-weight: 600;
        white-space: nowrap;
        padding: 10px 14px;
        vertical-align: middle;
        border-bottom: 2px solid #dee2e6;
        box-shadow: inset 0 -1px 0 #dee2e6;
    }
    #panel-generate-persediaan table.gen-recalc-dt tbody td {
        font-size: 15px;
        padding: 9px 14px;
        vertical-align: top;
        white-space: nowrap;
    }
    #panel-generate-persediaan table.gen-recalc-dt tbody td.gen-recalc-cell-wrap,
    #panel-generate-persediaan table.gen-recalc-dt thead th.gen-recalc-cell-wrap {
        white-space: normal;
        word-break: break-word;
        min-width: 140px;
        max-width: 300px;
    }
    #panel-generate-persediaan table.gen-recalc-dt thead th:nth-last-child(-n+2),
    #panel-generate-persediaan table.gen-recalc-dt tbody td:nth-last-child(-n+2) {
        white-space: normal;
        word-break: break-word;
        min-width: 140px;
        max-width: 320px;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dtfc-fixed-left,
    #panel-generate-persediaan .gen-recalc-table-scroll .DTFC_LeftWrapper table.dataTable tbody td,
    #panel-generate-persediaan .gen-recalc-table-scroll .DTFC_LeftWrapper table.dataTable thead th,
    #panel-generate-persediaan .gen-recalc-table-scroll .DTFC_LeftWrapper table.dataTable tfoot th {
        background: #fff;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dtfc-fixed-left-head,
    #panel-generate-persediaan .gen-recalc-table-scroll .DTFC_LeftHeadWrapper table.dataTable thead th,
    #panel-generate-persediaan .gen-recalc-table-scroll .DTFC_LeftFootWrapper table.dataTable tfoot th {
        background: #e9ecef !important;
        z-index: 5;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dtfc-fixed-left,
    #panel-generate-persediaan .gen-recalc-table-scroll .DTFC_LeftWrapper {
        z-index: 4;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_scrollBody {
        border-bottom: 1px solid #dee2e6;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_length,
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_filter,
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_info,
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_paginate {
        position: sticky;
        left: 0;
        width: 100%;
        min-width: max-content;
        background: #fff;
        padding: 6px 8px;
        font-size: 13px;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll .dataTables_paginate {
        padding-bottom: 8px;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll::-webkit-scrollbar-thumb {
        background: #adb5bd;
        border-radius: 5px;
    }
    #panel-generate-persediaan .gen-recalc-table-scroll::-webkit-scrollbar-track {
        background: #f1f3f5;
    }
    #panel-generate-persediaan #gen-persediaan-info-sumber,
    #panel-generate-persediaan #gen-persediaan-status,
    #panel-generate-persediaan #gen-persediaan-link-wrap,
    #panel-generate-persediaan #gen-rekon-nilai-wrap,
    #panel-generate-persediaan #gen-history-generate-wrap,
    #panel-generate-persediaan #gen-recalc-result-wrap,
    #panel-generate-persediaan #gen-recalc-summary-wrap,
    #panel-generate-persediaan #gen-recalc-gagal-persediaan-wrap,
    #panel-generate-persediaan #gen-recalc-gagal-wrap,
    #panel-generate-persediaan #gen-recalc-extra-wrap,
    #panel-generate-persediaan #gen-rekap-pembelian-bulanan-wrap,
    #panel-generate-persediaan #gen-rekap-pembelian-barang-total-wrap,
    #panel-generate-persediaan #gen-recalc-mode-notice,
    #panel-generate-persediaan #btn-copy-only-persediaan-januari,
    #panel-generate-persediaan #btn-cetak-excel-generate,
    #panel-generate-persediaan #btn-cetak-excel-rekonsiliasi-transaksi {
        display: none !important;
    }
    #btn-generate-persediaan-bulan.gen-recalc-running {
        cursor: wait;
        opacity: 0.85;
    }
    #btn-generate-persediaan-bulan:disabled { cursor: not-allowed; opacity: 0.72; }
    #btn-compare-tabel:disabled { cursor: not-allowed; opacity: 0.72; }
    #btn-generate-persediaan-bulan.btn-success { color: #fff; }
    #btn-generate-persediaan-bulan.btn-danger { color: #fff; }
    #gen-persediaan-status.alert-success { color: #155724; background: #d4edda; border-color: #c3e6cb; }
    #gen-persediaan-status.alert-danger { color: #721c24; background: #f8d7da; border-color: #f5c6cb; }
    #recalc-status.alert-success { color: #155724; background: #d4edda; border-color: #c3e6cb; }
    #recalc-status.alert-danger { color: #721c24; background: #f8d7da; border-color: #f5c6cb; }
    #swal-recalc-log {
        max-height: 180px;
        overflow-y: auto;
        font-size: 11px;
        text-align: left;
        margin-top: 10px;
        padding: 8px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }
    #swal-recalc-progress {
        height: 100%;
        width: 0%;
        background: #17a2b8;
        border-radius: 5px;
        transition: width 0.25s ease;
    }
    #table-persediaan tfoot th,
    table.persediaan-tab-dt tfoot th {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        font-weight: 600;
        vertical-align: middle;
        padding: 6px 8px;
    }
    #table-persediaan tfoot th.persediaan-foot-total-label,
    table.persediaan-tab-dt tfoot th.persediaan-foot-total-label {
        text-align: right;
        white-space: nowrap;
    }
    #table-persediaan tfoot th.persediaan-foot-num,
    table.persediaan-tab-dt tfoot th.persediaan-foot-num {
        text-align: right;
        white-space: nowrap;
    }
    .persediaan-tab-dt-wrap,
    .persediaan-dt-area-scroll {
        width: 100%;
        overflow: visible;
        max-height: none;
    }
    /* Tab Compare — box tabel: border kuning, scroll vertikal di body DT, horizontal hanya di DT */
    #panel-compare-manual .compare-dt-wrap,
    #panel-cek-data .compare-dt-wrap,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
        overflow-y: visible;
        box-sizing: border-box;
        border: 2px solid #ffeb3b;
        border-radius: 6px;
        padding: 6px 8px 8px;
        margin-bottom: 1rem;
        background: #fffef5;
        box-shadow: 0 0 0 1px rgba(255, 235, 59, 0.45), inset 0 0 12px rgba(255, 249, 196, 0.35);
    }
    #panel-compare-manual .compare-dt-wrap .dataTables_wrapper,
    #panel-cek-data .compare-dt-wrap .dataTables_wrapper,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap .dataTables_wrapper {
        width: 100% !important;
        max-width: 100%;
        overflow: hidden;
        margin: 0;
    }
    #table-cekdata-compare-detail tbody td.compare-cell-mismatch {
        background-color: #7FBFCF !important;
        color: #7F0000 !important;
        font-weight: 700;
    }
    #table-compare-detail tbody td.compare-cell-mismatch {
        background-color: #B9E3F0 !important;
        color: #000000 !important;
        font-weight: 700;
        font-size: 14px;
        transition: background-color 0.2s ease;
    }
    #table-compare-detail-unit-sales tbody td.compare-cell-mismatch {
        background-color: #B9E3F0 !important;
        color: #000000 !important;
        font-weight: 700;
        font-size: 14px;
        transition: background-color 0.2s ease;
    }
    #table-cekdata-detail-unit-sales tbody td.compare-cell-mismatch {
        background-color: #B9E3F0 !important;
        color: #000000 !important;
        font-weight: 700;
        font-size: 14px;
        transition: background-color 0.2s ease, color 0.2s ease;
    }
    #table-cekdata-sales-detail tbody td.compare-cell-mismatch,
    #table-compare-sales-detail tbody td.compare-cell-mismatch {
        background-color: #B9E3F0 !important;
        color: #000000 !important;
        font-weight: 700;
        font-size: 14px;
        transition: background-color 0.2s ease, color 0.2s ease;
    }
    #table-compare-sales-unit-summary tbody td.compare-cell-mismatch,
    #table-cekdata-sales-unit-summary tbody td.compare-cell-mismatch {
        background-color: #B9E3F0 !important;
        color: #000000 !important;
        font-weight: 700;
        font-size: 14px;
        transition: background-color 0.2s ease;
    }
    #table-gen-manual-compare-summary tbody td.compare-cell-mismatch {
        background-color: #B9E3F0 !important;
        color: #000000 !important;
        font-weight: 700;
        font-size: 14px;
    }
    #panel-compare-manual .compare-dt-wrap .dataTables_scroll,
    #panel-cek-data .compare-dt-wrap .dataTables_scroll,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap .dataTables_scroll {
        width: 100% !important;
        overflow: hidden;
    }
    #panel-compare-manual .compare-dt-wrap .dataTables_scrollHead,
    #panel-cek-data .compare-dt-wrap .dataTables_scrollHead,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap .dataTables_scrollHead {
        overflow: hidden !important;
    }
    #panel-compare-manual .compare-dt-wrap .dataTables_scrollBody,
    #panel-cek-data .compare-dt-wrap .dataTables_scrollBody,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap .dataTables_scrollBody {
        overflow-x: auto !important;
        overflow-y: auto !important;
        width: 100% !important;
    }
    #panel-compare-manual .compare-dt-wrap tfoot th,
    #panel-cek-data .compare-dt-wrap tfoot th,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap tfoot th {
        background: #fffde7;
        border-top: 2px solid #ffeb3b;
        font-weight: 700;
        white-space: nowrap;
    }
    #panel-compare-manual .compare-dt-wrap tfoot th.compare-foot-total-label,
    #panel-cek-data .compare-dt-wrap tfoot th.compare-foot-total-label,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap tfoot th.compare-foot-total-label {
        text-align: right;
    }
    #panel-compare-manual .compare-dt-wrap tfoot th.compare-foot-num,
    #panel-cek-data .compare-dt-wrap tfoot th.compare-foot-num,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap tfoot th.compare-foot-num {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
    /* Sub-tab Barang / Jasa — tab Data Persediaan */
    #persediaan-data-subtabs {
        border: 2px solid #ffeb3b;
        border-radius: 6px;
        padding: 8px 10px 6px;
        background: #fffef8;
        gap: 4px;
    }
    #persediaan-data-subtabs .nav-item {
        margin-bottom: 4px;
    }
    #persediaan-data-subtabs .nav-link {
        font-size: 1rem;
        line-height: 1.5;
        font-style: italic;
        font-weight: 400;
        color: #495057;
        background-color: #f8f9fa;
        border: 1px solid #ced4da;
        border-radius: 4px;
        margin-right: 6px;
        padding: 0.5rem 1rem;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    #persediaan-data-subtabs .nav-link:hover {
        color: #343a40;
        background-color: #e9ecef;
    }
    #persediaan-data-subtabs .nav-link.active,
    #persediaan-data-subtabs .nav-link.active:hover,
    #persediaan-data-subtabs .nav-link.active:focus {
        font-size: 1rem;
        line-height: 1.5;
        font-style: normal;
        font-weight: 700;
        color: #000 !important;
        background-color: #0d47a1 !important;
        border: 2px solid #f48fb1 !important;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.35);
        padding: 0.5rem 1rem;
        text-shadow: 0 0 3px #fff, 0 0 6px #fff, 0 1px 2px rgba(255, 255, 255, 0.9);
    }
    #persediaan-data-subtabs .nav-link.active .badge {
        font-size: 0.875rem;
        font-weight: 700;
        color: #000;
        background-color: #ffeb3b;
        border: 1px solid #f48fb1;
        text-shadow: none;
    }
    #persediaan-data-subtabs .nav-link:not(.active) .badge {
        font-size: 0.875rem;
        font-weight: 400;
        font-style: normal;
    }
    #persediaan-data-subtabs-content {
        border: 1px solid #ffeb3b;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 10px 8px 4px;
        margin-top: -2px;
        background: #fff;
    }
    .persediaan-dt-area-scroll {
        overflow: auto;
        min-height: 420px;
        max-height: calc(100vh - 210px);
    }
    .persediaan-tab-dt-wrap .dataTables_wrapper {
        width: 100%;
        font-size: 15px;
    }
    #panel-compare-manual .compare-dt-wrap .dataTables_wrapper,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap .dataTables_wrapper {
        font-size: 13px;
    }
    .persediaan-tab-dt-wrap .dataTables_scrollHead,
    .persediaan-tab-dt-wrap .dataTables_scrollBody {
        overflow-x: auto !important;
        overflow-y: auto !important;
    }
    .persediaan-tab-dt-wrap table.dataTable thead th,
    .persediaan-tab-dt-wrap table.dataTable tbody td,
    #panel-compare-manual .compare-dt-wrap table.dataTable thead th,
    #panel-compare-manual .compare-dt-wrap table.dataTable tbody td,
    #panel-cek-data .compare-dt-wrap table.dataTable thead th,
    #panel-cek-data .compare-dt-wrap table.dataTable tbody td,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap table.dataTable thead th,
    #modal-compare-csv-preview .compare-csv-preview-dt-wrap table.dataTable tbody td {
        white-space: nowrap;
        font-size: 13px;
        padding: 7px 9px;
    }
    .persediaan-tab-dt-wrap table.dataTable thead th,
    .persediaan-tab-dt-wrap table.dataTable tbody td {
        font-size: 15px;
    }
    .persediaan-tab-dt-wrap table.dataTable th.persediaan-col-money,
    .persediaan-tab-dt-wrap table.dataTable td.persediaan-col-money,
    .persediaan-tab-dt-wrap table.dataTable tfoot th.persediaan-col-money,
    .persediaan-tab-dt-wrap table.dataTable tfoot th.persediaan-foot-num {
        text-align: right !important;
        font-variant-numeric: tabular-nums;
    }
    .persediaan-tab-dt-wrap .dtfc-fixed-left,
    .persediaan-tab-dt-wrap .DTFC_LeftWrapper table.dataTable tbody td,
    .persediaan-tab-dt-wrap .DTFC_LeftWrapper table.dataTable thead th,
    .persediaan-tab-dt-wrap .DTFC_LeftWrapper table.dataTable tfoot th {
        background: #fff;
    }
    .persediaan-tab-dt-wrap .dtfc-fixed-left-head,
    .persediaan-tab-dt-wrap .DTFC_LeftHeadWrapper table.dataTable thead th,
    .persediaan-tab-dt-wrap .DTFC_LeftFootWrapper table.dataTable tfoot th {
        background: #f8f9fa !important;
        z-index: 4;
    }
    .persediaan-tab-dt-wrap .dtfc-fixed-left,
    .persediaan-tab-dt-wrap .DTFC_LeftWrapper {
        z-index: 3;
        box-shadow: 2px 0 4px rgba(0, 0, 0, 0.08);
    }
    .persediaan-jasa-col-tanggal {
        min-width: 108px;
        vertical-align: middle !important;
    }
    .persediaan-jasa-row-aksi {
        white-space: nowrap;
    }
    .persediaan-jasa-row-aksi .btn {
        padding: 0.12rem 0.32rem;
        font-size: 0.72rem;
        line-height: 1.25;
    }
    .persediaan-jasa-row-aksi .btn + .btn {
        margin-left: 2px;
    }
    /* Box Persediaan Proses Generate */
    #gen-recalc-result-wrap .gen-proses-card-body {
        background: linear-gradient(180deg, #f8fff9 0%, #ffffff 120px);
    }
    .gen-proses-persediaan-box {
        border: 1px solid #c3e6cb;
        border-radius: 10px;
        padding: 1rem 1.1rem 1.25rem;
        background: #fff;
        box-shadow: 0 4px 18px rgba(40, 167, 69, 0.08);
    }
    .gen-proses-title {
        font-weight: 700;
        color: #155724;
    }
    .gen-proses-check-card {
        border-radius: 10px;
        padding: 1rem 1.1rem;
        height: 100%;
        border: 2px solid #dee2e6;
        background: #fafafa;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .gen-proses-check-card.is-ok {
        border-color: #28a745;
        background: linear-gradient(135deg, #f0fff4 0%, #ffffff 100%);
        box-shadow: 0 2px 12px rgba(40, 167, 69, 0.12);
    }
    .gen-proses-check-card.is-fail {
        border-color: #dc3545;
        background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
        box-shadow: 0 2px 12px rgba(220, 53, 69, 0.1);
    }
    .gen-proses-check-head {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 1.05rem;
    }
    .gen-proses-check-icon {
        font-size: 1.35rem;
        line-height: 1;
    }
    .gen-proses-check-desc {
        font-size: 0.92rem;
        color: #495057;
    }
    .gen-proses-check-values {
        list-style: none;
        padding-left: 0;
        font-size: 0.95rem;
    }
    .gen-proses-check-values li {
        padding: 0.2rem 0;
        border-bottom: 1px dashed #e9ecef;
    }
    .gen-proses-check-values li:last-child {
        border-bottom: none;
    }
    .gen-proses-rekap-badges .badge {
        font-size: 0.82rem;
        font-weight: 600;
    }
    .gen-proses-hero-card {
        border-radius: 12px;
        padding: 1rem 1.1rem 0.85rem;
        border: 2px solid #dee2e6;
        background: #fafafa;
        height: 100%;
    }
    .gen-proses-hero-card.is-ok {
        border-color: #28a745;
        background: linear-gradient(145deg, #e8f8ec 0%, #ffffff 55%);
        box-shadow: 0 3px 14px rgba(40, 167, 69, 0.14);
    }
    .gen-proses-hero-card.is-fail {
        border-color: #dc3545;
        background: linear-gradient(145deg, #fdecec 0%, #ffffff 55%);
        box-shadow: 0 3px 14px rgba(220, 53, 69, 0.1);
    }
    .gen-proses-hero-label {
        font-weight: 700;
        font-size: 0.95rem;
        color: #343a40;
        margin-bottom: 0.65rem;
    }
    .gen-proses-hero-check {
        font-size: 1.1rem;
    }
    .gen-proses-hero-flow {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        justify-content: space-between;
        gap: 0.35rem;
        margin-bottom: 0.65rem;
    }
    .gen-proses-hero-item {
        flex: 1 1 28%;
        min-width: 72px;
        text-align: center;
        padding: 0.45rem 0.35rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid #e9ecef;
    }
    .gen-proses-hero-key {
        display: block;
        font-size: 0.72rem;
        color: #6c757d;
        line-height: 1.25;
        margin-bottom: 0.2rem;
    }
    .gen-proses-hero-val {
        display: block;
        font-size: 1.05rem;
        color: #212529;
        word-break: break-word;
    }
    .gen-proses-hero-rp {
        font-size: 0.92rem;
    }
    .gen-proses-hero-eq {
        flex: 0 0 auto;
        align-self: center;
        font-weight: 800;
        font-size: 1.15rem;
        color: #28a745;
        padding: 0 0.15rem;
    }
    .gen-proses-hero-card.is-fail .gen-proses-hero-eq {
        color: #dc3545;
    }
    .gen-proses-hero-note {
        font-size: 0.82rem;
        color: #495057;
        border-top: 1px dashed #dee2e6;
        padding-top: 0.5rem;
    }
    .gen-proses-section {
        border: 1px solid #e3e6ea;
        border-radius: 10px;
        padding: 1rem;
        background: #fcfcfc;
    }
    .gen-proses-section-sumber {
        border-left: 4px solid #17a2b8;
    }
    .gen-proses-section-target {
        border-left: 4px solid #28a745;
    }
    .gen-proses-section-title {
        font-weight: 700;
        font-size: 1.1rem;
    }
    .gen-proses-subtabs .nav-link {
        font-size: 0.95rem;
        font-weight: 600;
    }
    .gen-proses-persediaan-box .persediaan-tab-dt-wrap table.persediaan-tab-dt {
        font-size: 16px !important;
    }
    .gen-proses-persediaan-box .persediaan-tab-dt-wrap .dataTables_wrapper {
        font-size: 16px;
    }
    .gen-proses-tab-content .persediaan-tab-dt-wrap {
        margin-top: 0.25rem;
    }
    .gen-proses-persediaan-full-box {
        border-top: 3px solid #6c757d;
        padding-top: 0.5rem;
    }
    .gen-proses-persediaan-full-box .gen-proses-hero-flow-wrap {
        flex-wrap: wrap;
    }
    .gen-proses-persediaan-full-box .text-purple {
        color: #6f42c1 !important;
    }
    #gen-proses-persediaan-full-wrap .gen-proses-persediaan-full-card-body {
        padding-top: 0.75rem;
    }
    .gen-proses-persediaan-full-box .persediaan-tab-dt-wrap table.persediaan-tab-dt {
        font-size: 16px !important;
    }
    .gen-proses-persediaan-full-box .persediaan-tab-dt-wrap .dataTables_wrapper {
        font-size: 16px;
    }
    .gen-proses-excel-toolbar {
        position: relative;
        z-index: 2;
    }
    .gen-proses-excel-toolbar .btn-gen-proses-excel {
        font-weight: 600;
        letter-spacing: 0.02em;
    }
    #gen-proses-pembelian-wrap .gen-proses-pembelian-card-body {
        background: linear-gradient(180deg, #f0f7ff 0%, #ffffff 120px);
    }
    .gen-proses-pembelian-box {
        border: 1px solid #b8daff;
        border-radius: 10px;
        padding: 1rem 1.1rem 1.25rem;
        background: #fff;
        box-shadow: 0 4px 18px rgba(0, 123, 255, 0.08);
    }
    .gen-proses-pembelian-dt-wrap {
        overflow: visible;
    }
    .gen-proses-pembelian-dt-wrap table.gen-proses-pembelian-dt {
        font-size: 15px;
    }
    .gen-proses-pembelian-dt-wrap table.gen-proses-pembelian-dt thead th {
        white-space: nowrap;
        vertical-align: middle;
        background: #e9f2ff;
        font-size: 14px;
    }
    .gen-proses-pembelian-dt-wrap table.gen-proses-pembelian-dt tbody td,
    .gen-proses-pembelian-dt-wrap table.gen-proses-pembelian-dt tfoot th {
        font-size: 15px;
    }
    #gen-proses-produksi-wrap .gen-proses-produksi-card-body {
        background: linear-gradient(180deg, #fff8e8 0%, #ffffff 120px);
    }
    .gen-proses-produksi-box {
        border: 1px solid #ffdf7e;
        border-radius: 10px;
        padding: 1rem 1.1rem 1.25rem;
        background: #fff;
        box-shadow: 0 4px 18px rgba(255, 193, 7, 0.12);
    }
    .gen-proses-produksi-dt-wrap {
        overflow: visible;
    }
    .gen-proses-produksi-dt-wrap table.gen-proses-produksi-dt {
        font-size: 15px;
    }
    .gen-proses-produksi-dt-wrap table.gen-proses-produksi-dt thead th {
        white-space: nowrap;
        vertical-align: middle;
        background: #fff3cd;
        font-size: 14px;
    }
    .gen-proses-produksi-dt-wrap table.gen-proses-produksi-dt tbody td,
    .gen-proses-produksi-dt-wrap table.gen-proses-produksi-dt tfoot th {
        font-size: 15px;
    }
    #gen-proses-penjualan-wrap .gen-proses-penjualan-card-body {
        padding: 1rem 1.25rem 1.25rem;
    }
    #gen-proses-pecah-satuan-wrap .card-header.bg-gradient-purple {
        background: linear-gradient(135deg, #6f42c1 0%, #563d7c 100%) !important;
        color: #fff;
    }
    #gen-proses-pecah-satuan-wrap .gen-proses-pecah-satuan-card-body {
        padding: 1rem 1.25rem 1.25rem;
    }
    .gen-proses-pecah-satuan-box {
        border-radius: 8px;
    }
    .gen-proses-pecah-tabs .nav-link {
        font-weight: 600;
        border-radius: 20px;
        margin-right: 6px;
    }
    .gen-proses-penjualan-box {
        border-radius: 8px;
    }
    .gen-proses-penjualan-tabs .nav-link {
        font-weight: 600;
        border-radius: 20px;
        margin-right: 6px;
    }
    .gen-proses-produksi-tabs .nav-link {
        font-weight: 600;
        border-radius: 20px;
        margin-right: 6px;
    }
    .gen-prod-riil-stat {
        border-radius: 12px;
        padding: 0.85rem 1rem;
        height: 100%;
        border: 1px solid transparent;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
    }
    .gen-prod-riil-stat-produk {
        background: linear-gradient(135deg, #fff8e1 0%, #ffe082 100%);
        border-color: #ffca28;
    }
    .gen-prod-riil-stat-bahan {
        background: linear-gradient(135deg, #e3f2fd 0%, #90caf9 100%);
        border-color: #42a5f5;
    }
    .gen-prod-riil-stat-margin {
        background: linear-gradient(135deg, #e8f5e9 0%, #a5d6a7 100%);
        border-color: #66bb6a;
    }
    .gen-prod-riil-stat-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        opacity: 0.85;
        margin-bottom: 0.25rem;
    }
    .gen-prod-riil-stat-val {
        display: block;
        font-size: 1.25rem;
        font-weight: 700;
        color: #2c3e50;
    }
    .gen-prod-riil-card {
        border: 1px solid #ffe082;
        border-radius: 12px;
        overflow: hidden;
    }
    .gen-prod-riil-card-head {
        background: linear-gradient(120deg, #f57c00 0%, #ffb300 55%, #ffca28 100%);
        color: #fff;
        border-bottom: 0;
        padding: 0.9rem 1.1rem;
    }
    .gen-prod-riil-name {
        font-size: 1.05rem;
    }
    .gen-prod-riil-head-metrics {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem 1.25rem;
        margin-top: 0.5rem;
    }
    @media (min-width: 768px) {
        .gen-prod-riil-head-metrics {
            margin-top: 0;
        }
    }
    .gen-prod-riil-metric span {
        display: block;
        font-size: 0.7rem;
        text-transform: uppercase;
        opacity: 0.85;
    }
    .gen-prod-riil-metric strong {
        font-size: 0.95rem;
    }
    .gen-prod-riil-bahan-table thead th {
        background: #fff8e1;
        font-size: 0.8rem;
        white-space: nowrap;
        border-top: 0;
    }
    .gen-prod-riil-dt thead th {
        background: linear-gradient(180deg, #fff8e1 0%, #ffe082 100%) !important;
        color: #5d4037;
        font-weight: 700;
        font-size: 13px;
        border-bottom: 2px solid #ffb300 !important;
    }
    .gen-prod-riil-dt tbody tr:hover {
        background: #fffde7 !important;
    }
    .gen-prod-riil-dt tfoot th {
        background: #fff3cd !important;
        border-top: 2px solid #f57c00 !important;
        color: #4e342e;
    }
    .gen-prod-riil-bahan-table tbody td {
        font-size: 0.9rem;
        vertical-align: middle;
    }
    .gen-prod-riil-total-row th {
        background: #fff3cd;
        border-top: 2px solid #ffb300;
        font-size: 0.9rem;
        white-space: nowrap;
    }
    .gen-prod-riil-total-row.is-plus th:nth-child(7),
    .gen-prod-riil-total-row.is-plus th:nth-child(8) {
        color: #1b5e20;
    }
    .gen-prod-riil-total-row.is-minus th:nth-child(7),
    .gen-prod-riil-total-row.is-minus th:nth-child(8) {
        color: #b71c1c;
    }
    .gen-prod-riil-formula {
        background: #fafafa;
        border-top: 1px dashed #ffd54f;
    }
    .gen-prod-margin-summary .gen-prod-riil-stat {
        min-height: 72px;
    }
    .gen-proses-penjualan-dt-wrap {
        overflow: visible;
    }
    .gen-proses-penjualan-dt-wrap table.gen-proses-penjualan-dt {
        font-size: 15px;
    }
    .gen-proses-penjualan-dt-wrap table.gen-proses-penjualan-dt thead th {
        white-space: nowrap;
        vertical-align: middle;
        background: #e8f4f8;
        font-size: 14px;
    }
    .gen-proses-penjualan-dt-wrap table.gen-proses-penjualan-dt tbody td,
    .gen-proses-penjualan-dt-wrap table.gen-proses-penjualan-dt tfoot th {
        font-size: 15px;
    }
    .gen-proses-pembelian-dt-wrap .dataTables_wrapper,
    .gen-proses-produksi-dt-wrap .dataTables_wrapper,
    .gen-proses-penjualan-dt-wrap .dataTables_wrapper {
        width: 100%;
    }
    .gen-proses-pembelian-dt-wrap .dataTables_scrollBody,
    .gen-proses-produksi-dt-wrap .dataTables_scrollBody,
    .gen-proses-penjualan-dt-wrap .dataTables_scrollBody {
        border-bottom: 1px solid #dee2e6;
    }
    table.gen-proses-pembelian-dt tfoot.gen-proses-dt-tfoot th,
    table.gen-proses-produksi-dt tfoot.gen-proses-dt-tfoot th,
    table.gen-proses-penjualan-dt tfoot.gen-proses-dt-tfoot th {
        font-weight: 700 !important;
        background: #f1f3f5;
        border-top: 2px solid #495057;
        white-space: nowrap;
    }
    #gen-recalc-result-wrap .persediaan-tab-dt-wrap table.dataTable thead th,
    #gen-recalc-result-wrap .persediaan-tab-dt-wrap table.dataTable tbody td,
    #gen-recalc-result-wrap .persediaan-tab-dt-wrap table.dataTable tfoot th {
        font-size: 16px !important;
    }
    #gen-recalc-result-wrap .gen-proses-pembelian-dt-wrap .dataTables_wrapper,
    #gen-recalc-result-wrap .gen-proses-produksi-dt-wrap .dataTables_wrapper,
    #gen-recalc-result-wrap .gen-proses-penjualan-dt-wrap .dataTables_wrapper {
        font-size: 15px;
    }
    #gen-history-generate-wrap .gen-history-generate-dt-wrap .dataTables_wrapper {
        font-size: 13px;
    }
    #gen-history-generate-wrap .gen-history-generate-dt-wrap .dataTables_filter input {
        margin-left: 0.35em;
    }
    #gen-history-generate-wrap #tbl-gen-history-generate tbody tr[data-history-id] {
        cursor: pointer;
    }
    .gen-recalc-process-swal.swal2-popup {
        width: 34em;
        max-width: 92vw;
    }
    .gen-recalc-swal-animate-in {
        animation: genRecalcSwalIn 0.22s ease-out;
    }
    @keyframes genRecalcSwalIn {
        from { opacity: 0; transform: scale(0.94) translateY(-6px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .gen-recalc-swal-spinner-ring {
        width: 52px;
        height: 52px;
        border: 4px solid #e9ecef;
        border-top-color: #28a745;
        border-right-color: #17a2b8;
        border-radius: 50%;
        animation: genRecalcSpin 0.85s linear infinite;
    }
    @keyframes genRecalcSpin {
        to { transform: rotate(360deg); }
    }
    .gen-recalc-swal-pulse-dots span {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #28a745;
        margin: 0 4px;
        animation: genRecalcDotPulse 1.1s ease-in-out infinite;
    }
    .gen-recalc-swal-pulse-dots span:nth-child(2) { animation-delay: 0.18s; }
    .gen-recalc-swal-pulse-dots span:nth-child(3) { animation-delay: 0.36s; }
    @keyframes genRecalcDotPulse {
        0%, 80%, 100% { opacity: 0.35; transform: scale(0.85); }
        40% { opacity: 1; transform: scale(1.15); }
    }
    .gen-recalc-process-swal .swal2-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1e5631;
    }
    .gen-recalc-process-swal .gen-recalc-swal-progress-track {
        height: 10px;
        background: #e9ecef;
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 8px;
    }
    .gen-recalc-process-swal .gen-recalc-swal-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #28a745, #20c997, #17a2b8);
        background-size: 200% 100%;
        border-radius: 5px;
        transition: width 0.35s ease;
        animation: genRecalcBarShine 2s linear infinite;
    }
    @keyframes genRecalcBarShine {
        0% { background-position: 0% 50%; }
        100% { background-position: 200% 50%; }
    }
    .gen-recalc-swal-anim-wrap {
        text-align: left;
    }
    .gen-recalc-swal-pulse-icon {
        text-align: center;
        font-size: 2.4rem;
        color: #28a745;
        line-height: 1;
        margin-bottom: 0.75rem;
        animation: genRecalcPulse 1.15s ease-in-out infinite;
    }
    @keyframes genRecalcPulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.82; }
    }
    .gen-recalc-swal-progress-track {
        height: 10px;
        background: #e9ecef;
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 8px;
    }
    .gen-recalc-swal-progress-bar {
        height: 100%;
        min-width: 8%;
        background: linear-gradient(90deg, #28a745, #20c997, #17a2b8, #28a745);
        background-size: 300% 100%;
        animation: genRecalcBarShine 1.8s linear infinite;
        border-radius: 5px;
        transition: width 0.35s ease;
    }
    @keyframes genRecalcBarShine {
        0% { background-position: 0% 50%; }
        100% { background-position: 300% 50%; }
    }
    .compare-toolbar-row .compare-toolbar-control {
        width: 110px;
        min-width: 110px;
    }
    #compare_tahun_persediaan.compare-toolbar-control {
        width: 88px;
        min-width: 88px;
    }
    #compare_tabel_pilihan.compare-toolbar-tabel {
        width: 360px;
        min-width: 270px;
        max-width: 480px;
    }
    .custom-file-sm .custom-file-label,
    .custom-file-sm .custom-file-label::after {
        height: calc(1.8125rem + 2px);
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        line-height: 1.5;
    }
    .compare-csv-file-wrap {
        max-width: 520px;
        min-width: 280px;
        flex: 0 1 520px;
    }
    .compare-csv-upload-info {
        flex: 1 1 240px;
        min-width: 220px;
        padding: 6px 10px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }
    .compare-db-tabel-select {
        max-width: 640px;
    }
    .compare-db-tabel-info {
        max-width: 640px;
        padding: 10px 12px;
        background: #e8f4fd;
        border: 1px solid #b8daff;
        border-radius: 4px;
    }
    #btn-compare-db-insert-persediaan.btn-compare-db-insert-persediaan {
        background-color: #ff5252;
        border-color: #e53935;
        color: #fff;
    }
    #btn-compare-db-insert-persediaan.btn-compare-db-insert-persediaan:hover,
    #btn-compare-db-insert-persediaan.btn-compare-db-insert-persediaan:focus {
        background-color: #e53935;
        border-color: #c62828;
        color: #fff;
    }
    .btn-gagal-cek-persediaan {
        white-space: nowrap;
        font-size: 11px;
        padding: 2px 8px;
    }
    #modal-gagal-cek-persediaan .gagal-cek-persediaan-dt-wrap {
        max-height: 58vh;
        overflow: auto;
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }
    #modal-gagal-cek-persediaan .gagal-cek-persediaan-edit-form .form-group {
        margin-bottom: 8px;
    }
    #modal-gagal-cek-persediaan .gagal-cek-persediaan-edit-form label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 2px;
    }
    #modal-gagal-cek-persediaan .gagal-cek-persediaan-edit-form .form-control {
        font-size: 12px;
        height: calc(1.5em + 0.5rem + 2px);
        padding: 0.2rem 0.45rem;
    }
    #tbl-gagal-cek-persediaan-fields td.gagal-cek-field-name {
        font-family: Consolas, monospace;
        font-size: 11px;
        background: #f8f9fa;
    }
    #tbl-gagal-cek-persediaan-fields td.gagal-cek-field-val {
        word-break: break-word;
        font-size: 12px;
    }
</style>

<script>
window.addEventListener('load', function() {
    if (!window.jQuery || !jQuery.fn || !jQuery.fn.dataTable) {
        console.error('Persediaan: jQuery/DataTables belum dimuat. Muat ulang halaman.');
        return;
    }
    var $ = window.jQuery;
    var urlTambahPersediaan = <?php echo json_encode(isset($url_tambah_persediaan) ? $url_tambah_persediaan : site_url('Persediaan/ajax_tambah_persediaan')); ?>;
    var urlGetPersediaanJasa = <?php echo json_encode(isset($url_get_persediaan_jasa) ? $url_get_persediaan_jasa : site_url('Persediaan/ajax_get_persediaan_jasa')); ?>;
    var urlUpdatePersediaanJasa = <?php echo json_encode(isset($url_update_persediaan_jasa) ? $url_update_persediaan_jasa : site_url('Persediaan/ajax_update_persediaan_jasa')); ?>;
    var urlHapusPersediaanJasa = <?php echo json_encode(isset($url_hapus_persediaan_jasa) ? $url_hapus_persediaan_jasa : site_url('Persediaan/ajax_hapus_persediaan_jasa')); ?>;
    var urlHapusPersediaanVerifikasi = <?php echo json_encode(isset($url_hapus_persediaan_verifikasi) ? $url_hapus_persediaan_verifikasi : site_url('Persediaan/ajax_hapus_persediaan_verifikasi')); ?>;
    var urlCekGeneratePersediaan = <?php echo json_encode(isset($url_cek_generate_persediaan) ? $url_cek_generate_persediaan : site_url('Persediaan/ajax_cek_generate_persediaan_bulan')); ?>;
    var urlGenerateStockBulanan = <?php echo json_encode(isset($url_generate_stock_bulanan) ? $url_generate_stock_bulanan : site_url('Persediaan/ajax_generate_stock_bulanan')); ?>;
    var urlGeneratePersediaanRekap = <?php echo json_encode(site_url('Persediaan/ajax_generate_rekap_persediaan_bulanan')); ?>;
    var urlGenerateJanuary2026Master = <?php echo json_encode(site_url('Persediaan/ajax_generate_januari_2026_master')); ?>;
    var urlGenerateJanuary2026SalesCandidates = <?php echo json_encode(site_url('Persediaan/ajax_generate_januari_2026_penjualan_candidates')); ?>;
    var urlGenerateJanuary2026SalesApply = <?php echo json_encode(site_url('Persediaan/ajax_generate_januari_2026_penjualan_apply')); ?>;
    var urlAnalisaGeneratePersediaan = <?php echo json_encode(isset($url_analisa_generate_persediaan) ? $url_analisa_generate_persediaan : site_url('Persediaan/ajax_analisa_generate_persediaan_bulan')); ?>;
    var urlAnalisaRecalculatePersediaan = <?php echo json_encode(isset($url_analisa_recalculate_persediaan) ? $url_analisa_recalculate_persediaan : site_url('Persediaan/ajax_analisa_recalculate_persediaan')); ?>;
    var urlRecalculatePersediaanBatch = <?php echo json_encode(isset($url_recalculate_persediaan_batch) ? $url_recalculate_persediaan_batch : site_url('Persediaan/ajax_recalculate_persediaan_batch')); ?>;
    var urlGenerateRecalculateBatch = <?php echo json_encode(isset($url_generate_recalculate_batch) ? $url_generate_recalculate_batch : site_url('Persediaan/ajax_generate_recalculate_batch')); ?>;
    var urlGenerateCopyOnlyJanuaryPreview = <?php echo json_encode(site_url('Persediaan/ajax_generate_copy_only_januari_2026_preview')); ?>;
    var urlGenerateCopyOnlyJanuary = <?php echo json_encode(site_url('Persediaan/ajax_generate_copy_only_januari_2026')); ?>;
    var urlGenerateCopyBulanSebelumnya = <?php echo json_encode(isset($url_generate_copy_bulan_sebelumnya) ? $url_generate_copy_bulan_sebelumnya : site_url('Persediaan/ajax_generate_copy_bulan_sebelumnya')); ?>;
    var urlGeneratePenjualanReferensiList = <?php echo json_encode(isset($url_generate_penjualan_referensi_list) ? $url_generate_penjualan_referensi_list : site_url('Persediaan/ajax_generate_penjualan_referensi_list')); ?>;
    var urlGeneratePenjualanRefered = <?php echo json_encode(isset($url_generate_penjualan_refered) ? $url_generate_penjualan_refered : site_url('Persediaan/ajax_generate_penjualan_refered')); ?>;
    var urlGenerateProsesPersediaanView = <?php echo json_encode(isset($url_generate_proses_persediaan_view) ? $url_generate_proses_persediaan_view : site_url('Persediaan/ajax_generate_proses_persediaan_view')); ?>;
    var urlGenerateProsesPembelianView = <?php echo json_encode(isset($url_generate_proses_pembelian_view) ? $url_generate_proses_pembelian_view : site_url('Persediaan/ajax_generate_proses_pembelian_view')); ?>;
    var urlGenerateProsesProduksiView = <?php echo json_encode(isset($url_generate_proses_produksi_view) ? $url_generate_proses_produksi_view : site_url('Persediaan/ajax_generate_proses_produksi_view')); ?>;
    var urlGenerateProsesPecahSatuanView = <?php echo json_encode(isset($url_generate_proses_pecah_satuan_view) ? $url_generate_proses_pecah_satuan_view : site_url('Persediaan/ajax_generate_proses_pecah_satuan_view')); ?>;
    var urlGenPecahCariPersediaanSumber = <?php echo json_encode(isset($url_gen_pecah_cari_persediaan_sumber) ? $url_gen_pecah_cari_persediaan_sumber : site_url('Persediaan/ajax_gen_pecah_cari_persediaan_sumber')); ?>;
    var urlGenPecahProsesRecord = <?php echo json_encode(isset($url_gen_pecah_proses_record) ? $url_gen_pecah_proses_record : site_url('Persediaan/ajax_gen_pecah_proses_record')); ?>;
    var urlGenerateProsesPenjualanView = <?php echo json_encode(isset($url_generate_proses_penjualan_view) ? $url_generate_proses_penjualan_view : site_url('Persediaan/ajax_generate_proses_penjualan_view')); ?>;
    var urlGenerateProsesPersediaanFullView = <?php echo json_encode(isset($url_generate_proses_persediaan_full_view) ? $url_generate_proses_persediaan_full_view : site_url('Persediaan/ajax_generate_proses_persediaan_full_view')); ?>;
    var urlGenPenjualanCariPersediaanMirip = <?php echo json_encode(isset($url_gen_penjualan_cari_persediaan_mirip) ? $url_gen_penjualan_cari_persediaan_mirip : site_url('Persediaan/ajax_gen_penjualan_cari_persediaan_mirip')); ?>;
    var urlGenPenjualanApplyPersediaan = <?php echo json_encode(isset($url_gen_penjualan_apply_persediaan) ? $url_gen_penjualan_apply_persediaan : site_url('Persediaan/ajax_gen_penjualan_apply_persediaan')); ?>;
    var urlGenPenjualanPenyesuaianPecah = <?php echo json_encode(isset($url_gen_penjualan_penyesuaian_pecah) ? $url_gen_penjualan_penyesuaian_pecah : site_url('Persediaan/ajax_gen_penjualan_penyesuaian_pecah')); ?>;
    var urlGenPenjualanPenyesuaianProduksi = <?php echo json_encode(isset($url_gen_penjualan_penyesuaian_produksi) ? $url_gen_penjualan_penyesuaian_produksi : site_url('Persediaan/ajax_gen_penjualan_penyesuaian_produksi')); ?>;
    var urlExcelGenerateProses = <?php echo json_encode(isset($url_excel_generate_proses) ? $url_excel_generate_proses : site_url('Persediaan/excel_generate_proses')); ?>;
    var urlLoadGenRecalcHistory = <?php echo json_encode(isset($url_load_gen_recalc_history) ? $url_load_gen_recalc_history : site_url('Persediaan/ajax_load_gen_recalc_history')); ?>;
    var urlGenRecalcSummaryTables = <?php echo json_encode(isset($url_gen_recalc_summary_tables) ? $url_gen_recalc_summary_tables : site_url('Persediaan/ajax_gen_recalc_summary_tables')); ?>;
    var urlGenRecalcExtraTables = <?php echo json_encode(isset($url_gen_recalc_extra_tables) ? $url_gen_recalc_extra_tables : site_url('Persediaan/ajax_gen_recalc_extra_tables')); ?>;
    var urlGenRecalcGagalPreviewPersediaan = <?php echo json_encode(isset($url_gen_recalc_gagal_preview_persediaan) ? $url_gen_recalc_gagal_preview_persediaan : site_url('Persediaan/ajax_gen_recalc_gagal_preview_persediaan')); ?>;
    var urlGenRecalcGagalSavePersediaan = <?php echo json_encode(isset($url_gen_recalc_gagal_save_persediaan) ? $url_gen_recalc_gagal_save_persediaan : site_url('Persediaan/ajax_gen_recalc_gagal_save_persediaan')); ?>;
    var urlGenRecalcSyncGagalSnapshot = <?php echo json_encode(isset($url_gen_recalc_sync_gagal_snapshot) ? $url_gen_recalc_sync_gagal_snapshot : site_url('Persediaan/ajax_gen_recalc_sync_gagal_snapshot')); ?>;
    var urlListHistoryGenerate = <?php echo json_encode(isset($url_list_history_generate) ? $url_list_history_generate : site_url('Persediaan/ajax_list_history_generate')); ?>;
    var urlLoadHistoryGenerate = <?php echo json_encode(isset($url_load_history_generate) ? $url_load_history_generate : site_url('Persediaan/ajax_load_history_generate')); ?>;
    var urlCekDataGenerateLoad = <?php echo json_encode(isset($url_cek_data_generate_load) ? $url_cek_data_generate_load : site_url('Persediaan/ajax_cek_data_generate_load')); ?>;
    var urlExcelGenRecalcSummary = <?php echo json_encode(isset($url_excel_gen_recalc_summary) ? $url_excel_gen_recalc_summary : site_url('Persediaan/excel_gen_recalc_summary')); ?>;
    var urlExcelGenRecalc = <?php echo json_encode(isset($url_excel_gen_recalc) ? $url_excel_gen_recalc : site_url('Persediaan/excel_gen_recalc')); ?>;
    var urlExcelRekonsiliasiTransaksi = <?php echo json_encode(isset($url_excel_rekonsiliasi_transaksi) ? $url_excel_rekonsiliasi_transaksi : site_url('Persediaan/excel_rekonsiliasi_transaksi')); ?>;
    var urlRecalculateExcel = <?php echo json_encode(isset($url_recalculate_excel) ? $url_recalculate_excel : site_url('Persediaan/excel_recalculate')); ?>;
    var urlExcelPersediaan = <?php echo json_encode(isset($url_excel_persediaan) ? $url_excel_persediaan : site_url('Persediaan/excel')); ?>;
    var urlExcelDraftBulanReferensi = <?php echo json_encode(isset($url_excel_draft_bulan_referensi) ? $url_excel_draft_bulan_referensi : site_url('Persediaan/excel_draft_bulan_referensi')); ?>;
    var urlCompareTabelList = <?php echo json_encode(isset($url_compare_tabel_list) ? $url_compare_tabel_list : site_url('Persediaan/ajax_compare_tabel_list')); ?>;
    var urlCompareTabelRun = <?php echo json_encode(isset($url_compare_tabel_run) ? $url_compare_tabel_run : site_url('Persediaan/ajax_compare_tabel_run')); ?>;
    var urlComparePenjualanSave = <?php echo json_encode(isset($url_compare_penjualan_save) ? $url_compare_penjualan_save : site_url('Persediaan/ajax_compare_penjualan_save')); ?>;
    var urlCompareHistoryLoad = <?php echo json_encode(isset($url_compare_history_load) ? $url_compare_history_load : site_url('Persediaan/ajax_compare_history_load')); ?>;
    var urlCompareHistoryExcel = <?php echo json_encode(isset($url_compare_history_excel) ? $url_compare_history_excel : site_url('Persediaan/excel_compare_history')); ?>;
    var urlCompareSalesUnitOptions = <?php echo json_encode(isset($url_compare_sales_unit_options) ? $url_compare_sales_unit_options : site_url('Persediaan/ajax_compare_sales_unit_options')); ?>;
    var urlCompareSalesUnitLoad = <?php echo json_encode(isset($url_compare_sales_unit_load) ? $url_compare_sales_unit_load : site_url('Persediaan/ajax_compare_sales_unit_load')); ?>;
    var urlCompareSalesUnitExcel = <?php echo json_encode(isset($url_compare_sales_unit_excel) ? $url_compare_sales_unit_excel : site_url('Persediaan/excel_compare_sales_unit')); ?>;
    var urlCompareTabelExcel = <?php echo json_encode(isset($url_compare_tabel_excel) ? $url_compare_tabel_excel : site_url('Persediaan/excel_compare_tabel')); ?>;
    var urlCompareTabelExcelAll = <?php echo json_encode(isset($url_compare_tabel_excel_all) ? $url_compare_tabel_excel_all : site_url('Persediaan/excel_compare_tabel_all')); ?>;
    var urlCompareImportCsv = <?php echo json_encode(isset($url_compare_import_csv) ? $url_compare_import_csv : site_url('Persediaan/ajax_compare_import_csv')); ?>;
    var urlCompareTabelPreview = <?php echo json_encode(isset($url_compare_tabel_preview) ? $url_compare_tabel_preview : site_url('Persediaan/ajax_compare_tabel_preview')); ?>;
    var urlCompareInsertToPersediaan = <?php echo json_encode(isset($url_compare_insert_to_persediaan) ? $url_compare_insert_to_persediaan : site_url('Persediaan/ajax_compare_insert_to_persediaan')); ?>;
    var urlCompareInsertRowToPersediaan = <?php echo json_encode(isset($url_compare_insert_row_to_persediaan) ? $url_compare_insert_row_to_persediaan : site_url('Persediaan/ajax_compare_insert_row_to_persediaan')); ?>;
    var urlCompareInsertPembelianToPersediaan = <?php echo json_encode(isset($url_compare_insert_pembelian_to_persediaan) ? $url_compare_insert_pembelian_to_persediaan : site_url('Persediaan/ajax_compare_insert_pembelian_to_persediaan')); ?>;
    var urlCompareCheckInsertEligible = <?php echo json_encode(isset($url_compare_check_insert_eligible) ? $url_compare_check_insert_eligible : site_url('Persediaan/ajax_compare_check_insert_persediaan_eligible')); ?>;
    var userCanGeneratePersediaan = <?php echo !empty($can_generate_persediaan) ? 'true' : 'false'; ?>;
    var userCanComparePersediaan = <?php echo !empty($can_compare_persediaan) ? 'true' : 'false'; ?>;
    var genCekXhr = null;
    var genRecalcBatchRunning = false;
    var genRecalcInFlight = false;
    var genRecalcActiveRequestId = 0;
    var genRecalcWatchdogTimer = null;
    var genRecalcAbortController = null;
    var genRecalcRunnerState = null;
    var GEN_RECALC_REQUEST_TIMEOUT_MS = 95000;
    var GEN_RECALC_RETRY_BASE_DELAY_MS = 1200;
    var GEN_RECALC_VIEW_STEP_TIMEOUT_MS = 90000;
    var genRecalcBgWorker = null;
    var genRecalcBgTimer = null;
    var genRecalcBgTaskId = 0;
    var genRecalcBgTaskFn = null;

    function initGenRecalcBackgroundWorker() {
        if (genRecalcBgWorker || typeof Worker === 'undefined' || typeof Blob === 'undefined' || typeof URL === 'undefined' || typeof URL.createObjectURL !== 'function') {
            return !!genRecalcBgWorker;
        }
        try {
            var workerJs = [
                'var t = null;',
                'self.onmessage = function(e){',
                '  var d = e && e.data ? e.data : {};',
                '  if (d.cmd === "clear") { if (t) { clearTimeout(t); t = null; } return; }',
                '  if (d.cmd === "once") {',
                '    if (t) { clearTimeout(t); t = null; }',
                '    var delay = Math.max(0, parseInt(d.delay, 10) || 0);',
                '    var id = parseInt(d.id, 10) || 0;',
                '    t = setTimeout(function(){ self.postMessage({ id: id }); t = null; }, delay);',
                '  }',
                '};'
            ].join('');
            var blob = new Blob([workerJs], { type: 'application/javascript' });
            var blobUrl = URL.createObjectURL(blob);
            genRecalcBgWorker = new Worker(blobUrl);
            URL.revokeObjectURL(blobUrl);
            genRecalcBgWorker.onmessage = function(e) {
                var d = e && e.data ? e.data : {};
                var id = parseInt(d.id, 10) || 0;
                if (id !== genRecalcBgTaskId || !genRecalcBgTaskFn) {
                    return;
                }
                var fn = genRecalcBgTaskFn;
                genRecalcBgTaskFn = null;
                if (genRecalcBgTimer) {
                    clearTimeout(genRecalcBgTimer);
                    genRecalcBgTimer = null;
                }
                fn();
            };
            return true;
        } catch (eWorker) {
            console.warn('GenRecalc worker fallback timer:', eWorker);
            genRecalcBgWorker = null;
            return false;
        }
    }

    function clearGenRecalcNextRun() {
        genRecalcBgTaskId++;
        genRecalcBgTaskFn = null;
        if (genRecalcBgTimer) {
            clearTimeout(genRecalcBgTimer);
            genRecalcBgTimer = null;
        }
        if (genRecalcBgWorker) {
            try {
                genRecalcBgWorker.postMessage({ cmd: 'clear' });
            } catch (eClearWorker) {}
        }
    }

    function hasGenRecalcPendingRun() {
        return !!genRecalcBgTaskFn || !!genRecalcBgTimer;
    }

    function clearGenRecalcWatchdog() {
        if (genRecalcWatchdogTimer) {
            clearTimeout(genRecalcWatchdogTimer);
            genRecalcWatchdogTimer = null;
        }
    }

    function clearGenRecalcInFlightState() {
        genRecalcInFlight = false;
        clearGenRecalcWatchdog();
        genRecalcAbortController = null;
    }

    function isGenRecalcAbortError(err) {
        if (!err) {
            return false;
        }
        if (err.name === 'AbortError') {
            return true;
        }
        var msg = String(err && err.message ? err.message : err).toLowerCase();
        return msg.indexOf('abort') >= 0;
    }

    function isGenRecalcRetryableError(err) {
        if (isGenRecalcAbortError(err)) {
            return true;
        }
        var msg = String(err && err.message ? err.message : err).toLowerCase();
        return msg.indexOf('failed to fetch') >= 0
            || msg.indexOf('networkerror') >= 0
            || msg.indexOf('load failed') >= 0
            || msg.indexOf('network') >= 0;
    }

    function maybeResumeGenRecalcFromBackground(reason) {
        if (!genRecalcBatchRunning || !genRecalcRunnerState || !genRecalcRunnerState.active) {
            return;
        }
        if (genRecalcInFlight || hasGenRecalcPendingRun()) {
            return;
        }
        scheduleGenRecalcNextRun(function() {
            if (!genRecalcBatchRunning || !genRecalcRunnerState || !genRecalcRunnerState.active || genRecalcInFlight) {
                return;
            }
            runGenerateRecalculateBatch(
                genRecalcRunnerState.bulanKey,
                parseInt(genRecalcRunnerState.offset, 10) || 0,
                genRecalcRunnerState
            );
        }, 0);

        if (reason) {
            setStatusGeneratePersediaan(
                'info',
                '<i class="fas fa-spinner fa-spin"></i> Melanjutkan proses generate di background (' + escapeHtmlGen(reason) + ')...'
            );
        }
    }

    function scheduleGenRecalcNextRun(fn, delayMs) {
        clearGenRecalcNextRun();
        if (typeof fn !== 'function') {
            return;
        }
        var delay = Math.max(0, parseInt(delayMs, 10) || 0);
        var taskId = genRecalcBgTaskId;

        genRecalcBgTaskFn = function() {
            if (taskId !== genRecalcBgTaskId) {
                return;
            }
            fn();
        };

        // Fallback timer tetap disiapkan untuk browser tanpa Worker.
        genRecalcBgTimer = setTimeout(function() {
            if (!genRecalcBgTaskFn) {
                return;
            }
            var cb = genRecalcBgTaskFn;
            genRecalcBgTaskFn = null;
            genRecalcBgTimer = null;
            cb();
        }, delay + 25);

        if (initGenRecalcBackgroundWorker()) {
            try {
                genRecalcBgWorker.postMessage({ cmd: 'once', id: taskId, delay: delay });
            } catch (ePostWorker) {}
        }
    }

    function setGenRecalcButtonBusy(busy) {
        var $btn = $('#btn-generate-persediaan-bulan');
        if (!$btn.length) {
            return;
        }
        if (busy) {
            if (!$btn.data('gen-recalc-html-idle')) {
                $btn.data('gen-recalc-html-idle', $btn.html());
            }
            $btn.prop('disabled', true).addClass('gen-recalc-running');
            $btn.html('<i class="fas fa-spinner fa-spin"></i> Menyiapkan...');
            return;
        }
        $btn.removeClass('gen-recalc-running');
        var idleHtml = $btn.data('gen-recalc-html-idle');
        if (idleHtml) {
            $btn.html(idleHtml);
        }
    }

    function stopGenRecalcBatchRunning() {
        clearGenRecalcNextRun();
        clearGenRecalcWatchdog();
        if (genRecalcAbortController && typeof genRecalcAbortController.abort === 'function') {
            try {
                genRecalcAbortController.abort();
            } catch (eAbortStop) {}
        }
        genRecalcAbortController = null;
        genRecalcInFlight = false;
        genRecalcRunnerState = null;
        genRecalcBatchRunning = false;
        setGenRecalcButtonBusy(false);
        if (userCanGeneratePersediaan) {
            cekGeneratePersediaanBulan();
        }
    }

    function showGenRecalcProcessSwal(html, showLoading, forceNew) {
        if (typeof Swal === 'undefined') {
            return;
        }
        var opts = {
            title: 'Generate & Recalculate',
            html: html || htmlGenRecalcProcessAnimWrap('<p class="mb-0 text-muted text-center">Memulai proses...</p>'),
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            showCancelButton: false,
            customClass: {
                popup: 'gen-recalc-process-swal gen-recalc-swal-animate-in'
            }
        };
        // Hanya update jika popup proses sudah tampil. Jangan update dialog konfirmasi.
        try {
            if (!forceNew && Swal.isVisible()) {
                var popup = typeof Swal.getPopup === 'function' ? Swal.getPopup() : null;
                if (popup && popup.classList && popup.classList.contains('gen-recalc-process-swal')) {
                    Swal.update(opts);
                    if (showLoading !== false) {
                        Swal.showLoading();
                    } else {
                        Swal.hideLoading();
                    }
                    return;
                }
            }
        } catch (eUpd) {}

        opts.didOpen = function() {
            if (showLoading !== false) {
                Swal.showLoading();
            }
        };
        // Swal.fire mengganti dialog aktif (termasuk konfirmasi) — aman untuk forceNew
        Swal.fire(opts);
    }

    function closeGenRecalcProcessSwalThen(callback, delayMs) {
        delayMs = (delayMs === undefined || delayMs === null) ? 10 : delayMs;
        if (typeof Swal === 'undefined') {
            if (typeof callback === 'function') {
                callback();
            }
            return;
        }
        if (Swal.isVisible()) {
            Swal.close();
        }
        setTimeout(function() {
            if (typeof callback === 'function') {
                callback();
            }
        }, delayMs);
    }

    function htmlGenRecalcProcessAnimWrap(innerHtml) {
        return '<div class="gen-recalc-swal-anim-wrap">'
            + '<div class="text-center mb-2">'
            + '<div class="gen-recalc-swal-spinner-ring d-inline-block mb-2"></div>'
            + '<div class="gen-recalc-swal-pulse-dots"><span></span><span></span><span></span></div>'
            + '</div>'
            + (innerHtml || '')
            + '</div>';
    }

    function htmlGenRecalcProcessIntroHtml(bulanKey, message) {
        return htmlGenRecalcProcessAnimWrap(
            '<p class="mb-2 text-center"><strong>' + escapeHtmlGen(message || 'Menyiapkan Generate & Recalculate') + '</strong></p>'
            + '<p class="small text-muted text-center mb-0">Bulan target: <strong>' + escapeHtmlGen(bulanKey) + '</strong></p>'
            + htmlGenRecalcWaitFooter()
        );
    }

    function htmlGenRecalcProgressBar(pct) {
        var width = Math.max(4, Math.min(100, parseInt(pct, 10) || 0));
        return '<div class="gen-recalc-swal-progress-track">'
            + '<div class="gen-recalc-swal-progress-bar" style="width:' + width + '%;"></div>'
            + '</div>';
    }

    function updateGenRecalcProcessSwal(html) {
        if (typeof Swal === 'undefined') {
            return;
        }
        if (Swal.isVisible()) {
            var popup = typeof Swal.getPopup === 'function' ? Swal.getPopup() : null;
            if (popup && popup.classList && popup.classList.contains('gen-recalc-process-swal')) {
                Swal.update({
                    title: 'Generate & Recalculate',
                    html: html,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    showCancelButton: false,
                    customClass: {
                        popup: 'gen-recalc-process-swal'
                    }
                });
                Swal.showLoading();
                return;
            }
        }
        showGenRecalcProcessSwal(html, true, true);
    }

    function htmlGenRecalcWaitFooter() {
        return '<p class="small text-muted mb-0 mt-3">'
            + '<i class="fas fa-spinner fa-spin mr-1"></i>'
            + '<strong>Proses belum selesai</strong> — mohon tunggu, jangan tutup halaman atau klik tombol generate lagi.'
            + '</p>';
    }

    function htmlGenRecalcViewsLoadingProgress(completed, total, label) {
        var pct = total > 0 ? Math.min(100, Math.round((completed / total) * 100)) : 0;
        return htmlGenRecalcProcessAnimWrap(
            '<p style="margin:0 0 8px;"><strong>Fase 8: Memuat box verifikasi &amp; datatable</strong></p>'
            + '<p class="mb-2">' + escapeHtmlGen(label || 'Menyiapkan tampilan...') + '</p>'
            + '<p class="small text-muted mb-2">' + completed + ' / ' + total + ' selesai dimuat</p>'
            + htmlGenRecalcProgressBar(pct)
            + htmlGenRecalcWaitFooter()
        );
    }

    function setGenRecalcButtonPhaseLabel(text) {
        var $btn = $('#btn-generate-persediaan-bulan');
        if ($btn.length && $btn.hasClass('gen-recalc-running')) {
            $btn.html('<i class="fas fa-spinner fa-spin"></i> ' + (text || 'Proses berjalan...'));
        }
    }

    function htmlGenRecalcConfirmMessage(bulanKey, res) {
        var countSumber = (res && typeof res.count_sumber !== 'undefined') ? res.count_sumber : '—';
        var labelSumber = (res && res.bulan_sumber) ? res.bulan_sumber : 'bulan sebelumnya';
        var isJan2026 = (String(bulanKey) === '2026-01');
        var step2 = isJan2026
            ? '2. Mode data dasar DES 2025: copy paste apa adanya (tanpa rumus), hanya total_10 &gt; 0 ('
                + escapeHtmlGen(String(countSumber)) + ' record layak)<br/>'
            : '2. Perbaiki <code>total_10</code> &amp; copy dari ' + escapeHtmlGen(String(labelSumber))
                + ' (' + escapeHtmlGen(String(countSumber)) + ' record, hanya total_10 &gt; 0)<br/>';
        return '<p>Bulan target: <strong>' + escapeHtmlGen(bulanKey) + '</strong></p>'
            + '<p class="small text-muted mb-0">'
            + '<strong>Urutan proses (fase verifikasi):</strong><br/>'
            + '1. Hapus data persediaan bulan/tahun terpilih<br/>'
            + step2
            + '3. Tampilkan DataTable data persediaan bulan sebelumnya'
            + '</p>';
    }

    var genCopySumberDt = null;
    var genRekonNilaiDt = null;
    var genPemDtStore = {};
    var lastGenVerifyResult = null;

    function destroyGenVerifyDataTables() {
        var sels = [
            '#tbl-gen-copy-bulan-sebelumnya',
            '#tbl-gen-pembelian-barang-matched',
            '#tbl-gen-pembelian-barang-unmatched',
            '#tbl-gen-pembelian-jasa-matched',
            '#tbl-gen-pembelian-jasa-unmatched',
            '#tbl-gen-produksi-insert',
            '#tbl-gen-bahan-produksi',
            '#tbl-gen-pecah-satuan',
            '#tbl-gen-penjualan-matched',
            '#tbl-gen-penjualan-unmatched'
        ];
        if (!$.fn.DataTable) {
            return;
        }
        sels.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try { $(sel).DataTable().destroy(); } catch (eD) {}
            }
            if (genPemDtStore[sel]) {
                delete genPemDtStore[sel];
            }
        });
        genCopySumberDt = null;
    }

    function htmlGenVerifyPersediaanMount() {
        return ''
            + '<div id="gen-copy-sumber-wrap">'
            + '  <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">'
            + '    <h5 class="mb-0" id="gen-copy-sumber-title">Data Persediaan Bulan Sebelumnya</h5>'
            + '    <div class="d-flex align-items-center">'
            + '      <span class="badge badge-success mr-2" id="gen-copy-sumber-badge">0 record</span>'
            + '      <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-copy-bulan-sebelumnya" data-filename="Persediaan_Bulan_Sebelumnya">'
            + '        <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel'
            + '      </button>'
            + '    </div>'
            + '  </div>'
            + '  <div class="alert alert-light border small py-2 mb-2" id="gen-copy-sumber-summary">Hasil proses copy akan tampil di sini.</div>'
            + '  <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">'
            + '    <table id="tbl-gen-copy-bulan-sebelumnya" class="table table-sm table-bordered table-striped table-hover gen-recalc-dt display nowrap" style="width:100%;">'
            + '      <thead><tr>'
            + '        <th>No</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SA</th><th>Beli</th>'
            + '        <th>Penjualan</th><th>Pecah</th><th>Bahan Prod.</th><th>Total 10 Lama</th>'
            + '        <th>Total 10 Hitung</th><th>Total 10 Final</th><th>Tgl Beli</th><th>Status</th><th>Keterangan</th>'
            + '      </tr></thead><tbody></tbody>'
            + '      <tfoot><tr><th>TOTAL</th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>'
            + '    </table>'
            + '  </div>'
            + '</div>'
            + '<p class="text-muted text-center py-4 mb-0 d-none" id="gen-proses-persediaan-placeholder">'
            + '  <i class="fas fa-info-circle mr-1"></i>Hasil proses generate akan muncul di sini setelah selesai.'
            + '</p>';
    }

    function htmlGenVerifyPembelianTabs(prefix, titleMatch, titleUnmatch) {
        // prefix: barang | jasa
        var idMatch = 'panel-gen-pem-' + prefix + '-match';
        var idUnmatch = 'panel-gen-pem-' + prefix + '-unmatch';
        var tblM = 'tbl-gen-pembelian-' + prefix + '-matched';
        var tblU = 'tbl-gen-pembelian-' + prefix + '-unmatched';
        var badgeM = 'badge-gen-pem-' + prefix + '-match';
        var badgeU = 'badge-gen-pem-' + prefix + '-unmatch';
        var sumId = 'gen-pembelian-' + prefix + '-summary';
        var fileM = prefix === 'jasa' ? 'Pembelian_Jasa_Di_Persediaan' : 'Pembelian_Barang_Di_Persediaan';
        var fileU = prefix === 'jasa' ? 'Pembelian_Jasa_Belum_Ada' : 'Pembelian_Barang_Belum_Ada';
        return ''
            + '<div class="alert alert-light border small py-2 mb-2" id="' + sumId + '">Data hasil generate akan tampil di tab di bawah.</div>'
            + '<ul class="nav nav-pills gen-proses-subtabs mb-2" role="tablist">'
            + '  <li class="nav-item">'
            + '    <a class="nav-link active" data-toggle="pill" href="#' + idMatch + '" role="tab">'
            + titleMatch + ' <span class="badge badge-light" id="' + badgeM + '">0</span></a>'
            + '  </li>'
            + '  <li class="nav-item">'
            + '    <a class="nav-link" data-toggle="pill" href="#' + idUnmatch + '" role="tab">'
            + titleUnmatch + ' <span class="badge badge-light" id="' + badgeU + '">0</span></a>'
            + '  </li>'
            + '</ul>'
            + '<div class="tab-content">'
            + '  <div class="tab-pane fade show active" id="' + idMatch + '" role="tabpanel">'
            + '    <div class="d-flex justify-content-end mb-2">'
            + '      <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#' + tblM + '" data-filename="' + fileM + '">'
            + '        <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel</button>'
            + '    </div>'
            + '    <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">'
            + '      <table id="' + tblM + '" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">'
            + '        <thead><tr>'
            + '          <th>No</th><th>Tgl PO</th><th>SPOP</th><th>Uraian</th><th>Jumlah</th><th>Satuan</th>'
            + '          <th>Harga Satuan</th><th>Harga Total</th><th>UUID Persediaan</th><th>ID Persediaan</th><th>Beli Baru</th><th>Status</th>'
            + '        </tr></thead><tbody></tbody>'
            + '        <tfoot><tr><th>TOTAL</th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>'
            + '      </table>'
            + '    </div>'
            + '  </div>'
            + '  <div class="tab-pane fade" id="' + idUnmatch + '" role="tabpanel">'
            + '    <div class="d-flex justify-content-end mb-2">'
            + '      <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#' + tblU + '" data-filename="' + fileU + '">'
            + '        <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel</button>'
            + '    </div>'
            + '    <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">'
            + '      <table id="' + tblU + '" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">'
            + '        <thead><tr>'
            + '          <th>No</th><th>Tgl PO</th><th>SPOP</th><th>Uraian</th><th>Jumlah</th><th>Satuan</th>'
            + '          <th>Harga Satuan</th><th>Harga Total</th><th>UUID Persediaan</th><th>Keterangan</th><th>Status</th>'
            + '        </tr></thead><tbody></tbody>'
            + '      </table>'
            + '    </div>'
            + '  </div>'
            + '</div>';
    }

    function restoreV2VerifyFromSnapshot(verifyRes) {
        if (!verifyRes || !verifyRes.ok) {
            return false;
        }
        lastGenVerifyResult = verifyRes;
        genRecalcV2ProsesReady = true;
        ensureGenVerifyUiStructure();
        try { renderGenCopyBulanSebelumnyaTable(verifyRes); } catch (eCopy) { console.warn('restore copy:', eCopy); }
        try { renderGenPembelianApplyTables(verifyRes); } catch (ePem) { console.warn('restore pembelian:', ePem); }
        try { renderGenProduksiTables(verifyRes); } catch (eProd) { console.warn('restore produksi:', eProd); }
        try { renderGenPecahSatuanTables(verifyRes); } catch (ePecah) { console.warn('restore pecah:', ePecah); }
        try { renderGenPenjualanTables(verifyRes); } catch (ePj) { console.warn('restore penjualan:', ePj); }
        try { renderGenRekonNilaiTable(verifyRes); } catch (eRekon) { console.warn('restore rekon:', eRekon); }
        setTimeout(function() {
            try {
                if (genCopySumberDt) { genCopySumberDt.columns.adjust(); }
                Object.keys(genPemDtStore).forEach(function(sel) {
                    if (genPemDtStore[sel]) {
                        try { genPemDtStore[sel].columns.adjust(); } catch (eA) {}
                    }
                });
            } catch (eAdj) {}
        }, 150);
        return true;
    }

    function syncGenTabBulanFromKey(bulanKey) {
        if (!bulanKey || !/^\d{4}-\d{2}$/.test(bulanKey)) {
            return;
        }
        var parts = bulanKey.split('-');
        var tahun = parseInt(parts[0], 10);
        var bulan = parseInt(parts[1], 10);
        if (tahun && bulan >= 1 && bulan <= 12) {
            if ($('#gen_tahun_persediaan').length) {
                $('#gen_tahun_persediaan').val(String(tahun));
            }
            if ($('#gen_bulan_persediaan').length) {
                $('#gen_bulan_persediaan').val(String(bulan));
            }
        }
    }

    function saveGenVerifyResultLocal(bulanKey) {
        // Cache opsional per-browser; sumber utama history ada di database server.
        if (!bulanKey || !lastGenVerifyResult) {
            return;
        }
        try {
            var snap = readGenProsesLocalSnapshot(bulanKey) || {
                bulan: bulanKey,
                savedAt: null,
                summaryHtml: '',
                boxes: {},
                v2Verify: null
            };
            snap.v2Verify = lastGenVerifyResult;
            snap.savedAt = new Date().toISOString();
            if (genRecalcSummaryHtml) {
                snap.summaryHtml = genRecalcSummaryHtml;
            }
            localStorage.setItem(genProsesLocalKey(bulanKey), JSON.stringify(snap));
            rememberGenProsesLocalKey(bulanKey);
        } catch (eSaveV) {
            console.warn('saveGenVerifyResultLocal:', eSaveV);
        }
    }

    function ensureGenVerifyUiStructure() {
        var needPersediaan = !$('#tbl-gen-copy-bulan-sebelumnya').length;
        var needBarang = !$('#tbl-gen-pembelian-barang-matched').length;
        var needJasa = !$('#tbl-gen-pembelian-jasa-matched').length;
        var needProduksi = !$('#tbl-gen-produksi-insert').length || !$('#tbl-gen-bahan-produksi').length;
        var needPecah = !$('#tbl-gen-pecah-satuan').length;
        var needPenjualan = !$('#tbl-gen-penjualan-matched').length;

        if (!needPersediaan && !needBarang && !needJasa && !needProduksi && !needPecah && !needPenjualan) {
            $('#gen-copy-sumber-wrap').removeClass('d-none');
            $('#gen-proses-persediaan-placeholder').addClass('d-none');
            return;
        }

        destroyGenVerifyDataTables();

        if (needPersediaan && $('#gen-proses-persediaan-mount').length) {
            $('#gen-proses-persediaan-mount').html(htmlGenVerifyPersediaanMount());
        } else {
            $('#gen-copy-sumber-wrap').removeClass('d-none');
            $('#gen-proses-persediaan-placeholder').addClass('d-none');
        }

        if (needBarang && $('#gen-proses-pembelian-mount').length) {
            $('#gen-proses-pembelian-mount').html(
                htmlGenVerifyPembelianTabs('barang', 'Pembelian di persediaan', 'Pembelian tidak ada di persediaan')
            );
        }

        if (needJasa && $('#gen-proses-pembelian-jasa-mount').length) {
            $('#gen-proses-pembelian-jasa-mount').html(
                htmlGenVerifyPembelianTabs('jasa', 'Pembelian jasa di persediaan', 'Pembelian jasa tidak ada di persediaan')
            );
        }

        if (needProduksi && $('#gen-proses-produksi-mount').length) {
            $('#gen-proses-produksi-mount').html(htmlGenVerifyProduksiMount());
        }

        if (needPecah && $('#gen-proses-pecah-satuan-mount').length) {
            $('#gen-proses-pecah-satuan-mount').html(htmlGenVerifyPecahSatuanMount());
        }

        if (needPenjualan && $('#gen-proses-penjualan-mount').length) {
            $('#gen-proses-penjualan-mount').html(htmlGenVerifyPenjualanMount());
        }
    }

    function htmlGenVerifyProduksiMount() {
        return ''
            + '<ul class="nav nav-pills mb-3" id="tabs-gen-produksi" role="tablist">'
            + '  <li class="nav-item">'
            + '    <a class="nav-link active" id="tab-gen-prod-hasil" data-toggle="pill" href="#panel-gen-prod-hasil" role="tab">'
            + '      Produksi (sys_unit_produk → persediaan) <span class="badge badge-light" id="badge-gen-prod-hasil">0</span></a>'
            + '  </li>'
            + '  <li class="nav-item">'
            + '    <a class="nav-link" id="tab-gen-prod-bahan" data-toggle="pill" href="#panel-gen-prod-bahan" role="tab">'
            + '      Bahan produksi <span class="badge badge-light" id="badge-gen-prod-bahan">0</span></a>'
            + '  </li>'
            + '</ul>'
            + '<div class="tab-content">'
            + '  <div class="tab-pane fade show active" id="panel-gen-prod-hasil" role="tabpanel">'
            + '    <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">'
            + '      <div class="alert alert-light border small py-2 mb-0 flex-grow-1 mr-2" id="gen-produksi-summary">Hasil insert produksi akan tampil di sini.</div>'
            + '      <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-produksi-insert" data-filename="Produksi_Persediaan">'
            + '        <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel</button>'
            + '    </div>'
            + '    <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">'
            + '      <table id="tbl-gen-produksi-insert" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">'
            + '        <thead><tr>'
            + '          <th>No</th><th>Tgl Transaksi</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th>'
            + '          <th>SA</th><th>Total 10</th><th>Nilai Persediaan</th><th>UUID Persediaan</th><th>ID Persediaan</th><th>Status</th>'
            + '        </tr></thead><tbody></tbody>'
            + '        <tfoot><tr><th>TOTAL</th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>'
            + '      </table>'
            + '    </div>'
            + '  </div>'
            + '  <div class="tab-pane fade" id="panel-gen-prod-bahan" role="tabpanel">'
            + '    <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">'
            + '      <div class="alert alert-light border small py-2 mb-0 flex-grow-1 mr-2" id="gen-bahan-produksi-summary">Update bahan produksi akan tampil di sini.</div>'
            + '      <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-bahan-produksi" data-filename="Bahan_Produksi_Persediaan">'
            + '        <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel</button>'
            + '    </div>'
            + '    <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">'
            + '      <table id="tbl-gen-bahan-produksi" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">'
            + '        <thead><tr>'
            + '          <th>No</th><th>Tgl Transaksi</th><th>Nama Bahan</th><th>Satuan</th><th>Jumlah Bahan</th>'
            + '          <th>Bahan Produksi</th><th>Total 10</th><th>UUID Persediaan</th><th>ID Persediaan</th><th>Status</th>'
            + '        </tr></thead><tbody></tbody>'
            + '        <tfoot><tr><th>TOTAL</th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>'
            + '      </table>'
            + '    </div>'
            + '  </div>'
            + '</div>';
    }

    function htmlGenVerifyPecahSatuanMount() {
        return ''
            + '<div class="d-flex flex-wrap align-items-center justify-content-between mb-2">'
            + '  <h5 class="mb-0">Pecah Satuan (tbl_pembelian_pecah_satuan → persediaan)</h5>'
            + '  <div class="d-flex align-items-center">'
            + '    <span class="badge mr-2" id="gen-pecah-badge" style="background:#6f42c1;color:#fff;">0 record</span>'
            + '    <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-pecah-satuan" data-filename="Pecah_Satuan_Persediaan">'
            + '      <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel</button>'
            + '  </div>'
            + '</div>'
            + '<div class="alert alert-light border small py-2 mb-2" id="gen-pecah-summary">Hasil update pecah satuan akan tampil di sini.</div>'
            + '<div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">'
            + '  <table id="tbl-gen-pecah-satuan" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">'
            + '    <thead><tr>'
            + '      <th>No</th><th>Tgl PO</th><th>Uraian</th><th>Satuan</th><th>Jumlah</th><th>Pecah Satuan</th>'
            + '      <th>Total 10</th><th>SPOP</th><th>UUID Persediaan</th><th>ID Persediaan</th><th>Status</th>'
            + '    </tr></thead><tbody></tbody>'
            + '    <tfoot><tr><th>TOTAL</th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>'
            + '  </table>'
            + '</div>';
    }

    function htmlGenVerifyPenjualanMount() {
        return ''
            + '<div class="alert alert-light border small py-2 mb-2" id="gen-penjualan-summary">Hasil proses tbl_penjualan akan tampil di sini.</div>'
            + '<ul class="nav nav-pills mb-3" id="tabs-gen-penjualan" role="tablist">'
            + '  <li class="nav-item">'
            + '    <a class="nav-link active" id="tab-gen-pj-match" data-toggle="pill" href="#panel-gen-pj-match" role="tab">'
            + '      Penjualan terproses ke persediaan <span class="badge badge-light" id="badge-gen-pj-match">0</span></a>'
            + '  </li>'
            + '  <li class="nav-item">'
            + '    <a class="nav-link" id="tab-gen-pj-unmatch" data-toggle="pill" href="#panel-gen-pj-unmatch" role="tab">'
            + '      Belum terproses <span class="badge badge-light" id="badge-gen-pj-unmatch">0</span></a>'
            + '  </li>'
            + '</ul>'
            + '<div class="tab-content">'
            + '  <div class="tab-pane fade show active" id="panel-gen-pj-match" role="tabpanel">'
            + '    <div class="d-flex justify-content-end mb-2">'
            + '      <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-penjualan-matched" data-filename="Penjualan_Terproses_Persediaan">'
            + '        <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel</button>'
            + '    </div>'
            + '    <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">'
            + '      <table id="tbl-gen-penjualan-matched" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">'
            + '        <thead><tr>'
            + '          <th>No</th><th>Tgl Jual</th><th>Nama Barang</th><th>Satuan</th><th>Jumlah</th>'
            + '          <th>Konsumen</th><th>Kolom Unit</th><th>Penjualan</th><th>Total 10</th>'
            + '          <th>UUID Persediaan</th><th>ID Persediaan</th><th>Status</th>'
            + '        </tr></thead><tbody></tbody>'
            + '        <tfoot><tr><th>TOTAL</th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>'
            + '      </table>'
            + '    </div>'
            + '  </div>'
            + '  <div class="tab-pane fade" id="panel-gen-pj-unmatch" role="tabpanel">'
            + '    <div class="d-flex justify-content-end mb-2">'
            + '      <button type="button" class="btn btn-sm btn-success btn-cetak-excel-gen-verify" data-table="#tbl-gen-penjualan-unmatched" data-filename="Penjualan_Belum_Terproses">'
            + '        <i class="fas fa-file-excel mr-1"></i> Cetak ke Excel</button>'
            + '    </div>'
            + '    <div class="persediaan-tab-dt-wrap gen-proses-pembelian-dt-wrap">'
            + '      <table id="tbl-gen-penjualan-unmatched" class="table table-sm table-bordered table-striped display nowrap" style="width:100%;">'
            + '        <thead><tr>'
            + '          <th>No</th><th>Referensi</th><th>Tgl Jual</th><th>Nama Barang</th><th>Satuan</th><th>Jumlah</th>'
            + '          <th>Konsumen</th><th>Unit</th><th>UUID Persediaan</th><th>Keterangan</th><th>Status</th>'
            + '        </tr></thead><tbody></tbody>'
            + '        <tfoot><tr><th>TOTAL</th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>'
            + '      </table>'
            + '    </div>'
            + '  </div>'
            + '</div>';
    }

    function formatGenRekonNum(val) {
        var n = parseFloat(val);
        if (isNaN(n)) {
            return String(val == null ? '' : val);
        }
        try {
            return n.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        } catch (eFmt) {
            return String(n);
        }
    }

    function renderGenRekonNilaiTable(res) {
        var $wrap = $('#gen-rekon-nilai-wrap');
        if (!$wrap.length) {
            return;
        }
        var rekon = (res && res.rekon) ? res.rekon : null;
        if (!rekon) {
            $wrap.addClass('d-none');
            return;
        }

        $wrap.removeClass('d-none card-outline-success card-outline-danger card-outline-warning');
        var ok = !!rekon.ok;
        if (ok) {
            $wrap.addClass('card-outline').css('border-color', '');
            $wrap.find('.card-header').removeClass('bg-danger bg-warning').addClass('bg-success');
            $('#gen-rekon-nilai-badge').removeClass('badge-danger badge-warning').addClass('badge-success').text('SAMA');
        } else {
            $wrap.find('.card-header').removeClass('bg-success').addClass('bg-danger');
            $('#gen-rekon-nilai-badge').removeClass('badge-success badge-warning').addClass('badge-danger')
                .text('BERBEDA (' + String(rekon.count_masalah || 0) + ')');
        }

        var labelSumber = (res && res.label_sumber) ? res.label_sumber : (res.bulan_sumber || '');
        var labelTarget = (res && res.label_target) ? res.label_target : (res.bulan_target || '');
        var summaryHtml = '<div class="mb-1"><strong>Sumber (' + escapeHtmlGen(labelSumber) + '):</strong> '
            + formatGenRekonNum(rekon.sum_nilai_sumber) + ' &nbsp;|&nbsp; record: ' + escapeHtmlGen(String(rekon.count_sumber || 0))
            + ' &nbsp;|&nbsp; Σ total_10: ' + formatGenRekonNum(rekon.sum_total10_sumber) + '</div>'
            + '<div class="mb-1"><strong>Target (' + escapeHtmlGen(labelTarget) + '):</strong> '
            + formatGenRekonNum(rekon.sum_nilai_target) + ' &nbsp;|&nbsp; record: ' + escapeHtmlGen(String(rekon.count_target || 0))
            + ' &nbsp;|&nbsp; Σ total_10: ' + formatGenRekonNum(rekon.sum_total10_target) + '</div>'
            + '<div class="mb-0"><strong>Selisih nilai_persediaan (target − sumber):</strong> '
            + '<span class="' + (ok ? 'text-success' : 'text-danger font-weight-bold') + '">'
            + formatGenRekonNum(rekon.selisih_nilai) + '</span>'
            + ' &nbsp;|&nbsp; <strong>Selisih total_10:</strong> ' + formatGenRekonNum(rekon.selisih_total10)
            + '</div>';
        if (!ok) {
            summaryHtml += '<div class="mt-2 text-danger small"><i class="fas fa-exclamation-triangle"></i> '
                + 'Ditemukan <strong>' + escapeHtmlGen(String(rekon.count_masalah || 0)) + '</strong> baris bermasalah. '
                + 'Detail ada di tabel di bawah (NILAI_PERSEDIAAN_BEDA / TOTAL_10_BEDA / TIDAK_ADA_DI_TARGET / EXTRA_DI_TARGET).</div>';
        } else {
            summaryHtml += '<div class="mt-2 text-success small"><i class="fas fa-check-circle"></i> '
                + 'Total nilai_persediaan sumber dan hasil generate sama. Tidak ada selisih.</div>';
        }
        $('#gen-rekon-nilai-summary').html(summaryHtml);

        var masalah = rekon.masalah || [];
        var $tableWrap = $('#gen-rekon-nilai-table-wrap');
        if (!masalah.length) {
            $tableWrap.addClass('d-none');
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tbl-gen-rekon-nilai')) {
                $('#tbl-gen-rekon-nilai').DataTable().clear().draw(false);
            }
            return;
        }
        $tableWrap.removeClass('d-none');

        var dtRows = masalah.map(function(r) {
            return [
                r.no || '',
                '<span class="badge badge-danger">' + escapeHtmlGen(String(r.masalah || '')) + '</span>',
                r.namabarang || '',
                r.satuan || '',
                r.hpp || '',
                r.total_10_sumber || '',
                r.total_10_target || '',
                r.selisih_total_10 || '',
                r.nilai_sumber || '',
                r.nilai_target || '',
                r.selisih_nilai || '',
                r.id_sumber || '',
                r.id_target || ''
            ];
        });

        if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tbl-gen-rekon-nilai')) {
            genRekonNilaiDt = $('#tbl-gen-rekon-nilai').DataTable();
            genRekonNilaiDt.clear();
            genRekonNilaiDt.rows.add(dtRows);
            genRekonNilaiDt.draw(false);
        } else if ($.fn.DataTable) {
            genRekonNilaiDt = $('#tbl-gen-rekon-nilai').DataTable({
                data: dtRows,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
                order: [[0, 'asc']],
                scrollX: true,
                autoWidth: false,
                language: {
                    emptyTable: 'Tidak ada baris bermasalah',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    search: 'Cari:',
                    lengthMenu: 'Tampil _MENU_',
                    zeroRecords: 'Tidak ada data yang cocok',
                    paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
                },
                columnDefs: [
                    { targets: [0, 5, 6, 7, 8, 9, 10, 11, 12], className: 'text-right' },
                    { targets: [1], orderable: false }
                ]
            });
        }
    }

    function renderGenCopyOnlyResult(res) {
        var sourceLabel = 'Desember 2025';
        var targetLabel = 'Januari 2026';
        var rows = Array.isArray(res.rows) ? res.rows : [];
        var columns = Array.isArray(res.columns) ? res.columns : [];
        var totals = res.totals || {};
        var $table = $('#tbl-gen-copy-bulan-sebelumnya');

        destroyGenVerifyDataTables();
        $table.find('thead').html('<tr><th>No</th>' + columns.map(function(col) {
            return '<th>' + escapeHtmlGen(col.label || col.key || '') + '</th>';
        }).join('') + '</tr>');
        $table.find('tfoot').html('<tr><th>TOTAL</th>' + columns.map(function(col) {
            if (!col.sum) {
                return '<th></th>';
            }
            var value = Number(totals[col.key] || 0);
            return '<th class="text-right">' + (isFinite(value) ? value.toLocaleString('id-ID', { maximumFractionDigits: 2 }) : '0') + '</th>';
        }).join('') + '</tr>');

        var dtRows = rows.map(function(row, index) {
            return [index + 1].concat(columns.map(function(col) {
                return escapeHtmlGen(row[col.key] === null || typeof row[col.key] === 'undefined' ? '' : String(row[col.key]));
            }));
        });
        if ($.fn.DataTable && $table.length) {
            genCopySumberDt = $table.DataTable({
                data: dtRows,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
                order: [[0, 'asc']],
                ordering: true,
                searching: true,
                paging: true,
                scrollX: true,
                autoWidth: false,
                language: {
                    emptyTable: 'Belum ada record dengan total_10 lebih dari 0',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    search: 'Cari:',
                    lengthMenu: 'Tampil _MENU_',
                    zeroRecords: 'Tidak ada data yang cocok',
                    paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
                },
                columnDefs: [
                    { targets: [0].concat(columns.map(function(col, index) { return col.sum ? index + 1 : -1; }).filter(function(index) { return index >= 0; })), className: 'text-right' }
                ]
            });
        }

        $('#gen-copy-sumber-wrap').removeClass('d-none');
        $('#gen-proses-persediaan-placeholder').addClass('d-none');
        $('#gen-copy-sumber-title').text('Persediaan Bulan Sebelumnya: ' + sourceLabel);
        $('#gen-copy-sumber-badge').text(rows.length + ' record');
        $('#gen-copy-sumber-summary').html(
            '<strong>Target:</strong> ' + targetLabel
            + ' &nbsp;|&nbsp; <strong>Record Januari diganti:</strong> ' + escapeHtmlGen(String(res.count_target_deleted || 0))
            + ' &nbsp;|&nbsp; <strong>Record Desember total_10 &gt; 0:</strong> ' + rows.length
            + ' &nbsp;|&nbsp; <strong>Disalin ke Januari:</strong> ' + escapeHtmlGen(String(res.count_target_inserted || 0))
            + ' &nbsp;|&nbsp; <strong>Record Januari sekarang:</strong> ' + escapeHtmlGen(String(res.count_target || 0))
        );
        $('#gen-recalc-summary').removeClass('text-muted').html(
            '<strong class="text-success">Copy saja selesai.</strong> Data persediaan Desember 2025 dengan <code>total_10 &gt; 0</code> telah disalin ke Januari 2026. '
            + 'Proses berhenti di sini; pembelian, produksi, pecah satuan, dan penjualan belum dijalankan.'
        );

        var emptyMessage = '<div class="alert alert-light border text-muted mb-0">Belum diproses — mode Copy Saja berhenti setelah menyalin saldo persediaan.</div>';
        [
            '#gen-proses-pembelian-mount',
            '#gen-proses-produksi-mount',
            '#gen-proses-pecah-satuan-mount',
            '#gen-proses-penjualan-mount',
            '#gen-proses-persediaan-full-mount'
        ].forEach(function(selector) {
            $(selector).html(emptyMessage);
        });
        ['#gen-recalc-summary-wrap', '#gen-recalc-extra-wrap'].forEach(function(selector) {
            var $wrap = $(selector);
            if ($wrap.length) {
                $wrap.removeClass('d-none').find('.card-body').html(emptyMessage);
            }
        });
        $('#panel-generate-persediaan table').not('#tbl-gen-copy-bulan-sebelumnya').each(function() {
            var $otherTable = $(this);
            if ($.fn.DataTable && $.fn.DataTable.isDataTable(this)) {
                $otherTable.DataTable().clear().draw();
            } else {
                $otherTable.find('tbody').empty();
            }
        });

        lastGenVerifyResult = null;
        genRecalcData = createEmptyGenRecalcData();
        genRecalcSummaryHtml = 'Copy saldo awal saja selesai untuk Januari 2026.';
        genRecalcV2ProsesReady = false;
        renderGenRecalcDataTables();
        clearGenProsesLocalBulan('2026-01');
        saveGenRecalcResultToStorage('2026-01');
        adjustGenRecalcDataTables();
    }

    function renderGenCopyBulanSebelumnyaTable(res) {
        ensureGenVerifyUiStructure();
        var $wrap = $('#gen-copy-sumber-wrap');
        if (!$wrap.length) {
            console.warn('gen-copy-sumber-wrap tidak ditemukan setelah ensureGenVerifyUiStructure');
            return;
        }
        $wrap.removeClass('d-none');
        $('#gen-proses-persediaan-placeholder').addClass('d-none');
        lastGenVerifyResult = res;

        if (res && res.copy_only) {
            renderGenCopyOnlyResult(res);
            return;
        }

        var labelSumber = (res && res.label_sumber) ? res.label_sumber : ((res && res.bulan_sumber) ? res.bulan_sumber : 'Bulan Sebelumnya');
        var labelTarget = (res && res.label_target) ? res.label_target : ((res && res.bulan_target) ? res.bulan_target : '');
        $('#gen-copy-sumber-title').text('Data Persediaan Bulan: ' + labelSumber);
        var rows = (res && res.rows) ? res.rows : [];
        $('#gen-copy-sumber-badge').text(rows.length + ' record');
        $('#gen-copy-sumber-summary').html(
            '<strong>Target:</strong> ' + escapeHtmlGen(labelTarget)
            + ' &nbsp;|&nbsp; <strong>Dihapus:</strong> ' + escapeHtmlGen(String(res.deleted || 0))
            + ' &nbsp;|&nbsp; <strong>Koreksi total_10:</strong> ' + escapeHtmlGen(String(res.updated_total10 || 0))
            + ' &nbsp;|&nbsp; <strong>Copy:</strong> ' + escapeHtmlGen(String(res.copied || 0))
            + ' &nbsp;|&nbsp; <strong>Skip:</strong> ' + escapeHtmlGen(String(res.skipped || 0))
            + ' &nbsp;|&nbsp; <strong>Draft history:</strong> ' + escapeHtmlGen(String(res.draft_saved || 0))
        );

        var dtRows = rows.map(function(r) {
            var status = String(r.status_copy || '');
            var statusHtml = status === 'COPIED'
                ? '<span class="badge badge-success">COPIED</span>'
                : '<span class="badge badge-secondary">SKIP</span>';
            return [
                r.no || '',
                r.namabarang || '',
                r.satuan || '',
                r.hpp || '',
                r.sa || '',
                r.beli || '',
                r.penjualan || '',
                r.pecah_satuan || '',
                r.bahan_produksi || '',
                r.total_10_lama || '',
                r.total_10_hitung || '',
                r.total_10 || '',
                r.tanggal_beli || '',
                statusHtml,
                r.keterangan || ''
            ];
        });

        if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tbl-gen-copy-bulan-sebelumnya')) {
            try { $('#tbl-gen-copy-bulan-sebelumnya').DataTable().destroy(); } catch (eDestCopy) {}
        }
        if ($.fn.DataTable && $('#tbl-gen-copy-bulan-sebelumnya').length) {
            if (!$('#tbl-gen-copy-bulan-sebelumnya tfoot').length) {
                $('#tbl-gen-copy-bulan-sebelumnya').append(
                    '<tfoot><tr><th>TOTAL</th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th></tr></tfoot>'
                );
            }
            genCopySumberDt = $('#tbl-gen-copy-bulan-sebelumnya').DataTable({
                data: dtRows,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
                order: [[0, 'asc']],
                ordering: true,
                searching: true,
                paging: true,
                scrollX: true,
                autoWidth: false,
                language: {
                    emptyTable: 'Tidak ada data bulan sebelumnya',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    search: 'Cari:',
                    lengthMenu: 'Tampil _MENU_',
                    zeroRecords: 'Tidak ada data yang cocok',
                    paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
                },
                columnDefs: [
                    { targets: [0, 4, 5, 6, 7, 8, 9, 10, 11], className: 'text-right' },
                    { targets: [13], orderable: false }
                ],
                footerCallback: genVerifyFooterSumCols([11])
            });
        }

        $('#gen-recalc-summary').removeClass('text-muted').html(
            '<i class="fas fa-check-circle text-success mr-1"></i>Generate selesai untuk target <strong>'
            + escapeHtmlGen(labelTarget) + '</strong>. Data bulan sebelumnya, pembelian &amp; produksi tampil di bawah.'
        );

        try { renderGenRekonNilaiTable(res); } catch (eRekon) { console.warn('render rekon:', eRekon); }
        try { renderGenPembelianApplyTables(res); } catch (ePem) { console.warn('render pembelian:', ePem); }
        try { renderGenProduksiTables(res); } catch (eProd) { console.warn('render produksi:', eProd); }
        try { renderGenPecahSatuanTables(res); } catch (ePecah) { console.warn('render pecah satuan:', ePecah); }
        try { renderGenPenjualanTables(res); } catch (ePj) { console.warn('render penjualan:', ePj); }

        var bulanFull = (res && res.bulan_target) ? res.bulan_target : (typeof getBulanTargetGenerateSafe === 'function' ? getBulanTargetGenerateSafe() : '');
        if (bulanFull && typeof loadGenerateProsesPersediaanFullView === 'function') {
            try {
                loadGenerateProsesPersediaanFullView(bulanFull, { skipScroll: true, initDelay: 150 }).then(function() {
                    saveGenVerifyResultLocal(bulanFull);
                    saveGenProsesLocalSnapshot(bulanFull);
                });
            } catch (eFull) {
                console.warn('render persediaan lengkap:', eFull);
            }
        } else {
            saveGenVerifyResultLocal(bulanFull || getBulanTargetGenerateSafe());
        }

        setTimeout(function() {
            try {
                if (genCopySumberDt) { genCopySumberDt.columns.adjust(); }
                Object.keys(genPemDtStore).forEach(function(sel) {
                    if (genPemDtStore[sel]) {
                        try { genPemDtStore[sel].columns.adjust(); } catch (eA) {}
                    }
                });
            } catch (eAdjV) {}
        }, 120);

        try {
            var $scrollTo = $('#gen-recalc-result-wrap');
            if ($scrollTo.length) {
                $('html, body').animate({ scrollTop: $scrollTo.offset().top - 70 }, 400);
            }
        } catch (eScroll) {}
    }

    function genPembelianDtCommonOpts(emptyMsg) {
        return {
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
            order: [[0, 'asc']],
            ordering: true,
            searching: true,
            paging: true,
            scrollX: true,
            autoWidth: false,
            language: {
                emptyTable: emptyMsg || 'Tidak ada data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                search: 'Cari:',
                lengthMenu: 'Tampil _MENU_',
                zeroRecords: 'Tidak ada data yang cocok',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
            }
        };
    }

    function genPemStatusBadge(r) {
        var st = String((r && r.status) || 'MATCH');
        if (st === 'MATCH_SYNC_UUID') {
            return '<span class="badge badge-info" title="' + escapeHtmlGen(String(r.keterangan || '')) + '">MATCH SYNC UUID</span>';
        }
        if (st === 'INSERT_BARU') {
            return '<span class="badge badge-primary" title="' + escapeHtmlGen(String(r.keterangan || '')) + '">INSERT BARU</span>';
        }
        if (st === 'BELUM ADA') {
            return '<span class="badge badge-warning">BELUM ADA</span>';
        }
        return '<span class="badge badge-success">MATCH</span>';
    }

    function genPemMatchedRow(r, no) {
        return [
            no,
            r.tgl_po || '',
            r.spop || '',
            r.uraian || '',
            r.jumlah || '',
            r.satuan || '',
            r.harga_satuan || '',
            r.harga_total || '',
            r.uuid_persediaan || '',
            r.id_persediaan || '',
            r.beli_baru || '',
            genPemStatusBadge(r)
        ];
    }

    function genPemUnmatchedRow(r, no) {
        return [
            no,
            r.tgl_po || '',
            r.spop || '',
            r.uraian || '',
            r.jumlah || '',
            r.satuan || '',
            r.harga_satuan || '',
            r.harga_total || '',
            r.uuid_persediaan || '',
            r.keterangan || '',
            genPemStatusBadge(r)
        ];
    }

    function parseGenVerifyNum(val) {
        if (val == null || val === '') {
            return 0;
        }
        var s = String(val).replace(/<[^>]+>/g, '').trim().replace(/\s/g, '');
        if (s === '' || s === '-') {
            return 0;
        }
        if (s.indexOf(',') >= 0 && s.indexOf('.') >= 0) {
            s = s.replace(/\./g, '').replace(',', '.');
        } else if (s.indexOf(',') >= 0) {
            s = s.replace(',', '.');
        }
        var n = parseFloat(s);
        return isNaN(n) ? 0 : n;
    }

    function formatGenVerifyNum(n) {
        try {
            if (Math.floor(n) === n) {
                return n.toLocaleString('id-ID');
            }
            return n.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        } catch (eF) {
            return String(n);
        }
    }

    function genVerifyFooterSumCols(sumCols) {
        sumCols = sumCols || [];
        return function() {
            var api = this.api();
            var $ths = $(api.table().footer()).find('th');
            $ths.each(function(i) {
                if (i === 0) {
                    $(this).html('<strong>TOTAL</strong>');
                } else if (sumCols.indexOf(i) >= 0) {
                    var total = api.column(i, { search: 'applied' }).data().reduce(function(a, b) {
                        return a + parseGenVerifyNum(b);
                    }, 0);
                    $(this).html('<strong>' + formatGenVerifyNum(total) + '</strong>');
                } else {
                    $(this).html('');
                }
            });
        };
    }

    function fillOrInitGenPemDt(sel, rows, emptyMsg, rightCols, noOrderCols, footerSumCols) {
        if (!$.fn.DataTable || !$(sel).length) {
            return;
        }
        if ($.fn.DataTable.isDataTable(sel)) {
            try { $(sel).DataTable().destroy(); } catch (eDes) {}
            if (genPemDtStore[sel]) {
                delete genPemDtStore[sel];
            }
        }
        // Pastikan tfoot ada
        var $tbl = $(sel);
        if (!$tbl.find('tfoot').length) {
            var colCount = $tbl.find('thead th').length;
            var tds = '';
            for (var c = 0; c < colCount; c++) {
                tds += '<th></th>';
            }
            $tbl.append('<tfoot><tr>' + tds + '</tr></tfoot>');
        }
        var opts = genPembelianDtCommonOpts(emptyMsg);
        opts.data = rows || [];
        opts.columnDefs = [
            { targets: rightCols || [], className: 'text-right' },
            { targets: noOrderCols || [], orderable: false }
        ];
        if (footerSumCols && footerSumCols.length) {
            opts.footerCallback = genVerifyFooterSumCols(footerSumCols);
        }
        genPemDtStore[sel] = $(sel).DataTable(opts);
    }

    function renderGenPembelianApplyTables(res) {
        ensureGenVerifyUiStructure();
        var apply = (res && res.pembelian_apply) ? res.pembelian_apply : {};
        var matched = (res && res.pembelian_matched) ? res.pembelian_matched : (apply.matched || []);
        var unmatched = (res && res.pembelian_unmatched) ? res.pembelian_unmatched : (apply.unmatched || []);

        var barangMatched = [];
        var jasaMatched = [];
        var barangUnmatched = [];
        var jasaUnmatched = [];

        matched.forEach(function(r) {
            if (r && r.sumber_tabel === 'tbl_pembelian_jasa') {
                jasaMatched.push(r);
            } else {
                barangMatched.push(r);
            }
        });
        unmatched.forEach(function(r) {
            if (r && r.sumber_tabel === 'tbl_pembelian_jasa') {
                jasaUnmatched.push(r);
            } else {
                barangUnmatched.push(r);
            }
        });

        var sumJumlahBarang = 0;
        var sumJumlahJasa = 0;
        barangMatched.concat(barangUnmatched).forEach(function(r) {
            sumJumlahBarang += parseFloat(String(r.jumlah || '0').replace(/,/g, '')) || 0;
        });
        jasaMatched.concat(jasaUnmatched).forEach(function(r) {
            sumJumlahJasa += parseFloat(String(r.jumlah || '0').replace(/,/g, '')) || 0;
        });

        $('#badge-gen-pem-barang-match').text(String(barangMatched.length));
        $('#badge-gen-pem-barang-unmatch').text(String(barangUnmatched.length));
        $('#badge-gen-pem-jasa-match').text(String(jasaMatched.length));
        $('#badge-gen-pem-jasa-unmatch').text(String(jasaUnmatched.length));

        $('#gen-pembelian-barang-summary').html(
            'tbl_pembelian diproses: <strong>' + escapeHtmlGen(String(barangMatched.length + barangUnmatched.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Di persediaan: <strong class="text-success">' + escapeHtmlGen(String(barangMatched.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Belum ada: <strong class="' + (barangUnmatched.length ? 'text-danger' : 'text-success') + '">' + escapeHtmlGen(String(barangUnmatched.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Σ jumlah: <strong>' + escapeHtmlGen(String(sumJumlahBarang)) + '</strong>'
            + '<br/><small class="text-muted">Fase1/2/3: match uuid+uraian+satuan+hpp → sync uuid → insert baru. total_10 = sa + beli.</small>'
        );
        $('#gen-pembelian-jasa-summary').html(
            'tbl_pembelian_jasa diproses: <strong>' + escapeHtmlGen(String(jasaMatched.length + jasaUnmatched.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Di persediaan: <strong class="text-success">' + escapeHtmlGen(String(jasaMatched.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Belum ada: <strong class="' + (jasaUnmatched.length ? 'text-danger' : 'text-success') + '">' + escapeHtmlGen(String(jasaUnmatched.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Σ jumlah: <strong>' + escapeHtmlGen(String(sumJumlahJasa)) + '</strong>'
            + '<br/><small class="text-muted">Proses sama seperti pembelian barang (fase1/2/3).</small>'
        );

        var dtBarangM = barangMatched.map(function(r, i) { return genPemMatchedRow(r, i + 1); });
        var dtBarangU = barangUnmatched.map(function(r, i) { return genPemUnmatchedRow(r, i + 1); });
        var dtJasaM = jasaMatched.map(function(r, i) { return genPemMatchedRow(r, i + 1); });
        var dtJasaU = jasaUnmatched.map(function(r, i) { return genPemUnmatchedRow(r, i + 1); });

        fillOrInitGenPemDt('#tbl-gen-pembelian-barang-matched', dtBarangM, 'Tidak ada pembelian barang yang masuk persediaan', [0, 4, 6, 7, 9, 10], [11], [7, 10]);
        fillOrInitGenPemDt('#tbl-gen-pembelian-barang-unmatched', dtBarangU, 'Semua pembelian barang sudah masuk persediaan', [0, 4, 6, 7], [9, 10]);
        fillOrInitGenPemDt('#tbl-gen-pembelian-jasa-matched', dtJasaM, 'Tidak ada pembelian jasa yang masuk persediaan', [0, 4, 6, 7, 9, 10], [11], [4, 7, 10]);
        fillOrInitGenPemDt('#tbl-gen-pembelian-jasa-unmatched', dtJasaU, 'Semua pembelian jasa sudah masuk persediaan', [0, 4, 6, 7], [9, 10]);
    }

    function renderGenProduksiTables(res) {
        ensureGenVerifyUiStructure();
        var apply = (res && res.produksi_apply) ? res.produksi_apply : {};
        var rows = (res && res.produksi_rows) ? res.produksi_rows : (apply.rows || []);
        var inserted = apply.inserted || rows.length;
        var skipped = apply.skipped || 0;
        var totalSumber = apply.total_sumber || 0;

        $('#gen-produksi-badge').text(String(rows.length) + ' record');
        $('#gen-produksi-summary').html(
            'sys_unit_produk diproses: <strong>' + escapeHtmlGen(String(totalSumber)) + '</strong>'
            + ' &nbsp;|&nbsp; Insert persediaan: <strong class="text-success">' + escapeHtmlGen(String(inserted)) + '</strong>'
            + ' &nbsp;|&nbsp; Skip: <strong>' + escapeHtmlGen(String(skipped)) + '</strong>'
            + '<br/><small class="text-muted">Mapping: jumlah_produksi→sa, total_10=sa, nilai_persediaan=total_10×hpp, kode_barang=produksi, tanggal_beli=tgl_transaksi.</small>'
        );

        var dtRows = rows.map(function(r, i) {
            return [
                r.no || (i + 1),
                r.tgl_transaksi || r.tanggal_beli || '',
                r.namabarang || '',
                r.satuan || '',
                r.hpp || '',
                r.sa || '',
                r.total_10 || '',
                r.nilai_persediaan || '',
                r.uuid_persediaan || '',
                r.id_persediaan || '',
                '<span class="badge badge-success">' + escapeHtmlGen(String(r.status || 'INSERT')) + '</span>'
            ];
        });

        fillOrInitGenPemDt(
            '#tbl-gen-produksi-insert',
            dtRows,
            'Tidak ada data produksi yang di-insert',
            [0, 4, 5, 6, 7, 9],
            [10],
            [5, 6, 7]
        );

        var bahanApply = (res && res.bahan_produksi_apply) ? res.bahan_produksi_apply : {};
        var bahanRows = (res && res.bahan_produksi_rows) ? res.bahan_produksi_rows : (bahanApply.rows || []);
        $('#badge-gen-prod-hasil').text(String(rows.length));
        $('#badge-gen-prod-bahan').text(String(bahanRows.length));
        $('#gen-bahan-produksi-summary').html(
            'sys_unit_produk_bahan diproses: <strong>' + escapeHtmlGen(String(bahanApply.total_sumber || bahanRows.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Update: <strong class="text-success">' + escapeHtmlGen(String(bahanApply.updated || 0)) + '</strong>'
            + ' &nbsp;|&nbsp; Unmatched: <strong class="' + ((bahanApply.unmatched_count || 0) ? 'text-danger' : 'text-success') + '">'
            + escapeHtmlGen(String(bahanApply.unmatched_count || 0)) + '</strong>'
            + '<br/><small class="text-muted">Match uuid_persediaan → bahan_produksi=SUM(jumlah_bahan), total_10=total_10−SUM(jumlah_bahan).</small>'
        );

        var dtBahan = bahanRows.map(function(r, i) {
            var st = String(r.status || '');
            var badgeCls = st === 'UPDATED' ? 'badge-success' : (st === 'UNMATCHED' ? 'badge-danger' : 'badge-secondary');
            return [
                r.no || (i + 1),
                r.tgl_transaksi || '',
                r.nama_barang_bahan || '',
                r.satuan_bahan || '',
                r.jumlah_bahan || '',
                r.bahan_produksi || '',
                r.total_10 || '',
                r.uuid_persediaan || '',
                r.id_persediaan || '',
                '<span class="badge ' + badgeCls + '">' + escapeHtmlGen(st || '-') + '</span>'
            ];
        });

        fillOrInitGenPemDt(
            '#tbl-gen-bahan-produksi',
            dtBahan,
            'Tidak ada data bahan produksi',
            [0, 4, 5, 6, 8],
            [9],
            [6]
        );
    }

    function renderGenPecahSatuanTables(res) {
        ensureGenVerifyUiStructure();
        var apply = (res && res.pecah_satuan_apply) ? res.pecah_satuan_apply : {};
        var rows = (res && res.pecah_satuan_rows) ? res.pecah_satuan_rows : (apply.rows || []);

        $('#gen-pecah-badge').text(String(rows.length) + ' record');
        $('#gen-pecah-summary').html(
            'tbl_pembelian_pecah_satuan diproses: <strong>' + escapeHtmlGen(String(apply.total_sumber || rows.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Update: <strong class="text-success">' + escapeHtmlGen(String(apply.updated || 0)) + '</strong>'
            + ' &nbsp;|&nbsp; Unmatched: <strong class="' + ((apply.unmatched_count || 0) ? 'text-danger' : 'text-success') + '">'
            + escapeHtmlGen(String(apply.unmatched_count || 0)) + '</strong>'
            + '<br/><small class="text-muted">Match uuid_persediaan → pecah_satuan=SUM(jumlah), total_10=total_10−SUM(jumlah).</small>'
        );

        var dtRows = rows.map(function(r, i) {
            var st = String(r.status || '');
            var badgeCls = st === 'UPDATED' ? 'badge-success' : (st === 'UNMATCHED' ? 'badge-danger' : 'badge-secondary');
            return [
                r.no || (i + 1),
                r.tgl_po || '',
                r.uraian || '',
                r.satuan || '',
                r.jumlah || '',
                r.pecah_satuan || '',
                r.total_10 || '',
                r.spop || '',
                r.uuid_persediaan || '',
                r.id_persediaan || '',
                '<span class="badge ' + badgeCls + '">' + escapeHtmlGen(st || '-') + '</span>'
            ];
        });

        fillOrInitGenPemDt(
            '#tbl-gen-pecah-satuan',
            dtRows,
            'Tidak ada data pecah satuan',
            [0, 4, 5, 6, 9],
            [10],
            [6]
        );
    }

    function renderGenPenjualanTables(res) {
        ensureGenVerifyUiStructure();
        var apply = (res && res.penjualan_apply) ? res.penjualan_apply : {};
        var matched = (res && res.penjualan_matched) ? res.penjualan_matched : (apply.matched || []);
        var unmatched = (res && res.penjualan_unmatched) ? res.penjualan_unmatched : (apply.unmatched || []);

        $('#badge-gen-pj-match').text(String(matched.length));
        $('#badge-gen-pj-unmatch').text(String(unmatched.length));
        $('#gen-penjualan-summary').html(
            'tbl_penjualan barang diproses: <strong>' + escapeHtmlGen(String(apply.total_sumber || (matched.length + unmatched.length))) + '</strong>'
            + ' &nbsp;|&nbsp; Terproses: <strong class="text-success">' + escapeHtmlGen(String(apply.matched_count || matched.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Belum terproses: <strong class="' + ((unmatched.length) ? 'text-danger' : 'text-success') + '">'
            + escapeHtmlGen(String(apply.unmatched_count || unmatched.length)) + '</strong>'
            + ' &nbsp;|&nbsp; Update persediaan: <strong>' + escapeHtmlGen(String(apply.updated || 0)) + '</strong>'
            + '<br/><small class="text-muted">Langkah 1: uuid_persediaan. Langkah 2: nama_barang + satuan. Sisa: tombol Referensi. Jumlah ke kolom unit, penjualan+=jumlah, total_10-=jumlah (stok keluar).</small>'
        );

        var dtM = matched.map(function(r, i) {
            return [
                r.no || (i + 1),
                r.tgl_jual || '',
                r.nama_barang || r.namabarang || '',
                r.satuan || '',
                r.jumlah || '',
                r.konsumen_nama || '',
                r.kolom_unit || '',
                r.penjualan || '',
                r.total_10 || '',
                r.uuid_persediaan || '',
                r.id_persediaan || '',
                '<span class="badge badge-success">' + escapeHtmlGen(String(r.status || 'UPDATED')) + '</span>'
            ];
        });
        var dtU = unmatched.map(function(r, i) {
            var idPj = parseInt(r.id_penjualan, 10) || 0;
            var btnRef = idPj > 0
                ? '<button type="button" class="btn btn-xs btn-info btn-gen-pj-referensi" data-id-penjualan="' + idPj + '">Referensi</button>'
                : '';
            return [
                r.no || (i + 1),
                btnRef,
                r.tgl_jual || '',
                r.nama_barang || '',
                r.satuan || '',
                r.jumlah || '',
                r.konsumen_nama || '',
                r.unit || '',
                r.uuid_persediaan || '',
                r.keterangan || '',
                '<span class="badge badge-danger">' + escapeHtmlGen(String(r.status || 'UNMATCHED')) + '</span>'
            ];
        });

        fillOrInitGenPemDt('#tbl-gen-penjualan-matched', dtM, 'Tidak ada penjualan yang terproses', [0, 4, 7, 8, 10], [11], [4, 7, 8]);
        fillOrInitGenPemDt('#tbl-gen-penjualan-unmatched', dtU, 'Semua penjualan sudah terproses ke persediaan', [
            0, generateRekapTextColumn(1), generateRekapTextColumn(2), generateRekapTextColumn(3),
            generateRekapTextColumn(4), generateRekapNumberColumn(5), generateRekapTextColumn(6),
            generateRekapNumberColumn(7), generateRekapTextColumn(8), generateRekapTextColumn(9),
            generateRekapTextColumn(10), generateRekapTextColumn(11)
        ], [5], [2, 'asc']);
    }

    function exportGenVerifyTableExcel(tableSel, filename) {
        var $table = $(tableSel);
        if (!$table.length) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Tabel tidak ditemukan.' });
            return;
        }
        var headers = [];
        $table.find('thead tr:first th').each(function() {
            headers.push($(this).text().trim());
        });
        var rows = [];
        if ($.fn.DataTable && $.fn.DataTable.isDataTable(tableSel)) {
            var dt = $(tableSel).DataTable();
            dt.rows({ search: 'applied' }).every(function() {
                var d = this.data();
                var line = [];
                for (var i = 0; i < headers.length; i++) {
                    var cell = d[i];
                    if (cell == null) {
                        line.push('');
                    } else {
                        line.push(String(cell).replace(/<[^>]+>/g, '').trim());
                    }
                }
                rows.push(line);
            });
        } else {
            $table.find('tbody tr').each(function() {
                var line = [];
                $(this).find('td').each(function() {
                    line.push($(this).text().trim());
                });
                if (line.length) {
                    rows.push(line);
                }
            });
        }
        var footerLine = [];
        $table.find('tfoot tr:first').children().each(function() {
            footerLine.push($(this).text().trim());
        });
        if (footerLine.length) {
            rows.push(footerLine);
        }

        function escXml(s) {
            return String(s == null ? '' : s)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        // Pisah tag XML agar PHP short_open_tag di server tidak error parse
        var xml = '<' + '?xml version="1.0"?>' + '<' + '?mso-application progid="Excel.Sheet"?>'
            + '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            + ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            + '<Worksheet ss:Name="Data"><Table>';
        xml += '<Row>';
        headers.forEach(function(h) {
            xml += '<Cell><Data ss:Type="String">' + escXml(h) + '</Data></Cell>';
        });
        xml += '</Row>';
        rows.forEach(function(line) {
            xml += '<Row>';
            line.forEach(function(c) {
                xml += '<Cell><Data ss:Type="String">' + escXml(c) + '</Data></Cell>';
            });
            xml += '</Row>';
        });
        xml += '</Table></Worksheet></Workbook>';

        var blob = new Blob([xml], { type: 'application/vnd.ms-excel' });
        var link = document.createElement('a');
        var objectUrl = URL.createObjectURL(blob);
        link.href = objectUrl;
        link.download = (filename || 'export') + '_' + (new Date().toISOString().slice(0, 19).replace(/[:T]/g, '-')) + '.xls';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(objectUrl);
    }

    $(document).on('click', '.btn-cetak-excel-gen-verify', function(e) {
        e.preventDefault();
        exportGenVerifyTableExcel($(this).data('table') || '', $(this).data('filename') || 'export');
    });

    $(document).on('shown.bs.tab', '#tabs-gen-produksi a[data-toggle="pill"], #gen-proses-produksi-mount a[data-toggle="pill"]', function(e) {
        var target = $(e.target).attr('href');
        if (!target || !$.fn.DataTable) {
            return;
        }
        setTimeout(function() {
            $(target).find('table').each(function() {
                var sel = '#' + this.id;
                if ($.fn.DataTable.isDataTable(sel)) {
                    try { $(sel).DataTable().columns.adjust(); } catch (eAdjProd) {}
                }
            });
        }, 50);
    });

    $(document).on('shown.bs.tab', '#tabs-gen-penjualan a[data-toggle="pill"], #gen-proses-penjualan-mount a[data-toggle="pill"]', function(e) {
        var target = $(e.target).attr('href');
        if (!target || !$.fn.DataTable) {
            return;
        }
        setTimeout(function() {
            $(target).find('table').each(function() {
                var sel = '#' + this.id;
                if ($.fn.DataTable.isDataTable(sel)) {
                    try { $(sel).DataTable().columns.adjust(); } catch (eAdjPj) {}
                }
            });
        }, 50);
    });

    $(document).on('shown.bs.tab', '#gen-proses-pembelian-mount a[data-toggle="pill"], #gen-proses-pembelian-jasa-mount a[data-toggle="pill"]', function(e) {
        var target = $(e.target).attr('href');
        if (!target || !$.fn.DataTable) {
            return;
        }
        setTimeout(function() {
            $(target).find('table').each(function() {
                var sel = '#' + this.id;
                if ($.fn.DataTable.isDataTable(sel)) {
                    try { $(sel).DataTable().columns.adjust(); } catch (eAdj) {}
                }
            });
        }, 50);
    });

    function startGenerateRecalculateAfterConfirm(bulanKey, res) {
        genRecalcBatchRunning = true;
        setGenRecalcButtonBusy(true);
        setGenRecalcButtonPhaseLabel('Copy bulan sebelumnya...');

        setStatusGeneratePersediaan(
            'info',
            '<i class="fas fa-spinner fa-spin"></i> Memproses hapus + copy persediaan bulan sebelumnya untuk target <strong>'
                + escapeHtmlGen(bulanKey) + '</strong>...'
        );

        showGenRecalcProcessSwal(
            htmlGenRecalcProcessAnimWrap(
                '<p class="mb-1 text-center"><strong>Fase verifikasi Generate</strong></p>'
                + '<p class="mb-0 text-muted text-center small">Hapus → copy → isi beli dari pembelian → rekon nilai</p>'
            ),
            true,
            true
        );

        $.ajax({
            url: urlGenerateCopyBulanSebelumnya,
            type: 'POST',
            dataType: 'json',
            timeout: 0,
            data: { bulan: bulanKey },
            converters: {
                'text json': function(text) {
                    var t = String(text || '').trim();
                    var i = t.indexOf('{');
                    if (i > 0) {
                        t = t.substring(i);
                    }
                    try {
                        return JSON.parse(t);
                    } catch (eParse) {
                        throw new Error('Respon generate bukan JSON valid.');
                    }
                }
            }
        }).done(function(resp) {
            stopGenRecalcBatchRunning();
            if (!resp || !resp.ok) {
                closeGenRecalcProcessSwalThen(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: (resp && resp.message) ? resp.message : 'Proses copy gagal.'
                    });
                }, 10);
                setStatusGeneratePersediaan('danger', (resp && resp.message) ? resp.message : 'Proses copy gagal.');
                return;
            }

            try {
                renderGenCopyBulanSebelumnyaTable(resp);
            } catch (eRender) {
                console.warn('renderGenCopyBulanSebelumnyaTable:', eRender);
            }
            saveGenVerifyResultLocal(bulanKey);
            if (typeof loadHistoryGenerateList === 'function') {
                try { loadHistoryGenerateList(bulanKey); } catch (eHist) {}
            }
            var rekonOk = (typeof resp.rekon_ok === 'undefined') ? true : !!resp.rekon_ok;
            var histMsg = '';
            if (resp.history_saved && resp.history_id) {
                histMsg = '<br/><small class="text-muted"><i class="fas fa-database mr-1"></i>History tersimpan ke server (ID '
                    + escapeHtmlGen(String(resp.history_id))
                    + (resp.id_generate_run ? ', run #' + escapeHtmlGen(String(resp.id_generate_run)) : '')
                    + ') di tabel <code>generate_*</code> — bisa dimuat di laptop/komputer lain via tombol <strong>Muat</strong>.</small>';
            } else if (resp.history_saved === false) {
                histMsg = '<br/><small class="text-danger"><i class="fas fa-exclamation-triangle mr-1"></i>'
                    + escapeHtmlGen(resp.history_save_message || 'History tidak tersimpan ke server.') + '</small>';
            }
            setStatusGeneratePersediaan(
                rekonOk ? 'success' : 'warning',
                '<i class="fas fa-' + (rekonOk ? 'check-circle' : 'exclamation-triangle') + '"></i> '
                    + escapeHtmlGen(resp.message || 'Fase copy selesai.')
                    + histMsg
                    + '<br/><small class="text-muted">Cek box <strong>Rekon Nilai Persediaan</strong> di bawah untuk detail selisih.</small>'
            );
            closeGenRecalcProcessSwalThen(function() {
                var rekon = resp.rekon || {};
                var apply = resp.pembelian_apply || {};
                var htmlRekon = '';
                if (resp.rekon) {
                    htmlRekon = '<hr class="my-2"/>'
                        + '<p class="mb-1"><strong>Rekon nilai_persediaan</strong></p>'
                        + '<p class="small mb-1">Sumber: <strong>' + formatGenRekonNum(rekon.sum_nilai_sumber) + '</strong></p>'
                        + '<p class="small mb-1">Target: <strong>' + formatGenRekonNum(rekon.sum_nilai_target) + '</strong></p>'
                        + '<p class="small mb-0">Selisih: <strong class="' + (rekonOk ? 'text-success' : 'text-danger') + '">'
                        + formatGenRekonNum(rekon.selisih_nilai) + '</strong>'
                        + (rekonOk ? '' : ' &nbsp;|&nbsp; baris bermasalah: <strong>' + String(rekon.count_masalah || 0) + '</strong>')
                        + '</p>';
                }
                var htmlBeli = '<hr class="my-2"/>'
                    + '<p class="mb-1"><strong>Pembelian → field beli</strong></p>'
                    + '<p class="small mb-1">Cocok/proses: <strong>' + String(apply.matched_count || 0) + '</strong>'
                    + ' (fase1: ' + String(apply.matched_fase1 || 0)
                    + ', fase2: ' + String(apply.matched_fase2 || 0)
                    + ', fase3 insert: ' + String(apply.inserted_fase3 || 0) + ')'
                    + ' &nbsp;|&nbsp; Belum ada: <strong>' + String(apply.unmatched_count || 0) + '</strong></p>'
                    + '<p class="small mb-0">SUM tbl_pembelian: <strong>' + String(apply.sum_jumlah_pembelian || 0) + '</strong>'
                    + ' &nbsp;|&nbsp; SUM beli persediaan: <strong class="' + (apply.total_beli_ok ? 'text-success' : 'text-danger') + '">'
                    + String(apply.sum_beli_persediaan || 0) + '</strong>'
                    + (apply.total_beli_ok ? ' (SAMA)' : ' (BEDA)') + '</p>';
                var prod = resp.produksi_apply || {};
                var htmlProd = '<hr class="my-2"/>'
                    + '<p class="mb-1"><strong>Produksi → persediaan baru</strong></p>'
                    + '<p class="small mb-0">sys_unit_produk: <strong>' + String(prod.total_sumber || 0) + '</strong>'
                    + ' &nbsp;|&nbsp; Insert: <strong class="text-success">' + String(prod.inserted || 0) + '</strong>'
                    + ' &nbsp;|&nbsp; Skip: <strong>' + String(prod.skipped || 0) + '</strong></p>';
                var pj = resp.penjualan_apply || {};
                var htmlPj = '<hr class="my-2"/>'
                    + '<p class="mb-1"><strong>Penjualan → persediaan</strong></p>'
                    + '<p class="small mb-0">tbl_penjualan barang: <strong>' + String(pj.total_sumber || 0) + '</strong>'
                    + ' &nbsp;|&nbsp; Terproses: <strong class="text-success">' + String(pj.matched_count || 0) + '</strong>'
                    + ' &nbsp;|&nbsp; Belum terproses: <strong>' + String(pj.unmatched_count || 0) + '</strong></p>';
                Swal.fire({
                    icon: rekonOk ? 'success' : 'warning',
                    title: rekonOk ? 'Generate selesai — nilai SAMA' : 'Generate selesai — nilai BERBEDA',
                    html: '<p class="mb-1">' + escapeHtmlGen(resp.message || 'Selesai.') + '</p>' + htmlBeli + htmlProd + htmlPj + htmlRekon,
                    confirmButtonText: 'OK',
                    width: 640
                }).then(function() {
                    // Pastikan DataTable tetap tampil setelah notifikasi ditutup
                    try {
                        ensureGenVerifyUiStructure();
                        if (lastGenVerifyResult || resp) {
                            renderGenCopyBulanSebelumnyaTable(lastGenVerifyResult || resp);
                        }
                    } catch (eShow) {
                        console.warn('re-render setelah OK:', eShow);
                    }
                });
            }, 10);
            try { cekGeneratePersediaanBulan(); } catch (eCek) {}
        }).fail(function(xhr) {
            stopGenRecalcBatchRunning();
            var msg = 'Tidak dapat menghubungi server.';
            if (xhr && xhr.responseText) {
                var t = String(xhr.responseText).replace(/<[^>]+>/g, ' ').trim();
                if (t) {
                    msg = t.substring(0, 240);
                }
            }
            closeGenRecalcProcessSwalThen(function() {
                Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
            }, 10);
            setStatusGeneratePersediaan('danger', msg);
        });
    }

    var PERS_JASA_DT_SEARCH_KEY = 'persediaan_jasa_dt_search';

    function formatAngkaInputField(input) {
        if (!input) {
            return;
        }
        formatAngkaHppInput(input);
    }

    function bindPersediaanJasaRowActions() {
        var $panel = $('#panel-persediaan-jasa');
        $panel.off('click.persJasaUbah', '.btn-ubah-persediaan-jasa-row')
            .on('click.persJasaUbah', '.btn-ubah-persediaan-jasa-row', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var id = parseInt($(this).attr('data-id') || '0', 10) || 0;
                if (id <= 0) {
                    return;
                }
                openModalUbahPersediaanJasa(id);
            });
        $panel.off('click.persJasaHapus', '.btn-hapus-persediaan-jasa-row')
            .on('click.persJasaHapus', '.btn-hapus-persediaan-jasa-row', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var id = parseInt($(this).attr('data-id') || '0', 10) || 0;
                if (id <= 0) {
                    return;
                }
                hapusPersediaanJasaById(id);
            });
    }

    function applyPersediaanJasaSavedSearch() {
        var dt = dtPersediaanStore['#table-persediaan-jasa'];
        if (!dt) {
            return;
        }

        var term = '';
        try {
            term = (localStorage.getItem(PERS_JASA_DT_SEARCH_KEY) || '').trim();
        } catch (eSearch) {
            term = '';
        }

        if (term !== '') {
            dt.search(term).draw();
        }

        var $wrap = $('#table-persediaan-jasa').closest('.dataTables_wrapper');
        $wrap.find('.dataTables_filter input').off('input.persJasaSearchClear').on('input.persJasaSearchClear', function() {
            if ($.trim($(this).val()) === '') {
                try {
                    localStorage.removeItem(PERS_JASA_DT_SEARCH_KEY);
                } catch (eClr) {}
            }
        });
    }

    function reloadPersediaanHalamanJasa(namaFilter) {
        savePersediaanMainTabKey('data');
        savePersediaanDataSubTabKey('jasa');
        if (namaFilter) {
            try {
                localStorage.setItem(PERS_JASA_DT_SEARCH_KEY, namaFilter);
            } catch (eSave) {}
        }
        saveCurrentPersediaanTabs();
        $('#form-persediaan-bulan').submit();
    }

    function fillFormUbahPersediaanJasa(data) {
        data = data || {};
        $('#ubah_jasa_id').val(data.id || '');
        $('#ubah_jasa_namabarang').val(data.namabarang || '');
        $('#ubah_jasa_satuan').val(data.satuan || '');
        $('#ubah_jasa_hpp').val(data.hpp || '');
        $('#ubah_jasa_sa').val(data.sa || '');
        $('#ubah_jasa_spop').val(data.spop || '');
        $('#ubah_jasa_beli').val(data.beli || '');
        $('#ubah_jasa_tuj').val(data.tuj || '');
        $('#ubah_jasa_total_10').val(data.total_10 || '');
        $('#ubah_jasa_nilai_persediaan').val(data.nilai_persediaan || '');

        ['ubah_jasa_hpp', 'ubah_jasa_nilai_persediaan'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) {
                formatAngkaInputField(el);
            }
        });

        var nama = $.trim(data.namabarang || '');
        $('#modalUbahPersediaanJasaLabel').text(nama !== '' ? ('Ubah Data Jasa — ' + nama) : 'Ubah Data Jasa');
    }

    function openModalUbahPersediaanJasa(id) {
        id = parseInt(id, 10) || 0;
        if (id <= 0) {
            return;
        }

        var formData = new FormData();
        formData.append('id', String(id));

        fetch(urlGetPersediaanJasa, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (!res || !res.ok || !res.data) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: (res && res.message) ? res.message : 'Data jasa tidak ditemukan.'
                });
                return;
            }
            fillFormUbahPersediaanJasa(res.data);
            $('#modal-ubah-persediaan-jasa').modal('show');
        })
        .catch(function() {
            Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Gagal memuat data jasa.' });
        });
    }

    function hapusPersediaanJasaById(id) {
        id = parseInt(id, 10) || 0;
        if (id <= 0) {
            return;
        }

        Swal.fire({
            icon: 'warning',
            title: 'Konfirmasi',
            text: 'Anda yakin akan menghapus data ini?',
            showCancelButton: true,
            confirmButtonText: 'OK',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            var formData = new FormData();
            formData.append('id', String(id));

            fetch(urlHapusPersediaanJasa, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res && (res.ok || res.success)) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message || 'Data jasa berhasil dihapus.',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        try {
                            localStorage.removeItem(PERS_JASA_DT_SEARCH_KEY);
                        } catch (eClr) {}
                        reloadPersediaanHalamanJasa('');
                    });
                    return;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: (res && res.message) ? res.message : 'Gagal menghapus data jasa.'
                });
            })
            .catch(function() {
                Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Terjadi kesalahan saat menghapus data.' });
            });
        });
    }

    bindPersediaanJasaRowActions();

    function reloadPersediaanHalamanVerifikasi() {
        savePersediaanMainTabKey('data');
        savePersediaanDataSubTabKey('verifikasi');
        saveCurrentPersediaanTabs();
        $('#form-persediaan-bulan').submit();
    }

    function hapusPersediaanVerifikasiById(id, namabarang) {
        var label = namabarang ? (' "' + namabarang + '"') : '';
        Swal.fire({
            icon: 'warning',
            title: 'Hapus ke Arsip?',
            html: 'Record persediaan ID <strong>' + id + '</strong>' + label
                + ' akan dipindahkan ke tabel <code>persediaan_hapus</code> (ID asli dipertahankan) lalu dihapus dari persediaan aktif.',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33'
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }
            var formData = new FormData();
            formData.append('id', String(id));
            fetch(urlHapusPersediaanVerifikasi, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res && (res.ok || res.success)) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message || 'Record dipindahkan ke persediaan_hapus.',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        reloadPersediaanHalamanVerifikasi();
                    });
                    return;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: (res && res.message) ? res.message : 'Gagal menghapus record.'
                });
            })
            .catch(function() {
                Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Terjadi kesalahan saat menghapus data.' });
            });
        });
    }

    $(document).on('click', '.btn-hapus-persediaan-verifikasi', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var id = parseInt($(this).attr('data-id') || '0', 10) || 0;
        if (id <= 0) {
            return;
        }
        var nama = $(this).attr('data-namabarang') || '';
        hapusPersediaanVerifikasiById(id, nama);
    });

    $('#ubah_jasa_hpp, #ubah_jasa_nilai_persediaan').on('input keyup paste', function() {
        var el = this;
        setTimeout(function() { formatAngkaInputField(el); }, 0);
    });

    $('#form-ubah-persediaan-jasa').on('submit', function(e) {
        e.preventDefault();

        var namabarang = $.trim($('#ubah_jasa_namabarang').val());
        var satuan = $.trim($('#ubah_jasa_satuan').val());
        if (!namabarang || !satuan) {
            Swal.fire({ icon: 'warning', title: 'Data belum lengkap', text: 'Lengkapi Nama Jasa dan Satuan.' });
            return false;
        }

        Swal.fire({
            icon: 'question',
            title: 'Konfirmasi',
            text: 'Anda yakin akan mengubah data ini?',
            showCancelButton: true,
            confirmButtonText: 'OK',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            var $btn = $('#btn-submit-ubah-persediaan-jasa');
            var btnText = $btn.text();
            $btn.prop('disabled', true).text('Menyimpan...');

            var formData = new FormData(document.getElementById('form-ubah-persediaan-jasa'));

            fetch(urlUpdatePersediaanJasa, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res && (res.ok || res.success)) {
                    $('#modal-ubah-persediaan-jasa').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message || 'Data jasa berhasil diubah.',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        reloadPersediaanHalamanJasa(res.namabarang || namabarang);
                    });
                    return;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: (res && res.message) ? res.message : 'Gagal mengubah data jasa.'
                });
            })
            .catch(function() {
                Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Terjadi kesalahan saat menyimpan data.' });
            })
            .finally(function() {
                $btn.prop('disabled', false).text(btnText);
            });
        });

        return false;
    });

    var PERS_TAB_MAIN_KEY = 'persediaan_active_main_tab';
    var PERS_TAB_SUB_KEY = 'persediaan_active_data_subtab';

    function persediaanMainTabKeyFromHref(href) {
        var map = {
            '#panel-data-persediaan': 'data',
            '#panel-rekap': 'rekap',
            '#panel-generate-persediaan': 'generate',
            '#panel-compare-manual': 'compare',
            '#panel-cek-data': 'cekdata'
        };
        return map[href] || 'data';
    }

    function persediaanDataSubTabKeyFromHref(href) {
        if (href === '#panel-persediaan-jasa') {
            return 'jasa';
        }
        if (href === '#panel-persediaan-draft-referensi') {
            return 'draft_referensi';
        }
        if (href === '#panel-persediaan-verifikasi') {
            return 'verifikasi';
        }
        if (href === '#panel-persediaan-tracking') {
            return 'tracking';
        }
        return 'barang';
    }

    function savePersediaanMainTabKey(key) {
        try {
            localStorage.setItem(PERS_TAB_MAIN_KEY, key);
        } catch (e) {}
    }

    function savePersediaanDataSubTabKey(key) {
        try {
            localStorage.setItem(PERS_TAB_SUB_KEY, key);
        } catch (e) {}
    }

    function saveCurrentPersediaanTabs() {
        var $main = $('#persediaan-tabs .nav-link.active');
        if ($main.length) {
            savePersediaanMainTabKey(persediaanMainTabKeyFromHref($main.attr('href') || ''));
        }
        var $sub = $('#persediaan-data-subtabs .nav-link.active');
        if ($sub.length) {
            savePersediaanDataSubTabKey(persediaanDataSubTabKeyFromHref($sub.attr('href') || ''));
        }
    }

    function getSavedPersediaanMainTabKey() {
        try {
            var legacy = sessionStorage.getItem('persediaan_show_tab');
            if (legacy) {
                sessionStorage.removeItem('persediaan_show_tab');
                savePersediaanMainTabKey(legacy);
                return legacy;
            }
            return localStorage.getItem(PERS_TAB_MAIN_KEY) || 'data';
        } catch (e) {
            return 'data';
        }
    }

    function getSavedPersediaanDataSubTabKey() {
        try {
            return localStorage.getItem(PERS_TAB_SUB_KEY) || 'barang';
        } catch (e) {
            return 'barang';
        }
    }

    function activatePersediaanMainTabByKey(key) {
        var map = {
            data: '#tab-data-persediaan',
            rekap: '#tab-rekap',
            generate: '#tab-generate-persediaan',
            compare: '#tab-compare-manual',
            cekdata: '#tab-cek-data'
        };
        var sel = map[key] || map.data;
        if ($(sel).length) {
            $(sel).tab('show');
        }
    }

    function activatePersediaanDataSubTabByKey(key) {
        var map = {
            barang: '#tab-persediaan-barang',
            jasa: '#tab-persediaan-jasa',
            draft_referensi: '#tab-persediaan-draft-referensi',
            verifikasi: '#tab-persediaan-verifikasi',
            tracking: '#tab-persediaan-tracking'
        };
        var sel = map[key] || map.barang;
        if ($(sel).length) {
            $(sel).tab('show');
        }
    }

    function restorePersediaanTabsFromStorage() {
        var mainKey = getSavedPersediaanMainTabKey();
        var subKey = getSavedPersediaanDataSubTabKey();
        activatePersediaanMainTabByKey(mainKey);
        if (mainKey === 'data') {
            activatePersediaanDataSubTabByKey(subKey);
        }
    }

    function persistPersediaanDataSubTabFromClick($link) {
        if (!$link || !$link.length) {
            return;
        }
        savePersediaanDataSubTabKey(persediaanDataSubTabKeyFromHref($link.attr('href') || ''));
        savePersediaanMainTabKey('data');
    }

    var PERS_BULAN_DATA_KEY = 'persediaan_bulan_data';
    var PERS_BULAN_REKAP_KEY = 'persediaan_bulan_rekap';
    var PERS_GEN_BULAN_KEY = 'persediaan_gen_bulan';
    var PERS_GEN_TAHUN_KEY = 'persediaan_gen_tahun';
    var PERS_COMPARE_BULAN_KEY = 'persediaan_compare_bulan';
    var PERS_COMPARE_TAHUN_KEY = 'persediaan_compare_tahun';
    var PERS_COMPARE_TABEL_KEY = 'persediaan_compare_tabel';

    function persediaanParseBulanKey(bulanKey) {
        if (!bulanKey || !/^\d{4}-\d{2}$/.test(bulanKey)) {
            return null;
        }
        var parts = bulanKey.split('-');
        return {
            tahun: parseInt(parts[0], 10),
            bulan: parseInt(parts[1], 10)
        };
    }

    function savePersediaanBulanData(val) {
        val = (val || '').trim();
        if (!/^\d{4}-\d{2}$/.test(val)) {
            return;
        }
        try {
            localStorage.setItem(PERS_BULAN_DATA_KEY, val);
        } catch (e) {}
    }

    function getSavedPersediaanBulanData() {
        try {
            var val = (localStorage.getItem(PERS_BULAN_DATA_KEY) || '').trim();
            return /^\d{4}-\d{2}$/.test(val) ? val : '';
        } catch (e) {
            return '';
        }
    }

    function savePersediaanBulanRekap(val) {
        val = (val || '').trim();
        if (!/^\d{4}-\d{2}$/.test(val)) {
            return;
        }
        try {
            localStorage.setItem(PERS_BULAN_REKAP_KEY, val);
        } catch (e) {}
    }

    function getSavedPersediaanBulanRekap() {
        try {
            var val = (localStorage.getItem(PERS_BULAN_REKAP_KEY) || '').trim();
            return /^\d{4}-\d{2}$/.test(val) ? val : '';
        } catch (e) {
            return '';
        }
    }

    function savePersediaanGenBulanTahun(bulan, tahun) {
        if (typeof bulan === 'undefined' || bulan === null) {
            bulan = $('#gen_bulan_persediaan').val();
        }
        if (typeof tahun === 'undefined' || tahun === null) {
            tahun = $('#gen_tahun_persediaan').val();
        }
        try {
            if (bulan) {
                localStorage.setItem(PERS_GEN_BULAN_KEY, String(bulan));
            }
            if (tahun) {
                localStorage.setItem(PERS_GEN_TAHUN_KEY, String(tahun));
            }
        } catch (e) {}
    }

    function savePersediaanGenFromBulanKey(bulanKey) {
        var parsed = persediaanParseBulanKey(bulanKey);
        if (!parsed) {
            return;
        }
        if ($('#gen_bulan_persediaan option[value="' + parsed.bulan + '"]').length) {
            $('#gen_bulan_persediaan').val(String(parsed.bulan));
        }
        if ($('#gen_tahun_persediaan option[value="' + parsed.tahun + '"]').length) {
            $('#gen_tahun_persediaan').val(String(parsed.tahun));
        }
        savePersediaanGenBulanTahun(parsed.bulan, parsed.tahun);
    }

    function savePersediaanCompareBulanTahun() {
        try {
            var bulan = $('#compare_bulan_persediaan').val();
            var tahun = $('#compare_tahun_persediaan').val();
            if (bulan) {
                localStorage.setItem(PERS_COMPARE_BULAN_KEY, String(bulan));
            }
            if (tahun) {
                localStorage.setItem(PERS_COMPARE_TAHUN_KEY, String(tahun));
            }
        } catch (e) {}
    }

    function savePersediaanCompareTabel(val) {
        val = (val || '').trim();
        try {
            if (val) {
                localStorage.setItem(PERS_COMPARE_TABEL_KEY, val);
            } else {
                localStorage.removeItem(PERS_COMPARE_TABEL_KEY);
            }
        } catch (e) {}
    }

    function getSavedPersediaanCompareTabel() {
        try {
            return (localStorage.getItem(PERS_COMPARE_TABEL_KEY) || '').trim();
        } catch (e) {
            return '';
        }
    }

    function applySavedFilterControlsFromStorage() {
        var savedDataBulan = getSavedPersediaanBulanData();
        if (savedDataBulan) {
            $('#bulan_persediaan').val(savedDataBulan);
        }

        var savedRekapBulan = getSavedPersediaanBulanRekap();
        if (savedRekapBulan) {
            $('#bulan_rekap').val(savedRekapBulan);
        }

        try {
            var genBulan = localStorage.getItem(PERS_GEN_BULAN_KEY);
            var genTahun = localStorage.getItem(PERS_GEN_TAHUN_KEY);
            if (genBulan && $('#gen_bulan_persediaan option[value="' + genBulan + '"]').length) {
                $('#gen_bulan_persediaan').val(genBulan);
            }
            if (genTahun && $('#gen_tahun_persediaan option[value="' + genTahun + '"]').length) {
                $('#gen_tahun_persediaan').val(genTahun);
            }
        } catch (eGen) {}

        try {
            var cmpBulan = localStorage.getItem(PERS_COMPARE_BULAN_KEY);
            var cmpTahun = localStorage.getItem(PERS_COMPARE_TAHUN_KEY);
            if (cmpBulan && $('#compare_bulan_persediaan option[value="' + cmpBulan + '"]').length) {
                $('#compare_bulan_persediaan').val(cmpBulan);
            }
            if (cmpTahun && $('#compare_tahun_persediaan option[value="' + cmpTahun + '"]').length) {
                $('#compare_tahun_persediaan').val(cmpTahun);
            }
        } catch (eCmp) {}
    }

    function tryRestoreTab1BulanFromStorage() {
        var savedBulan = getSavedPersediaanBulanData();
        if (!savedBulan) {
            return false;
        }
        var currentBulan = ($('#bulan_persediaan').val() || '').trim();
        if (savedBulan === currentBulan) {
            return false;
        }
        $('#bulan_persediaan').val(savedBulan);
        savePersediaanBulanData(savedBulan);
        savePersediaanMainTabKey(getSavedPersediaanMainTabKey() || 'data');
        savePersediaanDataSubTabKey(getSavedPersediaanDataSubTabKey());
        $('#form-persediaan-bulan').submit();
        return true;
    }

    restorePersediaanTabsFromStorage();

    if (tryRestoreTab1BulanFromStorage()) {
        return;
    }

    function getBulanTargetGenerate() {
        var bulan = parseInt($('#gen_bulan_persediaan').val(), 10);
        var tahun = parseInt($('#gen_tahun_persediaan').val(), 10);
        if (bulan >= 1 && bulan <= 12 && tahun) {
            return tahun + '-' + ('0' + bulan).slice(-2);
        }
        var bulanTab1 = ($('#bulan_persediaan').val() || '').trim();
        if (bulanTab1 && /^\d{4}-\d{2}$/.test(bulanTab1)) {
            return bulanTab1;
        }
        return '';
    }

    function updateCopyOnlyJanuaryButton() {
        $('#btn-copy-only-persediaan-januari').prop('disabled', getBulanTargetGenerate() !== '2026-01');
    }

    function getBulanRekonsiliasiFromGenTab() {
        var bulan = parseInt($('#gen_bulan_persediaan').val(), 10);
        var tahun = parseInt($('#gen_tahun_persediaan').val(), 10);
        if (bulan >= 1 && bulan <= 12 && tahun) {
            return tahun + '-' + ('0' + bulan).slice(-2);
        }
        return '';
    }

    function setStatusGeneratePersediaan(type, html) {
        var $box = $('#gen-persediaan-status');
        $box.removeClass('alert-info alert-success alert-danger alert-warning');
        if (type) {
            $box.addClass('alert-' + type);
        } else {
            $box.addClass('alert-info');
        }
        $box.html(html);
    }

    function updateTombolGeneratePersediaan(mode, url) {
        var $btn = $('#btn-generate-persediaan-bulan');
        $btn.removeClass('btn-success btn-danger btn-warning btn-secondary');
        if (!userCanGeneratePersediaan) {
            $btn.prop('disabled', true).addClass('btn-secondary').removeData('url');
            $('#gen-persediaan-link-wrap').addClass('d-none');
            return;
        }
        if (mode === 'ready' && url) {
            $btn.prop('disabled', false).addClass('btn-success').removeData('url');
            $('#gen-persediaan-link-wrap').addClass('d-none');
        } else if (mode === 'denied') {
            $btn.prop('disabled', true).addClass('btn-danger').removeData('url');
            $('#gen-persediaan-link-wrap').addClass('d-none');
        } else {
            $btn.prop('disabled', true).addClass('btn-secondary').removeData('url');
            $('#gen-persediaan-link-wrap').addClass('d-none');
        }
    }

    function cekGeneratePersediaanBulan() {
        var bulanKey = getBulanTargetGenerate();
        if (!bulanKey) {
            setStatusGeneratePersediaan('warning', 'Pilih bulan dan tahun target yang valid.');
            updateTombolGeneratePersediaan('idle');
            return;
        }
        if (!userCanGeneratePersediaan) {
            updateTombolGeneratePersediaan('denied');
            return;
        }
        var parts = bulanKey.split('-');
        var timestamp = new Date(Number(parts[0]), Number(parts[1]) - 1, 1);
        timestamp.setMonth(timestamp.getMonth() - 1);
        var bulanSumber = timestamp.getFullYear() + '-' + ('0' + (timestamp.getMonth() + 1)).slice(-2);
        $('#gen-label-bulan-sumber').text(bulanSumber);
        updateTombolGeneratePersediaan('ready', urlGeneratePersediaanRekap);
    }

    $('#gen_bulan_persediaan, #gen_tahun_persediaan').on('change', function() {
        savePersediaanGenBulanTahun();
        var bulanKey = getBulanTargetGenerate();
        updateCopyOnlyJanuaryButton();
        $('#gen-rekap-bulanan-baru').addClass('d-none');
        $('#gen-rekap-bulanan-label, #gen-rekap-saldo-label, #gen-rekap-pembelian-label, #gen-rekap-penjualan-label').text('');
        clearGenerateRekapTables();
        genRecalcData = createEmptyGenRecalcData();
        genRecalcSummaryHtml = '';
        genRecalcV2ProsesReady = false;
        initGenerateProsesViewsFromLocalOrEmpty(bulanKey);
        cekGeneratePersediaanBulan();
    });
    updateCopyOnlyJanuaryButton();

    function buildHtmlAnalisaGenerate(a) {
        var html = '<div style="text-align:left;font-size:13px;line-height:1.5;">';
        html += '<p><strong>Bulan sumber:</strong> ' + (a.bulan_sumber_label || '') + ' (' + (a.tanggal_beli_sumber || '') + ')</p>';
        html += '<p><strong>Bulan target:</strong> ' + (a.bulan_target_label || '') + ' (' + (a.tanggal_beli_target || '') + ')</p>';
        html += '<table class="table table-sm table-bordered mb-2" style="font-size:12px;">';
        html += '<tr><td>Total record bulan sumber</td><td class="text-right"><strong>' + (a.total_sumber || 0) + '</strong></td></tr>';
        html += '<tr><td>Record sudah ada di bulan target</td><td class="text-right"><strong>' + (a.total_target || 0) + '</strong></td></tr>';
        html += '<tr><td>Perkiraan INSERT (salin semua baris sumber)</td><td class="text-right text-success"><strong>' + (a.estimasi_insert || 0) + '</strong></td></tr>';
        if ((a.total_target || 0) > 0) {
            html += '<tr><td>Record bulan target lama (akan dihapus dulu)</td><td class="text-right text-warning"><strong>' + (a.total_target || 0) + '</strong></td></tr>';
        }
        html += '<tr><td>Total target setelah generate</td><td class="text-right"><strong>' + (a.estimasi_total_target_setelah || a.total_sumber || 0) + '</strong></td></tr>';
        html += '<tr><td>Harus sama dengan total sumber</td><td class="text-right"><strong>' + (a.total_sumber || 0) + '</strong></td></tr>';
        html += '<tr><td>Grup uuid_barang ganda (bulan sumber)</td><td class="text-right"><strong>' + (a.grup_duplikat_uuid_barang_sumber || 0) + '</strong> grup / ' + (a.baris_duplikat_uuid_barang_sumber || 0) + ' baris tambahan</td></tr>';
        html += '<tr><td>Grup uuid_barang ganda (bulan target)</td><td class="text-right"><strong>' + (a.grup_duplikat_uuid_barang_target || 0) + '</strong> grup</td></tr>';
        html += '<tr><td>Record sumber tanpa uuid_barang</td><td class="text-right">'
            + '<strong class="' + ((a.estimasi_kosong_uuid_barang || 0) > 0 ? 'text-danger' : '') + '">'
            + (a.estimasi_kosong_uuid_barang || 0) + '</strong></td></tr>';
        html += '</table>';
        html += '<p class="text-muted small mb-2">' + (a.penjelasan || '') + '</p>';

        var uk = a.uuid_barang_kosong || {};
        if ((uk.total_kosong_sumber || 0) > 0) {
            html += '<div class="alert alert-warning py-2 px-2 mb-2" style="font-size:12px;">';
            html += '<strong>uuid_barang kosong di bulan sumber:</strong> ' + uk.total_kosong_sumber + ' record.<br/>';
            html += (uk.penjelasan || '') + '<br/>';
            html += '<em>Saat generate: tiap baris akan mendapat <strong>uuid_barang baru unik</strong> di bulan sumber, lalu disalin ke bulan target.</em>';
            html += '</div>';

            if (uk.rekap_penyebab && uk.rekap_penyebab.length) {
                html += '<p class="mb-1"><strong>Rekap penyebab:</strong></p>';
                html += '<table class="table table-sm table-bordered mb-2" style="font-size:11px;">';
                html += '<thead><tr><th>Penyebab</th><th class="text-right">Jumlah</th></tr></thead><tbody>';
                for (var p = 0; p < uk.rekap_penyebab.length; p++) {
                    var rp = uk.rekap_penyebab[p];
                    html += '<tr><td>' + (rp.label || rp.kode || '') + '</td><td class="text-right"><strong>' + (rp.jumlah || 0) + '</strong></td></tr>';
                }
                html += '</tbody></table>';
            }

            if (uk.daftar_sample && uk.daftar_sample.length) {
                html += '<p class="mb-1"><strong>Contoh record (max 25):</strong></p>';
                html += '<div style="max-height:160px;overflow:auto;font-size:11px;border:1px solid #dee2e6;padding:6px;">';
                html += '<table class="table table-sm mb-0"><thead><tr><th>ID</th><th>Nama</th><th>Satuan</th><th>Penyebab</th></tr></thead><tbody>';
                for (var s = 0; s < uk.daftar_sample.length; s++) {
                    var sm = uk.daftar_sample[s];
                    html += '<tr><td>' + sm.id + '</td><td>' + (sm.namabarang || '') + '</td><td>' + (sm.satuan || '') + '</td><td><small>' + (sm.penyebab || '') + '</small></td></tr>';
                }
                html += '</tbody></table></div>';
            }
        }

        if (a.daftar_duplikat_uuid_barang && a.daftar_duplikat_uuid_barang.length) {
            html += '<p class="mb-1"><strong>Contoh uuid_barang ganda (bulan sumber):</strong></p>';
            html += '<div style="max-height:120px;overflow:auto;font-size:11px;border:1px solid #dee2e6;padding:6px;">';
            html += '<table class="table table-sm mb-0"><thead><tr><th>uuid_barang</th><th>Jumlah</th><th>Baris tambahan</th></tr></thead><tbody>';
            for (var i = 0; i < a.daftar_duplikat_uuid_barang.length; i++) {
                var d = a.daftar_duplikat_uuid_barang[i];
                html += '<tr><td style="word-break:break-all;">' + (d.uuid_barang || '') + '</td><td>' + d.jumlah + '</td><td>' + d.baris_tambahan + '</td></tr>';
            }
            html += '</tbody></table></div>';
        }

        html += '<p class="text-info small mt-2 mb-0"><strong>Catatan:</strong> Fase 1: salin 1:1 dari bulan sumber — hanya record dengan kolom <code>total_10</code> &gt; 0. Record total_10 &le; 0 atau minus tidak di-copy.</p>';
        if ((a.grup_duplikat_uuid_barang_sumber || 0) > 0) {
            html += '<p class="text-muted small mb-0">uuid_barang ganda di sumber (' + a.grup_duplikat_uuid_barang_sumber
                + ' grup) diperbaiki otomatis sebelum salin agar tiap baris sumber unik.</p>';
        }
        if ((a.estimasi_kosong_uuid_barang || 0) > 0) {
            html += '<p class="text-muted small mb-0">uuid_barang kosong diperbaiki otomatis (uuid baru unik) di bulan sumber sebelum salin.</p>';
        }
        html += '</div>';
        return html;
    }

    function createEmptyGenRecalcData() {
        return {
            persediaan_all: [],
            generate_update: [],
            generate_insert: [],
            generate_verifikasi: [],
            generate_masalah: [],
            pembelian: [],
            pembelian_update: [],
            pembelian_baru: [],
            penjualan: [],
            penjualan_update: [],
            produksi: [],
            produksi_update: [],
            unit_produk: [],
            unit_produk_update: [],
            pecah_satuan: [],
            pecah_satuan_update: [],
            gagal_generate_recalculate: [],
            gagal_insert_persediaan: [],
            pembelian_spop_multi: [],
            pembelian_spop_single: [],
            penjualan_berhasil: [],
            penjualan_gagal: [],
            penjualan_uuid_orphan: []
        };
    }

    var genRecalcExtraMeta = {
        pembelian_spop_multi_totals: {},
        pembelian_spop_single_totals: {},
        pembelian_spop_multi_grup_count: 0,
        penjualan_berhasil_totals: {},
        penjualan_gagal_totals: {},
        penjualan_uuid_orphan_totals: {},
        penjualan_uuid_orphan_count: 0
    };
    var genRecalcExtraLoadTimer = null;

    function rebuildGagalInsertPersediaanData() {
        ensureGenRecalcDataShape();

        var prevGagalIns = (genRecalcData.gagal_insert_persediaan || []).slice();
        var out = [];
        var insertFail = { GAGAL: 1 };
        var produksiFail = { GAGAL: 1, TIDAK_COCOK: 1 };

        function pushGagalInsert(fase, aksi, it) {
            if (!it || typeof it !== 'object') return;
            var idSumber = it.id_pembelian || it.id_produksi_bahan || it.id_unit_produk || it.id_pecah_satuan || '';
            var idTarget = it.id_persediaan || it.id_persediaan_sumber || '';
            var jumlah = it.jumlah_pembelian || it.jumlah_bahan || it.jumlah_produksi || it.jumlah_pecah || '';
            out.push({
                fase: fase || '',
                aksi: aksi || '',
                tabel: it.tabel || '',
                id_sumber: idSumber,
                id_target: idTarget,
                namabarang: it.namabarang || '',
                satuan: it.satuan || '',
                hpp: it.hpp || '',
                spop: it.spop || '',
                jumlah: jumlah,
                keterangan: it.keterangan || ''
            });
        }

        (genRecalcData.pembelian || []).forEach(function(it) {
            if (insertFail[String(it.aksi || '').toUpperCase()]) {
                pushGagalInsert('pembelian', it.aksi, it);
            }
        });
        (genRecalcData.unit_produk || []).forEach(function(it) {
            if (insertFail[String(it.aksi || '').toUpperCase()]) {
                pushGagalInsert('unit_produk', it.aksi, it);
            }
        });
        (genRecalcData.produksi || []).forEach(function(it) {
            if (produksiFail[String(it.aksi || '').toUpperCase()]) {
                pushGagalInsert('produksi', it.aksi, it);
            }
        });
        (genRecalcData.pecah_satuan || []).forEach(function(it) {
            if (insertFail[String(it.aksi || '').toUpperCase()]) {
                pushGagalInsert('pecah_satuan', it.aksi, it);
            }
        });

        genRecalcData.gagal_insert_persediaan = out.length > 0 ? out : (prevGagalIns.length > 0 ? prevGagalIns : out);
        return genRecalcData.gagal_insert_persediaan;
    }

    function toggleGenRecalcGagalPersediaanWrap() {
        var n = (genRecalcData.gagal_insert_persediaan || []).length;
        $('#gen-count-gagal-persediaan').text(n);
        if (n > 0) {
            $('#gen-recalc-gagal-persediaan-wrap').removeClass('d-none');
            $('#gen-recalc-gagal-persediaan-intro').html(
                'Ditemukan <strong class="text-danger">' + n + '</strong> record gagal memasukan ke persediaan. '
                + 'Periksa kolom <strong>Masalah / Error</strong> — misalnya uuid_persediaan tidak cocok, '
                + 'uraian/satuan kosong, sudah ada di persediaan, atau error database saat insert.'
            );
        } else {
            $('#gen-recalc-gagal-persediaan-wrap').addClass('d-none');
        }
    }

    function toggleGenRecalcPhaseProduksi() {
        var has = (genRecalcData.unit_produk || []).length > 0
            || (genRecalcData.unit_produk_update || []).length > 0
            || (genRecalcData.produksi || []).length > 0
            || (genRecalcData.produksi_update || []).length > 0;
        if (has) {
            $('#gen-recalc-phase-produksi').removeClass('d-none');
        }
    }

    function toggleGenRecalcPhasePenjualan() {
        var has = (genRecalcData.penjualan || []).length > 0
            || (genRecalcData.penjualan_update || []).length > 0;
        if (has) {
            $('#gen-recalc-phase-penjualan').removeClass('d-none');
        }
    }

    function mergeExtraResultTablesIntoGenRecalcData(payload) {
        if (!payload || typeof payload !== 'object') {
            return;
        }
        ensureGenRecalcDataShape();
        ['pembelian_spop_multi', 'pembelian_spop_single', 'penjualan_berhasil', 'penjualan_gagal', 'penjualan_uuid_orphan'].forEach(function(k) {
            if (payload[k] && Array.isArray(payload[k])) {
                genRecalcData[k] = payload[k];
            }
        });
        if (payload.pembelian_spop_multi_totals) {
            genRecalcExtraMeta.pembelian_spop_multi_totals = payload.pembelian_spop_multi_totals;
        }
        if (payload.pembelian_spop_single_totals) {
            genRecalcExtraMeta.pembelian_spop_single_totals = payload.pembelian_spop_single_totals;
        }
        if (payload.pembelian_spop_multi_grup_count !== undefined) {
            genRecalcExtraMeta.pembelian_spop_multi_grup_count = parseInt(payload.pembelian_spop_multi_grup_count, 10) || 0;
        }
        if (payload.penjualan_berhasil_totals) {
            genRecalcExtraMeta.penjualan_berhasil_totals = payload.penjualan_berhasil_totals;
        }
        if (payload.penjualan_gagal_totals) {
            genRecalcExtraMeta.penjualan_gagal_totals = payload.penjualan_gagal_totals;
        }
        if (payload.penjualan_uuid_orphan_totals) {
            genRecalcExtraMeta.penjualan_uuid_orphan_totals = payload.penjualan_uuid_orphan_totals;
        }
        if (payload.penjualan_uuid_orphan_count !== undefined) {
            genRecalcExtraMeta.penjualan_uuid_orphan_count = parseInt(payload.penjualan_uuid_orphan_count, 10) || 0;
        }
    }

    function toggleGenRecalcExtraWrap() {
        ensureGenRecalcDataShape();
        var nMulti = genRecalcExtraMeta.pembelian_spop_multi_grup_count || 0;
        var nSingle = (genRecalcData.pembelian_spop_single || []).length;
        var nOk = (genRecalcData.penjualan_berhasil || []).length;
        var nFail = (genRecalcData.penjualan_gagal || []).length;
        var nOrphan = genRecalcExtraMeta.penjualan_uuid_orphan_count || (genRecalcData.penjualan_uuid_orphan || []).length;
        var has = nMulti > 0 || nSingle > 0 || nOk > 0 || nFail > 0 || nOrphan > 0
            || (genRecalcData.pembelian_spop_multi || []).length > 0;
        if (has) {
            $('#gen-recalc-extra-wrap').removeClass('d-none');
        } else {
            $('#gen-recalc-extra-wrap').addClass('d-none');
        }
    }

    function destroyAllGenRecalcExtraTables() {
        GEN_RECALC_EXTRA_TABLES.forEach(destroyGenRecalcSummaryTable);
    }

    function renderGenRecalcExtraTables() {
        ensureGenRecalcDataShape();
        var psm = genRecalcData.pembelian_spop_multi || [];
        var pss = genRecalcData.pembelian_spop_single || [];
        var pjOk = genRecalcData.penjualan_berhasil || [];
        var pjFail = genRecalcData.penjualan_gagal || [];
        var pjOrphan = genRecalcData.penjualan_uuid_orphan || [];

        var spopMultiGrup = genRecalcExtraMeta.pembelian_spop_multi_grup_count || 0;
        var spopMultiDetailCount = 0;
        psm.forEach(function(r) {
            if (!r || r.row_type === 'subtotal') {
                return;
            }
            spopMultiDetailCount++;
        });
        if (!spopMultiGrup) {
            var grupSet = {};
            psm.forEach(function(r) {
                if (!r || r.row_type === 'subtotal') {
                    return;
                }
                if (r.record_grup) {
                    grupSet[r.record_grup] = 1;
                }
            });
            spopMultiGrup = Object.keys(grupSet).length;
        }

        $('#gen-count-pembelian-spop-multi').text(spopMultiGrup);
        $('#gen-count-pembelian-spop-single').text(pss.length);
        $('#gen-count-penjualan-berhasil').text(pjOk.length);
        $('#gen-count-penjualan-gagal').text(pjFail.length);
        $('#gen-count-penjualan-uuid-orphan').text(
            genRecalcExtraMeta.penjualan_uuid_orphan_count || pjOrphan.length
        );
        $('#gen-label-pembelian-spop-multi').text(
            spopMultiGrup > 0
                ? '(' + spopMultiDetailCount + ' baris detail + ' + spopMultiGrup + ' baris subtotal SPOP)'
                : ''
        );
        toggleGenRecalcExtraWrap();

        var spopKeys = GEN_RECALC_PEMBELIAN_SPOP_KEYS;
        var psmTotals = resolveGenRecalcSummaryTotals(psm, spopKeys, genRecalcExtraMeta.pembelian_spop_multi_totals, inferGenRecalcSumKeysFromObjectKeys(spopKeys, psm));
        var pssTotals = resolveGenRecalcSummaryTotals(pss, spopKeys, genRecalcExtraMeta.pembelian_spop_single_totals, inferGenRecalcSumKeysFromObjectKeys(spopKeys, pss));
        var pjOkKeys = GEN_RECALC_PENJUALAN_OK_KEYS;
        var pjFailKeys = GEN_RECALC_PENJUALAN_FAIL_KEYS;
        var pjOrphanKeys = GEN_RECALC_PENJUALAN_ORPHAN_KEYS;
        var pjOkTotals = resolveGenRecalcSummaryTotals(pjOk, pjOkKeys, genRecalcExtraMeta.penjualan_berhasil_totals, inferGenRecalcSumKeysFromObjectKeys(pjOkKeys, pjOk));
        var pjFailTotals = resolveGenRecalcSummaryTotals(pjFail, pjFailKeys, genRecalcExtraMeta.penjualan_gagal_totals, inferGenRecalcSumKeysFromObjectKeys(pjFailKeys, pjFail));
        var pjOrphanTotals = resolveGenRecalcSummaryTotals(pjOrphan, pjOrphanKeys, genRecalcExtraMeta.penjualan_uuid_orphan_totals, inferGenRecalcSumKeysFromObjectKeys(pjOrphanKeys, pjOrphan));

        upsertGenRecalcSummaryTable('#tbl-gen-recalc-pembelian-spop-multi', psm.map(function(r) {
            return genRecalcSummaryRowPack(r, spopKeys);
        }), 7, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-recalc-pembelian-spop-multi', spopKeys, psm, psmTotals), true, spopKeys.length);
        upsertGenRecalcSummaryTable('#tbl-gen-recalc-pembelian-spop-single', pss.map(function(r) {
            return genRecalcSummaryRowPack(r, spopKeys);
        }), 2, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-recalc-pembelian-spop-single', spopKeys, pss, pssTotals), true, spopKeys.length);
        upsertGenRecalcSummaryTable('#tbl-gen-recalc-penjualan-berhasil', pjOk.map(function(r) {
            return genRecalcSummaryRowPack(r, pjOkKeys);
        }), 2, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-recalc-penjualan-berhasil', pjOkKeys, pjOk, pjOkTotals), true, pjOkKeys.length);
        upsertGenRecalcSummaryTable('#tbl-gen-recalc-penjualan-gagal', pjFail.map(function(r) {
            return genRecalcSummaryRowPack(r, pjFailKeys);
        }), 2, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-recalc-penjualan-gagal', pjFailKeys, pjFail, pjFailTotals), true, pjFailKeys.length);
        upsertGenRecalcSummaryTable('#tbl-gen-recalc-penjualan-uuid-orphan', pjOrphan.map(function(r) {
            return genRecalcSummaryRowPack(r, pjOrphanKeys);
        }), 2, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-recalc-penjualan-uuid-orphan', pjOrphanKeys, pjOrphan, pjOrphanTotals), true, pjOrphanKeys.length);
    }

    function scheduleLoadGenRecalcExtraTablesFromServer(bulanKey) {
        if (!bulanKey || !userCanGeneratePersediaan || !urlGenRecalcExtraTables) {
            return;
        }
        if (genRecalcExtraLoadTimer) {
            clearTimeout(genRecalcExtraLoadTimer);
        }
        genRecalcExtraLoadTimer = setTimeout(function() {
            loadGenRecalcExtraTablesFromServer(bulanKey);
        }, 350);
    }

    function loadGenRecalcExtraTablesFromServer(bulanKey) {
        if (!bulanKey || !userCanGeneratePersediaan || !urlGenRecalcExtraTables) {
            return;
        }
        ensureGenRecalcDataShape();
        var fd = new FormData();
        fd.append('bulan', bulanKey);
        fd.append('items_pembelian', JSON.stringify(genRecalcData.pembelian || []));
        fd.append('items_pembelian_update', JSON.stringify(genRecalcData.pembelian_update || []));
        fd.append('items_pembelian_baru', JSON.stringify(genRecalcData.pembelian_baru || []));
        fd.append('items_penjualan', JSON.stringify(genRecalcData.penjualan || []));
        fd.append('items_penjualan_update', JSON.stringify(genRecalcData.penjualan_update || []));
        fetch(urlGenRecalcExtraTables, {
            method: 'POST',
            body: fd,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res && res.ok) {
                mergeExtraResultTablesIntoGenRecalcData(res);
                renderGenRecalcExtraTables();
                saveGenRecalcResultToStorage(bulanKey);
                setTimeout(adjustGenRecalcDataTables, 120);
            }
        })
        .catch(function(err) {
            console.warn('GenRecalc extra tables:', err);
        });
    }

    function rebuildGagalGenerateRecalculateData() {
        ensureGenRecalcDataShape();

        var prevGagal = (genRecalcData.gagal_generate_recalculate || []).slice();
        var out = [];
        var verifikasiGagal = { BEDA: 1, TIDAK_ADA_TARGET: 1, TARGET_EKSTRA: 1 };
        var phaseFail = { GAGAL: 1, TIDAK_COCOK: 1 };

        function pushGagal(fase, aksi, it) {
            if (!it || typeof it !== 'object') return;
            var idSumber = it.id_pembelian || it.id_penjualan || it.id_produksi_bahan || it.id_unit_produk || it.id_pecah_satuan || it.id_sumber || '';
            var idTarget = it.id_persediaan || it.id_target || it.id_persediaan_sumber || '';
            var jumlah = it.jumlah_pembelian || it.jumlah_penjualan || it.jumlah_bahan || it.jumlah_produksi || it.jumlah_pecah || '';
            out.push({
                fase: fase || '',
                aksi: aksi || '',
                tabel: it.tabel || '',
                id_sumber: idSumber,
                id_target: idTarget,
                namabarang: it.namabarang || '',
                satuan: it.satuan || '',
                hpp: it.hpp || '',
                spop: it.spop || '',
                jumlah: jumlah,
                keterangan: it.keterangan || ''
            });
        }

        (genRecalcData.generate_masalah || []).forEach(function(it) {
            pushGagal(it.fase || 'generate', it.status || 'MASALAH', it);
        });
        (genRecalcData.generate_verifikasi || []).forEach(function(it) {
            var st = String(it.status || '').toUpperCase();
            if (verifikasiGagal[st]) {
                pushGagal('generate_verifikasi', st, it);
            }
        });
        (genRecalcData.pembelian || []).forEach(function(it) {
            if (phaseFail[String(it.aksi || '').toUpperCase()]) {
                pushGagal('pembelian', it.aksi, it);
            }
        });
        (genRecalcData.penjualan || []).forEach(function(it) {
            if (phaseFail[String(it.aksi || '').toUpperCase()]) {
                pushGagal('penjualan', it.aksi, it);
            }
        });
        (genRecalcData.unit_produk || []).forEach(function(it) {
            if (phaseFail[String(it.aksi || '').toUpperCase()]) {
                pushGagal('unit_produk', it.aksi, it);
            }
        });
        (genRecalcData.produksi || []).forEach(function(it) {
            if (phaseFail[String(it.aksi || '').toUpperCase()]) {
                pushGagal('produksi', it.aksi, it);
            }
        });
        (genRecalcData.pecah_satuan || []).forEach(function(it) {
            if (phaseFail[String(it.aksi || '').toUpperCase()]) {
                pushGagal('pecah_satuan', it.aksi, it);
            }
        });

        genRecalcData.gagal_generate_recalculate = out.length > 0 ? out : (prevGagal.length > 0 ? prevGagal : out);
        return genRecalcData.gagal_generate_recalculate;
    }

    function toggleGenRecalcGagalWrap() {
        var n = (genRecalcData.gagal_generate_recalculate || []).length;
        $('#gen-count-gagal').text(n);
        if (n > 0) {
            $('#gen-recalc-gagal-wrap').removeClass('d-none');
            $('#gen-recalc-gagal-intro').html(
                'Ditemukan <strong class="text-danger">' + n + '</strong> record gagal. '
                + 'Untuk pembelian: biasanya gagal karena <em>uraian/satuan kosong</em>, '
                + '<em>sudah ada di persediaan</em> (tidak di-insert ulang), atau <em>error database</em> saat insert. '
                + 'Gunakan tombol <strong>Cek</strong> untuk memeriksa dan menyimpan manual ke tabel persediaan.'
            );
        } else {
            $('#gen-recalc-gagal-wrap').addClass('d-none');
        }
    }

    var gagalCekPersediaanState = {
        meta: null,
        fields: null,
        bulan: '',
        editMode: false,
        dt: null
    };

    function resetGagalCekPersediaanModal() {
        gagalCekPersediaanState.meta = null;
        gagalCekPersediaanState.fields = null;
        gagalCekPersediaanState.bulan = '';
        gagalCekPersediaanState.editMode = false;
        $('#gagal-cek-persediaan-alert').empty();
        $('#gagal-cek-persediaan-meta').text('Memuat data...');
        $('#gagal-cek-persediaan-loading').addClass('d-none');
        $('#gagal-cek-persediaan-view').removeClass('d-none');
        $('#gagal-cek-persediaan-edit').addClass('d-none');
        $('#btn-gagal-cek-persediaan-simpan').addClass('d-none').prop('disabled', false);
        $('#form-gagal-cek-persediaan-edit').empty();
        if (gagalCekPersediaanState.dt && $.fn.DataTable.isDataTable('#tbl-gagal-cek-persediaan-fields')) {
            gagalCekPersediaanState.dt.destroy();
            gagalCekPersediaanState.dt = null;
        }
        $('#gagal-cek-persediaan-tbody').empty();
    }

    function renderGagalCekPersediaanAlert(tanggalCheck, bulanLabel) {
        var $box = $('#gagal-cek-persediaan-alert');
        $box.empty();
        if (!tanggalCheck) {
            return;
        }
        var cls = tanggalCheck.ok ? 'alert-success' : 'alert-warning';
        var icon = tanggalCheck.ok ? 'fa-check-circle' : 'fa-exclamation-triangle';
        $box.html(
            '<div class="alert ' + cls + ' py-2 mb-0 small">'
            + '<i class="fas ' + icon + '"></i> '
            + escapeHtmlGen(tanggalCheck.message || '')
            + ' — bulan target: <strong>' + escapeHtmlGen(bulanLabel || '') + '</strong>'
            + '</div>'
        );
    }

    function renderGagalCekPersediaanViewTable(rows) {
        if (gagalCekPersediaanState.dt && $.fn.DataTable.isDataTable('#tbl-gagal-cek-persediaan-fields')) {
            gagalCekPersediaanState.dt.destroy();
            gagalCekPersediaanState.dt = null;
        }

        var dtRows = (rows || []).map(function(r) {
            var isId = String(r.field || '').toLowerCase() === 'id';
            var aksi = isId
                ? '<button type="button" class="btn btn-xs btn-warning btn-gagal-cek-ubah" title="Ubah semua field"><i class="fas fa-edit"></i> Ubah</button>'
                : '';
            return [
                r.no,
                '<span class="gagal-cek-field-name">' + escapeHtmlGen(r.field) + '</span>',
                '<span class="gagal-cek-field-val">' + escapeHtmlGen(r.nilai) + '</span>',
                aksi
            ];
        });

        if ($.fn.DataTable) {
            gagalCekPersediaanState.dt = $('#tbl-gagal-cek-persediaan-fields').DataTable({
                data: dtRows,
                paging: false,
                searching: true,
                ordering: false,
                info: false,
                autoWidth: false,
                language: genRecalcDtLang,
                columnDefs: [
                    { targets: 0, className: 'text-center', width: '48px' },
                    { targets: 1, className: 'gagal-cek-field-name' },
                    { targets: 2, className: 'gagal-cek-field-val' },
                    { targets: 3, className: 'text-center', orderable: false, width: '88px' }
                ]
            });
        } else {
            var html = '';
            (rows || []).forEach(function(r) {
                var isId = String(r.field || '').toLowerCase() === 'id';
                var aksi = isId
                    ? '<button type="button" class="btn btn-xs btn-warning btn-gagal-cek-ubah"><i class="fas fa-edit"></i> Ubah</button>'
                    : '';
                html += '<tr><td class="text-center">' + escapeHtmlGen(r.no) + '</td>'
                    + '<td class="gagal-cek-field-name">' + escapeHtmlGen(r.field) + '</td>'
                    + '<td class="gagal-cek-field-val">' + escapeHtmlGen(r.nilai) + '</td>'
                    + '<td class="text-center">' + aksi + '</td></tr>';
            });
            $('#gagal-cek-persediaan-tbody').html(html);
        }
    }

    function enterGagalCekPersediaanEditMode() {
        if (!gagalCekPersediaanState.fields) {
            return;
        }
        gagalCekPersediaanState.editMode = true;
        $('#gagal-cek-persediaan-view').addClass('d-none');
        $('#gagal-cek-persediaan-edit').removeClass('d-none');

        var html = '';
        Object.keys(gagalCekPersediaanState.fields).forEach(function(key) {
            var val = gagalCekPersediaanState.fields[key];
            if (val === null || val === undefined) {
                val = '';
            }
            html += '<div class="form-group col-md-6">'
                + '<label>' + escapeHtmlGen(key) + '</label>'
                + '<input type="text" class="form-control form-control-sm gagal-cek-field-input" data-field="' + escapeHtmlGen(key) + '" value="' + escapeHtmlGen(val) + '">'
                + '</div>';
        });
        $('#form-gagal-cek-persediaan-edit').html('<div class="row">' + html + '</div>');

        var tanggalCheck = persediaanGenRecalcValidateTanggalClient(
            gagalCekPersediaanState.fields.tanggal_beli || '',
            gagalCekPersediaanState.bulan
        );
        renderGagalCekPersediaanAlert(tanggalCheck, gagalCekPersediaanState.bulanLabel || gagalCekPersediaanState.bulan);
        $('#btn-gagal-cek-persediaan-simpan')
            .removeClass('d-none')
            .prop('disabled', !tanggalCheck.ok);
    }

    function persediaanGenRecalcValidateTanggalClient(tanggalBeli, bulanKey) {
        if (!bulanKey || !/^\d{4}-\d{2}$/.test(bulanKey)) {
            return { ok: false, message: 'Bulan target tidak valid.' };
        }
        var tb = String(tanggalBeli || '').trim();
        if (!tb) {
            return { ok: false, message: 'tanggal_beli wajib diisi.' };
        }
        var ts = Date.parse(tb.replace(' ', 'T'));
        if (isNaN(ts)) {
            ts = Date.parse(tb);
        }
        if (isNaN(ts)) {
            return { ok: false, message: 'Format tanggal_beli tidak valid.' };
        }
        var d = new Date(ts);
        var ym = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
        if (ym !== bulanKey) {
            var parts = bulanKey.split('-');
            return {
                ok: false,
                message: 'tanggal_beli harus pada bulan ' + parts[1] + '/' + parts[0]
                    + ' (saat ini: ' + String(d.getMonth() + 1).padStart(2, '0') + '/' + d.getFullYear() + ')'
            };
        }
        return { ok: true, message: 'Tanggal sesuai bulan target.' };
    }

    function collectGagalCekPersediaanFieldsFromForm() {
        var out = {};
        if (!gagalCekPersediaanState.fields) {
            return out;
        }
        Object.keys(gagalCekPersediaanState.fields).forEach(function(key) {
            out[key] = gagalCekPersediaanState.fields[key];
        });
        $('#form-gagal-cek-persediaan-edit .gagal-cek-field-input').each(function() {
            var key = $(this).attr('data-field');
            if (key) {
                out[key] = $(this).val();
            }
        });
        return out;
    }

    function openGagalCekPersediaanModal(gagalIdx) {
        var item = (genRecalcData.gagal_generate_recalculate || [])[gagalIdx];
        if (!item) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Data gagal tidak ditemukan.' });
            return;
        }
        var bulanKey = getBulanTargetGenerate();
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan target Generate & Recalculate terlebih dahulu.' });
            return;
        }

        resetGagalCekPersediaanModal();
        gagalCekPersediaanState.bulan = bulanKey;
        $('#modalGagalCekPersediaanLabel').html(
            '<i class="fas fa-clipboard-check"></i> Cek ke Persediaan — '
            + escapeHtmlGen(item.namabarang || item.id_sumber || ('Baris ' + (gagalIdx + 1)))
        );
        $('#modal-gagal-cek-persediaan').modal('show');
        $('#gagal-cek-persediaan-loading').removeClass('d-none');
        $('#gagal-cek-persediaan-meta').html(
            'Fase: <strong>' + escapeHtmlGen(item.fase || '') + '</strong>, '
            + 'ID Sumber: <strong>' + escapeHtmlGen(item.id_sumber || '') + '</strong>, '
            + 'Bulan target: <strong>' + escapeHtmlGen(bulanKey) + '</strong>'
        );

        var fd = new FormData();
        fd.append('bulan', bulanKey);
        fd.append('fase', item.fase || '');
        fd.append('aksi', item.aksi || '');
        fd.append('tabel', item.tabel || '');
        fd.append('id_sumber', item.id_sumber || '');
        fd.append('id_target', item.id_target || '');
        fd.append('namabarang', item.namabarang || '');
        fd.append('satuan', item.satuan || '');
        fd.append('hpp', item.hpp || '');
        fd.append('spop', item.spop || '');
        fd.append('jumlah', item.jumlah || '');
        fd.append('keterangan', item.keterangan || '');

        fetch(urlGenRecalcGagalPreviewPersediaan, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                $('#gagal-cek-persediaan-loading').addClass('d-none');
                if (!data || !data.ok) {
                    $('#gagal-cek-persediaan-alert').html(
                        '<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen((data && data.message) ? data.message : 'Gagal memuat preview.') + '</div>'
                    );
                    return;
                }
                gagalCekPersediaanState.fields = data.fields || {};
                gagalCekPersediaanState.meta = data.meta || {};
                gagalCekPersediaanState.bulanLabel = data.bulan_label || bulanKey;
                renderGagalCekPersediaanAlert(data.tanggal_check, data.bulan_label);
                renderGagalCekPersediaanViewTable(data.rows || []);
            })
            .catch(function() {
                $('#gagal-cek-persediaan-loading').addClass('d-none');
                $('#gagal-cek-persediaan-alert').html(
                    '<div class="alert alert-danger py-2 mb-0">Terjadi kesalahan koneksi saat memuat preview.</div>'
                );
            });
    }

    function removeGagalRowAfterManualInsert(meta) {
        if (!meta) {
            return;
        }
        var fase = String(meta.fase || '').toLowerCase();
        var idSumber = String(meta.id_sumber || '');
        var failActs = { GAGAL: 1, TIDAK_COCOK: 1, MASALAH: 1, BEDA: 1, TIDAK_ADA_TARGET: 1, TARGET_EKSTRA: 1 };

        function matchId(it) {
            var id = String(it.id_pembelian || it.id_penjualan || it.id_produksi_bahan || it.id_unit_produk || it.id_pecah_satuan || it.id_sumber || it.id || '');
            return id === idSumber || (idSumber.indexOf(',') >= 0 && idSumber.split(',').indexOf(id) >= 0);
        }

        function filterPhase(arr, statusField) {
            return (arr || []).filter(function(it) {
                var st = String(it[statusField] || it.aksi || '').toUpperCase();
                if (!failActs[st]) {
                    return true;
                }
                return !matchId(it);
            });
        }

        if (fase === 'generate' || fase === 'generate_verifikasi') {
            genRecalcData.generate_masalah = filterPhase(genRecalcData.generate_masalah, 'status');
            genRecalcData.generate_verifikasi = filterPhase(genRecalcData.generate_verifikasi, 'status');
        } else if (genRecalcData[fase]) {
            genRecalcData[fase] = filterPhase(genRecalcData[fase], 'aksi');
        }

        rebuildGagalGenerateRecalculateData();
        renderGenRecalcDataTables();
        saveGenRecalcResultToStorage(getBulanTargetGenerate());
    }

    function saveGagalCekPersediaanManual() {
        if (!gagalCekPersediaanState.fields || !gagalCekPersediaanState.bulan) {
            return;
        }
        var fields = collectGagalCekPersediaanFieldsFromForm();
        var tanggalCheck = persediaanGenRecalcValidateTanggalClient(fields.tanggal_beli || '', gagalCekPersediaanState.bulan);
        if (!tanggalCheck.ok) {
            Swal.fire({ icon: 'warning', title: 'Tanggal tidak sesuai', text: tanggalCheck.message });
            return;
        }

        var namaBarang = fields.namabarang || (gagalCekPersediaanState.meta && gagalCekPersediaanState.meta.id_sumber) || '';
        Swal.fire({
            icon: 'question',
            title: 'Konfirmasi',
            html: 'Anda yakin akan menyimpan ke persediaan?<br/><br/>'
                + '<strong>' + escapeHtmlGen(namaBarang) + '</strong><br/>'
                + '<span class="text-muted small">Bulan target: ' + escapeHtmlGen(gagalCekPersediaanState.bulanLabel || gagalCekPersediaanState.bulan) + '</span>',
            showCancelButton: true,
            confirmButtonText: 'Ya, simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#28a745'
        }).then(function(confirmRes) {
            if (!confirmRes || !confirmRes.isConfirmed) {
                return;
            }
            executeGagalCekPersediaanSave(fields);
        });
    }

    function executeGagalCekPersediaanSave(fields) {
        var $btn = $('#btn-gagal-cek-persediaan-simpan');
        $btn.prop('disabled', true);
        var fd = new FormData();
        fd.append('bulan', gagalCekPersediaanState.bulan);
        fd.append('fields', JSON.stringify(fields));
        fd.append('meta', JSON.stringify(gagalCekPersediaanState.meta || {}));

        fetch(urlGenRecalcGagalSavePersediaan, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                $btn.prop('disabled', false);
                if (!data || !data.ok) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: (data && data.message) ? data.message : 'Gagal menyimpan ke persediaan.'
                    });
                    return;
                }
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: data.message || 'Data berhasil disimpan ke tabel persediaan.',
                    timer: 2500,
                    showConfirmButton: true
                });
                removeGagalRowAfterManualInsert(gagalCekPersediaanState.meta);
                $('#modal-gagal-cek-persediaan').modal('hide');
                refreshPersediaanAfterCompareInsert();
                loadGenRecalcSummaryTablesFromServer(getBulanTargetGenerate());
            })
            .catch(function() {
                $btn.prop('disabled', false);
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan koneksi.' });
            });
    }

    $(document).on('click', '.btn-gagal-cek-persediaan', function(e) {
        e.preventDefault();
        var idx = parseInt($(this).attr('data-gagal-idx'), 10);
        if (isNaN(idx)) {
            return;
        }
        openGagalCekPersediaanModal(idx);
    });

    $(document).on('click', '.btn-gagal-cek-ubah', function(e) {
        e.preventDefault();
        enterGagalCekPersediaanEditMode();
    });

    $(document).on('input change', '#form-gagal-cek-persediaan-edit .gagal-cek-field-input', function() {
        if (!gagalCekPersediaanState.editMode) {
            return;
        }
        var fields = collectGagalCekPersediaanFieldsFromForm();
        var tanggalCheck = persediaanGenRecalcValidateTanggalClient(fields.tanggal_beli || '', gagalCekPersediaanState.bulan);
        renderGagalCekPersediaanAlert(tanggalCheck, gagalCekPersediaanState.bulanLabel || gagalCekPersediaanState.bulan);
        $('#btn-gagal-cek-persediaan-simpan').prop('disabled', !tanggalCheck.ok);
    });

    $('#btn-gagal-cek-persediaan-simpan').on('click', function() {
        saveGagalCekPersediaanManual();
    });

    $('#modal-gagal-cek-persediaan').on('hidden.bs.modal', function() {
        resetGagalCekPersediaanModal();
    });

    function ensureGenRecalcDataShape() {
        if (!genRecalcData || typeof genRecalcData !== 'object') {
            genRecalcData = createEmptyGenRecalcData();
            return;
        }
        var empty = createEmptyGenRecalcData();
        Object.keys(empty).forEach(function(k) {
            if (!Array.isArray(genRecalcData[k])) {
                genRecalcData[k] = [];
            }
        });
    }

    var genRecalcData = createEmptyGenRecalcData();
    var genRecalcSummaryHtml = '';
    var genRecalcStoragePrefix = 'genRecalcResult_';
    var genRecalcV2ProsesReady = false;
    var genProsesLastLoadedBulan = null;
    var genProsesPembelianLastLoadedBulan = null;
    var genProsesProduksiLastLoadedBulan = null;
    var genProsesPecahSatuanLastLoadedBulan = null;
    var genProsesPenjualanLastLoadedBulan = null;
    var genProsesPersediaanFullLastLoadedBulan = null;
    var genRecalcDt = {};
    var genRecalcFcStore = {};
    var genRecalcTableTemplates = {};
    var genRecalcTableTplInited = false;
    var GEN_RECALC_TABLE_SELECTORS = [
        '#tbl-gen-recalc-persediaan-all',
        '#tbl-gen-recalc-generate-update',
        '#tbl-gen-recalc-generate-insert',
        '#tbl-gen-recalc-verifikasi',
        '#tbl-gen-recalc-masalah',
        '#tbl-gen-recalc-pembelian',
        '#tbl-gen-recalc-pembelian-update',
        '#tbl-gen-recalc-pembelian-baru',
        '#tbl-gen-recalc-unit-produk',
        '#tbl-gen-recalc-unit-produk-update',
        '#tbl-gen-recalc-penjualan',
        '#tbl-gen-recalc-penjualan-update',
        '#tbl-gen-recalc-produksi',
        '#tbl-gen-recalc-produksi-update',
        '#tbl-gen-recalc-pecah-satuan',
        '#tbl-gen-recalc-pecah-satuan-update',
        '#tbl-gen-recalc-gagal',
        '#tbl-gen-recalc-gagal-persediaan'
    ];
    var GEN_RECALC_EXTRA_TABLES = [
        '#tbl-gen-recalc-pembelian-spop-multi',
        '#tbl-gen-recalc-pembelian-spop-single',
        '#tbl-gen-recalc-penjualan-berhasil',
        '#tbl-gen-recalc-penjualan-gagal',
        '#tbl-gen-recalc-penjualan-uuid-orphan'
    ];
    var GEN_RECALC_PEMBELIAN_SPOP_KEYS = ['no', 'status_persediaan', 'id_pembelian', 'uraian', 'satuan', 'harga_satuan', 'jumlah', 'spop', 'tgl_po', 'record_grup', 'keterangan_baris'];
    var GEN_RECALC_PENJUALAN_OK_KEYS = ['no', 'status_persediaan', 'id_penjualan', 'nama_barang', 'satuan', 'harga_satuan', 'spop', 'uuid_persediaan', 'unit', 'jumlah', 'tgl_jual', 'id_persediaan', 'penjualan_lama', 'penjualan_baru', 'total_10', 'keterangan'];
    var GEN_RECALC_PENJUALAN_FAIL_KEYS = ['no', 'status_persediaan', 'id_penjualan', 'nama_barang', 'satuan', 'harga_satuan', 'spop', 'uuid_persediaan', 'unit', 'jumlah', 'tgl_jual', 'aksi_proses', 'keterangan'];
    var GEN_RECALC_PENJUALAN_ORPHAN_KEYS = ['no', 'status_referensi', 'id_penjualan', 'nama_barang', 'satuan', 'harga_satuan', 'spop', 'uuid_persediaan', 'unit', 'jumlah', 'tgl_jual', 'ada_di_pembelian', 'ada_di_persediaan', 'keterangan'];
    var genRecalcDtLang = {
        emptyTable: 'Belum ada data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
        infoFiltered: '(disaring dari _MAX_ total data)',
        lengthMenu: 'Tampilkan _MENU_ data',
        search: 'Cari:',
        zeroRecords: 'Tidak ada data yang cocok',
        paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
    };

    function escapeHtmlGen(s) {
        if (s == null) return '';
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function htmlGenRecalcPembelianSummaryLine(s) {
        s = s || {};
        var dbRows = parseInt(s.pembelian_db_rows, 10);
        if (isNaN(dbRows) || dbRows <= 0) {
            dbRows = parseInt(s.total_pembelian, 10) || 0;
        }
        var queueItems = parseInt(s.total_pembelian, 10) || 0;
        var merged = parseInt(s.pembelian_merged_rows, 10) || 0;
        var skipped = parseInt(s.pembelian_skipped_jumlah_nol, 10) || 0;
        var html = 'Pembelian tbl_pembelian: <strong>' + dbRows + '</strong> record (jumlah &gt; 0)';
        if (merged > 0) {
            html += ' → diproses <strong>' + queueItems + '</strong> batch (gabung SPOP+uraian: ' + merged + ' record dijumlahkan)';
        } else if (queueItems !== dbRows) {
            html += ' → diproses <strong>' + queueItems + '</strong> batch';
        } else {
            html += ' → diproses <strong>' + queueItems + '</strong> batch (per record)';
        }
        if (skipped > 0) {
            html += ', lewati jumlah 0: <strong>' + skipped + '</strong>';
        }
        html += '<br/><span class="text-muted small">Jika halaman list pembelian menampilkan lebih banyak baris (mis. 169), itu termasuk <strong>baris subtotal SPOP</strong> (background kuning) — bukan record database tambahan.</span>';
        html += '<br/>Update beli ke persediaan: <strong>' + (s.pembelian_update || 0) + '</strong>, '
            + 'Insert baru: <strong>' + (s.pembelian_insert || 0) + '</strong>';
        if (s.pembelian_gagal) {
            html += ', Gagal: <strong class="text-danger">' + s.pembelian_gagal + '</strong>';
        }
        return html;
    }

    function peekGenRecalcStoragePayload(bulanKey) {
        if (!bulanKey) {
            return null;
        }
        try {
            var raw = sessionStorage.getItem(genRecalcStoragePrefix + bulanKey);
            if (!raw) {
                return null;
            }
            var parsed = JSON.parse(raw);
            return (parsed && parsed.data) ? parsed : null;
        } catch (ePeek) {
            return null;
        }
    }

    function countGenRecalcGagalRows(data) {
        data = data || {};
        return (data.gagal_generate_recalculate || []).length;
    }

    function syncGenRecalcGagalSnapshotToServer(bulanKey) {
        if (!bulanKey || !urlGenRecalcSyncGagalSnapshot || !userCanGeneratePersediaan) {
            return;
        }
        rebuildGagalGenerateRecalculateData();
        rebuildGagalInsertPersediaanData();
        var gagal = genRecalcData.gagal_generate_recalculate || [];
        var gagalIns = genRecalcData.gagal_insert_persediaan || [];
        if (!gagal.length && !gagalIns.length) {
            return;
        }
        var fd = new FormData();
        fd.append('bulan', bulanKey);
        fd.append('gagal_generate_recalculate', JSON.stringify(gagal));
        fd.append('gagal_insert_persediaan', JSON.stringify(gagalIns));
        fetch(urlGenRecalcSyncGagalSnapshot, { method: 'POST', body: fd, credentials: 'same-origin' }).catch(function() {});
    }

    function saveGenRecalcResultToStorage(bulanKey) {
        if (!bulanKey) return;
        try {
            sessionStorage.setItem(genRecalcStoragePrefix + bulanKey, JSON.stringify({
                bulan: bulanKey,
                summaryHtml: genRecalcSummaryHtml || '',
                data: genRecalcData,
                v2ProsesReady: !!genRecalcV2ProsesReady,
                savedAt: Date.now()
            }));
            syncGenRecalcGagalSnapshotToServer(bulanKey);
        } catch (eSave) {}
    }

    function genProsesMountHasContent() {
        return $('#gen-proses-persediaan-mount .gen-proses-persediaan-box').length > 0
            || $('#tbl-gen-copy-bulan-sebelumnya').length > 0;
    }

    function genProsesPembelianMountHasContent() {
        return $('#gen-proses-pembelian-mount .gen-proses-pembelian-box').length > 0
            || $('#tbl-gen-pembelian-barang-matched').length > 0;
    }

    function genProsesProduksiMountHasContent() {
        return $('#gen-proses-produksi-mount .gen-proses-produksi-box').length > 0;
    }

    function genProsesPecahSatuanMountHasContent() {
        return $('#gen-proses-pecah-satuan-mount .gen-proses-pecah-satuan-box').length > 0;
    }

    function genProsesPenjualanMountHasContent() {
        return $('#gen-proses-penjualan-mount .gen-proses-penjualan-box').length > 0;
    }

    function genProsesPersediaanFullMountHasContent() {
        return $('#gen-proses-persediaan-full-mount .gen-proses-persediaan-full-box').length > 0;
    }

    function isV2ProsesSummaryHtml(html) {
        html = String(html || '');
        return html.indexOf('Verifikasi &amp; copy persediaan selesai') >= 0
            || html.indexOf('Persediaan Proses Generate') >= 0
            || html.indexOf('copy persediaan &amp; proses pembelian selesai') >= 0
            || html.indexOf('proses pembelian &amp; produksi selesai') >= 0
            || html.indexOf('pembelian &amp; produksi selesai') >= 0
            || html.indexOf('pembelian, produksi') >= 0
            || html.indexOf('Proses Pembelian') >= 0
            || html.indexOf('Proses Produksi') >= 0
            || html.indexOf('Proses Penjualan') >= 0;
    }

    function updateGenProsesSummaryFromRekap(res) {
        if (!res || !res.rekap) {
            return;
        }
        if (isV2ProsesSummaryHtml(genRecalcSummaryHtml)) {
            return;
        }
        var r = res.rekap;
        var qtyOk = !!(r.qty_ok);
        var nomOk = !!(r.nominal_ok);
        var qtyIcon = qtyOk
            ? '<i class="fas fa-check-circle text-success mr-1"></i>'
            : '<i class="fas fa-times-circle text-danger mr-1"></i>';
        var nomIcon = nomOk
            ? '<i class="fas fa-check-circle text-success mr-1"></i>'
            : '<i class="fas fa-times-circle text-danger mr-1"></i>';
        var html = '<div class="gen-proses-inline-summary">'
            + '<strong class="text-success">Data persediaan proses generate</strong>'
            + (res.bulan_sumber_label ? ' — sumber <strong>' + escapeHtmlGen(res.bulan_sumber_label) + '</strong>' : '')
            + (res.bulan_target_label ? ' → target <strong>' + escapeHtmlGen(res.bulan_target_label) + '</strong>' : '')
            + '<br/><span class="' + (qtyOk ? 'text-success' : 'text-danger') + '">' + qtyIcon
            + 'Total jumlah: ' + escapeHtmlGen(r.sum_total10_sumber_fmt || '0')
            + ' = ' + escapeHtmlGen(r.sum_sa_target_fmt || '0')
            + ' = ' + escapeHtmlGen(r.sum_total10_target_fmt || '0') + '</span>'
            + '<br/><span class="' + (nomOk ? 'text-success' : 'text-danger') + '">' + nomIcon
            + 'Total nominal: ' + escapeHtmlGen(r.nom_total10_sumber_fmt || '0')
            + ' = ' + escapeHtmlGen(r.nom_sa_target_fmt || '0')
            + ' = ' + escapeHtmlGen(r.nom_total10_target_fmt || '0') + '</span>'
            + '</div>';
        $('#gen-recalc-summary').html(html);
        genRecalcSummaryHtml = html;
    }

    function maybeAutoLoadGenerateProsesPersediaanView(bulanKey, force) {
        if (!bulanKey || !urlGenerateProsesPersediaanView || !userCanGeneratePersediaan) {
            return false;
        }
        if (!force && genProsesMountHasContent() && genProsesLastLoadedBulan === bulanKey) {
            return true;
        }
        var countTarget = parseInt($('#gen-count-target').text(), 10);
        if (!force && (isNaN(countTarget) || countTarget < 1)) {
            return false;
        }
        loadGenerateProsesPersediaanView(bulanKey);
        return true;
    }

    function maybeAutoLoadGenerateProsesPembelianView(bulanKey, force) {
        if (!bulanKey || !urlGenerateProsesPembelianView || !userCanGeneratePersediaan) {
            return false;
        }
        if (!force && genProsesPembelianMountHasContent() && genProsesPembelianLastLoadedBulan === bulanKey) {
            return true;
        }
        if (!force) {
            var countTarget = parseInt($('#gen-count-target').text(), 10);
            var countPemBarang = parseInt($('#gen-count-pembelian-barang').text(), 10);
            var countPemJasa = parseInt($('#gen-count-pembelian-jasa').text(), 10);
            var hasTarget = !isNaN(countTarget) && countTarget > 0;
            var hasPembelian = (!isNaN(countPemBarang) && countPemBarang > 0)
                || (!isNaN(countPemJasa) && countPemJasa > 0);
            if (!hasTarget && !hasPembelian && !genRecalcV2ProsesReady) {
                return false;
            }
        }
        loadGenerateProsesPembelianView(bulanKey);
        return true;
    }

    function maybeAutoLoadGenerateProsesProduksiView(bulanKey, force) {
        if (!bulanKey || !urlGenerateProsesProduksiView || !userCanGeneratePersediaan) {
            return false;
        }
        if (!force && genProsesProduksiMountHasContent() && genProsesProduksiLastLoadedBulan === bulanKey) {
            return true;
        }
        if (!force) {
            var countTarget = parseInt($('#gen-count-target').text(), 10);
            var countUnit = parseInt($('#gen-count-unit-produk').text(), 10);
            var hasTarget = !isNaN(countTarget) && countTarget > 0;
            var hasProduksi = !isNaN(countUnit) && countUnit > 0;
            if (!hasTarget && !hasProduksi && !genRecalcV2ProsesReady) {
                return false;
            }
        }
        loadGenerateProsesProduksiView(bulanKey);
        return true;
    }

    function maybeAutoLoadGenerateProsesPecahSatuanView(bulanKey, force) {
        if (!bulanKey || !urlGenerateProsesPecahSatuanView || !userCanGeneratePersediaan) {
            return false;
        }
        if (!force && genProsesPecahSatuanMountHasContent() && genProsesPecahSatuanLastLoadedBulan === bulanKey) {
            return true;
        }
        if (!force) {
            var countPecah = parseInt($('#gen-count-pecah-satuan').text(), 10);
            var hasPecah = !isNaN(countPecah) && countPecah > 0;
            if (!hasPecah && !genRecalcV2ProsesReady) {
                return false;
            }
        }
        loadGenerateProsesPecahSatuanView(bulanKey);
        return true;
    }

    function maybeAutoLoadGenerateProsesPenjualanView(bulanKey, force) {
        if (!bulanKey || !urlGenerateProsesPenjualanView || !userCanGeneratePersediaan) {
            return false;
        }
        if (!force && genProsesPenjualanMountHasContent() && genProsesPenjualanLastLoadedBulan === bulanKey) {
            return true;
        }
        if (!force) {
            var countTarget = parseInt($('#gen-count-target').text(), 10);
            var countPenjualan = parseInt($('#gen-count-penjualan-bulan').text(), 10);
            var hasTarget = !isNaN(countTarget) && countTarget > 0;
            var hasPenjualan = !isNaN(countPenjualan) && countPenjualan > 0;
            if (!hasTarget && !hasPenjualan && !genRecalcV2ProsesReady) {
                return false;
            }
        }
        loadGenerateProsesPenjualanView(bulanKey);
        return true;
    }

    function maybeAutoLoadGenerateProsesPersediaanFullView(bulanKey, force) {
        if (!bulanKey || !urlGenerateProsesPersediaanFullView || !userCanGeneratePersediaan) {
            return false;
        }
        if (!force && genProsesPersediaanFullMountHasContent() && genProsesPersediaanFullLastLoadedBulan === bulanKey) {
            return true;
        }
        if (!force && !genRecalcV2ProsesReady) {
            var countTarget = parseInt($('#gen-count-target').text(), 10);
            if (isNaN(countTarget) || countTarget < 1) {
                return false;
            }
        }
        loadGenerateProsesPersediaanFullView(bulanKey);
        return true;
    }

    function restoreGenRecalcResultFromStorage(bulanKey) {
        if (!bulanKey) return false;
        try {
            var raw = sessionStorage.getItem(genRecalcStoragePrefix + bulanKey);
            if (!raw) return false;
            var parsed = JSON.parse(raw);
            if (!parsed || !parsed.data) return false;
            genRecalcData = parsed.data;
            genRecalcSummaryHtml = parsed.summaryHtml || '';
            if (genRecalcSummaryHtml) {
                $('#gen-recalc-summary').html(genRecalcSummaryHtml);
            }
            var isV2Stored = !!parsed.v2ProsesReady || isV2ProsesSummaryHtml(genRecalcSummaryHtml);
            if (isV2Stored) {
                genRecalcV2ProsesReady = true;
                loadGenerateProsesPersediaanView(bulanKey);
                loadGenerateProsesPembelianView(bulanKey);
                loadGenerateProsesProduksiView(bulanKey);
                loadGenerateProsesPecahSatuanView(bulanKey);
                loadGenerateProsesPenjualanView(bulanKey);
                loadGenerateProsesPersediaanFullView(bulanKey);
                return true;
            }
            destroyAllGenRecalcDataTables();
            renderGenRecalcDataTables();
            if ((genRecalcData.pembelian || []).length > 0 || (genRecalcData.penjualan || []).length > 0) {
                scheduleLoadGenRecalcExtraTablesFromServer(bulanKey);
            }
            if (genRecalcData.generate_verifikasi && genRecalcData.generate_verifikasi.length > 0) {
                $('#gen-recalc-phase-lanjut').addClass('d-none');
                $('#gen-recalc-summary-wrap').addClass('d-none');
            }
            setTimeout(adjustGenRecalcDataTables, 200);
            return genRecalcData.persediaan_all.length > 0
                || genRecalcData.generate_verifikasi.length > 0
                || genRecalcData.pembelian.length > 0
                || genRecalcData.unit_produk.length > 0
                || genRecalcData.penjualan.length > 0
                || genRecalcData.produksi.length > 0
                || genRecalcData.generate_update.length > 0
                || genRecalcData.generate_insert.length > 0
                || (genRecalcData.gagal_generate_recalculate || []).length > 0
                || (genRecalcData.gagal_insert_persediaan || []).length > 0;
        } catch (eRestore) {
            return false;
        }
    }

    function clearGenRecalcResultStorage(bulanKey) {
        if (!bulanKey) return;
        try {
            sessionStorage.removeItem(genRecalcStoragePrefix + bulanKey);
        } catch (eClr) {}
    }

    function resetGenRecalcTablesEmpty() {
        genRecalcData = createEmptyGenRecalcData();
        genRecalcSummaryHtml = '';
        $('#gen-recalc-summary').html('<em>Belum ada proses untuk bulan ini. Klik <strong>Generate Persediaan</strong>.</em>');
        destroyAllGenRecalcDataTables();
        // Jangan render/init DataTable kosong di awal — biarkan shell HTML apa adanya
    }

    function resetGenerateProsesMountsPlaceholder() {
        genProsesLastLoadedBulan = null;
        genProsesPembelianLastLoadedBulan = null;
        genProsesProduksiLastLoadedBulan = null;
        genProsesPecahSatuanLastLoadedBulan = null;
        genProsesPenjualanLastLoadedBulan = null;
        genProsesPersediaanFullLastLoadedBulan = null;
        genRecalcV2ProsesReady = false;
        try { destroyGenerateProsesPersediaanTables(); } catch (e1) {}
        try { destroyGenerateProsesPembelianTables(); } catch (e2) {}
        try { destroyGenerateProsesProduksiTables(); } catch (e3) {}
        try { destroyGenerateProsesPecahSatuanTables(); } catch (e3b) {}
        try { destroyGenerateProsesPenjualanTables(); } catch (e4) {}
        try { destroyGenerateProsesPersediaanFullTables(); } catch (e5) {}
        try { destroyGenVerifyDataTables(); } catch (e6) {}

        // Restore struktur UI verifikasi (jangan diganti placeholder kosong)
        if ($('#gen-proses-persediaan-mount').length) {
            $('#gen-proses-persediaan-mount').html(htmlGenVerifyPersediaanMount());
            $('#gen-copy-sumber-wrap').addClass('d-none');
            $('#gen-proses-persediaan-placeholder').removeClass('d-none');
        }
        if ($('#gen-proses-pembelian-mount').length) {
            $('#gen-proses-pembelian-mount').html(
                htmlGenVerifyPembelianTabs('barang', 'Pembelian di persediaan', 'Pembelian tidak ada di persediaan')
            );
        }
        if ($('#gen-proses-pembelian-jasa-mount').length) {
            $('#gen-proses-pembelian-jasa-mount').html(
                htmlGenVerifyPembelianTabs('jasa', 'Pembelian jasa di persediaan', 'Pembelian jasa tidak ada di persediaan')
            );
        }
        $('#gen-proses-produksi-mount').html(htmlGenVerifyProduksiMount());
        $('#gen-proses-pecah-satuan-mount').html(htmlGenVerifyPecahSatuanMount());
        $('#gen-proses-penjualan-mount').html(htmlGenVerifyPenjualanMount());
        $('#gen-proses-persediaan-full-mount').html(
            '<p class="text-muted text-center py-4 mb-0"><i class="fas fa-info-circle mr-1"></i>Verifikasi persediaan lengkap akan muncul di sini setelah semua proses selesai.</p>'
        );
    }

    // ===== Local storage hasil Generate & Recalculate (box verifikasi) =====
    var GEN_PROSES_LOCAL_PREFIX = 'genProsesVerify_v1_';
    var GEN_PROSES_LOCAL_INDEX = 'genProsesVerify_v1_index';

    function genProsesLocalKey(bulanKey) {
        return GEN_PROSES_LOCAL_PREFIX + String(bulanKey || '');
    }

    function clearAllGenProsesLocalStorage() {
        try {
            var idxRaw = localStorage.getItem(GEN_PROSES_LOCAL_INDEX);
            var keys = [];
            if (idxRaw) {
                keys = JSON.parse(idxRaw) || [];
            }
            if (!keys.length) {
                for (var i = localStorage.length - 1; i >= 0; i--) {
                    var k = localStorage.key(i);
                    if (k && k.indexOf(GEN_PROSES_LOCAL_PREFIX) === 0) {
                        keys.push(k);
                    }
                }
            }
            keys.forEach(function(k) {
                try { localStorage.removeItem(k); } catch (eR) {}
            });
            localStorage.removeItem(GEN_PROSES_LOCAL_INDEX);
        } catch (eClear) {
            console.warn('clearAllGenProsesLocalStorage:', eClear);
        }
    }

    function clearGenProsesLocalBulan(bulanKey) {
        if (!bulanKey) {
            return;
        }
        try {
            localStorage.removeItem(genProsesLocalKey(bulanKey));
            var idxRaw = localStorage.getItem(GEN_PROSES_LOCAL_INDEX);
            var keys = idxRaw ? (JSON.parse(idxRaw) || []) : [];
            var next = keys.filter(function(k) { return k !== genProsesLocalKey(bulanKey); });
            localStorage.setItem(GEN_PROSES_LOCAL_INDEX, JSON.stringify(next));
        } catch (eClrB) {}
    }

    function rememberGenProsesLocalKey(bulanKey) {
        try {
            var key = genProsesLocalKey(bulanKey);
            var idxRaw = localStorage.getItem(GEN_PROSES_LOCAL_INDEX);
            var keys = idxRaw ? (JSON.parse(idxRaw) || []) : [];
            if (keys.indexOf(key) === -1) {
                keys.push(key);
                localStorage.setItem(GEN_PROSES_LOCAL_INDEX, JSON.stringify(keys));
            }
        } catch (eIdx) {}
    }

    function readGenProsesLocalSnapshot(bulanKey) {
        if (!bulanKey) {
            return null;
        }
        try {
            var raw = localStorage.getItem(genProsesLocalKey(bulanKey));
            if (!raw) {
                return null;
            }
            var parsed = JSON.parse(raw);
            if (!parsed) {
                return null;
            }
            if (!parsed.boxes && !parsed.v2Verify) {
                return null;
            }
            if (!parsed.boxes) {
                parsed.boxes = {};
            }
            return parsed;
        } catch (eRead) {
            return null;
        }
    }

    function saveGenProsesLocalBox(bulanKey, boxKey, html) {
        if (!bulanKey || !boxKey || !html) {
            return false;
        }
        try {
            var snap = readGenProsesLocalSnapshot(bulanKey) || {
                bulan: bulanKey,
                savedAt: null,
                summaryHtml: '',
                boxes: {}
            };
            snap.boxes[boxKey] = html;
            snap.savedAt = new Date().toISOString();
            if (genRecalcSummaryHtml) {
                snap.summaryHtml = genRecalcSummaryHtml;
            }
            localStorage.setItem(genProsesLocalKey(bulanKey), JSON.stringify(snap));
            rememberGenProsesLocalKey(bulanKey);
            return true;
        } catch (eSave) {
            console.warn('saveGenProsesLocalBox quota/error:', eSave);
            return false;
        }
    }

    function saveGenProsesLocalSnapshot(bulanKey) {
        if (!bulanKey) {
            return false;
        }
        try {
            var snap = readGenProsesLocalSnapshot(bulanKey) || {
                bulan: bulanKey,
                savedAt: null,
                summaryHtml: '',
                boxes: {}
            };
            // Ambil HTML bersih dari mount jika box sudah terisi (tanpa wrapper DataTables idealnya
            // sudah tersimpan saat load AJAX; di sini backup dari DOM bila perlu)
            var map = {
                persediaan: '#gen-proses-persediaan-mount',
                pembelian: '#gen-proses-pembelian-mount',
                produksi: '#gen-proses-produksi-mount',
                pecah_satuan: '#gen-proses-pecah-satuan-mount',
                penjualan: '#gen-proses-penjualan-mount',
                persediaan_full: '#gen-proses-persediaan-full-mount'
            };
            Object.keys(map).forEach(function(boxKey) {
                if (snap.boxes[boxKey]) {
                    return;
                }
                var $m = $(map[boxKey]);
                if ($m.length && $m.find('.gen-proses-persediaan-box, .gen-proses-pembelian-box, .gen-proses-produksi-box, .gen-proses-pecah-satuan-box, .gen-proses-penjualan-box, .gen-proses-persediaan-full-box').length) {
                    // Jangan simpan DOM yang sudah di-DataTable-kan (bisa rusak saat restore).
                    // Hanya isi jika belum ada di snapshot.
                }
            });
            if (genRecalcSummaryHtml) {
                snap.summaryHtml = genRecalcSummaryHtml;
            } else {
                var $sum = $('#gen-recalc-summary');
                if ($sum.length) {
                    snap.summaryHtml = $sum.html() || snap.summaryHtml || '';
                }
            }
            snap.savedAt = new Date().toISOString();
            snap.bulan = bulanKey;
            if (lastGenVerifyResult) {
                snap.v2Verify = lastGenVerifyResult;
            }
            localStorage.setItem(genProsesLocalKey(bulanKey), JSON.stringify(snap));
            rememberGenProsesLocalKey(bulanKey);
            return true;
        } catch (eSnap) {
            console.warn('saveGenProsesLocalSnapshot:', eSnap);
            return false;
        }
    }

    function restoreGenProsesLocalSnapshot(bulanKey) {
        var snap = readGenProsesLocalSnapshot(bulanKey);
        if (!snap || !snap.boxes) {
            return false;
        }
        var hasAny = !!(snap.v2Verify || snap.boxes.persediaan || snap.boxes.pembelian || snap.boxes.produksi
            || snap.boxes.pecah_satuan || snap.boxes.penjualan || snap.boxes.persediaan_full);
        if (!hasAny) {
            return false;
        }

        try {
            if (snap.summaryHtml) {
                genRecalcSummaryHtml = snap.summaryHtml;
                $('#gen-recalc-summary').html(snap.summaryHtml);
            }

            if (snap.v2Verify && snap.v2Verify.ok) {
                restoreV2VerifyFromSnapshot(snap.v2Verify);
            } else {
                if (snap.boxes.persediaan) {
                    try { destroyGenerateProsesPersediaanTables(); } catch (e1) {}
                    $('#gen-proses-persediaan-mount').html(snap.boxes.persediaan);
                    genProsesLastLoadedBulan = bulanKey;
                    genRecalcV2ProsesReady = true;
                    initGenerateProsesPersediaanTables();
                }
                if (snap.boxes.pembelian) {
                    try { destroyGenerateProsesPembelianTables(); } catch (e2) {}
                    $('#gen-proses-pembelian-mount').html(snap.boxes.pembelian);
                    genProsesPembelianLastLoadedBulan = bulanKey;
                    initGenerateProsesPembelianTables();
                }
                if (snap.boxes.produksi) {
                    try { destroyGenerateProsesProduksiTables(); } catch (e3) {}
                    $('#gen-proses-produksi-mount').html(snap.boxes.produksi);
                    genProsesProduksiLastLoadedBulan = bulanKey;
                    initGenerateProsesProduksiTables();
                }
                if (snap.boxes.pecah_satuan) {
                    try { destroyGenerateProsesPecahSatuanTables(); } catch (e3b) {}
                    $('#gen-proses-pecah-satuan-mount').html(snap.boxes.pecah_satuan);
                    genProsesPecahSatuanLastLoadedBulan = bulanKey;
                    initGenerateProsesPecahSatuanTables();
                }
                if (snap.boxes.penjualan) {
                    try { destroyGenerateProsesPenjualanTables(); } catch (e4) {}
                    $('#gen-proses-penjualan-mount').html(snap.boxes.penjualan);
                    genProsesPenjualanLastLoadedBulan = bulanKey;
                    initGenerateProsesPenjualanTables();
                }
            }
            if (snap.boxes.persediaan_full) {
                try { destroyGenerateProsesPersediaanFullTables(); } catch (e5) {}
                $('#gen-proses-persediaan-full-mount').html(snap.boxes.persediaan_full);
                genProsesPersediaanFullLastLoadedBulan = bulanKey;
                initGenerateProsesPersediaanFullTables();
            }

            setTimeout(function() {
                try {
                    adjustPersediaanTabDataTables();
                    adjustGenerateProsesPembelianTables();
                    adjustGenerateProsesProduksiTables();
                    adjustGenerateProsesPecahSatuanTables();
                    adjustGenerateProsesPenjualanTables();
                } catch (eAdj) {}
            }, 200);

            setStatusGeneratePersediaan('success',
                'Menampilkan hasil Generate &amp; Recalculate dari data lokal bulan <strong>'
                + escapeHtmlGen(bulanKey) + '</strong>.'
            );
            return true;
        } catch (eRest) {
            console.warn('restoreGenProsesLocalSnapshot:', eRest);
            return false;
        }
    }

    function initGenerateProsesViewsFromLocalOrEmpty(bulanKey) {
        return false;
    }

    // Hapus data lokal generate saat logout / menuju halaman login
    $(document).on('click', 'a[href*="logout"], a[href*="Logout"], a[href*="Anekadharmamasuk/logout"], a[href*="masuk/logout"]', function() {
        clearAllGenProsesLocalStorage();
    });
    if (/logout|login|masuk/i.test(window.location.pathname + window.location.href)) {
        // Jika kebetulan script ini ikut di halaman login (jarang), bersihkan juga
        if (/\/(logout|login|Anekadharmamasuk)(\/|$)/i.test(window.location.pathname)) {
            clearAllGenProsesLocalStorage();
        }
    }

    function applyGenRecalcHistoryResponse(res) {
        if (!res || !res.data) return false;
        var serverGagal = (res.data.gagal_generate_recalculate || []).slice();
        var serverGagalIns = (res.data.gagal_insert_persediaan || []).slice();
        genRecalcData = {
            persediaan_all: res.data.persediaan_all || [],
            generate_update: res.data.generate_update || [],
            generate_insert: res.data.generate_insert || [],
            generate_verifikasi: res.data.generate_verifikasi || [],
            generate_masalah: res.data.generate_masalah || [],
            pembelian: res.data.pembelian || [],
            pembelian_update: res.data.pembelian_update || [],
            pembelian_baru: res.data.pembelian_baru || [],
            penjualan: res.data.penjualan || [],
            penjualan_update: res.data.penjualan_update || [],
            produksi: res.data.produksi || [],
            produksi_update: res.data.produksi_update || [],
            unit_produk: res.data.unit_produk || [],
            unit_produk_update: res.data.unit_produk_update || [],
            pecah_satuan: res.data.pecah_satuan || [],
            pecah_satuan_update: res.data.pecah_satuan_update || [],
            gagal_generate_recalculate: res.data.gagal_generate_recalculate || [],
            gagal_insert_persediaan: res.data.gagal_insert_persediaan || []
        };
        rebuildGagalGenerateRecalculateData();
        rebuildGagalInsertPersediaanData();
        if ((genRecalcData.gagal_generate_recalculate || []).length < serverGagal.length) {
            genRecalcData.gagal_generate_recalculate = serverGagal;
        }
        if ((genRecalcData.gagal_insert_persediaan || []).length < serverGagalIns.length) {
            genRecalcData.gagal_insert_persediaan = serverGagalIns;
        }
        genRecalcSummaryHtml = res.summary_html || '';
        var infoProses = '';
        if (res.created_at) {
            infoProses = '<br/><small class="text-muted">History proses: ' + escapeHtmlGen(res.created_at);
            if (res.nama_user) {
                infoProses += ' — ' + escapeHtmlGen(res.nama_user);
            }
            infoProses += '</small>';
        }
        if (genRecalcSummaryHtml) {
            $('#gen-recalc-summary').html(genRecalcSummaryHtml + infoProses);
        }
        if (isV2ProsesSummaryHtml(genRecalcSummaryHtml)) {
            genRecalcV2ProsesReady = true;
            var bulanV2 = getBulanTargetGenerate();
            loadGenerateProsesPersediaanView(bulanV2);
            loadGenerateProsesPembelianView(bulanV2);
            loadGenerateProsesProduksiView(bulanV2);
            loadGenerateProsesPecahSatuanView(bulanV2);
            loadGenerateProsesPenjualanView(bulanV2);
            loadGenerateProsesPersediaanFullView(bulanV2);
            return true;
        }
        destroyAllGenRecalcDataTables();
        renderGenRecalcDataTables();
        saveGenRecalcResultToStorage(getBulanTargetGenerate());
        setTimeout(adjustGenRecalcDataTables, 200);
        return true;
    }

    var genRecalcHistoryXhr = null;
    function loadGenRecalcHistoryFromServer(bulanKey) {
        // Dipakai hanya jika dipanggil eksplisit (bukan auto saat buka halaman).
        // Auto-load di tab/page-open sudah dihapus agar loading cepat.
        if (!bulanKey || !userCanGeneratePersediaan || !urlLoadGenRecalcHistory) {
            return;
        }
        if (genRecalcHistoryXhr && genRecalcHistoryXhr.readyState !== 4) {
            genRecalcHistoryXhr.abort();
        }
        genRecalcHistoryXhr = $.ajax({
            url: urlLoadGenRecalcHistory,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey }
        }).done(function(res) {
            if (res && res.ok && res.has_history) {
                applyGenRecalcHistoryResponse(res);
                return;
            }
            resetGenRecalcTablesEmpty();
        }).fail(function() {
            resetGenRecalcTablesEmpty();
        });
    }

    var genHistoryGenerateSelectedId = null;
    var genHistoryGenerateListXhr = null;
    var genHistoryGenerateLoadXhr = null;
    var genHistoryGenerateDt = null;
    var genHistoryGenerateLastItems = [];

    function destroyGenHistoryGenerateDataTable() {
        if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tbl-gen-history-generate')) {
            try {
                $('#tbl-gen-history-generate').DataTable().destroy();
            } catch (eDestHist) {
                console.warn('destroyGenHistoryGenerateDataTable:', eDestHist);
            }
        }
        genHistoryGenerateDt = null;
    }

    function highlightGenHistoryGenerateSelectedRow() {
        var $tbody = $('#gen-history-generate-tbody');
        if (!$tbody.length) {
            return;
        }
        $tbody.find('tr[data-history-id]').removeClass('table-success');
        if (genHistoryGenerateSelectedId) {
            $tbody.find('tr[data-history-id="' + genHistoryGenerateSelectedId + '"]').addClass('table-success');
        }
    }

    function formatGenHistoryStatusBadge(status) {
        var s = String(status || '').toLowerCase();
        if (s === 'selesai') {
            return '<span class="badge badge-success">Selesai</span>';
        }
        if (s === 'proses') {
            return '<span class="badge badge-warning">Proses</span>';
        }
        if (s === 'gagal') {
            return '<span class="badge badge-danger">Gagal</span>';
        }
        return '<span class="badge badge-secondary">' + escapeHtmlGen(status || '—') + '</span>';
    }

    function formatGenHistoryResetCell(item) {
        var n = parseInt(item.reset_deleted_count, 10) || 0;
        var verified = parseInt(item.target_kosong_verified, 10) === 1;
        var html = '<strong>' + n + '</strong>';
        if (verified) {
            html += ' <span class="text-success" title="Bulan target kosong diverifikasi">✓</span>';
        } else if (n > 0) {
            html += ' <span class="text-warning" title="Verifikasi kosong belum/lengkap">!</span>';
        }
        return html;
    }

    function formatGenHistoryBulanCell(item) {
        var label = item.bulan_target_label || item.bulan_target || '—';
        var key = item.bulan_target || '';
        var parts = key ? String(key).split('-') : [];
        var tahun = parts.length === 2 ? parts[0] : '';
        var html = '<strong class="text-primary">' + escapeHtmlGen(label) + '</strong>';
        if (key) {
            html += '<br/><small class="text-muted">' + escapeHtmlGen(key) + '</small>';
        }
        if (tahun) {
            html += '<br/><span class="badge badge-light border">Tahun ' + escapeHtmlGen(tahun) + '</span>';
        }
        return html;
    }

    function buildGenHistoryGenerateRowData(item) {
        var id = parseInt(item.id, 10) || 0;
        var tanggalCell = '<strong>' + escapeHtmlGen(item.tanggal_klik_generate || '—') + '</strong>'
            + (item.has_v2_snapshot
                ? '<br/><span class="badge badge-info badge-sm" title="Snapshot lengkap tersimpan di server">Server ✓</span>'
                : '<br/><span class="badge badge-secondary badge-sm" title="History lama tanpa snapshot lengkap">Legacy</span>');
        return [
            formatGenHistoryBulanCell(item),
            tanggalCell,
            item.tanggal_selesai || '—',
            formatGenHistoryResetCell(item),
            'Ins: <strong>' + (item.generate_insert || 0) + '</strong><br/>Upd: <strong>' + (item.generate_update || 0) + '</strong>',
            'Proc: <strong>' + (item.total_pembelian || 0) + '</strong><br/>'
                + 'Upd: <strong>' + (item.pembelian_update || 0) + '</strong> / '
                + 'Baru: <strong>' + (item.pembelian_insert || 0) + '</strong>'
                + ((item.pembelian_gagal || 0) > 0 ? '<br/><span class="text-danger">Gagal/belum masuk: ' + item.pembelian_gagal + '</span>' : ''),
            formatGenHistoryStatusBadge(item.status)
                + (item.fase_terakhir ? '<br/><small class="text-muted">' + escapeHtmlGen(item.fase_terakhir) + '</small>' : ''),
            item.nama_user || '—',
            '<button type="button" class="btn btn-xs btn-outline-primary btn-load-history-generate" data-history-id="' + id + '">Muat</button>'
        ];
    }

    function initGenHistoryGenerateDataTable(items) {
        genHistoryGenerateLastItems = items || [];
        destroyGenHistoryGenerateDataTable();
        $('#gen-history-generate-tbody').empty();

        if (!$.fn.DataTable || !$('#tbl-gen-history-generate').length) {
            return;
        }

        var dtRows = genHistoryGenerateLastItems.map(buildGenHistoryGenerateRowData);
        genHistoryGenerateDt = $('#tbl-gen-history-generate').DataTable({
            data: dtRows,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
            order: [[1, 'desc']],
            ordering: true,
            searching: true,
            paging: true,
            info: true,
            autoWidth: false,
            language: genRecalcDtLang,
            columnDefs: [
                { targets: [0, 1, 2, 7], className: 'align-middle' },
                { targets: [3, 4, 5, 6, 8], className: 'text-center align-middle small' },
                { targets: [8], orderable: false, searchable: false }
            ],
            createdRow: function(row, data, dataIndex) {
                var item = genHistoryGenerateLastItems[dataIndex];
                if (!item) {
                    return;
                }
                var id = parseInt(item.id, 10) || 0;
                if (id > 0) {
                    $(row).attr('data-history-id', id);
                }
                if (item.bulan_target) {
                    $(row).attr('data-bulan-target', item.bulan_target);
                }
                if (genHistoryGenerateSelectedId && genHistoryGenerateSelectedId === id) {
                    $(row).addClass('table-success');
                }
                var bulanAktif = (typeof getBulanTargetGenerate === 'function') ? getBulanTargetGenerate() : '';
                if (bulanAktif && item.bulan_target === bulanAktif) {
                    $(row).addClass('table-warning');
                }
                $('td:eq(0)', row).attr('data-order', item.bulan_target || '');
                $('td:eq(1)', row).attr('data-order', item.tanggal_klik_generate || '');
                $('td:eq(2)', row).attr('data-order', item.tanggal_selesai || '');
                $('td:eq(3)', row).attr('data-order', String(parseInt(item.reset_deleted_count, 10) || 0));
            },
            drawCallback: function() {
                highlightGenHistoryGenerateSelectedRow();
            }
        });
    }

    function renderHistoryGenerateListRows(items) {
        initGenHistoryGenerateDataTable(items || []);
    }

    function showGenHistoryGenerateLoadingRow(message, cssClass) {
        destroyGenHistoryGenerateDataTable();
        $('#gen-history-generate-tbody').html(
            '<tr><td colspan="9" class="' + (cssClass || 'text-muted') + ' text-center small">'
            + escapeHtmlGen(message || 'Memuat history...') + '</td></tr>'
        );
    }

    function loadHistoryGenerateList(bulanKey) {
        if (!userCanGeneratePersediaan || !urlListHistoryGenerate) {
            return;
        }
        if (genHistoryGenerateListXhr && genHistoryGenerateListXhr.readyState !== 4) {
            genHistoryGenerateListXhr.abort();
        }
        showGenHistoryGenerateLoadingRow('Memuat history semua bulan...');
        genHistoryGenerateListXhr = $.ajax({
            url: urlListHistoryGenerate,
            type: 'POST',
            dataType: 'json',
            // scope=all: tampilkan Jan–Des sekaligus; kolom Bulan Generate membedakan tiap record
            data: { scope: 'all', bulan: bulanKey || '' }
        }).done(function(res) {
            if (!res || !res.ok) {
                var msg = (res && res.message) ? res.message : 'Gagal memuat history generate.';
                showGenHistoryGenerateLoadingRow(msg, 'text-danger');
                return;
            }
            if (res.tables_ready === false) {
                $('#gen-history-generate-intro').html(
                    '<span class="text-warning">Tabel history belum tersedia di database. Refresh halaman ini sekali — tabel akan dibuat otomatis. Jika masih gagal, hubungi admin DB.</span>'
                );
            } else if (!res.items || !res.items.length) {
                $('#gen-history-generate-intro').html(
                    'Belum ada history generate. Jalankan <strong>Generate &amp; Recalculate</strong> untuk tiap bulan (Jan–Agu) — setiap klik menambah 1 baris dengan kolom <strong>Bulan Generate</strong>.'
                );
            } else {
                var v2Count = 0;
                var bulanSet = {};
                (res.items || []).forEach(function(it) {
                    if (it.has_v2_snapshot) { v2Count++; }
                    if (it.bulan_target) { bulanSet[it.bulan_target] = true; }
                });
                var bulanList = Object.keys(bulanSet).sort();
                var countMap = res.count_by_bulan || {};
                var ringkasParts = bulanList.map(function(b) {
                    var n = countMap[b] || 1;
                    var lab = (typeof persediaanHistoryBulanLabelClient === 'function')
                        ? persediaanHistoryBulanLabelClient(b)
                        : b;
                    return '<strong>' + escapeHtmlGen(lab) + '</strong> (' + n + ')';
                });
                var bulanAktif = bulanKey || '';
                $('#gen-history-generate-intro').html(
                    'History <strong>semua bulan</strong> di database server: <strong>' + (res.total || 0) + '</strong> record'
                    + (v2Count > 0 ? ' (' + v2Count + ' snapshot lengkap)' : '')
                    + (ringkasParts.length ? ' — ' + ringkasParts.join(', ') : '')
                    + '. Setiap klik Generate menambah 1 baris. Kolom <strong>Bulan Generate</strong> = bulan/tahun yang diproses.'
                    + (bulanAktif ? ' Baris kuning = bulan tab aktif <strong>' + escapeHtmlGen(bulanAktif) + '</strong>.' : '')
                    + ' Cari misalnya <code>2026-01</code>. Klik <strong>Muat</strong> untuk cek hasil (termasuk yang belum masuk persediaan).'
                );
            }
            renderHistoryGenerateListRows(res.items || []);
        }).fail(function() {
            showGenHistoryGenerateLoadingRow('Gagal memuat history generate.', 'text-danger');
        });
    }

    function persediaanHistoryBulanLabelClient(ym) {
        if (!ym || !/^\d{4}-\d{2}$/.test(ym)) {
            return ym || '';
        }
        var p = String(ym).split('-');
        return p[1] + '/' + p[0];
    }

    function applyHistoryGenerateSnapshot(res) {
        if (!res || !res.ok) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: (res && res.message) ? res.message : 'History generate tidak dapat dimuat.'
            });
            return false;
        }

        genHistoryGenerateSelectedId = parseInt(res.history_id, 10) || (res.header ? parseInt(res.header.id, 10) : 0) || null;
        highlightGenHistoryGenerateSelectedRow();

        var header = res.header || {};
        var bulanHist = (header.bulan_target || (res.v2_verify && res.v2_verify.bulan_target) || '');
        var bulanHistLabel = bulanHist
            ? (typeof persediaanHistoryBulanLabelClient === 'function' ? persediaanHistoryBulanLabelClient(bulanHist) : bulanHist)
            : '';
        var infoHtml = '<div class="alert alert-secondary py-2 px-2 mb-2 small">'
            + '<strong>History Generate</strong>'
            + (bulanHistLabel
                ? ' — Bulan: <strong class="text-primary">' + escapeHtmlGen(bulanHistLabel) + '</strong> (' + escapeHtmlGen(bulanHist) + ')'
                : '')
            + '<br/>Klik: <strong>' + escapeHtmlGen(header.tanggal_klik_generate || res.created_at || '') + '</strong>';
        if (header.tanggal_selesai) {
            infoHtml += ' | Selesai: <strong>' + escapeHtmlGen(header.tanggal_selesai) + '</strong>';
        }
        if (header.nama_user || res.nama_user) {
            infoHtml += ' | User: <strong>' + escapeHtmlGen(header.nama_user || res.nama_user) + '</strong>';
        }
        infoHtml += '<br/>Hapus bulan target: <strong>' + (header.reset_deleted_count || 0) + '</strong> record';
        if (parseInt(header.target_kosong_verified, 10) === 1) {
            infoHtml += ' <span class="text-success">(kosong diverifikasi ✓)</span>';
        }
        infoHtml += '</div>';

        if (res.summary_tables && res.summary_tables.ok) {
            renderGenRecalcSummaryTables(res.summary_tables);
            $('#gen-recalc-summary-wrap').removeClass('d-none');
        }

        if (res.summary_html) {
            $('#gen-recalc-summary').html(infoHtml + res.summary_html);
            genRecalcSummaryHtml = res.summary_html;
        } else if (res.summary && typeof res.summary === 'object') {
            var s = res.summary;
            var built = '<strong>Snapshot history generate</strong><br/>'
                + 'Bulan target: <strong>' + escapeHtmlGen(s.bulan_label || s.bulan || '') + '</strong><br/>'
                + 'Generate — Insert: <strong>' + (s.generate_insert || 0) + '</strong>, Update: <strong>' + (s.generate_update || 0) + '</strong><br/>'
                + 'Pembelian — Update: <strong>' + (s.pembelian_update || 0) + '</strong>, Baru: <strong>' + (s.pembelian_insert || 0) + '</strong>';
            $('#gen-recalc-summary').html(infoHtml + built);
            genRecalcSummaryHtml = built;
        } else {
            $('#gen-recalc-summary').html(infoHtml + '<em>Ringkasan teks tidak tersimpan di history ini.</em>');
        }

        if (res.v2_verify && res.v2_verify.ok) {
            var bulanV2 = res.v2_verify.bulan_target
                || (res.header && res.header.bulan_target ? res.header.bulan_target : '')
                || getBulanTargetGenerate();
            syncGenTabBulanFromKey(bulanV2);
            clearGenProsesLocalBulan(bulanV2);
            restoreV2VerifyFromSnapshot(res.v2_verify);
            if (res.summary_html) {
                genRecalcSummaryHtml = res.summary_html;
            }
            setStatusGeneratePersediaan('success',
                '<i class="fas fa-check-circle"></i> History dimuat dari <strong>database server</strong> — snapshot V2 bulan <strong>'
                + escapeHtmlGen(bulanV2) + '</strong>.'
            );
            if (bulanV2) {
                loadGenerateProsesPersediaanFullView(bulanV2, { skipScroll: true, initDelay: 150 }).then(function() {
                    saveGenVerifyResultLocal(bulanV2);
                    saveGenProsesLocalSnapshot(bulanV2);
                });
            }
            var $wrapV2 = $('#gen-recalc-result-wrap');
            if ($wrapV2.length) {
                $('html, body').animate({ scrollTop: $wrapV2.offset().top - 80 }, 300);
            }
            return true;
        }

        if (!res.has_v2_snapshot) {
            Swal.fire({
                icon: 'warning',
                title: 'Snapshot lengkap tidak tersedia',
                html: '<p>History ini tidak memiliki snapshot datatable lengkap di server '
                    + '(record lama sebelum update, atau gagal simpan).</p>'
                    + '<p class="mb-0">Jalankan <strong>Generate &amp; Recalculate</strong> ulang untuk bulan ini. '
                    + 'Setelah selesai, hasil akan tersimpan ke database dan bisa dimuat berulang dari laptop/komputer mana pun.</p>',
                confirmButtonText: 'OK'
            });
            setStatusGeneratePersediaan('warning',
                'History #' + escapeHtmlGen(String(res.history_id || '')) + ' tidak punya snapshot server lengkap — generate ulang untuk menyimpan ke database.'
            );
            if (res.summary_tables && res.summary_tables.ok) {
                renderGenRecalcSummaryTables(res.summary_tables);
                $('#gen-recalc-summary-wrap').removeClass('d-none');
            }
            return false;
        }

        if (res.has_v2_snapshot && (!res.v2_verify || !res.v2_verify.ok)) {
            Swal.fire({
                icon: 'error',
                title: 'Snapshot server rusak',
                html: '<p>Record history menandai snapshot ada, tetapi data tidak dapat dibaca.</p>'
                    + '<p class="mb-0">Jalankan <strong>Generate &amp; Recalculate</strong> ulang untuk bulan ini.</p>',
                confirmButtonText: 'OK'
            });
            setStatusGeneratePersediaan('danger', 'Snapshot server history #' + escapeHtmlGen(String(res.history_id || '')) + ' tidak valid.');
            return false;
        }

        applyGenRecalcHistoryResponse(res);

        var $wrap = $('#gen-recalc-result-wrap');
        if ($wrap.length) {
            $('html, body').animate({ scrollTop: $wrap.offset().top - 80 }, 300);
        }
        return true;
    }

    function loadHistoryGenerateSnapshot(historyId) {
        historyId = parseInt(historyId, 10) || 0;
        if (historyId < 1 || !userCanGeneratePersediaan || !urlLoadHistoryGenerate) {
            return;
        }
        if (genHistoryGenerateLoadXhr && genHistoryGenerateLoadXhr.readyState !== 4) {
            genHistoryGenerateLoadXhr.abort();
        }
        Swal.fire({
            title: 'Memuat history...',
            allowOutsideClick: false,
            didOpen: function() { Swal.showLoading(); }
        });
        genHistoryGenerateLoadXhr = $.ajax({
            url: urlLoadHistoryGenerate,
            type: 'POST',
            dataType: 'json',
            timeout: 0,
            data: { id: historyId },
            converters: {
                'text json': function(text) {
                    var t = String(text || '').trim();
                    var i = t.indexOf('{');
                    if (i > 0) {
                        t = t.substring(i);
                    }
                    try {
                        return JSON.parse(t);
                    } catch (eParse) {
                        throw new Error('Respon history bukan JSON valid. Snapshot mungkin terlalu besar atau sesi habis.');
                    }
                }
            }
        }).done(function(res) {
            Swal.close();
            if (res && res.ok === false && res.message) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: res.message });
                return;
            }
            applyHistoryGenerateSnapshot(res);
        }).fail(function(xhr) {
            Swal.close();
            var msg = 'Tidak dapat memuat snapshot history generate dari server.';
            if (xhr && xhr.responseText) {
                var t = String(xhr.responseText).replace(/<[^>]+>/g, ' ').trim();
                if (t.indexOf('Gagal encode JSON') !== -1) {
                    msg = 'Snapshot terlalu besar untuk dimuat. Hubungi admin untuk menaikkan memory_limit PHP.';
                } else if (t) {
                    msg = t.substring(0, 280);
                }
            }
            Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
        });
    }

    $(document).on('click', '#tbl-gen-history-generate tbody tr[data-history-id]', function(e) {
        if ($(e.target).closest('.btn-load-history-generate').length) {
            return;
        }
        var id = $(this).attr('data-history-id');
        if (id) {
            loadHistoryGenerateSnapshot(id);
        }
    });

    $(document).on('click', '.btn-load-history-generate', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var id = $(this).attr('data-history-id');
        if (id) {
            loadHistoryGenerateSnapshot(id);
        }
    });

    function buildGenRecalcExcelPayload(jenis) {
        ensureGenRecalcDataShape();
        rebuildGagalGenerateRecalculateData();
        rebuildGagalInsertPersediaanData();

        if (!jenis) {
            return genRecalcData;
        }

        if (jenis === 'gagal_generate_recalculate') {
            return { gagal_generate_recalculate: genRecalcData.gagal_generate_recalculate || [] };
        }
        if (jenis === 'gagal_insert_persediaan') {
            return { gagal_insert_persediaan: genRecalcData.gagal_insert_persediaan || [] };
        }

        var jenisDataMap = {
            pembelian_spop_multi_status: 'pembelian_spop_multi',
            pembelian_spop_single_status: 'pembelian_spop_single'
        };
        var dataKey = jenisDataMap[jenis] || jenis;

        var payload = {};
        payload[jenis] = genRecalcData[dataKey] || [];
        return payload;
    }

    function genRecalcExcelPayloadHasRows(payload, jenis) {
        if (!payload || typeof payload !== 'object') {
            return false;
        }
        if (!jenis) {
            return Object.keys(payload).some(function(k) {
                return Array.isArray(payload[k]) && payload[k].length > 0;
            });
        }
        var jenisDataMap = {
            pembelian_spop_multi_status: 'pembelian_spop_multi',
            pembelian_spop_single_status: 'pembelian_spop_single'
        };
        var dataKey = jenisDataMap[jenis] || jenis;
        if (Array.isArray(payload[jenis]) && payload[jenis].length > 0) {
            return true;
        }
        return Array.isArray(genRecalcData[dataKey]) && genRecalcData[dataKey].length > 0;
    }

    function exportGenRecalcExcel(jenis) {
        var bulanKey = getBulanTargetGenerate();
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan dan tahun target terlebih dahulu.' });
            return;
        }

        var payload = buildGenRecalcExcelPayload(jenis);
        var dataKey = jenis || '';
        if (!genRecalcExcelPayloadHasRows(payload, dataKey)) {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak ada data',
                text: 'Tabel yang dipilih belum berisi data. Jalankan Generate & Recalculate terlebih dahulu.'
            });
            return;
        }

        var formData = new FormData();
        formData.append('bulan', bulanKey);
        if (jenis) {
            formData.append('jenis', jenis);
        }
        try {
            formData.append('gen_recalc_data', JSON.stringify(payload));
        } catch (eJson) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data terlalu besar untuk dikirim ke server.' });
            return;
        }

        tampilkanSwalExcelProgress();

        fetch(urlExcelGenRecalc, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            var label = jenis ? ('tabel ' + jenis) : 'semua tabel (10 sheet)';
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel ' + label + ' bulan ' + bulanKey + ' berhasil diunduh.',
                timer: 2400,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            if (excelProgressTimer) {
                clearInterval(excelProgressTimer);
                excelProgressTimer = null;
            }
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Export Excel gagal. Pastikan proses generate sudah dijalankan dan tabel berisi data.'
            });
        });
    }

    function pushGenRecalcPersediaanItems(items) {
        if (!items || !items.length) return;
        items.forEach(function(it) {
            genRecalcData.persediaan_all.push(it);
            if (it.aksi === 'UPDATE') {
                genRecalcData.generate_update.push(it);
            } else if (it.aksi === 'INSERT') {
                genRecalcData.generate_insert.push(it);
            }
        });
    }

    function updateGenRecalcBadges() {
        ensureGenRecalcDataShape();
        $('#gen-count-persediaan-all').text(genRecalcData.persediaan_all.length);
        $('#gen-count-update').text(genRecalcData.generate_update.length);
        $('#gen-count-insert').text(genRecalcData.generate_insert.length);
        $('#gen-count-verifikasi').text(genRecalcData.generate_verifikasi.length);
        $('#gen-count-masalah').text(genRecalcData.generate_masalah.length);
        $('#gen-count-pembelian').text(genRecalcData.pembelian.length);
        $('#gen-count-pembelian-update').text(genRecalcData.pembelian_update.length);
        $('#gen-count-pembelian-baru').text(genRecalcData.pembelian_baru.length);
        toggleGenRecalcGagalWrap();
        toggleGenRecalcGagalPersediaanWrap();
        toggleGenRecalcPhaseProduksi();
        $('#gen-count-unit-produk').text(genRecalcData.unit_produk.length);
        $('#gen-count-unit-produk-update').text(genRecalcData.unit_produk_update.length);
        $('#gen-count-penjualan').text(genRecalcData.penjualan.length);
        $('#gen-count-penjualan-update').text(genRecalcData.penjualan_update.length);
        toggleGenRecalcPhasePenjualan();
        $('#gen-count-produksi').text(genRecalcData.produksi.length);
        $('#gen-count-produksi-update').text(genRecalcData.produksi_update.length);
        $('#gen-count-pecah-satuan').text(genRecalcData.pecah_satuan.length);
        $('#gen-count-pecah-satuan-update').text(genRecalcData.pecah_satuan_update.length);
        toggleGenRecalcExtraWrap();
    }

    function parseGenRecalcAngkaSum(val) {
        if (val === null || val === undefined || val === '') {
            return 0;
        }
        var s = String(val).replace(/<[^>]*>/g, '').trim();
        if (!s) {
            return 0;
        }
        var n = parseFloat(s.replace(/\./g, '').replace(',', '.'));
        return isNaN(n) ? 0 : n;
    }

    function genRecalcNormalizeHeaderLabel(label) {
        return String(label || '').toLowerCase().replace(/\s+/g, '_').replace(/[^a-z0-9_]/g, '');
    }

    function genRecalcNormalizeObjectKey(key) {
        return String(key || '').toLowerCase().replace(/\s+/g, '_');
    }

    function genRecalcCellIsNumeric(val) {
        if (val === null || val === undefined || val === '') {
            return false;
        }
        var s = String(val).replace(/<[^>]*>/g, '').trim();
        if (!s) {
            return false;
        }
        if (/^(total|cocok|skip|gagal|update|insert|beda|masalah|tidak_cocok|update_pembelian|update_penjualan)$/i.test(s)) {
            return false;
        }
        if (/^\d{4}-\d{2}-\d{2}/.test(s)) {
            return false;
        }
        var n = parseFloat(s.replace(/\./g, '').replace(',', '.'));
        return !isNaN(n);
    }

    function genRecalcLabelNeverSum(label) {
        var n = genRecalcNormalizeHeaderLabel(label);
        if (!n || n === 'no') {
            return true;
        }
        if (n.indexOf('id') >= 0 || n.indexOf('uuid') >= 0) {
            return true;
        }
        if (n.indexOf('nama') >= 0 || n === 'uraian' || n === 'satuan' || n.indexOf('keterangan') >= 0) {
            return true;
        }
        if (n.indexOf('check') >= 0 || n.indexOf('waktu') >= 0 || n.indexOf('tanggal') >= 0 || n.indexOf('tgl') === 0) {
            return true;
        }
        if (n === 'aksi' || n === 'status' || n === 'tabel' || n === 'fase' || n === 'user' || n === 'selesai') {
            return true;
        }
        if (n.indexOf('masalah') >= 0 || n.indexOf('error') >= 0) {
            return true;
        }
        if (n === 'unit_produksi' || n === 'record_grup' || n === 'jumlah_record_spop') {
            return true;
        }
        return false;
    }

    function genRecalcKeyNeverSum(key) {
        var n = genRecalcNormalizeObjectKey(key);
        if (!n || n === 'no') {
            return true;
        }
        return genRecalcLabelNeverSum(n.replace(/_/g, ' '));
    }

    function genRecalcLabelAlwaysSum(label) {
        var n = genRecalcNormalizeHeaderLabel(label);
        if (!n) {
            return false;
        }
        if (n === 'sa' || n === 'beli' || n === 'tuj' || n === 'hpp' || n === 'harga_satuan') {
            return true;
        }
        if (n.indexOf('jumlah') >= 0) {
            return true;
        }
        if (n.indexOf('total_10') >= 0 || n.indexOf('total10') >= 0 || n === 'total_10') {
            return true;
        }
        if (n.indexOf('nominal') >= 0 || n.indexOf('nilai') >= 0) {
            return true;
        }
        if (n.indexOf('penjualan') >= 0) {
            return true;
        }
        if (n.indexOf('beli') >= 0) {
            return true;
        }
        if (n.indexOf('sa_') === 0 || n.indexOf('_sa') >= 0 || n.indexOf('sa_baru') >= 0 || n.indexOf('sa_lama') >= 0 || n.indexOf('sa_target') >= 0 || n.indexOf('sa_sumber') >= 0) {
            return true;
        }
        if (n.indexOf('unit_lama') >= 0 || n.indexOf('unit_baru') >= 0) {
            return true;
        }
        if (n.indexOf('pecah') >= 0 || n.indexOf('bahan') >= 0 || n.indexOf('produksi') >= 0) {
            return true;
        }
        if (n.indexOf('sisa') >= 0 || n.indexOf('stock') >= 0) {
            return true;
        }
        if (/^(medis|kbs|ppbmp|sembako|grafikita|dinas|atk|cetak|sekret|pu_outsor|fc_|kop_)/.test(n) || n.indexOf('_nominal') >= 0) {
            return true;
        }
        return false;
    }

    function genRecalcKeyAlwaysSum(key) {
        return genRecalcLabelAlwaysSum(genRecalcNormalizeObjectKey(key).replace(/_/g, ' '));
    }

    function genRecalcColumnShouldSumByHeader(label, rows, colIdx, rowMeta) {
        if (genRecalcLabelNeverSum(label)) {
            return false;
        }
        if (genRecalcLabelAlwaysSum(label)) {
            return true;
        }
        var nonEmpty = 0;
        var numeric = 0;
        (rows || []).forEach(function(row, ri) {
            if (rowMeta && rowMeta[ri] === 'subtotal') {
                return;
            }
            if (!row || colIdx >= row.length) {
                return;
            }
            var val = row[colIdx];
            if (val === null || val === undefined || val === '') {
                return;
            }
            nonEmpty++;
            if (genRecalcCellIsNumeric(val)) {
                numeric++;
            }
        });
        return nonEmpty > 0 && numeric === nonEmpty;
    }

    function inferGenRecalcSumKeysFromObjectKeys(keys, rows) {
        return (keys || []).filter(function(key) {
            if (genRecalcKeyNeverSum(key)) {
                return false;
            }
            if (genRecalcKeyAlwaysSum(key)) {
                return true;
            }
            var nonEmpty = 0;
            var numeric = 0;
            (rows || []).forEach(function(row) {
                if (!row || row.row_type === 'subtotal') {
                    return;
                }
                var val = row[key];
                if (val === null || val === undefined || val === '') {
                    return;
                }
                nonEmpty++;
                if (genRecalcCellIsNumeric(val)) {
                    numeric++;
                }
            });
            return nonEmpty > 0 && numeric === nonEmpty;
        });
    }

    function getGenRecalcTableHeaders(sel) {
        var headers = [];
        $(sel).find('thead tr:first th').each(function() {
            headers.push($(this).text().trim());
        });
        return headers;
    }

    function sumGenRecalcRowsColumn(rows, colIdx, rowMeta) {
        var total = 0;
        (rows || []).forEach(function(row, ri) {
            if (rowMeta && rowMeta[ri] === 'subtotal') {
                return;
            }
            if (!row || colIdx >= row.length) {
                return;
            }
            total += parseGenRecalcAngkaSum(row[colIdx]);
        });
        return total;
    }

    function buildGenRecalcFooterCellsAuto(sel, rows, rowMeta) {
        var colCount = getGenRecalcTableColCount(sel);
        if (!colCount) {
            return [];
        }
        rows = rows || [];
        var headers = getGenRecalcTableHeaders(sel);
        var footer = [];
        for (var i = 0; i < colCount; i++) {
            if (i === 0) {
                footer.push({ html: '<strong>TOTAL</strong>', cls: 'gen-recalc-foot-total-label' });
                continue;
            }
            var label = headers[i] || '';
            if (!genRecalcColumnShouldSumByHeader(label, rows, i, rowMeta)) {
                footer.push({ html: '', cls: '' });
                continue;
            }
            var sum = sumGenRecalcRowsColumn(rows, i, rowMeta);
            footer.push({
                html: '<strong>' + formatGenRecalcAngkaSummary(sum) + '</strong>',
                cls: 'gen-recalc-foot-num text-right'
            });
        }
        return footer;
    }

    function normalizeGenRecalcFooterCellEntries(cells) {
        if (!cells || !cells.length) {
            return [];
        }
        return cells.map(function(c, idx) {
            if (c && typeof c === 'object' && Object.prototype.hasOwnProperty.call(c, 'html')) {
                return c;
            }
            var html = (c === null || c === undefined) ? '' : String(c);
            var cls = idx === 0 ? 'gen-recalc-foot-total-label' : (html ? 'gen-recalc-foot-num text-right' : '');
            return { html: html, cls: cls };
        });
    }

    function sumGenRecalcItemsField(items, field) {
        var total = 0;
        (items || []).forEach(function(it) {
            if (!it || it.row_type === 'subtotal') {
                return;
            }
            if (!field) {
                return;
            }
            var val = it[field];
            if ((val === null || val === undefined || val === '') && field === 'total_10_sumber') {
                val = it.total_10;
            }
            total += parseGenRecalcAngkaSum(val);
        });
        return total;
    }

    function buildGenRecalcProcessFooterCells(sel, rows) {
        if (rows && rows.length) {
            return buildGenRecalcFooterCellsAuto(sel, rows);
        }
        var stored = $(sel).data('genRecalcAllRows');
        if (stored && stored.length) {
            return buildGenRecalcFooterCellsAuto(sel, stored);
        }
        return buildGenRecalcFooterCellsAuto(sel, []);
    }

    function buildRowsGenRecalc() {
        ensureGenRecalcDataShape();
        var rowsAll = genRecalcData.persediaan_all.map(function(it, i) {
            return [
                i + 1, it.aksi || '', it.id || '', it.namabarang || '', it.satuan || '',
                it.hpp || '', it.spop || '', it.sa || '', it.beli || '', it.total_10 || '', it.keterangan || ''
            ];
        });
        var rowsUpd = genRecalcData.generate_update.map(function(it, i) {
            return [
                i + 1, it.id || '', it.namabarang || '', it.satuan || '', it.hpp || '',
                it.spop || '', it.sa || '', it.beli || '', it.total_10 || '', it.keterangan || ''
            ];
        });
        var rowsIns = genRecalcData.generate_insert.map(function(it, i) {
            return [
                i + 1, it.id || '', it.uuid_persediaan || '', it.namabarang || '', it.satuan || '',
                it.hpp || '', it.spop || '', it.sa || '', it.total_10 || '', it.keterangan || ''
            ];
        });
        var rowsVer = genRecalcData.generate_verifikasi.map(function(it, i) {
            return [
                i + 1, it.status || '', it.id_sumber || '', it.id_target || '', it.namabarang || '',
                it.satuan || '', it.hpp || '', it.spop || '', it.sa_sumber || '', it.total_10_field_sumber || '',
                it.sa_target || '', it.beli_target || '', it.penjualan_target || '', it.total_10_target || '',
                it.keterangan || ''
            ];
        });
        var rowsMasalah = genRecalcData.generate_masalah.map(function(it, i) {
            return [
                i + 1,
                it.waktu_generate || '',
                it.status || '',
                it.id_sumber || '',
                it.id_target || '',
                it.namabarang || '',
                it.satuan || '',
                it.hpp || '',
                it.spop || '',
                it.total_10_sumber || it.total_10 || '',
                it.keterangan || ''
            ];
        });
        var rowsB = genRecalcData.pembelian.map(function(it, i) {
            return [
                i + 1, it.aksi || '', it.tabel || '', it.id_pembelian || '', it.id_persediaan || '',
                it.namabarang || '', it.satuan || '', it.hpp || '', it.spop || '',
                it.jumlah_pembelian || '', it.beli_baru || '', it.keterangan || ''
            ];
        });
        var rowsPU = genRecalcData.pembelian_update.map(function(it, i) {
            return [
                i + 1, it.id_pembelian || '', it.id_persediaan || '', it.namabarang || '',
                it.jumlah_pembelian || '', it.beli_lama || '', it.beli_baru || '', it.total_10 || '',
                it.keterangan || '', it.keterangan_check || ''
            ];
        });
        var rowsPB = genRecalcData.pembelian_baru.map(function(it, i) {
            return [
                i + 1, it.id_pembelian || '', it.id_persediaan || '', it.namabarang || '',
                it.satuan || '', it.hpp || '', it.beli_baru || '', it.keterangan || ''
            ];
        });
        var rowsUnit = genRecalcData.unit_produk.map(function(it, i) {
            return [
                i + 1, it.aksi || '', it.id_unit_produk || '', it.id_persediaan || '', it.namabarang || '',
                it.satuan || '', it.hpp || '', it.spop || '', it.nama_unit || '',
                it.jumlah_produksi || '', it.sa_baru || '', it.total_10 || '',
                it.keterangan || '', it.keterangan_check || ''
            ];
        });
        var rowsUnitU = genRecalcData.unit_produk_update.map(function(it, i) {
            return [
                i + 1, it.id_unit_produk || '', it.id_persediaan || '', it.namabarang || '', it.nama_unit || '',
                it.jumlah_produksi || '', it.sa_lama || '', it.sa_baru || '', it.total_10 || '',
                it.keterangan || '', it.keterangan_check || ''
            ];
        });
        var rowsPenj = genRecalcData.penjualan.map(function(it, i) {
            return [
                i + 1, it.aksi || '', it.id_penjualan || '', it.id_persediaan || '', it.uuid_persediaan || '',
                it.namabarang || '', it.satuan || '', it.hpp || '', it.spop || '', it.nama_unit || '',
                it.jumlah_penjualan || '', it.penjualan_baru || '', it.total_10 || '',
                it.keterangan || '', it.keterangan_check || ''
            ];
        });
        var rowsPenjU = genRecalcData.penjualan_update.map(function(it, i) {
            return [
                i + 1, it.id_penjualan || '', it.id_persediaan || '', it.uuid_persediaan || '', it.namabarang || '',
                it.nama_unit || '', it.jumlah_penjualan || '', it.penjualan_lama || '', it.penjualan_baru || '',
                it.unit_lama || '', it.unit_baru || '', it.total_10 || '',
                it.keterangan || '', it.keterangan_check || ''
            ];
        });
        var rowsProd = genRecalcData.produksi.map(function(it, i) {
            return [
                i + 1, it.aksi || '', it.id_produksi_bahan || '', it.id_persediaan || '', it.namabarang || '',
                it.satuan || '', it.hpp || '', it.nama_unit || '', it.jumlah_bahan || '',
                it.bahan_produksi_baru || '', it.total_10 || '',
                it.keterangan || '', it.keterangan_check || ''
            ];
        });
        var rowsProdU = genRecalcData.produksi_update.map(function(it, i) {
            return [
                i + 1, it.id_produksi_bahan || '', it.id_persediaan || '', it.namabarang || '', it.nama_unit || '',
                it.jumlah_bahan || '', it.bahan_produksi_lama || '', it.bahan_produksi_baru || '',
                it.total_10 || '', it.sisa_stock || '',
                it.keterangan || '', it.keterangan_check || ''
            ];
        });
        var rowsPecah = genRecalcData.pecah_satuan.map(function(it, i) {
            return [
                i + 1, it.aksi || '', it.id_pecah_satuan || '', it.id_persediaan_sumber || '', it.id_persediaan_target || '',
                it.namabarang || '', it.satuan || '', it.hpp || '', it.jumlah_pecah || '', it.pecah_satuan_baru || '',
                it.total_10_sumber || '', it.nama_barang_baru || '', it.satuan_barang_baru || '', it.hpp_barang_baru || '',
                it.jumlah_barang_baru || '', it.sa_target || '', it.total_10_target || '',
                it.keterangan || '', it.keterangan_check || ''
            ];
        });
        var rowsPecahU = genRecalcData.pecah_satuan_update.map(function(it, i) {
            return [
                i + 1, it.id_pecah_satuan || '', it.id_persediaan_sumber || '', it.id_persediaan_target || '',
                it.namabarang || '', it.nama_barang_baru || '', it.jumlah_pecah || '', it.jumlah_barang_baru || '',
                it.pecah_satuan_baru || '', it.total_10_sumber || '', it.sa_target || '', it.total_10_target || '',
                it.keterangan || '', it.keterangan_check || ''
            ];
        });
        rebuildGagalGenerateRecalculateData();
        rebuildGagalInsertPersediaanData();
        var rowsGagal = (genRecalcData.gagal_generate_recalculate || []).map(function(it, i) {
            var btnCek = '<button type="button" class="btn btn-xs btn-info btn-gagal-cek-persediaan" data-gagal-idx="' + i + '" title="Cek ke persediaan">'
                + '<i class="fas fa-search"></i> Cek</button>';
            return [
                i + 1, btnCek, it.fase || '', it.aksi || '', it.tabel || '', it.id_sumber || '', it.id_target || '',
                it.namabarang || '', it.satuan || '', it.hpp || '', it.spop || '', it.jumlah || '', it.keterangan || ''
            ];
        });
        var rowsGagalPers = (genRecalcData.gagal_insert_persediaan || []).map(function(it, i) {
            return [
                i + 1, it.fase || '', it.aksi || '', it.tabel || '', it.id_sumber || '', it.id_target || '',
                it.namabarang || '', it.satuan || '', it.hpp || '', it.spop || '', it.jumlah || '', it.keterangan || ''
            ];
        });
        return {
            all: rowsAll, update: rowsUpd, insert: rowsIns, verifikasi: rowsVer, masalah: rowsMasalah,
            pembelian: rowsB, pembelian_update: rowsPU, pembelian_baru: rowsPB,
            unit_produk: rowsUnit, unit_produk_update: rowsUnitU,
            penjualan: rowsPenj, penjualan_update: rowsPenjU,
            produksi: rowsProd, produksi_update: rowsProdU,
            pecah_satuan: rowsPecah, pecah_satuan_update: rowsPecahU,
            gagal_generate_recalculate: rowsGagal,
            gagal_insert_persediaan: rowsGagalPers
        };
    }

    function isGenRecalcFreezeHeaderLabel(text) {
        var t = String(text || '').trim().toLowerCase().replace(/\s+/g, ' ');
        if (!t) {
            return false;
        }
        if (t === 'nama barang' || t === 'nama' || t === 'uraian') {
            return true;
        }
        if (t === 'sa' || t.indexOf('sa ') === 0) {
            return true;
        }
        if (t === 'beli' || t.indexOf('beli ') === 0) {
            return true;
        }
        return false;
    }

    function initGenRecalcTableTemplateCache(force) {
        GEN_RECALC_TABLE_SELECTORS.forEach(function(sel) {
            if (!force && genRecalcTableTemplates[sel]) {
                return;
            }
            var $t = $(sel);
            if (!$t.length) {
                return;
            }
            var $scroll = $t.closest('.gen-recalc-table-scroll');
            if (!$scroll.length) {
                return;
            }
            $scroll.attr('data-gen-recalc-table', sel.replace('#', ''));
            genRecalcTableTemplates[sel] = $scroll.html();
        });
        genRecalcTableTplInited = Object.keys(genRecalcTableTemplates).length > 0;
    }

    function restoreGenRecalcTableShell(sel) {
        if ($(sel).length) {
            return true;
        }
        var slug = String(sel || '').replace('#', '');
        var $scroll = $('.gen-recalc-table-scroll[data-gen-recalc-table="' + slug + '"]');
        var html = genRecalcTableTemplates[sel];
        if ($scroll.length && html) {
            $scroll.html(html);
        }
        return $(sel).length > 0;
    }

    function restoreAllGenRecalcTableShells() {
        initGenRecalcTableTemplateCache();
        GEN_RECALC_TABLE_SELECTORS.forEach(restoreGenRecalcTableShell);
    }

    function cleanupGenRecalcTableWrapper(sel) {
        var $table = $(sel);
        if (!$table.length) {
            return;
        }
        var $scroll = $table.closest('.gen-recalc-table-scroll');
        if (!$scroll.length) {
            return;
        }
        var $paging = $scroll.data('genRecalcPagingBar');
        if ($paging && $paging.length) {
            $paging.remove();
            $scroll.removeData('genRecalcPagingBar');
        }
        var $orphanWrapper = $scroll.children('.dataTables_wrapper');
        if ($orphanWrapper.length) {
            var $moved = $orphanWrapper.find('table' + sel).first();
            if ($moved.length) {
                $orphanWrapper.replaceWith($moved);
            } else {
                $orphanWrapper.remove();
            }
        }
        if (!$scroll.children(sel).length && $table.parent().is($scroll) === false) {
            $scroll.empty().append($table);
        }
        if ($table.find('tbody').length) {
            $table.find('tbody').empty();
        }
        if ($table.find('tfoot tr').length) {
            $table.find('tfoot tr').first().empty();
        }
    }

    function detectGenRecalcFreezeLeftCount(sel) {
        var maxIdx = -1;
        $(sel).find('thead tr:first th').each(function(i) {
            if (isGenRecalcFreezeHeaderLabel($(this).text())) {
                maxIdx = Math.max(maxIdx, i);
            }
        });
        return maxIdx >= 0 ? (maxIdx + 1) : 0;
    }

    function relayoutGenRecalcFixedColumns(dt) {
        if (!dt) {
            return;
        }
        try {
            if (dt.fixedColumns && typeof dt.fixedColumns === 'function') {
                var fcApi = dt.fixedColumns();
                if (fcApi && typeof fcApi.relayout === 'function') {
                    fcApi.relayout();
                    return;
                }
            }
            var settings = dt.settings ? dt.settings()[0] : null;
            if (settings && settings._oFixedColumns && typeof settings._oFixedColumns.fnRedrawLayout === 'function') {
                settings._oFixedColumns.fnRedrawLayout();
            }
        } catch (eFc) {
            /* abaikan */
        }
    }

    function destroyGenRecalcFixedColumns(sel) {
        genRecalcFcStore[sel] = null;
        try {
            var $scroll = $(sel).closest('.gen-recalc-table-scroll');
            $scroll.find('.DTFC_LeftWrapper, .DTFC_RightWrapper, .DTFC_ScrollWrapper').remove();
        } catch (eRm) {
            /* abaikan */
        }
    }

    function initGenRecalcFixedColumns(sel, dt, freezeLeft) {
        if (!dt || !freezeLeft || freezeLeft < 1) {
            return;
        }
        destroyGenRecalcFixedColumns(sel);
        if ($.fn.dataTable && $.fn.dataTable.FixedColumns) {
            try {
                genRecalcFcStore[sel] = new $.fn.dataTable.FixedColumns(dt, {
                    leftColumns: freezeLeft
                });
            } catch (eInitFc) {
                console.warn('FixedColumns gen-recalc:', sel, eInitFc);
            }
        }
        setTimeout(function() {
            try {
                dt.columns.adjust();
            } catch (eAdj) {}
            relayoutGenRecalcFixedColumns(dt);
        }, 100);
    }

    function getGenRecalcDtBaseOptions(sel) {
        var freezeLeft = detectGenRecalcFreezeLeftCount(sel);
        var $table = $(sel);
        var scrollY = getGenRecalcDataTableScrollY($table);
        return {
            scrollX: true,
            scrollY: scrollY + 'px',
            scrollCollapse: true,
            _genRecalcFreezeLeft: freezeLeft
        };
    }

    function destroyGenRecalcDataTable(sel) {
        destroyGenRecalcFixedColumns(sel);
        restoreGenRecalcTableShell(sel);
        if ($.fn.DataTable && $.fn.DataTable.isDataTable(sel)) {
            try {
                $(sel).DataTable().clear().destroy(false);
            } catch (eDestroy) {
                try {
                    $(sel).DataTable().destroy(false);
                } catch (eDestroy2) {}
            }
        }
        cleanupGenRecalcTableWrapper(sel);
        genRecalcDt[sel] = null;
    }

    function destroyAllGenRecalcDataTables() {
        GEN_RECALC_TABLE_SELECTORS.forEach(destroyGenRecalcDataTable);
        destroyAllGenRecalcExtraTables();
        restoreAllGenRecalcTableShells();
    }

    function fillGenRecalcTableSimple(sel, rows) {
        var html = '';
        rows.forEach(function(r) {
            html += '<tr>' + r.map(function(c, ci) {
                var wrapCls = (ci >= r.length - 2) ? ' class="gen-recalc-cell-wrap"' : '';
                return '<td' + wrapCls + '>' + escapeHtmlGen(c) + '</td>';
            }).join('') + '</tr>';
        });
        if (!html) {
            html = '<tr><td colspan="20" class="text-center text-muted">Belum ada data</td></tr>';
        }
        $(sel + ' tbody').html(html);
    }

    function genRecalcDtCreatedRow(row, data) {
        if (!data || !data.length) {
            return;
        }
        var wrapStart = Math.max(0, data.length - 2);
        $('td', row).each(function(i) {
            if (i >= wrapStart) {
                $(this).addClass('gen-recalc-cell-wrap');
            }
        });
    }

    function upsertGenRecalcDataTable(sel, rows, orderCol, footerCells) {
        initGenRecalcTableTemplateCache();
        restoreGenRecalcTableShell(sel);
        if (!$(sel).length) {
            console.warn('GenRecalc table tidak ditemukan:', sel);
            return;
        }
        rows = rows || [];
        $(sel).data('genRecalcAllRows', rows);
        if (footerCells === undefined) {
            footerCells = buildGenRecalcProcessFooterCells(sel, rows);
        }
        footerCells = normalizeGenRecalcFooterCellEntries(footerCells);
        $(sel).data('genRecalcFooterCells', footerCells);
        if (!$.fn.DataTable) {
            fillGenRecalcTableSimple(sel, rows);
            applyGenRecalcSummaryFooter(sel, footerCells);
            return;
        }
        var baseOpts = getGenRecalcDtBaseOptions(sel);
        var freezeLeft = baseOpts._genRecalcFreezeLeft || 0;
        if ($.fn.DataTable.isDataTable(sel)) {
            var dt = $(sel).DataTable();
            dt.clear();
            if (rows.length) {
                dt.rows.add(rows);
            }
            dt.draw(false);
            refreshGenRecalcTableFooter(sel, rows);
            layoutGenRecalcDataTablePaging(sel);
            relayoutGenRecalcFixedColumns(dt);
            genRecalcDt[sel] = dt;
            setTimeout(function() {
                try {
                    dt.columns.adjust().draw(false);
                    refreshGenRecalcTableFooter(sel, rows);
                    layoutGenRecalcDataTablePaging(sel);
                    relayoutGenRecalcFixedColumns(dt);
                } catch (eAdj) {}
            }, 80);
            return;
        }
        genRecalcDt[sel] = $(sel).DataTable($.extend({
            data: rows,
            pageLength: 10,
            order: orderCol !== undefined ? [[orderCol, 'asc']] : [],
            language: genRecalcDtLang,
            autoWidth: true,
            deferRender: true,
            createdRow: genRecalcDtCreatedRow,
            footerCallback: function() {
                refreshGenRecalcTableFooter(sel, $(sel).data('genRecalcAllRows') || rows);
            },
            drawCallback: function() {
                refreshGenRecalcTableFooter(sel, $(sel).data('genRecalcAllRows') || rows);
                layoutGenRecalcDataTablePaging(sel);
                relayoutGenRecalcFixedColumns(genRecalcDt[sel]);
            }
        }, baseOpts));
        applyGenRecalcSummaryFooter(sel, footerCells);
        if (freezeLeft > 0) {
            initGenRecalcFixedColumns(sel, genRecalcDt[sel], freezeLeft);
        }
        setTimeout(function() {
            var dt = genRecalcDt[sel];
            if (dt && dt.columns) {
                try {
                    dt.columns.adjust().draw(false);
                    refreshGenRecalcTableFooter(sel, rows);
                    layoutGenRecalcDataTablePaging(sel);
                    relayoutGenRecalcFixedColumns(dt);
                } catch (eAdjInit) {}
            }
        }, 120);
    }

    function renderGenRecalcDataTables() {
        initGenRecalcTableTemplateCache();
        restoreAllGenRecalcTableShells();
        rebuildGagalGenerateRecalculateData();
        rebuildGagalInsertPersediaanData();
        updateGenRecalcBadges();
        toggleGenRecalcGagalWrap();
        toggleGenRecalcGagalPersediaanWrap();
        toggleGenRecalcPhaseProduksi();
        toggleGenRecalcPhasePenjualan();
        var rows = buildRowsGenRecalc();
        upsertGenRecalcDataTable('#tbl-gen-recalc-persediaan-all', rows.all, 3);
        upsertGenRecalcDataTable('#tbl-gen-recalc-generate-update', rows.update, 2);
        upsertGenRecalcDataTable('#tbl-gen-recalc-generate-insert', rows.insert, 3);
        upsertGenRecalcDataTable('#tbl-gen-recalc-verifikasi', rows.verifikasi, 1);
        upsertGenRecalcDataTable('#tbl-gen-recalc-masalah', rows.masalah, 2);
        upsertGenRecalcDataTable('#tbl-gen-recalc-pembelian', rows.pembelian, 5);
        upsertGenRecalcDataTable('#tbl-gen-recalc-pembelian-update', rows.pembelian_update, 3);
        upsertGenRecalcDataTable('#tbl-gen-recalc-pembelian-baru', rows.pembelian_baru, 3);
        upsertGenRecalcDataTable('#tbl-gen-recalc-unit-produk', rows.unit_produk, 4);
        upsertGenRecalcDataTable('#tbl-gen-recalc-unit-produk-update', rows.unit_produk_update, 3);
        upsertGenRecalcDataTable('#tbl-gen-recalc-penjualan', rows.penjualan, 4);
        upsertGenRecalcDataTable('#tbl-gen-recalc-penjualan-update', rows.penjualan_update, 3);
        upsertGenRecalcDataTable('#tbl-gen-recalc-produksi', rows.produksi, 4);
        upsertGenRecalcDataTable('#tbl-gen-recalc-produksi-update', rows.produksi_update, 3);
        upsertGenRecalcDataTable('#tbl-gen-recalc-pecah-satuan', rows.pecah_satuan, 5);
        upsertGenRecalcDataTable('#tbl-gen-recalc-pecah-satuan-update', rows.pecah_satuan_update, 3);
        upsertGenRecalcDataTable('#tbl-gen-recalc-gagal', rows.gagal_generate_recalculate, 12);
        upsertGenRecalcDataTable('#tbl-gen-recalc-gagal-persediaan', rows.gagal_insert_persediaan, 11);
        renderGenRecalcExtraTables();
        setTimeout(adjustGenRecalcDataTables, 150);
    }

    function adjustGenRecalcDataTables() {
        layoutAllGenRecalcDataTableBoxes();
        Object.keys(genRecalcDt).forEach(function(sel) {
            var dt = genRecalcDt[sel];
            if (dt && dt.columns) {
                try { dt.columns.adjust().draw(false); } catch (eAdj) {}
                applyScrollYToGenRecalcDataTable(dt, $(sel));
                relayoutGenRecalcFixedColumns(dt);
            }
        });
        Object.keys(genRecalcSummaryDt).forEach(function(sel) {
            var dt = genRecalcSummaryDt[sel];
            if (dt && dt.columns) {
                try { dt.columns.adjust().draw(false); } catch (eAdjSum) {}
                relayoutGenRecalcFixedColumns(dt);
            }
        });
    }

    var GEN_RECALC_SUMMARY_TABLES = [
        '#tbl-gen-sum-persediaan-lalu',
        '#tbl-gen-sum-persediaan-target',
        '#tbl-gen-sum-pembelian-semua',
        '#tbl-gen-sum-pembelian-update',
        '#tbl-gen-sum-pembelian-baru',
        '#tbl-gen-sum-persediaan-tidak-masuk',
        '#tbl-gen-sum-pembelian-spop-multi',
        '#tbl-gen-sum-pembelian-spop-single'
    ];

    var genRecalcSummaryDt = {};

    function genRecalcSummaryRowCells(row, keys) {
        keys = keys || [];
        if (Array.isArray(row)) {
            var arrOut = [];
            for (var ai = 0; ai < keys.length; ai++) {
                arrOut.push(row[ai] != null && row[ai] !== '' ? escapeHtmlGen(row[ai]) : '');
            }
            return arrOut;
        }
        return keys.map(function(k) {
            return escapeHtmlGen(row[k] != null ? row[k] : '');
        });
    }

    function formatGenRecalcAngkaSummary(val) {
        if (val === null || val === undefined || val === '') {
            return '';
        }
        var n = parseFloat(String(val).replace(/\./g, '').replace(',', '.'));
        if (isNaN(n)) {
            return escapeHtmlGen(val);
        }
        if (Math.abs(n - Math.round(n)) < 0.0001) {
            return escapeHtmlGen(String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
        }
        return escapeHtmlGen(String(n));
    }

    function ensureGenRecalcSummaryTableHead(sel, headers) {
        if (!headers || !headers.length) {
            return;
        }
        var $row = $(sel).find('thead tr').first();
        if (!$row.length) {
            return;
        }
        var html = '';
        headers.forEach(function(h) {
            html += '<th>' + escapeHtmlGen(h) + '</th>';
        });
        $row.html(html);
    }

    function buildGenRecalcSummaryFooterCells(keys, totals, rows) {
        totals = totals || {};
        rows = rows || [];
        return (keys || []).map(function(key, idx) {
            if (idx === 0) {
                return { html: '<strong>TOTAL</strong>', cls: 'gen-recalc-foot-total-label' };
            }
            if (Object.prototype.hasOwnProperty.call(totals, key) && totals[key] !== null && totals[key] !== '') {
                return {
                    html: '<strong>' + formatGenRecalcAngkaSummary(totals[key]) + '</strong>',
                    cls: 'gen-recalc-foot-num text-right'
                };
            }
            return { html: '', cls: '' };
        });
    }

    function buildGenRecalcSummaryFooterCellsMerged(sel, keys, rows, serverTotals) {
        var sumKeys = inferGenRecalcSumKeysFromObjectKeys(keys, rows);
        var totals = resolveGenRecalcSummaryTotals(rows, keys, serverTotals, sumKeys);
        var fromObjects = buildGenRecalcSummaryFooterCells(keys, totals, rows);
        var packedRows = (rows || []).map(function(r) {
            return genRecalcSummaryRowCells(r, keys);
        });
        var rowMeta = (rows || []).map(function(r) {
            return (r && r.row_type) ? r.row_type : 'detail';
        });
        var fromAuto = buildGenRecalcFooterCellsAuto(sel, packedRows, rowMeta);
        var colCount = Math.max(fromObjects.length, fromAuto.length, keys.length);
        var out = [];
        for (var i = 0; i < colCount; i++) {
            var a = fromAuto[i] || { html: '', cls: '' };
            var b = fromObjects[i] || { html: '', cls: '' };
            if (i === 0) {
                out.push({ html: '<strong>TOTAL</strong>', cls: 'gen-recalc-foot-total-label' });
            } else if (b.html) {
                out.push(b);
            } else if (a.html) {
                out.push(a);
            } else {
                out.push({ html: '', cls: '' });
            }
        }
        return out;
    }

    function sumGenRecalcSummaryRows(rows, sumKeys) {
        var totals = {};
        (sumKeys || []).forEach(function(k) {
            totals[k] = 0;
        });
        (rows || []).forEach(function(row) {
            if (!row || row.row_type === 'subtotal') {
                return;
            }
            (sumKeys || []).forEach(function(k) {
                if (row[k] === null || row[k] === undefined || row[k] === '') {
                    return;
                }
                totals[k] += parseGenRecalcAngkaSum(row[k]);
            });
        });
        return totals;
    }

    function resolveGenRecalcSummaryTotals(rows, keys, serverTotals, sumKeys) {
        var useKeys = (sumKeys && sumKeys.length)
            ? sumKeys
            : inferGenRecalcSumKeysFromObjectKeys(keys, rows);
        var computed = sumGenRecalcSummaryRows(rows, useKeys);
        if (!serverTotals || typeof serverTotals !== 'object') {
            return computed;
        }
        var out = {};
        useKeys.forEach(function(k) {
            if (Object.prototype.hasOwnProperty.call(serverTotals, k) && serverTotals[k] !== null && serverTotals[k] !== '') {
                out[k] = serverTotals[k];
            } else if (Object.prototype.hasOwnProperty.call(computed, k)) {
                out[k] = computed[k];
            }
        });
        return out;
    }

    function layoutGenRecalcDataTablePaging(sel) {
        var $table = $(sel);
        if (!$table.length) {
            return;
        }
        var $scroll = $table.closest('.gen-recalc-table-scroll');
        if (!$scroll.length) {
            return;
        }
        var $wrapper = $table.closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }
        var $pagingBar = $scroll.data('genRecalcPagingBar');
        if (!$pagingBar || !$pagingBar.length) {
            $pagingBar = $('<div class="gen-recalc-dt-paging-bar"></div>');
            $scroll.after($pagingBar);
            $scroll.data('genRecalcPagingBar', $pagingBar);
        }
        $pagingBar.empty();
        $wrapper.find('.dataTables_info, .dataTables_paginate').appendTo($pagingBar);
    }

    function layoutGenRecalcSummaryDataTable(sel) {
        layoutGenRecalcDataTablePaging(sel);
    }

    function refreshGenRecalcTableFooter(sel, rows) {
        var footerCells = buildGenRecalcProcessFooterCells(sel, rows || $(sel).data('genRecalcAllRows') || []);
        footerCells = normalizeGenRecalcFooterCellEntries(footerCells);
        $(sel).data('genRecalcFooterCells', footerCells);
        applyGenRecalcSummaryFooter(sel, footerCells);
    }

    function getGenRecalcSummaryFooterCells(sel) {
        return $(sel).data('genRecalcFooterCells') || [];
    }

    function inferPersediaanKeysFromRow(row, fallbackKeys) {
        if (!row || typeof row !== 'object') {
            return fallbackKeys;
        }
        var preferred = ['no', 'namabarang', 'satuan', 'hpp', 'sa', 'spop', 'beli', 'tuj'];
        var unitOrder = [
            'tgl_keluar', 'sekret', 'cetak', 'grafikita', 'dinas_umum', 'atk_rsud', 'ppbmp_kbs', 'kbs', 'ppbmp',
            'medis', 'siiplah_bosda', 'sembako', 'fc_gose', 'fc_manding', 'fc_psamya', 'kop_mp', 'pu_outsor', 'total_10'
        ];
        var keys = [];
        preferred.forEach(function(k) {
            if (Object.prototype.hasOwnProperty.call(row, k) && keys.indexOf(k) < 0) {
                keys.push(k);
            }
        });
        unitOrder.forEach(function(k) {
            if (k === 'tgl_keluar') {
                return;
            }
            if (!Object.prototype.hasOwnProperty.call(row, k)) {
                return;
            }
            if (keys.indexOf(k) < 0) {
                keys.push(k);
            }
            var nomKey = k + '_nominal';
            if (k !== 'total_10' && Object.prototype.hasOwnProperty.call(row, nomKey) && keys.indexOf(nomKey) < 0) {
                keys.push(nomKey);
            }
        });
        Object.keys(row).forEach(function(k) {
            if (k === 'row_type' || keys.indexOf(k) >= 0) {
                return;
            }
            keys.push(k);
        });
        if (keys.indexOf('nilai_persediaan') >= 0) {
            keys.splice(keys.indexOf('nilai_persediaan'), 1);
            keys.push('nilai_persediaan');
        }
        return keys.length > 4 ? keys : fallbackKeys;
    }

    function inferPersediaanSumKeys(keys, rows) {
        return inferGenRecalcSumKeysFromObjectKeys(keys, rows || []);
    }

    function buildPersediaanHeadersFromKeys(keys) {
        return (keys || []).map(function(k) {
            if (k === 'namabarang') return 'Nama Barang';
            if (k === 'nilai_persediaan') return 'Nilai Persediaan';
            if (k === 'total_10') return 'Total 10';
            if (k.slice(-8) === '_nominal') {
                return k.replace(/_nominal$/, '').replace(/_/g, ' ') + ' Nominal';
            }
            return k.charAt(0).toUpperCase() + k.slice(1).replace(/_/g, ' ');
        });
    }

    function syncGenRecalcPersediaanMeta(meta, sampleRow) {
        meta = meta || {};
        var fallbackKeys = ['no', 'namabarang', 'satuan', 'hpp', 'sa', 'spop', 'beli', 'tuj', 'total_10', 'nilai_persediaan'];
        var persKeys = (meta.persediaan_keys && meta.persediaan_keys.length)
            ? meta.persediaan_keys.slice()
            : fallbackKeys.slice();
        var persSumKeys = (meta.persediaan_sum_keys && meta.persediaan_sum_keys.length)
            ? meta.persediaan_sum_keys.slice()
            : [];

        if (sampleRow) {
            var inferred = inferPersediaanKeysFromRow(sampleRow, persKeys);
            if (inferred.length > persKeys.length) {
                persKeys = inferred;
            }
        }
        var persHeaders = buildPersediaanHeadersFromKeys(persKeys);
        if (!persSumKeys.length) {
            persSumKeys = inferPersediaanSumKeys(persKeys, sampleRow ? [sampleRow] : []);
        }
        return {
            persKeys: persKeys,
            persSumKeys: persSumKeys,
            persHeaders: persHeaders
        };
    }

    function buildGenRecalcDtColumns(colCount) {
        var cols = [];
        for (var i = 0; i < colCount; i++) {
            cols.push({ data: i, defaultContent: '' });
        }
        return cols;
    }

    function destroyGenRecalcSummaryTable(sel) {
        if (!$.fn.DataTable) {
            return;
        }
        destroyGenRecalcFixedColumns(sel);
        var $table = $(sel);
        if (!$table.length) {
            return;
        }
        var $scroll = $table.closest('.gen-recalc-table-scroll');
        if ($scroll.length) {
            var $paging = $scroll.data('genRecalcPagingBar');
            if ($paging && $paging.length) {
                $paging.remove();
                $scroll.removeData('genRecalcPagingBar');
            }
        }
        if ($.fn.DataTable.isDataTable(sel)) {
            try {
                $table.DataTable().destroy(false);
            } catch (eDestroySum) {}
            delete genRecalcSummaryDt[sel];
        }
        if ($scroll.length) {
            var $orphanWrapper = $scroll.children('.dataTables_wrapper');
            if ($orphanWrapper.length) {
                var $moved = $orphanWrapper.find('table' + sel).first();
                if ($moved.length) {
                    $orphanWrapper.replaceWith($moved);
                } else {
                    $orphanWrapper.remove();
                }
            }
            if (!$scroll.children(sel).length && $table.parent().is($scroll) === false && $table.length) {
                $scroll.empty().append($table);
            }
        }
        $table.removeData('genRecalcColCount');
        $table.removeData('genRecalcFooterCells');
        $table.removeData('genRecalcRowMeta');
        if ($table.find('tbody').length) {
            $table.find('tbody').empty();
        }
        if ($table.find('tfoot tr').length) {
            $table.find('tfoot tr').first().empty();
        }
    }

    function destroyAllGenRecalcSummaryTables() {
        GEN_RECALC_SUMMARY_TABLES.forEach(destroyGenRecalcSummaryTable);
    }

    function getGenRecalcTableColCount(sel) {
        var thCount = $(sel).find('thead tr:first th').length;
        if (thCount > 0) {
            return thCount;
        }
        var footerCells = $(sel).data('genRecalcFooterCells') || [];
        return footerCells.length || 0;
    }

    function padGenRecalcSummaryRowCells(cells, colCount) {
        var out = Array.isArray(cells) ? cells.slice() : [];
        while (out.length < colCount) {
            out.push('');
        }
        if (out.length > colCount) {
            out.length = colCount;
        }
        return out;
    }

    function applyGenRecalcSummaryFooter(sel, footerCells) {
        var $tfoot = $(sel).find('tfoot tr').first();
        if (!$tfoot.length) {
            $(sel).append('<tfoot><tr></tr></tfoot>');
            $tfoot = $(sel).find('tfoot tr').first();
        }
        footerCells = normalizeGenRecalcFooterCellEntries(footerCells || []);
        if (!footerCells.length) {
            $tfoot.empty();
            return;
        }
        $tfoot.html(footerCells.map(function(c) {
            var cls = c.cls ? (' class="' + c.cls + '"') : '';
            return '<th' + cls + '>' + c.html + '</th>';
        }).join(''));
    }

    function genRecalcSummaryRowPack(r, keys) {
        return {
            cells: genRecalcSummaryRowCells(r, keys),
            row_type: (r && r.row_type) ? r.row_type : 'detail'
        };
    }

    function normalizeGenRecalcSummaryRows(rows) {
        var dtRows = [];
        var rowMeta = [];
        (rows || []).forEach(function(item) {
            if (item && item.cells && Array.isArray(item.cells)) {
                dtRows.push(item.cells);
                rowMeta.push(item.row_type || 'detail');
            } else {
                dtRows.push(item);
                rowMeta.push('detail');
            }
        });
        return { dtRows: dtRows, rowMeta: rowMeta };
    }

    function applyGenRecalcSummaryRowClasses(sel, rowMeta) {
        var $table = $(sel);
        if (!$table.length || !$.fn.DataTable || !$.fn.DataTable.isDataTable(sel)) {
            return;
        }
        var api = $table.DataTable();
        api.rows().every(function(idx) {
            var type = rowMeta[idx] || 'detail';
            if (type === 'subtotal') {
                $(this.node()).addClass('gen-recalc-row-subtotal');
            } else {
                $(this.node()).removeClass('gen-recalc-row-subtotal');
            }
        });
    }

    function upsertGenRecalcSummaryTable(sel, rows, orderCol, footerCells, forceRebuild, colCount, headers) {
        if (!$.fn.DataTable) {
            return;
        }
        colCount = parseInt(colCount, 10) || 0;
        if (!colCount && footerCells && footerCells.length) {
            colCount = footerCells.length;
        }
        if (!colCount && headers && headers.length) {
            colCount = headers.length;
        }
        if (!colCount) {
            colCount = getGenRecalcTableColCount(sel);
        }
        if (!colCount) {
            return;
        }

        destroyGenRecalcSummaryTable(sel);

        if (headers && headers.length) {
            ensureGenRecalcSummaryTableHead(sel, headers);
        }

        var packed = normalizeGenRecalcSummaryRows(rows);
        var dtRows = packed.dtRows.map(function(row) {
            return padGenRecalcSummaryRowCells(row, colCount);
        });
        var rowMeta = packed.rowMeta;

        footerCells = padGenRecalcSummaryRowCells(footerCells || [], colCount);
        footerCells = normalizeGenRecalcFooterCellEntries(footerCells);
        if (!footerCells.length || footerCells.every(function(c) { return !c.html; })) {
            footerCells = buildGenRecalcFooterCellsAuto(sel, dtRows, rowMeta);
        }
        $(sel).data('genRecalcColCount', colCount);
        $(sel).data('genRecalcFooterCells', footerCells);
        $(sel).data('genRecalcAllRows', dtRows);
        $(sel).data('genRecalcRowMeta', rowMeta);

        var baseOpts = getGenRecalcDtBaseOptions(sel);
        var freezeLeft = baseOpts._genRecalcFreezeLeft || colCount;

        genRecalcSummaryDt[sel] = $(sel).DataTable($.extend({
            data: dtRows,
            columns: buildGenRecalcDtColumns(colCount),
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
            order: orderCol !== undefined ? [[orderCol, 'asc']] : [],
            language: genRecalcDtLang,
            autoWidth: true,
            deferRender: true,
            createdRow: function(row, data, dataIndex) {
                var meta = $(sel).data('genRecalcRowMeta') || [];
                if (meta[dataIndex] === 'subtotal') {
                    $(row).addClass('gen-recalc-row-subtotal');
                }
            },
            footerCallback: function() {
                applyGenRecalcSummaryFooter(sel, getGenRecalcSummaryFooterCells(sel));
            },
            drawCallback: function() {
                applyGenRecalcSummaryFooter(sel, getGenRecalcSummaryFooterCells(sel));
                layoutGenRecalcSummaryDataTable(sel);
                relayoutGenRecalcFixedColumns(genRecalcSummaryDt[sel]);
            }
        }, baseOpts));
        applyGenRecalcSummaryFooter(sel, footerCells);
        applyGenRecalcSummaryRowClasses(sel, rowMeta);
        layoutGenRecalcSummaryDataTable(sel);
        if (freezeLeft > 0) {
            initGenRecalcFixedColumns(sel, genRecalcSummaryDt[sel], freezeLeft);
        }
    }

    function renderGenRecalcSummaryTables(payload) {
        payload = payload || {};
        destroyAllGenRecalcSummaryTables();

        var meta = payload.rekap_meta || {};

        var pl = payload.persediaan_bulan_lalu || [];
        var pt = payload.persediaan_total_target || [];
        var pb = payload.pembelian_semua || [];
        var pu = payload.pembelian_update_beli || [];
        var pnb = payload.pembelian_insert_baru || [];
        var ptm = payload.persediaan_sumber_tidak_masuk || [];
        var psm = payload.pembelian_spop_multi || [];
        var pss = payload.pembelian_spop_single || [];

        var samplePersRow = pl[0] || pt[0] || ptm[0] || null;
        var persMeta = syncGenRecalcPersediaanMeta(meta, samplePersRow);
        var persKeys = persMeta.persKeys;
        var persSumKeys = persMeta.persSumKeys;
        var persHeaders = persMeta.persHeaders;

        var spopMultiGrup = parseInt(payload.pembelian_spop_multi_grup_count, 10) || 0;
        var spopMultiDetailCount = 0;
        psm.forEach(function(r) {
            if (!r || r.row_type === 'subtotal') {
                return;
            }
            spopMultiDetailCount++;
        });

        $('#gen-sum-count-persediaan-lalu').text(pl.length);
        $('#gen-sum-count-persediaan-target').text(pt.length);
        $('#gen-sum-count-pembelian-semua').text(pb.length);
        $('#gen-sum-count-pembelian-update').text(pu.length);
        $('#gen-sum-count-pembelian-baru').text(pnb.length);
        $('#gen-sum-count-persediaan-tidak-masuk').text(ptm.length);
        $('#gen-sum-count-pembelian-spop-multi').text(spopMultiGrup);
        $('#gen-sum-count-pembelian-spop-single').text(pss.length);
        $('#gen-sum-label-pembelian-spop-multi').text(
            spopMultiGrup > 0
                ? '(' + spopMultiDetailCount + ' baris detail + ' + spopMultiGrup + ' baris subtotal SPOP)'
                : ''
        );

        if (payload.bulan_sumber_label) {
            $('#gen-sum-label-persediaan-lalu').text('(Bulan ' + payload.bulan_sumber_label + ')');
        }
        if (payload.bulan_label) {
            $('#gen-recalc-summary-intro').html(
                'Rekap hasil generate &amp; recalculate pembelian — bulan target <strong>' + escapeHtmlGen(payload.bulan_label) + '</strong>'
                + (payload.bulan_sumber_label ? ' — sumber generate: <strong>' + escapeHtmlGen(payload.bulan_sumber_label) + '</strong>' : '')
                + '. Scroll hanya di dalam kotak tabel (border hijau).'
            );
        }

        var pembelianSemuaKeys = ['no', 'uraian', 'satuan', 'harga_satuan', 'jumlah', 'spop', 'tgl_po'];
        var pembelianSpopKeys = ['no', 'status_persediaan', 'id_pembelian', 'uraian', 'satuan', 'harga_satuan', 'jumlah', 'spop', 'tgl_po', 'record_grup', 'keterangan_baris'];
        var pembelianUpdateKeys = ['no', 'aksi', 'id_pembelian', 'id_persediaan', 'namabarang', 'satuan', 'hpp', 'spop', 'jumlah_pembelian', 'record_grup', 'beli_lama', 'beli_baru', 'total_10', 'keterangan'];
        var pembelianBaruKeys = ['no', 'aksi', 'id_pembelian', 'id_persediaan', 'namabarang', 'satuan', 'hpp', 'spop', 'jumlah_pembelian', 'record_grup', 'beli_baru', 'total_10', 'keterangan'];
        var pembelianUpdateSumKeys = inferGenRecalcSumKeysFromObjectKeys(pembelianUpdateKeys, pu);
        var pembelianBaruSumKeys = inferGenRecalcSumKeysFromObjectKeys(pembelianBaruKeys, pnb);
        var pembelianSemuaSumKeys = inferGenRecalcSumKeysFromObjectKeys(pembelianSemuaKeys, pb);
        var pembelianSpopSumKeys = inferGenRecalcSumKeysFromObjectKeys(pembelianSpopKeys, psm);
        var persSumKeysPl = inferGenRecalcSumKeysFromObjectKeys(persKeys, pl);
        var persSumKeysPt = inferGenRecalcSumKeysFromObjectKeys(persKeys, pt);
        var persSumKeysPtm = inferGenRecalcSumKeysFromObjectKeys(persKeys, ptm);

        var plTotals = resolveGenRecalcSummaryTotals(pl, persKeys, payload.persediaan_bulan_lalu_totals, persSumKeysPl);
        var ptTotals = resolveGenRecalcSummaryTotals(pt, persKeys, payload.persediaan_total_target_totals, persSumKeysPt);
        var ptmTotals = resolveGenRecalcSummaryTotals(ptm, persKeys, payload.persediaan_sumber_tidak_masuk_totals, persSumKeysPtm);
        var pbTotals = resolveGenRecalcSummaryTotals(pb, pembelianSemuaKeys, payload.pembelian_semua_totals, pembelianSemuaSumKeys);
        var puTotals = resolveGenRecalcSummaryTotals(pu, pembelianUpdateKeys, payload.pembelian_update_beli_totals, pembelianUpdateSumKeys);
        var pnbTotals = resolveGenRecalcSummaryTotals(pnb, pembelianBaruKeys, payload.pembelian_insert_baru_totals, pembelianBaruSumKeys);
        var psmTotals = resolveGenRecalcSummaryTotals(psm, pembelianSpopKeys, payload.pembelian_spop_multi_totals, pembelianSpopSumKeys);
        var pssTotals = resolveGenRecalcSummaryTotals(pss, pembelianSpopKeys, payload.pembelian_spop_single_totals, pembelianSpopSumKeys);

        upsertGenRecalcSummaryTable('#tbl-gen-sum-persediaan-lalu', pl.map(function(r) {
            return genRecalcSummaryRowCells(r, persKeys);
        }), 1, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-sum-persediaan-lalu', persKeys, pl, plTotals), true, persKeys.length, persHeaders);
        upsertGenRecalcSummaryTable('#tbl-gen-sum-persediaan-target', pt.map(function(r) {
            return genRecalcSummaryRowCells(r, persKeys);
        }), 1, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-sum-persediaan-target', persKeys, pt, ptTotals), true, persKeys.length, persHeaders);
        upsertGenRecalcSummaryTable('#tbl-gen-sum-pembelian-semua', pb.map(function(r) {
            return genRecalcSummaryRowCells(r, pembelianSemuaKeys);
        }), 1, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-sum-pembelian-semua', pembelianSemuaKeys, pb, pbTotals), true, pembelianSemuaKeys.length);
        upsertGenRecalcSummaryTable('#tbl-gen-sum-pembelian-update', pu.map(function(r) {
            return genRecalcSummaryRowCells(r, pembelianUpdateKeys);
        }), 1, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-sum-pembelian-update', pembelianUpdateKeys, pu, puTotals), true, pembelianUpdateKeys.length);
        upsertGenRecalcSummaryTable('#tbl-gen-sum-pembelian-baru', pnb.map(function(r) {
            return genRecalcSummaryRowCells(r, pembelianBaruKeys);
        }), 1, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-sum-pembelian-baru', pembelianBaruKeys, pnb, pnbTotals), true, pembelianBaruKeys.length);
        upsertGenRecalcSummaryTable('#tbl-gen-sum-persediaan-tidak-masuk', ptm.map(function(r) {
            return genRecalcSummaryRowCells(r, persKeys);
        }), 1, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-sum-persediaan-tidak-masuk', persKeys, ptm, ptmTotals), true, persKeys.length, persHeaders);
        upsertGenRecalcSummaryTable('#tbl-gen-sum-pembelian-spop-multi', psm.map(function(r) {
            return genRecalcSummaryRowPack(r, pembelianSpopKeys);
        }), 7, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-sum-pembelian-spop-multi', pembelianSpopKeys, psm, psmTotals), true, pembelianSpopKeys.length);
        upsertGenRecalcSummaryTable('#tbl-gen-sum-pembelian-spop-single', pss.map(function(r) {
            return genRecalcSummaryRowPack(r, pembelianSpopKeys);
        }), 2, buildGenRecalcSummaryFooterCellsMerged('#tbl-gen-sum-pembelian-spop-single', pembelianSpopKeys, pss, pssTotals), true, pembelianSpopKeys.length);

        setTimeout(adjustGenRecalcDataTables, 120);
    }

    function loadGenRecalcSummaryTablesFromServer(bulanKey) {
        if (!bulanKey || !userCanGeneratePersediaan || !urlGenRecalcSummaryTables) {
            return;
        }
        var fd = new FormData();
        fd.append('bulan', bulanKey);
        fetch(urlGenRecalcSummaryTables, {
            method: 'POST',
            body: fd,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res && res.ok) {
                renderGenRecalcSummaryTables(res);
            }
        })
        .catch(function(err) {
            console.warn('GenRecalc summary tables:', err);
        });
    }

    function exportGenRecalcSummaryExcel(jenis) {
        if (!urlExcelGenRecalcSummary) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'URL export Excel ringkasan tidak tersedia.' });
            return;
        }
        var bulanKey = getBulanTargetGenerate();
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Bulan belum dipilih', text: 'Pilih bulan dan tahun target terlebih dahulu.' });
            return;
        }
        var formData = new FormData();
        formData.append('bulan', bulanKey);
        formData.append('jenis', jenis || '');
        tampilkanSwalExcelProgress();
        fetch(urlExcelGenRecalcSummary, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({ icon: 'success', title: 'Selesai', text: 'File Excel berhasil diunduh.', timer: 1800, showConfirmButton: false });
        })
        .catch(function(err) {
            if (excelProgressTimer) {
                clearInterval(excelProgressTimer);
                excelProgressTimer = null;
            }
            Swal.fire({ icon: 'error', title: 'Gagal', text: err && err.message ? err.message : 'Export Excel gagal.' });
        });
    }

    function initGenRecalcDataTablesEmpty() {
        renderGenRecalcDataTables();
    }

    var GEN_PROSES_TABLE_SELECTORS = [
        '#table-gen-proses-sumber-barang',
        '#table-gen-proses-sumber-jasa',
        '#table-gen-proses-target-barang',
        '#table-gen-proses-target-jasa',
        '#table-stock-bulanan-sumber',
        '#table-stock-bulanan-pembelian',
        '#table-stock-bulanan-pembelian-update',
        '#table-stock-bulanan-pembelian-baru',
        '#table-stock-bulanan-bahan-proses',
        '#table-stock-bulanan-bahan-tidak-terproses',
        '#table-gen-tracking-updated',
        '#table-gen-tracking-untouched',
        '#table-gen-tracking-inserted',
        '#table-gen-tracking-purchase-comparison',
        '#table-gen-tracking-source-transactions',
        '#table-gen-manual-compare-summary'
    ];

    function destroyGenerateProsesPersediaanTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().destroy();
                } catch (eDestroy) {}
            }
            if (dtPersediaanStore && dtPersediaanStore[sel]) {
                delete dtPersediaanStore[sel];
            }
            if (dtPersediaanFcStore && dtPersediaanFcStore[sel]) {
                delete dtPersediaanFcStore[sel];
            }
        });
    }

    function initGenerateProsesPersediaanTables() {
        GEN_PROSES_TABLE_SELECTORS.forEach(function(sel) {
            if ($(sel).length) {
                initPersediaanTabDataTable(sel);
            }
        });
        setTimeout(adjustPersediaanTabDataTables, 150);
    }

    function loadGenerateProsesPersediaanView(bulanKey, options) {
        options = options || {};
        return new Promise(function(resolve) {
            // Jangan timpa UI verifikasi generate (Data Persediaan Bulan Sebelumnya)
            if ($('#tbl-gen-copy-bulan-sebelumnya').length || $('#gen-copy-sumber-wrap').length) {
                if (lastGenVerifyResult) {
                    try { renderGenCopyBulanSebelumnyaTable(lastGenVerifyResult); } catch (eR) {}
                }
                resolve({ ok: true, key: 'persediaan', skipped: true });
                return;
            }
            if (!bulanKey || !urlGenerateProsesPersediaanView) {
                resolve({ ok: false, key: 'persediaan' });
                return;
            }
            destroyGenerateProsesPersediaanTables();
            $('#gen-proses-persediaan-mount').html(
                '<div class="text-center py-5 text-muted">'
                + '<i class="fas fa-spinner fa-spin fa-2x mb-3 d-block"></i>'
                + 'Memuat data persediaan proses generate...</div>'
            );

            $.ajax({
                url: urlGenerateProsesPersediaanView,
                type: 'POST',
                dataType: 'json',
                data: { bulan: bulanKey }
            }).done(function(res) {
                if (!res || !res.ok) {
                    $('#gen-proses-persediaan-mount').html(
                        '<div class="alert alert-danger mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memuat tampilan proses generate.') + '</div>'
                    );
                    resolve({ ok: false, key: 'persediaan' });
                    return;
                }
                $('#gen-proses-persediaan-mount').html(res.html || '');
                genProsesLastLoadedBulan = bulanKey;
                genRecalcV2ProsesReady = true;
                updateGenProsesSummaryFromRekap(res);
                saveGenProsesLocalBox(bulanKey, 'persediaan', res.html || '');
                initGenerateProsesPersediaanTables();
                setTimeout(function() {
                    if (!options.skipScroll && $('#gen-recalc-result-wrap').length) {
                        $('html, body').animate({ scrollTop: $('#gen-recalc-result-wrap').offset().top - 70 }, 400);
                    }
                    resolve({ ok: true, key: 'persediaan' });
                }, options.initDelay || 100);
            }).fail(function() {
                $('#gen-proses-persediaan-mount').html(
                    '<div class="alert alert-danger mb-0">Gagal menghubungi server untuk memuat data proses generate.</div>'
                );
                resolve({ ok: false, key: 'persediaan' });
            });
        });
    }

    $(document).on('shown.bs.tab', '#gen-proses-persediaan-mount a[data-toggle="pill"]', function() {
        setTimeout(adjustPersediaanTabDataTables, 120);
    });

    var GEN_PROSES_DT_SCROLL_Y = '400px';

    function genProsesDtParseNum(val) {
        if (val == null || val === '') {
            return 0;
        }
        var s = String(val).replace(/<[^>]*>/g, '').trim();
        if (s === '' || s === '—' || s === '-') {
            return 0;
        }
        s = s.replace(/\./g, '').replace(/,/g, '.');
        s = s.replace(/[^\d.-]/g, '');
        var n = parseFloat(s);
        return isNaN(n) ? 0 : n;
    }

    function genProsesDtFormatQty(n) {
        return Number(n).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 3 });
    }

    function genProsesDtFormatNom(n) {
        return Number(n).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    function genProsesDtSumColumn(api, colIdx) {
        if (colIdx === undefined || colIdx === null || isNaN(colIdx) || colIdx < 0) {
            return 0;
        }
        return api.column(colIdx, { search: 'applied' }).data().reduce(function(acc, val) {
            return acc + genProsesDtParseNum(val);
        }, 0);
    }

    function genProsesDtFooterCallbackTwoCols(jumlahKey, hargaKey) {
        return function() {
            var api = this.api();
            var $node = $(api.table().node());
            var jumlahIdx = parseInt($node.data(jumlahKey), 10);
            var hargaIdx = parseInt($node.data(hargaKey), 10);
            if (isNaN(jumlahIdx) || isNaN(hargaIdx)) {
                return;
            }
            var sumJumlah = genProsesDtSumColumn(api, jumlahIdx);
            var sumHarga = genProsesDtSumColumn(api, hargaIdx);
            $(api.table().footer()).find('th').each(function(i) {
                if (i === 0) {
                    $(this).html('<strong>TOTAL</strong>');
                } else if (i === jumlahIdx) {
                    $(this).html('<strong>' + genProsesDtFormatQty(sumJumlah) + '</strong>');
                } else if (i === hargaIdx) {
                    $(this).html('<strong>' + genProsesDtFormatNom(sumHarga) + '</strong>');
                } else {
                    $(this).html('');
                }
            });
        };
    }

    function genProsesDtFooterCallbackProduksiRiil() {
        return function() {
            var api = this.api();
            var $node = $(api.table().node());
            var jumlahIdx = parseInt($node.data('col-jumlah'), 10);
            var nominalIdx = parseInt($node.data('col-nominal'), 10);
            var bahanIdx = parseInt($node.data('col-bahan'), 10);
            var marginIdx = parseInt($node.data('col-margin'), 10);
            var sums = {};
            sums[jumlahIdx] = { v: genProsesDtSumColumn(api, jumlahIdx), fmt: 'qty' };
            sums[nominalIdx] = { v: genProsesDtSumColumn(api, nominalIdx), fmt: 'nom' };
            sums[bahanIdx] = { v: genProsesDtSumColumn(api, bahanIdx), fmt: 'nom' };
            sums[marginIdx] = { v: genProsesDtSumColumn(api, marginIdx), fmt: 'nom' };
            $(api.table().footer()).find('th').each(function(i) {
                if (i === 0) {
                    $(this).html('<strong>TOTAL</strong>');
                } else if (sums[i]) {
                    var txt = sums[i].fmt === 'qty'
                        ? genProsesDtFormatQty(sums[i].v)
                        : genProsesDtFormatNom(sums[i].v);
                    $(this).html('<strong>' + txt + '</strong>');
                } else {
                    $(this).html('');
                }
            });
        };
    }

    function genProsesDtLang(emptyMsg) {
        return {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ baris',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ baris',
            paginate: { previous: '‹', next: '›' },
            zeroRecords: emptyMsg || 'Tidak ada data',
            emptyTable: emptyMsg || 'Tidak ada data'
        };
    }

    function genProsesDtScrollOpts(extra) {
        var base = {
            scrollX: true,
            scrollY: GEN_PROSES_DT_SCROLL_Y,
            scrollCollapse: true,
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
            columnDefs: [
                { targets: '_all', defaultContent: '' }
            ]
        };
        return $.extend(true, base, extra || {});
    }

    var GEN_PROSES_PEMBELIAN_TABLE_SELECTORS = [
        '#table-gen-proses-pembelian-barang',
        '#table-gen-proses-pembelian-jasa'
    ];

    function destroyGenerateProsesPembelianTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_PEMBELIAN_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().destroy();
                } catch (eDestroyPem) {}
            }
        });
    }

    function initOneGenerateProsesPembelianTable(sel) {
        if (!$.fn.DataTable || !sel || !$(sel).length || $.fn.DataTable.isDataTable(sel)) {
            return;
        }
        var $table = $(sel);
        var emptyMsg = $table.data('empty-msg') || 'Tidak ada data pembelian pada bulan ini.';
        $table.DataTable(genProsesDtScrollOpts({
            order: [[1, 'asc']],
            language: genProsesDtLang(emptyMsg),
            footerCallback: genProsesDtFooterCallbackTwoCols('col-jumlah', 'col-harga-total')
        }));
    }

    function initGenerateProsesPembelianTables() {
        if (!$.fn.DataTable) {
            return;
        }
        var $activePane = $('#gen-proses-pembelian-mount .tab-pane.active');
        if ($activePane.length) {
            $activePane.find('table.gen-proses-pembelian-dt').each(function() {
                initOneGenerateProsesPembelianTable('#' + this.id);
            });
        } else {
            initOneGenerateProsesPembelianTable('#table-gen-proses-pembelian-barang');
        }
    }

    function adjustGenerateProsesPembelianTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_PEMBELIAN_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().columns.adjust();
                } catch (eAdjPem) {}
            }
        });
    }

    function loadGenerateProsesPembelianView(bulanKey, options) {
        options = options || {};
        return new Promise(function(resolve) {
            // Jangan timpa UI verifikasi generate (tab pembelian di persediaan / belum ada)
            if ($('#tbl-gen-pembelian-barang-matched').length || $('#badge-gen-pem-barang-match').length) {
                if (lastGenVerifyResult) {
                    try { renderGenPembelianApplyTables(lastGenVerifyResult); } catch (eP) {}
                }
                resolve({ ok: true, key: 'pembelian', skipped: true });
                return;
            }
            if (!bulanKey || !urlGenerateProsesPembelianView) {
                resolve({ ok: false, key: 'pembelian' });
                return;
            }
            destroyGenerateProsesPembelianTables();
            $('#gen-proses-pembelian-mount').html(
                '<div class="text-center py-5 text-muted">'
                + '<i class="fas fa-spinner fa-spin fa-2x mb-3 d-block"></i>'
                + 'Memuat data verifikasi pembelian...</div>'
            );

            $.ajax({
                url: urlGenerateProsesPembelianView,
                type: 'POST',
                dataType: 'json',
                data: { bulan: bulanKey }
            }).done(function(res) {
                if (!res || !res.ok) {
                    $('#gen-proses-pembelian-mount').html(
                        '<div class="alert alert-danger mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memuat tampilan proses pembelian.') + '</div>'
                    );
                    resolve({ ok: false, key: 'pembelian' });
                    return;
                }
                $('#gen-proses-pembelian-mount').html(res.html || '');
                genProsesPembelianLastLoadedBulan = bulanKey;
                saveGenProsesLocalBox(bulanKey, 'pembelian', res.html || '');
                initGenerateProsesPembelianTables();
                setTimeout(function() {
                    resolve({ ok: true, key: 'pembelian' });
                }, options.initDelay || 80);
            }).fail(function() {
                $('#gen-proses-pembelian-mount').html(
                    '<div class="alert alert-danger mb-0">Gagal menghubungi server untuk memuat data proses pembelian.</div>'
                );
                resolve({ ok: false, key: 'pembelian' });
            });
        });
    }

    $(document).on('shown.bs.tab', '#gen-proses-pembelian-mount a[data-toggle="pill"]', function(e) {
        var target = $(e.target).closest('a[data-toggle="pill"]').attr('href') || '';
        if (target) {
            $(target).find('table.gen-proses-pembelian-dt').each(function() {
                initOneGenerateProsesPembelianTable('#' + this.id);
            });
        }
        setTimeout(adjustGenerateProsesPembelianTables, 120);
    });

    var GEN_PROSES_PRODUKSI_TABLE_SELECTORS = [
        '#table-gen-proses-produksi-riil'
    ];

    function destroyGenerateProsesProduksiTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_PRODUKSI_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().destroy();
                } catch (eDestroyProd) {}
            }
        });
    }

    function adjustGenerateProsesProduksiTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_PRODUKSI_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().columns.adjust();
                } catch (eAdjProd) {}
            }
        });
    }

    function initOneGenerateProsesProduksiTable(sel) {
        if (!$.fn.DataTable || !sel || !$(sel).length || $.fn.DataTable.isDataTable(sel)) {
            return;
        }
        var $table = $(sel);
        var emptyMsg = $table.data('empty-msg') || 'Tidak ada data produksi riil pada bulan ini.';
        $table.DataTable(genProsesDtScrollOpts({
            order: [[1, 'asc']],
            language: genProsesDtLang(emptyMsg),
            footerCallback: genProsesDtFooterCallbackProduksiRiil()
        }));
    }

    function initGenerateProsesProduksiTables() {
        if (!$.fn.DataTable) {
            return;
        }
        // Init tabel di tab aktif dulu, lalu yang lain
        var $activePane = $('#gen-proses-produksi-mount .tab-pane.active');
        if ($activePane.length) {
            $activePane.find('table.gen-proses-produksi-dt').each(function() {
                initOneGenerateProsesProduksiTable('#' + this.id);
            });
        }
        GEN_PROSES_PRODUKSI_TABLE_SELECTORS.forEach(function(sel) {
            initOneGenerateProsesProduksiTable(sel);
        });
        setTimeout(adjustGenerateProsesProduksiTables, 120);
    }

    function loadGenerateProsesProduksiView(bulanKey, options) {
        options = options || {};
        return new Promise(function(resolve) {
            // Jangan timpa UI verifikasi generate (tbl-gen-produksi-insert)
            if ($('#tbl-gen-produksi-insert').length || $('#gen-produksi-badge').length) {
                if (lastGenVerifyResult) {
                    try { renderGenProduksiTables(lastGenVerifyResult); } catch (ePr) {}
                }
                resolve({ ok: true, key: 'produksi', skipped: true });
                return;
            }
            if (!bulanKey || !urlGenerateProsesProduksiView) {
                resolve({ ok: false, key: 'produksi' });
                return;
            }
            destroyGenerateProsesProduksiTables();
            $('#gen-proses-produksi-mount').html(
                '<div class="text-center py-5 text-muted">'
                + '<i class="fas fa-spinner fa-spin fa-2x mb-3 d-block"></i>'
                + 'Memuat data verifikasi produksi...</div>'
            );

            $.ajax({
                url: urlGenerateProsesProduksiView,
                type: 'POST',
                dataType: 'json',
                data: { bulan: bulanKey }
            }).done(function(res) {
                if (!res || !res.ok) {
                    $('#gen-proses-produksi-mount').html(
                        '<div class="alert alert-danger mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memuat tampilan proses produksi.') + '</div>'
                    );
                    resolve({ ok: false, key: 'produksi' });
                    return;
                }
                $('#gen-proses-produksi-mount').html(res.html || '');
                genProsesProduksiLastLoadedBulan = bulanKey;
                saveGenProsesLocalBox(bulanKey, 'produksi', res.html || '');
                initGenerateProsesProduksiTables();
                setTimeout(function() {
                    resolve({ ok: true, key: 'produksi' });
                }, options.initDelay || 80);
            }).fail(function() {
                $('#gen-proses-produksi-mount').html(
                    '<div class="alert alert-danger mb-0">Gagal menghubungi server untuk memuat data proses produksi.</div>'
                );
                resolve({ ok: false, key: 'produksi' });
            });
        });
    }

    $(document).on('shown.bs.tab', '#gen-proses-produksi-mount a[data-toggle="pill"]', function(e) {
        var target = $(e.target).closest('a[data-toggle="pill"]').attr('href') || '';
        if (target) {
            $(target).find('table.gen-proses-produksi-dt').each(function() {
                initOneGenerateProsesProduksiTable('#' + this.id);
            });
        }
        setTimeout(adjustGenerateProsesProduksiTables, 120);
    });

    var GEN_PROSES_PECAH_TABLE_SELECTORS = [
        '#table-gen-proses-pecah-all',
        '#table-gen-proses-pecah-update',
        '#table-gen-proses-pecah-gagal'
    ];

    function destroyGenerateProsesPecahSatuanTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_PECAH_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().destroy();
                } catch (eDestroyPecah) {}
            }
        });
    }

    function initOneGenerateProsesPecahSatuanTable(sel) {
        if (!$.fn.DataTable || !sel || !$(sel).length || $.fn.DataTable.isDataTable(sel)) {
            return;
        }
        var $table = $(sel);
        var emptyMsg = $table.data('empty-msg') || 'Tidak ada data pecah satuan';
        $table.DataTable(genProsesDtScrollOpts({
            order: [[3, 'asc']],
            language: genProsesDtLang(emptyMsg)
        }));
    }

    function initGenerateProsesPecahSatuanTables() {
        if (!$.fn.DataTable) {
            return;
        }
        var $activePane = $('#gen-proses-pecah-satuan-mount .tab-pane.active');
        if ($activePane.length) {
            $activePane.find('table.gen-proses-pecah-dt').each(function() {
                initOneGenerateProsesPecahSatuanTable('#' + this.id);
            });
        } else {
            initOneGenerateProsesPecahSatuanTable('#table-gen-proses-pecah-all');
        }
    }

    function adjustGenerateProsesPecahSatuanTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_PECAH_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().columns.adjust();
                } catch (eAdjPecah) {}
            }
        });
    }

    function loadGenerateProsesPecahSatuanView(bulanKey, options) {
        options = options || {};
        return new Promise(function(resolve) {
            if ($('#tbl-gen-pecah-satuan').length || $('#gen-pecah-badge').length) {
                if (lastGenVerifyResult) {
                    try { renderGenPecahSatuanTables(lastGenVerifyResult); } catch (ePecahSkip) {}
                }
                resolve({ ok: true, key: 'pecah_satuan', skipped: true });
                return;
            }
            if (!bulanKey || !urlGenerateProsesPecahSatuanView) {
                resolve({ ok: false, key: 'pecah_satuan' });
                return;
            }
            destroyGenerateProsesPecahSatuanTables();
            $('#gen-proses-pecah-satuan-mount').html(
                '<div class="text-center py-5 text-muted">'
                + '<i class="fas fa-spinner fa-spin fa-2x mb-3 d-block"></i>'
                + 'Memuat data verifikasi pecah satuan...</div>'
            );

            $.ajax({
                url: urlGenerateProsesPecahSatuanView,
                type: 'POST',
                dataType: 'json',
                data: { bulan: bulanKey }
            }).done(function(res) {
                if (!res || !res.ok) {
                    $('#gen-proses-pecah-satuan-mount').html(
                        '<div class="alert alert-danger mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memuat tampilan proses pecah satuan.') + '</div>'
                    );
                    resolve({ ok: false, key: 'pecah_satuan' });
                    return;
                }
                $('#gen-proses-pecah-satuan-mount').html(res.html || '');
                genProsesPecahSatuanLastLoadedBulan = bulanKey;
                saveGenProsesLocalBox(bulanKey, 'pecah_satuan', res.html || '');
                initGenerateProsesPecahSatuanTables();
                setTimeout(function() {
                    resolve({ ok: true, key: 'pecah_satuan' });
                }, options.initDelay || 80);
            }).fail(function() {
                $('#gen-proses-pecah-satuan-mount').html(
                    '<div class="alert alert-danger mb-0">Gagal menghubungi server untuk memuat data proses pecah satuan.</div>'
                );
                resolve({ ok: false, key: 'pecah_satuan' });
            });
        });
    }

    $(document).on('shown.bs.tab', '#gen-proses-pecah-satuan-mount a[data-toggle="pill"]', function(e) {
        var target = $(e.target).closest('a[data-toggle="pill"]').attr('href') || '';
        if (target) {
            $(target).find('table.gen-proses-pecah-dt').each(function() {
                initOneGenerateProsesPecahSatuanTable('#' + this.id);
            });
        }
        setTimeout(adjustGenerateProsesPecahSatuanTables, 120);
    });

    var GEN_PROSES_PENJUALAN_TABLE_SELECTORS = [
        '#table-gen-proses-penjualan-masuk',
        '#table-gen-proses-penjualan-tidak',
        '#table-gen-proses-penjualan-manual'
    ];

    function destroyGenerateProsesPenjualanTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_PENJUALAN_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().destroy();
                } catch (eDestroyPj) {}
            }
        });
    }

    function initOneGenerateProsesPenjualanTable(sel) {
        if (!$.fn.DataTable || !sel || !$(sel).length || $.fn.DataTable.isDataTable(sel)) {
            return;
        }
        var $table = $(sel);
        var emptyMsg = $table.data('empty-msg') || 'Tidak ada data';
        $table.DataTable(genProsesDtScrollOpts({
            order: [[3, 'asc']],
            language: genProsesDtLang(emptyMsg),
            footerCallback: genProsesDtFooterCallbackTwoCols('col-jumlah', 'col-total-harga')
        }));
    }

    function initGenerateProsesPenjualanTables() {
        if (!$.fn.DataTable) {
            return;
        }
        var $activePane = $('#gen-proses-penjualan-mount .tab-pane.active');
        if ($activePane.length) {
            $activePane.find('table.gen-proses-penjualan-dt').each(function() {
                initOneGenerateProsesPenjualanTable('#' + this.id);
            });
        } else {
            initOneGenerateProsesPenjualanTable('#table-gen-proses-penjualan-masuk');
        }
    }

    function adjustGenerateProsesPenjualanTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_PENJUALAN_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().columns.adjust();
                } catch (eAdjPj) {}
            }
        });
    }

    function loadGenerateProsesPenjualanView(bulanKey, options) {
        options = options || {};
        return new Promise(function(resolve) {
            if ($('#tbl-gen-penjualan-matched').length || $('#badge-gen-pj-match').length) {
                if (lastGenVerifyResult) {
                    try { renderGenPenjualanTables(lastGenVerifyResult); } catch (ePjSkip) {}
                }
                resolve({ ok: true, key: 'penjualan', skipped: true });
                return;
            }
            if (!bulanKey || !urlGenerateProsesPenjualanView) {
                resolve({ ok: false, key: 'penjualan' });
                return;
            }
            destroyGenerateProsesPenjualanTables();
            $('#gen-proses-penjualan-mount').html(
                '<div class="text-center py-5 text-muted">'
                + '<i class="fas fa-spinner fa-spin fa-2x mb-3 d-block"></i>'
                + 'Memuat data verifikasi penjualan...</div>'
            );

            $.ajax({
                url: urlGenerateProsesPenjualanView,
                type: 'POST',
                dataType: 'json',
                data: { bulan: bulanKey }
            }).done(function(res) {
                if (!res || !res.ok) {
                    $('#gen-proses-penjualan-mount').html(
                        '<div class="alert alert-danger mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memuat tampilan proses penjualan.') + '</div>'
                    );
                    resolve({ ok: false, key: 'penjualan' });
                    return;
                }
                $('#gen-proses-penjualan-mount').html(res.html || '');
                genProsesPenjualanLastLoadedBulan = bulanKey;
                saveGenProsesLocalBox(bulanKey, 'penjualan', res.html || '');
                initGenerateProsesPenjualanTables();
                setTimeout(function() {
                    resolve({ ok: true, key: 'penjualan' });
                }, options.initDelay || 80);
            }).fail(function() {
                $('#gen-proses-penjualan-mount').html(
                    '<div class="alert alert-danger mb-0">Gagal menghubungi server untuk memuat data proses penjualan.</div>'
                );
                resolve({ ok: false, key: 'penjualan' });
            });
        });
    }

    $(document).on('shown.bs.tab', '#gen-proses-penjualan-mount a[data-toggle="pill"]', function(e) {
        var target = $(e.target).closest('a[data-toggle="pill"]').attr('href') || '';
        if (target) {
            $(target).find('table.gen-proses-penjualan-dt').each(function() {
                initOneGenerateProsesPenjualanTable('#' + this.id);
            });
        }
        setTimeout(adjustGenerateProsesPenjualanTables, 120);
    });

    var genPjSolusiState = { idPenjualan: 0, idPersediaan: 0, bulanKey: '' };
    var genJanuaryManualState = { idPenjualan: 0, idPersediaan: 0, bulanKey: '2026-01', sale: null, candidates: {}, unitColumns: [] };
    var genPjPenyesuaianState = { idPenjualan: 0, idPersediaan: 0, bulanKey: '', jumlahPenj: 0, unitPenj: '', namaPenj: '', satuanPenj: '', hppPenj: '' };

    function getBulanTargetGenerateSafe() {
        return getBulanTargetGenerate ? getBulanTargetGenerate() : ($('#bulan_persediaan').val() || '');
    }

    function reloadGenerateProsesPenjualanAfterFix() {
        var bulanKey = genPjSolusiState.bulanKey || genPjPenyesuaianState.bulanKey || getBulanTargetGenerateSafe();
        if (bulanKey) {
            genProsesPenjualanLastLoadedBulan = null;
            loadGenerateProsesPenjualanView(bulanKey, { skipScroll: true });
        }
    }

    var genPecahProsesState = { idPecahSatuan: 0, idPersediaanSumber: 0, bulanKey: '', triggerBtn: null };

    function reloadGenerateProsesPecahAfterFix(bulanKey) {
        var b = bulanKey || genPecahProsesState.bulanKey || getBulanTargetGenerateSafe();
        if (b) {
            genProsesPecahSatuanLastLoadedBulan = null;
            loadGenerateProsesPecahSatuanView(b, { skipScroll: true });
        }
    }

    function renderGenPecahPersediaanRows(rows, selectedId) {
        rows = rows || [];
        if (!rows.length) {
            $('#gen-pecah-proses-tbody').html('<tr><td colspan="11" class="text-muted text-center small">Tidak ada data persediaan kandidat.</td></tr>');
            return;
        }
        var html = '';
        rows.forEach(function(r) {
            var id = parseInt(r.id, 10) || 0;
            html += '<tr>'
                + '<td><input type="radio" name="gen_pecah_pers_sumber" value="' + id + '"' + (selectedId === id ? ' checked' : '') + '></td>'
                + '<td>' + escapeHtmlGen(String(r.score || '')) + '</td>'
                + '<td>' + id + '</td>'
                + '<td>' + escapeHtmlGen(r.namabarang || '') + '</td>'
                + '<td>' + escapeHtmlGen(r.satuan || '') + '</td>'
                + '<td class="text-right">' + escapeHtmlGen(String(r.hpp || '')) + '</td>'
                + '<td class="text-right">' + escapeHtmlGen(String(r.sa || '')) + '</td>'
                + '<td class="text-right">' + escapeHtmlGen(String(r.beli || '')) + '</td>'
                + '<td class="text-right">' + escapeHtmlGen(String(r.penjualan || '')) + '</td>'
                + '<td class="text-right">' + escapeHtmlGen(String(r.pecah_satuan || '')) + '</td>'
                + '<td class="text-right">' + escapeHtmlGen(String(r.total_10 || '')) + '</td>'
                + '</tr>';
        });
        $('#gen-pecah-proses-tbody').html(html);
    }

    function fetchGenPecahKandidatPersediaan(idPecahSatuan, bulanKey, doneCb) {
        $('#gen-pecah-proses-loading').removeClass('d-none');
        $.ajax({
            url: urlGenPecahCariPersediaanSumber,
            type: 'POST',
            dataType: 'json',
            data: {
                bulan: bulanKey,
                id_pecah_satuan: idPecahSatuan
            }
        }).done(function(res) {
            doneCb(res || { ok: false, message: 'Respons kosong.' });
        }).fail(function() {
            doneCb({ ok: false, message: 'Gagal menghubungi server.' });
        }).always(function() {
            $('#gen-pecah-proses-loading').addClass('d-none');
        });
    }

    function openGenPecahProsesModal($btn) {
        var idPecah = parseInt($btn.data('id-pecah-satuan'), 10) || 0;
        var bulanData = String($btn.data('bulan') || '');
        var bulanKey = bulanData || getBulanTargetGenerateSafe();
        genPecahProsesState = { idPecahSatuan: idPecah, idPersediaanSumber: 0, bulanKey: bulanKey, triggerBtn: $btn };

        $('#gen-pecah-proses-alert').empty();
        $('#gen-pecah-proses-meta').html(
            'Pecah ID <strong>' + idPecah + '</strong>: '
            + escapeHtmlGen(String($btn.data('uraian') || '')) + ' / '
            + escapeHtmlGen(String($btn.data('satuan') || '')) + ' / HPP '
            + escapeHtmlGen(String($btn.data('hpp') || '')) + ' — jumlah '
            + escapeHtmlGen(String($btn.data('jumlah') || ''))
            + '<br><span class="text-danger">Masalah: ' + escapeHtmlGen(String($btn.data('masalah') || '-')) + '</span>'
        );
        var bln = bulanKey.split('-');
        var blnTxt = (bln.length === 2) ? (bln[1] + '/' + bln[0]) : bulanKey;
        $('#gen-pecah-proses-bulan-info').html('Data persediaan bulan/tahun terpilih: <strong>' + escapeHtmlGen(blnTxt) + '</strong>');
        $('#gen-pecah-proses-tbody').empty();
        $('#btn-gen-pecah-proses-simpan').prop('disabled', true);
        $('#modal-gen-pecah-proses').modal('show');

        fetchGenPecahKandidatPersediaan(idPecah, bulanKey, function(res) {
            if (!res.ok) {
                $('#gen-pecah-proses-alert').html('<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen(res.message || 'Gagal memuat kandidat persediaan.') + '</div>');
                return;
            }
            renderGenPecahPersediaanRows(res.rows || [], 0);
        });
    }

    $(document).on('change', 'input[name="gen_pecah_pers_sumber"]', function() {
        genPecahProsesState.idPersediaanSumber = parseInt($(this).val(), 10) || 0;
        $('#btn-gen-pecah-proses-simpan').prop('disabled', genPecahProsesState.idPersediaanSumber < 1);
    });

    $(document).on('click', '.btn-gen-pecah-proses', function(e) {
        e.preventDefault();
        openGenPecahProsesModal($(this));
    });

    function genPecahExtractCount(text) {
        var m = String(text || '').match(/(-?\d+)/);
        return m ? (parseInt(m[1], 10) || 0) : 0;
    }

    function genPecahUpdateTextCount($el, delta, minZero) {
        if (!$el || !$el.length) {
            return;
        }
        var cur = genPecahExtractCount($el.text());
        var next = cur + (parseInt(delta, 10) || 0);
        if (minZero && next < 0) {
            next = 0;
        }
        var txt = $el.text();
        if (/\d+/.test(txt)) {
            $el.text(txt.replace(/\d+/, String(next)));
        } else {
            $el.text(String(next));
        }
    }

    function genPecahFindRekapBadge(labelText) {
        var $hit = $();
        $('#gen-proses-pecah-satuan-mount .gen-proses-rekap-badges .badge').each(function() {
            if ($hit.length) {
                return;
            }
            var txt = String($(this).text() || '');
            if (txt.indexOf(labelText) >= 0) {
                $hit = $(this);
            }
        });
        return $hit;
    }

    function genPecahApplySuccessToRow(st, res) {
        if (!st || !st.idPecahSatuan) {
            return false;
        }
        var idPecah = parseInt(st.idPecahSatuan, 10) || 0;
        if (idPecah < 1) {
            return false;
        }

        var found = false;
        var selectors = [
            '#table-gen-proses-pecah-all',
            '#table-gen-proses-pecah-update',
            '#table-gen-proses-pecah-gagal'
        ];

        selectors.forEach(function(sel) {
            $(sel + ' tbody tr').each(function() {
                var $tr = $(this);
                var idTxt = $.trim($tr.children('td').eq(3).text() || '0');
                var rowId = parseInt(idTxt, 10) || 0;
                if (rowId !== idPecah) {
                    return;
                }
                found = true;
                $tr.children('td').eq(1).html('<span class="text-muted small">-</span>');
                $tr.children('td').eq(2).html('<span class="badge badge-success">' + escapeHtmlGen(String((res && res.status_label) ? res.status_label : 'Update')) + '</span>');
                $tr.children('td').eq(12).text(String((res && res.id_persediaan_sumber) ? res.id_persediaan_sumber : ''));
                $tr.children('td').eq(13).text(String((res && res.id_persediaan_target) ? res.id_persediaan_target : ''));
                $tr.children('td').eq(14).text(String((res && res.status_keterangan) ? res.status_keterangan : ((res && res.message) ? res.message : 'Diproses manual.')));
            });
        });

        if (found) {
            genPecahUpdateTextCount(genPecahFindRekapBadge('Berhasil Update'), +1, true);
            genPecahUpdateTextCount(genPecahFindRekapBadge('Gagal Update'), -1, true);

            var $nav = $('#gen-proses-pecah-satuan-mount .gen-proses-pecah-tabs .nav-link');
            genPecahUpdateTextCount($nav.eq(1).find('.badge'), +1, true);
            genPecahUpdateTextCount($nav.eq(2).find('.badge'), -1, true);
        }

        return found;
    }

    $('#btn-gen-pecah-proses-simpan').on('click', function() {
        var st = genPecahProsesState;
        if (st.idPecahSatuan < 1 || st.idPersediaanSumber < 1) {
            return;
        }
        var $btn = $(this).prop('disabled', true);
        $.ajax({
            url: urlGenPecahProsesRecord,
            type: 'POST',
            dataType: 'json',
            data: {
                bulan: st.bulanKey,
                id_pecah_satuan: st.idPecahSatuan,
                id_persediaan_sumber: st.idPersediaanSumber
            }
        }).done(function(res) {
            if (!res || !res.ok) {
                $('#gen-pecah-proses-alert').html('<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memproses record pecah satuan.') + '</div>');
                $btn.prop('disabled', false);
                return;
            }
            $('#modal-gen-pecah-proses').modal('hide');
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Record pecah satuan berhasil diproses.' });
            }
            if (!genPecahApplySuccessToRow(st, res)) {
                reloadGenerateProsesPecahAfterFix(st.bulanKey);
            }
        }).fail(function() {
            $('#gen-pecah-proses-alert').html('<div class="alert alert-danger py-2 mb-0">Gagal menghubungi server.</div>');
            $btn.prop('disabled', false);
        });
    });

    function renderGenPjMiripRows($tbody, rows, radioName, selectedId, compact, includeTanggalBeli) {
        rows = rows || [];
        compact = !!compact;
        includeTanggalBeli = !!includeTanggalBeli;
        var colSpan = (compact ? 8 : 10) + (includeTanggalBeli ? 1 : 0);
        if (!rows.length) {
            $tbody.html('<tr><td colspan="' + colSpan + '" class="text-muted text-center small">Tidak ada record persediaan mirip.</td></tr>');
            return;
        }
        var html = '';
        rows.forEach(function(r) {
            var id = parseInt(r.id, 10) || 0;
            html += '<tr>'
                + '<td><input type="radio" name="' + radioName + '" value="' + id + '"'
                + (selectedId === id ? ' checked' : '') + '></td>'
                + '<td>' + escapeHtmlGen(String(r.score || '')) + '</td>'
                + '<td>' + id + '</td>'
                + '<td>' + escapeHtmlGen(r.namabarang || '') + '</td>'
                + '<td>' + escapeHtmlGen(r.satuan || '') + '</td>';
            if (includeTanggalBeli) {
                html += '<td>' + escapeHtmlGen(r.tanggal_beli || '—') + '</td>';
            }
            var hpp = Number(r.hpp);
            var hppText = includeTanggalBeli && isFinite(hpp)
                ? hpp.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 })
                : String(r.hpp || '');
            html += '<td class="text-right">' + escapeHtmlGen(hppText) + '</td>'
                + '<td class="text-right">' + escapeHtmlGen(String(r.sa || '')) + '</td>';
            if (!compact) {
                html += '<td class="text-right">' + escapeHtmlGen(String(r.beli !== undefined ? r.beli : '')) + '</td>';
            }
            html += '<td class="text-right">' + escapeHtmlGen(String(r.total_10 || '')) + '</td>';
            if (!compact) {
                html += '<td class="text-right">' + escapeHtmlGen(String(r.penjualan !== undefined ? r.penjualan : '')) + '</td>';
            }
            html += '</tr>';
        });
        $tbody.html(html);
    }

    function fetchGenPjPersediaanMirip(idPenjualan, bulanKey, doneCb) {
        $('#gen-pj-solusi-loading, #gen-pj-penyesuaian-loading').removeClass('d-none');
        $.ajax({
            url: urlGenPenjualanCariPersediaanMirip,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey, id_penjualan: idPenjualan }
        }).done(function(res) {
            doneCb(res || { ok: false, message: 'Respons kosong.' });
        }).fail(function() {
            doneCb({ ok: false, message: 'Gagal menghubungi server.' });
        }).always(function() {
            $('#gen-pj-solusi-loading, #gen-pj-penyesuaian-loading').addClass('d-none');
        });
    }

    function openGenPjSolusiModal($btn) {
        var idPenj = parseInt($btn.data('id-penjualan'), 10) || 0;
        var bulanKey = getBulanTargetGenerateSafe();
        genPjSolusiState = { idPenjualan: idPenj, idPersediaan: 0, bulanKey: bulanKey };
        $('#gen-pj-solusi-alert').empty();
        $('#gen-pj-solusi-meta').html(
            'Penjualan ID <strong>' + idPenj + '</strong>: '
            + escapeHtmlGen($btn.data('nama') || '') + ' / '
            + escapeHtmlGen($btn.data('satuan') || '') + ' / HPP '
            + escapeHtmlGen(String($btn.data('hpp') || '')) + ' — jumlah '
            + escapeHtmlGen(String($btn.data('jumlah') || ''))
        );
        $('#gen-pj-solusi-tbody').empty();
        $('#btn-gen-pj-solusi-proses').prop('disabled', true);
        $('#modal-gen-pj-solusi').modal('show');
        fetchGenPjPersediaanMirip(idPenj, bulanKey, function(res) {
            if (!res.ok) {
                $('#gen-pj-solusi-alert').html('<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen(res.message || 'Gagal memuat data.') + '</div>');
                return;
            }
            renderGenPjMiripRows($('#gen-pj-solusi-tbody'), res.rows || [], 'gen_pj_solusi_pers', 0);
        });
    }

    function updateGenJanuaryInventoryRow(record, unitColumns) {
        var $table = $('#tbl-gen-rekap-penjualan-updated');
        if (!$.fn.DataTable || !$.fn.DataTable.isDataTable('#tbl-gen-rekap-penjualan-updated')) {
            return;
        }
        var data = [
            record.id, record.tanggal_beli, record.namabarang, record.satuan,
            Number(record.hpp) || 0, Number(record.sa) || 0, Number(record.beli) || 0
        ];
        unitColumns.forEach(function(field) {
            data.push(Number(record[field]) || 0);
        });
        data.push(Number(record.total_10) || 0, Number(record.nilai_persediaan) || 0);

        var table = $table.DataTable();
        table.rows().every(function() {
            var current = this.data();
            if ((Number(current[0]) || 0) === (Number(record.id) || 0)) {
                this.data(data);
            }
        });
        table.draw(false);
    }

    function openGenJanuaryManualPenjualan(idPenjualan) {
        var sale = genJanuaryManualState.salesById[idPenjualan];
        if (!sale) {
            return;
        }
        genJanuaryManualState.idPenjualan = idPenjualan;
        genJanuaryManualState.idPersediaan = 0;
        genJanuaryManualState.bulanKey = '2026-01';
        genJanuaryManualState.sale = sale;
        genJanuaryManualState.candidates = {};
        var hppPenjualan = Number(sale.hpp_persediaan);
        var hppPenjualanDisplay = isFinite(hppPenjualan) && hppPenjualan > 0
            ? 'Rp ' + hppPenjualan.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 })
            : 'Belum tersedia';
        var hargaJual = Number(sale.harga_satuan);
        var hargaJualDisplay = isFinite(hargaJual)
            ? 'Rp ' + hargaJual.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 })
            : 'Belum tersedia';
        $('#gen-jan-penjualan-manual-alert').empty();
        $('#gen-jan-penjualan-candidates-tbody').empty();
        $('#gen-jan-penjualan-candidate-search').val('');
        $('#btn-gen-jan-penjualan-manual-apply').prop('disabled', true);
        $('#gen-jan-penjualan-manual-meta').html(
            'Penjualan ID <strong>' + idPenjualan + '</strong>: '
            + escapeHtmlGen(sale.nama_barang || '') + ' / '
            + escapeHtmlGen(sale.satuan || '') + '<br>Tanggal jual: '
            + escapeHtmlGen(sale.tgl_jual || '—') + ' | HPP penjualan: '
            + escapeHtmlGen(hppPenjualanDisplay) + ' | Harga jual: '
            + escapeHtmlGen(hargaJualDisplay) + ' — jumlah '
            + escapeHtmlGen(String(sale.jumlah || '')) + ', unit '
            + escapeHtmlGen(sale.unit || '(kosong)')
        );
        $('#modal-gen-jan-penjualan-manual').modal('show');
        $('#gen-jan-penjualan-candidates-loading').removeClass('d-none');
        $.ajax({
            url: urlGenerateJanuary2026SalesCandidates,
            type: 'POST',
            dataType: 'json',
            data: { bulan: '2026-01', id_penjualan: idPenjualan }
        }).done(function(res) {
            if (!res || !res.ok) {
                $('#gen-jan-penjualan-manual-alert').html(
                    '<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memuat kandidat persediaan.') + '</div>'
                );
                return;
            }
            var candidates = res.rows || [];
            candidates.forEach(function(candidate) {
                genJanuaryManualState.candidates[Number(candidate.id) || 0] = candidate;
            });
            renderGenPjMiripRows(
                $('#gen-jan-penjualan-candidates-tbody'),
                candidates,
                'gen_jan_penjualan_pers',
                0,
                false,
                true
            );
            if (res.fallback_all) {
                $('#gen-jan-penjualan-manual-alert').html(
                    '<div class="alert alert-warning py-2 mb-0">Tidak ditemukan kandidat mirip; daftar menampilkan persediaan Januari 2026 untuk dipilih manual.</div>'
                );
            } else if (!candidates.length) {
                $('#gen-jan-penjualan-manual-alert').html(
                    '<div class="alert alert-warning py-2 mb-0">Belum ada record persediaan Januari 2026 untuk dipilih.</div>'
                );
            }
            $('#gen-jan-penjualan-candidate-search').trigger('input');
        }).fail(function() {
            $('#gen-jan-penjualan-manual-alert').html(
                '<div class="alert alert-danger py-2 mb-0">Gagal menghubungi server untuk memuat persediaan.</div>'
            );
        }).always(function() {
            $('#gen-jan-penjualan-candidates-loading').addClass('d-none');
        });
    }

    $(document).on('click', '.btn-gen-jan-penjualan-manual', function() {
        openGenJanuaryManualPenjualan(parseInt($(this).data('id-penjualan'), 10) || 0);
    });

    $(document).on('change', 'input[name="gen_jan_penjualan_pers"]', function() {
        genJanuaryManualState.idPersediaan = parseInt($(this).val(), 10) || 0;
        $('#btn-gen-jan-penjualan-manual-apply').prop('disabled', genJanuaryManualState.idPersediaan < 1);
    });

    $('#gen-jan-penjualan-candidate-search').on('input', function() {
        var search = String($(this).val() || '').toLowerCase();
        $('#gen-jan-penjualan-candidates-tbody tr').each(function() {
            $(this).toggle(String($(this).text() || '').toLowerCase().indexOf(search) >= 0);
        });
    });

    $('#btn-gen-jan-penjualan-manual-apply').on('click', function() {
        var state = genJanuaryManualState;
        var candidate = state.candidates[state.idPersediaan];
        if (state.idPenjualan < 1 || !candidate) {
            return;
        }
        var submitManualApply = function() {
            var $button = $('#btn-gen-jan-penjualan-manual-apply').prop('disabled', true);
            $.ajax({
                url: urlGenerateJanuary2026SalesApply,
                type: 'POST',
                dataType: 'json',
                data: {
                    bulan: state.bulanKey,
                    id_penjualan: state.idPenjualan,
                    id_persediaan: state.idPersediaan,
                    expected_penjualan: candidate.penjualan,
                    expected_total_10: candidate.total_10
                }
            }).done(function(res) {
                if (!res || !res.ok) {
                    $('#gen-jan-penjualan-manual-alert').html(
                        '<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memproses penjualan.') + '</div>'
                    );
                    $button.prop('disabled', false);
                    return;
                }
                updateGenJanuaryInventoryRow(res.persediaan, res.unit_columns || state.unitColumns);
                var unmatchedTable = $('#tbl-gen-rekap-penjualan-unmatched');
                if ($.fn.DataTable && $.fn.DataTable.isDataTable(unmatchedTable)) {
                    var table = unmatchedTable.DataTable();
                    table.rows().every(function() {
                        var current = this.data();
                        if ((Number(current[0]) || 0) === state.idPenjualan) {
                            this.remove();
                        }
                    });
                    table.draw(false);
                    $('#gen-rekap-penjualan-unmatched-count').text(table.rows().count() + ' record');
                }
                delete state.salesById[state.idPenjualan];
                $('#modal-gen-jan-penjualan-manual').modal('hide');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Persediaan berhasil diperbarui.' });
                }
            }).fail(function() {
                $('#gen-jan-penjualan-manual-alert').html(
                    '<div class="alert alert-danger py-2 mb-0">Gagal menghubungi server untuk memproses persediaan.</div>'
                );
                $button.prop('disabled', false);
            });
        };
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'question',
                title: 'Proses penjualan ke persediaan?',
                html: escapeHtmlGen(candidate.namabarang || '') + ' / '
                    + escapeHtmlGen(candidate.satuan || '') + ' / HPP '
                    + escapeHtmlGen(String(candidate.hpp || ''))
                    + '<br>Jumlah: <strong>' + escapeHtmlGen(String(state.sale.jumlah || '')) + '</strong>'
                    + '<br><small>Hanya tabel persediaan yang akan diperbarui.</small>',
                showCancelButton: true,
                confirmButtonText: 'Proses',
                cancelButtonText: 'Batal'
            }).then(function(result) {
                if (result && result.isConfirmed) {
                    submitManualApply();
                }
            });
        } else {
            submitManualApply();
        }
    });

    $(document).on('change', 'input[name="gen_pj_solusi_pers"]', function() {
        genPjSolusiState.idPersediaan = parseInt($(this).val(), 10) || 0;
        $('#btn-gen-pj-solusi-proses').prop('disabled', genPjSolusiState.idPersediaan < 1);
    });

    $('#btn-gen-pj-solusi-proses').on('click', function() {
        if (genPjSolusiState.idPenjualan < 1 || genPjSolusiState.idPersediaan < 1) {
            return;
        }
        var $btn = $(this).prop('disabled', true);
        $.ajax({
            url: urlGenPenjualanApplyPersediaan,
            type: 'POST',
            dataType: 'json',
            data: {
                bulan: genPjSolusiState.bulanKey,
                id_penjualan: genPjSolusiState.idPenjualan,
                id_persediaan: genPjSolusiState.idPersediaan
            }
        }).done(function(res) {
            if (!res || !res.ok) {
                $('#gen-pj-solusi-alert').html('<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memproses penjualan.') + '</div>');
                $btn.prop('disabled', false);
                return;
            }
            $('#modal-gen-pj-solusi').modal('hide');
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Penjualan diproses.' });
            }
            reloadGenerateProsesPenjualanAfterFix();
        }).fail(function() {
            $('#gen-pj-solusi-alert').html('<div class="alert alert-danger py-2 mb-0">Gagal menghubungi server.</div>');
            $btn.prop('disabled', false);
        });
    });

    function toggleGenPjPenyesuaianPane() {
        var tipe = $('input[name="gen_pj_penyesuaian_tipe"]:checked').val() || 'produksi';
        if (tipe === 'pecah') {
            $('#gen-pj-penyesuaian-pane-produksi').addClass('d-none');
            $('#gen-pj-penyesuaian-pane-pecah').removeClass('d-none');
        } else {
            $('#gen-pj-penyesuaian-pane-produksi').removeClass('d-none');
            $('#gen-pj-penyesuaian-pane-pecah').addClass('d-none');
        }
    }

    $(document).on('change', 'input[name="gen_pj_penyesuaian_tipe"]', toggleGenPjPenyesuaianPane);

    $(document).on('change', 'input[name="gen_pj_penyesuaian_pers"]', function() {
        var idPers = parseInt($(this).val(), 10) || 0;
        genPjPenyesuaianState.idPersediaan = idPers;
        $('#gen-pj-penyesuaian-id-sumber').val(idPers > 0 ? String(idPers) : '');
    });

    function openGenPjPenyesuaianModal($btn) {
        var idPenj = parseInt($btn.data('id-penjualan'), 10) || 0;
        var bulanKey = getBulanTargetGenerateSafe();
        var jumlahPenj = parseInt($btn.data('jumlah'), 10) || 1;
        genPjPenyesuaianState = {
            idPenjualan: idPenj,
            idPersediaan: 0,
            bulanKey: bulanKey,
            jumlahPenj: jumlahPenj,
            unitPenj: String($btn.data('unit') || ''),
            namaPenj: String($btn.data('nama') || ''),
            satuanPenj: String($btn.data('satuan') || ''),
            hppPenj: String($btn.data('hpp') || '')
        };
        $('#gen-pj-penyesuaian-alert').empty();
        $('#gen-pj-penyesuaian-meta').html(
            'Penjualan ID <strong>' + idPenj + '</strong>: '
            + escapeHtmlGen(genPjPenyesuaianState.namaPenj) + ' / '
            + escapeHtmlGen(genPjPenyesuaianState.satuanPenj) + ' — jumlah '
            + escapeHtmlGen(String(jumlahPenj)) + ', unit '
            + escapeHtmlGen(genPjPenyesuaianState.unitPenj || '(kosong)')
        );
        $('#gen-pj-penyesuaian-jumlah-produksi').val(jumlahPenj);
        $('#gen-pj-penyesuaian-jumlah-pecah').val(jumlahPenj);
        $('#gen-pj-penyesuaian-jumlah-baru').val(jumlahPenj);
        $('#gen-pj-penyesuaian-nama-baru').val(genPjPenyesuaianState.namaPenj);
        $('#gen-pj-penyesuaian-satuan-baru').val(genPjPenyesuaianState.satuanPenj);
        $('#gen-pj-penyesuaian-hpp-baru').val(genPjPenyesuaianState.hppPenj);
        $('#gen-pj-penyesuaian-id-sumber').val('');
        $('#gen-pj-penyesuaian-tipe-produksi').prop('checked', true);
        toggleGenPjPenyesuaianPane();
        $('#gen-pj-penyesuaian-mirip-tbody').empty();
        $('#modal-gen-pj-penyesuaian').modal('show');
        fetchGenPjPersediaanMirip(idPenj, bulanKey, function(res) {
            if (!res.ok) {
                $('#gen-pj-penyesuaian-alert').html('<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen(res.message || 'Gagal memuat data.') + '</div>');
                return;
            }
            renderGenPjMiripRows($('#gen-pj-penyesuaian-mirip-tbody'), res.rows || [], 'gen_pj_penyesuaian_pers', 0, true);
        });
    }

    $(document).on('click', '.btn-gen-pj-solusi', function(e) {
        e.preventDefault();
        openGenPjSolusiModal($(this));
    });

    var genPjReferensiState = { idPenjualan: 0, bulanKey: '', row: null, dt: null };

    function applyGenPjReferedToLastVerify(idPenjualan, applyRes) {
        if (!lastGenVerifyResult) {
            return;
        }
        var um = lastGenVerifyResult.penjualan_unmatched || [];
        var found = null;
        var rest = [];
        um.forEach(function(r) {
            if ((parseInt(r.id_penjualan, 10) || 0) === idPenjualan) {
                found = r;
            } else {
                rest.push(r);
            }
        });
        lastGenVerifyResult.penjualan_unmatched = rest;
        if (!found) {
            found = { id_penjualan: idPenjualan, nama_barang: '', satuan: '', jumlah: '', konsumen_nama: '' };
        }
        found.status = 'UPDATED';
        found.id_persediaan = applyRes.id_persediaan || '';
        found.penjualan = applyRes.penjualan_baru || applyRes.penjualan || '';
        found.total_10 = applyRes.total_10 || '';
        found.kolom_unit = applyRes.kolom_unit || found.kolom_unit || '';
        found.keterangan = 'refered manual ke persediaan id=' + (applyRes.id_persediaan || '');
        var matched = lastGenVerifyResult.penjualan_matched || [];
        found.no = matched.length + 1;
        matched.push(found);
        lastGenVerifyResult.penjualan_matched = matched;
        if (lastGenVerifyResult.penjualan_apply) {
            lastGenVerifyResult.penjualan_apply.matched_count = matched.length;
            lastGenVerifyResult.penjualan_apply.unmatched_count = rest.length;
            lastGenVerifyResult.penjualan_apply.updated = (parseInt(lastGenVerifyResult.penjualan_apply.updated, 10) || 0) + 1;
        }
        rest.forEach(function(r, i) { r.no = i + 1; });
        renderGenPenjualanTables(lastGenVerifyResult);
    }

    function openGenPjReferensiModal(idPenjualan) {
        var bulanKey = getBulanTargetGenerateSafe();
        genPjReferensiState.idPenjualan = idPenjualan;
        genPjReferensiState.bulanKey = bulanKey;
        var um = (lastGenVerifyResult && lastGenVerifyResult.penjualan_unmatched) ? lastGenVerifyResult.penjualan_unmatched : [];
        var row = null;
        um.forEach(function(r) {
            if ((parseInt(r.id_penjualan, 10) || 0) === idPenjualan) {
                row = r;
            }
        });
        genPjReferensiState.row = row;
        $('#gen-pj-referensi-alert').empty();
        $('#gen-pj-referensi-meta').html(
            'Penjualan ID <strong>' + idPenjualan + '</strong>'
            + (row ? ' — ' + escapeHtmlGen(row.nama_barang || '') + ' / ' + escapeHtmlGen(row.satuan || '') + ' qty ' + escapeHtmlGen(String(row.jumlah || '')) : '')
            + ' &nbsp;|&nbsp; Persediaan bulan <strong>' + escapeHtmlGen(bulanKey) + '</strong>'
        );
        $('#gen-pj-referensi-loading').removeClass('d-none');
        if (genPjReferensiState.dt && $.fn.DataTable && $.fn.DataTable.isDataTable('#tbl-gen-pj-referensi-persediaan')) {
            try { $('#tbl-gen-pj-referensi-persediaan').DataTable().destroy(); } catch (eD) {}
            genPjReferensiState.dt = null;
        }
        $('#tbl-gen-pj-referensi-persediaan tbody').empty();
        $('#modal-gen-pj-referensi').modal('show');
        $.ajax({
            url: urlGeneratePenjualanReferensiList,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey, id_penjualan: idPenjualan }
        }).done(function(res) {
            $('#gen-pj-referensi-loading').addClass('d-none');
            if (!res || !res.ok) {
                $('#gen-pj-referensi-alert').html('<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memuat persediaan.') + '</div>');
                return;
            }
            var rows = (res.rows || []).map(function(r) {
                var idp = parseInt(r.id, 10) || 0;
                return [
                    '<button type="button" class="btn btn-xs btn-success btn-gen-pj-refered" data-id-persediaan="' + idp + '">Refered</button>',
                    idp,
                    r.namabarang || '',
                    r.satuan || '',
                    r.hpp || '',
                    r.sa || '',
                    r.beli || '',
                    r.penjualan || '',
                    r.total_10 || '',
                    r.uuid_persediaan || ''
                ];
            });
            genPjReferensiState.dt = $('#tbl-gen-pj-referensi-persediaan').DataTable({
                data: rows,
                pageLength: 10,
                scrollX: true,
                order: [[2, 'asc']],
                columnDefs: [{ targets: [0], orderable: false }]
            });
        }).fail(function() {
            $('#gen-pj-referensi-loading').addClass('d-none');
            $('#gen-pj-referensi-alert').html('<div class="alert alert-danger py-2 mb-0">Gagal menghubungi server.</div>');
        });
    }

    $(document).on('click', '.btn-gen-pj-referensi', function(e) {
        e.preventDefault();
        var idPj = parseInt($(this).attr('data-id-penjualan'), 10) || 0;
        if (idPj < 1) {
            return;
        }
        openGenPjReferensiModal(idPj);
    });

    $(document).on('click', '.btn-gen-pj-refered', function(e) {
        e.preventDefault();
        var idPers = parseInt($(this).attr('data-id-persediaan'), 10) || 0;
        var idPj = genPjReferensiState.idPenjualan || 0;
        var bulanKey = genPjReferensiState.bulanKey || getBulanTargetGenerateSafe();
        if (idPers < 1 || idPj < 1 || !bulanKey) {
            return;
        }
        var $btn = $(this).prop('disabled', true);
        $.ajax({
            url: urlGeneratePenjualanRefered,
            type: 'POST',
            dataType: 'json',
            data: {
                bulan: bulanKey,
                id_penjualan: idPj,
                id_persediaan: idPers
            }
        }).done(function(res) {
            if (!res || !res.ok) {
                $('#gen-pj-referensi-alert').html('<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal refered.') + '</div>');
                $btn.prop('disabled', false);
                return;
            }
            $('#modal-gen-pj-referensi').modal('hide');
            applyGenPjReferedToLastVerify(idPj, res);
            var bulanAfterRef = genPjReferensiState.bulanKey || (typeof getBulanTargetGenerateSafe === 'function' ? getBulanTargetGenerateSafe() : '');
            if (bulanAfterRef && typeof loadGenerateProsesPersediaanFullView === 'function') {
                loadGenerateProsesPersediaanFullView(bulanAfterRef, { skipScroll: true, initDelay: 80 });
            }
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Refered berhasil',
                    text: res.message || ('Penjualan id=' + idPj + ' dimasukkan ke persediaan id=' + idPers)
                });
            }
        }).fail(function() {
            $('#gen-pj-referensi-alert').html('<div class="alert alert-danger py-2 mb-0">Gagal menghubungi server.</div>');
            $btn.prop('disabled', false);
        });
    });

    $(document).on('click', '.btn-gen-pj-penyesuaian', function(e) {
        e.preventDefault();
        openGenPjPenyesuaianModal($(this));
    });

    $('#btn-gen-pj-penyesuaian-simpan').on('click', function() {
        var st = genPjPenyesuaianState;
        if (st.idPenjualan < 1) {
            return;
        }
        var tipe = $('input[name="gen_pj_penyesuaian_tipe"]:checked').val() || 'produksi';
        var $btn = $(this).prop('disabled', true);
        var ajaxOpts;

        if (tipe === 'pecah') {
            if (st.idPersediaan < 1) {
                $('#gen-pj-penyesuaian-alert').html('<div class="alert alert-warning py-2 mb-0">Pilih persediaan sumber pecah satuan.</div>');
                $btn.prop('disabled', false);
                return;
            }
            ajaxOpts = {
                url: urlGenPenjualanPenyesuaianPecah,
                data: {
                    bulan: st.bulanKey,
                    id_penjualan: st.idPenjualan,
                    id_persediaan_sumber: st.idPersediaan,
                    jumlah_pecah: $('#gen-pj-penyesuaian-jumlah-pecah').val(),
                    jumlah_barang_baru: $('#gen-pj-penyesuaian-jumlah-baru').val(),
                    nama_barang_baru: $('#gen-pj-penyesuaian-nama-baru').val(),
                    satuan_barang_baru: $('#gen-pj-penyesuaian-satuan-baru').val(),
                    harga_satuan_barang_baru: $('#gen-pj-penyesuaian-hpp-baru').val()
                }
            };
        } else {
            if (st.idPersediaan < 1) {
                $('#gen-pj-penyesuaian-alert').html('<div class="alert alert-warning py-2 mb-0">Pilih record persediaan target produksi.</div>');
                $btn.prop('disabled', false);
                return;
            }
            ajaxOpts = {
                url: urlGenPenjualanPenyesuaianProduksi,
                data: {
                    bulan: st.bulanKey,
                    id_penjualan: st.idPenjualan,
                    id_persediaan: st.idPersediaan,
                    jumlah_produksi: $('#gen-pj-penyesuaian-jumlah-produksi').val()
                }
            };
        }

        $.ajax({
            url: ajaxOpts.url,
            type: 'POST',
            dataType: 'json',
            data: ajaxOpts.data
        }).done(function(res) {
            if (!res || !res.ok) {
                $('#gen-pj-penyesuaian-alert').html('<div class="alert alert-danger py-2 mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal menyimpan penyesuaian.') + '</div>');
                $btn.prop('disabled', false);
                return;
            }
            $('#modal-gen-pj-penyesuaian').modal('hide');
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Penyesuaian disimpan.' });
            }
            reloadGenerateProsesPenjualanAfterFix();
            if (tipe === 'pecah') {
                genProsesPecahSatuanLastLoadedBulan = null;
                loadGenerateProsesPecahSatuanView(st.bulanKey, { skipScroll: true });
            }
        }).fail(function() {
            $('#gen-pj-penyesuaian-alert').html('<div class="alert alert-danger py-2 mb-0">Gagal menghubungi server.</div>');
            $btn.prop('disabled', false);
        });
    });

    var GEN_PROSES_FULL_TABLE_SELECTORS = [
        '#table-gen-proses-full-target-barang',
        '#table-gen-proses-full-target-jasa'
    ];

    function destroyGenerateProsesPersediaanFullTables() {
        if (!$.fn.DataTable) {
            return;
        }
        GEN_PROSES_FULL_TABLE_SELECTORS.forEach(function(sel) {
            if ($.fn.DataTable.isDataTable(sel)) {
                try {
                    $(sel).DataTable().destroy();
                } catch (eDestroyFull) {}
            }
            if (dtPersediaanStore && dtPersediaanStore[sel]) {
                delete dtPersediaanStore[sel];
            }
            if (dtPersediaanFcStore && dtPersediaanFcStore[sel]) {
                delete dtPersediaanFcStore[sel];
            }
        });
    }

    function initGenerateProsesPersediaanFullTables() {
        GEN_PROSES_FULL_TABLE_SELECTORS.forEach(function(sel) {
            if ($(sel).length) {
                initPersediaanTabDataTable(sel);
            }
        });
        setTimeout(adjustPersediaanTabDataTables, 150);
    }

    function loadGenerateProsesPersediaanFullView(bulanKey, options) {
        options = options || {};
        return new Promise(function(resolve) {
            if (!bulanKey || !urlGenerateProsesPersediaanFullView) {
                resolve({ ok: false, key: 'persediaan_full' });
                return;
            }
            destroyGenerateProsesPersediaanFullTables();
            $('#gen-proses-persediaan-full-mount').html(
                '<div class="text-center py-5 text-muted">'
                + '<i class="fas fa-spinner fa-spin fa-2x mb-3 d-block"></i>'
                + 'Memuat verifikasi persediaan lengkap...</div>'
            );

            $.ajax({
                url: urlGenerateProsesPersediaanFullView,
                type: 'POST',
                dataType: 'json',
                data: { bulan: bulanKey }
            }).done(function(res) {
                if (!res || !res.ok) {
                    $('#gen-proses-persediaan-full-mount').html(
                        '<div class="alert alert-danger mb-0">' + escapeHtmlGen((res && res.message) ? res.message : 'Gagal memuat verifikasi persediaan lengkap.') + '</div>'
                    );
                    resolve({ ok: false, key: 'persediaan_full' });
                    return;
                }
                $('#gen-proses-persediaan-full-mount').html(res.html || '');
                genProsesPersediaanFullLastLoadedBulan = bulanKey;
                saveGenProsesLocalBox(bulanKey, 'persediaan_full', res.html || '');
                initGenerateProsesPersediaanFullTables();
                setTimeout(function() {
                    resolve({ ok: true, key: 'persediaan_full' });
                }, options.initDelay || 120);
            }).fail(function() {
                $('#gen-proses-persediaan-full-mount').html(
                    '<div class="alert alert-danger mb-0">Gagal menghubungi server untuk memuat verifikasi persediaan lengkap.</div>'
                );
                resolve({ ok: false, key: 'persediaan_full' });
            });
        });
    }

    function buildGenProsesViewLoadSteps(ctx) {
        ctx = ctx || {};
        var steps = [];
        if (ctx.persediaan) {
            steps.push({ key: 'persediaan', label: 'Verifikasi copy persediaan', fn: loadGenerateProsesPersediaanView });
        }
        if (ctx.produksi) {
            steps.push({ key: 'produksi', label: 'Verifikasi produksi', fn: loadGenerateProsesProduksiView });
        }
        if (ctx.pembelian) {
            steps.push({ key: 'pembelian', label: 'Verifikasi pembelian', fn: loadGenerateProsesPembelianView });
        }
        if (ctx.pecah_satuan) {
            steps.push({ key: 'pecah_satuan', label: 'Verifikasi pecah satuan', fn: loadGenerateProsesPecahSatuanView });
        }
        if (ctx.penjualan) {
            steps.push({ key: 'penjualan', label: 'Verifikasi penjualan', fn: loadGenerateProsesPenjualanView });
        }
        if (ctx.persediaan_full) {
            steps.push({ key: 'persediaan_full', label: 'Verifikasi persediaan lengkap', fn: loadGenerateProsesPersediaanFullView });
        }
        return steps;
    }

    function runGenProsesViewStepWithTimeout(step, bulanKey, idx, total) {
        return new Promise(function(resolve) {
            var done = false;
            var timeoutMs = GEN_RECALC_VIEW_STEP_TIMEOUT_MS;
            var timer = setTimeout(function() {
                if (done) {
                    return;
                }
                done = true;
                resolve({
                    ok: false,
                    key: step && step.key ? step.key : ('step_' + idx),
                    timeout: true,
                    message: 'Timeout saat memuat ' + (step && step.label ? step.label : 'verifikasi')
                });
            }, timeoutMs);

            Promise.resolve()
                .then(function() {
                    return step.fn(bulanKey, { skipScroll: true, initDelay: 80 });
                })
                .then(function(result) {
                    if (done) {
                        return;
                    }
                    done = true;
                    clearTimeout(timer);
                    resolve(result || { ok: false, key: step && step.key ? step.key : ('step_' + idx) });
                })
                .catch(function(err) {
                    if (done) {
                        return;
                    }
                    done = true;
                    clearTimeout(timer);
                    resolve({
                        ok: false,
                        key: step && step.key ? step.key : ('step_' + idx),
                        error: String(err)
                    });
                });
        });
    }

    function runGenProsesViewLoadSequence(bulanKey, steps) {
        steps = steps || [];
        if (!steps.length) {
            return Promise.resolve([]);
        }
        var completed = 0;
        var total = steps.length;
        var results = new Array(total);

        function bumpProgress(label) {
            completed++;
            updateGenRecalcProcessSwal(htmlGenRecalcViewsLoadingProgress(completed, total, label));
        }

        updateGenRecalcProcessSwal(htmlGenRecalcViewsLoadingProgress(0, total, 'Menyiapkan datatable verifikasi...'));
        setGenRecalcButtonPhaseLabel('Memuat datatable verifikasi (paralel)...');

        var promises = steps.map(function(step, idx) {
            updateGenRecalcProcessSwal(htmlGenRecalcViewsLoadingProgress(completed, total, step.label + ' — memuat...'));
            return runGenProsesViewStepWithTimeout(step, bulanKey, idx, total).then(function(result) {
                results[idx] = result;
                bumpProgress(
                    step.label + (result && result.timeout ? ' — timeout, dilewati' : ' — selesai')
                );
                return result;
            });
        });

        return Promise.all(promises).then(function() {
            return new Promise(function(resolve) {
                setTimeout(function() {
                    try {
                        adjustPersediaanTabDataTables();
                        adjustGenerateProsesPembelianTables();
                        adjustGenerateProsesProduksiTables();
                        adjustGenerateProsesPecahSatuanTables();
                        adjustGenerateProsesPenjualanTables();
                    } catch (eAdjAll) {}
                    resolve(results);
                }, 200);
            });
        });
    }

    /**
     * Paksa reload semua box verifikasi + datatable untuk bulan target.
     * Dipakai setelah Generate selesai (klik OK) agar hasil terbaru tampil.
     */
    function refreshAllGenerateProsesVerificationViews(bulanKey, options) {
        options = options || {};
        if (!bulanKey) {
            return Promise.resolve([]);
        }

        genProsesLastLoadedBulan = null;
        genProsesPembelianLastLoadedBulan = null;
        genProsesProduksiLastLoadedBulan = null;
        genProsesPecahSatuanLastLoadedBulan = null;
        genProsesPenjualanLastLoadedBulan = null;
        genProsesPersediaanFullLastLoadedBulan = null;

        var steps = buildGenProsesViewLoadSteps({
            persediaan: true,
            pembelian: true,
            produksi: true,
            pecah_satuan: true,
            penjualan: true,
            persediaan_full: true
        });

        if (!steps.length) {
            return Promise.resolve([]);
        }

        if (options.showSwal && typeof Swal !== 'undefined') {
            showGenRecalcProcessSwal(htmlGenRecalcViewsLoadingProgress(0, steps.length, 'Memuat ulang datatable verifikasi...'), true, true);
            return runGenProsesViewLoadSequence(bulanKey, steps).then(function(results) {
                if (typeof Swal !== 'undefined' && Swal.isVisible()) {
                    Swal.close();
                }
                return results;
            });
        }

        var completed = 0;
        var total = steps.length;
        var results = [];
        var chain = Promise.resolve();
        setGenRecalcButtonPhaseLabel('Memuat ulang verifikasi...');
        setStatusGeneratePersediaan('info',
            '<i class="fas fa-spinner fa-spin"></i> Memuat ulang datatable verifikasi bulan <strong>'
            + escapeHtmlGen(bulanKey) + '</strong>...'
        );

        steps.forEach(function(step) {
            chain = chain.then(function() {
                return step.fn(bulanKey, { skipScroll: true, initDelay: 100 }).then(function(result) {
                    completed++;
                    results.push(result);
                    setStatusGeneratePersediaan('info',
                        '<i class="fas fa-spinner fa-spin"></i> Memuat verifikasi (' + completed + '/' + total + '): '
                        + escapeHtmlGen(step.label)
                    );
                    return result;
                });
            });
        });

        return chain.then(function() {
            return new Promise(function(resolve) {
                setTimeout(function() {
                    try {
                        adjustPersediaanTabDataTables();
                        adjustGenerateProsesPembelianTables();
                        adjustGenerateProsesProduksiTables();
                        adjustGenerateProsesPecahSatuanTables();
                        adjustGenerateProsesPenjualanTables();
                    } catch (eAdj) {}
                    setStatusGeneratePersediaan('success',
                        'Datatable verifikasi bulan <strong>' + escapeHtmlGen(bulanKey)
                        + '</strong> telah dimuat ulang. Scroll ke bawah untuk detail.'
                    );
                    resolve(results);
                }, 150);
            });
        });
    }

    function afterGenRecalcSuccessOk(bulanKey, data, ctx) {
        ctx = ctx || {};
        var s = ctx.s || (data && data.summary) || {};

        if ($('#bulan_persediaan').val() !== bulanKey) {
            $('#bulan_persediaan').val(bulanKey);
        }
        savePersediaanBulanData(bulanKey);
        savePersediaanGenFromBulanKey(bulanKey);
        cekGeneratePersediaanBulan();
        loadHistoryGenerateList(bulanKey);

        function scrollToGenResult() {
            setTimeout(function() {
                try {
                    adjustGenRecalcDataTables();
                    adjustPersediaanTabDataTables();
                    adjustGenerateProsesPembelianTables();
                    adjustGenerateProsesProduksiTables();
                    adjustGenerateProsesPecahSatuanTables();
                    adjustGenerateProsesPenjualanTables();
                } catch (eAdj2) {}
                if ($('#gen-recalc-result-wrap').length) {
                    $('html, body').animate({ scrollTop: $('#gen-recalc-result-wrap').offset().top - 70 }, 400);
                } else if ((s.pembelian_gagal || 0) > 0 && $('#gen-recalc-gagal-wrap').length) {
                    $('html, body').animate({ scrollTop: $('#gen-recalc-gagal-wrap').offset().top - 80 }, 400);
                } else if ((genRecalcData.gagal_insert_persediaan || []).length > 0 && $('#gen-recalc-gagal-persediaan-wrap').length) {
                    $('html, body').animate({ scrollTop: $('#gen-recalc-gagal-persediaan-wrap').offset().top - 80 }, 400);
                }
            }, 200);
        }

        function finishWithLocalSave() {
            saveGenProsesLocalSnapshot(bulanKey);
            setStatusGeneratePersediaan('success',
                'Hasil Generate &amp; Recalculate bulan <strong>' + escapeHtmlGen(bulanKey)
                + '</strong> ditampilkan di box verifikasi (tersimpan di data lokal).'
            );
            scrollToGenResult();
        }

        // Jika box sudah terisi dari proses generate, jangan dihancurkan lagi —
        // cukup pastikan tersimpan lokal. Jika masih kosong, muat ulang dari server.
        var alreadyFilled = genProsesMountHasContent()
            || genProsesPembelianMountHasContent()
            || genProsesProduksiMountHasContent()
            || genProsesPecahSatuanMountHasContent()
            || genProsesPenjualanMountHasContent()
            || genProsesPersediaanFullMountHasContent();

        if (alreadyFilled) {
            finishWithLocalSave();
            return;
        }

        refreshAllGenerateProsesVerificationViews(bulanKey, { showSwal: true }).then(function() {
            finishWithLocalSave();
        }).catch(function(err) {
            console.warn('Refresh verifikasi setelah OK:', err);
            if (!restoreGenProsesLocalSnapshot(bulanKey)) {
                setStatusGeneratePersediaan('warning', 'Gagal memuat ulang datatable verifikasi. Coba klik History Generate (Muat).');
            }
            scrollToGenResult();
        });
    }

    $(document).on('shown.bs.tab', '#gen-proses-persediaan-full-mount a[data-toggle="pill"]', function() {
        setTimeout(adjustPersediaanTabDataTables, 120);
    });

    function htmlGenRecalcProgress(data) {
        var phaseLabel = data.progress_label || '';
        if (!phaseLabel) {
            if (data.phase === 'verifikasi_pembelian') {
                phaseLabel = 'Fase 1: Verifikasi uuid_persediaan — tbl_pembelian / tbl_pembelian_jasa';
            } else if (data.phase === 'verifikasi_penjualan') {
                phaseLabel = 'Fase 2: Verifikasi uuid_persediaan — tbl_penjualan (bulan target)';
            } else if (data.phase === 'reset_target') {
                phaseLabel = 'Fase 3: Mengosongkan persediaan bulan target';
            } else if (data.phase === 'copy_persediaan') {
                phaseLabel = 'Fase 4: Copy persediaan dari bulan sebelumnya';
            } else if (data.phase === 'proses_pembelian') {
                phaseLabel = 'Fase 5: Pembelian → insert ke persediaan (beli)';
            } else if (data.phase === 'proses_produksi') {
                phaseLabel = 'Fase 6: sys_unit_produk → insert ke persediaan (sa)';
            } else if (data.phase === 'proses_produksi_bahan') {
                phaseLabel = 'Fase 7: sys_unit_produk_bahan → bahan_produksi & total_10';
            } else if (data.phase === 'proses_pecah_satuan' || data.phase === 'pecah_satuan') {
                phaseLabel = 'Fase 8: Pecah satuan → pecah_satuan & total_10 / SA target';
            } else if (data.phase === 'proses_penjualan' || data.phase === 'penjualan') {
                phaseLabel = 'Fase 9: tbl_penjualan → persediaan (penjualan + unit)';
            } else if (data.phase === 'pembelian') {
                phaseLabel = 'Fase 2: Pembelian → beli';
            } else if (data.phase === 'unit_produk') {
                phaseLabel = 'Fase 3: Produk jadi (sys_unit_produk) → SA & total_10';
            } else if (data.phase === 'produksi') {
                phaseLabel = 'Fase 4: Produksi bahan → bahan_produksi & total_10';
            } else {
                phaseLabel = 'Fase 1: Generate dari bulan sumber';
            }
        }
        var total = data.total_phase || data.total_sumber || 1;
        var selesai = data.offset_selesai || 0;
        var pct = total > 0 ? Math.min(100, Math.round((selesai / total) * 100)) : 0;
        return htmlGenRecalcProcessAnimWrap(
            '<p style="margin:0 0 8px;"><strong>' + phaseLabel + '</strong> — ' + selesai + ' / ' + total + '</p>'
            + htmlGenRecalcProgressBar(pct)
            + '<p class="small text-muted mb-0">' + escapeHtmlGen(data.pesan || '') + '</p>'
            + htmlGenRecalcWaitFooter()
        );
    }

    var GEN_RECALC_BATCH_LIMIT = 800;

    function finalizeGenRecalcBatchDone(bulanKey, data, ctx) {
        ctx = ctx || {};
        var s = ctx.s || data.summary || {};
        var isV2Ready = !!ctx.isV2Ready;
        var isGenerateOnly = !!ctx.isGenerateOnly;
        var isPembelianOnly = !!ctx.isPembelianOnly;
        var summaryHtml = ctx.summaryHtml || '';
        if (data.rekap_penjualan_per_unit) {
            summaryHtml += '<br/><small class="text-muted">Rekap penjualan barang per unit diperbarui ('
                + escapeHtmlGen(String(data.rekap_penjualan_per_unit.jumlah_unit || 0))
                + ' unit).</small>';
        }

        if (isV2Ready) {
            saveGenRecalcResultToStorage(bulanKey);
            var histLine = '';
            if (data.history_saved && data.history_id) {
                histLine = '<br/><small class="text-muted"><i class="fas fa-database mr-1"></i>History tersimpan (ID '
                    + escapeHtmlGen(String(data.history_id))
                    + (data.id_generate_run ? ', run #' + escapeHtmlGen(String(data.id_generate_run)) : '')
                    + ') untuk bulan <strong>' + escapeHtmlGen(data.bulan_target_label || bulanKey) + '</strong>.</small>';
            } else if (data.history_saved === false && data.history_save_message) {
                histLine = '<br/><small class="text-danger"><i class="fas fa-exclamation-triangle mr-1"></i>'
                    + escapeHtmlGen(data.history_save_message) + '</small>';
            }
            setStatusGeneratePersediaan('success', summaryHtml + histLine);
            loadHistoryGenerateList(bulanKey);
        } else if (typeof loadGenRecalcHistoryFromServer === 'function') {
            loadGenRecalcHistoryFromServer(bulanKey);
        } else {
            renderGenRecalcDataTables();
        }
        if (!isV2Ready) {
            saveGenRecalcResultToStorage(bulanKey);
            setStatusGeneratePersediaan('success', summaryHtml);
        }
        if (bulanKey === getBulanRekapAktif()) {
            rekapPenjualanUnitLoaded = false;
            if ($('#rekap-panel-penjualan-per-unit').hasClass('active')) {
                loadRekapPenjualanPerUnit(true);
            }
        }

        if (!isV2Ready && !isGenerateOnly) {
            if (data.extra_result_tables) {
                mergeExtraResultTablesIntoGenRecalcData(data.extra_result_tables);
                renderGenRecalcExtraTables();
            } else {
                loadGenRecalcExtraTablesFromServer(bulanKey);
            }
            if (data.summary_tables && data.summary_tables.ok) {
                renderGenRecalcSummaryTables(data.summary_tables);
            } else {
                loadGenRecalcSummaryTablesFromServer(bulanKey);
            }
        }
        loadHistoryGenerateList(bulanKey);

        stopGenRecalcBatchRunning();

        var swalIcon = isV2Ready
            ? ((s.verifikasi_penjualan_orphan || 0) > 0 ? 'warning' : 'success')
            : (isGenerateOnly
            ? ((data.has_masalah || (s.verifikasi_beda || 0) > 0 || (s.verifikasi_tidak_ada_target || 0) > 0 || (s.verifikasi_target_ekstra || 0) > 0 || (s.masalah_negatif || 0) > 0) ? 'warning' : 'success')
            : 'success');
        var swalTitle = isV2Ready ? 'Generate, Pembelian, Produksi, Bahan Produksi & Penjualan selesai'
            : (isGenerateOnly ? 'Generate selesai' : (isPembelianOnly ? 'Generate + Pembelian selesai' : 'Selesai'));
        var masalahNotice = '';
        if (isGenerateOnly && (s.masalah_negatif || 0) > 0) {
            masalahNotice = '<br/><strong class="text-danger">Perhatian: ditemukan nilai total_10 minus di bulan sumber — tidak di-copy.</strong>';
        }

        if (typeof Swal !== 'undefined' && Swal.isVisible()) {
            closeGenRecalcProcessSwalThen(function() {
                Swal.fire({
                    icon: swalIcon,
                    title: swalTitle,
                    html: summaryHtml + masalahNotice
                        + ((s.pembelian_gagal || 0) > 0
                            ? '<br/><strong class="text-danger">Ada ' + s.pembelian_gagal + ' pembelian gagal — scroll ke tabel merah <em>Gagal Generate atau Recalculate</em> di paling bawah.</strong>'
                            : '')
                        + '<br/><small>Klik <strong>OK</strong> untuk memuat ulang semua datatable verifikasi bulan target.</small>',
                    confirmButtonText: 'OK',
                    allowOutsideClick: true
                }).then(function() {
                    afterGenRecalcSuccessOk(bulanKey, data, {
                        s: s,
                        isV2Ready: isV2Ready,
                        isGenerateOnly: isGenerateOnly,
                        isPembelianOnly: isPembelianOnly
                    });
                });
            }, 10);
            return;
        }

        Swal.fire({
            icon: swalIcon,
            title: swalTitle,
            html: summaryHtml + masalahNotice
                + ((s.pembelian_gagal || 0) > 0
                    ? '<br/><strong class="text-danger">Ada ' + s.pembelian_gagal + ' pembelian gagal — scroll ke tabel merah <em>Gagal Generate atau Recalculate</em> di paling bawah.</strong>'
                    : '')
                + '<br/><small>Klik <strong>OK</strong> untuk memuat ulang semua datatable verifikasi bulan target.</small>',
            confirmButtonText: 'OK',
            allowOutsideClick: true
        }).then(function() {
            afterGenRecalcSuccessOk(bulanKey, data, {
                s: s,
                isV2Ready: isV2Ready,
                isGenerateOnly: isGenerateOnly,
                isPembelianOnly: isPembelianOnly
            });
        });
    }

    function destroyGenRecalcDataTables() {
        destroyAllGenRecalcDataTables();
    }

    function runGenerateRecalculateBatch(bulanKey, offset, runner) {
        if (!userCanGeneratePersediaan) {
            runner.active = false;
            stopGenRecalcBatchRunning();
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                text: 'Generate & Recalculate hanya untuk iwanesia.id@gmail.com.'
            });
            return;
        }
        runner = runner || { offset: 0, active: true, isStart: true };
        runner.bulanKey = bulanKey;
        runner.offset = parseInt(offset, 10) || 0;
        runner.active = runner.active !== false;
        runner.retryCount = parseInt(runner.retryCount, 10) || 0;
        genRecalcRunnerState = runner;

        if (!runner.active || !genRecalcBatchRunning) {
            return;
        }

        if (genRecalcInFlight) {
            return;
        }

        if (runner.isStart && typeof Swal !== 'undefined' && !Swal.isVisible()) {
            showGenRecalcProcessSwal(htmlGenRecalcProgress({
                phase: 'verifikasi_pembelian',
                progress_label: 'Fase 1: Verifikasi tbl_pembelian / tbl_pembelian_jasa',
                offset_selesai: 0,
                total_phase: 1,
                pesan: 'Menunggu respons server...'
            }), true);
        }
        var fd = new FormData();
        fd.append('bulan', bulanKey);
        fd.append('offset', offset);
        fd.append('limit', GEN_RECALC_BATCH_LIMIT);
        if (runner.isStart) {
            fd.append('start', '1');
        }

        var requestId = ++genRecalcActiveRequestId;
        var thisOffset = runner.offset;
        var localAbortController = null;
        var fetchOptions = {
            method: 'POST',
            body: fd,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        };

        if (typeof AbortController !== 'undefined') {
            localAbortController = new AbortController();
            genRecalcAbortController = localAbortController;
            fetchOptions.signal = localAbortController.signal;
        }

        genRecalcInFlight = true;
        clearGenRecalcWatchdog();
        genRecalcWatchdogTimer = setTimeout(function() {
            if (!genRecalcBatchRunning || !runner.active || !genRecalcInFlight || requestId !== genRecalcActiveRequestId) {
                return;
            }
            genRecalcInFlight = false;
            genRecalcActiveRequestId++;
            if (localAbortController && typeof localAbortController.abort === 'function') {
                try {
                    localAbortController.abort();
                } catch (eAbortReq) {}
            }
            runner.retryCount = (parseInt(runner.retryCount, 10) || 0) + 1;
            var delayTimeout = Math.min(8000, GEN_RECALC_RETRY_BASE_DELAY_MS * runner.retryCount);
            setStatusGeneratePersediaan(
                'info',
                '<i class="fas fa-spinner fa-spin"></i> Respons server lama pada offset <strong>'
                + thisOffset + '</strong>. Mencoba lanjut otomatis...'
            );
            scheduleGenRecalcNextRun(function() {
                if (genRecalcBatchRunning && runner.active && !genRecalcInFlight) {
                    runGenerateRecalculateBatch(bulanKey, thisOffset, runner);
                }
            }, delayTimeout);
        }, GEN_RECALC_REQUEST_TIMEOUT_MS);

        fetch(urlGenerateRecalculateBatch, fetchOptions)
        .then(parseJsonFetchResponse)
        .then(function(data) {
            if (requestId !== genRecalcActiveRequestId) {
                return;
            }
            clearGenRecalcInFlightState();
            runner.retryCount = 0;

            if (!data.ok) {
                stopGenRecalcBatchRunning();
                closeGenRecalcProcessSwalThen(function() {
                    Swal.fire({
                        icon: data.no_source_data ? 'warning' : 'error',
                        title: data.no_source_data ? 'Bulan referensi kosong' : 'Gagal',
                        text: data.message || 'Proses gagal'
                    });
                }, 10);
                runner.active = false;
                return;
            }

            if (data.items_persediaan && data.items_persediaan.length) {
                pushGenRecalcPersediaanItems(data.items_persediaan);
            }
            if (data.items_pembelian && data.items_pembelian.length) {
                genRecalcData.pembelian = genRecalcData.pembelian.concat(data.items_pembelian);
            }
            if (data.items_pembelian_update && data.items_pembelian_update.length) {
                genRecalcData.pembelian_update = genRecalcData.pembelian_update.concat(data.items_pembelian_update);
            }
            if (data.items_pembelian_baru && data.items_pembelian_baru.length) {
                genRecalcData.pembelian_baru = genRecalcData.pembelian_baru.concat(data.items_pembelian_baru);
            }
            if (data.items_penjualan && data.items_penjualan.length) {
                genRecalcData.penjualan = genRecalcData.penjualan.concat(data.items_penjualan);
            }
            if (data.items_penjualan_update && data.items_penjualan_update.length) {
                genRecalcData.penjualan_update = genRecalcData.penjualan_update.concat(data.items_penjualan_update);
            }
            if (data.items_unit_produk && data.items_unit_produk.length) {
                genRecalcData.unit_produk = genRecalcData.unit_produk.concat(data.items_unit_produk);
            }
            if (data.items_produksi && data.items_produksi.length) {
                genRecalcData.unit_produk = genRecalcData.unit_produk.concat(data.items_produksi);
            }
            if (data.items_unit_produk_update && data.items_unit_produk_update.length) {
                genRecalcData.unit_produk_update = genRecalcData.unit_produk_update.concat(data.items_unit_produk_update);
            }
            if (data.items_produksi && data.items_produksi.length) {
                genRecalcData.produksi = genRecalcData.produksi.concat(data.items_produksi);
            }
            if (data.items_produksi_update && data.items_produksi_update.length) {
                genRecalcData.produksi_update = genRecalcData.produksi_update.concat(data.items_produksi_update);
            }
            if (data.items_pecah_satuan && data.items_pecah_satuan.length) {
                genRecalcData.pecah_satuan = genRecalcData.pecah_satuan.concat(data.items_pecah_satuan);
            }
            if (data.items_pecah_satuan_update && data.items_pecah_satuan_update.length) {
                genRecalcData.pecah_satuan_update = genRecalcData.pecah_satuan_update.concat(data.items_pecah_satuan_update);
            }
            if (data.items_generate_verifikasi && data.items_generate_verifikasi.length) {
                genRecalcData.generate_verifikasi = data.items_generate_verifikasi;
            }
            if (data.items_generate_masalah && data.items_generate_masalah.length) {
                genRecalcData.generate_masalah = data.items_generate_masalah;
            }
            ensureGenRecalcDataShape();
            rebuildGagalGenerateRecalculateData();
            rebuildGagalInsertPersediaanData();
            if (data.phase === 'unit_produk' || data.phase === 'produksi') {
                $('#gen-recalc-phase-produksi').removeClass('d-none');
            }
            if (data.phase === 'penjualan' || (genRecalcData.penjualan || []).length > 0 || (genRecalcData.penjualan_update || []).length > 0) {
                $('#gen-recalc-phase-penjualan').removeClass('d-none');
            }

            var shouldRenderTables = !!data.done || !!data.phase_changed;
            if (shouldRenderTables) {
                try {
                    renderGenRecalcDataTables();
                    saveGenRecalcResultToStorage(bulanKey);
                    adjustGenRecalcDataTables();
                } catch (eRender) {
                    console.error('GenRecalc render:', eRender);
                }
            }
            if (Swal.isVisible()) {
                updateGenRecalcProcessSwal(htmlGenRecalcProgress(data));
            }

			if (!data.done) {
                if (data.phase_changed && data.copy_persediaan_ready) {
                    loadGenerateProsesPersediaanView(bulanKey, { skipScroll: true });
                }
                if (data.produksi_ready) {
                    loadGenerateProsesProduksiView(bulanKey, { skipScroll: true });
                }
				if (data.pembelian_ready) {
					loadGenerateProsesPembelianView(bulanKey, { skipScroll: true });
				}
                if (data.pecah_satuan_ready) {
                    loadGenerateProsesPecahSatuanView(bulanKey, { skipScroll: true });
                }
                if (data.penjualan_ready) {
                    loadGenerateProsesPenjualanView(bulanKey, { skipScroll: true });
                }
				if (data.phase_changed) {
                    runner.offset = 0;
                } else {
                    runner.offset = data.offset_selesai || 0;
                }
                runner.isStart = false;
                scheduleGenRecalcNextRun(function() {
                    runGenerateRecalculateBatch(bulanKey, runner.offset, runner);
                }, 0);
                return;
            }

            runner.active = false;

            var s = data.summary || {};
            var isV2Ready = !!(data.v2_ready || s.v2_ready);
            var isGenerateOnly = !!(data.generate_only || s.generate_only);
            var isPembelianOnly = !!(data.pembelian_only || s.pembelian_only);
            var skipPecahSatuan = !!(data.skip_pecah_satuan || s.skip_pecah_satuan);
            var skipPenjualan = !!(data.skip_penjualan || s.skip_penjualan);
            var summaryHtml;
            if (isV2Ready) {
                $('#gen-recalc-phase-lanjut').addClass('d-none');
                $('#gen-recalc-summary-wrap').addClass('d-none');
                $('#gen-recalc-mode-notice').removeClass('d-none');
                var orphanLine = '';
                if ((s.verifikasi_penjualan_orphan || 0) > 0) {
                    orphanLine = '<br/><span class="text-warning">Penjualan tanpa referensi pembelian/persediaan: <strong>'
                        + (s.verifikasi_penjualan_orphan || 0) + '</strong> record (kemungkinan produk baru)</span>';
                }
                summaryHtml = '<strong class="text-success">'
                    + (skipPenjualan || skipPecahSatuan
                        ? 'Generate, copy persediaan, pembelian &amp; produksi selesai (penjualan/pecah satuan di-skip sementara)'
                        : 'Generate, copy persediaan, pembelian, produksi &amp; penjualan selesai')
                    + '</strong><br/>'
                    + 'Waktu proses: <strong>' + escapeHtmlGen(s.generated_at || '') + '</strong><br/>'
                    + 'Bulan target: <strong>' + escapeHtmlGen(s.bulan_label || bulanKey) + '</strong> '
                    + '(sumber: ' + escapeHtmlGen(s.bulan_sumber_label || '') + ')<br/>'
                    + 'Verifikasi pembelian — update/generate uuid: <strong>' + (s.verifikasi_pembelian_update || 0) + '</strong>'
                    + ' (generate baru: <strong>' + (s.verifikasi_pembelian_generate || 0) + '</strong>, '
                    + 'sudah ada: <strong>' + (s.verifikasi_pembelian_skip || 0) + '</strong>)<br/>'
                    + 'Verifikasi penjualan — update uuid: <strong>' + (s.verifikasi_penjualan_update || 0) + '</strong>, '
                    + 'sudah aman: <strong>' + ((s.verifikasi_penjualan_skip || 0) + (s.verifikasi_penjualan_aman || 0)) + '</strong>'
                    + orphanLine
                    + '<br/>Hapus data bulan target: <strong>' + (s.reset_target || 0) + '</strong> record'
                    + ((s.target_kosong_verified || 0) === 1
                        ? ' <span class="text-success">(kosong diverifikasi ✓)</span>'
                        : '')
                    + '<br/>Copy dari bulan sumber: <strong>' + (s.generate_insert || 0) + '</strong> record'
                    + '<br/>Pembelian → persediaan — barang: <strong>' + (s.pembelian_barang_insert || 0) + '</strong> insert'
                    + ', jasa: <strong>' + (s.pembelian_jasa_insert || 0) + '</strong> insert'
                    + ((s.pembelian_skip || 0) > 0 ? ' (lewati: <strong>' + s.pembelian_skip + '</strong>)' : '')
                    + '<br/>Produksi (sys_unit_produk) → persediaan: <strong>' + (s.produksi_insert || 0) + '</strong> insert'
                    + ((s.produksi_skip || 0) > 0 ? ' (lewati: <strong>' + s.produksi_skip + '</strong>)' : '')
                    + '<br/>Bahan produksi → persediaan: <strong>' + (s.produksi_bahan_update || 0) + '</strong> cocok, <strong class="text-danger">' + (s.produksi_bahan_tidak_cocok || 0) + '</strong> UUID tidak cocok'
                    + ' | persediaan_stock_bulanan: <strong>' + (s.produksi_bahan_stock_bulanan_update || 0) + '</strong> sinkron, <strong class="text-danger">' + (s.produksi_bahan_stock_bulanan_tidak_cocok || 0) + '</strong> tidak ditemukan'
                    + (skipPenjualan
                        ? '<br/><span class="text-warning">Fase penjualan di-<strong>skip sementara</strong>.</span>'
                        : '<br/>Penjualan → persediaan — masuk: <strong>' + (s.penjualan_masuk || 0) + '</strong>'
                            + ', tidak masuk: <strong class="text-danger">' + (s.penjualan_tidak_masuk || 0) + '</strong>'
                            + ', verifikasi manual: <strong class="text-warning">' + (s.penjualan_manual || 0) + '</strong>'
                            + ((s.penjualan_skip || 0) > 0 ? ' (lewati jumlah 0: <strong>' + s.penjualan_skip + '</strong>)' : ''))
                    + (skipPecahSatuan
                        ? '<br/><span class="text-warning">Fase pecah satuan di-<strong>skip sementara</strong>.</span>'
                        : '')
                    + '<br/><em class="text-muted">Lihat box <strong>Persediaan Proses Generate</strong> (verifikasi copy), <strong>Proses Pembelian</strong>, <strong>Proses Produksi</strong>, <strong>Proses Penjualan</strong>, dan <strong>Verifikasi Persediaan Lengkap</strong> di bawah untuk datatable &amp; rekap verifikasi.</em>';

                if (skipPecahSatuan) {
                    $('#gen-proses-pecah-satuan-mount').html(
                        '<div class="alert alert-warning mb-0">Fase pecah satuan di-skip sementara sesuai pengaturan proses saat ini.</div>'
                    );
                }
                if (skipPenjualan) {
                    $('#gen-proses-penjualan-mount').html(
                        '<div class="alert alert-warning mb-0">Fase penjualan di-skip sementara sesuai pengaturan proses saat ini.</div>'
                    );
                }
            } else if (isGenerateOnly) {
                $('#gen-recalc-phase-lanjut').addClass('d-none');
                $('#gen-recalc-summary-wrap').addClass('d-none');
                $('#gen-recalc-mode-notice').removeClass('d-none');
                var verIcon = (s.verifikasi_beda || 0) > 0 || (s.verifikasi_tidak_ada_target || 0) > 0 || (s.verifikasi_target_ekstra || 0) > 0
                    ? 'text-danger' : 'text-success';
                var masalahHtml = '';
                if ((s.masalah_total || 0) > 0) {
                    masalahHtml = '<br/><span class="text-danger">Data bermasalah/tidak di-generate: <strong>' + (s.masalah_total || 0) + '</strong>'
                        + ' (minus: <strong>' + (s.masalah_negatif || 0) + '</strong>, skip total_10≤0: <strong>' + (s.masalah_skip_total10 || 0) + '</strong>)</span>';
                }
                summaryHtml = '<strong class="text-warning">Fase generate selesai (salin 1:1)</strong><br/>'
                    + 'Waktu proses: <strong>' + escapeHtmlGen(s.generated_at || '') + '</strong><br/>'
                    + 'Bulan target: <strong>' + escapeHtmlGen(s.bulan_label || bulanKey) + '</strong> '
                    + '(sumber: ' + escapeHtmlGen(s.bulan_sumber_label || '') + ')<br/>'
                    + 'Generate — Insert: <strong>' + (s.generate_insert || 0) + '</strong>, Update: <strong>' + (s.generate_update || 0) + '</strong>, '
                    + 'Lewati: <strong>' + (s.generate_skip || 0) + '</strong><br/>'
                    + '<span class="' + verIcon + '">Verifikasi vs bulan sumber — Cocok: <strong>' + (s.verifikasi_cocok || 0) + '</strong>, '
                    + 'Beda: <strong>' + (s.verifikasi_beda || 0) + '</strong>, '
                    + 'Tidak ada di target: <strong>' + (s.verifikasi_tidak_ada_target || 0) + '</strong>, '
                    + 'Target ekstra: <strong>' + (s.verifikasi_target_ekstra || 0) + '</strong></span>'
                    + masalahHtml
                    + '<br/><em class="text-muted">Fase pembelian, produksi, pecah satuan, dan penjualan belum dijalankan.</em>';
            } else if (isPembelianOnly) {
                $('#gen-recalc-phase-lanjut').removeClass('d-none');
                $('#gen-recalc-phase-produksi').addClass('d-none');
                $('#gen-recalc-phase-penjualan').addClass('d-none');
                $('#gen-recalc-phase-full-only').addClass('d-none');
                $('#gen-recalc-summary-wrap').removeClass('d-none');
                $('#gen-recalc-mode-notice').removeClass('d-none');
                var resetLine = '';
                if ((s.reset_target || 0) > 0 || (s.target_kosong_verified || 0) === 1) {
                    resetLine = 'Hapus data bulan target: <strong>' + (s.reset_target || 0) + '</strong> record'
                        + ((s.target_kosong_verified || 0) === 1
                            ? ' <span class="text-success">(tanggal_beli kosong diverifikasi ✓)</span>'
                            : ' <span class="text-warning">(verifikasi kosong belum lengkap)</span>')
                        + '<br/>';
                }
                summaryHtml = '<strong class="text-success">Generate + Recalculate Pembelian selesai</strong><br/>'
                    + 'Waktu proses: <strong>' + escapeHtmlGen(s.generated_at || '') + '</strong><br/>'
                    + resetLine
                    + 'Bulan target: <strong>' + escapeHtmlGen(s.bulan_label || bulanKey) + '</strong> '
                    + '(sumber: ' + escapeHtmlGen(s.bulan_sumber_label || '') + ')<br/>'
                    + 'Generate — Insert: <strong>' + (s.generate_insert || 0) + '</strong>, Update: <strong>' + (s.generate_update || 0) + '</strong>, '
                    + 'Lewati: <strong>' + (s.generate_skip || 0) + '</strong><br/>'
                    + htmlGenRecalcPembelianSummaryLine(s)
                    + (s.pembelian_gagal ? ' — <em>lihat tabel <strong>Gagal Generate atau Recalculate</strong> di paling bawah</em>' : '')
                    + '<br/><em class="text-muted">Fase penjualan, produksi, dan pecah satuan belum dijalankan. Lihat 6 tabel rekap di bawah.</em>';
            } else {
                $('#gen-recalc-phase-lanjut').removeClass('d-none');
                $('#gen-recalc-phase-produksi').removeClass('d-none');
                $('#gen-recalc-phase-penjualan').removeClass('d-none');
                $('#gen-recalc-phase-full-only').removeClass('d-none');
                $('#gen-recalc-summary-wrap').removeClass('d-none');
                $('#gen-recalc-mode-notice').addClass('d-none');
                summaryHtml = '<strong>Generate &amp; Recalculate selesai</strong><br/>'
                    + 'Bulan target: <strong>' + escapeHtmlGen(s.bulan_label || bulanKey) + '</strong> '
                    + '(sumber: ' + escapeHtmlGen(s.bulan_sumber_label || '') + ')<br/>'
                    + 'Generate — Insert: <strong>' + (s.generate_insert || 0) + '</strong>, Update: <strong>' + (s.generate_update || 0) + '</strong><br/>'
                    + htmlGenRecalcPembelianSummaryLine(s)
                    + '<br/>Produk jadi (sys_unit_produk) diproses: <strong>' + (s.total_unit_produk || 0) + '</strong> — '
                    + 'Update SA: <strong>' + (s.unit_produk_update || 0) + '</strong>, '
                    + 'Insert baru: <strong>' + (s.unit_produk_insert || 0) + '</strong>'
                    + (s.unit_produk_gagal ? ', Gagal: <strong>' + s.unit_produk_gagal + '</strong>' : '')
                    + '<br/>Produksi bahan diproses: <strong>' + (s.total_produksi || 0) + '</strong> — '
                    + 'Update bahan_produksi: <strong>' + (s.produksi_update || 0) + '</strong>'
                    + (s.produksi_tidak_cocok ? ', Tidak cocok: <strong>' + s.produksi_tidak_cocok + '</strong>' : '')
                    + (s.produksi_gagal ? ', Gagal: <strong>' + s.produksi_gagal + '</strong>' : '')
                    + '<br/>Pecah satuan diproses: <strong>' + (s.total_pecah_satuan || 0) + '</strong> — '
                    + 'Update pecah: <strong>' + (s.pecah_update || 0) + '</strong>'
                    + (s.pecah_tidak_cocok ? ', Tidak cocok: <strong>' + s.pecah_tidak_cocok + '</strong>' : '')
                    + (s.pecah_gagal ? ', Gagal: <strong>' + s.pecah_gagal + '</strong>' : '')
                    + '<br/>Penjualan diproses: <strong>' + (s.total_penjualan || 0) + '</strong> — '
                    + 'Update penjualan: <strong>' + (s.penjualan_update || 0) + '</strong>'
                    + (s.penjualan_tidak_cocok ? ', Tidak cocok: <strong>' + s.penjualan_tidak_cocok + '</strong>' : '')
                    + (s.penjualan_gagal ? ', Gagal: <strong>' + s.penjualan_gagal + '</strong>' : '')
                    + ((s.penjualan_uuid_orphan_count || 0) > 0
                        ? '<br/>UUID penjualan tanpa referensi pembelian/persediaan: <strong class="text-warning">' + s.penjualan_uuid_orphan_count + '</strong> record — lihat tabel <em>12. Penjualan — UUID Tidak Ada di Pembelian &amp; Persediaan</em>'
                        : '')
                    + '<br/>Hapus duplikat spop kosong/0 (beli=0): <strong>' + (s.cleanup_spop_kosong || 0) + '</strong>'
                    + ((s.cleanup_spop_kosong_grup || 0) > 0 ? ' (' + s.cleanup_spop_kosong_grup + ' grup)' : '');
            }
            $('#gen-recalc-summary').html(summaryHtml);
            genRecalcSummaryHtml = summaryHtml;

            if (data.ok && (isV2Ready || (s.generate_insert || 0) > 0 || data.refresh_persediaan)) {
                genRecalcV2ProsesReady = !!isV2Ready || (s.generate_insert || 0) > 0;
            }

            var viewSteps = buildGenProsesViewLoadSteps({
                persediaan: !!(data.ok && (isV2Ready || (s.generate_insert || 0) > 0 || data.refresh_persediaan)),
                produksi: !!(data.ok && (isV2Ready || data.produksi_ready)),
                pembelian: !!(data.ok && (isV2Ready || data.pembelian_ready)),
                pecah_satuan: !!(data.ok && !skipPecahSatuan && (isV2Ready || data.pecah_satuan_ready)),
                penjualan: !!(data.ok && !skipPenjualan && (isV2Ready || data.penjualan_ready)),
                persediaan_full: !!(data.ok && isV2Ready)
            });

            var finishCtx = {
                s: s,
                isV2Ready: isV2Ready,
                isGenerateOnly: isGenerateOnly,
                isPembelianOnly: isPembelianOnly,
                summaryHtml: summaryHtml
            };

            if (viewSteps.length > 0) {
                setGenRecalcButtonPhaseLabel('Memuat datatable verifikasi...');
                runGenProsesViewLoadSequence(bulanKey, viewSteps).then(function() {
                    saveGenProsesLocalSnapshot(bulanKey);
                    finalizeGenRecalcBatchDone(bulanKey, data, finishCtx);
                });
            } else {
                finalizeGenRecalcBatchDone(bulanKey, data, finishCtx);
            }
        })
        .catch(function(err) {
            if (requestId !== genRecalcActiveRequestId) {
                return;
            }
            clearGenRecalcInFlightState();

            if (!runner.active || !genRecalcBatchRunning) {
                return;
            }

            if (isGenRecalcRetryableError(err)) {
                runner.retryCount = (parseInt(runner.retryCount, 10) || 0) + 1;
                var delayRetry = Math.min(8000, GEN_RECALC_RETRY_BASE_DELAY_MS * runner.retryCount);
                setStatusGeneratePersediaan(
                    'info',
                    '<i class="fas fa-spinner fa-spin"></i> Koneksi/server belum merespons stabil. Sistem mencoba lanjut otomatis (percobaan '
                    + runner.retryCount + ')...'
                );
                scheduleGenRecalcNextRun(function() {
                    if (genRecalcBatchRunning && runner.active && !genRecalcInFlight) {
                        runGenerateRecalculateBatch(bulanKey, parseInt(runner.offset, 10) || 0, runner);
                    }
                }, delayRetry);
                return;
            }

            runner.active = false;
            stopGenRecalcBatchRunning();
            closeGenRecalcProcessSwalThen(function() {
                Swal.fire({ icon: 'error', title: 'Error', text: String(err) });
            }, 10);
        });
    }

    $('#btn-copy-only-persediaan-januari').on('click', function(e) {
        e.preventDefault();
        var bulanKey = getBulanTargetGenerate();
        if (bulanKey !== '2026-01') {
            Swal.fire({ icon: 'warning', title: 'Target tidak sesuai', text: 'Pilih Januari 2026 untuk mode Copy Saja.' });
            return false;
        }
        if (genRecalcBatchRunning) {
            Swal.fire({ icon: 'info', title: 'Proses masih berjalan', text: 'Tunggu proses yang sedang berjalan selesai terlebih dahulu.' });
            return false;
        }
        if (!userCanGeneratePersediaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                html: 'Copy persediaan hanya untuk pengguna yang memiliki hak Generate.'
            });
            return false;
        }

        var $button = $(this);
        $button.data('copy-only-running', true);
        $button.prop('disabled', true);
        $.ajax({
            url: urlGenerateCopyOnlyJanuaryPreview,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey }
        }).done(function(check) {
            if (!check || !check.ok || (parseInt(check.count_sumber, 10) || 0) < 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data sumber tidak tersedia',
                    text: check && check.message ? $('<div>').html(check.message).text() : 'Tidak ada persediaan Desember 2025 dengan total_10 lebih dari 0.'
                });
                $button.data('copy-only-running', false);
                updateCopyOnlyJanuaryButton();
                return;
            }

            Swal.fire({
                icon: 'warning',
                title: 'Ganti seluruh persediaan Januari 2026?',
                html: 'Januari saat ini memiliki <strong>' + escapeHtmlGen(String(check.count_target || 0)) + '</strong> record. '
                    + 'Mode ini akan mengganti seluruh record Januari dengan <strong>'
                    + escapeHtmlGen(String(check.count_sumber)) + '</strong> record Desember 2025 yang memiliki <code>total_10 &gt; 0</code>.<br/><br/>'
                    + '<strong>Tidak</strong> ada pembelian, produksi, pecah satuan, atau penjualan yang diproses.',
                showCancelButton: true,
                confirmButtonText: 'Ya, ganti Januari dengan saldo Desember',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc3545',
                allowOutsideClick: false
            }).then(function(result) {
                if (!result || !result.isConfirmed) {
                    $button.data('copy-only-running', false);
                    updateCopyOnlyJanuaryButton();
                    return;
                }
                $button.html('<i class="fas fa-spinner fa-spin"></i> Menyalin saldo...');
                $.ajax({
                    url: urlGenerateCopyOnlyJanuary,
                    type: 'POST',
                    dataType: 'json',
                    data: { bulan: bulanKey }
                }).done(function(res) {
                    if (!res || !res.ok || !res.copy_only) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Copy gagal',
                            text: res && res.message ? res.message : 'Server tidak mengonfirmasi hasil copy saja.'
                        });
                        return;
                    }
                    renderGenCopyBulanSebelumnyaTable(res);
                    Swal.fire({
                        icon: 'success',
                        title: 'Copy saja selesai',
                        html: 'Record Januari yang diganti: <strong>' + escapeHtmlGen(String(res.count_target_deleted || 0)) + '</strong><br/>'
                            + 'Record disalin: <strong>' + escapeHtmlGen(String(res.count_target_inserted || 0)) + '</strong><br/>'
                            + 'Record Januari sekarang: <strong>' + escapeHtmlGen(String(res.count_target || 0)) + '</strong><br/><br/>'
                            + 'Proses berhenti di sini; fase lain belum dijalankan.',
                        confirmButtonText: 'OK'
                    });
                }).fail(function(xhr) {
                    var message = xhr && xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Tidak dapat menghubungi server copy persediaan.';
                    Swal.fire({ icon: 'error', title: 'Copy gagal', text: message });
                }).always(function() {
                    $button.data('copy-only-running', false);
                    $button.html('<i class="fas fa-copy"></i> Copy Saja (Desember 2025 → Januari 2026)');
                    updateCopyOnlyJanuaryButton();
                });
            });
        }).fail(function() {
            Swal.fire({ icon: 'error', title: 'Gagal memeriksa data', text: 'Tidak dapat menghubungi server.' });
            $button.data('copy-only-running', false);
            updateCopyOnlyJanuaryButton();
        }).always(function() {
            if (!$button.data('copy-only-running')) {
                updateCopyOnlyJanuaryButton();
            }
        });
        return false;
    });

    $('#btn-generate-persediaan-bulan').on('click', function(e) {
        e.preventDefault();
        if (genRecalcBatchRunning) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    title: 'Proses masih berjalan',
                    html: 'Generate Persediaan sedang diproses.<br/><span class="text-muted small">Mohon tunggu hingga selesai — jangan klik ulang.</span>',
                    confirmButtonText: 'OK'
                });
            }
            return false;
        }
        if (!userCanGeneratePersediaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                html: 'Generate Persediaan hanya untuk <strong>iwanesia.id@gmail.com</strong>.'
            });
            return false;
        }
        if ($(this).prop('disabled') && !$(this).hasClass('gen-recalc-running')) {
            return false;
        }
        var bulanKey = getBulanTargetGenerate();
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Belum siap', text: 'Pilih bulan/tahun target terlebih dahulu.' });
            return false;
        }

        var runGenerateStockBulanan = function() {
            var isLiveJanuary = bulanKey === '2026-01';
            genRecalcBatchRunning = true;
            setGenRecalcButtonBusy(true);
            setStatusGeneratePersediaan('info', '<i class="fas fa-spinner fa-spin"></i> '
                + (isLiveJanuary
                    ? 'Membangun ulang stock live dari 2026-01-01 sampai tanggal server...'
                    : 'Memproses stock dan pembelian bulan <strong>' + escapeHtmlGen(bulanKey) + '</strong>...'));
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: isLiveJanuary ? 'Rebuild Stock Live 2026' : 'Generate Persediaan',
                    html: '<div class="text-left">'
                        + '<div class="d-flex justify-content-between align-items-center mb-2">'
                        + '<strong id="gen-stock-progress-phase">' + (isLiveJanuary ? 'Tahap 1 dari 5 — Saldo awal' : 'Tahap 1 dari 2 — Salin persediaan_stock_bulanan') + '</strong>'
                        + '<strong id="gen-stock-progress-percent">0%</strong></div>'
                        + '<div class="progress mb-2" style="height:18px;">'
                        + '<div id="gen-stock-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width:0%;" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>'
                        + '</div>'
                        + '<div id="gen-stock-progress-stage" class="small mb-1">Menyiapkan data...</div>'
                        + '<div id="gen-stock-progress-count" class="small text-muted">Menunggu jumlah record dari server...</div>'
                        + '<div id="gen-stock-progress-record" class="small text-primary text-truncate"></div>'
                        + '<div class="small text-muted mt-2">' + (isLiveJanuary
                            ? 'Saldo Desember 2025 disalin satu kali, lalu transaksi 2026 diproses tanpa membuat snapshot Februari dan seterusnya.'
                            : 'Tahap ini menyalin stock bulan sebelumnya lalu memproses seluruh pembelian bulan target.') + '</div>'
                        + '</div>',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false
                });
            }

            var progressXhr = new XMLHttpRequest();
            var responseOffset = 0;
            var pendingStreamLine = '';
            var resultReceived = false;

            var showGenerateProgress = function(event) {
                var percent = Math.max(0, Math.min(100, parseInt(event.percent, 10) || 0));
                var stage = document.getElementById('gen-stock-progress-stage');
                var percentLabel = document.getElementById('gen-stock-progress-percent');
                var progressBar = document.getElementById('gen-stock-progress-bar');
                var countLabel = document.getElementById('gen-stock-progress-count');
                var phaseLabel = document.getElementById('gen-stock-progress-phase');
                var recordLabel = document.getElementById('gen-stock-progress-record');
                var purchasePhase = event.phase === 'purchase';
                if (phaseLabel) {
                    phaseLabel.textContent = event.phase_label || (purchasePhase
                        ? 'Tahap 2 dari 2 — Proses tbl_pembelian'
                        : 'Tahap 1 dari 2 — Salin persediaan_stock_bulanan');
                }
                if (stage) {
                    stage.textContent = event.message || 'Memproses data...';
                }
                if (percentLabel) {
                    percentLabel.textContent = percent + '%';
                }
                if (progressBar) {
                    progressBar.style.width = percent + '%';
                    progressBar.setAttribute('aria-valuenow', String(percent));
                    progressBar.classList.toggle('bg-success', !purchasePhase);
                    progressBar.classList.toggle('bg-primary', purchasePhase);
                }
                if (countLabel) {
                    var processed = parseInt(event.processed, 10) || 0;
                    var total = parseInt(event.total, 10) || 0;
                    countLabel.textContent = total > 0
                        ? (purchasePhase ? 'Pembelian diperiksa: ' : 'Stock disalin: ')
                            + processed.toLocaleString('id-ID') + ' dari ' + total.toLocaleString('id-ID')
                        : (purchasePhase ? 'Menyiapkan jumlah record pembelian...' : 'Menyiapkan jumlah record stock...');
                }
                if (recordLabel) {
                    recordLabel.textContent = event.record ? 'Sedang diproses: ' + event.record : '';
                }
            };

            var handleGenerateResult = function(res) {
                resultReceived = true;
                if (!res || !res.ok) {
                    stopGenRecalcBatchRunning();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Generate gagal', text: (res && res.message) ? res.message : 'Server tidak mengembalikan hasil generate.' });
                    }
                    setStatusGeneratePersediaan('danger', escapeHtmlGen((res && res.message) ? res.message : 'Generate persediaan gagal.'));
                    return;
                }
                destroyGenerateProsesPersediaanTables();
                $('#gen-proses-persediaan-mount').html(res.html || '');
                $('#gen-proses-pembelian-wrap, #gen-proses-pembelian-jasa-wrap, #gen-proses-produksi-wrap, #gen-proses-pecah-satuan-wrap, #gen-proses-penjualan-wrap, #gen-proses-persediaan-full-wrap, #gen-recalc-summary-wrap').addClass('d-none');
                var resultSummary = 'Generate <strong>' + escapeHtmlGen(bulanKey) + '</strong> selesai. '
                    + 'Saldo awal/copy: <strong>' + (parseInt(res.count_copied, 10) || 0) + '</strong>, '
                    + 'pembelian: <strong>' + (parseInt(res.count_purchases, 10) || 0) + '</strong>, '
                    + 'update: <strong>' + (parseInt(res.count_purchase_updated, 10) || 0) + '</strong>, '
                    + 'record baru: <strong>' + (parseInt(res.count_purchase_inserted, 10) || 0) + '</strong>. '
                    + 'Bahan produksi: <strong>' + (parseInt(res.count_bahan_proses, 10) || 0) + '</strong>, '
                    + 'belum terproses: <strong class="text-danger">' + (parseInt(res.count_bahan_tidak_terproses, 10) || 0) + '</strong>. ';
                if (res.live_stock) {
                    resultSummary += 'Penjualan diproses: <strong>' + (parseInt(res.count_sales_processed, 10) || 0) + '</strong>, '
                        + 'belum terverifikasi: <strong class="text-danger">' + (parseInt(res.count_sales_unverified, 10) || 0) + '</strong>. '
                        + 'Pembelian tidak terpetakan: <strong class="text-danger">' + (parseInt(res.count_purchase_unmatched, 10) || 0) + '</strong>; '
                        + 'produk tidak terpetakan: <strong class="text-danger">' + (parseInt(res.count_product_unmatched, 10) || 0) + '</strong>. ';
                }
                resultSummary += escapeHtmlGen(res.persediaan_sync_message || '');
                $('#gen-recalc-summary').html(resultSummary);
                var bahanBelumTerproses = parseInt(res.count_bahan_tidak_terproses, 10) || 0;
                var generateHasWarning = !res.persediaan_sync_ok || bahanBelumTerproses > 0
                    || (parseInt(res.count_sales_unverified, 10) || 0) > 0
                    || (parseInt(res.count_purchase_unmatched, 10) || 0) > 0
                    || (parseInt(res.count_product_unmatched, 10) || 0) > 0;
                setStatusGeneratePersediaan(
                    generateHasWarning ? 'warning' : 'success',
                    'Generate Persediaan bulan <strong>' + escapeHtmlGen(bulanKey) + '</strong>. '
                    + (res.live_stock ? 'Saldo stock live dihitung sampai ' + escapeHtmlGen(res.tanggal_akhir || '') + '. '
                        + (generateHasWarning ? 'Periksa transaksi yang belum terpetakan atau stock tidak cukup.' : 'Semua transaksi terpetakan.')
                        : (generateHasWarning ? 'Periksa tabel bahan produksi nomor 6 dan status recalculate.' : 'Semua bahan terkonfirmasi pada kedua tabel stock.'))
                );
                stopGenRecalcBatchRunning();
                var showGenerateResults = function() {
                    var $generateTab = $('#tab-generate-persediaan');
                    var renderResults = function() {
                        initGenerateProsesPersediaanTables();
                        if ($('#gen-recalc-result-wrap').length) {
                            $('html, body').animate({ scrollTop: $('#gen-recalc-result-wrap').offset().top - 70 }, 350);
                        }
                    };
                    if ($generateTab.hasClass('active')) {
                        renderResults();
                    } else {
                        $generateTab.one('shown.bs.tab', renderResults).tab('show');
                    }
                };
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: generateHasWarning ? 'warning' : 'success',
                        title: generateHasWarning ? 'Generate selesai dengan pemeriksaan' : 'Generate selesai',
                        text: res.live_stock
                            ? 'Saldo Januari dan seluruh transaksi 2026 sampai ' + (res.tanggal_akhir || '') + ' ditampilkan di tab Generate Persediaan.'
                            : 'Hasil copy, pembelian, dan bahan produksi ditampilkan di tab Generate Persediaan.',
                        confirmButtonText: 'OK',
                        timer: 2000,
                        timerProgressBar: true,
                        allowOutsideClick: false
                    }).then(function() {
                        showGenerateResults();
                    });
                } else {
                    showGenerateResults();
                }
            };

            var handleGenerateFailure = function(message) {
                stopGenRecalcBatchRunning();
                setStatusGeneratePersediaan('danger', escapeHtmlGen(message));
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Generate gagal', text: message });
                }
            };

            var consumeGenerateEvent = function(line) {
                var event;
                try {
                    event = JSON.parse(line);
                } catch (error) {
                    return;
                }
                if (event.type === 'progress') {
                    showGenerateProgress(event);
                } else if (event.type === 'result') {
                    handleGenerateResult(event);
                }
            };

            progressXhr.open('POST', urlGenerateStockBulanan, true);
            progressXhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
            progressXhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            progressXhr.onprogress = function() {
                var response = progressXhr.responseText || '';
                pendingStreamLine += response.substring(responseOffset);
                responseOffset = response.length;
                var lines = pendingStreamLine.split('\n');
                pendingStreamLine = lines.pop() || '';
                for (var i = 0; i < lines.length; i++) {
                    if (lines[i].trim()) {
                        consumeGenerateEvent(lines[i]);
                    }
                }
            };
            progressXhr.onload = function() {
                if ((progressXhr.responseText || '').length > responseOffset) {
                    progressXhr.onprogress();
                }
                if (pendingStreamLine.trim()) {
                    consumeGenerateEvent(pendingStreamLine);
                    pendingStreamLine = '';
                }
                if (!resultReceived) {
                    var responseUrl = progressXhr.responseURL || '';
                    var redirectedToLogin = /\/Anekadharmamasuk(?:\/|[?#]|$)/i.test(responseUrl);
                    var message = redirectedToLogin
                        ? 'Sesi login Anda sudah berakhir. Silakan login kembali, lalu ulangi Generate Persediaan.'
                        : (progressXhr.status >= 200 && progressXhr.status < 300
                            ? 'Server menutup koneksi tanpa mengirim hasil generate.'
                            : 'Tidak dapat menghubungi server untuk generate persediaan (HTTP ' + progressXhr.status + ').');
                    handleGenerateFailure(message);
                }
            };
            progressXhr.onerror = function() {
                if (!resultReceived) {
                    handleGenerateFailure('Koneksi terputus saat menerima progres generate persediaan.');
                }
            };
            progressXhr.send('bulan=' + encodeURIComponent(bulanKey));
        };

        var isLiveJanuary = bulanKey === '2026-01';
        var confirmMessage = isLiveJanuary
            ? 'Data persediaan bertanggal tahun 2026 akan dibangun ulang dari saldo <strong>Desember 2025</strong>. Seluruh pembelian, bahan produksi, hasil produksi, dan penjualan sejak <strong>1 Januari 2026 sampai tanggal server</strong> akan dihitung pada stock live Januari. Snapshot Februari dan bulan berikutnya tidak dibuat.'
            : 'Data bulan <strong>' + escapeHtmlGen(bulanKey) + '</strong> pada <code>persediaan_stock_bulanan</code> akan dihapus dan dibuat ulang dari stock bulan sebelumnya (<code>total_10 &gt; 0</code>), lalu seluruh pembelian <code>tbl_pembelian</code> bulan tersebut akan diproses.';
        if (typeof Swal === 'undefined') {
            if (confirm('Lanjutkan? Data persediaan_stock_bulanan bulan ' + bulanKey + ' akan diganti; hanya stock copy dan tbl_pembelian diproses.')) {
                runGenerateStockBulanan();
            }
            return false;
        }
        Swal.fire({
            icon: 'warning',
            title: 'Konfirmasi Generate Persediaan',
            html: confirmMessage,
            showCancelButton: true,
            confirmButtonText: 'Ya, Generate Persediaan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#28a745',
            allowOutsideClick: false
        }).then(function(result) {
            if (result && result.isConfirmed) {
                runGenerateStockBulanan();
            }
        });

        return false;
    });

    function clearGenerateRekapTables() {
        [
            '#tbl-gen-rekap-saldo',
            '#tbl-gen-rekap-pembelian',
            '#tbl-gen-rekap-pembelian-updated',
            '#tbl-gen-rekap-penjualan',
            '#tbl-gen-rekap-penjualan-updated',
            '#tbl-gen-rekap-penjualan-unmatched'
        ].forEach(function(selector) {
            if ($.fn.DataTable && $.fn.DataTable.isDataTable(selector)) {
                $(selector).DataTable().destroy();
            }
            $(selector + ' tbody').empty();
            $(selector + ' tfoot th').not(':first').text('');
        });
        $('#gen-rekap-penjualan-unmatched-count').text('');
        $('#gen-rekap-penjualan-unmatched-wrap').addClass('d-none');
        genJanuaryManualState.salesById = {};
        $('#tbl-gen-rekap-penjualan-updated thead, #tbl-gen-rekap-penjualan-updated tfoot').empty();
    }

    function formatGenerateRekapNumber(value) {
        var number = Number(value);
        return isFinite(number) ? number.toLocaleString('id-ID', { maximumFractionDigits: 2 }) : '0';
    }

    function generateRekapTextColumn(index) {
        return {
            data: index,
            render: function(value, type) {
                if (type !== 'display') {
                    return value == null ? '' : value;
                }
                return escapeHtmlGen(value == null ? '' : String(value));
            }
        };
    }

    function generateRekapNumberColumn(index) {
        return {
            data: index,
            className: 'text-right',
            render: function(value, type) {
                var number = Number(value) || 0;
                return type === 'display' ? formatGenerateRekapNumber(number) : number;
            }
        };
    }

    function initializeGenerateRekapTable(selector, rows, columnDefs, sumColumns, order) {
        var $table = $(selector);
        $table.DataTable({
            data: rows,
            columns: columnDefs,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
            order: [order],
            ordering: true,
            searching: true,
            paging: true,
            scrollX: true,
            autoWidth: false,
            language: {
                emptyTable: 'Tidak ada data untuk periode ini',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                search: 'Cari:',
                lengthMenu: 'Tampil _MENU_',
                zeroRecords: 'Tidak ada data yang cocok',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
            },
            footerCallback: function() {
                var api = this.api();
                sumColumns.forEach(function(index) {
                    var total = api.column(index, { search: 'applied' }).data().reduce(function(sum, value) {
                        return sum + (Number(value) || 0);
                    }, 0);
                    $(api.column(index).footer()).text(formatGenerateRekapNumber(total));
                });
            }
        });
    }

    function renderGenerateRekapTables(result) {
        clearGenerateRekapTables();
        var saldoRows = (result.saldo_rows || []).map(function(row) {
            return [
                row.id, row.tanggal_beli, row.namabarang, row.satuan,
                Number(row.hpp) || 0, Number(row.sa) || 0, Number(row.beli) || 0,
                Number(row.tuj) || 0, Number(row.total_10) || 0, Number(row.nilai_persediaan) || 0
            ];
        });
        var pembelianRows = (result.pembelian_rows || []).map(function(row) {
            return [
                row.id, row.tgl_po, row.spop, row.supplier_nama, row.uraian,
                Number(row.jumlah) || 0, row.satuan, Number(row.harga_satuan) || 0,
                Number(row.harga_total) || 0, row.uuid_persediaan, row.status || ''
            ];
        });
        var purchasedInventoryRows = (result.pembelian_updated_rows || []).map(function(row) {
            return [
                row.id, row.tanggal_beli, row.namabarang, row.satuan, Number(row.hpp) || 0,
                Number(row.sa) || 0, Number(row.beli) || 0, Number(row.total_10) || 0,
                Number(row.nilai_persediaan) || 0
            ];
        });
        var penjualanRows = (result.penjualan_rows || []).map(function(row) {
            return [
                row.id, row.tgl_jual, row.nmrkirim, row.konsumen_nama, row.nama_barang,
                Number(row.jumlah) || 0, row.satuan, Number(row.harga_satuan) || 0,
                Number(row.total_nominal) || 0, row.unit, row.uuid_persediaan,
                Number(row.hpp_persediaan) || 0, row.status || ''
            ];
        });
        var unitColumns = result.unit_columns || [];
        genJanuaryManualState.unitColumns = unitColumns.slice();
        genJanuaryManualState.salesById = {};
        var unmatchedSourceRows = (result.penjualan_rows || []).filter(function(row) {
            return row.status !== 'COCOK' && String(row.status || '').indexOf('JASA - ') !== 0;
        });
        var unmatchedSalesRows = unmatchedSourceRows.map(function(row) {
            var id = Number(row.id) || 0;
            if (id > 0) {
                genJanuaryManualState.salesById[id] = row;
            }
            return [
                id, id, row.tgl_jual || '', row.nmrkirim || '', row.nama_barang || '',
                Number(row.jumlah) || 0, row.satuan || '', Number(row.hpp_persediaan) || 0,
                row.unit || '', row.uuid_persediaan || '', row.status || '', row.detail || ''
            ];
        });
        var salesInventoryRows = (result.penjualan_updated_rows || []).map(function(row) {
            var data = [
                row.id, row.tanggal_beli, row.namabarang, row.satuan, Number(row.hpp) || 0,
                Number(row.sa) || 0, Number(row.beli) || 0
            ];
            unitColumns.forEach(function(field) {
                data.push(Number(row[field]) || 0);
            });
            data.push(Number(row.total_10) || 0, Number(row.nilai_persediaan) || 0);
            return data;
        });

        initializeGenerateRekapTable('#tbl-gen-rekap-saldo', saldoRows, [
            generateRekapNumberColumn(0), generateRekapTextColumn(1), generateRekapTextColumn(2),
            generateRekapTextColumn(3), generateRekapNumberColumn(4), generateRekapNumberColumn(5),
            generateRekapNumberColumn(6), generateRekapNumberColumn(7), generateRekapNumberColumn(8),
            generateRekapNumberColumn(9)
        ], [5, 6, 7, 8, 9], [2, 'asc']);
        initializeGenerateRekapTable('#tbl-gen-rekap-pembelian', pembelianRows, [
            generateRekapNumberColumn(0), generateRekapTextColumn(1), generateRekapTextColumn(2),
            generateRekapTextColumn(3), generateRekapTextColumn(4), generateRekapNumberColumn(5),
            generateRekapTextColumn(6), generateRekapNumberColumn(7), generateRekapNumberColumn(8),
            generateRekapTextColumn(9), generateRekapTextColumn(10)
        ], [5, 8], [1, 'asc']);
        initializeGenerateRekapTable('#tbl-gen-rekap-pembelian-updated', purchasedInventoryRows, [
            generateRekapNumberColumn(0), generateRekapTextColumn(1), generateRekapTextColumn(2),
            generateRekapTextColumn(3), generateRekapNumberColumn(4), generateRekapNumberColumn(5),
            generateRekapNumberColumn(6), generateRekapNumberColumn(7), generateRekapNumberColumn(8)
        ], [5, 6, 7, 8], [2, 'asc']);
        initializeGenerateRekapTable('#tbl-gen-rekap-penjualan', penjualanRows, [
            generateRekapNumberColumn(0), generateRekapTextColumn(1), generateRekapTextColumn(2),
            generateRekapTextColumn(3), generateRekapTextColumn(4), generateRekapNumberColumn(5),
            generateRekapTextColumn(6), generateRekapNumberColumn(7), generateRekapNumberColumn(8),
            generateRekapTextColumn(9), generateRekapTextColumn(10), generateRekapNumberColumn(11),
            generateRekapTextColumn(12)
        ], [5, 8], [1, 'asc']);

        var salesInventoryHeaders = ['ID', 'Tanggal Beli', 'Nama Barang', 'Satuan', 'HPP', 'SA', 'Beli'];
        unitColumns.forEach(function(field) {
            salesInventoryHeaders.push(field);
        });
        salesInventoryHeaders.push('Total 10', 'Nilai Persediaan');
        var $salesInventoryTable = $('#tbl-gen-rekap-penjualan-updated');
        var $salesHeadRow = $('<tr>');
        var $salesFootRow = $('<tr>');
        salesInventoryHeaders.forEach(function(label, index) {
            $('<th>').text(index === 0 ? 'TOTAL' : label).appendTo($salesFootRow);
            $('<th>').text(label).appendTo($salesHeadRow);
        });
        $salesInventoryTable.find('thead').append($salesHeadRow);
        $salesInventoryTable.find('tfoot').append($salesFootRow);
        var salesSums = [5, 6];
        for (var unitIndex = 0; unitIndex < unitColumns.length; unitIndex++) {
            salesSums.push(7 + unitIndex);
        }
        salesSums.push(salesInventoryHeaders.length - 2, salesInventoryHeaders.length - 1);
        var salesColumns = [];
        for (var colIndex = 0; colIndex < salesInventoryHeaders.length; colIndex++) {
            salesColumns.push(colIndex < 4
                ? (colIndex === 0 ? generateRekapNumberColumn(colIndex) : generateRekapTextColumn(colIndex))
                : generateRekapNumberColumn(colIndex));
        }
        initializeGenerateRekapTable('#tbl-gen-rekap-penjualan-updated', salesInventoryRows, salesColumns, salesSums, [2, 'asc']);
        initializeGenerateRekapTable('#tbl-gen-rekap-penjualan-unmatched', unmatchedSalesRows, [
            generateRekapNumberColumn(0), {
                data: 1,
                orderable: false,
                searchable: false,
                render: function(id, type) {
                    if (type !== 'display') {
                        return '';
                    }
                    var row = genJanuaryManualState.salesById[Number(id) || 0];
                    var canProcess = row && (Number(row.jumlah) || 0) > 0 && row.unit_column;
                    return canProcess
                        ? '<button type="button" class="btn btn-primary btn-xs btn-gen-jan-penjualan-manual" data-id-penjualan="' + (Number(id) || 0) + '"><i class="fas fa-hand-pointer mr-1"></i>Proses ke Persediaan</button>'
                        : '<span class="text-muted small">' + (row && (Number(row.jumlah) || 0) <= 0 ? 'Jumlah tidak valid' : 'Unit belum terpetakan') + '</span>';
                }
            }, generateRekapTextColumn(2), generateRekapTextColumn(3),
            generateRekapTextColumn(4), generateRekapNumberColumn(5), generateRekapTextColumn(6),
            generateRekapNumberColumn(7), generateRekapTextColumn(8), generateRekapTextColumn(9),
            generateRekapTextColumn(10), generateRekapTextColumn(11)
        ], [5], [2, 'asc']);

        $('#gen-rekap-bulanan-label').text('— ' + result.bulan_target_label);
        $('#gen-rekap-saldo-label').text(result.bulan_sumber_label);
        $('#gen-rekap-pembelian-label, #gen-rekap-penjualan-label').text(result.bulan_target_label);
        $('.gen-rekap-target-label').text(result.bulan_target_label);
        $('#gen-rekap-bulanan-baru').removeClass('d-none');
        $('#gen-rekap-penjualan-unmatched-count').text(unmatchedSalesRows.length + ' record');
        $('#gen-rekap-penjualan-unmatched-wrap').toggleClass('d-none', unmatchedSalesRows.length === 0);
        setTimeout(function() {
            $('#gen-rekap-bulanan-baru table').each(function() {
                if ($.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable().columns.adjust();
                }
            });
        }, 50);
    }

    function runGenerateRekapPersediaan() {
        if (genRecalcBatchRunning) {
            Swal.fire({ icon: 'info', title: 'Proses masih berjalan', text: 'Mohon tunggu hingga selesai.' });
            return;
        }
        if (!userCanGeneratePersediaan) {
            Swal.fire({ icon: 'warning', title: 'Akses ditolak', text: 'Generate Persediaan hanya untuk user yang berwenang.' });
            return;
        }
        var bulanKey = getBulanTargetGenerate();
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Periode belum valid', text: 'Pilih bulan dan tahun terlebih dahulu.' });
            return;
        }

        var isJanuaryMaster = bulanKey === '2026-01';
        var startGenerateRequest = function() {
            genRecalcBatchRunning = true;
            setGenRecalcButtonBusy(true);
            $('#gen-rekap-bulanan-baru').addClass('d-none');
            clearGenerateRekapTables();
            Swal.fire({
                title: isJanuaryMaster ? 'Generate Persediaan Januari 2026' : 'Memproses rekap persediaan',
                html: '<div class="text-left">'
                    + '<div class="d-flex justify-content-between mb-2"><strong id="gen-stock-progress-phase">Tahap 1 dari ' + (isJanuaryMaster ? '5' : '3') + '</strong>'
                    + '<strong id="gen-stock-progress-percent">0%</strong></div>'
                    + '<div class="progress mb-2" style="height:18px;"><div id="gen-stock-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width:0%;" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div></div>'
                    + '<div id="gen-stock-progress-stage" class="small mb-1">Menyiapkan data...</div>'
                    + '<div id="gen-stock-progress-count" class="small text-muted">Menunggu...</div></div>',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false
            });

            var xhr = new XMLHttpRequest();
            var responseOffset = 0;
            var pendingLine = '';
            var resultReceived = false;

            function finishRunning() {
                if (genRecalcBatchRunning) {
                    stopGenRecalcBatchRunning();
                }
            }
            function handleResult(result) {
                resultReceived = true;
                if (!result || !result.ok) {
                    finishRunning();
                    Swal.fire({ icon: 'error', title: 'Proses gagal', text: result && result.message ? result.message : 'Server tidak mengembalikan hasil.' });
                    return;
                }
                try {
                    renderGenerateRekapTables(result);
                } catch (error) {
                    finishRunning();
                    console.error('Generate tersimpan, tetapi tabel hasil gagal ditampilkan.', error);
                    setStatusGeneratePersediaan('warning', 'Generate berhasil disimpan, tetapi tabel hasil gagal ditampilkan. Muat ulang halaman untuk mencoba kembali.');
                    Swal.fire({
                        icon: 'error',
                        title: 'Data tersimpan, hasil belum tampil',
                        text: 'Generate berhasil disimpan, tetapi DataTable hasil gagal dimuat. Muat ulang halaman untuk menampilkan data.'
                    });
                    return;
                }
                finishRunning();
                var resultText = isJanuaryMaster
                    ? 'Saldo disalin: ' + (Number(result.count_copied) || 0)
                        + ', pembelian diproses: ' + (Number(result.count_purchases) || 0)
                        + ', record persediaan baru: ' + (Number(result.count_purchase_inserted) || 0)
                        + ', penjualan diproses: ' + (Number(result.count_sales) || 0)
                        + '. Lima DataTable Januari 2026 berhasil dimuat.'
                    : 'Tiga tabel rekap ' + result.bulan_target_label + ' berhasil dimuat.';
                setStatusGeneratePersediaan(
                    isJanuaryMaster && ((Number(result.count_purchase_unmatched) || 0) > 0
                        || (Number(result.count_sales_unmatched) || 0) > 0) ? 'warning' : 'success',
                    escapeHtmlGen(resultText)
                );
                Swal.fire({
                    icon: 'success',
                    title: 'Selesai',
                    text: resultText,
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            }
            function consumeLine(line) {
                var event;
                try {
                    event = JSON.parse(line);
                } catch (error) {
                    return;
                }
                if (event.type === 'progress') {
                    var percent = Math.max(0, Math.min(100, parseInt(event.percent, 10) || 0));
                    $('#gen-stock-progress-phase').text(event.phase_label || 'Memproses data');
                    $('#gen-stock-progress-percent').text(percent + '%');
                    $('#gen-stock-progress-bar').css('width', percent + '%').attr('aria-valuenow', percent);
                    $('#gen-stock-progress-stage').text(event.message || 'Memproses data...');
                    var processed = Number(event.processed) || 0;
                    var total = Number(event.total) || 0;
                    $('#gen-stock-progress-count').text(total ? processed.toLocaleString('id-ID') + ' dari ' + total.toLocaleString('id-ID') + ' record' : 'Memuat data...');
                } else if (event.type === 'result') {
                    handleResult(event);
                }
            }
            function handleFailure(message) {
                finishRunning();
                Swal.fire({ icon: 'error', title: 'Proses gagal', text: message });
            }

            xhr.open('POST', isJanuaryMaster ? urlGenerateJanuary2026Master : urlGeneratePersediaanRekap, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.onprogress = function() {
                var response = xhr.responseText || '';
                pendingLine += response.substring(responseOffset);
                responseOffset = response.length;
                var lines = pendingLine.split('\n');
                pendingLine = lines.pop() || '';
                lines.forEach(function(line) {
                    if (line.trim()) {
                        consumeLine(line);
                    }
                });
            };
            xhr.onload = function() {
                if ((xhr.responseText || '').length > responseOffset) {
                    xhr.onprogress();
                }
                if (pendingLine.trim()) {
                    consumeLine(pendingLine);
                }
                if (!resultReceived) {
                    handleFailure('Server menutup koneksi tanpa mengirim hasil rekap (HTTP ' + xhr.status + ').');
                }
            };
            xhr.onerror = function() {
                if (!resultReceived) {
                    handleFailure('Koneksi terputus saat memuat rekap persediaan.');
                }
            };
            xhr.send('bulan=' + encodeURIComponent(bulanKey));
        };
        if (isJanuaryMaster) {
            Swal.fire({
                icon: 'warning',
                title: 'Konfirmasi Generate Januari 2026',
                html: 'Data persediaan dengan <code>tanggal_beli</code> Januari 2026 akan dihapus dan dibuat ulang dari '
                    + '<code>persediaan_12_2025_master</code>. Hanya tabel <code>persediaan</code> yang diubah; '
                    + '<code>tbl_pembelian</code> dan <code>tbl_penjualan</code> hanya dibaca.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Generate',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#28a745',
                allowOutsideClick: false
            }).then(function(answer) {
                if (answer && answer.isConfirmed) {
                    startGenerateRequest();
                }
            });
        } else {
            startGenerateRequest();
        }
    }

    $('#btn-generate-persediaan-bulan').off('click').on('click', function(e) {
        e.preventDefault();
        runGenerateRekapPersediaan();
    });

    function parseJsonFetchResponse(r) {
        return r.text().then(function(text) {
            var trimmed = (text || '').trim();
            if (!r.ok) {
                throw new Error('HTTP ' + r.status + (trimmed ? ': ' + trimmed.substring(0, 240) : ''));
            }
            if (trimmed.charAt(0) === '<') {
                throw new Error('Respon server bukan JSON (sesi habis atau error PHP). Refresh halaman lalu coba lagi.');
            }
            try {
                return JSON.parse(trimmed);
            } catch (e) {
                throw new Error('JSON tidak valid: ' + trimmed.substring(0, 200));
            }
        });
    }

    var compareDtStore = {};
    var compareTablesLoaded = false;
    var compareLastResult = null;
    var compareUnitSalesConsumersByProduct = {};
    var cekDataUnitSalesConsumersByProduct = {};
    var cekDataUnitSalesItems = [];
    var compareCsvLastUpload = null;
    var compareCsvPreviewDt = null;
    var compareDtLang = {
        emptyTable: 'Belum ada data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
        search: 'Cari:',
        zeroRecords: 'Tidak ada data yang cocok',
        paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
    };

    var compareDtFooterSumCols = {
        '#table-compare-total10': [5, 6, 7],
        '#table-compare-tidak': [5, 6, 7, 12, 13, 14],
        '#table-compare-hanya': [6, 7, 8, 13, 14, 15],
        '#table-compare-cocok': [5, 6, 7, 12, 13, 14],
        '#table-compare-detail': [8, 9, 10, 28, 29, 35, 36, 37, 55, 56],
        '#table-cekdata-compare-detail': [8, 9, 10, 11, 12, 18, 19, 20, 21, 22],
        '#table-compare-detail-unit-sales': [],
        '#table-cekdata-detail-unit-sales': [],
        '#table-cekdata-sales-detail': [18, 20, 21, 22, 23],
        '#table-compare-sales-detail': [18, 20, 21, 22, 23],
        '#table-compare-sales-unit-summary': [6, 7, 8, 9, 10],
        '#table-compare-pembelian-tidak': [6],
        '#table-compare-penjualan-tidak': [6],
        '#table-compare-produksi-tidak': [5],
        '#table-compare-pecah-tidak': [5]
    };
    var compareUnitSalesFields = [
        { key: 'sekret', label: 'Sekret' },
        { key: 'cetak', label: 'Cetak' },
        { key: 'grafikita', label: 'Grafikita' },
        { key: 'dinas_umum', label: 'Dinas Umum' },
        { key: 'atk_rsud', label: 'ATK RSUD' },
        { key: 'ppbmp_kbs', label: 'PPBMP KBS' },
        { key: 'kbs', label: 'KBS' },
        { key: 'ppbmp', label: 'PPBMP' },
        { key: 'medis', label: 'Medis' },
        { key: 'siiplah_bosda', label: 'Siiplah BOSDA' },
        { key: 'sembako', label: 'Sembako' },
        { key: 'fc_gose', label: 'FC Gose' },
        { key: 'fc_manding', label: 'FC Manding' },
        { key: 'fc_psamya', label: 'FC Psamya' },
        { key: 'kop_mp', label: 'Kop MP' },
        { key: 'pu_outsor', label: 'PU Outsor' },
        { key: 'pu_buku', label: 'PU Buku' }
    ];
    compareDtFooterSumCols['#table-compare-detail-unit-sales'] = [];
    for (var compareUnitSumCol = 4; compareUnitSumCol < 72; compareUnitSumCol++) {
        compareDtFooterSumCols['#table-compare-detail-unit-sales'].push(compareUnitSumCol);
    }
    compareDtFooterSumCols['#table-cekdata-detail-unit-sales'] = compareDtFooterSumCols['#table-compare-detail-unit-sales'].slice();
    for (var compareDetailUnitSumCol = 11; compareDetailUnitSumCol <= 27; compareDetailUnitSumCol++) {
        compareDtFooterSumCols['#table-compare-detail'].push(compareDetailUnitSumCol);
        compareDtFooterSumCols['#table-compare-detail'].push(compareDetailUnitSumCol + 27);
    }
    var compareCsvPreviewFooterSumCols = [];

    function parseCompareFooterNum(value) {
        if (value == null || value === '') {
            return 0;
        }
        var s = String(value).trim();
        if (s === '' || s === '-') {
            return 0;
        }
        s = s.replace(/\s/g, '');
        if (s.indexOf(',') >= 0 && s.indexOf('.') >= 0) {
            s = s.replace(/\./g, '').replace(',', '.');
        } else if (s.indexOf(',') >= 0) {
            s = s.replace(',', '.');
        } else if (/^-?\d{1,3}(?:\.\d{3})+$/.test(s)) {
            s = s.replace(/\./g, '');
        }
        var n = parseFloat(s);
        return isNaN(n) ? 0 : n;
    }

    function formatCompareFooterNum(value) {
        var n = parseCompareFooterNum(value);
        if (Math.floor(n) === n) {
            return n.toLocaleString('id-ID');
        }
        return n.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function detectCompareCsvSumColumnIndexes(headers) {
        var sumCols = [];
        (headers || []).forEach(function(header, idx) {
            var key = String(header || '').toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '');
            if (key === '') {
                return;
            }
            if (/^(no|nama|namabarang|uraian|satuan|spop|tanggal|tgl|keterangan|uuid)/.test(key)) {
                return;
            }
            if (/(^|_)(sa|beli|tuj|total_10|total10|col_10|jumlah|nilai|nominal|penjualan|pecah|produksi|medis|kbs|ppbmp|sembako|grafikita|dinas|atk|cetak|fc_|kop_|pu_)/.test(key) || key === '10') {
                sumCols.push(idx);
            }
        });
        return sumCols;
    }

    function ensureCompareTableTfoot($table) {
        var colCount = $table.find('thead tr:first th').length;
        if (colCount < 1) {
            return;
        }
        var $tfoot = $table.find('tfoot');
        if (!$tfoot.length) {
            $tfoot = $('<tfoot><tr></tr></tfoot>');
            $table.append($tfoot);
        }
        var $row = $tfoot.find('tr').first();
        if ($row.find('th').length !== colCount) {
            var html = '';
            for (var i = 0; i < colCount; i++) {
                html += '<th></th>';
            }
            $row.html(html);
        }
    }

    function buildCompareFooterCallback(selector, sumColsOverride) {
        return function() {
            var api = this.api();
            var sumCols = sumColsOverride || compareDtFooterSumCols[selector] || [];
            if (!sumCols.length) {
                return;
            }
            var totals = {};
            sumCols.forEach(function(colIdx) {
                totals[colIdx] = 0;
            });
            api.rows({ search: 'applied' }).data().each(function(row) {
                sumCols.forEach(function(colIdx) {
                    totals[colIdx] += parseCompareFooterNum(row[colIdx]);
                });
            });
            api.columns().every(function() {
                var idx = this.index();
                var $foot = $(this.footer());
                if (!$foot.length) {
                    return;
                }
                if (idx === 0) {
                    $foot.html('Total').addClass('compare-foot-total-label').removeClass('compare-foot-num text-right');
                } else if (sumCols.indexOf(idx) >= 0) {
                    $foot.html(formatCompareFooterNum(totals[idx])).addClass('compare-foot-num text-right').removeClass('compare-foot-total-label');
                } else {
                    $foot.html('').removeClass('compare-foot-num compare-foot-total-label text-right');
                }
            });
        };
    }

    /** Tinggi scroll body DataTables — sisakan ruang filter, info, paging, footer. */
    function getDataTableScrollY($table, reserveBottom) {
        var $wrap = ($table && $table.length)
            ? $table.closest('.persediaan-tab-dt-wrap, .compare-dt-wrap, .compare-csv-preview-dt-wrap')
            : $();
        var isCompare = $wrap.hasClass('compare-dt-wrap') || $wrap.hasClass('compare-csv-preview-dt-wrap');
        if (reserveBottom == null || reserveBottom === undefined) {
            reserveBottom = isCompare ? 130 : 190;
        }
        if (!$table || !$table.length) {
            return Math.max(isCompare ? 280 : 420, Math.floor((window.innerHeight || 800) - reserveBottom));
        }
        var $anchor = $wrap.length ? $wrap : $table;
        var top = $anchor.offset() ? $anchor.offset().top : 0;
        var vh = window.innerHeight || document.documentElement.clientHeight || 800;
        var h = Math.max(isCompare ? 280 : 420, Math.floor(vh - top - reserveBottom));
        if (isCompare) {
            h = Math.min(h, Math.max(280, Math.floor(vh * 0.55)));
        }
        return h;
    }

    function layoutCompareDataTableBox($table) {
        if (!$table || !$table.length) {
            return;
        }
        var $wrap = $table.closest('.compare-dt-wrap, .compare-csv-preview-dt-wrap');
        if (!$wrap.length) {
            return;
        }
        var $wrapper = $table.closest('.dataTables_wrapper');
        $wrap.css({ overflowX: 'hidden', overflowY: 'visible', width: '100%' });
        if ($wrapper.length) {
            $wrapper.css({ overflow: 'hidden', width: '100%', maxWidth: '100%' });
            $wrapper.find('.dataTables_scroll').css({ overflow: 'hidden', width: '100%' });
            $wrapper.find('.dataTables_scrollHead').css('overflow', 'hidden');
            $wrapper.find('.dataTables_scrollBody').css({ overflowX: 'auto', overflowY: 'auto' });
        }
    }

    function applyScrollYToDataTable(dt, $table, reserveBottom) {
        if (!dt || !$table || !$table.length) {
            return;
        }
        var h = getDataTableScrollY($table, reserveBottom);
        try {
            var settings = dt.settings && dt.settings()[0];
            if (settings && settings.oScroll) {
                settings.oScroll.sY = h + 'px';
            }
        } catch (eScroll) {}
        var $wrapper = $table.closest('.dataTables_wrapper');
        $wrapper.find('.dataTables_scrollBody').css({
            'max-height': h + 'px',
            'height': h + 'px'
        });
        layoutCompareDataTableBox($table);
        try {
            dt.columns.adjust().draw(false);
        } catch (eDraw) {}
    }

    function getGenRecalcDataTableScrollY($table, reserveBottom) {
        if (reserveBottom == null || reserveBottom === undefined) {
            reserveBottom = 200;
        }
        if (!$table || !$table.length) {
            return Math.max(360, Math.floor((window.innerHeight || 800) - reserveBottom));
        }
        var $wrap = $table.closest('.gen-recalc-table-scroll');
        var top = ($wrap.length && $wrap.offset()) ? $wrap.offset().top : ($table.offset() ? $table.offset().top : 0);
        var vh = window.innerHeight || document.documentElement.clientHeight || 800;
        return Math.max(320, Math.min(560, Math.floor(vh - top - reserveBottom)));
    }

    function layoutGenRecalcDataTableBox($table) {
        if (!$table || !$table.length) {
            return;
        }
        var $wrap = $table.closest('.gen-recalc-table-scroll');
        if (!$wrap.length) {
            return;
        }
        var $wrapper = $table.closest('.dataTables_wrapper');
        $wrap.css({ overflow: 'hidden', width: '100%', maxHeight: 'none' });
        if ($wrapper.length) {
            $wrapper.css({ overflow: 'hidden', width: '100%', maxWidth: '100%' });
            $wrapper.find('.dataTables_scroll').css({ overflow: 'hidden', width: '100%' });
            $wrapper.find('.dataTables_scrollHead').css('overflow', 'hidden');
            $wrapper.find('.dataTables_scrollBody').css({ overflowX: 'auto', overflowY: 'auto' });
        }
    }

    function applyScrollYToGenRecalcDataTable(dt, $table, reserveBottom) {
        if (!dt || !$table || !$table.length) {
            return;
        }
        var h = getGenRecalcDataTableScrollY($table, reserveBottom);
        try {
            var settings = dt.settings && dt.settings()[0];
            if (settings && settings.oScroll) {
                settings.oScroll.sY = h + 'px';
            }
        } catch (eScroll) {}
        var $wrapper = $table.closest('.dataTables_wrapper');
        $wrapper.find('.dataTables_scrollBody').css({
            'max-height': h + 'px',
            'height': h + 'px'
        });
        layoutGenRecalcDataTableBox($table);
        try {
            dt.columns.adjust().draw(false);
        } catch (eDraw) {}
    }

    function layoutAllGenRecalcDataTableBoxes() {
        GEN_RECALC_TABLE_SELECTORS.forEach(function(sel) {
            layoutGenRecalcDataTableBox($(sel));
        });
    }

    function adjustGenRecalcScrollAreas() {
        layoutAllGenRecalcDataTableBoxes();
        Object.keys(genRecalcDt).forEach(function(sel) {
            var dt = genRecalcDt[sel];
            if (dt) {
                applyScrollYToGenRecalcDataTable(dt, $(sel));
            }
        });
    }

    function adjustRekapScrollArea() {
        var vh = window.innerHeight || document.documentElement.clientHeight || 800;
        var $wrap = $('#rekap-table-wrap');
        if (!$wrap.length) {
            return;
        }
        var top = $wrap.offset() ? $wrap.offset().top : 0;
        var maxH = Math.max(420, Math.floor(vh - top - 80));
        $wrap.css('max-height', maxH + 'px');
    }

    function adjustAllPersediaanDataTableAreas() {
        adjustGenRecalcScrollAreas();
        adjustRekapScrollArea();
        if (typeof adjustPersediaanTabDataTables === 'function') {
            adjustPersediaanTabDataTables();
        } else if (typeof dtPersediaanStore !== 'undefined') {
            Object.keys(dtPersediaanStore).forEach(function(sel) {
                applyScrollYToDataTable(dtPersediaanStore[sel], $(sel));
            });
        }
        Object.keys(compareDtStore).forEach(function(sel) {
            applyScrollYToDataTable(compareDtStore[sel], $(sel));
        });
        if (compareCsvPreviewDt) {
            applyScrollYToDataTable(compareCsvPreviewDt, $('#table-compare-csv-preview'), 220);
        }
        if (typeof adjustGenRecalcDataTables === 'function') {
            adjustGenRecalcDataTables();
        }
    }

    var resizePersediaanDtTimer = null;
    $(window).on('resize', function() {
        clearTimeout(resizePersediaanDtTimer);
        resizePersediaanDtTimer = setTimeout(adjustAllPersediaanDataTableAreas, 150);
    });

    function getBulanKeyCompare() {
        var bulan = parseInt($('#compare_bulan_persediaan').val(), 10);
        var tahun = parseInt($('#compare_tahun_persediaan').val(), 10);
        if (!bulan || !tahun) return '';
        return tahun + '-' + String(bulan).padStart(2, '0');
    }

    function getBulanKeyCekData() {
        var bulan = parseInt($('#cekdata_bulan_persediaan').val(), 10);
        var tahun = parseInt($('#cekdata_tahun_persediaan').val(), 10);
        if (!bulan || !tahun) return '';
        return tahun + '-' + String(bulan).padStart(2, '0');
    }

    function setCompareStatus(type, html) {
        var $el = $('#compare-status');
        $el.removeClass('alert-info alert-success alert-danger alert-warning');
        $el.addClass(type === 'success' ? 'alert-success' : (type === 'danger' ? 'alert-danger' : (type === 'warning' ? 'alert-warning' : 'alert-info')));
        $el.html(html);
    }

    function escapeHtmlCompare(s) {
        if (s == null) return '';
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function updateCompareInfoRingkas(res) {
        res = res || compareLastResult || {};
        var stats = res.stats || {};
        var summary = res.total_summary || null;
        if (summary) {
            var labels = {
                beli: 'Beli',
                sa: 'SA',
                total_10: 'Total_10',
                nilai_persediaan: 'Nilai Persediaan'
            };
            var rows = [];
            Object.keys(labels).forEach(function(field) {
                var manual = summary.manual || {};
                var app = summary.app || {};
                var diff = summary.diff || {};
                var ok = summary.ok || {};
                var valid = ok[field] === true;
                rows.push(
                    '<tr>' +
                    '<td><strong>' + labels[field] + '</strong></td>' +
                    '<td class="text-right">' + escapeHtmlCompare(manual[field + '_fmt'] || '0') + '</td>' +
                    '<td class="text-right">' + escapeHtmlCompare(app[field + '_fmt'] || '0') + '</td>' +
                    '<td class="text-right ' + (valid ? 'text-success' : 'text-danger') + '">' +
                        escapeHtmlCompare(diff[field + '_fmt'] || '0') +
                    '</td>' +
                    '<td><span class="badge ' + (valid ? 'badge-success' : 'badge-danger') + '">' +
                        (valid ? 'SESUAI' : 'TIDAK SESUAI') +
                    '</span></td>' +
                    '</tr>'
                );
            });
            $('#compare-total-summary-body').html(rows.join(''));
            $('#compare-total-summary-card').removeClass('d-none');
        } else {
            $('#compare-total-summary-card').addClass('d-none');
        }
        $('#compare-label-bulan').text(res.bulan_label || getBulanKeyCompare() || '—');
        $('#compare-label-tabel').text(res.table || $('#compare_tabel_pilihan').val() || '—');
        $('#compare-count-total10').text(typeof stats.total10_kosong !== 'undefined' ? stats.total10_kosong : '—');
        $('#compare-count-tidak').text(typeof stats.tidak_di_tabel !== 'undefined' ? stats.tidak_di_tabel : '—');
        $('#compare-count-hanya').text(typeof stats.hanya_tabel !== 'undefined' ? stats.hanya_tabel : '—');
        $('#compare-count-cocok').text(typeof stats.cocok !== 'undefined' ? stats.cocok : '—');
        $('#compare-badge-total10').text(typeof stats.total10_kosong !== 'undefined' ? stats.total10_kosong : 0);
        $('#compare-badge-tidak').text(typeof stats.tidak_di_tabel !== 'undefined' ? stats.tidak_di_tabel : 0);
        $('#compare-badge-hanya').text(typeof stats.hanya_tabel !== 'undefined' ? stats.hanya_tabel : 0);
        $('#compare-badge-cocok').text(typeof stats.cocok !== 'undefined' ? stats.cocok : 0);
        $('#compare-badge-detail').text((res.items_detail || []).length);
        $('#compare-badge-detail-unit-sales').text((res.items_detail || []).length);
        $('#compare-badge-pembelian-tidak').text(typeof stats.pembelian_tidak_manual !== 'undefined' ? stats.pembelian_tidak_manual : 0);
        $('#compare-badge-pembelian-manual-tidak-persediaan').text(
            typeof stats.pembelian_manual_tidak_persediaan !== 'undefined'
                ? stats.pembelian_manual_tidak_persediaan
                : 0
        );
        $('#compare-badge-penjualan-manual-tidak-persediaan').text(
            typeof stats.penjualan_manual_tidak_persediaan !== 'undefined'
                ? stats.penjualan_manual_tidak_persediaan
                : 0
        );
        $('#compare-badge-produksi-manual-tidak-persediaan').text(
            typeof stats.produksi_manual_tidak_persediaan !== 'undefined'
                ? stats.produksi_manual_tidak_persediaan
                : 0
        );
        $('#compare-badge-pecah-satuan-manual-tidak-persediaan').text(
            typeof stats.pecah_satuan_manual_tidak_persediaan !== 'undefined'
                ? stats.pecah_satuan_manual_tidak_persediaan
                : 0
        );
        $('#compare-badge-penjualan-tidak').text(typeof stats.penjualan_tidak_manual !== 'undefined' ? stats.penjualan_tidak_manual : 0);
        $('#compare-badge-produksi-tidak').text(typeof stats.produksi_tidak_manual !== 'undefined' ? stats.produksi_tidak_manual : 0);
        $('#compare-badge-pecah-tidak').text(typeof stats.pecah_tidak_manual !== 'undefined' ? stats.pecah_tidak_manual : 0);
    }

    function fillCompareTableSelect($sel, tables, selectTable) {
        if (!$sel || !$sel.length) return;
        var cur = selectTable || $sel.val();
        $sel.find('option:not(:first)').remove();
        (tables || []).forEach(function(tbl) {
            $sel.append($('<option>', { value: tbl, text: tbl }));
        });
        if (cur) {
            $sel.val(cur);
        }
    }

    function updateCompareDbTabelInfoBox() {
        var tbl = ($('#compare_db_tabel_cek').val() || '').trim();
        var $box = $('#compare-db-tabel-info');
        if (!tbl) {
            $box.addClass('d-none');
            $('#compare-db-tabel-nama').text('—');
            toggleCompareDbInsertButton(false);
            return;
        }
        $('#compare-db-tabel-nama').text(tbl);
        $box.removeClass('d-none');
        toggleCompareDbInsertButton(false);
        checkCompareDbTableInsertEligible(tbl, function(res) {
            var cur = ($('#compare_db_tabel_cek').val() || '').trim();
            if (cur !== tbl) {
                return;
            }
            toggleCompareDbInsertButton(res && res.eligible);
        });
    }

    var compareDbInsertEligibleSeq = 0;

    function toggleCompareDbInsertButton(eligible) {
        var $btn = $('#btn-compare-db-insert-persediaan');
        if (eligible && userCanComparePersediaan) {
            $btn.removeClass('d-none');
        } else {
            $btn.addClass('d-none');
        }
    }

    function checkCompareDbTableInsertEligible(table, callback) {
        if (!table) {
            if (typeof callback === 'function') {
                callback({ eligible: false });
            }
            return;
        }
        var seq = ++compareDbInsertEligibleSeq;
        $.ajax({
            url: urlCompareCheckInsertEligible,
            type: 'POST',
            dataType: 'json',
            data: { tabel: table }
        }).done(function(res) {
            if (seq !== compareDbInsertEligibleSeq) {
                return;
            }
            if (typeof callback === 'function') {
                callback(res || {});
            }
        }).fail(function() {
            if (seq !== compareDbInsertEligibleSeq) {
                return;
            }
            if (typeof callback === 'function') {
                callback({ eligible: false });
            }
        });
    }

    function refreshPersediaanAfterCompareInsert(bulan) {
        if ($('#form-persediaan-bulan').length) {
            if (bulan && $('#bulan_persediaan').length) {
                $('#bulan_persediaan').val(bulan);
            }
            $('#form-persediaan-bulan').submit();
        }
    }

    function loadCompareTableList(force, selectTable, onReady) {
        if (compareTablesLoaded && !force) {
            if (selectTable) {
                $('#compare_tabel_pilihan').val(selectTable);
                $('#compare_db_tabel_cek').val(selectTable);
                updateCompareDbTabelInfoBox();
            }
            if (typeof onReady === 'function') {
                onReady();
            }
            return;
        }
        var $sel = $('#compare_tabel_pilihan');
        var $selDb = $('#compare_db_tabel_cek');
        $sel.prop('disabled', true);
        $selDb.prop('disabled', true);
        $.ajax({
            url: urlCompareTabelList,
            type: 'POST',
            dataType: 'json'
        }).done(function(res) {
            if (!res || !res.ok) {
                setCompareStatus('danger', (res && res.message) ? res.message : 'Gagal memuat daftar tabel.');
                return;
            }
            var tables = res.tables || [];
            fillCompareTableSelect($sel, tables, selectTable);
            fillCompareTableSelect($selDb, tables, selectTable);
            updateCompareDbTabelInfoBox();
            compareTablesLoaded = true;
            setCompareStatus('info', 'Pilih bulan, tahun, dan tabel — lalu klik <strong>Compare</strong>.');
        }).fail(function() {
            setCompareStatus('danger', 'Tidak dapat memuat daftar tabel dari server.');
        }).always(function() {
            $sel.prop('disabled', false);
            if (!userCanComparePersediaan) {
                $selDb.prop('disabled', true);
            } else {
                $selDb.prop('disabled', false);
            }
            if (typeof onReady === 'function') {
                onReady();
            }
        });
    }

    function refreshPersediaanTabDataAfterFilterRestore() {
        var mainKey = persediaanMainTabKeyFromHref($('#persediaan-tabs .nav-link.active').attr('href') || '');

        if (mainKey === 'rekap') {
            if (!rekapRecalcRunning && !rekapLoading && !rekapSkipNextPanelLoad) {
                loadRekapDataOnly();
            }
        } else if (mainKey === 'generate' && userCanGeneratePersediaan) {
            cekGeneratePersediaanBulan();
            loadHistoryGenerateList(getBulanTargetGenerate());
        } else if (mainKey === 'compare') {
            var savedTabel = getSavedPersediaanCompareTabel();
            loadCompareTableList(true, savedTabel || null, function() {
                updateCompareInfoRingkas({
                    bulan_label: getBulanKeyCompare(),
                    table: $('#compare_tabel_pilihan').val() || savedTabel || ''
                });
                if (savedTabel && getBulanKeyCompare()) {
                    runCompareTabel(true);
                }
            });
        } else if (mainKey === 'cekdata') {
            loadCekDataCompareTab();
        }

        adjustAllPersediaanDataTableAreas();
    }

    function showCompareCsvAlertMessage(res, icon, title) {
        var msg = (res && res.message) ? String(res.message) : '';
        var html = '<div style="text-align:left;font-size:14px;white-space:pre-wrap;">'
            + escapeHtmlCompare(msg) + '</div>';
        Swal.fire({
            icon: icon,
            title: title,
            html: html
        });
    }

    function updateCompareCsvUploadInfo(data) {
        data = data || null;
        var $box = $('#compare-csv-upload-info');
        if (!data || !data.table) {
            compareCsvLastUpload = null;
            $box.addClass('d-none');
            $('#compare-csv-filename').text('—');
            $('#compare-csv-tablename').text('—');
            $('#compare-csv-rowcount').text('');
            return;
        }
        compareCsvLastUpload = {
            file: data.file || '',
            table: data.table || '',
            rows: data.rows || 0
        };
        $('#compare-csv-filename').text(compareCsvLastUpload.file || '—');
        $('#compare-csv-tablename').text(compareCsvLastUpload.table || '—');
        $('#compare-csv-rowcount').text(
            compareCsvLastUpload.rows ? (' (' + compareCsvLastUpload.rows + ' baris)') : ''
        );
        $box.removeClass('d-none');
    }

    function renderCompareCsvPreviewTable(res) {
        res = res || {};
        var cols = res.columns || [];
        var rows = res.rows || [];
        var $table = $('#table-compare-csv-preview');

        if ($.fn.DataTable.isDataTable($table)) {
            $table.DataTable().destroy();
        }
        $table.find('thead tr').empty();
        $table.find('tbody').empty();
        $table.find('tfoot').remove();

        cols.forEach(function(col) {
            $table.find('thead tr').append($('<th>').text(col));
        });

        var dtRows = rows.map(function(row) {
            return cols.map(function(col) {
                return (row && row[col] != null) ? String(row[col]) : '';
            });
        });

        compareCsvPreviewFooterSumCols = detectCompareCsvSumColumnIndexes(cols);
        ensureCompareTableTfoot($table);

        compareCsvPreviewDt = $table.DataTable({
            data: dtRows,
            scrollX: true,
            scrollY: getDataTableScrollY($table, 220),
            scrollCollapse: true,
            paging: true,
            pageLength: 10,
            order: [],
            language: compareDtLang,
            autoWidth: false,
            deferRender: true,
            footerCallback: buildCompareFooterCallback('#table-compare-csv-preview', compareCsvPreviewFooterSumCols)
        });

        setTimeout(function() {
            layoutCompareDataTableBox($table);
            applyScrollYToDataTable(compareCsvPreviewDt, $table, 220);
        }, 200);
    }

    function openCompareCsvPreviewModal(table, fileLabel) {
        table = (table || '').trim();
        if (!table) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Belum ada tabel untuk ditampilkan.' });
            return;
        }

        $('#compare-csv-preview-meta').text('Memuat data tabel `' + table + '`...');
        $('#compare-csv-preview-loading').removeClass('d-none');
        $('.compare-csv-preview-dt-wrap').addClass('d-none');
        $('#modal-compare-csv-preview').modal('show');

        var formData = new FormData();
        formData.append('tabel', table);
        formData.append('limit', '1000');

        fetch(urlCompareTabelPreview, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(parseJsonFetchResponse)
        .then(function(res) {
            $('#compare-csv-preview-loading').addClass('d-none');
            $('.compare-csv-preview-dt-wrap').removeClass('d-none');
            if (!res || !res.ok) {
                $('#compare-csv-preview-meta').text((res && res.message) ? res.message : 'Gagal memuat data tabel.');
                renderCompareCsvPreviewTable({ columns: [], rows: [] });
                return;
            }
            var meta = 'File: ' + (fileLabel || '—')
                + ' | Tabel: `' + (res.table || table) + '`'
                + ' | Total: ' + (res.total || 0) + ' baris';
            if (res.truncated) {
                meta += ' (ditampilkan ' + (res.shown || 0) + ' baris pertama)';
            }
            $('#compare-csv-preview-meta').text(meta);
            $('#modalCompareCsvPreviewLabel').text('Data Tabel — ' + (res.table || table));
            renderCompareCsvPreviewTable(res);
        })
        .catch(function(err) {
            $('#compare-csv-preview-loading').addClass('d-none');
            $('.compare-csv-preview-dt-wrap').removeClass('d-none');
            $('#compare-csv-preview-meta').text(err && err.message ? err.message : 'Gagal memuat preview tabel.');
            renderCompareCsvPreviewTable({ columns: [], rows: [] });
        });
    }

    function importCompareCsvFile(file) {
        if (!file) return;
        if (!userCanComparePersediaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                text: 'Import CSV/XLSX hanya untuk iwanesia.id@gmail.com.'
            });
            return;
        }

        var ext = (file.name || '').split('.').pop().toLowerCase();
        if (ext !== 'csv' && ext !== 'xlsx') {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'File harus berformat .csv atau .xlsx' });
            return;
        }

        var formData = new FormData();
        formData.append('csv_file', file);
        formData.append('bulan_num', $('#compare_bulan_persediaan').val() || '');
        formData.append('tahun', $('#compare_tahun_persediaan').val() || '');

        Swal.fire({
            title: 'Memproses CSV/XLSX...',
            html: 'Membaca file, membuat tabel baru, menyesuaikan kolom, dan meng-upload data.',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: function() { Swal.showLoading(); }
        });

        fetch(urlCompareImportCsv, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(parseJsonFetchResponse)
        .then(function(res) {
            Swal.close();
            if (!res || !res.ok) {
                showCompareCsvAlertMessage(res, 'error', 'Import CSV/XLSX gagal');
                return;
            }

            compareTablesLoaded = false;
            loadCompareTableList(true, res.table || '');
            updateCompareInfoRingkas({ table: res.table || '' });
            updateCompareCsvUploadInfo({
                file: res.file || (file && file.name ? file.name : ''),
                table: res.table || '',
                rows: res.rows || 0
            });
            setCompareStatus('success', escapeHtmlCompare(res.message || 'CSV berhasil disimpan.'));

            showCompareCsvAlertMessage(res, 'success', 'Import CSV/XLSX berhasil');

            $('#compare_csv_file').val('').next('.custom-file-label').text('Cari / pilih file CSV atau XLSX...');
        })
        .catch(function(err) {
            Swal.close();
            showCompareCsvAlertMessage({
                message: err && err.message ? err.message : 'Import CSV/XLSX gagal. Periksa koneksi atau refresh halaman.'
            }, 'error', 'Import CSV/XLSX gagal');
        });
    }

    function insertCompareTableToPersediaan(tableOrOpts, maybeOpts) {
        if (!userCanComparePersediaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                text: 'Insert ke persediaan hanya untuk iwanesia.id@gmail.com.'
            });
            return;
        }

        var table = '';
        var opts = {};
        if (typeof tableOrOpts === 'string') {
            table = tableOrOpts;
            opts = maybeOpts || {};
        } else {
            opts = tableOrOpts || {};
            if (compareCsvLastUpload && compareCsvLastUpload.table) {
                table = compareCsvLastUpload.table;
            }
        }
        table = (table || '').trim();

        if (!table) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih atau upload tabel terlebih dahulu.' });
            return;
        }

        var bulanKey = getBulanKeyCompare();
        Swal.fire({
            icon: 'warning',
            title: 'Konfirmasi Insert',
            html: 'Data akan di insert dan akan ada pengaruh jumlah stock akan berubah,<br/>'
                + 'pastikan bahwa data ini benar-benar akan di insert ke tabel persediaan?<br/><br/>'
                + 'Tabel sumber: <strong>' + escapeHtmlCompare(table) + '</strong>',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ff5252'
        }).then(function(cf) {
            if (!cf.isConfirmed) return;

            var formData = new FormData();
            formData.append('tabel', table);
            if (bulanKey) {
                formData.append('bulan', bulanKey);
            }
            formData.append('bulan_num', $('#compare_bulan_persediaan').val() || '');
            formData.append('tahun', $('#compare_tahun_persediaan').val() || '');

            Swal.fire({
                title: 'Insert ke persediaan...',
                html: 'Memproses data dari tabel `' + escapeHtmlCompare(table) + '`.',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: function() { Swal.showLoading(); }
            });

            fetch(urlCompareInsertToPersediaan, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(parseJsonFetchResponse)
            .then(function(res) {
                Swal.close();
                if (!res || !res.ok) {
                    showCompareCsvAlertMessage(res, 'error', 'Insert ke persediaan gagal');
                    return;
                }
                Swal.fire({
                    icon: 'success',
                    title: 'Insert ke persediaan berhasil',
                    html: (res && res.message) ? escapeHtmlCompare(res.message) : 'Data berhasil diinsert ke tabel persediaan.',
                    confirmButtonText: 'OK'
                });
                refreshPersediaanAfterCompareInsert();
            })
            .catch(function(err) {
                Swal.close();
                showCompareCsvAlertMessage({
                    message: err && err.message ? err.message : 'Insert ke persediaan gagal. Periksa koneksi atau refresh halaman.'
                }, 'error', 'Insert ke persediaan gagal');
            });
        });
    }

    function insertCompareManualRowToPersediaan($button) {
        if (!userCanComparePersediaan || !$button || $button.prop('disabled')) {
            return;
        }

        var rowToken = String($button.attr('data-row-token') || '');
        var table = String($('#compare_tabel_pilihan').val() || '').trim();
        var bulan = getBulanKeyCompare();
        if (!rowToken || !table || !bulan) {
            Swal.fire({
                icon: 'warning',
                title: 'Data compare tidak lengkap',
                text: 'Pilih bulan, tahun, dan tabel, lalu jalankan Compare kembali.'
            });
            return;
        }

        var originalHtml = $button.html();
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses');
        $.ajax({
            url: urlCompareInsertRowToPersediaan,
            type: 'POST',
            dataType: 'json',
            data: {
                tabel: table,
                bulan: bulan,
                row_token: rowToken
            }
        }).done(function(res) {
            if (!res || !res.ok) {
                $button.prop('disabled', false).html(originalHtml);
                Swal.fire({
                    icon: 'error',
                    title: 'Insert gagal',
                    text: (res && res.message) ? res.message : 'Record gagal dimasukkan ke persediaan.'
                });
                return;
            }

            $button
                .removeClass('btn-outline-success')
                .addClass('btn-secondary')
                .attr('title', 'Record sudah ada di persediaan')
                .html('<i class="fas fa-check"></i> Sudah di Persediaan')
                .prop('disabled', true);

            var message = res.message || 'Record berhasil dimasukkan ke persediaan.';
            Swal.fire({
                icon: 'success',
                title: res.already_exists ? 'Record sudah ada' : 'Insert berhasil',
                text: message,
                confirmButtonText: 'Lihat di Stok Siap Jual'
            }).then(function() {
                refreshPersediaanAfterCompareInsert(bulan);
            });
            setCompareStatus('success', escapeHtmlCompare(message)
                + ' Jalankan Compare kembali untuk memperbarui hasil dan memastikan record masuk ke kategori Data Cocok.');
        }).fail(function(xhr) {
            $button.prop('disabled', false).html(originalHtml);
            var message = (xhr.responseJSON && xhr.responseJSON.message)
                ? xhr.responseJSON.message
                : 'Insert gagal. Periksa koneksi, lalu coba kembali.';
            Swal.fire({ icon: 'error', title: 'Insert gagal', text: message });
        });
    }

    function insertComparePembelianRowToPersediaan($button) {
        if (!userCanComparePersediaan || !$button || $button.prop('disabled')) {
            return;
        }

        var rowToken = String($button.attr('data-purchase-row-token') || '');
        var bulan = getBulanKeyCompare();
        if (!rowToken || !bulan) {
            Swal.fire({
                icon: 'warning',
                title: 'Data compare tidak lengkap',
                text: 'Pilih bulan dan tahun, lalu jalankan Compare kembali.'
            });
            return;
        }

        var originalHtml = $button.html();
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses');
        $.ajax({
            url: urlCompareInsertPembelianToPersediaan,
            type: 'POST',
            dataType: 'json',
            data: {
                bulan: bulan,
                row_token: rowToken
            }
        }).done(function(res) {
            if (!res || !res.ok) {
                $button.prop('disabled', false).html(originalHtml);
                Swal.fire({
                    icon: 'error',
                    title: 'Insert pembelian gagal',
                    text: (res && res.message) ? res.message : 'Data pembelian gagal dimasukkan ke persediaan.'
                });
                return;
            }

            $button.removeClass('btn-outline-success')
                .addClass('btn-secondary')
                .attr('title', 'Record sudah ada di persediaan')
                .html('<i class="fas fa-check"></i> Sudah di Persediaan')
                .prop('disabled', true);

            var message = res.message || 'Data pembelian berhasil diverifikasi di persediaan.';
            Swal.fire({
                icon: 'success',
                title: res.already_exists ? 'Record sudah ada' : 'Insert berhasil',
                text: message,
                confirmButtonText: 'Lihat di Persediaan'
            }).then(function() {
                refreshPersediaanAfterCompareInsert(bulan);
            });
        }).fail(function(xhr) {
            $button.prop('disabled', false).html(originalHtml);
            var message = (xhr.responseJSON && xhr.responseJSON.message)
                ? xhr.responseJSON.message
                : 'Insert gagal. Periksa koneksi, lalu coba kembali.';
            Swal.fire({ icon: 'error', title: 'Insert pembelian gagal', text: message });
        });
    }

    function formatCompareDetailNumber(value) {
        if (value == null || value === '') {
            return '';
        }
        var number = typeof value === 'number' ? value : Number(String(value).trim());
        if (!isFinite(number)) {
            return value;
        }
        return number.toLocaleString('id-ID', { maximumFractionDigits: 2 });
    }

    function normalizeCompareUnitSalesName(value) {
        return String(value || '').trim().toLowerCase().replace(/\s+/g, ' ');
    }

    function getCompareUnitSalesProductKeys(item) {
        var manual = item.manual || {};
        var app = item.app || {};
        var id = app.id || '';
        var name = app.namabarang || manual.namabarang || '';
        var keys = [];
        if (id !== '') {
            keys.push('id:' + String(id));
        }
        var normalizedName = normalizeCompareUnitSalesName(name);
        if (normalizedName !== '') {
            keys.push('name:' + normalizedName);
        }
        return keys;
    }

    function buildCompareRows(jenis, items, selectedUnitKey, unitSalesConsumersByProduct) {
        items = items || [];
        if (jenis === 'total10_kosong') {
            return items.map(function(it, i) {
                return [
                    i + 1,
                    it.p_namabarang || '',
                    it.p_satuan || '',
                    it.p_hpp || '',
                    it.p_spop || '',
                    it.p_sa || '',
                    it.p_beli || '',
                    it.p_total_10 || ''
                ];
            });
        }
        if (jenis === 'detail' || jenis === 'detail_with_units') {
            var includeUnitSales = jenis === 'detail_with_units';
            return items.map(function(it, i) {
                var manual = it.manual || {};
                var app = it.app || {};
                var manualUnits = manual.unit_sales || {};
                var appUnits = app.unit_sales || {};
                var unitMismatches = it.unit_sales_mismatch_fields || [];
                var fieldMismatches = (it.mismatch_fields || []).slice();
                if (includeUnitSales) {
                    compareUnitSalesFields.forEach(function(field) {
                        if (unitMismatches.indexOf(field.key) >= 0) {
                            fieldMismatches.push(field.label + ' penjualan');
                        }
                    });
                }
                var row = [
                    i + 1,
                    it.status || '',
                    fieldMismatches.join(', '),
                    manual.id || '',
                    manual.namabarang || '',
                    manual.satuan || '',
                    manual.hpp || '',
                    manual.spop || '',
                    formatCompareDetailNumber(manual.sa),
                    formatCompareDetailNumber(manual.beli),
                    formatCompareDetailNumber(manual.tuj)
                ];
                if (includeUnitSales) {
                    compareUnitSalesFields.forEach(function(field) {
                        row.push(formatCompareDetailNumber(manualUnits[field.key]));
                    });
                }
                row.push(
                    formatCompareDetailNumber(manual.total_10),
                    formatCompareDetailNumber(manual.nilai_persediaan),
                    app.id || '',
                    app.namabarang || '',
                    app.satuan || '',
                    app.hpp || '',
                    app.spop || '',
                    formatCompareDetailNumber(app.sa),
                    formatCompareDetailNumber(app.beli),
                    formatCompareDetailNumber(app.tuj)
                );
                if (includeUnitSales) {
                    compareUnitSalesFields.forEach(function(field) {
                        row.push(formatCompareDetailNumber(appUnits[field.key]));
                    });
                }
                row.push(formatCompareDetailNumber(app.total_10), formatCompareDetailNumber(app.nilai_persediaan));
                var nameForSort = String(manual.namabarang || app.namabarang || '').trim();
                var nameSortGroup = nameForSort === ''
                    ? 2
                    : (it.status === 'Tidak ada pasangan' ? 1 : 0);
                row.push(nameSortGroup, nameForSort.toLowerCase());
                var mismatchColumnsByField = includeUnitSales ? {
                    'Satuan': [5, 32],
                    'HPP': [6, 33],
                    'SPOP': [7, 34],
                    'SA': [8, 35],
                    'Beli': [9, 36],
                    'TUJ': [10, 37],
                    'Total_10': [28, 55],
                    'Nilai Persediaan': [29, 56]
                } : {
                    'Satuan': [5, 15],
                    'HPP': [6, 16],
                    'SPOP': [7, 17],
                    'SA': [8, 18],
                    'Beli': [9, 19],
                    'TUJ': [10, 20],
                    'Total_10': [11, 21],
                    'Nilai Persediaan': [12, 22]
                };
                row._compareMismatchColumns = [];
                if (it.status === 'Tidak ada pasangan') {
                    for (var col = 3; col <= (includeUnitSales ? 56 : 22); col++) {
                        row._compareMismatchColumns.push(col);
                    }
                } else {
                    (it.mismatch_fields || []).forEach(function(field) {
                        (mismatchColumnsByField[field] || []).forEach(function(col) {
                            row._compareMismatchColumns.push(col);
                        });
                    });
                    if (includeUnitSales) {
                        compareUnitSalesFields.forEach(function(field, fieldIndex) {
                            if (unitMismatches.indexOf(field.key) >= 0) {
                                row._compareMismatchColumns.push(11 + fieldIndex, 38 + fieldIndex);
                            }
                        });
                    }
                }
                return row;
            });
        }
        if (jenis === 'detail_per_unit') {
            var selectedField = null;
            compareUnitSalesFields.forEach(function(field) {
                if (field.key === selectedUnitKey) {
                    selectedField = field;
                }
            });
            var unitLabel = selectedField ? selectedField.label : 'Semua unit';
            var filteredItems = items.filter(function(it) {
                if (!selectedField) {
                    return true;
                }
                var manualUnits = (it.manual || {}).unit_sales || {};
                var appUnits = (it.app || {}).unit_sales || {};
                return parseCompareFooterNum(manualUnits[selectedField.key]) !== 0
                    || parseCompareFooterNum(appUnits[selectedField.key]) !== 0;
            });
            return filteredItems.map(function(it, index) {
                var manual = it.manual || {};
                var app = it.app || {};
                var manualUnits = manual.unit_sales || {};
                var appUnits = app.unit_sales || {};
                var name = manual.namabarang || app.namabarang || '';
                var consumers = [];
                var consumerMapByProduct = unitSalesConsumersByProduct || compareUnitSalesConsumersByProduct;
                getCompareUnitSalesProductKeys(it).forEach(function(productKey) {
                    var consumerMap = consumerMapByProduct[productKey] || {};
                    var unitKeys = selectedField ? [selectedField.key] : Object.keys(consumerMap);
                    unitKeys.forEach(function(unitKey) {
                        (consumerMap[unitKey] || []).forEach(function(consumer) {
                            if (consumers.indexOf(consumer) < 0) {
                                consumers.push(consumer);
                            }
                        });
                    });
                });
                consumers.sort(function(a, b) { return a.localeCompare(b); });
                var row = [index + 1, unitLabel, escapeHtmlCompare(consumers.join(', ')), name];
                var mismatches = it.unit_sales_mismatch_fields || [];

                compareUnitSalesFields.forEach(function(field, fieldIndex) {
                    row.push(formatCompareDetailNumber(manualUnits[field.key]));
                    row.push(formatCompareDetailNumber(appUnits[field.key]));
                    row.push(formatCompareDetailNumber(manualUnits[field.key + '_nominal']));
                    row.push(formatCompareDetailNumber(appUnits[field.key + '_nominal']));
                    var baseCol = 4 + (fieldIndex * 4);
                    if (mismatches.indexOf(field.key) >= 0) {
                        row._compareMismatchColumns = row._compareMismatchColumns || [];
                        row._compareMismatchColumns.push(baseCol, baseCol + 1);
                    }
                    if (mismatches.indexOf(field.key + '_nominal') >= 0) {
                        row._compareMismatchColumns = row._compareMismatchColumns || [];
                        row._compareMismatchColumns.push(baseCol + 2, baseCol + 3);
                    }
                });
                return row;
            });
        }
        if (jenis === 'pembelian_tidak_manual') {
            return items.map(function(it, i) {
                return [
                    i + 1,
                    it.tgl_po || '',
                    it.uraian || '',
                    it.spop || '',
                    it.satuan || '',
                    it.harga_satuan || '',
                    it.jumlah || '',
                    it.keterangan || ''
                ];
            });
        }

        if (jenis === 'pembelian_manual_tidak_persediaan') {
            return items.map(function(it, i) {
                var token = escapeHtmlCompare(it.purchase_row_token || '');
                var action = token
                    ? '<button type="button" class="btn btn-outline-success btn-sm btn-compare-insert-pembelian-row" data-purchase-row-token="' + token + '"><i class="fas fa-database"></i> Insert ke Persediaan</button>'
                    : '<button type="button" class="btn btn-secondary btn-sm" disabled><i class="fas fa-ban"></i> Tidak tersedia</button>';
                return [
                    i + 1,
                    action,
                    it.tgl_po || '',
                    it.uraian || '',
                    it.spop || '',
                    it.satuan || '',
                    it.harga_satuan || '',
                    it.jumlah || '',
                    it.keterangan || ''
                ];
            });
        }
        if (
            jenis === 'penjualan_manual_tidak_persediaan' ||
            jenis === 'produksi_manual_tidak_persediaan' ||
            jenis === 'pecah_satuan_manual_tidak_persediaan'
        ) {
            return items.map(function(it, i) {
                return [
                    i + 1,
                    it.c_namabarang || '',
                    it.c_satuan || '',
                    it.c_hpp || '',
                    it.c_spop || '',
                    it.c_sa || '',
                    it.c_beli || '',
                    it.c_total_10 || '',
                    it.sumber || ''
                ];
            });
        }
        if (jenis === 'penjualan_tidak_manual') {
            return items.map(function(it, i) {
                return [
                    i + 1,
                    it.tgl_jual || '',
                    it.nama_barang || '',
                    it.spop || '',
                    it.satuan || '',
                    it.harga_satuan || '',
                    it.jumlah || '',
                    it.keterangan || ''
                ];
            });
        }
        if (jenis === 'produksi_tidak_manual') {
            return items.map(function(it, i) {
                return [
                    i + 1,
                    it.nama_barang_bahan || '',
                    it.satuan_bahan || '',
                    it.harga_satuan_bahan || '',
                    it.spop || '',
                    it.jumlah_bahan || '',
                    it.tgl_transaksi || ''
                ];
            });
        }
        if (jenis === 'pecah_tidak_manual') {
            return items.map(function(it, i) {
                return [
                    i + 1,
                    it.uraian || '',
                    it.satuan || '',
                    it.harga_satuan || '',
                    it.spop || '',
                    it.jumlah || ''
                ];
            });
        }
        if (jenis === 'hanya_tabel') {
            return items.map(function(it, i) {
                var token = escapeHtmlCompare(it.manual_row_token || '');
                var action = token
                    ? '<button type="button" class="btn btn-outline-success btn-sm btn-compare-insert-row" data-row-token="' + token + '"><i class="fas fa-database"></i> Insert ke Persediaan</button>'
                    : '<button type="button" class="btn btn-secondary btn-sm" disabled><i class="fas fa-ban"></i> Tidak tersedia</button>';
                return [
                    i + 1,
                    action,
                    it.p_namabarang || '',
                    it.p_satuan || '',
                    it.p_hpp || '',
                    it.p_spop || '',
                    it.p_sa || '',
                    it.p_beli || '',
                    it.p_total_10 || '',
                    it.c_namabarang || '',
                    it.c_satuan || '',
                    it.c_hpp || '',
                    it.c_spop || '',
                    it.c_sa || '',
                    it.c_beli || '',
                    it.c_total_10 || ''
                ];
            });
        }
        return items.map(function(it, i) {
            return [
                i + 1,
                it.p_namabarang || '',
                it.p_satuan || '',
                it.p_hpp || '',
                it.p_spop || '',
                it.p_sa || '',
                it.p_beli || '',
                it.p_total_10 || '',
                it.c_namabarang || '',
                it.c_satuan || '',
                it.c_hpp || '',
                it.c_spop || '',
                it.c_sa || '',
                it.c_beli || '',
                it.c_total_10 || ''
            ];
        });
    }

    function buildCompareUnitSalesConsumerMap(rows) {
        var consumersByProduct = {};
        (rows || []).forEach(function(item) {
            var consumer = String(item.konsumen_nama || '').trim();
            if (!consumer) {
                return;
            }
            var unitKey = String(item.unit_key || '');
            var productKeys = [];
            var id = String(item.id_persediaan_barang || '');
            var normalizedName = normalizeCompareUnitSalesName(item.namabarang || '');
            if (id !== '') {
                productKeys.push('id:' + id);
            }
            if (normalizedName !== '') {
                productKeys.push('name:' + normalizedName);
            }
            productKeys.forEach(function(productKey) {
                if (!consumersByProduct[productKey]) {
                    consumersByProduct[productKey] = {};
                }
                if (!consumersByProduct[productKey][unitKey]) {
                    consumersByProduct[productKey][unitKey] = [];
                }
                if (consumersByProduct[productKey][unitKey].indexOf(consumer) < 0) {
                    consumersByProduct[productKey][unitKey].push(consumer);
                }
            });
        });
        return consumersByProduct;
    }

    function setCompareUnitSalesConsumerData(rows) {
        compareUnitSalesConsumersByProduct = buildCompareUnitSalesConsumerMap(rows);
    }

    function renderUnitSalesComparison(selector, badgeSelector, filterSelector, items, consumersByProduct) {
        var selectedUnitKey = $(filterSelector).val() || '';
        var rows = buildCompareRows('detail_per_unit', items || [], selectedUnitKey, consumersByProduct);
        var dt = upsertCompareDataTable(selector, rows, 0);
        compareUnitSalesFields.forEach(function(field, fieldIndex) {
            var visible = !selectedUnitKey || field.key === selectedUnitKey;
            for (var offset = 0; offset < 4; offset++) {
                dt.column(4 + (fieldIndex * 4) + offset).visible(visible, false);
            }
        });
        dt.columns.adjust().draw(false);
        $(badgeSelector).text(rows.length);
        if (selector === '#table-cekdata-detail-unit-sales') {
            $('#btn-cekdata-detail-unit-sales-excel').prop('disabled', rows.length === 0);
        }
    }

    function renderCompareDetailUnitSales() {
        if (!compareLastResult) {
            return;
        }
        renderUnitSalesComparison(
            '#table-compare-detail-unit-sales',
            '#compare-badge-detail-unit-sales',
            '#compare_detail_unit_sales_filter',
            compareLastResult.items_detail || [],
            compareUnitSalesConsumersByProduct
        );
    }

    function renderCekDataUnitSales() {
        renderUnitSalesComparison(
            '#table-cekdata-detail-unit-sales',
            '#cekdata-badge-detail-unit-sales',
            '#cekdata_detail_unit_sales_filter',
            cekDataUnitSalesItems,
            cekDataUnitSalesConsumersByProduct
        );
    }

    function upsertCompareDataTable(selector, rows, orderCol) {
        var $sel = $(selector);
        var isDetailCompareTable = selector === '#table-compare-detail'
            || selector === '#table-cekdata-compare-detail';
        var detailSortColumns = selector === '#table-compare-detail' ? [57, 58] : [23, 24];
        ensureCompareTableTfoot($sel);
        var footerCb = buildCompareFooterCallback(selector);
        var columnDefs = [{ targets: 0, orderable: false }];
        if (isDetailCompareTable) {
            columnDefs.push({ targets: detailSortColumns, visible: false, searchable: false });
        }
        if ($.fn.DataTable.isDataTable(selector)) {
            var dt = $sel.DataTable();
            dt.clear();
            if (rows.length) dt.rows.add(rows);
            if (orderCol !== undefined) {
                dt.order([[orderCol, 'asc']]).draw(false);
            } else {
                dt.draw(false);
            }
            compareDtStore[selector] = dt;
            layoutCompareDataTableBox($sel);
            applyScrollYToDataTable(dt, $sel, 130);
            return dt;
        }
        compareDtStore[selector] = $sel.DataTable({
            data: rows,
            scrollY: getDataTableScrollY($sel, 130),
            scrollX: true,
            scrollCollapse: true,
            paging: true,
            pageLength: 10,
            order: orderCol !== undefined ? [[orderCol, 'asc']] : [],
            orderFixed: isDetailCompareTable ? { pre: [[detailSortColumns[0], 'asc']] } : undefined,
            columnDefs: columnDefs,
            rowCallback: function(row, data) {
                $(row).children('td').removeClass('compare-cell-mismatch');
                (data._compareMismatchColumns || []).forEach(function(col) {
                    $('td:eq(' + col + ')', row).addClass('compare-cell-mismatch');
                });
            },
            language: compareDtLang,
            autoWidth: true,
            deferRender: true,
            footerCallback: footerCb
        });
        layoutCompareDataTableBox($sel);
        applyScrollYToDataTable(compareDtStore[selector], $sel, 130);
        return compareDtStore[selector];
    }

    function renderCompareAllTables(res) {
        res = res || {};
        upsertCompareDataTable('#table-compare-total10', buildCompareRows('total10_kosong', res.items_total10_kosong || []), 1);
        upsertCompareDataTable('#table-compare-tidak', buildCompareRows('tidak_di_tabel', res.items_tidak_di_tabel || []), 1);
        upsertCompareDataTable('#table-compare-hanya', buildCompareRows('hanya_tabel', res.items_hanya_tabel || []), 9);
        upsertCompareDataTable('#table-compare-cocok', buildCompareRows('cocok', res.items_cocok || []), 1);
        upsertCompareDataTable('#table-compare-detail', buildCompareRows('detail_with_units', res.items_detail || []), 57);
        renderCompareDetailUnitSales();
        upsertCompareDataTable('#table-compare-pembelian-tidak', buildCompareRows('pembelian_tidak_manual', res.items_pembelian_tidak_manual || []), 2);
        upsertCompareDataTable(
            '#table-compare-pembelian-manual-tidak-persediaan',
            buildCompareRows('pembelian_manual_tidak_persediaan', res.items_pembelian_manual_tidak_persediaan || []),
            3
        );
        upsertCompareDataTable(
            '#table-compare-penjualan-manual-tidak-persediaan',
            buildCompareRows('penjualan_manual_tidak_persediaan', res.items_penjualan_manual_tidak_persediaan || []),
            2
        );
        upsertCompareDataTable(
            '#table-compare-produksi-manual-tidak-persediaan',
            buildCompareRows('produksi_manual_tidak_persediaan', res.items_produksi_manual_tidak_persediaan || []),
            1
        );
        upsertCompareDataTable(
            '#table-compare-pecah-satuan-manual-tidak-persediaan',
            buildCompareRows('pecah_satuan_manual_tidak_persediaan', res.items_pecah_satuan_manual_tidak_persediaan || []),
            2
        );
        upsertCompareDataTable('#table-compare-penjualan-tidak', buildCompareRows('penjualan_tidak_manual', res.items_penjualan_tidak_manual || []), 2);
        upsertCompareDataTable('#table-compare-produksi-tidak', buildCompareRows('produksi_tidak_manual', res.items_produksi_tidak_manual || []), 1);
        upsertCompareDataTable('#table-compare-pecah-tidak', buildCompareRows('pecah_tidak_manual', res.items_pecah_tidak_manual || []), 1);
        setTimeout(function() {
            adjustAllPersediaanDataTableAreas();
        }, 200);
    }

    var cekDataHistorySeq = 0;
    var cekDataHistoryPendingKey = '';
    var cekDataUnitSalesConsumerSeq = 0;
    var cekDataSalesSeq = 0;
    var cekDataSalesOptionsSeq = 0;
    var cekDataProgressState = {
        cycle: 0,
        bulanKey: '',
        activeRequests: 0,
        complete: false,
        hideTimer: null
    };

    function cekDataProgressMonthLabel(bulanKey) {
        return typeof persediaanHistoryBulanLabelClient === 'function'
            ? persediaanHistoryBulanLabelClient(bulanKey)
            : bulanKey;
    }

    function startCekDataProgressRequest(bulanKey) {
        if (!bulanKey) {
            return null;
        }
        if (cekDataProgressState.bulanKey !== bulanKey
            || (cekDataProgressState.activeRequests === 0 && cekDataProgressState.complete)) {
            cekDataProgressState.cycle++;
            cekDataProgressState.bulanKey = bulanKey;
            cekDataProgressState.activeRequests = 0;
            cekDataProgressState.complete = false;
            if (cekDataProgressState.hideTimer) {
                clearTimeout(cekDataProgressState.hideTimer);
                cekDataProgressState.hideTimer = null;
            }
        }

        cekDataProgressState.activeRequests++;
        var $progress = $('#cekdata-load-progress');
        var $bar = $('#cekdata-load-progress-bar');
        $progress.removeClass('d-none alert-success alert-danger').addClass('alert-info');
        $bar.removeAttr('aria-valuenow')
            .attr('aria-valuetext', 'Sedang mengambil data')
            .removeClass('bg-success')
            .addClass('progress-bar-striped progress-bar-animated bg-info');
        $('#cekdata-load-progress-message').text(
            'Sedang mengambil data untuk bulan/tahun ' + cekDataProgressMonthLabel(bulanKey)
                + ' (' + cekDataProgressState.activeRequests + ' permintaan aktif)...'
        );
        return {
            cycle: cekDataProgressState.cycle,
            bulanKey: bulanKey
        };
    }

    function finishCekDataProgressRequest(token) {
        if (!token
            || token.cycle !== cekDataProgressState.cycle
            || token.bulanKey !== cekDataProgressState.bulanKey) {
            return;
        }

        cekDataProgressState.activeRequests = Math.max(0, cekDataProgressState.activeRequests - 1);
        if (cekDataProgressState.activeRequests > 0) {
            $('#cekdata-load-progress-message').text(
                'Sedang mengambil data untuk bulan/tahun ' + cekDataProgressMonthLabel(token.bulanKey)
                    + ' (' + cekDataProgressState.activeRequests + ' permintaan aktif)...'
            );
            return;
        }

        cekDataProgressState.complete = true;
        $('#cekdata-load-progress').removeClass('alert-info alert-danger').addClass('alert-success');
        $('#cekdata-load-progress-bar')
            .attr('aria-valuenow', '100')
            .attr('aria-valuetext', 'Selesai')
            .removeClass('progress-bar-striped progress-bar-animated bg-info')
            .addClass('bg-success');
        $('#cekdata-load-progress-message').text(
            'Pemuatan data bulan/tahun ' + cekDataProgressMonthLabel(token.bulanKey)
                + ' selesai. Periksa status pada masing-masing tabel.'
        );
        var completedCycle = token.cycle;
        cekDataProgressState.hideTimer = setTimeout(function() {
            if (cekDataProgressState.cycle === completedCycle
                && cekDataProgressState.activeRequests === 0) {
                $('#cekdata-load-progress').addClass('d-none');
                cekDataProgressState.hideTimer = null;
            }
        }, 1800);
    }

    function setCekDataCompareStatus(type, message) {
        var $status = $('#cekdata-compare-status');
        $status.removeClass('alert-info alert-success alert-danger alert-warning');
        $status.addClass(
            type === 'success' ? 'alert-success'
                : (type === 'danger' ? 'alert-danger'
                    : (type === 'warning' ? 'alert-warning' : 'alert-info'))
        );
        $status.text(message);
    }

    function setCekDataUnitSalesStatus(type, message) {
        var $status = $('#cekdata-unit-sales-status');
        $status.removeClass('alert-info alert-success alert-danger alert-warning');
        $status.addClass(
            type === 'success' ? 'alert-success'
                : (type === 'danger' ? 'alert-danger'
                    : (type === 'warning' ? 'alert-warning' : 'alert-info'))
        );
        $status.text(message);
    }

    function loadCekDataCompareTab() {
        loadCekDataHistory();
        loadCekDataSalesUnits();
    }

    function setCekDataSalesStatus(type, message) {
        var $status = $('#cekdata-sales-compare-status');
        $status.removeClass('alert-info alert-success alert-danger alert-warning');
        $status.addClass(
            type === 'success' ? 'alert-success'
                : (type === 'danger' ? 'alert-danger'
                    : (type === 'warning' ? 'alert-warning' : 'alert-info'))
        );
        $status.text(message);
    }

    function clearCekDataUnitSales(message, type) {
        cekDataUnitSalesConsumerSeq++;
        cekDataUnitSalesItems = [];
        cekDataUnitSalesConsumersByProduct = {};
        var existingDt = compareDtStore['#table-cekdata-detail-unit-sales'];
        if (existingDt) {
            existingDt.clear().draw();
        }
        $('#cekdata-badge-detail-unit-sales').text('0');
        setCekDataUnitSalesStatus(type || 'info', message);
    }

    function loadCekDataUnitSalesConsumers(bulanKey) {
        var requestSeq = ++cekDataUnitSalesConsumerSeq;
        var progressToken = startCekDataProgressRequest(bulanKey);
        $.ajax({
            url: urlCompareSalesUnitLoad,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey, uuid_unit: '', konsumen_nama: '' }
        }).always(function() {
            finishCekDataProgressRequest(progressToken);
        }).done(function(res) {
            if (requestSeq !== cekDataUnitSalesConsumerSeq || bulanKey !== getBulanKeyCekData()) {
                return;
            }
            if (!res || !res.ok) {
                setCekDataUnitSalesStatus(
                    'danger',
                    (res && res.message) ? res.message : 'Data konsumen perbandingan penjualan gagal dimuat.'
                );
                return;
            }
            if (!res.found || !res.rows || !res.rows.length) {
                cekDataUnitSalesConsumersByProduct = {};
                renderCekDataUnitSales();
                setCekDataUnitSalesStatus(
                    'warning',
                    'Nilai penjualan dimuat dari history bulan ' + bulanKey
                        + ', tetapi snapshot transaksi konsumen tidak tersedia.'
                );
                return;
            }
            cekDataUnitSalesConsumersByProduct = buildCompareUnitSalesConsumerMap(res.rows);
            renderCekDataUnitSales();
            setCekDataUnitSalesStatus(
                'success',
                'History perbandingan penjualan bulan ' + bulanKey + ': '
                    + cekDataUnitSalesItems.length + ' barang; konsumen dimuat dari snapshot compare.'
            );
        }).fail(function(xhr) {
            if (requestSeq !== cekDataUnitSalesConsumerSeq || bulanKey !== getBulanKeyCekData()) {
                return;
            }
            var message = xhr && xhr.responseJSON && xhr.responseJSON.message
                ? xhr.responseJSON.message
                : 'Tidak dapat memuat snapshot konsumen perbandingan penjualan.';
            setCekDataUnitSalesStatus('danger', message);
        });
    }

    function buildCekDataSalesRows(items) {
        return (items || []).map(function(item, index) {
            var row = [
                index + 1,
                escapeHtmlCompare(item.status || ''),
                escapeHtmlCompare(item.unit || ''),
                escapeHtmlCompare(item.unit_master_nama || ''),
                escapeHtmlCompare(item.konsumen_nama || ''),
                escapeHtmlCompare(item.konsumen_master_nama || ''),
                escapeHtmlCompare(item.namabarang || ''),
                escapeHtmlCompare(item.nama_manual || ''),
                escapeHtmlCompare(item.nama_persediaan || ''),
                item.hpp_transaksi === '' ? '' : formatCompareDetailNumber(item.hpp_transaksi),
                item.hpp_manual === '' ? '' : formatCompareDetailNumber(item.hpp_manual),
                item.hpp_persediaan === '' ? '' : formatCompareDetailNumber(item.hpp_persediaan),
                escapeHtmlCompare(item.satuan_transaksi || ''),
                escapeHtmlCompare(item.satuan_manual || ''),
                escapeHtmlCompare(item.satuan_persediaan || ''),
                escapeHtmlCompare(item.spop || ''),
                escapeHtmlCompare(item.tanggal_jual || ''),
                escapeHtmlCompare(item.nomor_kirim || ''),
                item.jumlah === '' ? '' : formatCompareDetailNumber(item.jumlah),
                item.harga_satuan === '' ? '' : formatCompareDetailNumber(item.harga_satuan),
                item.total_transaksi === '' ? '' : formatCompareDetailNumber(item.total_transaksi),
                item.jumlah_per_barang === '' ? '' : formatCompareDetailNumber(item.jumlah_per_barang),
                item.jumlah_manual === '' ? '' : formatCompareDetailNumber(item.jumlah_manual),
                item.jumlah_persediaan === '' ? '' : formatCompareDetailNumber(item.jumlah_persediaan),
                escapeHtmlCompare(item.field_berbeda || '')
            ];
            row._compareMismatchColumns = [];
            var fields = item.mismatch_fields || [];
            if (item.status === 'Tidak ada pasangan') {
                row._compareMismatchColumns = [21, 22, 23];
            } else {
                fields.forEach(function(field) {
                    if (field.indexOf('transaksi vs manual') >= 0) {
                        row._compareMismatchColumns.push(21, 22);
                    }
                    if (field.indexOf('transaksi vs persediaan') >= 0) {
                        row._compareMismatchColumns.push(21, 23);
                    }
                    if (field.indexOf('Nama unit') >= 0) {
                        row._compareMismatchColumns.push(2, 3);
                    }
                    if (field.indexOf('Nama konsumen') >= 0) {
                        row._compareMismatchColumns.push(4, 5);
                    }
                    if (field.indexOf('Nama barang') >= 0) {
                        row._compareMismatchColumns.push(6, 7, 8);
                    }
                    if (field.indexOf('HPP') >= 0) {
                        row._compareMismatchColumns.push(9, 10, 11);
                    }
                    if (field.indexOf('Satuan') >= 0) {
                        row._compareMismatchColumns.push(12, 13, 14);
                    }
                });
            }
            if (item.jumlah_manual !== '' && item.jumlah_persediaan !== ''
                && parseCompareFooterNum(item.jumlah_manual) !== parseCompareFooterNum(item.jumlah_persediaan)) {
                row._compareMismatchColumns.push(22, 23);
            }
            return row;
        });
    }

    function setCompareSalesStatus(type, message) {
        $('#compare-sales-status')
            .removeClass('alert-info alert-success alert-warning alert-danger')
            .addClass(type === 'success' ? 'alert-success'
                : (type === 'danger' ? 'alert-danger'
                    : (type === 'warning' ? 'alert-warning' : 'alert-info')))
            .text(message);
    }

    function buildCompareSalesUnitSummary(rows) {
        var grouped = {};
        (rows || []).forEach(function(item) {
            var unit = (item.unit || 'Semua unit').trim();
            var name = (item.namabarang || item.nama_barang || '').trim();
            var satuan = (item.satuan_persediaan || item.satuan_manual || item.satuan_transaksi || '').trim();
            var hpp = item.hpp_persediaan || item.hpp_manual || item.hpp_transaksi || '';
            var key = unit + '|' + name + '|' + satuan + '|' + hpp;
            if (!grouped[key]) {
                grouped[key] = {
                    unit: unit,
                    name: name,
                    satuan: satuan,
                    hpp: hpp,
                    manual: '',
                    app: '',
                    transaction: 0
                };
            }
            if (item.jumlah_manual !== undefined && item.jumlah_manual !== '' && item.jumlah_manual !== null) {
                grouped[key].manual = item.jumlah_manual;
            }
            if (item.jumlah_persediaan !== undefined && item.jumlah_persediaan !== '' && item.jumlah_persediaan !== null) {
                grouped[key].app = item.jumlah_persediaan;
            }
            if (item.jumlah_per_barang !== undefined && item.jumlah_per_barang !== '' && item.jumlah_per_barang !== null) {
                grouped[key].transaction = parseCompareFooterNum(item.jumlah_per_barang);
            } else if (item.jumlah !== undefined && item.jumlah !== '' && item.jumlah !== null) {
                grouped[key].transaction += parseCompareFooterNum(item.jumlah);
            }
        });

        var output = [];
        Object.keys(grouped).forEach(function(key) {
            var g = grouped[key];
            var manual = g.manual === '' ? 0 : parseCompareFooterNum(g.manual);
            var app = g.app === '' ? 0 : parseCompareFooterNum(g.app);
            var transaction = parseCompareFooterNum(g.transaction);
            var diffExcelTx = manual - transaction;
            var diffTxApp = transaction - app;
            var mismatches = [];
            if (Math.abs(diffExcelTx) >= 0.0001) mismatches.push(9);
            if (Math.abs(diffTxApp) >= 0.0001) mismatches.push(10);
            if (Math.abs(manual - app) >= 0.0001) mismatches.push(6, 8);
            var fields = [];
            if (Math.abs(diffExcelTx) >= 0.0001) fields.push('Excel/Manual vs tbl_penjualan');
            if (Math.abs(diffTxApp) >= 0.0001) fields.push('tbl_penjualan vs Persediaan');
            if (!fields.length) fields.push('Sesuai');
            var row = [
                output.length + 1,
                fields.length === 1 && fields[0] === 'Sesuai' ? 'Cocok' : 'Tidak cocok',
                g.unit,
                g.name,
                g.satuan,
                formatCompareDetailNumber(g.hpp),
                formatCompareDetailNumber(manual),
                formatCompareDetailNumber(transaction),
                formatCompareDetailNumber(app),
                formatCompareDetailNumber(diffExcelTx),
                formatCompareDetailNumber(diffTxApp),
                fields.join(', ')
            ];
            row._compareMismatchColumns = mismatches;
            output.push(row);
        });
        output.sort(function(a, b) {
            var unit = String(a[2]).localeCompare(String(b[2]));
            if (unit !== 0) return unit;
            return String(a[3]).localeCompare(String(b[3]));
        });
        output.forEach(function(row, index) { row[0] = index + 1; });
        return output;
    }

    function renderCompareSalesUnitSummary(rows) {
        var summaryRows = buildCompareSalesUnitSummary(rows);
        var dt = upsertCompareDataTable('#table-compare-sales-unit-summary', summaryRows, 2);
        $('#compare-badge-sales-unit-summary').text(summaryRows.length);
        $('#btn-compare-sales-unit-summary-excel').prop('disabled', summaryRows.length === 0);
        return dt;
    }

    function loadCompareSalesHistory(bulanKey) {
        var $table = $('#table-compare-sales-detail');
        var existingDt = compareDtStore['#table-compare-sales-detail'];
        $('#btn-compare-sales-excel').prop('disabled', true);
        if (!userCanComparePersediaan || !bulanKey) {
            if (existingDt) {
                existingDt.clear().draw();
            }
            return;
        }
        if (existingDt) {
            existingDt.clear().draw();
        }
        setCompareSalesStatus('info', 'Memuat hasil compare transaksi penjualan bulan ' + bulanKey + '...');
        $.ajax({
            url: urlCompareSalesUnitLoad,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey, uuid_unit: '', konsumen_nama: '' }
        }).done(function(res) {
            if (!res || !res.ok) {
                setCompareSalesStatus('danger', (res && res.message) ? res.message : 'Gagal memuat compare penjualan.');
                return;
            }
            if (!res.found) {
                setCompareSalesStatus('warning', 'Belum ada hasil compare penjualan tersimpan untuk bulan ' + bulanKey + '.');
                return;
            }
            setCompareUnitSalesConsumerData(res.rows || []);
            renderCompareDetailUnitSales();
            var rows = buildCekDataSalesRows(res.rows || []);
            var dt = upsertCompareDataTable('#table-compare-sales-detail', rows, 2);
            renderCompareSalesUnitSummary(res.rows || []);
            $('#compare-badge-sales-detail').text(rows.length);
            $('#btn-compare-sales-excel').prop('disabled', rows.length === 0);
            var mismatchCount = 0;
            (res.rows || []).forEach(function(item) {
                if (item.status !== 'Cocok') {
                    mismatchCount++;
                }
            });
            setCompareSalesStatus(
                rows.length ? 'success' : 'warning',
                'Snapshot compare penjualan bulan ' + bulanKey + ': ' + rows.length
                    + ' record, ' + mismatchCount + ' tidak cocok/tidak ada pasangan. Tabel penyimpanan: compare_penjualan.'
            );
            setTimeout(function() {
                layoutCompareDataTableBox($table);
                applyScrollYToDataTable(dt, $table, 130);
            }, 100);
        }).fail(function(xhr) {
            var message = xhr && xhr.responseJSON && xhr.responseJSON.message
                ? xhr.responseJSON.message
                : 'Tidak dapat memuat snapshot compare penjualan.';
            setCompareSalesStatus('danger', message);
        });
    }

    function loadCekDataSalesUnits() {
        var $unitSelect = $('#cekdata_sales_unit');
        var $consumerSelect = $('#cekdata_sales_consumer');
        var currentUnit = $unitSelect.val() || '';
        var currentConsumer = $consumerSelect.val() || '';
        var bulanKey = getBulanKeyCekData();
        var requestSeq = ++cekDataSalesOptionsSeq;
        cekDataSalesSeq++;
        $('#btn-cekdata-sales-excel').prop('disabled', true);
        var existingDt = compareDtStore['#table-cekdata-sales-detail'];
        if (existingDt) {
            existingDt.clear().draw();
        }
        if (!userCanComparePersediaan) {
            $unitSelect.prop('disabled', true).html('<option value="">Akses tidak tersedia</option>');
            $consumerSelect.prop('disabled', true).html('<option value="">Akses tidak tersedia</option>');
            $('#btn-cekdata-sales-excel').prop('disabled', true);
            return;
        }
        if (!bulanKey) {
            $unitSelect.prop('disabled', true).html('<option value="">Pilih bulan dan tahun</option>');
            $consumerSelect.prop('disabled', true).html('<option value="">Pilih bulan dan tahun</option>');
            $('#btn-cekdata-sales-excel').prop('disabled', true);
            return;
        }
        var progressToken = startCekDataProgressRequest(bulanKey);
        $.ajax({
            url: urlCompareSalesUnitOptions,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey, konsumen_nama: currentConsumer }
        }).always(function() {
            finishCekDataProgressRequest(progressToken);
        }).done(function(res) {
            if (requestSeq !== cekDataSalesOptionsSeq) {
                return;
            }
            if (!res || !res.ok) {
                $unitSelect.prop('disabled', true).html('<option value="">Gagal memuat unit</option>');
                $consumerSelect.prop('disabled', true).html('<option value="">Gagal memuat perusahaan</option>');
                setCekDataSalesStatus('danger', (res && res.message) ? res.message : 'Daftar filter compare penjualan gagal dimuat.');
                return;
            }
            $consumerSelect.empty().append($('<option>', { value: '', text: '— Semua perusahaan konsumen —' }));
            (res.consumers || []).forEach(function(consumer) {
                $consumerSelect.append($('<option>', { value: consumer, text: consumer }));
            });
            var consumerExists = currentConsumer
                && $consumerSelect.find('option').filter(function() { return this.value === currentConsumer; }).length;
            if (consumerExists) {
                $consumerSelect.val(currentConsumer);
            } else {
                $consumerSelect.val('');
            }
            $consumerSelect.prop('disabled', !res.consumers || res.consumers.length === 0);
            if (currentConsumer && !consumerExists) {
                loadCekDataSalesUnits();
                return;
            }

            $unitSelect.empty().append($('<option>', { value: '', text: '— Semua unit —' }));
            (res.units || []).forEach(function(unit) {
                $unitSelect.append($('<option>', { value: unit.uuid, text: unit.nama }));
            });
            if (currentUnit && $unitSelect.find('option').filter(function() { return this.value === currentUnit; }).length) {
                $unitSelect.val(currentUnit);
            } else {
                $unitSelect.val('');
            }
            $unitSelect.prop('disabled', !res.units || res.units.length === 0);
            if (!res.found) {
                setCekDataSalesStatus('warning', 'Belum ada hasil compare tersimpan untuk bulan ' + bulanKey + '. Jalankan Compare di tab Compare Data Manual - Online.');
            } else if ((!res.units || res.units.length === 0) && (!res.consumers || res.consumers.length === 0)) {
                setCekDataSalesStatus('warning', 'Belum ada rincian compare_penjualan pada snapshot ini. Jalankan Compare lagi atau pastikan ada transaksi penjualan pada bulan tersebut.');
            }
            loadCekDataSalesHistory();
        }).fail(function() {
            if (requestSeq !== cekDataSalesOptionsSeq) {
                return;
            }
            $unitSelect.prop('disabled', true).html('<option value="">Gagal memuat unit</option>');
            $consumerSelect.prop('disabled', true).html('<option value="">Gagal memuat perusahaan</option>');
            setCekDataSalesStatus('danger', 'Tidak dapat menghubungi server untuk memuat filter compare penjualan.');
        });
    }

    function loadCekDataSalesHistory() {
        var bulanKey = getBulanKeyCekData();
        var uuid = $('#cekdata_sales_unit').val() || '';
        var consumer = $('#cekdata_sales_consumer').val() || '';
        var existingDt = compareDtStore['#table-cekdata-sales-detail'];
        $('#btn-cekdata-sales-excel').prop('disabled', true);
        if (!userCanComparePersediaan || !bulanKey) {
            cekDataSalesSeq++;
            if (existingDt) {
                existingDt.clear().draw();
            }
            return;
        }

        var requestSeq = ++cekDataSalesSeq;
        var progressToken = startCekDataProgressRequest(bulanKey);
        if (existingDt) {
            existingDt.clear().draw();
        }
        setCekDataSalesStatus('info', 'Memuat compare penjualan untuk ' + bulanKey + '...');
        $.ajax({
            url: urlCompareSalesUnitLoad,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey, uuid_unit: uuid, konsumen_nama: consumer }
        }).always(function() {
            finishCekDataProgressRequest(progressToken);
        }).done(function(res) {
            if (requestSeq !== cekDataSalesSeq) {
                return;
            }
            if (!res || !res.ok) {
                setCekDataSalesStatus('danger', (res && res.message) ? res.message : 'Gagal memuat compare penjualan.');
                return;
            }
            if (!res.found) {
                setCekDataSalesStatus('warning', 'Belum ada hasil compare tersimpan untuk bulan ' + bulanKey + '. Jalankan Compare di tab Compare Data Manual - Online.');
                return;
            }

            var rows = buildCekDataSalesRows(res.rows || []);
            var dt = upsertCompareDataTable('#table-cekdata-sales-detail', rows, 4);
            $('#btn-cekdata-sales-excel').prop('disabled', rows.length === 0);
            var cocok = 0;
            var tidakCocok = 0;
            var tanpaPasangan = 0;
            (res.rows || []).forEach(function(item) {
                if (item.status === 'Cocok') cocok++;
                else if (item.status === 'Tidak cocok') tidakCocok++;
                else tanpaPasangan++;
            });
            var filterMessage = [];
            if (consumer) filterMessage.push('perusahaan ' + consumer);
            if (uuid && res.unit && res.unit.nama) filterMessage.push('unit ' + res.unit.nama);
            var message = 'Tabel manual ' + res.table + ', diproses ' + res.compared_at
                + (filterMessage.length ? ' — filter ' + filterMessage.join(', ') : ' — semua perusahaan dan unit')
                + '. Data dari compare_penjualan: ' + rows.length + ' baris; cocok ' + cocok
                + ', tidak cocok ' + tidakCocok + ', tidak ada pasangan ' + tanpaPasangan + '.';
            message += ' Total transaksi ditampilkan terpisah dari nominal HPP.';
            if (res.detail_snapshot_available === false) {
                message += ' Snapshot ini dibuat sebelum detail nama, HPP, dan satuan tersedia; jalankan Compare ulang untuk memperbaruinya.';
            }
            setCekDataSalesStatus(
                rows.length && res.detail_snapshot_available !== false ? 'success' : 'warning',
                message
            );
            setTimeout(function() {
                layoutCompareDataTableBox($('#table-cekdata-sales-detail'));
                applyScrollYToDataTable(dt, $('#table-cekdata-sales-detail'), 130);
            }, 100);
        }).fail(function(xhr) {
            if (requestSeq !== cekDataSalesSeq) {
                return;
            }
            var message = xhr && xhr.responseJSON && xhr.responseJSON.message
                ? xhr.responseJSON.message
                : 'Tidak dapat menghubungi server untuk memuat compare penjualan.';
            setCekDataSalesStatus('danger', message);
        });
    }

    var cekDataGenerateHistorySeq = 0;
    var cekDataGenerateHistoryPendingKey = '';

    function setCekDataGenerateStatus(type, message) {
        var $status = $('#cekdata-generate-status');
        $status.removeClass('alert-info alert-success alert-danger alert-warning');
        $status.addClass(
            type === 'success' ? 'alert-success'
                : (type === 'danger' ? 'alert-danger'
                    : (type === 'warning' ? 'alert-warning' : 'alert-info'))
        );
        $status.text(message);
    }

    function clearCekDataGenerateResults(message, type) {
        cekDataGenerateHistorySeq++;
        cekDataGenerateHistoryPendingKey = '';
        var $results = $('#cekdata-generate-results');
        if ($.fn.DataTable && $.fn.DataTable.isDataTable) {
            $results.find('table').each(function() {
                if ($.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable().destroy();
                }
            });
        }
        $results.empty();
        setCekDataGenerateStatus(type || 'info', message || '');
    }

    function renderCekDataGenerateHistory(res, bulanKey) {
        var $results = $('#cekdata-generate-results');
        var labels = res.table_labels || {};
        var tables = [];

        function addTable(key, label, rows) {
            if (Array.isArray(rows)) {
                tables.push({ key: key, label: label || key, rows: rows });
            }
        }

        function splitPurchaseRows(rows, tableName) {
            return (Array.isArray(rows) ? rows : []).filter(function(row) {
                var source = row && row.sumber_tabel ? String(row.sumber_tabel) : '';
                return tableName === 'tbl_pembelian_jasa'
                    ? source === tableName
                    : source !== 'tbl_pembelian_jasa';
            });
        }

        var verify = res.v2_verify && res.v2_verify.ok ? res.v2_verify : null;
        if (verify) {
            var verifyLabels = labels.verify || {};
            var purchaseMatched = Array.isArray(verify.pembelian_matched) ? verify.pembelian_matched : [];
            var purchaseUnmatched = Array.isArray(verify.pembelian_unmatched) ? verify.pembelian_unmatched : [];
            var rekonRows = [];
            if (verify.rekon && Array.isArray(verify.rekon.rows_masalah)) {
                rekonRows = verify.rekon.rows_masalah;
            } else if (verify.rekon && Array.isArray(verify.rekon.detail)) {
                rekonRows = verify.rekon.detail;
            } else if (verify.rekon && Object.keys(verify.rekon).length) {
                rekonRows = [verify.rekon];
            }
            var verifyRows = {
                generate_persediaan_copy_bulan_sebelumnya: verify.rows || [],
                generate_pembelian_barang_matched: splitPurchaseRows(purchaseMatched, 'tbl_pembelian'),
                generate_pembelian_barang_unmatched: splitPurchaseRows(purchaseUnmatched, 'tbl_pembelian'),
                generate_pembelian_jasa_matched: splitPurchaseRows(purchaseMatched, 'tbl_pembelian_jasa'),
                generate_pembelian_jasa_unmatched: splitPurchaseRows(purchaseUnmatched, 'tbl_pembelian_jasa'),
                generate_produksi_insert: verify.produksi_rows || [],
                generate_produksi_bahan: verify.bahan_produksi_rows || [],
                generate_pecah_satuan_proses: verify.pecah_satuan_rows || [],
                generate_penjualan_matched: verify.penjualan_matched || [],
                generate_penjualan_unmatched: verify.penjualan_unmatched || [],
                generate_rekon_nilai: rekonRows
            };
            Object.keys(verifyRows).forEach(function(tableName) {
                addTable(tableName, verifyLabels[tableName] || tableName, verifyRows[tableName]);
            });
        }

        var summaryTables = res.summary_tables || {};
        var summaryLabels = labels.summary || {};
        Object.keys(summaryLabels).forEach(function(key) {
            addTable('summary_' + key, summaryLabels[key], summaryTables[key]);
            var totals = summaryTables[key + '_totals'];
            if (Array.isArray(totals)) {
                addTable('summary_' + key + '_totals', 'Total — ' + summaryLabels[key], totals);
            } else if (totals && typeof totals === 'object') {
                addTable('summary_' + key + '_totals', 'Total — ' + summaryLabels[key], [totals]);
            }
        });

        var processData = res.proses_data || {};
        var processLabels = labels.process || {};
        Object.keys(processLabels).forEach(function(key) {
            addTable('process_' + key, processLabels[key], processData[key]);
        });

        if ($.fn.DataTable && $.fn.DataTable.isDataTable) {
            $results.find('table').each(function() {
                if ($.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable().destroy();
                }
            });
        }

        var html = '';
        var renderTables = tables.map(function(table) {
            var rows = table.rows.map(function(row) {
                if (row && typeof row === 'object' && !Array.isArray(row)) {
                    return row;
                }
                return { nilai: row };
            });
            var columns = [];
            rows.forEach(function(row) {
                Object.keys(row).forEach(function(key) {
                    if (columns.indexOf(key) < 0) {
                        columns.push(key);
                    }
                });
            });
            if (!columns.length && rows.length) {
                columns.push('nilai');
            }
            return { label: table.label, rows: rows, columns: columns };
        });
        renderTables.forEach(function(table, index) {
            html += '<section class="card card-outline card-primary mb-3">'
                + '<div class="card-header py-2"><strong>' + escapeHtmlGen(table.label) + '</strong>'
                + ' <span class="badge badge-secondary">' + table.rows.length + '</span></div>'
                + '<div class="card-body p-2">';
            if (!table.rows.length) {
                html += '<p class="text-muted small mb-1">Tidak ada data pada tabel ini.</p>';
            } else {
                html += '<div class="table-responsive"><table id="cekdata-generate-result-' + index
                    + '" class="table table-bordered table-striped table-sm nowrap cekdata-generate-result-dt" style="width:100%;">'
                    + '<thead><tr>';
                table.columns.forEach(function(column) {
                    html += '<th>' + escapeHtmlGen(column) + '</th>';
                });
                html += '</tr></thead><tbody></tbody></table></div>';
            }
            html += '</div></section>';
        });
        $results.html(html || '<p class="text-muted">History Generate ditemukan, tetapi belum ada detail tabel yang tersimpan.</p>');

        if ($.fn.DataTable) {
            $results.find('table.cekdata-generate-result-dt').each(function() {
                var index = parseInt((this.id || '').replace('cekdata-generate-result-', ''), 10);
                var table = renderTables[index] || { rows: [], columns: [] };
                $(this).DataTable({
                    autoWidth: false,
                    columns: table.columns.map(function(column) {
                        return {
                            data: function(row) {
                                var value = row[column];
                                if (value === null || typeof value === 'undefined') {
                                    return '';
                                }
                                return typeof value === 'object' ? JSON.stringify(value) : value;
                            },
                            render: function(value, type) {
                                return type === 'display' ? escapeHtmlGen(String(value)) : value;
                            }
                        };
                    }),
                    data: table.rows,
                    deferRender: true,
                    order: [],
                    pageLength: 25,
                    scrollX: true
                });
            });
        }

        var header = res.header || {};
        var selesaiAt = header.tanggal_selesai || header.tanggal_klik_generate || '';
        var message = 'History Generate terakhir #' + (res.history_id || header.id || '-')
            + ' untuk bulan ' + (header.bulan_target || bulanKey)
            + (selesaiAt ? ', selesai ' + selesaiAt : '')
            + '. Ditampilkan ' + tables.length + ' kelompok tabel.';
        if (res.has_v2_snapshot === false) {
            message += ' Snapshot detail V2 tidak tersedia pada history ini; jalankan ulang Generate untuk menyimpan semua detail tabel.';
        }
        setCekDataGenerateStatus(res.has_v2_snapshot === false ? 'warning' : 'success', message);
    }

    function loadCekDataGenerateHistory(bulanKey) {
        if (!bulanKey) {
            clearCekDataGenerateResults('Pilih bulan dan tahun yang valid.', 'warning');
            return;
        }
        if (cekDataGenerateHistoryPendingKey === bulanKey) {
            return;
        }

        clearCekDataGenerateResults('Memuat hasil Generate terakhir bulan ' + bulanKey + '...', 'info');
        var requestSeq = cekDataGenerateHistorySeq;
        cekDataGenerateHistoryPendingKey = bulanKey;
        var progressToken = startCekDataProgressRequest(bulanKey);
        $.ajax({
            url: urlCekDataGenerateLoad,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey }
        }).always(function() {
            finishCekDataProgressRequest(progressToken);
        }).done(function(res) {
            if (requestSeq !== cekDataGenerateHistorySeq || bulanKey !== getBulanKeyCekData()) {
                return;
            }
            cekDataGenerateHistoryPendingKey = '';
            if (!res || !res.ok) {
                clearCekDataGenerateResults(
                    (res && res.message) ? res.message : 'Gagal memuat hasil Generate.',
                    'danger'
                );
                return;
            }
            if (!res.found) {
                clearCekDataGenerateResults(
                    res.message || 'Belum ada hasil Generate tersimpan untuk bulan ' + bulanKey + '.',
                    'warning'
                );
                return;
            }
            renderCekDataGenerateHistory(res, bulanKey);
        }).fail(function(xhr) {
            if (requestSeq !== cekDataGenerateHistorySeq || bulanKey !== getBulanKeyCekData()) {
                return;
            }
            cekDataGenerateHistoryPendingKey = '';
            var message = xhr && xhr.responseJSON && xhr.responseJSON.message
                ? xhr.responseJSON.message
                : 'Tidak dapat menghubungi server untuk memuat hasil Generate.';
            clearCekDataGenerateResults(message, 'danger');
        });
    }

    function loadCekDataHistory() {
        var bulanKey = getBulanKeyCekData();
        var existingDt = compareDtStore['#table-cekdata-compare-detail'];
        $('#btn-cekdata-excel').prop('disabled', true);

        if (!userCanComparePersediaan) {
            cekDataHistorySeq++;
            cekDataHistoryPendingKey = '';
            clearCekDataGenerateResults('Akun Anda tidak memiliki akses untuk melihat history Generate.', 'warning');
            clearCekDataUnitSales('Akun Anda tidak memiliki akses untuk melihat history compare.', 'warning');
            if (existingDt) {
                existingDt.clear().draw();
            }
            setCekDataCompareStatus('warning', 'Akun Anda tidak memiliki akses untuk melihat history compare.');
            return;
        }
        if (!bulanKey) {
            cekDataHistorySeq++;
            cekDataHistoryPendingKey = '';
            clearCekDataGenerateResults('Pilih bulan dan tahun yang valid.', 'warning');
            clearCekDataUnitSales('Pilih bulan dan tahun yang valid.', 'warning');
            if (existingDt) {
                existingDt.clear().draw();
            }
            setCekDataCompareStatus('warning', 'Pilih bulan dan tahun yang valid.');
            return;
        }
        loadCekDataGenerateHistory(bulanKey);
        if (cekDataHistoryPendingKey === bulanKey) {
            return;
        }
        clearCekDataUnitSales('Memuat history perbandingan penjualan bulan ' + bulanKey + '...', 'info');
        if (existingDt) {
            existingDt.clear().draw();
        }

        var requestSeq = ++cekDataHistorySeq;
        cekDataHistoryPendingKey = bulanKey;
        var progressToken = startCekDataProgressRequest(bulanKey);
        setCekDataCompareStatus('info', 'Memuat history compare bulan ' + bulanKey + '...');
        $.ajax({
            url: urlCompareHistoryLoad,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey }
        }).always(function() {
            finishCekDataProgressRequest(progressToken);
        }).done(function(res) {
            if (requestSeq !== cekDataHistorySeq) {
                return;
            }
            cekDataHistoryPendingKey = '';
            if (!res || !res.ok) {
                var historyError = (res && res.message) ? res.message : 'Gagal memuat history compare.';
                setCekDataCompareStatus(
                    'danger',
                    historyError
                );
                setCekDataUnitSalesStatus('danger', historyError);
                return;
            }
            if (!res.found) {
                setCekDataCompareStatus(
                    'warning',
                    'Belum ada hasil compare tersimpan untuk bulan ' + bulanKey
                        + '. Jalankan Compare di tab Compare Data Manual - Online terlebih dahulu.'
                );
                setCekDataUnitSalesStatus(
                    'warning',
                    'Belum ada history perbandingan penjualan tersimpan untuk bulan ' + bulanKey + '.'
                );
                loadCekDataSalesHistory();
                return;
            }

            cekDataUnitSalesItems = res.items_detail || [];
            renderCekDataUnitSales();
            setCekDataUnitSalesStatus(
                'info',
                'History nilai perbandingan penjualan bulan ' + bulanKey
                    + ' dimuat; mengambil detail konsumen...'
            );
            loadCekDataUnitSalesConsumers(bulanKey);
            var rows = buildCompareRows('detail', res.items_detail || []);
            var dt = upsertCompareDataTable(
                '#table-cekdata-compare-detail',
                rows,
                24
            );
            $('#btn-cekdata-excel').prop('disabled', false);
            setCekDataCompareStatus(
                'success',
                'History compare terakhir: bulan ' + (res.bulan_label || bulanKey)
                    + ', tabel ' + res.table + ', diproses ' + res.compared_at
                    + '. Total ' + rows.length + ' record.'
            );
            setTimeout(function() {
                layoutCompareDataTableBox($('#table-cekdata-compare-detail'));
                applyScrollYToDataTable(dt, $('#table-cekdata-compare-detail'), 130);
            }, 100);
            loadCekDataSalesHistory();
        }).fail(function() {
            if (requestSeq !== cekDataHistorySeq) {
                return;
            }
            cekDataHistoryPendingKey = '';
            setCekDataCompareStatus('danger', 'Tidak dapat menghubungi server untuk memuat history compare.');
            setCekDataUnitSalesStatus('danger', 'History perbandingan penjualan gagal dimuat.');
        });
    }

    function updateTombolComparePersediaan() {
        var $btn = $('#btn-compare-tabel');
        var $btnExcelAll = $('#btn-compare-excel-all');
        if (!userCanComparePersediaan) {
            $btn.prop('disabled', true).removeClass('btn-info').addClass('btn-secondary');
            $btnExcelAll.prop('disabled', true).removeClass('btn-success').addClass('btn-secondary');
            setCompareStatus('warning', 'Compare hanya untuk <strong>iwanesia.id@gmail.com</strong>.');
            return;
        }
        $btn.prop('disabled', false).removeClass('btn-secondary').addClass('btn-info');
        $btnExcelAll.prop('disabled', false).removeClass('btn-secondary').addClass('btn-success');
    }

    var compareProgressTimer = null;
    var compareProgressPercent = 8;
    var compareProgressMaximum = 55;

    function showCompareProgress(table) {
        Swal.fire({
            title: 'Memproses perbandingan',
            html: '<p id="swal-compare-phase" style="margin:0 0 6px;font-size:14px;font-weight:bold;">Tahap 1/2: Membandingkan persediaan</p>'
                + '<p id="swal-compare-detail" style="margin:0 0 10px;font-size:13px;">Tabel manual <strong>'
                + escapeHtmlCompare(table)
                + '</strong> dengan persediaan dan menyimpan hasil.</p>'
                + '<div style="height:12px;background:#e9ecef;border-radius:6px;overflow:hidden;">'
                + '<div id="swal-compare-progress" style="height:100%;width:8%;background:#17a2b8;transition:width .25s ease;"></div></div>',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: function() {
                if (compareProgressTimer) {
                    clearInterval(compareProgressTimer);
                }
                compareProgressPercent = 8;
                compareProgressMaximum = 55;
                compareProgressTimer = setInterval(function() {
                    compareProgressPercent = Math.min(compareProgressMaximum, compareProgressPercent + 1);
                    var bar = document.getElementById('swal-compare-progress');
                    if (bar) {
                        bar.style.width = compareProgressPercent + '%';
                    }
                }, 900);
            },
            willClose: function() {
                if (compareProgressTimer) {
                    clearInterval(compareProgressTimer);
                    compareProgressTimer = null;
                }
            }
        });
    }

    function updateCompareProgress(phase, detail, percent) {
        compareProgressMaximum = 94;
        compareProgressPercent = Math.max(compareProgressPercent, percent || 60);
        var $phase = $('#swal-compare-phase');
        var $detail = $('#swal-compare-detail');
        var $bar = $('#swal-compare-progress');
        if ($phase.length) {
            $phase.text(phase);
        }
        if ($detail.length) {
            $detail.text(detail);
        }
        if ($bar.length) {
            $bar.css('width', compareProgressPercent + '%');
        }
    }

    function finishCompareProgress() {
        var bar = document.getElementById('swal-compare-progress');
        if (bar) {
            bar.style.width = '100%';
        }
        if (compareProgressTimer) {
            clearInterval(compareProgressTimer);
            compareProgressTimer = null;
        }
        Swal.close();
    }

    function completeCompareTabelResult(res, bulanKey, silent) {
        compareLastResult = res;
        compareUnitSalesConsumersByProduct = {};
        renderCompareAllTables(res);
        updateCompareInfoRingkas(res);
        var s = res.stats || {};
        var compareStatusHtml = 'Compare selesai — Total_10 kosong: <strong>' + (s.total10_kosong || 0) + '</strong>, '
            + 'Tidak di tabel manual: <strong>' + (s.tidak_di_tabel || 0) + '</strong>, '
            + 'Tidak di persediaan: <strong>' + (s.hanya_tabel || 0) + '</strong>, '
            + 'Cocok: <strong>' + (s.cocok || 0) + '</strong>, '
            + 'Detail: cocok <strong>' + (s.detail_cocok || 0) + '</strong>, data berbeda <strong>' + (s.detail_berbeda || 0) + '</strong>, manual tanpa pasangan <strong>' + (s.detail_manual_tidak_ada_di_persediaan || 0) + '</strong>, persediaan tanpa pasangan <strong>' + (s.detail_persediaan_tidak_ada_di_manual || 0) + '</strong>. '
            + 'Pembelian tidak di manual: <strong>' + (s.pembelian_tidak_manual || 0) + '</strong>, '
            + 'Pembelian manual tidak di persediaan: <strong>' + (s.pembelian_manual_tidak_persediaan || 0) + '</strong>, '
            + 'Penjualan manual tidak di persediaan: <strong>' + (s.penjualan_manual_tidak_persediaan || 0) + '</strong>, '
            + 'Produksi manual tidak di persediaan: <strong>' + (s.produksi_manual_tidak_persediaan || 0) + '</strong>, '
            + 'Pecah satuan manual tidak di persediaan: <strong>' + (s.pecah_satuan_manual_tidak_persediaan || 0) + '</strong>, '
            + 'Penjualan tidak di manual: <strong>' + (s.penjualan_tidak_manual || 0) + '</strong>, '
            + 'Produksi tidak di manual: <strong>' + (s.produksi_tidak_manual || 0) + '</strong>, '
            + 'Pecah satuan tidak di manual: <strong>' + (s.pecah_tidak_manual || 0) + '</strong>.';
        var historySaveFailed = res.history_saved === false;
        var salesSaveFailed = res.sales_saved === false;
        var compareSaveFailed = historySaveFailed || salesSaveFailed;
        compareStatusHtml += historySaveFailed
            ? '<br><strong>History tidak tersimpan:</strong> ' + escapeHtmlCompare(res.history_message || 'Gagal menyimpan snapshot.')
            : '<br>Snapshot hasil compare berhasil disimpan.';
        compareStatusHtml += salesSaveFailed
            ? '<br><strong>Data compare penjualan tidak tersimpan:</strong> ' + escapeHtmlCompare(res.sales_message || 'Gagal menyimpan data compare penjualan.')
            : '<br>Snapshot compare_penjualan tersimpan: <strong>' + (res.sales_saved_rows || 0) + '</strong> baris.';
        setCompareStatus(compareSaveFailed ? 'warning' : 'success', compareStatusHtml);
        loadCompareSalesHistory(bulanKey);
        if (getBulanKeyCekData() === bulanKey) {
            loadCekDataHistory();
            loadCekDataSalesUnits();
        }
        if (!silent) {
            finishCompareProgress();
            Swal.fire({
                icon: compareSaveFailed ? 'warning' : 'success',
                title: compareSaveFailed ? 'Compare selesai dengan peringatan' : 'Compare selesai',
                text: compareSaveFailed
                    ? [res.history_message, res.sales_message].filter(Boolean).join(' ')
                    : 'Hasil persediaan dan penjualan berhasil dibandingkan dan disimpan.',
                timer: 1800,
                showConfirmButton: false
            });
        }
    }

    function runCompareTabel(silent) {
        if (!userCanComparePersediaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                html: 'Compare hanya untuk <strong>iwanesia.id@gmail.com</strong>.'
            });
            return;
        }
        var bulanKey = getBulanKeyCompare();
        var tabel = $('#compare_tabel_pilihan').val() || '';
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan dan tahun.' });
            return;
        }
        if (!tabel) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih tabel database yang akan dibandingkan.' });
            return;
        }

        var $compareButton = $('#btn-compare-tabel');
        $compareButton.prop('disabled', true);
        setCompareStatus('info', '<i class="fas fa-spinner fa-spin"></i> Membandingkan persediaan dengan tabel <strong>' + escapeHtmlCompare(tabel) + '</strong>...');
        if (!silent) {
            showCompareProgress(tabel);
        }

        var compareSalesSaveInProgress = false;
        $.ajax({
            url: urlCompareTabelRun,
            type: 'POST',
            dataType: 'json',
            data: { bulan: bulanKey, tabel: tabel, defer_sales: 1 }
        }).done(function(res) {
            if (!res || !res.ok) {
                if (!silent) {
                    finishCompareProgress();
                }
                setCompareStatus('danger', (res && res.message) ? res.message : 'Compare gagal.');
                Swal.fire({ icon: 'error', title: 'Compare gagal', text: (res && res.message) ? res.message : 'Gagal compare.' });
                return;
            }
            if (res.sales_pending && res.history_id) {
                compareSalesSaveInProgress = true;
                updateCompareProgress(
                    'Tahap 2/2: Membandingkan transaksi penjualan',
                    'Menyimpan dan membandingkan transaksi tbl_penjualan dengan snapshot persediaan/manual.',
                    60
                );
                setCompareSalesStatus('info', 'Menyimpan dan memproses snapshot transaksi penjualan...');
                $.ajax({
                    url: urlComparePenjualanSave,
                    type: 'POST',
                    dataType: 'json',
                    data: { history_id: res.history_id }
                }).done(function(salesResult) {
                    compareSalesSaveInProgress = false;
                    $compareButton.prop('disabled', false);
                    res.sales_saved = !!(salesResult && salesResult.ok);
                    res.sales_saved_rows = salesResult && salesResult.saved_rows ? salesResult.saved_rows : 0;
                    if (!res.sales_saved) {
                        res.sales_message = salesResult && salesResult.message
                            ? salesResult.message
                            : 'Compare transaksi penjualan gagal disimpan.';
                    }
                    completeCompareTabelResult(res, bulanKey, silent);
                }).fail(function(xhr) {
                    compareSalesSaveInProgress = false;
                    $compareButton.prop('disabled', false);
                    res.sales_saved = false;
                    res.sales_message = xhr && xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Server gagal menyimpan compare transaksi penjualan.';
                    completeCompareTabelResult(res, bulanKey, silent);
                });
                return;
            }
            completeCompareTabelResult(res, bulanKey, silent);
        }).fail(function(xhr) {
            if (!silent) {
                finishCompareProgress();
            }
            var errorMessage = xhr && xhr.responseJSON && xhr.responseJSON.message
                ? xhr.responseJSON.message
                : 'Server mengembalikan HTTP ' + (xhr && xhr.status ? xhr.status : 'error') + '. Periksa log aplikasi untuk detail.';
            setCompareStatus('danger', errorMessage);
            Swal.fire({ icon: 'error', title: 'Gagal', text: errorMessage });
        }).always(function() {
            if (!compareSalesSaveInProgress) {
                $compareButton.prop('disabled', false);
            }
        });
    }

    function exportCekDataHistoryExcel() {
        if (!userCanComparePersediaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                text: 'Export history compare hanya untuk pengguna yang memiliki akses.'
            });
            return;
        }

        var bulanKey = getBulanKeyCekData();
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan dan tahun terlebih dahulu.' });
            return;
        }

        var formData = new FormData();
        formData.append('bulan', bulanKey);
        tampilkanSwalExcelProgress();
        fetch(urlCompareHistoryExcel, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel history compare berhasil diunduh.',
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            if (excelProgressTimer) {
                clearInterval(excelProgressTimer);
                excelProgressTimer = null;
            }
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Export Excel history compare gagal.'
            });
        });
    }

    function exportCekDataSalesExcel(bulanOverride, exportAllUnits) {
        if (!userCanComparePersediaan) {
            Swal.fire({ icon: 'warning', title: 'Akses ditolak', text: 'Export compare penjualan tidak tersedia untuk akun ini.' });
            return;
        }
        var bulanKey = bulanOverride || getBulanKeyCekData();
        var uuid = exportAllUnits ? '' : ($('#cekdata_sales_unit').val() || '');
        var consumer = exportAllUnits ? '' : ($('#cekdata_sales_consumer').val() || '');
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan dan tahun terlebih dahulu.' });
            return;
        }

        var formData = new FormData();
        formData.append('bulan', bulanKey);
        formData.append('uuid_unit', uuid);
        formData.append('konsumen_nama', consumer);
        tampilkanSwalExcelProgress();
        fetch(urlCompareSalesUnitExcel, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel compare penjualan berhasil diunduh.',
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            if (excelProgressTimer) {
                clearInterval(excelProgressTimer);
                excelProgressTimer = null;
            }
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Export compare penjualan gagal.'
            });
        });
    }

    function exportCompareExcel(jenis, bulanKeyOverride, tableOverride) {
        if (!userCanComparePersediaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                text: 'Export Excel compare hanya untuk iwanesia.id@gmail.com.'
            });
            return;
        }
        var bulanKey = typeof bulanKeyOverride !== 'undefined'
            ? bulanKeyOverride
            : getBulanKeyCompare();
        var tabel = typeof tableOverride !== 'undefined'
            ? tableOverride
            : ($('#compare_tabel_pilihan').val() || '');
        if (!bulanKey || !tabel) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan, tahun, dan tabel terlebih dahulu.' });
            return;
        }

        var formData = new FormData();
        formData.append('bulan', bulanKey);
        formData.append('tabel', tabel);
        formData.append('jenis', jenis);

        tampilkanSwalExcelProgress();
        fetch(urlCompareTabelExcel, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel berhasil diunduh.',
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            if (excelProgressTimer) {
                clearInterval(excelProgressTimer);
                excelProgressTimer = null;
            }
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Export Excel compare gagal.'
            });
        });
    }

    $('a[href="#panel-compare-manual"]').on('shown.bs.tab', function() {
        updateTombolComparePersediaan();
        loadCompareTableList(false, getSavedPersediaanCompareTabel() || null, function() {
            updateCompareInfoRingkas({
                bulan_label: getBulanKeyCompare(),
                table: $('#compare_tabel_pilihan').val() || getSavedPersediaanCompareTabel() || ''
            });
        });
        setTimeout(adjustAllPersediaanDataTableAreas, 150);
    });

    $('a[href="#panel-cek-data"]').on('shown.bs.tab', function() {
        loadCekDataCompareTab();
        setTimeout(adjustAllPersediaanDataTableAreas, 150);
    });

    $('#compare_db_tabel_cek').on('change', function() {
        var tbl = ($(this).val() || '').trim();
        if (tbl) {
            $('#compare_tabel_pilihan').val(tbl);
        }
        savePersediaanCompareTabel(tbl);
        updateCompareDbTabelInfoBox();
        updateCompareInfoRingkas({ bulan_label: getBulanKeyCompare(), table: tbl });
    });

    $('#btn-compare-db-cek-data').on('click', function() {
        if (!userCanComparePersediaan || $(this).prop('disabled')) {
            return false;
        }
        var tbl = ($('#compare_db_tabel_cek').val() || '').trim();
        if (!tbl) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih tabel database terlebih dahulu.' });
            return;
        }
        openCompareCsvPreviewModal(tbl, 'Tabel database: ' + tbl);
    });

    $('#btn-compare-db-insert-persediaan').on('click', function() {
        if (!userCanComparePersediaan || $(this).prop('disabled')) {
            return false;
        }
        var tbl = ($('#compare_db_tabel_cek').val() || '').trim();
        if (!tbl) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih tabel database terlebih dahulu.' });
            return;
        }
        insertCompareTableToPersediaan(tbl);
    });

    $('#compare_csv_file').on('change', function() {
        var file = (this.files && this.files[0]) ? this.files[0] : null;
        var label = file ? file.name : 'Cari / pilih file CSV atau XLSX...';
        $(this).next('.custom-file-label').text(label);
        if (file) {
            importCompareCsvFile(file);
        }
    });

    $('#btn-compare-csv-lihat').on('click', function() {
        if (!compareCsvLastUpload || !compareCsvLastUpload.table) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Upload CSV terlebih dahulu.' });
            return;
        }
        openCompareCsvPreviewModal(compareCsvLastUpload.table, compareCsvLastUpload.file);
    });

    $('#btn-compare-csv-insert-persediaan').on('click', function() {
        insertCompareTableToPersediaan();
    });

    $('#modal-compare-csv-preview').on('hidden.bs.modal', function() {
        var $table = $('#table-compare-csv-preview');
        if ($.fn.DataTable.isDataTable($table)) {
            $table.DataTable().destroy();
            $table.find('thead tr').empty();
            $table.find('tbody').empty();
        }
        compareCsvPreviewDt = null;
    });

    $('#compare_bulan_persediaan, #compare_tahun_persediaan, #compare_tabel_pilihan').on('change', function() {
        if ($(this).attr('id') === 'compare_tabel_pilihan') {
            var tbl = ($(this).val() || '').trim();
            if (tbl) {
                $('#compare_db_tabel_cek').val(tbl);
            }
            savePersediaanCompareTabel(tbl);
            updateCompareDbTabelInfoBox();
        } else {
            savePersediaanCompareBulanTahun();
        }
        updateCompareInfoRingkas({ bulan_label: getBulanKeyCompare(), table: $('#compare_tabel_pilihan').val() });
    });

    $('#cekdata_bulan_persediaan, #cekdata_tahun_persediaan').on('change', function() {
        loadCekDataHistory();
        loadCekDataSalesUnits();
    });

    $('#btn-cekdata-excel').on('click', function() {
        exportCekDataHistoryExcel();
    });

    $('#cekdata_sales_unit').on('change', function() {
        loadCekDataSalesHistory();
    });

    $('#cekdata_detail_unit_sales_filter').on('change', function() {
        renderCekDataUnitSales();
    });

    $('#compare_detail_unit_sales_filter').on('change', function() {
        renderCompareDetailUnitSales();
    });

    $('#cekdata_sales_consumer').on('change', function() {
        loadCekDataSalesUnits();
    });

    $('#btn-cekdata-sales-excel').on('click', function() {
        exportCekDataSalesExcel();
    });

    $('#btn-compare-sales-excel').on('click', function() {
        exportCekDataSalesExcel(getBulanKeyCompare(), true);
    });

    $('#btn-compare-tabel').on('click', function() {
        if (!userCanComparePersediaan || $(this).prop('disabled')) {
            return false;
        }
        runCompareTabel();
    });

    $(document).on('click', '.btn-compare-insert-row', function() {
        insertCompareManualRowToPersediaan($(this));
    });

    $(document).on('click', '.btn-compare-insert-pembelian-row', function() {
        insertComparePembelianRowToPersediaan($(this));
    });

    function exportCompareVisibleDataTableExcel(selector, fileName, sheetName) {
        var $table = $(selector);
        if (!$table.length) return;
        var dt = $.fn.DataTable.isDataTable(selector) ? $table.DataTable() : null;
        var headers = [];
        $table.find('thead tr:first th').each(function(index) {
            if (!dt || dt.column(index).visible()) {
                headers.push($(this).text().trim());
            }
        });
        var rows = [];
        if (dt) {
            dt.rows({ search: 'applied' }).every(function() {
                var node = this.node();
                var data = this.data();
                if (!node) return;
                var row = [];
                $(node).find('td').each(function(index) {
                    if (dt.column(index).visible()) {
                        row.push({
                            text: $(this).text().replace(/\s+/g, ' ').trim(),
                            mismatch: $(this).hasClass('compare-cell-mismatch')
                        });
                    }
                });
                rows.push(row);
            });
        }
        function escXml(s) {
            return String(s == null ? '' : s)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }
        var styles = '<Styles>'
            + '<Style ss:ID="Header"><Font ss:Bold="1"/><Interior ss:Color="#D9EAF7" ss:Pattern="Solid"/><Alignment ss:Vertical="Center"/><Borders/></Style>'
            + '<Style ss:ID="Mismatch"><Font ss:Bold="1" ss:Size="11" ss:Color="#000000"/><Interior ss:Color="#B9E3F0" ss:Pattern="Solid"/><Alignment ss:Vertical="Center"/><Borders/></Style>'
            + '<Style ss:ID="Normal"><Font ss:Size="10"/><Borders/></Style>'
            + '</Styles>';
        var xml = '<' + '?xml version="1.0"?>' + '<' + '?mso-application progid="Excel.Sheet"?>'
            + '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            + styles
            + '<Worksheet ss:Name="' + escXml(sheetName || 'Pembanding') + '"><Table>';
        xml += '<Row>'; headers.forEach(function(h) {
            xml += '<Cell ss:StyleID="Header"><Data ss:Type="String">' + escXml(h) + '</Data></Cell>';
        }); xml += '</Row>';
        rows.forEach(function(row) {
            xml += '<Row>';
            row.forEach(function(cell) {
                xml += '<Cell ss:StyleID="' + (cell.mismatch ? 'Mismatch' : 'Normal') + '"><Data ss:Type="String">' + escXml(cell.text) + '</Data></Cell>';
            });
            xml += '</Row>';
        });
        xml += '</Table></Worksheet></Workbook>';
        var blob = new Blob([xml], { type: 'application/vnd.ms-excel;charset=utf-8' });
        var link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = (fileName || 'Pembanding_Persediaan') + '_' + ($('#compare_bulan_persediaan').val() || '') + '_' + ($('#compare_tahun_persediaan').val() || '') + '.xls';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        setTimeout(function() { URL.revokeObjectURL(link.href); }, 1000);
    }

    $(document).on('click', '#btn-compare-sales-unit-summary-excel', function() {
        exportCompareVisibleDataTableExcel(
            '#table-compare-sales-unit-summary',
            'Pembanding_Penjualan_PerUnit_Excel_tbl_penjualan_Persediaan',
            'Perbandingan Unit'
        );
    });
    $(document).on('click', '#btn-cekdata-detail-unit-sales-excel', function() {
        exportCompareVisibleDataTableExcel(
            '#table-cekdata-detail-unit-sales',
            'Pembanding_Penjualan_PerUnit_CekData',
            'Perbandingan Per Unit'
        );
    });
    $(document).on('click', '#btn-export-manual-compare-summary', function() {
        exportCompareVisibleDataTableExcel(
            '#table-gen-manual-compare-summary',
            'Ringkasan_Perbedaan_Excel_vs_Persediaan',
            'Perbedaan SA Beli Total10 Nilai'
        );
    });

    $(document).on('click', '.btn-compare-excel', function() {
        exportCompareExcel($(this).data('jenis') || '');
    });

    function exportCompareExcelAll() {
        if (!userCanComparePersediaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                text: 'Export Excel ALL hanya untuk iwanesia.id@gmail.com.'
            });
            return;
        }
        var bulanKey = getBulanKeyCompare();
        var tabel = $('#compare_tabel_pilihan').val() || '';
        if (!bulanKey || !tabel) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan, tahun, dan tabel terlebih dahulu.' });
            return;
        }

        var formData = new FormData();
        formData.append('bulan', bulanKey);
        formData.append('tabel', tabel);

        tampilkanSwalExcelProgress();
        fetch(urlCompareTabelExcelAll, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel ALL berhasil diunduh.',
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            if (excelProgressTimer) {
                clearInterval(excelProgressTimer);
                excelProgressTimer = null;
            }
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Export Excel ALL gagal.'
            });
        });
    }

    $('#btn-compare-excel-all').on('click', function() {
        if (!userCanComparePersediaan || $(this).prop('disabled')) {
            return false;
        }
        exportCompareExcelAll();
    });

    function getBulanPersediaanAktif() {
        return $('#bulan_persediaan').val() || '';
    }

    function updateInfoBulanTambahPersediaan() {
        var bulan = getBulanPersediaanAktif();
        if (!bulan) {
            $('#info-bulan-tambah-persediaan').html('Pilih bulan di filter Data Persediaan terlebih dahulu.');
            return;
        }
        var parts = bulan.split('-');
        var label = parts.length === 2 ? (parts[1] + '/' + parts[0]) : bulan;
        $('#info-bulan-tambah-persediaan').html(
            'Bulan persediaan: <strong>' + label + '</strong> — <em>tanggal beli otomatis tanggal 1 bulan tersebut</em>'
        );
    }

    function formatAngkaHppInput(input) {
        var angka = String(input.value || '').replace(/[^0-9]/g, '');
        if (!angka) {
            input.value = '';
            return;
        }
        input.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    $('#btn-tambah-persediaan').on('click', function() {
        if (!getBulanPersediaanAktif()) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Bulan belum dipilih',
                    text: 'Pilih bulan di filter Data Persediaan terlebih dahulu.'
                });
            } else {
                alert('Pilih bulan di filter Data Persediaan terlebih dahulu.');
            }
            return;
        }
        updateInfoBulanTambahPersediaan();
        $('#form-tambah-persediaan')[0].reset();
        $('#modal-tambah-persediaan').modal('show');
    });

    $('#form-persediaan-bulan').on('submit', function() {
        saveCurrentPersediaanTabs();
        savePersediaanBulanData($('#bulan_persediaan').val());
    });

    $('#bulan_persediaan').on('change', function() {
        savePersediaanBulanData($(this).val());
        updateInfoBulanTambahPersediaan();
        if (!$(this).val() || rekapRecalcRunning) {
            return;
        }
        $('#form-persediaan-bulan').submit();
    });

    $('#tambah_harga_satuan').on('input keyup paste', function() {
        var el = this;
        setTimeout(function() { formatAngkaHppInput(el); }, 0);
    });

    $('#form-tambah-persediaan').on('submit', function(e) {
        e.preventDefault();

        var bulan = getBulanPersediaanAktif();
        if (!bulan) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'warning', title: 'Bulan belum dipilih', text: 'Pilih bulan terlebih dahulu.' });
            }
            return false;
        }

        var namabarang = $.trim($('#tambah_namabarang').val());
        var satuan = $.trim($('#tambah_satuan').val());
        var hargaSatuan = $.trim($('#tambah_harga_satuan').val());

        if (!namabarang || !satuan || !hargaSatuan) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'warning', title: 'Data belum lengkap', text: 'Lengkapi nama barang/jasa, satuan, dan harga satuan.' });
            }
            return false;
        }

        var $btn = $('#btn-submit-tambah-persediaan');
        var btnText = $btn.text();
        $btn.prop('disabled', true).text('Menyimpan...');

        var formData = new FormData();
        formData.append('bulan_persediaan', bulan);
        formData.append('namabarang', namabarang);
        formData.append('satuan', satuan);
        formData.append('harga_satuan', hargaSatuan);

        fetch(urlTambahPersediaan, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res && (res.ok || res.success)) {
                $('#modal-tambah-persediaan').modal('hide');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message || 'Data persediaan berhasil ditambahkan.',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        $('#form-persediaan-bulan').submit();
                    });
                } else {
                    alert(res.message || 'Berhasil');
                    $('#form-persediaan-bulan').submit();
                }
                return;
            }

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: res && res.duplicate ? 'warning' : 'error',
                    title: res && res.duplicate ? 'Nama sudah ada' : 'Gagal menyimpan',
                    text: (res && res.message) ? res.message : 'Gagal menambah persediaan.'
                });
            } else {
                alert((res && res.message) ? res.message : 'Gagal menambah persediaan.');
            }
        })
        .catch(function() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Terjadi kesalahan saat menyimpan data.' });
            } else {
                alert('Terjadi kesalahan saat menyimpan data.');
            }
        })
        .finally(function() {
            $btn.prop('disabled', false).text(btnText);
        });

        return false;
    });

    var dtPersediaanStore = {};
    var dtPersediaanFcStore = {};

    function relayoutPersediaanTabFixedColumns(dt) {
        if (!dt) {
            return;
        }
        try {
            if (dt.fixedColumns && typeof dt.fixedColumns === 'function') {
                var fcApi = dt.fixedColumns();
                if (fcApi && typeof fcApi.relayout === 'function') {
                    fcApi.relayout();
                    return;
                }
            }
            var settings = dt.settings ? dt.settings()[0] : null;
            if (settings && settings._oFixedColumns && typeof settings._oFixedColumns.fnRedrawLayout === 'function') {
                settings._oFixedColumns.fnRedrawLayout();
            }
        } catch (eFc) {
            /* abaikan */
        }
    }

    function initPersediaanTabDataTable(selector) {
        var $sel = $(selector);
        if (!$sel.length) {
            return null;
        }
        if ($.fn.DataTable.isDataTable(selector)) {
            $sel.DataTable().destroy();
        }
        dtPersediaanFcStore[selector] = null;
        var moneyCols = [];
        try {
            moneyCols = JSON.parse($sel.attr('data-money-cols') || '[]');
        } catch (eMoney) {
            moneyCols = [];
        }
        var orderCol = parseInt($sel.attr('data-order-col') || '2', 10);
        if (isNaN(orderCol) || orderCol < 0) {
            orderCol = 2;
        }
        var fixedLeft = parseInt($sel.attr('data-fixed-left') || '8', 10);
        if (isNaN(fixedLeft) || fixedLeft < 0) {
            fixedLeft = 8;
        }
        var columnDefs = [
            { targets: 0, orderable: false },
            { targets: orderCol, type: 'string' }
        ];
        if (moneyCols.length) {
            columnDefs.push({
                targets: moneyCols,
                className: 'text-right persediaan-col-money'
            });
        }
        var dtOpts = {
            scrollY: getDataTableScrollY($sel),
            scrollX: true,
            scrollCollapse: true,
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, 250, -1], [10, 25, 50, 100, 250, 'Semua']],
            order: [[orderCol, 'asc']],
            columnDefs: columnDefs,
            language: {
                lengthMenu: 'Tampilkan _MENU_ baris',
                search: 'Cari:',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' },
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ baris',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(difilter dari _MAX_ total baris)',
                emptyTable: $sel.attr('data-empty-msg') || 'Tidak ada data persediaan untuk bulan ini',
                zeroRecords: $sel.attr('data-empty-msg') || 'Tidak ada data persediaan untuk bulan ini'
            }
        };
        if ($sel.attr('data-stock-table') === '1') {
            dtOpts.footerCallback = function() {
                var api = this.api();
                var totals = [];
                api.rows({ search: 'applied' }).every(function() {
                    var node = this.node();
                    if (!node) {
                        return;
                    }
                    $(node).find('td.stock-total-value').each(function(index) {
                        var value = parseFloat($(this).attr('data-total') || 0);
                        if (!isFinite(value)) {
                            value = 0;
                        }
                        totals[index] = (totals[index] || 0) + value;
                    });
                });

                var footer = api.table().footer();
                if (!footer) {
                    return;
                }
                $(footer).find('th.stock-total-footer').each(function(index) {
                    var total = totals[index] || 0;
                    $(this).text(Number(total).toLocaleString('id-ID', {
                        maximumFractionDigits: 2
                    }));
                });
            };
        }
        if (selector === '#table-persediaan-verifikasi') {
            dtOpts.footerCallback = function() {
                var api = this.api();
                var sumHpp = 0;
                var sumT10 = 0;
                var sumNom = 0;
                api.rows({ search: 'applied' }).every(function() {
                    var node = this.node();
                    if (!node) {
                        return;
                    }
                    var $row = $(node);
                    sumHpp += parseFloat($row.find('td.pv-col-hpp').attr('data-num') || 0) || 0;
                    sumT10 += parseFloat($row.find('td.pv-col-total10').attr('data-num') || 0) || 0;
                    sumNom += parseFloat($row.find('td.pv-col-nominal').attr('data-num') || 0) || 0;
                });
                var $foot = $(api.table().footer());
                $foot.find('.pv-foot-hpp').html(genProsesDtFormatNom(sumHpp));
                $foot.find('.pv-foot-total10').html(genProsesDtFormatQty(sumT10));
                $foot.find('.pv-foot-nominal').html(genProsesDtFormatNom(sumNom));
            };
        }
        var dt = $sel.DataTable(dtOpts);
        if (fixedLeft > 0 && $.fn.dataTable && $.fn.dataTable.FixedColumns) {
            try {
                dtPersediaanFcStore[selector] = new $.fn.dataTable.FixedColumns(dt, {
                    leftColumns: fixedLeft
                });
            } catch (eInitFc) {
                console.warn('FixedColumns persediaan:', eInitFc);
            }
        }
        dtPersediaanStore[selector] = dt;
        applyScrollYToDataTable(dt, $sel);
        setTimeout(function() {
            dt.columns.adjust();
            relayoutPersediaanTabFixedColumns(dt);
            if (selector === '#table-persediaan-jasa') {
                applyPersediaanJasaSavedSearch();
            }
        }, 100);
        return dt;
    }

    function adjustPersediaanTabDataTables() {
        Object.keys(dtPersediaanStore).forEach(function(sel) {
            var dt = dtPersediaanStore[sel];
            applyScrollYToDataTable(dt, $(sel));
            if (dt && dt.columns) {
                dt.columns.adjust();
            }
            relayoutPersediaanTabFixedColumns(dt);
        });
    }

    try {
        initPersediaanTabDataTable('#table-persediaan-barang');
        initPersediaanTabDataTable('#table-persediaan-jasa');
        initPersediaanTabDataTable('#table-persediaan-draft-referensi');
        initPersediaanTabDataTable('#table-persediaan-verifikasi');
        setTimeout(adjustAllPersediaanDataTableAreas, 300);
    } catch (dtErr) {
        console.warn('DataTable persediaan:', dtErr);
    }

    var trackingDataBarangTable = null;
    var trackingDataBarangAttentionTable = null;
    var urlTrackingDataBarang = <?php echo json_encode(isset($url_tracking_data_barang) ? $url_tracking_data_barang : site_url('Persediaan/ajax_tracking_data_barang')); ?>;
    var urlTrackingDataBarangAttention = <?php echo json_encode(site_url('Persediaan/ajax_tracking_data_barang_attention')); ?>;
    var urlTrackingDataBarangDetail = <?php echo json_encode(isset($url_tracking_data_barang_detail) ? $url_tracking_data_barang_detail : site_url('Persediaan/ajax_tracking_data_barang_detail')); ?>;
    var urlTrackingDataBarangExcel = <?php echo json_encode(isset($url_tracking_data_barang_excel) ? $url_tracking_data_barang_excel : site_url('Persediaan/excel_tracking_data_barang')); ?>;

    function trackingDataBarangFormatNumber(value) {
        var number = Number(value);
        if (!isFinite(number)) {
            number = 0;
        }
        return number.toLocaleString('id-ID', { maximumFractionDigits: 2 });
    }

    function trackingDataBarangEscape(value) {
        return $('<div>').text(value === null || typeof value === 'undefined' ? '' : String(value)).html();
    }

    function trackingDataBarangUpdateAttentionSummary(json) {
        var attentionCount = Number(json && json.attentionCount) || 0;
        var excludedCount = Number(json && json.excludedAttentionCount) || 0;
        var $banner = $('#tracking-data-barang-attention');
        if (attentionCount < 1) {
            $banner.addClass('d-none');
            return;
        }
        var message = attentionCount + ' kelompok barang memiliki sisa saldo minus. '
            + excludedCount + ' kelompok tanpa stok awal/pembelian yang tersedia disembunyikan dari ringkasan. '
            + 'Periksa transaksi secara manual.';
        $('#tracking-data-barang-attention-message').text(message);
        $banner.removeClass('d-none');
    }

    function trackingDataBarangBuildDetails(history) {
        var totals = history.totals || {};
        var html = '<div class="tracking-detail-layout"><div class="tracking-detail-spacer" aria-hidden="true"></div>';
        html += '<div class="tracking-detail-content p-2 bg-light border rounded">';
        html += '<table class="table table-sm table-bordered mb-0 tracking-detail-table"><thead class="thead-light"><tr>';
        html += '<th>Bagian</th><th>Tanggal</th><th>Referensi</th><th class="text-right">Jumlah</th><th class="text-right">Harga Satuan / HPP</th><th class="text-right">Nominal</th></tr></thead><tbody>';

        function appendEventRows(section, events, emptyMessage) {
            if (!events || !events.length) {
                html += '<tr><td>' + section + '</td><td colspan="5" class="text-muted">' + emptyMessage + '</td></tr>';
                return;
            }
            events.forEach(function(event) {
                html += '<tr><td>' + section + '</td><td>' + trackingDataBarangEscape(event.tanggal) + '</td>';
                html += '<td>' + trackingDataBarangEscape(event.referensi) + '</td>';
                html += '<td class="text-right">' + trackingDataBarangFormatNumber(event.jumlah) + '</td>';
                html += '<td class="text-right">' + trackingDataBarangFormatNumber(event.harga_satuan) + '</td>';
                html += '<td class="text-right">' + trackingDataBarangFormatNumber(event.nominal) + '</td></tr>';
            });
        }

        function appendTotalRow(label, quantity, amount, cssClass, unitPrice) {
            html += '<tr class="' + cssClass + '"><th colspan="3">' + label + '</th>';
            html += '<th class="text-right">' + trackingDataBarangFormatNumber(quantity) + '</th>';
            html += '<th class="text-right">' + (unitPrice === null || typeof unitPrice === 'undefined' ? '' : trackingDataBarangFormatNumber(unitPrice)) + '</th>';
            html += '<th class="text-right">' + (amount === null ? '' : trackingDataBarangFormatNumber(amount)) + '</th></tr>';
        }

        appendEventRows('Saldo Awal', history.saldo_awal, 'Tidak ada saldo awal.');
        appendTotalRow('Total Saldo Awal', totals.saldo_awal, totals.nilai_saldo_awal, 'table-info font-weight-bold');
        appendEventRows('Pembelian', history.pembelian, 'Tidak ada riwayat pembelian.');
        appendTotalRow('Total Pembelian', totals.total_beli, totals.nilai_beli, 'table-success font-weight-bold');
        appendEventRows('Penjualan', history.penjualan, 'Tidak ada riwayat penjualan.');
        appendTotalRow('Total Penjualan', totals.total_penjualan, totals.nilai_penjualan, 'table-secondary font-weight-bold');
        appendTotalRow('Saldo Akhir (SA + Pembelian - Penjualan)', totals.saldo_akhir, totals.nilai_saldo_akhir, 'table-warning font-weight-bold', totals.hpp_persediaan);
        html += '</tbody></table></div></div>';
        return html;
    }

    function trackingDataBarangBuildAllHistory(history, month) {
        var totals = history.totals || {};
        var events = history.seluruh_riwayat || [];
        var html = '<div class="p-2 bg-light border rounded">';
        html += '<p class="small mb-2">Periode pemeriksaan: <strong>' + trackingDataBarangEscape(month) + '</strong>. ';
        html += 'Transaksi di luar bulan terpilih membentuk saldo berjalan; hanya transaksi bertanggal bulan terpilih masuk ke total pembelian/penjualan periode ini.</p>';
        html += '<div class="small mb-2"><strong>Saldo awal:</strong> ' + trackingDataBarangFormatNumber(totals.saldo_awal)
            + ' &nbsp; <strong>Pembelian bulan ini:</strong> ' + trackingDataBarangFormatNumber(totals.total_beli)
            + ' &nbsp; <strong>Penjualan bulan ini:</strong> ' + trackingDataBarangFormatNumber(totals.total_penjualan)
            + ' &nbsp; <strong>Sisa saldo:</strong> ' + trackingDataBarangFormatNumber(totals.saldo_akhir) + '</div>';
        html += '<div class="table-responsive"><table class="table table-sm table-bordered mb-0"><thead class="thead-dark"><tr>';
        html += '<th>Tanggal</th><th>Bulan</th><th>Jenis</th><th>Referensi</th><th>Jumlah</th><th>Harga Satuan</th><th>Nominal</th><th>Cakupan</th></tr></thead><tbody>';
        if (!events.length) {
            html += '<tr><td colspan="8" class="text-muted">Tidak ada transaksi pembelian atau penjualan yang terhubung sampai akhir bulan terpilih.</td></tr>';
        } else {
            events.forEach(function(event) {
                var inSelectedMonth = event.dalam_bulan_terpilih === true;
                html += '<tr' + (inSelectedMonth ? ' class="table-warning"' : '') + '><td>' + trackingDataBarangEscape(event.tanggal) + '</td>';
                html += '<td>' + trackingDataBarangEscape(event.bulan) + '</td><td>' + trackingDataBarangEscape(event.jenis) + '</td>';
                html += '<td>' + trackingDataBarangEscape(event.referensi) + '</td>';
                html += '<td class="text-right">' + trackingDataBarangFormatNumber(event.jumlah) + '</td>';
                html += '<td class="text-right">' + trackingDataBarangFormatNumber(event.harga_satuan) + '</td>';
                html += '<td class="text-right">' + trackingDataBarangFormatNumber(event.nominal) + '</td>';
                html += '<td>' + (inSelectedMonth ? '<span class="badge badge-warning">Bulan terpilih</span>' : '<span class="badge badge-secondary">Saldo berjalan</span>') + '</td></tr>';
            });
        }
        html += '</tbody></table></div></div>';
        return html;
    }

    function loadTrackingDataBarangAttention() {
        var month = $('#bulan_persediaan').val() || '';
        var $table = $('#table-tracking-data-barang-attention');
        var $error = $('#tracking-data-barang-attention-error');
        $('#modal-tracking-data-barang-attention-title').text('Pengecekan Manual Saldo Minus - ' + month);
        $('#modal-tracking-data-barang-attention').modal('show');
        $error.addClass('d-none').text('');
        if ($.fn.DataTable.isDataTable($table)) {
            $table.DataTable().clear().destroy();
        }
        $table.find('tbody').empty();
        $.getJSON(urlTrackingDataBarangAttention, { bulan_persediaan: month })
            .done(function(json) {
                if (json && json.error) {
                    $error.text(json.error).removeClass('d-none');
                    return;
                }
                trackingDataBarangUpdateAttentionSummary(json || {});
                trackingDataBarangAttentionTable = $table.DataTable({
                    data: json && Array.isArray(json.data) ? json.data : [],
                    deferRender: true,
                    order: [[1, 'asc'], [2, 'asc'], [3, 'asc']],
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                    columns: [
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function() {
                                return '<button type="button" class="btn btn-xs btn-outline-danger btn-tracking-attention-detail">Riwayat</button>';
                            }
                        },
                        { data: 'nama_barang', render: function(value) { return trackingDataBarangEscape(value); } },
                        { data: 'satuan', render: function(value) { return trackingDataBarangEscape(value); } },
                        { data: 'hpp_persediaan', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                        { data: 'saldo_awal', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                        { data: 'total_beli', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                        { data: 'total_penjualan', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                        { data: 'saldo_akhir', className: 'text-right font-weight-bold text-danger', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                        { data: 'status_pengecekan', render: function(value) { return trackingDataBarangEscape(value); } }
                    ],
                    language: {
                        processing: 'Memuat daftar pengecekan...',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        search: 'Cari barang:',
                        paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' },
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ saldo minus',
                        infoEmpty: 'Tidak ada saldo minus',
                        emptyTable: 'Tidak ada saldo minus pada bulan ini'
                    }
                });
                setTimeout(function() {
                    if (trackingDataBarangAttentionTable) {
                        trackingDataBarangAttentionTable.columns.adjust();
                    }
                }, 100);
            })
            .fail(function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.error
                    ? xhr.responseJSON.error
                    : 'Daftar saldo minus gagal dimuat. Silakan coba kembali.';
                $error.text(message).removeClass('d-none');
            });
    }

    function initPersediaanTrackingTable() {
        var $table = $('#table-persediaan-tracking');
        if (!$table.length || !$.fn.DataTable) {
            return;
        }
        if ($.fn.DataTable.isDataTable($table)) {
            trackingDataBarangTable = $table.DataTable();
            return;
        }
        trackingDataBarangTable = $table.DataTable({
            processing: true,
            serverSide: true,
            deferRender: true,
            ordering: true,
            order: [[1, 'asc'], [2, 'asc'], [3, 'asc']],
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            ajax: {
                url: urlTrackingDataBarang,
                type: 'GET',
                data: function(request) {
                    request.bulan_persediaan = $('#bulan_persediaan').val() || '';
                },
                dataSrc: function(json) {
                    trackingDataBarangUpdateAttentionSummary(json || {});
                    if (json && json.error) {
                        $('#tracking-data-barang-error').text(json.error).removeClass('d-none');
                    } else {
                        $('#tracking-data-barang-error').addClass('d-none').text('');
                    }
                    return json && Array.isArray(json.data) ? json.data : [];
                },
                error: function(xhr) {
                    var message = xhr.responseJSON && xhr.responseJSON.error
                        ? xhr.responseJSON.error
                        : 'Data tracking tidak dapat dimuat. Silakan coba kembali.';
                    $('#tracking-data-barang-error').text(message).removeClass('d-none');
                }
            },
            columns: [
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        return '<button type="button" class="btn btn-xs btn-outline-primary btn-tracking-detail" aria-label="Tampilkan riwayat">Riwayat</button>';
                    }
                },
                { data: 'nama_barang', render: function(value) { return trackingDataBarangEscape(value); } },
                { data: 'satuan', render: function(value) { return trackingDataBarangEscape(value); } },
                { data: 'hpp_persediaan', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                { data: 'saldo_awal', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                { data: 'total_beli', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                { data: 'nilai_beli', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                { data: 'total_penjualan', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                { data: 'nilai_penjualan', className: 'text-right', render: function(value) { return trackingDataBarangFormatNumber(value); } },
                { data: 'saldo_akhir', className: 'text-right font-weight-bold', render: function(value) { return trackingDataBarangFormatNumber(value); } }
            ],
            footerCallback: function() {
                var totals = this.api().ajax.json();
                totals = totals && totals.totals ? totals.totals : {};
                $(this.api().column(4).footer()).text(trackingDataBarangFormatNumber(totals.saldo_awal));
                $(this.api().column(5).footer()).text(trackingDataBarangFormatNumber(totals.total_beli));
                $(this.api().column(9).footer()).text(trackingDataBarangFormatNumber(totals.saldo_akhir));
            },
            language: {
                processing: 'Memuat data tracking...',
                lengthMenu: 'Tampilkan _MENU_ barang',
                search: 'Cari nama barang:',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' },
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ barang',
                infoEmpty: 'Tidak ada data barang',
                infoFiltered: '(difilter dari _MAX_ barang)',
                emptyTable: 'Belum ada data barang persediaan'
            }
        });
        $table.find('tbody').on('click', '.btn-tracking-detail', function() {
            var $button = $(this);
            var row = trackingDataBarangTable.row($button.closest('tr'));
            if (row.child.isShown()) {
                row.child.hide();
                $button.text('Riwayat').removeClass('btn-primary').addClass('btn-outline-primary');
                return;
            }
            var item = row.data();
            row.child('<div class="p-2 text-muted">Memuat riwayat transaksi...</div>').show();
            $button.text('Tutup').removeClass('btn-outline-primary').addClass('btn-primary');
            $.getJSON(urlTrackingDataBarangDetail, {
                nama_barang: item.nama_barang,
                satuan: item.satuan,
                hpp_persediaan: item.hpp_persediaan,
                bulan_persediaan: $('#bulan_persediaan').val() || ''
            }).done(function(history) {
                row.child(trackingDataBarangBuildDetails(history)).show();
            }).fail(function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.error
                    ? xhr.responseJSON.error
                    : 'Riwayat transaksi gagal dimuat.';
                row.child('<div class="alert alert-warning mb-0">' + trackingDataBarangEscape(message) + '</div>').show();
            });
        });

        $('#btn-tracking-data-barang-attention').off('click').on('click', loadTrackingDataBarangAttention);
        $('#table-tracking-data-barang-attention tbody').off('click', '.btn-tracking-attention-detail').on('click', '.btn-tracking-attention-detail', function() {
            if (!trackingDataBarangAttentionTable) {
                return;
            }
            var $button = $(this);
            var row = trackingDataBarangAttentionTable.row($button.closest('tr'));
            if (row.child.isShown()) {
                row.child.hide();
                $button.text('Riwayat').removeClass('btn-danger').addClass('btn-outline-danger');
                return;
            }
            var item = row.data();
            row.child('<div class="p-2 text-muted">Memuat riwayat bulan terpilih...</div>').show();
            $button.text('Tutup').removeClass('btn-outline-danger').addClass('btn-danger');
            $.getJSON(urlTrackingDataBarangDetail, {
                nama_barang: item.nama_barang,
                satuan: item.satuan,
                hpp_persediaan: item.hpp_persediaan,
                bulan_persediaan: $('#bulan_persediaan').val() || '',
                all_months: '1'
            }).done(function(history) {
                row.child(trackingDataBarangBuildAllHistory(history, $('#bulan_persediaan').val() || '')).show();
            }).fail(function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.error
                    ? xhr.responseJSON.error
                    : 'Riwayat transaksi gagal dimuat.';
                row.child('<div class="alert alert-warning mb-0">' + trackingDataBarangEscape(message) + '</div>').show();
            });
        });
    }

    var urlRekapAjax = <?php echo json_encode(isset($url_rekap_ajax) ? $url_rekap_ajax : site_url('Persediaan/ajax_rekap_bulan')); ?>;
    var urlRekapAjaxServerside = <?php echo json_encode(isset($url_rekap_ajax_serverside) ? $url_rekap_ajax_serverside : site_url('Persediaan/ajax_rekap_bulan_serverside')); ?>;
    var urlRekapPenjualanPerUnit = <?php echo json_encode(site_url('Persediaan/ajax_rekap_penjualan_per_unit')); ?>;
    var urlRekapSyncStep = <?php echo json_encode(isset($url_rekap_sync_step) ? $url_rekap_sync_step : site_url('Persediaan/ajax_rekap_sync_step')); ?>;
    var urlRekapExcel = <?php echo json_encode(isset($url_rekap_excel) ? $url_rekap_excel : site_url('Persediaan/excel_rekap')); ?>;
    var urlRekapDetailProduksi = <?php echo json_encode(isset($url_rekap_detail_produksi) ? $url_rekap_detail_produksi : site_url('Persediaan/ajax_rekap_detail_produksi')); ?>;
    var urlRekapDetailProduksiServerside = <?php echo json_encode(isset($url_rekap_detail_produksi_serverside) ? $url_rekap_detail_produksi_serverside : site_url('Persediaan/ajax_rekap_detail_produksi_serverside')); ?>;
    var urlRekapDetailProduksiExcel = <?php echo json_encode(isset($url_rekap_detail_produksi_excel) ? $url_rekap_detail_produksi_excel : site_url('Persediaan/excel_rekap_detail_produksi')); ?>;
    var urlRekapDetailPecahSatuan = <?php echo json_encode(isset($url_rekap_detail_pecah_satuan) ? $url_rekap_detail_pecah_satuan : site_url('Persediaan/ajax_rekap_detail_pecah_satuan')); ?>;
    var urlRekapDetailPecahSatuanServerside = <?php echo json_encode(isset($url_rekap_detail_pecah_satuan_serverside) ? $url_rekap_detail_pecah_satuan_serverside : site_url('Persediaan/ajax_rekap_detail_pecah_satuan_serverside')); ?>;
    var urlRekapDetailPecahSatuanExcel = <?php echo json_encode(isset($url_rekap_detail_pecah_satuan_excel) ? $url_rekap_detail_pecah_satuan_excel : site_url('Persediaan/excel_rekap_detail_pecah_satuan')); ?>;
    var urlRekapDetailPembelianBarang = <?php echo json_encode(isset($url_rekap_detail_pembelian_barang) ? $url_rekap_detail_pembelian_barang : site_url('Persediaan/ajax_rekap_detail_pembelian_barang')); ?>;
    var urlRekapDetailPembelianBarangServerside = <?php echo json_encode(isset($url_rekap_detail_pembelian_barang_serverside) ? $url_rekap_detail_pembelian_barang_serverside : site_url('Persediaan/ajax_rekap_detail_pembelian_barang_serverside')); ?>;
    var urlRekapDetailPembelianBarangExcel = <?php echo json_encode(isset($url_rekap_detail_pembelian_barang_excel) ? $url_rekap_detail_pembelian_barang_excel : site_url('Persediaan/excel_rekap_detail_pembelian_barang')); ?>;
    var urlGenRekapPembelianBulanan = <?php echo json_encode(isset($url_gen_rekap_pembelian_bulanan) ? $url_gen_rekap_pembelian_bulanan : site_url('Persediaan/ajax_generate_rekap_pembelian_bulanan')); ?>;
    var urlGenRekapPembelianBulananExcel = <?php echo json_encode(isset($url_gen_rekap_pembelian_bulanan_excel) ? $url_gen_rekap_pembelian_bulanan_excel : site_url('Persediaan/excel_generate_rekap_pembelian_bulanan')); ?>;
    var urlGenRekapPembelianBarangTotal = <?php echo json_encode(site_url('Persediaan/ajax_generate_rekap_pembelian_barang_total')); ?>;
    var urlGenRekapPembelianBarangTotalExcel = <?php echo json_encode(site_url('Persediaan/excel_generate_rekap_pembelian_barang_total')); ?>;
    var urlRekapDetailPembelianJasa = <?php echo json_encode(isset($url_rekap_detail_pembelian_jasa) ? $url_rekap_detail_pembelian_jasa : site_url('Persediaan/ajax_rekap_detail_pembelian_jasa')); ?>;
    var urlRekapDetailPembelianJasaServerside = <?php echo json_encode(isset($url_rekap_detail_pembelian_jasa_serverside) ? $url_rekap_detail_pembelian_jasa_serverside : site_url('Persediaan/ajax_rekap_detail_pembelian_jasa_serverside')); ?>;
    var urlRekapDetailPembelianJasaExcel = <?php echo json_encode(isset($url_rekap_detail_pembelian_jasa_excel) ? $url_rekap_detail_pembelian_jasa_excel : site_url('Persediaan/excel_rekap_detail_pembelian_jasa')); ?>;
    var urlRekapDetailPenjualanBarang = <?php echo json_encode(isset($url_rekap_detail_penjualan_barang) ? $url_rekap_detail_penjualan_barang : site_url('Persediaan/ajax_rekap_detail_penjualan_barang')); ?>;
    var urlRekapDetailPenjualanBarangServerside = <?php echo json_encode(isset($url_rekap_detail_penjualan_barang_serverside) ? $url_rekap_detail_penjualan_barang_serverside : site_url('Persediaan/ajax_rekap_detail_penjualan_barang_serverside')); ?>;
    var urlRekapDetailPenjualanBarangExcel = <?php echo json_encode(isset($url_rekap_detail_penjualan_barang_excel) ? $url_rekap_detail_penjualan_barang_excel : site_url('Persediaan/excel_rekap_detail_penjualan_barang')); ?>;
    var urlRekapDetailPenjualanJasa = <?php echo json_encode(isset($url_rekap_detail_penjualan_jasa) ? $url_rekap_detail_penjualan_jasa : site_url('Persediaan/ajax_rekap_detail_penjualan_jasa')); ?>;
    var urlRekapDetailPenjualanJasaServerside = <?php echo json_encode(isset($url_rekap_detail_penjualan_jasa_serverside) ? $url_rekap_detail_penjualan_jasa_serverside : site_url('Persediaan/ajax_rekap_detail_penjualan_jasa_serverside')); ?>;
    var urlRekapDetailPenjualanJasaExcel = <?php echo json_encode(isset($url_rekap_detail_penjualan_jasa_excel) ? $url_rekap_detail_penjualan_jasa_excel : site_url('Persediaan/excel_rekap_detail_penjualan_jasa')); ?>;
    var rekapTotalSteps = <?php echo (int) (isset($rekap_total_steps) ? $rekap_total_steps : 21); ?>;
    var rekapLoading = false;
    var rekapRecalcRunning = false;
    var rekapPenjualanUnitLoaded = false;
    var rekapPenjualanUnitLoading = false;
    var rekapPenjualanUnitLoadedBulan = '';
    var rekapPenjualanUnitReloadPending = false;
    var genRekapPembelianBulananLoadedTahun = '';
    var genRekapPembelianBarangTotalLoadedBulan = '';
    /** Cegah load ganda saat rekalkulasi selesai lalu tab Rekap di-show programmatically. */
    var rekapSkipNextPanelLoad = false;

    function escapeHtmlRekap(s) {
        if (s == null) return '';
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function getBulanRekapAktif() {
        return $('#bulan_rekap').val() || '';
    }

    function loadRekapPenjualanPerUnit(force) {
        var bulan = getBulanRekapAktif();
        if (!bulan) {
            return;
        }
        if (rekapPenjualanUnitLoading) {
            if (force) {
                rekapPenjualanUnitReloadPending = true;
            }
            return;
        }
        if (!force && rekapPenjualanUnitLoaded && rekapPenjualanUnitLoadedBulan === bulan) {
            return;
        }

        rekapPenjualanUnitLoading = true;
        var $tbody = $('#table-rekap-penjualan-per-unit tbody');
        $('#rekap-penjualan-per-unit-status').text('Memuat data...');
        $tbody.html('<tr><td colspan="3" class="text-center"><i class="fas fa-spinner fa-spin"></i> Memuat...</td></tr>');

        var fd = new FormData();
        fd.append('bulan_persediaan', bulan);
        fetch(urlRekapPenjualanPerUnit, {
            method: 'POST',
            body: fd,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return parseJsonFetchResponse(r); })
        .then(function(res) {
            if (bulan !== getBulanRekapAktif()) {
                return;
            }
            if (!res.ok) {
                throw new Error(res.message || 'Gagal memuat rekap penjualan per unit');
            }
            var html = '';
            if (res.rows && res.rows.length) {
                res.rows.forEach(function(row) {
                    html += '<tr>'
                        + '<td>' + escapeHtmlRekap(row.unit) + '</td>'
                        + '<td>' + escapeHtmlRekap(row.kolom_persediaan) + '</td>'
                        + '<td class="text-right">' + escapeHtmlRekap(row.total_penjualan_tampil) + '</td>'
                        + '</tr>';
                });
            } else {
                html = '<tr><td colspan="3" class="text-center text-muted">'
                    + escapeHtmlRekap(res.message || 'Tidak ada data rekap untuk bulan ini')
                    + '</td></tr>';
            }
            $tbody.html(html);
            $('#rekap-penjualan-per-unit-grand-total').text(res.grand_total_tampil || '0,00');
            $('#rekap-penjualan-per-unit-status').text('Bulan: ' + bulan + ' — ' + (res.rows ? res.rows.length : 0) + ' unit');
            rekapPenjualanUnitLoaded = true;
            rekapPenjualanUnitLoadedBulan = bulan;
        })
        .catch(function(err) {
            if (bulan === getBulanRekapAktif()) {
                $tbody.html('<tr><td colspan="3" class="text-center text-danger">'
                    + escapeHtmlRekap(err && err.message ? err.message : 'Gagal memuat data')
                    + '</td></tr>');
                $('#rekap-penjualan-per-unit-status').text('');
                rekapPenjualanUnitLoaded = false;
            }
        })
        .finally(function() {
            rekapPenjualanUnitLoading = false;
            if (rekapPenjualanUnitReloadPending) {
                rekapPenjualanUnitReloadPending = false;
                loadRekapPenjualanPerUnit(true);
            } else if (bulan !== getBulanRekapAktif() && $('#rekap-panel-penjualan-per-unit').hasClass('active')) {
                loadRekapPenjualanPerUnit(true);
            }
        });
    }

    /**
     * Bersihkan sisa DataTable rekap (versi lama) tanpa menyentuh tabel persediaan tab Barang/Jasa.
     */
    function cleanupLegacyRekapDataTable() {
        var $table = $('#table-rekap');
        if (!$table.length || !$.fn.DataTable || !$.fn.DataTable.isDataTable($table)) {
            return;
        }
        try {
            $table.DataTable().destroy();
        } catch (e1) {
            try {
                $table.DataTable().clear().destroy();
            } catch (e2) { /* abaikan */ }
        }
        var $wrapper = $table.closest('.dataTables_wrapper');
        if ($wrapper.length) {
            $table.detach();
            $wrapper.before($table);
            $wrapper.remove();
        }
        $table.removeClass('dataTable no-footer');
    }

    function renderRekapTable(res) {
        cleanupLegacyRekapDataTable();
        res = res || {};

        var html = '';
        if (res.items && res.items.length) {
            res.items.forEach(function(it) {
                html += '<tr>'
                    + '<td>' + escapeHtmlRekap(it.nomor) + '</td>'
                    + '<td>' + escapeHtmlRekap(it.deskripsi) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(it.nominal_tampil) + '</td>'
                    + '</tr>';
            });
        } else {
            html = '<tr><td colspan="3" class="text-center">Tidak ada data rekap</td></tr>';
        }

        var $tbody = $('#table-rekap tbody');
        if ($tbody.length) {
            $tbody.html(html);
        }
        $('#rekap-total-detail').text(res.total_detail_tampil || '0');
        $('#rekap-status').text(res.bulan ? ('Bulan: ' + res.bulan) : '');
        setTimeout(adjustRekapScrollArea, 50);
    }

    function destroyRekapDataTable($table) {
        if ($table && $table.length && $.fn.DataTable && $.fn.DataTable.isDataTable($table)) {
            try {
                $table.DataTable().destroy();
            } catch (eDestroy) { /* abaikan */ }
        }
    }

    function initRekapSummaryDataTable() {
        var bulan = getBulanRekapAktif();
        var $table = $('#table-rekap');
        if (!$table.length || !$.fn.DataTable || !bulan) {
            return Promise.resolve();
        }
        destroyRekapDataTable($table);
        $table.find('tbody').empty();

        var dt = $table.DataTable({
            serverSide: true,
            processing: true,
            searching: true,
            ordering: true,
            paging: true,
            pageLength: 10,
            lengthChange: true,
            scrollX: true,
            scrollY: '320px',
            scrollCollapse: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: urlRekapAjaxServerside,
                type: 'POST',
                data: function(d) {
                    d.bulan_persediaan = bulan;
                }
            },
            columns: [
                { data: 'nomor', className: 'text-center', orderable: true },
                { data: 'deskripsi', className: '' , orderable: true },
                { data: 'nominal_tampil', className: 'text-right persediaan-col-money', orderable: true }
            ],
            order: [[0, 'asc']],
            language: {
                url: '<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/i18n/id.json',
                emptyTable: 'Tidak ada data rekap pada bulan terpilih',
                zeroRecords: 'Data tidak ditemukan'
            },
            drawCallback: function(settings) {
                var json = settings && settings.json ? settings.json : {};
                $('#rekap-total-detail').text(json.total_detail_tampil || '0');
                $('#rekap-status').text(json.bulan ? ('Bulan: ' + json.bulan) : '');
                setTimeout(adjustRekapScrollArea, 50);
            },
            initComplete: function() {
                $('#table-rekap').css('opacity', '1');
            }
        });
        return Promise.resolve(dt);
    }

    function loadRekapDataOnly() {
        if (rekapLoading) {
            return Promise.reject(new Error('Sedang memuat rekap'));
        }
        var bulan = getBulanRekapAktif();
        if (!bulan) {
            return Promise.resolve();
        }
        rekapLoading = true;
        $('#table-rekap').css('opacity', '0.5');
        return initRekapSummaryDataTable().finally(function() {
            rekapLoading = false;
            $('#table-rekap').css('opacity', '1');
        });
    }

    function tampilkanTabRekap() {
        savePersediaanMainTabKey('rekap');
        $('#tab-rekap').tab('show');
    }

    function initRekapProduksiDataTable() {
        var bulan = getBulanRekapAktif();
        var $table = $('#table-rekap-produksi');
        if (!$table.length || !$.fn.DataTable || !bulan) {
            return Promise.resolve();
        }
        destroyRekapDataTable($table);
        $table.find('tbody').empty();
        var dt = $table.DataTable({
            serverSide: true,
            processing: true,
            searching: true,
            ordering: true,
            paging: true,
            pageLength: 10,
            lengthChange: true,
            scrollX: true,
            scrollY: '360px',
            scrollCollapse: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: urlRekapDetailProduksiServerside,
                type: 'POST',
                data: function(d) {
                    d.bulan_persediaan = bulan;
                }
            },
            columns: [
                { data: 'no', className: 'text-center', orderable: true },
                { data: 'status_persediaan_html', className: 'text-center', orderable: false },
                { data: 'tgl', className: '', orderable: true },
                { data: 'nama_unit', className: '', orderable: true },
                { data: 'nama_barang', className: '', orderable: true },
                { data: 'jumlah_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'satuan', className: '', orderable: true },
                { data: 'harga_satuan_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'total_tampil', className: 'text-right persediaan-col-money', orderable: true }
            ],
            order: [[2, 'asc']],
            language: {
                url: '<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/i18n/id.json',
                emptyTable: 'Tidak ada data produksi pada bulan terpilih',
                zeroRecords: 'Data tidak ditemukan'
            },
            drawCallback: function(settings) {
                var json = settings && settings.json ? settings.json : {};
                $('#rekap-produksi-grand-total').text(json.grand_total_tampil || '0');
                $('#rekap-detail-produksi-status').text(json.bulan ? ('Bulan: ' + json.bulan + ' — ' + (json.recordsFiltered || 0) + ' baris') : '');
                setTimeout(adjustRekapScrollArea, 50);
            },
            initComplete: function() {
                $('#rekap-detail-produksi-status').text('Bulan: ' + bulan);
            }
        });
        return Promise.resolve(dt);
    }

    function initRekapPecahSatuanDataTable() {
        var bulan = getBulanRekapAktif();
        var $table = $('#table-rekap-pecah-satuan');
        if (!$table.length || !$.fn.DataTable || !bulan) {
            return Promise.resolve();
        }
        destroyRekapDataTable($table);
        $table.find('tbody').empty();
        var dt = $table.DataTable({
            serverSide: true,
            processing: true,
            searching: true,
            ordering: true,
            paging: true,
            pageLength: 10,
            lengthChange: true,
            scrollX: true,
            scrollY: '360px',
            scrollCollapse: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: urlRekapDetailPecahSatuanServerside,
                type: 'POST',
                data: function(d) {
                    d.bulan_persediaan = bulan;
                }
            },
            columns: [
                { data: 'no', className: 'text-center', orderable: true },
                { data: 'tgl', className: '', orderable: true },
                { data: 'spop', className: '', orderable: true },
                { data: 'uraian', className: '', orderable: true },
                { data: 'jumlah_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'satuan', className: '', orderable: true },
                { data: 'harga_satuan_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'total_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'nama_barang_baru', className: '', orderable: true },
                { data: 'satuan_barang_baru', className: '', orderable: true },
                { data: 'harga_satuan_barang_baru_tampil', className: 'text-right persediaan-col-money', orderable: true }
            ],
            order: [[1, 'asc']],
            language: {
                url: '<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/i18n/id.json',
                emptyTable: 'Tidak ada data pecah satuan pada bulan terpilih',
                zeroRecords: 'Data tidak ditemukan'
            },
            drawCallback: function(settings) {
                var json = settings && settings.json ? settings.json : {};
                $('#rekap-pecah-satuan-grand-total').text(json.grand_total_tampil || '0');
                $('#rekap-detail-pecah-satuan-status').text(json.bulan ? ('Bulan: ' + json.bulan + ' — ' + (json.recordsFiltered || 0) + ' baris') : '');
                setTimeout(adjustRekapScrollArea, 50);
            },
            initComplete: function() {
                $('#rekap-detail-pecah-satuan-status').text('Bulan: ' + bulan);
            }
        });
        return Promise.resolve(dt);
    }

    function initRekapPembelianBarangDataTable() {
        var bulan = getBulanRekapAktif();
        var $table = $('#table-rekap-pembelian-barang');
        if (!$table.length || !$.fn.DataTable || !bulan) {
            return Promise.resolve();
        }
        destroyRekapDataTable($table);
        $table.find('tbody').empty();
        var dt = $table.DataTable({
            serverSide: true,
            processing: true,
            searching: true,
            ordering: true,
            paging: true,
            pageLength: 10,
            lengthChange: true,
            scrollX: true,
            scrollY: '360px',
            scrollCollapse: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: urlRekapDetailPembelianBarangServerside,
                type: 'POST',
                data: function(d) {
                    d.bulan_persediaan = bulan;
                }
            },
            columns: [
                { data: 'no', className: 'text-center', orderable: true },
                { data: 'tgl', className: '', orderable: true },
                { data: 'spop', className: '', orderable: true },
                { data: 'uraian', className: '', orderable: true },
                { data: 'jumlah_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'satuan', className: '', orderable: true },
                { data: 'harga_satuan_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'total_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'supplier_nama', className: '', orderable: true },
                { data: 'konsumen', className: '', orderable: true }
            ],
            order: [[1, 'asc']],
            language: {
                url: '<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/i18n/id.json',
                emptyTable: 'Tidak ada data pembelian barang pada bulan terpilih',
                zeroRecords: 'Data tidak ditemukan'
            },
            drawCallback: function(settings) {
                var json = settings && settings.json ? settings.json : {};
                $('#rekap-pembelian-barang-grand-total').text(json.grand_total_tampil || '0');
                $('#rekap-detail-pembelian-barang-status').text(json.bulan ? ('Bulan: ' + json.bulan + ' — ' + (json.recordsFiltered || 0) + ' baris') : '');
                setTimeout(adjustRekapScrollArea, 50);
            },
            initComplete: function() {
                $('#rekap-detail-pembelian-barang-status').text('Bulan: ' + bulan);
            }
        });
        return Promise.resolve(dt);
    }

    function initGenerateRekapPembelianBulanan(force) {
        var tahun = String($('#gen_tahun_persediaan').val() || '').trim();
        var $table = $('#table-gen-rekap-pembelian-bulanan');
        if (!$table.length || !$.fn.DataTable || !tahun) {
            return;
        }
        if (!userCanGeneratePersediaan) {
            $('#gen-rekap-pembelian-bulanan-status').text('Akses ditolak.');
            return;
        }
        if (!force && genRekapPembelianBulananLoadedTahun === tahun && $.fn.DataTable.isDataTable($table)) {
            return;
        }

        destroyRekapDataTable($table);
        $table.find('tbody').empty();
        $('#gen-rekap-pembelian-bulanan-tahun').text('(' + tahun + ')');
        $('#gen-rekap-pembelian-bulanan-status').text('Memuat rekonsiliasi...');
        $('#gen-rekap-pembelian-bulanan-wrap tfoot td[id^="gen-rekap-pembelian-bulanan-grand-"]').text('0');

        $table.DataTable({
            processing: true,
            searching: false,
            ordering: true,
            paging: false,
            info: false,
            lengthChange: false,
            scrollX: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: urlGenRekapPembelianBulanan,
                type: 'POST',
                data: function(d) {
                    d.tahun = tahun;
                },
                dataSrc: function(json) {
                    if (tahun !== String($('#gen_tahun_persediaan').val() || '').trim()) {
                        return [];
                    }
                    if (!json || !json.ok) {
                        $('#gen-rekap-pembelian-bulanan-status').text(
                            json && json.message ? json.message : 'Gagal memuat rekonsiliasi pembelian.'
                        );
                        genRekapPembelianBulananLoadedTahun = '';
                        return [];
                    }
                    $('#gen-rekap-pembelian-bulanan-grand-jumlah-pembelian').text(json.grand_total_jumlah_pembelian_tampil || '0');
                    $('#gen-rekap-pembelian-bulanan-grand-jumlah-persediaan').text(json.grand_total_jumlah_persediaan_tampil || '0');
                    $('#gen-rekap-pembelian-bulanan-grand-selisih-jumlah').text(json.grand_selisih_jumlah_tampil || '0');
                    $('#gen-rekap-pembelian-bulanan-grand-nominal-pembelian').text(json.grand_total_nominal_pembelian_tampil || '0');
                    $('#gen-rekap-pembelian-bulanan-grand-nominal-persediaan').text(json.grand_total_nominal_persediaan_tampil || '0');
                    $('#gen-rekap-pembelian-bulanan-grand-selisih-nominal').text(json.grand_selisih_nominal_tampil || '0');
                    $('#gen-rekap-pembelian-bulanan-status').text(
                        'Tahun ' + json.tahun + ' — ' + (json.data ? json.data.length : 0) + ' bulan'
                    );
                    genRekapPembelianBulananLoadedTahun = tahun;
                    return json.data || [];
                },
                error: function(xhr) {
                    if (tahun !== String($('#gen_tahun_persediaan').val() || '').trim()) {
                        return;
                    }
                    var response = xhr && xhr.responseJSON ? xhr.responseJSON : {};
                    $('#gen-rekap-pembelian-bulanan-status').text(
                        response.message || 'Gagal menghubungi server untuk memuat rekonsiliasi pembelian.'
                    );
                    genRekapPembelianBulananLoadedTahun = '';
                }
            },
            columns: [
                { data: 'bulan_tahun', className: '', orderable: true },
                { data: 'bulan_ke', className: 'text-center', orderable: true },
                { data: 'total_jumlah_pembelian_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'total_jumlah_persediaan_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'selisih_jumlah_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'total_nominal_pembelian_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'total_nominal_persediaan_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'selisih_nominal_tampil', className: 'text-right persediaan-col-money', orderable: true }
            ],
            order: [[0, 'asc']],
            language: {
                url: '<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/i18n/id.json',
                emptyTable: 'Data rekonsiliasi tidak ditemukan',
                zeroRecords: 'Data tidak ditemukan',
                processing: 'Memuat...'
            },
            drawCallback: function() {
                setTimeout(adjustRekapScrollArea, 50);
            }
        });
    }

    function initGenerateRekapPembelianBarangTotal(force) {
        var bulan = getBulanTargetGenerate();
        var $table = $('#table-gen-rekap-pembelian-barang-total');
        if (!$table.length || !$.fn.DataTable || !/^\d{4}-(0[1-9]|1[0-2])$/.test(bulan)) {
            return;
        }
        if (!userCanGeneratePersediaan) {
            $('#gen-rekap-pembelian-barang-total-status').text('Akses ditolak.');
            return;
        }
        if (!force && genRekapPembelianBarangTotalLoadedBulan === bulan && $.fn.DataTable.isDataTable($table)) {
            return;
        }

        destroyRekapDataTable($table);
        $table.find('tbody').empty();
        $('#gen-rekap-pembelian-barang-total-periode').text('(' + bulan + ')');
        $('#gen-rekap-pembelian-barang-total-status').text('Memuat total ' + bulan + '...');
        genRekapPembelianBarangTotalLoadedBulan = bulan;

        $table.DataTable({
            processing: true,
            searching: false,
            ordering: false,
            paging: false,
            info: false,
            lengthChange: false,
            scrollX: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: urlGenRekapPembelianBarangTotal,
                type: 'POST',
                data: function(d) {
                    d.bulan = bulan;
                },
                dataSrc: function(json) {
                    if (bulan !== getBulanTargetGenerate()) {
                        return [];
                    }
                    if (!json || !json.ok) {
                        $('#gen-rekap-pembelian-barang-total-status').text(
                            json && json.message ? json.message : 'Gagal memuat total rekonsiliasi.'
                        );
                        genRekapPembelianBarangTotalLoadedBulan = '';
                        return [];
                    }
                    $('#gen-rekap-pembelian-barang-total-status').text(json.periode || '');
                    genRekapPembelianBarangTotalLoadedBulan = bulan;
                    return json.data || [];
                },
                error: function(xhr) {
                    if (bulan !== getBulanTargetGenerate()) {
                        return;
                    }
                    var response = xhr && xhr.responseJSON ? xhr.responseJSON : {};
                    $('#gen-rekap-pembelian-barang-total-status').text(
                        response.message || 'Gagal menghubungi server untuk memuat total rekonsiliasi.'
                    );
                    genRekapPembelianBarangTotalLoadedBulan = '';
                }
            },
            columns: [
                { data: 'periode', className: '', orderable: false },
                { data: 'total_jumlah_pembelian_tampil', className: 'text-right persediaan-col-money', orderable: false },
                { data: 'total_jumlah_persediaan_tampil', className: 'text-right persediaan-col-money', orderable: false },
                { data: 'selisih_jumlah_tampil', className: 'text-right persediaan-col-money', orderable: false },
                { data: 'total_nominal_pembelian_tampil', className: 'text-right persediaan-col-money', orderable: false },
                { data: 'total_nominal_persediaan_tampil', className: 'text-right persediaan-col-money', orderable: false },
                { data: 'selisih_nominal_tampil', className: 'text-right persediaan-col-money', orderable: false }
            ],
            language: {
                url: '<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/i18n/id.json',
                emptyTable: 'Data total rekonsiliasi tidak ditemukan',
                zeroRecords: 'Data tidak ditemukan',
                processing: 'Memuat...'
            },
            drawCallback: function() {
                setTimeout(adjustRekapScrollArea, 50);
            }
        });
    }

    function initRekapPembelianJasaDataTable() {
        var bulan = getBulanRekapAktif();
        var $table = $('#table-rekap-pembelian-jasa');
        if (!$table.length || !$.fn.DataTable || !bulan) {
            return Promise.resolve();
        }
        destroyRekapDataTable($table);
        $table.find('tbody').empty();
        var dt = $table.DataTable({
            serverSide: true,
            processing: true,
            searching: true,
            ordering: true,
            paging: true,
            pageLength: 10,
            lengthChange: true,
            scrollX: true,
            scrollY: '360px',
            scrollCollapse: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: urlRekapDetailPembelianJasaServerside,
                type: 'POST',
                data: function(d) {
                    d.bulan_persediaan = bulan;
                }
            },
            columns: [
                { data: 'no', className: 'text-center', orderable: true },
                { data: 'tgl', className: '', orderable: true },
                { data: 'spop', className: '', orderable: true },
                { data: 'uraian', className: '', orderable: true },
                { data: 'jumlah_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'satuan', className: '', orderable: true },
                { data: 'harga_satuan_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'total_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'supplier_nama', className: '', orderable: true },
                { data: 'konsumen', className: '', orderable: true }
            ],
            order: [[1, 'asc']],
            language: {
                url: '<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/i18n/id.json',
                emptyTable: 'Tidak ada data pembelian jasa pada bulan terpilih',
                zeroRecords: 'Data tidak ditemukan'
            },
            drawCallback: function(settings) {
                var json = settings && settings.json ? settings.json : {};
                $('#rekap-pembelian-jasa-grand-total').text(json.grand_total_tampil || '0');
                $('#rekap-detail-pembelian-jasa-status').text(json.bulan ? ('Bulan: ' + json.bulan + ' — ' + (json.recordsFiltered || 0) + ' baris') : '');
                setTimeout(adjustRekapScrollArea, 50);
            },
            initComplete: function() {
                $('#rekap-detail-pembelian-jasa-status').text('Bulan: ' + bulan);
            }
        });
        return Promise.resolve(dt);
    }

    function initRekapPenjualanBarangDataTable() {
        var bulan = getBulanRekapAktif();
        var $table = $('#table-rekap-penjualan-barang');
        if (!$table.length || !$.fn.DataTable || !bulan) {
            return Promise.resolve();
        }
        destroyRekapDataTable($table);
        $table.find('tbody').empty();
        var dt = $table.DataTable({
            serverSide: true,
            processing: true,
            searching: true,
            ordering: true,
            paging: true,
            pageLength: 10,
            lengthChange: true,
            scrollX: true,
            scrollY: '360px',
            scrollCollapse: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: urlRekapDetailPenjualanBarangServerside,
                type: 'POST',
                data: function(d) {
                    d.bulan_persediaan = bulan;
                }
            },
            columns: [
                { data: 'no', className: 'text-center', orderable: true },
                { data: 'tgl', className: '', orderable: true },
                { data: 'nmrkirim', className: '', orderable: true },
                { data: 'nama_barang', className: '', orderable: true },
                { data: 'konsumen_nama', className: '', orderable: true },
                { data: 'jumlah_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'satuan', className: '', orderable: true },
                { data: 'harga_satuan_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'total_tampil', className: 'text-right persediaan-col-money', orderable: true }
            ],
            order: [[1, 'asc']],
            language: {
                url: '<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/i18n/id.json',
                emptyTable: 'Tidak ada data penjualan barang pada bulan terpilih',
                zeroRecords: 'Data tidak ditemukan'
            },
            drawCallback: function(settings) {
                var json = settings && settings.json ? settings.json : {};
                $('#rekap-penjualan-barang-grand-total').text(json.grand_total_tampil || '0');
                $('#rekap-detail-penjualan-barang-status').text(json.bulan ? ('Bulan: ' + json.bulan + ' — ' + (json.recordsFiltered || 0) + ' baris') : '');
                setTimeout(adjustRekapScrollArea, 50);
            },
            initComplete: function() {
                $('#rekap-detail-penjualan-barang-status').text('Bulan: ' + bulan);
            }
        });
        return Promise.resolve(dt);
    }

    function initRekapPenjualanJasaDataTable() {
        var bulan = getBulanRekapAktif();
        var $table = $('#table-rekap-penjualan-jasa');
        if (!$table.length || !$.fn.DataTable || !bulan) {
            return Promise.resolve();
        }
        destroyRekapDataTable($table);
        $table.find('tbody').empty();
        var dt = $table.DataTable({
            serverSide: true,
            processing: true,
            searching: true,
            ordering: true,
            paging: true,
            pageLength: 10,
            lengthChange: true,
            scrollX: true,
            scrollY: '360px',
            scrollCollapse: true,
            autoWidth: false,
            destroy: true,
            ajax: {
                url: urlRekapDetailPenjualanJasaServerside,
                type: 'POST',
                data: function(d) {
                    d.bulan_persediaan = bulan;
                }
            },
            columns: [
                { data: 'no', className: 'text-center', orderable: true },
                { data: 'tgl', className: '', orderable: true },
                { data: 'nmrkirim', className: '', orderable: true },
                { data: 'nama_barang', className: '', orderable: true },
                { data: 'konsumen_nama', className: '', orderable: true },
                { data: 'jumlah_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'satuan', className: '', orderable: true },
                { data: 'harga_satuan_tampil', className: 'text-right persediaan-col-money', orderable: true },
                { data: 'total_tampil', className: 'text-right persediaan-col-money', orderable: true }
            ],
            order: [[1, 'asc']],
            language: {
                url: '<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/i18n/id.json',
                emptyTable: 'Tidak ada data penjualan jasa pada bulan terpilih',
                zeroRecords: 'Data tidak ditemukan'
            },
            drawCallback: function(settings) {
                var json = settings && settings.json ? settings.json : {};
                $('#rekap-penjualan-jasa-grand-total').text(json.grand_total_tampil || '0');
                $('#rekap-detail-penjualan-jasa-status').text(json.bulan ? ('Bulan: ' + json.bulan + ' — ' + (json.recordsFiltered || 0) + ' baris') : '');
                setTimeout(adjustRekapScrollArea, 50);
            },
            initComplete: function() {
                $('#rekap-detail-penjualan-jasa-status').text('Bulan: ' + bulan);
            }
        });
        return Promise.resolve(dt);
    }

    var rekapDetailCfg = {
        produksi: {
            url: urlRekapDetailProduksiServerside,
            tableId: '#table-rekap-produksi',
            statusId: '#rekap-detail-produksi-status',
            grandTotalId: '#rekap-produksi-grand-total',
            buildRow: function(r) {
                return '<tr>'
                    + '<td>' + escapeHtmlRekap(r.no) + '</td>'
                    + '<td class="text-center">' + (r.status_persediaan_html || escapeHtmlRekap(r.status_persediaan || '')) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.tgl) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.nama_unit) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.nama_barang) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.jumlah_tampil) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.satuan) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.harga_satuan_tampil) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.total_tampil) + '</td>'
                    + '</tr>';
            }
        },
        'pecah-satuan': {
            url: urlRekapDetailPecahSatuanServerside,
            tableId: '#table-rekap-pecah-satuan',
            statusId: '#rekap-detail-pecah-satuan-status',
            grandTotalId: '#rekap-pecah-satuan-grand-total',
            buildRow: function(r) {
                return '<tr>'
                    + '<td>' + escapeHtmlRekap(r.no) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.tgl) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.spop) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.uraian) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.jumlah_tampil) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.satuan) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.harga_satuan_tampil) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.total_tampil) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.nama_barang_baru) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.satuan_barang_baru) + '</td>'
                        + '<td class="text-right">' + escapeHtmlRekap(r.harga_satuan_barang_baru_tampil || r.harga_satuan_barang_baru) + '</td>'
                    + '</tr>';
            }
        },
        'pembelian-barang': {
                    url: urlRekapDetailPembelianBarangServerside,
            tableId: '#table-rekap-pembelian-barang',
            statusId: '#rekap-detail-pembelian-barang-status',
            grandTotalId: '#rekap-pembelian-barang-grand-total',
            buildRow: function(r) {
                return '<tr>'
                    + '<td>' + escapeHtmlRekap(r.no) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.tgl) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.spop) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.uraian) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.jumlah_tampil) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.satuan) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.harga_satuan_tampil) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.total_tampil) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.supplier_nama) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.konsumen) + '</td>'
                    + '</tr>';
            }
        },
        'pembelian-jasa': {
            url: urlRekapDetailPembelianJasaServerside,
            tableId: '#table-rekap-pembelian-jasa',
            statusId: '#rekap-detail-pembelian-jasa-status',
            grandTotalId: '#rekap-pembelian-jasa-grand-total',
            buildRow: function(r) {
                return '<tr>'
                    + '<td>' + escapeHtmlRekap(r.no) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.tgl) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.spop) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.uraian) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.jumlah_tampil) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.satuan) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.harga_satuan_tampil) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.total_tampil) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.supplier_nama) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.konsumen) + '</td>'
                    + '</tr>';
            }
        },
        'penjualan-barang': {
            url: urlRekapDetailPenjualanBarangServerside,
            tableId: '#table-rekap-penjualan-barang',
            statusId: '#rekap-detail-penjualan-barang-status',
            grandTotalId: '#rekap-penjualan-barang-grand-total',
            buildRow: function(r) {
                return '<tr>'
                    + '<td>' + escapeHtmlRekap(r.no) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.tgl) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.nmrkirim) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.nama_barang) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.konsumen_nama) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.jumlah_tampil) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.satuan) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.harga_satuan_tampil) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.total_tampil) + '</td>'
                    + '</tr>';
            }
        },
        'penjualan-jasa': {
            url: urlRekapDetailPenjualanJasaServerside,
            tableId: '#table-rekap-penjualan-jasa',
            statusId: '#rekap-detail-penjualan-jasa-status',
            grandTotalId: '#rekap-penjualan-jasa-grand-total',
            buildRow: function(r) {
                return '<tr>'
                    + '<td>' + escapeHtmlRekap(r.no) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.tgl) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.nmrkirim) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.nama_barang) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.konsumen_nama) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.jumlah_tampil) + '</td>'
                    + '<td>' + escapeHtmlRekap(r.satuan) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.harga_satuan_tampil) + '</td>'
                    + '<td class="text-right">' + escapeHtmlRekap(r.total_tampil) + '</td>'
                    + '</tr>';
            }
        }
    };

    var rekapDetailLoaded = {};
    var rekapDetailLoading = {};

    function resetRekapDetailState() {
        Object.keys(rekapDetailCfg).forEach(function(type) {
            rekapDetailLoaded[type] = false;
            rekapDetailLoading[type] = false;
        });
    }
    resetRekapDetailState();

    function loadRekapDetail(type) {
        var cfg = rekapDetailCfg[type];
        if (!cfg) { return; }
        if (rekapDetailLoading[type]) { return; }
        var bulan = getBulanRekapAktif();
        if (!bulan) { return; }

        if (type === 'produksi' || type === 'pecah-satuan' || type === 'pembelian-barang' || type === 'pembelian-jasa' || type === 'penjualan-barang' || type === 'penjualan-jasa') {
            rekapDetailLoading[type] = true;
            $(cfg.statusId).text('Memuat data...');
            var initPromise;
            if (type === 'produksi') {
                initPromise = initRekapProduksiDataTable();
            } else if (type === 'pecah-satuan') {
                initPromise = initRekapPecahSatuanDataTable();
            } else if (type === 'pembelian-barang') {
                initPromise = initRekapPembelianBarangDataTable();
            } else if (type === 'pembelian-jasa') {
                initPromise = initRekapPembelianJasaDataTable();
            } else if (type === 'penjualan-barang') {
                initPromise = initRekapPenjualanBarangDataTable();
            } else {
                initPromise = initRekapPenjualanJasaDataTable();
            }
            initPromise
                .then(function() {
                    rekapDetailLoaded[type] = true;
                })
                .catch(function(err) {
                    $(cfg.statusId).text('');
                    $(cfg.tableId + ' tbody').html('<tr><td colspan="20" class="text-center text-danger">' + escapeHtmlRekap(err && err.message ? err.message : 'Gagal memuat data') + '</td></tr>');
                    rekapDetailLoaded[type] = false;
                })
                .finally(function() {
                    rekapDetailLoading[type] = false;
                });
            return;
        }

        rekapDetailLoading[type] = true;
        var $status = $(cfg.statusId);
        var $tbody = $(cfg.tableId + ' tbody');
        $status.text('Memuat data...');
        $tbody.html('<tr><td colspan="20" class="text-center"><i class="fas fa-spinner fa-spin"></i> Memuat...</td></tr>');

        var fd = new FormData();
        fd.append('bulan_persediaan', bulan);

        fetch(cfg.url, {
            method: 'POST', body: fd, credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return parseJsonFetchResponse(r); })
        .then(function(res) {
            if (!res.ok) { throw new Error(res.message || 'Gagal memuat data'); }
            var html = '';
            if (res.rows && res.rows.length) {
                res.rows.forEach(function(r) { html += cfg.buildRow(r); });
            } else {
                html = '<tr><td colspan="20" class="text-center text-muted">Tidak ada data untuk bulan ini</td></tr>';
            }
            $tbody.html(html);
            $(cfg.grandTotalId).text(res.grand_total_tampil || '0');
            $status.text('Bulan: ' + bulan + ' — ' + (res.rows ? res.rows.length : 0) + ' baris');
            rekapDetailLoaded[type] = true;
        })
        .catch(function(err) {
            $tbody.html('<tr><td colspan="20" class="text-center text-danger">' + escapeHtmlRekap(err && err.message ? err.message : 'Gagal memuat data') + '</td></tr>');
            $status.text('');
            rekapDetailLoaded[type] = false;
        })
        .finally(function() {
            rekapDetailLoading[type] = false;
        });
    }

    function getActiveRekapSubTabType() {
        var href = $('#rekap-subtabs .nav-link.active').attr('href') || '';
        var map = {
            '#rekap-panel-produksi': 'produksi',
            '#rekap-panel-pecah-satuan': 'pecah-satuan',
            '#rekap-panel-pembelian-barang': 'pembelian-barang',
            '#rekap-panel-pembelian-jasa': 'pembelian-jasa',
            '#rekap-panel-penjualan-barang': 'penjualan-barang',
            '#rekap-panel-penjualan-jasa': 'penjualan-jasa'
        };
        return map[href] || null;
    }

    $('#rekap-subtabs a[data-toggle="pill"]').on('shown.bs.tab', function(e) {
        var href = $(e.target).attr('href') || '';
        if (href === '#rekap-panel-penjualan-per-unit') {
            loadRekapPenjualanPerUnit(false);
            return;
        }
        var map = {
            '#rekap-panel-produksi': 'produksi',
            '#rekap-panel-pecah-satuan': 'pecah-satuan',
            '#rekap-panel-pembelian-barang': 'pembelian-barang',
            '#rekap-panel-pembelian-jasa': 'pembelian-jasa',
            '#rekap-panel-penjualan-barang': 'penjualan-barang',
            '#rekap-panel-penjualan-jasa': 'penjualan-jasa'
        };
        var type = map[href];
        if (type && !rekapDetailLoaded[type]) {
            loadRekapDetail(type);
        }
    });

    function updateSwalRekapProgress(step, total, label, pct) {
        var bar = document.getElementById('swal-rekap-progress');
        if (bar) {
            bar.style.width = pct + '%';
        }
        var stepEl = document.getElementById('swal-rekap-step-label');
        if (stepEl) {
            stepEl.textContent = 'Langkah ' + step + ' / ' + total + ' — ' + label;
        }
    }

    function appendSwalRekapLog(htmlLine, isCurrent) {
        var log = document.getElementById('swal-rekap-log');
        if (!log) {
            return;
        }
        var prev = log.querySelector('.rekap-log-run');
        if (prev) {
            prev.classList.remove('rekap-log-run');
            prev.classList.add('rekap-log-ok');
        }
        var div = document.createElement('div');
        div.className = isCurrent ? 'rekap-log-run' : 'rekap-log-ok';
        div.innerHTML = htmlLine;
        log.appendChild(div);
        log.scrollTop = log.scrollHeight;
    }

    function tampilkanSwalRekapProgress(bulan) {
        Swal.fire({
            title: 'Rekalkulasi Rekap',
            html: '<p style="margin:0 0 8px;font-size:14px;">Bulan: <strong>' + escapeHtmlRekap(bulan) + '</strong></p>'
                + '<p id="swal-rekap-step-label" style="margin:0 0 8px;font-size:13px;color:#333;">Memulai...</p>'
                + '<div style="height:12px;background:#e9ecef;border-radius:6px;overflow:hidden;">'
                + '<div id="swal-rekap-progress"></div></div>'
                + '<div id="swal-rekap-log"></div>',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false
        });
    }

    function jalankanRekapSyncStep(bulan, step) {
        var formData = new FormData();
        formData.append('bulan_persediaan', bulan);
        formData.append('step', String(step));

        return fetch(urlRekapSyncStep, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function(r) { return parseJsonFetchResponse(r); });
    }

    /**
     * Rekalkulasi per record + SweetAlert progress.
     * opts: { showTabAfter, submitFormAfter, onComplete }
     */
    function runRekapRecalcWithSwal(opts) {
        opts = opts || {};
        if (rekapRecalcRunning) {
            return Promise.reject(new Error('Rekalkulasi sedang berjalan'));
        }

        var bulan = getBulanRekapAktif();
        if (!bulan) {
            return Promise.reject(new Error('Bulan belum dipilih di tab Rekap'));
        }

        if (typeof Swal === 'undefined') {
            return Promise.reject(new Error('SweetAlert tidak tersedia'));
        }

        rekapRecalcRunning = true;
        tampilkanSwalRekapProgress(bulan);

        var chain = Promise.resolve();
        for (var s = 1; s <= rekapTotalSteps; s++) {
            (function(stepNum) {
                chain = chain.then(function() {
                    return jalankanRekapSyncStep(bulan, stepNum).then(function(res) {
                        if (!res.ok) {
                            throw new Error(res.message || 'Gagal langkah ' + stepNum);
                        }
                        var pct = Math.round((stepNum / rekapTotalSteps) * 100);
                        updateSwalRekapProgress(
                            res.step,
                            res.total_steps || rekapTotalSteps,
                            res.nama_rekap || '',
                            pct
                        );
                        appendSwalRekapLog(
                            escapeHtmlRekap(res.step) + '. ' + escapeHtmlRekap(res.nama_rekap)
                            + ' — ' + escapeHtmlRekap(res.nominal_tampil)
                            + ' <small>(' + escapeHtmlRekap(res.aksi) + ')</small>',
                            true
                        );
                        return res;
                    });
                });
            })(s);
        }

        return chain
        .then(function() {
            return new Promise(function(resolve, reject) {
                Swal.close();
                rekapSkipNextPanelLoad = true;
                if (opts.showTabAfter !== false) {
                    tampilkanTabRekap();
                }
                /* Tunggu tab/rekap DOM siap setelah SweetAlert ditutup (cegah parentNode null). */
                window.setTimeout(function() {
                    loadRekapDataOnly().then(resolve).catch(reject);
                }, 120);
            });
        })
        .then(function(res) {
            if (opts.submitFormAfter) {
                savePersediaanMainTabKey('rekap');
                savePersediaanBulanRekap(getBulanRekapAktif());
                $('#form-persediaan-bulan').submit();
            } else {
                Swal.fire({
                    icon: 'success',
                    title: 'Rekalkulasi Selesai',
                    text: 'Data rekap bulan ' + bulan + ' telah diperbarui (' + rekapTotalSteps + ' record).',
                    timer: 2200,
                    showConfirmButton: false
                });
            }
            if (typeof opts.onComplete === 'function') {
                opts.onComplete(res);
            }
            return res;
        })
        .catch(function(err) {
            var msg = err && err.message ? err.message : String(err);
            if (/parentNode/i.test(msg)) {
                msg = 'Gagal memuat tampilan rekap setelah rekalkulasi. Silakan buka tab Rekap sekali lagi atau refresh halaman.';
            }
            Swal.fire({
                icon: 'error',
                title: 'Rekalkulasi Gagal',
                text: msg
            });
            throw err;
        })
        .finally(function() {
            rekapRecalcRunning = false;
            rekapSkipNextPanelLoad = false;
        });
    }

    var excelProgressTimer = null;

    function parseExcelFilename(disposition) {
        if (!disposition) {
            return 'Persediaan_export.xlsx';
        }
        var match = /filename\*=UTF-8''([^;]+)|filename="([^"]+)"|filename=([^;\s]+)/i.exec(disposition);
        if (!match) {
            return 'Persediaan_export.xlsx';
        }
        var name = (match[1] || match[2] || match[3] || '').trim();
        try {
            return decodeURIComponent(name);
        } catch (e) {
            return name;
        }
    }

    function tampilkanSwalExcelProgress() {
        Swal.fire({
            title: 'Memproses Excel',
            html: '<p style="margin:0 0 10px;font-size:14px;">Mohon tunggu, sedang menyiapkan file export...</p>'
                + '<div style="height:10px;background:#e9ecef;border-radius:5px;overflow:hidden;">'
                + '<div id="swal-excel-progress"></div></div>',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: function() {
                var bar = document.getElementById('swal-excel-progress');
                var pct = 15;
                if (excelProgressTimer) {
                    clearInterval(excelProgressTimer);
                }
                excelProgressTimer = setInterval(function() {
                    pct = Math.min(92, pct + 6);
                    if (bar) {
                        bar.style.width = pct + '%';
                    }
                }, 180);
            },
            willClose: function() {
                if (excelProgressTimer) {
                    clearInterval(excelProgressTimer);
                    excelProgressTimer = null;
                }
            }
        });
    }

    function selesaiSwalExcelProgress() {
        var bar = document.getElementById('swal-excel-progress');
        if (bar) {
            bar.style.width = '100%';
        }
        if (excelProgressTimer) {
            clearInterval(excelProgressTimer);
            excelProgressTimer = null;
        }
        Swal.close();
    }

    $('#btn-cetak-excel-generate').on('click', function() {
        exportGenRecalcExcel('');
    });

    $('#btn-cetak-excel-rekonsiliasi-transaksi').on('click', function() {
        if (!userCanGeneratePersediaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses ditolak',
                text: 'Export rekonsiliasi transaksi hanya untuk iwanesia.id@gmail.com.'
            });
            return;
        }
        var bulanKey = getBulanRekonsiliasiFromGenTab();
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan dan tahun target di tab Generate & Recalculate terlebih dahulu.' });
            return;
        }
        if (!urlExcelRekonsiliasiTransaksi) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'URL export rekonsiliasi tidak tersedia.' });
            return;
        }
        var fd = new FormData();
        fd.append('bulan', bulanKey);
        tampilkanSwalExcelProgress();
        fetch(urlExcelRekonsiliasiTransaksi, {
            method: 'POST',
            body: fd,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) { triggerDownloadBlob(result); })
        .then(function() {
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'File Excel rekonsiliasi transaksi bulan ' + bulanKey + ' berhasil diunduh.',
                timer: 2200,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Export Excel rekonsiliasi transaksi gagal.'
            });
        });
    });

    $(document).on('click', '.btn-gen-recalc-excel', function() {
        exportGenRecalcExcel($(this).data('jenis') || '');
    });

    function exportGenerateProsesExcel(jenis) {
        if (!urlExcelGenerateProses) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'URL export Excel verifikasi proses tidak tersedia.' });
            return;
        }
        var bulanKey = getBulanTargetGenerate();
        if (!bulanKey) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan dan tahun target terlebih dahulu.' });
            return;
        }
        if (!jenis) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Jenis tabel export tidak dikenali.' });
            return;
        }

        var formData = new FormData();
        formData.append('bulan', bulanKey);
        formData.append('jenis', jenis);

        tampilkanSwalExcelProgress();

        fetch(urlExcelGenerateProses, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel verifikasi proses berhasil diunduh.',
                timer: 2200,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Export Excel verifikasi proses gagal.'
            });
        });
    }

    $(document).on('click', '.btn-gen-proses-excel', function() {
        exportGenerateProsesExcel($(this).data('jenis') || '');
    });

    $(document).on('click', '.btn-gen-recalc-summary-excel', function() {
        exportGenRecalcSummaryExcel($(this).data('jenis') || '');
    });

    $(document).on('click', '#btn-cetak-excel-gen-rekap-pembelian-bulanan', function() {
        if (!userCanGeneratePersediaan) {
            Swal.fire({ icon: 'warning', title: 'Akses ditolak', text: 'Export rekap hanya untuk admin.' });
            return;
        }
        var tahun = String($('#gen_tahun_persediaan').val() || '').trim();
        if (!/^\d{4}$/.test(tahun)) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih tahun target terlebih dahulu.' });
            return;
        }
        if (!urlGenRekapPembelianBulananExcel) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'URL export rekap pembelian tidak tersedia.' });
            return;
        }

        var formData = new FormData();
        formData.append('tahun', tahun);
        tampilkanSwalExcelProgress();
        fetch(urlGenRekapPembelianBulananExcel, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel rekap pembelian tahun ' + tahun + ' berhasil diunduh.',
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Export Excel rekap pembelian gagal.'
            });
        });
    });

    $(document).on('click', '#btn-cetak-excel-gen-rekap-pembelian-barang-total', function() {
        if (!userCanGeneratePersediaan) {
            Swal.fire({ icon: 'warning', title: 'Akses ditolak', text: 'Export rekap hanya untuk admin.' });
            return;
        }
        var bulan = getBulanTargetGenerate();
        if (!/^\d{4}-(0[1-9]|1[0-2])$/.test(bulan)) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan dan tahun target terlebih dahulu.' });
            return;
        }
        if (!urlGenRekapPembelianBarangTotalExcel) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'URL export total pembelian barang tidak tersedia.' });
            return;
        }

        var formData = new FormData();
        formData.append('bulan', bulan);
        tampilkanSwalExcelProgress();
        fetch(urlGenRekapPembelianBarangTotalExcel, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel total pembelian barang ' + bulan + ' berhasil diunduh.',
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Export Excel total pembelian barang gagal.'
            });
        });
    });

    $(document).on('click', '#btn-cetak-excel-produksi, #btn-cetak-excel-pecah-satuan, #btn-cetak-excel-pembelian-barang, #btn-cetak-excel-pembelian-jasa, #btn-cetak-excel-penjualan-barang, #btn-cetak-excel-penjualan-jasa', function() {
        var tombolId = $(this).attr('id') || '';
        var urlDefault = urlRekapDetailProduksiExcel || '';
        var pesanSukses = 'File Excel detail produksi berhasil diunduh.';
        var pesanGagal = 'Terjadi kesalahan saat export Excel detail produksi.';
        if (tombolId === 'btn-cetak-excel-pecah-satuan') {
            urlDefault = urlRekapDetailPecahSatuanExcel || '';
            pesanSukses = 'File Excel detail pecah satuan berhasil diunduh.';
            pesanGagal = 'Terjadi kesalahan saat export Excel detail pecah satuan.';
        } else if (tombolId === 'btn-cetak-excel-pembelian-barang') {
            urlDefault = urlRekapDetailPembelianBarangExcel || '';
            pesanSukses = 'File Excel detail pembelian barang berhasil diunduh.';
            pesanGagal = 'Terjadi kesalahan saat export Excel detail pembelian barang.';
        } else if (tombolId === 'btn-cetak-excel-pembelian-jasa') {
            urlDefault = urlRekapDetailPembelianJasaExcel || '';
            pesanSukses = 'File Excel detail pembelian jasa berhasil diunduh.';
            pesanGagal = 'Terjadi kesalahan saat export Excel detail pembelian jasa.';
        } else if (tombolId === 'btn-cetak-excel-penjualan-barang') {
            urlDefault = urlRekapDetailPenjualanBarangExcel || '';
            pesanSukses = 'File Excel detail penjualan barang berhasil diunduh.';
            pesanGagal = 'Terjadi kesalahan saat export Excel detail penjualan barang.';
        } else if (tombolId === 'btn-cetak-excel-penjualan-jasa') {
            urlDefault = urlRekapDetailPenjualanJasaExcel || '';
            pesanSukses = 'File Excel detail penjualan jasa berhasil diunduh.';
            pesanGagal = 'Terjadi kesalahan saat export Excel detail penjualan jasa.';
        }
        var url = $(this).data('url') || urlDefault;
        var bulan = getBulanRekapAktif();
        if (!url) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'URL export tidak tersedia.' });
            return;
        }
        if (!bulan) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan rekap terlebih dahulu.' });
            return;
        }
        var formData = new FormData();
        formData.append('bulan_persediaan', bulan);

        tampilkanSwalExcelProgress();

        fetch(url, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: pesanSukses,
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : pesanGagal
            });
        });
    });

    function unduhExcelDariResponse(response) {
        if (!response.ok) {
            throw new Error('Export Excel gagal (HTTP ' + response.status + ')');
        }
        var ct = (response.headers.get('Content-Type') || '').toLowerCase();
        var disposition = response.headers.get('Content-Disposition');
        return response.blob().then(function(blob) {
            if (ct.indexOf('html') !== -1 || (blob.size < 8000 && disposition === null)) {
                return blob.text().then(function(txt) {
                    if (txt.indexOf('<!DOCTYPE') !== -1 || txt.indexOf('<html') !== -1) {
                        throw new Error('Sesi habis atau server mengembalikan halaman HTML. Login ulang lalu coba lagi.');
                    }
                    throw new Error('Respon server bukan file Excel.');
                });
            }
            return {
                blob: blob,
                filename: parseExcelFilename(disposition)
            };
        });
    }

    function triggerDownloadBlob(result) {
        var link = document.createElement('a');
        var objectUrl = window.URL.createObjectURL(result.blob);
        link.href = objectUrl;
        link.download = result.filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(objectUrl);
    }

    function exportPersediaanTabExcel(filterKategori) {
        if (!urlExcelPersediaan) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'URL export Excel tidak tersedia.' });
            return;
        }
        var bulan = $('#bulan_persediaan').val() || '';
        var formData = new FormData();
        formData.append('bulan_persediaan', bulan);
        formData.append('filter_kategori', filterKategori || 'barang');

        tampilkanSwalExcelProgress();

        fetch(urlExcelPersediaan, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel berhasil diproses dan diunduh.',
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            if (excelProgressTimer) {
                clearInterval(excelProgressTimer);
                excelProgressTimer = null;
            }
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Terjadi kesalahan saat export Excel.'
            });
        });
    }

    function exportPersediaanDraftReferensiExcel() {
        if (!urlExcelDraftBulanReferensi) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'URL export Excel draft referensi tidak tersedia.' });
            return;
        }
        var bulan = $('#bulan_persediaan').val() || '';
        if (!bulan) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih bulan persediaan terlebih dahulu.' });
            return;
        }

        var formData = new FormData();
        formData.append('bulan_persediaan', bulan);

        tampilkanSwalExcelProgress();

        fetch(urlExcelDraftBulanReferensi, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(unduhExcelDariResponse)
        .then(function(result) {
            triggerDownloadBlob(result);
            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel draft referensi berhasil diunduh.',
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            if (excelProgressTimer) {
                clearInterval(excelProgressTimer);
                excelProgressTimer = null;
            }
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Terjadi kesalahan saat export Excel draft referensi.'
            });
        });
    }

    $(document).on('click', '.btn-cetak-excel-persediaan-tab', function(e) {
        e.preventDefault();
        var filter = $(this).data('filter') || 'barang';
        if (filter === 'verifikasi') {
            exportPersediaanVerifikasiTabExcel($(this).data('table') || '#table-persediaan-verifikasi');
            return;
        }
        if (filter === 'barang' && $('#table-persediaan-barang').attr('data-stock-table') === '1') {
            exportPersediaanVerifikasiTabExcel('#table-persediaan-barang', 'Persediaan Barang', 'Persediaan_Barang_Stok');
            return;
        }
        exportPersediaanTabExcel(filter);
    });

    function exportPersediaanVerifikasiTabExcel(tableSel, sheetName, filePrefix) {
        sheetName = sheetName || 'Verifikasi';
        filePrefix = filePrefix || 'Persediaan_Verifikasi';
        var $table = $(tableSel);
        if (!$table.length) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Tabel persediaan tidak ditemukan.' });
            return;
        }
        var headers = [];
        $table.find('thead tr:first th').each(function() {
            headers.push($(this).text().trim());
        });
        var rows = [];
        if ($.fn.DataTable && $.fn.DataTable.isDataTable(tableSel)) {
            $(tableSel).DataTable().rows({ search: 'applied' }).every(function() {
                var node = this.node();
                if (!node) return;
                var line = [];
                $(node).find('td').each(function() {
                    line.push($(this).text().replace(/\s+/g, ' ').trim());
                });
                rows.push(line);
            });
        } else {
            $table.find('tbody tr').each(function() {
                var line = [];
                $(this).find('td').each(function() {
                    line.push($(this).text().replace(/\s+/g, ' ').trim());
                });
                if (line.length) rows.push(line);
            });
        }
        function escXml(s) {
            return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }
        var xml = '<' + '?xml version="1.0"?>' + '<' + '?mso-application progid="Excel.Sheet"?><Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"><Worksheet ss:Name="' + escXml(sheetName) + '"><Table>';
        xml += '<Row>'; headers.forEach(function(h) { xml += '<Cell><Data ss:Type="String">' + escXml(h) + '</Data></Cell>'; }); xml += '</Row>';
        rows.forEach(function(line) {
            xml += '<Row>'; line.forEach(function(c) { xml += '<Cell><Data ss:Type="String">' + escXml(c) + '</Data></Cell>'; }); xml += '</Row>';
        });
        xml += '</Table></Worksheet></Workbook>';
        var blob = new Blob([xml], { type: 'application/vnd.ms-excel' });
        var link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filePrefix + '_' + ($('#bulan_persediaan').val() || 'bulan') + '.xls';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    $(document).on('click', '#btn-cetak-excel-draft-referensi', function(e) {
        e.preventDefault();
        exportPersediaanDraftReferensiExcel();
    });

    $('#btn-cetak-excel-rekap').on('click', function() {
        var bulan = getBulanRekapAktif();
        var formData = new FormData();
        formData.append('bulan_persediaan', bulan);

        tampilkanSwalExcelProgress();

        fetch(urlRekapExcel, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        })
        .then(function(response) {
            if (!response.ok) {
                throw new Error('Export Excel rekap gagal (HTTP ' + response.status + ')');
            }
            var disposition = response.headers.get('Content-Disposition');
            var filename = parseExcelFilename(disposition);
            return response.blob().then(function(blob) {
                return { blob: blob, filename: filename };
            });
        })
        .then(function(result) {
            var link = document.createElement('a');
            var objectUrl = window.URL.createObjectURL(result.blob);
            link.href = objectUrl;
            link.download = result.filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(objectUrl);

            selesaiSwalExcelProgress();
            Swal.fire({
                icon: 'success',
                title: 'Selesai',
                text: 'File Excel rekap berhasil diunduh.',
                timer: 1800,
                showConfirmButton: false
            });
        })
        .catch(function(err) {
            if (excelProgressTimer) {
                clearInterval(excelProgressTimer);
                excelProgressTimer = null;
            }
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err && err.message ? err.message : 'Terjadi kesalahan saat export Excel rekap.'
            });
        });
    });

    // Tab Rekap: ubah bulan hanya memengaruhi rekap (tidak mengubah datepicker tab Persediaan)
    $('#bulan_rekap').on('change', function() {
        savePersediaanBulanRekap($(this).val());
        if (!$(this).val()) {
            return;
        }
        resetRekapDetailState();
        rekapPenjualanUnitLoaded = false;
        rekapPenjualanUnitLoadedBulan = '';
        if ($('#rekap-panel-penjualan-per-unit').hasClass('active')) {
            loadRekapPenjualanPerUnit(true);
        }
        if (rekapRecalcRunning) {
            return;
        }
        destroyRekapDataTable($('#table-rekap-pembelian-jasa'));
        destroyRekapDataTable($('#table-rekap-penjualan-barang'));
        destroyRekapDataTable($('#table-rekap-penjualan-jasa'));
        runRekapRecalcWithSwal({ showTabAfter: false, submitFormAfter: false });
    });

    $('a[data-toggle="pill"]').on('shown.bs.tab', function(e) {
        var href = $(e.target).attr('href') || '';
        if ($(e.target).closest('#persediaan-tabs').length) {
            savePersediaanMainTabKey(persediaanMainTabKeyFromHref(href));
        } else if ($(e.target).closest('#persediaan-data-subtabs').length) {
            savePersediaanDataSubTabKey(persediaanDataSubTabKeyFromHref(href));
        }

        if (href === '#panel-rekap') {
            if (!rekapRecalcRunning && !rekapLoading && !rekapSkipNextPanelLoad) {
                loadRekapDataOnly();
            }
            if ($('#rekap-panel-penjualan-per-unit').hasClass('active')) {
                loadRekapPenjualanPerUnit(false);
            }
            var activeDetailType = getActiveRekapSubTabType();
            if (activeDetailType && !rekapDetailLoaded[activeDetailType]) {
                loadRekapDetail(activeDetailType);
            }
            setTimeout(adjustRekapScrollArea, 150);
        } else if (href === '#panel-generate-persediaan') {
            cekGeneratePersediaanBulan();
        } else if (href === '#panel-compare-manual') {
            updateTombolComparePersediaan();
            loadCompareTableList(false, getSavedPersediaanCompareTabel() || null, function() {
                updateCompareInfoRingkas({
                    bulan_label: getBulanKeyCompare(),
                    table: $('#compare_tabel_pilihan').val() || getSavedPersediaanCompareTabel() || ''
                });
            });
            setTimeout(adjustAllPersediaanDataTableAreas, 150);
        } else if (href === '#panel-data-persediaan') {
            activatePersediaanDataSubTabByKey(getSavedPersediaanDataSubTabKey());
            if (getSavedPersediaanDataSubTabKey() === 'tracking') {
                initPersediaanTrackingTable();
            }
            setTimeout(adjustAllPersediaanDataTableAreas, 150);
        }
    });

    $('#persediaan-data-subtabs a[data-toggle="pill"]').on('click', function() {
        persistPersediaanDataSubTabFromClick($(this));
    }).on('shown.bs.tab', function() {
        persistPersediaanDataSubTabFromClick($(this));
        if ($(this).attr('href') === '#panel-persediaan-tracking') {
            initPersediaanTrackingTable();
        }
        setTimeout(adjustAllPersediaanDataTableAreas, 150);
    });

    $(document).on('click', '#btn-excel-tracking-data-barang', function() {
        var search = trackingDataBarangTable ? trackingDataBarangTable.search() : '';
        var bulan = $('#bulan_persediaan').val() || '';
        window.location.href = urlTrackingDataBarangExcel + '?search=' + encodeURIComponent(search)
            + '&bulan_persediaan=' + encodeURIComponent(bulan);
    });

    setTimeout(function() {
        applySavedFilterControlsFromStorage();
        if (typeof updateInfoBulanTambahPersediaan === 'function') {
            updateInfoBulanTambahPersediaan();
        }
        restorePersediaanTabsFromStorage();
        if (getSavedPersediaanMainTabKey() === 'data' && getSavedPersediaanDataSubTabKey() === 'tracking') {
            initPersediaanTrackingTable();
        }
        setTimeout(function() {
            refreshPersediaanTabDataAfterFilterRestore();
        }, 150);
    }, 300);

    if (userCanGeneratePersediaan) {
        setTimeout(function() {
            var mainKey = persediaanMainTabKeyFromHref($('#persediaan-tabs .nav-link.active').attr('href') || '');
            if (mainKey === 'generate') {
                cekGeneratePersediaanBulan();
            }
        }, 400);
    } else {
        updateTombolGeneratePersediaan('denied');
        setStatusGeneratePersediaan('warning', 'Generate &amp; Recalculate hanya untuk <strong>iwanesia.id@gmail.com</strong>.');
    }

    updateTombolComparePersediaan();

    $(document).on('visibilitychange', function() {
        if (!genRecalcBatchRunning) {
            return;
        }
        if (document.hidden) {
            setStatusGeneratePersediaan('info', '<i class="fas fa-spinner fa-spin"></i> Generate &amp; Recalculate tetap berjalan di background tab browser ini.');
        } else {
            setStatusGeneratePersediaan('info', '<i class="fas fa-spinner fa-spin"></i> Generate &amp; Recalculate sedang berjalan...');
            maybeResumeGenRecalcFromBackground('tab aktif kembali');
        }
    });

    $(window).on('focus pageshow', function() {
        maybeResumeGenRecalcFromBackground('jendela aktif');
    });

    $(window).on('pagehide beforeunload', function() {
        clearGenRecalcNextRun();
        if (genRecalcBgWorker) {
            try {
                genRecalcBgWorker.terminate();
            } catch (eTerminateWorker) {}
            genRecalcBgWorker = null;
        }
    });

    setTimeout(function() {
        var mainKey = persediaanMainTabKeyFromHref($('#persediaan-tabs .nav-link.active').attr('href') || '');
        if (mainKey !== 'compare' && ($('#panel-compare-manual').hasClass('active') || $('#panel-compare-manual').hasClass('show'))) {
            var savedTabel = getSavedPersediaanCompareTabel();
            loadCompareTableList(false, savedTabel || null, function() {
                updateCompareInfoRingkas({
                    bulan_label: getBulanKeyCompare(),
                    table: $('#compare_tabel_pilihan').val() || savedTabel || ''
                });
            });
        }
        if (mainKey !== 'data') {
            adjustAllPersediaanDataTableAreas();
        }
    }, 500);
});
</script>
