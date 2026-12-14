<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * CMS Publik — halaman informasi publik (tanpa login).
 * Route alias dapat diubah di application/config/routes.php
 */
class Cms extends CI_Controller
{
    private $settings = array();

    public function __construct()
    {
        parent::__construct();
        $this->config->load('cms', true);
        $this->load->helper(array('cms', 'url', 'form'));
        $this->load->model(array(
            'Cms_post_model',
            'Cms_category_model',
            'Cms_slider_model',
            'Cms_gallery_model',
            'Cms_social_model',
            'Cms_settings_model',
            'Cms_profile_model',
            'Cms_service_model',
            'Cms_media_embed_model',
        ));

        if (cms_is_installed()) {
            $this->settings = cms_get_settings_map();
            $legacy_about = isset($this->settings['company_about']) ? $this->settings['company_about'] : '';
            if (!$this->Cms_profile_model->ensure_schema($legacy_about)) {
                show_error('Tabel konten profil tidak dapat disiapkan.', 500);
            }
        }
    }

    private function render($view, $data = array())
    {
        $data['settings'] = $this->settings;
        $data['site_title'] = isset($this->settings['site_title']) ? $this->settings['site_title'] : 'Informasi & Publikasi';
        $data['social_links'] = cms_is_installed() ? $this->Cms_social_model->get_all(true) : array();
        $data['categories'] = cms_is_installed() ? $this->Cms_category_model->get_all(true) : array();
        $data['page_title'] = isset($data['page_title']) ? $data['page_title'] : $data['site_title'];

        $this->load->view('cms_public/layout/header', $data);
        $this->load->view('cms_public/' . $view, $data);
        $this->load->view('cms_public/layout/footer', $data);
    }

    public function index()
    {
        if (!cms_is_installed()) {
            show_error('CMS belum diinstal. Hubungi administrator.', 503);
            return;
        }

        $data = array(
            'page_title' => isset($this->settings['site_title']) ? $this->settings['site_title'] : 'Informasi',
            'sliders' => $this->Cms_slider_model->get_all(true),
            'services' => $this->db->table_exists('cms_services') ? $this->Cms_service_model->get_all(true) : array(),
            'media_embeds' => $this->db->table_exists('cms_media_embeds') ? $this->Cms_media_embed_model->get_all(true) : array(),
            'featured_posts' => $this->Cms_post_model->get_published(8, 0, null, null, true),
            'latest_news' => $this->Cms_post_model->get_published(12, 0, 'berita'),
            'info_posts' => $this->Cms_post_model->get_published(6, 0, 'informasi'),
            'profile_posts' => $this->Cms_post_model->get_published(2, 0, 'profil'),
            'gallery' => $this->Cms_gallery_model->get_all(true, true),
            'profile_description_html' => $this->Cms_profile_model->get_description(),
        );

        $this->render('home', $data);
    }

    public function berita()
    {
        if (!cms_is_installed()) {
            show_404();
            return;
        }

        $page = max(1, (int) $this->input->get('page'));
        $per_page = 12;
        $offset = ($page - 1) * $per_page;

        $data = array(
            'page_title' => 'Berita',
            'posts' => $this->Cms_post_model->get_published($per_page, $offset, 'berita'),
            'total' => $this->Cms_post_model->count_published('berita'),
            'current_page' => $page,
            'per_page' => $per_page,
            'post_type' => 'berita',
        );

        $this->render('listing', $data);
    }

    public function informasi()
    {
        if (!cms_is_installed()) {
            show_404();
            return;
        }

        $page = max(1, (int) $this->input->get('page'));
        $per_page = 12;
        $offset = ($page - 1) * $per_page;

        $data = array(
            'page_title' => 'Informasi Umum',
            'posts' => $this->Cms_post_model->get_published($per_page, $offset, 'informasi'),
            'total' => $this->Cms_post_model->count_published('informasi'),
            'current_page' => $page,
            'per_page' => $per_page,
            'post_type' => 'informasi',
        );

        $this->render('listing', $data);
    }

    public function profil()
    {
        if (!cms_is_installed()) {
            show_404();
            return;
        }

        $data = array(
            'page_title' => 'Company Profile',
            'posts' => $this->Cms_post_model->get_published(null, 0, 'profil'),
            'profile_description_html' => $this->Cms_profile_model->get_description(),
            'profile_documents' => $this->Cms_profile_model->get_documents(),
            'company_name' => isset($this->settings['company_name']) ? $this->settings['company_name'] : '',
        );

        $this->render('profil', $data);
    }

    public function galeri()
    {
        if (!cms_is_installed()) {
            show_404();
            return;
        }

        $data = array(
            'page_title' => 'Galeri Media',
            'gallery' => $this->Cms_gallery_model->get_all(true, true),
        );

        $this->render('galeri', $data);
    }

    public function media_sosial()
    {
        if (!cms_is_installed()) {
            show_404();
            return;
        }

        $data = array(
            'page_title' => 'Media Sosial & Video',
            'media_embeds' => $this->db->table_exists('cms_media_embeds') ? $this->Cms_media_embed_model->get_all(true) : array(),
            'gallery' => $this->Cms_gallery_model->get_all(true, true),
        );

        $this->render('media_sosial', $data);
    }

    public function kategori($slug = '')
    {
        if (!cms_is_installed() || $slug === '') {
            show_404();
            return;
        }

        $category = $this->Cms_category_model->get_by_slug($slug);
        if (!$category) {
            show_404();
            return;
        }

        $page = max(1, (int) $this->input->get('page'));
        $per_page = 12;
        $offset = ($page - 1) * $per_page;

        $data = array(
            'page_title' => $category->name,
            'category' => $category,
            'posts' => $this->Cms_post_model->get_published($per_page, $offset, null, $category->id),
            'total' => $this->Cms_post_model->count_published(null, $category->id),
            'current_page' => $page,
            'per_page' => $per_page,
        );

        $this->render('listing', $data);
    }

