<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ANEKA DHARMA</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets/offline-vendor/source-sans-pro/css/fonts.css">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/AdminLTE310/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/AdminLTE310/dist/css/adminlte.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/AdminLTE310/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/AdminLTE310/dist/css/adminlte.min.css">
  <!-- END OFF DATATABLES -->

  <!-- ANIMATION BUTTON -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/animatebutton/style.css">


  <!-- CHAIN COMBO -->
  <link href="<?php echo base_url();?>assets/offline-vendor/bootstrap/5.2.3/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-fcKtRpQj21bARHspfMQtN1EznRGl5WPNOGufXaj9IqPKgQ7ipIe1SP6OFlXVYBmm" crossorigin="anonymous">
  <!-- END OF CHAIN COMBO -->


  <!-- fixed column -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets/offline-vendor/datatables-fixedcolumns/4.2.1/css/fixedColumns.bootstrap5.min.css">
  <!-- end of fixed column -->

  <!-- SELECT2 && DATEPICKER -->
  <!-- daterange picker -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/AdminLTE310/plugins/daterangepicker/daterangepicker.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/AdminLTE310/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/AdminLTE310/plugins/select2/css/select2.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/AdminLTE310/dist/css/adminlte.min.css">
  <!-- END OFF SELECT2 && DATEPICKER -->


  <!-- sweetalert -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets/offline-vendor/sweetalert2/11.26.25/sweetalert2.min.css">
  <script src="<?php echo base_url();?>assets/offline-vendor/sweetalert2/11.26.25/sweetalert2.all.min.js"></script>
  <!-- //sweetalert -->

  <!-- jQuery dimuat di head karena beberapa view dashboard merender inline script. -->
  <script src="<?php echo base_url();?>assets/offline-vendor/jquery/3.5.1/jquery.min.js"></script>

  <style>
    /* Top-nav only: tanpa sidebar kiri */
    body.layout-top-nav .main-sidebar,
    body.layout-top-nav .control-sidebar {
      display: none !important;
    }

    body.layout-top-nav .content-wrapper,
    body.layout-top-nav .main-footer {
      margin-left: 0 !important;
    }

    body.layout-top-nav .main-header {
      margin-left: 0 !important;
    }

    body.layout-top-nav .main-header .navbar-nav .nav-item.nav-publikasi-wrap {
      margin-right: 10px;
      align-self: center;
    }

    body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      min-height: 40px;
      min-width: 40px;
      padding: 8px 18px;
      margin: 6px 0;
      font-weight: 600;
      line-height: 1.2;
      color: #fff !important;
      background: linear-gradient(145deg, #1a8cff 0%, #0066ff 55%, #0050d4 100%);
      border: 1px solid rgba(255, 235, 100, 0.95);
      border-radius: 999px;
      box-shadow:
        0 0 0 1px #ffeb3b,
        0 0 10px rgba(255, 214, 0, 0.35),
        0 2px 10px rgba(0, 102, 255, 0.45);
      transition: background 0.28s ease, border-color 0.28s ease, box-shadow 0.28s ease, transform 0.2s ease;
    }

    body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi i {
      color: #ffd700;
      font-size: 1.1rem;
      filter: drop-shadow(0 0 3px rgba(255, 215, 0, 0.75));
      transition: color 0.28s ease, transform 0.28s ease, filter 0.28s ease;
    }

    body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi span {
      color: #fff !important;
      font-weight: 600;
      transition: color 0.28s ease;
    }

    body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi:hover,
    body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi:focus {
      color: #fff !important;
      background: linear-gradient(145deg, #33a0ff 0%, #0088ff 50%, #0066ff 100%);
      border-color: #fff59d;
      box-shadow:
        0 0 0 1px #ffee58,
        0 0 0 2px rgba(255, 235, 59, 0.55),
        0 0 14px rgba(255, 214, 0, 0.55),
        0 4px 18px rgba(0, 120, 255, 0.6);
      transform: translateY(-1px) scale(1.03);
      outline: none;
    }

    body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi:hover i,
    body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi:focus i {
      color: #ffec80;
      filter: drop-shadow(0 0 6px rgba(255, 223, 64, 1)) drop-shadow(0 0 2px rgba(255, 255, 255, 0.5));
      transform: scale(1.1);
    }

    body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi:hover span,
    body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi:focus span {
      color: #fff !important;
    }

    @media (max-width: 575.98px) {
      body.layout-top-nav .main-header .navbar-nav .nav-link.nav-publikasi {
        padding: 8px 12px;
      }
    }

    @media (max-width: 1199.98px) {
      body.mobile-menu-page .main-header {
        padding: 8px 0;
        background: linear-gradient(135deg, #f8fbff 0%, #edf4ff 100%);
        box-shadow: 0 4px 18px rgba(34, 66, 112, 0.12);
      }

      body.mobile-menu-page .dashboard-mobile-menu-toggle {
        display: inline-flex;
        width: 64px;
        height: 64px;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 50%;
        background: linear-gradient(145deg, #fff8d7 0%, #d4ae45 25%, #fff3bb 52%, #bb8b1c 78%, #f7e6a3 100%);
        box-shadow:
          0 7px 13px rgba(29, 57, 98, 0.23),
          inset 0 1px 2px rgba(255, 255, 255, 0.98),
          inset 0 -2px 4px rgba(130, 91, 13, 0.28);
      }

      body.mobile-menu-page .dashboard-mobile-menu-orb {
        position: relative;
        display: block;
        width: 60px;
        height: 60px;
        overflow: hidden;
        border: 0;
        border-radius: 50%;
        background: radial-gradient(circle at 35% 27%, #5050a5 0%, #302e83 55%, #11184f 100%);
        box-shadow:
          0 2px 5px rgba(19, 28, 79, 0.42),
          inset 1px 1px 3px rgba(255, 255, 255, 0.25),
          inset -7px -8px 13px rgba(7, 13, 59, 0.56);
        perspective: 180px;
      }

      body.mobile-menu-page .dashboard-mobile-menu-orb img {
        position: relative;
        z-index: 0;
        display: block;
        width: 100%;
        height: 100%;
        border-radius: inherit;
        object-fit: cover;
        animation: dashboard-logo-orbit 8s linear infinite;
        backface-visibility: hidden;
      }

      body.mobile-menu-page .dashboard-mobile-menu-orb::before {
        position: absolute;
        z-index: 1;
        inset: 0;
        border-radius: inherit;
        background:
          radial-gradient(ellipse at 31% 21%, rgba(255, 255, 255, 0.46), transparent 31%),
          radial-gradient(ellipse at 52% 52%, transparent 48%, rgba(7, 13, 65, 0.46) 100%);
        content: "";
        pointer-events: none;
      }

      body.mobile-menu-page .dashboard-mobile-menu-orb::after {
        position: absolute;
        z-index: 2;
        inset: 0;
        border-radius: inherit;
        background:
          linear-gradient(112deg, transparent 38%, rgba(255, 255, 255, 0.17) 49%, transparent 61%),
          radial-gradient(ellipse at 70% 82%, rgba(4, 10, 52, 0.2), transparent 46%);
        content: "";
        pointer-events: none;
      }

      body.mobile-menu-page .dashboard-mobile-menu-toggle:focus {
        outline: 3px solid rgba(41, 104, 196, 0.35);
        outline-offset: 3px;
      }

      body.mobile-menu-page #navbarCollapse {
        flex-basis: 100%;
        order: 2;
        width: 100%;
        max-height: calc(100vh - 86px);
        overflow-y: auto;
        margin-top: 10px;
        padding: 10px;
        border: 1px solid rgba(112, 141, 183, 0.2);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 14px 30px rgba(34, 66, 112, 0.16);
      }

      body.mobile-menu-page #navbarCollapse .navbar-nav {
        display: flex;
        width: 100%;
        gap: 5px;
        flex: 0 0 auto;
        flex-direction: column !important;
        flex-wrap: nowrap !important;
      }

      body.mobile-menu-page #navbarCollapse .nav-item {
        width: 100%;
        flex: 0 0 auto;
      }

      body.mobile-menu-page #navbarCollapse .nav-item.d-none.d-sm-inline-block {
        display: block !important;
      }

      body.mobile-menu-page #navbarCollapse .navbar-nav .nav-link {
        min-height: 44px;
        display: flex;
        align-items: center;
        padding: 10px 13px;
        border-radius: 10px;
        color: #233a5b;
        font-weight: 600;
      }

      body.mobile-menu-page #navbarCollapse .navbar-nav .nav-link:hover,
      body.mobile-menu-page #navbarCollapse .navbar-nav .nav-link:focus {
        color: #174f9d;
        background: #edf4ff;
      }

      body.mobile-menu-page #navbarCollapse .navbar-nav .nav-link.nav-publikasi {
        justify-content: flex-start;
        min-width: 0;
        margin: 0;
        border: 1px solid #d5e0ff;
        box-shadow: 0 3px 8px rgba(0, 102, 255, 0.13);
      }

      body.mobile-menu-page #navbarCollapse .navbar-nav .nav-link.nav-publikasi span {
        display: inline !important;
      }

      body.mobile-menu-page #navbarCollapse .dropdown-menu {
        position: static;
        float: none;
        width: 100%;
        margin: 0 0 5px;
        padding: 6px;
        border: 0;
        border-radius: 10px;
        background: #f5f8fd;
        box-shadow: none;
      }

      body.mobile-menu-page #navbarCollapse .nav-item.dropdown.show > .dropdown-menu {
        position: static !important;
        inset: auto !important;
        transform: none !important;
      }

      body.mobile-menu-page #navbarCollapse .dropdown-item {
        min-height: 40px;
        display: flex;
        align-items: center;
        border-radius: 8px;
        white-space: normal;
      }
    }

    @keyframes dashboard-logo-orbit {
      0% {
        transform: perspective(180px) rotateY(-8deg) rotateZ(0deg) scale(1.08);
      }

      50% {
        transform: perspective(180px) rotateY(8deg) rotateZ(180deg) scale(1.04);
      }

      100% {
        transform: perspective(180px) rotateY(-8deg) rotateZ(360deg) scale(1.08);
      }
    }

    @media (prefers-reduced-motion: reduce) {
      body.mobile-menu-page .dashboard-mobile-menu-orb img {
        animation: none;
      }
    }

    /* Desktop: header navigasi tetap di atas saat halaman digulir. */
    @media (min-width: 1200px) {
      body.mobile-menu-page .main-header {
        position: sticky !important;
        top: 0;
        z-index: 1100;
        height: auto;
        min-height: 57px;
        padding: 0 !important;
        margin: 0 !important;
        background: #fff !important;
        border: 0 !important;
        box-shadow: 0 1px 4px rgba(34, 66, 112, 0.08) !important;
        overflow: visible;
      }

      body.mobile-menu-page .dashboard-mobile-menu-toggle {
        display: none !important;
      }

      body.mobile-menu-page #navbarCollapse {
        display: flex !important;
      }

      body.mobile-menu-page .content-wrapper {
        padding-top: 0;
      }
    }

    /* Mobile/tablet: fixed Aneka Dharma logo and transparent closed header. */
    @media (max-width: 1199.98px) {
      body.mobile-menu-page .main-header {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        height: 0;
        min-height: 0;
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
        overflow: visible;
      }

      body.mobile-menu-page.menu-open .main-header {
        height: auto;
        min-height: 80px;
        padding: 8px 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        pointer-events: none;
      }

      body.mobile-menu-page.menu-open .dashboard-mobile-menu-toggle {
        pointer-events: auto;
      }

      body.mobile-menu-page .dashboard-mobile-menu-toggle {
        position: fixed !important;
        z-index: 2147483647 !important;
        top: 8px;
        left: 12px;
        display: inline-flex !important;
        width: 64px;
        height: 64px;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 0;
        cursor: pointer;
        touch-action: manipulation;
        pointer-events: auto;
        transform: scale(1);
        transform-origin: top left;
        transition: transform 0.28s ease, opacity 0.28s ease;
      }

      body.mobile-menu-page .dashboard-mobile-menu-toggle.mobile-menu-mini {
        transform: scale(0.60);
        opacity: 0.92;
      }

      body.mobile-menu-page.menu-open .content-wrapper {
        padding-top: 80px;
      }

      body.mobile-menu-page:not(.menu-open) .content-wrapper {
        padding-top: 72px;
      }

      body.mobile-menu-page.menu-open #navbarCollapse {
        position: fixed !important;
        z-index: 10000 !important;
        top: 72px;
        left: 12px;
        right: 12px;
        display: flex !important;
        flex-direction: column;
        align-items: stretch;
        flex-basis: auto;
        width: auto;
        height: calc(100vh - 72px);
        max-height: calc(100vh - 72px);
        height: calc(100dvh - 72px);
        max-height: calc(100dvh - 72px);
        min-height: 0;
        box-sizing: border-box;
        margin: 0;
        padding: 10px 10px calc(64px + env(safe-area-inset-bottom, 0px));
        overflow-y: auto;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
        touch-action: pan-y;
        scrollbar-width: thin;
        scrollbar-color: rgba(67, 103, 151, 0.55) rgba(112, 141, 183, 0.12);
        border: 1px solid rgba(112, 141, 183, 0.2);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 14px 30px rgba(34, 66, 112, 0.24);
        visibility: visible !important;
        opacity: 1 !important;
        pointer-events: auto !important;
      }

      body.mobile-menu-page.menu-open #navbarCollapse::-webkit-scrollbar {
        width: 6px;
      }

      body.mobile-menu-page.menu-open #navbarCollapse::-webkit-scrollbar-track {
        border-radius: 6px;
        background: rgba(112, 141, 183, 0.12);
      }

      body.mobile-menu-page.menu-open #navbarCollapse::-webkit-scrollbar-thumb {
        border-radius: 6px;
        background: rgba(67, 103, 151, 0.55);
      }

      body.mobile-menu-page:not(.menu-open) #navbarCollapse {
        display: none !important;
        visibility: hidden !important;
        pointer-events: none !important;
      }
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
      body.accounting-mobile-page .content-wrapper {
        overflow-x: hidden;
      }

      body.accounting-mobile-page .content-header {
        padding: 8px 0;
      }

      body.accounting-mobile-page .content {
        padding: 0 8px;
      }

      body.accounting-mobile-page .content-wrapper .container-fluid {
        padding-left: 8px;
        padding-right: 8px;
      }

      body.accounting-mobile-page .content-wrapper .card-header,
      body.accounting-mobile-page .content-wrapper .card-body {
        padding: 12px;
      }

      body.accounting-mobile-page .content-wrapper .row > [class*="col-"] {
        flex: 0 0 100%;
        max-width: 100%;
      }

      body.accounting-mobile-page .content-wrapper input,
      body.accounting-mobile-page .content-wrapper select,
      body.accounting-mobile-page .content-wrapper textarea,
      body.accounting-mobile-page .content-wrapper .btn {
        max-width: 100%;
      }

      body.accounting-mobile-page .content-wrapper input,
      body.accounting-mobile-page .content-wrapper select,
      body.accounting-mobile-page .content-wrapper textarea {
        font-size: 16px;
      }

      body.accounting-mobile-page .content-wrapper .kas-kecil-mobile-amount {
        font-size: 16px !important;
      }

      body.accounting-mobile-page .content-wrapper .btn {
        white-space: normal;
      }

      body.accounting-mobile-page .content-wrapper .input-group {
        width: 100%;
      }

      body.accounting-mobile-page .dataTables_wrapper {
        width: 100% !important;
        max-width: 100%;
      }

      body.accounting-mobile-page .dataTables_scroll {
        max-width: 100%;
      }

      body.accounting-mobile-page .dataTables_scrollBody,
      body.accounting-mobile-page .table-responsive,
      body.accounting-mobile-page .accounting-mobile-table-scroll {
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      body.accounting-mobile-page .accounting-mobile-table-scroll {
        width: 100%;
      }

      body.accounting-mobile-page .dataTables_filter label {
        display: block;
      }

      body.accounting-mobile-page .dataTables_filter input {
        display: block;
        width: 100% !important;
        max-width: 100%;
        margin-left: 0;
      }

      body.accounting-mobile-page .modal-dialog {
        width: calc(100% - 16px);
        max-width: calc(100% - 16px);
        margin: 8px auto;
      }
    }
  </style>

  <script src="<?php echo base_url();?>assets/js/anekadharma-mobile-menu.js"></script>
  <script src="<?php echo base_url('assets/js/anekadharma-barcode-camera.js?v=' . filemtime(FCPATH . 'assets/js/anekadharma-barcode-camera.js')); ?>"></script>
  <link rel="stylesheet" href="<?php echo base_url();?>assets/css/anekadharma-mobile-camera-overlay.css">
  <link rel="stylesheet" href="<?php echo base_url('assets/css/anekadharma-barcode-camera.css?v=' . filemtime(FCPATH . 'assets/css/anekadharma-barcode-camera.css')); ?>">
  <script src="<?php echo base_url();?>assets/js/anekadharma-mobile-camera-overlay.js"></script>
