<?php
class Artikel extends Model
{
    protected static string $table = 'artikel_kms';
    protected static string $pk = 'id_artikel';

    public const KATEGORI = ['SOP', 'Panduan Anggota', 'FAQ', 'Regulasi'];

    public static function list(string $q = '', string $kat = ''): array
    {
        $w = ['(a.judul LIKE ? OR a.isi_artikel LIKE ?)']; $p = ["%$q%", "%$q%"];
        if ($kat) { $w[] = 'a.kategori=?'; $p[] = $kat; }
        return DB::all('SELECT a.*, u.nama AS penulis FROM artikel_kms a JOIN users u ON u.id_user=a.id_user WHERE ' . implode(' AND ', $w) . ' ORDER BY a.kategori, a.judul', $p);
    }
    public static function detail(int $id): ?array
    {
        return DB::one('SELECT a.*, u.nama AS penulis FROM artikel_kms a JOIN users u ON u.id_user=a.id_user WHERE a.id_artikel=?', [$id]);
    }
    public static function save(?int $id, int $uid, array $d): void
    {
        if ($id) DB::q('UPDATE artikel_kms SET judul=?, kategori=?, isi_artikel=?, updated_at=NOW() WHERE id_artikel=?', [$d['judul'], $d['kategori'], $d['isi'], $id]);
        else DB::q('INSERT INTO artikel_kms (id_user, judul, kategori, isi_artikel) VALUES (?,?,?,?)', [$uid, $d['judul'], $d['kategori'], $d['isi']]);
    }
}
