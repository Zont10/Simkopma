<?php
class Router
{
    public static function dispatch(): void
    {
        $r = $_GET['r'] ?? '';
        if ($r === '') $r = Auth::check() ? 'dashboard/index' : 'auth/login';
        $parts = explode('/', $r);
        $name = preg_replace('/[^a-z]/', '', strtolower($parts[0] ?? ''));
        $action = preg_replace('/[^a-zA-Z]/', '', $parts[1] ?? 'index') ?: 'index';

        $class = ucfirst($name) . 'Controller';
        $file = __DIR__ . '/../app/controllers/' . $class . '.php';
        if ($name === '' || !is_file($file)) { self::notFound(); }
        require $file;

        if (!method_exists($class, $action) || (new ReflectionMethod($class, $action))->class !== $class
            || !(new ReflectionMethod($class, $action))->isPublic()) {
            self::notFound();
        }
        (new $class())->$action();
    }

    private static function notFound(): void
    {
        http_response_code(404);
        echo '404 - Halaman tidak ditemukan';
        exit;
    }
}
