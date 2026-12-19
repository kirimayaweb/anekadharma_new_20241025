<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box box-warning box-solid">
                    <?php if (!empty($can_view_inventory_chart)) { ?>
                        <?php
                        $dashboard_chart_month_names = array(
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember',
                        );
                        $dashboard_chart_month = (int) date('n');
                        $dashboard_chart_year = (int) date('Y');
                        ?>
                        <div class="dashboard-inventory-chart">
                            <div class="dashboard-inventory-chart-header">
                                <div>
                                    <h4>Ringkasan Persediaan dan Transaksi</h4>
                                    <p>Perbandingan nilai persediaan, pembelian, produksi, dan penjualan bulanan</p>
                                </div>
                                <div class="dashboard-inventory-chart-filters">
                                    <label for="dashboard-chart-month">Bulan</label>
                                    <select id="dashboard-chart-month" class="form-control">
                                        <?php foreach ($dashboard_chart_month_names as $month_number => $month_name) { ?>
                                            <option value="<?php echo $month_number; ?>" <?php echo $dashboard_chart_month === $month_number ? 'selected' : ''; ?>>
                                                <?php echo $month_name; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <label for="dashboard-chart-year">Tahun</label>
                                    <select id="dashboard-chart-year" class="form-control">
                                        <?php for ($year_option = $dashboard_chart_year; $year_option >= 2000; $year_option--) { ?>
                                            <option value="<?php echo $year_option; ?>" <?php echo $dashboard_chart_year === $year_option ? 'selected' : ''; ?>>
                                                <?php echo $year_option; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <button type="button" id="dashboard-chart-refresh" class="btn btn-danger btn-sm">
                                        <i class="fa fa-refresh"></i> Refresh data
                                    </button>
                                    <div class="dashboard-inventory-chart-actions">
                                        <button type="button" id="dashboard-chart-reset" class="btn btn-default btn-sm" title="Kembalikan sudut grafik">
                                            <i class="fa fa-undo"></i> Reset 3D
                                        </button>
                                        <button type="button" id="dashboard-chart-print" class="btn btn-info btn-sm">
                                            <i class="fa fa-print"></i> Cetak
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="dashboard-chart-status" class="dashboard-inventory-chart-status" role="status" aria-live="polite">
                                Memuat data grafik...
                            </div>
                            <div class="dashboard-inventory-chart-navigation">
                                <span class="dashboard-inventory-chart-navigation-label">
                                    <i class="fa fa-hand-paper-o" aria-hidden="true"></i>
                                    Geser grafik untuk melihat data lainnya
                                </span>
                                <div class="dashboard-chart-controls" role="group" aria-label="Kendali tampilan grafik 3D">
                                    <button type="button" class="dashboard-chart-control" data-chart-rotate-y="-10" aria-label="Putar grafik ke kiri" title="Putar ke kiri">
                                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" class="dashboard-chart-control" data-chart-rotate-x="-8" aria-label="Putar grafik ke atas" title="Putar ke atas">
                                        <i class="fa fa-arrow-up" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" class="dashboard-chart-control" data-chart-rotate-x="8" aria-label="Putar grafik ke bawah" title="Putar ke bawah">
                                        <i class="fa fa-arrow-down" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" class="dashboard-chart-control" data-chart-rotate-y="10" aria-label="Putar grafik ke kanan" title="Putar ke kanan">
                                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                    </button>
                                    <span class="dashboard-chart-controls-divider" aria-hidden="true"></span>
                                    <button type="button" class="dashboard-chart-control" data-chart-zoom="-1" aria-label="Perkecil grafik" title="Perkecil">
                                        <i class="fa fa-minus" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" class="dashboard-chart-control" data-chart-zoom="1" aria-label="Perbesar grafik" title="Perbesar">
                                        <i class="fa fa-plus" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="dashboard-inventory-chart-stage">
                                <svg id="dashboard-inventory-chart-svg" viewBox="0 0 1000 340" role="img" aria-label="Grafik 3D ringkasan nilai persediaan dan transaksi"></svg>
                            </div>
                            <div class="dashboard-inventory-chart-help">
                                <i class="fa fa-info-circle"></i>
                                Gunakan tombol arah untuk memutar 3D dan Reset 3D untuk kembali ke tampilan awal.
                            </div>
                            <div class="dashboard-inventory-chart-footnote">Saldo awal dihitung dari SA × HPP untuk barang yang nama dan kategorinya bukan jasa, berdasarkan tgl_persediaan pada bulan dan tahun yang dipilih. Nilai transaksi lainnya mengikuti tanggal transaksinya.</div>
                        </div>
                        <script>
                            (function($) {
                                var chartNode = document.getElementById('dashboard-inventory-chart-svg');
                                if (!chartNode) {
                                    return;
                                }

                                var chartUrl = <?php echo json_encode(site_url('Dashboard/ajax_ringkasan_transaksi')); ?>;
                                var $month = $('#dashboard-chart-month');
                                var $year = $('#dashboard-chart-year');
                                var $status = $('#dashboard-chart-status');
                                var activeRequest = null;
                                var requestSequence = 0;
                                var rotationX = 0;
                                var rotationY = 0;
                                var zoom = 1;
                                var dragState = null;
                                var chartLabels = [
                                    ['Saldo Awal', 'saldo_awal'],
                                    ['Pembelian Barang', 'pembelian'],
                                    ['Pembelian Jasa', 'pembelian_jasa'],
                                    ['Produksi', 'produksi'],
                                    ['Pecah Satuan', 'pecah_satuan'],
                                    ['Penjualan Barang', 'penjualan_barang'],
                                    ['Penjualan Jasa', 'penjualan_jasa']
                                ];
                                var chartColors = ['#0b9f9a', '#2486d1', '#3970bd', '#e6a32e', '#8d63c7', '#34a77a', '#e46658'];
                                var chartNamespace = 'http://www.w3.org/2000/svg';

                                function formatRupiah(value) {
                                    return 'Rp ' + Number(value || 0).toLocaleString('id-ID', {
                                        maximumFractionDigits: 0
                                    });
                                }

                                function formatCompactRupiah(value) {
                                    var amount = Number(value || 0);
                                    var absolute = Math.abs(amount);
                                    if (absolute >= 1000000000) {
                                        return 'Rp ' + (amount / 1000000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' M';
                                    }
                                    if (absolute >= 1000000) {
                                        return 'Rp ' + (amount / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
                                    }
                                    if (absolute >= 1000) {
                                        return 'Rp ' + (amount / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' rb';
                                    }
                                    return formatRupiah(amount);
                                }

                                function svgElement(tagName, attributes, text) {
                                    var element = document.createElementNS(chartNamespace, tagName);
                                    Object.keys(attributes || {}).forEach(function(key) {
                                        element.setAttribute(key, attributes[key]);
                                    });
                                    if (text !== undefined) {
                                        element.textContent = text;
                                    }
                                    return element;
                                }

                                function drawChart(values) {
                                    var data = chartLabels.map(function(item) {
                                        return {
                                            label: item[0],
                                            value: Number(values[item[1]]) || 0
                                        };
                                    });
                                    var minimum = Math.min.apply(null, data.map(function(item) { return item.value; }).concat([0]));
                                    var maximum = Math.max.apply(null, data.map(function(item) { return item.value; }).concat([0]));
                                    var range = maximum - minimum || 1;
                                    var plotTop = 46;
                                    var plotBottom = 260;
                                    var plotHeight = plotBottom - plotTop;
                                    var zeroY = maximum === 0 && minimum === 0 ?
                                        plotBottom :
                                        plotTop + (maximum / range) * plotHeight;
                                    var plotLeft = 100;
                                    var plotRight = 950;
                                    var barWidth = 82;
                                    var barDepth = 23;
                                    var barGap = (plotRight - plotLeft) / data.length;
                                    var svg = chartNode;

                                    while (svg.firstChild) {
                                        svg.removeChild(svg.firstChild);
                                    }
                                    svg.appendChild(svgElement('title', {}, 'Nilai transaksi persediaan dalam Rupiah'));

                                    for (var tick = 0; tick <= 4; tick++) {
                                        var tickValue = maximum - (range * tick / 4);
                                        var tickY = plotTop + (plotHeight * tick / 4);
                                        svg.appendChild(svgElement('line', {
                                            x1: plotLeft,
                                            y1: tickY,
                                            x2: plotRight,
                                            y2: tickY,
                                            class: 'dashboard-chart-gridline'
                                        }));
                                        svg.appendChild(svgElement('text', {
                                            x: plotLeft - 12,
                                            y: tickY + 4,
                                            'text-anchor': 'end',
                                            class: 'dashboard-chart-axis-label'
                                        }, formatCompactRupiah(tickValue)));
                                    }

                                    svg.appendChild(svgElement('line', {
                                        x1: plotLeft,
                                        y1: zeroY,
                                        x2: plotRight,
                                        y2: zeroY,
                                        class: 'dashboard-chart-baseline'
                                    }));

                                    data.forEach(function(item, index) {
                                        var x = plotLeft + (barGap * index) + ((barGap - barWidth - barDepth) / 2);
                                        var barHeight = Math.abs(item.value) / range * plotHeight;
                                        var y = item.value >= 0 ? zeroY - barHeight : zeroY;
                                        var lowerY = item.value >= 0 ? zeroY : zeroY + barHeight;
                                        var topOffset = 12;
                                        var color = chartColors[index];
                                        var group = svgElement('g', {
                                            class: 'dashboard-chart-bar-group',
                                            tabindex: '0',
                                            'aria-label': item.label + ': ' + formatRupiah(item.value)
                                        });
                                        group.appendChild(svgElement('title', {}, item.label + ': ' + formatRupiah(item.value)));

                                        if (barHeight > 0) {
                                            group.appendChild(svgElement('polygon', {
                                                points: [
                                                    (x + barWidth) + ',' + y,
                                                    (x + barWidth + barDepth) + ',' + (y - topOffset),
                                                    (x + barWidth + barDepth) + ',' + (lowerY - topOffset),
                                                    (x + barWidth) + ',' + lowerY
                                                ].join(' '),
                                                fill: color,
                                                class: 'dashboard-chart-bar-side'
                                            }));
                                            group.appendChild(svgElement('polygon', {
                                                points: [
                                                    x + ',' + y,
                                                    (x + barWidth) + ',' + y,
                                                    (x + barWidth + barDepth) + ',' + (y - topOffset),
                                                    (x + barDepth) + ',' + (y - topOffset)
                                                ].join(' '),
                                                fill: color,
                                                class: 'dashboard-chart-bar-top'
                                            }));
                                            group.appendChild(svgElement('rect', {
                                                x: x,
                                                y: y,
                                                width: barWidth,
                                                height: barHeight,
                                                fill: color,
                                                class: 'dashboard-chart-bar-front'
                                            }));
                                        }

                                        var valueY = item.value >= 0 ? Math.max(22, y - 19) : Math.min(366, lowerY + 25);
                                        group.appendChild(svgElement('text', {
                                            x: x + (barWidth + barDepth) / 2,
                                            y: valueY,
                                            'text-anchor': 'middle',
                                            class: 'dashboard-chart-value-label'
                                        }, formatCompactRupiah(item.value)));
                                        var categoryX = x + (barWidth + barDepth) / 2;
                                        var categoryLabel = svgElement('text', {
                                            x: categoryX,
                                            y: 296,
                                            'text-anchor': 'middle',
                                            class: 'dashboard-chart-category-label'
                                        });
                                        var labelParts = item.label.split(' ');
                                        if (labelParts.length > 1) {
                                            categoryLabel.appendChild(svgElement('tspan', {
                                                x: categoryX,
                                                dy: 0
                                            }, labelParts[0]));
                                            categoryLabel.appendChild(svgElement('tspan', {
                                                x: categoryX,
                                                dy: 14
                                            }, labelParts.slice(1).join(' ')));
                                        } else {
                                            categoryLabel.textContent = item.label;
                                        }
                                        group.appendChild(categoryLabel);
                                        svg.appendChild(group);
                                    });
                                }

                                function applyChartTransform() {
                                    chartNode.style.transform = 'perspective(1200px) rotateX(' + rotationX + 'deg) rotateY(' + rotationY + 'deg) scale(' + zoom + ')';
                                }

                                function resetChartTransform() {
                                    rotationX = 0;
                                    rotationY = 0;
                                    zoom = 1;
                                    applyChartTransform();
                                }

                                function adjustChartView($button) {
                                    var rotateX = parseFloat($button.attr('data-chart-rotate-x')) || 0;
                                    var rotateY = parseFloat($button.attr('data-chart-rotate-y')) || 0;
                                    var zoomDirection = parseFloat($button.attr('data-chart-zoom')) || 0;

                                    rotationX = Math.max(-35, Math.min(35, rotationX + rotateX));
                                    rotationY = Math.max(-55, Math.min(55, rotationY + rotateY));
                                    zoom = Math.max(0.8, Math.min(1.5, zoom + (zoomDirection * 0.1)));
                                    applyChartTransform();
                                }

                                function showCalculationProgress(monthName, year) {
                                    if (window.Swal && typeof window.Swal.fire === 'function') {
                                        window.Swal.fire({
                                            title: 'Menghitung data grafik',
                                            html: '<p class="dashboard-chart-progress-copy">Mengolah data untuk ' + monthName + ' ' + year + '...</p>' +
                                                '<div class="dashboard-chart-progress-track"><span></span></div>',
                                            showConfirmButton: false,
                                            allowOutsideClick: false,
                                            allowEscapeKey: false
                                        });
                                    }
                                }

                                function closeCalculationProgress() {
                                    if (window.Swal && typeof window.Swal.close === 'function') {
                                        window.Swal.close();
                                    }
                                }

                                function showChartAlert(options) {
                                    if (window.Swal && typeof window.Swal.fire === 'function') {
                                        window.Swal.fire(options);
                                    } else {
                                        window.alert(options.text || options.title || 'Grafik');
                                    }
                                }

                                function refreshChart(forceRefresh) {
                                    var requestId = ++requestSequence;
                                    var selectedMonth = $month.val();
                                    var selectedYear = $year.val();
                                    var selectedMonthName = $month.find('option:selected').text();

                                    if (activeRequest && activeRequest.readyState !== 4) {
                                        activeRequest.abort();
                                    }
                                    activeRequest = null;
                                    $status.text('Sedang menghitung data bulan ' + selectedMonthName + ' ' + selectedYear + '...');
                                    showCalculationProgress(selectedMonthName, selectedYear);

                                    activeRequest = $.ajax({
                                        url: chartUrl,
                                        type: 'GET',
                                        dataType: 'json',
                                        data: {
                                            month: selectedMonth,
                                            year: selectedYear
                                        }
                                    }).done(function(response) {
                                        if (requestId !== requestSequence) {
                                            return;
                                        }
                                        if (!response || !response.ok || !response.values) {
                                            var responseMessage = response && response.message ?
                                                response.message :
                                                'Data grafik tidak dapat dimuat.';
                                            closeCalculationProgress();
                                            $status.text(responseMessage);
                                            if (forceRefresh) {
                                                showChartAlert({
                                                    icon: 'error',
                                                    title: 'Grafik gagal diperbarui',
                                                    text: responseMessage,
                                                    confirmButtonText: 'OK'
                                                });
                                            }
                                            return;
                                        }
                                        drawChart(response.values);
                                        $status.text('Data bulan ' + selectedMonthName + ' ' + selectedYear +
                                            ' (data terbaru dari server)');
                                        if (forceRefresh) {
                                            showChartAlert({
                                                icon: 'success',
                                                title: 'Grafik berhasil diperbarui',
                                                text: 'Periode ' + selectedMonthName + ' ' + selectedYear,
                                                confirmButtonText: 'OK',
                                                timer: 2000,
                                                timerProgressBar: true
                                            });
                                        } else {
                                            closeCalculationProgress();
                                        }
                                    }).fail(function(xhr, statusText) {
                                        if (requestId !== requestSequence || statusText === 'abort') {
                                            return;
                                        }
                                        var message = xhr.responseJSON && xhr.responseJSON.message ?
                                            xhr.responseJSON.message :
                                            'Gagal memuat data grafik. Silakan coba kembali.';
                                        closeCalculationProgress();
                                        $status.text(message);
                                        if (forceRefresh) {
                                            showChartAlert({
                                                icon: 'error',
                                                title: 'Grafik gagal dimuat',
                                                text: message,
                                                confirmButtonText: 'OK'
                                            });
                                        }
                                    }).always(function() {
                                        if (requestId === requestSequence) {
                                            activeRequest = null;
                                        }
                                    });
                                }

                                chartNode.addEventListener('pointerdown', function(event) {
                                    if (event.button !== 0 || event.pointerType === 'touch') {
                                        return;
                                    }
                                    dragState = {
                                        pointerId: event.pointerId,
                                        x: event.clientX,
                                        y: event.clientY
                                    };
                                    chartNode.classList.add('is-rotating');
                                    if (chartNode.setPointerCapture) {
                                        chartNode.setPointerCapture(event.pointerId);
                                    }
                                    event.preventDefault();
                                });

                                chartNode.addEventListener('pointermove', function(event) {
                                    if (!dragState || dragState.pointerId !== event.pointerId) {
                                        return;
                                    }
                                    rotationY = Math.max(-55, Math.min(55, rotationY + (event.clientX - dragState.x) * 0.45));
                                    rotationX = Math.max(-35, Math.min(35, rotationX - (event.clientY - dragState.y) * 0.35));
                                    dragState.x = event.clientX;
                                    dragState.y = event.clientY;
                                    applyChartTransform();
                                });

                                function stopChartRotation(event) {
                                    if (!dragState || dragState.pointerId !== event.pointerId) {
                                        return;
                                    }
                                    dragState = null;
                                    chartNode.classList.remove('is-rotating');
                                    if (chartNode.hasPointerCapture && chartNode.hasPointerCapture(event.pointerId)) {
                                        chartNode.releasePointerCapture(event.pointerId);
                                    }
                                }

                                chartNode.addEventListener('pointerup', stopChartRotation);
                                chartNode.addEventListener('pointercancel', stopChartRotation);
                                $('#dashboard-chart-reset').on('click', resetChartTransform);
                                $('.dashboard-chart-control').on('click', function() {
                                    adjustChartView($(this));
                                });
                                $('#dashboard-chart-print').on('click', function() {
                                    window.print();
                                });
                                $('#dashboard-chart-refresh').on('click', function() {
                                    refreshChart(true);
                                });
                                $month.add($year).on('change', function() {
                                    refreshChart(false);
                                });
                                drawChart({
                                    saldo_awal: 0,
                                    pembelian: 0,
                                    pembelian_jasa: 0,
                                    produksi: 0,
                                    pecah_satuan: 0,
                                    penjualan_barang: 0,
                                    penjualan_jasa: 0
                                });
                                // Proses data segera setelah dashboard siap. Jangan menunggu window.load
                                // karena resource eksternal yang lambat dapat menahan seluruh data.
                                window.setTimeout(function() {
                                    refreshChart(false);
                                }, 50);
                            })(jQuery);
                        </script>
                    <?php } ?>

                    <form action="<?php echo $action; ?>" method="post">


                        <div class="box-body">
                            <div class="dashboard-shortcut-panels" hidden>






                            <?php

                            if (
                                $this->session->userdata('id_user_level') == 1 //superadmin
                                or
                                $this->session->userdata('id_user_level') == 2 //admin
                                or
                                $this->session->userdata('id_user_level') == 3 //manager
                                or
                                // $this->session->userdata('id_user_level') == 4 //produksi
                                // or
                                $this->session->userdata('id_user_level') == 444 //pembelian
                                or
                                // $this->session->userdata('id_user_level') == 5 //gudang
                                // or
                                // $this->session->userdata('id_user_level') == 555 //penjualan
                                // or
                                // $this->session->userdata('id_user_level') == 6 //user
                                // or
                                // $this->session->userdata('id_user_level') == 7 //kasir
                                // or
                                // $this->session->userdata('id_user_level') == 8 //.........
                                // or
                                $this->session->userdata('id_user_level') == 9 //accounting
                                or
                                $this->session->userdata('id_user_level') == 99 //administrator
                                or
                                // $this->session->userdata('id_user_level') == 777 ////accounting
                                // or
                                // $this->session->userdata('id_user_level') == 888 //kabagkeuangan
                                // or
                                $this->session->userdata('id_user_level') == 999 //direktur
                            ) {

                            ?>

                                <!-- Baris pembelian dan penjualan -->

                                <div class="row">
                                    <div class="col-12" style="text-align:center">
                                        <strong>PEMBELIAN</strong>
                                    </div>

                                </div>

                                <div class="row">



                                    <!-- HIDE UNTUK SEMUA ICON -->

                                    <div class="col-lg-3 col-xs-6">
                                        <a href="tbl_pembelian">
                                            <div class="small-box bg-green">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">PEMBELIAN</h3>
                                                    <p style="color:#171313">Belanja Perusahaan</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-stats-bars"></i>
                                                </div>
                                                <a href="tbl_pembelian" class="small-box-footer">Pembelian <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_pembelian/stock">
                                            <div class="small-box bg-yellow">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">STOCK / PERSEDIAAN</h3>
                                                    <p style="color:#171313">Persediaan Barang</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_pembelian/stock" class="small-box-footer">STOCK / PERSEDIAAN <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- END OF HIDE UNTUK SEMUA ICON -->



                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_pembelian/pembayaran_ke_supplier">
                                            <div class="small-box bg-blue">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">PEMBAYARAN KE SUPPLIER</h3>
                                                    <p style="color:#171313">PEMBAYARAN</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_pembelian/pembayaran_ke_supplier" class="small-box-footer">PEMBAYARAN KE SUPPLIER <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-lg-3 col-xs-6">

                                    </div>


                                </div>
                                <!-- end of Baris pembelian dan penjualan -->


                                <!-- ----------------------------------------------------- -->
                            <?php } ?>


                            <?php

                            if (
                                $this->session->userdata('id_user_level') == 1 //superadmin
                                or
                                $this->session->userdata('id_user_level') == 2 //admin
                                or
                                $this->session->userdata('id_user_level') == 3 //manager
                                or
                                // $this->session->userdata('id_user_level') == 4 //produksi
                                // or
                                // $this->session->userdata('id_user_level') == 444 //pembelian
                                // or
                                // // $this->session->userdata('id_user_level') == 5 //gudang
                                // or
                                $this->session->userdata('id_user_level') == 555 //penjualan
                                or
                                // $this->session->userdata('id_user_level') == 6 //user
                                // or
                                // $this->session->userdata('id_user_level') == 7 //kasir
                                // or
                                // $this->session->userdata('id_user_level') == 8 //.........
                                // or
                                $this->session->userdata('id_user_level') == 9 //accounting
                                or
                                $this->session->userdata('id_user_level') == 99 //administrator
                                or
                                // $this->session->userdata('id_user_level') == 777 ////accounting
                                // or
                                // $this->session->userdata('id_user_level') == 888 //kabagkeuangan
                                // or
                                $this->session->userdata('id_user_level') == 999 //direktur
                            ) {

                            ?>


                                <!-- Baris penjualan -->
                                <div class="row">
                                    <div class="col-12" style="text-align:center">
                                        <strong>PENJUALAN</strong>
                                    </div>

                                </div>

                                <div class="row">


                                    <!-- HIDE UNTUK SEMUA ICON -->

                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_pembelian/stock">
                                            <div class="small-box bg-yellow">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">STOCK / PERSEDIAAN</h3>
                                                    <p style="color:#171313">Persediaan Barang</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_pembelian/stock" class="small-box-footer">STOCK / PERSEDIAAN <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-lg-3 col-xs-6">
                                        <a href="tbl_penjualan">
                                            <div class="small-box bg-green">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">PENJUALAN</h3>
                                                    <p style="color:#171313">Penjualan ke customer</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="tbl_penjualan" class="small-box-footer">Penjualan ke customer <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- END OF HIDE UNTUK SEMUA ICON -->


                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_pembelian/pembayaran_dari_konsumen">
                                            <div class="small-box bg-orange">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">PEMBAYARAN DARI KONSUMEN</h3>
                                                    <p style="color:#171313">PEMBAYARAN</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_pembelian/pembayaran_dari_konsumen" class="small-box-footer">PEMBAYARAN DARI KONSUMEN <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Sys_unit_produk">
                                            <div class="small-box bg-teal">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">INPUT PRODUK</h3>
                                                    <p style="color:#171313">Input Produk</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Sys_unit_produk" class="small-box-footer">INPUT PRODUK<i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>

                                </div>
                                <!-- end of Baris penjualan -->
                                <div class="row">


                                    <!-- HIDE UNTUK SEMUA ICON -->

                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_pembelian/pecah_satuan">
                                            <div class="small-box bg-pink">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">PECAH SATUAN</h3>
                                                    <p style="color:#171313">Pecah Satuan</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_pembelian/pecah_satuan" class="small-box-footer">PECAH SATUAN<i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_penjualan/RekapData/unit">
                                            <div class="small-box bg-purple">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">REKAP PENJUALAN PER UNIT</h3>
                                                    <p style="color:#171313">Rekap Penjualan Per Unit</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_penjualan/RekapData/unit" class="small-box-footer">REKAP PENJUALAN PER UNIT<i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- END OF HIDE UNTUK SEMUA ICON -->


                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_penjualan/RekapData/konsumen_nama">
                                            <div class="small-box bg-gray">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">REKAP PENJUALAN PER KONSUMEN</h3>
                                                    <p style="color:#171313">Rekap Penjualan Per Konsumen</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_penjualan/RekapData/konsumen_nama" class="small-box-footer">REKAP PENJUALAN PER KONSUMEN<i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_penjualan/RekapData/nama_barang">
                                            <div class="small-box bg-yellow">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">REKAP PENJUALAN PER BARANG</h3>
                                                    <p style="color:#171313">Rekap Penjualan Per Barang</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_penjualan/RekapData/nama_barang" class="small-box-footer">REKAP PENJUALAN PER BARANG<i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>

                                </div>
                                <!-- end of Baris penjualan -->


                            <?php } ?>





                            <?php

                            if (
                                $this->session->userdata('id_user_level') == 1 //superadmin
                                or
                                $this->session->userdata('id_user_level') == 2 //admin
                                or
                                $this->session->userdata('id_user_level') == 3 //manager
                                or
                                // $this->session->userdata('id_user_level') == 4 //produksi
                                // or
                                // $this->session->userdata('id_user_level') == 444 //pembelian
                                // or
                                // // $this->session->userdata('id_user_level') == 5 //gudang
                                // or
                                // $this->session->userdata('id_user_level') == 555 //penjualan
                                // or
                                // $this->session->userdata('id_user_level') == 6 //user
                                // or
                                // $this->session->userdata('id_user_level') == 7 //kasir
                                // or
                                // $this->session->userdata('id_user_level') == 8 //.........
                                // or
                                $this->session->userdata('id_user_level') == 9 //accounting
                                or
                                $this->session->userdata('id_user_level') == 99 //administrator
                                or
                                $this->session->userdata('id_user_level') == 777 ////accounting
                                or
                                $this->session->userdata('id_user_level') == 888 //kabagkeuangan
                                or
                                $this->session->userdata('id_user_level') == 999 //direktur
                            ) {

                            ?>


                                <!-- Baris JURNAL -->
                                <div class="row">
                                    <div class="col-12" style="text-align:center">
                                        <strong>JURNAL</strong>
                                    </div>

                                </div>

                                <div class="row">


                                    <!-- HIDE UNTUK SEMUA ICON -->



                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_pembelian/jurnal_pembelian2">
                                            <div class="small-box bg-green">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">JURNAL PEMBELIAN</h3>
                                                    <p style="color:#171313">Jurnal Pembelian</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_pembelian/jurnal_pembelian2" class="small-box-footer">Jurnal Pembelian <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- END OF HIDE UNTUK SEMUA ICON -->

                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_penjualan/jurnal_penjualan2">
                                            <div class="small-box bg-yellow">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">JURNAL PENJUALAN</h3>
                                                    <p style="color:#171313">Jurnal Penjualan</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-stats-bars"></i>
                                                </div>
                                                <a href="Tbl_penjualan/jurnal_penjualan2" class="small-box-footer">Pembelian <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>



                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_pembelian/setting_kode_akun_pembelian2">
                                            <div class="small-box bg-blue">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">SETTING KODE PEMBELIAN</h3>
                                                    <p style="color:#171313">Setting kode akun pembelian</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_pembelian/setting_kode_akun_pembelian2" class="small-box-footer">SETTING KODE AKUN PEMBELIAN <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_penjualan/setting_kode_akun_penjualan2">
                                            <div class="small-box bg-red">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">SETTING KODE PENJUALAN</h3>
                                                    <p style="color:#171313">Setting kode akun penjualan</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_penjualan/setting_kode_akun_penjualan2" class="small-box-footer">SETTING KODE AKUN PENJUALAN <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>


                                </div>
                                <!-- end of Baris penjualan -->

                            <?php } ?>




                            <?php

                            if (
                                $this->session->userdata('id_user_level') == 1 //superadmin
                                or
                                $this->session->userdata('id_user_level') == 2 //admin
                                or
                                $this->session->userdata('id_user_level') == 3 //manager
                                or
                                // $this->session->userdata('id_user_level') == 4 //produksi
                                // or
                                // $this->session->userdata('id_user_level') == 444 //pembelian
                                // or
                                // // $this->session->userdata('id_user_level') == 5 //gudang
                                // or
                                // $this->session->userdata('id_user_level') == 555 //penjualan
                                // or
                                // $this->session->userdata('id_user_level') == 6 //user
                                // or
                                // $this->session->userdata('id_user_level') == 7 //kasir
                                // or
                                // $this->session->userdata('id_user_level') == 8 //.........
                                // or
                                $this->session->userdata('id_user_level') == 9 //accounting
                                or
                                $this->session->userdata('id_user_level') == 99 //administrator
                                or
                                $this->session->userdata('id_user_level') == 777 ////accounting
                                or
                                $this->session->userdata('id_user_level') == 888 //kabagkeuangan
                                or
                                $this->session->userdata('id_user_level') == 999 //direktur
                            ) {

                            ?>

                                <!-- Baris JURNAL -->
                                <div class="row">
                                    <div class="col-12" style="text-align:center">
                                        <strong>ACCOUNTING</strong>
                                    </div>

                                </div>

                                <div class="row">


                                    <!-- HIDE UNTUK SEMUA ICON -->


                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Buku_besar">
                                            <div class="small-box bg-green">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">BUKU BESAR</h3>
                                                    <p style="color:#171313">Buku Besar</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Buku_besar" class="small-box-footer">Buku Besar<i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- END OF HIDE UNTUK SEMUA ICON -->


                                    <div class="col-lg-3 col-xs-6">
                                        <a href="neraca_saldo">
                                            <div class="small-box bg-blue">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">NERACA SALDO</h3>
                                                    <p style="color:#171313">Neraca Saldo</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="neraca_saldo" class="small-box-footer">Neraca Saldo<i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Tbl_kas_kecil">
                                            <div class="small-box bg-yellow">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">KAS KECIL</h3>
                                                    <p style="color:#171313">Kas Kecil</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Tbl_kas_kecil" class="small-box-footer">Kas Kecil<i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>


                                    <div class="col-lg-3 col-xs-6">
                                        <a href="Bukubank">
                                            <div class="small-box bg-red">
                                                <div class="inner">
                                                    <h3 style="font-size:25px;font-weight: bold;color:#FFFFFF">BUKU BANK</h3>
                                                    <p style="color:#171313">Buku Bank</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="Bukubank" class="small-box-footer">Buku Bank<i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </a>
                                    </div>




                                </div>
                                <!-- end of Baris penjualan -->

                            <?php } ?>

                            </div>

                            <?php

                            if (
                                $this->session->userdata('id_user_level') == 1 //superadmin
                                or
                                $this->session->userdata('id_user_level') == 2 //admin
                                or
                                $this->session->userdata('id_user_level') == 3 //manager
                                or
                                // $this->session->userdata('id_user_level') == 4 //produksi
                                // or
                                // $this->session->userdata('id_user_level') == 444 //pembelian
                                // or
                                // // $this->session->userdata('id_user_level') == 5 //gudang
                                // or
                                // $this->session->userdata('id_user_level') == 555 //penjualan
                                // or
                                $this->session->userdata('id_user_level') == 6 //user
                                or
                                // $this->session->userdata('id_user_level') == 7 //kasir
                                // or
                                // $this->session->userdata('id_user_level') == 8 //.........
                                // or
                                $this->session->userdata('id_user_level') == 9 //accounting
                                or
                                $this->session->userdata('id_user_level') == 99 //administrator
                                or
                                $this->session->userdata('id_user_level') == 777 ////accounting
                                or
                                $this->session->userdata('id_user_level') == 888 //kabagkeuangan
                                or
                                $this->session->userdata('id_user_level') == 999 //direktur
                            ) {

                            ?>


                                <?php

                                $this->load->helper('dashboard');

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

                                ?>


                                <!-- Baris JURNAL -->
                                <div class="row">
                                    <div class="col-12" style="text-align:center">
                                        <strong>LAPORAN</strong>
                                    </div>

                                </div>

                                <div class="row">

                                    <?php
                                    $this->load->view('anekadharma/dashboard/partials/laporan_bulan_datatable', array(
                                        'table_id' => 'example_labarugi',
                                        'card_title' => 'LABA-RUGI BULANAN',
                                        'card_icon' => 'fa-chart-line',
                                        'theme_class' => 'dashboard-dt-theme-green',
                                        'rows' => $Tbl_BULAN_labarugi_data,
                                        'can_edit' => !empty($can_edit_laporan_dashboard),
                                        'can_publish' => !empty($can_edit_laporan_dashboard),
                                        'report_type' => 'laba_rugi',
                                        'publish_ajax_url' => site_url('Dashboard/ajax_laporan_publish_toggle'),
                                        'update_label' => 'Update',
                                        'cetak_label' => 'Cetak',
                                        'col_class' => 'col-lg-6 col-xs-12',
                                        'yellow_border' => true,
                                    ));

                                    $this->load->view('anekadharma/dashboard/partials/laporan_bulan_datatable', array(
                                        'table_id' => 'example_neraca',
                                        'card_title' => 'NERACA BULANAN',
                                        'card_icon' => 'fa-balance-scale',
                                        'theme_class' => 'dashboard-dt-theme-purple',
                                        'rows' => $Tbl_BULAN_neraca_data,
                                        'can_edit' => !empty($can_edit_laporan_dashboard),
                                        'can_publish' => !empty($can_edit_laporan_dashboard),
                                        'report_type' => 'neraca',
                                        'publish_ajax_url' => site_url('Dashboard/ajax_laporan_publish_toggle'),
                                        'update_label' => 'Update',
                                        'cetak_label' => 'Cetak',
                                        'col_class' => 'col-lg-6 col-xs-12',
                                        'yellow_border' => true,
                                    ));
                                    ?>

                                </div>


                                <div class="row">

                                    <?php
                                    $this->load->view('anekadharma/dashboard/partials/laporan_bulan_datatable', array(
                                        'table_id' => 'example_jurnal_kas',
                                        'card_title' => 'JURNAL KAS',
                                        'card_icon' => 'fa-cash-register',
                                        'theme_class' => 'dashboard-dt-theme-blue',
                                        'rows' => $Data_group_by_month_Jurnal_kas,
                                        'can_edit' => !empty($can_edit_jurnal_kas_dashboard),
                                        'update_label' => 'Update',
                                        'cetak_label' => 'Cetak',
                                        'col_class' => 'col-lg-10 offset-lg-1 col-xs-12',
                                    ));
                                    ?>

                                </div>



                                <!-- end of Baris penjualan -->
                            <?php } ?>










                        </div>


                    </form>
                </div>



            </div>
        </div>


    </section>
</div>



<script>
    function initDashboardLaporanDt(selector) {
        if (!$.fn.DataTable) {
            return;
        }
        $(selector).each(function() {
            var $table = $(this);
            if ($.fn.DataTable.isDataTable($table)) {
                return;
            }
            var dt = $table.DataTable({
                dom: '<"dashboard-dt-toolbar"lpf>rt<"dashboard-dt-footer"i>',
                scrollY: '320px',
                scrollX: true,
                scrollCollapse: true,
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [[6, 12, 24, -1], [6, 12, 24, 'Semua']],
                order: [[2, 'desc']],
                columnDefs: [
                    { orderable: false, targets: [0, 3] },
                    { searchable: false, targets: [0, 3] }
                ],
                language: {
                    search: 'Cari:',
                    searchPlaceholder: 'Tahun / bulan...',
                    lengthMenu: 'Tampilkan _MENU_',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ bulan',
                    infoEmpty: 'Belum ada bulan',
                    infoFiltered: '(filter dari _MAX_ bulan)',
                    zeroRecords: 'Tidak ditemukan',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: '&rsaquo;',
                        previous: '&lsaquo;'
                    }
                },
                drawCallback: function() {
                    var api = this.api();
                    var start = api.page.info().start;
                    api.column(0, { page: 'current' }).nodes().each(function(cell, i) {
                        cell.innerHTML = '<span class="dashboard-dt-no-index">' + (start + i + 1) + '</span>';
                    });
                }
            });
            dt.draw(false);
        });
    }

    function dashboardLaporanCetakUrl(reportType, year, month) {
        if (reportType === 'laba_rugi') {
            return '<?php echo site_url('Tbl_laba_rugi/labarugi_print'); ?>/' + year + '/' + month;
        }
        if (reportType === 'neraca') {
            return '<?php echo site_url('Tbl_neraca_data/neraca_cetak'); ?>/' + year + '/' + month;
        }
        return '';
    }

    function dashboardLabaRugiCetakUrls(year, month) {
        var base = '<?php echo site_url('Tbl_laba_rugi'); ?>';
        return {
            main: base + '/labarugi_print/' + year + '/' + month,
            rinci: base + '/labarugi_print_unit/' + year + '/' + month + '/rinci',
            sederhana: base + '/labarugi_print_unit/' + year + '/' + month + '/sederhana'
        };
    }

    function dashboardRemoveCetakButtons($actions) {
        $actions.find('.dashboard-dt-cetak-group').remove();
        $actions.find('.dashboard-dt-btn-cetak, .dashboard-dt-btn-cetak-rinci, .dashboard-dt-btn-cetak-sederhana').remove();
    }

    function dashboardRenderLabaRugiCetakButtons($actions, year, month) {
        var urls = dashboardLabaRugiCetakUrls(year, month);
        var html = '<div class="dashboard-dt-cetak-group">' +
            '<a href="' + urls.main + '" class="btn btn-dt-cetak btn-sm dashboard-dt-btn-cetak dashboard-dt-btn-cetak-main" target="_blank" title="Cetak Laba Rugi Konsolidasi"><i class="fa fa-print"></i> Cetak Laba-Rugi</a>' +
            '<a href="' + urls.rinci + '" class="btn btn-dt-cetak-rinci btn-sm dashboard-dt-btn-cetak-rinci" target="_blank" title="Cetak Laba Rugi Per Unit Rinci"><i class="fa fa-print"></i> LR Unit (Rinci)</a>' +
            '<a href="' + urls.sederhana + '" class="btn btn-dt-cetak-sederhana btn-sm dashboard-dt-btn-cetak-sederhana" target="_blank" title="Cetak Laba Rugi Per Unit Sederhana"><i class="fa fa-print"></i> LR Unit (Sederhana)</a>' +
            '</div>';
        $actions.append(html);
    }

    function dashboardSyncPublishRowActions($table, year, month, isPublished, cetakLabel) {
        var reportType = $table.attr('data-publish-report-type') || '';
        var cetakUrl = isPublished ? dashboardLaporanCetakUrl(reportType, year, month) : '';
        var label = cetakLabel || $table.attr('data-cetak-label') || 'Cetak';
        var $scope = $table.closest('.dashboard-dt-card');
        if (!$scope.length) {
            $scope = $table.closest('.dataTables_wrapper');
        }
        if (!$scope.length) {
            $scope = $table;
        }

        $scope.find('tr[data-year="' + year + '"][data-month="' + month + '"]').each(function() {
            var $row = $(this);
            var $actions = $row.find('td.dashboard-dt-actions');
            var hasData = $row.attr('data-has-data') === '1';

            $row.attr('data-published', isPublished ? '1' : '0');

            if (isPublished) {
                $actions.find('.dashboard-dt-btn-publish').hide();
                $actions.find('.dashboard-dt-btn-cancel-publish').show();
            } else {
                $actions.find('.dashboard-dt-btn-cancel-publish').hide();
                $actions.find('.dashboard-dt-btn-publish').show().prop('disabled', !hasData);
            }

            dashboardRemoveCetakButtons($actions);
            if (isPublished) {
                if (reportType === 'laba_rugi') {
                    dashboardRenderLabaRugiCetakButtons($actions, year, month);
                } else if (cetakUrl) {
                    $actions.append(
                        '<a href="' + cetakUrl + '" class="btn btn-dt-cetak btn-sm dashboard-dt-btn-cetak" target="_blank"><i class="fa fa-print"></i> ' + label + '</a>'
                    );
                }
            }
        });
    }

    $(document).ready(function() {
        initDashboardLaporanDt('.dashboard-laporan-dt');

        $(document).on('click', '.dashboard-dt-btn-publish, .dashboard-dt-btn-cancel-publish', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var $btn = $(this);
            if ($btn.prop('disabled')) {
                return;
            }

            var $table = $btn.closest('table.dashboard-laporan-dt');
            if (!$table.length || !$table.attr('data-publish-ajax-url')) {
                return;
            }

            var ajaxUrl = $table.attr('data-publish-ajax-url');
            var reportType = $table.attr('data-publish-report-type');
            var $row = $btn.closest('tr');
            var year = parseInt($row.attr('data-year'), 10);
            var month = parseInt($row.attr('data-month'), 10);
            var action = $btn.hasClass('dashboard-dt-btn-publish') ? 'publish' : 'cancel';
            var willPublish = action === 'publish';

            $btn.prop('disabled', true);

            // Update tombol langsung (optimistic UI)
            dashboardSyncPublishRowActions($table, year, month, willPublish);

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    report_type: reportType,
                    year: year,
                    month: month,
                    action: action
                }
            }).done(function(res) {
                if (!res || !res.ok) {
                    dashboardSyncPublishRowActions($table, year, month, !willPublish);
                    alert((res && res.message) ? res.message : 'Gagal memproses publish.');
                    return;
                }

                dashboardSyncPublishRowActions($table, year, month, !!res.is_published);
            }).fail(function(xhr) {
                dashboardSyncPublishRowActions($table, year, month, !willPublish);
                var msg = 'Gagal menghubungi server.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                alert(msg);
            }).always(function() {
                var $scope = $table.closest('.dashboard-dt-card');
                if (!$scope.length) {
                    $scope = $table;
                }
                $scope.find('tr[data-year="' + year + '"][data-month="' + month + '"] .dashboard-dt-btn-publish, tr[data-year="' + year + '"][data-month="' + month + '"] .dashboard-dt-btn-cancel-publish').prop('disabled', false);
            });
        });
    });
