<?php
class Pinjaman extends Model
{
    protected static string $table = 'pinjaman';
    protected static string $pk = 'id_pinjaman';

    public const AKTIF = ['diajukan', 'diverifikasi', 'disetujui', 'dicairkan'];

    public static function hitung(float $jumlah, int $tenor, float $bunga): array
    {
        $pokok = $jumlah / max(1, $tenor);
        $b = $jumlah * $bunga / 100;
        return ['pokok' => $pokok, 'bunga' => $b, 'angsuran' => $pokok + $b, 'total' => ($pokok + $b) * $tenor];
    }

    public static function plafon(int $idAnggota): float
    {
        return Simpanan::saldo($idAnggota) * DB::cfg()['plafon_kali'];
    }

    public static function list(?int $idAnggota = null, string $status = ''): array
    {
        $w = ['1=1']; $p = [];
        if ($idAnggota) { $w[] = 'p.id_anggota=?'; $p[] = $idAnggota; }
        if ($status) { $w[] = 'p.status=?'; $p[] = $status; }
        return DB::all("SELECT p.*, u.nama, a.no_anggota,
            (SELECT COUNT(*) FROM angsuran x WHERE x.id_pinjaman=p.id_pinjaman) AS terbayar
            FROM pinjaman p JOIN anggota a ON a.id_anggota=p.id_anggota JOIN users u ON u.id_user=a.id_user
            WHERE " . implode(' AND ', $w) . ' ORDER BY p.id_pinjaman DESC', $p);
    }

    public static function detail(int $id): ?array
    {
        $p = DB::one("SELECT p.*, u.nama, a.no_anggota, a.prodi, vu.nama AS nama_verifikator, au.nama AS nama_penyetuju
            FROM pinjaman p JOIN anggota a ON a.id_anggota=p.id_anggota JOIN users u ON u.id_user=a.id_user
            LEFT JOIN users vu ON vu.id_user=p.verified_by LEFT JOIN users au ON au.id_user=p.approved_by
            WHERE p.id_pinjaman=?", [$id]);
        if ($p) {
            $p['hitung'] = self::hitung((float) $p['jumlah_pinjaman'], (int) $p['tenor_bulan'], (float) $p['bunga_persen']);
            $p['angsuran'] = DB::all('SELECT x.*, u.nama AS nama_petugas FROM angsuran x JOIN users u ON u.id_user=x.id_petugas WHERE x.id_pinjaman=? ORDER BY angsuran_ke', [$id]);
        }
        return $p;
    }

    /** Jadwal angsuran: jatuh tempo tiap tanggal tertentu mulai bulan setelah pencairan. */
    public static function jadwal(array $p): array
    {
        if (!$p['tanggal_cair']) return [];
        $h = $p['hitung'];
        $bayar = array_column($p['angsuran'], null, 'angsuran_ke');
        $tgl = (int) DB::cfg()['tgl_jatuh_tempo'];
        $base = new DateTime(date('Y-m-01', strtotime($p['tanggal_cair'])));
        $sisa = (float) $p['jumlah_pinjaman'];
        $rows = [];
        for ($i = 1; $i <= $p['tenor_bulan']; $i++) {
            $due = (clone $base)->modify("+$i month")->setDate(
                (int) (clone $base)->modify("+$i month")->format('Y'),
                (int) (clone $base)->modify("+$i month")->format('m'), $tgl);
            $sisa -= $h['pokok'];
            $rows[] = ['ke' => $i, 'jatuh_tempo' => $due->format('Y-m-d'), 'pokok' => $h['pokok'], 'bunga' => $h['bunga'],
                'angsuran' => $h['angsuran'], 'sisa' => max(0, $sisa), 'bayar' => $bayar[$i] ?? null];
        }
        return $rows;
    }

    public static function ajukan(int $idAnggota, float $jumlah, int $tenor, string $tujuan): int
    {
        $a = Anggota::find($idAnggota);
        if (!$a || $a['status'] !== 'aktif') throw new RuntimeException('Anggota tidak berstatus aktif.');
        $ada = DB::val('SELECT COUNT(*) FROM pinjaman WHERE id_anggota=? AND status IN (' . implode(',', array_fill(0, count(self::AKTIF), '?')) . ')',
            array_merge([$idAnggota], self::AKTIF));
        if ($ada > 0) throw new RuntimeException('Masih ada pinjaman yang sedang berjalan/diproses.');
        if ($jumlah <= 0 || $tenor < 1 || $tenor > 36) throw new RuntimeException('Jumlah atau tenor tidak valid (tenor 1-36 bulan).');
        $plafon = self::plafon($idAnggota);
        if ($jumlah > $plafon) throw new RuntimeException('Jumlah melebihi plafon Anda (' . rupiah($plafon) . ').');
        DB::q('INSERT INTO pinjaman (id_anggota, jumlah_pinjaman, tenor_bulan, bunga_persen, tujuan, status, tanggal_pengajuan) VALUES (?,?,?,?,?,?,CURDATE())',
            [$idAnggota, $jumlah, $tenor, DB::cfg()['bunga_persen'], $tujuan, 'diajukan']);
        return DB::id();
    }

    /** Pindah status dengan pemeriksaan status asal (alur persetujuan). */
    public static function ubahStatus(int $id, string $dari, string $ke, array $extra = []): void
    {
        $set = 'status=?'; $p = [$ke];
        foreach ($extra as $k => $v) { $set .= ", $k=?"; $p[] = $v; }
        $p[] = $id; $p[] = $dari;
        $st = DB::q("UPDATE pinjaman SET $set WHERE id_pinjaman=? AND status=?", $p);
        if ($st->rowCount() !== 1) throw new RuntimeException('Status pinjaman tidak sesuai untuk aksi ini.');
    }

    public static function catatAngsuran(int $id, int $petugas, string $tgl): void
    {
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            $p = DB::one('SELECT * FROM pinjaman WHERE id_pinjaman=? FOR UPDATE', [$id]);
            if (!$p || $p['status'] !== 'dicairkan') throw new RuntimeException('Pinjaman belum dicairkan atau sudah lunas.');
            $ke = (int) DB::val('SELECT COALESCE(MAX(angsuran_ke),0) FROM angsuran WHERE id_pinjaman=?', [$id]) + 1;
            if ($ke > $p['tenor_bulan']) throw new RuntimeException('Seluruh angsuran sudah terbayar.');
            $h = self::hitung((float) $p['jumlah_pinjaman'], (int) $p['tenor_bulan'], (float) $p['bunga_persen']);
            DB::q('INSERT INTO angsuran (id_pinjaman, id_petugas, angsuran_ke, jumlah_bayar, tanggal_bayar) VALUES (?,?,?,?,?)',
                [$id, $petugas, $ke, $h['angsuran'], $tgl]);
            if ($ke === (int) $p['tenor_bulan']) DB::q("UPDATE pinjaman SET status='lunas' WHERE id_pinjaman=?", [$id]);
            $pdo->commit();
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    }
}
