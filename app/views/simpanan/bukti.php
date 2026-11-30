<div class="no-print mb-3"><button class="btn btn-success" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button> <a class="btn btn-light" href="<?= url('simpanan/index') ?>">Kembali</a></div>
<div class="card" style="max-width:520px"><div class="card-body">
  <h5 class="text-center">BUKTI <?= $s['tipe'] === 'setor' ? 'SETORAN' : 'PENARIKAN' ?> SIMPANAN</h5>
  <p class="text-center text-muted small">Koperasi Mahasiswa - SIMKOPMA</p>
  <table class="table table-sm table-borderless">
    <tr><td>No. Transaksi</td><td>: SMP-<?= str_pad((string) $s['id_simpanan'], 4, '0', STR_PAD_LEFT) ?></td></tr>
    <tr><td>Tanggal</td><td>: <?= tgl($s['tanggal']) ?></td></tr>
    <tr><td>Anggota</td><td>: <?= e($s['no_anggota'] . ' - ' . $s['nama']) ?></td></tr>
    <tr><td>Jenis simpanan</td><td>: <?= e(ucfirst($s['jenis'])) ?></td></tr>
    <tr><td>Jumlah</td><td>: <b><?= rupiah($s['jumlah']) ?></b></td></tr>
    <tr><td>Keterangan</td><td>: <?= e($s['keterangan']) ?></td></tr>
    <tr><td>Petugas</td><td>: <?= e($s['nama_petugas']) ?></td></tr>
    <tr><td>Saldo total saat ini</td><td>: <?= rupiah($saldo['total']) ?></td></tr>
  </table>
</div></div>
