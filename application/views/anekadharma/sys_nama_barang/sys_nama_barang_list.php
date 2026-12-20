<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fa fa-barcode mr-2"></i>Data Kode Barang</h3>
                    </div>
                    <div class="card-body">
                        <div id="kode-barang-loading" class="text-center py-4 text-muted">
                            <i class="fa fa-spinner fa-spin fa-2x"></i>
                            <div class="mt-2">Memuat daftar kode barang...</div>
                        </div>
                        <div class="pembelian-list-table-hint d-md-none">
                            <i class="fa fa-arrows-alt-h" aria-hidden="true"></i>
                            Geser tabel ke samping untuk melihat barcode dan QR Code.
                        </div>
                        <table id="tbl-kode-barang" class="display nowrap" style="width:100%; display:none;">
                            <thead>
                                <tr>
                                    <th class="text-center">Nomor</th>
                                    <th class="text-center">Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Satuan</th>
                                    <th class="text-center">Kode Barcode</th>
                                    <th class="text-center">QR Code</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="modal-detail-kode-barang" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-barcode mr-2"></i>Detail Barang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="kode-barang-detail-row-key">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nama Barang</label>
                        <input type="text" id="kode-barang-detail-nama" class="form-control" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Satuan</label>
                        <input type="text" id="kode-barang-detail-satuan" class="form-control" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Kode</label>
                        <input type="text" id="kode-barang-detail-kode" class="form-control" maxlength="128" autocomplete="off">
                    </div>
                </div>
                <div class="row" id="kode-barang-detail-preview-row" style="display:none;">
                    <div class="col-md-6 text-center">
                        <label>Barcode</label>
                        <div id="kode-barang-detail-barcode" class="border rounded p-2 bg-white"></div>
                    </div>
                    <div class="col-md-6 text-center">
                        <label>QR Code</label>
                        <div id="kode-barang-detail-qrcode" class="border rounded p-2 bg-white"></div>
                    </div>
                </div>
                <hr>
                <div class="pembelian-scan-card">
                    <label for="kode-barang-detail-kode-scan" class="mb-2 font-weight-bold">
                        <i class="fa fa-barcode mr-1"></i> Scan Barcode / QR Code
                    </label>
                    <div class="input-group">
                        <input type="text" id="kode-barang-detail-kode-scan" class="form-control" placeholder="Pindai atau ketik kode barang" autocomplete="off" maxlength="128">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" id="kode-barang-scan-cari">Cari</button>
                            <button type="button" class="btn btn-outline-primary" id="kode-barang-start-camera"><i class="fa fa-camera mr-1"></i> Kamera</button>
                        </div>
                    </div>
                    <small id="kode-barang-camera-status" class="form-text text-muted" aria-live="polite">Arahkan kamera ke kode atau masukkan kode barang.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success" id="kode-barang-save"><i class="fa fa-save mr-1"></i>Update Kode</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade pembelian-camera-modal" id="kode-barang-camera-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Scan Barcode / QR Code</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup kamera"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label for="kode-barang-camera-facing" class="small mb-1">Sumber kamera</label>
                    <select id="kode-barang-camera-facing" class="form-control form-control-sm">
                        <option value="environment" selected>Kamera belakang</option>
                        <option value="user">Kamera depan</option>
                    </select>
                </div>
                <small id="kode-barang-camera-modal-status" class="form-text text-muted">Arahkan kamera ke kode atau masukkan kode barang.</small>
                <div id="kode-barang-camera-panel" class="pembelian-camera-panel" style="display:none;">
                    <div class="pembelian-camera-toolbar">
                        <span class="pembelian-camera-instruction">Posisikan barcode atau QR di dalam kotak</span>
                        <button type="button" class="btn btn-sm btn-light" id="kode-barang-stop-camera">Tutup kamera</button>
                    </div>
                    <div class="pembelian-camera-viewport">
                        <video id="kode-barang-camera-video" autoplay muted playsinline></video>
                        <div class="pembelian-camera-guide" aria-hidden="true"></div>
                        <div class="pembelian-camera-guide-text" aria-hidden="true">Silahkan scan barcode atau QR code di dalam kotak kuning</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-preview-kode-barang" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="preview-kode-barang-title">Preview Kode</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body text-center bg-light">
                <img id="preview-kode-barang-image" alt="Preview kode" style="max-width:100%; max-height:70vh;">
            </div>
        </div>
    </div>
