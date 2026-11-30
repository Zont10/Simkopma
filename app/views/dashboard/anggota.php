<?php
$pinjAktif = null;
foreach ($pinjaman as $p) if (in_array($p['status'], Pinjaman::AKTIF)) { $pinjAktif = $p; break; }
$aktifCair = $pinjAktif && $pinjAktif['status'] === 'dicairkan';
$proses = $pinjAktif && !$aktifCair ? $pinjAktif : null;
?>
<h3 class="mb-4">Selamat datang, <?= e(Auth::user()['nama']) ?></h3>
<div class="row g-3 mb-4">
  <div class="col-lg-4"><div class="card card-accent green"><div class="card-body px-4 py-3">
    <div class="big green"><?= rupiah($simpanan['total']) ?></div><div class="sub">Total saldo simpanan</div></div></div></div>
  <div class="col-lg-4"><div class="card card-accent gray"><div class="card-body px-4 py-3">
    <div class="big gray"><?= $aktifCair ? rupiah($pinjAktif['jumlah_pinjaman']) : 'Tidak ada' ?></div><div class="sub">Pinjaman aktif</div></div></div></div>
  <div class="col-lg-4"><div class="card card-accent blue"><div class="card-body px-4 py-3">
    <div class="big blue"><?= $proses ? e(ucfirst($proses['status'])) : '-' ?></div>
    <div class="sub"><?= $proses ? 'Pengajuan #P-' . str_pad((string) $proses['id_pinjaman'], 3, '0', STR_PAD_LEFT) . ' (' . rupiah($proses['jumlah_pinjaman']) . ')' : 'Tidak ada pengajuan diproses' ?></div></div></div></div>
</div>
<h5 class="mb-2">Riwayat Transaksi Terakhir</h5>
<div class="card table-card"><div class="table-responsive"><table class="table">
  <thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Jumlah</th></tr></thead><tbody>
  <?php foreach ($riwayat as $r): ?><tr><td><?= tgl($r['waktu']) ?></td><td><?= e($r['jenis']) ?></td><td><?= e($r['ket']) ?></td><td><?= rupiah($r['jumlah']) ?></td></tr>
  <?php endforeach; if (!$riwayat) echo '<tr><td colspan="4" class="text-muted">Belum ada transaksi.</td></tr>'; ?>
</tbody></table></div></div>
