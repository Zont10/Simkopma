# SIMKOPMA - Sistem Informasi Manajemen Koperasi Mahasiswa

PHP native (MVC) + MySQL + Bootstrap + Chart.js. Mengintegrasikan TPS, OAS, KMS, dan MIS.

## Menjalankan
1. Aktifkan MySQL (XAMPP) lalu buat database: `php database/install.php`
2. Sesuaikan `config/database.php` bila perlu.
3. Jalankan: `php -S localhost:8000 -t public` lalu buka http://localhost:8000
   (atau taruh folder di htdocs dan buka `/Simkopma/public/`).

## Akun demo (sandi: `simkopma123`)
| Peran | Email |
|---|---|
| Admin | admin@simkopma.test |
| Petugas/Kasir | petugas@simkopma.test |
| Pengurus | pengurus@simkopma.test |
| Anggota | andi@simkopma.test |

## Fitur
- **TPS**: kasir (stok otomatis, DB transaction, nota cetak, pembatalan), simpanan (pokok/wajib/sukarela, validasi tarik), pinjaman (validasi plafon 3x simpanan, bunga flat 1%/bln), angsuran & jadwal, data barang/anggota.
- **OAS**: alur pinjaman diajukan -> diverifikasi (petugas) -> disetujui/ditolak (pengurus) -> dicairkan -> lunas; nota, bukti simpanan, surat persetujuan; unggah/unduh dokumen.
- **KMS**: artikel SOP, panduan, FAQ, regulasi dengan pencarian & kategori.
- **MIS**: dashboard (indikator, grafik, stok menipis) dan laporan.
- Keamanan: password hash, CSRF, prepared statement, hak akses per peran (matriks Tabel 3.2).

Belum tersedia: SHU otomatis, notifikasi jatuh tempo, ekspor PDF/Excel, log aktivitas.

