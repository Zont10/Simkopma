<?php
class DB
{
    private static ?PDO $pdo = null;

    public static function cfg(): array { return require __DIR__ . '/../config/database.php'; }

    public static function pdo(): PDO
    {
        if (!self::$pdo) {
            $c = self::cfg();
            self::$pdo = new PDO("mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4",
                $c['user'], $c['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
        }
        return self::$pdo;
    }

    public static function q(string $sql, array $p = []): PDOStatement
    {
        $s = self::pdo()->prepare($sql);
        $s->execute($p);
        return $s;
    }
    public static function all(string $sql, array $p = []): array { return self::q($sql, $p)->fetchAll(); }
    public static function one(string $sql, array $p = []): ?array { $r = self::q($sql, $p)->fetch(); return $r ?: null; }
    public static function val(string $sql, array $p = []) { $r = self::q($sql, $p)->fetch(PDO::FETCH_NUM); return $r ? $r[0] : null; }
    public static function id(): int { return (int) self::pdo()->lastInsertId(); }
}

/** Kelas dasar model: tiap model memiliki nama tabel & primary key. */
abstract class Model
{
    protected static string $table;
    protected static string $pk;

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM ' . static::$table . ' WHERE ' . static::$pk . ' = ?', [$id]);
    }

    public static function delete(int $id): void
    {
        DB::q('DELETE FROM ' . static::$table . ' WHERE ' . static::$pk . ' = ?', [$id]);
    }
}
