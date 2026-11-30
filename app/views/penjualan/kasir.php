<?php
$js = array_map(fn($b) => ['id' => (int) $b['id_barang'], 'kode' => $b['kode_barang'], 'nama' => $b['nama_barang'], 'harga' => (float) $b['harga_jual'], 'stok' => (int) $b['stok']], $barang);
$scripts = '<script>const BARANG=' . json_encode($js) . ';</script><script src="' . asset('js/kasir.js') . '"></script>';
?>
<h3 class="mb-4">Transaksi Penjualan</h3>
<form method="post" action="<?= url('penjualan/simpan') ?>" id="formKasir"><?= csrf_field() ?>
<div class="row g-4">
  <div class="col-lg-6">
    <input id="cari" class="form-control mb-3" placeholder="Cari kode / nama barang..." autocomplete="off">
    <div class="card table-card"><div class="kasir-list"><table class="table" id="tabelBarang">
      <thead><tr><th>Kode</th><th>Barang</th><th>Harga</th><th>Stok</th></tr></thead><tbody></tbody></table></div></div>
    <div class="info-box mt-4">Stok berkurang otomatis setelah transaksi disimpan. Klik barang untuk menambahkan ke keranjang.</div>
    <a href="<?= url('penjualan/index') ?>" class="d-inline-block mt-3">Lihat riwayat penjualan &rarr;</a>
  </div>
  <div class="col-lg-6">
    <h5 class="mb-2">Keranjang</h5>
    <div class="card table-card mb-3"><table class="table" id="tabelKeranjang">
      <thead><tr><th>Barang</th><th style="width:90px">Qty</th><th>Subtotal</th><th style="width:40px"></th></tr></thead><tbody></tbody></table></div>
    <div class="total-box mb-4"><span class="lbl">TOTAL</span><span class="val" id="total">Rp 0</span></div>
    <label class="form-label">Anggota (opsional)</label>
    <select name="id_anggota" class="form-select mb-3"><option value="">Pembeli umum</option>
      <?php foreach ($anggota as $a): ?><option value="<?= $a['id_anggota'] ?>"><?= e($a['no_anggota'] . ' - ' . $a['nama']) ?></option><?php endforeach; ?></select>
    <label class="form-label">Metode bayar</label>
    <select name="metode_bayar" class="form-select mb-4" style="max-width:230px"><option value="tunai">Tunai</option><option value="transfer">Transfer</option><option value="QRIS">QRIS</option></select>
    <div class="d-flex gap-2">
      <button class="btn btn-success px-4 py-2" id="btnSimpan" disabled>Simpan &amp; Cetak Nota</button>
      <a href="<?= url('penjualan/kasir') ?>" class="btn btn-light px-4 py-2">Batal</a>
    </div>
  </div>
</div></form>
