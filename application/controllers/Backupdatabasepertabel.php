<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Backupdatabasepertabel extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->config->load('database_sync', true);

        if (!$this->_is_sync_api_request() && !$this->_is_cron_request()) {
            is_login();
            if (!$this->_has_backup_access()) {
                racode_show_auth_forbidden(
                    'Akses ditolak. Fitur backup hanya tersedia untuk role admin/administrator atau akun yang diizinkan.'
                );
            }
        }
        $this->load->model('Backupdatabasepertabel_model', 'backup_model');
    }

    private function _is_sync_api_request()
    {
        return in_array(
            $this->router->fetch_method(),
            array('sync_tables', 'sync_export_sql', 'sync_count'),
            true
        );
    }

    private function _is_cron_request()
    {
        return is_cli() && $this->router->fetch_method() === 'run_scheduled';
    }

    private function _is_sync_api_authorized()
    {
        $token = trim((string) $this->config->item('database_sync_token', 'database_sync'));
        $request_token = trim((string) $this->input->get_request_header('X-Database-Sync-Token'));

        return strlen($token) >= 32
            && $request_token !== ''
            && hash_equals($token, $request_token);
    }

    private function _has_backup_access()
    {
        $email = strtolower(trim((string) $this->session->userdata('sess_email_user')));
        if ($email === '') {
            $email = strtolower(trim((string) $this->session->userdata('email')));
        }
        if ($email === 'iwanesia.id@gmail.com') {
            return true;
        }

        $user_level_id = $this->session->userdata('sess_id_user_level');
        if ($user_level_id === null || $user_level_id === '') {
            $user_level_id = $this->session->userdata('id_user_level');
        }
        if ($user_level_id === null || $user_level_id === '') {
            return false;
        }

        $user_level = $this->db->select('nama_level')
            ->get_where('tbl_user_level', array(
                'id_user_level' => (int) $user_level_id,
            ), 1)
            ->row();

        return $user_level
            && in_array(
                strtolower(trim((string) $user_level->nama_level)),
                array('admin', 'administrator'),
                true
            );
    }

    public function index()
    {
        $data = array(
            'title' => 'Backup Database Per Tabel',
            'database_name' => $this->db->database,
            'chunk_size' => Backupdatabasepertabel_model::CHUNK_SIZE,
            'backup_logs' => $this->backup_model->get_logs(100),
            'api_get_tables' => site_url('backupdatabasepertabel/get_tables'),
            'api_export_sql' => site_url('backupdatabasepertabel/export_sql'),
            'api_save_log' => site_url('backupdatabasepertabel/save_log'),
            'api_update_log' => site_url('backupdatabasepertabel/update_log'),
            'api_get_schedule' => site_url('backupdatabasepertabel/get_schedule'),
            'api_save_schedule' => site_url('backupdatabasepertabel/save_schedule'),
        );

        $this->template->load(
            'anekadharma/adminlte310_anekadharma_topnav_aside',
            'anekadharma/backupdatabasepertabel/adminlte310_backupdatabasepertabel',
            $data
        );
    }

    public function get_schedule()
    {
        $tables = $this->backup_model->get_backup_table_names();
        if (!is_array($tables)) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal membaca daftar tabel database.'), 500);
            return;
        }
        $this->_json_response(array(
            'success' => true,
            'schedule' => $this->backup_model->get_schedule(),
            'tables' => $tables,
        ));
    }

    public function save_schedule()
    {
        if ($this->input->method(true) !== 'POST') {
            $this->_json_response(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }

        $payload = json_decode(file_get_contents('php://input'), true);
        if (!is_array($payload)) {
            $payload = $this->input->post(null, true);
        }

        $enabled = isset($payload['enabled'])
            && in_array($payload['enabled'], array(true, 1, '1', 'true'), true);
        $backup_time = isset($payload['backup_time']) ? trim((string) $payload['backup_time']) : '';
        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $backup_time)) {
            $this->_json_response(array('success' => false, 'message' => 'Waktu backup tidak valid.'), 400);
            return;
        }

        $tables = isset($payload['tables']) ? $payload['tables'] : array();
        if (!is_array($tables) || count($tables) > 1000) {
            $this->_json_response(array('success' => false, 'message' => 'Daftar tabel tidak valid.'), 400);
            return;
        }

        $available_tables = $this->backup_model->get_backup_table_names();
        if (!is_array($available_tables)) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal membaca daftar tabel database.'), 500);
            return;
        }
        $selected_tables = array();
        foreach ($tables as $table) {
            if (!is_string($table) || !in_array($table, $available_tables, true)
                || $table === $this->backup_model->table
            ) {
                $this->_json_response(array('success' => false, 'message' => 'Pilihan tabel tidak valid.'), 400);
                return;
            }
            if (!in_array($table, $selected_tables, true)) {
                $selected_tables[] = $table;
            }
        }
        if ($enabled && empty($selected_tables)) {
            $this->_json_response(array('success' => false, 'message' => 'Pilih minimal satu tabel untuk backup terjadwal.'), 400);
            return;
        }

        if (!$this->backup_model->save_schedule($enabled, $backup_time, $selected_tables)) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal menyimpan jadwal backup.'), 500);
            return;
        }

        $this->_json_response(array(
            'success' => true,
            'message' => 'Jadwal backup berhasil disimpan.',
            'schedule' => $this->backup_model->get_schedule(),
        ));
    }

    public function run_scheduled()
    {
        if (!is_cli()) {
            show_error('Perintah ini hanya dapat dijalankan melalui CLI.', 403);
            return;
        }

        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');

        $schedule = $this->backup_model->get_schedule();
        $run_date = date('Y-m-d');
        $run_time = date('H:i');
        if (!$schedule['enabled']) {
            echo "Backup terjadwal tidak aktif.\n";
            return;
        }
        if ($schedule['backup_time'] !== $run_time) {
            echo "Belum waktunya backup (" . $schedule['backup_time'] . ").\n";
            return;
        }
        if (!$this->backup_model->claim_schedule_run($run_date, $run_time)) {
            echo "Backup untuk jadwal hari ini sudah dijalankan.\n";
            return;
        }

        $this->_run_scheduled_backup($schedule['tables']);
    }

    private function _run_scheduled_backup(array $tables)
    {
        $run_at = date('Ymd_His');
        $folder_name = 'BD_anekadharma_' . $run_at;
        $backup_root = APPPATH . 'cache' . DIRECTORY_SEPARATOR . 'database_backups';
        $folder_path = $backup_root . DIRECTORY_SEPARATOR . $folder_name;
        $log_id = $this->backup_model->insert_log(array(
            'id_users' => null,
            'user_name' => 'Cron Job',
            'folder_name' => $folder_name,
            'folder_path_label' => $folder_path,
            'database_name' => $this->db->database,
            'total_tables' => count($tables),
            'total_files' => 0,
            'status' => 'processing',
            'note' => 'Backup terjadwal dimulai.',
            'created_at' => date('Y-m-d H:i:s'),
            'finished_at' => null,
        ));
        if (!$log_id) {
            echo "Gagal mencatat proses backup pada riwayat.\n";
            return;
        }

        if (!is_dir($backup_root) && !@mkdir($backup_root, 0700, true) && !is_dir($backup_root)) {
            $this->_finish_scheduled_backup($log_id, 'failed', 0, 'Gagal membuat direktori backup.');
            echo "Gagal membuat direktori backup: " . $backup_root . "\n";
            return;
        }
        if (!@mkdir($folder_path, 0700) || !is_dir($folder_path)) {
            $this->_finish_scheduled_backup($log_id, 'failed', 0, 'Gagal membuat folder backup.');
            echo "Gagal membuat folder backup: " . $folder_path . "\n";
            return;
        }

        if (empty($tables)) {
            $this->_finish_scheduled_backup($log_id, 'failed', 0, 'Tidak ada tabel yang dipilih untuk backup.');
            echo "Backup gagal: tidak ada tabel yang dipilih.\n";
            return;
        }

        $available_tables = $this->backup_model->get_backup_table_names();
        if (!is_array($available_tables)) {
            $this->_finish_scheduled_backup($log_id, 'failed', 0, 'Gagal membaca daftar tabel database.');
            echo "Backup gagal: tidak dapat membaca daftar tabel.\n";
            return;
        }
        foreach ($tables as $table) {
            if (!is_string($table) || $table === $this->backup_model->table
                || !in_array($table, $available_tables, true)
            ) {
                $this->_finish_scheduled_backup($log_id, 'failed', 0, 'Tabel konfigurasi tidak valid atau sudah tidak ada: ' . (string) $table);
                echo "Backup gagal: tabel konfigurasi tidak valid.\n";
                return;
            }
        }

        $total_files = 0;
        foreach ($tables as $table) {
            $count_query = $this->db->query(
                'SELECT COUNT(*) AS cnt FROM ' . $this->db->protect_identifiers($table)
            );
            if (!$count_query || !$count_query->row()) {
                $this->_finish_scheduled_backup($log_id, 'failed', $total_files, 'Gagal menghitung data tabel ' . $table . '.');
                echo "Backup gagal: tidak dapat menghitung tabel " . $table . ".\n";
                return;
            }

            $row_count = (int) $count_query->row()->cnt;
            $chunk_size = $this->backup_model->get_export_chunk_size($table);
            $file_path = $folder_path . DIRECTORY_SEPARATOR . $this->backup_model->chunk_filename($table, 0);
            $handle = @fopen($file_path, 'wb');
            if ($handle === false) {
                $this->_finish_scheduled_backup($log_id, 'failed', $total_files, 'Gagal membuat file backup tabel ' . $table . '.');
                echo "Backup gagal: tidak dapat membuat file untuk tabel " . $table . ".\n";
                return;
            }

            $offset = 0;
            do {
                $sql = $this->backup_model->export_table_chunk($table, $offset, $chunk_size);
                if ($sql === false || !$this->_write_backup_chunk($handle, $sql)) {
                    fclose($handle);
                    $this->_finish_scheduled_backup($log_id, 'failed', $total_files, 'Gagal mengekspor tabel ' . $table . '.');
                    echo "Backup gagal saat mengekspor tabel " . $table . ".\n";
                    return;
                }
                $offset += $chunk_size;
            } while ($offset < $row_count);
            fclose($handle);
            $total_files++;
            echo "Selesai: " . $table . "\n";
        }

        $this->_finish_scheduled_backup(
            $log_id,
            'completed',
            $total_files,
            'Backup terjadwal selesai.'
        );
        echo "Backup terjadwal selesai. Folder: " . $folder_path . "\n";
    }

    private function _write_backup_chunk($handle, $contents)
    {
        $length = strlen($contents);
        $written = 0;
        while ($written < $length) {
            $result = fwrite($handle, substr($contents, $written));
            if ($result === false || $result === 0) {
                return false;
            }
            $written += $result;
        }
        return true;
    }

    private function _finish_scheduled_backup($log_id, $status, $total_files, $note)
    {
        $this->backup_model->update_log($log_id, array(
            'status' => $status,
            'total_files' => $total_files,
            'note' => $note,
            'finished_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function get_tables()
    {
        $tables = $this->backup_model->get_database_tables();
        if (!is_array($tables)) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal membaca daftar tabel database.'), 500);
            return;
        }
        $this->_json_response(array(
            'success' => true,
            'database' => $this->db->database,
            'chunk_size' => Backupdatabasepertabel_model::CHUNK_SIZE,
            'tables' => $tables,
        ));
    }

    public function sync_tables()
    {
        if (!$this->_is_sync_api_authorized()) {
            $this->_json_response(array('success' => false, 'message' => 'Akses sinkronisasi ditolak.'), 403);
            return;
        }
        if ($this->input->method(true) !== 'GET') {
            $this->_json_response(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }

        $tables = $this->backup_model->get_database_tables(true, true);
        if (!is_array($tables)) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal membaca daftar tabel live.'), 500);
            return;
        }
        $this->_json_response(array(
            'success' => true,
            'database' => $this->db->database,
            'tables' => $tables,
        ));
    }

    public function sync_export_sql()
    {
        if (!$this->_is_sync_api_authorized()) {
            $this->_json_response(array('success' => false, 'message' => 'Akses sinkronisasi ditolak.'), 403);
            return;
        }
        if ($this->input->method(true) !== 'GET') {
            $this->_json_response(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }

        $table = $this->input->get('table', true);
        $offset = $this->input->get('offset');
        if (!is_string($table) || $table === '' || !is_numeric($offset) || (int) $offset < 0) {
            $this->_json_response(array('success' => false, 'message' => 'Parameter tabel atau offset tidak valid.'), 400);
            return;
        }
        if (!$this->db->table_exists($table)) {
            $this->_json_response(array('success' => false, 'message' => 'Tabel tidak ditemukan.'), 404);
            return;
        }

        $where_sql = '';
        $filter_error = $this->_get_sync_filter(
            $table,
            $this->input->get('date_column', true),
            $this->input->get('start_at', true),
            $this->input->get('end_at', true),
            $where_sql
        );
        if ($filter_error !== null) {
            $this->_json_response(array('success' => false, 'message' => $filter_error), 400);
            return;
        }
        $output_table = $this->input->get('output_table', true);
        if (!is_string($output_table) || !preg_match('/^[A-Za-z0-9_$-]{1,64}$/', $output_table)) {
            $this->_json_response(array('success' => false, 'message' => 'Nama tabel sementara tidak valid.'), 400);
            return;
        }
        $include_structure = $this->input->get('include_structure');
        if ($include_structure === null) {
            $include_structure = '1';
        }
        if (!in_array((string) $include_structure, array('0', '1'), true)) {
            $this->_json_response(array('success' => false, 'message' => 'Mode struktur tabel tidak valid.'), 400);
            return;
        }

        $chunk_size = $this->backup_model->get_export_chunk_size($table);
        $columns = $this->backup_model->get_table_columns($table);
        if (!is_array($columns)) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal membaca struktur tabel live.'), 500);
            return;
        }
        $sync_key = $this->backup_model->get_sync_key($table, $columns);
        if (!is_array($sync_key)) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal membaca key unik tabel live.'), 500);
            return;
        }
        $sql = $this->backup_model->export_table_chunk(
            $table,
            (int) $offset,
            $chunk_size,
            $where_sql,
            $output_table,
            $include_structure === '1',
            $sync_key
        );
        if ($sql === false) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal mengekspor tabel.'), 500);
            return;
        }

        $this->_json_response(array(
            'success' => true,
            'table' => $table,
            'offset' => (int) $offset,
            'chunk_size' => $chunk_size,
            'sql_base64' => base64_encode($sql),
        ));
    }

    public function sync_count()
    {
        if (!$this->_is_sync_api_authorized()) {
            $this->_json_response(array('success' => false, 'message' => 'Akses sinkronisasi ditolak.'), 403);
            return;
        }
        if ($this->input->method(true) !== 'GET') {
            $this->_json_response(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }

        $table = $this->input->get('table', true);
        if (!is_string($table) || $table === '' || !$this->db->table_exists($table)) {
            $this->_json_response(array('success' => false, 'message' => 'Tabel tidak ditemukan.'), 404);
            return;
        }

        $where_sql = '';
        $filter_error = $this->_get_sync_filter(
            $table,
            $this->input->get('date_column', true),
            $this->input->get('start_at', true),
            $this->input->get('end_at', true),
            $where_sql
        );
        if ($filter_error !== null) {
            $this->_json_response(array('success' => false, 'message' => $filter_error), 400);
            return;
        }

        $sql = 'SELECT COUNT(*) AS cnt FROM ' . $this->db->protect_identifiers($table);
        if ($where_sql !== '') {
            $sql .= ' WHERE ' . $where_sql;
        }
        $count_query = $this->db->query($sql);
        if (!$count_query) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal menghitung record tabel live.'), 500);
            return;
        }
        $row = $count_query->row();
        if (!$row) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal menghitung record tabel live.'), 500);
            return;
        }
        $this->_json_response(array(
            'success' => true,
            'table' => $table,
            'row_count' => (int) $row->cnt,
        ));
    }

    private function _get_sync_filter($table, $date_column, $start_at, $end_at, &$where_sql)
    {
        $has_filter = $date_column !== null || $start_at !== null || $end_at !== null;
        if (!$has_filter) {
            $where_sql = '';
            return null;
        }
        if (!is_string($date_column) || $date_column === ''
            || !is_string($start_at) || !is_string($end_at)
            || !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $start_at)
            || !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $end_at)
            || $start_at >= $end_at
        ) {
            return 'Filter tanggal sinkronisasi tidak valid.';
        }

        $columns = $this->backup_model->get_table_columns($table);
        if (!is_array($columns)) {
            return 'Gagal membaca struktur kolom tabel live.';
        }
        $is_date_column = false;
        foreach ($columns as $column) {
            if ($column['name'] === $date_column
                && preg_match('/^(date|datetime|timestamp)(\b|\(|$)/', strtolower($column['type']))
            ) {
                $is_date_column = true;
                break;
            }
        }
        if (!$is_date_column) {
            return 'Kolom tanggal tidak ditemukan atau bukan kolom DATE/DATETIME/TIMESTAMP.';
        }
        if (!$this->db->query("SET time_zone = '+07:00'")) {
            return 'Gagal mengatur zona waktu koneksi live ke Asia/Jakarta.';
        }

        $where_sql = $this->db->escape_identifiers($date_column)
            . ' >= ' . $this->db->escape($start_at)
            . ' AND ' . $this->db->escape_identifiers($date_column)
            . ' < ' . $this->db->escape($end_at);
        return null;
    }

    public function export_sql()
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');

        $table = $this->input->get('table', true);
        $offset = (int) $this->input->get('offset');

        if ($table === null || $table === '') {
            $this->_json_response(array('success' => false, 'message' => 'Nama tabel wajib diisi.'), 400);
            return;
        }

        if (!$this->db->table_exists($table)) {
            $this->_json_response(array('success' => false, 'message' => 'Tabel tidak ditemukan.'), 404);
            return;
        }

        $chunk_size = $this->backup_model->get_export_chunk_size($table);
        $sql = $this->backup_model->export_table_chunk($table, $offset, $chunk_size);
        if ($sql === false) {
            $this->_json_response(array('success' => false, 'message' => 'Gagal mengekspor tabel.'), 500);
            return;
        }

        $this->_json_response(array(
            'success' => true,
            'table' => $table,
            'offset' => $offset,
            'filename' => $this->backup_model->chunk_filename($table, $offset),
            'sql' => $sql,
        ));
    }

    public function save_log()
    {
        if ($this->input->method(true) !== 'POST') {
            $this->_json_response(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }

        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);
        if (!is_array($payload)) {
            $payload = $this->input->post(null, true);
        }

        $folder_name = isset($payload['folder_name']) ? trim($payload['folder_name']) : '';
        $folder_path_label = isset($payload['folder_path_label']) ? trim($payload['folder_path_label']) : $folder_name;

        if ($folder_name === '') {
            $this->_json_response(array('success' => false, 'message' => 'Folder backup wajib diisi.'), 400);
            return;
        }

        $now = date('Y-m-d H:i:s');
        $log_id = $this->backup_model->insert_log(array(
            'id_users' => $this->session->userdata('id_users'),
            'user_name' => $this->session->userdata('full_name') ?: $this->session->userdata('email'),
            'folder_name' => $folder_name,
            'folder_path_label' => $folder_path_label,
            'database_name' => $this->db->database,
            'total_tables' => isset($payload['total_tables']) ? (int) $payload['total_tables'] : 0,
            'total_files' => isset($payload['total_files']) ? (int) $payload['total_files'] : 0,
            'status' => isset($payload['status']) ? $payload['status'] : 'processing',
            'note' => isset($payload['note']) ? $payload['note'] : null,
            'created_at' => $now,
            'finished_at' => null,
        ));

        $this->_json_response(array(
            'success' => true,
            'log_id' => $log_id,
            'message' => 'Log backup tersimpan.',
        ));
    }

    public function update_log()
    {
        if ($this->input->method(true) !== 'POST') {
            $this->_json_response(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }

        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);
        if (!is_array($payload)) {
            $payload = $this->input->post(null, true);
        }

        $log_id = isset($payload['log_id']) ? (int) $payload['log_id'] : 0;
        if ($log_id <= 0) {
            $this->_json_response(array('success' => false, 'message' => 'Log ID tidak valid.'), 400);
            return;
        }

        $update = array();
        if (isset($payload['status'])) {
            $update['status'] = $payload['status'];
        }
        if (isset($payload['total_files'])) {
            $update['total_files'] = (int) $payload['total_files'];
        }
        if (isset($payload['note'])) {
            $update['note'] = $payload['note'];
        }
        if (isset($payload['status']) && in_array($payload['status'], array('completed', 'failed'), true)) {
            $update['finished_at'] = date('Y-m-d H:i:s');
        }

        $this->backup_model->update_log($log_id, $update);

        $this->_json_response(array(
            'success' => true,
            'message' => 'Log backup diperbarui.',
        ));
    }

    public function json_logs()
    {
        $logs = $this->backup_model->get_logs(100);
        $rows = array();

        foreach ($logs as $log) {
            $rows[] = array(
                'id' => (int) $log->id,
                'created_at' => $log->created_at,
                'finished_at' => $log->finished_at,
                'user_name' => $log->user_name,
                'folder_name' => $log->folder_name,
                'folder_path_label' => $log->folder_path_label,
                'database_name' => $log->database_name,
                'total_tables' => (int) $log->total_tables,
                'total_files' => (int) $log->total_files,
                'status' => $log->status,
                'note' => $log->note,
            );
        }

        $this->_json_response(array(
            'success' => true,
            'logs' => $rows,
        ));
    }

    private function _json_response(array $data, $http_code = 200)
    {
        $json = json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE
        );
        if ($json === false) {
            $json = json_encode(array(
                'success' => false,
                'message' => 'Respons backup tidak dapat dikodekan ke JSON.',
            ));
            $http_code = 500;
        }

        $this->output
            ->set_status_header($http_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output($json);
    }
}
