<?php $edit = Auth::is('admin', 'petugas'); ?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Data Barang & Stok</h3>
<?php if ($edit): ?><a href="<?= url('barang/form') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah</a><?php endif; ?></div>
<form class="mb-3 d-flex gap-2"><input type="hidden" name="r" value="barang/index"><input name="q" class="form-control" placeholder="Cari kode / nama / kategori" value="<?= e($q) ?>"><button class="btn btn-outline-success">Cari</button></form>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th class="num">Harga beli</th><th class="num">Harga jual</th><th class="num">Stok</th><th class="num">Min</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $b): $low = $b['stok'] <= $b['stok_minimum']; ?>
<tr class="<?= $low ? 'table-warning' : '' ?>"><td><?= e($b['kode_barang']) ?></td><td><?= e($b['nama_barang']) ?> <?= $low ? '<span class="badge text-bg-danger">Menipis</span>' : '' ?></td><td><?= e($b['kategori']) ?></td>
<td class="num"><?= rupiah($b['harga_beli']) ?></td><td class="num"><?= rupiah($b['harga_jual']) ?></td><td class="num fw-bold"><?= $b['stok'] ?> <?= e($b['satuan']) ?></td><td class="num"><?= $b['stok_minimum'] ?></td>
<td class="text-end text-nowrap"><?php if ($edit): ?>
 <form method="post" action="<?= url('barang/restock') ?>" class="d-inline-flex gap-1"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $b['id_barang'] ?>">
   <input type="number" name="jumlah" min="1" class="form-control form-control-sm" style="width:70px" placeholder="+stok"><button class="btn btn-sm btn-outline-success">Tambah</button></form>
 <a class="btn btn-sm btn-outline-primary" href="<?= url('barang/form', ['id' => $b['id_barang']]) ?>">Ubah</a>
 <form method="post" action="<?= url('barang/hapus') ?>" class="d-inline" data-confirm="Hapus barang ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $b['id_barang'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
<?php endif; ?></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data.</td></tr>'; ?>
</tbody></table></div></div>
