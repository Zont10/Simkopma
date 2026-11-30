<?php
$scripts = '<script>const SALDO=' . json_encode($saldo) . ';const fmt=n=>"Rp "+Math.round(n).toLocaleString("id-ID");
const sel=document.getElementById("idA");
function upd(){const s=SALDO[sel.value]||{pokok:0,wajib:0,sukarela:0,total:0};
["pokok","wajib","sukarela","total"].forEach(k=>document.getElementById("s_"+k).textContent=fmt(s[k]));}
sel.onchange=upd;upd();
const tipe=document.getElementById("tipe"),jenis=document.getElementById("jenis");
function cek(){const t=tipe.value==="tarik";if(t)jenis.value="sukarela";[...jenis.options].forEach(o=>o.disabled=t&&o.value!=="sukarela");}
tipe.onchange=cek;cek();</script>';
?>
<h3 class="mb-4">Transaksi Simpanan</h3>
<form method="post" action="<?= url('simpanan/simpan') ?>"><?= csrf_field() ?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="mb-3"><label class="form-label">Cari anggota</label><select name="id_anggota" id="idA" class="form-select" required>
      <option value="">- pilih anggota -</option><?php foreach ($anggota as $a): ?><option value="<?= $a['id_anggota'] ?>" <?= $pilih == $a['id_anggota'] ? 'selected' : '' ?>><?= e($a['no_anggota'] . ' - ' . $a['nama']) ?></option><?php endforeach; ?></select></div>
    <div class="row g-3 mb-3">
      <div class="col-md-6"><label class="form-label">Jenis simpanan</label><select name="jenis" id="jenis" class="form-select"><option value="pokok">Pokok</option><option value="wajib">Wajib</option><option value="sukarela" selected>Sukarela</option></select></div>
      <div class="col-md-6"><label class="form-label">Tipe transaksi</label><select name="tipe" id="tipe" class="form-select"><option value="setor">Setor</option><option value="tarik">Tarik</option></select></div>
    </div>
    <div class="mb-3"><label class="form-label">Jumlah (Rp)</label><input type="number" name="jumlah" min="1" class="form-control" placeholder="100000" required></div>
    <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>"></div>
    <div class="mb-4"><label class="form-label">Keterangan</label><input name="keterangan" class="form-control" maxlength="255" placeholder="Setoran bulan <?= date('F') ?>"></div>
    <div class="d-flex gap-2"><button class="btn btn-success px-4 py-2">Simpan Transaksi</button><a class="btn btn-light px-4 py-2" href="<?= url('simpanan/form') ?>">Batal</a></div>
    <a href="<?= url('simpanan/index') ?>" class="d-inline-block mt-3">Lihat riwayat simpanan &rarr;</a>
  </div>
  <div class="col-lg-5"><div class="card"><div class="card-body p-4">
    <h5 class="mb-3">Ringkasan Saldo</h5>
    <div class="sum-row"><span>Simpanan pokok</span><span id="s_pokok">Rp 0</span></div>
    <div class="sum-row"><span>Simpanan wajib</span><span id="s_wajib">Rp 0</span></div>
    <div class="sum-row"><span>Simpanan sukarela</span><span id="s_sukarela">Rp 0</span></div>
    <div class="sum-divider"></div>
    <div class="sum-row"><span class="fw-bold" style="color:var(--navy)">Total simpanan</span><span class="sum-big" id="s_total">Rp 0</span></div>
    <p class="mt-4 mb-0 small" style="color:var(--red)">Penarikan hanya dari simpanan sukarela, maksimal sebesar saldonya.</p>
  </div></div></div>
</div></form>
