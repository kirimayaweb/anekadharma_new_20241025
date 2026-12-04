<?php
if (!isset($Tbl_penjualan_tab_data)) {
	$Tbl_penjualan_tab_data = isset($Tbl_penjualan_data) ? $Tbl_penjualan_data : array();
}
if (!isset($penjualan_table_id) || trim((string) $penjualan_table_id) === '') {
	$penjualan_table_id = 'tglSPOPFreeze';
}
$penjualan_tampilkan_hpp = ($penjualan_table_id === 'tglSPOPFreeze');
if (!function_exists('tbl_penjualan_render_tgl_dan_badge_bayar')) {
	function tbl_penjualan_proses_bayar_key($proses_bayar)
	{
		$proses = strtolower(trim((string) $proses_bayar));
		return ($proses === 'belum_bayar' || $proses === '') ? 'belum_bayar' : 'terbayar';
	}

	function tbl_penjualan_render_tgl_dan_badge_bayar($tgl_jual, $proses_bayar)
	{
		echo date('d M Y', strtotime($tgl_jual));
		$proses = strtolower(trim((string) $proses_bayar));
		if ($proses === 'belum_bayar' || $proses === '') {
			echo '<span class="penjualan-badge-bayar penjualan-badge-bayar-p" title="Belum terbayar (proses_bayar: belum_bayar)">P</span>';
			return;
		}
		$label_pb = htmlspecialchars((string) $proses_bayar, ENT_QUOTES, 'UTF-8');
		echo '<span class="penjualan-badge-bayar penjualan-badge-bayar-l" title="Terbayarkan / proses: ' . $label_pb . '">L</span>';
	}

	function tbl_penjualan_render_badge_verified_persediaan($verified)
	{
		$v = strtolower(trim((string) $verified));
		if ($v === 'refered manual' || $v === 'manual') {
			echo ' <span class="badge badge-info" title="verified_persediaan=refered manual — terverifikasi manual via Refered">refered manual</span>';
			return;
		}
		if ($v === 'refered' || $v === 'auto' || $v === 'otomatis') {
			echo ' <span class="badge badge-success" title="verified_persediaan=refered — verifikasi otomatis ke persediaan">refered</span>';
			return;
		}
		echo ' <span class="badge badge-warning" title="verified_persediaan kosong — belum terproses ke tabel persediaan">belum persediaan</span>';
	}

	function tbl_penjualan_render_spop($row)
	{
		$spop = isset($row->spop) ? trim((string) $row->spop) : '';
		echo $spop === '' ? '-' : htmlspecialchars($spop, ENT_QUOTES, 'UTF-8');
	}
}
?>
                        <table id="<?php echo htmlspecialchars($penjualan_table_id, ENT_QUOTES, 'UTF-8'); ?>" class="display nowrap penjualan-list-table" style="width:100%">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="text-align:center" width="10px">No</th>
                                    <!-- <th style="text-align:center" width="100px">Action</th> -->
                                    <th rowspan="2">Tgl Jual</th>
                                    <th rowspan="2">nmrkirim</th>
                                    <th rowspan="2">nmrpesan</th>
                                    <th rowspan="2">SPOP</th>

                                    <th rowspan="2">Konsumen</th>
                                    <th rowspan="2">Kode</th>
                                    <th rowspan="2">Nama Barang</th>
                                    <?php if ($penjualan_tampilkan_hpp) : ?>
                                        <th rowspan="2">
                                            HPP Persediaan<br>
                                            <button type="button" class="btn btn-info btn-xs" id="btn-refresh-hpp-persediaan" title="Cek ulang HPP dari persediaan bulan terpilih">
                                                <i class="fa fa-refresh" aria-hidden="true"></i> Periksa HPP
                                            </button>
                                        </th>
                                    <?php endif; ?>
                                    <th rowspan="2">Unit</th>
                                    <th rowspan="2">Satuan</th>
                                    <th rowspan="2">Harga Satuan</th>
                                    <th rowspan="2">Jumlah</th>
                                    <th rowspan="2">Total <br> harga</th>

                                    <!-- Colspan -->
                                    <th colspan="2" style="text-align:center" width="50px">Debit</th>
                                    <th colspan="2" style="text-align:center" width="50px">Kredit</th>
                                </tr>
                                <tr>
                                    <th width="25px">UM PPH PSL 22</th>
                                    <th>Piutang</th>
                                    <th width="25px">Penjualan DPP</th>
                                    <th>Utang PPN</th>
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
                                foreach ($Tbl_penjualan_tab_data as $list_data) {

                                    $GET_tgl_jual = date("d-m-Y", strtotime($list_data->tgl_jual));

                                    if (($start >= 1) and (($compare_nmr_kirim <> $list_data->nmrkirim)  or ($compare_tgl_jual <> $list_data->tgl_jual))) {
                                        // Buat 1 baris untuk total dan background = KUNING

                                ?>


                                        <!-- // Buat 1 baris untuk total dan background = KUNING -->
                                        <tr class="row-penjualan-subtotal">
                                            <td><?php echo ++$start; ?></td>
                                            <td style="background-color:yellow;" align="right"><?php echo "<font color='red'><strong>TOTAL</strong></font>"; ?></td>
                                            <td style="background-color:yellow;" align="left"><?php echo "<font color='red'><strong>" . $compare_nmr_kirim . "</strong></font>"; ?></td>
                                            <td style="background-color:yellow;" align="left"><?php echo "<font color='red'><strong>" . $compare_nmr_pesan . "</strong></font>"; ?></td>
                                            <td style="background-color:yellow;" align="left">-</td>
                                            <td style="background-color:yellow;"></td>
                                            <td style="background-color:yellow;"></td>
                                            <td style="background-color:yellow;"></td>
                                            <?php if ($penjualan_tampilkan_hpp) : ?>
                                                <td style="background-color:yellow;"></td>
                                            <?php endif; ?>
                                            <td style="background-color:yellow;"></td>
                                            <td style="background-color:yellow;"></td>
                                            <td style="background-color:yellow;"></td>
                                            <td style="background-color:yellow;"></td>
                                            <td style="background-color:yellow;" align="right"><?php echo "<font color='red'><strong>" . number_format($Total_Jumlah_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?></td>
                                            <td style="background-color:yellow;" align="right"><?php echo "<font color='red'><strong>" . number_format($Total_UMPPHPSL22_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?></td>
                                            <td style="background-color:yellow;" align="right"><?php echo "<font color='red'><strong>" . number_format($Total_piutang_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?></td>
                                            <td style="background-color:yellow;" align="right"><?php echo "<font color='red'><strong>" . number_format($Total_penjualandpp_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?></td>
                                            <td style="background-color:yellow;" align="right"><?php echo "<font color='red'><strong>" . number_format($Total_utangppn_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?></td>
                                            <?php
                                            $Total_Jumlah_per_nmrkirim = 0;
                                            $Total_UMPPHPSL22_per_nmrkirim = 0;
                                            $Total_piutang_per_nmrkirim = 0;
                                            $Total_penjualandpp_per_nmrkirim = 0;
                                            $Total_utangppn_per_nmrkirim = 0;
                                            ?>
                                        </tr>

                                        <!-- Tgl Jual & nmrpesan baru -->

                                        <tr class="row-penjualan-data" data-penjualan-id="<?php echo (int) $list_data->id; ?>" data-proses-bayar="<?php echo htmlspecialchars(tbl_penjualan_proses_bayar_key(isset($list_data->proses_bayar) ? $list_data->proses_bayar : ''), ENT_QUOTES, 'UTF-8'); ?>">

                                            <td><?php echo ++$start; ?></td>
                                            <td class="col-tgl-jual-penjualan">
                                                <?php
                                                tbl_penjualan_render_tgl_dan_badge_bayar($list_data->tgl_jual, isset($list_data->proses_bayar) ? $list_data->proses_bayar : '');
                                                if (isset($penjualan_table_id) && $penjualan_table_id === 'tglSPOPFreezeBelumPersediaan') {
                                                    tbl_penjualan_render_badge_verified_persediaan(isset($list_data->verified_persediaan) ? $list_data->verified_persediaan : '');
                                                } elseif (property_exists($list_data, 'verified_persediaan') && function_exists('tbl_penjualan_is_belum_verified_persediaan') && tbl_penjualan_is_belum_verified_persediaan($list_data)) {
                                                    tbl_penjualan_render_badge_verified_persediaan(isset($list_data->verified_persediaan) ? $list_data->verified_persediaan : '');
                                                }
                                                $date_tgl_jual = date("Y-m-d", strtotime($list_data->tgl_jual));
                                                ?>
                                            </td>

                                            <!-- Kolom Nomor Kirim -->
                                            <td>
                                                <?php
                                                echo $list_data->nmrkirim;

                                                echo "<br/>";

                                                echo anchor(site_url('Tbl_penjualan/cetak_penjualan_per_uuid_penjualan/' . $list_data->uuid_penjualan . '/' . $date_tgl_jual . '/' . $list_data->nmrkirim), '<i class="fa fa-pencil-square-o" aria-hidden="true">Cetak </i>', 'class="btn btn-success btn-xs"  target="_blank"');

                                                // echo anchor(site_url('Tbl_penjualan/kasir_penjualan/' . $list_data->uuid_penjualan . '/' . $date_tgl_jual . '/' . $list_data->nmrkirim), '<i class="fa fa-pencil-square-o" aria-hidden="true">Tambah </i>', 'class="btn btn-danger btn-xs"  target="_blank"');

                                                echo anchor(site_url('tbl_penjualan/kasir_penjualan/' . $list_data->uuid_penjualan), '<i class="fa fa-pencil-square-o" aria-hidden="true">Ubah Data</i>', 'class="btn btn-warning btn-xs"  ');


                                                ?>
                                            </td>

                                            <td align="left">
                                                <?php
                                                echo $list_data->nmrpesan;
                                                echo "<br/>";

                                                // echo anchor(site_url('tbl_penjualan/update_penjualan/' . $list_data->uuid_penjualan_proses), '<i class="fa fa-pencil-square-o" aria-hidden="true">Ubah</i>', 'class="btn btn-warning btn-xs"  ');
                                                // echo "";
                                                // HAPUS
                                                // echo anchor(site_url('tbl_penjualan/delete/' . $list_data->id), 'Hapus', 'onclick="javasciprt: return confirm(\'Anda Yakin Akan Menghapus Data Penjualan ini ?\')" ');
                                                ?>
                                            </td>

                                            <td align="left"><?php tbl_penjualan_render_spop($list_data); ?></td>
                                            <td align="left"> <?php echo $list_data->konsumen_nama; ?> </td>


                                            <td align="left"><?php echo $list_data->kode_barang; ?></td>
                                            <td align="left"><?php echo $list_data->nama_barang; ?></td>
                                            <?php if ($penjualan_tampilkan_hpp) : ?>
                                                <td align="right" data-order="<?php echo isset($list_data->hpp_persediaan) && $list_data->hpp_persediaan !== null && $list_data->hpp_persediaan !== '' ? number_format(round((float) $list_data->hpp_persediaan, 2), 2, '.', '') : ''; ?>">
                                                    <?php
                                                    $hpp_tersedia = isset($list_data->hpp_persediaan)
                                                        && $list_data->hpp_persediaan !== null
                                                        && trim((string) $list_data->hpp_persediaan) !== '';
                                                    if ($hpp_tersedia) {
                                                        $hpp_persediaan = round((float) $list_data->hpp_persediaan, 2);
                                                        $hpp_sama_harga = ($hpp_persediaan === round((float) $list_data->harga_satuan, 2));
                                                        $hpp_tampil = number_format($hpp_persediaan, 2, ',', '.');
                                                        $hpp_style = $hpp_sama_harga ? 'color:#dc3545;font-weight:bold;' : '';
                                                    } else {
                                                        $hpp_tampil = '';
                                                        $hpp_style = '';
                                                    }
                                                    ?>
                                                    <?php if ($hpp_tersedia) : ?>
                                                        <span style="<?php echo $hpp_style; ?>"><?php echo htmlspecialchars($hpp_tampil, ENT_QUOTES, 'UTF-8'); ?></span>
                                                    <?php else : ?>
                                                        <button type="button" class="btn btn-info btn-xs btn-hpp-persediaan-reference"
                                                            data-id-penjualan="<?php echo (int) $list_data->id; ?>"
                                                            title="Pilih HPP dari data persediaan">
                                                            <i class="fa fa-link" aria-hidden="true"></i> Referensi HPP
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif; ?>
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

                                                // umpphpsl22
                                                $x_var_umpphpsl22 = 1.351351;
                                                $umpphpsl22_per_nmrkirim = ($jumlah_per_nmrkirim * $x_var_umpphpsl22) / 100;
                                                $Total_UMPPHPSL22_per_nmrkirim = $Total_UMPPHPSL22_per_nmrkirim + $umpphpsl22_per_nmrkirim;
                                                $TOTAL_ALL_UMPPHPSL22 = $TOTAL_ALL_UMPPHPSL22 + $umpphpsl22_per_nmrkirim;

                                                $x_piutang_percentage = 11.261261;
                                                $piutang_per_nmrkirim = ($jumlah_per_nmrkirim - (($jumlah_per_nmrkirim * $x_piutang_percentage) / 100));
                                                $Total_piutang_per_nmrkirim = $Total_piutang_per_nmrkirim + $piutang_per_nmrkirim;
                                                $TOTAL_ALL_piutang = $TOTAL_ALL_piutang + $piutang_per_nmrkirim;

                                                $x_penjualandpp_percentage = 90.090090;
                                                $penjualandpp_per_nmrkirim = ($jumlah_per_nmrkirim * $x_penjualandpp_percentage) / 100;
                                                $Total_penjualandpp_per_nmrkirim = $Total_penjualandpp_per_nmrkirim + $penjualandpp_per_nmrkirim;
                                                $TOTAL_ALL_penjualandpp = $TOTAL_ALL_penjualandpp + $penjualandpp_per_nmrkirim;


                                                $x_utangppn_percentage = 9.909910;
                                                $utangppn_per_nmrkirim = ($jumlah_per_nmrkirim * $x_utangppn_percentage) / 100;
                                                $Total_utangppn_per_nmrkirim = $Total_utangppn_per_nmrkirim + $utangppn_per_nmrkirim;
                                                $TOTAL_ALL_utangppn = $TOTAL_ALL_utangppn + $utangppn_per_nmrkirim;

                                                ?>

                                            </td>

                                            <td align="right"> <?php echo nominal($jumlah_per_nmrkirim); ?> </td>
                                            <td align="right">
                                                <?php
                                                // echo nominal($umpphpsl22_per_nmrkirim); 
                                                echo number_format($umpphpsl22_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>

                                            <td align="right">
                                                <?php
                                                // echo nominal($piutang_per_nmrkirim);
                                                echo number_format($piutang_per_nmrkirim, 2, ',', '.');
                                                ?></td>

                                            <td align="right">
                                                <?php
                                                // echo nominal($penjualandpp_per_nmrkirim);
                                                echo number_format($penjualandpp_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>
                                            <td align="right">
                                                <?php
                                                // echo nominal($utangppn_per_nmrkirim);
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

                                        <tr class="row-penjualan-data" data-penjualan-id="<?php echo (int) $list_data->id; ?>" data-proses-bayar="<?php echo htmlspecialchars(tbl_penjualan_proses_bayar_key(isset($list_data->proses_bayar) ? $list_data->proses_bayar : ''), ENT_QUOTES, 'UTF-8'); ?>">

                                            <td><?php echo ++$start; ?></td>
                                            <td class="col-tgl-jual-penjualan">
                                                <?php
                                                tbl_penjualan_render_tgl_dan_badge_bayar($list_data->tgl_jual, isset($list_data->proses_bayar) ? $list_data->proses_bayar : '');
                                                if (isset($penjualan_table_id) && $penjualan_table_id === 'tglSPOPFreezeBelumPersediaan') {
                                                    tbl_penjualan_render_badge_verified_persediaan(isset($list_data->verified_persediaan) ? $list_data->verified_persediaan : '');
                                                } elseif (property_exists($list_data, 'verified_persediaan') && function_exists('tbl_penjualan_is_belum_verified_persediaan') && tbl_penjualan_is_belum_verified_persediaan($list_data)) {
                                                    tbl_penjualan_render_badge_verified_persediaan(isset($list_data->verified_persediaan) ? $list_data->verified_persediaan : '');
                                                }
                                                $date_tgl_jual = date("Y-m-d", strtotime($list_data->tgl_jual));
                                                ?>
                                            </td>

                                            <td>
                                                <?php
                                                echo $list_data->nmrkirim;
                                                echo "<br/>";

                                                echo anchor(site_url('Tbl_penjualan/cetak_penjualan_per_uuid_penjualan/' . $list_data->uuid_penjualan . '/' . $date_tgl_jual . '/' . $list_data->nmrkirim), '<i class="fa fa-pencil-square-o" aria-hidden="true">Cetak </i>', 'class="btn btn-success btn-xs"  target="_blank"');

                                                // echo anchor(site_url('Tbl_penjualan/kasir_penjualan/' . $list_data->uuid_penjualan . '/' . $date_tgl_jual . '/' . $list_data->nmrkirim), '<i class="fa fa-pencil-square-o" aria-hidden="true">Tambah </i>', 'class="btn btn-danger btn-xs"  target="_blank"');

                                                // echo "<br/>";

                                                echo anchor(site_url('tbl_penjualan/kasir_penjualan/' . $list_data->uuid_penjualan), '<i class="fa fa-pencil-square-o" aria-hidden="true">Ubah Data</i>', 'class="btn btn-warning btn-xs"  ');
                                                // echo "";
                                                //    HAPUS
                                                // echo anchor(site_url('tbl_penjualan/delete/' . $list_data->id), 'Hapus', 'onclick="javasciprt: return confirm(\'Anda Yakin Akan Menghapus Data Penjualan ini ?\')" ');
                                                ?>
                                            </td>
                                            <td align="left">
                                                <?php
                                                echo $list_data->nmrpesan;
                                                ?>
                                            </td>

                                            <td align="left"><?php tbl_penjualan_render_spop($list_data); ?></td>
                                            <td align="left"> <?php echo $list_data->konsumen_nama; ?> </td>


                                            <td align="left"><?php echo $list_data->kode_barang; ?></td>
                                            <td align="left"><?php echo $list_data->nama_barang; ?></td>
                                            <?php if ($penjualan_tampilkan_hpp) : ?>
                                                <td align="right" data-order="<?php echo isset($list_data->hpp_persediaan) && $list_data->hpp_persediaan !== null && $list_data->hpp_persediaan !== '' ? number_format(round((float) $list_data->hpp_persediaan, 2), 2, '.', '') : ''; ?>">
                                                    <?php
                                                    $hpp_tersedia = isset($list_data->hpp_persediaan)
                                                        && $list_data->hpp_persediaan !== null
                                                        && trim((string) $list_data->hpp_persediaan) !== '';
                                                    if ($hpp_tersedia) {
                                                        $hpp_persediaan = round((float) $list_data->hpp_persediaan, 2);
                                                        $hpp_sama_harga = ($hpp_persediaan === round((float) $list_data->harga_satuan, 2));
                                                        $hpp_tampil = number_format($hpp_persediaan, 2, ',', '.');
                                                        $hpp_style = $hpp_sama_harga ? 'color:#dc3545;font-weight:bold;' : '';
                                                    } else {
                                                        $hpp_tampil = '';
                                                        $hpp_style = '';
                                                    }
                                                    ?>
                                                    <?php if ($hpp_tersedia) : ?>
                                                        <span style="<?php echo $hpp_style; ?>"><?php echo htmlspecialchars($hpp_tampil, ENT_QUOTES, 'UTF-8'); ?></span>
                                                    <?php else : ?>
                                                        <button type="button" class="btn btn-info btn-xs btn-hpp-persediaan-reference"
                                                            data-id-penjualan="<?php echo (int) $list_data->id; ?>"
                                                            title="Pilih HPP dari data persediaan">
                                                            <i class="fa fa-link" aria-hidden="true"></i> Referensi HPP
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif; ?>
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

                                                // umpphpsl22
                                                $x_var_umpphpsl22 = 1.351351;
                                                $umpphpsl22_per_nmrkirim = ($jumlah_per_nmrkirim * $x_var_umpphpsl22) / 100;
                                                $Total_UMPPHPSL22_per_nmrkirim = $Total_UMPPHPSL22_per_nmrkirim + $umpphpsl22_per_nmrkirim;
                                                $TOTAL_ALL_UMPPHPSL22 = $TOTAL_ALL_UMPPHPSL22 + $umpphpsl22_per_nmrkirim;

                                                $x_piutang_percentage = 11.261261;
                                                $piutang_per_nmrkirim = ($jumlah_per_nmrkirim - (($jumlah_per_nmrkirim * $x_piutang_percentage) / 100));
                                                $Total_piutang_per_nmrkirim = $Total_piutang_per_nmrkirim + $piutang_per_nmrkirim;
                                                $TOTAL_ALL_piutang = $TOTAL_ALL_piutang + $piutang_per_nmrkirim;

                                                $x_penjualandpp_percentage = 90.090090;
                                                $penjualandpp_per_nmrkirim = ($jumlah_per_nmrkirim * $x_penjualandpp_percentage) / 100;
                                                $Total_penjualandpp_per_nmrkirim = $Total_penjualandpp_per_nmrkirim + $penjualandpp_per_nmrkirim;
                                                $TOTAL_ALL_penjualandpp = $TOTAL_ALL_penjualandpp + $penjualandpp_per_nmrkirim;


                                                $x_utangppn_percentage = 9.909910;
                                                $utangppn_per_nmrkirim = ($jumlah_per_nmrkirim * $x_utangppn_percentage) / 100;
                                                $Total_utangppn_per_nmrkirim = $Total_utangppn_per_nmrkirim + $utangppn_per_nmrkirim;
                                                $TOTAL_ALL_utangppn = $TOTAL_ALL_utangppn + $utangppn_per_nmrkirim;

                                                ?>

                                            </td>

                                            <td align="right">
                                                <?php
                                                // echo nominal($jumlah_per_nmrkirim); 
                                                echo number_format($jumlah_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>
                                            <td align="right">
                                                <?php
                                                // echo nominal($umpphpsl22_per_nmrkirim); 
                                                echo number_format($umpphpsl22_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>

                                            <td align="right">
                                                <?php
                                                // echo nominal($piutang_per_nmrkirim);
                                                echo number_format($piutang_per_nmrkirim, 2, ',', '.');
                                                ?></td>

                                            <td align="right">
                                                <?php
                                                // echo nominal($penjualandpp_per_nmrkirim);
                                                echo number_format($penjualandpp_per_nmrkirim, 2, ',', '.');
                                                ?>
                                            </td>
                                            <td align="right">
                                                <?php
                                                // echo nominal($utangppn_per_nmrkirim);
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
                                    <?php if ($penjualan_tampilkan_hpp) : ?>
                                        <td></td>
                                    <?php endif; ?>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="background-color:yellow; text-align: right" align="right">
                                        <?php echo "<font color='red'><strong>" . number_format($Total_Jumlah_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?>
                                    </td>
                                    <td style="background-color:yellow; text-align: right" align="right">
                                        <?php echo "<font color='red'><strong>" . number_format($Total_UMPPHPSL22_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?>
                                    </td>
                                    <td style="background-color:yellow;" align="right">
                                        <?php echo "<font color='red'><strong>" . number_format($Total_piutang_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?>
                                    </td>
                                    <td style="background-color:yellow;" align="right">
                                        <?php echo "<font color='red'><strong>" . number_format($Total_penjualandpp_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?>
                                    </td>
                                    <td style="background-color:yellow;" align="right">
                                        <?php echo "<font color='red'><strong>" . number_format($Total_utangppn_per_nmrkirim, 2, ',', '.') . "</strong></font>"; ?>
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
                                    <?php if ($penjualan_tampilkan_hpp) : ?>
                                        <th></th>
                                    <?php endif; ?>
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
