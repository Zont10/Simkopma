<?php
$u = Auth::user();
$role = $u['role'];
$all = [
    ['dashboard/index', 'Beranda', ['admin', 'petugas', 'pengurus', 'anggota']],
    ['penjualan/kasir', 'Penjualan', ['petugas']],
    ['penjualan/index', 'Penjualan', ['admin', 'pengurus']],
    ['penjualan/index', 'Riwayat Belanja', ['anggota']],
    ['simpanan/form', 'Simpanan', ['petugas']],
    ['simpanan/index', 'Simpanan', ['admin', 'pengurus']],
    ['simpanan/index', 'Simpanan Saya', ['anggota']],
    ['pinjaman/index', 'Pinjaman', ['admin', 'petugas', 'pengurus']],
    ['pinjaman/index', 'Pinjaman Saya', ['anggota']],
    ['pinjaman/ajukan', 'Ajukan Pinjaman', ['anggota']],
    ['barang/index', 'Stok Barang', ['admin', 'petugas', 'pengurus']],
    ['anggota/index', 'Anggota', ['admin', 'petugas', 'pengurus']],
    ['dokumen/index', 'Dokumen', ['admin', 'petugas', 'pengurus', 'anggota']],
    ['pengetahuan/index', 'Pengetahuan', ['admin', 'petugas', 'pengurus', 'anggota']],
    ['laporan/index', 'Laporan', ['admin', 'petugas', 'pengurus']],
    ['pengguna/index', 'Kelola Pengguna', ['admin']],
];
$menu = array_values(array_filter($all, fn($m) => in_array($role, $m[2], true)));
$cur = $_GET['r'] ?? 'dashboard/index';
if (strpos($cur, '/') === false) $cur .= '/index';
$curCtl = explode('/', $cur)[0];
$exact = false;
foreach ($menu as $m) if ($m[0] === $cur) $exact = true;
$activeIdx = -1;
foreach ($menu as $i => $m) {
    if ($exact ? $m[0] === $cur : explode('/', $m[0])[0] === $curCtl) { $activeIdx = $i; break; }
}
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'SIMKOPMA') ?> - SIMKOPMA</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-navy d-lg-none">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">SIMKOPMA</span>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#side"><span class="navbar-toggler-icon"></span></button>
  </div>
</nav>
<div class="d-lg-flex">
  <aside id="side" class="sidebar collapse d-lg-block">
    <div class="brand d-none d-lg-block">SIMKOPMA</div>
    <ul class="nav flex-column px-2 pb-2">
      <?php foreach ($menu as $i => $m): ?>
        <li><a class="nav-link <?= $i === $activeIdx ? 'active' : '' ?>" href="<?= url($m[0]) ?>"><?= e($m[1]) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="p-3 mt-auto small sidebar-user">
      <div class="fw-semibold"><?= e($u['nama']) ?></div>
      <div class="opacity-75 mb-2"><?= e(ucfirst($u['role'])) ?></div>
      <a class="btn btn-sm btn-outline-light w-100" href="<?= url('auth/logout') ?>">Keluar</a>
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

