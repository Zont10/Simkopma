<?php
$labelK = [];
$tot = array_sum(array_map(fn($k) => max(0, (float) $k['total']), $komposisi)) ?: 1;
foreach ($komposisi as $k) $labelK[] = ucfirst($k['jenis']) . ' ' . round(max(0, $k['total']) / $tot * 100) . '%';
$scripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script>
Chart.defaults.font.family = "Roboto, sans-serif";
new Chart(document.getElementById("cJual"), {type:"bar", data:{labels:' . json_encode(array_column($mingguan, 'label')) . ',
 datasets:[{data:' . json_encode(array_column($mingguan, 'total')) . ', backgroundColor:"#2e86ab", barPercentage:.5}]},
 options:{plugins:{legend:{display:false}, tooltip:{callbacks:{label:c=>c.raw+" jt"}}}, scales:{y:{beginAtZero:true,grid:{display:false}},x:{grid:{display:false}}}}});
new Chart(document.getElementById("cSimp"), {type:"doughnut", data:{labels:' . json_encode($labelK) . ',
 datasets:[{data:' . json_encode(array_map(fn($k) => max(0, (float) $k['total']), $komposisi)) . ', backgroundColor:["#2e9e5b","#2e86ab","#e5a50a"], borderWidth:2}]},
 options:{cutout:"50%", plugins:{legend:{position:"right"}}}});
</script>';
$kartu = [
    ['Omzet penjualan bulan ini', juta($omzet), 'blue'],
    ['Total simpanan anggota', juta($r['total_simpanan']), 'green'],
    ['Pinjaman beredar', juta($r['pinjaman_beredar']), 'amber'],
    ['Anggota aktif', $r['anggota_aktif'], 'red'],
];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Dashboard Pengurus (MIS)</h3>
  <form><input type="hidden" name="r" value="dashboard/index">
    <input type="month" name="periode" class="form-control" value="<?= e($periode) ?>" onchange="this.form.submit()" title="Periode"></form>
</div>
<div class="row g-3 mb-4">
  <?php foreach ($kartu as [$lbl, $val, $w]): ?>
  <div class="col-6 col-xl-3"><div class="card card-accent <?= $w ?>"><div class="card-body px-4 py-3">
    <div class="big <?= $w ?>"><?= e($val) ?></div><div class="sub"><?= e($lbl) ?></div></div></div></div>
  <?php endforeach; ?>
</div>
<div class="row g-3 mb-4">
  <div class="col-lg-7"><div class="card h-100"><div class="card-body"><h5>Penjualan per Minggu (juta Rp)</h5><canvas id="cJual" height="130"></canvas></div></div></div>
  <div class="col-lg-5"><div class="card h-100"><div class="card-body"><h5>Komposisi Simpanan</h5><canvas id="cSimp" height="160"></canvas></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-7"><h5 class="mb-2">Barang Stok Menipis</h5>
    <div class="card table-card"><div class="table-responsive"><table class="table"><thead><tr><th>Kode</th><th>Nama barang</th><th>Stok</th><th>Stok minimum</th></tr></thead><tbody>
    <?php foreach ($menipis as $b): ?><tr><td><?= e($b['kode_barang']) ?></td><td><?= e($b['nama_barang']) ?></td><td><?= $b['stok'] ?></td><td><?= $b['stok_minimum'] ?></td></tr>
    <?php endforeach; if (!$menipis) echo '<tr><td colspan="4" class="text-muted">Semua stok aman.</td></tr>'; ?></tbody></table></div></div></div>
  <div class="col-lg-5"><h5 class="mb-2">Pengajuan Pinjaman Menunggu</h5>
    <div class="card table-card"><div class="table-responsive"><table class="table"><thead><tr><th>Anggota</th><th>Jumlah</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($menunggu as $p): ?><tr><td><a href="<?= url('pinjaman/detail', ['id' => $p['id_pinjaman']]) ?>"><?= e($p['nama']) ?></a></td><td><?= rupiah($p['jumlah_pinjaman']) ?></td><td><?= badge_status($p['status']) ?></td></tr>
    <?php endforeach; if (!$menunggu) echo '<tr><td colspan="3" class="text-muted">Tidak ada.</td></tr>'; ?></tbody></table></div></div></div>
</div>
