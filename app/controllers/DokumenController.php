<?php
class DokumenController extends Controller
{
    private const EXT = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'txt'];

    public function index(): void
    {
        $this->requireLogin();
        $q = trim($_GET['q'] ?? ''); $kat = $_GET['kategori'] ?? '';
        $this->render('dokumen/index', ['title' => 'Dokumen Koperasi', 'rows' => Dokumen::list($q, $kat), 'q' => $q, 'kat' => $kat]);
    }

    public function simpan(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus');
        $this->verifyPost();
        $f = $_FILES['file'] ?? null;
        $nama = trim($_POST['nama_dokumen'] ?? '');
        $kat = in_array($_POST['kategori'] ?? '', Dokumen::KATEGORI) ? $_POST['kategori'] : 'Lainnya';
        if (!$f || $f['error'] !== UPLOAD_ERR_OK || $nama === '') { flash('Nama dan berkas wajib diisi (maks. ' . ini_get('upload_max_filesize') . ').', 'danger'); redirect('dokumen/index'); }
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::EXT) || $f['size'] > 5 * 1024 * 1024) { flash('Tipe berkas tidak diizinkan atau lebih dari 5 MB.', 'danger'); redirect('dokumen/index'); }
        $dir = __DIR__ . '/../../public/uploads';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $fn = bin2hex(random_bytes(8)) . '.' . $ext;
        move_uploaded_file($f['tmp_name'], "$dir/$fn");
        Dokumen::create(Auth::id(), $nama, $kat, $fn, trim($_POST['deskripsi'] ?? ''));
        flash('Dokumen diunggah.');
        redirect('dokumen/index');
    }

    public function unduh(): void
    {
        $this->requireLogin();
        $d = Dokumen::find((int) ($_GET['id'] ?? 0)) ?: $this->notFound();
        $path = __DIR__ . '/../../public/uploads/' . basename($d['lokasi_file']);
        if (!is_file($path)) $this->notFound();
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9._ -]/', '_', $d['nama_dokumen']) . '.' . $ext . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public function hapus(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus');
        $this->verifyPost();
        $d = Dokumen::find((int) $_POST['id']);
        if ($d) { @unlink(__DIR__ . '/../../public/uploads/' . basename($d['lokasi_file'])); Dokumen::delete((int) $d['id_dokumen']); }
        flash('Dokumen dihapus.');
        redirect('dokumen/index');
    }
}
