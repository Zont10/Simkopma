<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$root = dirname(__DIR__);
require $root . '/core/helpers.php';
require $root . '/core/Model.php';
require $root . '/core/Auth.php';
require $root . '/core/Controller.php';
require $root . '/core/Router.php';
foreach (glob($root . '/app/models/*.php') as $m) require $m;

try {
    Router::dispatch();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h3>Kesalahan database</h3><p>Pastikan MySQL aktif dan database sudah diinstal (<code>php database/install.php</code>).</p><pre>'
        . e($e->getMessage()) . '</pre>';
}