</head>




<?php
  $current_controller = strtolower((string) $this->uri->segment(1));
  $current_method = strtolower((string) $this->uri->segment(2));
  $is_dashboard_page = $current_controller === 'dashboard';
  $is_sys_unit_produk_page = $current_controller === 'sys_unit_produk'
    && in_array($current_method, array('', 'index'), true);
  $is_sys_unit_produk_create_produksi_page = $current_controller === 'sys_unit_produk'
    && $current_method === 'create_produksi';
  $is_persediaan_page = $current_controller === 'persediaan'
    && in_array($current_method, array('', 'index', 'search'), true);
  $is_penjualan_list_page = $current_controller === 'tbl_penjualan'
    && in_array($current_method, array('', 'index', 'cari_between_date'), true);
  $is_penjualan_jasa_list_page = $current_controller === 'tbl_penjualan_jasa'
    && in_array($current_method, array('', 'index', 'cari_between_date'), true);
  $is_penjualan_jasa_create_page = $current_controller === 'tbl_penjualan_jasa'
    && $current_method === 'create';
  $is_penjualan_jasa_input_jasa_page = $current_controller === 'tbl_penjualan_jasa'
    && in_array($current_method, array('create_action_inisiasi', 'kasir_penjualan'), true);
  $is_penjualan_create_page = $current_controller === 'tbl_penjualan'
    && $current_method === 'create';
  $is_penjualan_input_barang_page = $current_controller === 'tbl_penjualan'
    && in_array($current_method, array('create_action_inisiasi', 'kasir_penjualan'), true);
  $is_pembelian_pecah_satuan_page = $current_controller === 'tbl_pembelian'
    && $current_method === 'pecah_satuan';
  $is_pembelian_pecah_satuan_proses_page = $current_controller === 'tbl_pembelian'
    && $current_method === 'pecah_satuan_proses';
  $is_pembelian_pembayaran_supplier_page = $current_controller === 'tbl_pembelian'
    && $current_method === 'pembayaran_ke_supplier';
  $is_pembelian_uraian_page = $current_controller === 'tbl_pembelian'
    && in_array($current_method, array('create_add_uraian', 'create_add_uraian_update'), true);
  $is_pembelian_create_page = $current_controller === 'tbl_pembelian'
    && $current_method === 'create';
  $is_pembelian_list_page = $current_controller === 'tbl_pembelian'
    && in_array($current_method, array('', 'index', 'cari_between_date'), true);
  $is_pembelian_jasa_list_page = $current_controller === 'tbl_pembelian_jasa'
    && in_array($current_method, array('', 'index', 'cari_between_date'), true);
  $is_pembelian_jasa_create_page = $current_controller === 'tbl_pembelian_jasa'
    && $current_method === 'create';
  $is_pembayaran_dari_konsumen_page = $current_controller === 'tbl_pembelian'
    && $current_method === 'pembayaran_dari_konsumen';
  $is_bea_operasional_list_page = $current_controller === 'tbl_bea_operasional'
    && in_array($current_method, array('', 'index'), true);
  $is_pembelian_jasa_pembayaran_supplier_page = $current_controller === 'tbl_pembelian_jasa'
    && $current_method === 'pembayaran_ke_supplier';
  $is_pembelian_setting_kode_akun_page = $current_controller === 'tbl_pembelian'
    && $current_method === 'setting_kode_akun_pembelian2';
  $is_penjualan_setting_kode_akun_page = $current_controller === 'tbl_penjualan'
    && $current_method === 'setting_kode_akun_penjualan2';
  $accounting_mobile_routes = array(
    'tbl_pembelian' => array('jurnal_pembelian2'),
    'tbl_penjualan' => array('setting_kode_akun_penjualan2', 'rekappenjualanperbarang', 'jurnal_penjualan2'),
    'jurnal_kas' => array('', 'index', 'jurnal_penerimaan_kas', 'jurnal_pengeluaran_kas'),
    'lap_jurnal_kas' => array('', 'index', 'cari_between_date'),
    'jurnal_umum' => array('', 'index'),
    'jurnal_penyesuaian' => array('', 'index'),
    'buku_besar' => array('', 'index'),
    'tbl_neraca_data' => array('', 'index'),
    'tbl_laba_rugi' => array('', 'index', 'laporan'),
    'neraca_saldo' => array('', 'index'),
    'tbl_uang_muka_didepan' => array('', 'index', 'pemasukan_uang_muka_didepan'),
    'tbl_pendapatan_lain_lain' => array('', 'index', 'create'),
    'tbl_kas_kecil' => array('', 'index', 'pemasukan_kas_kecil', 'pengeluaran_kas_kecil'),
    'bukubank' => array('', 'index', 'create'),
    'sys_bank' => array('', 'index', 'create'),
    'sys_kode_akun' => array('', 'index', 'create'),
    'persediaan' => array('', 'index', 'search'),
    'tbl_penyusutan' => array('', 'index', 'input_list_data_baru'),
    'tbl_penjualan_accounting' => array('', 'index', 'create', 'kasir_penjualan')
  );
  $is_accounting_mobile_page = isset($accounting_mobile_routes[$current_controller])
    && in_array($current_method, $accounting_mobile_routes[$current_controller], true);
  // This shared layout keeps navigation collapsible across all routes on tablets and phones.
  $use_mobile_menu = true;
