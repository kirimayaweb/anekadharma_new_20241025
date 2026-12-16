<div class="d-flex align-items-center flex-wrap mb-2">
    <span class="text-muted small mr-auto">
        Periode mengikuti bulan yang dipilih di atas; saldo awal adalah saldo berjalan hingga akhir bulan sebelumnya.
        Saldo minus tanpa stok awal/pembelian yang tersedia disembunyikan dari ringkasan dan tersedia di daftar pengecekan manual.
        Klik <strong>Riwayat</strong> untuk melihat transaksi bulan terpilih.
    </span>
    <button type="button" class="btn btn-success btn-sm" id="btn-excel-tracking-data-barang">
        <i class="fas fa-file-excel"></i> Cetak ke Excel
    </button>
</div>
<div class="alert alert-warning d-none" id="tracking-data-barang-attention" role="status">
    <span id="tracking-data-barang-attention-message"></span>
    <button type="button" class="btn btn-sm btn-outline-dark ml-2" id="btn-tracking-data-barang-attention">
        Periksa daftar saldo minus
    </button>
</div>
<div class="alert alert-warning d-none" id="tracking-data-barang-error" role="alert"></div>
<div class="table-responsive">
    <table class="table table-sm table-bordered table-striped table-hover w-100" id="table-persediaan-tracking">
        <thead class="thead-dark">
            <tr>
                <th style="width:82px;">Riwayat</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th title="HPP persediaan untuk kelompok nama barang, satuan, dan HPP ini">HPP Persediaan</th>
                <th>Saldo Awal</th>
                <th>Total Pembelian</th>
                <th>Nominal Pembelian</th>
                <th>Total Penjualan</th>
                <th>Nominal Penjualan</th>
                <th>Sisa Saldo</th>
            </tr>
        </thead>
        <tbody></tbody>
        <tfoot>
            <tr class="font-weight-bold">
                <th></th>
                <th>Total</th>
                <th></th>
                <th></th>
                <th class="text-right"></th>
                <th class="text-right"></th>
                <th></th>
                <th></th>
                <th></th>
                <th class="text-right"></th>
            </tr>
        </tfoot>
    </table>
</div>
<div class="modal fade" id="modal-tracking-data-barang-attention" tabindex="-1" role="dialog" aria-labelledby="modal-tracking-data-barang-attention-title" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="modal-tracking-data-barang-attention-title">Pengecekan Manual Saldo Minus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">
                    Transaksi bulan lain tidak dihitung sebagai transaksi bulan terpilih; pengaruh transaksi sebelumnya tercermin pada saldo awal.
                    Klik <strong>Riwayat</strong> untuk memeriksa tanggal dan nomor transaksi serta memastikan cakupan bulannya.
                </p>
                <div class="alert alert-danger d-none" id="tracking-data-barang-attention-error" role="alert"></div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped w-100" id="table-tracking-data-barang-attention">
                        <thead class="thead-dark">
                            <tr>
                                <th>Riwayat</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>HPP</th>
                                <th>Saldo Awal</th>
                                <th>Pembelian</th>
                                <th>Penjualan Bulan Ini</th>
                                <th>Sisa Saldo</th>
                                <th>Status Pengecekan</th>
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
<style>
    #panel-persediaan-tracking .tracking-detail-layout {
        display: grid;
        grid-template-columns: 82px minmax(0, 1fr);
        gap: 0.5rem;
        align-items: start;
    }

    #panel-persediaan-tracking .tracking-detail-spacer {
        min-height: 2rem;
        border-right: 3px solid #cbd5e0;
    }

    #panel-persediaan-tracking .tracking-detail-content {
        min-width: 0;
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        #panel-persediaan-tracking .tracking-detail-layout {
            grid-template-columns: 44px minmax(0, 1fr);
        }
    }
</style>
