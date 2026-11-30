<?php $h = $p['hitung']; ?>
<div class="no-print mb-3"><button class="btn btn-success" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button> <a class="btn btn-light" href="<?= url('pinjaman/detail', ['id' => $p['id_pinjaman']]) ?>">Kembali</a></div>
<div class="card" style="max-width:700px"><div class="card-body p-4">
  <h5 class="text-center">SURAT PERSETUJUAN PINJAMAN</h5>
  <p class="text-center text-muted">No. P-<?= str_pad((string) $p['id_pinjaman'], 3, '0', STR_PAD_LEFT) ?>/KOPMA/<?= date('Y', strtotime($p['tanggal_pengajuan'])) ?></p>
  <p>Pengurus Koperasi Mahasiswa menyatakan menyetujui pengajuan pinjaman anggota berikut:</p>
  <table class="table table-sm table-borderless">
    <tr><td width="35%">Nama / No. Anggota</td><td>: <?= e($p['nama']) ?> / <?= e($p['no_anggota']) ?></td></tr>
    <tr><td>Program studi</td><td>: <?= e($p['prodi']) ?></td></tr>
    <tr><td>Jumlah pinjaman</td><td>: <?= rupiah($p['jumlah_pinjaman']) ?></td></tr>
    <tr><td>Tenor</td><td>: <?= $p['tenor_bulan'] ?> bulan, bunga flat <?= $p['bunga_persen'] ?>% per bulan</td></tr>
    <tr><td>Angsuran per bulan</td><td>: <?= rupiah($h['angsuran']) ?> (total <?= rupiah($h['total']) ?>)</td></tr>
    <tr><td>Tujuan</td><td>: <?= e($p['tujuan']) ?></td></tr>
    <tr><td>Tanggal pencairan</td><td>: <?= $p['tanggal_cair'] ? tgl($p['tanggal_cair']) : 'Menunggu pencairan' ?></td></tr>
  </table>
  <div class="row mt-5 text-center"><div class="col-6">Petugas verifikator<br><br><br><u><?= e($p['nama_verifikator']) ?></u></div><div class="col-6">Pengurus<br><br><br><u><?= e($p['nama_penyetuju']) ?></u></div></div>
</div></div>
