<?php
$scripts = '<script>const BUNGA=' . (float) $bunga . ',PLAFON=' . (float) $plafon . ';const fmt=n=>"Rp "+Math.round(n).toLocaleString("id-ID");
const j=document.getElementById("jumlah"),t=document.getElementById("tenor"),o=document.getElementById("sim");
function hitung(){const J=+j.value||0,T=+t.value||0;if(J<=0||T<1){o.innerHTML="Isi jumlah dan tenor untuk melihat simulasi.";return;}
const pokok=J/T,bunga=J*BUNGA/100,ang=pokok+bunga;
o.innerHTML="Pokok/bulan: <b>"+fmt(pokok)+"</b><br>Bunga/bulan: <b>"+fmt(bunga)+"</b><br>Angsuran/bulan: <b>"+fmt(ang)+"</b><br>Total dibayar: <b>"+fmt(ang*T)+"</b>"+(J>PLAFON?"<div class=\"text-danger mt-2\">Melebihi plafon!</div>":"");}
j.oninput=t.oninput=hitung;hitung();</script>';
?>
<h3 class="mb-3">Ajukan Pinjaman</h3>
<div class="row g-3">
<div class="col-lg-7"><div class="card"><div class="card-body">
<form method="post" action="<?= url('pinjaman/simpan') ?>" class="row g-3"><?= csrf_field() ?>
  <div class="col-md-6"><label class="form-label">Jumlah pinjaman (Rp)</label><input type="number" id="jumlah" name="jumlah" min="1" max="<?= (int) $plafon ?>" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label">Tenor (bulan)</label><input type="number" id="tenor" name="tenor" min="1" max="36" class="form-control" required></div>
  <div class="col-12"><label class="form-label">Tujuan</label><input name="tujuan" class="form-control" maxlength="255" required></div>
  <div class="col-12"><button class="btn btn-success">Kirim pengajuan</button> <a href="<?= url('pinjaman/index') ?>" class="btn btn-light">Batal</a></div>
</form></div></div></div>
<div class="col-lg-5"><div class="card"><div class="card-body">
  <h6>Informasi</h6>
  <div class="small">Total simpanan: <b><?= rupiah($simpanan['total']) ?></b><br>Plafon (<?= $kali ?>x simpanan): <b><?= rupiah($plafon) ?></b><br>Bunga flat: <b><?= $bunga ?>% / bulan</b></div>
  <hr><h6>Simulasi angsuran</h6><div id="sim" class="small"></div>
</div></div></div></div>
