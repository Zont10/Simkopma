<h3 class="mb-1">Halo, <?= e(Auth::user()['nama']) ?></h3>
<p class="text-muted">Anggota <?= e($anggota['no_anggota']) ?> &middot; <?= e($anggota['prodi']) ?></p>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body"><div class="small text-muted">Total simpanan</div><div class="fs-5 fw-bold"><?= rupiah($simpanan['total']) ?></div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body"><div class="small text-muted">Pokok / Wajib</div><div class="fw-bold"><?= rupiah($simpanan['pokok']) ?> / <?= rupiah($simpanan['wajib']) ?></div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body"><div class="small text-muted">Sukarela</div><div class="fs-5 fw-bold"><?= rupiah($simpanan['sukarela']) ?></div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body"><div class="small text-muted">Plafon pinjaman</div><div class="fs-5 fw-bold"><?= rupiah($plafon) ?></div></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-6"><div class="card"><div class="card-body">
    <div class="d-flex justify-content-between"><h6>Pinjaman saya</h6><a href="<?= url('pinjaman/ajukan') ?>" class="btn btn-sm btn-success">Ajukan</a></div>
    <table class="table table-sm mb-0"><tbody>
    <?php foreach ($pinjaman as $p): ?><tr><td><?= tgl($p['tanggal_pengajuan']) ?></td><td class="num"><?= rupiah($p['jumlah_pinjaman']) ?></td><td><?= badge_status($p['status']) ?></td>
      <td><a href="<?= url('pinjaman/detail', ['id' => $p['id_pinjaman']]) ?>">Detail</a></td></tr>
    <?php endforeach; if (!$pinjaman) echo '<tr><td class="text-muted">Belum ada pinjaman.</td></tr>'; ?></tbody></table>
  </div></div></div>
  <div class="col-lg-6"><div class="card"><div class="card-body">
    <h6>Belanja terakhir</h6>
    <table class="table table-sm mb-0"><tbody>
    <?php foreach ($belanja as $b): ?><tr><td><?= e($b['no_nota']) ?></td><td><?= tgl($b['tanggal_transaksi'], true) ?></td><td class="num"><?= rupiah($b['total']) ?></td>
      <td><a href="<?= url('penjualan/nota', ['id' => $b['id_penjualan']]) ?>">Nota</a></td></tr>
    <?php endforeach; if (!$belanja) echo '<tr><td class="text-muted">Belum ada belanja.</td></tr>'; ?></tbody></table>
  </div></div></div>
</div>
