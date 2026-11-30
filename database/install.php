<?php
// Jalankan: php database/install.php   (MySQL harus aktif)
$cfg = require __DIR__ . '/../config/database.php';
$pdo = new PDO("mysql:host={$cfg['host']};port={$cfg['port']};charset=utf8mb4", $cfg['user'], $cfg['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$sql = file_get_contents(__DIR__ . '/simkopma.sql');
$sql = str_replace('{HASH}', password_hash('simkopma123', PASSWORD_DEFAULT), $sql);
$pdo->exec($sql);
echo "Database simkopma berhasil dibuat.\nLogin demo (password: simkopma123):\n";
echo " admin@simkopma.test | petugas@simkopma.test | pengurus@simkopma.test | andi@simkopma.test\n";
