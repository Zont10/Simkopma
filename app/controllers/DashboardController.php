<?php
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        if (Auth::is('anggota')) {
            $id = Auth::idAnggota();
            $this->render('dashboard/anggota', [
                'title' => 'Beranda Anggota',
                'anggota' => Anggota::detail($id),
                'simpanan' => Simpanan::ringkasan($id),
                'pinjaman' => Pinjaman::list($id),
                'belanja' => array_slice(Penjualan::list($id), 0, 5),
                'plafon' => Pinjaman::plafon($id),
            ]);
            return;
        }
        $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'r' => Laporan::ringkasan(),
            'harian' => Laporan::penjualanHarian(7),
            'komposisi' => Laporan::komposisiSimpanan(),
            'menipis' => Barang::menipis(8),
            'menunggu' => array_slice(array_filter(Pinjaman::list(), fn($p) => in_array($p['status'], ['diajukan', 'diverifikasi'])), 0, 5),
        ]);
    }
}
