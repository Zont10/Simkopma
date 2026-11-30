<?php
class User extends Model
{
    protected static string $table = 'users';
    protected static string $pk = 'id_user';

    public static function all(string $q = ''): array
    {
        return DB::all('SELECT * FROM users WHERE nama LIKE ? OR email LIKE ? ORDER BY role, nama', ["%$q%", "%$q%"]);
    }
    public static function create(array $d): int
    {
        DB::q('INSERT INTO users (nama, identitas, email, password_hash, role) VALUES (?,?,?,?,?)',
            [$d['nama'], $d['identitas'], $d['email'], password_hash($d['password'], PASSWORD_DEFAULT), $d['role']]);
        return DB::id();
    }
    public static function update(int $id, array $d): void
    {
        DB::q('UPDATE users SET nama=?, identitas=?, email=?, role=? WHERE id_user=?',
            [$d['nama'], $d['identitas'], $d['email'], $d['role'], $id]);
        if (!empty($d['password'])) {
            DB::q('UPDATE users SET password_hash=? WHERE id_user=?', [password_hash($d['password'], PASSWORD_DEFAULT), $id]);
        }
    }
    public static function emailExists(string $email, int $except = 0): bool
    {
        return (bool) DB::val('SELECT 1 FROM users WHERE email=? AND id_user<>?', [$email, $except]);
    }
}
