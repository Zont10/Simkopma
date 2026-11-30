<?php $edit = Auth::is('admin', 'petugas', 'pengurus'); ?>
<h3 class="mb-3">Dokumen Koperasi</h3>
<?php if ($edit): ?>
<div class="card mb-3 no-print"><div class="card-body"><h6>Unggah dokumen</h6>
<form method="post" action="<?= url('dokumen/simpan') ?>" enctype="multipart/form-data" class="row g-2"><?= csrf_field() ?>
  <div class="col-md-3"><input name="nama_dokumen" class="form-control" placeholder="Nama dokumen" required></div>
  <div class="col-md-2"><select name="kategori" class="form-select"><?php foreach (Dokumen::KATEGORI as $k): ?><option><?= $k ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><input type="file" name="file" class="form-control" required></div>
  <div class="col-md-3"><input name="deskripsi" class="form-control" placeholder="Deskripsi (opsional)"></div>
  <div class="col-md-1"><button class="btn btn-success w-100">Unggah</button></div>
</form></div></div>
<?php endif; ?>
<form class="row g-2 mb-3"><input type="hidden" name="r" value="dokumen/index">
  <div class="col"><input name="q" class="form-control" placeholder="Cari dokumen" value="<?= e($q) ?>"></div>
  <div class="col-auto"><select name="kategori" class="form-select"><option value="">Semua kategori</option><?php foreach (Dokumen::KATEGORI as $k): ?><option <?= $kat === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?></select></div>
  <div class="col-auto"><button class="btn btn-outline-success">Cari</button></div></form>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Nama</th><th>Kategori</th><th>Deskripsi</th><th>Pengunggah</th><th>Tanggal</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $d): ?><tr><td><?= e($d['nama_dokumen']) ?></td><td><span class="badge text-bg-secondary"><?= e($d['kategori']) ?></span></td><td><?= e($d['deskripsi']) ?></td><td><?= e($d['pengunggah']) ?></td><td><?= tgl($d['tanggal_upload']) ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-success" href="<?= url('dokumen/unduh', ['id' => $d['id_dokumen']]) ?>"><i class="bi bi-download"></i></a>
<?php if ($edit): ?><form method="post" action="<?= url('dokumen/hapus') ?>" class="d-inline" data-confirm="Hapus dokumen?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $d['id_dokumen'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form><?php endif; ?></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="6" class="text-center text-muted py-4">Belum ada dokumen.</td></tr>'; ?></tbody></table></div></div>