</script>

<style>
    .dashboard-shortcut-panels[hidden] {
        display: none !important;
    }

    .dashboard-inventory-chart {
        position: relative;
        width: 90%;
        margin: 4px auto 18px;
        padding: 16px 22px 12px;
        border: 1px solid transparent;
        border-radius: 20px;
        background:
            linear-gradient(145deg, #ffffff 0%, #f6fbfc 55%, #edf6f7 100%) padding-box,
            linear-gradient(135deg, #35bdba 0%, #5795a7 48%, #9cc8b6 100%) border-box;
        box-shadow:
            0 18px 42px rgba(28, 86, 101, 0.14),
            0 4px 12px rgba(28, 86, 101, 0.08),
            inset 0 1px 0 rgba(255, 255, 255, 0.95);
    }

    .dashboard-inventory-chart::before {
        position: absolute;
        top: 0;
        left: 28px;
        width: 110px;
        height: 3px;
        border-radius: 0 0 4px 4px;
        background: linear-gradient(90deg, #20b8b2, #8bd1bd);
        content: "";
    }

    .dashboard-inventory-chart-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 18px;
        padding: 0 2px 2px;
    }

    .dashboard-inventory-chart-header h4 {
        margin: 0 0 5px;
        color: #174e57;
        font-size: 27px;
        font-weight: 700;
        letter-spacing: 0.1px;
    }

    .dashboard-inventory-chart-header p {
        margin: 0;
        color: #647d82;
        font-size: 18px;
    }

    .dashboard-inventory-chart-filters {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .dashboard-inventory-chart-filters label {
        margin: 0;
        color: #365b60;
        font-size: 18px;
    }

    .dashboard-inventory-chart-filters select {
        min-width: 188px;
        height: 48px;
        padding: 6px 12px;
        border: 1px solid #b8d4d7;
        border-radius: 12px;
        background-color: #fff;
        box-shadow: 0 2px 6px rgba(36, 90, 101, 0.06);
        font-size: 19.5px !important;
        line-height: 1.2 !important;
    }

    #dashboard-chart-year {
        min-width: 123px;
    }

    .dashboard-inventory-chart-actions {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-left: 6px;
    }

    .dashboard-inventory-chart-actions .btn {
        height: 36px;
        padding: 7px 15px;
        border-radius: 11px;
        font-size: 18px;
        white-space: nowrap;
    }

    #dashboard-chart-refresh,
    #dashboard-chart-print {
        display: inline-flex;
        width: 150px;
        height: 48px;
        align-items: center;
        justify-content: center;
        padding: 0 9px;
        font-size: 16.5px;
        white-space: nowrap;
    }

    .dashboard-inventory-chart-status {
        min-height: 24px;
        margin: 8px 3px;
        color: #55757a;
        font-size: 18px;
    }

    .dashboard-inventory-chart-navigation {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px 14px;
        margin: 4px 2px 9px;
    }

    .dashboard-inventory-chart-navigation-label {
        color: #52777d;
        font-size: 13px;
    }

    .dashboard-inventory-chart-navigation-label i {
        margin-right: 5px;
        color: #168f94;
    }

    .dashboard-chart-controls {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px;
        border: 1px solid #d5e5e7;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.82);
        box-shadow: 0 2px 8px rgba(36, 90, 101, 0.08);
    }

    .dashboard-chart-control {
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        color: #286d73;
        cursor: pointer;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease;
    }

    .dashboard-chart-control:hover,
    .dashboard-chart-control:focus {
        border-color: #b7dedd;
        outline: none;
        background: #e8f6f5;
        color: #126d70;
    }

    .dashboard-chart-control:focus {
        box-shadow: 0 0 0 3px rgba(22, 143, 148, 0.2);
    }

    .dashboard-chart-control:active {
        transform: scale(0.94);
    }

    .dashboard-chart-controls-divider {
        width: 1px;
        height: 23px;
        margin: 0 2px;
        background: #d5e5e7;
    }

    .dashboard-inventory-chart-stage {
        position: relative;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
        scrollbar-color: #62aaa9 #dcebed;
        scrollbar-width: thin;
        perspective: 1200px;
        perspective-origin: center center;
        padding: 8px 12px 5px;
        border: 1px solid #9fc5cb;
        border-radius: 15px;
        background:
            linear-gradient(145deg, rgba(255, 255, 255, 0.65), rgba(232, 247, 248, 0.45)),
            linear-gradient(135deg, #d6edf0, #c0dfe4);
        box-shadow:
            inset 0 2px 8px rgba(43, 109, 119, 0.12),
            inset 0 0 0 4px rgba(255,  255, 255, 0.25),
            0 5px 0 #9abfc5,
            0 9px 18px rgba(41, 96, 108, 0.12);
    }

    .dashboard-inventory-chart-stage::-webkit-scrollbar {
        height: 10px;
    }

    .dashboard-inventory-chart-stage::-webkit-scrollbar-track {
        border-radius: 8px;
        background: #dcebed;
    }

    .dashboard-inventory-chart-stage::-webkit-scrollbar-thumb {
        border: 2px solid #dcebed;
        border-radius: 8px;
        background: #62aaa9;
    }

    #dashboard-inventory-chart-svg {
        display: block;
        width: 100%;
        min-width: 620px;
        height: auto;
        overflow: visible;
        cursor: grab;
        touch-action: pan-x pan-y;
        transform-origin: center center;
        transform-style: preserve-3d;
        transition: transform 160ms ease-out;
        will-change: transform;
    }

    #dashboard-inventory-chart-svg.is-rotating {
        cursor: grabbing;
        transition: none;
    }

    .dashboard-chart-gridline {
        stroke: #cfe0e2;
        stroke-width: 1;
        stroke-dasharray: 4 5;
    }

    .dashboard-chart-baseline {
        stroke: #557a80;
        stroke-width: 1.5;
    }

    .dashboard-chart-axis-label {
        fill: #688489;
        font-size: 12px;
    }

    .dashboard-chart-bar-group {
        outline: none;
    }

    .dashboard-chart-bar-group:focus .dashboard-chart-bar-front,
    .dashboard-chart-bar-group:hover .dashboard-chart-bar-front {
        filter: brightness(1.08);
    }

    .dashboard-chart-bar-top {
        filter: brightness(1.3);
    }

    .dashboard-chart-bar-side {
        filter: brightness(0.7);
    }

    .dashboard-chart-value-label {
        fill: #23484d;
        font-size: 12px;
        font-weight: 700;
    }

    .dashboard-chart-category-label {
        fill: #30595e;
        font-size: 13px;
        font-weight: 600;
    }

    .dashboard-inventory-chart-footnote {
        padding-top: 5px;
    }

    .dashboard-inventory-chart-help {
        padding: 7px 2px 0;
        color: #52777d;
        font-size: 12px;
    }

    .dashboard-inventory-chart-help i {
        margin-right: 4px;
        color: #168f94;
    }

    .dashboard-chart-progress-copy {
        margin: 0 0 12px;
        color: #58777c;
        font-size: 14px;
    }

    .dashboard-chart-progress-track {
        width: 100%;
        height: 9px;
        overflow: hidden;
        border-radius: 10px;
        background: #e4eff0;
        box-shadow: inset 0 1px 2px rgba(32, 83, 91, 0.14);
    }

    .dashboard-chart-progress-track span {
        display: block;
        width: 38%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #18a6a1, #66c7b1);
        animation: dashboard-chart-progress 1.15s ease-in-out infinite;
    }

    @keyframes dashboard-chart-progress {
        from {
            transform: translateX(-110%);
        }

        to {
            transform: translateX(280%);
        }
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        section.content > .row > .col-xs-12 {
            min-width: 0;
        }

        .dashboard-inventory-chart {
            width: 90%;
            max-width: 90vw;
            margin: 4px auto 14px;
            padding: 12px 10px 10px;
            border-radius: 15px;
        }

        .dashboard-inventory-chart-filters {
            width: 100%;
            flex-wrap: wrap;
        }

        .dashboard-inventory-chart-filters select {
            flex: 1;
        }

        .dashboard-inventory-chart-actions {
            width: 100%;
            justify-content: flex-end;
            margin-left: 0;
        }

        .dashboard-inventory-chart-stage {
            padding: 7px 8px 5px;
            border-radius: 11px;
        }

        .dashboard-inventory-chart-navigation {
            align-items: flex-start;
        }

        .dashboard-inventory-chart-navigation-label {
            width: 100%;
            font-size: 12px;
        }

        .dashboard-chart-controls {
            width: 100%;
            justify-content: center;
        }

        .dashboard-chart-control {
            width: 38px;
            height: 38px;
        }

        #dashboard-inventory-chart-svg {
            width: 820px;
            min-width: 820px;
        }

        .dashboard-chart-axis-label {
            font-size: 14px;
        }

        .dashboard-chart-value-label {
            font-size: 16px;
        }

        .dashboard-chart-category-label {
            font-size: 17px;
        }
    }

    @media print {
        @page {
            size: landscape;
            margin: 12mm;
        }

        body * {
            visibility: hidden !important;
        }

        .dashboard-inventory-chart,
        .dashboard-inventory-chart * {
            visibility: visible !important;
        }

        .dashboard-inventory-chart {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 12px !important;
            border: 1px solid #9fc5cb !important;
            border-radius: 0 !important;
            background: #fff !important;
            box-shadow: none !important;
            break-inside: avoid;
        }

        .dashboard-inventory-chart-actions,
        .dashboard-inventory-chart-help {
            display: none !important;
        }

        .dashboard-inventory-chart-stage {
            overflow: visible !important;
            padding: 8px !important;
            border: 1px solid #9fc5cb !important;
            border-radius: 0 !important;
            background: #fff !important;
            box-shadow: none !important;
        }

        #dashboard-inventory-chart-svg {
            width: 100% !important;
            min-width: 0 !important;
            transform: none !important;
        }
    }

    .dashboard-dt-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 60, 120, 0.1) !important;
        margin-bottom: 18px;
    }

    .dashboard-dt-yellow-border {
        border: 2px solid #ffe566 !important;
        box-shadow:
            0 0 0 1px #fffbea,
            0 0 12px rgba(255, 214, 0, 0.35),
            0 8px 24px rgba(255, 193, 7, 0.18) !important;
        background: linear-gradient(180deg, #fffef8 0%, #ffffff 100%);
    }

    .dashboard-dt-yellow-border .dashboard-dt-wrap {
        border: 1px solid #fff0a8;
        border-radius: 10px;
        background: #fffef5;
        padding: 4px;
    }

    .dashboard-dt-yellow-border .dashboard-dt-table {
        border: 1px solid #ffe999;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }

    .dashboard-dt-yellow-border .dashboard-dt-table thead th {
        border-bottom: 2px solid #ffe566 !important;
    }

    .dashboard-dt-yellow-border .dashboard-dt-table tbody td {
        border-top: 1px solid #fff4c2 !important;
    }

    .dashboard-dt-yellow-border .dashboard-dt-card-header {
        border-bottom: 2px solid #ffe566 !important;
    }

    .dashboard-dt-card-header {
        color: #fff;
        border-bottom: none;
        padding: 14px 20px;
    }

    .dashboard-dt-card-header .card-title {
        color: #fff;
        font-weight: 700;
        letter-spacing: 0.4px;
        font-size: 1.05rem;
    }

    .dashboard-dt-theme-green-card .dashboard-dt-card-header {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 55%, #155724 100%);
    }

    .dashboard-dt-theme-purple-card .dashboard-dt-card-header {
        background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 55%, #432681 100%);
    }

    .dashboard-dt-theme-blue-card .dashboard-dt-card-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 55%, #004085 100%);
    }

    .dashboard-dt-theme-green-card .dashboard-dt-table thead th {
        border-bottom-color: #28a745 !important;
    }

    .dashboard-dt-theme-green-card .dashboard-dt-table tbody tr:hover {
        box-shadow: inset 3px 0 0 #28a745;
    }

    .dashboard-dt-theme-purple-card .dashboard-dt-table thead th {
        border-bottom-color: #6f42c1 !important;
    }

    .dashboard-dt-theme-purple-card .dashboard-dt-table tbody tr:hover {
        box-shadow: inset 3px 0 0 #6f42c1;
    }

    .dashboard-dt-theme-blue-card .dashboard-dt-table thead th {
        border-bottom-color: #007bff !important;
    }

    .dashboard-dt-theme-blue-card .dashboard-dt-table tbody tr:hover {
        box-shadow: inset 3px 0 0 #007bff;
    }

    .dashboard-dt-title-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        margin-right: 10px;
        background: rgba(255, 255, 255, 0.18);
        border-radius: 8px;
        vertical-align: middle;
    }

    .dashboard-dt-card-body {
        padding: 18px 20px 14px;
        background: #fafbfd;
    }

    .dashboard-dt-wrap {
        width: 100%;
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e3eaf3;
        padding: 12px;
    }

    .dashboard-dt-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .dashboard-dt-table thead th {
        background: linear-gradient(180deg, #f0f4f8 0%, #e2e8f0 100%);
        color: #1e3a5f;
        font-weight: 700;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        vertical-align: middle;
        white-space: nowrap;
        border-bottom: 2px solid #007bff !important;
        padding: 12px 14px !important;
    }

    .dashboard-dt-table tbody td {
        vertical-align: middle;
        padding: 11px 14px !important;
        border-top: 1px solid #edf2f7;
        font-size: 0.92rem;
    }

    .dashboard-dt-table tbody tr {
        transition: background-color 0.18s ease, box-shadow 0.18s ease;
    }

    .dashboard-dt-table tbody tr:hover {
        background-color: #f0f7ff !important;
    }

    .dashboard-dt-row-current {
        background: linear-gradient(90deg, #e3f2fd 0%, #f8fbff 100%) !important;
        box-shadow: inset 4px 0 0 #17a2b8;
    }

    .dashboard-dt-row-current:hover {
        background: linear-gradient(90deg, #d6ebfa 0%, #eef6ff 100%) !important;
    }

    .dashboard-dt-no-index {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 28px;
        background: #e9ecef;
        color: #495057;
        font-weight: 700;
        border-radius: 50%;
        font-size: 0.82rem;
    }

    .dashboard-dt-row-current .dashboard-dt-no-index {
        background: #17a2b8;
        color: #fff;
    }

    .dashboard-dt-year-badge {
        display: inline-block;
        padding: 4px 12px;
        background: #e8f0fe;
        color: #1a56db;
        font-weight: 700;
        border-radius: 20px;
        font-size: 0.88rem;
    }

    .dashboard-dt-bulan-cell {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .dashboard-dt-bulan-nama {
        font-weight: 700;
        color: #212529;
        font-size: 0.95rem;
    }

    .dashboard-dt-bulan-num {
        display: inline-block;
        padding: 2px 8px;
        background: #f1f3f5;
        color: #6c757d;
        border-radius: 4px;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .dashboard-dt-badge-current {
        background: #17a2b8;
        color: #fff;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 4px 10px;
    }

    .dashboard-dt-actions {
        white-space: nowrap;
    }

    .dashboard-dt-actions-triple {
        min-width: 300px;
    }

    #example_labarugi .dashboard-dt-actions-triple {
        min-width: 360px;
        white-space: normal;
    }

    .dashboard-dt-cetak-group {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 4px;
        width: 100%;
        margin-top: 4px;
    }

    .dashboard-dt-cetak-group .btn {
        min-width: 0;
        flex: 1 1 100%;
        max-width: 100%;
    }

    @media (min-width: 576px) {
        .dashboard-dt-cetak-group .btn {
            flex: 1 1 calc(50% - 4px);
            max-width: calc(50% - 4px);
        }

        .dashboard-dt-cetak-group .dashboard-dt-btn-cetak-main {
            flex: 1 1 100%;
            max-width: 100%;
        }
    }

    .dashboard-dt-actions-triple .btn-dt-update,
    .dashboard-dt-actions-triple .btn-dt-publish,
    .dashboard-dt-actions-triple .btn-dt-cancel-publish,
    .dashboard-dt-actions-triple .btn-dt-cetak {
        min-width: 88px;
    }

    .dashboard-dt-btn-cetak-off {
        opacity: 0.42;
        filter: grayscale(0.35);
        cursor: not-allowed;
        pointer-events: none;
    }

    .dashboard-dt-btn-cetak-placeholder {
        border: none;
    }

    .dashboard-dt-actions .btn {
        min-width: 92px;
        margin: 2px 3px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.82rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .dashboard-dt-actions .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .btn-dt-update {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        border: none;
        color: #212529;
    }

    .btn-dt-update:hover {
        background: linear-gradient(135deg, #ffcd39 0%, #ffc107 100%);
        color: #212529;
    }

    .btn-dt-cetak {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        border: none;
        color: #fff;
    }

    .btn-dt-cetak:hover {
        background: linear-gradient(135deg, #34ce57 0%, #28a745 100%);
        color: #fff;
    }

    .btn-dt-cetak-rinci {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        color: #fff;
    }

    .btn-dt-cetak-rinci:hover {
        background: linear-gradient(135deg, #1fc8e3 0%, #17a2b8 100%);
        color: #fff;
    }

    .btn-dt-cetak-sederhana {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        color: #fff;
    }

    .btn-dt-cetak-sederhana:hover {
        background: linear-gradient(135deg, #3395ff 0%, #007bff 100%);
        color: #fff;
    }

    .btn-dt-view {
        background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);
        border: none;
        color: #fff;
    }

    .btn-dt-view:hover {
        background: linear-gradient(135deg, #8556d3 0%, #6f42c1 100%);
        color: #fff;
    }

    .btn-dt-publish {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        color: #fff;
    }

    .btn-dt-publish:hover {
        background: linear-gradient(135deg, #1fc8e3 0%, #17a2b8 100%);
        color: #fff;
    }

    .btn-dt-cancel-publish {
        background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
        border: none;
        color: #fff;
    }

    .btn-dt-cancel-publish:hover {
        background: linear-gradient(135deg, #e4606d 0%, #dc3545 100%);
        color: #fff;
    }

    .dashboard-dt-no-action {
        color: #adb5bd;
        font-size: 1.1rem;
    }

    .dt-col-no { width: 56px; }
    .dt-col-tahun { width: 90px; }
    .dt-col-action { min-width: 320px; }

    .dashboard-dt-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-start;
        gap: 12px 20px;
        margin-bottom: 14px;
        padding: 10px 14px;
        background: linear-gradient(180deg, #f8fafc 0%, #eef3f9 100%);
        border: 1px solid #d8e2ef;
        border-radius: 8px;
    }

    .dashboard-dt-toolbar .dataTables_length,
    .dashboard-dt-toolbar .dataTables_filter,
    .dashboard-dt-toolbar .dataTables_paginate {
        float: none !important;
        text-align: left !important;
        margin: 0 !important;
    }

    .dashboard-dt-toolbar .dataTables_length select {
        border-radius: 6px;
        border-color: #ced4da;
        padding: 3px 8px;
    }

    .dashboard-dt-toolbar .dataTables_filter input {
        min-width: 200px;
        margin-left: 6px;
        border-radius: 20px;
        border: 1px solid #ced4da;
        padding: 5px 14px;
    }

    .dashboard-dt-toolbar .dataTables_filter input:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.15rem rgba(0, 123, 255, 0.2);
        outline: none;
    }

    .dashboard-dt-toolbar .paginate_button {
        border-radius: 6px !important;
        margin: 0 2px;
    }

    .dashboard-dt-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        margin-top: 12px;
        padding-top: 8px;
        border-top: 1px solid #e9ecef;
        color: #6c757d;
        font-size: 0.88rem;
    }

    .dashboard-dt-footer .dataTables_info {
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    div.dataTables_wrapper div.dataTables_scrollHead table.dataTable {
        margin-bottom: 0 !important;
    }

    div.dataTables_scrollBody {
        border-bottom: 1px solid #e3eaf3 !important;
    }

    @media (max-width: <?php echo mobile_view_max_width(); ?>) {
        body.dashboard-page {
            background: #f1f5fb;
        }

        body.dashboard-page .content-wrapper {
            background:
                radial-gradient(circle at 90% 2%, rgba(200, 223, 255, 0.45), transparent 26rem),
                linear-gradient(180deg, #f5f8fd 0%, #eef3fa 100%);
        }

        body.dashboard-page section.content {
            padding: 12px 10px 24px;
        }

        body.dashboard-page section.content > .row {
            margin-right: 0;
            margin-left: 0;
        }

        body.dashboard-page section.content > .row > .col-xs-12 {
            width: 100%;
            min-width: 0;
            padding-right: 0;
            padding-left: 0;
        }

        body.dashboard-page .dashboard-inventory-chart {
            width: 100%;
            max-width: none;
            margin: 0 auto 16px;
            padding: 16px 13px 12px;
            border-radius: 18px;
            box-shadow: 0 12px 28px rgba(28, 86, 101, 0.13);
        }

        body.dashboard-page .dashboard-inventory-chart-header {
            gap: 10px;
        }

        body.dashboard-page .dashboard-inventory-chart-header h4 {
            font-size: 19px;
            line-height: 1.35;
        }

        body.dashboard-page .dashboard-inventory-chart-header p {
            font-size: 13px;
            line-height: 1.5;
        }

        body.dashboard-page .dashboard-inventory-chart-filters {
            display: grid;
            width: 100%;
            grid-template-columns: auto minmax(0, 1fr);
            align-items: center;
            gap: 8px 10px;
        }

        body.dashboard-page .dashboard-inventory-chart-filters label {
            font-size: 13px;
        }

        body.dashboard-page .dashboard-inventory-chart-filters select,
        body.dashboard-page #dashboard-chart-year {
            width: 100%;
            min-width: 0;
            height: 42px;
            font-size: 15px !important;
        }

        body.dashboard-page #dashboard-chart-refresh {
            grid-column: 1 / -1;
            width: 100%;
            height: 42px;
            font-size: 14px;
        }

        body.dashboard-page .dashboard-inventory-chart-actions {
            grid-column: 1 / -1;
            justify-content: stretch;
            gap: 8px;
        }

        body.dashboard-page .dashboard-inventory-chart-actions .btn {
            flex: 1 1 0;
            height: 40px;
            padding: 7px 8px;
            font-size: 13px;
        }

        body.dashboard-page .dashboard-inventory-chart-status {
            font-size: 13px;
            line-height: 1.45;
        }

        body.dashboard-page .dashboard-inventory-chart-stage {
            padding: 8px;
            border-radius: 12px;
        }

        body.dashboard-page #dashboard-inventory-chart-svg {
            width: 820px;
            min-width: 820px;
        }

        body.dashboard-page .dashboard-inventory-chart-footnote {
            font-size: 11px;
            line-height: 1.5;
        }

        body.dashboard-page .dashboard-dt-card {
            margin-bottom: 14px;
            border-radius: 15px;
            box-shadow: 0 8px 22px rgba(24, 55, 96, 0.1) !important;
        }

        body.dashboard-page .dashboard-dt-card-header {
            padding: 13px 14px;
        }

        body.dashboard-page .dashboard-dt-card-header .card-title {
            font-size: 0.95rem;
        }

        body.dashboard-page .dashboard-dt-card-body {
            padding: 10px;
        }

        body.dashboard-page .dashboard-dt-wrap {
            padding: 7px;
            border-radius: 9px;
        }

        body.dashboard-page .dashboard-dt-toolbar {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 9px;
            margin-bottom: 10px;
            padding: 10px;
        }

        body.dashboard-page .dashboard-dt-toolbar .dataTables_length,
        body.dashboard-page .dashboard-dt-toolbar .dataTables_filter,
        body.dashboard-page .dashboard-dt-toolbar .dataTables_paginate {
            width: 100%;
            min-width: 0;
            text-align: left !important;
        }

        body.dashboard-page .dashboard-dt-toolbar .dataTables_length select {
            max-width: 100%;
        }

        body.dashboard-page .dashboard-dt-toolbar .dataTables_filter label {
            display: block;
            margin: 0;
        }

        body.dashboard-page .dashboard-dt-toolbar .dataTables_filter input {
            display: block;
            width: 100%;
            min-width: 0;
            margin: 5px 0 0;
        }

        body.dashboard-page .dashboard-dt-toolbar .dataTables_paginate {
            overflow-x: auto;
            white-space: nowrap;
        }

        body.dashboard-page .dashboard-dt-toolbar .pagination {
            flex-wrap: nowrap;
            margin: 0;
        }

        body.dashboard-page .dashboard-dt-card .dataTables_scrollBody {
            height: auto !important;
            max-height: 42vh !important;
        }

        body.dashboard-page .dashboard-dt-table thead th {
            padding: 10px 9px !important;
            font-size: 0.74rem;
        }

        body.dashboard-page .dashboard-dt-table tbody td {
            padding: 9px !important;
            font-size: 0.83rem;
        }

        body.dashboard-page .dashboard-dt-actions-triple {
            min-width: 250px !important;
        }

        body.dashboard-page .dashboard-dt-actions .btn {
            min-width: 76px;
            margin: 2px;
            font-size: 0.76rem;
        }

        body.dashboard-page .dashboard-dt-footer {
            gap: 6px;
            font-size: 0.78rem;
        }

        body.dashboard-page .main-footer {
            padding: 14px 12px;
            font-size: 12px;
        }
    }
</style>
