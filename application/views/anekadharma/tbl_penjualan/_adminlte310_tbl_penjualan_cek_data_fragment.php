<div id="penjualan-cek-data-status" class="alert alert-info py-2" role="status" aria-live="polite">
	Memuat data penjualan dan persediaan...
</div>
<div id="penjualan-cek-data-results"></div>
<div class="modal fade" id="penjualan-cek-data-manual-modal" tabindex="-1" role="dialog" aria-labelledby="penjualanCekDataManualTitle" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document" style="max-width:96%;">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white py-2">
				<h5 class="modal-title" id="penjualanCekDataManualTitle">Proses Penjualan ke Persediaan</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button>
			</div>
			<div class="modal-body">
				<div id="penjualan-cek-data-manual-alert"></div>
				<p id="penjualan-cek-data-manual-meta" class="small text-muted"></p>
				<div id="penjualan-cek-data-manual-loading" class="text-center text-muted py-3 d-none">
					<i class="fas fa-spinner fa-spin"></i> Mencari persediaan yang sesuai...
				</div>
				<div class="table-responsive">
					<table class="table table-sm table-bordered table-striped">
						<thead class="thead-light">
							<tr><th>Pilih</th><th>Skor</th><th>ID</th><th>UUID Persediaan</th><th>Nama Barang</th><th>Satuan</th><th>HPP</th><th>SA</th><th>Beli</th><th>Total 10</th><th>Penjualan</th></tr>
						</thead>
						<tbody id="penjualan-cek-data-manual-candidates"></tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer py-2">
				<button type="button" id="penjualan-cek-data-manual-apply" class="btn btn-primary" disabled>
					<i class="fas fa-check mr-1"></i> Proses ke Persediaan
				</button>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<script>
