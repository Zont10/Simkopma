<?php $v = fn($k, $d = '') => e($_POST[$k] ?? ($b[$k] ?? $d)); ?>
<h3 class="mb-3"><?= e($title) ?></h3>
<div class="card"><div class="card-body">
<form method="post" action="<?= url('barang/simpan') ?>" class="row g-3"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $b['id_barang'] ?? 0 ?>">
  <div class="col-md-4"><label class="form-label">Kode barang</label><input name="kode_barang" class="form-control" required value="<?= $v('kode_barang') ?>"></div>
  <div class="col-md-8"><label class="form-label">Nama barang</label><input name="nama_barang" class="form-control" required value="<?= $v('nama_barang') ?>"></div>
  <div class="col-md-6"><label class="form-label">Kategori</label><input name="kategori" class="form-control" list="kat" value="<?= $v('kategori') ?>"><datalist id="kat"><option>ATK<option>Makanan<option>Minuman<option>Lainnya</datalist></div>
  <div class="col-md-6"><label class="form-label">Satuan</label><input name="satuan" class="form-control" value="<?= $v('satuan', 'pcs') ?>"></div>
  <div class="col-md-3"><label class="form-label">Harga beli</label><input type="number" min="0" step="1" name="harga_beli" class="form-control" value="<?= $v('harga_beli', 0) ?>"></div>
  <div class="col-md-3"><label class="form-label">Harga jual</label><input type="number" min="0" step="1" name="harga_jual" class="form-control" value="<?= $v('harga_jual', 0) ?>"></div>
  <div class="col-md-3"><label class="form-label">Stok</label><input type="number" min="0" name="stok" class="form-control" value="<?= $v('stok', 0) ?>"></div>
  <div class="col-md-3"><label class="form-label">Stok minimum</label><input type="number" min="0" name="stok_minimum" class="form-control" value="<?= $v('stok_minimum', 0) ?>"></div>
  <div class="col-12"><button class="btn btn-success">Simpan</button> <a href="<?= url('barang/index') ?>" class="btn btn-light">Batal</a></div>
</form></div></div>
