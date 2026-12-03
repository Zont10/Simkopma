<?php
class LaporanController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus');
        $dari = $_GET['dari'] ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');
        $full = Auth::is('pengurus', 'admin');
        $this->render('laporan/index', [
            'title' => 'Laporan', 'dari' => $dari, 'sampai' => $sampai, 'full' => $full,
            'penjualan' => Laporan::penjualanPeriode($dari, $sampai),
            'terlaris' => Laporan::barangTerlaris($dari, $sampai),
            'laba' => $full ? Laporan::labaKotor($dari, $sampai) : null,
            'menipis' => Barang::menipis(),
            'rekapBulanan' => Laporan::rekapBulanan(12),
            'simpanan' => $full ? Laporan::simpananPerAnggota() : [],
            'pinjaman' => $full ? Laporan::pinjamanBerjalan() : [],
            'keanggotaan' => $full ? Laporan::keanggotaan() : [],
            'r' => Laporan::ringkasan(),
        ]);
    }
}
