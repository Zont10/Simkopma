<?php
$labelsJual = json_encode(array_column($harian, 'label'));
$dataJual = json_encode(array_column($harian, 'total'));
$labelsSimp = json_encode(array_map('ucfirst', array_column($komposisi, 'jenis')));
$dataSimp = json_encode(array_map('floatval', array_column($komposisi, 'total')));
$scripts = <<<HTML
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
Chart.defaults.color = '#64748b';

const cJ = document.getElementById('cJual').getContext('2d');
const grad = cJ.createLinearGradient(0, 0, 0, 260);
grad.addColorStop(0, 'rgba(0, 132, 180, 0.22)');
grad.addColorStop(1, 'rgba(0, 132, 180, 0.0)');

new Chart(cJ, {
  type: 'line',
  data: {
    labels: {$labelsJual},
    datasets: [{
      label: 'Omzet (Rp)',
      data: {$dataJual},
      borderColor: '#0084b4',
      backgroundColor: grad,
      fill: true,
      tension: 0.35,
      borderWidth: 2.5,
      pointBackgroundColor: '#ffffff',
      pointBorderColor: '#0084b4',
      pointBorderWidth: 2.5,
      pointRadius: 4.5,
      pointHoverRadius: 6
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: '#0f172a', padding: 10, cornerRadius: 10,
        callbacks: { label: ctx => 'Rp ' + Number(ctx.raw).toLocaleString('id-ID') }
      }
    },
    scales: {
      x: { grid: { display: false }, border: { display: false } },
      y: {
        beginAtZero: true,
        suggestedMax: 100000,
        border: { display: false },
        grid: { color: '#f1f5f9' },
        ticks: { callback: v => Number(v).toLocaleString('id-ID') }
      }
    }
  }
});

new Chart(document.getElementById('cSimp'), {
  type: 'doughnut',
  data: {
    labels: {$labelsSimp},
    datasets: [{
      data: {$dataSimp},
      backgroundColor: ['#10b981', '#0284c7', '#f59e0b'],
      borderColor: '#ffffff',
      borderWidth: 3,
      hoverOffset: 5
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    cutout: '75%',
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: '#0f172a', padding: 10, cornerRadius: 10,
        callbacks: { label: ctx => ctx.label + ': Rp ' + Number(ctx.raw).toLocaleString('id-ID') }
      }
    }
  }
});
</script>
HTML;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h3 class="mb-0">Dashboard</h3>
    <div class="text-muted small mt-1">Ringkasan aktivitas koperasi hari ini</div>
  </div>
  <div class="date-pill"><i class="bi bi-calendar3 text-primary"></i> <?= date('d/m/Y') ?></div>
</div>

<!-- KPI Utama (4 kartu) -->
<div class="row g-3 mb-3">
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-hover kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <span class="kpi-label">Omzet hari ini</span>
        <span class="icon-pill green"><i class="bi bi-currency-dollar"></i></span>
      </div>
      <div class="kpi-val"><?= rupiah($r['omzet_hari']) ?></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-hover kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <span class="kpi-label">Omzet bulan ini</span>
        <span class="icon-pill blue"><i class="bi bi-graph-up-arrow"></i></span>
      </div>
      <div class="kpi-val"><?= rupiah($r['omzet_bulan']) ?></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-hover kpi-card kpi-featured">
      <div class="d-flex justify-content-between align-items-start">
        <span class="kpi-label">Total simpanan</span>
        <span class="icon-pill glass"><i class="bi bi-wallet2"></i></span>
      </div>
      <div class="kpi-val"><?= rupiah($r['total_simpanan']) ?></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-hover kpi-card">
      <div class="d-flex justify-content-between align-items-start">
        <span class="kpi-label">Pinjaman beredar</span>
        <span class="icon-pill amber"><i class="bi bi-cash-coin"></i></span>
      </div>
      <div class="kpi-val"><?= rupiah($r['pinjaman_beredar']) ?></div>
    </div>
  </div>
</div>

