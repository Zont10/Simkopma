<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - SIMKOPMA</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"><link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head><body>
<div class="login-wrap p-3">
  <div class="card p-4" style="width:100%;max-width:400px">
    <h3 class="fw-bold mb-0" style="color:var(--navy)">SIMKOPMA</h3>
    <p class="text-muted">Sistem Informasi Manajemen Koperasi Mahasiswa</p>
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= url('auth/login') ?>">
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required autofocus value="<?= e(old('email')) ?>"></div>
      <div class="mb-3"><label class="form-label">Kata sandi</label><input type="password" name="password" class="form-control" required></div>
      <button class="btn btn-success w-100 py-2">Masuk</button>
    </form>
    <hr>
    <div class="small text-muted">Akun demo (sandi <code>simkopma123</code>):<br>
      admin@ / petugas@ / pengurus@ / andi@<code>simkopma.test</code></div>
  </div>
</div>
</body></html>


