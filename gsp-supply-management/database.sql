-- ============================================
-- Database: GSP Supply Management System
-- Sistem Manajemen Nota Supply SPPG
-- ============================================

CREATE DATABASE IF NOT EXISTS gsp_supply_management;
USE gsp_supply_management;

-- Tabel Users (untuk login)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Supplier
CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    no_rekening VARCHAR(50),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel SPPG (Tujuan pengiriman)
CREATE TABLE IF NOT EXISTS sppg (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sppg VARCHAR(200) NOT NULL,
    alamat TEXT NOT NULL,
    no_telp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Master Barang
CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(200) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    harga_default DECIMAL(15,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Nota
CREATE TABLE IF NOT EXISTS nota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_nota VARCHAR(50) NOT NULL UNIQUE,
    supplier_id INT NOT NULL,
    sppg_id INT NOT NULL,
    tanggal_pengiriman DATE NOT NULL,
    hari VARCHAR(20),
    total_biaya DECIMAL(15,2) DEFAULT 0,
    terbilang TEXT,
    catatan TEXT,
    diserahkan_oleh VARCHAR(100),
    diterima_oleh VARCHAR(100),
    jenis_supply ENUM('supply_pertama', 'supply_kedua') DEFAULT 'supply_kedua',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE,
    FOREIGN KEY (sppg_id) REFERENCES sppg(id) ON DELETE CASCADE
);

-- Tabel Detail Nota (item barang dalam nota)
CREATE TABLE IF NOT EXISTS nota_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nota_id INT NOT NULL,
    barang_id INT NOT NULL,
    nama_barang VARCHAR(200) NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL,
    harga_total DECIMAL(15,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nota_id) REFERENCES nota(id) ON DELETE CASCADE,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
);

-- Tabel Retur Barang
CREATE TABLE IF NOT EXISTS retur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal_retur DATE NOT NULL,
    supplier_id INT NOT NULL,
    nama_barang VARCHAR(200) NOT NULL,
    harga_retur DECIMAL(15,2) NOT NULL,
    berat_jumlah DECIMAL(10,2) NOT NULL,
    satuan VARCHAR(20),
    keterangan TEXT,
    status_bayar ENUM('sudah_dibayar', 'belum_dibayar') DEFAULT 'belum_dibayar',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE
);

-- Tabel Harga Selisih (untuk supply pertama vs supply kedua)
CREATE TABLE IF NOT EXISTS harga_selisih (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    barang_id INT NOT NULL,
    supplier_id INT NOT NULL,
    harga_supply_pertama DECIMAL(15,2) NOT NULL,
    harga_supply_kedua DECIMAL(15,2) NOT NULL,
    selisih DECIMAL(15,2) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE
);

