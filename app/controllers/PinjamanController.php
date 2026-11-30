<?php
class PinjamanController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus', 'anggota');
        $idA = Auth::is('anggota') ? Auth::idAnggota() : null;
        $status = $_GET['status'] ?? '';
        $this->render('pinjaman/index', ['title' => $idA ? 'Pinjaman Saya' : 'Pinjaman & Persetujuan', 'rows' => Pinjaman::list($idA, $status), 'status' => $status]);
    }

    public function ajukan(): void
    {
        $this->requireRole('anggota');
        $id = Auth::idAnggota();
        $cfg = DB::cfg();
        $anggota = Anggota::find($id);
        $syarat = null;
        if ($anggota['status'] !== 'aktif') $syarat = 'Anggota tidak berstatus aktif.';
        elseif (array_filter(Pinjaman::list($id), fn($p) => in_array($p['status'], Pinjaman::AKTIF))) $syarat = 'Masih ada pinjaman yang sedang berjalan/diproses.';
        $this->render('pinjaman/ajukan', ['title' => 'Ajukan Pinjaman', 'plafon' => Pinjaman::plafon($id), 'syarat' => $syarat,
            'simpanan' => Simpanan::ringkasan($id), 'bunga' => $cfg['bunga_persen'], 'kali' => $cfg['plafon_kali']]);
    }

    public function simpan(): void
    {
        $this->requireRole('anggota');
        $this->verifyPost();
        try {
            $id = Pinjaman::ajukan(Auth::idAnggota(), (float) ($_POST['jumlah'] ?? 0), (int) ($_POST['tenor'] ?? 0), trim($_POST['tujuan'] ?? ''));
            flash('Pengajuan pinjaman terkirim dan menunggu verifikasi petugas.');
            redirect('pinjaman/detail', ['id' => $id]);
        } catch (RuntimeException $e) {
            flash($e->getMessage(), 'danger');
            redirect('pinjaman/ajukan');
        }
    }

    public function detail(): void
    {
        $this->requireLogin();
        $p = Pinjaman::detail((int) ($_GET['id'] ?? 0)) ?: $this->notFound();
        if (Auth::is('anggota') && (int) $p['id_anggota'] !== Auth::idAnggota()) $this->notFound();
        $this->render('pinjaman/detail', ['title' => 'Pinjaman #P-' . str_pad((string) $p['id_pinjaman'], 3, '0', STR_PAD_LEFT), 'p' => $p, 'jadwal' => Pinjaman::jadwal($p)]);
    }

    public function surat(): void
    {
        $this->requireLogin();
        $p = Pinjaman::detail((int) ($_GET['id'] ?? 0)) ?: $this->notFound();
        if (Auth::is('anggota') && (int) $p['id_anggota'] !== Auth::idAnggota()) $this->notFound();
        if (!in_array($p['status'], ['disetujui', 'dicairkan', 'lunas'])) { flash('Surat tersedia setelah pinjaman disetujui.', 'warning'); redirect('pinjaman/detail', ['id' => $p['id_pinjaman']]); }
        $this->render('pinjaman/surat', ['title' => 'Surat Persetujuan Pinjaman', 'p' => $p]);
    }

    /** Aksi alur persetujuan: verifikasi/tolak (petugas), setujui/tolak (pengurus), cairkan (petugas). */
    public function aksi(): void
    {
        $this->requireLogin();
        $this->verifyPost();
        $id = (int) ($_POST['id'] ?? 0);
        $aksi = $_POST['aksi'] ?? '';
        $p = Pinjaman::find($id) ?: $this->notFound();
        try {
            switch ($aksi) {
                case 'verifikasi':
                    $this->requireRole('petugas');
                    Pinjaman::ubahStatus($id, 'diajukan', 'diverifikasi', ['verified_by' => Auth::id()]);
                    flash('Pengajuan diverifikasi. Menunggu keputusan pengurus.'); break;
                case 'tolak':
                    if (Auth::is('petugas')) Pinjaman::ubahStatus($id, 'diajukan', 'ditolak', ['verified_by' => Auth::id()]);
                    elseif (Auth::is('pengurus')) Pinjaman::ubahStatus($id, 'diverifikasi', 'ditolak', ['approved_by' => Auth::id()]);
                    else $this->requireRole('petugas', 'pengurus');
                    flash('Pengajuan ditolak.', 'warning'); break;
                case 'setujui':
                    $this->requireRole('pengurus');
                    Pinjaman::ubahStatus($id, 'diverifikasi', 'disetujui', ['approved_by' => Auth::id()]);
                    flash('Pinjaman disetujui. Petugas dapat mencairkan dana.'); break;
                case 'cairkan':
                    $this->requireRole('petugas');
                    Pinjaman::ubahStatus($id, 'disetujui', 'dicairkan', ['tanggal_cair' => $_POST['tanggal_cair'] ?: date('Y-m-d')]);
                    flash('Pinjaman dicairkan. Jadwal angsuran terbentuk.'); break;
                case 'angsuran':
                    $this->requireRole('petugas');
                    Pinjaman::catatAngsuran($id, Auth::id(), $_POST['tanggal_bayar'] ?: date('Y-m-d'));
                    flash('Angsuran tercatat.'); break;
                default:
                    flash('Aksi tidak dikenal.', 'danger');
            }
        } catch (RuntimeException $e) {
            flash($e->getMessage(), 'danger');
        }
        redirect('pinjaman/detail', ['id' => $id]);
    }
}
