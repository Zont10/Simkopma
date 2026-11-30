<?php
class Anggota extends Model
{
    protected static string $table = 'anggota';
    protected static string $pk = 'id_anggota';

    private const SELECT = 'SELECT a.*, u.nama, u.identitas AS nim, u.email FROM anggota a JOIN users u ON u.id_user = a.id_user';

    public static function all(string $q = ''): array
    {
        return DB::all(self::SELECT . ' WHERE u.nama LIKE ? OR a.no_anggota LIKE ? OR u.identitas LIKE ? ORDER BY a.no_anggota',
            ["%$q%", "%$q%", "%$q%"]);
    }
    public static function aktif(): array
    {
        return DB::all(self::SELECT . " WHERE a.status='aktif' ORDER BY u.nama");
    }
    public static function detail(int $id): ?array
    {
        return DB::one(self::SELECT . ' WHERE a.id_anggota = ?', [$id]);
    }
    public static function nextNo(): string
    {
        $n = (int) DB::val("SELECT COALESCE(MAX(CAST(SUBSTRING(no_anggota, 4) AS UNSIGNED)),0) FROM anggota") + 1;
        return 'KM-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
    public static function create(array $d): int
    {
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            $uid = User::create(['nama' => $d['nama'], 'identitas' => $d['nim'], 'email' => $d['email'],
                'password' => $d['password'], 'role' => 'anggota']);
            DB::q('INSERT INTO anggota (id_user, no_anggota, prodi, no_hp, tanggal_gabung, status) VALUES (?,?,?,?,?,?)',
                [$uid, self::nextNo(), $d['prodi'], $d['no_hp'], $d['tanggal_gabung'], $d['status']]);
            $id = DB::id();
            $pdo->commit();
            return $id;
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    }
    public static function update(int $id, array $d): void
    {
        $a = self::find($id);
        User::update((int) $a['id_user'], ['nama' => $d['nama'], 'identitas' => $d['nim'], 'email' => $d['email'],
            'role' => 'anggota', 'password' => $d['password'] ?? '']);
        DB::q('UPDATE anggota SET prodi=?, no_hp=?, tanggal_gabung=?, status=? WHERE id_anggota=?',
            [$d['prodi'], $d['no_hp'], $d['tanggal_gabung'], $d['status'], $id]);
    }
    /** Hapus bila belum punya transaksi, jika sudah maka dinonaktifkan. Return true bila terhapus. */
    public static function hapusAtauNonaktif(int $id): bool
    {
        $a = self::find($id);
        $dipakai = DB::val('SELECT (SELECT COUNT(*) FROM penjualan WHERE id_anggota=?) + (SELECT COUNT(*) FROM simpanan WHERE id_anggota=?)
            + (SELECT COUNT(*) FROM pinjaman WHERE id_anggota=?)', [$id, $id, $id]);
        if ($dipakai > 0) {
            DB::q("UPDATE anggota SET status='nonaktif' WHERE id_anggota=?", [$id]);
            return false;
        }
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        DB::q('DELETE FROM anggota WHERE id_anggota=?', [$id]);
        DB::q('DELETE FROM users WHERE id_user=?', [$a['id_user']]);
        $pdo->commit();
        return true;
    }
}
