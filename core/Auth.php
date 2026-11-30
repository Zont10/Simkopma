<?php
class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $u = DB::one('SELECT * FROM users WHERE email = ?', [trim($email)]);
        if (!$u || !password_verify($password, $u['password_hash'])) return false;
        if ($u['role'] === 'anggota') {
            $a = DB::one('SELECT status FROM anggota WHERE id_user = ?', [$u['id_user']]);
            if (!$a || $a['status'] !== 'aktif') return false;
        }
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $u['id_user'], 'nama' => $u['nama'], 'role' => $u['role']];
        return true;
    }

    public static function logout(): void { $_SESSION = []; session_destroy(); }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return isset($_SESSION['user']); }
    public static function id(): int { return $_SESSION['user']['id'] ?? 0; }
    public static function role(): string { return $_SESSION['user']['role'] ?? ''; }
    public static function is(string ...$roles): bool { return in_array(self::role(), $roles, true); }

    /** ID anggota milik pengguna yang login (role anggota). */
    public static function idAnggota(): ?int
    {
        static $cache = false;
        if ($cache === false) {
            $v = DB::val('SELECT id_anggota FROM anggota WHERE id_user = ?', [self::id()]);
            $cache = $v ? (int) $v : null;
        }
        return $cache;
    }
}
