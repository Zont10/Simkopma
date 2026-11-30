<?php
class SimpananController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin', 'petugas', 'pengurus', 'anggota');
        if (Auth::is('anggota')) {
            $id = Auth::idAnggota();
            $this->render('simpanan/index', ['title' => 'Simpanan Saya', 'rows' => Simpanan::list($id), 'ringkas' => Simpanan::ringkasan($id)]);
            return;
        }
        $this->render('simpanan/index', ['title' => 'Transaksi Simpanan', 'rows' => Simpanan::list(), 'ringkas' => null]);
    }

    public function form(): void
    {
        $this->requireRole('petugas');
        $saldo = [];
        foreach (Anggota::aktif() as $a) $saldo[$a['id_anggota']] = Simpanan::ringkasan((int) $a['id_anggota']);
        $this->render('simpanan/form', ['title' => 'Setor / Tarik Simpanan', 'anggota' => Anggota::aktif(), 'saldo' => $saldo,
            'pilih' => (int) ($_GET['id_anggota'] ?? 0)]);
    }

    public function simpan(): void
    {
        $this->requireRole('petugas');
        $this->verifyPost();
        $jenis = $_POST['jenis'] ?? ''; $tipe = $_POST['tipe'] ?? '';
        if (!in_array($jenis, ['pokok', 'wajib', 'sukarela']) || !in_array($tipe, ['setor', 'tarik'])) { flash('Data tidak valid.', 'danger'); redirect('simpanan/form'); }
        $a = Anggota::find((int) ($_POST['id_anggota'] ?? 0));
        if (!$a || $a['status'] !== 'aktif') { flash('Anggota tidak valid/aktif.', 'danger'); redirect('simpanan/form'); }
        $tgl = $_POST['tanggal'] ?? date('Y-m-d');
        try {
            $id = Simpanan::simpan((int) $a['id_anggota'], Auth::id(), $jenis, $tipe, (float) ($_POST['jumlah'] ?? 0), $tgl, trim($_POST['keterangan'] ?? ''));
            flash('Transaksi simpanan tersimpan.');
            redirect('simpanan/bukti', ['id' => $id]);
        } catch (RuntimeException $e) {
            flash($e->getMessage(), 'danger');
            redirect('simpanan/form', ['id_anggota' => $a['id_anggota']]);
        }
    }

    public function bukti(): void
    {
        $this->requireLogin();
        $s = Simpanan::detail((int) ($_GET['id'] ?? 0)) ?: $this->notFound();
        if (Auth::is('anggota') && (int) $s['id_anggota'] !== Auth::idAnggota()) $this->notFound();
        $this->render('simpanan/bukti', ['title' => 'Bukti Simpanan', 's' => $s, 'saldo' => Simpanan::ringkasan((int) $s['id_anggota'])]);
    }
}
