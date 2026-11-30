<div class="d-flex justify-content-between mb-3"><h3><?= e($a['nama']) ?> <small class="text-muted fs-6"><?= e($a['no_anggota']) ?></small> <?= badge_status($a['status']) ?></h3>
<a href="<?= url('anggota/index') ?>" class="btn btn-light">Kembali</a></div>
<div class="row g-3 mb-3">
  <div class="col-md-4"><div class="card"><div class="card-body small">
    <div><b>NIM:</b> <?= e($a['nim']) ?></div><div><b>Email:</b> <?= e($a['email']) ?></div><div><b>Prodi:</b> <?= e($a['prodi']) ?></div>
    <div><b>No. HP:</b> <?= e($a['no_hp']) ?></div><div><b>Gabung:</b> <?= tgl($a['tanggal_gabung']) ?></div></div></div></div>
  <div class="col-md-8"><div class="card"><div class="card-body"><h6>Saldo simpanan</h6>
    <div class="row text-center"><?php foreach (['pokok', 'wajib', 'sukarela', 'total'] as $k): ?>
      <div class="col-3"><div class="small text-muted"><?= ucfirst($k) ?></div><div class="fw-bold"><?= rupiah($simpanan[$k]) ?></div></div><?php endforeach; ?></div></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-6"><div class="card"><div class="card-body"><h6>Riwayat simpanan</h6><table class="table table-sm"><tbody>
    <?php foreach (array_slice($riwayat, 0, 10) as $s): ?><tr><td><?= tgl($s['tanggal']) ?></td><td><?= e(ucfirst($s['jenis'])) ?></td>
    <td class="<?= $s['tipe'] === 'setor' ? 'text-success' : 'text-danger' ?>"><?= e($s['tipe']) ?></td><td class="num"><?= rupiah($s['jumlah']) ?></td></tr>
    <?php endforeach; if (!$riwayat) echo '<tr><td class="text-muted">Belum ada.</td></tr>'; ?></tbody></table></div></div></div>
  <div class="col-lg-6"><div class="card"><div class="card-body"><h6>Pinjaman</h6><table class="table table-sm"><tbody>
    <?php foreach ($pinjaman as $p): ?><tr><td><?= tgl($p['tanggal_pengajuan']) ?></td><td class="num"><?= rupiah($p['jumlah_pinjaman']) ?></td><td><?= badge_status($p['status']) ?></td>
    <td><a href="<?= url('pinjaman/detail', ['id' => $p['id_pinjaman']]) ?>">Detail</a></td></tr>
    <?php endforeach; if (!$pinjaman) echo '<tr><td class="text-muted">Belum ada.</td></tr>'; ?></tbody></table></div></div></div>
</div>
