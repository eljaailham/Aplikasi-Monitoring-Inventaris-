-- =====================================================
-- GA INVENTARIS - PT. CIPTA KRIDATAMA SITE BIB
-- Database Schema
-- =====================================================

CREATE DATABASE IF NOT EXISTS ga_inventaris CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ga_inventaris;

-- =====================================================
-- TABEL USERS & SETTINGS
-- =====================================================

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'staff') DEFAULT 'staff',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) NOT NULL UNIQUE,
    value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    table_name VARCHAR(50),
    action VARCHAR(20),
    old_data JSON,
    new_data JSON,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- TABEL MASTER DATA
-- =====================================================

CREATE TABLE vehicle_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE conditions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    warna VARCHAR(20) DEFAULT '#6b7280',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE mess_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE atk_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE suppliers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    kontak VARCHAR(100),
    alamat TEXT,
    email VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABEL KENDARAAN
-- =====================================================

CREATE TABLE vehicles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_polisi VARCHAR(20) NOT NULL UNIQUE,
    vin VARCHAR(50),
    jenis VARCHAR(100),
    merk VARCHAR(100),
    model VARCHAR(100),
    tahun YEAR,
    warna VARCHAR(50),
    km_terakhir INT UNSIGNED DEFAULT 0,
    servis_next DATE,
    kondisi ENUM('baik', 'rusak_ringan', 'rusak_berat') DEFAULT 'baik',
    nilai_aset DECIMAL(15,2) DEFAULT 0,
    pic VARCHAR(100),
    lokasi VARCHAR(100) DEFAULT 'Site BIB',
    kategori_id BIGINT UNSIGNED,
    keterangan TEXT,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES vehicle_categories(id) ON DELETE SET NULL,
    INDEX idx_servis (servis_next),
    INDEX idx_kondisi (kondisi)
) ENGINE=InnoDB;

