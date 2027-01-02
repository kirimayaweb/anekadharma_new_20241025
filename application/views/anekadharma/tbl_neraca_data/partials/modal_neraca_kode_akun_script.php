<style>
	.neraca-nominal-match {
		color: #28a745 !important;
		font-weight: bold !important;
	}

	.neraca-nominal-mismatch {
		color: #f9032f !important;
		font-weight: bold !important;
	}

	.neraca-calc-display {
		font-weight: bold;
	}
</style>

<script>
(function($) {
	if (!$ || !$.fn) {
		return;
	}

	var neracaKodeAkunUrls = {
		pilih: <?php echo json_encode(site_url('Tbl_neraca_data/ajax_neraca_setting_kode_akun_pilih')); ?>,
		hapus: <?php echo json_encode(site_url('Tbl_neraca_data/ajax_neraca_setting_kode_akun_hapus')); ?>
	};
	var neracaFieldLabels = <?php echo json_encode(isset($neraca_field_labels) ? $neraca_field_labels : array()); ?>;
	var neracaSystemTotals = <?php echo json_encode(isset($neraca_system_totals) ? $neraca_system_totals : array()); ?>;
	var neracaKodeAkunAccounts = <?php echo json_encode(isset($neraca_kode_akun_accounts) ? $neraca_kode_akun_accounts : array()); ?>;
	var neracaKodeAkunSettings = <?php echo json_encode(isset($neraca_kode_akun_settings) ? $neraca_kode_akun_settings : array()); ?>;
	var neracaKodeAkunFallbackCodes = <?php echo json_encode(isset($neraca_kode_akun_fallback_codes) ? $neraca_kode_akun_fallback_codes : array()); ?>;
	var neracaKodeAkunSaldoByKode = <?php echo json_encode(isset($neraca_kode_akun_saldo_by_kode) ? $neraca_kode_akun_saldo_by_kode : array()); ?>;
	var neracaFieldIsPasiva = <?php echo json_encode(isset($neraca_field_is_pasiva) ? $neraca_field_is_pasiva : array()); ?>;
	var neracaTahun = <?php echo json_encode(isset($neraca_tahun_neraca) ? (int) $neraca_tahun_neraca : (int) date('Y')); ?>;
	var neracaBulan = <?php echo json_encode(isset($neraca_bulan_transaksi) ? (int) $neraca_bulan_transaksi : 0); ?>;
	var currentField = '';
	var neracaKodeAkunEventsBound = false;

	function mountNeracaModalToBody() {
		var $modal = $('#modalNeracaKodeAkun');
		if ($modal.length && !$modal.parent().is('body')) {
			$modal.appendTo(document.body);
		}
	}

	function showNeracaKodeAkunModalManual(modalEl) {
		var $modal = $(modalEl);
		$('.neraca-kode-akun-backdrop').remove();
		$modal.css({
			display: 'block',
			zIndex: 20050,
			paddingRight: ''
		});
		$modal.addClass('show');
		$modal.attr('aria-modal', 'true').removeAttr('aria-hidden');
		$('body').addClass('modal-open neraca-kode-akun-modal-open');
		$('<div class="modal-backdrop fade show neraca-kode-akun-backdrop"></div>')
			.css('z-index', 20040)
			.appendTo(document.body);
	}

	function hideNeracaKodeAkunModalManual(modalEl) {
		var $modal = $(modalEl);
		$modal.removeClass('show');
		$modal.css('display', 'none');
		$modal.attr('aria-hidden', 'true').removeAttr('aria-modal');
		$('body').removeClass('modal-open neraca-kode-akun-modal-open');
		$('.neraca-kode-akun-backdrop').remove();
	}

	function escapeHtml(value) {
		return String(value || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function parseNominal(value) {
		if (value === null || value === undefined) {
			return 0;
		}
		var str = String(value).trim();
		if (str === '') {
			return 0;
		}
		str = str.replace(/\./g, '').replace(',', '.');
		var num = parseFloat(str);
		return isNaN(num) ? 0 : num;
	}

	function formatNominal(num) {
		var n = parseFloat(num);
		if (isNaN(n)) {
			n = 0;
		}
		var parts = n.toFixed(2).split('.');
		parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
		return parts.join(',');
	}

	function formatNeracaNominalInput(input) {
		var originalValue = input.value || '';
		var commaIndex = originalValue.indexOf(',');
		var integerPart = commaIndex >= 0 ? originalValue.slice(0, commaIndex) : originalValue;
		var decimalPart = commaIndex >= 0 ? originalValue.slice(commaIndex + 1) : '';
		var negativeSign = integerPart.charAt(0) === '-' ? '-' : '';
		var integerDigits = integerPart.replace(/\D/g, '');
		var decimalDigits = decimalPart.replace(/\D/g, '').slice(0, 2);
		var formattedValue = negativeSign + integerDigits.replace(/\B(?=(\d{3})+(?!\d))/g, '.') +
			(commaIndex >= 0 ? ',' + decimalDigits : '');

		if (formattedValue === originalValue) {
			return;
		}

		var hasSelection = document.activeElement === input &&
			typeof input.selectionStart === 'number' &&
			typeof input.selectionEnd === 'number';
		var selectionStart = hasSelection ? input.selectionStart : 0;
		var selectionEnd = hasSelection ? input.selectionEnd : 0;
		var startPrefix = originalValue.slice(0, selectionStart);
		var endPrefix = originalValue.slice(0, selectionEnd);

		function mapCaretPosition(prefix) {
			var prefixCommaIndex = prefix.indexOf(',');
			if (prefixCommaIndex >= 0) {
				var decimalPosition = formattedValue.indexOf(',') + 1;
				var decimalDigitsBefore = prefix.slice(prefixCommaIndex + 1).replace(/\D/g, '').length;
				var decimalDigitsSeen = 0;
				while (decimalPosition < formattedValue.length && decimalDigitsSeen < decimalDigitsBefore) {
					if (/\d/.test(formattedValue.charAt(decimalPosition))) {
						decimalDigitsSeen++;
					}
					decimalPosition++;
				}
				return decimalPosition;
			}

			var integerDigitsBefore = prefix.replace(/\D/g, '').length;
			var position = prefix.charAt(0) === '-' ? 1 : 0;
			while (position < formattedValue.length && integerDigitsBefore > 0) {
				if (/\d/.test(formattedValue.charAt(position))) {
					integerDigitsBefore--;
				}
				position++;
			}
			return position;
		}

		input.value = formattedValue;
		if (hasSelection && typeof input.setSelectionRange === 'function') {
			input.setSelectionRange(mapCaretPosition(startPrefix), mapCaretPosition(endPrefix));
		}
	}

	function destroyDtTable(selector) {
		if (!$.fn.DataTable) {
			return;
		}
		var $table = $(selector);
		if ($table.length && $.fn.DataTable.isDataTable($table)) {
			$table.DataTable().clear().destroy();
		}
	}

	function destroyDataTables() {
		destroyDtTable('#tblNeracaKodeAkunAvailable');
		destroyDtTable('#tblNeracaKodeAkunSelected');
	}

	function initDataTable(selector, extraOptions) {
		if (!$.fn.DataTable) {
			return null;
		}
		destroyDtTable(selector);
		var modalHeight = $('#modalNeracaKodeAkun').outerHeight() || $(window).height();
		var tableHeight = Math.max(180, Math.min(400, modalHeight - 220));
		var isMobile = $(window).width() < 768;
		var options = $.extend(true, {
			pageLength: 10,
			order: [[0, 'asc']],
			destroy: true,
			scrollX: true,
			scrollY: isMobile ? tableHeight + 'px' : false,
			scrollCollapse: isMobile,
			autoWidth: false,
			lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
			dom: '<"row"<"col-md-6"l><"col-md-6"f>>rt<"row"<"col-md-5"i><"col-md-7"p>>',
			language: {
				search: 'Cari:',
				lengthMenu: 'Tampilkan _MENU_ baris',
				info: 'Menampilkan _START_ s/d _END_ dari _TOTAL_ data',
				infoEmpty: 'Tidak ada data',
				paginate: { previous: 'Sebelum', next: 'Sesudah' },
				zeroRecords: 'Data tidak ditemukan'
			}
		}, extraOptions || {});
		return $(selector).DataTable(options);
	}

	function getSettingButtonLabel(fieldName) {
		var label = neracaFieldLabels[fieldName] || String(fieldName || '').replace(/_/g, ' ');
		return 'Setting Kode Akun ' + label;
	}

	function updateSettingButtonLabels() {
		$('.btn-neraca-get-kode-akun-form').each(function() {
			var $btn = $(this);
			var $block = $btn.closest('.neraca-field-block');
			var field = ($btn.attr('data-field-neraca')
				|| $block.attr('data-field-neraca')
				|| $block.find('form.neraca-kode-akun-form').attr('data-field-neraca')
				|| $btn.closest('tr').find('form.neraca-kode-akun-form').first().attr('data-field-neraca')
				|| '').trim();
			if (!field) {
				return;
			}
			$btn.attr('data-field-neraca', field);
			$btn.html('<i class="fa fa-cog"></i> ' + escapeHtml(getSettingButtonLabel(field)));
		});
	}

	function renderTables(payload) {
		var availableRows = '';
		var selectedRows = '';

		(payload.available || []).forEach(function(row) {
			availableRows += '<tr>' +
				'<td>' + escapeHtml(row.kode_akun) + '</td>' +
				'<td>' + escapeHtml(row.nama_akun) + '</td>' +
				'<td><button type="button" class="btn btn-success btn-xs btn-neraca-pilih-kode" data-kode="' + escapeHtml(row.kode_akun) + '">Pilih <i class="fa fa-arrow-right" aria-hidden="true"></i></button></td>' +
				'</tr>';
		});

		(payload.terpilih || []).forEach(function(row) {
			selectedRows += '<tr>' +
				'<td><button type="button" class="btn btn-danger btn-xs btn-neraca-hapus-kode" data-kode="' + escapeHtml(row.kode_akun) + '"><i class="fa fa-arrow-left" aria-hidden="true"></i> Hapus</button></td>' +
				'<td>' + escapeHtml(row.kode_akun) + '</td>' +
				'<td>' + escapeHtml(row.nama_akun) + '</td>' +
				'<td class="text-right text-nowrap">' + escapeHtml(row.nominal_formatted || formatNominal(row.nominal || 0)) + '</td>' +
				'</tr>';
		});

		destroyDataTables();
		$('#tblNeracaKodeAkunAvailable tbody').html(availableRows);
		$('#tblNeracaKodeAkunSelected tbody').html(selectedRows);
		$('#neracaKodeAkunSelectedTotal').text(payload.total_terpilih_formatted || formatNominal(payload.total_terpilih || 0));

		initDataTable('#tblNeracaKodeAkunAvailable');
		initDataTable('#tblNeracaKodeAkunSelected', {
			order: [[1, 'asc']],
			columnDefs: [
				{ targets: 3, className: 'text-right' }
			]
		});
	}

	function findCalcSource($form) {
		var $parentSm = $form.closest('.sm-4');
		if ($parentSm.length && $parentSm.prev('.sm-4').length) {
			return $parentSm.prev('.sm-4');
		}

		var $th = $form.closest('th');
		var $rows = $th.find('> .row');
		if ($rows.length >= 2) {
			return $rows.first().find('.sm-4').first();
		}
		if ($rows.length === 1) {
			return $rows.first().find('.sm-4').first();
		}
		return $();
	}

	function findCalcDisplay($form) {
		var field = $form.attr('data-field-neraca') || '';
		var $block = $form.closest('.neraca-field-block');
		if ($block.length) {
			if (field) {
				var $marked = $block.find('.neraca-calc-display[data-field-neraca="' + field + '"]');
				if ($marked.length) {
					return $marked;
				}
			}
			return $block.find('.neraca-calc-display').first();
		}

		var $th = $form.closest('th');
		if (field) {
			var $markedTh = $th.find('.neraca-calc-display[data-field-neraca="' + field + '"]');
			if ($markedTh.length) {
				return $markedTh;
			}
		}

		var $source = findCalcSource($form);
		if ($source.length) {
			return $source;
		}

		return $th.find('.row').first().find('.sm-4').first();
	}

	function buildNeracaRowCalc($calcSpan) {
		var $rowCalc = $('<div class="neraca-row-calc"></div>');
		var $colNominal = $('<div class="neraca-col-nominal"></div>');
		var $colCalcSave = $('<div class="neraca-col-calc-save"></div>');
		$colNominal.append($calcSpan);
		$rowCalc.append($colNominal).append($colCalcSave);
		return $rowCalc;
	}

	function buildNeracaRowInput($input) {
		var $rowInput = $('<div class="neraca-row-input"></div>');
		var $colInput = $('<div class="neraca-col-input-wrap"></div>');

		if ($input && $input.length) {
			$input.removeAttr('style');
			$colInput.append($input);
		}

		$rowInput.append($colInput);
		return $rowInput;
	}

	function readCalcTextFromTh($th) {
		var $existing = $th.find('.neraca-calc-display').first();
		if ($existing.length) {
			return $.trim($existing.text());
		}

		var $legacyCalc = $th.find('.neraca-calc-legacy').first();
		if ($legacyCalc.length) {
			return $.trim($legacyCalc.text());
		}

		var $legacyRow = $th.find('> .row').first().find('.sm-4, > div').first();
		if ($legacyRow.length) {
			return $.trim($legacyRow.text());
		}

		return '';
	}

	function findLabelThForInput($inputTh) {
		var $rp = $inputTh.prev('th');
		if ($rp.length && ($rp.hasClass('neraca-col-rp') || $rp.attr('colspan') === '25')) {
			var $label = $rp.prev('th');
			if ($label.length && ($label.hasClass('neraca-col-label') || $label.attr('colspan') === '250')) {
				return $label;
			}
		}
		return $inputTh.prevAll('th.neraca-col-label, th[colspan="250"]').first();
	}

	function ensureLabelWithSetting($labelTh, $settingBtn, field) {
		if (!$labelTh || !$labelTh.length) {
			return;
		}

		var labelText = (field && neracaFieldLabels[field])
			? neracaFieldLabels[field]
			: $.trim($labelTh.find('.neraca-label-text').first().text());
		if (!labelText) {
			labelText = $.trim($labelTh.text());
		}

		if (field) {
			$labelTh.attr('data-field-neraca', field);
		}

		$labelTh.find('.btn-neraca-get-kode-akun-form').remove();
		$labelTh.empty();
		var $wrap = $('<div class="neraca-label-wrap"></div>');
		$wrap.append($('<span class="neraca-label-text"></span>').text(labelText));
		$labelTh.append($wrap);
		$labelTh.addClass('neraca-label-layout-done');
	}

	function ensureNeracaFieldLayout() {
		$('#customers.neraca-form-table th.neraca-col-input, #customers.neraca-form-table th[colspan="195"]').each(function() {
			var $th = $(this);
			if ($th.hasClass('neraca-layout-done') && $th.find('.neraca-field-block').length) {
				return;
			}
			var $form = $th.find('form.neraca-kode-akun-form').first();
			if (!$form.length) {
				return;
			}

			var field = $form.attr('data-field-neraca') || '';
			var calcText = readCalcTextFromTh($th);

			var $settingBtn = $form.find('.btn-neraca-get-kode-akun-form').first().detach();
			if (!$settingBtn.length) {
				$settingBtn = $th.find('.btn-neraca-get-kode-akun-form').first().detach();
			}
			$form.find('.btn-neraca-get-kode-akun-form').remove();
			$th.find('.btn-neraca-get-kode-akun-form').remove();

			var $simpanBtn = $form.find('button[type="submit"]').first().detach();
			var $input = $form.find('input[name="input_box"], input[type="tel"]').first().detach();

			if (!$input.length) {
				return;
			}

			var $calcSpan = $('<span class="neraca-calc-display neraca-nominal-mismatch"></span>');
			if (field) {
				$calcSpan.attr('data-field-neraca', field);
			}
			$calcSpan.text(calcText);

			var $block = $('<div class="neraca-field-block"></div>');
			if (field) {
				$block.attr('data-field-neraca', field);
			}

			ensureLabelWithSetting(findLabelThForInput($th), $settingBtn, field);

			$form.empty();
			if (!$simpanBtn.length) {
				$simpanBtn = $('<button type="submit" class="btn btn-primary btn-xs">Gunakan</button>');
			}
			$simpanBtn.text('Gunakan').removeAttr('style')
				.removeClass('btn-success btn-secondary')
				.addClass('btn-primary neraca-3d-button neraca-use-button');

			$form.append(buildNeracaRowInput($input));
			var $rowCalc = buildNeracaRowCalc($calcSpan);
			$rowCalc.find('.neraca-col-calc-save').append($simpanBtn);
			$block.append($rowCalc);
			$block.append($form);

			$th.empty().append($block);
			$th.addClass('neraca-layout-done');
		});
	}

	function restructureNeracaFieldForms() {
		ensureNeracaFieldLayout();
	}

	window.restructureNeracaFieldForms = restructureNeracaFieldForms;

	function updateNominalColor($form, systemTotal) {
		if (!$form || !$form.length) {
			return;
		}
		var field = $form.attr('data-field-neraca') || '';
		var manualVal = parseNominal($form.find('input[name="input_box"]').val());
		var $calc = findCalcDisplay($form);
		var displayedTotal = $.trim($calc.text());
		var systemVal;
		if (displayedTotal !== '') {
			systemVal = parseNominal(displayedTotal);
		} else if (systemTotal !== undefined && systemTotal !== null) {
			systemVal = parseNominal(systemTotal);
		} else {
			if (neracaSystemTotals && neracaSystemTotals[field] !== undefined) {
				systemVal = parseNominal(neracaSystemTotals[field]);
			} else {
				systemVal = 0;
			}
		}

		$calc.addClass('neraca-calc-display').attr('data-field-neraca', field);
		$calc.removeClass('neraca-nominal-match neraca-nominal-mismatch');
		var isMatch = Math.abs(systemVal - manualVal) < 0.01;

		if (isMatch) {
			$calc.addClass('neraca-nominal-match');
		} else {
			$calc.addClass('neraca-nominal-mismatch');
		}

		$form.find('button[type="submit"]').first()
			.toggleClass('btn-secondary', isMatch)
			.toggleClass('btn-success', !isMatch);
	}

	function refreshFieldNominal(fieldName, systemTotal) {
		if (systemTotal !== undefined && systemTotal !== null) {
			neracaSystemTotals[fieldName] = systemTotal;
		}
		var $form = $('form.neraca-kode-akun-form[data-field-neraca="' + fieldName + '"]').first();
		if (!$form.length) {
			return;
		}
		var total = neracaSystemTotals[fieldName];
		var $calc = findCalcDisplay($form);
		$calc.addClass('neraca-calc-display').attr('data-field-neraca', fieldName).text(formatNominal(total));
		updateNominalColor($form, total);
	}

	function refreshAllNominalColors() {
		$('form.neraca-kode-akun-form').each(function() {
			var field = $(this).attr('data-field-neraca') || '';
			if (!field) {
				return;
			}
			refreshFieldNominal(field, neracaSystemTotals[field]);
		});
	}

	function setNeracaKodeAkunLoading(isLoading) {
		if (isLoading) {
			$('#neracaKodeAkunLoading').show();
			$('#neracaKodeAkunTablesWrap').hide();
		} else {
			$('#neracaKodeAkunLoading').hide();
			$('#neracaKodeAkunTablesWrap').show();
		}
	}

	function getNeracaAccountNominal(kodeAkun, fieldName) {
		var saldo = neracaKodeAkunSaldoByKode[String(kodeAkun)];
		if (!saldo) {
			return 0;
		}
		var debet = parseFloat(saldo.ns_debet_raw) || 0;
		var kredit = parseFloat(saldo.ns_kredit_raw) || 0;
		return neracaFieldIsPasiva[fieldName] ? kredit - debet : debet - kredit;
	}

	function buildNeracaKodeAkunPayload(fieldName) {
		var selectedKodes = neracaKodeAkunSettings[fieldName] || [];
		var selectedMap = {};
		var payload = {
			ok: true,
			label_neraca: neracaFieldLabels[fieldName] || fieldName,
			tahun: neracaTahun,
			bulan: neracaBulan,
			periode_label: 'Neraca saldo ' + neracaBulan + '/' + neracaTahun,
			available: [],
			terpilih: [],
			total_terpilih: 0
		};
		selectedKodes.forEach(function(kodeAkun) {
			selectedMap[String(kodeAkun)] = true;
		});
		neracaKodeAkunAccounts.forEach(function(akun) {
			var kodeAkun = String(akun.kode_akun);
			if (selectedMap[kodeAkun]) {
				var nominal = getNeracaAccountNominal(kodeAkun, fieldName);
				payload.terpilih.push({
					kode_akun: kodeAkun,
					nama_akun: akun.nama_akun,
					nominal: nominal,
					nominal_formatted: formatNominal(nominal)
				});
				payload.total_terpilih += nominal;
			} else {
				payload.available.push(akun);
			}
		});
		payload.total_terpilih_formatted = formatNominal(payload.total_terpilih);
		return payload;
	}

	function refreshNeracaFieldTotalFromSettings(fieldName) {
		var kodeList = neracaKodeAkunSettings[fieldName];
		if (!kodeList || !kodeList.length) {
			kodeList = neracaKodeAkunFallbackCodes[fieldName] || [];
		}
		var total = 0;
		kodeList.forEach(function(kodeAkun) {
			total += getNeracaAccountNominal(kodeAkun, fieldName);
		});
		refreshFieldNominal(fieldName, total);
	}

	function updateNeracaSettingCodes(fieldName, kodeAkun, isSelected) {
		var codes = (neracaKodeAkunSettings[fieldName] || []).map(String);
		var kode = String(kodeAkun);
		var index = codes.indexOf(kode);
		if (isSelected && index === -1) {
			codes.push(kode);
		} else if (!isSelected && index !== -1) {
			codes.splice(index, 1);
		}
		codes.sort();
		neracaKodeAkunSettings[fieldName] = codes;
		if (currentField === fieldName) {
			loadNeracaKodeAkun(fieldName);
		}
		refreshNeracaFieldTotalFromSettings(fieldName);
	}

	function loadNeracaKodeAkun(fieldName) {
		currentField = fieldName;
		$('#neracaKodeAkunFieldName').val(fieldName);
		setNeracaKodeAkunLoading(true);
		var payload = buildNeracaKodeAkunPayload(fieldName);
		var fieldLabel = payload.label_neraca;
		var bulanNama = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
		payload.periode_label = 'Neraca saldo periode ' + (bulanNama[neracaBulan] || neracaBulan) + ' ' + neracaTahun;
		$('#neracaKodeAkunFieldLabelBottom').text(fieldLabel);
		$('#neracaKodeAkunModalTitle').text('Setting Kode Akun ' + fieldLabel);
		$('#neracaKodeAkunPeriodInfo').text(payload.periode_label);
		renderTables(payload);
		setNeracaKodeAkunLoading(false);
	}

	function hideNeracaKodeAkunModal() {
		var modalEl = document.getElementById('modalNeracaKodeAkun');
		if (!modalEl) {
			return;
		}

		destroyDataTables();

		try {
			if ($.fn.modal) {
				$('#modalNeracaKodeAkun').modal('hide');
			}
		} catch (e) {}

		hideNeracaKodeAkunModalManual(modalEl);
	}

	function showNeracaKodeAkunModal() {
		var modalEl = document.getElementById('modalNeracaKodeAkun');
		if (!modalEl) {
			alert('Modal setting kode akun tidak ditemukan. Silakan deploy ulang file modal neraca.');
			return;
		}

		mountNeracaModalToBody();
		destroyDataTables();

		try {
			if ($.fn.modal) {
				$('#modalNeracaKodeAkun').modal({
					backdrop: 'static',
					keyboard: true,
					show: true
				});
				setTimeout(function() {
					var $modal = $('#modalNeracaKodeAkun');
					if (!$modal.hasClass('show') || $modal.css('display') === 'none') {
						showNeracaKodeAkunModalManual(modalEl);
					} else {
						$modal.css('z-index', 20050);
						$('.modal-backdrop').last().addClass('neraca-kode-akun-backdrop').css('z-index', 20040);
						$('body').addClass('neraca-kode-akun-modal-open');
					}
				}, 80);
				return;
			}
		} catch (e) {}

		showNeracaKodeAkunModalManual(modalEl);
	}

	function openNeracaKodeAkunModal(fieldName, fieldLabel) {
		destroyDataTables();
		$('#neracaKodeAkunFieldLabelBottom').text(fieldLabel || fieldName);
		$('#neracaKodeAkunModalTitle').text('Setting Kode Akun ' + (fieldLabel || fieldName));
		showNeracaKodeAkunModal();
		loadNeracaKodeAkun(fieldName);
	}

	window.neracaOpenSettingKodeAkun = function(btn) {
		var $btn = $(btn);
		var fieldName = ($btn.attr('data-field-neraca') || '').trim();
		if (!fieldName) {
			fieldName = ($btn.closest('th[data-field-neraca]').attr('data-field-neraca') || '').trim();
		}
		var $form = $btn.closest('form.neraca-kode-akun-form');
		if (!$form.length) {
			$form = $btn.closest('tr').find('form.neraca-kode-akun-form').first();
		}
		if (!$form.length) {
			$form = $btn.closest('.neraca-field-block').find('form.neraca-kode-akun-form');
		}
		if (!fieldName && $form.length) {
			fieldName = $form.attr('data-field-neraca') || '';
		}
		if (!fieldName) {
			var action = $form.attr('action') || '';
			var parts = action.split('/');
			fieldName = $.trim(parts[parts.length - 1] || '');
		}
		if (!fieldName) {
			alert('Field neraca tidak dikenali.');
			return false;
		}
		var fieldLabel = neracaFieldLabels[fieldName] || fieldName.replace(/_/g, ' ');
		openNeracaKodeAkunModal(fieldName, fieldLabel);
		return false;
	};

	function setupNeracaNominalInputs() {
		$('form.neraca-kode-akun-form input[type="tel"], form.neraca-kode-akun-form input[name="input_box"], #customers.neraca-form-table .neraca-row-input input[type="tel"], #customers.neraca-form-table input[type="tel"]').each(function() {
			$(this)
				.attr('maxlength', 26)
				.attr('size', 24)
				.removeAttr('pattern')
				.css({
					'font-size': '0.86rem',
					'font-weight': 'bold'
				});
			formatNeracaNominalInput(this);
		});
	}

	function bindNeracaKodeAkunEvents() {
		if (neracaKodeAkunEventsBound) {
			return;
		}
		neracaKodeAkunEventsBound = true;

		$(document).on('click', '.btn-neraca-get-kode-akun-form', function(e) {
			e.preventDefault();
			e.stopPropagation();
			window.neracaOpenSettingKodeAkun(this);
			return false;
		});

		$(document).on('click', '#customers .neraca-use-button', function(e) {
			e.preventDefault();
			var $button = $(this);
			var $form = $button.closest('.neraca-field-block').find('form.neraca-kode-akun-form').first();
			var $input = $form.find('input[name="input_box"]').first();
			if (!$form.length || !$input.length) {
				return;
			}
			var systemNominal = $.trim(findCalcDisplay($form).text());
			if (systemNominal === '') {
				return;
			}
			$input.val(systemNominal).trigger('input');
			updateNominalColor($form, systemNominal);
			if (typeof window.saveNeracaNominalInputWithStatus === 'function') {
				window.saveNeracaNominalInputWithStatus($input[0]);
			}
		});

		$(document).on('input change', 'form.neraca-kode-akun-form input[name="input_box"]', function() {
			formatNeracaNominalInput(this);
		});

		$(document).on('input change', 'form.neraca-kode-akun-form input[name="input_box"]', function() {
			var $form = $(this).closest('form.neraca-kode-akun-form');
			var field = $form.attr('data-field-neraca') || '';
			updateNominalColor($form, neracaSystemTotals[field]);
		});

		$(document).on('submit', 'form.neraca-kode-akun-form', function() {
			var $form = $(this);
			var $calc = findCalcDisplay($form);
			var calcText = $.trim($calc.text());
			if (calcText !== '') {
				$form.find('input[name="input_box"]').val(calcText);
			}
		});

		$(document).on('click', '.btn-neraca-pilih-kode', function(e) {
			e.preventDefault();
			var kodeAkun = $(this).data('kode');
			var fieldName = currentField;
			$.post(neracaKodeAkunUrls.pilih, {
				field_neraca: fieldName,
				kode_akun: kodeAkun
			}).done(function(res) {
				if (!res || !res.ok) {
					alert((res && res.message) ? res.message : 'Gagal memilih kode akun.');
					return;
				}
				updateNeracaSettingCodes(fieldName, kodeAkun, true);
			}).fail(function(xhr) {
				alert('Gagal memilih kode akun. (' + xhr.status + ')');
			});
		});

		$(document).on('click', '.btn-neraca-hapus-kode', function(e) {
			e.preventDefault();
			var kodeAkun = $(this).data('kode');
			var fieldName = currentField;
			$.post(neracaKodeAkunUrls.hapus, {
				field_neraca: fieldName,
				kode_akun: kodeAkun
			}).done(function(res) {
				if (!res || !res.ok) {
					alert((res && res.message) ? res.message : 'Gagal menghapus kode akun.');
					return;
				}
				updateNeracaSettingCodes(fieldName, kodeAkun, false);
			}).fail(function(xhr) {
				alert('Gagal menghapus kode akun. (' + xhr.status + ')');
			});
		});

		$(document).on('click', '.neraca-kode-akun-close', function(e) {
			e.preventDefault();
			hideNeracaKodeAkunModal();
		});

		$(document).on('hidden.bs.modal', '#modalNeracaKodeAkun', function() {
			destroyDataTables();
		});
	}

	function initNeracaKodeAkunModal() {
		mountNeracaModalToBody();
		bindNeracaKodeAkunEvents();
		restructureNeracaFieldForms();
		updateSettingButtonLabels();
		setupNeracaNominalInputs();
		refreshAllNominalColors();
	}

	window.initNeracaKodeAkunModal = initNeracaKodeAkunModal;

	$(function() {
		initNeracaKodeAkunModal();
	});

	$(window).on('load', function() {
		initNeracaKodeAkunModal();
	});
})(window.jQuery);
</script>
