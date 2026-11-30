<?php
class Penjualan extends Model
{
    protected static string $table = 'penjualan';
    protected static string $pk = 'id_penjualan';

    public static function list(?int $idAnggota = null, string $dari = '', string $sampai = ''): array
    {
        $w = ['1=1']; $p = [];
        if ($idAnggota) { $w[] = 'p.id_anggota = ?'; $p[] = $idAnggota; }
        if ($dari) { $w[] = 'DATE(p.tanggal_transaksi) >= ?'; $p[] = $dari; }
        if ($sampai) { $w[] = 'DATE(p.tanggal_transaksi) <= ?'; $p[] = $sampai; }
        return DB::all("SELECT p.*, ua.nama AS nama_anggota, a.no_anggota, k.nama AS nama_kasir
            FROM penjualan p LEFT JOIN anggota a ON a.id_anggota=p.id_anggota LEFT JOIN users ua ON ua.id_user=a.id_user
            JOIN users k ON k.id_user=p.id_kasir WHERE " . implode(' AND ', $w) . ' ORDER BY p.tanggal_transaksi DESC, p.id_penjualan DESC LIMIT 300', $p);
    }

    public static function detail(int $id): ?array
    {
        $p = DB::one("SELECT p.*, ua.nama AS nama_anggota, a.no_anggota, k.nama AS nama_kasir
            FROM penjualan p LEFT JOIN anggota a ON a.id_anggota=p.id_anggota LEFT JOIN users ua ON ua.id_user=a.id_user
            JOIN users k ON k.id_user=p.id_kasir WHERE p.id_penjualan=?", [$id]);
        if ($p) {
            $p['items'] = DB::all('SELECT d.*, b.nama_barang, b.kode_barang, b.satuan FROM detail_penjualan d JOIN barang b ON b.id_barang=d.id_barang WHERE d.id_penjualan=?', [$id]);
        }
        return $p;
    }

    /**
     * Simpan penjualan dalam satu database transaction (KNF-02).
     * @param array $items [id_barang => jumlah]
     * @throws RuntimeException bila stok tidak cukup / data tidak valid
     */
    public static function simpan(int $kasir, ?int $idAnggota, string $metode, array $items): int
    {
        if (!$items) throw new RuntimeException('Keranjang masih kosong.');
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            $baris = []; $total = 0;
            foreach ($items as $idb => $jml) {
                $b = DB::one('SELECT * FROM barang WHERE id_barang=? FOR UPDATE', [$idb]);
                if (!$b) throw new RuntimeException('Barang tidak ditemukan.');
                if ($jml < 1) throw new RuntimeException('Jumlah harus lebih dari nol.');
                if ($jml > $b['stok']) throw new RuntimeException("Stok {$b['nama_barang']} tidak mencukupi (tersisa {$b['stok']}).");
                $sub = $jml * $b['harga_jual'];
                $total += $sub;
                $baris[] = [$idb, $jml, $b['harga_jual'], $sub];
            }
            DB::q("INSERT INTO penjualan (no_nota, id_anggota, id_kasir, tanggal_transaksi, total, metode_bayar, status)
                VALUES (?,?,?,NOW(),?,?, 'selesai')", [uniqid('TMP'), $idAnggota, $kasir, $total, $metode]);
            $id = DB::id();
            DB::q('UPDATE penjualan SET no_nota=? WHERE id_penjualan=?', ['PJ-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT), $id]);
            foreach ($baris as [$idb, $jml, $harga, $sub]) {
                DB::q('INSERT INTO detail_penjualan (id_penjualan, id_barang, jumlah, harga_satuan, subtotal) VALUES (?,?,?,?,?)', [$id, $idb, $jml, $harga, $sub]);
                $st = DB::q('UPDATE barang SET stok = stok - ? WHERE id_barang = ? AND stok >= ?', [$jml, $idb, $jml]);
                if ($st->rowCount() !== 1) throw new RuntimeException('Stok tidak mencukupi.');
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function batal(int $id): void
    {
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        $p = DB::one('SELECT * FROM penjualan WHERE id_penjualan=? FOR UPDATE', [$id]);
        if (!$p || $p['status'] !== 'selesai') { $pdo->rollBack(); throw new RuntimeException('Transaksi tidak dapat dibatalkan.'); }
        foreach (DB::all('SELECT id_barang, jumlah FROM detail_penjualan WHERE id_penjualan=?', [$id]) as $d) {
            Barang::tambahStok((int) $d['id_barang'], (int) $d['jumlah']);
        }
        DB::q("UPDATE penjualan SET status='dibatalkan' WHERE id_penjualan=?", [$id]);
        $pdo->commit();
    }
}
