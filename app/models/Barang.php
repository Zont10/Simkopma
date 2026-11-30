<?php
class Barang extends Model
{
    protected static string $table = 'barang';
    protected static string $pk = 'id_barang';

    public static function all(string $q = ''): array
    {
        return DB::all('SELECT * FROM barang WHERE nama_barang LIKE ? OR kode_barang LIKE ? OR kategori LIKE ? ORDER BY kode_barang',
            ["%$q%", "%$q%", "%$q%"]);
    }
    public static function tersedia(): array
    {
        return DB::all('SELECT * FROM barang ORDER BY nama_barang');
    }
    public static function menipis(int $limit = 0): array
    {
        return DB::all('SELECT * FROM barang WHERE stok <= stok_minimum ORDER BY stok' . ($limit ? " LIMIT $limit" : ''));
    }
    public static function kodeExists(string $kode, int $except = 0): bool
    {
        return (bool) DB::val('SELECT 1 FROM barang WHERE kode_barang=? AND id_barang<>?', [$kode, $except]);
    }
    public static function save(?int $id, array $d): void
    {
        $p = [$d['kode_barang'], $d['nama_barang'], $d['kategori'], $d['satuan'], $d['harga_beli'], $d['harga_jual'], $d['stok'], $d['stok_minimum']];
        if ($id) {
            DB::q('UPDATE barang SET kode_barang=?, nama_barang=?, kategori=?, satuan=?, harga_beli=?, harga_jual=?, stok=?, stok_minimum=? WHERE id_barang=?', [...$p, $id]);
        } else {
            DB::q('INSERT INTO barang (kode_barang, nama_barang, kategori, satuan, harga_beli, harga_jual, stok, stok_minimum) VALUES (?,?,?,?,?,?,?,?)', $p);
        }
    }
    public static function tambahStok(int $id, int $jml): void
    {
        DB::q('UPDATE barang SET stok = stok + ? WHERE id_barang = ?', [$jml, $id]);
    }
    public static function terpakai(int $id): bool
    {
        return (bool) DB::val('SELECT 1 FROM detail_penjualan WHERE id_barang=? LIMIT 1', [$id]);
    }
}
