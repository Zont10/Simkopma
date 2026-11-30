<?php
class AnggotaController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus');
        $q = trim($_GET['q'] ?? '');
        $this->render('anggota/index', ['title' => 'Data Anggota', 'rows' => Anggota::all($q), 'q' => $q]);
    }

    public function show(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus');
        $id = (int) ($_GET['id'] ?? 0);
        $a = Anggota::detail($id) ?: $this->notFound();
        $this->render('anggota/show', [
            'title' => 'Detail Anggota', 'a' => $a, 'simpanan' => Simpanan::ringkasan($id),
            'riwayat' => Simpanan::list($id), 'pinjaman' => Pinjaman::list($id), 'belanja' => Penjualan::list($id),
        ]);
    }

    public function form(): void
    {
        $this->requireRole('admin');
        $id = (int) ($_GET['id'] ?? 0);
        $a = $id ? (Anggota::detail($id) ?: $this->notFound()) : null;
        $this->render('anggota/form', ['title' => $id ? 'Ubah Anggota' : 'Tambah Anggota', 'a' => $a]);
    }

    public function simpan(): void
    {
        $this->requireRole('admin');
        $this->verifyPost();
        $id = (int) ($_POST['id'] ?? 0);
        $d = [
            'nama' => trim($_POST['nama'] ?? ''), 'nim' => trim($_POST['nim'] ?? ''), 'email' => trim($_POST['email'] ?? ''),
            'prodi' => trim($_POST['prodi'] ?? ''), 'no_hp' => trim($_POST['no_hp'] ?? ''),
            'tanggal_gabung' => $_POST['tanggal_gabung'] ?? date('Y-m-d'),
            'status' => in_array($_POST['status'] ?? '', ['aktif', 'nonaktif']) ? $_POST['status'] : 'aktif',
            'password' => $_POST['password'] ?? '',
        ];
        $back = $id ? ['id' => $id] : [];
        if ($d['nama'] === '' || $d['nim'] === '' || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            flash('Nama, NIM, dan email valid wajib diisi.', 'danger'); redirect('anggota/form', $back);
        }
        $uid = $id ? (int) Anggota::find($id)['id_user'] : 0;
        if (User::emailExists($d['email'], $uid)) { flash('Email sudah digunakan.', 'danger'); redirect('anggota/form', $back); }
        if (!$id && strlen($d['password']) < 6) $d['password'] = 'simkopma123';
        if ($id && $d['password'] !== '' && strlen($d['password']) < 6) { flash('Kata sandi minimal 6 karakter.', 'danger'); redirect('anggota/form', $back); }
        $id ? Anggota::update($id, $d) : Anggota::create($d);
        flash($id ? 'Data anggota diperbarui.' : 'Anggota ditambahkan. Kata sandi awal: ' . ($_POST['password'] ?: 'simkopma123'));
        redirect('anggota/index');
    }

    public function hapus(): void
    {
        $this->requireRole('admin');
        $this->verifyPost();
        $terhapus = Anggota::hapusAtauNonaktif((int) $_POST['id']);
        flash($terhapus ? 'Anggota dihapus.' : 'Anggota sudah memiliki transaksi sehingga dinonaktifkan.', $terhapus ? 'success' : 'warning');
        redirect('anggota/index');
    }
}