    public function detail($slug = '')
    {
        if (!cms_is_installed() || $slug === '') {
            show_404();
            return;
        }

        $post = $this->Cms_post_model->get_published_by_slug($slug);
        if (!$post) {
            show_404();
            return;
        }

        $this->Cms_post_model->increment_view($post->id);

        $category = null;
        if ($post->category_id) {
            $category = $this->Cms_category_model->get_by_id($post->category_id);
        }

        $related = $this->Cms_post_model->get_published(3, 0, $post->post_type);
        $filtered_related = array();
        foreach ($related as $r) {
            if ((int) $r->id !== (int) $post->id) {
                $filtered_related[] = $r;
            }
        }

        $data = array(
            'page_title' => $post->title,
            'post' => $post,
            'category' => $category,
            'related_posts' => array_slice($filtered_related, 0, 3),
        );

        $this->render('detail', $data);
    }

    public function editor_item()
    {
        if (!$this->_editor_require_access()) {
            return;
        }
        if (!cms_is_installed()) {
            $this->_editor_reply(array('success' => false, 'message' => 'CMS belum diinstal.'), 503);
            return;
        }

        $type = (string) $this->input->get('type', true);
        $id = (int) $this->input->get('id');
        $definition = $this->_editor_definition($type);
        $is_new_post = $type === 'post' && $id === 0;
        $is_new_slider = $type === 'slider' && $id === 0;
        if (!$definition || ($type !== 'settings' && $id < 1 && !$is_new_post && !$is_new_slider)) {
            $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak valid.'), 400);
            return;
        }

        if ($type === 'settings') {
            $row = $this->Cms_settings_model->get_all_map();
            $item_id = 1;
        } elseif ($is_new_post) {
            if (!$this->db->table_exists($definition['table'])) {
                $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak tersedia.'), 404);
                return;
            }
            $requested_post_type = (string) $this->input->get('post_type', true);
            $post_types = $this->config->item('cms_post_types', 'cms');
            if ($requested_post_type === '') {
                $requested_post_type = 'berita';
            }
            if (!is_array($post_types) || !isset($post_types[$requested_post_type])) {
                $this->_editor_reply(array('success' => false, 'message' => 'Jenis konten baru tidak valid.'), 400);
                return;
            }
            $max_order = $this->db->select_max('sort_order', 'max_sort_order')->get($definition['table'])->row();
            $row = array(
                'title' => '',
                'post_type' => $requested_post_type,
                'category_id' => '',
                'video_type' => 'none',
                'sort_order' => ($max_order ? (int) $max_order->max_sort_order : 0) + 1,
                'is_published' => 1,
                'is_featured' => 0,
            );
            $item_id = 0;
        } elseif ($is_new_slider) {
            if (!$this->db->table_exists($definition['table'])) {
                $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak tersedia.'), 404);
                return;
            }
            $max_order = $this->db->select_max('sort_order', 'max_sort_order')->get($definition['table'])->row();
            $row = array(
                'title' => '',
                'subtitle' => '',
                'image' => '',
                'link_url' => '',
                'button_text' => '',
                'sort_order' => ($max_order ? (int) $max_order->max_sort_order : 0) + 1,
                'is_active' => 1,
            );
            $item_id = 0;
        } else {
            if (!$this->db->table_exists($definition['table'])) {
                $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak tersedia.'), 404);
                return;
            }
            $row = $this->db->get_where($definition['table'], array('id' => $id))->row_array();
            $item_id = $id;
        }

        if (!$row && $type !== 'settings') {
            $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak ditemukan.'), 404);
            return;
        }

        $fields = $this->_editor_fields($type);
        foreach ($fields as &$field) {
            $field['value'] = isset($row[$field['name']]) ? $row[$field['name']] : '';
            if ($field['type'] === 'richtext') {
                $field['value'] = cms_sanitize_html($field['value']);
            }
            if ($field['type'] === 'select' && $field['value'] !== '' && !array_key_exists((string) $field['value'], $field['options'])) {
                $field['options'][(string) $field['value']] = (string) $field['value'];
            }
        }
        unset($field);

        $slider_items = array();
        if ($type === 'slider') {
            foreach ($this->Cms_slider_model->get_all(false) as $slider) {
                $slider_items[] = array(
                    'id' => (int) $slider->id,
                    'title' => (string) $slider->title,
                    'sort_order' => (int) $slider->sort_order,
                    'is_active' => (int) $slider->is_active,
                );
            }
        }

        $this->_editor_reply(array(
            'success' => true,
            'item' => array(
                'type' => $type,
                'id' => $item_id,
                'title' => $is_new_post ? cms_post_type_label($row['post_type']) . ' baru' : $this->_editor_title($type, $row),
                'is_new' => $is_new_post,
                'fields' => $fields,
            ),
            'slider_items' => $slider_items,
        ));
    }

    public function editor_gallery_items()
    {
        if (!$this->_editor_require_access()) {
            return;
        }
        if (!cms_is_installed() || !$this->db->table_exists('cms_gallery')) {
            $this->_editor_reply(array('success' => false, 'message' => 'Galeri belum tersedia.'), 503);
            return;
        }

        $rows = $this->db
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'DESC')
            ->get('cms_gallery')
            ->result();
        $items = array();
        foreach ($rows as $row) {
            $items[] = array(
                'id' => (int) $row->id,
                'title' => isset($row->title) ? (string) $row->title : '',
                'media_type' => isset($row->media_type) ? (string) $row->media_type : 'image',
                'image_url' => cms_gallery_image_url($row),
            );
        }

