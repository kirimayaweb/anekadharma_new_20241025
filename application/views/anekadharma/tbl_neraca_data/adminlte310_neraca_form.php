<script language="javascript">
	function getkey(e) {
		if (window.event)
			return window.event.keyCode;
		else if (e)
			return e.which;
		else
			return null;
	}

	function goodchars(e, goods, field) {
		var key, keychar;
		key = getkey(e);
		if (key == null) return true;

		keychar = String.fromCharCode(key);
		keychar = keychar.toLowerCase();
		goods = goods.toLowerCase();

		// check goodkeys
		if (goods.indexOf(keychar) != -1)
			return true;
		// control keys
		if (key == null || key == 0 || key == 8 || key == 9 || key == 27)
			return true;

		if (key == 13) {
			var i;
			for (i = 0; i < field.form.elements.length; i++)
				if (field == field.form.elements[i])
					break;
			i = (i + 1) % field.form.elements.length;
			field.form.elements[i].focus();
			return false;
		};



		// else return false
		return false;
	}
</script>





<div class="content-wrapper neraca-form-fullpage">

	<head>
		<style>
			#customers {
				font-family: Arial, Helvetica, sans-serif;
				border-collapse: collapse;
				width: 100%;
			}

			#customers td,
			#customers th {
				border: 0px solid #ddd;
				padding: 3px;
			}

			#customers tr:nth-child(even) {
				background-color: #f2f2f2;
			}

			#customers tr:hover {
				background-color: #ddd;
			}

			#customers th {
				padding-top: 1px;
				padding-bottom: 1px;
				/* text-align: left; */
				background-color: white;
				color: black;
			}
		</style>


		<style>
			.neraca-form-fullpage {
				max-width: 100%;
			}

			.neraca-form-fullpage .card-header {
				overflow-x: auto;
			}

			.neraca-form-fullpage .neraca-table-scroll {
				width: 100%;
				overflow-x: auto;
				-webkit-overflow-scrolling: touch;
			}

			@keyframes neracaBalanceBlink {
				0%, 49% { opacity: 1; }
				50%, 100% { opacity: 0.25; }
			}

			.neraca-balance-warning {
				display: none;
				margin-top: 3px;
				color: #dc3545;
				font-size: 0.44rem;
				font-weight: 700;
				letter-spacing: .2px;
				animation: neracaBalanceBlink 1s steps(1, end) infinite;
			}

			.neraca-balance-warning.show {
				display: block;
			}

			.neraca-total-mismatch {
				background: transparent !important;
				outline: none !important;
			}

			#customers.neraca-form-table th[data-neraca-grand-total],
			#customers.neraca-form-table th[data-neraca-grand-total].neraca-total-mismatch {
				border: 0 !important;
				outline: none !important;
			}

			.neraca-table-scroll {
				position: relative;
			}

			.neraca-table-scroll .neraca-publish-bar {
				position: absolute;
				top: 8px;
				right: 8px;
				z-index: 20;
				width: auto;
				margin: 0 !important;
				background: transparent;
				border: 0 !important;
				box-shadow: none !important;
			}

			.neraca-table-scroll .neraca-publish-bar .card-body {
				padding: 0 !important;
				background: transparent;
			}

			.neraca-table-scroll .neraca-publish-bar .text-center {
				text-align: right !important;
			}

			.neraca-table-scroll .neraca-publish-bar .neraca-3d-button {
				min-width: 228px !important;
				padding: 13px 27px !important;
				font-size: 1.15rem !important;
			}

			.neraca-form-fullpage .card-header .form-group > .row {
				margin-left: 0;
				margin-right: 0;
			}

			.neraca-form-fullpage .card-header .form-group > .row > [class*="col-"] {
				padding-left: 6px;
				padding-right: 6px;
			}

			#customers.neraca-form-table {
				width: 100% !important;
				max-width: 100%;
				table-layout: fixed;
			}

			#customers.neraca-form-table th[colspan="1000"] {
				width: 100% !important;
			}

			#customers.neraca-form-table th[colspan="500"] {
				width: 50% !important;
			}

			#customers.neraca-form-table th.neraca-report-title strong {
				font-size: 1.2rem !important;
				line-height: 1.2;
			}

			/* Layout 5 kolom per sisi: 5% | 50% | 5% | 39% | 1% */
			#customers.neraca-form-table th.neraca-col-gap {
				width: 5% !important;
				padding: 0 !important;
				border: none !important;
			}

			#customers.neraca-form-table th.neraca-col-label,
			#customers.neraca-form-table th[colspan="250"].neraca-col-label {
				width: 50% !important;
				padding-left: 6px !important;
				padding-right: 4px !important;
				white-space: normal;
				line-height: 1.35;
				vertical-align: middle;
				text-align: left !important;
				overflow: hidden;
				max-width: 50%;
				font-size: 0.550em !important;
				font-weight: bold;
			}

			#customers.neraca-form-table th.neraca-group-heading {
				font-size: 1.1rem !important;
			}

			#customers.neraca-form-table th.neraca-col-label.neraca-group-total-label {
				font-size: 0.9em !important;
				color: #123c69 !important;
				font-weight: 700 !important;
				font-style: italic !important;
				line-height: 1.25;
				white-space: normal;
			}

			#modalNeracaKelompok {
				z-index: 1060 !important;
			}

			#modalNeracaTransaksi {
				z-index: 1070 !important;
			}

			body.modal-open .modal-backdrop {
				z-index: 1055 !important;
			}

			body.modal-open .modal-backdrop.show {
				z-index: 1055 !important;
			}

			body.modal-open.neraca-transaksi-modal-open .modal-backdrop:last-of-type {
				z-index: 1065 !important;
			}

			#modalNeracaKelompok .modal-dialog {
				max-width: 1400px;
				width: calc(100vw - 32px);
				margin: 62px auto 20px;
			}

			#modalNeracaKelompok .modal-content {
				border: 0;
				border-radius: 12px;
				box-shadow: 0 18px 50px rgba(0, 0, 0, 0.28);
				overflow: hidden;
				max-height: calc(100vh - 111px);
				display: flex;
				flex-direction: column;
			}

			#modalNeracaKelompok .modal-header {
				background: #f8f9fb;
				border-bottom: 1px solid #e8eaef;
				padding: 14px 18px;
				flex: 0 0 auto;
			}

			#modalNeracaKelompok .modal-title {
				font-size: 1.15rem;
				font-weight: 700;
			}

			#modalNeracaKelompok .modal-body,
			#modalNeracaKelompok .neraca-kelompok-table {
				font-size: 0.95rem;
			}

			#modalNeracaKelompok .neraca-kelompok-toolbar input {
				background: #fff;
				color: #212529;
				height: 38px;
				border: 1px solid #ced4da;
				font-size: 0.95rem;
			}

			#modalNeracaKelompok .neraca-kelompok-toolbar input::placeholder {
				color: #9aa2ac;
			}

			#modalNeracaKelompok .neraca-kelompok-table th {
				font-size: 0.92rem;
			}

			#modalNeracaKelompok .modal-body {
				max-height: none;
				flex: 1 1 auto;
				overflow-y: auto;
				overflow-x: hidden;
				padding: 16px 18px;
			}

			#modalNeracaKelompok .neraca-kelompok-table-wrap {
				width: 100%;
				overflow-x: auto;
				overflow-y: visible;
				padding-bottom: 2px;
			}

			#modalNeracaKelompok .modal-footer {
				flex: 0 0 auto;
				background: #fff;
			}

			#modalNeracaKelompok .neraca-kelompok-toolbar {
				display: flex;
				gap: 8px;
				margin-bottom: 14px;
			}

			#modalNeracaKelompok .neraca-kelompok-toolbar input {
				flex: 1 1 auto;
			}

			#modalNeracaKelompok .neraca-kelompok-table th {
				background: #f1f3f6;
				border-top: 0;
				white-space: nowrap;
			}

			#modalNeracaKelompok .neraca-kelompok-table td {
				vertical-align: middle;
			}

			#modalNeracaKelompok .neraca-kelompok-table th:nth-child(1),
			#modalNeracaKelompok .neraca-kelompok-table td:nth-child(1) {
				width: auto;
			}

			#modalNeracaKelompok .neraca-kelompok-table th:nth-child(2),
			#modalNeracaKelompok .neraca-kelompok-table td:nth-child(2) {
				width: 74px;
			}

			#modalNeracaKelompok .neraca-kelompok-table th:nth-child(3),
			#modalNeracaKelompok .neraca-kelompok-table td:nth-child(3) {
				width: 112px;
			}

			#modalNeracaKelompok .neraca-kelompok-table th:nth-child(4),
			#modalNeracaKelompok .neraca-kelompok-table td:nth-child(4) {
				width: 184px;
			}

			#modalNeracaKelompok .neraca-kelompok-table {
				table-layout: fixed;
				width: 100%;
				min-width: 620px;
				margin-bottom: 0;
			}

			#modalNeracaKelompok .neraca-kelompok-table td:nth-child(1),
			#modalNeracaKelompok .neraca-kelompok-table th:nth-child(1) {
				overflow-wrap: anywhere;
			}

			#modalNeracaKelompok .neraca-order-btn {
				display: inline-block;
			}

			#modalNeracaKelompok .neraca-row-actions {
				white-space: nowrap;
				text-align: center;
				overflow: visible;
			}

			#modalNeracaKelompok .neraca-row-actions .btn,
			#modalNeracaKelompok .neraca-order-btn {
				margin: 1px;
				min-width: 32px;
			}

			#modalNeracaKelompok .neraca-row-actions .btn {
				min-width: 72px;
				padding-left: 7px;
				padding-right: 7px;
			}

			#modalNeracaKelompok .neraca-edit-input {
				width: 100%;
				min-width: 180px;
			}

			.neraca-transaction-trigger {
				border: 0;
				border-radius: 4px;
				background: #28a745;
				color: #f7f3e8;
				font-size: 0.72rem;
				padding: 3px 7px;
				margin-left: 6px;
				white-space: nowrap;
				text-shadow: 0 1px 1px rgba(90, 58, 58, 0.45);
			}

			#modalNeracaTransaksi .modal-dialog {
				max-width: 1600px;
				width: calc(100vw - 24px);
			}

			#modalNeracaTransaksi .modal-content {
				border: 0;
				border-radius: 12px;
				box-shadow: 0 18px 50px rgba(0, 0, 0, 0.28);
				max-height: calc(100vh - 120px);
				overflow: hidden;
			}

			#modalNeracaTransaksi .modal-header,
			#modalNeracaTransaksi .modal-footer {
				flex: 0 0 auto;
				background: #fff;
			}

			#modalNeracaTransaksi .modal-body {
				overflow: auto;
				padding: 16px 18px;
				font-size: 0.95rem;
			}

			#modalNeracaTransaksi .neraca-transaksi-toolbar {
				display: grid;
				grid-template-columns: 1fr auto;
				gap: 8px;
				margin-bottom: 14px;
			}

			#modalNeracaTransaksi .neraca-transaksi-toolbar input {
				height: 42px;
				background: #fff;
				background-image: none;
				color: #343a40;
				border: 1px solid #e6c75d;
				border-radius: 6px;
				padding: 8px 12px;
				box-shadow: none;
				font-size: 0.95rem;
				line-height: 1.5;
			}

			#modalNeracaTransaksi .neraca-transaksi-toolbar input:focus {
				background: #fff;
				border-color: #d6ad35;
				box-shadow: 0 0 0 3px rgba(214, 173, 53, 0.18);
				outline: 0;
			}

			#modalNeracaTransaksi .neraca-transaksi-toolbar input::placeholder {
				color: #9a9a9a;
				opacity: 1;
			}

			#modalNeracaTransaksi .neraca-transaksi-toolbar .btn {
				height: 42px;
				padding: 8px 14px;
			}

			@media (max-width: 767.98px) {
				#modalNeracaTransaksi .neraca-transaksi-toolbar {
					grid-template-columns: 1fr;
				}

				#modalNeracaTransaksi .neraca-transaksi-toolbar .btn {
					width: 100%;
				}
			}

			#modalNeracaTransaksi .neraca-transaksi-table {
				width: 100%;
				table-layout: fixed;
				min-width: 1080px;
			}

			#modalNeracaTransaksi .neraca-transaksi-table th,
			#modalNeracaTransaksi .neraca-transaksi-table td {
				padding: 8px 10px;
			}

			#modalNeracaTransaksi .neraca-transaksi-table th:nth-child(1),
			#modalNeracaTransaksi .neraca-transaksi-table td:nth-child(1) {
				width: 170px;
			}

			#modalNeracaTransaksi .neraca-transaksi-table th:nth-child(2),
			#modalNeracaTransaksi .neraca-transaksi-table td:nth-child(2),
				width: 22%;
			}

			#modalNeracaTransaksi .neraca-transaksi-table th:nth-child(3),
			#modalNeracaTransaksi .neraca-transaksi-table td:nth-child(3) {
				width: 10%;
				text-align: center;
			}

			#modalNeracaTransaksi .neraca-transaksi-table th:nth-child(4),
			#modalNeracaTransaksi .neraca-transaksi-table td:nth-child(4),
			#modalNeracaTransaksi .neraca-transaksi-table th:nth-child(5),
			#modalNeracaTransaksi .neraca-transaksi-table td:nth-child(5) {
				width: 16%;
				text-align: right;
				font-variant-numeric: tabular-nums;
			}

			#modalNeracaTransaksi .neraca-transaksi-table th:nth-child(6),
			#modalNeracaTransaksi .neraca-transaksi-table td:nth-child(6) {
				width: 120px;
				text-align: center;
			}

			#modalNeracaTransaksi .neraca-transaksi-table th:nth-child(7),
			#modalNeracaTransaksi .neraca-transaksi-table td:nth-child(7) {
				width: 80px;
				text-align: center;
			}

			#modalNeracaTransaksi .neraca-transaksi-table th {
				background: #f1f3f6;
				white-space: nowrap;
			}

			#modalNeracaTransaksi .neraca-transaksi-table td,
			#modalNeracaTransaksi .neraca-transaksi-table th {
				vertical-align: middle;
			}

			#modalNeracaTransaksi .neraca-transaksi-actions {
				white-space: nowrap;
				text-align: center;
			}

			#modalNeracaTransaksi .neraca-transaksi-actions .btn,
			#modalNeracaTransaksi .neraca-order-btn {
				margin: 1px;
			}

			#modalNeracaTransaksi .neraca-transaksi-name,
			#modalNeracaTransaksi .neraca-transaksi-manual {
				cursor: text;
			}

			#modalNeracaTransaksi #neracaTransaksiTotalTable {
				background: #f8fafc;
				font-size: 0.95rem;
			}

			#modalNeracaTransaksi #neracaTransaksiTotalTable td {
				vertical-align: middle;
			}

			#modalNeracaTransaksi #neracaTransaksiTotalCaption {
				background: #fff;
				background-image: none;
				border: 1px solid #e6c75d;
				height: 36px;
				font-weight: 700;
				color: #123c69;
			}

			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(1),
			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(2),
			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(3),
			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(4),
			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(5),
			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(6) {
				box-sizing: border-box;
			}

			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(1),
			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(2) {
				width: 18%;
			}

			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(1) {
				width: 24%;
			}

			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(3),
			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(4) {
				width: 18%;
				text-align: right;
			}

			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(5) {
				width: 150px;
			}

			#modalNeracaTransaksi #neracaTransaksiTotalTable td:nth-child(6) {
				width: 170px;
			}

			#modalNeracaTransaksiDetail {
				z-index: 1080 !important;
			}

			#modalNeracaTransaksiDetail .modal-dialog {
				max-width: none;
				width: calc(100% - 10px);
				margin: 62px 5px 20px;
			}

			#modalNeracaTransaksiDetail .modal-content {
				border: 0;
				border-radius: 12px;
				box-shadow: 0 18px 50px rgba(0,0,0,.28);
				max-height: calc(100vh - 82px);
			}

			#modalNeracaTransaksiDetail .modal-body {
				overflow-y: auto;
			}

			#modalNeracaTransaksiDetail .neraca-detail-total {
				font-size: 1.05rem;
				font-weight: 700;
				text-align: right;
			}

			#modalNeracaTransaksiDetail .neraca-detail-source {
				background: #f8f9fa;
				border-radius: 6px;
				padding: 8px 10px;
				color: #6c757d;
				font-size: 0.82rem;
			}

			#modalNeracaTransaksiDetail .neraca-detail-toolbar {
				display: flex;
				justify-content: center;
				gap: 6px;
				flex-wrap: nowrap;
				overflow-x: auto;
				margin-bottom: 12px;
			}

			#modalNeracaTransaksiDetail .neraca-source-choice {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				flex: 0 0 auto;
				cursor: pointer;
				white-space: nowrap;
			}

			#modalNeracaTransaksiDetail .neraca-source-choice input {
				margin: 0;
				width: 1.3em;
				height: 1.3em;
				accent-color: #ff1744;
				cursor: pointer;
			}

			@media (max-width: 767.98px) {
				#modalNeracaTransaksiDetail .neraca-detail-toolbar {
					justify-content: flex-start;
				}
			}

			#modalNeracaTransaksiDetail .neraca-manual-table {
				min-width: 900px;
			}

			#modalNeracaTransaksiDetail .neraca-manual-table input {
				min-width: 105px;
			}

			#modalNeracaTransaksiReferensi {
				z-index: 1090 !important;
			}

			#modalNeracaTransaksiReferensi .modal-dialog {
				max-width: 760px;
				width: calc(100vw - 32px);
			}

			#modalNeracaTransaksiReferensi .neraca-referensi-list {
				max-height: 55vh;
				overflow-y: auto;
			}

			#modalNeracaPageReference {
				z-index: 1100 !important;
			}

			#modalNeracaPageReference .modal-dialog {
				max-width: 1100px;
				width: calc(100vw - 32px);
			}

			#neracaPageReferencePreview {
				max-height: 52vh;
				overflow: auto;
			}

			#neracaPageReferencePreview table {
				width: 100%;
				margin-bottom: 0;
				white-space: nowrap;
			}

			#modalNeracaTransaksi .neraca-detail-button {
				text-align: left;
				padding: 3px 8px;
			}

			.neraca-main-heading-wrap {
				display: flex;
				align-items: center;
				justify-content: flex-start;
				width: 100%;
				gap: 3px;
			}

			.neraca-add-group-btn {
				font-size: 0.78rem;
				padding: 4px 8px;
				white-space: nowrap;
			}

			/* Pilar-style 3D face, applied without changing each Neraca control's existing size/color. */
			.neraca-form-fullpage .neraca-3d-button,
			#modalNeracaKelompok .neraca-3d-button,
			#modalNeracaTransaksi .neraca-3d-button {
				position: relative;
				border-radius: 8px;
				border-top-color: rgba(255,255,255,.55) !important;
				border-left-color: rgba(255,255,255,.28) !important;
				border-right-color: rgba(0,0,0,.16) !important;
				box-shadow:
					0 1px 0 rgba(255,255,255,.55) inset,
					0 -6px 10px rgba(0,0,0,.27) inset,
					0 6px 0 rgba(0,0,0,.30),
					0 10px 15px rgba(0,0,0,.24);
				text-shadow: 0 1px 1px rgba(0,0,0,.35);
				transform: translateY(-3px);
				transition: transform .12s ease, box-shadow .12s ease, filter .12s ease;
			}

			.neraca-form-fullpage .neraca-3d-button:hover,
			#modalNeracaKelompok .neraca-3d-button:hover,
			#modalNeracaTransaksi .neraca-3d-button:hover {
				filter: brightness(1.06);
				transform: translateY(-3px);
				box-shadow:
					0 1px 0 rgba(255,255,255,.62) inset,
					0 -6px 10px rgba(0,0,0,.23) inset,
					0 9px 0 rgba(0,0,0,.28),
					0 13px 18px rgba(0,0,0,.27);
			}

			.neraca-form-fullpage .neraca-3d-button:active,
			#modalNeracaKelompok .neraca-3d-button:active,
			#modalNeracaTransaksi .neraca-3d-button:active {
				transform: translateY(2px);
				box-shadow:
					0 1px 0 rgba(255,255,255,.35) inset,
					0 3px 0 rgba(0,0,0,.28),
					0 5px 9px rgba(0,0,0,.20);
			}

			.neraca-form-fullpage .neraca-use-button,
			#customers .neraca-use-button {
				background-color: #174a72 !important;
				background-image: linear-gradient(180deg, #28638f 0%, #174a72 58%, #123955 100%) !important;
				border-color: #123955 !important;
				color: #fff !important;
			}

			.neraca-form-fullpage .neraca-use-button:hover,
			#customers .neraca-use-button:hover {
				background-color: #205a85 !important;
				background-image: linear-gradient(180deg, #3477a7 0%, #205a85 58%, #174566 100%) !important;
				color: #fff !important;
			}

			@media (max-width: 767.98px) {
				#modalNeracaKelompok {
					padding-left: 0 !important;
					padding-right: 0 !important;
				}

				#modalNeracaKelompok .modal-dialog {
					width: calc(100vw - 16px);
					max-width: none;
					margin-left: 8px;
					margin-right: 8px;
				}

				#modalNeracaKelompok .modal-content {
					max-height: calc(100vh - 66px);
				}

				#modalNeracaKelompok .modal-header,
				#modalNeracaKelompok .modal-body,
				#modalNeracaKelompok .modal-footer {
					padding-left: 12px;
					padding-right: 12px;
				}

				#modalNeracaKelompok .neraca-kelompok-toolbar {
					flex-direction: column;
				}

				#modalNeracaKelompok .neraca-kelompok-toolbar .btn {
					width: 100%;
				}

				#modalNeracaKelompok .neraca-kelompok-table {
					font-size: 0.88rem;
				}

				.neraca-main-heading-wrap {
					flex-wrap: wrap;
					gap: 3px;
				}

				.neraca-add-group-btn {
					font-size: 0.68rem;
					padding: 3px 5px;
				}

				#customers.neraca-form-table {
					min-width: 980px;
				}
			}

			/* Keterangan + tombol setting inline: "Kas [tombol]" lalu kolom Rp. */
			.neraca-label-wrap {
				display: inline-flex;
				flex-direction: row;
				flex-wrap: wrap;
				align-items: center;
				justify-content: flex-start;
				gap: 0 8px;
				width: auto;
				max-width: 100%;
				vertical-align: middle;
			}

			.neraca-label-text {
				display: inline-block;
				vertical-align: middle;
				text-align: left;
				white-space: nowrap;
				font-weight: bold;
				font-size: 1.5em !important;
				line-height: 1.35;
			}

			#customers.neraca-form-table th.neraca-group-total-label {
				color: #123c69 !important;
				font-size: 0.9em !important;
				font-weight: 700 !important;
				font-style: italic !important;
				line-height: 1.25;
				white-space: normal;
			}

			.neraca-label-setting {
				display: inline-block;
				vertical-align: middle;
				text-align: left;
				white-space: normal;
				flex: 0 1 auto;
				max-width: 100%;
			}

			.neraca-label-setting .btn-neraca-get-kode-akun-form {
				font-size: 0.58rem;
				padding: 2px 4px;
				line-height: 1.15;
				white-space: normal;
				max-width: 100%;
				margin: 0 !important;
				float: none !important;
				display: inline-block;
				vertical-align: middle;
				position: static !important;
			}

			/* Tombol setting hanya di kolom keterangan, bukan di kolom input */
			#customers.neraca-form-table th.neraca-col-input .btn-neraca-get-kode-akun-form,
			#customers.neraca-form-table th.neraca-col-input form.neraca-kode-akun-form > .btn-neraca-get-kode-akun-form {
				display: none !important;
			}

			#customers.neraca-form-table th.neraca-col-rp {
				width: 5% !important;
				padding-left: 2px !important;
				padding-right: 2px !important;
				white-space: nowrap;
				vertical-align: middle;
				text-align: left !important;
			}

			#customers.neraca-form-table th.neraca-col-input,
			#customers.neraca-form-table th[colspan="195"].neraca-col-input {
				width: 39% !important;
				padding: 2px 4px !important;
				vertical-align: middle;
				overflow: visible;
			}

			#customers.neraca-form-table th.neraca-col-center {
				width: 1% !important;
				padding: 0 !important;
				border: none !important;
				overflow: hidden;
			}

			#customers.neraca-form-table tr:has(> th.neraca-col-input) > th.neraca-col-input {
				padding-top: 1.5mm !important;
				padding-bottom: 1.5mm !important;
			}

			#customers.neraca-form-table tr:has(form.neraca-kode-akun-form) > th {
				padding-top: 0 !important;
				padding-bottom: 0 !important;
			}

			.neraca-field-block {
				width: 100%;
				max-width: 100%;
				margin-bottom: 0;
				padding-bottom: 0;
				box-sizing: border-box;
			}

			#customers.neraca-form-table th.neraca-col-input.neraca-layout-done > .row,
			#customers.neraca-form-table th.neraca-col-input.neraca-layout-done > .row .sm-4 {
				display: none !important;
			}

			#customers.neraca-form-table tr:has(> th.neraca-col-input) > th.neraca-col-input {
				padding-top: 1.5mm !important;
				padding-bottom: 1.5mm !important;
			}

			.neraca-row-calc,
			.neraca-row-input {
				display: table;
				width: 100%;
				table-layout: fixed;
				border-collapse: collapse;
				border-spacing: 0;
				margin: 0;
				padding: 0;
			}

			.neraca-row-calc .neraca-col-nominal,
			.neraca-row-input .neraca-col-input-wrap,
			.neraca-row-input .neraca-col-simpan {
				display: table-cell;
				vertical-align: middle;
				padding: 0;
				box-sizing: border-box;
			}

			/* Baris 1 kolom 4: nominal penuh (2 sub-kolom digabung) */
			.neraca-row-calc .neraca-col-nominal {
				width: 100%;
				text-align: right;
				padding-right: 2px;
				overflow: visible;
			}

			.neraca-row-calc .neraca-col-calc-save {
				display: table-cell;
				width: 30%;
				text-align: right;
				white-space: nowrap;
				padding-left: 3px;
			}

			.neraca-row-calc .neraca-col-nominal {
				width: 70%;
			}

			/* Baris 2 kolom 4: input 70% | simpan 30% */
			.neraca-row-input .neraca-col-input-wrap {
				width: 100%;
				text-align: left;
				padding-right: 0;
			}

			.neraca-row-input .neraca-col-simpan {
				width: 30%;
				text-align: left;
				white-space: nowrap;
				padding-left: 0;
			}

			.neraca-row-calc .neraca-calc-display {
				display: block;
				width: 100%;
				text-align: right;
				font-weight: bold;
				font-size: 0.86rem;
				line-height: 1.35;
				white-space: nowrap;
				overflow: visible;
				text-overflow: clip;
				padding: 0;
				margin: 0;
				font-variant-numeric: tabular-nums;
			}

			.neraca-row-input .neraca-col-input-wrap input[type="tel"],
			.neraca-row-input .neraca-col-input-wrap input[type="text"] {
				display: block;
				width: 100% !important;
				min-width: 0 !important;
				max-width: 100% !important;
				box-sizing: border-box;
			}

			.neraca-row-input .neraca-col-simpan .btn {
				display: block;
				width: 100%;
				min-width: 0;
				max-width: 100%;
				box-sizing: border-box;
				font-size: clamp(0.42rem, 0.7vw, 0.74rem);
				padding: 3px 2px;
				white-space: nowrap;
				margin: 0 !important;
				float: none !important;
				vertical-align: middle;
			}

			.neraca-row-calc .neraca-col-calc-save .btn {
				min-width: 78px;
				font-size: clamp(0.58rem, 0.7vw, 0.74rem);
				padding: 3px 6px;
				margin: 0 !important;
			}

			#customers.neraca-form-table .row {
				margin-left: 0;
				margin-right: 0;
				width: 100%;
			}

			#customers.neraca-form-table .sm-4 {
				width: 100%;
				max-width: 100%;
				padding: 0;
			}

			input[type=text] {
				width: 90%;
				padding: 12px 16px;
				height: 12px;
				margin: 4px 0;
				box-sizing: border-box;
				border: none;
				background-color: #3CBC8D;
				color: white;
			}

			form.neraca-kode-akun-form {
				display: block;
				width: 100%;
				max-width: 100%;
				margin: 0;
			}

			form.neraca-kode-akun-form .neraca-row-input .neraca-col-input-wrap input[type="tel"],
			form.neraca-kode-akun-form .neraca-row-input .neraca-col-input-wrap input[type="text"],
			form.neraca-kode-akun-form .neraca-col-input-wrap input[name="input_box"],
			#customers.neraca-form-table .neraca-row-input .neraca-col-input-wrap input[type="tel"] {
				display: block;
				width: 100% !important;
				min-width: 0 !important;
				max-width: 100% !important;
				padding: 6px 6px !important;
				height: auto !important;
				margin: 0 !important;
				box-sizing: border-box;
				font-size: clamp(0.58rem, 0.8vw, 0.86rem) !important;
				font-weight: bold;
				font-variant-numeric: tabular-nums;
				text-align: right;
				overflow: visible;
			}

			.neraca-field-block .btn,
			form.neraca-kode-akun-form .btn {
				position: static !important;
				float: none !important;
			}

			form.neraca-kode-akun-form .neraca-row-input .neraca-col-right .btn-success,
			#customers.neraca-form-table .neraca-row-input .neraca-col-right .btn-success {
				white-space: nowrap;
				padding: 3px 8px;
				font-size: 0.75rem;
				margin: 0;
			}

			#customers.neraca-form-table > tbody > tr > th > input[type="tel"],
			#customers.neraca-form-table > tr > th > input[type="tel"] {
				width: 100% !important;
				min-width: 24ch !important;
				max-width: 100% !important;
				box-sizing: border-box;
				font-size: 0.86rem !important;
				font-weight: bold;
				font-variant-numeric: tabular-nums;
				text-align: right;
				padding: 6px 8px !important;
			}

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

			#customers.neraca-form-table th,
			#customers.neraca-form-table td {
				border: none !important;
			}

			#customers.neraca-form-table tbody > tr:nth-child(even) > th {
				background-color: #f3f5f7 !important;
			}

			#customers.neraca-form-table tbody > tr:nth-child(odd) > th {
				background-color: #fff !important;
			}

			#customers.neraca-form-table th.neraca-col-input:not(.neraca-layout-done) .sm-12 {
				display: block;
				width: 100%;
				max-width: 100%;
				margin: 0;
				padding: 0;
				text-align: left !important;
			}

			#customers.neraca-form-table th.neraca-col-input:not(.neraca-layout-done) .row {
				display: block;
				padding: 0;
			}

			#customers.neraca-form-table th.neraca-col-input:not(.neraca-layout-done) input[type="tel"] {
				display: block;
				width: calc(70% - 4px) !important;
				min-width: 0 !important;
				max-width: 100% !important;
				height: auto !important;
				margin: 0 !important;
				padding: 6px 6px !important;
				box-sizing: border-box;
				font-size: 0.86rem !important;
				font-weight: bold;
				font-variant-numeric: tabular-nums;
				text-align: right !important;
			}

			#customers.neraca-form-table tr:has([data-neraca-group-total]) > th.neraca-col-input input[type="tel"],
			#customers.neraca-form-table tr:has([data-neraca-grand-total]) > th.neraca-col-input input[type="tel"] {
				width: 100% !important;
				border: 2px solid #767676 !important;
			}

			#customers.neraca-form-table tr:has([data-neraca-grand-total]) > th {
				font-size: 1.1rem !important;
			}

			#customers.neraca-form-table #neraca-total-aktiva,
			#customers.neraca-form-table #neraca-total-pasiva {
				font-size: 1.1rem !important;
				font-weight: 700 !important;
				color: #212529 !important;
			}

			#customers.neraca-form-table th.neraca-total-mismatch #neraca-total-aktiva,
			#customers.neraca-form-table th.neraca-total-mismatch #neraca-total-pasiva {
				color: #dc3545 !important;
			}

			#customers.neraca-form-table input[id^="total_"],
			#customers.neraca-form-table #TOTAL_Utang_Lancar_dan_jangka_panjang,
			#customers.neraca-form-table input[data-neraca-group-total-value] {
				color: #356f9f !important;
			}

			#customers.neraca-form-table {
				border: 1px solid #777 !important;
			}

			#customers.neraca-form-table tr > th.neraca-col-center:nth-child(5),
			#customers.neraca-form-table tr > th[colspan="500"]:first-child {
				border-right: 1px solid #777 !important;
			}

			#customers.neraca-form-table th.neraca-main-section-heading {
				border-top: 1px solid #777 !important;
				border-bottom: 1px solid #777 !important;
			}

			@media print {
				#customers.neraca-form-table tbody > tr:nth-child(even) > th,
				#customers.neraca-form-table tbody > tr:nth-child(odd) > th {
					background-color: #fff !important;
				}

				#customers.neraca-form-table tr:hover {
					background-color: #fff !important;
				}
			}
		</style>

	</head>

	<!-- <body> -->




	<?php
	$this->load->helper('neraca_kode_akun');
	$TOTAL_AKIVA_LANCAR = 0;
	$Total_Aktiva_Tetap_Bersih = 0;
	$Aktiva_Lain_Lain = 0;
	$TOTAL_Utang_Lancar = 0;
	$TOTAL_Utang_Jangka_Panjang = 0;
	$TOTAL_Modal_dan_Laba_ditahan = 0;

	$TOTAL_UTANG_LANCAR = 0;
	$TOTAL_UTANG_LANCAR_PLUS_AFILIASI = 0;
	$TOTAL_MODAL_DAN_LABA_DITAHAN = 0;

	?>

	<?php $this->load->helper('neraca_kode_akun'); ?>

	<div class="card-header">

		<div class="row">
			<!-- <div class="col-12" text-align="center"> <strong><label for="nmrsj">Jumlah Pembayaran </label></strong></div> -->




			<div class="form-group">

				<div class="row">
					<div class="col-12">


						<div class="neraca-table-scroll">
						<?php $this->load->view('anekadharma/tbl_neraca_data/partials/neraca_publish_bar'); ?>
						<table id="customers" class="neraca-form-table">




							<!-- BARIS KE 1 -->
							<tr>
								<th class="neraca-report-title" style="border: 1px solid black;  border-top:none;border-bottom:none;border-right:none;border-left:none;  border-collapse: collapse; font-size:1vw;text-align:center; width: 1000px;" colspan="1000">
									<strong>PERUMDA ANEKA DHARMA KABUPATEN BANTUL</strong>
								</th>

							</tr>

							<tr>
								<th style="border: 1px solid black;  border-top:none;border-bottom:none;border-right:none;border-left:none;  border-collapse: collapse; font-size:1vw;text-align:center; width: 1000px;" colspan="1000">
									<strong>NERACA</strong>
								</th>
							</tr>

							<tr>


								<th style="border: 1px solid black;  border-top:none;border-bottom:none;border-right:none;border-left:none;  border-collapse: collapse; font-size:1vw;text-align:center; width: 1000px;" colspan="1000">

									<strong>Per
										<?php

										function bulan_teks($angka_bulan)
										{
											if ($angka_bulan == 1) {
												$bulan_teks = "Januari";
											} elseif ($angka_bulan == 2) {
												$bulan_teks = "Februari";
											} elseif ($angka_bulan == 3) {
												$bulan_teks = "Maret";
											} elseif ($angka_bulan == 4) {
												$bulan_teks = "April";
											} elseif ($angka_bulan == 5) {
												$bulan_teks = "Mei";
											} elseif ($angka_bulan == 6) {
												$bulan_teks = "Juni";
											} elseif ($angka_bulan == 7) {
												$bulan_teks = "Juli";
											} elseif ($angka_bulan == 8) {
												$bulan_teks = "Agustus";
											} elseif ($angka_bulan == 9) {
												$bulan_teks = "September";
											} elseif ($angka_bulan == 10) {
												$bulan_teks = "Oktober";
											} elseif ($angka_bulan == 11) {
												$bulan_teks = "November";
											} elseif ($angka_bulan == 12) {
												$bulan_teks = "Desember";
											} else {
												$bulan_teks = "";
											}
											return $bulan_teks;
										}


										if ($bulan_transaksi > 0) {
											echo " " . bulan_teks($bulan_transaksi);
										} else {
										}

										?>
										Tahun <?php
												// echo  date('d F Y'); 
												//echo  date('d F Y'); 
												echo $tahun_neraca;
												?></strong>


								</th>


							</tr>

							<tr>
								<th style="border: 1px solid black;    border-collapse: collapse; font-size:1vw;text-align:center; width: 1000px;" colspan="1000">
									<strong></strong>
								</th>
							</tr>

							<?php

							$GET_TOTAL_AKTIVA_LANCAR = 0;
							$GET_Total_AKTIVA_TETAP_BERSIH = 0;
							$GET_Total_AKTIVA_TETAP_TIDAK_BERWUJUD_BERSIH = 0;
							$GET_AKTIVA_LAIN_LAIN = 0;

							?>




							<tr>
								<!-- AKTIVA -->
								<th class="neraca-main-section-heading neraca-group-heading" style="font-size: 1.1rem;text-align:left; width: 500px;border: 1px solid black;  border-right:none;  border-collapse: collapse;" colspan="500">
									<div class="neraca-main-heading-wrap">
										<strong>AKTIVA</strong>
										<button type="button" class="btn btn-danger neraca-add-group-btn neraca-3d-button" data-toggle="modal" data-target="#modalNeracaKelompok" data-sisi="aktiva">Update Kelompok Transaksi</button>
									</div>
								</th>
								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;" colspan="10"></th> -->
								<!-- <th style="font-size:0.550em; text-align:left; width: 20px;" colspan="25" class="neraca-col-rp">Rp.</th> -->
								<!-- <th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 200px;" colspan="200"><?php //echo nominal(234323432) 
																																						?></th> -->
								<!-- <th style="font-size:0.550em; text-align:left; width: 20px;" colspan="20"></th> -->

								<!-- PASIVA  -->
								<th class="neraca-main-section-heading neraca-group-heading" style="font-size: 1.1rem;text-align:left; width: 500px;border: 1px solid black;    border-collapse: collapse;" colspan="500">
									<div class="neraca-main-heading-wrap">
										<strong>PASIVA</strong>
										<button type="button" class="btn btn-danger neraca-add-group-btn neraca-3d-button" data-toggle="modal" data-target="#modalNeracaKelompok" data-sisi="pasiva">Update Kelompok Transaksi</button>
									</div>
								</th>
								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;" colspan="10"></th> -->
								<!-- <th style="font-size:0.550em; text-align:left; width: 20px;" colspan="25" class="neraca-col-rp">Rp.</th> -->
								<!-- <th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 200px;" colspan="200"><?php //echo nominal(234323432) 
																																						?></th> -->
								<!-- <th style="font-size:0.550em; text-align:left; width: 20px;" colspan="20"></th> -->

							</tr>


							<tr>
								<!-- AKTIVA -->
								<th class="neraca-group-heading" data-neraca-group="aktiva_lancar" data-neraca-side="aktiva" style="font-size: 1.1rem;text-align:left; width: 500px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="500"><strong>Aktiva Lancar</strong></th>

								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->

								<!-- <th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th> -->

								<!-- <th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th> -->

								<!-- <th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th> -->

								<!-- PASIVA  -->
								<th class="neraca-group-heading" data-neraca-group="utang_lancar" data-neraca-side="pasiva" style="font-size: 1.1rem;text-align:left; width: 500px;border: 1px solid black;border-top:none;border-bottom:none;   border-collapse: collapse;" colspan="500"><strong>Utang Lancar</strong></th>

								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->

								<!-- <th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th> -->

								<!-- <th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th> -->

								<!-- <th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th> -->

							</tr>


							<tr>
								<!-- AKTIVA -->
								<th class="neraca-col-gap" style="font-size:0.550em;border:1px solid black;border-top:none;border-bottom:none;border-right:none;border-collapse:collapse;" colspan="25"></th>
								<th class="neraca-col-label" style="font-size:0.550em;border:1px solid black;border-top:none;border-bottom:none;border-right:none;border-left:none;border-collapse:collapse;text-align:left;" colspan="250"><?php echo neraca_render_label_keterangan('kas'); ?></th>
								<th class="neraca-col-rp" style="font-size:0.550em;border:1px solid black;border-top:none;border-bottom:none;border-right:none;border-left:none;border-collapse:collapse;" colspan="25">Rp.</th>
								<th class="neraca-col-input" style="font-size:0.550em;border:1px solid black;border-top:none;border-bottom:none;border-right:none;border-left:none;border-collapse:collapse;" colspan="195">
									<?php echo neraca_render_calc_legacy('kas', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?>
									<form action="<?php echo $action . '/kas'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="kas">
										<input type="tel" name="input_box" id="input_box_kas" onchange="setTwoNumberDecimal" value="<?php
										echo neraca_field_input_value($data_tbl_neraca_data, 'kas');
										$GET_TOTAL_AKTIVA_LANCAR = $GET_TOTAL_AKTIVA_LANCAR + $data_tbl_neraca_data->kas;
										?>" />
										<button type="submit" class="btn btn-success btn-xs">Simpan</button>
									</form>
								</th>
								<th class="neraca-col-center" style="font-size:0.550em;border:1px solid black;border-top:none;border-bottom:none;border-left:none;border-collapse:collapse;" colspan="5"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('utang_usaha'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('utang_usaha', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="utang_usaha" id="utang_usaha" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->utang_usaha; 
																																																																?>" ; /> -->

											<form action="<?php echo $action . '/utang_usaha'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="utang_usaha">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:black;" value="<?php //echo $data_tbl_neraca_data->utang_usaha; 
																																																																	?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="utang_usaha" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->utang_usaha);

																																															echo number_format($data_tbl_neraca_data->utang_usaha, 2, ',', '.');

																																															$TOTAL_UTANG_LANCAR = $TOTAL_UTANG_LANCAR + $data_tbl_neraca_data->utang_usaha;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>





							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('bank'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">

									<!--  -->

									<!-- <input type="tel" pattern="[0-9(,)]{15}" name="bank" id="bank" onKeyPress="return goodchars(event,'0123456789.,-',this)" min="0" max="10" step="0,25" value="<?php //echo $data_tbl_neraca_data->bank; 
																																																		?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" /> -->

									<div class="row">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('bank', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">
											<form action="<?php echo $action . '/bank'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="bank">
												<!-- 
											<input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:black;" value="<?php //echo $data_tbl_neraca_data->bank;
																																																															?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php 
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->bank);

																																															echo number_format($data_tbl_neraca_data->bank, 2, ',', '.');
																																															$GET_TOTAL_AKTIVA_LANCAR = $GET_TOTAL_AKTIVA_LANCAR + $data_tbl_neraca_data->bank;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>

										</div>
									</div>



								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('utang_pajak'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">

									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('utang_pajak', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<form action="<?php echo $action . '/utang_pajak'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="utang_pajak">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->utang_pajak;
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="utang_pajak" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->utang_pajak);

																																															echo number_format($data_tbl_neraca_data->utang_pajak, 2, ',', '.');
																																															$TOTAL_UTANG_LANCAR = $TOTAL_UTANG_LANCAR + $data_tbl_neraca_data->utang_pajak;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>



							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('piutang_usaha'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">

									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('piutang_usaha', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">

											<form action="<?php echo $action . '/piutang_usaha'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="piutang_usaha">
												<!-- 													
												<input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:black;" value="<?php //echo $data_tbl_neraca_data->piutang_usaha;
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php 
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->piutang_usaha);

																																															echo number_format($data_tbl_neraca_data->piutang_usaha, 2, ',', '.');
																																															$GET_TOTAL_AKTIVA_LANCAR = $GET_TOTAL_AKTIVA_LANCAR + $data_tbl_neraca_data->piutang_usaha;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>

										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>





							<tr>
								<!-- AKTIVA -->

								<!-- X PIUTANG NON USAHA -->
								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php //echo neraca_render_label_keterangan('piutang_non_usaha'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php //echo neraca_system_total_value('piutang_non_usaha', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">
											
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th data-neraca-group-total="utang_lancar" data-neraca-total-owner="utang_lancar" id="neraca-group-total-caption-utang_lancar" class="neraca-col-label neraca-group-total-label" style="font-size:0.550em; text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250">Utang Lancar XX</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="sm-4">
										</div>
										<div class="row" align="right">
											<div class="sm-12">


												<!-- <form action="<?php echo $action . '/piutang_non_usaha'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="piutang_non_usaha"> -->

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->piutang_non_usaha;
																																																																?>" width: 50px; /> -->

												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="total_utang_lancar" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php

																																															// echo $TOTAL_UTANG_LANCAR; 
																																															echo number_format($TOTAL_UTANG_LANCAR, 2, ',', '.');

																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:red;" />


												<!-- 																					<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
												</form> -->
											</div>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>







							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('persediaan'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('persediaan', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">



											<!-- <input type="text" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="persediaan" id="persediaan" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->persediaan; 
																																																																?>" ; /> -->


											<form action="<?php echo $action . '/persediaan'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="persediaan">
												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->persediaan;
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php 
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->persediaan);

																																															echo number_format($data_tbl_neraca_data->persediaan, 2, ',', '.');
																																															$GET_TOTAL_AKTIVA_LANCAR = $GET_TOTAL_AKTIVA_LANCAR + $data_tbl_neraca_data->persediaan;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>



								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>




							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('uang_muka_pajak'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('uang_muka_pajak', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">



											<!-- 
												<input type="text" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="uang_muka_pajak" id="uang_muka_pajak" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->uang_muka_pajak; 
																																																																		?>" ; /> -->



											<form action="<?php echo $action . '/uang_muka_pajak'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="uang_muka_pajak">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->uang_muka_pajak; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="uang_muka_pajak" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->uang_muka_pajak);

																																															echo number_format($data_tbl_neraca_data->uang_muka_pajak, 2, ',', '.');
																																															$GET_TOTAL_AKTIVA_LANCAR = $GET_TOTAL_AKTIVA_LANCAR + $data_tbl_neraca_data->uang_muka_pajak;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>





							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th data-neraca-group-total="aktiva_lancar" style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label neraca-group-total-label">Total Aktiva Lancar</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">
									<strong>

										<input type="tel" pattern="[0-9(,)]{15}" name="total_aktiva_lancar" id="total_aktiva_lancar" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																																		// echo $GET_TOTAL_AKTIVA_LANCAR; 

																																																		echo number_format($GET_TOTAL_AKTIVA_LANCAR, 2, ',', '.');
																																																		?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:red;" disabled />


								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->
								<th class="neraca-group-heading" data-neraca-group="utang_jangka_panjang" data-neraca-side="pasiva" style="font-size: 1.1rem;text-align:left; width: 310px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="295"><strong>Utang Jangka Panjang</strong></th>



								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>


							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;height: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-right:none;border-left:none;border-top:none;border-bottom:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right;  width: 150px;border: 1px solid black;border-right:none;border-left:none;border-top:none;border-bottom:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>



							<tr>
								<!-- AKTIVA -->
								<th class="neraca-group-heading" data-neraca-group="aktiva_tetap" data-neraca-side="aktiva" style="font-size: 1.1rem; width: 310px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse; text-align:left;" colspan="295"><strong>Aktiva Tetap</strong></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<!-- <input type="text" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="aktiva_tetap" id="aktiva_tetap" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->aktiva_tetap; 
																																																															?>" ; /> -->


									<!-- <form action="<?php //echo $action . '/aktiva_tetap'; 
														?>" method="post"> -->

									<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->aktiva_tetap; 
																																																													?>" width: 50px; /> -->

									<!-- <input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																														// echo str_replace('.', ',', $data_tbl_neraca_data->aktiva_tetap); 
																																														// $GET_Total_AKTIVA_TETAP_BERSIH=$GET_Total_AKTIVA_TETAP_BERSIH+$data_tbl_neraca_data->aktiva_tetap;
																																														?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />
 									-->

									<!-- 																					<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button> -->
									<!-- </form> -->


								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size: 0.550em;text-align:left; width: 310px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="295"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>






							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('aktiva_tetap_berwujud'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">




									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('aktiva_tetap_berwujud', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<!-- 
												<input type="text" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="aktiva_tetap_berwujud" id="aktiva_tetap_berwujud" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->aktiva_tetap_berwujud; 
																																																																					?>" ; /> -->


											<form action="<?php echo $action . '/aktiva_tetap_berwujud'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="aktiva_tetap_berwujud">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->aktiva_tetap_berwujud;
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->aktiva_tetap_berwujud);

																																															echo number_format($data_tbl_neraca_data->aktiva_tetap_berwujud, 2, ',', '.');

																																															$GET_Total_AKTIVA_TETAP_BERSIH = $GET_Total_AKTIVA_TETAP_BERSIH + $data_tbl_neraca_data->aktiva_tetap_berwujud;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>

										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('utang_afiliasi'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-top:none;border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black;border-top:none;border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">

									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('utang_afiliasi', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<form action="<?php echo $action . '/utang_afiliasi'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="utang_afiliasi">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->utang_afiliasi;
																																																																?>" width: 50px; /> -->

												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="utang_afiliasi" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->utang_afiliasi);

																																															echo number_format($data_tbl_neraca_data->utang_afiliasi, 2, ',', '.');
																																															$TOTAL_UTANG_LANCAR_PLUS_AFILIASI = $TOTAL_UTANG_LANCAR + $data_tbl_neraca_data->utang_afiliasi;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>





							<tr>
								<!-- AKTIVA -->

								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('akumulasi_depresiasi_atb'); ?></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('akumulasi_depresiasi_atb', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">



											<!-- 
														<input type="text" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="akumulasi_depresiasi_atb" id="akumulasi_depresiasi_atb" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->akumulasi_depresiasi_atb; 
																																																																									?>" ; /> -->



											<form action="<?php echo $action . '/akumulasi_depresiasi_atb'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="akumulasi_depresiasi_atb">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->akumulasi_depresiasi_atb; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->akumulasi_depresiasi_atb);

																																															echo number_format($data_tbl_neraca_data->akumulasi_depresiasi_atb, 2, ',', '.');
																																															$GET_Total_AKTIVA_TETAP_BERSIH = $GET_Total_AKTIVA_TETAP_BERSIH - $data_tbl_neraca_data->akumulasi_depresiasi_atb;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('utang_bank'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">
									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('utang_bank', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">
											<form action="<?php echo $action . '/utang_bank'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="utang_bank">
												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="utang_bank" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															echo number_format($data_tbl_neraca_data->utang_bank, 2, ',', '.');
																																															$TOTAL_UTANG_LANCAR_PLUS_AFILIASI += $data_tbl_neraca_data->utang_bank;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />
												<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
												<button type="submit" class="btn btn-success btn-xs">Simpan</button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none;  border-top:none;border-bottom:none;border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>

							<tr>
								<th class="neraca-col-gap neraca-alignment-placeholder" colspan="25"></th>
								<th class="neraca-col-label neraca-alignment-placeholder" colspan="250"></th>
								<th class="neraca-col-rp neraca-alignment-placeholder" colspan="25"></th>
								<th class="neraca-col-input neraca-alignment-placeholder" colspan="195"></th>
								<th class="neraca-col-center" colspan="5"></th>

								<th class="neraca-col-gap" colspan="25"></th>
								<th data-neraca-group-total="utang_jangka_panjang" data-neraca-total-owner="utang_jangka_panjang" class="neraca-col-label neraca-group-total-label" colspan="250">Total Utang</th>
								<th class="neraca-col-rp" colspan="25">Rp.</th>
								<th class="neraca-col-input" colspan="195">
									<input type="tel" name="input_box" id="TOTAL_Utang_Lancar_dan_jangka_panjang" value="<?php
										echo number_format($TOTAL_UTANG_LANCAR_PLUS_AFILIASI, 2, ',', '.');
									?>" style="font-size:1.1vw;font-weight:bold;text-align:right;color:red;" disabled />
								</th>
								<th class="neraca-col-center" colspan="5"></th>
							</tr>





							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th data-neraca-group-total="aktiva_tetap" data-neraca-total-owner="aktiva_tetap" style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label neraca-group-total-label">Total Aktiva Tetap Bersih</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"><?php //echo nominal($Total_Aktiva_Tetap_Bersih) 
																																																										?>

									<!-- <input type="text" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="total_aktiva_tetap_bersih" id="total_aktiva_tetap_bersih" placeholder="" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" value="" ; /> -->

									<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="total_aktiva_tetap" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																												// echo $GET_Total_AKTIVA_TETAP_BERSIH; 
																																												echo number_format($GET_Total_AKTIVA_TETAP_BERSIH, 2, ',', '.');
																																												?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:red;" />


								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th class="neraca-col-gap neraca-alignment-placeholder" colspan="25"></th>
								<th class="neraca-col-label neraca-alignment-placeholder" colspan="250"></th>
								<th class="neraca-col-rp neraca-alignment-placeholder" colspan="25"></th>
								<th class="neraca-col-input neraca-alignment-placeholder" colspan="195"></th>
								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>




							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;height: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-right:none;border-left:none;border-top:none;border-bottom:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right;  width: 150px;border: 1px solid black;border-right:none;border-left:none;border-top:none;border-bottom:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>









							

								<!-- Aktiva Tetap Tidak Berwujud -->



							<tr>
								<!-- AKTIVA -->
								<th class="neraca-group-heading" data-neraca-group="aktiva_tetap_tidak_berwujud" data-neraca-side="aktiva" style="font-size: 1.1rem; width: 310px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse; text-align:left;" colspan="295"><strong>Aktiva Tetap Tidak Berwujud</strong></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size: 0.550em;text-align:left; width: 310px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="295"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>






							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('aktiva_tetap_tidak_berwujud'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">




									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('aktiva_tetap_tidak_berwujud', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">



											<form action="<?php echo $action . '/aktiva_tetap_tidak_berwujud'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="aktiva_tetap_tidak_berwujud">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->aktiva_tetap_berwujud;
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->aktiva_tetap_berwujud);

																																															echo number_format($data_tbl_neraca_data->aktiva_tetap_tidak_berwujud, 2, ',', '.');

																																															$GET_Total_AKTIVA_TETAP_TIDAK_BERWUJUD_BERSIH = $GET_Total_AKTIVA_TETAP_TIDAK_BERWUJUD_BERSIH + $data_tbl_neraca_data->aktiva_tetap_tidak_berwujud;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>

										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php //echo neraca_render_label_keterangan('utang_afiliasi'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-top:none;border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">
									<!-- Rp. -->
								</th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black;border-top:none;border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">

									
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>





							<tr>
								<!-- AKTIVA -->

								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('akumulasi_depresiasi_attb'); ?></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('akumulasi_depresiasi_attb', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">





											<form action="<?php echo $action . '/akumulasi_depresiasi_attb'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="akumulasi_depresiasi_attb">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->akumulasi_depresiasi_atb; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->akumulasi_depresiasi_atb);

																																															echo number_format($data_tbl_neraca_data->akumulasi_depresiasi_attb, 2, ',', '.');
																																															$GET_Total_AKTIVA_TETAP_TIDAK_BERWUJUD_BERSIH = $GET_Total_AKTIVA_TETAP_TIDAK_BERWUJUD_BERSIH - $data_tbl_neraca_data->akumulasi_depresiasi_attb;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label">
									<!-- Total Utang -->
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">
									<!-- Rp. -->
								</th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">
									

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none;  border-top:none;border-bottom:none;border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>





							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th data-neraca-group-total="aktiva_tetap_tidak_berwujud" data-neraca-total-owner="aktiva_tetap_tidak_berwujud" style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label neraca-group-total-label">Total Aktiva Tetap Bersih</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"><?php //echo nominal($Total_Aktiva_Tetap_Bersih) 
																																																										?>

									<!-- <input type="text" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="total_aktiva_tetap_bersih" id="total_aktiva_tetap_bersih" placeholder="" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" value="" ; /> -->

									<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="total_aktiva_tetap_tidak_berwujud" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																												// echo $GET_Total_AKTIVA_TETAP_BERSIH; 
																																												echo number_format($GET_Total_AKTIVA_TETAP_TIDAK_BERWUJUD_BERSIH, 2, ',', '.');
																																												?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:red;" />


								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>




							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;height: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-right:none;border-left:none;border-top:none;border-bottom:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right;  width: 150px;border: 1px solid black;border-right:none;border-left:none;border-top:none;border-bottom:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>









							<tr>
								<!-- AKTIVA -->


								<th class="neraca-group-heading" data-neraca-group="aktiva_lain_lain" data-neraca-side="aktiva" style="font-size: 1.1rem; width: 310px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;    border-collapse: collapse; text-align:left;" colspan="295"><strong>Aktiva Lain-Lain</strong></th>

								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none; border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->



								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right;  width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->



								<th class="neraca-group-heading" data-neraca-group="modal_dan_laba_ditahan" data-neraca-side="pasiva" style="font-size: 1.1rem;text-align:left; width: 310px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;   border-collapse: collapse;" colspan="295"><strong>Modal dan Laba ditahan</strong></th>


								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none; border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>

								
								<!-- end of Aktiva Tetap Tidak Berwujud -->
									
							
							
							<!-- INSERT PIUTANG NON USAHA -->

							<tr>
								<!-- AKTIVA -->

								<!-- PIUTANG NON USAHA -->
								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('piutang_non_usaha'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('piutang_non_usaha', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">
											<form action="<?php echo $action . '/piutang_non_usaha'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="piutang_non_usaha">
												<!-- 													
												<input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->piutang_non_usaha; 
																																																															?>" width: 60px; /> -->



												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->piutang_non_usaha);

																																															echo number_format($data_tbl_neraca_data->piutang_non_usaha, 2, ',', '.');
																																															$GET_TOTAL_AKTIVA_LANCAR = $GET_TOTAL_AKTIVA_LANCAR + $data_tbl_neraca_data->piutang_non_usaha;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="sm-4">
										</div>
										<div class="row" align="right">
											<div class="sm-12">


												<!-- <form action="<?php echo $action . '/piutang_non_usaha'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="piutang_non_usaha"> -->

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->piutang_non_usaha;
																																																																?>" width: 50px; /> -->

												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php

																																															// echo $TOTAL_UTANG_LANCAR; 
																																															echo number_format($TOTAL_UTANG_LANCAR, 2, ',', '.');

																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:red;" />


												<!-- 																					<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
												</form> -->
											</div>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>


									<!-- END OF INSERT PIUTANG NON USAHA -->




							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('piutang_non_usaha_pihak_ketiga'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('piutang_non_usaha_pihak_ketiga', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">



											<!-- 
													<input type="text" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="piutang_non_usaha_pihak_ketiga" id="piutang_non_usaha_pihak_ketiga" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->piutang_non_usaha_pihak_ketiga;
																																																																																												?>" ; /> -->


											<form action="<?php echo $action . '/piutang_non_usaha_pihak_ketiga'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="piutang_non_usaha_pihak_ketiga">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->piutang_non_usaha_pihak_ketiga; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->piutang_non_usaha_pihak_ketiga);

																																															echo number_format($data_tbl_neraca_data->piutang_non_usaha_pihak_ketiga, 2, ',', '.');

																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + $data_tbl_neraca_data->piutang_non_usaha_pihak_ketiga;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('modal_dasar_dan_penyertaan'); ?></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('modal_dasar_dan_penyertaan', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">



											<form action="<?php echo $action . '/modal_dasar_dan_penyertaan'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="modal_dasar_dan_penyertaan">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->modal_dasar_dan_penyertaan; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->modal_dasar_dan_penyertaan);

																																															echo number_format($data_tbl_neraca_data->modal_dasar_dan_penyertaan, 2, ',', '.');
																																															$TOTAL_MODAL_DAN_LABA_DITAHAN = $TOTAL_MODAL_DAN_LABA_DITAHAN + $data_tbl_neraca_data->modal_dasar_dan_penyertaan;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>






							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('piutang_non_usaha_radio'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">

									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('piutang_non_usaha_radio', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">

											<!-- 
												<input type="text" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="piutang_non_usaha_radio" id="piutang_non_usaha_radio" placeholder="piutang non usaha radio" value="<?php //echo $data_tbl_neraca_data->piutang_non_usaha_radio;
																																																																												?>"> -->


											<form action="<?php echo $action . '/piutang_non_usaha_radio'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="piutang_non_usaha_radio">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->piutang_non_usaha_radio; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->piutang_non_usaha_radio);

																																															echo number_format($data_tbl_neraca_data->piutang_non_usaha_radio, 2, ',', '.');
																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + $data_tbl_neraca_data->piutang_non_usaha_radio;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>

										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('cadangan_umum'); ?></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('cadangan_umum', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<form action="<?php echo $action . '/cadangan_umum'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="cadangan_umum">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->cadangan_umum; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->cadangan_umum);

																																															echo number_format($data_tbl_neraca_data->cadangan_umum, 2, ',', '.');
																																															$TOTAL_MODAL_DAN_LABA_DITAHAN = $TOTAL_MODAL_DAN_LABA_DITAHAN + $data_tbl_neraca_data->cadangan_umum;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>






							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('ljpj_taman_gedung_kesenian_gabusan', 'ljpj-Taman Gedung Kesenian Gabusan'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('ljpj_taman_gedung_kesenian_gabusan', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">
											<!-- 
														<input type="text" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="ljpj_taman_gedung_kesenian_gabusan" id="ljpj_taman_gedung_kesenian_gabusan" placeholder="ljpj taman gedung kesenian gabusan" value="<?php //echo $data_tbl_neraca_data->ljpj_taman_gedung_kesenian_gabusan;
																																																																																						?>">
													-->

											<form action="<?php echo $action . '/ljpj_taman_gedung_kesenian_gabusan'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="ljpj_taman_gedung_kesenian_gabusan">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->ljpj_taman_gedung_kesenian_gabusan; 
																																																																?>" width: 50px; /> -->



												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->ljpj_taman_gedung_kesenian_gabusan);

																																															echo number_format($data_tbl_neraca_data->ljpj_taman_gedung_kesenian_gabusan, 2, ',', '.');
																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + $data_tbl_neraca_data->ljpj_taman_gedung_kesenian_gabusan;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('laba_bumd_pad', 'Laba BUMD (PAD)'); ?></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">

									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('laba_bumd_pad', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<form action="<?php echo $action . '/laba_bumd_pad'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="laba_bumd_pad">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->laba_bumd_pad; 
																																																																?>" width: 50px; /> -->



												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->laba_bumd_pad);

																																															echo number_format($data_tbl_neraca_data->laba_bumd_pad, 2, ',', '.');
																																															$TOTAL_MODAL_DAN_LABA_DITAHAN = $TOTAL_MODAL_DAN_LABA_DITAHAN + $data_tbl_neraca_data->laba_bumd_pad;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>


							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('ljpj_kompleks_gedung_kesenian', 'ljpj-Kompleks Gedung Kesenian'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('ljpj_kompleks_gedung_kesenian', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">

											<form action="<?php echo $action . '/ljpj_kompleks_gedung_kesenian'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="ljpj_kompleks_gedung_kesenian">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->ljpj_kompleks_gedung_kesenian; 
																																																																?>" width: 50px; /> -->



												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->ljpj_kompleks_gedung_kesenian);

																																															echo number_format($data_tbl_neraca_data->ljpj_kompleks_gedung_kesenian, 2, ',', '.');
																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + $data_tbl_neraca_data->ljpj_kompleks_gedung_kesenian;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>










							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('ljpj_radio', 'ljpj-Radio'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('ljpj_radio', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">

											<form action="<?php echo $action . '/ljpj_radio'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="ljpj_radio">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->ljpj_radio; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->ljpj_radio);

																																															echo number_format($data_tbl_neraca_data->ljpj_radio, 2, ',', '.');
																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + $data_tbl_neraca_data->ljpj_radio;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('laba_rugi_tahun_lalu', 'Laba (Rugi) Tahun Lalu'); ?></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('laba_rugi_tahun_lalu', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">



											<form action="<?php echo $action . '/laba_rugi_tahun_lalu'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="laba_rugi_tahun_lalu">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->laba_rugi_tahun_lalu; 
																																																																?>" width: 50px; /> -->

												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->laba_rugi_tahun_lalu);
																										
												echo number_format($data_tbl_neraca_data->laba_rugi_tahun_lalu, 2, ',', '.');																										
																																															$TOTAL_MODAL_DAN_LABA_DITAHAN = $TOTAL_MODAL_DAN_LABA_DITAHAN + $data_tbl_neraca_data->laba_rugi_tahun_lalu;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>






							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('ljpj_kerjasama_operasi_apotek_dharma_usaha', 'ljpj-Kerjasama Operasi Apotek Dharma Usaha'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('ljpj_kerjasama_operasi_apotek_dharma_usaha', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<form action="<?php echo $action . '/ljpj_kerjasama_operasi_apotek_dharma_usaha'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="ljpj_kerjasama_operasi_apotek_dharma_usaha">



												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->ljpj_kerjasama_operasi_apotek_dharma_usaha; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->ljpj_kerjasama_operasi_apotek_dharma_usaha);
																				
												echo number_format($data_tbl_neraca_data->ljpj_kerjasama_operasi_apotek_dharma_usaha, 2, ',', '.');
																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + $data_tbl_neraca_data->ljpj_kerjasama_operasi_apotek_dharma_usaha;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('laba_rugi_tahun_berjalan', 'Laba (Rugi) Tahun Berjalan'); ?></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">



									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('laba_rugi_tahun_berjalan', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">




											<form action="<?php echo $action . '/laba_rugi_tahun_berjalan'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="laba_rugi_tahun_berjalan">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->laba_rugi_tahun_berjalan; 
																																																																?>" width: 50px; />
												 -->

												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->laba_rugi_tahun_berjalan);
																
												echo number_format($data_tbl_neraca_data->laba_rugi_tahun_berjalan, 2, ',', '.');																
																																															$TOTAL_MODAL_DAN_LABA_DITAHAN = $TOTAL_MODAL_DAN_LABA_DITAHAN + $data_tbl_neraca_data->laba_rugi_tahun_berjalan;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />



																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>







							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('ljpj_peternakan', 'ljpj-Peternakan'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('ljpj_peternakan', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<form action="<?php echo $action . '/ljpj_peternakan'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="ljpj_peternakan">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->ljpj_peternakan; 
																																																																?>" width: 50px; /> -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->ljpj_peternakan);
																								
												echo number_format($data_tbl_neraca_data->ljpj_peternakan, 2, ',', '.');												

																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + $data_tbl_neraca_data->ljpj_peternakan;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />

																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>


							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('ijpj_kerjasama_itf_bawuran'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('ijpj_kerjasama_itf_bawuran', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">

											<form action="<?php echo $action . '/ijpj_kerjasama_itf_bawuran'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="ijpj_kerjasama_itf_bawuran">


												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->ljpj_kerjasama_adwm; 
																																																																?>" width: 50px; /> -->



												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->ljpj_kerjasama_adwm);
														
														echo number_format($data_tbl_neraca_data->ijpj_kerjasama_itf_bawuran, 2, ',', '.');
																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + $data_tbl_neraca_data->ijpj_kerjasama_itf_bawuran;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>
								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>




							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('ljpj_kerjasama_pdu_cabean_panggungharjo', 'ljpj-Kerjasama PDU Cabean Panggungharjo'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('ljpj_kerjasama_pdu_cabean_panggungharjo', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<form action="<?php echo $action . '/ljpj_kerjasama_pdu_cabean_panggungharjo'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="ljpj_kerjasama_pdu_cabean_panggungharjo">

												<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="input_box" id="input_box" placeholder="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" value="<?php //echo $data_tbl_neraca_data->ljpj_kerjasama_pdu_cabean_panggungharjo; 
																																																																?>" width: 50px; />
													 -->


												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="input_box" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
																																															// echo str_replace('.', ',', $data_tbl_neraca_data->ljpj_kerjasama_pdu_cabean_panggungharjo);
																			
echo number_format($data_tbl_neraca_data->ljpj_kerjasama_pdu_cabean_panggungharjo, 2, ',', '.');																			
																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + $data_tbl_neraca_data->ljpj_kerjasama_pdu_cabean_panggungharjo;
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>




							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"><?php echo neraca_render_label_keterangan('aset_lain_lain', 'Aset Lain-lain'); ?></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<div class="row" align="left" style="color:#f9032f;text-align:left;">
										<div class="neraca-calc-legacy" style="display:none;"><?php echo neraca_system_total_value('aset_lain_lain', isset($neraca_system_totals) ? $neraca_system_totals : array()); ?></div>
										<div class="sm-4">


											<form action="<?php echo $action . '/aset_lain_lain'; ?>" method="post" class="neraca-kode-akun-form" data-field-neraca="aset_lain_lain">

												<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="aset_lain_lain" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php
echo number_format(isset($data_tbl_neraca_data->aset_lain_lain) ? $data_tbl_neraca_data->aset_lain_lain : 0, 2, ',', '.');
																																															$GET_AKTIVA_LAIN_LAIN = $GET_AKTIVA_LAIN_LAIN + (isset($data_tbl_neraca_data->aset_lain_lain) ? $data_tbl_neraca_data->aset_lain_lain : 0);
																																															?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" />


																																	<button type="button" class="btn btn-warning btn-xs btn-neraca-get-kode-akun-form" style="white-space:nowrap;margin-left:2px;" onclick="return (window.neracaOpenSettingKodeAkun ? neracaOpenSettingKodeAkun(this) : false);"><i class="fa fa-cog"></i> Setting Kode Akun</button>
																					<button type="submit" class="btn btn-success btn-xs">Simpan </button>
											</form>
										</div>
									</div>

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;border-bottom:none; width: 150px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>




							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th data-neraca-group-total="aktiva_lain_lain" data-neraca-total-owner="aktiva_lain_lain" style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label neraca-group-total-label">Total Aktiva Lain-Lain</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right;  width: 150px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"><strong><?php //echo nominal($Aktiva_Lain_Lain) 
																																																				?></strong>

									<!-- <input type="text" class="form-control uang" onkeyup="sum_total_aktiva_lancar();" name="total_aktiva_lain_lain" id="total_aktiva_lain_lain" placeholder="" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" value="" ; /> -->

									<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="total_aktiva_lain_lain" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php 
									// echo $GET_AKTIVA_LAIN_LAIN; 
									echo number_format($GET_AKTIVA_LAIN_LAIN, 2, ',', '.');
									?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:red;" />

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th data-neraca-group-total="modal_dan_laba_ditahan" data-neraca-total-owner="modal_dan_laba_ditahan" class="neraca-col-label neraca-group-total-label" style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250">Total Modal dan Laba Ditahan</th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">

									<!-- <input type="text" class="form-control uang" onkeyup="sum_total_utang_lancar();" name="total_modal_dan_laba_ditahan" id="total_modal_dan_laba_ditahan" placeholder="" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" value="" ; /> -->

									<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="total_modal_dan_laba_ditahan" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php 
									// echo $TOTAL_MODAL_DAN_LABA_DITAHAN; 
									echo number_format($TOTAL_MODAL_DAN_LABA_DITAHAN, 2, ',', '.');
									?>" style="font-size:1.1vw;font-weight: bold;text-align:right;color:red;" />


								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>





							<tr>
								<!-- AKTIVA -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse; text-align:left;" colspan="250" class="neraca-col-label"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right;  width: 150px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->


								<th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th>

								<th style="font-size: 0.550em;text-align:left; width: 300px;border: 1px solid black;border-top:none;border-bottom:none;  border-right:none;border-left:none;  border-collapse: collapse;" colspan="250" class="neraca-col-label"></th>


								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-top:none;border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>









							<tr>
								<!-- AKTIVA -->

								<th class="neraca-group-heading" data-neraca-grand-total="aktiva" style="font-size: 1.1rem; width: 310px;border: 1px solid black;border-top:none; border-bottom:none;border-right:none;  border-collapse: collapse; text-align:left;" colspan="275"><strong>TOTAL AKTIVA</strong><div class="neraca-balance-warning">TOTAL AKTIVA DAN TOTAL PASIVA BERBEDA — ADA YANG HARUS DIPERBAIKI</div></th>

								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->



								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; border-top:none;width: 150px;border: 1px solid black;border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">

									<!-- <input type="text" class="form-control uang" onkeyup="sum();" name="total_aktiva" id="total_aktiva" placeholder="" value="" style="font-size:1vw;font-weight: bold;text-align:right;color:red;" ; /> -->


									<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="neraca-total-aktiva" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php 
									// echo $GET_TOTAL_AKTIVA_LANCAR + $GET_Total_AKTIVA_TETAP_BERSIH + $GET_AKTIVA_LAIN_LAIN; 
									echo number_format($GET_TOTAL_AKTIVA_LANCAR + $GET_Total_AKTIVA_TETAP_BERSIH + $GET_Total_AKTIVA_TETAP_TIDAK_BERWUJUD_BERSIH + $GET_AKTIVA_LAIN_LAIN, 2, ',', '.');
									?>" style="font-size:1.5vw;font-weight: bold;text-align:right;color:red;" />

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-bottom:none;border-top:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>




								<!-- PASIVA  -->
								<th class="neraca-group-heading" data-neraca-grand-total="pasiva" style="font-size: 1.1rem;text-align:left; width: 310px;border: 1px solid black;border-bottom:none;border-top:none; border-right:none;  border-collapse: collapse;" colspan="275"><strong>TOTAL PASIVA</strong><div class="neraca-balance-warning">TOTAL AKTIVA DAN TOTAL PASIVA BERBEDA — ADA YANG HARUS DIPERBAIKI</div></th>

								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->




								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-rp">Rp.</th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input">


									<!-- <input type="text" class="form-control uang" name="TOTAL_PASIVA" id="TOTAL_PASIVA" placeholder="" style="font-size:1.1vw;font-weight: bold;text-align:right;color:black;" value="" ; /> -->

									<input type="tel" pattern="[0-9(,)]{15}" name="input_box" id="neraca-total-pasiva" onchange="setTwoNumberDecimal" min="0" max="10" step="0,25" value="<?php 
									// echo 	$TOTAL_UTANG_LANCAR_PLUS_AFILIASI + $TOTAL_MODAL_DAN_LABA_DITAHAN; 
									echo number_format($TOTAL_UTANG_LANCAR_PLUS_AFILIASI + $TOTAL_MODAL_DAN_LABA_DITAHAN, 2, ',', '.');
									?>" style="font-size:1.5vw;font-weight: bold;text-align:right;color:red;" />

								</th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-bottom:none;  border-left:none; border-top:none;border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>










							<tr>
								<!-- AKTIVA -->

								<th style="font-size: 0.550em; width: 310px;border: 1px solid black;border-top:none;border-bottom:none; border-right:none;  border-collapse: collapse; text-align:left;" colspan="295"><strong></strong></th>

								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->



								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;width: 150px;border: 1px solid black;border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none; border-bottom:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>




								<!-- PASIVA  -->
								<th style="font-size: 0.550em;text-align:left; width: 310px;border: 1px solid black;border-top:none;border-bottom:none; border-right:none;  border-collapse: collapse;" colspan="295"></th>

								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->




								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-bottom:none; border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>

							<!-- Jarak dengan garis kotak paling bawah -->

							<tr>
								<!-- AKTIVA -->

								<th style="font-size: 0.550em; width: 310px;height: 10px; border: 1px solid black;border-top:none; border-right:none;  border-collapse: collapse; text-align:left;" colspan="295"><strong></strong></th>

								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; border-top:none;width: 150px;border: 1px solid black;border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;border-top:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<!-- PASIVA  -->
								<th style="font-size: 0.550em;text-align:left; width: 310px;border: 1px solid black;border-top:none; border-right:none;  border-collapse: collapse;" colspan="295"></th>

								<!-- <th style="font-size:0.550em; text-align:left; width: 10px;border: 1px solid black;border-top:none; border-right:none;border-left:none;  border-collapse: collapse;" colspan="25" class="neraca-col-gap"></th> -->

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

								<th style="font-size:0.550em; text-align:right; width: 150px;border: 1px solid black; border-right:none;border-left:none;  border-collapse: collapse;" colspan="195" class="neraca-col-input"></th>

								<th style="font-size:0.550em; text-align:left; width: 20px;border: 1px solid black;  border-left:none; border-top:none;border-collapse: collapse;" colspan="5" class="neraca-col-center"></th>

							</tr>

						</table>
						</div>
					</div>
				</div>

			</div>


		</div>

	</div>








	<!-- <div class="card card-success"> -->
	<div class="card-header">

		<!-- <div class="row"> -->
		<!-- <div class="col-12" text-align="center"> <strong><label for="nmrsj">Jumlah Pembayaran </label></strong></div> -->




		<div class="form-group">

			<div class="row">
				<div class="col-4" align="left">
					<!-- <a href="<?php //echo site_url('tbl_pembelian/') 
									?>" class="btn btn-primary">Lanjut Transaksi</a> -->
					<!-- <a href="<?php //echo site_url('tbl_pembelian') 
									?>" class="btn btn-default">Cancel</a> -->
					<!-- <input type="hidden" id="tahun_transaksi" name="tahun_transaksi" value="<?php echo $tahun_neraca; ?>" /> -->
					<input type="hidden" id="tahun_transaksi" name="tahun_transaksi" value="<?php echo $tahun_neraca; ?>" />
					<input type="hidden" id="bulan_transaksi" name="bulan_transaksi" value="<?php echo $bulan_transaksi; ?>" />
				</div>

				<div class="col-4">
					<!-- <button type="submit" class="btn btn-primary"><?php //echo $button; 
																		?></button> -->

					<?php
					if ($button == "Update") {
						$this->load->helper('dashboard_laporan_publish');
						if (!empty($bulan_transaksi) && (int) $bulan_transaksi > 0 && dashboard_laporan_is_published($this, 'neraca', $tahun_neraca, $bulan_transaksi)) {
					?>
						<a id="neraca-cetak-pdf" href="<?php echo site_url('tbl_neraca_data/neraca_cetak/' . $tahun_neraca . '/' . $bulan_transaksi)
									?>" class="btn btn-success" target="_blank">Cetak Neraca (PDF)</a>
					<?php
						}
					} ?>



				</div>
				<div class="col-4"></div>
			</div>

		</div>


		<!-- </div> -->

	</div>
</div>






<div class="form-group">

	<div class="row">
		<div class="col-4"></div>
		<div class="col-4">
			<button class="neraca-3d-button" onclick="history.back()">&#8592; Back</button>
		</div>
		<div class="col-4"></div>
	</div>
</div>



<?php

function penyebut($nilai)
{
	$nilai = abs($nilai);
	$huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
	$temp = "";
	if ($nilai < 12) {
		$temp = " " . $huruf[$nilai];
	} else if ($nilai < 20) {
		$temp = penyebut($nilai - 10) . " belas";
	} else if ($nilai < 100) {
		$temp = penyebut($nilai / 10) . " puluh" . penyebut($nilai % 10);
	} else if ($nilai < 200) {
		$temp = " seratus" . penyebut($nilai - 100);
	} else if ($nilai < 1000) {
		$temp = penyebut($nilai / 100) . " ratus" . penyebut($nilai % 100);
	} else if ($nilai < 2000) {
		$temp = " seribu" . penyebut($nilai - 1000);
	} else if ($nilai < 1000000) {
		$temp = penyebut($nilai / 1000) . " ribu" . penyebut($nilai % 1000);
	} else if ($nilai < 1000000000) {
		$temp = penyebut($nilai / 1000000) . " juta" . penyebut($nilai % 1000000);
	} else if ($nilai < 1000000000000) {
		$temp = penyebut($nilai / 1000000000) . " milyar" . penyebut(fmod($nilai, 1000000000));
	} else if ($nilai < 1000000000000000) {
		$temp = penyebut($nilai / 1000000000000) . " trilyun" . penyebut(fmod($nilai, 1000000000000));
	}
	return $temp;
}

function terbilang($nilai)
{
	if ($nilai < 0) {
		$hasil = "minus " . trim(penyebut($nilai));
	} else {
		$hasil = trim(penyebut($nilai));
	}
	return $hasil;
}


// $angka = 1530093;
// echo terbilang($angka);






?>


<!-- </body> -->




<script>
	function format_rupiah(angka) {


		var number_string = angka.replace(/[^,\d]/g, '').toString(),
			split = number_string.split(','),
			sisa = split[0].length % 3,
			rupiah = split[0].substr(0, sisa),
			ribuan = split[0].substr(sisa).match(/\d{3}/gi);

		// alert(split);
		// alert(sisa);
		// alert(rupiah);
		// alert("ribuan: " + ribuan);

		// tambahkan titik jika yang di input sudah menjadi angka ribuan
		if (ribuan) {
			separator = sisa ? '.' : '';
			rupiah += separator + ribuan.join('.');

		}

		return rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
		// return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');


	}
</script>

<!-- <script src="<?php //echo base_url() 
					?>assets/js_calc/big.js"></script> -->


<script>
	function TEST_sum_total_aktiva_lancar() {

		$va_kas = document.getElementById('kas').value;

		var huruf = document.getElementById('kas').value;
		var cek_decimal = huruf.split(",");

		Xcv = cek_decimal[0];

		const str = Xcv;

		const substr = '-';

		if (str.includes(substr) == true) {
			alert("ada -");
			var var_minus = "-";
		} else {
			alert("Tidak ada -");
			var var_minus = "";
		}

		Ycv = Xcv.replace(/[^0-9]/g, '');
		alert(Ycv);



		if (!isNaN(Ycv)) {
			alert(var_minus);
			alert("tidak kosong : " + Ycv);
			// alert(cek_decimal[1]);


			// Xcv = cek_decimal[0].replace(/,/g, "");

			// alert("replace , : " + Xcv);


			// Xcv = Xcv.replace(/./g, "");
			// alert("replace . : " + Xcv);

			var var_rupiah_kas = format_rupiah(Ycv);
			// alert(var_rupiah_kas);
			var rupiah_format = var_rupiah_kas.replace(/,/g, ".");
			// alert(rupiah_format);
			document.getElementById('kas').value = var_minus + rupiah_format;

			// const str = Xcv;
			// alert(str);

			// const substr = '.';

			// if (str.includes(substr) == true) {
			// 	alert('ada');
			// 	// Xcv = str.replace(/./g, "");
			// 	var res = str.replace(".", "");
			// 	alert(res);
			// 	var var_rupiah_kas = format_rupiah(res);
			// 	alert(var_rupiah_kas);
			// 	var rupiah_format = var_rupiah_kas.replace(/,/g, ".");
			// 	alert(rupiah_format);
			// 	document.getElementById('kas').value = rupiah_format;
			// } else {
			// 	alert('tidak ada');
			// }

			// console.log(str.includes(substr));
			// The output akan menjadi true

			// var var_rupiah_kas = format_rupiah(Xcv);
			// alert(var_rupiah_kas);
			// alert(var_rupiah_kas.replace(/,/g, "."));

			// // alert(var_rupiah_kas.replace(/,/g, ".") + "," + cek_decimal[0]);
			// alert("-----" + var_rupiah_kas.replace(/,/g, "."));
			// xqwerty = var_rupiah_kas.replace(/,/g, ".");
			// alert("====" + xqwerty);

			// // var result_total_aktiva_tetap_bersih = parseFloat($xqwerty);
			// // alert(">>>>>>" + result_total_aktiva_tetap_bersih);

			// document.getElementById('kas').value = xqwerty;
		}

		// if (!isNaN(cek_decimal[0])) {
		// 	alert(var_rupiah_kas.replace(/,/g, ".") + "," + cek_decimal[0]);
		// 	document.getElementById('kas').value = var_rupiah_kas.replace(/,/g, ".") + "," + cek_decimal[0];
		// } else {
		// 	alert(var_rupiah_kas.replace(/,/g, "."));
		// 	document.getElementById('kas').value = var_rupiah_kas.replace(/,/g, ".");
		// }


		let text = document.getElementById('kas').value;
		const myArray = text.split(",");
		// alert(myArray);

		// $va_kas = document.getElementById('kas').value.replace(",", '.');
		// alert($va_kas);

		$va_kas = parseFloat($va_kas);
		// alert($va_kas);

		var va_kas = $va_kas.toFixed(2);
		// alert(va_kas);
		// alert($va_kas);

		// document.getElementById('kas').value = format_rupiah(va_kas);



		$va_bank = document.getElementById('bank').value.replace(",", '.');
		// alert($va_bank);

		$jumlah = parseFloat($va_kas) + parseFloat($va_bank);
		var jumlah = $jumlah.toFixed(2);

		// alert($jumlah.toFixed(2));


		if (!isNaN(jumlah)) {
			document.getElementById('total_aktiva_lancar').value = format_rupiah(jumlah);


		}

		// FORMAT RUPIAH


	}
</script>

<script>
	function sum_total_aktiva_lancar() {

		if (!isNaN(parseInt(document.getElementById('kas').value.replace(/[^0-9]/g, '')))) {

			// var huruf = document.getElementById('kas').value;
			// var cek_decimal = huruf.split(",");


			// koma_belakang = cek_decimal[1];

			// Xcv = cek_decimal[0];
			// const str = Xcv;
			// const substr = '-';

			// if (str.includes(substr) == true) {
			// 	var var_minus = "-";
			// } else {
			// 	var var_minus = "";
			// }

			// Ycv = Xcv.replace(/[^0-9]/g, '');


			// if (!isNaN(Ycv)) {

			// 	var var_rupiah_kas = format_rupiah(Ycv);
			// 	var rupiah_format = var_rupiah_kas.replace(/,/g, ".");

			// 	if (!isNaN(koma_belakang)) {
			// 		document.getElementById('kas').value = var_minus + rupiah_format + "," + koma_belakang;



			// 		alert(koma_belakang.length);

			// 			alert("koma" + koma_belakang);
			// 			var va_kas = var_minus + rupiah_format + "," + koma_belakang;

			// 			alert("parsefloat" + parseFloat(koma_belakang / 10));
			// 			alert(parseInt(va_kas));

			// 			var cv = (parseInt(va_kas) + parseFloat(koma_belakang / 10)).toFixed(2);
			// 			alert("var:" + cv);
			// 			cb = parseFloat(cv * 10) + parseFloat(cv * 10);
			// 			alert(cb);
			// 			cd = parseFloat(cb / 10);
			// 			alert("total =" + cd);



			// 	} else {
			// 		document.getElementById('kas').value = var_minus + rupiah_format;
			// 		$va_kas = var_minus + rupiah_format;
			// 	}


			// }


			// ==================================

			// va_test = parseFloat($va_kas).toFixed(2) + parseFloat($va_kas).toFixed(2);
			// alert("VAS KAS" + $va_kas);
			// alert("VAS va_test" + va_test);

		} else {
			$va_kas = 0;
		}

		if (!isNaN(parseInt(document.getElementById('bank').value.replace(/[^0-9]/g, '')))) {
			$va_bank = parseInt(document.getElementById('bank').value.replace(/[^0-9]/g, ''));
		} else {
			$va_bank = 0;
		}

		if (!isNaN(parseInt(document.getElementById('piutang_usaha').value.replace(/[^0-9]/g, '')))) {
			$va_piutang_usaha = parseInt(document.getElementById('piutang_usaha').value.replace(/[^0-9]/g, ''));
		} else {
			$va_piutang_usaha = 0;
		}

		if (!isNaN(parseInt(document.getElementById('piutang_non_usaha').value.replace(/[^0-9]/g, '')))) {
			$va_piutang_non_usaha = parseInt(document.getElementById('piutang_non_usaha').value.replace(/[^0-9]/g, ''));
		} else {
			$va_piutang_non_usaha = 0;
		}

		if (!isNaN(parseInt(document.getElementById('persediaan').value.replace(/[^0-9]/g, '')))) {
			$va_persediaan = parseInt(document.getElementById('persediaan').value.replace(/[^0-9]/g, ''));
		} else {
			$va_persediaan = 0;
		}

		if (!isNaN(parseInt(document.getElementById('uang_muka_pajak').value.replace(/[^0-9]/g, '')))) {
			$va_uang_muka_pajak = parseInt(document.getElementById('uang_muka_pajak').value.replace(/[^0-9]/g, ''));
		} else {
			$va_uang_muka_pajak = 0;
		}

		var result_total_aktiva_lancar = parseInt($va_kas) + parseInt($va_bank) + parseInt($va_piutang_usaha) + parseInt($va_piutang_non_usaha) + parseInt($va_persediaan) + parseInt($va_uang_muka_pajak);

		if (!isNaN(result_total_aktiva_lancar)) {
			document.getElementById('total_aktiva_lancar').value = result_total_aktiva_lancar;
		}



		//

		if (!isNaN(parseInt(document.getElementById('aktiva_tetap').value.replace(/[^0-9]/g, '')))) {
			$va_aktiva_tetap = parseInt(document.getElementById('aktiva_tetap').value.replace(/[^0-9]/g, ''));
		} else {
			$va_aktiva_tetap = 0;
		}


		if (!isNaN(parseInt(document.getElementById('aktiva_tetap_berwujud').value.replace(/[^0-9]/g, '')))) {
			$va_aktiva_tetap_berwujud = parseInt(document.getElementById('aktiva_tetap_berwujud').value.replace(/[^0-9]/g, ''));
		} else {
			$va_aktiva_tetap_berwujud = 0;
		}

		if (!isNaN(parseInt(document.getElementById('akumulasi_depresiasi_atb').value.replace(/[^0-9]/g, '')))) {
			$va_akumulasi_depresiasi_atb = parseInt(document.getElementById('akumulasi_depresiasi_atb').value.replace(/[^0-9]/g, ''));
		} else {
			$va_akumulasi_depresiasi_atb = 0;
		}



		var result_total_aktiva_tetap_bersih = parseInt($va_aktiva_tetap) + parseInt($va_aktiva_tetap_berwujud) + parseInt($va_akumulasi_depresiasi_atb);

		if (!isNaN(result_total_aktiva_tetap_bersih)) {
			document.getElementById('total_aktiva_tetap_bersih').value = result_total_aktiva_tetap_bersih;
		}



		//
		if (!isNaN(parseInt(document.getElementById('piutang_non_usaha_pihak_ketiga').value.replace(/[^0-9]/g, '')))) {
			$va_piutang_non_usaha_pihak_ketiga = parseInt(document.getElementById('piutang_non_usaha_pihak_ketiga').value.replace(/[^0-9]/g, ''));
		} else {
			$va_piutang_non_usaha_pihak_ketiga = 0;
		}

		if (!isNaN(parseInt(document.getElementById('piutang_non_usaha_radio').value.replace(/[^0-9]/g, '')))) {
			$va_piutang_non_usaha_radio = parseInt(document.getElementById('piutang_non_usaha_radio').value.replace(/[^0-9]/g, ''));
		} else {
			$va_piutang_non_usaha_radio = 0;
		}

		if (!isNaN(parseInt(document.getElementById('ljpj_taman_gedung_kesenian_gabusan').value.replace(/[^0-9]/g, '')))) {
			$va_ljpj_taman_gedung_kesenian_gabusan = parseInt(document.getElementById('ljpj_taman_gedung_kesenian_gabusan').value.replace(/[^0-9]/g, ''));
		} else {
			$va_ljpj_taman_gedung_kesenian_gabusan = 0;
		}


		if (!isNaN(parseInt(document.getElementById('ljpj_kompleks_gedung_kesenian').value.replace(/[^0-9]/g, '')))) {
			$va_ljpj_kompleks_gedung_kesenian = parseInt(document.getElementById('ljpj_kompleks_gedung_kesenian').value.replace(/[^0-9]/g, ''));
		} else {
			$va_ljpj_kompleks_gedung_kesenian = 0;
		}


		if (!isNaN(parseInt(document.getElementById('ljpj_radio').value.replace(/[^0-9]/g, '')))) {
			$va_ljpj_radio = parseInt(document.getElementById('ljpj_radio').value.replace(/[^0-9]/g, ''));
		} else {
			$va_ljpj_radio = 0;
		}


		if (!isNaN(parseInt(document.getElementById('ljpj_kerjasama_operasi_apotek_dharma_usaha').value.replace(/[^0-9]/g, '')))) {
			$va_ljpj_kerjasama_operasi_apotek_dharma_usaha = parseInt(document.getElementById('ljpj_kerjasama_operasi_apotek_dharma_usaha').value.replace(/[^0-9]/g, ''));
		} else {
			$va_ljpj_kerjasama_operasi_apotek_dharma_usaha = 0;
		}

		if (!isNaN(parseInt(document.getElementById('ljpj_peternakan').value.replace(/[^0-9]/g, '')))) {
			$va_ljpj_peternakan = parseInt(document.getElementById('ljpj_peternakan').value.replace(/[^0-9]/g, ''));
		} else {
			$va_ljpj_peternakan = 0;
		}

		if (!isNaN(parseInt(document.getElementById('ljpj_kerjasama_adwm').value.replace(/[^0-9]/g, '')))) {
			$va_ljpj_kerjasama_adwm = parseInt(document.getElementById('ljpj_kerjasama_adwm').value.replace(/[^0-9]/g, ''));
		} else {
			$va_ljpj_kerjasama_adwm = 0;
		}


		if (!isNaN(parseInt(document.getElementById('ljpj_kerjasama_pdu_cabean_panggungharjo').value.replace(/[^0-9]/g, '')))) {
			$va_ljpj_kerjasama_pdu_cabean_panggungharjo = parseInt(document.getElementById('ljpj_kerjasama_pdu_cabean_panggungharjo').value.replace(/[^0-9]/g, ''));
		} else {
			$va_ljpj_kerjasama_pdu_cabean_panggungharjo = 0;
		}

		if (!isNaN(parseInt(document.getElementById('aset_lain_lain').value.replace(/[^0-9]/g, '')))) {
			$va_aset_lain_lain = parseInt(document.getElementById('aset_lain_lain').value.replace(/[^0-9]/g, ''));
		} else {
			$va_aset_lain_lain = 0;
		}




		var result_total_aktiva_lain_lain = parseInt($va_piutang_non_usaha_pihak_ketiga) + parseInt($va_piutang_non_usaha_radio) + parseInt($va_ljpj_taman_gedung_kesenian_gabusan) + parseInt($va_ljpj_kompleks_gedung_kesenian) + parseInt($va_ljpj_radio) + parseInt($va_ljpj_kerjasama_operasi_apotek_dharma_usaha) + parseInt($va_ljpj_peternakan) + parseInt($va_ljpj_kerjasama_adwm) + parseInt($va_ljpj_kerjasama_pdu_cabean_panggungharjo) + parseInt($va_aset_lain_lain);

		if (!isNaN(result_total_aktiva_lain_lain)) {
			// document.getElementById('total_aktiva_lain_lain').value = result_total_aktiva_lain_lain;
			document.getElementById('total_aktiva_lain_lain').value = preg_replace('/[^\d-]+/', '', $result_total_aktiva_lain_lain);;
		}



		// TOTAL_AKTIVA
		if (!isNaN(result_total_aktiva_lancar)) {
			document.getElementById('total_aktiva').value = result_total_aktiva_lancar + result_total_aktiva_tetap_bersih + result_total_aktiva_lain_lain;
		}


	}
</script>



<script>
	function sum_total_utang_lancar() {

		if (!isNaN(parseInt(document.getElementById('utang_usaha').value.replace(/[^0-9]/g, '')))) {
			$va_utang_usaha = parseInt(document.getElementById('utang_usaha').value.replace(/[^0-9]/g, ''));
		} else {
			$va_utang_usaha = 0;
		}

		if (!isNaN(parseInt(document.getElementById('utang_pajak').value.replace(/[^0-9]/g, '')))) {
			$va_utang_pajak = parseInt(document.getElementById('utang_pajak').value.replace(/[^0-9]/g, ''));
		} else {
			$va_utang_pajak = 0;
		}

		var result = parseInt($va_utang_usaha) + parseInt($va_utang_pajak);

		if (!isNaN(result)) {
			document.getElementById('total_utang_lancar').value = result;
		}




		if (!isNaN(parseInt(document.getElementById('utang_afiliasi').value.replace(/[^0-9]/g, '')))) {
			$va_utang_afiliasi = parseInt(document.getElementById('utang_afiliasi').value.replace(/[^0-9]/g, ''));
		} else {
			$va_utang_afiliasi = 0;
		}

		if (!isNaN(parseInt(document.getElementById('utang_bank').value.replace(/[^0-9]/g, '')))) {
			$va_utang_bank = parseInt(document.getElementById('utang_bank').value.replace(/[^0-9]/g, ''));
		} else {
			$va_utang_bank = 0;
		}

		var result_utang = parseInt($va_utang_afiliasi) + parseInt($va_utang_bank);

		if (!isNaN(result_utang)) {
			document.getElementById('TOTAL_Utang_Lancar_dan_jangka_panjang').value = result + result_utang;
		}


		// Modal dan Laba ditahan
		if (!isNaN(parseInt(document.getElementById('modal_dasar_dan_penyertaan').value.replace(/[^0-9]/g, '')))) {
			$va_modal_dasar_dan_penyertaan = parseInt(document.getElementById('modal_dasar_dan_penyertaan').value.replace(/[^0-9]/g, ''));
		} else {
			$va_modal_dasar_dan_penyertaan = 0;
		}


		if (!isNaN(parseInt(document.getElementById('cadangan_umum').value.replace(/[^0-9]/g, '')))) {
			$va_cadangan_umum = parseInt(document.getElementById('cadangan_umum').value.replace(/[^0-9]/g, ''));
		} else {
			$va_cadangan_umum = 0;
		}


		if (!isNaN(parseInt(document.getElementById('laba_bumd_pad').value.replace(/[^0-9]/g, '')))) {
			$va_laba_bumd_pad = parseInt(document.getElementById('laba_bumd_pad').value.replace(/[^0-9]/g, ''));
		} else {
			$va_laba_bumd_pad = 0;
		}

		if (!isNaN(parseInt(document.getElementById('laba_rugi_tahun_lalu').value.replace(/[^0-9]/g, '')))) {
			$va_laba_rugi_tahun_lalu = parseInt(document.getElementById('laba_rugi_tahun_lalu').value.replace(/[^0-9]/g, ''));
		} else {
			$va_laba_rugi_tahun_lalu = 0;
		}

		if (!isNaN(parseInt(document.getElementById('laba_rugi_tahun_berjalan').value.replace(/[^0-9]/g, '')))) {
			$va_laba_rugi_tahun_berjalan = parseInt(document.getElementById('laba_rugi_tahun_berjalan').value.replace(/[^0-9]/g, ''));
		} else {
			$va_laba_rugi_tahun_berjalan = 0;
		}


		var result_total_modal_dan_laba_ditahan = parseInt($va_modal_dasar_dan_penyertaan) + parseInt($va_cadangan_umum) + parseInt($va_laba_bumd_pad) + parseInt($va_laba_rugi_tahun_lalu) + parseInt($va_laba_rugi_tahun_berjalan);

		if (!isNaN(result_total_modal_dan_laba_ditahan)) {
			document.getElementById('total_modal_dan_laba_ditahan').value = result_total_modal_dan_laba_ditahan;
		}


		// TOTAL_PASIVA
		if (!isNaN(result)) {
			document.getElementById('TOTAL_PASIVA').value = result + result_utang + result_total_modal_dan_laba_ditahan;
		}



	}
</script>

<?php $this->load->view('anekadharma/tbl_neraca_data/partials/modal_neraca_kode_akun'); ?>

<div class="modal fade" id="modalNeracaKelompok" tabindex="-1" role="dialog" aria-labelledby="modalNeracaKelompokLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modalNeracaKelompokLabel">Kelompok Transaksi</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="neraca-kelompok-toolbar">
					<input type="text" class="form-control" id="neracaKelompokNamaBaru" maxlength="100" placeholder="Nama kelompok transaksi baru">
					<button type="button" class="btn btn-success neraca-3d-button" id="neracaKelompokTambah">Tambah Kelompok Transaksi</button>
				</div>
				<div id="neracaKelompokStatus" class="mb-2"></div>
				<div class="neraca-kelompok-table-wrap">
					<table class="table table-bordered table-sm neraca-kelompok-table">
						<thead>
							<tr>
								<th>Kelompok Transaksi</th>
								<th style="width:74px;">Aktif</th>
								<th style="width:112px;">Atur Posisi</th>
								<th style="width:184px;">Aksi</th>
							</tr>
						</thead>
						<tbody id="neracaKelompokRows"></tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalNeracaTransaksi" tabindex="-1" role="dialog" aria-labelledby="modalNeracaTransaksiLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modalNeracaTransaksiLabel">Pengaturan Transaksi</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="neraca-transaksi-toolbar">
					<input type="text" class="form-control" id="neracaTransaksiNamaBaru" maxlength="100" placeholder="Nama transaksi baru">
					<button type="button" class="btn btn-success neraca-3d-button" id="neracaTransaksiTambah">Tambah Transaksi</button>
				</div>
				<div id="neracaTransaksiStatus" class="mb-2"></div>
				<div style="overflow-x:auto;">
					<table class="table table-bordered table-sm neraca-transaksi-table">
						<thead>
							<tr>
								<th>Aksi</th>
								<th>Transaksi</th>
								<th>Detail</th>
								<th>Nominal Aplikasi</th>
								<th>Nominal Manual</th>
								<th>Pindah Posisi</th>
								<th>Aktif</th>
							</tr>
						</thead>
						<tbody id="neracaTransaksiRows"></tbody>
					</table>
				</div>
				<table class="table table-bordered table-sm neraca-transaksi-table mt-2" id="neracaTransaksiTotalTable">
					<tbody>
						<tr>
							<td></td>
							<td>
								<input type="text" class="form-control form-control-sm" id="neracaTransaksiTotalCaption" maxlength="150" placeholder="Caption total kelompok">
							</td>
							<td></td>
							<td class="text-right font-weight-bold" id="neracaTransaksiTotalApp">0,00</td>
							<td class="text-right font-weight-bold" id="neracaTransaksiTotalManual">0,00</td>
							<td></td>
							<td></td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button></div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalNeracaTransaksiDetail" tabindex="-1" role="dialog" aria-labelledby="modalNeracaTransaksiDetailLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modalNeracaTransaksiDetailLabel">Detail Nominal Aplikasi</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div id="neracaDetailStatus" class="mb-2"></div>
				<div class="neraca-detail-toolbar">
					<label class="btn btn-success neraca-source-choice">
						<input type="checkbox" class="neraca-source-checkbox" id="btnNeracaDetailSettingKodeAkun" data-neraca-source="kode_akun">
						<i class="fa fa-cog"></i> Setting Kode Akun
					</label>
					<label class="btn btn-secondary neraca-source-choice">
						<input type="checkbox" class="neraca-source-checkbox" id="btnNeracaDetailReferensi" data-neraca-source="referensi_tabel">
						<i class="fa fa-table"></i> Referensi Tabel Data
					</label>
					<label class="btn btn-secondary neraca-source-choice">
						<input type="checkbox" class="neraca-source-checkbox" id="btnNeracaDetailPageReference" data-neraca-source="halaman_aplikasi">
						<i class="fa fa-download"></i> Ambil Data dari Halaman Aplikasi
					</label>
					<label class="btn btn-secondary neraca-source-choice">
						<input type="checkbox" class="neraca-source-checkbox" id="btnNeracaDetailManual" data-neraca-source="data_manual">
						<i class="fa fa-pencil"></i> Data Manual
					</label>
				</div>
				<div id="neracaAccountDetailPanel">
					<div class="neraca-detail-source mb-3" id="neracaDetailSource"></div>
					<div class="table-responsive">
						<table class="table table-bordered table-sm">
							<thead><tr><th style="width:140px;">Kode Akun</th><th>Nama Akun</th><th style="width:220px;text-align:right;">Nominal</th></tr></thead>
							<tbody id="neracaDetailRows"></tbody>
						</table>
					</div>
					<div class="neraca-detail-total" id="neracaDetailTotal"></div>
				</div>
				<div id="neracaManualDataPanel" style="display:none;">
					<div class="d-flex justify-content-between align-items-center mb-2">
						<strong>Input Data Manual Transaksi</strong>
						<button type="button" class="btn btn-success btn-sm" id="btnNeracaManualAddRow"><i class="fa fa-plus"></i> Tambah Baris</button>
					</div>
					<div class="table-responsive">
						<table class="table table-bordered table-sm neraca-manual-table">
							<thead>
								<tr>
									<th>Tanggal *</th>
									<th>Kode Transaksi</th>
									<th>Nama Transaksi *</th>
									<th class="text-right">Nominal Debet</th>
									<th class="text-right">Nominal Kredit</th>
									<th class="text-right">Saldo</th>
									<th></th>
								</tr>
							</thead>
							<tbody id="neracaManualDataRows"></tbody>
							<tfoot>
								<tr class="font-weight-bold">
									<td colspan="3" class="text-right">Total</td>
									<td class="text-right" id="neracaManualTotalDebet">0,00</td>
									<td class="text-right" id="neracaManualTotalKredit">0,00</td>
									<td class="text-right" id="neracaManualTotalSaldo">0,00</td>
									<td></td>
								</tr>
							</tfoot>
						</table>
					</div>
					<div id="neracaManualDataStatus" class="mb-2"></div>
					<div class="text-right">
						<button type="button" class="btn btn-secondary" id="btnNeracaManualBack">Kembali ke Detail</button>
						<button type="button" class="btn btn-primary" id="btnNeracaManualSave"><i class="fa fa-save"></i> Simpan Data Manual</button>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalNeracaTransaksiReferensi" tabindex="-1" role="dialog" aria-labelledby="modalNeracaTransaksiReferensiLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modalNeracaTransaksiReferensiLabel">Referensi Tabel Data</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div id="neracaReferensiStatus" class="mb-2"></div>
				<div class="neraca-referensi-list">
					<table class="table table-bordered table-sm">
						<thead><tr><th style="width:70px;text-align:center;">Pilih</th><th>Nama Tabel</th></tr></thead>
						<tbody id="neracaReferensiRows"></tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" id="btnNeracaReferensiSimpan">Simpan Referensi</button>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalNeracaPageReference" tabindex="-1" role="dialog" aria-labelledby="modalNeracaPageReferenceLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modalNeracaPageReferenceLabel">Ambil Data dari Halaman Aplikasi</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<label for="neracaPageReferenceUrl">Alamat halaman di aplikasi</label>
				<div class="input-group mb-2">
					<input type="text" class="form-control" id="neracaPageReferenceUrl" placeholder="/nama_controller/halaman/...">
					<div class="input-group-append">
						<button type="button" class="btn btn-primary" id="btnNeracaPageReferenceGenerate">Generate</button>
					</div>
				</div>
				<div id="neracaPageReferenceStatus" class="mb-2"></div>
				<div id="neracaPageReferenceOptions" class="form-row mb-2" style="display:none;">
					<div class="col-md-6">
						<label for="neracaPageReferenceTableSelect">Tabel</label>
						<select class="form-control" id="neracaPageReferenceTableSelect"></select>
					</div>
					<div class="col-md-6">
						<label for="neracaPageReferenceColumnSelect">Kolom nominal untuk dijumlahkan</label>
						<select class="form-control" id="neracaPageReferenceColumnSelect"></select>
					</div>
				</div>
				<div id="neracaPageReferenceTotal" class="text-right font-weight-bold mb-2"></div>
				<div id="neracaPageReferencePreview" class="table-responsive"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" id="btnNeracaPageReferenceProcess" disabled>Proses</button>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<script>
(function () {
	var currentSide = 'aktiva';
	var rows = [];

	function positionKelompokModal() {
		var modal = document.getElementById('modalNeracaKelompok');
		if (!modal || !modal.classList.contains('show')) return;
		var dialog = modal.querySelector('.modal-dialog');
		var content = modal.querySelector('.modal-content');
		var header = document.querySelector('.main-header');
		if (!dialog || !content) return;

		var headerBottom = header ? Math.max(0, header.getBoundingClientRect().bottom) : 0;
		var top = Math.min(headerBottom + 5, window.innerHeight - 120);
		if (top < 8) top = 8;
		dialog.style.marginTop = top + 'px';
		dialog.style.marginBottom = '20px';
		content.style.maxHeight = Math.max(120, window.innerHeight - top - 25) + 'px';
	}

	var modalKelompokElement = document.getElementById('modalNeracaKelompok');
	if (modalKelompokElement) {
		modalKelompokElement.addEventListener('shown.bs.modal', positionKelompokModal);
	}
	if (window.jQuery) {
		jQuery(modalKelompokElement).on('shown.bs.modal', positionKelompokModal);
		jQuery(window).on('resize', positionKelompokModal);
	}
	window.addEventListener('resize', positionKelompokModal);
	if (window.ResizeObserver && document.querySelector('.main-header')) {
		new ResizeObserver(positionKelompokModal).observe(document.querySelector('.main-header'));
	}

	function loadKelompok(sisi) {
		currentSide = sisi;
		document.getElementById('modalNeracaKelompokLabel').textContent =
			(sisi === 'aktiva' ? 'Kelompok Transaksi Aktiva' : 'Kelompok Transaksi Pasiva');
		document.getElementById('neracaKelompokStatus').textContent = 'Memuat...';
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_kelompok"); ?>/' + encodeURIComponent(sisi) + '?include_inactive=1')
			.then(function (response) { return response.json(); })
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal memuat data.');
				rows = result.rows || [];
				renderRows();
				document.getElementById('neracaKelompokStatus').textContent = '';
			})
			.catch(function (error) {
				document.getElementById('neracaKelompokStatus').textContent = error.message;
			});
	}

	function renderRows() {
		var tbody = document.getElementById('neracaKelompokRows');
		tbody.innerHTML = '';
		rows.forEach(function (row, index) {
			var tr = document.createElement('tr');
			tr.innerHTML =
				'<td class="neraca-nama-cell"></td>' +
				'<td class="text-center"><input type="checkbox" class="neraca-active-toggle" aria-label="Tampilkan kelompok"></td>' +
				'<td class="text-center">' +
				(index > 0 ? '<button type="button" class="btn btn-secondary neraca-order-btn neraca-up" title="Naik">&#9650;</button>' : '') +
				(index < rows.length - 1 ? '<button type="button" class="btn btn-secondary neraca-order-btn neraca-down" title="Turun">&#9660;</button>' : '') +
				'</td>' +
				'<td class="neraca-row-actions"><button type="button" class="btn btn-warning btn-sm neraca-edit">Ubah</button></td>';
			tr.children[0].textContent = row.nama;
			tr.dataset.kode = row.kode;
			tr.dataset.id = row.id;
			var activeToggle = tr.querySelector('.neraca-active-toggle');
			activeToggle.checked = Number(row.aktif) === 1;
			activeToggle.addEventListener('change', function () {
				updateGroupStatus(row, activeToggle.checked ? 1 : 0);
			});
			tr.querySelectorAll('.neraca-up').forEach(function (button) {
				button.addEventListener('click', function () { moveRow(index, index - 1); });
			});
			tr.querySelectorAll('.neraca-down').forEach(function (button) {
				button.addEventListener('click', function () { moveRow(index, index + 1); });
			});
			tr.querySelector('.neraca-edit').addEventListener('click', function () { editRow(tr, row); });
			tbody.appendChild(tr);
		});
	}

	function postAction(url, data) {
		var formData = new FormData();
		Object.keys(data).forEach(function (key) { formData.append(key, data[key]); });
		return fetch(url, { method: 'POST', body: formData }).then(parseNeracaJsonResponse);
	}

	function parseNeracaJsonResponse(response) {
		return response.text().then(function (body) {
			var result;
			try {
				result = JSON.parse(body.replace(/^\uFEFF/, ''));
			} catch (error) {
				var detail = body.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
				throw new Error('Respons server bukan JSON (HTTP ' + response.status + '). ' + detail.slice(0, 180));
			}
			if (!response.ok && result.success !== false) {
				throw new Error(result.message || 'Permintaan gagal (HTTP ' + response.status + ').');
			}
			return result;
		});
	}

	function updateGroupStatus(row, aktif) {
		postAction('<?php echo site_url("Tbl_neraca_data/ajax_neraca_kelompok_status_update"); ?>', {
			id: row.id,
			aktif: aktif
		}).then(function (result) {
			if (!result.success) throw new Error(result.message || 'Gagal mengubah status kelompok.');
			window.location.reload();
		}).catch(function (error) {
			var rowElement = Array.from(document.querySelectorAll('#neracaKelompokRows tr'))
				.find(function (item) { return item.dataset.id === String(row.id); });
			var toggle = rowElement ? rowElement.querySelector('.neraca-active-toggle') : null;
			if (toggle) toggle.checked = Number(row.aktif) === 1;
			document.getElementById('neracaKelompokStatus').textContent = error.message;
		});
	}

	function editRow(tr, row) {
		var cell = tr.children[0];
		cell.innerHTML = '<input type="text" class="form-control form-control-sm neraca-edit-input" maxlength="100">';
		var input = cell.querySelector('input');
		input.value = row.nama;
		input.focus();
		tr.children[3].innerHTML =
			'<button type="button" class="btn btn-success btn-sm neraca-save-edit">Simpan</button> ' +
			'<button type="button" class="btn btn-secondary btn-sm neraca-cancel-edit">Batal</button>';
		tr.querySelector('.neraca-save-edit').addEventListener('click', function () {
			var nama = input.value.trim();
			if (!nama) return;
			postAction('<?php echo site_url("Tbl_neraca_data/ajax_neraca_kelompok_edit"); ?>', { id: row.id, nama: nama })
				.then(function (result) {
					if (!result.success) throw new Error(result.message || 'Gagal mengubah kelompok.');
					row.nama = nama;
					renderRows();
					jQuery('#customers th.neraca-group-heading[data-neraca-group="' + row.kode + '"] strong').text(nama);
					reconcileConfiguredNeraca();
					document.getElementById('neracaKelompokStatus').textContent = 'Kelompok transaksi berhasil diubah.';
				})
				.catch(function (error) { document.getElementById('neracaKelompokStatus').textContent = error.message; });
		});
		tr.querySelector('.neraca-cancel-edit').addEventListener('click', renderRows);
	}

	function moveRow(from, to) {
		if (to < 0 || to >= rows.length) return;
		var moved = rows.splice(from, 1)[0];
		rows.splice(to, 0, moved);
		var formData = new FormData();
		formData.append('sisi', currentSide);
		rows.forEach(function (row) { formData.append('order[]', row.kode); });
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_kelompok_update"); ?>', {
			method: 'POST',
			body: formData
		}).then(function (response) { return response.json(); })
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal menyimpan posisi.');
				renderRows();
				applySideGroupBlocksToNeraca(currentSide, rows);
				setTimeout(function () { pinNeracaGrandTotalsToBottom(); }, 0);
				document.getElementById('neracaKelompokStatus').textContent = 'Posisi berhasil disimpan.';
			})
			.catch(function (error) {
				document.getElementById('neracaKelompokStatus').textContent = error.message;
			});
	}

	function applySideGroupBlocksToNeraca(side, orderedRows) {
		if (!orderedRows || !orderedRows.length) return;
		var table = document.getElementById('customers');
		if (!table) return;
		neracaGroupOrderBySide[side] = orderedRows.map(function (row) { return row.kode; });
		assignNeracaGroupTotals(table);
		normalizeNeracaGroupTotalRows(table);
		normalizeAktivaGroupSequence(table);
		normalizeAktivaTetapHeading(table);
		normalizeUtangLancarTotalRow(table);
		normalizeUtangJangkaPanjangRows(table);
		normalizeModalLabaDitahanTotalRows(table);
		removeStrayPasivaTotalBelowModalHeading(table);

		var orderedCodes = orderedRows.map(function (row) { return row.kode; });
		Array.from(table.querySelectorAll('th.neraca-group-heading[data-neraca-side="' + side + '"][data-neraca-group]'))
			.forEach(function (heading) {
				if (orderedCodes.indexOf(heading.dataset.neracaGroup) < 0) {
					blankNeracaSide(heading.closest('tr'), side);
				}
			});
		var targetRows = Array.from(table.querySelectorAll('tbody > tr, tr')).filter(function (tr, index, all) {
			return all.indexOf(tr) === index;
		});
		var sourceUnits = [];
		targetRows.forEach(function (tr) {
			var cells = neracaCellsForSide(tr, side);
			if (cells.length === 5) sourceUnits.push({ row: tr, cells: cells });
		});

		var blocks = [];
		orderedRows.forEach(function (row) {
			var heading = jQuery(table).find('th.neraca-group-heading[data-neraca-side="' + side + '"][data-neraca-group="' + row.kode + '"]').first();
			if (!heading.length) return;
			var headingRow = heading.closest('tr')[0];
			var blockRows = [headingRow];
			var next = headingRow.nextElementSibling;
			while (next) {
				if (next.querySelector('th.neraca-group-heading[data-neraca-side="' + side + '"][data-neraca-group]')) break;
				if (next.querySelector('[data-neraca-grand-total]')) break;
				if (jQuery(next).find('[data-neraca-group-total="' + row.kode + '"]').length) blockRows.push(next);
				blockRows.push(next);
				next = next.nextElementSibling;
			}
			blocks.push({ code: row.kode, rows: blockRows.filter(function (tr, index, list) { return list.indexOf(tr) === index; }) });
		});

		var orderedUnits = [];
		blocks.forEach(function (block) {
			block.rows.forEach(function (row) {
				var unit = sourceUnits.find(function (item) { return item.row === row; });
				if (unit && orderedUnits.indexOf(unit) < 0) orderedUnits.push(unit);
			});
		});
		sourceUnits.forEach(function (unit) {
			if (orderedUnits.indexOf(unit) < 0) orderedUnits.push(unit);
		});

		var desiredUnits = orderedUnits.slice();
		sourceUnits.forEach(function (unit) {
			if (desiredUnits.indexOf(unit) < 0) desiredUnits.push(unit);
		});
		var sourceCells = desiredUnits.map(function (unit) {
			return unit.cells.slice();
		});
		sourceUnits.forEach(function (unit) {
			for (var i = 0; i < unit.cells.length; i++) {
				var placeholder = document.createElement('th');
				placeholder.className = 'neraca-side-slot-placeholder';
				unit.cells[i].replaceWith(placeholder);
				unit.cells[i] = placeholder;
			}
		});
		sourceUnits.forEach(function (unit, unitIndex) {
			unit.cells.forEach(function (placeholder, cellIndex) {
				placeholder.replaceWith(sourceCells[unitIndex][cellIndex]);
			});
		});

		var headingSlots = Array.from(table.querySelectorAll('tr')).map(function (row) {
			return { cell: neracaCellsForSide(row, side).find(function (cell) {
				return cell.matches && cell.matches('th.neraca-group-heading[data-neraca-side][data-neraca-group]');
			}) };
		}).filter(function (slot) { return !!slot.cell; });
		var orderedHeadings = orderedCodes.map(function (code) {
			return headingSlots.find(function (slot) { return slot.cell.dataset.neracaGroup === code; });
		}).filter(Boolean);
		if (orderedHeadings.length === headingSlots.length) {
			var headingNodes = orderedHeadings.map(function (slot) { return slot.cell; });
			headingSlots.forEach(function (slot) {
				var placeholder = neracaBlankHeadingCell();
				slot.cell.replaceWith(placeholder);
				slot.cell = placeholder;
			});
			headingSlots.forEach(function (slot, index) {
				slot.cell.replaceWith(headingNodes[index]);
			});
		}

		alignNeracaGroupRows(table);
	}

	function pinNeracaGrandTotalsToBottom() {
		var table = document.getElementById('customers');
		if (!table) return;
		var parent = table.tBodies[0] || table;
		var grandRows = [];
		jQuery(table).find('th[data-neraca-grand-total]').each(function () {
			var tr = this.closest('tr');
			if (tr && grandRows.indexOf(tr) < 0) grandRows.push(tr);
		});
		if (!grandRows.length) return;

		var rows = Array.from(parent.children).filter(function (row) { return row.tagName === 'TR'; });
		var trailingStart = rows.length;
		for (var i = rows.length - 1; i >= 0; i--) {
			var text = (rows[i].textContent || '').replace(/\s+/g, ' ').trim();
			var hasMeaningfulContent = text !== '' || rows[i].querySelector('input, th.neraca-group-heading');
			if (hasMeaningfulContent) break;
			trailingStart = i;
		}
		var insertBefore = rows[trailingStart] || null;

		grandRows.forEach(function (tr) { tr.remove(); });
		grandRows.forEach(function (tr) {
			if (insertBefore && insertBefore.parentNode) parent.insertBefore(tr, insertBefore);
			else parent.appendChild(tr);
		});
	}

	function assignNeracaGroupTotals(table) {
		var currentAktiva = '';
		var currentPasiva = '';
		jQuery(table).find('tr').each(function () {
			var $row = jQuery(this);
			if ($row.find('[data-neraca-group-total]').length) {
				return;
			}
			var $headings = $row.find('th.neraca-group-heading[data-neraca-side][data-neraca-group]');
			if ($headings.length) {
				$headings.each(function () {
					var side = this.dataset.neracaSide;
					var group = this.dataset.neracaGroup || '';
					if (side === 'pasiva') currentPasiva = group;
					else if (side === 'aktiva') currentAktiva = group;
				});
				return;
			}
			var text = $.trim($row.text()).replace(/\s+/g, ' ');
			if (/^Total Aktiva/i.test(text) || /^Total aktiva/i.test(text)) {
				if (currentAktiva) $row.find('th').attr('data-neraca-group-total', currentAktiva);
			}
			if (/^Total Utang/i.test(text) || /^Total Modal/i.test(text)) {
				if (currentPasiva) $row.find('th').attr('data-neraca-group-total', currentPasiva);
			}
		});
	}

	function normalizeNeracaGroupTotalRows(table) {
		jQuery(table).find('tr').each(function () {
			var $row = jQuery(this);
			var $totalLabel = $row.find('[data-neraca-group-total]').first();
			if (!$totalLabel.length) return;

			var groupCode = $totalLabel.attr('data-neraca-group-total');
			if (groupCode === 'modal_dan_laba_ditahan') {
				var $heading = jQuery(table).find('th.neraca-group-heading[data-neraca-group="' + groupCode + '"]').first();
				var $modalHeadingRow = $heading.closest('tr');
				var lastTransactionRow = null;
				var $modalCandidate = $modalHeadingRow.next();
				var preferredLastField = 'laba_rugi_tahun_berjalan';
				while ($modalCandidate.length) {
					var $nextSameSideHeading = $modalCandidate.find('th.neraca-group-heading[data-neraca-side="pasiva"][data-neraca-group]').first();
					if ($nextSameSideHeading.length || $modalCandidate.find('[data-neraca-grand-total]').length) break;
					var $pasivaCells = jQuery(neracaCellsForSide($modalCandidate[0], 'pasiva'));
					var $modalTransaction = $pasivaCells.find('form[data-field-neraca], [data-field-neraca]').first();
					if ($modalTransaction.length) {
						lastTransactionRow = $modalCandidate;
					}
					$modalCandidate = $modalCandidate.next();
				}
				var $preferred = jQuery(table).find('[data-field-neraca="' + preferredLastField + '"], form[data-field-neraca="' + preferredLastField + '"]').closest('tr');
				if ($preferred.length) lastTransactionRow = $preferred.first();
				if (lastTransactionRow) {
					if (!$row.prev().is(lastTransactionRow)) lastTransactionRow.after($row.detach());
				}
				return;
			}

			var ownerCode = $totalLabel.attr('data-neraca-total-owner') || groupCode;
			$row.attr('data-neraca-total-owner', ownerCode);
			var $heading = jQuery(table).find('th.neraca-group-heading[data-neraca-group="' + groupCode + '"]').first();
			var $headingRow = $heading.closest('tr');
			if (!$headingRow.length) return;
			var side = $heading.attr('data-neraca-side') || 'aktiva';
			var lastTransactionRow = null;
			var $candidate = $headingRow.next();

			while ($candidate.length) {
				var sameSideHeading = $candidate.find('th.neraca-group-heading[data-neraca-side="' + side + '"][data-neraca-group]').first();
				if (sameSideHeading.length) break;
				if ($candidate.find('[data-neraca-grand-total]').length) break;
				if ($candidate.is($row)) {
					$candidate = $candidate.next();
					continue;
				}

				var sideCells = neracaCellsForSide($candidate[0], side);
				var hasTransaction = sideCells.some(function (cell) {
					return cell.querySelector && cell.querySelector('form[data-field-neraca], [data-field-neraca]');
				});
				if (hasTransaction) lastTransactionRow = $candidate;
				$candidate = $candidate.next();
			}

			if (lastTransactionRow) {
				if (!$row.prev().is(lastTransactionRow)) {
					lastTransactionRow.after($row.detach());
				}
			} else {
				if (!$row.prev().is($headingRow)) {
					$headingRow.after($row.detach());
				}
			}
		});
	}

	function normalizeAktivaGroupSequence(table) {
		var $table = jQuery(table);
		var groupFields = {
			aktiva_lancar: ['kas', 'bank', 'piutang_usaha', 'persediaan', 'uang_muka_pajak'],
			aktiva_tetap: ['aktiva_tetap_berwujud', 'akumulasi_depresiasi_atb'],
			aktiva_tetap_tidak_berwujud: ['aktiva_tetap_tidak_berwujud', 'akumulasi_depresiasi_attb'],
			aktiva_lain_lain: ['piutang_non_usaha', 'piutang_non_usaha_pihak_ketiga', 'piutang_non_usaha_radio', 'ljpj_taman_gedung_kesenian_gabusan', 'ljpj_kompleks_gedung_kesenian', 'ljpj_radio', 'ljpj_kerjasama_operasi_apotek_dharma_usaha', 'ljpj_peternakan', 'ijpj_kerjasama_itf_bawuran', 'ljpj_kerjasama_pdu_cabean_panggungharjo', 'aset_lain_lain']
		};
		var blocks = [];

		Object.keys(groupFields).forEach(function (groupCode) {
			var $heading = $table.find('th.neraca-group-heading[data-neraca-side="aktiva"][data-neraca-group="' + groupCode + '"]').first();
			if (!$heading.length) return;
			var $headingRow = $heading.closest('tr');
			var $totalRow = $table.find('tr').has('[data-neraca-group-total="' + groupCode + '"]').first();
			if (!$totalRow.length) return;

			var rows = [];
			groupFields[groupCode].forEach(function (field) {
				var $fieldForm = $table.find('form[data-field-neraca="' + field + '"], [data-field-neraca="' + field + '"]').first();
				if (!$fieldForm.length) return;
				var $fieldRow = $fieldForm.closest('tr');
				if ($fieldRow.length && rows.indexOf($fieldRow[0]) < 0) rows.push($fieldRow[0]);
			});
			blocks.push({ code: groupCode, rows: [$headingRow[0]].concat(rows).concat([$totalRow[0]]) });
		});

		if (!blocks.length) return;
		var $anchor = blocks[0].rows[0] ? jQuery(blocks[0].rows[0]) : null;
		if (!$anchor || !$anchor.length) return;
		var parent = blocks[0].rows[0].parentNode;
		var allRows = [];
		blocks.forEach(function (block) {
			block.rows.forEach(function (row) { if (allRows.indexOf(row) < 0) allRows.push(row); });
		});
		var marker = document.createElement('tr');
		marker.style.display = 'none';
		parent.insertBefore(marker, $anchor[0]);
		allRows.forEach(function (row) { row.remove(); });
		blocks.forEach(function (block) {
			block.rows.forEach(function (row) { parent.insertBefore(row, marker); });
		});
		marker.remove();
	}

	function normalizeUtangJangkaPanjangRows(table) {
		var $heading = jQuery(table).find('th.neraca-group-heading[data-neraca-group="utang_jangka_panjang"]').first();
		if (!$heading.length) return;
		var $headingRow = $heading.closest('tr');
		var fields = ['utang_afiliasi', 'utang_bank'];
		var units = [];
		jQuery(table).find('tr').each(function () {
			var $row = jQuery(this);
			var $form = $row.find('form[data-field-neraca]').filter(function () {
				return fields.indexOf(jQuery(this).attr('data-field-neraca')) >= 0;
			}).first();
			if ($form.length) units.push({ field: $form.attr('data-field-neraca'), row: this });
		});

		var $anchor = $headingRow;
		fields.forEach(function (field) {
			var unit = units.find(function (item) { return item.field === field; });
			if (!unit) return;
			var $unitRow = jQuery(unit.row);
			if (!$unitRow.prev().is($anchor)) $anchor.after($unitRow.detach());
			$anchor = $unitRow;
		});
	}

	function normalizeAktivaTetapHeading(table) {
		var $heading = jQuery(table).find('th.neraca-group-heading[data-neraca-side="aktiva"][data-neraca-group="aktiva_tetap"]').first();
		if (!$heading.length) return;
		var $headingRow = $heading.closest('tr');
		var $first = jQuery(table).find('form[data-field-neraca="aktiva_tetap_berwujud"], [data-field-neraca="aktiva_tetap_berwujud"]').first().closest('tr');
		var $second = jQuery(table).find('form[data-field-neraca="akumulasi_depresiasi_atb"], [data-field-neraca="akumulasi_depresiasi_atb"]').first().closest('tr');
		var $total = jQuery(table).find('tr').has('[data-neraca-group-total="aktiva_tetap"]').first();
		var $afterTotalAktivaLancar = jQuery(table).find('tr').has('[data-neraca-group-total="aktiva_lancar"]').first();
		if (!$first.length || !$second.length || !$total.length) return;

		if (!$headingRow.prev().is($afterTotalAktivaLancar)) {
			$afterTotalAktivaLancar.after($headingRow.detach());
		}
		if (!$first.prev().is($headingRow)) $headingRow.after($first.detach());
		if (!$second.prev().is($first)) $first.after($second.detach());
		if (!$total.prev().is($second)) $second.after($total.detach());
	}

	function normalizeUtangLancarTotalRow(table) {
		var $heading = jQuery(table).find('th.neraca-group-heading[data-neraca-group="utang_lancar"]').first();
		if (!$heading.length) return;
		var $headingRow = $heading.closest('tr');
		var $totalRow = jQuery(table).find('tr').has('[data-neraca-group-total="utang_lancar"]').first();
		if (!$totalRow.length) return;

		var $lastTransactionRow = null;
		var $candidate = $headingRow.next();
		var $nextHeading = jQuery(table).find('th.neraca-group-heading[data-neraca-side="pasiva"][data-neraca-group]:not([data-neraca-group="utang_lancar"])').first();
		while ($candidate.length) {
			if ($candidate.is($totalRow) || $candidate.find('[data-neraca-grand-total]').length) break;
			if ($nextHeading.length && $candidate[0] === $nextHeading.closest('tr')[0]) break;
			var $pasivaCells = jQuery(neracaCellsForSide($candidate[0], 'pasiva'));
			if ($pasivaCells.find('form[data-field-neraca="utang_usaha"], form[data-field-neraca="utang_pajak"]').length) {
				$lastTransactionRow = $candidate;
			}
			$candidate = $candidate.next();
		}

		if (!$lastTransactionRow) {
			var $utangUsaha = jQuery(table).find('form[data-field-neraca="utang_usaha"]').closest('tr').first();
			var $utangPajak = jQuery(table).find('form[data-field-neraca="utang_pajak"]').closest('tr').first();
			$lastTransactionRow = $utangPajak.length ? $utangPajak : $utangUsaha;
		}
		if ($lastTransactionRow && !$totalRow.prev().is($lastTransactionRow)) {
			$lastTransactionRow.after($totalRow.detach());
		}
	}

	function normalizeModalLabaDitahanTotalRows(table) {
		var $heading = jQuery(table).find('th.neraca-group-heading[data-neraca-group="modal_dan_laba_ditahan"]').first();
		if (!$heading.length) return;
		var $anchor = jQuery(table).find('[data-field-neraca="laba_rugi_tahun_berjalan"], form[data-field-neraca="laba_rugi_tahun_berjalan"]').closest('tr').first();
		var $total = jQuery(table).find('tr').has('[data-neraca-group-total="modal_dan_laba_ditahan"]').first();
		if (!$anchor.length || !$total.length) return;
		if (!$total.prev().is($anchor)) $anchor.after($total.detach());

		var $candidate = $anchor.next();
		while ($candidate.length && !$candidate.find('th[data-neraca-grand-total]').length) {
			if ($candidate.is($total) || $candidate.find('[data-neraca-group-total="modal_dan_laba_ditahan"]').length) {
				$candidate = $candidate.next();
				continue;
			}
			var text = $.trim($candidate.text()).replace(/\s+/g, ' ');
			if (text === '') $candidate.remove();
			else break;
			$candidate = $anchor.next();
		}
	}

	function removeStrayPasivaTotalBelowModalHeading(table) {
		jQuery(table).find('th.neraca-group-heading[data-neraca-group="modal_dan_laba_ditahan"]').each(function () {
			var $headingRow = jQuery(this.closest('tr'));
			var fields = ['modal_dasar_dan_penyertaan', 'cadangan_umum', 'laba_bumd_pad', 'laba_rugi_tahun_lalu', 'laba_rugi_tahun_berjalan'];
			var sourceUnits = [];
			jQuery(table).find('tr').each(function () {
				var cells = neracaCellsForSide(this, 'pasiva');
				if (cells.length !== 5) return;
				var form = cells[3].querySelector('form[data-field-neraca]')
					|| cells[3].querySelector('[data-field-neraca]');
				if (!form) return;
				var field = form.dataset.fieldNeraca
					|| (form.closest && form.closest('[data-field-neraca]') ? form.closest('[data-field-neraca]').dataset.fieldNeraca : '');
				if (fields.indexOf(field) >= 0) sourceUnits.push({ field: field, row: this, cells: cells });
			});

			var targetRows = [];
			var $candidate = $headingRow.next();
			while ($candidate.length && targetRows.length < fields.length) {
				if ($candidate.find('th.neraca-group-heading[data-neraca-side="pasiva"][data-neraca-group]').length) break;
				if ($candidate.find('[data-neraca-grand-total]').length) break;
				targetRows.push($candidate[0]);
				$candidate = $candidate.next();
			}
			if (sourceUnits.length < fields.length || targetRows.length < fields.length) return;

			targetRows.forEach(function (targetRow, index) {
				var source = sourceUnits.find(function (unit) { return unit.field === fields[index]; });
				if (!source) return;
				var targetCells = neracaCellsForSide(targetRow, 'pasiva');
				var sourceCells = source.cells.slice();
				targetCells.forEach(function (targetCell) {
					targetCell.remove();
				});
				source.cells.forEach(function (sourceCell) {
					var blank = document.createElement('th');
					blank.setAttribute('colspan', sourceCell.getAttribute('colspan') || '1');
					sourceCell.replaceWith(blank);
				});
				sourceCells.forEach(function (sourceCell) {
					targetRow.appendChild(sourceCell);
				});
			});
		});
	}

	document.getElementById('neracaKelompokTambah').addEventListener('click', function () {
		var input = document.getElementById('neracaKelompokNamaBaru');
		var nama = input.value.trim();
		if (!nama) {
			document.getElementById('neracaKelompokStatus').textContent = 'Nama kelompok transaksi wajib diisi.';
			input.focus();
			return;
		}
		postAction('<?php echo site_url("Tbl_neraca_data/ajax_neraca_kelompok_add"); ?>', { sisi: currentSide, nama: nama })
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal menambah kelompok.');
				window.location.reload();
			})
			.catch(function (error) { document.getElementById('neracaKelompokStatus').textContent = error.message; });
	});

	document.querySelectorAll('.neraca-add-group-btn').forEach(function (button) {
		button.addEventListener('click', function () { loadKelompok(button.dataset.sisi); });
	});

	jQuery(window).on('load', function () {
		assignNeracaGroupTotals(document.getElementById('customers'));
	});

	var currentTransactionGroup = '';
	var transactionRows = [];
	var neracaFormRecordId = <?php echo isset($data_tbl_neraca_data->id) ? (int) $data_tbl_neraca_data->id : 0; ?>;
	var neracaCanUpdate = <?php echo !empty($neraca_can_publish) ? 'true' : 'false'; ?>;
	var pasivaFields = ['utang_usaha', 'utang_pajak', 'utang_lain_lain', 'utang_afiliasi', 'utang_bank', 'modal_dasar_dan_penyertaan', 'cadangan_umum', 'laba_bumd_pad', 'laba_rugi_tahun_lalu', 'laba_rugi_tahun_berjalan'];
	var neracaGroupOrderBySide = { aktiva: [], pasiva: [] };
	var neracaGroupTransactionOrder = {};
	var neracaComputedGroupTotals = {};

	function setupTransactionTriggers() {
		document.querySelectorAll('#customers th[data-neraca-group]').forEach(function (heading) {
			if (heading.querySelector('.neraca-transaction-trigger')) return;
			var button = document.createElement('button');
			button.type = 'button';
			button.className = 'neraca-transaction-trigger neraca-3d-button';
			button.textContent = 'Tambah Transaksi';
			button.dataset.group = heading.dataset.neracaGroup;
			button.addEventListener('click', function () { openTransactionModal(button.dataset.group); });
			heading.appendChild(button);
		});
	}

	function openTransactionModal(group) {
		currentTransactionGroup = group;
		positionTransactionModal();
		jQuery('#modalNeracaTransaksi').modal('show');
		var backdrop = document.querySelectorAll('.modal-backdrop');
		if (backdrop.length) backdrop[backdrop.length - 1].style.zIndex = '1065';
		document.getElementById('modalNeracaTransaksiLabel').textContent = 'Pengaturan Transaksi - ' +
			(document.querySelector('#customers th[data-neraca-group="' + group + '"] strong')?.textContent || group);
		document.getElementById('neracaTransaksiStatus').textContent = 'Memuat...';
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi"); ?>/' + encodeURIComponent(group) +
			'?include_inactive=1&record_id=' + encodeURIComponent(neracaFormRecordId))
			.then(parseNeracaJsonResponse)
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal memuat transaksi.');
				transactionRows = result.rows || [];
				renderTransactionRows();
				fetchCurrentGroupCaption();
				document.getElementById('neracaTransaksiStatus').textContent = '';
			})
			.catch(function (error) { document.getElementById('neracaTransaksiStatus').textContent = error.message; });
	}

	function fetchCurrentGroupCaption() {
		var heading = document.querySelector('#customers th[data-neraca-group="' + currentTransactionGroup + '"]');
		var side = heading && heading.dataset.neracaSide ? heading.dataset.neracaSide : 'aktiva';
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_kelompok"); ?>/' + encodeURIComponent(side))
			.then(parseNeracaJsonResponse)
			.then(function (result) {
				if (!result.success) return;
				var group = (result.rows || []).find(function (row) { return row.kode === currentTransactionGroup; });
				document.getElementById('neracaTransaksiTotalCaption').value =
					group && group.total_caption ? group.total_caption :
					(currentTransactionGroup === 'utang_lancar' ? 'Utang Lancar XX' :
						(document.querySelector('#customers th[data-neraca-group="' + currentTransactionGroup + '"] strong')?.textContent || 'Total'));
			});
	}

	function positionTransactionModal() {
		var modal = document.getElementById('modalNeracaTransaksi');
		if (!modal) return;
		var dialog = modal.querySelector('.modal-dialog');
		var content = modal.querySelector('.modal-content');
		var header = document.querySelector('.main-header');
		var headerBottom = header ? Math.max(0, header.getBoundingClientRect().bottom) : 0;
		var top = Math.min(headerBottom + 5, window.innerHeight - 120);
		if (top < 8) top = 8;
		if (dialog) {
			dialog.style.marginTop = top + 'px';
			dialog.style.marginBottom = '20px';
		}
		if (content) content.style.maxHeight = Math.max(120, window.innerHeight - top - 25) + 'px';
	}

	function positionTransactionDetailModal() {
		var modal = document.getElementById('modalNeracaTransaksiDetail');
		if (!modal) return;
		var dialog = modal.querySelector('.modal-dialog');
		var content = modal.querySelector('.modal-content');
		var header = document.querySelector('.main-header');
		var headerBottom = header ? Math.max(0, header.getBoundingClientRect().bottom) : 0;
		var top = Math.min(headerBottom + 5, window.innerHeight - 120);
		if (top < 8) top = 8;
		if (dialog) {
			dialog.style.marginTop = top + 'px';
			dialog.style.marginBottom = '20px';
		}
		if (content) content.style.maxHeight = Math.max(120, window.innerHeight - top - 25) + 'px';
	}

	jQuery(document).ready(function () {
		jQuery('#modalNeracaTransaksi').on('shown.bs.modal', function () {
			jQuery('body').addClass('neraca-transaksi-modal-open');
			positionTransactionModal();
			var backdrop = document.querySelectorAll('.modal-backdrop');
			if (backdrop.length) backdrop[backdrop.length - 1].style.zIndex = '1065';
		});
		jQuery('#modalNeracaTransaksi').on('hidden.bs.modal', function () {
			jQuery('body').removeClass('neraca-transaksi-modal-open');
		});
		jQuery('#modalNeracaTransaksiDetail').on('shown.bs.modal', function () {
			jQuery('body').addClass('neraca-transaksi-modal-open');
			positionTransactionDetailModal();
		});
		jQuery('#modalNeracaTransaksiDetail').on('hidden.bs.modal', function () {
			jQuery('body').removeClass('neraca-transaksi-modal-open');
		});
	});
	window.addEventListener('resize', function () {
		positionTransactionModal();
		positionTransactionDetailModal();
	});

	var neracaHeaderObserverTarget = document.querySelector('.main-header');
	if (window.ResizeObserver && neracaHeaderObserverTarget) {
		new ResizeObserver(function () {
			positionTransactionModal();
			positionTransactionDetailModal();
		}).observe(neracaHeaderObserverTarget);
	}

	function renderTransactionRows() {
		var tbody = document.getElementById('neracaTransaksiRows');
		tbody.innerHTML = '';
		transactionRows.forEach(function (row, index) {
			var tr = document.createElement('tr');
			tr.innerHTML = '<td class="neraca-transaksi-actions">' +
				'<button type="button" class="btn btn-warning btn-sm transaksi-edit">Ubah</button> ' +
				'<button type="button" class="btn btn-danger btn-sm transaksi-delete">Hapus</button></td>' +
				'<td class="neraca-transaksi-name"></td>' +
				'<td class="text-left"><button type="button" class="btn btn-info btn-sm neraca-detail-button">Detail</button></td>' +
				'<td class="neraca-transaksi-app"></td>' +
				'<td class="neraca-transaksi-manual"></td>' +
				'<td class="text-center">' +
				(index > 0 ? '<button type="button" class="btn btn-secondary neraca-order-btn transaksi-up" title="Naik">&#9650;</button>' : '') +
				(index < transactionRows.length - 1 ? '<button type="button" class="btn btn-secondary neraca-order-btn transaksi-down" title="Turun">&#9660;</button>' : '') +
				'</td><td class="text-center"><input type="checkbox" class="neraca-active-toggle" aria-label="Tampilkan transaksi"></td>';
			tr.querySelector('.neraca-transaksi-name').textContent = row.nama;
			tr.dataset.id = row.id;
			var activeToggle = tr.querySelector('.neraca-active-toggle');
			activeToggle.checked = Number(row.aktif) === 1;
			activeToggle.addEventListener('change', function () {
				updateTransactionStatus(row, activeToggle.checked ? 1 : 0);
			});
			var nominal = readTransactionNominal(row.kode);
			if (row.nominal !== undefined && row.nominal !== null) nominal.manual = row.nominal;
			tr.querySelector('.neraca-transaksi-app').textContent = nominal.app;
			tr.querySelector('.neraca-transaksi-manual').textContent = nominal.manual;
			tr.querySelector('.neraca-detail-button').addEventListener('click', function () { openTransactionDetail(row.kode, row.id); });
			tr.querySelector('.transaksi-up')?.addEventListener('click', function () { moveTransaction(index, index - 1); });
			tr.querySelector('.transaksi-down')?.addEventListener('click', function () { moveTransaction(index, index + 1); });
			var nameCell = tr.querySelector('.neraca-transaksi-name');
			var manualCell = tr.querySelector('.neraca-transaksi-manual');
			var editButton = tr.querySelector('.transaksi-edit');

			function setInlineEditing(editing) {
				tr.classList.toggle('neraca-transaction-editing', editing);
				editButton.textContent = editing ? 'Selesai' : 'Ubah';
				editButton.classList.toggle('btn-danger', editing);
				editButton.classList.toggle('btn-warning', !editing);
			}

			function beginInlineEdit(field) {
				if (tr.classList.contains('neraca-transaction-editing')) return;
				if (field === 'manual' && Number(row.aktif) !== 1) return;

				var cell = field === 'name' ? nameCell : manualCell;
				var savedValue = field === 'name' ? row.nama : nominal.manual;
				var input = document.createElement('input');
				var saving = false;
				input.type = 'text';
				input.className = 'form-control form-control-sm ' +
					(field === 'name' ? 'neraca-transaction-name-input' : 'neraca-transaction-manual-input');
				if (field === 'name') {
					input.maxLength = 100;
				} else {
					input.inputMode = 'decimal';
				}
				input.value = savedValue;
				cell.textContent = '';
				cell.appendChild(input);
				setInlineEditing(true);

				if (field === 'manual') {
					input.addEventListener('input', function () {
						formatModalNominalInput(input);
					});
				}

				input.addEventListener('keydown', function (event) {
					if (event.key === 'Enter') {
						event.preventDefault();
						input.blur();
					}
				});
				input.addEventListener('blur', function () {
					if (saving) return;
					var value;
					var saveRequest;
					if (field === 'name') {
						value = input.value.trim();
						if (!value) {
							document.getElementById('neracaTransaksiStatus').textContent = 'Nama transaksi tidak boleh kosong.';
							cell.textContent = row.nama;
							setInlineEditing(false);
							return;
						}
						if (value === row.nama) {
							cell.textContent = row.nama;
							setInlineEditing(false);
							return;
						}
						saveRequest = postAction('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_edit"); ?>', {
							id: row.id,
							nama: value
						}).then(function (result) {
							if (!result.success) throw new Error(result.message || 'Gagal mengubah transaksi.');
							row.nama = value;
							cell.textContent = value;
							syncTransactionNameToTable(row.kode, value);
						});
					} else {
						var rawNominal = input.value.trim().replace(/\s/g, '') || '0';
						if (!/^-?[\d.]+(?:,\d{0,2})?$/.test(rawNominal)) {
							document.getElementById('neracaTransaksiStatus').textContent = 'Nominal manual tidak valid.';
							cell.textContent = savedValue;
							setInlineEditing(false);
							return;
						}
						var normalizedNominal = rawNominal.replace(/\./g, '').replace(',', '.');
						if (!/^-?\d+(?:\.\d{0,2})?$/.test(normalizedNominal)) {
							document.getElementById('neracaTransaksiStatus').textContent = 'Nominal manual tidak valid.';
							cell.textContent = savedValue;
							setInlineEditing(false);
							return;
						}
						value = formatModalNominal(parseFloat(normalizedNominal));
						if (value === savedValue) {
							cell.textContent = savedValue;
							setInlineEditing(false);
							return;
						}
						if (!neracaFormRecordId) {
							document.getElementById('neracaTransaksiStatus').textContent = 'Simpan data neraca terlebih dahulu sebelum mengubah nominal manual.';
							cell.textContent = savedValue;
							setInlineEditing(false);
							return;
						}
						var formData = new FormData();
						formData.append('transaction_id', row.id);
						formData.append('record_id', neracaFormRecordId);
						formData.append('nominal', value);
						saveRequest = fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_manual_update"); ?>', {
							method: 'POST',
							body: formData
						}).then(parseNeracaJsonResponse).then(function (result) {
							if (!result.success) throw new Error(result.message || 'Gagal menyimpan nominal manual.');
							value = result.nominal_formatted;
							cell.textContent = value;
							cell.dataset.manualValue = value;
							var fieldForm = Array.from(document.querySelectorAll('#customers form.neraca-kode-akun-form[data-field-neraca]'))
								.find(function (form) { return form.dataset.fieldNeraca === row.kode; });
							var fieldInput = fieldForm ? fieldForm.querySelector('input[name="input_box"]') : null;
							if (fieldInput) {
								fieldInput.value = value;
								fieldInput.defaultValue = value;
								fieldInput.dispatchEvent(new Event('input', { bubbles: true }));
							}
							row.manual = value;
							refreshTransactionTotal();
							recalculateNeracaTotals();
						});
					}

					saving = true;
					saveRequest.then(function () {
						document.getElementById('neracaTransaksiStatus').textContent =
							field === 'name' ? 'Nama transaksi berhasil disimpan.' : 'Nominal manual berhasil disimpan.';
					}).catch(function (error) {
						document.getElementById('neracaTransaksiStatus').textContent = error.message;
						cell.textContent = savedValue;
					}).then(function () {
						setInlineEditing(false);
					});
				});
				input.focus();
				input.select();
			}

			nameCell.title = 'Klik untuk mengubah nama transaksi';
			nameCell.addEventListener('click', function () { beginInlineEdit('name'); });
			manualCell.title = Number(row.aktif) === 1
				? 'Klik untuk mengubah nominal manual'
				: 'Aktifkan transaksi untuk mengubah nominal manual.';
			manualCell.addEventListener('click', function () { beginInlineEdit('manual'); });
			editButton.addEventListener('click', function () {
				if (tr.classList.contains('neraca-transaction-editing')) {
					var input = tr.querySelector('.neraca-transaction-name-input, .neraca-transaction-manual-input');
					if (input) input.blur();
					return;
				}
				beginInlineEdit('name');
			});
			tr.querySelector('.transaksi-delete').addEventListener('click', function () {
				if (!window.confirm('Hapus transaksi "' + row.nama + '" dari neraca? Transaksi akan dinonaktifkan dan tetap tersimpan.')) return;
				postAction('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_delete"); ?>', { id: row.id })
					.then(function (result) {
						if (!result.success) throw new Error(result.message || 'Gagal menghapus transaksi.');
						window.location.reload();
					})
					.catch(function (error) { document.getElementById('neracaTransaksiStatus').textContent = error.message; });
			});
			tbody.appendChild(tr);
		});
		refreshTransactionTotal();
	}

	function updateTransactionStatus(row, aktif) {
		postAction('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_status_update"); ?>', {
			id: row.id,
			aktif: aktif
		}).then(function (result) {
			if (!result.success) throw new Error(result.message || 'Gagal mengubah status transaksi.');
			window.location.reload();
		}).catch(function (error) {
			var rowElement = Array.from(document.querySelectorAll('#neracaTransaksiRows tr'))
				.find(function (item) { return item.dataset.id === String(row.id); });
			var toggle = rowElement ? rowElement.querySelector('.neraca-active-toggle') : null;
			if (toggle) toggle.checked = Number(row.aktif) === 1;
			document.getElementById('neracaTransaksiStatus').textContent = error.message;
		});
	}

	function syncTransactionNameToTable(field, nama) {
		if (!field) return;
		var form = document.querySelector('form.neraca-kode-akun-form[data-field-neraca="' + field + '"]');
		var labelTh = null;
		if (form) {
			var inputTh = form.closest('th');
			labelTh = findNeracaLabelForInput(inputTh);
		} else {
			labelTh = document.querySelector('#customers th.neraca-col-label[data-field-neraca="' + field + '"], #customers [data-field-neraca="' + field + '"].neraca-col-label');
		}
		if (!labelTh) return;
		var labelText = labelTh.querySelector('.neraca-label-text');
		if (labelText) labelText.textContent = nama;
		else labelTh.textContent = nama;
	}

	function findNeracaLabelForInput(inputTh) {
		if (!inputTh) return null;
		var rp = inputTh.previousElementSibling;
		if (rp) {
			var label = rp.previousElementSibling;
			if (label && (label.classList.contains('neraca-col-label') || label.getAttribute('colspan') === '250')) return label;
		}
		var row = inputTh.closest('tr');
		return row ? row.querySelector('th.neraca-col-label') : null;
	}

	function removeTransactionRowFromTable(field) {
		if (!field) return;
		var form = document.querySelector('form.neraca-kode-akun-form[data-field-neraca="' + field + '"]');
		var row = form ? form.closest('tr') : null;
		if (row) {
			var side = neracaCellsForSide(row, 'aktiva').indexOf(form.closest('th')) >= 0 ? 'aktiva' : 'pasiva';
			blankNeracaSide(row, side);
		}
		else {
			var marked = document.querySelector('#customers [data-field-neraca="' + field + '"]');
			if (marked) {
				var markedRow = marked.closest('tr');
				if (markedRow) {
					var aktivaCells = neracaCellsForSide(markedRow, 'aktiva');
					var side = aktivaCells.some(function (cell) { return cell === marked || cell.contains(marked); }) ? 'aktiva' : 'pasiva';
					blankNeracaSide(markedRow, side);
				}
			}
		}
		pinNeracaGrandTotalsToBottom();
	}

	function readTransactionNominal(field) {
		var form = document.querySelector('form.neraca-kode-akun-form[data-field-neraca="' + field + '"]');
		var app = '0,00';
		var manual = '0,00';
		if (form) {
			var calc = form.closest('.neraca-col-input')?.querySelector('.neraca-calc-display')
				|| form.parentElement?.querySelector('.neraca-calc-display');
			if (!calc) calc = form.closest('th')?.querySelector('.neraca-calc-display');
			if (!calc) calc = form.closest('th')?.querySelector('.neraca-calc-legacy');
			if (calc && $.trim($(calc).text()) !== '') app = $.trim($(calc).text());
			var input = form.querySelector('input[name="input_box"], input[type="tel"]');
			if (input && $.trim(input.value) !== '') manual = $.trim(input.value);
		}
		return { app: app, manual: manual };
	}

	function parseModalNominal(value) {
		var text = String(value == null ? '' : value).trim();
		text = text.replace(/\s/g, '').replace(/\./g, '').replace(',', '.');
		var number = parseFloat(text);
		return isNaN(number) ? 0 : number;
	}

	function formatModalNominal(value) {
		return Number(value || 0).toLocaleString('id-ID', {
			minimumFractionDigits: 2,
			maximumFractionDigits: 2
		});
	}

	function formatModalNominalInput(input) {
		var rawValue = input.value;
		var caret = input.selectionStart == null ? rawValue.length : input.selectionStart;
		var prefix = rawValue.slice(0, caret);
		// Preserve the logical caret position when grouping separators are added.
		var digitsBeforeCaret = (prefix.match(/\d/g) || []).length;
		var decimalBeforeCaret = prefix.indexOf(',') !== -1;
		var fractionDigitsBeforeCaret = decimalBeforeCaret
			? (prefix.slice(prefix.indexOf(',') + 1).match(/\d/g) || []).length
			: 0;
		var cleanedValue = rawValue.replace(/[^\d,.-]/g, '');
		var negative = cleanedValue.charAt(0) === '-';
		var unsignedValue = cleanedValue.replace(/-/g, '');
		var decimalIndex = unsignedValue.indexOf(',');
		var hasDecimal = decimalIndex !== -1;
		var integerPart = hasDecimal ? unsignedValue.slice(0, decimalIndex) : unsignedValue;
		var integerDigits = integerPart.replace(/\D/g, '');
		var fractionDigits = hasDecimal
			? unsignedValue.slice(decimalIndex + 1).replace(/\D/g, '').slice(0, 2)
			: '';

		if (!integerDigits && hasDecimal) integerDigits = '0';
		var groupedInteger = integerDigits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
		var formattedValue = (negative ? '-' : '') + groupedInteger + (hasDecimal ? ',' + fractionDigits : '');
		input.value = formattedValue;

		var nextCaret;
		if (decimalBeforeCaret && hasDecimal) {
			nextCaret = formattedValue.indexOf(',') + 1 + Math.min(fractionDigitsBeforeCaret, fractionDigits.length);
		} else {
			var integerDigitsBeforeCaret = Math.min(digitsBeforeCaret, integerDigits.length);
			nextCaret = negative ? 1 : 0;
			var digitsSeen = 0;
			while (
				nextCaret < formattedValue.length &&
				formattedValue.charAt(nextCaret) !== ',' &&
				digitsSeen < integerDigitsBeforeCaret
			) {
				if (/\d/.test(formattedValue.charAt(nextCaret))) digitsSeen++;
				nextCaret++;
			}
		}
		input.setSelectionRange(nextCaret, nextCaret);
	}

	function refreshTransactionTotal() {
		var appTotal = 0;
		var manualTotal = 0;
		transactionRows.forEach(function (row) {
			if (Number(row.aktif) !== 1) return;
			var nominal = readTransactionNominal(row.kode);
			appTotal += parseModalNominal(nominal.app);
			manualTotal += parseModalNominal(nominal.manual);
		});
		document.getElementById('neracaTransaksiTotalApp').textContent = formatModalNominal(appTotal);
		document.getElementById('neracaTransaksiTotalManual').textContent = formatModalNominal(manualTotal);
	}

	function openTransactionDetail(field, transactionId) {
		currentDetailField = field;
		if (transactionId) currentDetailTransactionId = Number(transactionId);
		var detailTransactionId = currentDetailTransactionId;
		var source = getNeracaTransactionSource(detailTransactionId, field);
		neracaPageReferenceActive = source === 'halaman_aplikasi';
		setNeracaSourceChoice(source);
		document.getElementById('neracaAccountDetailPanel').style.display = '';
		document.getElementById('neracaManualDataPanel').style.display = 'none';
		jQuery('#modalNeracaTransaksi').modal('hide');
		jQuery('#modalNeracaTransaksiDetail').modal('show');
		positionTransactionDetailModal();
		document.getElementById('modalNeracaTransaksiDetailLabel').textContent = 'Detail Nominal Aplikasi - ' + field.replace(/_/g, ' ');
		document.getElementById('neracaDetailStatus').textContent = 'Memuat...';
		document.getElementById('neracaDetailRows').innerHTML = '';
		document.getElementById('neracaDetailTotal').textContent = '';
		var tahun = <?php echo (int) $tahun_neraca; ?>;
		var bulan = <?php echo (int) $bulan_transaksi; ?>;
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_detail"); ?>/' + encodeURIComponent(field) + '?tahun=' + tahun + '&bulan=' + bulan)
			.then(function (response) { return response.json(); })
			.then(function (result) {
				if (currentDetailTransactionId !== detailTransactionId || currentDetailField !== field) return;
				if (!result.success) throw new Error(result.message || 'Gagal memuat detail.');
				document.getElementById('modalNeracaTransaksiDetailLabel').textContent = 'Detail Nominal Aplikasi - ' + (result.label || field);
				document.getElementById('neracaDetailSource').textContent =
					'Sumber: ' + result.source_script + ' | Tabel: ' + (result.source_tables || []).join(', ') +
					' | Periode: ' + (result.bulan || '-') + '/' + (result.tahun || '-');
				var tbody = document.getElementById('neracaDetailRows');
				tbody.innerHTML = '';
				(result.details || []).forEach(function (detail) {
					var tr = document.createElement('tr');
					tr.innerHTML = '<td></td><td></td><td style="text-align:right;"></td>';
					tr.children[0].textContent = detail.kode_akun;
					tr.children[1].textContent = detail.nama_akun;
					tr.children[2].textContent = detail.nominal_formatted;
					tbody.appendChild(tr);
				});
				document.getElementById('neracaDetailTotal').textContent = 'Total: ' + result.total_formatted;
				if (source !== 'halaman_aplikasi' && source !== 'data_manual') {
					applyNeracaAppNominal(field, detailTransactionId, result.total_formatted);
				}
				document.getElementById('neracaDetailStatus').textContent = '';
				if (getNeracaTransactionSource(detailTransactionId, field) === 'data_manual') openNeracaManualData();
			})
			.catch(function (error) { document.getElementById('neracaDetailStatus').textContent = error.message; });
	}

	jQuery(document).ready(function () {
		jQuery('#modalNeracaTransaksiDetail').on('hidden.bs.modal', function () {
			if (neracaSkipNextDetailReturn) {
				neracaSkipNextDetailReturn = false;
				return;
			}
			if (!window.neracaDetailReturningFromSetting) {
				jQuery('#modalNeracaTransaksi').modal('show');
			}
		});
	});

	document.getElementById('neracaTransaksiTotalCaption').addEventListener('input', function () {
		var caption = this.value.trim();
		var heading = Array.from(document.querySelectorAll('#customers th.neraca-group-heading[data-neraca-side][data-neraca-group]'))
			.find(function (item) { return item.dataset.neracaGroup === currentTransactionGroup; });
		var totalLabel = Array.from(document.querySelectorAll('#customers th.neraca-group-total-label[data-neraca-group-total]'))
			.find(function (item) { return item.dataset.neracaGroupTotal === currentTransactionGroup; });
		if (caption && heading && !totalLabel) {
			totalLabel = ensureConfiguredGroupTotalRow(heading.dataset.neracaSide, {
				kode: currentTransactionGroup,
				total_caption: caption
			});
			alignNeracaGroupRows(document.getElementById('customers'));
		}
		if (totalLabel) totalLabel.textContent = caption;
		recalculateNeracaTotals();
	});

	document.getElementById('neracaTransaksiTotalCaption').addEventListener('change', function () {
		var formData = new FormData();
		formData.append('kode', currentTransactionGroup);
		formData.append('caption', this.value.trim());
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_kelompok_caption_update"); ?>', { method: 'POST', body: formData })
			.then(function (response) { return response.json(); })
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal menyimpan caption total.');
			})
			.catch(function (error) { document.getElementById('neracaTransaksiStatus').textContent = error.message; });
	});

	var currentDetailField = '';
	var currentDetailTransactionId = 0;
	var neracaSkipNextDetailReturn = false;
	var neracaPageReferenceProcessed = false;
	var neracaPageReferenceTables = [];
	var neracaPageReferenceSnapshot = null;
	var neracaPageReferenceSaveQueue = Promise.resolve();
	var neracaPageReferenceActive = false;
	var neracaPageReferenceActiveFields = <?php echo json_encode(isset($neraca_page_reference_active_fields) ? $neraca_page_reference_active_fields : array()); ?>;
	var neracaManualActiveFields = <?php echo json_encode(isset($neraca_manual_active_fields) ? $neraca_manual_active_fields : array()); ?>;
	var neracaTransactionSources = <?php echo json_encode(isset($neraca_transaction_sources) ? $neraca_transaction_sources : array()); ?>;

	function getNeracaTransactionSource(transactionId, field) {
		if (neracaTransactionSources[transactionId]) return neracaTransactionSources[transactionId];
		if (neracaManualActiveFields[field]) return 'data_manual';
		if (neracaPageReferenceActiveFields[field]) return 'halaman_aplikasi';
		return 'kode_akun';
	}

	function setNeracaSourceChoice(source) {
		document.querySelectorAll('.neraca-source-checkbox').forEach(function (checkbox) {
			var selected = checkbox.dataset.neracaSource === source;
			checkbox.checked = selected;
			var choice = checkbox.closest('.neraca-source-choice');
			choice.classList.toggle('btn-success', selected);
			choice.classList.toggle('btn-secondary', !selected);
		});
	}

	function saveNeracaTransactionSource(source) {
		var transactionId = currentDetailTransactionId;
		var field = currentDetailField;
		var formData = new FormData();
		formData.append('transaction_id', transactionId);
		formData.append('record_id', neracaFormRecordId);
		formData.append('source', source);
		return fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_source_update"); ?>', {
			method: 'POST',
			body: formData
		}).then(parseNeracaJsonResponse).then(function (result) {
			if (!result.success) throw new Error(result.message || 'Gagal menyimpan pilihan sumber transaksi.');
			neracaTransactionSources[transactionId] = source;
			neracaPageReferenceActiveFields[field] = source === 'halaman_aplikasi';
			neracaManualActiveFields[field] = source === 'data_manual';
			if (currentDetailTransactionId === transactionId && currentDetailField === field) {
				neracaPageReferenceActive = source === 'halaman_aplikasi';
				setNeracaSourceChoice(source);
			}
			return result;
		});
	}

	function handleNeracaSourceChoiceChange(event) {
		var checkbox = event.target;
		if (!checkbox.classList.contains('neraca-source-checkbox') || !currentDetailField) return;
		var source = checkbox.dataset.neracaSource;
		var currentSource = getNeracaTransactionSource(currentDetailTransactionId, currentDetailField);
		if (!checkbox.checked) {
			setNeracaSourceChoice(currentSource);
			if (source === currentSource) runNeracaSourceAction(currentSource);
			return;
		}
		setNeracaSourceChoice(source);
		runNeracaSourceAction(source);
	}

	function runNeracaSourceAction(source) {
		if (source === 'halaman_aplikasi') {
			openNeracaPageReference();
			return;
		}
		if (source === 'kode_akun') {
			openNeracaSettingKodeAkun();
			return;
		}
		if (source === 'referensi_tabel') {
			openNeracaTableReferences();
			return;
		}
		var checkbox = document.querySelector('.neraca-source-checkbox[data-neraca-source="data_manual"]');
		var transactionId = currentDetailTransactionId;
		var field = currentDetailField;
		checkbox.disabled = true;
		saveNeracaTransactionSource('data_manual').then(function (result) {
			if (currentDetailTransactionId === transactionId && currentDetailField === field) {
				applyNeracaAppNominal(field, transactionId, result.nominal_formatted);
				openNeracaManualData();
			}
		}).catch(function (error) {
			if (currentDetailTransactionId === transactionId && currentDetailField === field) {
				document.getElementById('neracaDetailStatus').textContent = error.message;
				setNeracaSourceChoice(getNeracaTransactionSource(transactionId, field));
			}
		}).then(function () {
			checkbox.disabled = false;
		});
	}

	document.querySelectorAll('.neraca-source-checkbox').forEach(function (checkbox) {
		checkbox.addEventListener('change', handleNeracaSourceChoiceChange);
	});
	document.getElementById('btnNeracaManualAddRow').addEventListener('click', function () {
		appendNeracaManualRow();
	});
	document.getElementById('btnNeracaManualBack').addEventListener('click', function () {
		document.getElementById('neracaManualDataPanel').style.display = 'none';
		document.getElementById('neracaAccountDetailPanel').style.display = '';
		document.getElementById('modalNeracaTransaksiDetailLabel').textContent =
			'Detail Nominal Aplikasi - ' + currentDetailField.replace(/_/g, ' ');
	});
	document.getElementById('neracaManualDataRows').addEventListener('input', updateNeracaManualTotals);
	document.getElementById('neracaManualDataRows').addEventListener('click', function (event) {
		var button = event.target.closest('.neraca-manual-row-remove');
		if (!button) return;
		button.closest('tr').remove();
		updateNeracaManualTotals();
	});
	jQuery('#modalNeracaPageReference').on('hidden.bs.modal', function () {
		if (neracaPageReferenceProcessed) {
			neracaPageReferenceProcessed = false;
			neracaSkipNextDetailReturn = true;
			jQuery('#modalNeracaTransaksiDetail').modal('hide');
		} else {
			setNeracaSourceChoice(getNeracaTransactionSource(currentDetailTransactionId, currentDetailField));
			jQuery('#modalNeracaTransaksiDetail').modal('show');
		}
	});

	function appendNeracaManualRow(data) {
		var row = data || {};
		var tr = document.createElement('tr');
		tr.innerHTML = '<td><input type="date" class="form-control form-control-sm neraca-manual-date" required></td>' +
			'<td><input type="text" class="form-control form-control-sm neraca-manual-code" maxlength="100"></td>' +
			'<td><input type="text" class="form-control form-control-sm neraca-manual-name" maxlength="255" required></td>' +
			'<td><input type="number" class="form-control form-control-sm text-right neraca-manual-debet" min="0" step="0.01"></td>' +
			'<td><input type="number" class="form-control form-control-sm text-right neraca-manual-kredit" min="0" step="0.01"></td>' +
			'<td class="text-right neraca-manual-saldo">0,00</td>' +
			'<td class="text-center"><button type="button" class="btn btn-danger btn-sm neraca-manual-row-remove" aria-label="Hapus baris">&times;</button></td>';
		tr.querySelector('.neraca-manual-date').value = row.tanggal || '';
		tr.querySelector('.neraca-manual-code').value = row.kode_transaksi || '';
		tr.querySelector('.neraca-manual-name').value = row.nama_transaksi || '';
		tr.querySelector('.neraca-manual-debet').value = row.debet ? Number(row.debet) : '';
		tr.querySelector('.neraca-manual-kredit').value = row.kredit ? Number(row.kredit) : '';
		document.getElementById('neracaManualDataRows').appendChild(tr);
		updateNeracaManualTotals();
	}

	function updateNeracaManualTotals() {
		var totalDebet = 0;
		var totalKredit = 0;
		var runningSaldo = 0;
		document.querySelectorAll('#neracaManualDataRows tr').forEach(function (tr) {
			var debet = Number(tr.querySelector('.neraca-manual-debet').value) || 0;
			var kredit = Number(tr.querySelector('.neraca-manual-kredit').value) || 0;
			totalDebet += debet;
			totalKredit += kredit;
			runningSaldo += debet - kredit;
			tr.querySelector('.neraca-manual-saldo').textContent = formatModalNominal(runningSaldo);
		});
		document.getElementById('neracaManualTotalDebet').textContent = formatModalNominal(totalDebet);
		document.getElementById('neracaManualTotalKredit').textContent = formatModalNominal(totalKredit);
		document.getElementById('neracaManualTotalSaldo').textContent = formatModalNominal(totalDebet - totalKredit);
	}

	function openNeracaManualData() {
		if (!currentDetailTransactionId || !neracaFormRecordId) {
			document.getElementById('neracaDetailStatus').textContent = 'Simpan data neraca terlebih dahulu sebelum mengisi data manual.';
			return;
		}
		document.getElementById('neracaAccountDetailPanel').style.display = 'none';
		document.getElementById('neracaManualDataPanel').style.display = '';
		document.getElementById('modalNeracaTransaksiDetailLabel').textContent =
			'Data Manual - ' + currentDetailField.replace(/_/g, ' ');
		document.getElementById('neracaManualDataStatus').textContent = 'Memuat data manual...';
		var formData = new FormData();
		formData.append('transaction_id', currentDetailTransactionId);
		formData.append('record_id', neracaFormRecordId);
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_manual_get"); ?>', {
			method: 'POST',
			body: formData
		}).then(parseNeracaJsonResponse).then(function (result) {
			if (!result.success) throw new Error(result.message || 'Gagal memuat data manual.');
			var tbody = document.getElementById('neracaManualDataRows');
			tbody.innerHTML = '';
			(result.rows || []).forEach(function (row) {
				appendNeracaManualRow(row);
			});
			if (!result.rows || !result.rows.length) appendNeracaManualRow();
			neracaManualActiveFields[currentDetailField] = !!result.is_active;
			updateNeracaManualTotals();
			document.getElementById('neracaManualDataStatus').textContent = 'Tabel data: ' + result.table_name;
		}).catch(function (error) {
			document.getElementById('neracaManualDataStatus').textContent = error.message;
		});
	}

	document.getElementById('btnNeracaManualSave').addEventListener('click', function () {
		var button = this;
		if (button.disabled) return;
		var rows = [];
		var valid = true;
		var message = '';
		document.querySelectorAll('#neracaManualDataRows tr').forEach(function (tr) {
			var tanggal = tr.querySelector('.neraca-manual-date').value;
			var nama = tr.querySelector('.neraca-manual-name').value.trim();
			var debetText = tr.querySelector('.neraca-manual-debet').value;
			var kreditText = tr.querySelector('.neraca-manual-kredit').value;
			var debet = debetText === '' ? 0 : Number(debetText);
			var kredit = kreditText === '' ? 0 : Number(kreditText);
			if (!tanggal || !nama) {
				valid = false;
				message = 'Tanggal dan nama transaksi wajib diisi.';
				return;
			}
			if (!Number.isFinite(debet) || !Number.isFinite(kredit) || debet < 0 || kredit < 0 ||
				((debet > 0) === (kredit > 0))) {
				valid = false;
				message = 'Isi debet atau kredit saja pada setiap baris; nilai harus positif dan tidak boleh keduanya terisi.';
				return;
			}
			rows.push({
				tanggal: tanggal,
				kode_transaksi: tr.querySelector('.neraca-manual-code').value.trim(),
				nama_transaksi: nama,
				debet: debetText,
				kredit: kreditText
			});
		});
		if (!valid || !rows.length) {
			document.getElementById('neracaManualDataStatus').textContent = message || 'Tambahkan minimal satu baris data manual.';
			return;
		}
		button.disabled = true;
		document.getElementById('neracaManualDataStatus').textContent = 'Menyimpan data manual...';
		var formData = new FormData();
		formData.append('transaction_id', currentDetailTransactionId);
		formData.append('record_id', neracaFormRecordId);
		formData.append('rows', JSON.stringify(rows));
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_manual_save"); ?>', {
			method: 'POST',
			body: formData
		}).then(parseNeracaJsonResponse).then(function (result) {
			if (!result.success) throw new Error(result.message || 'Gagal menyimpan data manual.');
			neracaManualActiveFields[currentDetailField] = true;
			neracaPageReferenceActiveFields[currentDetailField] = false;
			neracaTransactionSources[currentDetailTransactionId] = 'data_manual';
			setNeracaSourceChoice('data_manual');
			applyNeracaAppNominal(currentDetailField, currentDetailTransactionId, result.saldo_formatted);
			document.getElementById('neracaDetailSource').textContent = 'Sumber: Data Manual';
			document.getElementById('neracaManualDataStatus').textContent =
				'Data manual tersimpan pada tabel ' + result.table_name +
				'. Total Debet: ' + result.total_debet_formatted +
				' | Total Kredit: ' + result.total_kredit_formatted +
				' | Saldo: ' + result.saldo_formatted;
			if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
				return Swal.fire({
					icon: 'success',
					title: 'Data Manual Berhasil Disimpan',
					text: 'Saldo transaksi: ' + result.saldo_formatted,
					confirmButtonText: 'OK',
					timer: 1000,
					timerProgressBar: true,
					didOpen: function () {
						var container = document.querySelector('.swal2-container');
						if (container) container.style.zIndex = '2000';
					}
				}).then(function () {
					jQuery('#modalNeracaTransaksiDetail').modal('hide');
				});
			}
			window.setTimeout(function () {
				jQuery('#modalNeracaTransaksiDetail').modal('hide');
			}, 1000);
		}).catch(function (error) {
			document.getElementById('neracaManualDataStatus').textContent = error.message;
			if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
				Swal.fire({
					icon: 'error',
					title: 'Data Manual Gagal Disimpan',
					text: error.message,
					confirmButtonText: 'Tutup',
					didOpen: function () {
						var container = document.querySelector('.swal2-container');
						if (container) container.style.zIndex = '2000';
					}
				});
			}
		}).then(function () {
			button.disabled = false;
		});
	});

	function openNeracaPageReference() {
		neracaPageReferenceProcessed = false;
		neracaPageReferenceTables = [];
		neracaPageReferenceSnapshot = null;
		document.getElementById('neracaPageReferenceStatus').textContent = 'Memuat referensi tersimpan...';
		document.getElementById('neracaPageReferenceOptions').style.display = 'none';
		document.getElementById('neracaPageReferencePreview').innerHTML = '';
		document.getElementById('neracaPageReferenceTotal').textContent = '';
		document.getElementById('btnNeracaPageReferenceProcess').disabled = true;
		neracaSkipNextDetailReturn = true;
		jQuery('#modalNeracaTransaksiDetail').modal('hide');
		jQuery('#modalNeracaPageReference').modal('show');
		var query = '?transaction_id=' + encodeURIComponent(currentDetailTransactionId) +
			'&record_id=' + encodeURIComponent(neracaFormRecordId);
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_page_reference_get"); ?>' + query)
			.then(parseNeracaJsonResponse)
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal memuat referensi halaman.');
				var reference = result.reference;
				document.getElementById('neracaPageReferenceUrl').value = reference ? reference.page_url : '';
				neracaPageReferenceActive = !!(reference && reference.is_active);
				neracaPageReferenceActiveFields[currentDetailField] = neracaPageReferenceActive;
				if (reference) {
					neracaPageReferenceTables = [{
						title: reference.table_title || 'Tabel tersimpan',
						columns: reference.columns || [],
						rows: reference.rows || [],
						url: reference.page_url,
						selected_column: Number(reference.selected_column) || 0
					}];
					renderNeracaPageReferenceOptions(0, reference.selected_column);
					document.getElementById('neracaPageReferenceTotal').textContent =
						'Total kolom terpilih: ' + reference.total_formatted;
					document.getElementById('neracaPageReferenceStatus').textContent =
						'Data referensi tersimpan. Generate ulang untuk mengambil data terbaru.';
				} else {
					document.getElementById('neracaPageReferenceStatus').textContent = '';
				}
			})
			.catch(function (error) {
				document.getElementById('neracaPageReferenceStatus').textContent = error.message;
			});
	}

	document.getElementById('btnNeracaPageReferenceGenerate').addEventListener('click', function () {
		var status = document.getElementById('neracaPageReferenceStatus');
		var rawUrl = document.getElementById('neracaPageReferenceUrl').value.trim();
		var requestedUrl;
		try {
			requestedUrl = new URL(rawUrl, window.location.href);
		} catch (error) {
			status.textContent = 'Alamat halaman tidak valid.';
			return;
		}
		if (requestedUrl.origin !== window.location.origin ||
			(requestedUrl.protocol !== 'http:' && requestedUrl.protocol !== 'https:')) {
			status.textContent = 'Alamat harus berasal dari aplikasi yang sama.';
			return;
		}
		var pageUrl = requestedUrl.pathname + requestedUrl.search;
		if (pageUrl.indexOf('//') === 0 || pageUrl.indexOf('..') !== -1) {
			status.textContent = 'Alamat halaman tidak valid.';
			return;
		}
		document.getElementById('neracaPageReferenceUrl').value = pageUrl;
		status.textContent = 'Mengambil data halaman...';
		document.getElementById('btnNeracaPageReferenceGenerate').disabled = true;
		fetch(requestedUrl.href, { credentials: 'same-origin' })
			.then(function (response) {
				if (!response.ok) throw new Error('Halaman gagal dimuat (' + response.status + ').');
				if (new URL(response.url).origin !== window.location.origin) {
					throw new Error('Halaman mengarah ke alamat di luar aplikasi.');
				}
				return response.text();
			})
			.then(function (html) {
				var parsed = new DOMParser().parseFromString(html, 'text/html');
				var sourceTables = Array.from(parsed.querySelectorAll('table')).filter(function (table) {
					return Array.from(table.querySelectorAll('tr')).filter(function (row) {
						return row.closest('table') === table;
					}).length >= 2;
				});
				if (!sourceTables.length) throw new Error('Tidak ditemukan tabel data pada halaman tersebut.');
				neracaPageReferenceTables = sourceTables.map(function (table, index) {
					var tableRows = Array.from(table.querySelectorAll('tr')).filter(function (row) {
						return row.closest('table') === table;
					});
					var headRow = table.querySelector('thead tr');
					if (headRow) {
						var headRows = Array.from(table.querySelectorAll('thead tr'));
						headRow = headRows[headRows.length - 1];
					} else {
						headRow = tableRows[0];
					}
					var headers = Array.from(headRow.querySelectorAll('th,td')).map(function (cell, cellIndex) {
						return cell.textContent.trim() || ('Kolom ' + (cellIndex + 1));
					});
					if (!headers.length) return null;
					var bodyRows = tableRows.filter(function (row) {
						return row !== headRow && !row.closest('thead') && row.querySelectorAll('th,td').length > 0;
					}).map(function (row) {
						var cells = Array.from(row.querySelectorAll('th,td')).map(function (cell) {
							return cell.textContent.trim().replace(/\s+/g, ' ');
						});
						while (cells.length < headers.length) cells.push('');
						return cells.slice(0, headers.length);
					});
					var caption = table.querySelector('caption');
					return {
						title: caption ? caption.textContent.trim() : ('Tabel ' + (index + 1)),
						columns: headers,
						rows: bodyRows,
						url: pageUrl
					};
				}).filter(function (table) { return table !== null; });
				if (!neracaPageReferenceTables.length) throw new Error('Struktur tabel pada halaman tidak valid.');
				renderNeracaPageReferenceOptions(0);
				return saveNeracaPageReferenceSnapshot();
			})
			.then(function (result) {
				status.textContent = 'Tabel berhasil dibuat dan disimpan. Pilih kolom nominal, lalu klik Proses.';
				document.getElementById('neracaPageReferenceTotal').textContent =
					'Total kolom terpilih: ' + result.total_formatted;
			})
			.catch(function (error) {
				status.textContent = error.message;
			})
			.then(function () {
				document.getElementById('btnNeracaPageReferenceGenerate').disabled = false;
			});
	});

	function renderNeracaPageReferenceOptions(tableIndex, selectedColumn) {
		var tableSelect = document.getElementById('neracaPageReferenceTableSelect');
		var columnSelect = document.getElementById('neracaPageReferenceColumnSelect');
		var options = document.getElementById('neracaPageReferenceOptions');
		tableSelect.innerHTML = '';
		neracaPageReferenceTables.forEach(function (table, index) {
			var option = document.createElement('option');
			option.value = index;
			option.textContent = table.title || ('Tabel ' + (index + 1));
			tableSelect.appendChild(option);
		});
		tableSelect.value = String(tableIndex);
		var table = neracaPageReferenceTables[tableIndex];
		if (!table) return;
		columnSelect.innerHTML = '';
		table.columns.forEach(function (column, index) {
			var option = document.createElement('option');
			option.value = index;
			option.textContent = column || ('Kolom ' + (index + 1));
			columnSelect.appendChild(option);
		});
		var defaultColumn = table.columns.findIndex(function (column) {
			return /(nominal|total|jumlah|amount|nilai|saldo|debet|kredit|harga)/i.test(column);
		});
		var chosenColumn = selectedColumn !== undefined && selectedColumn !== null
			? Number(selectedColumn)
			: (defaultColumn >= 0 ? defaultColumn : 0);
		if (chosenColumn >= 0 && chosenColumn < table.columns.length) columnSelect.value = String(chosenColumn);
		neracaPageReferenceSnapshot = table;
		options.style.display = '';
		document.getElementById('btnNeracaPageReferenceProcess').disabled = false;
		renderNeracaPageReferenceTable(table);
	}

	function renderNeracaPageReferenceTable(table) {
		var preview = document.getElementById('neracaPageReferencePreview');
		var htmlTable = document.createElement('table');
		htmlTable.className = 'table table-bordered table-sm';
		var head = document.createElement('thead');
		var headRow = document.createElement('tr');
		table.columns.forEach(function (column) {
			var th = document.createElement('th');
			th.textContent = column;
			headRow.appendChild(th);
		});
		head.appendChild(headRow);
		htmlTable.appendChild(head);
		var body = document.createElement('tbody');
		table.rows.forEach(function (row) {
			var tr = document.createElement('tr');
			row.forEach(function (cell) {
				var td = document.createElement('td');
				td.textContent = cell;
				tr.appendChild(td);
			});
			body.appendChild(tr);
		});
		htmlTable.appendChild(body);
		preview.innerHTML = '';
		preview.appendChild(htmlTable);
	}

	function saveNeracaPageReferenceSnapshot(activate) {
		if (!neracaPageReferenceSnapshot) return Promise.reject(new Error('Pilih tabel terlebih dahulu.'));
		var formData = new FormData();
		formData.append('transaction_id', currentDetailTransactionId);
		formData.append('record_id', neracaFormRecordId);
		formData.append('page_url', neracaPageReferenceSnapshot.url || document.getElementById('neracaPageReferenceUrl').value.trim());
		formData.append('table_title', neracaPageReferenceSnapshot.title || '');
		formData.append('columns', JSON.stringify(neracaPageReferenceSnapshot.columns));
		formData.append('rows', JSON.stringify(neracaPageReferenceSnapshot.rows));
		formData.append('selected_column', document.getElementById('neracaPageReferenceColumnSelect').value || 0);
		formData.append('activate', activate ? '1' : '0');
		var request = neracaPageReferenceSaveQueue.catch(function () {
			return null;
		}).then(function () {
			return fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_page_reference_save"); ?>', {
				method: 'POST',
				body: formData
			}).then(parseNeracaJsonResponse);
		}).then(function (result) {
			if (!result.success) throw new Error(result.message || 'Gagal menyimpan tabel referensi.');
			if (activate) {
				neracaPageReferenceActive = true;
				neracaPageReferenceActiveFields[currentDetailField] = true;
				neracaManualActiveFields[currentDetailField] = false;
				neracaTransactionSources[currentDetailTransactionId] = 'halaman_aplikasi';
				setNeracaSourceChoice('halaman_aplikasi');
			}
			return result;
		});
		neracaPageReferenceSaveQueue = request;
		return request;
	}

	document.getElementById('neracaPageReferenceTableSelect').addEventListener('change', function () {
		renderNeracaPageReferenceOptions(Number(this.value));
		saveNeracaPageReferenceSnapshot().catch(function (error) {
			document.getElementById('neracaPageReferenceStatus').textContent = error.message;
		});
	});
	document.getElementById('neracaPageReferenceColumnSelect').addEventListener('change', function () {
		saveNeracaPageReferenceSnapshot().then(function (result) {
			document.getElementById('neracaPageReferenceTotal').textContent =
				'Total kolom terpilih: ' + result.total_formatted;
			document.getElementById('neracaPageReferenceStatus').textContent = 'Pilihan kolom berhasil disimpan.';
		}).catch(function (error) {
			document.getElementById('neracaPageReferenceStatus').textContent = error.message;
		});
	});

	document.getElementById('btnNeracaPageReferenceProcess').addEventListener('click', function () {
		var button = this;
		button.disabled = true;
		document.getElementById('neracaPageReferenceStatus').textContent = 'Menyimpan nominal transaksi...';
		saveNeracaPageReferenceSnapshot(true).then(function (result) {
			applyNeracaAppNominal(currentDetailField, currentDetailTransactionId, result.total_formatted);
			neracaPageReferenceProcessed = true;
			jQuery('#modalNeracaPageReference').modal('hide');
		}).catch(function (error) {
			document.getElementById('neracaPageReferenceStatus').textContent = error.message;
			button.disabled = false;
		});
	});

	function applyNeracaAppNominal(field, transactionId, formatted) {
		var form = document.querySelector('form.neraca-kode-akun-form[data-field-neraca="' + field + '"]');
		var nominalCell = form ? form.closest('.neraca-col-input') : null;
		var calc = nominalCell ? nominalCell.querySelector('.neraca-calc-display') : null;
		if (!calc && form) calc = form.closest('th').querySelector('.neraca-calc-display');
		if (calc) {
			calc.textContent = formatted;
			calc.classList.remove('neraca-nominal-match');
			calc.classList.add('neraca-nominal-mismatch');
		}
		var transactionRow = document.querySelector('#neracaTransaksiRows tr[data-id="' + transactionId + '"]');
		if (transactionRow) transactionRow.querySelector('.neraca-transaksi-app').textContent = formatted;
		refreshTransactionTotal();
		recalculateNeracaTotals();
	}

	function useNeracaAccountSource(source) {
		var tahun = <?php echo (int) $tahun_neraca; ?>;
		var bulan = <?php echo (int) $bulan_transaksi; ?>;
		return saveNeracaTransactionSource(source).then(function () {
			return fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_detail"); ?>/' +
				encodeURIComponent(currentDetailField) + '?tahun=' + tahun + '&bulan=' + bulan)
				.then(parseNeracaJsonResponse);
		}).then(function (result) {
			if (!result.success) throw new Error(result.message || 'Gagal memuat nominal setting kode akun.');
			applyNeracaAppNominal(currentDetailField, currentDetailTransactionId, result.total_formatted);
			return result;
		});
	}

	function openNeracaSettingKodeAkun() {
		if (!currentDetailField) return;
		var button = document.getElementById('btnNeracaDetailSettingKodeAkun');
		button.disabled = true;
		useNeracaAccountSource('kode_akun').then(function () {
			window.neracaDetailReturningFromSetting = true;
			jQuery('#modalNeracaTransaksiDetail').modal('hide');
			setTimeout(function () {
				var trigger = document.createElement('button');
				trigger.type = 'button';
				trigger.className = 'btn-neraca-get-kode-akun-form';
				trigger.dataset.fieldNeraca = currentDetailField;
				if (window.neracaOpenSettingKodeAkun) {
					window.neracaOpenSettingKodeAkun(trigger);
				}
				button.disabled = false;
			}, 150);
		}).catch(function (error) {
			document.getElementById('neracaDetailStatus').textContent = error.message;
			setNeracaSourceChoice(getNeracaTransactionSource(currentDetailTransactionId, currentDetailField));
		}).then(function () {
			button.disabled = false;
		});
	}

	jQuery(document).ready(function () {
		jQuery('#modalNeracaKodeAkun').on('hidden.bs.modal', function () {
			if (window.neracaDetailReturningFromSetting) {
				window.neracaDetailReturningFromSetting = false;
				jQuery('#modalNeracaTransaksiDetail').modal('show');
				if (currentDetailField) openTransactionDetail(currentDetailField);
			}
		});
	});

	function openNeracaTableReferences() {
		var button = document.getElementById('btnNeracaDetailReferensi');
		button.disabled = true;
		useNeracaAccountSource('referensi_tabel').then(function () {
			jQuery('#modalNeracaTransaksiReferensi').modal('show');
			loadNeracaReferensiTables();
		}).catch(function (error) {
			document.getElementById('neracaDetailStatus').textContent = error.message;
			setNeracaSourceChoice(getNeracaTransactionSource(currentDetailTransactionId, currentDetailField));
		}).then(function () {
			button.disabled = false;
		});
	}

	function loadNeracaReferensiTables() {
		document.getElementById('neracaReferensiStatus').textContent = 'Memuat tabel...';
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_detail_referensi_tables"); ?>')
			.then(function (response) { return response.json(); })
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal memuat tabel.');
				var tbody = document.getElementById('neracaReferensiRows');
				tbody.innerHTML = '';
				(result.rows || []).forEach(function (row) {
					var tr = document.createElement('tr');
					tr.innerHTML = '<td style="text-align:center;"><input type="checkbox" class="neraca-referensi-check"></td><td></td>';
					tr.querySelector('input').checked = !!row.selected;
					tr.querySelector('input').value = row.nama_tabel;
					tr.children[1].textContent = row.nama_tabel;
					tbody.appendChild(tr);
				});
				document.getElementById('neracaReferensiStatus').textContent = '';
			})
			.catch(function (error) { document.getElementById('neracaReferensiStatus').textContent = error.message; });
	}

	document.getElementById('btnNeracaReferensiSimpan').addEventListener('click', function () {
		var formData = new FormData();
		document.querySelectorAll('#neracaReferensiRows input:checked').forEach(function (input) {
			formData.append('tables[]', input.value);
		});
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_detail_referensi_tables_save"); ?>', { method: 'POST', body: formData })
			.then(function (response) { return response.json(); })
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal menyimpan referensi.');
				document.getElementById('neracaReferensiStatus').textContent = 'Referensi tabel berhasil disimpan.';
				jQuery('#modalNeracaTransaksiReferensi').modal('hide');
				jQuery('#modalNeracaTransaksiDetail').modal('show');
				if (currentDetailField) openTransactionDetail(currentDetailField);
			})
			.catch(function (error) { document.getElementById('neracaReferensiStatus').textContent = error.message; });
	});

	function moveTransaction(from, to) {
		if (to < 0 || to >= transactionRows.length) return;
		var moved = transactionRows.splice(from, 1)[0];
		transactionRows.splice(to, 0, moved);
		var formData = new FormData();
		formData.append('kelompok', currentTransactionGroup);
		transactionRows.forEach(function (row) { formData.append('order[]', row.kode); });
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_update"); ?>', { method: 'POST', body: formData })
			.then(parseNeracaJsonResponse)
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal menyimpan posisi.');
				renderTransactionRows();
				applyTransactionOrderToNeraca();
				reconcileConfiguredNeraca();
			})
			.catch(function (error) { document.getElementById('neracaTransaksiStatus').textContent = error.message; });
	}

	function applyTransactionOrderToNeraca() {
		var heading = document.querySelector('#customers th[data-neraca-group="' + currentTransactionGroup + '"]');
		var side = heading && heading.dataset.neracaSide
			? heading.dataset.neracaSide
			: (transactionRows.length && pasivaFields.indexOf(transactionRows[0].kode) >= 0 ? 'pasiva' : 'aktiva');
		var activeRows = transactionRows.filter(function (row) { return Number(row.aktif) === 1; });
		neracaGroupTransactionOrder[currentTransactionGroup] = activeRows.map(function (row) { return row.kode; });
		reorderSideTransactionUnits(side, activeRows);
		alignNeracaGroupRows(document.getElementById('customers'));
	}

	function reorderSideTransactionUnits(side, orderedRows) {
		if (!orderedRows || !orderedRows.length) return;
		var units = [];

		jQuery('#customers tr').each(function () {
			var sideSlots = neracaCellsForSide(this, side);
			if (sideSlots.length !== 5) return;
			var formField = sideSlots[3].querySelector
				? sideSlots[3].querySelector('form[data-field-neraca]')
				: null;
			if (!formField) return;
			units.push({
				row: this,
				code: formField.dataset.fieldNeraca,
				nodes: sideSlots
			});
		});

		if (!units.length) return;
		var desiredCodes = orderedRows.map(function (row) { return row.kode; });
		var targetUnits = units.filter(function (unit) { return desiredCodes.indexOf(unit.code) >= 0; });
		var orderedUnits = orderedRows.map(function (row) {
			return targetUnits.find(function (unit) { return unit.code === row.kode; });
		}).filter(Boolean);
		if (!targetUnits.length || targetUnits.length !== orderedUnits.length) return;

		var sourceNodes = orderedUnits.map(function (unit) { return unit.nodes.slice(); });
		targetUnits.forEach(function (unit) {
			unit.nodes.forEach(function (node, index) {
				var placeholder = document.createElement('th');
				placeholder.className = 'neraca-side-reorder-placeholder';
				node.replaceWith(placeholder);
				unit.nodes[index] = placeholder;
			});
		});

		targetUnits.forEach(function (targetUnit, targetIndex) {
			targetUnit.nodes.forEach(function (placeholder, index) {
				placeholder.replaceWith(sourceNodes[targetIndex][index]);
			});
		});
	}

	function loadInitialTransactionOrders() {
		jQuery('#customers th[data-neraca-group]').each(function () {
			var group = this.dataset.neracaGroup;
			if (!group) return;
			var side = this.dataset.neracaSide || 'aktiva';
			fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi"); ?>/' + encodeURIComponent(group))
				.then(parseNeracaJsonResponse)
				.then(function (result) {
					if (!result.success || !result.rows || !result.rows.length) return;
					neracaGroupTransactionOrder[group] = result.rows.map(function (row) { return row.kode; });
					reorderSideTransactionUnits(side, result.rows);
					alignNeracaGroupRows(document.getElementById('customers'));
				});
		});
	}

	function ensureConfiguredGroupHeading(side, group) {
		var table = document.getElementById('customers');
		if (!table) return null;
		var existing = Array.from(table.querySelectorAll('th.neraca-group-heading[data-neraca-side][data-neraca-group]'))
			.find(function (heading) {
				return heading.dataset.neracaSide === side && heading.dataset.neracaGroup === group.kode;
			});
		if (existing) return existing;

		var template = table.querySelector('th.neraca-group-heading[data-neraca-side="' + side + '"][data-neraca-group]');
		if (!template) return null;
		var heading = template.cloneNode(true);
		heading.dataset.neracaSide = side;
		heading.dataset.neracaGroup = group.kode;
		var label = heading.querySelector('strong');
		if (label) label.textContent = group.nama || group.kode;
		var trigger = heading.querySelector('.neraca-transaction-trigger');
		if (trigger) trigger.remove();

		var row = document.createElement('tr');
		var blank = neracaBlankHeadingCell();
		if (side === 'aktiva') {
			row.appendChild(heading);
			row.appendChild(blank);
		} else {
			row.appendChild(blank);
			row.appendChild(heading);
		}
		var grandTotalElement = table.querySelector('[data-neraca-grand-total]');
		var grandTotal = grandTotalElement ? grandTotalElement.closest('tr') : null;
		var parent = grandTotal ? grandTotal.parentNode : table.tBodies[0] || table;
		parent.insertBefore(row, grandTotal);
		setupTransactionTriggers();
		return heading;
	}

	function ensureConfiguredGroupTotalRow(side, group) {
		var table = document.getElementById('customers');
		if (!table || !group.total_caption) return null;
		var existing = Array.from(table.querySelectorAll('th.neraca-group-total-label[data-neraca-group-total]'))
			.find(function (label) {
				var row = label.closest('tr');
				return label.dataset.neracaGroupTotal === group.kode &&
					neracaCellsForSide(row, side).indexOf(label) >= 0;
			});
		if (existing) {
			existing.textContent = group.total_caption;
			return existing;
		}

		var heading = Array.from(table.querySelectorAll('th.neraca-group-heading[data-neraca-side][data-neraca-group]'))
			.find(function (item) {
				return item.dataset.neracaSide === side && item.dataset.neracaGroup === group.kode;
			});
		if (!heading) return null;
		var row = document.createElement('tr');
		var sideCells = neracaBlankDataCells();
		sideCells[1].classList.add('neraca-group-total-label');
		sideCells[1].dataset.neracaGroupTotal = group.kode;
		sideCells[1].textContent = group.total_caption;
		sideCells[2].textContent = 'Rp.';
		var input = document.createElement('input');
		input.type = 'tel';
		input.disabled = true;
		input.value = '0,00';
		input.dataset.neracaGroupTotalValue = group.kode;
		input.style.cssText = 'width:100%;font-weight:bold;text-align:right;';
		var strong = document.createElement('strong');
		strong.appendChild(input);
		sideCells[3].appendChild(strong);
		var blankCells = neracaBlankDataCells();
		(side === 'aktiva' ? sideCells.concat(blankCells) : blankCells.concat(sideCells))
			.forEach(function (cell) { row.appendChild(cell); });

		var nextHeading = heading.closest('tr').nextElementSibling;
		while (nextHeading) {
			var nextGroupHeading = Array.from(nextHeading.querySelectorAll('th.neraca-group-heading[data-neraca-side][data-neraca-group]'))
				.find(function (item) { return item.dataset.neracaSide === side; });
			if (nextGroupHeading) break;
			if (nextHeading.querySelector('[data-neraca-grand-total]')) break;
			nextHeading = nextHeading.nextElementSibling;
		}
		heading.closest('tr').parentNode.insertBefore(row, nextHeading);
		return sideCells[1];
	}

	function syncConfiguredTransactionsToTable(group) {
		if (!group) return Promise.resolve();
		return fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi"); ?>/' + encodeURIComponent(group) + '?record_id=' + encodeURIComponent(neracaFormRecordId))
			.then(parseNeracaJsonResponse)
			.then(function (result) {
				if (!result.success) return;
				neracaGroupTransactionOrder[group] = (result.rows || []).map(function (row) { return row.kode; });
				var table = document.getElementById('customers');
				var heading = table ? table.querySelector('th.neraca-group-heading[data-neraca-group="' + CSS.escape(group) + '"]') : null;
				if (!heading) return;
				var headingRow = heading.closest('tr');
				var side = heading.dataset.neracaSide || 'aktiva';
				var templateRow = null;
				var candidate = headingRow.nextElementSibling;
				while (candidate) {
					if (candidate.querySelector('th.neraca-group-heading[data-neraca-group]')) break;
					if (candidate.querySelector('[data-neraca-group-total="' + group + '"], [data-neraca-total-owner="' + group + '"]')) break;
					var candidateCells = neracaCellsForSide(candidate, side);
					if (candidateCells.some(function (cell) { return cell.querySelector('form.neraca-kode-akun-form'); })) {
						templateRow = candidate;
						break;
					}
					candidate = candidate.nextElementSibling;
				}
				if (!templateRow) {
					var sourceForm = Array.from(table.querySelectorAll('form.neraca-kode-akun-form[data-field-neraca]'))
						.find(function (candidateForm) {
							var candidateRow = candidateForm.closest('tr');
							return candidateRow && neracaCellsForSide(candidateRow, side).some(function (cell) {
								return cell.contains(candidateForm);
							});
						});
					templateRow = sourceForm ? sourceForm.closest('tr') : null;
				}
				if (!templateRow) return;

				(result.rows || []).forEach(function (row) {
					var existingForm = table.querySelector('form.neraca-kode-akun-form[data-field-neraca="' + row.kode + '"]');
					if (existingForm) {
						syncTransactionNameToTable(row.kode, row.nama);
						return;
					}

					var clone = templateRow.cloneNode(true);
					var sideCells = neracaCellsForSide(clone, side);
					if (sideCells.length !== 5) return;
					var labelTh = sideCells[1];
					var rpTh = sideCells[2];
					var inputTh = sideCells[3];
					var form = inputTh.querySelector('form.neraca-kode-akun-form');
					if (!form) return;

					labelTh.textContent = row.nama || row.kode;
					labelTh.setAttribute('data-field-neraca', row.kode);
					rpTh.textContent = 'Rp.';
					inputTh.innerHTML =
						'<div class="neraca-field-block" data-field-neraca="' + row.kode + '">' +
						'<div class="neraca-row-calc"><div class="neraca-col-nominal"><span class="neraca-calc-display" data-field-neraca="' + row.kode + '">0,00</span></div>' +
						'<div class="neraca-col-calc-save"><button type="submit" class="btn btn-primary btn-xs neraca-3d-button neraca-use-button">Gunakan</button></div></div>' +
						'<form action="<?php echo $action; ?>/' + row.kode + '" method="post" class="neraca-kode-akun-form" data-field-neraca="' + row.kode + '">' +
						'<div class="neraca-row-input"><div class="neraca-col-input-wrap"><input type="tel" name="input_box" value="0,00" style="text-align:right;"></div></div></form></div>';
					var transactionInput = inputTh.querySelector('form.neraca-kode-akun-form input[name="input_box"]');
					if (transactionInput) {
						transactionInput.value = row.nominal || '0,00';
						transactionInput.defaultValue = transactionInput.value;
					}

					var otherSide = side === 'aktiva' ? 'pasiva' : 'aktiva';
					neracaCellsForSide(clone, otherSide).forEach(function (cell) { cell.textContent = ''; });

					var insertBefore = headingRow.nextElementSibling;
					while (insertBefore) {
						if (insertBefore.querySelector('th.neraca-group-heading[data-neraca-group]')) break;
						if (insertBefore.querySelector('[data-neraca-group-total="' + group + '"], [data-neraca-total-owner="' + group + '"]')) break;
						insertBefore = insertBefore.nextElementSibling;
					}
					headingRow.parentNode.insertBefore(clone, insertBefore);
				});
				alignNeracaGroupRows(table);
			});
	}

	function syncAllConfiguredTransactionsToTable() {
		jQuery('#customers th.neraca-group-heading[data-neraca-group]').each(function () {
			syncConfiguredTransactionsToTable(this.dataset.neracaGroup);
		});
	}

	function neracaSideCells(row, side) {
		return neracaCellsForSide(row, side);
	}

	function neracaSideHasContent(row, side) {
		return neracaSideCells(row, side).some(function (cell) {
			return (cell.textContent || '').trim() !== '' || cell.querySelector('form, input, button, th.neraca-group-heading');
		});
	}

	function blankNeracaSide(row, side) {
		neracaSideCells(row, side).forEach(function (cell) {
			if (cell.matches && cell.matches('th.neraca-group-heading[data-neraca-side][data-neraca-group]')) {
				cell.removeAttribute('data-neraca-side');
				cell.removeAttribute('data-neraca-group');
				cell.classList.remove('neraca-group-heading');
			}
			cell.textContent = '';
		});
	}

	function neracaCellsForSide(row, side) {
		var sideStart = side === 'pasiva' ? 500 : 0;
		var sideEnd = sideStart + 500;
		var column = 0;
		var cells = [];
		Array.from(row.children).forEach(function (cell) {
			var span = parseInt(cell.getAttribute('colspan'), 10) || 1;
			if (column >= sideStart && column < sideEnd) cells.push(cell);
			column += span;
		});
		return cells;
	}

	function neracaCellsHaveContent(cells) {
		return cells.some(function (cell) {
			return (cell.textContent || '').trim() !== '' ||
				(cell.matches && cell.matches('input, form, button')) ||
				(cell.querySelector && cell.querySelector('input, form, button'));
		});
	}

	function neracaFieldInCells(cells) {
		var hasTransactionForm = cells.some(function (cell) {
			return (cell.matches && cell.matches('form.neraca-kode-akun-form')) ||
				(cell.querySelector && cell.querySelector('form.neraca-kode-akun-form'));
		});
		if (!hasTransactionForm) return '';

		for (var i = 0; i < cells.length; i++) {
			var field = cells[i].matches && cells[i].matches('[data-field-neraca]')
				? cells[i]
				: cells[i].querySelector('[data-field-neraca]');
			if (field) return field.dataset.fieldNeraca || field.getAttribute('data-field-neraca') || '';
		}
		return '';
	}

	function neracaTotalInCells(cells, groupCode) {
		var selector = '[data-neraca-group-total="' + groupCode + '"]';
		return cells.some(function (cell) {
			return (cell.matches && cell.matches(selector)) || (cell.querySelector && cell.querySelector(selector));
		});
	}

	function neracaBlankDataCells() {
		var definitions = [
			['neraca-col-gap', 25],
			['neraca-col-label', 250],
			['neraca-col-rp', 25],
			['neraca-col-input', 195],
			['neraca-col-center', 5]
		];
		return definitions.map(function (definition) {
			var cell = document.createElement('th');
			cell.className = definition[0] + ' neraca-alignment-placeholder';
			cell.setAttribute('colspan', definition[1]);
			return cell;
		});
	}

	function neracaBlankHeadingCell() {
		var cell = document.createElement('th');
		cell.className = 'neraca-alignment-placeholder';
		cell.setAttribute('colspan', '500');
		return cell;
	}

	function alignNeracaGroupRows(table) {
		if (!table) return;
		assignNeracaGroupTotals(table);

		var rows = Array.from(table.querySelectorAll('tr'));
		var headingNodes = {
			aktiva: Array.from(table.querySelectorAll('th.neraca-group-heading[data-neraca-side="aktiva"][data-neraca-group]')),
			pasiva: Array.from(table.querySelectorAll('th.neraca-group-heading[data-neraca-side="pasiva"][data-neraca-group]'))
		};
		var allHeadings = headingNodes.aktiva.concat(headingNodes.pasiva);
		if (!allHeadings.length) return;

		var firstHeadingIndex = Math.min.apply(null, allHeadings.map(function (heading) {
			return rows.indexOf(heading.closest('tr'));
		}));
		var firstGrandTotalIndex = rows.findIndex(function (row) {
			return row.querySelector('[data-neraca-grand-total]');
		});
		var endIndex = firstGrandTotalIndex < 0 ? rows.length : firstGrandTotalIndex;
		if (firstHeadingIndex < 0 || firstHeadingIndex >= endIndex) return;

		var orderBySide = neracaGroupOrderBySide || { aktiva: [], pasiva: [] };
		var recordsBySide = { aktiva: [], pasiva: [] };
		var assignedRows = { aktiva: new Set(), pasiva: new Set() };
		var headingsByRow = { aktiva: [], pasiva: [] };

		['aktiva', 'pasiva'].forEach(function (side) {
			headingNodes[side].forEach(function (heading) {
				var row = heading.closest('tr');
				var record = {
					code: heading.dataset.neracaGroup,
					headingCells: neracaCellsForSide(row, side),
					headingIndex: rows.indexOf(row),
					transactions: [],
					totalCells: null
				};
				recordsBySide[side].push(record);
				headingsByRow[side].push({ index: record.headingIndex, code: record.code });
				assignedRows[side].add(row);
			});

			var ranks = {};
			(orderBySide[side] || []).forEach(function (code, index) { ranks[code] = index; });
			recordsBySide[side].sort(function (left, right) {
				var leftRank = Object.prototype.hasOwnProperty.call(ranks, left.code) ? ranks[left.code] : Number.MAX_SAFE_INTEGER;
				var rightRank = Object.prototype.hasOwnProperty.call(ranks, right.code) ? ranks[right.code] : Number.MAX_SAFE_INTEGER;
				return leftRank === rightRank ? left.headingIndex - right.headingIndex : leftRank - rightRank;
			});

			var groupsByCode = {};
			recordsBySide[side].forEach(function (record) { groupsByCode[record.code] = record; });
			var transactionOrder = neracaGroupTransactionOrder || {};
			var groupByField = {};
			Object.keys(transactionOrder).forEach(function (groupCode) {
				(transactionOrder[groupCode] || []).forEach(function (field) { groupByField[field] = groupCode; });
			});
			var fallbackHeadings = headingsByRow[side].sort(function (left, right) { return left.index - right.index; });
			var fallbackGroup = '';

			rows.slice(firstHeadingIndex, endIndex).forEach(function (row, relativeIndex) {
				var rowIndex = firstHeadingIndex + relativeIndex;
				var headingAtRow = fallbackHeadings.find(function (item) { return item.index === rowIndex; });
				if (headingAtRow) fallbackGroup = headingAtRow.code;

				var cells = neracaCellsForSide(row, side);
				if (!cells.length || assignedRows[side].has(row)) return;

				var totalRecord = recordsBySide[side].find(function (record) {
					return neracaTotalInCells(cells, record.code);
				});
				if (totalRecord) {
					totalRecord.totalCells = cells;
					assignedRows[side].add(row);
					return;
				}

				var field = neracaFieldInCells(cells);
				if (!field) return;
				var groupCode = groupByField[field] || fallbackGroup;
				var record = groupsByCode[groupCode];
				if (!record) return;
				record.transactions.push({ field: field, cells: cells, rowIndex: rowIndex });
				assignedRows[side].add(row);
			});

			recordsBySide[side].forEach(function (record) {
				var order = transactionOrder[record.code] || [];
				record.transactions.sort(function (left, right) {
					var leftRank = order.indexOf(left.field);
					var rightRank = order.indexOf(right.field);
					if (leftRank < 0) leftRank = Number.MAX_SAFE_INTEGER;
					if (rightRank < 0) rightRank = Number.MAX_SAFE_INTEGER;
					return leftRank === rightRank ? left.rowIndex - right.rowIndex : leftRank - rightRank;
				});
			});
		});

		var orderedRecords = { aktiva: recordsBySide.aktiva, pasiva: recordsBySide.pasiva };
		var alignedRows = [];
		var groupCount = Math.max(orderedRecords.aktiva.length, orderedRecords.pasiva.length);
		for (var groupIndex = 0; groupIndex < groupCount; groupIndex++) {
			var aktiva = orderedRecords.aktiva[groupIndex];
			var pasiva = orderedRecords.pasiva[groupIndex];
			alignedRows.push({
				aktiva: aktiva ? aktiva.headingCells : null,
				pasiva: pasiva ? pasiva.headingCells : null,
				heading: true
			});

			var transactionCount = Math.max(
				aktiva ? aktiva.transactions.length : 0,
				pasiva ? pasiva.transactions.length : 0
			);
			for (var transactionIndex = 0; transactionIndex < transactionCount; transactionIndex++) {
				var aktivaTransaction = aktiva && aktiva.transactions[transactionIndex];
				var pasivaTransaction = pasiva && pasiva.transactions[transactionIndex];
				alignedRows.push({
					aktiva: aktivaTransaction ? aktivaTransaction.cells : null,
					pasiva: pasivaTransaction ? pasivaTransaction.cells : null,
					heading: false
				});
			}

			if ((aktiva && aktiva.totalCells) || (pasiva && pasiva.totalCells)) {
				alignedRows.push({
					aktiva: aktiva ? aktiva.totalCells : null,
					pasiva: pasiva ? pasiva.totalCells : null,
					heading: false
				});
			}
		}

		var orphanRows = { aktiva: [], pasiva: [] };
		rows.slice(firstHeadingIndex, endIndex).forEach(function (row) {
			['aktiva', 'pasiva'].forEach(function (side) {
				if (assignedRows[side].has(row)) return;
				var cells = neracaCellsForSide(row, side);
				if (neracaCellsHaveContent(cells)) orphanRows[side].push(cells);
			});
		});
		var orphanCount = Math.max(orphanRows.aktiva.length, orphanRows.pasiva.length);
		for (var orphanIndex = 0; orphanIndex < orphanCount; orphanIndex++) {
			alignedRows.push({
				aktiva: orphanRows.aktiva[orphanIndex] || null,
				pasiva: orphanRows.pasiva[orphanIndex] || null,
				heading: false
			});
		}

		var firstHeadingRow = rows[firstHeadingIndex];
		var parent = firstHeadingRow.parentNode;
		var grandTotalRow = firstGrandTotalIndex < 0 ? null : rows[firstGrandTotalIndex];
		var oldGroupRows = rows.slice(firstHeadingIndex, endIndex);
		var newRows = [];
		alignedRows.forEach(function (alignedRow) {
			var newRow = document.createElement('tr');
			var aktivaCells = alignedRow.aktiva || (alignedRow.heading ? [neracaBlankHeadingCell()] : neracaBlankDataCells());
			var pasivaCells = alignedRow.pasiva || (alignedRow.heading ? [neracaBlankHeadingCell()] : neracaBlankDataCells());
			aktivaCells.concat(pasivaCells).forEach(function (cell) { newRow.appendChild(cell); });
			newRows.push(newRow);
		});
		newRows.forEach(function (row) { parent.insertBefore(row, grandTotalRow); });
		oldGroupRows.forEach(function (row) {
			if (row.parentNode) row.parentNode.removeChild(row);
		});
	}

	function reconcileConfiguredNeraca() {
		var table = document.getElementById('customers');
		if (!table) return;
		var base = '<?php echo site_url("Tbl_neraca_data/ajax_neraca_kelompok"); ?>';
		Promise.all(['aktiva', 'pasiva'].map(function (side) {
			return fetch(base + '/' + encodeURIComponent(side)).then(function (response) { return response.json(); });
		})).then(function (responses) {
			var activeGroups = { aktiva: {}, pasiva: {} };
			responses.forEach(function (result, index) {
				var side = index === 0 ? 'aktiva' : 'pasiva';
				if (!result.success) return;
				(result.rows || []).forEach(function (row) { activeGroups[side][row.kode] = true; });
			});

			['aktiva', 'pasiva'].forEach(function (side) {
				var currentCode = null;
				Array.from(table.querySelectorAll('tr')).forEach(function (row) {
					var sideHeading = neracaSideCells(row, side).map(function (cell) {
						return cell.matches && cell.matches('th.neraca-group-heading[data-neraca-side][data-neraca-group]') ? cell : null;
					}).find(function (item) { return item; });
					if (sideHeading) {
						currentCode = sideHeading.dataset.neracaGroup || null;
						if (!activeGroups[side][currentCode]) blankNeracaSide(row, side);
					}
					if (currentCode && !activeGroups[side][currentCode]) {
						blankNeracaSide(row, side);
					}
				});
			});

			var sides = ['aktiva', 'pasiva'];
			var groupRequests = [];
			sides.forEach(function (side) {
				Object.keys(activeGroups[side]).forEach(function (group) {
					groupRequests.push(fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi"); ?>/' + encodeURIComponent(group))
						.then(function (response) { return response.json(); })
						.then(function (result) { return { group: group, rows: result.success ? (result.rows || []) : [] }; }));
				});
			});
			return Promise.all(groupRequests).then(function (groupRows) {
				var activeCodes = {};
				neracaGroupTransactionOrder = {};
				groupRows.forEach(function (item) {
					neracaGroupTransactionOrder[item.group] = item.rows.map(function (row) { return row.kode; });
					item.rows.forEach(function (row) { activeCodes[row.kode] = item.group; });
				});
				jQuery(table).find('form.neraca-kode-akun-form[data-field-neraca]').each(function () {
					var field = jQuery(this).attr('data-field-neraca') || '';
					if (activeCodes[field]) return;
					var row = this.closest('tr');
					if (!row) return;
					var inAktiva = neracaCellsForSide(row, 'aktiva').indexOf(this.closest('th')) >= 0;
					var side = inAktiva ? 'aktiva' : 'pasiva';
					blankNeracaSide(row, side);
				});

				Array.from(table.querySelectorAll('tr')).forEach(function (row) {
					if (!neracaSideHasContent(row, 'aktiva') && !neracaSideHasContent(row, 'pasiva')) row.remove();
				});
				alignNeracaGroupRows(table);
				pinNeracaGrandTotalsToBottom();
				recalculateNeracaTotals();
			});
		}).catch(function (error) {
			console.error('Gagal sinkronisasi pengaturan neraca:', error);
		});
	}

	function removeDeletedAktivaTetapRows() {
		fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi"); ?>/aktiva_tetap')
			.then(function (response) { return response.json(); })
			.then(function (result) {
				if (!result.success) return;
				var activeCodes = (result.rows || []).map(function (row) { return row.kode; });
				var removed = false;
				jQuery('#customers form.neraca-kode-akun-form').each(function () {
					var field = jQuery(this).attr('data-field-neraca') || '';
					if (field !== 'aktiva_tetap_berwujud' && field !== 'akumulasi_depresiasi_atb') return;
					if (activeCodes.indexOf(field) < 0) {
						blankNeracaSide(this.closest('tr'), 'aktiva');
						removed = true;
					}
				});
				if (removed) {
					normalizeAktivaTetapHeading(document.getElementById('customers'));
					alignNeracaGroupRows(document.getElementById('customers'));
					pinNeracaGrandTotalsToBottom();
				}
			});
	}

	function loadInitialGroupOrders() {
		var sides = ['pasiva', 'aktiva'];
		var chain = Promise.resolve();
		sides.forEach(function (side) {
			chain = chain.then(function () {
				return fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_kelompok"); ?>/' + encodeURIComponent(side))
					.then(function (response) { return response.json(); })
					.then(function (result) {
						if (!result.success || !result.rows) return;
						result.rows.forEach(function (row) {
							var heading = ensureConfiguredGroupHeading(side, row);
							var headingLabel = heading ? heading.querySelector('strong') : null;
							if (headingLabel) headingLabel.textContent = row.nama;
							ensureConfiguredGroupTotalRow(side, row);

							var totalLabel = document.querySelector('#customers th[data-neraca-group-total="' + row.kode + '"]');
							if (totalLabel) {
								var caption = row.total_caption;
								if (!caption && row.kode === 'utang_lancar') caption = 'Utang Lancar XX';
								if (caption) totalLabel.textContent = caption;
							}
						});
						applySideGroupBlocksToNeraca(side, result.rows);
						setupTransactionTriggers();
						pinNeracaGrandTotalsToBottom();
					});
			});
		});
		chain.then(function () {
			pinNeracaGrandTotalsToBottom();
			syncAllConfiguredTransactionsToTable();
			loadInitialTransactionOrders();
		});
	}

	jQuery(window).on('load', function () {
		setTimeout(loadInitialGroupOrders, 50);
		setTimeout(removeDeletedAktivaTetapRows, 120);
		setTimeout(reconcileConfiguredNeraca, 650);
		setTimeout(function () { pinNeracaGrandTotalsToBottom(); }, 300);
		setTimeout(function () { removeStrayPasivaTotalBelowModalHeading(document.getElementById('customers')); }, 350);
		setTimeout(function () { normalizeUtangLancarTotalRow(document.getElementById('customers')); }, 375);
		setTimeout(function () { normalizeAktivaTetapHeading(document.getElementById('customers')); }, 385);
		setTimeout(function () { normalizeUtangJangkaPanjangRows(document.getElementById('customers')); }, 400);
		setTimeout(function () { normalizeModalLabaDitahanTotalRows(document.getElementById('customers')); }, 450);
		setTimeout(function () { normalizeAktivaGroupSequence(document.getElementById('customers')); }, 500);
		setTimeout(function () { normalizeAktivaTetapHeading(document.getElementById('customers')); }, 550);
	});

	var neracaTransaksiNamaBaru = document.getElementById('neracaTransaksiNamaBaru');
	var neracaTransaksiTambah = document.getElementById('neracaTransaksiTambah');
	var neracaTransaksiTambahSedangDiproses = false;

	function tambahNeracaTransaksiBaru() {
		var nama = neracaTransaksiNamaBaru.value.trim();
		if (!nama) {
			return Promise.resolve();
		}
		if (neracaTransaksiTambahSedangDiproses) return Promise.resolve();
		neracaTransaksiTambahSedangDiproses = true;
		neracaTransaksiTambah.disabled = true;
		document.getElementById('neracaTransaksiStatus').textContent = 'Menyimpan transaksi...';
		var formData = new FormData();
		formData.append('kelompok', currentTransactionGroup);
		formData.append('nama', nama);
		return fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_transaksi_add"); ?>', { method: 'POST', body: formData })
			.then(parseNeracaJsonResponse)
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal menambah transaksi.');
				neracaTransaksiNamaBaru.value = '';
				var group = currentTransactionGroup;
				return syncConfiguredTransactionsToTable(group).catch(function (error) {
					document.getElementById('neracaTransaksiStatus').textContent = error.message;
				}).then(function () {
					reconcileConfiguredNeraca();
					openTransactionModal(group);
					if (typeof Swal !== 'undefined') {
						Swal.fire({
							icon: 'success',
							title: 'Transaksi berhasil ditambahkan',
							text: nama,
							timer: 1000,
							timerProgressBar: true,
							confirmButtonText: 'OK',
							didOpen: function () {
								var container = document.querySelector('.swal2-container');
								if (container) container.style.zIndex = '2000';
							}
						});
					}
				});
			})
			.catch(function (error) {
				document.getElementById('neracaTransaksiStatus').textContent = error.message;
			})
			.then(function () {
				neracaTransaksiTambahSedangDiproses = false;
				neracaTransaksiTambah.disabled = false;
			});
	}

	neracaTransaksiTambah.addEventListener('click', function () {
		if (!neracaTransaksiNamaBaru.value.trim()) {
			document.getElementById('neracaTransaksiStatus').textContent = 'Nama transaksi wajib diisi.';
			neracaTransaksiNamaBaru.focus();
			return;
		}
		tambahNeracaTransaksiBaru();
	});
	neracaTransaksiNamaBaru.addEventListener('keydown', function (event) {
		if (event.key === 'Enter') {
			event.preventDefault();
			tambahNeracaTransaksiBaru();
		}
	});
	neracaTransaksiNamaBaru.addEventListener('blur', function () {
		tambahNeracaTransaksiBaru();
	});

	function parseNeracaNominal(value) {
			var text = String(value == null ? '' : value).trim();
			text = text.replace(/\s/g, '').replace(/\./g, '').replace(',', '.');
			var number = parseFloat(text);
			return isNaN(number) ? 0 : number;
	}

	function formatNeracaNominal(value) {
			return Number(value || 0).toLocaleString('id-ID', {
				minimumFractionDigits: 2,
				maximumFractionDigits: 2
			});
	}

	function readNeracaInput(fieldId) {
			var input = document.getElementById(fieldId);
			return input ? parseNeracaNominal(input.value) : 0;
	}

	function recalculateConfiguredNeracaGroupTotals() {
			var table = document.getElementById('customers');
			if (!table) return;
			var groupCodes = Object.keys(neracaGroupTransactionOrder || {});
			var groupByField = {};
			var groupTotals = {};
			groupCodes.forEach(function (groupCode) {
				groupTotals[groupCode] = 0;
				(neracaGroupTransactionOrder[groupCode] || []).forEach(function (field) {
					groupByField[field] = groupCode;
				});
			});

			['aktiva', 'pasiva'].forEach(function (side) {
				var currentGroup = '';
				Array.from(table.querySelectorAll('tr')).forEach(function (row) {
					var cells = neracaCellsForSide(row, side);
					var heading = cells.find(function (cell) {
						return cell.matches && cell.matches('th.neraca-group-heading[data-neraca-side][data-neraca-group]');
					});
					if (heading) currentGroup = heading.dataset.neracaGroup || '';
					if (!currentGroup) return;

					groupTotals[currentGroup] = groupTotals[currentGroup] || 0;
					cells.forEach(function (cell) {
						Array.from(cell.querySelectorAll('form.neraca-kode-akun-form[data-field-neraca]')).forEach(function (form) {
							var field = form.dataset.fieldNeraca || '';
							if (field && !groupByField[field]) groupByField[field] = currentGroup;
						});
					});
				});
			});

			var countedFields = {};
			table.querySelectorAll('form.neraca-kode-akun-form[data-field-neraca]').forEach(function (form) {
				var field = form.dataset.fieldNeraca || '';
				var groupCode = groupByField[field];
				var input = form.querySelector('input[name="input_box"]');
				if (!groupCode || !input || countedFields[field]) return;
				countedFields[field] = true;

				var amount = parseNeracaNominal(input.value);
				if (/^akumulasi_depresiasi_(atb|attb)$/.test(field)) amount = -amount;
				groupTotals[groupCode] += amount;
			});

			var subtotalInputIds = {
				aktiva_lancar: 'total_aktiva_lancar',
				aktiva_tetap: 'total_aktiva_tetap',
				aktiva_tetap_tidak_berwujud: 'total_aktiva_tetap_tidak_berwujud',
				aktiva_lain_lain: 'total_aktiva_lain_lain',
				utang_lancar: 'total_utang_lancar',
				modal_dan_laba_ditahan: 'total_modal_dan_laba_ditahan'
			};
			Object.keys(subtotalInputIds).forEach(function (groupCode) {
				if (!Object.prototype.hasOwnProperty.call(groupTotals, groupCode)) return;
				var input = document.getElementById(subtotalInputIds[groupCode]);
				if (input) input.value = formatNeracaNominal(groupTotals[groupCode]);
			});
			table.querySelectorAll('[data-neraca-group-total-value]').forEach(function (input) {
				input.value = formatNeracaNominal(groupTotals[input.dataset.neracaGroupTotalValue] || 0);
			});
			neracaComputedGroupTotals = groupTotals;

			var pasivaGroups = (neracaGroupOrderBySide.pasiva || []).slice();
			if (!pasivaGroups.length) {
				pasivaGroups = Array.from(table.querySelectorAll('th.neraca-group-heading[data-neraca-side="pasiva"][data-neraca-group]'))
					.map(function (heading) { return heading.dataset.neracaGroup; });
			}
			var debtTotal = pasivaGroups.reduce(function (total, groupCode) {
				return groupCode === 'modal_dan_laba_ditahan'
					? total
					: total + (groupTotals[groupCode] || 0);
			}, 0);
			var debtInput = document.getElementById('TOTAL_Utang_Lancar_dan_jangka_panjang');
			if (debtInput) debtInput.value = formatNeracaNominal(debtTotal);
	}

	function recalculateStandaloneGrandTotals() {
			var aktivaGroups = (neracaGroupOrderBySide.aktiva || []).slice();
			var pasivaGroups = (neracaGroupOrderBySide.pasiva || []).slice();
			if (!aktivaGroups.length || !pasivaGroups.length) {
				Array.from(document.querySelectorAll('#customers th.neraca-group-heading[data-neraca-side][data-neraca-group]'))
					.forEach(function (heading) {
						var groups = heading.dataset.neracaSide === 'pasiva' ? pasivaGroups : aktivaGroups;
						if (groups.indexOf(heading.dataset.neracaGroup) < 0) groups.push(heading.dataset.neracaGroup);
					});
			}
			var hasConfiguredGroups = aktivaGroups.length > 0 || pasivaGroups.length > 0;
			var aktivaTotal = hasConfiguredGroups
				? aktivaGroups.reduce(function (total, group) { return total + (neracaComputedGroupTotals[group] || 0); }, 0)
				: readNeracaInput('total_aktiva_lancar') +
					readNeracaInput('total_aktiva_tetap') +
					readNeracaInput('total_aktiva_tetap_tidak_berwujud') +
					readNeracaInput('total_aktiva_lain_lain');
			var pasivaTotal = hasConfiguredGroups
				? pasivaGroups.reduce(function (total, group) { return total + (neracaComputedGroupTotals[group] || 0); }, 0)
				: readNeracaInput('TOTAL_Utang_Lancar_dan_jangka_panjang') +
					readNeracaInput('total_modal_dan_laba_ditahan');

			var aktivaInput = document.getElementById('neraca-total-aktiva');
			var pasivaInput = document.getElementById('neraca-total-pasiva');
			if (aktivaInput) aktivaInput.value = formatNeracaNominal(aktivaTotal);
			if (pasivaInput) pasivaInput.value = formatNeracaNominal(pasivaTotal);
			checkNeracaBalance();
	}

	function recalculateNeracaTotals() {
			recalculateConfiguredNeracaGroupTotals();
			recalculateStandaloneGrandTotals();
	}

	function checkNeracaBalance() {
			var aktivaInput = document.getElementById('neraca-total-aktiva');
			var pasivaInput = document.getElementById('neraca-total-pasiva');
			if (!aktivaInput || !pasivaInput) return;
			var mismatch = Math.abs(parseNeracaNominal(aktivaInput.value) - parseNeracaNominal(pasivaInput.value)) > 0.009;
			jQuery('#customers th[data-neraca-grand-total]').each(function () {
				jQuery(this).find('.neraca-balance-warning').toggleClass('show', mismatch);
				jQuery(this).toggleClass('neraca-total-mismatch', mismatch);
			});
			jQuery('#neraca-total-aktiva, #neraca-total-pasiva').closest('th').toggleClass('neraca-total-mismatch', mismatch);
	}

	jQuery(document).ready(function () {
		recalculateNeracaTotals();
			jQuery(document).on('input change', '#neraca-total-aktiva, #neraca-total-pasiva', checkNeracaBalance);
			jQuery(document).on('input change', 'form.neraca-kode-akun-form input[name="input_box"]', recalculateNeracaTotals);
			jQuery(document).on('input change', '#total_aktiva_lancar, #total_aktiva_tetap, #total_aktiva_tetap_tidak_berwujud, #total_aktiva_lain_lain, #total_utang_lancar, #TOTAL_Utang_Lancar_dan_jangka_panjang, #total_modal_dan_laba_ditahan', recalculateStandaloneGrandTotals);
			jQuery(window).on('load', checkNeracaBalance);
	});

	var neracaNominalSaveStates = Object.create(null);

	function getNeracaNominalSaveState(input) {
		var field = input.closest('form.neraca-kode-akun-form').dataset.fieldNeraca || '';
		if (!neracaNominalSaveStates[field]) {
			neracaNominalSaveStates[field] = {
				savedValue: input.defaultValue !== undefined ? input.defaultValue.trim() : input.value.trim(),
				timer: null,
				promise: null
			};
		}
		return neracaNominalSaveStates[field];
	}

	function setNeracaNominalSaveStatus(message, isError) {
		var status = document.getElementById('neracaNominalSaveStatus');
		if (!status) {
			status = document.createElement('div');
			status.id = 'neracaNominalSaveStatus';
			status.setAttribute('role', 'status');
			status.setAttribute('aria-live', 'polite');
			status.className = 'small text-muted';
			var table = document.getElementById('customers');
			if (table && table.parentNode) table.parentNode.insertBefore(status, table);
		}
		status.textContent = message;
		status.className = isError ? 'small text-danger' : 'small text-muted';
		if (isError) status.setAttribute('role', 'alert');
	}

	function saveNeracaNominalInput(input) {
		var form = input.closest('form.neraca-kode-akun-form[data-field-neraca]');
		if (!form || !neracaCanUpdate) return Promise.resolve();

		var field = form.dataset.fieldNeraca || '';
		var state = getNeracaNominalSaveState(input);
		if (state.timer) {
			window.clearTimeout(state.timer);
			state.timer = null;
		}

		var value = input.value.trim();
		if (state.promise) {
			return state.promise.then(function () { return saveNeracaNominalInput(input); });
		}
		if (value === state.savedValue) return Promise.resolve();
		if (!neracaFormRecordId) {
			var missingRecordError = new Error('Simpan data neraca terlebih dahulu sebelum mengubah nominal.');
			setNeracaNominalSaveStatus(missingRecordError.message, true);
			return Promise.reject(missingRecordError);
		}

		var formData = new FormData();
		formData.append('record_id', String(neracaFormRecordId));
		formData.append('fields[' + field + ']', value);
		setNeracaNominalSaveStatus('Menyimpan perubahan nominal...', false);

		var saveSucceeded = false;
		var request = fetch('<?php echo site_url("Tbl_neraca_data/ajax_neraca_nominal_update"); ?>', {
			method: 'POST',
			body: formData,
			keepalive: true
		})
			.then(parseNeracaJsonResponse)
			.then(function (result) {
				if (!result.success) throw new Error(result.message || 'Gagal menyimpan nominal transaksi.');
				saveSucceeded = true;
				state.savedValue = value;
				input.dataset.neracaSavedValue = value;
				setNeracaNominalSaveStatus('Perubahan nominal tersimpan.', false);
			})
			.catch(function (error) {
				setNeracaNominalSaveStatus(error.message, true);
				throw error;
			});
		state.promise = request;
		return request.then(function () {
			state.promise = null;
			if (saveSucceeded && input.value.trim() !== state.savedValue) {
				return saveNeracaNominalInput(input);
			}
		}, function (error) {
			state.promise = null;
			throw error;
		});
	}

	function saveNeracaNominalInputWithStatus(input) {
		saveNeracaNominalInput(input).catch(function (error) {
			setNeracaNominalSaveStatus(error.message, true);
		});
	}

	if (!neracaCanUpdate) {
		document.querySelectorAll('#customers form.neraca-kode-akun-form input[name="input_box"]').forEach(function (input) {
			input.readOnly = true;
		});
		document.querySelectorAll('#customers .neraca-field-block button[type="submit"]').forEach(function (button) {
			button.disabled = true;
		});
	} else {
		document.addEventListener('input', function (event) {
			var input = event.target;
			if (!input.matches || !input.matches('#customers form.neraca-kode-akun-form input[name="input_box"]')) return;
			var state = getNeracaNominalSaveState(input);
			if (state.timer) window.clearTimeout(state.timer);
			state.timer = window.setTimeout(function () {
				state.timer = null;
				saveNeracaNominalInputWithStatus(input);
			}, 600);
		});

		document.addEventListener('focusout', function (event) {
			var input = event.target;
			if (!input.matches || !input.matches('#customers form.neraca-kode-akun-form input[name="input_box"]')) return;
			var block = input.closest('.neraca-field-block');
			if (block && event.relatedTarget && block.querySelector('button[type="submit"]') === event.relatedTarget) return;
			saveNeracaNominalInputWithStatus(input);
		});

		document.addEventListener('keydown', function (event) {
			var input = event.target;
			if (event.key !== 'Enter' || !input.matches ||
				!input.matches('#customers form.neraca-kode-akun-form input[name="input_box"]')) return;
			event.preventDefault();
			saveNeracaNominalInputWithStatus(input);
		});

		window.addEventListener('beforeunload', function (event) {
			var hasUnsavedNominal = Array.from(document.querySelectorAll('#customers form.neraca-kode-akun-form input[name="input_box"]'))
				.some(function (input) {
					var state = getNeracaNominalSaveState(input);
					return !!state.timer || !!state.promise || input.value.trim() !== state.savedValue;
				});
			if (hasUnsavedNominal) {
				event.preventDefault();
				event.returnValue = '';
			}
		});
	}

	var cetakNeracaButton = document.getElementById('neraca-cetak-pdf');
	if (cetakNeracaButton && neracaCanUpdate) {
		cetakNeracaButton.addEventListener('click', function (event) {
			event.preventDefault();
			if (cetakNeracaButton.dataset.saving === 'true') return;

			var printWindow = window.open('', '_blank');
			if (!printWindow) {
				window.alert('Izinkan pop-up untuk membuka halaman cetak neraca.');
				return;
			}
			printWindow.document.write('<!doctype html><title>Menyimpan neraca</title><p>Menyimpan perubahan neraca sebelum dicetak...</p>');
			printWindow.document.close();

			cetakNeracaButton.dataset.saving = 'true';
			cetakNeracaButton.classList.add('disabled');
			var saveRequests = Array.from(document.querySelectorAll('#customers form.neraca-kode-akun-form[data-field-neraca] input[name="input_box"]'))
				.map(function (input) { return saveNeracaNominalInput(input); });
			Promise.all(saveRequests)
				.then(function () {
					printWindow.location.href = cetakNeracaButton.href;
				})
				.catch(function (error) {
					printWindow.close();
					window.alert(error.message);
				})
				.finally(function () {
					delete cetakNeracaButton.dataset.saving;
					cetakNeracaButton.classList.remove('disabled');
				});
		});
	}

	setupTransactionTriggers();
}());
</script>