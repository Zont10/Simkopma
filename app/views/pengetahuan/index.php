<?php $edit = Auth::is('admin', 'petugas', 'pengurus'); ?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Pusat Pengetahuan</h3>
<?php if ($edit): ?><a href="<?= url('pengetahuan/form') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tulis artikel</a><?php endif; ?></div>
<form class="row g-2 mb-3"><input type="hidden" name="r" value="pengetahuan/index">
  <div class="col"><input name="q" class="form-control" placeholder="Cari SOP, panduan, FAQ..." value="<?= e($q) ?>"></div>
  <div class="col-auto"><select name="kategori" class="form-select"><option value="">Semua kategori</option><?php foreach (Artikel::KATEGORI as $k): ?><option <?= $kat === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?></select></div>
  <div class="col-auto"><button class="btn btn-outline-success">Cari</button></div></form>
<div class="row g-3">
<?php foreach ($rows as $a): ?>
<div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body d-flex flex-column">
  <span class="badge text-bg-success align-self-start mb-2"><?= e($a['kategori']) ?></span>
  <h6><a class="text-decoration-none" href="<?= url('pengetahuan/lihat', ['id' => $a['id_artikel']]) ?>"><?= e($a['judul']) ?></a></h6>
  <p class="small text-muted flex-grow-1"><?= e(mb_strimwidth($a['isi_artikel'], 0, 140, '...')) ?></p>
  <div class="small text-muted"><?= e($a['penulis']) ?> &middot; <?= tgl($a['tanggal_terbit']) ?></div>
  <?php if ($edit): ?><div class="mt-2"><a class="btn btn-sm btn-outline-primary" href="<?= url('pengetahuan/form', ['id' => $a['id_artikel']]) ?>">Ubah</a>
  <form method="post" action="<?= url('pengetahuan/hapus') ?>" class="d-inline" data-confirm="Hapus artikel?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $a['id_artikel'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></div><?php endif; ?>
</div></div></div>
<?php endforeach; if (!$rows) echo '<div class="col-12 text-muted">Tidak ada artikel.</div>'; ?>
</div>
