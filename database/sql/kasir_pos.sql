CREATE TABLE IF NOT EXISTS `kasir_penjualan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice` VARCHAR(40) NOT NULL,
  `cashier_id` BIGINT UNSIGNED NOT NULL,
  `cashier_name` VARCHAR(100) NOT NULL,
  `total` DECIMAL(15,2) NOT NULL,
  `paid` DECIMAL(15,2) NOT NULL,
  `change_amount` DECIMAL(15,2) NOT NULL,
  `spop` VARCHAR(100) NOT NULL DEFAULT '',
  `nmrpesan` VARCHAR(100) NOT NULL DEFAULT '',
  `uuid_unit` VARCHAR(100) NOT NULL DEFAULT '',
  `unit_nama` VARCHAR(255) NOT NULL DEFAULT '',
  `uuid_konsumen` VARCHAR(100) NOT NULL DEFAULT '',
  `konsumen_nama` VARCHAR(255) NOT NULL DEFAULT '',
  `tgl_kirim` DATE NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kasir_penjualan_invoice` (`invoice`),
  KEY `idx_kasir_penjualan_created_at` (`created_at`),
  KEY `idx_kasir_penjualan_cashier_id` (`cashier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kasir_penjualan_detail` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sale_id` BIGINT UNSIGNED NOT NULL,
  `product_key` VARCHAR(300) NOT NULL,
  `product_code` VARCHAR(100) NOT NULL DEFAULT '',
  `product_name` VARCHAR(255) NOT NULL,
  `unit` VARCHAR(30) NOT NULL DEFAULT '',
  `quantity` DECIMAL(12,3) NOT NULL,
  `unit_price` DECIMAL(15,2) NOT NULL,
  `line_total` DECIMAL(15,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_kasir_detail_sale_id` (`sale_id`),
  KEY `idx_kasir_detail_product_key` (`product_key`),
  CONSTRAINT `fk_kasir_detail_sale`
    FOREIGN KEY (`sale_id`) REFERENCES `kasir_penjualan` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kasir_produk_harga` (
  `product_key` VARCHAR(300) NOT NULL,
  `harga_jual` DECIMAL(15,2) NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`product_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tbl_user` (`date_input`, `full_name`, `email`, `password`, `id_user_level`, `is_aktif`, `cover_display`)
SELECT NOW(), 'Kasir', 'kasir@gmail.com',
       '$2y$10$g.n20nQmHVSnwkF8Xxhv/ev2v6NwElGTig5VWNzUBzcaVBHBjFRPe', 7, 'y', 0
WHERE NOT EXISTS (
  SELECT 1 FROM `tbl_user` WHERE `email` = 'kasir@gmail.com'
);