</div>

<style>
#tbl-kode-barang img.kode-barang-thumb { width:92px; max-height:58px; object-fit:contain; cursor:zoom-in; }
#tbl-kode-barang td { vertical-align:middle !important; }
#tbl-kode-barang th, #tbl-kode-barang td { white-space:nowrap; }
#kode-barang-detail-barcode img, #kode-barang-detail-qrcode img { display:block; max-width:100%; max-height:160px; margin:0 auto; }
#kode-barang-detail-barcode .btn, #kode-barang-detail-qrcode .btn { min-width:150px; }
.pembelian-scan-card { padding:1rem; border:1px solid #dbe5f0; border-radius:.85rem; background:#f8fbff; }
.pembelian-camera-modal .modal-dialog { max-width:760px; }
.pembelian-camera-toolbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:.5rem; }
.pembelian-camera-viewport { position:relative; height:320px; max-height:50vh; background:#111; overflow:hidden; }
.pembelian-camera-viewport video { width:100%; height:100%; object-fit:cover; }
.pembelian-camera-guide { position:absolute; left:15%; right:15%; top:18%; bottom:18%; border:3px solid #ffc107; border-radius:8px; pointer-events:none; }
.pembelian-camera-guide-text { position:absolute; left:10%; right:10%; bottom:8%; color:#ffc107; text-align:center; font-weight:bold; text-shadow:0 1px 3px #000; }
@media (max-width:767.98px) {
 #tbl-kode-barang { min-width:680px; }
 #tbl-kode-barang th, #tbl-kode-barang td { padding:4px 6px !important; font-size:11px; }
 #tbl-kode-barang img.kode-barang-thumb { width:72px; max-height:44px; }
 .pembelian-camera-viewport { height:250px; }
 #kode-barang-camera-modal .modal-dialog {
  display:flex;
  align-items:center;
  justify-content:center;
  height:calc(100vh - 88px);
  height:calc(100dvh - 88px);
  max-height:calc(100vh - 88px);
  max-height:calc(100dvh - 88px);
  min-height:0;
  margin:8px auto 72px;
 }
 #kode-barang-camera-modal .modal-dialog::before { display:none; content:none; }
 #kode-barang-camera-modal .modal-content {
  max-height:100%;
  overflow:hidden;
 }
 #kode-barang-camera-modal .modal-body {
  min-height:0;
  overflow-y:auto;
  overscroll-behavior:contain;
  -webkit-overflow-scrolling:touch;
 }
 #modal-detail-kode-barang .modal-dialog {
  height:calc(100vh - 88px - env(safe-area-inset-bottom, 0px));
  height:calc(100dvh - 88px - env(safe-area-inset-bottom, 0px));
  max-height:calc(100vh - 88px - env(safe-area-inset-bottom, 0px));
  max-height:calc(100dvh - 88px - env(safe-area-inset-bottom, 0px));
  min-height:0;
  display:flex;
  align-items:stretch;
  margin:8px auto 72px;
 }
 #modal-detail-kode-barang .modal-dialog::before { display:none; content:none; }
 #modal-detail-kode-barang .modal-content {
  height:100%;
  max-height:100%;
  min-height:0;
  overflow:hidden;
 }
 #modal-detail-kode-barang .modal-body {
  min-height:0;
  overflow-y:auto;
  overscroll-behavior:contain;
  -webkit-overflow-scrolling:touch;
  padding-bottom:1rem;
 }
 #modal-detail-kode-barang .modal-footer {
  flex:0 0 auto;
  padding-bottom:calc(1rem + 48px + env(safe-area-inset-bottom, 0px));
 }
}
</style>