<!-- KPI Sekunder (3 kartu ringkas) -->
<div class="row g-3 mb-4">
  <div class="col-12 col-md-4">
    <div class="card card-hover kpi-mini">
      <span class="icon-pill indigo"><i class="bi bi-people"></i></span>
      <div>
        <div class="kpi-label">Anggota aktif</div>
        <div class="kpi-val"><?= (int) $r['anggota_aktif'] ?></div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card card-hover kpi-mini">
      <span class="icon-pill purple"><i class="bi bi-hourglass-split"></i></span>
      <div>
        <div class="kpi-label">Pengajuan menunggu</div>
        <div class="kpi-val"><?= (int) $r['pengajuan_menunggu'] ?></div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card card-hover kpi-mini">
      <span class="icon-pill red"><i class="bi bi-exclamation-triangle"></i></span>
      <div>
        <div class="kpi-label">Stok menipis</div>
        <div class="kpi-val" style="color:<?= $r['stok_menipis'] > 0 ? 'var(--red)' : 'var(--text)' ?>"><?= (int) $r['stok_menipis'] ?></div>
      </div>
    </div>
  </div>
</div>

<!-- Grafik -->
<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-body p-4">
        <h6 class="mb-0">Penjualan 7 hari terakhir</h6>
        <div class="text-muted small mb-3">Tren omzet transaksi harian</div>
        <canvas id="cJual" height="108"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-body p-4 d-flex flex-column">
        <h6 class="mb-0">Komposisi simpanan</h6>
        <div class="text-muted small mb-3">Proporsi Pokok, Wajib &amp; Sukarela</div>
        <div class="my-auto">
          <div class="donut-wrap">
            <canvas id="cSimp"></canvas>
            <div class="donut-center">
              <span class="donut-lbl">Total</span>
              <span class="donut-val"><?= rupiah($r['total_simpanan']) ?></span>
            </div>
          </div>
          <div class="donut-legend">
            <?php
            $warnaSimp = ['#10b981', '#0284c7', '#f59e0b'];
            foreach ($komposisi as $i => $k): ?>
              <span class="donut-legend-item">
                <span class="donut-dot" style="background:<?= $warnaSimp[$i % 3] ?>"></span>
                <?= e(ucfirst($k['jenis'])) ?>
              </span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Panel Bawah -->
<div class="row g-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="mb-0">Barang stok menipis</h6>
          <a href="<?= url('barang/index') ?>" class="small fw-semibold">Lihat semua &rarr;</a>
        </div>
        <?php if ($menipis): ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($menipis as $b):
              $pct = $b['stok_minimum'] > 0 ? min(100, round($b['stok'] / $b['stok_minimum'] * 100)) : 0; ?>
              <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="fw-semibold small"><?= e($b['nama_barang']) ?></span>
                  <span class="stock-pill">Sisa <?= (int) $b['stok'] ?></span>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <div class="stock-track flex-grow-1"><div class="stock-fill" style="width:<?= $pct ?>%"></div></div>
                  <span class="text-muted" style="font-size:.74rem;white-space:nowrap">Min: <?= (int) $b['stok_minimum'] ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-check-lg"></i></div>
            <div class="fw-semibold small">Semua stok aman</div>
            <div class="text-muted" style="font-size:.78rem">Tidak ada barang di bawah batas minimum.</div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="mb-0">Pengajuan pinjaman menunggu</h6>
          <a href="<?= url('pinjaman/index') ?>" class="small fw-semibold">Kelola &rarr;</a>
        </div>
        <?php if ($menunggu): ?>
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead><tr><th>Anggota</th><th class="num">Jumlah</th><th>Status</th><th></th></tr></thead>
              <tbody>
              <?php foreach ($menunggu as $p): ?>
                <tr>
                  <td class="fw-medium"><?= e($p['nama']) ?></td>
                  <td class="num"><?= rupiah($p['jumlah_pinjaman']) ?></td>
                  <td><?= badge_status($p['status']) ?></td>
                  <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= url('pinjaman/detail', ['id' => $p['id_pinjaman']]) ?>">Buka</a></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-check-lg"></i></div>
            <div class="fw-semibold small">Tidak ada antrean</div>
            <div class="text-muted" style="font-size:.78rem">Semua pengajuan pinjaman sudah diproses.</div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
