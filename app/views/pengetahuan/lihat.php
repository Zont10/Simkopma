<a href="<?= url('pengetahuan/index') ?>" class="btn btn-light mb-3">&larr; Kembali</a>
<div class="card"><div class="card-body">
  <span class="badge text-bg-success"><?= e($a['kategori']) ?></span>
  <h3 class="mt-2"><?= e($a['judul']) ?></h3>
  <p class="small text-muted">Oleh <?= e($a['penulis']) ?> &middot; <?= tgl($a['tanggal_terbit'], true) ?><?= $a['updated_at'] ? ' &middot; diperbarui ' . tgl($a['updated_at'], true) : '' ?></p>
  <div class="article-body"><?= e($a['isi_artikel']) ?></div>
</div></div>
