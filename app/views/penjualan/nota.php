<div class="no-print d-flex gap-2 mb-3">
  <button class="btn btn-success" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
  <a class="btn btn-light" href="<?= url('penjualan/index') ?>">Kembali</a>
  <?php if (Auth::is('petugas') && $p['status'] === 'selesai'): ?>
  <form method="post" action="<?= url('penjualan/batal') ?>" data-confirm="Batalkan transaksi ini? Stok akan dikembalikan." class="ms-auto"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id_penjualan'] ?>"><button class="btn btn-outline-danger">Batalkan transaksi</button></form>
  <?php endif; ?>
</div>
<div class="card nota"><div class="card-body">
  <div class="text-center"><b>KOPERASI MAHASISWA</b><br>SIMKOPMA<br>--------------------------------</div>
  <div class="small">No: <?= e($p['no_nota']) ?><br>Tgl: <?= tgl($p['tanggal_transaksi'], true) ?><br>Kasir: <?= e($p['nama_kasir']) ?><br>
  Anggota: <?= e($p['nama_anggota'] ? $p['no_anggota'] . ' ' . $p['nama_anggota'] : 'Umum') ?></div>
  <hr class="my-2">
  <?php foreach ($p['items'] as $i): ?>
  <div class="small"><?= e($i['nama_barang']) ?><div class="d-flex justify-content-between"><span><?= $i['jumlah'] ?> x <?= number_format($i['harga_satuan'], 0, ',', '.') ?></span><span><?= number_format($i['subtotal'], 0, ',', '.') ?></span></div></div>
  <?php endforeach; ?>
  <hr class="my-2">
  <div class="d-flex justify-content-between fw-bold"><span>TOTAL</span><span><?= rupiah($p['total']) ?></span></div>
  <div class="small">Bayar: <?= e($p['metode_bayar']) ?> &middot; <?= e(strtoupper($p['status'])) ?></div>
  <div class="text-center small mt-2">Terima kasih</div>
</div></div>
