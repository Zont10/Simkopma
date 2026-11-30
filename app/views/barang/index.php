<?php $edit = Auth::is('admin', 'petugas'); ?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Data Barang dan Stok</h3>
<?php if ($edit): ?><a href="<?= url('barang/form') ?>" class="btn btn-success px-4">+ Tambah Barang</a><?php endif; ?></div>
<form class="mb-3" style="max-width:410px"><input type="hidden" name="r" value="barang/index"><input name="q" class="form-control" placeholder="Cari barang..." value="<?= e($q) ?>"></form>
<div class="card table-card"><div class="table-responsive"><table class="table">
<thead><tr><th>Kode</th><th>Nama barang</th><th>Kategori</th><th>Harga jual</th><th>Stok</th><th>Status / Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $b): $low = $b['stok'] <= $b['stok_minimum']; ?>
<tr><td><?= e($b['kode_barang']) ?></td><td><?= e($b['nama_barang']) ?></td><td><?= e($b['kategori']) ?></td>
<td><?= number_format($b['harga_jual'], 0, ',', '.') ?></td><td><?= $b['stok'] ?></td>
<td class="text-nowrap">
<?php if ($low): ?><span class="pill pill-red" style="min-width:0;padding:.2rem .8rem">Menipis</span> <?php endif; ?>
<?php if ($edit): ?>
 <a class="btn btn-sm btn-success" href="<?= url('barang/form', ['id' => $b['id_barang']]) ?>">Ubah</a>
 <form method="post" action="<?= url('barang/restock') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $b['id_barang'] ?>"><input type="hidden" name="jumlah" value="">
   <button type="button" class="btn btn-sm btn-aksi-hijau" onclick="const j=prompt('Tambah stok berapa?');if(j){this.form.jumlah.value=j;this.form.submit();}">+Stok</button></form>
 <?php if (!$low): ?><form method="post" action="<?= url('barang/hapus') ?>" class="d-inline" data-confirm="Hapus barang ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $b['id_barang'] ?>"><button class="btn btn-sm btn-aksi-merah">Hapus</button></form><?php endif; ?>
<?php endif; ?></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="6" class="text-muted">Tidak ada data.</td></tr>'; ?>
</tbody></table></div></div>
