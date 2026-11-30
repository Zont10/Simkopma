<h3 class="mb-3"><?= e($title) ?></h3>
<div class="card"><div class="card-body">
<form method="post" action="<?= url('pengetahuan/simpan') ?>" class="row g-3"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $a['id_artikel'] ?? 0 ?>">
  <div class="col-md-8"><label class="form-label">Judul</label><input name="judul" class="form-control" required maxlength="150" value="<?= e($_POST['judul'] ?? ($a['judul'] ?? '')) ?>"></div>
  <div class="col-md-4"><label class="form-label">Kategori</label><select name="kategori" class="form-select"><?php foreach (Artikel::KATEGORI as $k): ?><option <?= ($a['kategori'] ?? '') === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?></select></div>
  <div class="col-12"><label class="form-label">Isi</label><textarea name="isi" rows="12" class="form-control" required><?= e($_POST['isi'] ?? ($a['isi_artikel'] ?? '')) ?></textarea></div>
  <div class="col-12"><button class="btn btn-success">Simpan</button> <a class="btn btn-light" href="<?= url('pengetahuan/index') ?>">Batal</a></div>
</form></div></div>
