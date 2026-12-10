<section class="cms-section">
    <div class="container">
        <div class="cms-profile-panel mb-5" data-aos="fade-up">
            <span class="cms-badge">Tentang Kami</span>
            <h1 class="cms-section-title"><?php echo htmlspecialchars($company_name, ENT_QUOTES, 'UTF-8'); ?></h1>
            <div class="cms-profile-description fs-5"><?php echo cms_sanitize_html($profile_description_html); ?></div>
            <?php echo cms_profile_editor_button(); ?>
        </div>

        <?php if (!empty($profile_documents)): ?>
            <section class="cms-profile-documents mb-5" aria-labelledby="cmsProfileDocumentsTitle">
                <h2 class="h4 mb-3" id="cmsProfileDocumentsTitle">Dokumen Profil</h2>
                <div class="list-group">
                    <?php foreach ($profile_documents as $document): ?>
                        <a class="list-group-item list-group-item-action d-flex flex-wrap justify-content-between align-items-center gap-2"
                           href="<?php echo htmlspecialchars(cms_upload_url($document->file_path), ENT_QUOTES, 'UTF-8'); ?>"
                           target="_blank" rel="noopener noreferrer">
                            <span><i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i><?php echo htmlspecialchars($document->title, ENT_QUOTES, 'UTF-8'); ?></span>
                            <small class="text-muted"><?php echo number_format(((int) $document->file_size) / 1024, 1); ?> KB · <?php echo htmlspecialchars(strtoupper(pathinfo($document->original_name, PATHINFO_EXTENSION)), ENT_QUOTES, 'UTF-8'); ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($posts)): ?>
            <div class="row g-4">
                <?php foreach ($posts as $i => $post): ?>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?php echo min($i * 80, 160); ?>">
                        <article class="cms-card-post">
                            <?php if ($post->featured_image): ?>
                                <img src="<?php echo htmlspecialchars(cms_featured_image_url($post->featured_image), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($post->title, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php endif; ?>
                            <div class="cms-card-body">
                                <h2 class="cms-card-title h4"><?php echo htmlspecialchars($post->title, ENT_QUOTES, 'UTF-8'); ?></h2>
                                <div class="cms-content-body">
                                    <?php echo cms_sanitize_html($post->content); ?>
                                </div>
                                <?php if ($post->video_url && $post->video_type !== 'none'): ?>
                                    <div class="mt-3"><?php echo cms_render_video_block($post); ?></div>
                                <?php endif; ?>
                                <?php echo cms_inline_edit_button('post', $post->id); ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif (empty($profile_description_html) && empty($profile_documents)): ?>
            <div class="alert alert-light border">Profil perusahaan sedang disiapkan.</div>
        <?php endif; ?>
    </div>
</section>
