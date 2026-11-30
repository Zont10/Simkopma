<?php
class PenjualanController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus', 'anggota');
        $dari = $_GET['dari'] ?? ''; $sampai = $_GET['sampai'] ?? '';
        $idA = Auth::is('anggota') ? Auth::idAnggota() : null;
        $this->render('penjualan/index', ['title' => Auth::is('anggota') ? 'Riwayat Belanja' : 'Transaksi Penjualan',
            'rows' => Penjualan::list($idA, $dari, $sampai), 'dari' => $dari, 'sampai' => $sampai]);
    }

    public function kasir(): void
    {
        $this->requireRole('petugas');
        $this->render('penjualan/kasir', ['title' => 'Kasir', 'barang' => Barang::tersedia(), 'anggota' => Anggota::aktif()]);
    }

    public function simpan(): void
    {
        $this->requireRole('petugas');
        $this->verifyPost();
        $items = [];
        foreach ((array) ($_POST['id_barang'] ?? []) as $i => $idb) {
            $jml = (int) ($_POST['jumlah'][$i] ?? 0);
            $items[(int) $idb] = ($items[(int) $idb] ?? 0) + $jml;
        }
        $metode = in_array($_POST['metode_bayar'] ?? '', ['tunai', 'transfer', 'QRIS']) ? $_POST['metode_bayar'] : 'tunai';
        $idA = (int) ($_POST['id_anggota'] ?? 0) ?: null;
        try {
            $id = Penjualan::simpan(Auth::id(), $idA, $metode, $items);
            flash('Transaksi tersimpan.');
            redirect('penjualan/nota', ['id' => $id]);
        } catch (RuntimeException $e) {
            flash($e->getMessage(), 'danger');
            redirect('penjualan/kasir');
        }
    }

    public function nota(): void
    {
        $this->requireLogin();
        $p = Penjualan::detail((int) ($_GET['id'] ?? 0)) ?: $this->notFound();
        if (Auth::is('anggota') && (int) $p['id_anggota'] !== Auth::idAnggota()) { $this->requireRole('petugas'); }
        $this->render('penjualan/nota', ['title' => 'Nota ' . $p['no_nota'], 'p' => $p]);
    }

    public function batal(): void
    {
        $this->requireRole('petugas');
        $this->verifyPost();
        try { Penjualan::batal((int) $_POST['id']); flash('Transaksi dibatalkan dan stok dikembalikan.'); }
        catch (RuntimeException $e) { flash($e->getMessage(), 'danger'); }
        redirect('penjualan/nota', ['id' => (int) $_POST['id']]);
    }
}
