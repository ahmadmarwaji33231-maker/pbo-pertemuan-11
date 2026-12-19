<?php
$pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');
$pdo->exec(file_get_contents(__DIR__ . '/database/sekolah.sql'));
echo "Database berhasil di-import!\n";