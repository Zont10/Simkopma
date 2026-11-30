<?php
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

function base_url(): string
{
    $d = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    return rtrim($d, '/');
}
function asset(string $p): string { return base_url() . '/' . ltrim($p, '/'); }
function url(string $r = '', array $p = []): string
{
    $q = $r !== '' ? ['r' => $r] + $p : $p;
    return base_url() . '/index.php' . ($q ? '?' . http_build_query($q) : '');
}
function redirect(string $r, array $p = []): void { header('Location: ' . url($r, $p)); exit; }

function rupiah($n): string { return 'Rp ' . number_format((float) $n, 0, ',', '.'); }
function tgl($d, bool $jam = false): string
{
    if (!$d) return '-';
    $t = strtotime($d);
    return date($jam ? 'd/m/Y H:i' : 'd/m/Y', $t);
}

function flash(?string $msg = null, string $type = 'success')
{
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">'; }

function old(string $k, $default = '') { return $_POST[$k] ?? $default; }

function badge_status(string $s): string
{
    $map = ['diajukan' => 'amber', 'diverifikasi' => 'blue', 'disetujui' => 'green', 'ditolak' => 'red',
        'dicairkan' => 'gray', 'lunas' => 'green', 'selesai' => 'green', 'dibatalkan' => 'red',
        'aktif' => 'green', 'nonaktif' => 'gray'];
    return '<span class="pill pill-' . ($map[$s] ?? 'gray') . '">' . e(ucfirst($s)) . '</span>';
}

/** Format ringkas untuk kartu dashboard: Rp 12,4 jt */
function juta($n): string
{
    $n = (float) $n;
    return $n >= 1000000 ? 'Rp ' . number_format($n / 1000000, 1, ',', '.') . ' jt' : rupiah($n);
}

/** Waktu aktivitas: jam bila ada, tanggal saja bila tidak. */
function waktu($d): string
{
    $t = strtotime($d);
    return date('H:i', $t) === '00:00' ? date('d/m/Y', $t) : date('d/m H:i', $t);
}
