<?php $edit = Auth::is('admin', 'petugas', 'pengurus'); ?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Pusat Pengetahuan (KMS)</h3>
<?php if ($edit): ?><a href="<?= url('pengetahuan/form') ?>" class="btn btn-success px-4">+ Tulis Artikel</a><?php endif; ?></div>
<form class="mb-3"><input type="hidden" name="r" value="pengetahuan/index"><input type="hidden" name="kategori" value="<?= e($kat) ?>">
  <input name="q" class="form-control" placeholder="Cari SOP, panduan, atau FAQ..." value="<?= e($q) ?>"></form>
<div class="d-flex flex-wrap gap-2 mb-4">
  <a class="filter-pill <?= $kat === '' ? 'active' : '' ?>" href="<?= url('pengetahuan/index', ['q' => $q]) ?>">Semua</a>
  <?php foreach (Artikel::KATEGORI as $k): ?><a class="filter-pill <?= $kat === $k ? 'active' : '' ?>" href="<?= url('pengetahuan/index', ['kategori' => $k, 'q' => $q]) ?>"><?= e($k) ?></a><?php endforeach; ?>
</div>
<?php foreach ($rows as $a): ?>
<div class="card kms-card mb-3">
  <h5><a class="text-decoration-none" style="color:var(--navy)" href="<?= url('pengetahuan/lihat', ['id' => $a['id_artikel']]) ?>"><?= e($a['judul']) ?></a></h5>
  <div><?= e(mb_strimwidth($a['isi_artikel'], 0, 150, '...')) ?></div>
  <div class="d-flex justify-content-between align-items-center mt-1">
    <div class="kms-meta"><?= e($a['kategori']) ?> &nbsp;|&nbsp; <?= e($a['penulis']) ?> &nbsp;|&nbsp; <?= tgl($a['tanggal_terbit']) ?></div>
    <?php if ($edit): ?><div><a class="btn btn-sm btn-success" href="<?= url('pengetahuan/form', ['id' => $a['id_artikel']]) ?>">Ubah</a>
    <form method="post" action="<?= url('pengetahuan/hapus') ?>" class="d-inline" data-confirm="Hapus artikel?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $a['id_artikel'] ?>"><button class="btn btn-sm btn-aksi-merah">Hapus</button></form></div><?php endif; ?>
  </div>
</div>
<?php endforeach; if (!$rows) echo '<div class="text-muted">Tidak ada artikel.</div>'; ?>
