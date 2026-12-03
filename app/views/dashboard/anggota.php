<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h3 class="mb-0">Halo, <?= e(Auth::user()['nama']) ?></h3>
    <div class="text-muted small mt-1">Anggota <?= e($anggota['no_anggota']) ?> &middot; <?= e($anggota['prodi']) ?></div>
  </div>
  <div class="date-pill"><i class="bi bi-calendar3 text-primary"></i> <?= date('d/m/Y') ?></div>
</div>

<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-hover kpi-card kpi-featured">
      <div class="d-flex justify-content-between align-items-start">
        <span class="kpi-label">Total simpanan</span>
        <span class="icon-pill glass"><i class="bi bi-wallet2"></i></span>
      </div>
      <div class="kpi-val"><?= rupiah($simpanan['total']) ?></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-hover kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <span class="kpi-label">Pokok &amp; Wajib</span>
        <span class="icon-pill green"><i class="bi bi-piggy-bank"></i></span>
      </div>
      <div class="kpi-val" style="font-size:1.15rem"><?= rupiah($simpanan['pokok']) ?> / <?= rupiah($simpanan['wajib']) ?></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-hover kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <span class="kpi-label">Simpanan sukarela</span>
        <span class="icon-pill blue"><i class="bi bi-safe2"></i></span>
      </div>
      <div class="kpi-val"><?= rupiah($simpanan['sukarela']) ?></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-hover kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <span class="kpi-label">Plafon pinjaman</span>
        <span class="icon-pill amber"><i class="bi bi-cash-coin"></i></span>
      </div>
      <div class="kpi-val"><?= rupiah($plafon) ?></div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="mb-0">Pinjaman saya</h6>
          <a href="<?= url('pinjaman/ajukan') ?>" class="btn btn-sm btn-success"><i class="bi bi-plus-lg"></i> Ajukan</a>
        </div>
        <?php if ($pinjaman): ?>
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead><tr><th>Tanggal</th><th class="num">Jumlah</th><th>Status</th><th></th></tr></thead>
              <tbody>
              <?php foreach ($pinjaman as $p): ?>
                <tr>
                  <td><?= tgl($p['tanggal_pengajuan']) ?></td>
                  <td class="num fw-medium"><?= rupiah($p['jumlah_pinjaman']) ?></td>
                  <td><?= badge_status($p['status']) ?></td>
                  <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= url('pinjaman/detail', ['id' => $p['id_pinjaman']]) ?>">Detail</a></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-check-lg"></i></div>
            <div class="fw-semibold small">Belum ada pinjaman</div>
            <div class="text-muted" style="font-size:.78rem">Anda dapat mengajukan pinjaman sesuai plafon.</div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="mb-0">Belanja terakhir</h6>
          <a href="<?= url('penjualan/index') ?>" class="small fw-semibold">Lihat semua &rarr;</a>
        </div>
        <?php if ($belanja): ?>
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead><tr><th>Nota</th><th>Tanggal</th><th class="num">Total</th><th></th></tr></thead>
              <tbody>
              <?php foreach ($belanja as $b): ?>
                <tr>
                  <td class="fw-medium"><?= e($b['no_nota']) ?></td>
                  <td><?= tgl($b['tanggal_transaksi'], true) ?></td>
                  <td class="num"><?= rupiah($b['total']) ?></td>
                  <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= url('penjualan/nota', ['id' => $b['id_penjualan']]) ?>">Nota</a></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-bag"></i></div>
            <div class="fw-semibold small">Belum ada riwayat belanja</div>
            <div class="text-muted" style="font-size:.78rem">Transaksi kasir Anda akan tampil di sini.</div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
