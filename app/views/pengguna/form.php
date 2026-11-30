<?php $v = fn($k, $d = '') => e($_POST[$k] ?? ($u[$k] ?? $d)); ?>
<h3 class="mb-3"><?= e($title) ?></h3>
<div class="alert alert-info small">Untuk akun anggota, gunakan menu Anggota agar profil keanggotaan ikut dibuat.</div>
<div class="card"><div class="card-body">
<form method="post" action="<?= url('pengguna/simpan') ?>" class="row g-3"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id_user'] ?? 0 ?>">
  <div class="col-md-6"><label class="form-label">Nama</label><input name="nama" class="form-control" required value="<?= $v('nama') ?>"></div>
  <div class="col-md-6"><label class="form-label">NIM / NIP</label><input name="identitas" class="form-control" value="<?= $v('identitas') ?>"></div>
  <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= $v('email') ?>"></div>
  <div class="col-md-6"><label class="form-label">Peran</label><select name="role" class="form-select"><?php foreach (['petugas', 'pengurus', 'admin', 'anggota'] as $r): ?><option <?= ($u['role'] ?? 'petugas') === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach; ?></select></div>
  <div class="col-md-6"><label class="form-label">Kata sandi <?= $u ? '(kosongkan jika tidak diubah)' : '' ?></label><input type="password" name="password" class="form-control" <?= $u ? '' : 'required' ?> minlength="6" autocomplete="new-password"></div>
  <div class="col-12"><button class="btn btn-success">Simpan</button> <a class="btn btn-light" href="<?= url('pengguna/index') ?>">Batal</a></div>
</form></div></div>