-- Tabel GSP Rekap (Omset, Income, Biaya Lainnya)
CREATE TABLE IF NOT EXISTS gsp_rekap (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    periode VARCHAR(50),
    omset DECIMAL(15,2) DEFAULT 0,
    income DECIMAL(15,2) DEFAULT 0,
    biaya_lainnya DECIMAL(15,2) DEFAULT 0,
    keterangan_biaya TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Periode (untuk tracking periode 6 hari)
CREATE TABLE IF NOT EXISTS periode (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_periode VARCHAR(50) NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    jumlah_hari INT DEFAULT 6,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- INSERT DATA SAMPLE
-- ============================================

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin'),
('user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'User Biasa', 'user');

-- Insert Suppliers
INSERT INTO suppliers (nama_supplier, no_rekening, keterangan) VALUES
('Gimbul', '1234567890 (Bank BCA)', 'Supplier utama untuk kebutuhan umum'),
('Rudi Vegetables', '0987654321 (Bank Mandiri)', 'Supplier khusus sayuran dan buah'),
('Harapan Baru Supplier', '5555666677 (Bank BRI)', 'Supplier bahan pokok dan kebutuhan lainnya');

-- Insert SPPG
INSERT INTO sppg (nama_sppg, alamat, no_telp) VALUES
('SPPG SD Negeri 1 Jakarta', 'Jl. Pendidikan No. 123, Jakarta Pusat', '021-12345678'),
('SPPG SD Negeri 2 Jakarta', 'Jl. Merdeka No. 456, Jakarta Selatan', '021-87654321'),
('SPPG SD Negeri 3 Jakarta', 'Jl. Pahlawan No. 789, Jakarta Timur', '021-55556666');

-- Insert Master Barang
INSERT INTO barang (nama_barang, satuan, harga_default) VALUES
('Beras Premium', 'kg', 15000),
('Ayam Potong', 'kg', 35000),
('Telur Ayam', 'kg', 28000),
('Minyak Goreng', 'liter', 18000),
('Gula Pasir', 'kg', 14000),
('Garam', 'kg', 5000),
('Bawang Merah', 'kg', 40000),
('Bawang Putih', 'kg', 45000),
('Cabai Merah', 'kg', 50000),
('Tomat', 'kg', 12000),
('Wortel', 'kg', 15000),
('Kentang', 'kg', 18000),
('Kangkung', 'ikat', 3000),
('Bayam', 'ikat', 3000),
('Sawi Hijau', 'ikat', 3500),
('Tempe', 'kg', 12000),
('Tahu', 'kg', 10000),
('Ikan Segar', 'kg', 45000),
('Daging Sapi', 'kg', 120000),
('Susu UHT', 'liter', 18000);

-- Insert Sample Periode (mulai 21 September 2024)
INSERT INTO periode (nama_periode, tanggal_mulai, tanggal_selesai, jumlah_hari) VALUES
('Periode 1', '2024-09-21', '2024-09-26', 6),
('Periode 2', '2024-09-27', '2024-10-02', 6),
('Periode 3', '2024-10-03', '2024-10-08', 6),
('Periode 4', '2024-10-09', '2024-10-14', 6);

-- Insert Sample Nota
INSERT INTO nota (no_nota, supplier_id, sppg_id, tanggal_pengiriman, hari, total_biaya, terbilang, catatan, diserahkan_oleh, jenis_supply) VALUES
('NOTA/GSP/2024/001', 1, 1, '2024-09-21', 'Sabtu', 1500000, 'Satu Juta Lima Ratus Ribu Rupiah', 'Barang diterima dalam kondisi baik', 'Gimbul', 'supply_kedua'),
('NOTA/GSP/2024/002', 2, 1, '2024-09-22', 'Minggu', 850000, 'Delapan Ratus Lima Puluh Ribu Rupiah', 'Sayuran segar', 'Rudi', 'supply_kedua'),
('NOTA/GSP/2024/003', 3, 2, '2024-09-23', 'Senin', 2100000, 'Dua Juta Seratus Ribu Rupiah', 'Pengiriman tepat waktu', 'Harapan Baru', 'supply_kedua');

-- Insert Sample Nota Detail
INSERT INTO nota_detail (nota_id, barang_id, nama_barang, jumlah, satuan, harga_satuan, harga_total) VALUES
(1, 1, 'Beras Premium', 50, 'kg', 15000, 750000),
(1, 2, 'Ayam Potong', 20, 'kg', 35000, 700000),
(1, 4, 'Minyak Goreng', 3, 'liter', 18000, 54000),
(2, 11, 'Wortel', 15, 'kg', 15000, 225000),
(2, 13, 'Kangkung', 50, 'ikat', 3000, 150000),
(2, 14, 'Bayam', 50, 'ikat', 3000, 150000),
(2, 10, 'Tomat', 20, 'kg', 12000, 240000),
(3, 1, 'Beras Premium', 80, 'kg', 15000, 1200000),
(3, 3, 'Telur Ayam', 30, 'kg', 28000, 840000),
(3, 5, 'Gula Pasir', 4, 'kg', 14000, 56000);

-- Insert Sample Retur
INSERT INTO retur (tanggal_retur, supplier_id, nama_barang, harga_retur, berat_jumlah, satuan, keterangan, status_bayar) VALUES
('2024-09-22', 1, 'Beras Premium (rusak)', 75000, 5, 'kg', 'Beras basah dan rusak', 'sudah_dibayar'),
('2024-09-24', 2, 'Kangkung (layu)', 15000, 5, 'ikat', 'Kangkung sudah layu', 'belum_dibayar');

-- Insert Sample GSP Rekap
INSERT INTO gsp_rekap (tanggal, periode, omset, income, biaya_lainnya, keterangan_biaya) VALUES
('2024-09-21', 'Periode 1', 5000000, 500000, 200000, 'Biaya transportasi dan operasional'),
('2024-09-22', 'Periode 1', 4500000, 450000, 150000, 'Biaya bahan bakar dan administrasi');

-- Insert Sample Harga Selisih
INSERT INTO harga_selisih (tanggal, barang_id, supplier_id, harga_supply_pertama, harga_supply_kedua, selisih, keterangan) VALUES
('2024-09-21', 1, 1, 16000, 15000, 1000, 'Harga supply pertama lebih tinggi'),
('2024-09-21', 2, 1, 37000, 35000, 2000, 'Selisih harga ayam potong');

-- ============================================
-- INDEXES untuk performa
-- ============================================
CREATE INDEX idx_nota_tanggal ON nota(tanggal_pengiriman);
CREATE INDEX idx_nota_supplier ON nota(supplier_id);
CREATE INDEX idx_retur_tanggal ON retur(tanggal_retur);
CREATE INDEX idx_rekap_tanggal ON gsp_rekap(tanggal);
