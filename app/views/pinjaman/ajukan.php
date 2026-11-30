<?php
$scripts = '<script>const BUNGA=' . (float) $bunga . ',PLAFON=' . (float) $plafon . ';const fmt=n=>"Rp "+Math.round(n).toLocaleString("id-ID");
const j=document.getElementById("jumlah"),t=document.getElementById("tenor");
function hitung(){const J=+j.value||0,T=+t.value||0;let p=0,b=0;if(J>0&&T>0){p=J/T;b=J*BUNGA/100;}
document.getElementById("v_pokok").textContent=fmt(p);document.getElementById("v_bunga").textContent=fmt(b);
document.getElementById("v_ang").textContent=fmt(p+b);document.getElementById("v_total").textContent=fmt((p+b)*T);
document.getElementById("v_warn").style.display=J>PLAFON?"block":"none";}
j.oninput=t.oninput=hitung;hitung();</script>';
?>
<h3 class="mb-4">Pengajuan Pinjaman</h3>
<form method="post" action="<?= url('pinjaman/simpan') ?>"><?= csrf_field() ?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="mb-3"><label class="form-label">Jumlah pinjaman (Rp)</label><input type="number" id="jumlah" name="jumlah" min="1" max="<?= (int) $plafon ?>" class="form-control" placeholder="2000000" required></div>
    <div class="mb-3"><label class="form-label">Tenor (bulan)</label><input type="number" id="tenor" name="tenor" min="1" max="36" class="form-control" placeholder="8" required></div>
    <div class="mb-4"><label class="form-label">Tujuan pinjaman</label><input name="tujuan" class="form-control" maxlength="255" required></div>
    <div class="d-flex gap-2"><button class="btn btn-success px-4 py-2" <?= $syarat ? 'disabled' : '' ?>>Ajukan Pinjaman</button><a href="<?= url('pinjaman/index') ?>" class="btn btn-light px-4 py-2">Batal</a></div>
  </div>
  <div class="col-lg-5"><div class="card"><div class="card-body p-4">
    <h5 class="mb-3">Simulasi Angsuran</h5>
    <div class="sum-row"><span>Plafon maksimal</span><span><?= rupiah($plafon) ?></span></div>
    <div class="sum-row"><span>Bunga flat</span><span><?= e($bunga) ?>% / bulan</span></div>
    <div class="sum-row"><span>Pokok per bulan</span><span id="v_pokok">Rp 0</span></div>
    <div class="sum-row"><span>Bunga per bulan</span><span id="v_bunga">Rp 0</span></div>
    <div class="sum-divider"></div>
    <div class="sum-row"><span class="fw-bold" style="color:var(--navy)">Angsuran / bulan</span><span class="sum-big" id="v_ang">Rp 0</span></div>
    <div class="sum-row"><span>Total dibayar</span><span id="v_total">Rp 0</span></div>
    <div class="<?= $syarat ? 'err-box' : 'ok-box' ?> mt-3"><?= $syarat ? e($syarat) : 'Syarat terpenuhi: anggota aktif, tidak ada pinjaman berjalan.' ?></div>
    <div class="err-box mt-2" id="v_warn" style="display:none">Jumlah melebihi plafon Anda.</div>
  </div></div></div>
</div></form>
