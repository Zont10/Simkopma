<?php
class PenggunaController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin');
        $q = trim($_GET['q'] ?? '');
        $this->render('pengguna/index', ['title' => 'Kelola Pengguna', 'rows' => User::all($q), 'q' => $q]);
    }

    public function form(): void
    {
        $this->requireRole('admin');
        $id = (int) ($_GET['id'] ?? 0);
        $u = $id ? (User::find($id) ?: $this->notFound()) : null;
        $this->render('pengguna/form', ['title' => $id ? 'Ubah Pengguna' : 'Tambah Pengguna', 'u' => $u]);
    }

    public function simpan(): void
    {
        $this->requireRole('admin');
        $this->verifyPost();
        $id = (int) ($_POST['id'] ?? 0);
        $d = ['nama' => trim($_POST['nama'] ?? ''), 'identitas' => trim($_POST['identitas'] ?? ''), 'email' => trim($_POST['email'] ?? ''),
            'role' => $_POST['role'] ?? '', 'password' => $_POST['password'] ?? ''];
        $back = $id ? ['id' => $id] : [];
        if ($d['nama'] === '' || !filter_var($d['email'], FILTER_VALIDATE_EMAIL) || !in_array($d['role'], ['petugas', 'pengurus', 'admin', 'anggota'])) {
            flash('Data tidak valid.', 'danger'); redirect('pengguna/form', $back);
        }
        if (User::emailExists($d['email'], $id)) { flash('Email sudah digunakan.', 'danger'); redirect('pengguna/form', $back); }
        if ((!$id && strlen($d['password']) < 6) || ($d['password'] !== '' && strlen($d['password']) < 6)) {
            flash('Kata sandi minimal 6 karakter.', 'danger'); redirect('pengguna/form', $back);
        }
        if ($id && $id === Auth::id() && $d['role'] !== 'admin') { flash('Tidak dapat mengubah peran akun sendiri.', 'danger'); redirect('pengguna/form', $back); }
        $id ? User::update($id, $d) : User::create($d);
        flash('Pengguna disimpan.');
        redirect('pengguna/index');
    }

    public function hapus(): void
    {
        $this->requireRole('admin');
        $this->verifyPost();
        $id = (int) $_POST['id'];
        if ($id === Auth::id()) { flash('Tidak dapat menghapus akun sendiri.', 'danger'); redirect('pengguna/index'); }
        try { User::delete($id); flash('Pengguna dihapus.'); }
        catch (PDOException $e) { flash('Pengguna sudah memiliki catatan transaksi dan tidak dapat dihapus.', 'danger'); }
        redirect('pengguna/index');
    }
}