<script>
(function() {
 var $=window.jQuery;
 if(!$) return;
 var listUrl=<?php echo json_encode(site_url('Tbl_pembelian/daftar_kode_barang_ajax')); ?>;
 var updateUrl=<?php echo json_encode(site_url('Tbl_pembelian/update_kode_barang_list_ajax')); ?>;
 var previewUrl=<?php echo json_encode(site_url('Tbl_pembelian/barcode_barang_preview_ajax')); ?>;
 var kodeTable=null, kodeLoaded=false, previewMap={}, zxingPromise=null, zxingReader=null, zxingControls=null, cameraScanStatusTimer=null, detailPreviewRequestId=0;
 function escapeHtml(v){return $('<div>').text(v==null?'':String(v)).html();}
 function rowKey(n,s){return String(n||'')+'\u0001'+String(s||'');}
 function svgDataUrl(v){return 'data:image/svg+xml;base64,'+v;}
 function preview(row){
  if(!row.kode_barang) return Promise.resolve(null);
  var key=row.kode_barang+'|'+row.nama_barang;
  if(previewMap[key]) return Promise.resolve(previewMap[key]);
  return $.ajax({url:previewUrl,type:'POST',dataType:'json',headers:{'X-Requested-With':'XMLHttpRequest'},data:{kode_barang:row.kode_barang,nama_barang:row.nama_barang}}).then(function(r){if(r&&r.success){previewMap[key]=r;return r;}return null;});
 }
 function loadTable(){
  if(kodeLoaded) return;
  kodeLoaded=true;
  $.ajax({url:listUrl,type:'POST',dataType:'json',headers:{'X-Requested-With':'XMLHttpRequest'}}).done(function(r){
   if(!r||!r.success){kodeLoaded=false;$('#kode-barang-loading').html('<span class="text-danger">'+escapeHtml(r&&r.message?r.message:'Daftar gagal dimuat.')+'</span>');return;}
   var body=$('#tbl-kode-barang tbody').empty();
   (r.data||[]).forEach(function(row){
    var key=rowKey(row.nama_barang,row.satuan);
    var barcode=row.kode_barang?'<img class="kode-barang-thumb kode-barang-barcode" data-kind="barcode" alt="Barcode">':'<span class="text-muted">-</span>';
    var qr=row.kode_barang?'<img class="kode-barang-thumb kode-barang-qrcode" data-kind="qrcode" alt="QR Code">':'<span class="text-muted">-</span>';
    body.append('<tr data-row-key="'+escapeHtml(key)+'"><td class="text-center">'+row.nomor+'</td><td class="text-center"><div>'+escapeHtml(row.kode_barang||'')+'</div><button type="button" class="btn '+(row.kode_barang?'btn-success':'btn-danger')+' btn-sm kode-barang-edit mt-1" data-nama="'+escapeHtml(row.nama_barang)+'" data-satuan="'+escapeHtml(row.satuan)+'" data-kode="'+escapeHtml(row.kode_barang||'')+'">'+(row.kode_barang?'Ubah':'Setting Kode')+'</button></td><td>'+escapeHtml(row.nama_barang)+'</td><td>'+escapeHtml(row.satuan)+'</td><td class="text-center">'+barcode+'</td><td class="text-center">'+qr+'</td></tr>');
   });
   $('#kode-barang-loading').hide();
   $('#tbl-kode-barang').show();
   if(!$.fn.DataTable||$.fn.DataTable.isDataTable('#tbl-kode-barang')) return;
   kodeTable=$('#tbl-kode-barang').DataTable({pageLength:25,lengthMenu:[10,25,50,100],order:[[0,'asc']],scrollX:true,scrollY:false,autoWidth:false,language:{search:'Cari:',lengthMenu:'Tampilkan _MENU_ data',info:'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',infoEmpty:'Tidak ada data',zeroRecords:'Data tidak ditemukan',paginate:{first:'Pertama',last:'Terakhir',next:'Selanjutnya',previous:'Sebelumnya'}}});
   $('#tbl-kode-barang tbody tr').each(function(){
    var tr=$(this),nama=tr.find('.kode-barang-edit').attr('data-nama')||'',satuan=tr.find('.kode-barang-edit').attr('data-satuan')||'',kode=tr.find('.kode-barang-edit').attr('data-kode')||'';
    if(!kode)return;
    preview({nama_barang:nama,satuan:satuan,kode_barang:kode}).then(function(p){if(p){tr.find('.kode-barang-barcode').attr('src',svgDataUrl(p.barcode_svg));tr.find('.kode-barang-qrcode').attr('src',svgDataUrl(p.qrcode_svg));}});
   });
  }).fail(function(xhr){kodeLoaded=false;var m=xhr.responseJSON&&xhr.responseJSON.message?xhr.responseJSON.message:'Daftar kode barang gagal dimuat.';$('#kode-barang-loading').html('<span class="text-danger">'+escapeHtml(m)+'</span>').show();$('#tbl-kode-barang').hide();});
 }
 function detailPreview(){
  var nama=$.trim($('#kode-barang-detail-nama').val()),kode=$.trim($('#kode-barang-detail-kode').val());
  var requestId=++detailPreviewRequestId;
  var $row=$('#kode-barang-detail-preview-row');
  var $barcode=$('#kode-barang-detail-barcode');
  var $qrcode=$('#kode-barang-detail-qrcode');
  if(!kode){$row.hide();$barcode.empty();$qrcode.empty();return;}
  $row.show();
  $barcode.html('<i class="fa fa-spinner fa-spin" aria-label="Memuat barcode"></i>').show();
  $qrcode.html('<i class="fa fa-spinner fa-spin" aria-label="Memuat QR Code"></i>').show();
  $.ajax({url:previewUrl,type:'POST',dataType:'json',headers:{'X-Requested-With':'XMLHttpRequest'},data:{kode_barang:kode,nama_barang:nama}})
   .done(function(r){
    if(requestId!==detailPreviewRequestId)return;
    if(!r||!r.success||!r.barcode_svg||!r.qrcode_svg){
     var message=escapeHtml(r&&r.message?r.message:'Barcode dan QR Code tidak dapat dibuat.');
     $barcode.html('<span class="text-danger">'+message+'</span>');
     $qrcode.html('<span class="text-danger">'+message+'</span>');
     return;
    }
    renderDetailCodePreview($barcode,'barcode',r.barcode_svg,kode);
    renderDetailCodePreview($qrcode,'qrcode',r.qrcode_svg,kode);
   })
   .fail(function(){
    if(requestId!==detailPreviewRequestId)return;
    $barcode.html('<span class="text-danger">Barcode gagal dimuat.</span>');
    $qrcode.html('<span class="text-danger">QR Code gagal dimuat.</span>');
   });
 }
 function safeFilenamePart(value){
  return String(value||'kode-barang').replace(/[^a-zA-Z0-9._-]+/g,'-').replace(/^-+|-+$/g,'')||'kode-barang';
 }
 function renderDetailCodePreview($container,kind,base64,kode){
  var label=kind==='barcode'?'Barcode':'QR Code';
  var image=$('<img>').addClass('kode-detail-preview').attr({
   'data-kind':kind,
   src:svgDataUrl(base64),
   alt:label+' untuk kode '+kode
  });
  var download=$('<a>').addClass('btn btn-sm btn-outline-primary mt-2').attr({
   href:svgDataUrl(base64),
   download:kind+'-'+safeFilenamePart(kode)+'.svg'
  }).append($('<i>').addClass('fa fa-download mr-1')).append(document.createTextNode('Unduh '+label+' SVG'));
  $container.empty().append(image).append('<br>').append(download).show();
 }
 function stopCamera(){
  if(cameraScanStatusTimer){window.clearTimeout(cameraScanStatusTimer);cameraScanStatusTimer=null;}
  if(zxingControls&&zxingControls.stop){try{zxingControls.stop();}catch(e){}}
  zxingControls=null;
  var video=document.getElementById('kode-barang-camera-video');
  if(video&&video.srcObject&&typeof video.srcObject.getTracks==='function'){
   video.srcObject.getTracks().forEach(function(track){track.stop();});
  }
  if(video){video.pause();video.srcObject=null;}
  $('#kode-barang-camera-panel').hide();
 }
 function loadZXing(){
  if(window.ZXingBrowser&&window.ZXingBrowser.BrowserMultiFormatReader)return Promise.resolve();
  if(zxingPromise)return zxingPromise;
  zxingPromise=new Promise(function(resolve,reject){var s=document.createElement('script');var local=<?php echo json_encode(base_url('assets/offline-vendor/zxing/0.1.5/zxing-browser.min.js')); ?>;var cdn='https://cdn.jsdelivr.net/npm/@zxing/browser@0.1.5/umd/zxing-browser.min.js';s.src=local;s.onload=function(){window.ZXingBrowser?resolve():reject(new Error('ZXing tidak tersedia'));};s.onerror=function(){var f=document.createElement('script');f.src=cdn;f.onload=function(){window.ZXingBrowser?resolve():reject(new Error('ZXing tidak tersedia'));};f.onerror=function(){reject(new Error('Library kamera gagal dimuat'));};document.head.appendChild(f);};document.head.appendChild(s);});
  return zxingPromise;
 }
 function startCamera(){
  if(typeof window.primeBarcodeScanAudio==='function')window.primeBarcodeScanAudio();
  stopCamera();
  $('#kode-barang-camera-modal').modal('show');
  $('#kode-barang-camera-modal-status').text('Meminta izin akses kamera...');
  var cameraStream=null,cameraTorchEnabled=false;
  var facing=$('#kode-barang-camera-facing').val()||'environment';
  window.requestBarcodeCameraStream(facing).then(function(stream){
   cameraStream=stream;
   $('#kode-barang-camera-modal-status').text('Izin kamera diberikan. Menyiapkan pemindai...');
   return window.enableBarcodeCameraTorch(cameraStream).then(function(torchResult){
    cameraTorchEnabled=torchResult.enabled;
    return loadZXing();
   });
  }).then(function(){
   zxingReader=new window.ZXingBrowser.BrowserMultiFormatReader(undefined,{
    delayBetweenScanAttempts:120,
    delayBetweenScanSuccess:120
   });
   $('#kode-barang-camera-panel').show();
   return zxingReader.decodeFromStream(cameraStream,document.getElementById('kode-barang-camera-video'),function(result){
    if(result){
     var code=$.trim(result.getText());
     if(code){
      $('#kode-barang-camera-modal-status').text('Kode berhasil dipindai.');
      if(typeof window.playBarcodeScanBeep==='function')window.playBarcodeScanBeep();
      $('#kode-barang-detail-kode').val(code);
      $('#kode-barang-detail-kode-scan').val(code);
      stopCamera();
      $('#kode-barang-camera-modal').modal('hide');
      detailPreview();
     }
    }
   });
  }).then(function(controls){
   zxingControls=controls;
   $('#kode-barang-camera-modal-status').text(cameraTorchEnabled
    ? 'Kamera aktif, lampu flash menyala. Arahkan barcode atau QR Code ke kotak kuning.'
    : 'Kamera aktif. Flash tidak didukung atau tidak dapat dinyalakan; arahkan barcode atau QR Code ke kotak kuning.');
   cameraScanStatusTimer=window.setTimeout(function(){
    if(zxingControls&&$('#kode-barang-camera-modal').hasClass('show')){
     $('#kode-barang-camera-modal-status').text('Kamera aktif, kode belum terbaca. Pastikan kode fokus, cukup terang, dan berada di dalam kotak.');
    }
   },4000);
  }).catch(function(error){
   if(cameraScanStatusTimer){window.clearTimeout(cameraScanStatusTimer);cameraScanStatusTimer=null;}
   window.stopBarcodeCameraStream(cameraStream);
   $('#kode-barang-camera-modal-status').text(error.message||'Kamera tidak dapat digunakan.');
   $('#kode-barang-camera-panel').hide();
  });
 }
 $(document).on('click','.kode-barang-edit',function(){
  var b=$(this);$('#kode-barang-detail-nama').val(b.attr('data-nama'));$('#kode-barang-detail-satuan').val(b.attr('data-satuan'));$('#kode-barang-detail-kode').val(b.attr('data-kode'));$('#kode-barang-detail-kode-scan').val(b.attr('data-kode'));$('#kode-barang-detail-row-key').val(rowKey(b.attr('data-nama'),b.attr('data-satuan')));$('#modal-detail-kode-barang').modal('show');detailPreview();
 });
 $('#kode-barang-detail-kode').on('input',function(){clearTimeout(window.__kodePreviewTimer);window.__kodePreviewTimer=setTimeout(detailPreview,350);});
 $('#kode-barang-detail-kode-scan').on('input',function(){ $('#kode-barang-detail-kode').val($.trim($(this).val())); }).on('keydown',function(e){if(e.key==='Enter'){e.preventDefault();$('#kode-barang-scan-cari').trigger('click');}});
 $('#kode-barang-scan-cari').on('click',function(){var c=$.trim($('#kode-barang-detail-kode-scan').val());if(!c){$('#kode-barang-camera-status').text('Masukkan atau scan kode barang terlebih dahulu.');return;}$('#kode-barang-detail-kode').val(c);detailPreview();});
 $('#kode-barang-start-camera').on('click',startCamera);
 $('#kode-barang-stop-camera').on('click',function(){stopCamera();$('#kode-barang-camera-modal').modal('hide');});
 function restoreDetailModalScroll(){
  if($('#modal-detail-kode-barang').hasClass('show'))$('body').addClass('modal-open');
 }
 $('#kode-barang-camera-modal').on('hidden.bs.modal',function(){stopCamera();restoreDetailModalScroll();});
 $('#modal-preview-kode-barang').on('hidden.bs.modal',restoreDetailModalScroll);
 $('#kode-barang-camera-facing').on('change',function(){if($('#kode-barang-camera-modal').hasClass('show'))startCamera();});
 $(document).on('click','.kode-barang-barcode,.kode-barang-qrcode,.kode-detail-preview',function(){var i=$(this),src=i.attr('src')||'',base64=src.replace(/^.*base64,/,'');$('#preview-kode-barang-image').attr('src','data:image/svg+xml;base64,'+base64);$('#preview-kode-barang-title').text(i.attr('data-kind')==='barcode'?'Preview Barcode':'Preview QR Code');$('#modal-preview-kode-barang').modal('show');});
 $('#kode-barang-save').on('click',function(){
  var nama=$.trim($('#kode-barang-detail-nama').val()),satuan=$.trim($('#kode-barang-detail-satuan').val()),kode=$.trim($('#kode-barang-detail-kode').val()),btn=$(this);
  if(!kode){Swal.fire({icon:'warning',title:'Kode belum diisi',text:'Masukkan atau scan kode barang terlebih dahulu.'});return;}
  btn.prop('disabled',true);
  $.ajax({url:updateUrl,type:'POST',dataType:'json',headers:{'X-Requested-With':'XMLHttpRequest'},data:{nama_barang:nama,satuan:satuan,kode_barang:kode}}).done(function(r){if(!r||!r.success){Swal.fire({icon:'error',title:'Update gagal',text:r&&r.message?r.message:'Silakan coba lagi.'});return;}$('#modal-detail-kode-barang').modal('hide');Swal.fire({icon:'success',title:'Kode barang berhasil diupdate',timer:1000,showConfirmButton:false});setTimeout(function(){location.reload();},1000);}).fail(function(x){Swal.fire({icon:'error',title:'Update gagal',text:x.responseJSON&&x.responseJSON.message?x.responseJSON.message:'Kode barang gagal diperbarui.'});}).always(function(){btn.prop('disabled',false);});
 });
 loadTable();
})();
</script>