CREATE TABLE vehicle_services (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vehicle_id BIGINT UNSIGNED NOT NULL,
    tanggal_servis DATE NOT NULL,
    jenis_servis VARCHAR(100),
    km_servis INT UNSIGNED,
    biaya DECIMAL(15,2) DEFAULT 0,
    bengkel VARCHAR(150),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABEL MESS
-- =====================================================

CREATE TABLE mess_rooms (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_kamar VARCHAR(20) NOT NULL UNIQUE,
    gedung VARCHAR(50),
    lantai VARCHAR(10),
    kapasitas TINYINT UNSIGNED DEFAULT 1,
    status ENUM('kosong', 'terisi', 'maintenance') DEFAULT 'kosong',
    fasilitas TEXT,
    last_maintenance DATE,
    kategori_id BIGINT UNSIGNED,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES mess_categories(id) ON DELETE SET NULL,
    INDEX idx_status (status)
) ENGINE=InnoDB;

CREATE TABLE mess_occupants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    room_id BIGINT UNSIGNED NOT NULL,
    karyawan_nama VARCHAR(100) NOT NULL,
    nik VARCHAR(30),
    jabatan VARCHAR(100),
    departemen VARCHAR(100),
    no_hp VARCHAR(20),
    checkin_date DATE NOT NULL,
    checkout_date DATE,
    status ENUM('active', 'checkout') DEFAULT 'active',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES mess_rooms(id) ON DELETE CASCADE,
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- =====================================================
-- TABEL ATK
-- =====================================================

CREATE TABLE atk_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(30) UNIQUE,
    nama VARCHAR(150) NOT NULL,
    kategori_id BIGINT UNSIGNED,
    satuan VARCHAR(30) DEFAULT 'pcs',
    stok INT UNSIGNED DEFAULT 0,
    min_stok INT UNSIGNED DEFAULT 5,
    harga_satuan DECIMAL(15,2) DEFAULT 0,
    lokasi_penyimpanan VARCHAR(100),
    expired_date DATE,
    supplier_id BIGINT UNSIGNED,
    keterangan TEXT,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES atk_categories(id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL,
    INDEX idx_stok (stok),
    INDEX idx_expired (expired_date)
) ENGINE=InnoDB;

CREATE TABLE atk_transactions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_id BIGINT UNSIGNED NOT NULL,
    tipe ENUM('masuk', 'keluar', 'pinjam', 'kembali') NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    peminjam VARCHAR(100),
    departemen VARCHAR(100),
    keterangan TEXT,
    user_id BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES atk_items(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- DATA AWAL
-- =====================================================

-- Default Admin User (password: admin123)
INSERT INTO users (username, password, nama, email, role, status) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@ciptakridatama.com', 'admin', 'active'),
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff GA', 'staff@ciptakridatama.com', 'staff', 'active');

-- Default Settings
INSERT INTO settings (`key`, value) VALUES
('app_name', 'GA Inventaris'),
('company_name', 'PT. Cipta Kridatama'),
('site_name', 'Site BIB'),
('company_address', 'Kalimantan Timur'),
('company_phone', '-'),
('company_email', 'ga@ciptakridatama.com'),
('theme_color', '#1e40af'),
('logo_path', ''),
('low_stock_alert', '1'),
('service_alert_days', '7');

-- Vehicle Categories
INSERT INTO vehicle_categories (nama, keterangan) VALUES
('Light Vehicle', 'Kendaraan ringan seperti sedan, SUV, pickup'),
('Heavy Equipment', 'Alat berat seperti excavator, bulldozer'),
('Bus', 'Kendaraan angkutan karyawan'),
('Truck', 'Kendaraan angkutan barang'),
('Motorcycle', 'Sepeda motor operasional');

-- Conditions
INSERT INTO conditions (nama, warna) VALUES
('Baik', '#22c55e'),
('Rusak Ringan', '#eab308'),
('Rusak Berat', '#ef4444');

-- Mess Categories
INSERT INTO mess_categories (nama, keterangan) VALUES
('Single', 'Kamar untuk 1 orang'),
('Double', 'Kamar untuk 2 orang'),
('Dormitory', 'Kamar asrama untuk 4+ orang'),
('VIP', 'Kamar khusus tamu/manajemen');

-- ATK Categories
INSERT INTO atk_categories (nama, keterangan) VALUES
('Kertas', 'Kertas HVS, kertas foto, dll'),
('Alat Tulis', 'Pulpen, pensil, spidol, dll'),
('Toner & Tinta', 'Toner printer, cartridge'),
('Perlengkapan Kantor', 'Stapler, gunting, lem, dll'),
('Buku & Map', 'Buku tulis, map, ordner, dll');

-- Sample Suppliers
INSERT INTO suppliers (nama, kontak, alamat, email) VALUES
('CV. Mitra Stationery', '0812-3456-7890', 'Balikpapan', 'mitra@email.com'),
('PT. Office Supply', '0813-9876-5432', 'Samarinda', 'office@email.com');

-- =====================================================
-- SAMPLE DATA (Optional - untuk testing)
-- =====================================================

-- Sample Vehicles
INSERT INTO vehicles (no_polisi, vin, jenis, merk, model, tahun, warna, km_terakhir, servis_next, kondisi, nilai_aset, pic, kategori_id) VALUES
('KT 1234 AB', 'MHFAB12N5PK123456', 'Pickup', 'Toyota', 'Hilux', 2022, 'Putih', 45000, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'baik', 350000000, 'Budi Santoso', 1),
('KT 5678 CD', 'MHFAB12N5PK789012', 'SUV', 'Mitsubishi', 'Pajero Sport', 2021, 'Hitam', 62000, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'baik', 550000000, 'Andi Wijaya', 1),
('KT 9012 EF', 'MHFAB12N5PK345678', 'Bus', 'Hino', 'RK8', 2020, 'Kuning', 120000, DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'rusak_ringan', 800000000, 'Dedi Kurniawan', 3);

-- Sample Mess Rooms
INSERT INTO mess_rooms (no_kamar, gedung, lantai, kapasitas, status, fasilitas, kategori_id) VALUES
('A-101', 'Gedung A', '1', 2, 'terisi', 'AC, TV, Kamar Mandi Dalam', 2),
('A-102', 'Gedung A', '1', 2, 'kosong', 'AC, TV, Kamar Mandi Dalam', 2),
('A-201', 'Gedung A', '2', 1, 'terisi', 'AC, TV, Kamar Mandi Dalam, Kulkas', 1),
('B-101', 'Gedung B', '1', 4, 'terisi', 'AC, Kamar Mandi Luar', 3),
('B-102', 'Gedung B', '1', 4, 'maintenance', 'AC, Kamar Mandi Luar', 3);

-- Sample Mess Occupants
INSERT INTO mess_occupants (room_id, karyawan_nama, nik, jabatan, departemen, no_hp, checkin_date, status) VALUES
(1, 'Ahmad Fauzi', 'CK-2023-001', 'Operator', 'Produksi', '0812-1111-2222', '2024-01-15', 'active'),
(1, 'Bambang Sutrisno', 'CK-2023-002', 'Operator', 'Produksi', '0812-3333-4444', '2024-02-01', 'active'),
(3, 'Candra Wijaya', 'CK-2022-015', 'Supervisor', 'Produksi', '0813-5555-6666', '2023-06-01', 'active'),
(4, 'Doni Pratama', 'CK-2024-001', 'Helper', 'Logistik', '0814-7777-8888', '2024-06-01', 'active');

-- Sample ATK Items
INSERT INTO atk_items (kode_barang, nama, kategori_id, satuan, stok, min_stok, harga_satuan, supplier_id) VALUES
('ATK-001', 'Kertas HVS A4 70gr', 1, 'rim', 25, 10, 45000, 1),
('ATK-002', 'Pulpen Pilot Hitam', 2, 'pcs', 50, 20, 5000, 1),
('ATK-003', 'Toner HP 85A', 3, 'pcs', 3, 5, 350000, 2),
('ATK-004', 'Stapler Kenko HD-10', 4, 'pcs', 8, 5, 25000, 1),
('ATK-005', 'Map Ordner', 5, 'pcs', 15, 10, 18000, 1),
('ATK-006', 'Spidol Snowman Hitam', 2, 'pcs', 4, 10, 8000, 1);
