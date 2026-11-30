<?php $v = fn($k, $d = '') => e($_POST[$k] ?? ($a[$k] ?? $d)); ?>
<h3 class="mb-3"><?= e($title) ?></h3>
<div class="card"><div class="card-body">
<form method="post" action="<?= url('anggota/simpan') ?>" class="row g-3"><?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $a['id_anggota'] ?? 0 ?>">
  <div class="col-md-6"><label class="form-label">Nama lengkap</label><input name="nama" class="form-control" required value="<?= $v('nama') ?>"></div>
  <div class="col-md-6"><label class="form-label">NIM</label><input name="nim" class="form-control" required value="<?= $v('nim') ?>"></div>
  <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= $v('email') ?>"></div>
  <div class="col-md-6"><label class="form-label">Kata sandi <?= $a ? '(kosongkan jika tidak diubah)' : '(kosong = simkopma123)' ?></label><input type="password" name="password" class="form-control" autocomplete="new-password"></div>
  <div class="col-md-6"><label class="form-label">Program studi</label><input name="prodi" class="form-control" value="<?= $v('prodi') ?>"></div>
  <div class="col-md-6"><label class="form-label">No. HP</label><input name="no_hp" class="form-control" value="<?= $v('no_hp') ?>"></div>
  <div class="col-md-6"><label class="form-label">Tanggal gabung</label><input type="date" name="tanggal_gabung" class="form-control" value="<?= $v('tanggal_gabung', date('Y-m-d')) ?>"></div>
  <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select">
    <?php foreach (['aktif', 'nonaktif'] as $s): ?><option <?= ($a['status'] ?? 'aktif') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
  <div class="col-12"><button class="btn btn-success">Simpan</button> <a href="<?= url('anggota/index') ?>" class="btn btn-light">Batal</a></div>
</form></div></div>
