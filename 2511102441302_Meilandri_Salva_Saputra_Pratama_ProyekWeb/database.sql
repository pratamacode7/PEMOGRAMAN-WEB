CREATE DATABASE IF NOT EXISTS inventaris_web
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE inventaris_web;

SET @fresh_install = (
    SELECT COUNT(*) = 0
    FROM information_schema.tables
    WHERE table_schema = DATABASE()
      AND table_name IN ('users', 'kategori', 'barang', 'mutasi')
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    prefix CHAR(3) NOT NULL,
    UNIQUE KEY uq_kategori_nama (nama),
    UNIQUE KEY uq_kategori_prefix (prefix)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(32) NOT NULL,
    kategori_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    foto VARCHAR(255),
    UNIQUE KEY uq_barang_kode_barang (kode_barang),
    KEY idx_barang_kategori_id (kategori_id),
    CONSTRAINT fk_barang_kategori
        FOREIGN KEY (kategori_id)
        REFERENCES kategori(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS kode_barang_sequence (
    prefix CHAR(3) NOT NULL PRIMARY KEY,
    last_number INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mutasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barang_id INT NOT NULL,
    jenis ENUM('masuk', 'keluar') NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_mutasi_barang_id (barang_id),
    CONSTRAINT fk_mutasi_barang
        FOREIGN KEY (barang_id)
        REFERENCES barang(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tambahkan kolom untuk database lama tanpa menimpa tabel atau data yang sudah ada.
SET @has_kategori_prefix = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'kategori'
      AND column_name = 'prefix'
);
SET @schema_sql = IF(
    @has_kategori_prefix = 0,
    'ALTER TABLE kategori ADD COLUMN prefix CHAR(3) NULL AFTER nama',
    'SELECT 1'
);
PREPARE schema_statement FROM @schema_sql;
EXECUTE schema_statement;
DEALLOCATE PREPARE schema_statement;

DROP TEMPORARY TABLE IF EXISTS tmp_kategori_prefix;
CREATE TEMPORARY TABLE tmp_kategori_prefix AS
SELECT
    ranked.id,
    CONCAT(
        CHAR(65 + MOD(FLOOR((ranked.nomor - 1) / 676), 26)),
        CHAR(65 + MOD(FLOOR(MOD((ranked.nomor - 1), 676) / 26), 26)),
        CHAR(65 + MOD((ranked.nomor - 1), 26))
    ) AS prefix_baru
FROM (
    SELECT
        kategori.id,
        (
            SELECT COUNT(*)
            FROM kategori AS kategori_sebelumnya
            WHERE kategori_sebelumnya.id <= kategori.id
        ) AS nomor
    FROM kategori
) AS ranked;

UPDATE kategori
JOIN tmp_kategori_prefix
    ON tmp_kategori_prefix.id = kategori.id
SET kategori.prefix = CASE
    WHEN kategori.prefix IS NULL OR TRIM(kategori.prefix) = ''
        THEN tmp_kategori_prefix.prefix_baru
    ELSE UPPER(kategori.prefix)
END;
DROP TEMPORARY TABLE tmp_kategori_prefix;

ALTER TABLE kategori
    MODIFY prefix CHAR(3) NOT NULL;

SET @has_kategori_prefix_key = (
    SELECT COUNT(*)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'kategori'
      AND index_name = 'uq_kategori_prefix'
);
SET @schema_sql = IF(
    @has_kategori_prefix_key = 0,
    'ALTER TABLE kategori ADD UNIQUE KEY uq_kategori_prefix (prefix)',
    'SELECT 1'
);
PREPARE schema_statement FROM @schema_sql;
EXECUTE schema_statement;
DEALLOCATE PREPARE schema_statement;

SET @has_barang_code = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'barang'
      AND column_name = 'kode_barang'
);
SET @schema_sql = IF(
    @has_barang_code = 0,
    'ALTER TABLE barang ADD COLUMN kode_barang VARCHAR(32) NULL AFTER id',
    'SELECT 1'
);
PREPARE schema_statement FROM @schema_sql;
EXECUTE schema_statement;
DEALLOCATE PREPARE schema_statement;

DROP TEMPORARY TABLE IF EXISTS tmp_barang_code;
CREATE TEMPORARY TABLE tmp_barang_code AS
SELECT
    barang.id,
    CONCAT(
        kategori.prefix,
        LPAD(
            COUNT(barang_sebelumnya.id),
            GREATEST(
                3,
                CHAR_LENGTH(CAST(COUNT(barang_sebelumnya.id) AS CHAR))
            ),
            '0'
        )
    ) AS kode_baru
FROM barang
JOIN kategori
    ON kategori.id = barang.kategori_id
JOIN barang AS barang_sebelumnya
    ON barang_sebelumnya.kategori_id = barang.kategori_id
    AND barang_sebelumnya.id <= barang.id
WHERE barang.kode_barang IS NULL OR barang.kode_barang = ''
GROUP BY barang.id, kategori.prefix;

UPDATE barang
JOIN tmp_barang_code
    ON tmp_barang_code.id = barang.id
SET barang.kode_barang = tmp_barang_code.kode_baru
WHERE barang.kode_barang IS NULL OR barang.kode_barang = '';
DROP TEMPORARY TABLE tmp_barang_code;

ALTER TABLE barang
    MODIFY kode_barang VARCHAR(32) NOT NULL;

SET @has_barang_code_key = (
    SELECT COUNT(*)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'barang'
      AND index_name = 'uq_barang_kode_barang'
);
SET @schema_sql = IF(
    @has_barang_code_key = 0,
    'ALTER TABLE barang ADD UNIQUE KEY uq_barang_kode_barang (kode_barang)',
    'SELECT 1'
);
PREPARE schema_statement FROM @schema_sql;
EXECUTE schema_statement;
DEALLOCATE PREPARE schema_statement;

INSERT IGNORE INTO users (username, password)
SELECT
    'admin',
    '$2y$12$S31os/lP7Uyievy74MGIieKSWoUhPQmvieGxOeYy4CL5ZTl.3LzHS'
WHERE @fresh_install = 1;

INSERT IGNORE INTO kategori (nama, prefix)
SELECT demo.nama, demo.prefix
FROM (
    SELECT 'Komputer' AS nama, 'KOM' AS prefix
    UNION ALL SELECT 'Periferal', 'PER'
    UNION ALL SELECT 'Jaringan', 'JAR'
    UNION ALL SELECT 'Multimedia', 'MUL'
    UNION ALL SELECT 'Aksesori', 'AKS'
) AS demo
WHERE @fresh_install = 1;

INSERT IGNORE INTO barang (kode_barang, kategori_id, nama, stok)
SELECT
    demo.kode_barang,
    kategori.id,
    demo.nama,
    demo.stok
FROM (
    SELECT 'KOM001' AS kode_barang, 'Komputer' AS kategori, 'KOM' AS prefix, 'PC Desktop' AS nama, 8 AS stok
    UNION ALL SELECT 'KOM002', 'Komputer', 'KOM', 'Laptop', 4
    UNION ALL SELECT 'KOM003', 'Komputer', 'KOM', 'Monitor', 0
    UNION ALL SELECT 'PER001', 'Periferal', 'PER', 'Keyboard', 12
    UNION ALL SELECT 'PER002', 'Periferal', 'PER', 'Mouse', 5
    UNION ALL SELECT 'PER003', 'Periferal', 'PER', 'Headset', 0
    UNION ALL SELECT 'JAR001', 'Jaringan', 'JAR', 'Router', 3
    UNION ALL SELECT 'JAR002', 'Jaringan', 'JAR', 'Switch', 10
    UNION ALL SELECT 'JAR003', 'Jaringan', 'JAR', 'Kabel LAN', 25
    UNION ALL SELECT 'MUL001', 'Multimedia', 'MUL', 'Proyektor', 2
    UNION ALL SELECT 'MUL002', 'Multimedia', 'MUL', 'Webcam', 6
    UNION ALL SELECT 'MUL003', 'Multimedia', 'MUL', 'Speaker', 0
    UNION ALL SELECT 'AKS001', 'Aksesori', 'AKS', 'Kabel HDMI', 7
    UNION ALL SELECT 'AKS002', 'Aksesori', 'AKS', 'Flashdisk', 2
    UNION ALL SELECT 'AKS003', 'Aksesori', 'AKS', 'Adaptor', 9
) AS demo
JOIN kategori
    ON kategori.nama = demo.kategori
    AND kategori.prefix = demo.prefix
WHERE @fresh_install = 1;

INSERT INTO kode_barang_sequence (prefix, last_number)
SELECT
    kategori.prefix,
    COALESCE(
        MAX(CAST(SUBSTRING(barang.kode_barang, 4) AS UNSIGNED)),
        0
    )
FROM kategori
LEFT JOIN barang
    ON barang.kategori_id = kategori.id
GROUP BY kategori.prefix
ON DUPLICATE KEY UPDATE
    last_number = GREATEST(last_number, VALUES(last_number));
