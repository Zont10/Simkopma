<?php
/** Query agregat untuk MIS (dashboard dan laporan). */
class Laporan
{
    public static function ringkasan(): array
    {
        return [
            'omzet_hari' => (float) DB::val("SELECT COALESCE(SUM(total),0) FROM penjualan WHERE status='selesai' AND DATE(tanggal_transaksi)=CURDATE()"),
            'omzet_bulan' => (float) DB::val("SELECT COALESCE(SUM(total),0) FROM penjualan WHERE status='selesai' AND DATE_FORMAT(tanggal_transaksi,'%Y-%m')=DATE_FORMAT(CURDATE(),'%Y-%m')"),
            'total_simpanan' => (float) DB::val("SELECT COALESCE(SUM(CASE WHEN tipe='setor' THEN jumlah ELSE -jumlah END),0) FROM simpanan"),
            'pinjaman_beredar' => (float) DB::val("SELECT COALESCE(SUM(jumlah_pinjaman),0) FROM pinjaman WHERE status='dicairkan'"),
            'anggota_aktif' => (int) DB::val("SELECT COUNT(*) FROM anggota WHERE status='aktif'"),
            'pengajuan_menunggu' => (int) DB::val("SELECT COUNT(*) FROM pinjaman WHERE status IN ('diajukan','diverifikasi')"),
            'stok_menipis' => (int) DB::val('SELECT COUNT(*) FROM barang WHERE stok <= stok_minimum'),
        ];
    }

