<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0"><?= e($title) ?></h3>
<?php if (Auth::is('anggota')): ?><a href="<?= url('pinjaman/ajukan') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Ajukan pinjaman</a><?php endif; ?></div>
<?php if (!Auth::is('anggota')): ?>
<div class="mb-3 d-flex flex-wrap gap-1">
  <a class="btn btn-sm <?= $status === '' ? 'btn-success' : 'btn-outline-success' ?>" href="<?= url('pinjaman/index') ?>">Semua</a>
  <?php foreach (['diajukan', 'diverifikasi', 'disetujui', 'dicairkan', 'lunas', 'ditolak'] as $s): ?>
  <a class="btn btn-sm <?= $status === $s ? 'btn-success' : 'btn-outline-success' ?>" href="<?= url('pinjaman/index', ['status' => $s]) ?>"><?= ucfirst($s) ?></a><?php endforeach; ?></div>
<?php endif; ?>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>ID</th><th>Tgl ajuan</th><?php if (!Auth::is('anggota')): ?><th>Anggota</th><?php endif; ?><th class="num">Jumlah</th><th>Tenor</th><th>Angsuran</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $p): ?><tr><td>#P-<?= str_pad((string) $p['id_pinjaman'], 3, '0', STR_PAD_LEFT) ?></td><td><?= tgl($p['tanggal_pengajuan']) ?></td>
<?php if (!Auth::is('anggota')): ?><td><?= e($p['no_anggota'] . ' ' . $p['nama']) ?></td><?php endif; ?>
<td class="num"><?= rupiah($p['jumlah_pinjaman']) ?></td><td><?= $p['tenor_bulan'] ?> bln</td><td><?= $p['terbayar'] ?>/<?= $p['tenor_bulan'] ?></td><td><?= badge_status($p['status']) ?></td>
<td><a class="btn btn-sm btn-outline-secondary" href="<?= url('pinjaman/detail', ['id' => $p['id_pinjaman']]) ?>">Detail</a></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada pinjaman.</td></tr>'; ?></tbody></table></div></div>
