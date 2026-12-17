<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tbl_laba_rugi_detail_model extends CI_Model
{
    public $table = 'tbl_laba_rugi_detail';
    public $id = 'id';

    function __construct()
    {
        parent::__construct();
        $this->load->helper('laba_rugi_detail');
        labarugi_detail_ensure_table($this);
    }

    function get_by_id($id)
    {
        return $this->db->get_where($this->table, array($this->id => (int) $id))->row();
    }

    function find_existing($uuid_laba_rugi, $nama_laba_rugi, $unit, $jenis_tab)
    {
        $unit_val = ($unit === null || $unit === '') ? null : (string) $unit;
        $this->db->where('uuid_laba_rugi', $uuid_laba_rugi);
        $this->db->where('nama_laba_rugi', $nama_laba_rugi);
        $this->db->where('jenis_tab', $jenis_tab);
        if ($unit_val === null) {
            $this->db->group_start();
            $this->db->where('unit IS NULL', null, false);
            $this->db->or_where('unit', '');
            $this->db->group_end();
        } else {
            $this->db->where('unit', $unit_val);
        }
        return $this->db->get($this->table)->row();
    }

    function upsert(array $data)
    {
        $existing = $this->find_existing(
            $data['uuid_laba_rugi'],
            $data['nama_laba_rugi'],
            isset($data['unit']) ? $data['unit'] : null,
            $data['jenis_tab']
        );

        $now = date('Y-m-d H:i:s');
        $posisi = labarugi_detail_normalize_position(isset($data['posisi']) ? $data['posisi'] : 'debet');
        $is_kredit = $posisi === 'kredit';

        if ($existing) {
            $update = array(
                'tanggal' => $data['tanggal'],
                'date_update' => $now,
            );
            if ($is_kredit) {
                $update['nominal_kredit_update'] = $data['nominal_update'];
                if (isset($data['nominal']) && $existing->nominal_kredit === null) {
                    $update['nominal_kredit'] = $data['nominal'];
                }
                if (array_key_exists('auto_sistem', $data)) {
                    $update['auto_sistem_kredit'] = $data['auto_sistem'];
                }
                if (array_key_exists('status_sync_auto', $data)) {
                    $update['status_sync_auto_kredit'] = (int) $data['status_sync_auto'] === 1 ? 1 : 0;
                }
            } else {
                $update['nominal_update'] = $data['nominal_update'];
                $update['nominal_debet_update'] = $data['nominal_update'];
                if (isset($data['nominal']) && $existing->nominal === null) {
                    $update['nominal'] = $data['nominal'];
                }
                if (isset($data['nominal']) && $existing->nominal_debet === null) {
                    $update['nominal_debet'] = $data['nominal'];
                }
                if (array_key_exists('auto_sistem', $data)) {
                    $update['auto_sistem'] = $data['auto_sistem'];
                    $update['auto_sistem_debet'] = $data['auto_sistem'];
                }
                if (array_key_exists('status_sync_auto', $data)) {
                    $update['status_sync_auto'] = (int) $data['status_sync_auto'] === 1 ? 1 : 0;
                    $update['status_sync_auto_debet'] = (int) $data['status_sync_auto'] === 1 ? 1 : 0;
                }
            }
            if (array_key_exists('keterangan_data', $data)) {
                $update['keterangan_data'] = $data['keterangan_data'];
            }
            $this->db->where($this->id, (int) $existing->id);
            $this->db->update($this->table, $update);
            return (int) $existing->id;
        }

        $insert = array(
            'tanggal' => $data['tanggal'],
            'uuid_laba_rugi' => $data['uuid_laba_rugi'],
            'nama_laba_rugi' => $data['nama_laba_rugi'],
            'unit' => ($data['unit'] === '' ? null : $data['unit']),
            'keterangan_data' => isset($data['keterangan_data']) ? $data['keterangan_data'] : null,
            'jenis_tab' => $data['jenis_tab'],
            'tahun_transaksi' => (int) $data['tahun_transaksi'],
            'bulan_transaksi' => (int) $data['bulan_transaksi'],
            'date_input' => $now,
            'date_update' => $now,
        );
        if ($is_kredit) {
            $insert['nominal_kredit'] = $data['nominal'];
            $insert['nominal_kredit_update'] = $data['nominal_update'];
            $insert['auto_sistem_kredit'] = isset($data['auto_sistem']) ? $data['auto_sistem'] : null;
            $insert['status_sync_auto_kredit'] = isset($data['status_sync_auto']) ? ((int) $data['status_sync_auto'] === 1 ? 1 : 0) : 0;
        } else {
            $insert['nominal'] = $data['nominal'];
            $insert['nominal_update'] = $data['nominal_update'];
            $insert['nominal_debet'] = $data['nominal'];
            $insert['nominal_debet_update'] = $data['nominal_update'];
            $insert['auto_sistem'] = isset($data['auto_sistem']) ? $data['auto_sistem'] : null;
            $insert['auto_sistem_debet'] = isset($data['auto_sistem']) ? $data['auto_sistem'] : null;
            $insert['status_sync_auto'] = isset($data['status_sync_auto']) ? ((int) $data['status_sync_auto'] === 1 ? 1 : 0) : 0;
            $insert['status_sync_auto_debet'] = isset($data['status_sync_auto']) ? ((int) $data['status_sync_auto'] === 1 ? 1 : 0) : 0;
        }
        $this->db->insert($this->table, $insert);
        return (int) $this->db->insert_id();
    }
}
