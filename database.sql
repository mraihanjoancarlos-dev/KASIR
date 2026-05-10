-- ============================================
-- DATABASE: Sistem Informasi Gudang Alat Motor
-- ============================================

CREATE DATABASE IF NOT EXISTS gudang_motor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gudang_motor;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Barang
CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(20) NOT NULL UNIQUE,
    nama_barang VARCHAR(150) NOT NULL,
    id_kategori INT,
    jumlah_per_dus INT NOT NULL DEFAULT 1,
    harga_beli DECIMAL(15,2) NOT NULL DEFAULT 0,
    harga_operan DECIMAL(15,2) NOT NULL DEFAULT 0,
    harga_eceran DECIMAL(15,2) NOT NULL DEFAULT 0,
    stok_dus INT NOT NULL DEFAULT 0,
    stok_satuan INT NOT NULL DEFAULT 0,
    satuan VARCHAR(20) DEFAULT 'pcs',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel Transaksi Masuk
CREATE TABLE IF NOT EXISTS transaksi_masuk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(30) NOT NULL UNIQUE,
    id_barang INT NOT NULL,
    jumlah_dus INT DEFAULT 0,
    jumlah_satuan INT DEFAULT 0,
    harga_beli DECIMAL(15,2) NOT NULL,
    total DECIMAL(15,2) NOT NULL,
    supplier VARCHAR(100),
    keterangan TEXT,
    tanggal DATE NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_barang) REFERENCES barang(id),
    FOREIGN KEY (created_by) REFERENCES admin(id)
) ENGINE=InnoDB;

-- Tabel Transaksi Keluar
CREATE TABLE IF NOT EXISTS transaksi_keluar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(30) NOT NULL UNIQUE,
    id_barang INT NOT NULL,
    jumlah_dus INT DEFAULT 0,
    jumlah_satuan INT DEFAULT 0,
    jenis_harga ENUM('operan','eceran') NOT NULL DEFAULT 'eceran',
    harga_jual DECIMAL(15,2) NOT NULL,
    total DECIMAL(15,2) NOT NULL,
    pelanggan VARCHAR(100),
    keterangan TEXT,
    tanggal DATE NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_barang) REFERENCES barang(id),
    FOREIGN KEY (created_by) REFERENCES admin(id)
) ENGINE=InnoDB;

-- ============================================
-- DATA AWAL
-- ============================================

-- Admin default: username=admin, password=admin123
INSERT INTO admin (username, password, nama_lengkap, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@gudangmotor.com');

-- Kategori
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Aki & Baterai', 'Aki motor dan komponen baterai'),
('Ban & Velg', 'Ban dalam, ban luar, dan velg motor'),
('Busi & Pengapian', 'Busi, koil, CDI dan sistem pengapian'),
('Filter & Oli', 'Filter oli, filter udara, dan berbagai jenis oli'),
('Lampu & Kelistrikan', 'Lampu depan, lampu sein, dan aksesoris kelistrikan'),
('Rantai & Gir', 'Rantai motor, gir depan dan belakang'),
('Rem & Kampas', 'Kampas rem, disc brake, dan komponen rem'),
('Karburator & Injeksi', 'Karburator, injektor, dan komponen bahan bakar');

-- Barang Contoh
INSERT INTO barang (kode_barang, nama_barang, id_kategori, jumlah_per_dus, harga_beli, harga_operan, harga_eceran, stok_dus, stok_satuan, satuan) VALUES
('AKI-001', 'Aki Yuasa 12V 3.5Ah', 1, 6, 145000, 175000, 210000, 5, 3, 'pcs'),
('AKI-002', 'Aki GS Astra 12V 5Ah', 1, 4, 220000, 265000, 320000, 3, 2, 'pcs'),
('BAN-001', 'Ban IRC 70/90-17', 2, 4, 95000, 115000, 145000, 8, 0, 'pcs'),
('BAN-002', 'Ban FDR 80/90-17', 2, 4, 105000, 125000, 160000, 6, 2, 'pcs'),
('BUS-001', 'Busi NGK C7HSA', 3, 10, 18000, 22000, 30000, 10, 5, 'pcs'),
('BUS-002', 'Busi Denso U22FS-U', 3, 10, 20000, 25000, 35000, 8, 8, 'pcs'),
('OLI-001', 'Oli Shell Advance AX7 1L', 4, 12, 42000, 52000, 65000, 15, 6, 'botol'),
('OLI-002', 'Oli Yamalube 1L', 4, 12, 38000, 48000, 58000, 20, 0, 'botol'),
('LMP-001', 'Lampu Depan LED 12V H4', 5, 10, 35000, 45000, 60000, 5, 3, 'pcs'),
('LMP-002', 'Lampu Sein LED 12V', 5, 20, 8000, 12000, 18000, 8, 10, 'pcs'),
('RNT-001', 'Rantai 428H-116L', 6, 6, 55000, 68000, 85000, 4, 2, 'pcs'),
('GIR-001', 'Gir Set Honda Beat', 6, 6, 65000, 80000, 100000, 3, 4, 'set'),
('REM-001', 'Kampas Rem Depan Honda', 7, 12, 22000, 28000, 38000, 6, 0, 'pcs'),
('REM-002', 'Disc Brake Vario 125', 7, 4, 185000, 225000, 280000, 2, 1, 'pcs'),
('KRB-001', 'Karburator Vakum Supra X', 8, 4, 130000, 160000, 200000, 2, 0, 'pcs');

-- Transaksi Masuk Contoh
INSERT INTO transaksi_masuk (no_transaksi, id_barang, jumlah_dus, jumlah_satuan, harga_beli, total, supplier, tanggal, created_by) VALUES
('TM-20260101-001', 1, 3, 0, 145000, 2610000, 'PT Yuasa Battery Indonesia', '2026-01-10', 1),
('TM-20260101-002', 7, 5, 0, 42000, 2520000, 'PT Shell Indonesia', '2026-01-12', 1),
('TM-20260102-001', 5, 4, 0, 18000, 720000, 'CV Busi Jaya', '2026-02-05', 1);

-- Transaksi Keluar Contoh
INSERT INTO transaksi_keluar (no_transaksi, id_barang, jumlah_dus, jumlah_satuan, jenis_harga, harga_jual, total, pelanggan, tanggal, created_by) VALUES
('TK-20260101-001', 1, 1, 2, 'operan', 175000, 525000, 'Bengkel Jaya Motor', '2026-01-15', 1),
('TK-20260101-002', 7, 0, 6, 'eceran', 65000, 390000, 'Budi Santoso', '2026-01-16', 1),
('TK-20260102-001', 5, 0, 10, 'operan', 22000, 220000, 'Toko Sparepart Abadi', '2026-02-10', 1);
