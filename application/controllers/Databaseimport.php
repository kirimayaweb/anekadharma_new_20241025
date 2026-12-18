<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Databaseimport extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->_is_local_request()) {
            $this->_json(array(
                'success' => false,
                'message' => 'Fitur import database hanya tersedia di localhost/XAMPP lokal.',
            ), 403);
            $this->output->_display();
            exit;
        }
        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');
    }

    public function index()
    {
        $data = array(
            'title' => 'Import Database',
            'database_name' => $this->db->database,
            'databases' => $this->_get_databases(),
        );
        $this->load->view('anekadharma/databaseimport/adminlte310_databaseimport', $data);
    }

    public function process()
    {
        if ($this->input->method(true) !== 'POST') {
            $this->_json(array('success' => false, 'message' => 'Method not allowed.'), 405);
            return;
        }

        $target_database = trim((string) $this->input->post('target_database', true));
        if (!preg_match('/^[A-Za-z0-9_$-]+$/', $target_database)) {
            $this->_json(array(
                'success' => false,
                'message' => 'Nama database hanya boleh memakai huruf, angka, garis bawah, strip, atau tanda $.',
            ), 400);
            return;
        }

        $system_databases = array('information_schema', 'mysql', 'performance_schema', 'sys');
        if (in_array(strtolower($target_database), $system_databases, true)) {
            $this->_json(array('success' => false, 'message' => 'Database sistem tidak boleh dijadikan target import.'), 400);
            return;
        }

        if (empty($_FILES['backup_files']) || empty($_FILES['backup_files']['name'])) {
            $this->_json(array('success' => false, 'message' => 'Pilih minimal satu file .sql atau .zip.'), 400);
            return;
        }

        $create_database = (string) $this->input->post('create_database') === '1';
        $mysqli = $this->_connect_server();
        if ($mysqli === false) {
            return;
        }

        if (!mysqli_set_charset($mysqli, 'utf8')) {
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => 'Gagal mengatur karakter UTF-8 untuk MySQL.'), 500);
            return;
        }

        $exists = $mysqli->query('SHOW DATABASES');
        $database_exists = false;
        if ($exists) {
            while ($row = $exists->fetch_row()) {
                if ($row[0] === $target_database) {
                    $database_exists = true;
                    break;
                }
            }
        }

        if (!$database_exists && !$create_database) {
            $mysqli->close();
            $this->_json(array(
                'success' => false,
                'message' => 'Database "' . $target_database . '" belum ada. Aktifkan pilihan membuat database baru.',
            ), 400);
            return;
        }

        if (!$database_exists) {
            $escaped_database = '`' . str_replace('`', '``', $target_database) . '`';
            if (!$mysqli->query('CREATE DATABASE IF NOT EXISTS ' . $escaped_database
                . ' CHARACTER SET utf8 COLLATE utf8_general_ci')) {
                $error = $mysqli->error;
                $mysqli->close();
                $this->_json(array('success' => false, 'message' => 'Gagal membuat database: ' . $error), 500);
                return;
            }
        }

        if (!$mysqli->select_db($target_database)) {
            $error = $mysqli->error;
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => 'Gagal membuka database: ' . $error), 500);
            return;
        }

        $sql_files = array();
        $temp_dir = null;
        $extract_dir = null;
        $error_message = null;
        $file_count = count((array) $_FILES['backup_files']['name']);

        for ($i = 0; $i < $file_count; $i++) {
            if (!isset($_FILES['backup_files']['name'][$i])) {
                continue;
            }

            $name = (string) $_FILES['backup_files']['name'][$i];
            $tmp_name = (string) $_FILES['backup_files']['tmp_name'][$i];
            $error = (int) $_FILES['backup_files']['error'][$i];

            if ($error !== UPLOAD_ERR_OK) {
                $error_message = 'Upload gagal untuk "' . $name . '".';
                break;
            }
            if (!is_uploaded_file($tmp_name)) {
                $error_message = 'File "' . $name . '" bukan file upload yang valid.';
                break;
            }

            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if ($extension === 'sql') {
                $copied = tempnam(sys_get_temp_dir(), 'ad_sql_');
                if ($copied === false || !copy($tmp_name, $copied)) {
                    $error_message = 'Gagal menyiapkan file SQL "' . $name . '".';
                    break;
                }
                $sql_files[] = array('path' => $copied, 'name' => basename($name), 'temporary' => true);
            } elseif ($extension === 'zip') {
                if (!class_exists('ZipArchive')) {
                    $error_message = 'Ekstensi PHP ZipArchive belum aktif di server.';
                    break;
                }

                $zip = new ZipArchive();
                if ($zip->open($tmp_name) !== true) {
                    $error_message = 'File ZIP "' . $name . '" tidak dapat dibuka.';
                    break;
                }

                if ($extract_dir === null) {
                    $extract_dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ad_import_' . uniqid('', true);
                    mkdir($extract_dir, 0700, true);
                }

                $entry_count = 0;
                $total_size = 0;
                for ($z = 0; $z < $zip->numFiles; $z++) {
                    $entry_name = $zip->getNameIndex($z);
                    if (substr($entry_name, -1) === '/' || substr($entry_name, -1) === '\\') {
                        continue;
                    }

                    $entry_extension = strtolower(pathinfo($entry_name, PATHINFO_EXTENSION));
                    if ($entry_extension !== 'sql') {
                        continue;
                    }

                    $stat = $zip->statIndex($z);
                    $entry_count++;
                    $total_size += isset($stat['size']) ? (int) $stat['size'] : 0;
                    if ($entry_count > 10000 || $total_size > 500 * 1024 * 1024) {
                        $error_message = 'ZIP "' . $name . '" terlalu besar atau mengandung terlalu banyak file SQL.';
                        break 2;
                    }

                    $safe_name = preg_replace('/[^A-Za-z0-9_.-]/', '_', basename(str_replace('\\', '/', $entry_name)));
                    if ($safe_name === '' || $safe_name === '.' || $safe_name === '..') {
                        $safe_name = 'backup_' . $z . '.sql';
                    }
                    $destination = $extract_dir . DIRECTORY_SEPARATOR . $safe_name;
                    $destination_dir = dirname($destination);
                    if (!is_dir($destination_dir)) {
                        mkdir($destination_dir, 0700, true);
                    }

                    $content = $zip->getFromIndex($z);
                    if ($content === false || file_put_contents($destination, $content) === false) {
                        $error_message = 'Gagal mengekstrak "' . $entry_name . '" dari ZIP.';
                        break 2;
                    }

                    $sql_files[] = array(
                        'path' => $destination,
                        'name' => basename($entry_name),
                        'temporary' => false,
                    );
                }
                $zip->close();
            } else {
                $error_message = 'File "' . $name . '" harus berformat .sql atau .zip.';
                break;
            }
        }

        if ($error_message !== null) {
            $this->_cleanup_sql_files($sql_files);
            if ($extract_dir !== null) {
                $this->_remove_directory($extract_dir);
            }
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => $error_message), 400);
            return;
        }

        if (empty($sql_files)) {
            $this->_cleanup_sql_files($sql_files);
            if ($extract_dir !== null) {
                $this->_remove_directory($extract_dir);
            }
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => 'Tidak ditemukan file .sql di dalam upload.'), 400);
            return;
        }

        usort($sql_files, function ($a, $b) {
            return strnatcasecmp($a['name'], $b['name']);
        });

        $imported_files = 0;
        $executed_queries = 0;
        $failed_file = null;
        $failed_message = null;

        foreach ($sql_files as $sql_file) {
            $sql = file_get_contents($sql_file['path']);
            if ($sql === false || trim($sql) === '') {
                $failed_file = $sql_file['name'];
                $failed_message = 'File SQL kosong atau tidak dapat dibaca.';
                break;
            }

            if (!$mysqli->multi_query($sql)) {
                $failed_file = $sql_file['name'];
                $failed_message = $mysqli->error;
                break;
            }

            do {
                if ($result = $mysqli->store_result()) {
                    $result->free();
                }
                $executed_queries++;
            } while ($mysqli->more_results() && $mysqli->next_result());

            if ($mysqli->errno) {
                $failed_file = $sql_file['name'];
                $failed_message = $mysqli->error;
                break;
            }

            $imported_files++;
        }

        $this->_cleanup_sql_files($sql_files);
        if ($extract_dir !== null) {
            $this->_remove_directory($extract_dir);
        }

        $mysqli->close();

        if ($failed_file !== null) {
            $this->_json(array(
                'success' => false,
                'message' => 'Import berhenti pada "' . $failed_file . '": ' . $failed_message,
                'database' => $target_database,
                'imported_files' => $imported_files,
                'executed_queries' => $executed_queries,
            ), 500);
            return;
        }

        $this->_json(array(
            'success' => true,
            'message' => 'Import database selesai.',
            'database' => $target_database,
            'imported_files' => $imported_files,
            'executed_queries' => $executed_queries,
        ));
    }

    private function _get_databases()
    {
        $mysqli = $this->_connect_server();
        if ($mysqli === false) {
            return array();
        }

        $rows = $mysqli->query('SHOW DATABASES');
        if (!$rows) {
            $mysqli->close();
            return array();
        }

        $excluded = array('information_schema', 'mysql', 'performance_schema', 'sys');
        $databases = array();

        while ($row = $rows->fetch_row()) {
            $name = $row[0];
            if (!in_array(strtolower($name), $excluded, true)) {
                $databases[] = $name;
            }
        }
        $rows->free();
        $mysqli->close();
        sort($databases, SORT_NATURAL);
        return $databases;
    }

    private function _is_local_request()
    {
        $remote_address = isset($_SERVER['REMOTE_ADDR']) ? strtolower(trim((string) $_SERVER['REMOTE_ADDR'])) : '';
        $host = isset($_SERVER['HTTP_HOST']) ? strtolower(trim((string) $_SERVER['HTTP_HOST'])) : '';
        $server_name = isset($_SERVER['SERVER_NAME']) ? strtolower(trim((string) $_SERVER['SERVER_NAME'])) : '';
        $host_name = preg_replace('/:\\d+$/', '', $host);
        $server_name = preg_replace('/:\\d+$/', '', $server_name);

        $local_addresses = array('127.0.0.1', '::1', '0:0:0:0:0:0:0:1');
        $local_hosts = array('localhost', '127.0.0.1', '::1');

        $local_address = in_array($remote_address, $local_addresses, true);
        $local_host = in_array($host_name, $local_hosts, true)
            || in_array($server_name, $local_hosts, true);

        return $local_address && $local_host;
    }

    private function _connect_server()
    {
        $hostname = isset($this->db->hostname) ? $this->db->hostname : 'localhost';
        $username = isset($this->db->username) ? $this->db->username : 'root';
        $password = isset($this->db->password) ? $this->db->password : '';
        $port = isset($this->db->port) ? (int) $this->db->port : 3306;

        $host_parts = explode(':', $hostname);
        if (count($host_parts) === 2 && is_numeric($host_parts[1])) {
            $hostname = $host_parts[0];
            $port = (int) $host_parts[1];
        }

        $mysqli = mysqli_init();
        if (!$mysqli) {
            $this->_json(array('success' => false, 'message' => 'Gagal menginisialisasi koneksi MySQL.'), 500);
            return false;
        }

        if (!@$mysqli->real_connect($hostname, $username, $password, null, $port)) {
            $error = $mysqli->connect_error ?: 'Koneksi MySQL gagal.';
            $mysqli->close();
            $this->_json(array('success' => false, 'message' => $error), 500);
            return false;
        }

        return $mysqli;
    }

    private function _cleanup_sql_files(array $sql_files)
    {
        foreach ($sql_files as $sql_file) {
            if (!empty($sql_file['temporary']) && is_file($sql_file['path'])) {
                unlink($sql_file['path']);
            }
        }
    }

    private function _remove_directory($directory)
    {
        if (!is_dir($directory)) {
            return;
        }

        $items = scandir($directory);
        if ($items === false) {
            return;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $directory . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                $this->_remove_directory($path);
            } elseif (is_file($path)) {
                unlink($path);
            }
        }
        rmdir($directory);
    }

    private function _json(array $data, $http_code = 200)
    {
        $this->output
            ->set_status_header($http_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE));
    }
}