(function($) {
	'use strict';

	if (!$) {
		return;
	}

	var loadUrl = <?php echo json_encode(site_url('Persediaan/ajax_cek_data_generate_load')); ?>;
	var candidateUrl = <?php echo json_encode(site_url('Persediaan/ajax_gen_penjualan_cari_persediaan_mirip')); ?>;
	var applyUrl = <?php echo json_encode(site_url('Persediaan/ajax_gen_penjualan_apply_persediaan')); ?>;
	var requestVersion = 0;
	var loadedMonth = '';
	var snapshotUnitColumns = [];
	var manualState = { idPenjualan: 0, idPersediaan: 0, month: '', candidates: {}, sale: null, loadingCandidates: false };

	function escapeHtml(value) {
		return String(value == null ? '' : value)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;')
			.replace(/'/g, '&#039;');
	}

	function currentMonth() {
		var input = document.getElementById('bulan_selected');
		return input ? String(input.value || '') : '';
	}

	function setStatus(message, type) {
		var $status = $('#penjualan-cek-data-status');
		$status.removeClass('alert-info alert-success alert-warning alert-danger')
			.addClass('alert-' + (type || 'info'))
			.text(message || '');
	}

	function destroyTables() {
		var $results = $('#penjualan-cek-data-results');
		if ($.fn.DataTable && $.fn.DataTable.isDataTable) {
			$results.find('table').each(function() {
				if ($.fn.DataTable.isDataTable(this)) {
					$(this).DataTable().destroy();
				}
			});
		}
		$results.empty();
	}

	function formatNumber(value) {
		var number = Number(value);
		if (!isFinite(number)) {
			number = 0;
		}
		return number.toLocaleString('id-ID', { maximumFractionDigits: 2 });
	}

	function normalizeData(res) {
		if (res && res.rekap_data) {
			return res.rekap_data;
		}
		var source = res && res.summary_tables ? res.summary_tables : {};
		var data = {};
		Object.keys(source).forEach(function(key) {
			if (key.indexOf('generate_rekap_') === 0 && /_rows$/.test(key)) {
				data[key.substring('generate_rekap_'.length)] = source[key];
			}
		});
		var metaRows = source.generate_rekap_meta;
		if (Array.isArray(metaRows) && metaRows[0] && typeof metaRows[0] === 'object') {
			data = $.extend({}, metaRows[0], data);
		}
		return data;
	}

	function makeTable($wrap, id, title, headers, rows, numericColumns, sumColumns, orderColumn, actionColumn, actionMonth) {
		var html = '<section class="card card-outline card-primary mb-4">'
			+ '<div class="card-header py-2"><strong>' + escapeHtml(title) + '</strong>'
			+ ' <span class="badge badge-secondary">' + rows.length + '</span></div>'
			+ '<div class="card-body p-2"><div class="table-responsive">'
			+ '<table id="' + id + '" class="table table-sm table-bordered table-striped table-hover display nowrap" style="width:100%;">'
			+ '<thead><tr>';
		headers.forEach(function(label) {
			html += '<th>' + escapeHtml(label) + '</th>';
		});
		html += '</tr></thead><tbody></tbody><tfoot><tr>';
		headers.forEach(function(label, index) {
			html += '<th' + (sumColumns.indexOf(index) >= 0 ? ' class="text-right"' : '') + '>'
				+ (index === 0 ? 'TOTAL' : '') + '</th>';
		});
		html += '</tr></tfoot></table></div></div></section>';
		$wrap.append(html);

		if (!$.fn.DataTable) {
			return;
		}
		var columnDefs = headers.map(function(label, index) {
			return {
				data: index,
				className: numericColumns.indexOf(index) >= 0 ? 'text-right' : '',
				render: function(value, type, row) {
					if (index === actionColumn && type === 'display') {
						var saleId = parseInt(row[0], 10) || 0;
						var status = String(row[10] || '').toUpperCase();
						var qty = Number(row[5]) || 0;
						if (qty <= 0 || status.indexOf('STOK KURANG') >= 0) {
							var reason = qty <= 0 ? 'Jumlah tidak valid' : 'Stok tidak cukup';
							return '<button type="button" class="btn btn-primary btn-sm" disabled title="'
								+ reason + '">' + reason + '</button>';
						}
						return '<button type="button" class="btn btn-primary btn-sm btn-penjualan-cek-data-manual"'
							+ ' data-id-penjualan="' + saleId + '" data-bulan="' + escapeHtml(actionMonth || '') + '"'
							+ ' data-nama="' + escapeHtml(row[4] || '') + '" data-satuan="' + escapeHtml(row[6] || '') + '"'
							+ ' data-jumlah="' + escapeHtml(row[5] || '') + '">Proses ke Persediaan</button>';
					}
					if (type !== 'display') {
						return value == null ? '' : value;
					}
					return numericColumns.indexOf(index) >= 0
						? formatNumber(value)
						: escapeHtml(value);
				}
			};
		});
		$('#' + id).DataTable({
			data: rows,
			columns: columnDefs,
			autoWidth: false,
			order: [[orderColumn, 'asc']],
			pageLength: 10,
			lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
			scrollX: true,
			language: {
				emptyTable: 'Tidak ada data untuk bulan ini',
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
					$(api.column(index).footer()).text(formatNumber(total));
				});
			}
		});
	}

	function renderSnapshot(res, month) {
		var data = normalizeData(res);
		var verify = res.v2_verify && res.v2_verify.ok ? res.v2_verify : {};
		var unitColumns = Array.isArray(data.unit_columns) ? data.unit_columns : [];
		snapshotUnitColumns = unitColumns.slice();
		manualState.month = data.bulan_target || res.bulan || month;
		var stockRows = Array.isArray(data.penjualan_updated_rows) ? data.penjualan_updated_rows : [];
		var salesRows = Array.isArray(data.penjualan_rows) ? data.penjualan_rows : [];
		var labelMonth = data.bulan_target_label || month;
		var headers = ['ID', 'Tanggal Beli', 'Nama Barang', 'Satuan', 'HPP', 'SA', 'Beli',
			'Produksi', 'Bahan Produksi', 'Pecah Satuan', 'Bahan Pecah Satuan', 'Penjualan']
			.concat(unitColumns, ['Total 10', 'Nilai Persediaan']);
		var finalInventoryRows = stockRows.map(function(row) {
			return [row.id, row.tanggal_beli, row.namabarang, row.satuan,
				Number(row.hpp) || 0, Number(row.sa) || 0, Number(row.beli) || 0,
				Number(row.produksi) || 0, Number(row.bahan_produksi) || 0,
				Number(row.pecah_satuan_masuk) || 0, Number(row.pecah_satuan) || 0,
				Number(row.penjualan) || 0]
				.concat(unitColumns.map(function(field) { return Number(row[field]) || 0; }),
					[Number(row.total_10) || 0, Number(row.nilai_persediaan) || 0]);
		});
		var manuallyProcessedIds = {};
		(Array.isArray(res.manual_processed_penjualan_ids) ? res.manual_processed_penjualan_ids : [])
			.forEach(function(id) {
				manuallyProcessedIds[parseInt(id, 10) || 0] = true;
			});
		var unmatchedSource = salesRows.length
			? salesRows
			: (Array.isArray(verify.penjualan_unmatched) ? verify.penjualan_unmatched : []);
		var unmatchedSales = unmatchedSource.filter(function(row) {
			if (!row) {
				return false;
			}
			var id = parseInt(row.id || row.id_penjualan, 10) || 0;
			if (manuallyProcessedIds[id]) {
				return false;
			}
			if (salesRows.length && (row.status === 'COCOK'
				|| String(row.status || '').indexOf('JASA - ') === 0)) {
				return false;
			}
			return true;
		});
		var unmatchedRows = unmatchedSales.map(function(row) {
			return [row.id || row.id_penjualan || '', '', row.tgl_jual || row.tanggal_jual || '',
				row.nmrkirim || row.nomor_kirim || '', row.nama_barang || row.namabarang || '',
				Number(row.jumlah || row.qty) || 0, row.satuan || '',
				Number(row.hpp_persediaan || row.match_hpp || row.hpp) || 0, row.unit || '',
				row.uuid_persediaan || '', row.status || '', row.detail || row.keterangan || ''];
		});
		var unmatchedHeaders = ['ID', 'Aksi', 'Tgl Jual', 'No. Kirim', 'Nama Barang', 'Jumlah',
			'Satuan', 'HPP Persediaan', 'Unit', 'UUID Persediaan', 'Status', 'Masalah / Detail'];

		destroyTables();
		var $results = $('#penjualan-cek-data-results');
		makeTable($results, 'penjualan-cek-data-final-inventory',
			'9. Hasil Akhir Persediaan Setelah Semua Proses ' + labelMonth,
			headers, finalInventoryRows,
			headers.map(function(_, i) { return i; }).filter(function(i) { return i === 0 || i >= 4; }),
			[5, 6, 7, 8, 9, 10, 11].concat(
				unitColumns.map(function(_, i) { return 12 + i; }),
				[headers.length - 2, headers.length - 1]
			), 2);
		makeTable($results, 'penjualan-cek-data-unmatched-sales',
			'10. Data Penjualan Belum Masuk ke Persediaan ' + labelMonth,
			unmatchedHeaders, unmatchedRows, [0, 5, 7], [5], 2, 1, manualState.month);

		if (!stockRows.length && !unmatchedRows.length) {
			setStatus(res.message || 'Belum ada data persediaan atau penjualan yang belum masuk untuk bulan ini.', 'warning');
		} else {
			var headerInfo = res.header || {};
			var generatedAt = headerInfo.tanggal_selesai || headerInfo.tanggal_klik_generate || '';
			setStatus((res.message || 'Snapshot riwayat generate berhasil dimuat.')
				+ (generatedAt ? ' Waktu generate: ' + generatedAt + '.' : ''), 'success');
		}
	}

	function showManualAlert(message, type) {
		$('#penjualan-cek-data-manual-alert').html(
			'<div class="alert alert-' + (type || 'danger') + ' py-2 mb-2">' + escapeHtml(message) + '</div>'
		);
	}

	function showManualProcessingProgress() {
		var message = 'Memperbarui stok dan referensi penjualan. Mohon tunggu...';
		if (typeof Swal === 'undefined') {
			setStatus(message, 'info');
			return;
		}
		Swal.fire({
			title: 'Sedang memproses penjualan',
			html: '<p>' + escapeHtml(message) + '</p>'
				+ '<div class="progress" style="height:18px;">'
				+ '<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" '
				+ 'aria-valuemin="0" aria-valuemax="100" style="width:100%;">Memproses...</div></div>',
			showConfirmButton: false,
			allowOutsideClick: false,
			allowEscapeKey: false,
			didOpen: function() {
				Swal.showLoading();
			}
		});
	}

	function showManualProcessSuccess(message) {
		if (typeof Swal === 'undefined') {
			setStatus(message, 'success');
			window.setTimeout(loadSnapshot, 2000);
			return;
		}
		Swal.fire({
			icon: 'success',
			title: 'Berhasil diproses',
			text: message,
			confirmButtonText: 'OK',
			timer: 2000,
			timerProgressBar: true,
			allowOutsideClick: false,
			allowEscapeKey: false
		}).then(function() {
			loadSnapshot();
		});
	}

	function openManualProcess(button) {
			if (manualState.loadingCandidates) {
				return;
			}
			var id = parseInt($(button).data('id-penjualan'), 10) || 0;
			manualState = {
				idPenjualan: id,
				idPersediaan: 0,
				month: String($(button).data('bulan') || ''),
				candidates: {},
				loadingCandidates: true,
				sale: {
					nama: String($(button).data('nama') || ''),
					satuan: String($(button).data('satuan') || ''),
					jumlah: String($(button).data('jumlah') || '')
				}
			};
			var $trigger = $(button).prop('disabled', true);
			$('#penjualan-cek-data-manual-alert').empty();
			$('#penjualan-cek-data-manual-candidates').empty();
			$('#penjualan-cek-data-manual-meta').text(
				'Penjualan ID ' + id + ': ' + manualState.sale.nama + ' / ' + manualState.sale.satuan
				+ ' — jumlah ' + manualState.sale.jumlah + ', bulan ' + manualState.month
			);
			$('#penjualan-cek-data-manual-apply').prop('disabled', true);
			$('#penjualan-cek-data-manual-modal').modal('show');
			$('#penjualan-cek-data-manual-loading').removeClass('d-none');
			$.ajax({
				url: candidateUrl,
				type: 'POST',
				dataType: 'json',
				timeout: 30000,
				data: { bulan: manualState.month, id_penjualan: id }
			}).done(function(res) {
				if (!res || !res.ok) {
					showManualAlert(res && res.message ? res.message : 'Gagal memuat kandidat persediaan.');
					return;
				}
				manualState.sale = res.penjualan || manualState.sale;
				var rows = Array.isArray(res.rows) ? res.rows : [];
				if (!rows.length) {
					showManualAlert('Tidak ditemukan persediaan mirip pada bulan terpilih.', 'warning');
					return;
				}
				var html = '';
				var hasMissingUuid = false;
				rows.forEach(function(row) {
					var idPersediaan = parseInt(row.id, 10) || 0;
					var uuidPersediaan = String(row.uuid_persediaan || '').trim();
					var canProcess = row.can_process !== false && uuidPersediaan !== '';
					if (!canProcess) {
						hasMissingUuid = true;
					}
					manualState.candidates[idPersediaan] = row;
					html += '<tr><td><input type="radio" name="penjualan-cek-data-persediaan" value="'
						+ idPersediaan + '"' + (canProcess ? '' : ' disabled title="UUID persediaan kosong"')
						+ '></td><td>' + escapeHtml(row.score || '') + '</td><td>'
						+ idPersediaan + '</td><td>' + (canProcess ? escapeHtml(uuidPersediaan) : '<span class="text-danger">Kosong</span>')
						+ '</td><td>' + escapeHtml(row.namabarang || '') + '</td><td>'
						+ escapeHtml(row.satuan || '') + '</td><td class="text-right">' + formatNumber(row.hpp)
						+ '</td><td class="text-right">' + formatNumber(row.sa) + '</td><td class="text-right">'
						+ formatNumber(row.beli) + '</td><td class="text-right">' + formatNumber(row.total_10)
						+ '</td><td class="text-right">' + formatNumber(row.penjualan) + '</td></tr>';
				});
				$('#penjualan-cek-data-manual-candidates').html(html);
				if (hasMissingUuid) {
					showManualAlert('Kandidat dengan UUID kosong tidak dapat dipilih. UUID kandidat tersebut perlu diperbaiki terlebih dahulu.', 'warning');
				}
			}).fail(function(xhr) {
				var message = xhr.statusText === 'timeout'
					? 'Pencarian persediaan terlalu lama. Silakan coba kembali.'
					: (xhr.responseJSON && xhr.responseJSON.message
						? xhr.responseJSON.message
						: 'Gagal menghubungi server untuk memuat persediaan.');
				showManualAlert(message);
			}).always(function() {
				manualState.loadingCandidates = false;
				$trigger.prop('disabled', false);
				$('#penjualan-cek-data-manual-loading').addClass('d-none');
			});
	}

	function applyManualProcess() {
			var candidate = manualState.candidates[manualState.idPersediaan];
			if (manualState.processing) {
				return;
			}
			if (!candidate || candidate.can_process === false
				|| String(candidate.uuid_persediaan || '').trim() === '') {
				showManualAlert('UUID persediaan kosong; kandidat ini tidak dapat diproses.');
				return;
			}
			manualState.processing = true;
			var $button = $('#penjualan-cek-data-manual-apply').prop('disabled', true);
			showManualProcessingProgress();
			$.ajax({
				url: applyUrl,
				type: 'POST',
				dataType: 'json',
				data: {
					bulan: manualState.month,
					id_penjualan: manualState.idPenjualan,
					id_persediaan: manualState.idPersediaan
				}
			}).done(function(res) {
				if (!res || !res.ok) {
					if (typeof Swal !== 'undefined') {
						Swal.close();
					}
					manualState.processing = false;
					showManualAlert(res && res.message ? res.message : 'Gagal memproses penjualan.');
					$button.prop('disabled', false);
					return;
				}
				$('#penjualan-cek-data-manual-modal').modal('hide');
				manualState.processing = false;
				showManualProcessSuccess(res.message || 'Penjualan berhasil diproses ke persediaan.');
			}).fail(function(xhr) {
				var message = xhr.responseJSON && xhr.responseJSON.message
					? xhr.responseJSON.message
					: 'Gagal menghubungi server untuk memproses penjualan.';
				if (typeof Swal !== 'undefined') {
					Swal.close();
				}
				manualState.processing = false;
				showManualAlert(message);
				$button.prop('disabled', false);
			});
	}

	function loadSnapshot() {
		var month = currentMonth();
		var version = ++requestVersion;
		if (!/^\d{4}-(0[1-9]|1[0-2])$/.test(month)) {
			destroyTables();
			setStatus('Bulan pada filter Penjualan tidak valid.', 'warning');
			return;
		}
		setStatus('Memuat data persediaan dan penjualan...', 'info');
		$.ajax({
			url: loadUrl,
			type: 'POST',
			dataType: 'json',
			data: { bulan: month }
		}).done(function(res) {
			if (version !== requestVersion) {
				return;
			}
			if (!res || !res.ok) {
				destroyTables();
				setStatus(res && res.message ? res.message : 'Gagal memuat snapshot riwayat generate.', 'danger');
				return;
			}
			if (!res.found) {
				if (res.rekap_data) {
					renderSnapshot(res, month);
					loadedMonth = month;
				} else {
					destroyTables();
					setStatus(res.message || 'Belum ada data untuk bulan ini.', 'warning');
				}
				return;
			}
			renderSnapshot(res, month);
			loadedMonth = month;
		}).fail(function(xhr) {
			if (version !== requestVersion) {
				return;
			}
			destroyTables();
			var message = xhr.responseJSON && xhr.responseJSON.message
				? xhr.responseJSON.message
				: 'Tidak dapat memuat snapshot riwayat generate.';
			setStatus(message, 'danger');
		});
	}

	function initializeCheckData() {
		$(document).off('click.penjualanCekDataManual', '.btn-penjualan-cek-data-manual')
			.on('click.penjualanCekDataManual', '.btn-penjualan-cek-data-manual', function(event) {
				event.preventDefault();
				event.stopPropagation();
			openManualProcess(this);
		});
		$(document).off('change.penjualanCekDataManual', 'input[name="penjualan-cek-data-persediaan"]')
			.on('change.penjualanCekDataManual', 'input[name="penjualan-cek-data-persediaan"]', function() {
			var idPersediaan = parseInt($(this).val(), 10) || 0;
			var candidate = manualState.candidates[idPersediaan];
			manualState.idPersediaan = candidate && candidate.can_process !== false
				&& String(candidate.uuid_persediaan || '').trim() !== '' ? idPersediaan : 0;
			$('#penjualan-cek-data-manual-apply').prop('disabled', manualState.idPersediaan < 1);
		});
		$('#penjualan-cek-data-manual-apply').off('click.penjualanCekDataManual')
			.on('click.penjualanCekDataManual', applyManualProcess);
		$('#penjualan-proses-bayar-tabs a[href="#tab-penjualan-cek-data"]')
			.off('shown.bs.tab.penjualanCekDataManual')
			.on('shown.bs.tab.penjualanCekDataManual', function() {
			if (loadedMonth !== currentMonth()) {
				loadSnapshot();
				return;
			}
			$('#penjualan-cek-data-results table').each(function() {
				if ($.fn.DataTable && $.fn.DataTable.isDataTable(this)) {
					$(this).DataTable().columns.adjust().draw(false);
				}
			});
		});
		window.setTimeout(function() {
			loadSnapshot();
		}, 0);
	}

	if (document.readyState === 'complete') {
		initializeCheckData();
	} else {
		window.addEventListener('load', initializeCheckData, false);
	}
})(window.jQuery);
</script>
