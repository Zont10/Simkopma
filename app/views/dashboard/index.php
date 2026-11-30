<?php
$scripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script>
new Chart(document.getElementById("cJual"), {type:"bar", data:{labels:' . json_encode(array_column($harian, 'label')) . ',
 datasets:[{label:"Omzet (Rp)", data:' . json_encode(array_column($harian, 'total')) . ', backgroundColor:"#2e86ab"}]}, options:{plugins:{legend:{display:false}}}});
new Chart(document.getElementById("cSimp"), {type:"doughnut", data:{labels:' . json_encode(array_map('ucfirst', array_column($komposisi, 'jenis'))) . ',
 datasets:[{data:' . json_encode(array_map('floatval', array_column($komposisi, 'total'))) . ', backgroundColor:["#2e9e5b","#2e86ab","#e5a50a"]}]}});
</script>';
$cards = [
    ['Omzet hari ini', rupiah($r['omzet_hari']), 'bi-currency-dollar'],
    ['Omzet bulan ini', rupiah($r['omzet_bulan']), 'bi-graph-up'],
    ['Total simpanan', rupiah($r['total_simpanan']), 'bi-piggy-bank'],
    ['Pinjaman beredar', rupiah($r['pinjaman_beredar']), 'bi-cash-coin'],
    ['Anggota aktif', $r['anggota_aktif'], 'bi-people'],
    ['Pengajuan menunggu', $r['pengajuan_menunggu'], 'bi-hourglass-split'],
    ['Stok menipis', $r['stok_menipis'], 'bi-exclamation-triangle'],
];
?>
<h3 class="mb-3">Dashboard <small class="text-muted fs-6"><?= date('d/m/Y') ?></small></h3>
<div class="row g-3 mb-4">
  <?php foreach ($cards as $c): ?>
  <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body">
    <div class="text-muted small"><i class="bi <?= $c[2] ?>"></i> <?= e($c[0]) ?></div><div class="fs-5 fw-bold"><?= e($c[1]) ?></div>
  </div></div></div>
  <?php endforeach; ?>
</div>
<div class="row g-3 mb-4">
  <div class="col-lg-8"><div class="card"><div class="card-body"><h6>Penjualan 7 hari terakhir</h6><canvas id="cJual" height="110"></canvas></div></div></div>
  <div class="col-lg-4"><div class="card"><div class="card-body"><h6>Komposisi simpanan</h6><canvas id="cSimp"></canvas></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-6"><div class="card"><div class="card-body">
    <h6>Barang stok menipis</h6>
    <table class="table table-sm mb-0"><thead><tr><th>Barang</th><th class="num">Stok</th><th class="num">Min</th></tr></thead><tbody>
    <?php foreach ($menipis as $b): ?><tr><td><?= e($b['nama_barang']) ?></td><td class="num text-danger fw-bold"><?= $b['stok'] ?></td><td class="num"><?= $b['stok_minimum'] ?></td></tr>
    <?php endforeach; if (!$menipis) echo '<tr><td colspan="3" class="text-muted">Semua stok aman.</td></tr>'; ?></tbody></table>
  </div></div></div>
  <div class="col-lg-6"><div class="card"><div class="card-body">
    <h6>Pengajuan pinjaman menunggu</h6>
    <table class="table table-sm mb-0"><tbody>
    <?php foreach ($menunggu as $p): ?><tr><td><?= e($p['nama']) ?></td><td class="num"><?= rupiah($p['jumlah_pinjaman']) ?></td><td><?= badge_status($p['status']) ?></td>
      <td><a href="<?= url('pinjaman/detail', ['id' => $p['id_pinjaman']]) ?>">Buka</a></td></tr>
    <?php endforeach; if (!$menunggu) echo '<tr><td class="text-muted">Tidak ada.</td></tr>'; ?></tbody></table>
  </div></div></div>
</div>

