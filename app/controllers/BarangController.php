<?php
class BarangController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus');
        $q = trim($_GET['q'] ?? '');
        $this->render('barang/index', ['title' => 'Data Barang & Stok', 'rows' => Barang::all($q), 'q' => $q]);
    }

    public function form(): void
    {
        $this->requireRole('admin', 'petugas');
        $id = (int) ($_GET['id'] ?? 0);
        $b = $id ? (Barang::find($id) ?: $this->notFound()) : null;
        $this->render('barang/form', ['title' => $id ? 'Ubah Barang' : 'Tambah Barang', 'b' => $b]);
    }

    public function simpan(): void
    {
        $this->requireRole('admin', 'petugas');
        $this->verifyPost();
        $id = (int) ($_POST['id'] ?? 0);
        $d = [
            'kode_barang' => trim($_POST['kode_barang'] ?? ''), 'nama_barang' => trim($_POST['nama_barang'] ?? ''),
            'kategori' => trim($_POST['kategori'] ?? ''), 'satuan' => trim($_POST['satuan'] ?? '') ?: 'pcs',
            'harga_beli' => (float) ($_POST['harga_beli'] ?? 0), 'harga_jual' => (float) ($_POST['harga_jual'] ?? 0),
            'stok' => (int) ($_POST['stok'] ?? 0), 'stok_minimum' => (int) ($_POST['stok_minimum'] ?? 0),
        ];
        $back = $id ? ['id' => $id] : [];
        if ($d['kode_barang'] === '' || $d['nama_barang'] === '' || $d['harga_jual'] < 0 || $d['harga_beli'] < 0 || $d['stok'] < 0 || $d['stok_minimum'] < 0) {
            flash('Kode, nama, dan angka (tidak negatif) wajib valid.', 'danger'); redirect('barang/form', $back);
        }
        if (Barang::kodeExists($d['kode_barang'], $id)) { flash('Kode barang sudah digunakan.', 'danger'); redirect('barang/form', $back); }
        Barang::save($id ?: null, $d);
        flash('Barang disimpan.');
        redirect('barang/index');
    }

    public function restock(): void
    {
        $this->requireRole('admin', 'petugas');
        $this->verifyPost();
        $jml = (int) ($_POST['jumlah'] ?? 0);
        if ($jml < 1) { flash('Jumlah tambahan stok harus lebih dari nol.', 'danger'); redirect('barang/index'); }
        Barang::tambahStok((int) $_POST['id'], $jml);
        flash("Stok ditambah $jml.");
        redirect('barang/index');
    }

    public function hapus(): void
    {
        $this->requireRole('admin', 'petugas');
        $this->verifyPost();
        $id = (int) $_POST['id'];
        if (Barang::terpakai($id)) { flash('Barang sudah pernah dijual dan tidak dapat dihapus.', 'danger'); }
        else { Barang::delete($id); flash('Barang dihapus.'); }
        redirect('barang/index');
    }
}