        $this->_editor_reply(array('success' => true, 'items' => $items));
    }

    public function editor_media_embed_items()
    {
        if (!$this->_editor_require_access()) {
            return;
        }
        if (!cms_is_installed() || !$this->db->table_exists('cms_media_embeds')) {
            $this->_editor_reply(array('success' => false, 'message' => 'Konten video & media sosial belum tersedia.'), 503);
            return;
        }

        $rows = $this->db
            ->select('id, title, platform, category, is_active, is_published, sort_order')
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'DESC')
            ->get('cms_media_embeds')
            ->result();
        $items = array();
        foreach ($rows as $row) {
            $items[] = array(
                'id' => (int) $row->id,
                'title' => (string) $row->title,
                'platform' => (string) $row->platform,
                'category' => (string) $row->category,
                'is_active' => (int) $row->is_active,
                'is_published' => (int) $row->is_published,
                'sort_order' => (int) $row->sort_order,
            );
        }

        $this->_editor_reply(array('success' => true, 'items' => $items));
    }

    public function editor_gallery_upload()
    {
        if (!$this->_editor_require_access() || !$this->_editor_verify_csrf()) {
            return;
        }
        if (!cms_is_installed() || !$this->db->table_exists('cms_gallery')) {
            $this->_editor_reply(array('success' => false, 'message' => 'Galeri belum tersedia.'), 503);
            return;
        }

        if (!isset($_FILES['gallery_image']) || !isset($_FILES['gallery_image']['error'])) {
            $this->_editor_reply(array('success' => false, 'message' => 'Pilih gambar yang akan diunggah.'), 400);
            return;
        }
        if ($_FILES['gallery_image']['error'] !== UPLOAD_ERR_OK) {
            $upload_errors = array(
                UPLOAD_ERR_INI_SIZE => 'Ukuran gambar melebihi batas upload server.',
                UPLOAD_ERR_FORM_SIZE => 'Ukuran gambar melebihi batas formulir.',
                UPLOAD_ERR_PARTIAL => 'Gambar hanya terunggah sebagian. Silakan coba lagi.',
                UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara upload tidak tersedia.',
                UPLOAD_ERR_CANT_WRITE => 'Server gagal menyimpan gambar.',
                UPLOAD_ERR_EXTENSION => 'Upload gambar dihentikan oleh konfigurasi server.',
                UPLOAD_ERR_NO_FILE => 'Pilih gambar yang akan diunggah.',
            );
            $error_code = (int) $_FILES['gallery_image']['error'];
            $message = isset($upload_errors[$error_code]) ? $upload_errors[$error_code] : 'Upload gambar gagal dengan kode ' . $error_code . '.';
            $this->_editor_reply(array('success' => false, 'message' => $message), 400);
            return;
        }

        $original_name = (string) $_FILES['gallery_image']['name'];
        $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        if (!in_array($extension, array('jpg', 'jpeg', 'png'), true)) {
            $this->_editor_reply(array('success' => false, 'message' => 'Gunakan gambar JPG, JPEG, atau PNG.'), 400);
            return;
        }

        $upload = cms_upload_file('gallery_image', 'images');
        if (!$upload['success']) {
            $this->_editor_reply(array('success' => false, 'message' => $upload['error']), 400);
            return;
        }
        $image_info = @getimagesize($upload['full_path']);
        if (!$image_info || !in_array($image_info[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG), true)) {
            cms_delete_upload($upload['filename']);
            $this->_editor_reply(array('success' => false, 'message' => 'Isi file bukan gambar JPG atau PNG yang valid.'), 400);
            return;
        }

        $title = pathinfo($original_name, PATHINFO_FILENAME);
        $title = trim(preg_replace('/\s+/', ' ', preg_replace('/[\x00-\x1F\x7F]/', ' ', $title)));
        if ($title === '') {
            $title = 'Foto Galeri';
        }
        $title = function_exists('mb_substr') ? mb_substr($title, 0, 300, 'UTF-8') : substr($title, 0, 300);
        $max_order = $this->db->select_max('sort_order', 'max_sort_order')->get('cms_gallery')->row();
        $now = date('Y-m-d H:i:s');
        $values = array(
            'title' => $title,
            'media_type' => 'image',
            'file_path' => $upload['filename'],
            'category' => 'umum',
            'sort_order' => ($max_order ? (int) $max_order->max_sort_order : 0) + 1,
            'is_active' => 1,
            'is_published' => 1,
            'published_at' => $now,
            'share_title' => $title,
            'created_at' => $now,
        );
        $insert = array();
        foreach ($values as $field => $value) {
            if ($this->db->field_exists($field, 'cms_gallery')) {
                $insert[$field] = $value;
            }
        }
        if (!$this->db->insert('cms_gallery', $insert)) {
            cms_delete_upload($upload['filename']);
            $this->_editor_reply(array('success' => false, 'message' => 'Gambar terunggah, tetapi data galeri gagal disimpan.'), 500);
            return;
        }

        $this->_editor_reply(array('success' => true, 'message' => 'Gambar berhasil ditambahkan.'));
    }

    public function editor_profile_content()
    {
        if (!$this->_editor_require_access()) {
            return;
        }
        if (!cms_is_installed()) {
            $this->_editor_reply(array('success' => false, 'message' => 'CMS belum diinstal.'), 503);
            return;
        }

        $documents = array();
        foreach ($this->Cms_profile_model->get_documents() as $document) {
            $documents[] = $this->_editor_profile_document_data($document);
        }
        $this->_editor_reply(array(
            'success' => true,
            'description_html' => cms_sanitize_html($this->Cms_profile_model->get_description()),
            'documents' => $documents,
        ));
    }

    public function editor_profile_save()
    {
        if (!$this->_editor_require_access() || !$this->_editor_verify_csrf()) {
            return;
        }
        if (!cms_is_installed()) {
            $this->_editor_reply(array('success' => false, 'message' => 'CMS belum diinstal.'), 503);
            return;
        }

        $description_html = (string) $this->input->post('description_html', false);
        $description_html = cms_sanitize_html($description_html);
        $user_id = $this->session->userdata('sess_iduser');
        if (!$this->Cms_profile_model->save_description($description_html, $user_id)) {
            $this->_editor_reply(array('success' => false, 'message' => 'Deskripsi profil gagal disimpan.'), 500);
            return;
        }

        $this->_editor_reply(array('success' => true, 'message' => 'Deskripsi profil berhasil disimpan.'));
    }

    public function editor_profile_document_upload()
    {
        if (!$this->_editor_require_access() || !$this->_editor_verify_csrf()) {
            return;
        }
        if (!cms_is_installed()) {
            $this->_editor_reply(array('success' => false, 'message' => 'CMS belum diinstal.'), 503);
            return;
        }
        if (!isset($_FILES['profile_document']) || !isset($_FILES['profile_document']['error'])) {
            $this->_editor_reply(array('success' => false, 'message' => 'Pilih dokumen yang akan diunggah.'), 400);
            return;
        }
        if ($_FILES['profile_document']['error'] !== UPLOAD_ERR_OK) {
            $this->_editor_reply(array('success' => false, 'message' => $this->_editor_upload_error_message($_FILES['profile_document']['error'])), 400);
            return;
        }

        $original_name = str_replace('\\', '/', (string) $_FILES['profile_document']['name']);
        $original_name = basename($original_name);
        $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        $allowed_documents = explode('|', (string) $this->config->item('cms_allowed_document_types', 'cms'));
        if (!in_array($extension, $allowed_documents, true)) {
            $this->_editor_reply(array('success' => false, 'message' => 'Dokumen harus berformat PDF, DOC, atau DOCX.'), 400);
            return;
        }

        $upload = cms_upload_file('profile_document', 'documents');
        if (!$upload['success']) {
            $this->_editor_reply(array('success' => false, 'message' => $upload['error']), 400);
            return;
        }

        $title = pathinfo($original_name, PATHINFO_FILENAME);
        $title = trim(preg_replace('/[\x00-\x1F\x7F]/', ' ', $title));
        if ($title === '') {
            $title = 'Dokumen Profil';
        }
        $title = function_exists('mb_substr') ? mb_substr($title, 0, 255, 'UTF-8') : substr($title, 0, 255);
        $original_name = function_exists('mb_substr') ? mb_substr($original_name, 0, 255, 'UTF-8') : substr($original_name, 0, 255);
        $mime_types = array(
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        );
        $document_id = $this->Cms_profile_model->add_document(array(
            'title' => $title,
            'original_name' => $original_name,
            'file_path' => $upload['filename'],
            'mime_type' => $mime_types[$extension],
            'file_size' => (int) filesize($upload['full_path']),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('sess_iduser') ? (int) $this->session->userdata('sess_iduser') : null,
        ));
        if (!$document_id) {
            cms_delete_upload($upload['filename']);
            $this->_editor_reply(array('success' => false, 'message' => 'Dokumen terunggah, tetapi data penyimpanan gagal dibuat.'), 500);
            return;
        }

        $this->_editor_reply(array(
            'success' => true,
            'message' => 'Dokumen berhasil diunggah.',
            'document' => $this->_editor_profile_document_data($this->Cms_profile_model->get_document($document_id)),
        ));
    }

    public function editor_profile_document_delete()
    {
        if (!$this->_editor_require_access() || !$this->_editor_verify_csrf()) {
            return;
        }
        if (!cms_is_installed()) {
            $this->_editor_reply(array('success' => false, 'message' => 'CMS belum diinstal.'), 503);
            return;
        }

        $id = (int) $this->input->post('id');
        $document = $this->Cms_profile_model->get_document($id);
        if (!$document) {
            $this->_editor_reply(array('success' => false, 'message' => 'Dokumen tidak ditemukan.'), 404);
            return;
        }
        if (!$this->Cms_profile_model->delete_document($id)) {
            $this->_editor_reply(array('success' => false, 'message' => 'Dokumen gagal dihapus.'), 500);
            return;
        }

        $this->_editor_delete_upload($document->file_path);
        $this->_editor_reply(array('success' => true, 'message' => 'Dokumen profil berhasil dihapus.'));
    }

    public function editor_profile_image_upload()
    {
        if (!$this->_editor_require_access() || !$this->_editor_verify_csrf()) {
            return;
        }
        if (!cms_is_installed()) {
            $this->_editor_reply(array('success' => false, 'message' => 'CMS belum diinstal.'), 503);
            return;
        }
        if (!isset($_FILES['profile_image']) || !isset($_FILES['profile_image']['error'])) {
            $this->_editor_reply(array('success' => false, 'message' => 'Pilih gambar untuk dimasukkan ke editor.'), 400);
            return;
        }
        if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
            $this->_editor_reply(array('success' => false, 'message' => $this->_editor_upload_error_message($_FILES['profile_image']['error'])), 400);
            return;
        }

        $extension = strtolower(pathinfo((string) $_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $allowed_images = explode('|', (string) $this->config->item('cms_allowed_image_types', 'cms'));
        if (!in_array($extension, $allowed_images, true)) {
            $this->_editor_reply(array('success' => false, 'message' => 'Gunakan gambar JPG, PNG, GIF, atau WEBP.'), 400);
            return;
        }

        $upload = cms_upload_file('profile_image', 'images');
        if (!$upload['success']) {
            $this->_editor_reply(array('success' => false, 'message' => $upload['error']), 400);
            return;
        }
        $image_info = @getimagesize($upload['full_path']);
        if (!$image_info || !in_array($image_info[2], array(IMAGETYPE_GIF, IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP), true)) {
            cms_delete_upload($upload['filename']);
            $this->_editor_reply(array('success' => false, 'message' => 'Isi file bukan gambar yang valid.'), 400);
            return;
        }

        $this->_editor_reply(array(
            'success' => true,
            'message' => 'Gambar berhasil diunggah.',
            'url' => cms_upload_url($upload['filename']),
            'alt' => pathinfo((string) $_FILES['profile_image']['name'], PATHINFO_FILENAME),
        ));
    }

    public function editor_save()
    {
        if (!$this->_editor_require_access() || !$this->_editor_verify_csrf()) {
            return;
        }
        if (!cms_is_installed()) {
            $this->_editor_reply(array('success' => false, 'message' => 'CMS belum diinstal.'), 503);
            return;
        }

        $type = (string) $this->input->post('type', true);
        $id = (int) $this->input->post('id');
        $definition = $this->_editor_definition($type);
        $is_new_post = $type === 'post' && $id === 0;
        $is_new_slider = $type === 'slider' && $id === 0;
        if (!$definition || ($type !== 'settings' && $id < 1 && !$is_new_post && !$is_new_slider)) {
            $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak valid.'), 400);
            return;
        }

        $fields = $this->_editor_fields($type);
        $old = array();
        if ($type === 'settings') {
            $old = $this->Cms_settings_model->get_all_map();
        } elseif ($is_new_post || $is_new_slider) {
            if (!$this->db->table_exists($definition['table'])) {
                $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak tersedia.'), 404);
                return;
            }
        } else {
            if (!$this->db->table_exists($definition['table'])) {
                $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak tersedia.'), 404);
                return;
            }
            $old = $this->db->get_where($definition['table'], array('id' => $id))->row_array();
            if (!$old) {
                $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak ditemukan.'), 404);
                return;
            }
        }

        $payload = array();
        $files_to_delete = array();
        $uploaded_fields = array();
        foreach ($fields as $field) {
            $name = $field['name'];
            if ($field['type'] === 'checkbox') {
                $payload[$name] = $this->input->post($name) === '1' ? 1 : 0;
                continue;
            }
            if ($field['type'] === 'image') {
                $value = trim((string) $this->input->post($name, true));
                $upload_field = $name . '_upload';
                $uploaded_file = isset($_FILES[$upload_field]) ? $_FILES[$upload_field] : null;
                $upload_expected = $this->input->post('upload_expected_' . $name, true) === '1';
                if ($upload_expected && (!$uploaded_file || !isset($uploaded_file['error']) || $uploaded_file['error'] === UPLOAD_ERR_NO_FILE)) {
                    $this->_editor_reply(array('success' => false, 'message' => 'File foto tidak sampai ke server. Pilih ulang foto lalu coba simpan kembali.'), 400);
                    return;
                }
                if ($uploaded_file && isset($uploaded_file['error']) && $uploaded_file['error'] !== UPLOAD_ERR_NO_FILE) {
                    if ($uploaded_file['error'] !== UPLOAD_ERR_OK) {
                        $upload_errors = array(
                            UPLOAD_ERR_INI_SIZE => 'Ukuran foto melebihi batas upload server.',
                            UPLOAD_ERR_FORM_SIZE => 'Ukuran foto melebihi batas formulir.',
                            UPLOAD_ERR_PARTIAL => 'Foto hanya terunggah sebagian. Silakan coba lagi.',
                            UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara upload tidak tersedia.',
                            UPLOAD_ERR_CANT_WRITE => 'Server gagal menulis file foto.',
                            UPLOAD_ERR_EXTENSION => 'Upload foto dihentikan oleh konfigurasi server.',
                        );
                        $message = isset($upload_errors[$uploaded_file['error']])
                            ? $upload_errors[$uploaded_file['error']]
                            : 'Upload foto gagal dengan kode ' . (int) $uploaded_file['error'] . '.';
                        $this->_editor_reply(array('success' => false, 'message' => $message), 400);
                        return;
                    }

                    $is_video = $type === 'gallery' && $this->input->post('media_type', true) === 'video';
                    $upload_dir = $is_video ? 'videos' : $field['upload_dir'];
                    $allowed_types = $this->config->item($is_video ? 'cms_allowed_video_types' : 'cms_allowed_image_types', 'cms');
                    if (!is_string($allowed_types) || trim($allowed_types) === '') {
                        $this->_editor_reply(array('success' => false, 'message' => 'Konfigurasi tipe file upload tidak tersedia.'), 500);
                        return;
                    }
                    $extension = strtolower(pathinfo($uploaded_file['name'], PATHINFO_EXTENSION));
                    if (!in_array($extension, explode('|', (string) $allowed_types), true)) {
                        $this->_editor_reply(array('success' => false, 'message' => 'Tipe file foto/media tidak diizinkan.'), 400);
                        return;
                    }
                    $upload = cms_upload_file($upload_field, $upload_dir);
                    if (!$upload['success']) {
                        $this->_editor_reply(array('success' => false, 'message' => $upload['error']), 400);
                        return;
                    }
                    if (!$is_video) {
                        $image_info = @getimagesize($upload['full_path']);
                        if (!$image_info || !in_array($image_info[2], array(IMAGETYPE_GIF, IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP), true)) {
                            cms_delete_upload($upload['filename']);
                            $this->_editor_reply(array('success' => false, 'message' => 'Isi file bukan foto yang valid.'), 400);
                            return;
                        }
                    }
                    $value = $field['store_url'] ? cms_upload_url($upload['filename']) : $upload['filename'];
                    $uploaded_fields[] = $name;
                } elseif ($this->input->post('remove_' . $name)) {
                    $value = '';
                }
                $payload[$name] = $value;
                if ($value !== '' && $value !== (isset($old[$name]) ? $old[$name] : '') && !$uploaded_file) {
                    if (!preg_match('#^https?://#i', $value) || filter_var($value, FILTER_VALIDATE_URL) === false) {
                        $this->_editor_reply(array('success' => false, 'message' => 'URL foto tidak valid.'), 400);
                        return;
                    }
                }
                if (isset($old[$name]) && $old[$name] !== '' && $old[$name] !== $value) {
                    $files_to_delete[] = $old[$name];
                }
                continue;
            }
            if (!$this->input->post($name) && $field['type'] !== 'textarea') {
                $value = $this->input->post($name, true);
            } else {
                $value = in_array($field['type'], array('textarea', 'richtext'), true) ? $this->input->post($name) : $this->input->post($name, true);
            }
            if ($field['type'] === 'select' && !array_key_exists((string) $value, $field['options'])) {
                $this->_editor_reply(array('success' => false, 'message' => 'Pilihan ' . $field['label'] . ' tidak valid.'), 400);
                return;
            }
            if ($field['type'] === 'number') {
                if ($type === 'slider' && $name === 'sort_order' && !preg_match('/^\d+$/', (string) $value)) {
                    $this->_editor_reply(array('success' => false, 'message' => 'Nomor urutan slider harus berupa angka nol atau lebih.'), 400);
                    return;
                }
                $value = (int) $value;
            } elseif ($field['type'] === 'color') {
                $value = trim((string) $value);
                if (!preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
                    $this->_editor_reply(array('success' => false, 'message' => 'Format warna ' . $field['label'] . ' tidak valid.'), 400);
                    return;
                }
            } elseif ($field['type'] === 'richtext') {
                $value = cms_sanitize_html($value);
            } elseif ($field['type'] === 'datetime-local') {
                $value = trim((string) $value);
                if ($value !== '') {
                    $value = str_replace('T', ' ', $value);
                    if (strlen($value) === 16) {
                        $value .= ':00';
                    }
                    $parsed = DateTime::createFromFormat('Y-m-d H:i:s', $value);
                    if (!$parsed || $parsed->format('Y-m-d H:i:s') !== $value) {
                        $this->_editor_reply(array('success' => false, 'message' => 'Tanggal publikasi tidak valid.'), 400);
                        return;
                    }
                } else {
                    $value = null;
                }
            } elseif ($name === 'category_id') {
                $value = $value === '' ? null : (int) $value;
            } else {
                $value = trim((string) $value);
            }
            if (!empty($field['required']) && trim((string) $value) === '') {
                $this->_editor_reply(array('success' => false, 'message' => $field['label'] . ' wajib diisi.'), 400);
                return;
            }
            $payload[$name] = $value;
        }

        if (isset($payload['title']) && trim((string) $payload['title']) === '') {
            $this->_editor_reply(array('success' => false, 'message' => 'Judul wajib diisi.'), 400);
            return;
        }
        if (in_array($type, array('post', 'service'), true) && isset($payload['slug'])) {
            $payload['slug'] = cms_unique_slug(
                $payload['slug'] !== '' ? $payload['slug'] : $payload['title'],
                $definition['table'],
                $id
            );
        }
        if ($type === 'post' || $type === 'service' || $type === 'media_embed') {
            $payload['updated_at'] = date('Y-m-d H:i:s');
        }

        if ($type === 'settings') {
            $this->db->trans_start();
            $this->Cms_settings_model->set_many($payload, (int) $this->session->userdata('sess_iduser'));
            $this->db->trans_complete();
            if (!$this->db->trans_status()) {
                $this->_editor_reply(array('success' => false, 'message' => 'Pengaturan gagal disimpan.'), 500);
                return;
            }
        } elseif ($is_new_post || $is_new_slider) {
            $user_id = $this->session->userdata('sess_iduser');
            $payload['created_at'] = date('Y-m-d H:i:s');
            if ($is_new_post) {
                $payload['created_by'] = $user_id ? (int) $user_id : null;
                $payload['updated_by'] = $user_id ? (int) $user_id : null;
                $payload['view_count'] = 0;
            }
            $this->db->trans_start();
            $inserted = $this->db->insert($definition['table'], $payload);
            $new_id = (int) $this->db->insert_id();
            $this->db->trans_complete();
            if (!$inserted || !$this->db->trans_status() || $new_id < 1) {
                if ($is_new_slider && in_array('image', $uploaded_fields, true) && !empty($payload['image'])) {
                    cms_delete_upload($payload['image']);
                }
                $this->_editor_reply(array('success' => false, 'message' => $is_new_slider ? 'Slider gagal disimpan.' : 'Berita gagal disimpan.'), 500);
                return;
            }
        } else {
            $this->db->where('id', $id);
            if (!$this->db->update($definition['table'], $payload)) {
                $this->_editor_reply(array('success' => false, 'message' => 'Konten gagal disimpan.'), 500);
                return;
            }
        }
        foreach ($files_to_delete as $file) {
            $this->_editor_delete_upload($file);
        }

        $response = array(
            'success' => true,
            'message' => 'Perubahan berhasil disimpan.',
            'uploaded_fields' => $uploaded_fields,
        );
        if ($is_new_slider) {
            $response['new_id'] = $new_id;
        }
        $this->_editor_reply($response);
    }

    public function editor_delete()
    {
        if (!$this->_editor_require_access() || !$this->_editor_verify_csrf()) {
            return;
        }

        $type = (string) $this->input->post('type', true);
        $id = (int) $this->input->post('id');
        $definition = $this->_editor_definition($type);
        if (!$definition || $type === 'settings' || $id < 1) {
            $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak dapat dihapus.'), 400);
            return;
        }
        if (!$this->db->table_exists($definition['table'])) {
            $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak tersedia.'), 404);
            return;
        }
        $row = $this->db->get_where($definition['table'], array('id' => $id))->row_array();
        if (!$row) {
            $this->_editor_reply(array('success' => false, 'message' => 'Objek tidak ditemukan.'), 404);
            return;
        }

        $this->db->where('id', $id);
        if (!$this->db->delete($definition['table'])) {
            $this->_editor_reply(array('success' => false, 'message' => 'Konten gagal dihapus.'), 500);
            return;
        }
        foreach ($definition['image_fields'] as $image_field) {
            if (!empty($row[$image_field])) {
                $this->_editor_delete_upload($row[$image_field]);
            }
        }

        $this->_editor_reply(array('success' => true, 'message' => 'Konten berhasil dihapus.'));
    }

    public function halaman($slug = '')
    {
        $this->detail($slug);
    }

    public function cari()
    {
        if (!cms_is_installed()) {
            show_404();
            return;
        }

        $q = trim((string) $this->input->get('q'));
        $data = array(
            'page_title' => 'Pencarian',
            'keyword' => $q,
            'posts' => $this->Cms_post_model->search_published($q, 20),
        );

        $this->render('search', $data);
    }

    private function _editor_require_access()
    {
        if (!cms_can_edit_publication()) {
            $this->_editor_reply(array('success' => false, 'message' => 'Akses ditolak.'), 403);
            return false;
        }
        return true;
    }

    private function _editor_verify_csrf()
    {
        $session_token = (string) $this->session->userdata('cms_csrf_token');
        $post_token = (string) $this->input->post('cms_csrf_token', true);
        if ($session_token === '' || $post_token === '' || !hash_equals($session_token, $post_token)) {
            $this->_editor_reply(array('success' => false, 'message' => 'Sesi formulir tidak valid. Muat ulang halaman.'), 403);
            return false;
        }
        return true;
    }

    private function _editor_reply($data, $status = 200)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }

    private function _editor_profile_document_data($document)
    {
        if (!$document) {
            return array();
        }
        return array(
            'id' => (int) $document->id,
            'title' => (string) $document->title,
            'original_name' => (string) $document->original_name,
            'url' => cms_upload_url($document->file_path),
            'mime_type' => (string) $document->mime_type,
            'file_size' => (int) $document->file_size,
        );
    }

    private function _editor_upload_error_message($error_code)
    {
        $upload_errors = array(
            UPLOAD_ERR_INI_SIZE => 'Ukuran file melebihi batas upload server.',
            UPLOAD_ERR_FORM_SIZE => 'Ukuran file melebihi batas formulir.',
            UPLOAD_ERR_PARTIAL => 'File hanya terunggah sebagian. Silakan coba lagi.',
            UPLOAD_ERR_NO_FILE => 'Pilih file yang akan diunggah.',
            UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara upload tidak tersedia.',
            UPLOAD_ERR_CANT_WRITE => 'Server gagal menyimpan file.',
            UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh konfigurasi server.',
        );
        $error_code = (int) $error_code;
        return isset($upload_errors[$error_code])
            ? $upload_errors[$error_code]
            : 'Upload gagal dengan kode ' . $error_code . '.';
    }

    private function _editor_definition($type)
    {
        $definitions = array(
            'post' => array('table' => 'cms_posts', 'image_fields' => array('featured_image')),
            'slider' => array('table' => 'cms_sliders', 'image_fields' => array('image')),
            'gallery' => array('table' => 'cms_gallery', 'image_fields' => array('file_path')),
            'service' => array('table' => 'cms_services', 'image_fields' => array('image_url')),
            'media_embed' => array('table' => 'cms_media_embeds', 'image_fields' => array()),
            'social' => array('table' => 'cms_social_links', 'image_fields' => array()),
            'settings' => array('table' => 'cms_settings', 'image_fields' => array()),
        );
        return isset($definitions[$type]) ? $definitions[$type] : null;
    }

    private function _editor_fields($type)
    {
        $fields = array(
            'post' => array(
                array('name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true),
                array('name' => 'slug', 'label' => 'Slug URL', 'type' => 'text'),
                array('name' => 'post_type', 'label' => 'Jenis konten', 'type' => 'select', 'options' => $this->config->item('cms_post_types', 'cms')),
                array('name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options' => array('' => 'Tanpa kategori')),
                array('name' => 'excerpt', 'label' => 'Deskripsi singkat', 'type' => 'textarea'),
                array('name' => 'content', 'label' => 'Konten', 'type' => 'richtext'),
                array(
                    'name' => 'featured_image',
                    'label' => 'Foto utama',
                    'type' => 'image',
                    'upload_dir' => 'images',
                    'store_url' => false,
                    'upload_help' => 'Rekomendasi 1200 × 720 px (rasio 5:3), JPG/PNG, maksimal 5 MB. Kartu berita memotong gambar ke area 350 × 210 px; posisikan objek utama di tengah agar tidak terpotong. Gunakan foto terang, fokus jelas, dan tanpa teks kecil.',
                ),
                array('name' => 'video_url', 'label' => 'URL video', 'type' => 'url'),
                array('name' => 'video_type', 'label' => 'Jenis video', 'type' => 'select', 'options' => array(
                    'none' => 'Tanpa Video',
                    'youtube' => 'YouTube',
                    'tiktok' => 'TikTok',
                    'instagram' => 'Instagram',
                    'embed' => 'Embed URL',
                )),
                array('name' => 'tags', 'label' => 'Tag', 'type' => 'text'),
                array('name' => 'meta_title', 'label' => 'Meta title', 'type' => 'text'),
                array('name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea'),
                array('name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'),
                array('name' => 'is_featured', 'label' => 'Tampilkan sebagai sorotan', 'type' => 'checkbox'),
                array('name' => 'is_published', 'label' => 'Publikasikan', 'type' => 'checkbox'),
                array('name' => 'published_at', 'label' => 'Tanggal publikasi', 'type' => 'datetime-local'),
            ),
            'slider' => array(
                array('name' => 'title', 'label' => 'Judul', 'type' => 'text'),
                array('name' => 'sort_order', 'label' => 'Nomor urutan slider', 'type' => 'number', 'min' => 0, 'step' => 1),
                array('name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'),
                array('name' => 'subtitle', 'label' => 'Deskripsi', 'type' => 'textarea'),
                array(
                    'name' => 'image',
                    'label' => 'Foto slider',
                    'type' => 'image',
                    'upload_dir' => 'sliders',
                    'store_url' => false,
                    'accept' => '.jpg,.jpeg,.png,image/jpeg,image/png',
                    'allowed_extensions' => array('jpg', 'jpeg', 'png'),
                    'upload_help' => 'Rekomendasi 1920 × 1080 px (16:9), JPG/JPEG/PNG, maksimal 5 MB. Area hero memakai crop “cover” dan berubah mengikuti layar. Sisakan ruang agak gelap di kiri untuk teks; letakkan objek utama di tengah/kanan dan hindari teks di dalam foto.',
                ),
                array('name' => 'link_url', 'label' => 'Tautan tombol', 'type' => 'url'),
                array('name' => 'button_text', 'label' => 'Teks tombol', 'type' => 'text'),
            ),
            'gallery' => array(
                array('name' => 'title', 'label' => 'Judul', 'type' => 'text'),
                array('name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'),
                array('name' => 'media_type', 'label' => 'Jenis media', 'type' => 'select', 'options' => array('image' => 'Foto', 'video' => 'Video', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'instagram' => 'Instagram', 'facebook' => 'Facebook')),
                array(
                    'name' => 'file_path',
                    'label' => 'Foto / file media',
                    'type' => 'image',
                    'upload_dir' => 'images',
                    'store_url' => false,
                    'upload_help' => 'Rekomendasi 1200 × 900 px (rasio 4:3), JPG/PNG, maksimal 5 MB. Thumbnail galeri di-crop “cover”; letakkan objek utama di tengah dan gunakan pencahayaan yang baik. Foto asli tetap dapat dibuka lebih besar.',
                    'video_upload_help' => 'Untuk media video, gunakan MP4 atau WEBM dengan ukuran maksimal 50 MB. Video akan dipotong agar pas dengan bingkai galeri 4:3.',
                ),
                array('name' => 'external_url', 'label' => 'URL media', 'type' => 'url'),
                array('name' => 'thumbnail_url', 'label' => 'URL thumbnail', 'type' => 'url'),
                array('name' => 'category', 'label' => 'Kategori', 'type' => 'select', 'options' => $this->config->item('cms_business_categories', 'cms')),
                array('name' => 'share_title', 'label' => 'Judul saat dibagikan', 'type' => 'text'),
                array('name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'),
                array('name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'),
                array('name' => 'is_published', 'label' => 'Publikasikan', 'type' => 'checkbox'),
                array('name' => 'published_at', 'label' => 'Tanggal publikasi', 'type' => 'datetime-local'),
            ),
            'service' => array(
                array('name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true),
                array('name' => 'slug', 'label' => 'Slug URL', 'type' => 'text'),
                array('name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'),
                array('name' => 'icon', 'label' => 'Kelas ikon', 'type' => 'text'),
                array(
                    'name' => 'image_url',
                    'label' => 'Foto layanan',
                    'type' => 'image',
                    'upload_dir' => 'images',
                    'store_url' => true,
                    'upload_help' => 'Rekomendasi 1200 × 800 px (rasio 3:2), JPG/PNG, maksimal 5 MB. Kartu layanan memakai crop “cover” pada area sekitar 180 px tinggi; pusatkan produk/objek utama dan hindari detail penting di tepi.',
                ),
                array('name' => 'link_url', 'label' => 'Tautan', 'type' => 'url'),
                array('name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'),
                array('name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'),
                array('name' => 'is_published', 'label' => 'Publikasikan', 'type' => 'checkbox'),
                array('name' => 'published_at', 'label' => 'Tanggal publikasi', 'type' => 'datetime-local'),
            ),
            'media_embed' => array(
                array('name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true),
                array('name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'),
                array('name' => 'platform', 'label' => 'Platform', 'type' => 'select', 'options' => $this->config->item('cms_embed_platforms', 'cms')),
                array('name' => 'source_url', 'label' => 'URL konten', 'type' => 'url', 'required' => true),
                array('name' => 'embed_code', 'label' => 'Kode embed', 'type' => 'textarea'),
                array('name' => 'thumbnail_url', 'label' => 'URL thumbnail', 'type' => 'url'),
                array('name' => 'category', 'label' => 'Kategori', 'type' => 'select', 'options' => $this->config->item('cms_business_categories', 'cms')),
                array('name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'),
                array('name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'),
                array('name' => 'is_published', 'label' => 'Publikasikan', 'type' => 'checkbox'),
                array('name' => 'published_at', 'label' => 'Tanggal publikasi', 'type' => 'datetime-local'),
                array('name' => 'expire_at', 'label' => 'Tanggal kedaluwarsa', 'type' => 'datetime-local'),
                array('name' => 'share_enabled', 'label' => 'Izinkan berbagi', 'type' => 'checkbox'),
            ),
            'social' => array(
                array('name' => 'platform', 'label' => 'Platform', 'type' => 'select', 'options' => $this->config->item('cms_social_platforms', 'cms')),
                array('name' => 'url', 'label' => 'URL', 'type' => 'url', 'required' => true),
                array('name' => 'label', 'label' => 'Nama tampilan', 'type' => 'text'),
                array('name' => 'icon_class', 'label' => 'Kelas ikon', 'type' => 'text'),
                array('name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'),
                array('name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'),
            ),
            'settings' => array(
                array('name' => 'site_title', 'label' => 'Judul situs', 'type' => 'text'),
                array('name' => 'site_tagline', 'label' => 'Slogan situs', 'type' => 'text'),
                array('name' => 'company_name', 'label' => 'Nama perusahaan', 'type' => 'text'),
                array('name' => 'contact_email', 'label' => 'Email kontak', 'type' => 'text'),
                array('name' => 'contact_phone', 'label' => 'Telepon', 'type' => 'text'),
                array('name' => 'contact_address', 'label' => 'Alamat', 'type' => 'textarea'),
                array('name' => 'primary_color', 'label' => 'Warna utama', 'type' => 'color'),
                array('name' => 'secondary_color', 'label' => 'Warna sekunder', 'type' => 'color'),
            ),
        );

        if (!isset($fields[$type])) {
            return array();
        }
        if ($type === 'post') {
            $categories = $this->Cms_category_model->get_all(true);
            foreach ($categories as $category) {
                $fields[$type][3]['options'][(string) $category->id] = $category->name;
            }
        }
        foreach ($fields[$type] as &$field) {
            if ($field['type'] === 'select') {
                foreach ($field['options'] as $key => $option) {
                    if (is_array($option) && isset($option['label'])) {
                        $field['options'][$key] = $option['label'];
                    }
                }
            }
        }
        unset($field);
        $definition = $this->_editor_definition($type);
        if ($type !== 'settings' && $definition && $this->db->table_exists($definition['table'])) {
            foreach ($fields[$type] as $index => $field) {
                if (!$this->db->field_exists($field['name'], $definition['table'])) {
                    unset($fields[$type][$index]);
                }
            }
            $fields[$type] = array_values($fields[$type]);
        }
        return $fields[$type];
    }

    private function _editor_title($type, $row)
    {
        if ($type === 'settings') {
            return 'Pengaturan situs';
        }
        return isset($row['title']) && $row['title'] !== '' ? $row['title'] : ucfirst($type);
    }

    private function _editor_delete_upload($path)
    {
        $path = str_replace('\\', '/', (string) $path);
        $upload_url = rtrim(cms_upload_url(), '/') . '/';
        if (strpos($path, $upload_url) === 0) {
            $path = substr($path, strlen($upload_url));
        }
        if (preg_match('#^(images|sliders|videos|documents)/[A-Za-z0-9_.-]+$#', $path)) {
            cms_delete_upload($path);
        }
    }
}
