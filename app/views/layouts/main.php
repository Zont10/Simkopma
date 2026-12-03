<?php
$menu = [
    ['dashboard/index', 'Dashboard', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-grid'],
    ['group', 'TPS — Transaksi'],
    ['penjualan/kasir', 'Kasir', ['petugas'], 'bi-cart3'],
    ['penjualan/index', 'Penjualan', ['admin', 'petugas', 'pengurus'], 'bi-receipt'],
    ['penjualan/index', 'Riwayat Belanja', ['anggota'], 'bi-receipt'],
    ['simpanan/index', 'Simpanan', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-piggy-bank'],
    ['pinjaman/index', 'Pinjaman', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-cash-coin'],
    ['barang/index', 'Barang & Stok', ['admin', 'petugas', 'pengurus'], 'bi-box-seam'],
    ['anggota/index', 'Anggota', ['admin', 'petugas', 'pengurus'], 'bi-people'],
    ['group', 'OAS & KMS'],
    ['dokumen/index', 'Dokumen', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-folder2'],
    ['pengetahuan/index', 'Pusat Pengetahuan', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-book'],
    ['group', 'MIS & Admin'],
    ['laporan/index', 'Laporan', ['admin', 'petugas', 'pengurus'], 'bi-bar-chart-line'],
    ['pengguna/index', 'Kelola Pengguna', ['admin'], 'bi-person-gear'],
];
$u = Auth::user();
$cur = $_GET['r'] ?? 'dashboard/index';
if (strpos($cur, '/') === false) $cur .= '/index';
$curCtl = explode('/', $cur)[0];

// Filter menu sesuai peran & sembunyikan grup kosong
$visible = [];
$hasExact = false;
foreach ($menu as $m) {
    if ($m[0] === 'group') { $visible[] = $m; continue; }
    if (!in_array($u['role'], $m[2], true)) continue;
    if ($m[0] === $cur) $hasExact = true;
    $visible[] = $m;
}
$inisial = strtoupper(mb_substr(trim($u['nama']), 0, 1));
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'SIMKOPMA') ?> - SIMKOPMA</title>
<link rel="icon" type="image/png" href="<?= asset('img/logo-uny.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-light navbar-mobile d-lg-none px-2">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= url('dashboard/index') ?>">
      <img src="<?= asset('img/logo-uny.png') ?>" alt="UNY" width="28" height="28">
      <span>SIMKOPMA</span>
    </a>
    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#side"><span class="navbar-toggler-icon"></span></button>
  </div>
</nav>
<div class="d-lg-flex">
  <aside id="side" class="sidebar collapse d-lg-block">
    <div class="sidebar-brand d-none d-lg-flex">
      <img src="<?= asset('img/logo-uny.png') ?>" alt="Logo UNY" class="brand-logo">
      <div class="lh-sm">
        <div class="fw-bold" style="font-size:1rem;letter-spacing:-.01em">SIMKOPMA</div>
        <div class="text-muted" style="font-size:.73rem">Koperasi Mahasiswa</div>
      </div>
    </div>
    <ul class="nav flex-column">
      <?php
      $matched = false;
      foreach ($visible as $idx => $m):
        if ($m[0] === 'group') {
            $next = $visible[$idx + 1] ?? null;
            if (!$next || $next[0] === 'group') continue;
            echo '<li class="menu-group">' . e($m[1]) . '</li>';
            continue;
        }
        $isAct = false;
        if (!$matched) {
            $isAct = $hasExact ? ($m[0] === $cur) : (explode('/', $m[0])[0] === $curCtl);
            if ($isAct) $matched = true;
        }
      ?>
        <li><a class="nav-link <?= $isAct ? 'active' : '' ?>" href="<?= url($m[0]) ?>"><i class="bi <?= $m[3] ?>"></i><span><?= e($m[1]) ?></span></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="sidebar-footer">
      <div class="d-flex align-items-center gap-2 mb-3">
        <div class="user-avatar"><?= e($inisial) ?></div>
        <div class="lh-sm text-truncate">
          <div class="fw-semibold text-truncate" style="font-size:.86rem"><?= e($u['nama']) ?></div>
          <div class="text-muted" style="font-size:.74rem"><?= e(ucfirst($u['role'])) ?></div>
        </div>
      </div>
      <a class="btn-logout" href="<?= url('auth/logout') ?>"><i class="bi bi-box-arrow-right"></i> Keluar</a>
    </div>
  </aside>
  <main class="content flex-grow-1 p-3 p-lg-4">
    <?php if ($f = flash()): ?>
      <div class="alert alert-<?= e($f[1]) ?> alert-dismissible fade show shadow-sm mb-3"><?= e($f[0]) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?= $content ?>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
</script>
<?= $scripts ?? '' ?>
</body>
</html>
