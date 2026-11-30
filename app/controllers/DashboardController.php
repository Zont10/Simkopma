<?php
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        if (Auth::is('anggota')) {
            $id = Auth::idAnggota();
            $pinjaman = Pinjaman::list($id);
            $this->render('dashboard/anggota', [
                'title' => 'Beranda Anggota',
                'anggota' => Anggota::detail($id),
                'simpanan' => Simpanan::ringkasan($id),
                'pinjaman' => $pinjaman,
                'riwayat' => Laporan::riwayatAnggota($id),
            ]);
            return;
        }
        if (Auth::is('petugas')) {
            $this->render('dashboard/petugas', ['title' => 'Beranda Petugas', 'aktivitas' => Laporan::aktivitas(6)]);
            return;
        }
        $periode = preg_match('/^\d{4}-\d{2}$/', $_GET['periode'] ?? '') ? $_GET['periode'] : date('Y-m');
        $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'periode' => $periode,
            'r' => Laporan::ringkasan(),
            'omzet' => Laporan::omzetBulan($periode),
            'mingguan' => Laporan::penjualanMingguan($periode),
            'komposisi' => Laporan::komposisiSimpanan(),
            'menipis' => Barang::menipis(8),
            'menunggu' => array_slice(array_filter(Pinjaman::list(), fn($p) => in_array($p['status'], ['diajukan', 'diverifikasi'])), 0, 5),
        ]);
    }
}
