<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - SIMKOPMA UNY</title>
<link rel="icon" type="image/png" href="<?= asset('img/logo-uny.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <div class="text-center mb-4">
      <div class="login-logo-wrap">
        <img src="<?= asset('img/logo-uny.png') ?>" alt="Logo Universitas Negeri Yogyakarta">
      </div>
      <h3 class="fw-bold mb-1" style="color:var(--navy)">SIMKOPMA</h3>
      <div class="text-muted small">Sistem Informasi Manajemen Koperasi Mahasiswa</div>
      <div class="fw-semibold mt-1" style="font-size:.76rem;color:var(--primary)">Universitas Negeri Yogyakarta</div>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 mb-3">
        <i class="bi bi-exclamation-circle"></i>
        <span><?= e($error) ?></span>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= url('auth/login') ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <div class="input-icon-wrap">
          <i class="bi bi-envelope input-icon"></i>
          <input type="email" id="email" name="email" class="form-control" placeholder="nama@simkopma.test" required autofocus value="<?= e(old('email')) ?>">
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label">Kata sandi</label>
        <div class="input-icon-wrap">
          <i class="bi bi-lock input-icon"></i>
          <input type="password" id="password" name="password" class="form-control pe-5" placeholder="Masukkan kata sandi" required>
          <button type="button" class="toggle-pass" id="togglePass" title="Tampilkan sandi" aria-label="Tampilkan sandi">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>
      <button class="btn btn-login" type="submit">Masuk ke SIMKOPMA</button>
    </form>

    <div class="demo-box">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="text-muted fw-semibold" style="font-size:.74rem">AKUN DEMO (klik untuk isi otomatis)</span>
        <code style="font-size:.72rem">simkopma123</code>
      </div>
      <div class="d-flex flex-wrap gap-1">
        <button type="button" class="demo-chip" data-email="admin@simkopma.test"><i class="bi bi-shield-check"></i> Admin</button>
        <button type="button" class="demo-chip" data-email="petugas@simkopma.test"><i class="bi bi-person-badge"></i> Petugas</button>
        <button type="button" class="demo-chip" data-email="pengurus@simkopma.test"><i class="bi bi-briefcase"></i> Pengurus</button>
        <button type="button" class="demo-chip" data-email="andi@simkopma.test"><i class="bi bi-person"></i> Anggota</button>
      </div>
    </div>
  </div>
</div>
<script>
document.getElementById('togglePass').addEventListener('click', function () {
  const p = document.getElementById('password');
  const show = p.type === 'password';
  p.type = show ? 'text' : 'password';
  this.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
});
document.querySelectorAll('.demo-chip').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('email').value = btn.dataset.email;
    document.getElementById('password').value = 'simkopma123';
    document.getElementById('email').focus();
  });
});
</script>
</body>
</html>
