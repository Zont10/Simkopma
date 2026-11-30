<?php
class PengetahuanController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $q = trim($_GET['q'] ?? ''); $kat = $_GET['kategori'] ?? '';
        $this->render('pengetahuan/index', ['title' => 'Pusat Pengetahuan', 'rows' => Artikel::list($q, $kat), 'q' => $q, 'kat' => $kat]);
    }

    public function lihat(): void
    {
        $this->requireLogin();
        $a = Artikel::detail((int) ($_GET['id'] ?? 0)) ?: $this->notFound();
        $this->render('pengetahuan/lihat', ['title' => $a['judul'], 'a' => $a]);
    }

    public function form(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus');
        $id = (int) ($_GET['id'] ?? 0);
        $a = $id ? (Artikel::find($id) ?: $this->notFound()) : null;
        $this->render('pengetahuan/form', ['title' => $id ? 'Ubah Artikel' : 'Tulis Artikel', 'a' => $a]);
    }

    public function simpan(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus');
        $this->verifyPost();
        $id = (int) ($_POST['id'] ?? 0);
        $d = ['judul' => trim($_POST['judul'] ?? ''), 'kategori' => $_POST['kategori'] ?? '', 'isi' => trim($_POST['isi'] ?? '')];
        if ($d['judul'] === '' || $d['isi'] === '' || !in_array($d['kategori'], Artikel::KATEGORI)) {
            flash('Judul, kategori, dan isi wajib diisi.', 'danger'); redirect('pengetahuan/form', $id ? ['id' => $id] : []);
        }
        Artikel::save($id ?: null, Auth::id(), $d);
        flash('Artikel disimpan.');
        redirect('pengetahuan/index');
    }

    public function hapus(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus');
        $this->verifyPost();
        Artikel::delete((int) $_POST['id']);
        flash('Artikel dihapus.');
        redirect('pengetahuan/index');
    }
}
