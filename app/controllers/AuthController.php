<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) redirect('dashboard/index');
        $error = null;
        if ($this->isPost()) {
            $this->verifyPost();
            if (Auth::attempt($_POST['email'] ?? '', $_POST['password'] ?? '')) redirect('dashboard/index');
            $error = 'Email/kata sandi salah atau akun tidak aktif.';
        }
        $this->render('auth/login', ['error' => $error, 'title' => 'Masuk'], '');
    }

    public function logout(): void
    {
        Auth::logout();
        session_start();
        redirect('auth/login');
    }
}
