<?php
$h = $p['hitung']; $st = $p['status'];
$role = Auth::role();
$aksi = fn($a, $label, $cls, $extra = '') => '<form method="post" action="' . url('pinjaman/aksi') . '" class="d-inline"' . ($a === 'tolak' ? ' data-confirm="Tolak pengajuan ini?"' : '') . '>' . csrf_field()
    . '<input type="hidden" name="id" value="' . $p['id_pinjaman'] . '"><input type="hidden" name="aksi" value="' . $a . '">' . $extra . '<button class="btn ' . $cls . '">' . $label . '</button></form> ';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0"><?= e($title) ?> <?= badge_status($st) ?></h3>
  <a class="btn btn-light" href="<?= url('pinjaman/index') ?>">Kembali</a>
</div>
<div class="row g-3 mb-3">
  <div class="col-lg-6"><div class="card"><div class="card-body small">
    <div><b>Anggota:</b> <?= e($p['no_anggota'] . ' - ' . $p['nama']) ?></div>
    <div><b>Jumlah:</b> <?= rupiah($p['jumlah_pinjaman']) ?> &middot; <b>Tenor:</b> <?= $p['tenor_bulan'] ?> bulan &middot; <b>Bunga:</b> <?= $p['bunga_persen'] ?>%/bln</div>
    <div><b>Tujuan:</b> <?= e($p['tujuan']) ?></div>
    <div><b>Diajukan:</b> <?= tgl($p['tanggal_pengajuan']) ?> &middot; <b>Cair:</b> <?= tgl($p['tanggal_cair']) ?></div>
    <div><b>Diverifikasi oleh:</b> <?= e($p['nama_verifikator'] ?? '-') ?> &middot; <b>Keputusan oleh:</b> <?= e($p['nama_penyetuju'] ?? '-') ?></div>
  </div></div></div>
  <div class="col-lg-6"><div class="card"><div class="card-body small">
    <div><b>Pokok/bulan:</b> <?= rupiah($h['pokok']) ?> &middot; <b>Bunga/bulan:</b> <?= rupiah($h['bunga']) ?></div>
    <div><b>Angsuran/bulan:</b> <?= rupiah($h['angsuran']) ?></div><div><b>Total dibayar:</b> <?= rupiah($h['total']) ?></div>
    <div><b>Terbayar:</b> <?= count($p['angsuran']) ?>/<?= $p['tenor_bulan'] ?> angsuran</div>
  </div></div></div>
</div>

<div class="card mb-3 no-print"><div class="card-body">
  <h6>Tindakan</h6>
  <?php
  $out = '';
  if ($role === 'petugas' && $st === 'diajukan') $out .= $aksi('verifikasi', 'Verifikasi', 'btn-info') . $aksi('tolak', 'Tolak', 'btn-outline-danger');
  if ($role === 'pengurus' && $st === 'diverifikasi') $out .= $aksi('setujui', 'Setujui', 'btn-success') . $aksi('tolak', 'Tolak', 'btn-outline-danger');
  if ($role === 'petugas' && $st === 'disetujui') $out .= $aksi('cairkan', 'Cairkan pinjaman', 'btn-warning', '<input type="date" name="tanggal_cair" value="' . date('Y-m-d') . '" class="form-control d-inline-block w-auto me-1">');
  if ($role === 'petugas' && $st === 'dicairkan') $out .= $aksi('angsuran', 'Catat angsuran ke-' . (count($p['angsuran']) + 1), 'btn-success', '<input type="date" name="tanggal_bayar" value="' . date('Y-m-d') . '" class="form-control d-inline-block w-auto me-1">');
  if (in_array($st, ['disetujui', 'dicairkan', 'lunas'])) $out .= '<a class="btn btn-outline-secondary" href="' . url('pinjaman/surat', ['id' => $p['id_pinjaman']]) . '"><i class="bi bi-file-earmark-text"></i> Surat persetujuan</a>';
  echo $out ?: '<span class="text-muted">Tidak ada tindakan untuk peran Anda pada status ini.</span>';
  ?>
</div></div>

<?php if ($jadwal): ?>
<div class="card"><div class="card-body"><h6>Jadwal angsuran</h6><div class="table-responsive"><table class="table table-sm mb-0">
<thead><tr><th>Ke</th><th>Jatuh tempo</th><th class="num">Pokok</th><th class="num">Bunga</th><th class="num">Angsuran</th><th class="num">Sisa pokok</th><th>Status</th></tr></thead><tbody>
<?php foreach ($jadwal as $j): $telat = !$j['bayar'] && $j['jatuh_tempo'] < date('Y-m-d'); ?>
<tr class="<?= $telat ? 'table-danger' : '' ?>"><td><?= $j['ke'] ?></td><td><?= tgl($j['jatuh_tempo']) ?></td><td class="num"><?= rupiah($j['pokok']) ?></td><td class="num"><?= rupiah($j['bunga']) ?></td>
<td class="num"><?= rupiah($j['angsuran']) ?></td><td class="num"><?= $j['sisa'] > 0 ? rupiah($j['sisa']) : 'Rp 0 (lunas)' ?></td>
<td><?= $j['bayar'] ? '<span class="badge text-bg-success">Dibayar ' . tgl($j['bayar']['tanggal_bayar']) . '</span>' : ($telat ? '<span class="badge text-bg-danger">Terlambat</span>' : '<span class="badge text-bg-light">Belum</span>') ?></td></tr>
<?php endforeach; ?></tbody></table></div></div></div>
<?php endif; ?>
