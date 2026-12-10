<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cms_profile_model extends CI_Model
{
    public $content_table = 'cms_profile_content';
    public $documents_table = 'cms_profile_documents';

    public function ensure_schema($legacy_description = '')
    {
        if (!$this->db->table_exists($this->content_table)) {
            $created = $this->db->query(
                "CREATE TABLE IF NOT EXISTS `cms_profile_content` (
                    `id` tinyint(3) unsigned NOT NULL,
                    `description_html` longtext DEFAULT NULL,
                    `updated_at` datetime DEFAULT NULL,
                    `updated_by` int(11) DEFAULT NULL,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            if (!$created) {
                return false;
            }
        }

        if (!$this->db->table_exists($this->documents_table)) {
            $created = $this->db->query(
                "CREATE TABLE IF NOT EXISTS `cms_profile_documents` (
                    `id` int(11) NOT NULL AUTO_INCREMENT,
                    `title` varchar(255) NOT NULL,
                    `original_name` varchar(255) NOT NULL,
                    `file_path` varchar(500) NOT NULL,
                    `mime_type` varchar(150) NOT NULL,
                    `file_size` bigint(20) unsigned NOT NULL DEFAULT 0,
                    `created_at` datetime NOT NULL,
                    `created_by` int(11) DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    KEY `idx_cms_profile_documents_created` (`created_at`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            if (!$created) {
                return false;
            }
        }

        if (!$this->db->get_where($this->content_table, array('id' => 1))->row()) {
            $legacy_description = trim((string) $legacy_description);
            if ($legacy_description !== '') {
                if (strip_tags($legacy_description) === $legacy_description) {
                    $legacy_description = '<p>' . nl2br(htmlspecialchars($legacy_description, ENT_QUOTES, 'UTF-8')) . '</p>';
                } else {
                    $legacy_description = cms_sanitize_html($legacy_description);
                }
            }
            $seeded = $this->db->query(
                'INSERT IGNORE INTO `cms_profile_content` (`id`, `description_html`) VALUES (1, ?)',
                array($legacy_description)
            );
            if (!$seeded) {
                return false;
            }
        }

        return true;
    }

    public function get_description()
    {
        $row = $this->db->get_where($this->content_table, array('id' => 1))->row();
        return $row ? (string) $row->description_html : '';
    }

    public function save_description($description_html, $user_id = null)
    {
        return $this->db
            ->where('id', 1)
            ->update($this->content_table, array(
                'description_html' => $description_html,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $user_id ? (int) $user_id : null,
            ));
    }

    public function get_documents()
    {
        return $this->db
            ->order_by('created_at', 'DESC')
            ->order_by('id', 'DESC')
            ->get($this->documents_table)
            ->result();
    }

    public function get_document($id)
    {
        return $this->db->get_where($this->documents_table, array('id' => (int) $id))->row();
    }

    public function add_document($document)
    {
        if (!$this->db->insert($this->documents_table, $document)) {
            return false;
        }
        return (int) $this->db->insert_id();
    }

    public function delete_document($id)
    {
        return $this->db->delete($this->documents_table, array('id' => (int) $id));
    }
}
