<?php
abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../app/views/' . $view . '.php';
        $content = ob_get_clean();
        if ($layout === '') { echo $content; return; }
        require __DIR__ . '/../app/views/layouts/' . $layout . '.php';
    }

    protected function requireLogin(): void
    {
        if (!Auth::check()) redirect('auth/login');
    }

    protected function requireRole(string ...$roles): void
    {
        $this->requireLogin();
        if (!Auth::is(...$roles)) {
            http_response_code(403);
            $this->render('errors/403', ['title' => 'Akses ditolak']);
            exit;
        }
    }

    protected function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

    protected function verifyPost(): void
    {
        if (!$this->isPost()) redirect('dashboard/index');
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) {
            http_response_code(419);
            exit('Token keamanan tidak valid. Muat ulang halaman.');
        }
    }

    protected function notFound(): void
    {
        http_response_code(404);
        $this->render('errors/404', ['title' => 'Tidak ditemukan']);
        exit;
    }
}