?>
<body class="hold-transition layout-top-nav<?php echo $is_dashboard_page ? ' dashboard-page' : ''; ?><?php echo $is_sys_unit_produk_page ? ' sys-unit-produk-page' : ''; ?><?php echo $is_sys_unit_produk_create_produksi_page ? ' sys-unit-produk-create-page' : ''; ?><?php echo $is_persediaan_page ? ' persediaan-page' : ''; ?><?php echo $is_penjualan_list_page ? ' penjualan-list-page' : ''; ?><?php echo $is_penjualan_jasa_list_page ? ' penjualan-jasa-list-page' : ''; ?><?php echo $is_penjualan_jasa_create_page ? ' penjualan-jasa-create-page' : ''; ?><?php echo $is_penjualan_jasa_input_jasa_page ? ' penjualan-jasa-input-jasa-page' : ''; ?><?php echo $is_penjualan_create_page ? ' penjualan-create-page' : ''; ?><?php echo $is_penjualan_input_barang_page ? ' penjualan-input-barang-page' : ''; ?><?php echo $is_pembelian_pecah_satuan_page ? ' purchase-pecah-satuan-page' : ''; ?><?php echo $is_pembelian_pecah_satuan_proses_page ? ' purchase-pecah-satuan-proses-page' : ''; ?><?php echo $is_pembelian_pembayaran_supplier_page ? ' purchase-payment-supplier-page' : ''; ?><?php echo $is_pembelian_uraian_page ? ' purchase-uraian-page' : ''; ?><?php echo $is_pembelian_create_page ? ' purchase-create-page' : ''; ?><?php echo $is_pembelian_list_page ? ' purchase-list-page' : ''; ?><?php echo $is_pembelian_jasa_list_page ? ' purchase-jasa-list-page' : ''; ?><?php echo $is_pembelian_jasa_create_page ? ' purchase-jasa-create-page' : ''; ?><?php echo $is_pembayaran_dari_konsumen_page ? ' customer-payment-list-page' : ''; ?><?php echo $is_bea_operasional_list_page ? ' bea-operasional-list-page' : ''; ?><?php echo $is_pembelian_jasa_pembayaran_supplier_page ? ' purchase-jasa-payment-supplier-page' : ''; ?><?php echo $is_pembelian_setting_kode_akun_page ? ' purchase-setting-kode-akun-page' : ''; ?><?php echo $is_penjualan_setting_kode_akun_page ? ' sales-setting-kode-akun-page' : ''; ?><?php echo $is_accounting_mobile_page ? ' accounting-mobile-page' : ''; ?><?php echo $use_mobile_menu ? ' mobile-menu-page' : ''; ?>">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-xl navbar-white navbar-light">
      <div class="container-fluid px-3">

        <button class="navbar-toggler order-1 dashboard-mobile-menu-toggle" type="button" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Buka menu navigasi">
          <span class="dashboard-mobile-menu-orb" aria-hidden="true">
            <img src="<?php echo base_url(); ?>assets/anekadharma_macosstyle/anekadharma-mobile-logo.jpg" alt="">
          </span>
          <span class="sr-only">Buka menu navigasi</span>
        </button>

        <div class="collapse navbar-collapse order-3" id="navbarCollapse">
          <ul class="navbar-nav flex-wrap">
            <?php
            $this->load->helper('cms');
            $this->load->helper('login_security');
            $this->load->helper('hak_akses_keuangan');
            $publikasi_url = function_exists('cms_public_url')
              ? cms_public_url()
              : rtrim(base_url(), '/') . '/publikasi';
            $id_user_level_active = $this->session->userdata('sess_id_user_level');
            if ($id_user_level_active === null || $id_user_level_active === '') {
              $id_user_level_active = $this->session->userdata('id_user_level');
            }
            $id_user_active = (int) ($this->session->userdata('sess_iduser')
              ?: $this->session->userdata('id_users'));
            $is_restricted_cashier = login_is_restricted_cashier_level($id_user_level_active);
            $is_local_request = login_is_local_request();
            ?>
            <?php if (!$is_restricted_cashier) : ?>
            <li class="nav-item nav-publikasi-wrap">
              <a href="<?php echo htmlspecialchars($publikasi_url, ENT_QUOTES, 'UTF-8'); ?>"
                class="nav-link nav-publikasi"
                target="_blank"
                rel="noopener noreferrer"
                title="Buka halaman Publikasi di tab baru">
                <i class="fas fa-newspaper" aria-hidden="true"></i>
                <span class="d-none d-sm-inline">Publikasi</span>
              </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
              <a href="<?php echo base_url("index.php/Dashboard")  ?>" class="nav-link">Dashboard</a>
            </li>
            <?php endif; ?>

            <?php
            $parent_menus = array();
            if (!$is_restricted_cashier) {
              $parent_menus = $this->db
                ->where('is_active', '1')
                ->where('is_parent', 0)
                ->order_by('id', 'ASC')
                ->get('menu')
                ->result();
            }
            foreach ($parent_menus as $menu) {
              $parent_menu_name = preg_replace(
                '/[^a-z0-9]/',
                '',
                strtolower(trim((string) $menu->name))
              );
              $is_setting_parent = in_array(
                $parent_menu_name,
                array('setting', 'settings', 'pengaturan'),
                true
              );
              $topnav_submenus = hak_akses_topnav_submenu_rows(
                $this,
                (int) $menu->id,
                $id_user_active,
                (int) $id_user_level_active
              );
              if (empty($topnav_submenus)) {
                continue;
              }
            ?>

                <li class="nav-item dropdown">
                  <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle"><?php echo htmlspecialchars($menu->name, ENT_QUOTES, 'UTF-8'); ?></a>

                  <ul aria-labelledby="dropdownSubMenu2" class="dropdown-menu border-0 shadow">

                    <?php
                    foreach ($topnav_submenus as $detail_menu_row) {
                      $detail_menu = is_array($detail_menu_row)
                        ? $detail_menu_row
                        : (array) $detail_menu_row;
                      if (empty($detail_menu['link'])) {
                        continue;
                      }
                      $detail_menu_name = trim((string) $detail_menu['name']);
                      $detail_menu_link = trim((string) $detail_menu['link']);
                      if (strcasecmp($detail_menu_name, 'Buku Bank') === 0
                        || strcasecmp($detail_menu_name, 'Buku_Bank') === 0) {
                        $detail_menu_name = 'Buku Bank';
                        $detail_menu_link = '/Bukubank';
                      }
                      $normalized_detail_name = preg_replace(
                        '/[^a-z0-9]/',
                        '',
                        strtolower($detail_menu_name)
                      );
                      $normalized_detail_link = strtolower($detail_menu_link);
                      $is_backup_database_menu = $is_setting_parent
                        && (
                          strpos($normalized_detail_name, 'backupdatabase') === 0
                          || strpos($normalized_detail_link, 'backupdatabasepertabel') !== false
                        );
                      if ($is_backup_database_menu) :
                    ?>
                      <li>
                        <?php if ($is_local_request) : ?>
                          <span class="dropdown-item disabled" aria-disabled="true" tabindex="-1">Backup Database</span>
                        <?php else : ?>
                          <a tabindex="-1"
                            href="<?php echo base_url() ?>index.php<?php echo htmlspecialchars($detail_menu_link, ENT_QUOTES, 'UTF-8'); ?>"
                            class="dropdown-item">Backup Database</a>
                        <?php endif; ?>
                        <ul class="list-unstyled mb-1 ml-3 pl-2 border-left">
                          <li>
                            <?php if ($is_local_request) : ?>
                              <a href="<?php echo site_url('databaseimport'); ?>" class="dropdown-item">Import dan update local</a>
                            <?php else : ?>
                              <span class="dropdown-item disabled" aria-disabled="true" tabindex="-1">Import dan update local</span>
                            <?php endif; ?>
                          </li>
                        </ul>
                      </li>
                    <?php
                        continue;
                      endif;
                    ?>

                      <li>
                        <a tabindex="-1" href="<?php echo base_url() ?>index.php<?php echo htmlspecialchars($detail_menu_link, ENT_QUOTES, 'UTF-8'); ?>" class="dropdown-item"><?php echo htmlspecialchars($detail_menu_name, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                      </li>


                    <?php
                    }

                    ?>




                  </ul>



                </li>

            <?php

              }
            ?>
            <?php if (!$is_restricted_cashier && $this->session->userdata('sess_email_user') == 'iwanesia.id@gmail.com') : ?>
            <li class="nav-item">
              <a href="<?php echo base_url() ?>index.php/Cek_user_login" class="nav-link">CEK USER LOGIN</a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
              <?php
              $kasir_host = isset($_SERVER['HTTP_HOST']) ? strtolower(explode(':', $_SERVER['HTTP_HOST'])[0]) : '';
              $kasir_url = in_array($kasir_host, array('localhost', '127.0.0.1'), true)
                ? base_url('index.php/Kasir')
                : base_url('kasir');
              ?>
              <a href="<?php echo $kasir_url; ?>" class="nav-link">Kasir</a>
            </li>
            <?php if (!$is_restricted_cashier) : ?>
            <li class="nav-item">
              <a href="<?php echo base_url() ?>index.php/Anekadharmamasuk/logout" class="nav-link">LOGOUT</a>
            </li>
            <?php endif; ?>


          </ul>


        </div>


      </div>
    </nav>
    <!-- /.navbar -->

    <?php
    echo $contents;
    ?>

    <!-- /.content-wrapper -->

    <!-- Main Footer -->
    <footer class="main-footer">
      <!-- To the right -->
      <div class="float-right d-none d-sm-inline">
        <b>Version</b> 1.0.1 [beta]
      </div>
      <!-- Default to the left -->
      <strong>Copyright &copy; 2024 <a href="#">ANEKA DHARMA</a>.</strong> All rights reserved.

    </footer>
  </div>
  <!-- ./wrapper -->

  <!-- REQUIRED SCRIPTS -->






  <!-- DATETABLES -->


  <!-- JAQUERY CHAIN COMBOBOX -->
  <!-- END OF JAQUERY CHAIN COMBOBOX -->




  <!-- Bootstrap 4 -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- DataTables  & Plugins -->
  <script src="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/js/jquery.dataTables.min.js"></script>
  <script src="<?php echo base_url();?>assets/offline-vendor/datatables/1.11.4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
  <?php if (!empty($page_footer_scripts)) { echo $page_footer_scripts; } ?>
  <!-- <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/jszip/jszip.min.js"></script> -->

  <!-- PDF PRINT -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/pdfmake/pdfmake.min.js"></script>
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/pdfmake/vfs_fonts.js"></script>

  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/datatables-buttons/js/buttons.html5.min.js"></script>

  <!-- PRINT BUTTON -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/datatables-buttons/js/buttons.print.min.js"></script>

  <!-- TAMPIL BUTTON ABOVE DATATABLES -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

  <!-- AdminLTE App -->
  <!-- <script src="<?php echo base_url() ?>assets/AdminLTE310/dist/js/adminlte.min.js"></script> -->
  <!-- AdminLTE for demo purposes -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/dist/js/demo.js"></script>
  <!-- Page specific script -->
  <!-- END OFF DATATABLES -->


  <!-- fixed column -->
  <script src="<?php echo base_url();?>assets/offline-vendor/datatables-fixedcolumns/4.2.1/js/dataTables.fixedColumns.min.js"></script>
  <!-- end of fixed column -->


  <!-- SELECT2 & DATEPICKER -->
  <!-- Select2 -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/select2/js/select2.full.min.js"></script>
  <!-- InputMask -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/moment/moment.min.js"></script>
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/inputmask/jquery.inputmask.min.js"></script>
  <!-- date-range-picker -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/daterangepicker/daterangepicker.js"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo base_url() ?>assets/AdminLTE310/dist/js/adminlte.min.js"></script>

  <!-- ANIMATION BUTTON -->
  <script src="<?php echo base_url(); ?>/assets/animatebutton/script.js"></script>

  <!-- DATATABLES -->


  <script src="<?php echo base_url() ?>jquery/jQuery-Mask-Plugin-master/dist/jquery.mask.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {

      // Format mata uang.
      $('.uang').mask('000.000.000.000.000', {
        reverse: true
      });

    })
  </script>


  <script>
    $(function() {
      var $example1 = $("#example1");
      if ($example1.length && !$example1.is('[data-skip-layout-datatable="true"]')) {
        $example1.DataTable({
          "responsive": true,
          "lengthChange": false,
          "autoWidth": false,
          // "width": 100 % ,
          // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
          "buttons": ["print"]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      }

      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });

    // $(function () {
    //   //Initialize Select2 Elements
    $('.select2').select2()

    // //   //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', {
      'placeholder': 'dd/mm/yyyy'
    })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', {
      'placeholder': 'mm/dd/yyyy'
    })
    //Money Euro
    $('[data-mask]').inputmask()

    //   //Date picker
    $('#reservationdate').datetimepicker({
      format: 'L'
    });

    $('#tgl_transaksi').datetimepicker({
      format: 'D-M-YYYY'
    });


    // aneka dharma
    $('#tgl_awal').datetimepicker({
      format: 'D-M-YYYY'
    });
    $('#tgl_akhir').datetimepicker({
      format: 'D-M-YYYY'
    });
    $('#rekap_tgl_awal').datetimepicker({
      format: 'D-M-YYYY'
    });
    $('#rekap_tgl_akhir').datetimepicker({
      format: 'D-M-YYYY'
    });
    $('#tgl_po').datetimepicker({
      format: 'D-M-YYYY'
    });

    $('#tgl_permohonan').datetimepicker({
      format: 'D-M-YYYY'
    });

    $('#tgl_pembayaran').datetimepicker({
      format: 'D-M-YYYY'
    });

    $('#tgl_jatuh_tempo').datetimepicker({
      format: 'D-M-YYYY'
    });

    $('#tgl_nomor_bkk').datetimepicker({
      format: 'D-M-YYYY'
    });
    $('#date_transaksi').datetimepicker({
      format: 'D-M-YYYY'
    });
    $('#tanggal_bayar_input').datetimepicker({
      format: 'D-M-YYYY'
    });



    $('#tgl_jual').datetimepicker({
      format: 'DD-MM-YYYY',
      useCurrent: false
    });
    $('#dt_tgl_jual, #dt_tgl_jual_penjualan').datetimepicker({
      format: 'DD-MM-YYYY',
      useCurrent: false,
      allowInputToggle: true,
      widgetPositioning: {
        vertical: 'bottom'
      }
    });
    //   //Date and time picker
    $('#reservationdatetime').datetimepicker({
      icons: {
        time: 'far fa-clock'
      }
    });

    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker({
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate: moment()
      },
      function(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    // DropzoneJS Demo Code End
  </script>
  <!-- END OFF SELECT2 && DATEPICKER -->



  <style type="text/css">
    div.dataTables_wrapper {
      width: 100%;
      margin: 0 auto;
    }
  </style>

  <script>
    (function($) {
      if (!$ || !$.fn || !$.fn.DataTable) {
        return;
      }

      function initializeServerRenderedTables() {
        $('section.content table[id]').each(function() {
          var $table = $(this);
          if ($table.is('[data-skip-layout-datatable="true"]')
            || $table.closest('.dataTables_wrapper').length
            || $table.find('tbody tr').length === 0) {
            return;
          }
          if ($.fn.DataTable.isDataTable(this)) {
            try {
              $.fn.DataTable.Api(this).columns.adjust();
            } catch (e) {}
            return;
          }

          $table.DataTable({
            deferRender: true,
            autoWidth: false,
            scrollX: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
            language: {
              search: 'Cari:',
              lengthMenu: 'Tampilkan _MENU_ data',
              info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
              infoEmpty: 'Tidak ada data',
              zeroRecords: 'Data tidak ditemukan',
              emptyTable: 'Tidak ada data',
              paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Selanjutnya',
                previous: 'Sebelumnya'
              }
            }
          });
        });
      }

      $(document).ready(function() {
        window.setTimeout(initializeServerRenderedTables, 100);
      });
      $(window).on('load.anekadharmaDataTableFallback', function() {
        window.setTimeout(initializeServerRenderedTables, 100);
      });
    })(window.jQuery);
  </script>

  <script>
    function initializeFixedColumnsIfTableExists(table, options) {
      if (table.settings().length) {
        new $.fn.dataTable.FixedColumns(table, options);
      }
    }

    // BOOTSTRAP 3
    // $(document).ready(function() {
    //     var table = $('#example').DataTable( {
    //         scrollY:        "300px",
    //         scrollX:        true,
    //         scrollCollapse: true,
    //         paging:         false,
    //         fixedColumns:   true
    //     } );
    // } );


    // BOOTSTRAP 5
    // $(document).ready(function() {
    //     var table = $('#example').DataTable( {
    //         scrollY:        "300px",
    //         scrollX:        true,
    //         scrollCollapse: true,
    //         paging:         true,
    //         leftColumns:2,
    //         fixedColumns:   true
    //     } );
    // } );

    $(document).ready(function() {
      var $table = $('#tglSPOPFreeze');
      if ($table.length && $.fn.DataTable && !$table.is('[data-skip-layout-datatable="true"]')
        && !$.fn.DataTable.isDataTable($table[0])) {
        var isMobileViewport = window.matchMedia
          && window.matchMedia('(max-width: <?php echo mobile_view_max_width(); ?>)').matches;
        var isMobileSupplierJasaPayments = $('body').hasClass('purchase-jasa-payment-supplier-page')
          && isMobileViewport;
        var isMobileSettingKodeAkun = $('body').hasClass('purchase-setting-kode-akun-page')
          && isMobileViewport;
        var isMobileAccountingPage = $('body').hasClass('accounting-mobile-page')
          && isMobileViewport;
        var isMobileResponsiveTable = isMobileSupplierJasaPayments || isMobileSettingKodeAkun || isMobileAccountingPage;
        var table = $table.DataTable({
          responsive: isMobileResponsiveTable,
          autoWidth: !isMobileResponsiveTable,
          scrollX: !isMobileResponsiveTable,
          scrollY: isMobileResponsiveTable ? false : "700px",
          scrollCollapse: !isMobileResponsiveTable,
          paging: true,
          columnDefs: isMobileSupplierJasaPayments ? [
            { responsivePriority: 1, targets: 1 },
            { responsivePriority: 2, targets: 3 },
            { responsivePriority: 3, targets: 2 },
            { responsivePriority: 4, targets: 7 },
            { responsivePriority: 5, targets: 8 },
            { responsivePriority: 6, targets: 0 },
            { responsivePriority: 7, targets: [4, 5, 6] }
          ] : (isMobileSettingKodeAkun ? [
            { responsivePriority: 1, targets: 1 },
            { responsivePriority: 2, targets: 2 },
            { responsivePriority: 3, targets: 4 },
            { responsivePriority: 4, targets: 6 },
            { responsivePriority: 5, targets: 11 },
            { responsivePriority: 6, targets: 12 },
            { responsivePriority: 7, targets: 0 }
          ] : [])
        });

        if (!isMobileResponsiveTable && $.fn.dataTable && $.fn.dataTable.FixedColumns) {
          initializeFixedColumnsIfTableExists(table, {
            leftColumns: 3,
          });
        }
      }
    });

    $(window).on('load.accountingMobileTables', function() {
      if (!$('body').hasClass('accounting-mobile-page')
        || !window.matchMedia
        || !window.matchMedia('(max-width: <?php echo mobile_view_max_width(); ?>)').matches) {
        return;
      }

      $('section.content table').each(function() {
        var $table = $(this);
        if ($table.closest('.dataTables_scroll, .table-responsive, .accounting-mobile-table-scroll, .jurnal-penjualan-tab-table-wrap, .jurnal-penjualan-unit-table-wrap').length) {
          return;
        }
        $table.wrap('<div class="accounting-mobile-table-scroll"></div>');
      });
    });

    $(document).ready(function() {
      if (!$('#tglSPOPFreeze1').length || !$.fn.DataTable) return;
      var table = $('#tglSPOPFreeze1').DataTable({
        scrollX: true,
        scrollY: "400px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      if ($.fn.dataTable && $.fn.dataTable.FixedColumns) {
        initializeFixedColumnsIfTableExists(table, {
          leftColumns: 3,
        });
      }
    });

    $(document).ready(function() {
      if (!$('#tglSPOPFreeze2').length || !$.fn.DataTable) return;
      var table = $('#tglSPOPFreeze2').DataTable({
        scrollX: true,
        scrollY: "400px",
        scrollCollapse: true,
        paging: true,
      });

      if ($.fn.dataTable && $.fn.dataTable.FixedColumns) {
        initializeFixedColumnsIfTableExists(table, {
          leftColumns: 3,
        });
      }
    });

    // Tab Belum ke Persediaan di-init di view list (format Proses Penjualan) — jangan double-init di sini.

    $(document).ready(function() {
      if (!$('#exampleFreeze').length || !$.fn.DataTable) return;
      var table = $('#exampleFreeze').DataTable({
        scrollX: true,
        scrollY: "400px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 3,
        // rightColumns: 1
      });
    });

    $(document).ready(function() {
      var table = $('#examplepenjualanlist').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 3,
        // rightColumns: 1
      });
    });






    $(document).ready(function() {
      var table = $('#exampleFreeze1').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });


    $(document).ready(function() {
      var table = $('#exampleFreeze2').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });


    $(document).ready(function() {
      var table = $('#exampleFreeze3').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });


    $(document).ready(function() {
      var table = $('#exampleFreeze4').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });


    $(document).ready(function() {
      var table = $('#exampleFreeze5').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });


    $(document).ready(function() {
      var table = $('#exampleFreeze6').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });


    $(document).ready(function() {
      var table = $('#exampleFreeze7').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });


    $(document).ready(function() {
      var table = $('#exampleFreeze8').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });


    $(document).ready(function() {
      var table = $('#exampleFreeze9').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });


    $(document).ready(function() {
      var table = $('#exampleFreeze10').DataTable({
        scrollX: true,
        scrollY: "300px",
        scrollCollapse: true,
        paging: true,
        // columnDefs: [
        //     { orderable: false, targets: 0 },
        //      { orderable: false, targets: -1 }
        //  ],
        //  ordering: [[ 1, 'asc' ]],
        // colReorder: {
        //     fixedColumnsLeft: 1,
        //      fixedColumnsRight: 1
        // }
      });

      initializeFixedColumnsIfTableExists(table, {
        leftColumns: 2,
        // rightColumns: 1
      });
    });
  </script>

  <script>
    (function() {
      var scanAudioContext = null;
      var scanAudioWarningShown = false;

      function getScanAudioContext() {
        var AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) {
          return null;
        }
        if (!scanAudioContext) {
          scanAudioContext = new AudioContextClass();
        }
        return scanAudioContext;
      }

      function warnScanAudio(error) {
        if (scanAudioWarningShown) {
          return;
        }
        scanAudioWarningShown = true;
        console.warn('Bunyi konfirmasi scan barcode tidak tersedia:', error);
      }

      window.primeBarcodeScanAudio = function() {
        try {
          var context = getScanAudioContext();
          if (!context || context.state === 'running') {
            return;
          }
          var resume = context.resume();
          if (resume && typeof resume.catch === 'function') {
            resume.catch(warnScanAudio);
          }
        } catch (error) {
          warnScanAudio(error);
        }
      };

      window.playBarcodeScanBeep = function() {
        var context;
        try {
          context = getScanAudioContext();
        } catch (error) {
          warnScanAudio(error);
          return;
        }
        if (!context) {
          return;
        }

        var playTone = function() {
          if (context.state !== 'running') {
            return;
          }
          try {
            var oscillator = context.createOscillator();
            var volume = context.createGain();
            var now = context.currentTime;
            oscillator.type = 'square';
            oscillator.frequency.setValueAtTime(1200, now);
            volume.gain.setValueAtTime(0.001, now);
            volume.gain.exponentialRampToValueAtTime(0.3, now + 0.012);
            volume.gain.exponentialRampToValueAtTime(0.001, now + 0.18);
            oscillator.connect(volume);
            volume.connect(context.destination);
            oscillator.start(now);
            oscillator.stop(now + 0.19);
          } catch (error) {
            warnScanAudio(error);
          }
        };

        if (context.state === 'running') {
          playTone();
          return;
        }
        try {
          var resume = context.resume();
          if (resume && typeof resume.then === 'function') {
            resume.then(playTone).catch(warnScanAudio);
          }
        } catch (error) {
          warnScanAudio(error);
        }
      };
    })();
  </script>







</body>

</html>
