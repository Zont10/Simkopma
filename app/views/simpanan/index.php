<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0"><?= e($title) ?></h3>
<?php if (Auth::is('petugas')): ?><a href="<?= url('simpanan/form') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Setor / Tarik</a><?php endif; ?></div>
<?php if ($ringkas): ?>
<div class="row g-3 mb-3"><?php foreach (['pokok', 'wajib', 'sukarela', 'total'] as $k): ?>
  <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body"><div class="small text-muted"><?= ucfirst($k) ?></div><div class="fs-5 fw-bold"><?= rupiah($ringkas[$k]) ?></div></div></div></div><?php endforeach; ?></div>
<?php endif; ?>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Tanggal</th><?php if (!$ringkas): ?><th>Anggota</th><?php endif; ?><th>Jenis</th><th>Tipe</th><th class="num">Jumlah</th><th>Keterangan</th><th>Petugas</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $s): ?><tr><td><?= tgl($s['tanggal']) ?></td><?php if (!$ringkas): ?><td><?= e($s['no_anggota'] . ' ' . $s['nama']) ?></td><?php endif; ?>
<td><?= e(ucfirst($s['jenis'])) ?></td><td class="<?= $s['tipe'] === 'setor' ? 'text-success' : 'text-danger' ?>"><?= e($s['tipe']) ?></td><td class="num"><?= rupiah($s['jumlah']) ?></td>
<td><?= e($s['keterangan']) ?></td><td><?= e($s['nama_petugas']) ?></td><td><a class="btn btn-sm btn-outline-secondary" href="<?= url('simpanan/bukti', ['id' => $s['id_simpanan']]) ?>">Bukti</a></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>'; ?></tbody></table></div></div>
