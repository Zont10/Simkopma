<?php
$staff = !Auth::is('anggota');
$btn = function (int $id, string $aksi, string $label, string $cls, string $extra = '') {
    return '<form method="post" action="' . url('pinjaman/aksi') . '" class="d-inline"' . ($aksi === 'tolak' ? ' data-confirm="Tolak pengajuan ini?"' : '') . '>' . csrf_field()
        . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="aksi" value="' . $aksi . '">' . $extra
        . '<button class="btn btn-sm ' . $cls . '">' . $label . '</button></form> ';
};
$role = Auth::role();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0"><?= $staff ? 'Daftar Pengajuan Pinjaman' : 'Pinjaman Saya' ?></h3>
  <?php if (!$staff): ?><a href="<?= url('pinjaman/ajukan') ?>" class="btn btn-success">+ Ajukan Pinjaman</a>
  <?php else: ?>
  <form><input type="hidden" name="r" value="pinjaman/index"><select name="status" class="form-select" onchange="this.form.submit()">
    <option value="">Status: Semua</option>
    <?php foreach (['diajukan', 'diverifikasi', 'disetujui', 'dicairkan', 'lunas', 'ditolak'] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>>Status: <?= ucfirst($s) ?></option><?php endforeach; ?></select></form>
  <?php endif; ?>
</div>
<div class="card table-card"><div class="table-responsive"><table class="table">
<thead><tr><th>ID</th><?php if ($staff): ?><th>Anggota</th><?php else: ?><th>Tgl ajuan</th><?php endif; ?><th>Jumlah</th><th>Tenor</th><th>Angsuran</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $p): $id = (int) $p['id_pinjaman']; $st = $p['status']; ?>
<tr><td>#P-<?= str_pad((string) $id, 3, '0', STR_PAD_LEFT) ?></td>
<?php if ($staff): ?><td><?= e($p['nama']) ?> (<?= e($p['no_anggota']) ?>)</td><?php else: ?><td><?= tgl($p['tanggal_pengajuan']) ?></td><?php endif; ?>
<td><?= rupiah($p['jumlah_pinjaman']) ?></td><td><?= $p['tenor_bulan'] ?> bln</td><td><?= $p['terbayar'] ?>/<?= $p['tenor_bulan'] ?></td><td><?= badge_status($st) ?></td>
<td class="text-nowrap">
<?php
if ($role === 'petugas' && $st === 'diajukan') echo $btn($id, 'verifikasi', 'Verifikasi', 'btn-success') . $btn($id, 'tolak', 'Tolak', 'btn-aksi-merah');
if ($role === 'pengurus' && $st === 'diverifikasi') echo $btn($id, 'setujui', 'Setujui', 'btn-aksi-hijau') . $btn($id, 'tolak', 'Tolak', 'btn-aksi-merah');
if ($role === 'petugas' && $st === 'disetujui') echo $btn($id, 'cairkan', 'Cairkan', 'btn-aksi-abu', '<input type="hidden" name="tanggal_cair" value="' . date('Y-m-d') . '">');
?>
<a class="btn btn-sm btn-light" href="<?= url('pinjaman/detail', ['id' => $id]) ?>">Detail</a></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="7" class="text-muted">Belum ada pinjaman.</td></tr>'; ?></tbody></table></div></div>
