<?php $edit = Auth::is('admin', 'petugas', 'pengurus'); ?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Dokumen Koperasi (OAS)</h3>
<?php if ($edit): ?><button class="btn btn-success px-4 no-print" data-bs-toggle="collapse" data-bs-target="#formUnggah">+ Unggah Dokumen</button><?php endif; ?></div>
<?php if ($edit): ?>
<div class="collapse mb-3 no-print" id="formUnggah"><div class="card"><div class="card-body">
<form method="post" action="<?= url('dokumen/simpan') ?>" enctype="multipart/form-data" class="row g-2"><?= csrf_field() ?>
  <div class="col-md-3"><input name="nama_dokumen" class="form-control" placeholder="Nama dokumen" required></div>
  <div class="col-md-2"><select name="kategori" class="form-select"><?php foreach (Dokumen::KATEGORI as $k): ?><option><?= $k ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><input type="file" name="file" class="form-control" required></div>
  <div class="col-md-3"><input name="deskripsi" class="form-control" placeholder="Deskripsi (opsional)"></div>
  <div class="col-md-1"><button class="btn btn-success w-100">Unggah</button></div>
</form></div></div></div>
<?php endif; ?>
<form class="row g-2 mb-3"><input type="hidden" name="r" value="dokumen/index">
  <div class="col-md-5"><input name="q" class="form-control" placeholder="Cari dokumen..." value="<?= e($q) ?>"></div>
  <div class="col-auto"><select name="kategori" class="form-select" onchange="this.form.submit()"><option value="">Kategori: Semua</option><?php foreach (Dokumen::KATEGORI as $k): ?><option <?= $kat === $k ? 'selected' : '' ?> value="<?= $k ?>">Kategori: <?= $k ?></option><?php endforeach; ?></select></div></form>
<div class="card table-card"><div class="table-responsive"><table class="table">
<thead><tr><th>Nama dokumen</th><th>Kategori</th><th>Diunggah oleh</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $d): ?><tr><td><?= e($d['nama_dokumen']) ?></td><td><?= e($d['kategori']) ?></td><td><?= e($d['pengunggah']) ?></td><td><?= tgl($d['tanggal_upload']) ?></td>
<td class="text-nowrap"><a class="btn btn-sm btn-success px-3" href="<?= url('dokumen/unduh', ['id' => $d['id_dokumen']]) ?>">Unduh</a>
<?php if ($edit): ?> <form method="post" action="<?= url('dokumen/hapus') ?>" class="d-inline" data-confirm="Hapus dokumen?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $d['id_dokumen'] ?>"><button class="btn btn-sm btn-aksi-merah">Hapus</button></form><?php endif; ?></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="5" class="text-muted">Belum ada dokumen.</td></tr>'; ?></tbody></table></div></div>
