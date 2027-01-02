<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Backupdatabasepertabel_model extends CI_Model
{
    public $table = 'tbl_backup_database_log';
    public $schedule_table = 'tbl_backup_database_schedule';
    const CHUNK_SIZE = 1000;

    public function __construct()
    {
        parent::__construct();
        $CI =& get_instance();
        if (!in_array(
            $CI->router->fetch_method(),
            array('sync_tables', 'sync_export_sql', 'sync_count'),
            true
        )) {
            $this->ensure_table();
            $this->ensure_schedule_table();
        }
    }

    public function ensure_table()
    {
        if ($this->db->table_exists($this->table)) {
            return;
        }

        $sql = "CREATE TABLE IF NOT EXISTS `{$this->table}` (
            `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `id_users` int(11) DEFAULT NULL,
            `user_name` varchar(190) DEFAULT NULL,
            `folder_name` varchar(255) NOT NULL,
            `folder_path_label` varchar(500) NOT NULL,
            `database_name` varchar(100) NOT NULL,
            `total_tables` int(11) NOT NULL DEFAULT 0,
            `total_files` int(11) NOT NULL DEFAULT 0,
            `status` enum('processing','completed','failed') NOT NULL DEFAULT 'completed',
            `note` text DEFAULT NULL,
            `created_at` datetime NOT NULL,
            `finished_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_created_at` (`created_at`),
            KEY `idx_id_users` (`id_users`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8";

        $this->db->query($sql);
    }

    public function ensure_schedule_table()
    {
        if ($this->db->table_exists($this->schedule_table)) {
            return;
        }

        $sql = "CREATE TABLE IF NOT EXISTS `{$this->schedule_table}` (
            `config_id` tinyint(3) unsigned NOT NULL,
            `enabled` tinyint(1) NOT NULL DEFAULT 0,
            `backup_time` time NOT NULL DEFAULT '02:00:00',
            `tables_json` longtext NOT NULL,
            `last_run_date` date DEFAULT NULL,
            `updated_at` datetime NOT NULL,
            PRIMARY KEY (`config_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8";

        $this->db->query($sql);
        $this->db->query(
            "INSERT IGNORE INTO `{$this->schedule_table}` "
                . "(`config_id`, `enabled`, `backup_time`, `tables_json`, `updated_at`) "
                . "VALUES (1, 0, '02:00:00', '[]', NOW())"
        );
    }

    public function get_schedule()
    {
        $query = $this->db->get_where($this->schedule_table, array('config_id' => 1), 1);
        $row = $query ? $query->row_array() : null;
        if (!$row) {
            return array(
                'enabled' => false,
                'backup_time' => '02:00',
                'tables' => array(),
                'last_run_date' => null,
            );
        }

        $tables = json_decode($row['tables_json'], true);
        return array(
            'enabled' => (bool) $row['enabled'],
            'backup_time' => substr($row['backup_time'], 0, 5),
            'tables' => is_array($tables) ? $tables : array(),
            'last_run_date' => $row['last_run_date'],
        );
    }

    public function save_schedule($enabled, $backup_time, array $tables)
    {
        return $this->db->where('config_id', 1)->update($this->schedule_table, array(
            'enabled' => $enabled ? 1 : 0,
            'backup_time' => $backup_time . ':00',
            'tables_json' => json_encode(array_values($tables)),
            'updated_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function claim_schedule_run($run_date, $backup_time)
    {
        $this->db->where('config_id', 1);
        $this->db->where('enabled', 1);
        $this->db->where('backup_time', $backup_time . ':00');
        $this->db->where(
            '(last_run_date IS NULL OR last_run_date < ' . $this->db->escape($run_date) . ')',
            null,
            false
        );
        $this->db->update($this->schedule_table, array('last_run_date' => $run_date));
        return $this->db->affected_rows() === 1;
    }

    public function insert_log(array $data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_log($id, array $data)
    {
        $this->db->where('id', (int) $id);
        return $this->db->update($this->table, $data);
    }

    public function get_logs($limit = 100)
    {
        $this->db->from($this->table);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit((int) $limit);
        return $this->db->get()->result();
    }

    public function get_database_tables($include_backup_log = false, $for_sync = false)
    {
        $db_name = $this->db->database;
        $query = $this->db->query('SHOW FULL TABLES');
        if (!$query) {
            return false;
        }
        $tables = array();

        foreach ($query->result_array() as $row) {
            $table = array_values($row)[0];
            if (isset($row['Table_type']) && strtoupper($row['Table_type']) === 'VIEW') {
                continue;
            }
            if ($table === $this->schedule_table
                || (!$include_backup_log && $table === $this->table)
            ) {
                continue;
            }
            $count_query = $this->db->query(
                'SELECT COUNT(*) AS cnt FROM ' . $this->db->protect_identifiers($table)
            );
            if (!$count_query) {
                return false;
            }
            $count_row = $count_query->row();
            $row_count = $count_row ? (int) $count_row->cnt : 0;
            $chunk_size = $this->get_export_chunk_size($table);
            $columns = $this->get_table_columns($table);
            if (!is_array($columns)) {
                return false;
            }
            $date_columns = array();
            foreach ($columns as $column) {
                if (preg_match('/^(date|datetime|timestamp)(\b|\(|$)/', strtolower($column['type']))) {
                    $date_columns[] = $column['name'];
                }
            }
            $sync_key = $this->get_sync_key($table, $columns);
            if (!is_array($sync_key)) {
                return false;
            }
            $tables[] = array(
                'name' => $table,
                'row_count' => $row_count,
                'chunk_size' => $chunk_size,
                'chunk_count' => max(1, (int) ceil($row_count / $chunk_size)),
                'date_columns' => $date_columns,
                'sync_key' => $sync_key,
                'columns' => $columns,
            );
        }

        usort($tables, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        return $tables;
    }

    public function get_backup_table_names()
    {
        $query = $this->db->query('SHOW FULL TABLES');
        if (!$query) {
            return false;
        }

        $tables = array();
        foreach ($query->result_array() as $row) {
            $table = array_values($row)[0];
            if (isset($row['Table_type']) && strtoupper($row['Table_type']) !== 'BASE TABLE') {
                continue;
            }
            if ($table === $this->table || $table === $this->schedule_table) {
                continue;
            }
            $tables[] = $table;
        }
        return $tables;
    }

    public function get_table_columns($table)
    {
        if (!$this->db->table_exists($table)) {
            return array();
        }

        $query = $this->db->query(
            'SHOW COLUMNS FROM ' . $this->db->protect_identifiers($table)
        );
        if (!$query) {
            return false;
        }
        $columns = array();
        foreach ($query->result_array() as $column) {
            $columns[] = array(
                'name' => $column['Field'],
                'type' => $column['Type'],
                'collation' => $column['Collation'],
                'null' => $column['Null'],
                'key' => $column['Key'],
                'default' => $column['Default'],
                'extra' => $column['Extra'],
            );
        }

        return $columns;
    }

    public function get_sync_key($table, array $columns)
    {
        $indexes = $this->db->query(
            'SHOW INDEX FROM ' . $this->db->protect_identifiers($table)
        );
        if (!$indexes) {
            return false;
        }

        $keys = array();
        foreach ($indexes->result_array() as $index) {
            if ((int) $index['Non_unique'] !== 0 || empty($index['Column_name'])) {
                continue;
            }
            $name = $index['Key_name'];
            $keys[$name][(int) $index['Seq_in_index']] = $index['Column_name'];
        }
        foreach ($keys as &$key_columns) {
            ksort($key_columns);
            $key_columns = array_values($key_columns);
        }
        unset($key_columns);

        if (isset($keys['PRIMARY'])) {
            return $keys['PRIMARY'];
        }

        $column_nullability = array();
        foreach ($columns as $column) {
            $column_nullability[$column['name']] = $column['null'];
        }
        foreach ($keys as $key_columns) {
            $is_non_nullable = true;
            foreach ($key_columns as $name) {
                if (!isset($column_nullability[$name]) || $column_nullability[$name] !== 'NO') {
                    $is_non_nullable = false;
                    break;
                }
            }
            if ($is_non_nullable) {
                return $key_columns;
            }
        }

        return array();
    }

    public function get_export_chunk_size($table)
    {
        if (!$this->db->table_exists($table)) {
            return self::CHUNK_SIZE;
        }

        $columns = $this->db->query(
            'SHOW COLUMNS FROM ' . $this->db->protect_identifiers($table)
        );

        if ($columns) {
            foreach ($columns->result_array() as $column) {
                $type = strtolower(isset($column['Type']) ? $column['Type'] : '');
                if (preg_match('/^(text|mediumtext|longtext|blob|mediumblob|longblob)(\b|\(|$)/', $type)) {
                    return 100;
                }
            }
        }

        return self::CHUNK_SIZE;
    }

    public function chunk_filename($table, $offset)
    {
        $table = preg_replace('/[^a-zA-Z0-9_]/', '_', $table);
        if ((int) $offset <= 0) {
            return $table . '.sql';
        }

        return $table . '_' . ((int) $offset + 1) . '.sql';
    }

    public function export_table_chunk(
        $table,
        $offset = 0,
        $limit = null,
        $where_sql = '',
        $output_table = null,
        $include_structure = true,
        array $order_by = array()
    )
    {
        $offset = (int) $offset;
        $limit = $limit === null ? self::CHUNK_SIZE : (int) $limit;
        $include_structure = $include_structure && ($offset === 0);
        $newline = "\n";
        $output_table = $output_table === null ? $table : $output_table;
        $output_identifier = $this->db->escape_identifiers($output_table);

        if (!$this->db->table_exists($table)) {
            return false;
        }

        $output = '-- Backup Aneka Dharma' . $newline;
        $output .= '-- Database: ' . $this->db->database . $newline;
        $output .= '-- Table: ' . $table . $newline;
        $output .= '-- Offset: ' . $offset . $newline;
        $output .= '-- Generated: ' . date('Y-m-d H:i:s') . $newline . $newline;
        $output .= 'SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";' . $newline;
        $output .= 'SET time_zone = "+00:00";' . $newline;
        $output .= 'SET NAMES utf8;' . $newline;
        $output .= 'SET foreign_key_checks = 0;' . $newline . $newline;

        if ($include_structure) {
            $create_query = $this->db->query(
                'SHOW CREATE TABLE ' . $this->db->escape_identifiers($this->db->database . '.' . $table)
            );

            if ($create_query === false || $create_query->num_rows() === 0) {
                return false;
            }

            $create_row = $create_query->row_array();
            $create_sql = '';
            $i = 0;
            foreach ($create_row as $val) {
                if ($i++ % 2) {
                    $create_sql = $val;
                    break;
                }
            }

            $create_sql = preg_replace(
                '/^CREATE TABLE\s+(`(?:``|[^`])*`|[^\s(]+)/i',
                'CREATE TABLE ' . $output_identifier,
                $create_sql,
                1
            );
            if ($create_sql === null) {
                return false;
            }

            $output .= 'DROP TABLE IF EXISTS ' . $output_identifier . ';' . $newline . $newline;
            $output .= $create_sql . ';' . $newline . $newline;
        }

        $select_sql = 'SELECT * FROM ' . $this->db->protect_identifiers($table);
        if ($where_sql !== '') {
            $select_sql .= ' WHERE ' . $where_sql;
        }
        if (!empty($order_by)) {
            $select_sql .= ' ORDER BY ' . implode(', ', array_map(array($this->db, 'escape_identifiers'), $order_by));
        }
        $select_sql .= ' LIMIT ' . $limit . ' OFFSET ' . $offset;
        $data_query = $this->db->query($select_sql);

        if ($data_query && $data_query->num_rows() > 0) {
            $field_str = '';
            $is_int = array();
            $include_field = array();
            $table_columns = $this->get_table_columns($table);
            if (!is_array($table_columns)) {
                return false;
            }
            $generated_columns = array();
            foreach ($table_columns as $column) {
                if (preg_match('/\b(VIRTUAL|STORED)\s+GENERATED\b/i', $column['extra'])) {
                    $generated_columns[$column['name']] = true;
                }
            }
            $i = 0;

            while ($field = $data_query->result_id->fetch_field()) {
                $is_int[$i] = in_array(
                    strtolower($field->type),
                    array('tinyint', 'smallint', 'mediumint', 'int', 'bigint'),
                    true
                );
                $include_field[$i] = !isset($generated_columns[$field->name]);
                if ($include_field[$i]) {
                    $field_str .= $this->db->escape_identifiers($field->name) . ', ';
                }
                $i++;
            }
            $field_str = preg_replace('/, $/', '', $field_str);

            foreach ($data_query->result_array() as $row) {
                $val_str = '';
                foreach ($row as $j => $v) {
                    if (empty($include_field[$j])) {
                        continue;
                    }
                    if ($v === null) {
                        $val_str .= 'NULL';
                    } else {
                        $val_str .= ($is_int[$j] === false) ? $this->db->escape($v) : $v;
                    }
                    $val_str .= ', ';
                }
                $val_str = preg_replace('/, $/', '', $val_str);
                $output .= 'INSERT INTO ' . $output_identifier
                    . ' (' . $field_str . ') VALUES (' . $val_str . ');' . $newline;
            }
            $output .= $newline;
        }

        $output .= 'SET foreign_key_checks = 1;' . $newline;

        return $output;
    }
}
