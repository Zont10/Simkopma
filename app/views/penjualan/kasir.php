<?php
$js = array_map(fn($b) => ['id' => (int) $b['id_barang'], 'kode' => $b['kode_barang'], 'nama' => $b['nama_barang'], 'harga' => (float) $b['harga_jual'], 'stok' => (int) $b['stok']], $barang);
$scripts = '<script>const BARANG=' . json_encode($js) . ';</script><script src="' . asset('js/kasir.js') . '"></script>';
?>
<h3 class="mb-3">Kasir</h3>
<form method="post" action="<?= url('penjualan/simpan') ?>" id="formKasir"><?= csrf_field() ?>
<div class="row g-3">
  <div class="col-lg-5"><div class="card"><div class="card-body">
    <label class="form-label">Cari barang</label>
    <input id="cari" class="form-control mb-2" placeholder="Ketik kode / nama barang" autocomplete="off">
    <div id="hasil" class="list-group" style="max-height:420px;overflow:auto"></div>
  </div></div></div>
  <div class="col-lg-7"><div class="card"><div class="card-body">
    <h6>Keranjang</h6>
    <table class="table table-sm" id="tabelKeranjang"><thead><tr><th>Barang</th><th class="num">Harga</th><th style="width:90px">Jumlah</th><th class="num">Subtotal</th><th></th></tr></thead><tbody></tbody></table>
    <div class="d-flex justify-content-between fs-5 fw-bold mb-3"><span>Total</span><span id="total">Rp 0</span></div>
    <div class="row g-2">
      <div class="col-md-7"><label class="form-label">Anggota (opsional)</label><select name="id_anggota" class="form-select"><option value="">Pembeli umum</option>
        <?php foreach ($anggota as $a): ?><option value="<?= $a['id_anggota'] ?>"><?= e($a['no_anggota'] . ' - ' . $a['nama']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-5"><label class="form-label">Metode bayar</label><select name="metode_bayar" class="form-select"><option>tunai</option><option>transfer</option><option>QRIS</option></select></div>
    </div>
    <button class="btn btn-success w-100 mt-3" id="btnSimpan" disabled>Simpan transaksi</button>
  </div></div></div>
</div></form>
