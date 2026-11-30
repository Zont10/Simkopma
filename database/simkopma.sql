-- SIMKOPMA - skema database (10 tabel) + data contoh
-- Placeholder {HASH} diganti oleh database/install.php (password demo: simkopma123)

DROP DATABASE IF EXISTS simkopma;
CREATE DATABASE simkopma CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simkopma;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  identitas VARCHAR(30) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('anggota','petugas','pengurus','admin') NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE anggota (
  id_anggota INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL UNIQUE,
  no_anggota VARCHAR(20) NOT NULL UNIQUE,
  prodi VARCHAR(100),
  no_hp VARCHAR(20),
  tanggal_gabung DATE NOT NULL,
  status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE barang (
  id_barang INT AUTO_INCREMENT PRIMARY KEY,
  kode_barang VARCHAR(30) NOT NULL UNIQUE,
  nama_barang VARCHAR(100) NOT NULL,
  kategori VARCHAR(50),
  satuan VARCHAR(20) NOT NULL DEFAULT 'pcs',
  harga_beli DECIMAL(12,2) NOT NULL DEFAULT 0,
  harga_jual DECIMAL(12,2) NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  stok_minimum INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE penjualan (
  id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
  no_nota VARCHAR(30) NOT NULL UNIQUE,
  id_anggota INT NULL,
  id_kasir INT NOT NULL,
  tanggal_transaksi DATETIME NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  metode_bayar ENUM('tunai','transfer','QRIS') NOT NULL DEFAULT 'tunai',
  status ENUM('selesai','dibatalkan') NOT NULL DEFAULT 'selesai',
  FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota),
  FOREIGN KEY (id_kasir) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE detail_penjualan (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_penjualan INT NOT NULL,
  id_barang INT NOT NULL,
  jumlah INT NOT NULL,
  harga_satuan DECIMAL(12,2) NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_penjualan) REFERENCES penjualan(id_penjualan),
  FOREIGN KEY (id_barang) REFERENCES barang(id_barang)
) ENGINE=InnoDB;

CREATE TABLE simpanan (
  id_simpanan INT AUTO_INCREMENT PRIMARY KEY,
  id_anggota INT NOT NULL,
  id_petugas INT NOT NULL,
  jenis ENUM('pokok','wajib','sukarela') NOT NULL,
  tipe ENUM('setor','tarik') NOT NULL,
  jumlah DECIMAL(12,2) NOT NULL,
  tanggal DATE NOT NULL,
  keterangan VARCHAR(255),
  FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota),
  FOREIGN KEY (id_petugas) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE pinjaman (
  id_pinjaman INT AUTO_INCREMENT PRIMARY KEY,
  id_anggota INT NOT NULL,
  jumlah_pinjaman DECIMAL(12,2) NOT NULL,
  tenor_bulan INT NOT NULL,
  bunga_persen DECIMAL(4,2) NOT NULL DEFAULT 1.00,
  tujuan VARCHAR(255),
  status ENUM('diajukan','diverifikasi','disetujui','ditolak','dicairkan','lunas') NOT NULL DEFAULT 'diajukan',
  verified_by INT NULL,
  approved_by INT NULL,
  tanggal_pengajuan DATE NOT NULL,
  tanggal_cair DATE NULL,
  FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota),
  FOREIGN KEY (verified_by) REFERENCES users(id_user),
  FOREIGN KEY (approved_by) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE angsuran (
  id_angsuran INT AUTO_INCREMENT PRIMARY KEY,
  id_pinjaman INT NOT NULL,
  id_petugas INT NOT NULL,
  angsuran_ke INT NOT NULL,
  jumlah_bayar DECIMAL(12,2) NOT NULL,
  tanggal_bayar DATE NOT NULL,
  UNIQUE KEY uq_angsuran (id_pinjaman, angsuran_ke),
  FOREIGN KEY (id_pinjaman) REFERENCES pinjaman(id_pinjaman),
  FOREIGN KEY (id_petugas) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE dokumen (
  id_dokumen INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  nama_dokumen VARCHAR(150) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  lokasi_file VARCHAR(255) NOT NULL,
  deskripsi TEXT,
  tanggal_upload DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE artikel_kms (
  id_artikel INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  judul VARCHAR(150) NOT NULL,
  kategori ENUM('SOP','Panduan Anggota','FAQ','Regulasi') NOT NULL,
  isi_artikel TEXT NOT NULL,
  tanggal_terbit DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL,
  FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

-- ===================== DATA CONTOH =====================
INSERT INTO users (nama, identitas, email, password_hash, role) VALUES
 ('Administrator', 'ADM-001', 'admin@simkopma.test', '{HASH}', 'admin'),
 ('Budi Petugas', 'PTG-001', 'petugas@simkopma.test', '{HASH}', 'petugas'),
 ('Citra Pengurus', 'PGR-001', 'pengurus@simkopma.test', '{HASH}', 'pengurus'),
 ('Andi Pratama', '24051130001', 'andi@simkopma.test', '{HASH}', 'anggota'),
 ('Sari Wulandari', '24051130002', 'sari@simkopma.test', '{HASH}', 'anggota'),
 ('Rizky Maulana', '24051130003', 'rizky@simkopma.test', '{HASH}', 'anggota');

INSERT INTO anggota (id_user, no_anggota, prodi, no_hp, tanggal_gabung, status) VALUES
 (4, 'KM-0012', 'Pendidikan Teknik Informatika', '081234567801', '2024-09-01', 'aktif'),
 (5, 'KM-0013', 'Pendidikan Teknik Elektronika', '081234567802', '2024-09-01', 'aktif'),
 (6, 'KM-0014', 'Pendidikan Teknik Informatika', '081234567803', '2025-01-10', 'aktif');

INSERT INTO barang (kode_barang, nama_barang, kategori, satuan, harga_beli, harga_jual, stok, stok_minimum) VALUES
 ('BRG-01', 'Buku tulis A5', 'ATK', 'pcs', 3500, 4500, 48, 10),
 ('BRG-02', 'Pulpen gel', 'ATK', 'pcs', 2000, 3000, 120, 20),
 ('BRG-03', 'Air mineral 600ml', 'Minuman', 'botol', 2000, 3500, 60, 12),
 ('BRG-04', 'Roti coklat', 'Makanan', 'pcs', 3500, 5000, 4, 10),
 ('BRG-05', 'Map plastik', 'ATK', 'pcs', 1500, 2500, 35, 10),
 ('BRG-06', 'Mie instan cup', 'Makanan', 'pcs', 5500, 7500, 25, 8);

INSERT INTO simpanan (id_anggota, id_petugas, jenis, tipe, jumlah, tanggal, keterangan) VALUES
 (1, 2, 'pokok', 'setor', 50000, '2024-09-01', 'Simpanan pokok awal'),
 (1, 2, 'wajib', 'setor', 600000, '2025-12-01', 'Akumulasi simpanan wajib'),
 (1, 2, 'sukarela', 'setor', 500000, '2025-12-01', 'Setoran sukarela'),
 (2, 2, 'pokok', 'setor', 50000, '2024-09-01', 'Simpanan pokok awal'),
 (2, 2, 'wajib', 'setor', 300000, '2025-12-01', 'Akumulasi simpanan wajib'),
 (3, 2, 'pokok', 'setor', 50000, '2025-01-10', 'Simpanan pokok awal'),
 (3, 2, 'sukarela', 'setor', 200000, '2025-06-01', 'Setoran sukarela');

INSERT INTO artikel_kms (id_user, judul, kategori, isi_artikel) VALUES
 (2, 'SOP Pendaftaran Anggota', 'SOP', '1. Calon anggota mengisi formulir pendaftaran.\n2. Admin memverifikasi NIM dan status mahasiswa aktif.\n3. Calon anggota membayar simpanan pokok.\n4. Admin membuat akun dan nomor anggota.\n5. Anggota menerima kartu/nomor anggota.'),
 (2, 'SOP Kasir', 'SOP', '1. Cari barang pada kolom pencarian dan tambahkan ke keranjang.\n2. Pastikan jumlah tidak melebihi stok.\n3. Pilih anggota (opsional) dan metode pembayaran.\n4. Simpan transaksi lalu cetak nota.\n5. Jika terjadi salah input, batalkan transaksi (jangan dihapus).'),
 (2, 'Cara Mengajukan Pinjaman', 'Panduan Anggota', 'Syarat: berstatus anggota aktif, tidak memiliki pinjaman berjalan, dan jumlah pinjaman tidak melebihi plafon (3x total simpanan).\nLangkah: buka menu Pinjaman > Ajukan, isi jumlah, tenor, dan tujuan, lalu kirim. Pantau status pengajuan pada halaman Pinjaman.'),
 (3, 'Ketentuan Penarikan Simpanan', 'FAQ', 'Simpanan pokok dan wajib tidak dapat ditarik selama masih menjadi anggota. Simpanan sukarela dapat ditarik kapan saja sebesar-besarnya saldo sukarela.'),
 (3, 'Ketentuan Bunga Pinjaman', 'Regulasi', 'Bunga pinjaman adalah flat 1 persen per bulan dari pokok pinjaman. Angsuran per bulan = pokok/tenor + bunga per bulan. Jatuh tempo setiap tanggal 5. (Asumsi awal, dapat disesuaikan dengan AD/ART.)');
