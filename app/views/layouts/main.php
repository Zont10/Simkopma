<?php
$menu = [
    ['dashboard/index', 'Dashboard', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-speedometer2'],
    ['group', 'TPS - Transaksi'],
    ['penjualan/kasir', 'Kasir', ['petugas'], 'bi-cart3'],
    ['penjualan/index', 'Penjualan', ['admin', 'petugas', 'pengurus'], 'bi-receipt'],
    ['penjualan/index', 'Riwayat Belanja', ['anggota'], 'bi-receipt'],
    ['simpanan/index', 'Simpanan', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-piggy-bank'],
    ['pinjaman/index', 'Pinjaman', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-cash-coin'],
    ['barang/index', 'Barang & Stok', ['admin', 'petugas', 'pengurus'], 'bi-box-seam'],
    ['anggota/index', 'Anggota', ['admin', 'petugas', 'pengurus'], 'bi-people'],
    ['group', 'OAS & KMS'],
    ['dokumen/index', 'Dokumen', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-folder2-open'],
    ['pengetahuan/index', 'Pusat Pengetahuan', ['admin', 'petugas', 'pengurus', 'anggota'], 'bi-book'],
    ['group', 'MIS & Admin'],
    ['laporan/index', 'Laporan', ['admin', 'petugas', 'pengurus'], 'bi-bar-chart-line'],
    ['pengguna/index', 'Kelola Pengguna', ['admin'], 'bi-person-gear'],
];
$cur = $_GET['r'] ?? 'dashboard/index';
$curCtl = explode('/', $cur)[0];
$u = Auth::user();
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'SIMKOPMA') ?> - SIMKOPMA</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success d-lg-none">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">SIMKOPMA</span>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#side"><span class="navbar-toggler-icon"></span></button>
  </div>
</nav>
<div class="d-lg-flex">
  <aside id="side" class="sidebar collapse d-lg-block">
    <div class="p-3 border-bottom border-light-subtle d-none d-lg-block">
      <div class="fs-5 fw-bold"><i class="bi bi-shop"></i> SIMKOPMA</div>
      <small class="opacity-75">Koperasi Mahasiswa</small>
    </div>
    <ul class="nav flex-column p-2">
      <?php foreach ($menu as $m):
        if ($m[0] === 'group') { echo '<li class="menu-group">' . e($m[1]) . '</li>'; continue; }
        if (!in_array($u['role'], $m[2], true)) continue;
        $active = explode('/', $m[0])[0] === $curCtl ? 'active' : ''; ?>
        <li><a class="nav-link <?= $active ?>" href="<?= url($m[0]) ?>"><i class="bi <?= $m[3] ?>"></i> <?= e($m[1]) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="p-3 mt-auto small border-top border-light-subtle">
      <div class="fw-semibold"><?= e($u['nama']) ?></div>
      <div class="opacity-75 mb-2"><?= e(ucfirst($u['role'])) ?></div>
      <a class="btn btn-sm btn-outline-light w-100" href="<?= url('auth/logout') ?>"><i class="bi bi-box-arrow-right"></i> Keluar</a>
    </div>
  </aside>
  <main class="content flex-grow-1 p-3 p-lg-4">
    <?php if ($f = flash()): ?>
      <div class="alert alert-<?= e($f[1]) ?> alert-dismissible fade show"><?= e($f[0]) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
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
