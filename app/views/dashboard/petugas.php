<h3 class="mb-4">Beranda Petugas / Kasir</h3>
<div class="row g-3 mb-4">
  <?php foreach ([
      ['penjualan/kasir', 'Transaksi Penjualan', 'Catat penjualan barang di kasir', 'blue'],
      ['simpanan/form', 'Setor / Tarik Simpanan', 'Catat simpanan anggota', 'green'],
      ['pinjaman/index', 'Verifikasi Pinjaman', 'Periksa pengajuan dan angsuran', 'amber'],
      ['barang/index', 'Stok Barang', 'Kelola barang dan stok minimum', 'red'],
  ] as [$r, $judul, $ket, $warna]): ?>
  <div class="col-md-6"><a class="card-link" href="<?= url($r) ?>"><div class="card card-accent <?= $warna ?>"><div class="card-body py-4 px-4">
    <h5><?= e($judul) ?></h5><div class="sub"><?= e($ket) ?></div></div></div></a></div>
  <?php endforeach; ?>
</div>
<h5 class="mb-2">Aktivitas Terbaru</h5>
<div class="card table-card"><div class="table-responsive"><table class="table">
  <thead><tr><th>Waktu</th><th>Jenis</th><th>Keterangan</th><th>Jumlah</th></tr></thead><tbody>
  <?php foreach ($aktivitas as $a): ?><tr><td><?= waktu($a['waktu']) ?></td><td><?= e($a['jenis']) ?></td><td><?= e($a['ket']) ?></td><td><?= rupiah($a['jumlah']) ?></td></tr>
  <?php endforeach; if (!$aktivitas) echo '<tr><td colspan="4" class="text-muted">Belum ada aktivitas.</td></tr>'; ?>
</tbody></table></div></div>
