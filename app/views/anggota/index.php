<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Data Anggota</h3>
  <?php if (Auth::is('admin')): ?><a href="<?= url('anggota/form') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah</a><?php endif; ?>
</div>
<form class="mb-3 d-flex gap-2"><input type="hidden" name="r" value="anggota/index">
  <input name="q" class="form-control" placeholder="Cari nama / NIM / no anggota" value="<?= e($q) ?>"><button class="btn btn-outline-success">Cari</button></form>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>No</th><th>Nama</th><th>NIM</th><th>Prodi</th><th>Bergabung</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $a): ?>
<tr><td><?= e($a['no_anggota']) ?></td><td><?= e($a['nama']) ?></td><td><?= e($a['nim']) ?></td><td><?= e($a['prodi']) ?></td>
<td><?= tgl($a['tanggal_gabung']) ?></td><td><?= badge_status($a['status']) ?></td>
<td class="text-end text-nowrap">
  <a class="btn btn-sm btn-outline-secondary" href="<?= url('anggota/show', ['id' => $a['id_anggota']]) ?>">Detail</a>
  <?php if (Auth::is('admin')): ?>
  <a class="btn btn-sm btn-outline-primary" href="<?= url('anggota/form', ['id' => $a['id_anggota']]) ?>">Ubah</a>
  <form method="post" action="<?= url('anggota/hapus') ?>" class="d-inline" data-confirm="Hapus anggota ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $a['id_anggota'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
  <?php endif; ?></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data.</td></tr>'; ?>
</tbody></table></div></div>
