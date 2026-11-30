<?php
class Simpanan extends Model
{
    protected static string $table = 'simpanan';
    protected static string $pk = 'id_simpanan';

    public static function saldo(int $idAnggota, ?string $jenis = null): float
    {
        $sql = "SELECT COALESCE(SUM(CASE WHEN tipe='setor' THEN jumlah ELSE -jumlah END),0) FROM simpanan WHERE id_anggota=?";
        $p = [$idAnggota];
        if ($jenis) { $sql .= ' AND jenis=?'; $p[] = $jenis; }
        return (float) DB::val($sql, $p);
    }

    public static function ringkasan(int $idAnggota): array
    {
        $r = ['pokok' => 0, 'wajib' => 0, 'sukarela' => 0];
        foreach ($r as $j => $_) $r[$j] = self::saldo($idAnggota, $j);
        $r['total'] = array_sum($r);
        return $r;
    }

    public static function list(?int $idAnggota = null): array
    {
        $w = $idAnggota ? 'WHERE s.id_anggota = ' . (int) $idAnggota : '';
        return DB::all("SELECT s.*, u.nama, a.no_anggota, p.nama AS nama_petugas FROM simpanan s
            JOIN anggota a ON a.id_anggota=s.id_anggota JOIN users u ON u.id_user=a.id_user JOIN users p ON p.id_user=s.id_petugas
            $w ORDER BY s.tanggal DESC, s.id_simpanan DESC LIMIT 300");
    }

    public static function detail(int $id): ?array
    {
        return DB::one("SELECT s.*, u.nama, a.no_anggota, p.nama AS nama_petugas FROM simpanan s
            JOIN anggota a ON a.id_anggota=s.id_anggota JOIN users u ON u.id_user=a.id_user JOIN users p ON p.id_user=s.id_petugas
            WHERE s.id_simpanan=?", [$id]);
    }

    public static function simpan(int $idAnggota, int $petugas, string $jenis, string $tipe, float $jumlah, string $tgl, string $ket): int
    {
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            DB::q('SELECT id_anggota FROM anggota WHERE id_anggota=? FOR UPDATE', [$idAnggota]);
            if ($jumlah <= 0) throw new RuntimeException('Jumlah harus lebih dari nol.');
            if ($tipe === 'tarik') {
                if ($jenis !== 'sukarela') throw new RuntimeException('Penarikan hanya diizinkan dari simpanan sukarela.');
                $saldo = self::saldo($idAnggota, 'sukarela');
                if ($jumlah > $saldo) throw new RuntimeException('Penarikan melebihi saldo sukarela (' . rupiah($saldo) . ').');
            }
            DB::q('INSERT INTO simpanan (id_anggota, id_petugas, jenis, tipe, jumlah, tanggal, keterangan) VALUES (?,?,?,?,?,?,?)',
                [$idAnggota, $petugas, $jenis, $tipe, $jumlah, $tgl, $ket]);
            $id = DB::id();
            $pdo->commit();
            return $id;
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    }
}
