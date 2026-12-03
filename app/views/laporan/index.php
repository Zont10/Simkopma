<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Laporan Manajerial</h3><button class="btn btn-outline-secondary no-print" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button></div>
<form class="row g-2 mb-3 no-print"><input type="hidden" name="r" value="laporan/index">
  <div class="col-auto"><input type="date" name="dari" class="form-control" value="<?= e($dari) ?>"></div>
  <div class="col-auto"><input type="date" name="sampai" class="form-control" value="<?= e($sampai) ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-success">Terapkan</button></div></form>

<div class="card mb-3"><div class="card-body">
  <h6 class="mb-3">Rekap transaksi per bulan</h6>
  <div class="table-responsive"><table class="table table-hover table-sm mb-0">
    <thead><tr><th>Bulan</th><th class="num">Nota</th><th class="num">Omzet penjualan</th><?php if ($full): ?><th class="num">Estimasi laba</th><th class="num">Simpanan bersih</th><th class="num">Angsuran masuk</th><?php endif; ?><th class="no-print"></th></tr></thead>
    <tbody>
    <?php foreach ($rekapBulanan as $rb):
      $awal = $rb['bulan'] . '-01';
      $akhir = date('Y-m-t', strtotime($awal)); ?>
      <tr>
        <td class="fw-semibold"><?= e(date('M Y', strtotime($awal))) ?></td>
        <td class="num"><?= $rb['jml_nota'] ?></td>
        <td class="num"><?= rupiah($rb['omzet']) ?></td>
        <?php if ($full): ?>
        <td class="num"><?= rupiah($rb['laba']) ?></td>
        <td class="num"><?= rupiah($rb['simpanan']) ?></td>
        <td class="num"><?= rupiah($rb['angsuran']) ?></td>
        <?php endif; ?>
        <td class="text-end no-print"><a class="btn btn-sm btn-outline-secondary" href="<?= url('laporan/index', ['dari' => $awal, 'sampai' => $akhir]) ?>">Lihat bulan</a></td>
      </tr>
    <?php endforeach; if (!$rekapBulanan) echo '<tr><td colspan="7" class="text-muted">Belum ada data.</td></tr>'; ?>
    </tbody>
  </table></div>
</div></div>

<div class="card mb-3"><div class="card-body"><h6>Laporan penjualan <small class="text-muted"><?= tgl($dari) ?> - <?= tgl($sampai) ?></small></h6>
<div class="row"><div class="col-lg-6"><table class="table table-sm"><thead><tr><th>Tanggal</th><th class="num">Jumlah nota</th><th class="num">Omzet</th></tr></thead><tbody>
<?php $tot = 0; foreach ($penjualan as $r2): $tot += $r2['omzet']; ?><tr><td><?= tgl($r2['tanggal']) ?></td><td class="num"><?= $r2['jml_nota'] ?></td><td class="num"><?= rupiah($r2['omzet']) ?></td></tr>
<?php endforeach; if (!$penjualan) echo '<tr><td colspan="3" class="text-muted">Tidak ada penjualan.</td></tr>'; ?>
<tr class="fw-bold"><td colspan="2">Total omzet</td><td class="num"><?= rupiah($tot) ?></td></tr>
<?php if ($laba !== null): ?><tr class="fw-bold"><td colspan="2">Estimasi laba kotor</td><td class="num"><?= rupiah($laba) ?></td></tr><?php endif; ?></tbody></table></div>
<div class="col-lg-6"><h6 class="small">Barang terlaris</h6><table class="table table-sm"><thead><tr><th>Barang</th><th class="num">Terjual</th><th class="num">Omzet</th></tr></thead><tbody>
<?php foreach ($terlaris as $t): ?><tr><td><?= e($t['nama_barang']) ?></td><td class="num"><?= $t['terjual'] ?></td><td class="num"><?= rupiah($t['omzet']) ?></td></tr>
<?php endforeach; if (!$terlaris) echo '<tr><td colspan="3" class="text-muted">-</td></tr>'; ?></tbody></table></div></div></div></div>

<div class="card mb-3"><div class="card-body"><h6>Laporan stok - barang di bawah stok minimum</h6><table class="table table-sm mb-0"><thead><tr><th>Kode</th><th>Barang</th><th class="num">Stok</th><th class="num">Min</th></tr></thead><tbody>
<?php foreach ($menipis as $b): ?><tr><td><?= e($b['kode_barang']) ?></td><td><?= e($b['nama_barang']) ?></td><td class="num text-danger fw-bold"><?= $b['stok'] ?></td><td class="num"><?= $b['stok_minimum'] ?></td></tr>
<?php endforeach; if (!$menipis) echo '<tr><td colspan="4" class="text-muted">Semua stok aman.</td></tr>'; ?></tbody></table></div></div>

<?php if ($full): ?>
<div class="card mb-3"><div class="card-body"><h6>Laporan simpanan per anggota</h6><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>No</th><th>Nama</th><th class="num">Pokok</th><th class="num">Wajib</th><th class="num">Sukarela</th><th class="num">Total</th></tr></thead><tbody>
<?php $g = 0; foreach ($simpanan as $s): $g += $s['total']; ?><tr><td><?= e($s['no_anggota']) ?></td><td><?= e($s['nama']) ?></td><td class="num"><?= rupiah($s['pokok']) ?></td><td class="num"><?= rupiah($s['wajib']) ?></td><td class="num"><?= rupiah($s['sukarela']) ?></td><td class="num fw-bold"><?= rupiah($s['total']) ?></td></tr>
<?php endforeach; ?><tr class="fw-bold"><td colspan="5">Total seluruh simpanan</td><td class="num"><?= rupiah($g) ?></td></tr></tbody></table></div></div></div>

<div class="card mb-3"><div class="card-body"><h6>Laporan pinjaman (berjalan / diproses)</h6><table class="table table-sm mb-0"><thead><tr><th>Anggota</th><th class="num">Jumlah</th><th>Tenor</th><th>Angsuran</th><th>Status</th></tr></thead><tbody>
<?php foreach ($pinjaman as $p): ?><tr><td><?= e($p['no_anggota'] . ' ' . $p['nama']) ?></td><td class="num"><?= rupiah($p['jumlah_pinjaman']) ?></td><td><?= $p['tenor_bulan'] ?> bln</td><td><?= $p['terbayar'] ?>/<?= $p['tenor_bulan'] ?></td><td><?= badge_status($p['status']) ?></td></tr>
<?php endforeach; if (!$pinjaman) echo '<tr><td colspan="5" class="text-muted">Tidak ada.</td></tr>'; ?></tbody></table></div></div>

<div class="card"><div class="card-body"><h6>Laporan keanggotaan</h6><p class="small">Anggota aktif: <b><?= $r['anggota_aktif'] ?></b></p><table class="table table-sm mb-0"><thead><tr><th>Bulan bergabung</th><th class="num">Anggota baru</th></tr></thead><tbody>
<?php foreach ($keanggotaan as $k): ?><tr><td><?= e($k['bulan']) ?></td><td class="num"><?= $k['jumlah'] ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php endif; ?>
