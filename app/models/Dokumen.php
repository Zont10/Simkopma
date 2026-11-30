<?php
class Dokumen extends Model
{
    protected static string $table = 'dokumen';
    protected static string $pk = 'id_dokumen';

    public const KATEGORI = ['Formulir', 'Surat', 'Rapat', 'Regulasi', 'Lainnya'];

    public static function list(string $q = '', string $kat = ''): array
    {
        $w = ['(d.nama_dokumen LIKE ? OR d.deskripsi LIKE ?)']; $p = ["%$q%", "%$q%"];
        if ($kat) { $w[] = 'd.kategori=?'; $p[] = $kat; }
        return DB::all('SELECT d.*, u.nama AS pengunggah FROM dokumen d JOIN users u ON u.id_user=d.id_user WHERE ' . implode(' AND ', $w) . ' ORDER BY d.tanggal_upload DESC', $p);
    }
    public static function create(int $uid, string $nama, string $kat, string $lokasi, string $desk): void
    {
        DB::q('INSERT INTO dokumen (id_user, nama_dokumen, kategori, lokasi_file, deskripsi) VALUES (?,?,?,?,?)', [$uid, $nama, $kat, $lokasi, $desk]);
    }
}
