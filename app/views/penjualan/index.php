<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0"><?= e($title) ?></h3>
<?php if (Auth::is('petugas')): ?><a href="<?= url('penjualan/kasir') ?>" class="btn btn-success"><i class="bi bi-cart3"></i> Transaksi baru</a><?php endif; ?></div>
<form class="row g-2 mb-3"><input type="hidden" name="r" value="penjualan/index">
  <div class="col-auto"><input type="date" name="dari" class="form-control" value="<?= e($dari) ?>"></div>
  <div class="col-auto"><input type="date" name="sampai" class="form-control" value="<?= e($sampai) ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-success">Filter</button></div></form>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Nota</th><th>Tanggal</th><th>Anggota</th><th>Kasir</th><th>Metode</th><th class="num">Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $p): ?><tr><td><?= e($p['no_nota']) ?></td><td><?= tgl($p['tanggal_transaksi'], true) ?></td><td><?= e($p['nama_anggota'] ?? 'Umum') ?></td><td><?= e($p['nama_kasir']) ?></td>
<td><?= e($p['metode_bayar']) ?></td><td class="num"><?= rupiah($p['total']) ?></td><td><?= badge_status($p['status']) ?></td>
<td><a href="<?= url('penjualan/nota', ['id' => $p['id_penjualan']]) ?>" class="btn btn-sm btn-outline-secondary">Nota</a></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>'; ?></tbody></table></div></div>
