<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kasir_model extends CI_Model
{
    private $sales_table = 'kasir_penjualan';
    private $details_table = 'kasir_penjualan_detail';

    public function __construct()
    {
        parent::__construct();
        $this->ensure_delivery_columns();
    }

    private function ensure_delivery_columns()
    {
        if (!$this->db->table_exists($this->sales_table)) {
            return;
        }

        $columns = array(
            'spop' => "ADD `spop` VARCHAR(100) NOT NULL DEFAULT ''",
            'nmrpesan' => "ADD `nmrpesan` VARCHAR(100) NOT NULL DEFAULT ''",
            'uuid_unit' => "ADD `uuid_unit` VARCHAR(100) NOT NULL DEFAULT ''",
            'unit_nama' => "ADD `unit_nama` VARCHAR(255) NOT NULL DEFAULT ''",
            'uuid_konsumen' => "ADD `uuid_konsumen` VARCHAR(100) NOT NULL DEFAULT ''",
            'konsumen_nama' => "ADD `konsumen_nama` VARCHAR(255) NOT NULL DEFAULT ''",
            'tgl_kirim' => "ADD `tgl_kirim` DATE NULL",
        );

        foreach ($columns as $name => $definition) {
            if (!$this->db->field_exists($name, $this->sales_table)) {
                $this->db->query('ALTER TABLE `' . $this->sales_table . '` ' . $definition);
            }
        }
    }

    private function parse_number($value)
    {
        $value = preg_replace('/[^0-9,.\-]/', '', trim((string) $value));
        if ($value === '' || $value === '-') {
            return 0;
        }

        $comma = strrpos($value, ',');
        $dot = strrpos($value, '.');
        if ($comma !== false && $dot !== false) {
            if ($comma > $dot) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif ($comma !== false) {
            $digits_after = strlen($value) - $comma - 1;
            $value = $digits_after === 3
                ? str_replace(',', '', $value)
                : str_replace(',', '.', $value);
        } elseif ($dot !== false && strlen($value) - $dot - 1 === 3) {
            $value = str_replace('.', '', $value);
        }

        return is_numeric($value) ? (float) $value : 0;
    }

    private function lookup_inventory($value, $kind)
    {
        $this->db->from('persediaan');
        if ($kind === 'uuid') {
            $this->db->where('uuid_barang', $value);
        } elseif ($kind === 'code') {
            $this->db->group_start()
                ->where('kode_barang', $value)
                ->or_where('kode', $value)
                ->group_end();
        } else {
            $this->db->where('id', (int) $value);
        }

        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        return $this->db->get()->row();
    }

    private function inventory_rows($product, $lock = false)
    {
        if (!empty($product->uuid_barang)) {
            $sql = 'SELECT * FROM `persediaan` WHERE `uuid_barang` = ? ORDER BY `id` ASC';
            return $this->db->query($sql . ($lock ? ' FOR UPDATE' : ''), array($product->uuid_barang))->result();
        }

        if (!empty($product->kode_barang)) {
            $sql = 'SELECT * FROM `persediaan` WHERE `kode_barang` = ? ORDER BY `id` ASC';
            return $this->db->query($sql . ($lock ? ' FOR UPDATE' : ''), array($product->kode_barang))->result();
        }

        if (!empty($product->kode)) {
            $sql = 'SELECT * FROM `persediaan` WHERE `kode` = ? ORDER BY `id` ASC';
            return $this->db->query($sql . ($lock ? ' FOR UPDATE' : ''), array($product->kode))->result();
        }

        $sql = 'SELECT * FROM `persediaan` WHERE `id` = ?' . ($lock ? ' FOR UPDATE' : '');
        return $this->db->query($sql, array((int) $product->id))->result();
    }

    private function lot_available($lot)
    {
        $stock = $this->parse_number($lot->total_10)
            - $this->parse_number($lot->penjualan)
            - $this->parse_number(isset($lot->pecah_satuan) ? $lot->pecah_satuan : 0)
            - $this->parse_number(isset($lot->bahan_produksi) ? $lot->bahan_produksi : 0);
        return max(0, (int) floor($stock));
    }

    private function product_data($row)
    {
        if (!$row) {
            return null;
        }

        if (!empty($row->uuid_barang)) {
            $key = 'uuid:' . $row->uuid_barang;
        } elseif (!empty($row->kode_barang)) {
            $key = 'code:' . $row->kode_barang;
        } elseif (!empty($row->kode)) {
            $key = 'code:' . $row->kode;
        } else {
            $key = 'id:' . (int) $row->id;
        }

        $rows = $this->inventory_rows($row);
        $stock = 0;
        foreach ($rows as $lot) {
            $stock += $this->lot_available($lot);
        }

        $price = $this->parse_number($row->hpp);
        if ($this->db->table_exists('kasir_produk_harga')) {
            $saved_price = $this->db->get_where('kasir_produk_harga', array('product_key' => $key))->row();
            if ($saved_price) {
                $price = (float) $saved_price->harga_jual;
            }
        }

        return array(
            'key' => $key,
            'inventory_id' => (int) $row->id,
            'name' => (string) $row->namabarang,
            'code' => !empty($row->kode_barang) ? (string) $row->kode_barang : (string) $row->kode,
            'unit' => isset($row->satuan) ? (string) $row->satuan : '',
            'stock' => round($stock, 3),
            'price' => round($price, 2),
            'hpp' => $this->parse_number(isset($row->hpp) ? $row->hpp : 0),
        );
    }

    public function find_product($code)
    {
        $code = trim((string) $code);
        if ($code === '' || strlen($code) > 255) {
            return null;
        }

        $this->db->from('persediaan');
        $this->db->group_start()
            ->where('kode_barang', $code)
            ->or_where('kode', $code)
            ->or_where('uuid_barang', $code);
        if (ctype_digit($code)) {
            $this->db->or_where('id', (int) $code);
        }
        $this->db->group_end();
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        return $this->product_data($this->db->get()->row());
    }

    public function find_product_by_inventory_id($id, $code)
    {
        $id = (int) $id;
        $code = trim((string) $code);
        if ($id < 1 || $code === '' || strlen($code) > 255) {
            return null;
        }

        $this->db->from('persediaan');
        $this->db->where('id', $id);
        $this->db->group_start()
            ->where('kode_barang', $code)
            ->or_where('kode', $code)
            ->or_like('kode_barang', $code)
            ->or_like('kode', $code)
            ->or_like('namabarang', $code)
            ->group_end();
        $this->db->limit(1);
        $row = $this->db->get()->row();
        if (!$row || $this->lot_available($row) <= 0) {
            return null;
        }
        return $this->product_data($row);
    }

    public function find_inventory_matches($code, $partial = false, $only_positive_total = false)
    {
        $code = trim((string) $code);
        if ($code === '' || strlen($code) > 255) {
            return array();
        }

        $this->db->from('persediaan');
        $this->db->group_start();
        if ($partial) {
            $this->db->like('kode_barang', $code)
                ->or_like('kode', $code)
                ->or_like('namabarang', $code);
        } else {
            $this->db->where('kode_barang', $code)
                ->or_where('kode', $code);
        }
        $this->db->group_end();
        $this->db->order_by('id', 'ASC');
        $rows = $this->db->get()->result();

        $matches = array();
        foreach ($rows as $row) {
            $total = $this->parse_number(isset($row->total_10) ? $row->total_10 : 0);
            if ($only_positive_total && $total <= 0) {
                continue;
            }
            $available = $this->lot_available($row);
            $matches[] = array(
                'id' => (int) $row->id,
                'kode_barang' => (string) (isset($row->kode_barang) ? $row->kode_barang : ''),
                'kode' => (string) (isset($row->kode) ? $row->kode : ''),
                'namabarang' => (string) $row->namabarang,
                'satuan' => (string) (isset($row->satuan) ? $row->satuan : ''),
                'total_10' => $total,
                'available_stock' => $available,
                'hpp' => $this->parse_number(isset($row->hpp) ? $row->hpp : 0),
                'tanggal' => (string) (isset($row->tanggal) ? $row->tanggal : ''),
            );
        }
        return $matches;
    }

    private function get_product_by_key($key, $inventory_id = 0)
    {
        $key = (string) $key;
        $separator = strpos($key, ':');
        if ($separator === false) {
            return null;
        }

        $kind = substr($key, 0, $separator);
        $value = substr($key, $separator + 1);
        if ($value === '' || strlen($value) > 255 || !in_array($kind, array('uuid', 'code', 'id'), true)) {
            return null;
        }

        if ((int) $inventory_id > 0) {
            $product = $this->db->get_where('persediaan', array('id' => (int) $inventory_id))->row();
            if (!$product) {
                return null;
            }
            $product_data = $this->product_data($product);
            return $product_data && $product_data['key'] === $key ? $product : null;
        }

        return $this->lookup_inventory($value, $kind);
    }

    public function checkout($items, $paid, $cashier_id, $cashier_name, $delivery = array())
    {
        if (!is_array($items) || count($items) < 1 || count($items) > 100) {
            return array('ok' => false, 'message' => 'Keranjang kosong atau jumlah barang tidak valid.');
        }
        if (!is_scalar($paid) || !is_numeric($paid) || (float) $paid < 0) {
            return array('ok' => false, 'message' => 'Nominal pembayaran tidak valid.');
        }

        $lines = array();
        $seen_products = array();
        $total = 0;
        foreach ($items as $item) {
            if (!is_array($item) || !isset($item['key'], $item['quantity'], $item['price'])) {
                return array('ok' => false, 'message' => 'Data barang tidak lengkap.');
            }
            if (!is_scalar($item['key']) || !is_scalar($item['quantity']) || !is_scalar($item['price'])) {
                return array('ok' => false, 'message' => 'Data barang tidak valid.');
            }
            $inventory_id = 0;
            if (isset($item['inventory_id'])) {
                if (!is_scalar($item['inventory_id']) || !ctype_digit((string) $item['inventory_id']) || (int) $item['inventory_id'] < 1) {
                    return array('ok' => false, 'message' => 'Referensi barang tidak valid.');
                }
                $inventory_id = (int) $item['inventory_id'];
            }
            $key = trim((string) $item['key']);
            if (isset($seen_products[$key])) {
                return array('ok' => false, 'message' => 'Barang yang sama tidak boleh dikirim berulang dalam satu keranjang.');
            }
            $seen_products[$key] = true;
            if (!is_numeric($item['quantity']) || floor((float) $item['quantity']) !== (float) $item['quantity']) {
                return array('ok' => false, 'message' => 'Jumlah barang harus berupa bilangan bulat.');
            }
            $quantity = (int) $item['quantity'];
            $price = round((float) $item['price'], 2);
            if ($quantity <= 0 || $quantity > 99999 || $price <= 0 || $price > 999999999) {
                return array('ok' => false, 'message' => 'Jumlah atau harga barang tidak valid.');
            }

            $product = $this->get_product_by_key($key, $inventory_id);
            if (!$product) {
                return array('ok' => false, 'message' => 'Barang tidak ditemukan lagi. Silakan scan ulang.');
            }
            $line_total = round($quantity * $price, 2);
            $total += $line_total;
            $lines[] = array(
                'key' => $key,
                'inventory_id' => $inventory_id,
                'product' => $product,
                'quantity' => $quantity,
                'price' => $price,
                'line_total' => $line_total,
            );
        }
        $total = round($total, 2);
        $paid = round((float) $paid, 2);
        if ($paid < $total) {
            return array('ok' => false, 'message' => 'Uang pembayaran masih kurang.');
        }

        $this->db->trans_begin();
        foreach ($lines as $index => $line) {
            $product = $this->get_product_by_key($line['key'], $line['inventory_id']);
            if (!$product) {
                $this->db->trans_rollback();
                return array('ok' => false, 'message' => 'Barang tidak ditemukan lagi. Silakan scan ulang.');
            }

            $lots = $this->inventory_rows($product, true);
            $available = 0;
            foreach ($lots as $lot) {
                $available += $this->lot_available($lot);
            }
            if ($line['quantity'] > $available) {
                $this->db->trans_rollback();
                return array(
                    'ok' => false,
                    'message' => 'Stok ' . $product->namabarang . ' tidak mencukupi. Tersedia ' . $available . '.',
                );
            }
            $lines[$index]['lots'] = $lots;
        }

        $invoice = 'KS' . date('YmdHis') . strtoupper(bin2hex(random_bytes(3)));
        $sale = array(
            'invoice' => $invoice,
            'cashier_id' => (int) $cashier_id,
            'cashier_name' => substr((string) $cashier_name, 0, 100),
            'total' => $total,
            'paid' => $paid,
            'change_amount' => round($paid - $total, 2),
            'spop' => substr((string) (isset($delivery['spop']) ? $delivery['spop'] : ''), 0, 100),
            'nmrpesan' => substr((string) (isset($delivery['nmrpesan']) ? $delivery['nmrpesan'] : ''), 0, 100),
            'uuid_unit' => substr((string) (isset($delivery['uuid_unit']) ? $delivery['uuid_unit'] : ''), 0, 100),
            'unit_nama' => substr((string) (isset($delivery['unit_nama']) ? $delivery['unit_nama'] : ''), 0, 255),
            'uuid_konsumen' => substr((string) (isset($delivery['uuid_konsumen']) ? $delivery['uuid_konsumen'] : ''), 0, 100),
            'konsumen_nama' => substr((string) (isset($delivery['konsumen_nama']) ? $delivery['konsumen_nama'] : ''), 0, 255),
            'tgl_kirim' => isset($delivery['tgl_kirim']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $delivery['tgl_kirim'])
                ? (string) $delivery['tgl_kirim'] : null,
            'created_at' => date('Y-m-d H:i:s'),
        );
        $this->db->insert($this->sales_table, $sale);
        $sale_id = (int) $this->db->insert_id();
        if ($sale_id <= 0) {
            $this->db->trans_rollback();
            return array('ok' => false, 'message' => 'Transaksi tidak dapat disimpan.');
        }

        foreach ($lines as $line) {
            $remaining = $line['quantity'];
            foreach ($line['lots'] as $lot) {
                $lot_stock = $this->lot_available($lot);
                $deduct = min($remaining, $lot_stock);
                if ($deduct <= 0) {
                    continue;
                }

                $sold = $this->parse_number($lot->penjualan) + $deduct;
                $this->db->where('id', (int) $lot->id);
                $this->db->update('persediaan', array('penjualan' => number_format($sold, 0, '.', '')));
                if ($this->db->affected_rows() !== 1) {
                    $this->db->trans_rollback();
                    return array('ok' => false, 'message' => 'Gagal memperbarui stok. Transaksi dibatalkan.');
                }
                $remaining -= $deduct;
                if ($remaining <= 0) {
                    break;
                }
            }

            $product = $line['product'];
            $this->db->insert($this->details_table, array(
                'sale_id' => $sale_id,
                'product_key' => $line['key'],
                'product_code' => substr((string) $product->kode_barang, 0, 100),
                'product_name' => substr((string) $product->namabarang, 0, 255),
                'unit' => substr(isset($product->satuan) ? (string) $product->satuan : '', 0, 30),
                'quantity' => $line['quantity'],
                'unit_price' => $line['price'],
                'line_total' => $line['line_total'],
            ));
            $this->db->query(
                'INSERT INTO `kasir_produk_harga` (`product_key`, `harga_jual`, `updated_at`) VALUES (?, ?, NOW())
                 ON DUPLICATE KEY UPDATE `harga_jual` = VALUES(`harga_jual`), `updated_at` = VALUES(`updated_at`)',
                array($line['key'], $line['price'])
            );
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('ok' => false, 'message' => 'Transaksi gagal disimpan. Tidak ada perubahan stok.');
        }
        $this->db->trans_commit();

        return array(
            'ok' => true,
            'invoice' => $invoice,
            'total' => $total,
            'paid' => $paid,
            'change' => round($paid - $total, 2),
        );
    }

    public function get_sale($invoice)
    {
        $sale = $this->db->get_where($this->sales_table, array('invoice' => $invoice))->row();
        if (!$sale) {
            return null;
        }

        $this->db->where('sale_id', (int) $sale->id);
        $this->db->order_by('id', 'ASC');
        return array('sale' => $sale, 'items' => $this->db->get($this->details_table)->result());
    }
}
