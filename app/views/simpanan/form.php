<?php
$scripts = '<script>const SALDO=' . json_encode($saldo) . ';const fmt=n=>"Rp "+Math.round(n).toLocaleString("id-ID");
const sel=document.getElementById("idA"),box=document.getElementById("saldoBox");
function upd(){const s=SALDO[sel.value];box.innerHTML=s?"Pokok: <b>"+fmt(s.pokok)+"</b> | Wajib: <b>"+fmt(s.wajib)+"</b> | Sukarela: <b>"+fmt(s.sukarela)+"</b> | Total: <b>"+fmt(s.total)+"</b>":"Pilih anggota untuk melihat saldo.";}
sel.onchange=upd;upd();
const tipe=document.getElementById("tipe"),jenis=document.getElementById("jenis");
function cek(){const t=tipe.value==="tarik";if(t)jenis.value="sukarela";[...jenis.options].forEach(o=>o.disabled=t&&o.value!=="sukarela");}
tipe.onchange=cek;cek();</script>';
?>
<h3 class="mb-3">Setor / Tarik Simpanan</h3>
<div class="card"><div class="card-body">
<form method="post" action="<?= url('simpanan/simpan') ?>" class="row g-3"><?= csrf_field() ?>
  <div class="col-md-6"><label class="form-label">Anggota</label><select name="id_anggota" id="idA" class="form-select" required>
    <option value="">- pilih -</option><?php foreach ($anggota as $a): ?><option value="<?= $a['id_anggota'] ?>" <?= $pilih == $a['id_anggota'] ? 'selected' : '' ?>><?= e($a['no_anggota'] . ' - ' . $a['nama']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-6"><div class="alert alert-light border small mb-0 h-100 d-flex align-items-center" id="saldoBox"></div></div>
  <div class="col-md-3"><label class="form-label">Tipe</label><select name="tipe" id="tipe" class="form-select"><option value="setor">Setor</option><option value="tarik">Tarik</option></select></div>
  <div class="col-md-3"><label class="form-label">Jenis</label><select name="jenis" id="jenis" class="form-select"><option value="pokok">Pokok</option><option value="wajib">Wajib</option><option value="sukarela">Sukarela</option></select></div>
  <div class="col-md-3"><label class="form-label">Jumlah (Rp)</label><input type="number" name="jumlah" min="1" class="form-control" required></div>
  <div class="col-md-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>"></div>
  <div class="col-12"><label class="form-label">Keterangan</label><input name="keterangan" class="form-control" maxlength="255"></div>
  <div class="col-12"><button class="btn btn-success">Simpan</button> <a class="btn btn-light" href="<?= url('simpanan/index') ?>">Batal</a></div>
</form></div></div>
