<?php
/**
 * Mengisi database SIMKOPMA dengan data dummy realistis (5 bulan terakhir hingga hari ini)
 * agar dashboard, grafik 7 hari, dan rekap laporan per bulan langsung terisi.
 * Jalankan: php database/seed_dummy.php
 */
date_default_timezone_set('Asia/Jakarta');

require __DIR__ . '/../core/Model.php';
require __DIR__ . '/../app/models/Pinjaman.php';

// 1. Reset skema dasar dari simkopma.sql
$cfg = DB::cfg();
$pdoRoot = new PDO("mysql:host={$cfg['host']};port={$cfg['port']};charset=utf8mb4", $cfg['user'], $cfg['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$sql = file_get_contents(__DIR__ . '/simkopma.sql');
$sql = str_replace('{HASH}', password_hash('simkopma123', PASSWORD_DEFAULT), $sql);
$pdoRoot->exec($sql);

$pdo = DB::pdo();
$hash = password_hash('simkopma123', PASSWORD_DEFAULT);
$today = new DateTime('today');

// 2. Tambah anggota baru yang bergabung di beberapa bulan berbeda (untuk rekap keanggotaan per bulan)
$extraAnggota = [
    ['Nadia Putri',       '24051130004', 'nadia@simkopma.test',   'KM-0015', 'Pendidikan Teknik Informatika',  '081234567804', -115, 'aktif'],
    ['Dimas Saputra',     '24051130005', 'dimas@simkopma.test',   'KM-0016', 'Teknik Elektro',                 '081234567805', -100, 'aktif'],
    ['Aulia Rahma',       '24051130006', 'aulia@simkopma.test',   'KM-0017', 'Pendidikan Teknik Elektronika',  '081234567806', -82,  'aktif'],
    ['Fajar Nugroho',     '24051130007', 'fajar@simkopma.test',   'KM-0018', 'Teknologi Informasi',            '081234567807', -68,  'aktif'],
    ['Rina Kusuma',       '24051130008', 'rina@simkopma.test',    'KM-0019', 'Pendidikan Teknik Informatika',  '081234567808', -50,  'aktif'],
    ['Bagas Pratama',     '24051130009', 'bagas@simkopma.test',   'KM-0020', 'Pendidikan Teknik Mekatronika',  '081234567809', -35,  'aktif'],
    ['Siti Aminah',       '24051130010', 'siti@simkopma.test',    'KM-0021', 'Teknologi Informasi',            '081234567810', -20,  'aktif'],
    ['Hendra Wijaya',     '24051130011', 'hendra@simkopma.test',  'KM-0022', 'Pendidikan Teknik Elektronika',  '081234567811', -8,   'aktif'],
    ['Lestari Dewi',      '24051130012', 'lestari@simkopma.test', 'KM-0023', 'Pendidikan Teknik Informatika',  '081234567812', -2,   'aktif'],
];

$anggotaIds = [1, 2, 3];
foreach ($extraAnggota as [$nama, $nim, $email, $no, $prodi, $hp, $offsetHari, $st]) {
    $tglGabung = (clone $today)->modify("$offsetHari days")->format('Y-m-d');
    DB::q('INSERT INTO users (nama, identitas, email, password_hash, role, created_at) VALUES (?,?,?,?,?,?)',
        [$nama, $nim, $email, $hash, 'anggota', "$tglGabung 09:00:00"]);
    $uid = DB::id();
    DB::q('INSERT INTO anggota (id_user, no_anggota, prodi, no_hp, tanggal_gabung, status) VALUES (?,?,?,?,?,?)',
        [$uid, $no, $prodi, $hp, $tglGabung, $st]);
    $aid = DB::id();
    $anggotaIds[] = $aid;
    // Simpanan pokok saat bergabung
    DB::q('INSERT INTO simpanan (id_anggota, id_petugas, jenis, tipe, jumlah, tanggal, keterangan) VALUES (?,?,?,?,?,?,?)',
        [$aid, 2, 'pokok', 'setor', 50000, $tglGabung, 'Simpanan pokok pendaftaran']);
}

// 3. Tambah variasi barang (beberapa di bawah stok minimum untuk peringatan dashboard)
$extraBarang = [
    ['BRG-07', 'Kertas HVS A4 (rim)',  'ATK',      'rim',   42000, 52000,  5, 10],
    ['BRG-08', 'Kopi sachet',          'Minuman',  'pcs',    1800,  3000,  6, 15],
    ['BRG-09', 'Teh botol 350ml',      'Minuman',  'botol',  3200,  5000, 42, 12],
    ['BRG-10', 'Penggaris 30cm',       'ATK',      'pcs',    2500,  4500, 28,  8],
    ['BRG-11', 'Penghapus pensil',     'ATK',      'pcs',    1200,  2500, 55, 15],
    ['BRG-12', 'Spidol whiteboard',    'ATK',      'pcs',    6500,  9500,  4,  8],
    ['BRG-13', 'Keripik singkong',     'Makanan',  'pcs',    4000,  6500, 30, 10],
    ['BRG-14', 'Binder klip 107',      'ATK',      'pak',    3500,  6000, 22,  6],
];
foreach ($extraBarang as $b) {
    DB::q('INSERT INTO barang (kode_barang, nama_barang, kategori, satuan, harga_beli, harga_jual, stok, stok_minimum) VALUES (?,?,?,?,?,?,?,?)', $b);
}
$barangList = DB::all('SELECT * FROM barang ORDER BY id_barang');
$barangMap = array_column($barangList, null, 'id_barang');

// 4. Simpanan wajib & sukarela rutin 4 bulan terakhir (Agustus - Desember)
$bulanList = [];
for ($m = 4; $m >= 0; $m--) {
    $d = (clone $today)->modify("first day of -$m month");
    $bulanList[] = $d->format('Y-m');
}

foreach ($anggotaIds as $aid) {
    $ag = DB::one('SELECT tanggal_gabung FROM anggota WHERE id_anggota=?', [$aid]);
    foreach ($bulanList as $idx => $ym) {
        $tglSetor = "$ym-05";
        if ($tglSetor > $today->format('Y-m-d')) $tglSetor = $today->format('Y-m-d');
        if ($tglSetor < $ag['tanggal_gabung']) continue;
        // Simpanan wajib Rp 50.000/bulan
        DB::q('INSERT INTO simpanan (id_anggota, id_petugas, jenis, tipe, jumlah, tanggal, keterangan) VALUES (?,?,?,?,?,?,?)',
            [$aid, 2, 'wajib', 'setor', 50000, $tglSetor, "Simpanan wajib $ym"]);
        // Simpanan sukarela berkala untuk sebagian anggota
        if (($aid + $idx) % 2 === 0) {
            $nom = (($aid % 3) + 1) * 50000;
            $tglSuk = "$ym-" . str_pad((string) min(22, (int) date('t', strtotime("$ym-01"))), 2, '0', STR_PAD_LEFT);
            if ($tglSuk > $today->format('Y-m-d')) $tglSuk = $today->format('Y-m-d');
            DB::q('INSERT INTO simpanan (id_anggota, id_petugas, jenis, tipe, jumlah, tanggal, keterangan) VALUES (?,?,?,?,?,?,?)',
                [$aid, 2, 'sukarela', 'setor', $nom, $tglSuk, "Setoran sukarela $ym"]);
        }
    }
}
// Contoh penarikan simpanan sukarela yang valid (saldo sukarela Andi cukup)
DB::q('INSERT INTO simpanan (id_anggota, id_petugas, jenis, tipe, jumlah, tanggal, keterangan) VALUES (?,?,?,?,?,?,?)',
    [1, 2, 'sukarela', 'tarik', 100000, (clone $today)->modify('-12 days')->format('Y-m-d'), 'Penarikan kebutuhan kuliah']);

// 5. Penjualan tersebar dari 4 bulan lalu hingga hari ini (termasuk 7 hari terakhir & hari ini)
$metodes = ['tunai', 'QRIS', 'transfer'];
$notaNo = 1;

$tambahPenjualan = function (string $datetime, ?int $idAnggota, string $metode, array $items, string $status = 'selesai') use (&$notaNo, $barangMap) {
    $total = 0;
    $rows = [];
    foreach ($items as [$idb, $qty]) {
        $h = (float) $barangMap[$idb]['harga_jual'];
        $sub = $h * $qty;
        $total += $sub;
        $rows[] = [$idb, $qty, $h, $sub];
    }
    $noNota = 'PJ-' . str_pad((string) $notaNo++, 4, '0', STR_PAD_LEFT);
    DB::q('INSERT INTO penjualan (no_nota, id_anggota, id_kasir, tanggal_transaksi, total, metode_bayar, status) VALUES (?,?,?,?,?,?,?)',
        [$noNota, $idAnggota, 2, $datetime, $total, $metode, $status]);
    $pid = DB::id();
    foreach ($rows as [$idb, $qty, $h, $sub]) {
        DB::q('INSERT INTO detail_penjualan (id_penjualan, id_barang, jumlah, harga_satuan, subtotal) VALUES (?,?,?,?,?)',
            [$pid, $idb, $qty, $h, $sub]);
    }
};

// Transaksi historis 4 bulan lalu sampai 8 hari lalu (untuk rekap bulanan)
srand(20261203);
for ($daysAgo = 120; $daysAgo >= 8; $daysAgo -= 2) {
    $dt = (clone $today)->modify("-$daysAgo days")->format('Y-m-d');
    $jmlTrx = rand(1, 3);
    for ($t = 0; $t < $jmlTrx; $t++) {
        $jam = sprintf('%02d:%02d:00', rand(8, 16), rand(0, 59));
        $idA = rand(0, 3) === 0 ? null : $anggotaIds[array_rand($anggotaIds)];
        $metode = $metodes[array_rand($metodes)];
        $nItem = rand(1, 3);
        $picked = [];
        $used = [];
        for ($k = 0; $k < $nItem; $k++) {
            $idb = rand(1, count($barangList));
            if (isset($used[$idb])) continue;
            $used[$idb] = true;
            $picked[] = [$idb, rand(1, 3)];
        }
        $tambahPenjualan("$dt $jam", $idA, $metode, $picked);
    }
}

// Transaksi 7 hari terakhir hingga hari ini (pola omzet harian yang jelas di grafik)
$pola7Hari = [
    6 => [ [[1,3],[2,2],[9,2]], [[7,1],[5,2]], [[6,2],[3,2]] ],
    5 => [ [[7,2],[12,1]], [[13,3],[9,2],[4,1]] ],
    4 => [ [[1,4],[2,4],[11,3]], [[7,2],[14,2]], [[6,3],[3,3],[8,4]] ],
    3 => [ [[13,2],[9,3]], [[1,2],[10,2],[12,1]] ],
    2 => [ [[7,3],[1,3],[2,2]], [[6,4],[9,3],[4,2]], [[14,2],[5,4]] ],
    1 => [ [[1,3],[7,1],[12,2]], [[13,3],[3,4],[8,3]] ],
    0 => [ [[1,2],[2,1],[4,1]], [[7,1],[9,2],[13,2]], [[6,2],[3,2],[12,1]] ], // Hari ini!
];
foreach ($pola7Hari as $ago => $trxList) {
    $dt = (clone $today)->modify("-$ago days")->format('Y-m-d');
    foreach ($trxList as $idx => $items) {
        $jam = sprintf('%02d:%02d:00', 9 + $idx * 2, 12 + $idx * 15);
        $idA = $anggotaIds[($ago + $idx) % count($anggotaIds)];
        $tambahPenjualan("$dt $jam", $idA, $metodes[($ago + $idx) % 3], $items);
    }
}
// 1 contoh transaksi dibatalkan kemarin
$tambahPenjualan((clone $today)->modify('-1 days')->format('Y-m-d') . ' 15:40:00', 3, 'tunai', [[1,2],[2,1]], 'dibatalkan');

// 6. Pinjaman & Angsuran (berbagai status: lunas, dicairkan, disetujui, diverifikasi, diajukan, ditolak)
// Pinjaman #1: Lunas (Sari, 4 bulan lalu, tenor 3 bulan)
$tglP1 = (clone $today)->modify('-110 days')->format('Y-m-d');
$tglC1 = (clone $today)->modify('-105 days')->format('Y-m-d');
DB::q("INSERT INTO pinjaman (id_anggota, jumlah_pinjaman, tenor_bulan, bunga_persen, tujuan, status, verified_by, approved_by, tanggal_pengajuan, tanggal_cair)
    VALUES (2, 600000, 3, 1.00, 'Biaya buku praktikum', 'lunas', 2, 3, ?, ?)", [$tglP1, $tglC1]);
$p1 = DB::id();
$h1 = Pinjaman::hitung(600000, 3, 1.00);
for ($ke = 1; $ke <= 3; $ke++) {
    $tb = (clone $today)->modify('-' . (95 - ($ke - 1) * 30) . ' days')->format('Y-m-d');
    DB::q('INSERT INTO angsuran (id_pinjaman, id_petugas, angsuran_ke, jumlah_bayar, tanggal_bayar) VALUES (?,?,?,?,?)',
        [$p1, 2, $ke, $h1['angsuran'], $tb]);
}

// Pinjaman #2: Dicairkan (beredar) - Nadia, 2 bulan lalu, tenor 6 bulan, sudah bayar 2x
$tglP2 = (clone $today)->modify('-65 days')->format('Y-m-d');
$tglC2 = (clone $today)->modify('-60 days')->format('Y-m-d');
DB::q("INSERT INTO pinjaman (id_anggota, jumlah_pinjaman, tenor_bulan, bunga_persen, tujuan, status, verified_by, approved_by, tanggal_pengajuan, tanggal_cair)
    VALUES (4, 900000, 6, 1.00, 'Pembelian alat praktik elektronika', 'dicairkan', 2, 3, ?, ?)", [$tglP2, $tglC2]);
$p2 = DB::id();
$h2 = Pinjaman::hitung(900000, 6, 1.00);
for ($ke = 1; $ke <= 2; $ke++) {
    $tb = (clone $today)->modify('-' . (35 - ($ke - 1) * 30) . ' days')->format('Y-m-d');
    DB::q('INSERT INTO angsuran (id_pinjaman, id_petugas, angsuran_ke, jumlah_bayar, tanggal_bayar) VALUES (?,?,?,?,?)',
        [$p2, 2, $ke, $h2['angsuran'], $tb]);
}

// Pinjaman #3: Dicairkan (beredar) - Dimas, 1 bulan lalu, tenor 4 bulan, sudah bayar 1x
$tglP3 = (clone $today)->modify('-36 days')->format('Y-m-d');
$tglC3 = (clone $today)->modify('-32 days')->format('Y-m-d');
DB::q("INSERT INTO pinjaman (id_anggota, jumlah_pinjaman, tenor_bulan, bunga_persen, tujuan, status, verified_by, approved_by, tanggal_pengajuan, tanggal_cair)
    VALUES (5, 600000, 4, 1.00, 'Modal usaha fotokopi mahasiswa', 'dicairkan', 2, 3, ?, ?)", [$tglP3, $tglC3]);
$p3 = DB::id();
$h3 = Pinjaman::hitung(600000, 4, 1.00);
DB::q('INSERT INTO angsuran (id_pinjaman, id_petugas, angsuran_ke, jumlah_bayar, tanggal_bayar) VALUES (?,?,?,?,?)',
    [$p3, 2, 1, $h3['angsuran'], (clone $today)->modify('-2 days')->format('Y-m-d')]);

// Pinjaman #4: Disetujui (menunggu pencairan) - Rizky
DB::q("INSERT INTO pinjaman (id_anggota, jumlah_pinjaman, tenor_bulan, bunga_persen, tujuan, status, verified_by, approved_by, tanggal_pengajuan)
    VALUES (3, 750000, 5, 1.00, 'Biaya seminar nasional', 'disetujui', 2, 3, ?)", [(clone $today)->modify('-5 days')->format('Y-m-d')]);

// Pinjaman #5: Diverifikasi (menunggu persetujuan pengurus) - Aulia
DB::q("INSERT INTO pinjaman (id_anggota, jumlah_pinjaman, tenor_bulan, bunga_persen, tujuan, status, verified_by, tanggal_pengajuan)
    VALUES (6, 500000, 5, 1.00, 'Pembelian komponen proyek kuliah', 'diverifikasi', 2, ?)", [(clone $today)->modify('-2 days')->format('Y-m-d')]);

// Pinjaman #6: Diajukan (menunggu verifikasi petugas) - Andi
DB::q("INSERT INTO pinjaman (id_anggota, jumlah_pinjaman, tenor_bulan, bunga_persen, tujuan, status, tanggal_pengajuan)
    VALUES (1, 2000000, 8, 1.00, 'Pembelian laptop untuk kuliah', 'diajukan', ?)", [(clone $today)->modify('-1 days')->format('Y-m-d')]);

// Pinjaman #7: Ditolak (historis) - Fajar
DB::q("INSERT INTO pinjaman (id_anggota, jumlah_pinjaman, tenor_bulan, bunga_persen, tujuan, status, verified_by, approved_by, tanggal_pengajuan)
    VALUES (7, 400000, 4, 1.00, 'Kebutuhan pribadi', 'ditolak', 2, 3, ?)", [(clone $today)->modify('-40 days')->format('Y-m-d')]);

// 7. Dokumen contoh (OAS) + buat berkasnya agar bisa diunduh
$uploadDir = __DIR__ . '/../public/uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
$dokList = [
    [1, 'Formulir Pendaftaran Anggota', 'Formulir', 'formulir_anggota.txt',   'Template formulir pendaftaran anggota baru KOPMA UNY.', -60, "FORMULIR PENDAFTARAN ANGGOTA SIMKOPMA\nNama:\nNIM:\nProdi:\nNo. HP:\n"],
    [1, 'Formulir Pengajuan Pinjaman',  'Formulir', 'formulir_pinjaman.txt',  'Formulir permohonan pinjaman anggota.',                 -45, "FORMULIR PENGAJUAN PINJAMAN SIMKOPMA\nNo. Anggota:\nJumlah:\nTenor:\nTujuan:\n"],
    [3, 'Notulen Rapat Pengurus Nov',   'Rapat',    'notulen_nov.txt',        'Ringkasan keputusan rapat evaluasi bulan November.',    -15, "NOTULEN RAPAT PENGURUS\nAgenda: Evaluasi omzet, stok ATK, dan plafon pinjaman.\n"],
    [1, 'Ringkasan AD/ART Koperasi',    'Regulasi', 'ringkasan_ad_art.txt',   'Aturan pokok keanggotaan, simpanan, dan pinjaman.',     -90, "RINGKASAN AD/ART KOPERASI MAHASISWA\nSimpanan pokok: Rp 50.000\nSimpanan wajib: Rp 50.000/bulan\n"],
];
foreach ($dokList as [$uid, $nama, $kat, $file, $desk, $ago, $isi]) {
    file_put_contents("$uploadDir/$file", $isi);
    $tglUp = (clone $today)->modify("$ago days")->format('Y-m-d 10:00:00');
    DB::q('INSERT INTO dokumen (id_user, nama_dokumen, kategori, lokasi_file, deskripsi, tanggal_upload) VALUES (?,?,?,?,?,?)',
        [$uid, $nama, $kat, $file, $desk, $tglUp]);
}

// 8. Tambah artikel KMS
DB::q('INSERT INTO artikel_kms (id_user, judul, kategori, isi_artikel) VALUES (?,?,?,?)', [
    2, 'SOP Stok Opname Bulanan', 'SOP',
    "1. Lakukan penghitungan fisik seluruh barang setiap akhir bulan.\n2. Bandingkan stok fisik dengan data di menu Barang & Stok.\n3. Catat selisih bila ada dan laporkan ke pengurus.\n4. Segera ajukan pengadaan untuk barang di bawah stok minimum."
]);
DB::q('INSERT INTO artikel_kms (id_user, judul, kategori, isi_artikel) VALUES (?,?,?,?)', [
    3, 'FAQ: Pembagian Sisa Hasil Usaha (SHU)', 'FAQ',
    "SHU dibagikan setiap akhir tahun buku setelah Rapat Anggota Tahunan (RAT).\nProporsi pembagian mempertimbangkan jasa modal (total simpanan anggota) dan jasa usaha (total transaksi belanja serta partisipasi pinjaman)."
]);

// Ringkasan hasil
echo "Data dummy berhasil dimasukkan hingga tanggal " . $today->format('d/m/Y') . "!\n";
echo "- Anggota   : " . DB::val('SELECT COUNT(*) FROM anggota') . "\n";
echo "- Barang    : " . DB::val('SELECT COUNT(*) FROM barang') . " (menipis: " . DB::val('SELECT COUNT(*) FROM barang WHERE stok <= stok_minimum') . ")\n";
echo "- Penjualan : " . DB::val('SELECT COUNT(*) FROM penjualan') . " nota\n";
echo "- Simpanan  : " . DB::val('SELECT COUNT(*) FROM simpanan') . " transaksi\n";
echo "- Pinjaman  : " . DB::val('SELECT COUNT(*) FROM pinjaman') . " data (" . DB::val('SELECT COUNT(*) FROM angsuran') . " angsuran)\n";
echo "- Dokumen   : " . DB::val('SELECT COUNT(*) FROM dokumen') . " berkas\n";
echo "- Artikel   : " . DB::val('SELECT COUNT(*) FROM artikel_kms') . " artikel\n";