    public static function penjualanHarian(int $hari = 7): array
    {
        $rows = DB::all("SELECT DATE(tanggal_transaksi) AS t, SUM(total) AS total FROM penjualan
            WHERE status='selesai' AND tanggal_transaksi >= DATE_SUB(CURDATE(), INTERVAL ? DAY) GROUP BY DATE(tanggal_transaksi)", [$hari - 1]);
        $map = array_column($rows, 'total', 't');
        $out = [];
        for ($i = $hari - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i day"));
            $out[] = ['label' => date('d/m', strtotime($d)), 'total' => (float) ($map[$d] ?? 0)];
        }
        return $out;
    }

    public static function komposisiSimpanan(): array
    {
        return DB::all("SELECT jenis, SUM(CASE WHEN tipe='setor' THEN jumlah ELSE -jumlah END) AS total FROM simpanan GROUP BY jenis");
    }

    public static function barangTerlaris(string $dari, string $sampai, int $limit = 10): array
    {
        return DB::all("SELECT b.nama_barang, b.kode_barang, SUM(d.jumlah) AS terjual, SUM(d.subtotal) AS omzet
            FROM detail_penjualan d JOIN penjualan p ON p.id_penjualan=d.id_penjualan JOIN barang b ON b.id_barang=d.id_barang
            WHERE p.status='selesai' AND DATE(p.tanggal_transaksi) BETWEEN ? AND ? GROUP BY b.id_barang ORDER BY terjual DESC LIMIT $limit", [$dari, $sampai]);
    }

    public static function penjualanPeriode(string $dari, string $sampai): array
    {
        return DB::all("SELECT DATE(tanggal_transaksi) AS tanggal, COUNT(*) AS jml_nota, SUM(total) AS omzet FROM penjualan
            WHERE status='selesai' AND DATE(tanggal_transaksi) BETWEEN ? AND ? GROUP BY DATE(tanggal_transaksi) ORDER BY tanggal", [$dari, $sampai]);
    }

    public static function labaKotor(string $dari, string $sampai): float
    {
        return (float) DB::val("SELECT COALESCE(SUM(d.subtotal - d.jumlah*b.harga_beli),0) FROM detail_penjualan d
            JOIN penjualan p ON p.id_penjualan=d.id_penjualan JOIN barang b ON b.id_barang=d.id_barang
            WHERE p.status='selesai' AND DATE(p.tanggal_transaksi) BETWEEN ? AND ?", [$dari, $sampai]);
    }

    public static function simpananPerAnggota(): array
    {
        return DB::all("SELECT a.no_anggota, u.nama,
            COALESCE(SUM(CASE WHEN s.jenis='pokok' THEN IF(s.tipe='setor',s.jumlah,-s.jumlah) END),0) AS pokok,
            COALESCE(SUM(CASE WHEN s.jenis='wajib' THEN IF(s.tipe='setor',s.jumlah,-s.jumlah) END),0) AS wajib,
            COALESCE(SUM(CASE WHEN s.jenis='sukarela' THEN IF(s.tipe='setor',s.jumlah,-s.jumlah) END),0) AS sukarela,
            COALESCE(SUM(IF(s.tipe='setor',s.jumlah,-s.jumlah)),0) AS total
            FROM anggota a JOIN users u ON u.id_user=a.id_user LEFT JOIN simpanan s ON s.id_anggota=a.id_anggota
            GROUP BY a.id_anggota ORDER BY a.no_anggota");
    }

    public static function pinjamanBerjalan(): array
    {
        return DB::all("SELECT p.*, u.nama, a.no_anggota,
            (SELECT COUNT(*) FROM angsuran x WHERE x.id_pinjaman=p.id_pinjaman) AS terbayar
            FROM pinjaman p JOIN anggota a ON a.id_anggota=p.id_anggota JOIN users u ON u.id_user=a.id_user
            WHERE p.status IN ('diajukan','diverifikasi','disetujui','dicairkan') ORDER BY p.status, p.id_pinjaman");
    }

    public static function keanggotaan(): array
    {
        return DB::all("SELECT DATE_FORMAT(tanggal_gabung,'%Y-%m') AS bulan, COUNT(*) AS jumlah FROM anggota GROUP BY bulan ORDER BY bulan DESC LIMIT 12");
    }

    public static function omzetBulan(string $periode): float
    {
        return (float) DB::val("SELECT COALESCE(SUM(total),0) FROM penjualan WHERE status='selesai' AND DATE_FORMAT(tanggal_transaksi,'%Y-%m')=?", [$periode]);
    }

    /** Omzet per minggu dalam sebulan (1-7, 8-14, 15-21, 22-akhir), dalam juta rupiah. */
    public static function penjualanMingguan(string $periode): array
    {
        $rows = DB::all("SELECT LEAST(4, FLOOR((DAY(tanggal_transaksi)-1)/7)+1) AS mgg, SUM(total) AS total FROM penjualan
            WHERE status='selesai' AND DATE_FORMAT(tanggal_transaksi,'%Y-%m')=? GROUP BY mgg", [$periode]);
        $map = array_column($rows, 'total', 'mgg');
        $out = [];
        for ($i = 1; $i <= 4; $i++) $out[] = ['label' => "Mgg $i", 'total' => round(((float) ($map[$i] ?? 0)) / 1000000, 2)];
        return $out;
    }

    /** Aktivitas terbaru lintas transaksi (untuk beranda petugas). */
    public static function aktivitas(int $limit = 6): array
    {
        return DB::all("SELECT * FROM (
            SELECT p.tanggal_transaksi AS waktu, 'Penjualan' AS jenis, CONCAT('Nota ', p.no_nota, ' (', COALESCE(u.nama,'Umum'), ')') AS ket, p.total AS jumlah
              FROM penjualan p LEFT JOIN anggota a ON a.id_anggota=p.id_anggota LEFT JOIN users u ON u.id_user=a.id_user WHERE p.status='selesai'
            UNION ALL
            SELECT CAST(s.tanggal AS DATETIME), 'Simpanan', CONCAT(IF(s.tipe='setor','Setor ','Tarik '), s.jenis, ' ', a.no_anggota), s.jumlah
              FROM simpanan s JOIN anggota a ON a.id_anggota=s.id_anggota
            UNION ALL
            SELECT CAST(tanggal_pengajuan AS DATETIME), 'Pinjaman', CONCAT('Pengajuan baru #P-', LPAD(id_pinjaman,3,'0')), jumlah_pinjaman FROM pinjaman
          ) x ORDER BY waktu DESC LIMIT $limit");
    }

    /** Riwayat transaksi satu anggota: simpanan dan belanja. */
    public static function riwayatAnggota(int $idAnggota, int $limit = 6): array
    {
        return DB::all("SELECT * FROM (
            SELECT CAST(tanggal AS DATETIME) AS waktu, 'Simpanan' AS jenis, CONCAT(IF(tipe='setor','Setor ','Tarik '), jenis) AS ket, jumlah FROM simpanan WHERE id_anggota=?
            UNION ALL
            SELECT tanggal_transaksi, 'Belanja', CONCAT('Nota ', no_nota), total FROM penjualan WHERE id_anggota=? AND status='selesai'
          ) x ORDER BY waktu DESC LIMIT $limit", [$idAnggota, $idAnggota]);
    }
}
