</main>

<footer class="cms-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="cms-footer-title"><?php echo htmlspecialchars(isset($settings['company_name']) ? $settings['company_name'] : 'Informasi', ENT_QUOTES, 'UTF-8'); ?></h5>
                <p class="cms-footer-text"><?php echo htmlspecialchars(isset($settings['site_tagline']) ? $settings['site_tagline'] : '', ENT_QUOTES, 'UTF-8'); ?></p>
                <?php if (!empty($settings['contact_address'])): ?>
                    <p class="cms-footer-text mb-1"><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($settings['contact_address'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
                <?php if (!empty($settings['contact_phone'])): ?>
                    <p class="cms-footer-text mb-1"><i class="bi bi-telephone me-2"></i><?php echo htmlspecialchars($settings['contact_phone'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
                <?php if (!empty($settings['contact_email'])): ?>
                    <p class="cms-footer-text"><i class="bi bi-envelope me-2"></i><?php echo htmlspecialchars($settings['contact_email'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
            </div>
            <div class="col-lg-4">
                <h5 class="cms-footer-title">Navigasi</h5>
                <ul class="cms-footer-links list-unstyled">
                    <li><a href="<?php echo cms_public_url(); ?>">Beranda</a></li>
                    <li><a href="<?php echo cms_public_url('profil'); ?>">Company Profile</a></li>
                    <li><a href="<?php echo cms_public_url('berita'); ?>">Berita</a></li>
                    <li><a href="<?php echo cms_public_url('informasi'); ?>">Informasi Umum</a></li>
                    <li><a href="<?php echo cms_public_url('galeri'); ?>">Galeri</a></li>
                    <li><a href="<?php echo cms_public_url('media-sosial'); ?>">Video & Sosial</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5 class="cms-footer-title">Ikuti Kami</h5>
                <div class="cms-social-row">
                    <?php if (!empty($social_links)): ?>
                        <?php foreach ($social_links as $social): ?>
                            <span class="cms-inline-object">
                            <a href="<?php echo htmlspecialchars($social->url, ENT_QUOTES, 'UTF-8'); ?>" class="cms-social-btn" target="_blank" rel="noopener noreferrer" title="<?php echo htmlspecialchars($social->label ? $social->label : $social->platform, ENT_QUOTES, 'UTF-8'); ?>">
                                <i class="<?php echo htmlspecialchars($social->icon_class ? $social->icon_class : 'bi bi-link-45deg', ENT_QUOTES, 'UTF-8'); ?>"></i>
                            </a>
                            <?php echo cms_inline_edit_button('social', $social->id); ?>
                            </span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="cms-footer-text">Media sosial belum dikonfigurasi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="cms-footer-bottom text-center">
            <small>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(isset($settings['company_name']) ? $settings['company_name'] : 'Aneka Dharma', ENT_QUOTES, 'UTF-8'); ?>. Semua hak dilindungi.</small>
        </div>
    </div>
</footer>

<a href="#" class="cms-back-top" id="cmsBackTop" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></a>

<div class="modal fade" id="cmsVideoModal" tabindex="-1" aria-labelledby="cmsVideoModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white" id="cmsVideoModalTitle">Video YouTube</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe src="" title="Pemutar video YouTube" allow="autoplay; encrypted-media; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (cms_can_edit_publication()): ?>
<div class="modal fade" id="cmsInlineEditor" tabindex="-1" aria-labelledby="cmsInlineEditorTitle" aria-hidden="true"
     data-item-url="<?php echo htmlspecialchars(site_url('publikasi/editor/item'), ENT_QUOTES, 'UTF-8'); ?>"
     data-save-url="<?php echo htmlspecialchars(site_url('publikasi/editor/save'), ENT_QUOTES, 'UTF-8'); ?>"
     data-delete-url="<?php echo htmlspecialchars(site_url('publikasi/editor/delete'), ENT_QUOTES, 'UTF-8'); ?>"
     data-upload-url="<?php echo htmlspecialchars(cms_upload_url(), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable cms-inline-editor-dialog">
        <div class="modal-content">
            <form id="cmsInlineEditorForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="cmsInlineEditorTitle">Ubah konten</h5>
                        <div class="small text-muted">Perubahan akan langsung diterapkan pada halaman publikasi.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="d-none mb-3" id="cmsInlineEditorProgress">
                        <div class="d-flex justify-content-between small mb-1">
                            <span id="cmsInlineEditorProgressLabel">Menyiapkan penyimpanan...</span>
                            <span id="cmsInlineEditorProgressPercent">0%</span>
                        </div>
                        <div class="progress" role="progressbar" aria-label="Progres penyimpanan" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" id="cmsInlineEditorProgressBar" style="width: 0%" aria-valuenow="0"></div>
                        </div>
                    </div>
                    <div class="alert d-none" id="cmsInlineEditorAlert" role="alert" aria-live="polite">
                        <div id="cmsInlineEditorAlertMessage"></div>
                        <div class="d-none align-items-center gap-2 mt-2" id="cmsInlineEditorSuccessActions">
                            <div class="progress flex-grow-1" role="progressbar" aria-label="Hitung mundur refresh" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" id="cmsInlineEditorSuccessProgressBar" style="width: 0%" aria-valuenow="0"></div>
                            </div>
                            <small id="cmsInlineEditorSuccessCountdown">Refresh dalam 2 detik</small>
                            <button type="button" class="btn btn-success btn-sm" id="cmsInlineEditorSuccessOk">OK</button>
                        </div>
                    </div>
                    <div class="mb-3 d-none" id="cmsInlineEditorSliderPicker">
                        <button type="button" class="btn btn-outline-primary btn-sm mb-2" id="cmsInlineEditorAddSlider">
                            <i class="bi bi-plus-lg me-1"></i>Tambah slider
                        </button>
                        <label class="form-label fw-semibold" for="cmsInlineEditorSliderSelect">Pilih slider yang akan diubah</label>
                        <select class="form-select" id="cmsInlineEditorSliderSelect" aria-describedby="cmsInlineEditorSliderHelp"></select>
                        <div class="form-text" id="cmsInlineEditorSliderHelp">Pilih slider untuk melihat dan mengubah seluruh kontennya. Nomor urutan menentukan posisi slider.</div>
                    </div>
                    <div class="cms-inline-editor-toolbar d-none" id="cmsInlineEditorToolbar" role="toolbar" aria-label="Format teks">
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="bold" title="Tebal"><i class="bi bi-type-bold"></i></button>
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="italic" title="Miring"><i class="bi bi-type-italic"></i></button>
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="underline" title="Garis bawah"><i class="bi bi-type-underline"></i></button>
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="insertUnorderedList" title="Daftar berpoin"><i class="bi bi-list-ul"></i></button>
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="insertOrderedList" title="Daftar bernomor"><i class="bi bi-list-ol"></i></button>
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="formatBlock" data-editor-value="h2" title="Judul bagian">H2</button>
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="formatBlock" data-editor-value="p" title="Paragraf">P</button>
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="createLink" title="Tambah tautan"><i class="bi bi-link-45deg"></i></button>
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="insertImage" title="Tambah gambar"><i class="bi bi-image"></i></button>
                        <button type="button" class="btn btn-light btn-sm" data-editor-command="removeFormat" title="Hapus format"><i class="bi bi-eraser"></i></button>
                    </div>
                    <div class="row g-3" id="cmsInlineEditorFields"></div>
                    <?php echo cms_csrf_field(); ?>
                    <input type="hidden" name="type" id="cmsInlineEditorType">
                    <input type="hidden" name="id" id="cmsInlineEditorId">
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-danger" id="cmsInlineEditorDelete"><i class="bi bi-trash me-1"></i>Hapus objek</button>
                    <div>
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="cmsInlineEditorSave"><i class="bi bi-check2 me-1"></i>Simpan &amp; refresh halaman</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="cmsInlineEditorAddSliderModal" tabindex="-1" aria-labelledby="cmsInlineEditorAddSliderTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable cms-inline-editor-dialog">
        <div class="modal-content">
            <form id="cmsInlineEditorAddSliderForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="cmsInlineEditorAddSliderTitle">Tambah slider</h5>
                        <div class="small text-muted">Lengkapi informasi slider baru. Setelah disimpan, slider akan dipilih di daftar slider.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert d-none" id="cmsInlineEditorAddSliderAlert" role="alert" aria-live="polite"></div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="cmsNewSliderTitle">Judul</label>
                            <input class="form-control" type="text" name="title" id="cmsNewSliderTitle" maxlength="300" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="cmsNewSliderSort">Nomor urutan slider</label>
                            <input class="form-control" type="number" name="sort_order" id="cmsNewSliderSort" min="0" step="1" required>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cmsNewSliderActive" checked>
                                <label class="form-check-label" for="cmsNewSliderActive">Aktif</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="cmsNewSliderSubtitle">Deskripsi</label>
                            <textarea class="form-control" name="subtitle" id="cmsNewSliderSubtitle" rows="4"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="cmsNewSliderImage">Foto slider</label>
                            <input class="form-control" type="file" name="image_upload" id="cmsNewSliderImage" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                            <div class="form-text">Rekomendasi 1920 × 1080 px (16:9), JPG/JPEG/PNG, maksimal 5 MB. Area hero memakai crop “cover”; sisakan ruang agak gelap di kiri untuk teks.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="cmsNewSliderLink">Tautan tombol</label>
                            <input class="form-control" type="url" name="link_url" id="cmsNewSliderLink">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="cmsNewSliderButtonText">Teks tombol</label>
                            <input class="form-control" type="text" name="button_text" id="cmsNewSliderButtonText" maxlength="100">
                        </div>
                    </div>
                    <?php echo cms_csrf_field(); ?>
                    <input type="hidden" name="type" value="slider">
                    <input type="hidden" name="id" value="0">
                    <input type="hidden" name="image" value="">
                </div>
                <div class="modal-footer justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="cmsInlineEditorAddSliderSave"><i class="bi bi-check2 me-1"></i>Simpan slider</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (cms_can_edit_publication()): ?>
<div class="modal fade" id="cmsGalleryManager" tabindex="-1" aria-labelledby="cmsGalleryManagerTitle" aria-hidden="true"
     data-items-url="<?php echo htmlspecialchars(site_url('publikasi/editor/gallery-items'), ENT_QUOTES, 'UTF-8'); ?>"
     data-upload-url="<?php echo htmlspecialchars(site_url('publikasi/editor/gallery-upload'), ENT_QUOTES, 'UTF-8'); ?>"
     data-delete-url="<?php echo htmlspecialchars(site_url('publikasi/editor/delete'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl cms-gallery-manager-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="cmsGalleryManagerTitle">Kelola Galeri &amp; Media</h5>
                    <div class="small text-muted">Tambah gambar baru, ubah detail, atau hapus item galeri.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="alert d-none" id="cmsGalleryManagerMessage" role="status" aria-live="polite"></div>
                <div class="d-none mb-3" id="cmsGalleryManagerProgress">
                    <div class="d-flex justify-content-between small mb-1">
                        <span id="cmsGalleryManagerProgressLabel">Mengunggah gambar...</span>
                        <span id="cmsGalleryManagerProgressPercent">0%</span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="Progres upload gambar" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" id="cmsGalleryManagerProgressBar" style="width: 0%" aria-valuenow="0"></div>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                    <button type="button" class="btn btn-primary" id="cmsGalleryManagerAdd">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah gambar
                    </button>
                    <input type="file" id="cmsGalleryManagerFiles" class="d-none" accept=".jpg,.jpeg,.png,image/jpeg,image/png" multiple>
                    <span class="small text-muted">JPG/JPEG/PNG, maksimal 5 MB per gambar. Judul otomatis memakai nama file.</span>
                </div>
                <?php echo cms_csrf_field(); ?>
                <div class="cms-gallery-manager-grid" id="cmsGalleryManagerGrid" aria-live="polite"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (cms_can_edit_publication()): ?>
<div class="modal fade" id="cmsMediaEmbedManager" tabindex="-1" aria-labelledby="cmsMediaEmbedManagerTitle" aria-hidden="true"
     data-items-url="<?php echo htmlspecialchars(site_url('publikasi/editor/media-embed-items'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg cms-media-embed-manager-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="cmsMediaEmbedManagerTitle">Kelola Video &amp; Media Sosial</h5>
                    <div class="small text-muted">Pilih konten untuk mengubah detailnya.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="alert d-none" id="cmsMediaEmbedManagerMessage" role="status" aria-live="polite"></div>
                <div id="cmsMediaEmbedManagerItems" aria-live="polite"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (cms_can_edit_publication()): ?>
<div class="modal fade" id="cmsProfileEditor" tabindex="-1" aria-labelledby="cmsProfileEditorTitle" aria-hidden="true"
     data-content-url="<?php echo htmlspecialchars(site_url('publikasi/editor/profile'), ENT_QUOTES, 'UTF-8'); ?>"
     data-save-url="<?php echo htmlspecialchars(site_url('publikasi/editor/profile-save'), ENT_QUOTES, 'UTF-8'); ?>"
     data-document-upload-url="<?php echo htmlspecialchars(site_url('publikasi/editor/profile-document-upload'), ENT_QUOTES, 'UTF-8'); ?>"
     data-document-delete-url="<?php echo htmlspecialchars(site_url('publikasi/editor/profile-document-delete'), ENT_QUOTES, 'UTF-8'); ?>"
     data-image-upload-url="<?php echo htmlspecialchars(site_url('publikasi/editor/profile-image-upload'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable cms-profile-editor-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="cmsProfileEditorTitle">Ubah deskripsi profil</h5>
                    <div class="small text-muted">Simpan deskripsi, sisipkan gambar, dan kelola dokumen profil.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="d-none mb-3" id="cmsProfileEditorProgress">
                    <div class="d-flex justify-content-between small mb-1">
                        <span id="cmsProfileEditorProgressLabel">Menyiapkan penyimpanan...</span>
                        <span id="cmsProfileEditorProgressPercent">0%</span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="Progres penyimpanan profil" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" id="cmsProfileEditorProgressBar" style="width: 0%" aria-valuenow="0"></div>
                    </div>
                </div>
                <?php echo cms_csrf_field(); ?>
                <label class="form-label fw-semibold" for="cmsProfileEditorContent">Deskripsi profil</label>
                <div class="cms-profile-editor-toolbar mb-2" role="toolbar" aria-label="Format deskripsi profil">
                    <button type="button" class="btn btn-light btn-sm" data-profile-command="bold" title="Tebal"><i class="bi bi-type-bold"></i></button>
                    <button type="button" class="btn btn-light btn-sm" data-profile-command="italic" title="Miring"><i class="bi bi-type-italic"></i></button>
                    <button type="button" class="btn btn-light btn-sm" data-profile-command="insertUnorderedList" title="Daftar berpoin"><i class="bi bi-list-ul"></i></button>
                    <button type="button" class="btn btn-light btn-sm" data-profile-command="createLink" title="Sisipkan tautan"><i class="bi bi-link-45deg"></i></button>
                    <button type="button" class="btn btn-light btn-sm" data-profile-command="insertImage" title="Sisipkan gambar dari URL"><i class="bi bi-image"></i></button>
                    <button type="button" class="btn btn-outline-primary btn-sm" id="cmsProfileEditorUploadImage"><i class="bi bi-upload me-1"></i>Unggah gambar ke editor</button>
                    <input type="file" id="cmsProfileEditorImageFile" class="d-none" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div class="cms-profile-editor-content" id="cmsProfileEditorContent" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Deskripsi profil"></div>
                <div class="d-flex flex-wrap align-items-center gap-3 mt-4 mb-2">
                    <button type="button" class="btn btn-outline-primary" id="cmsProfileEditorUploadDocument"><i class="bi bi-file-earmark-arrow-up me-1"></i>Unggah dokumen</button>
                    <input type="file" id="cmsProfileEditorDocumentFiles" class="d-none" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" multiple>
                    <span class="small text-muted">PDF, DOC, atau DOCX, maksimal 10 MB per dokumen.</span>
                </div>
                <div class="cms-profile-editor-documents" id="cmsProfileEditorDocuments"></div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="cmsProfileEditorSave"><i class="bi bi-check2 me-1"></i>Simpan perubahan</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (cms_can_edit_publication()): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo base_url('assets/cms_public/js/cms-inline-editor.js?v=' . filemtime(FCPATH . 'assets/cms_public/js/cms-inline-editor.js')); ?>"></script>
<script src="<?php echo base_url('assets/cms_public/js/cms-gallery-manager.js?v=' . filemtime(FCPATH . 'assets/cms_public/js/cms-gallery-manager.js')); ?>"></script>
<script src="<?php echo base_url('assets/cms_public/js/cms-media-embed-manager.js?v=' . filemtime(FCPATH . 'assets/cms_public/js/cms-media-embed-manager.js')); ?>"></script>
<script src="<?php echo base_url('assets/cms_public/js/cms-profile-editor.js?v=' . filemtime(FCPATH . 'assets/cms_public/js/cms-profile-editor.js')); ?>"></script>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script async src="//www.instagram.com/embed.js"></script>
<script async src="https://www.tiktok.com/embed.js"></script>
<script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
<script src="<?php echo base_url('assets/cms_public/js/cms-public.js?v=' . filemtime(FCPATH . 'assets/cms_public/js/cms-public.js')); ?>"></script>
</body>
</html>
