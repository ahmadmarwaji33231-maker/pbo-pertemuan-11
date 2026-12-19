<?php

require __DIR__ . '/vendor/autoload.php';

use App\Core\Database;
use App\Repositories\SiswaRepository;

$inputBerbahaya = "' OR '1'='1";

try {
    $pdo = Database::connect();
    $repo = new SiswaRepository($pdo);

    // 1. VERSI RENTAN (JANGAN DIPAKAI DI PRODUKSI)
    $sqlRentan = "SELECT * FROM siswa WHERE nis = '$inputBerbahaya'";
    $hasilRentan = $pdo->query($sqlRentan)->fetchAll();
    echo "=== HASIL VERSI RENTAN ===\n";
    echo "Input: $inputBerbahaya\n";
    echo "Jumlah baris bocor: " . count($hasilRentan) . "\n";
    foreach ($hasilRentan as $s) {
        echo "- {$s['nis']} | {$s['nama']} ({$s['nilai']})\n";
    }

    // 2. VERSI AMAN (PREPARED STATEMENT)
    $hasilAman = $repo->findByNis($inputBerbahaya);
    echo "\n=== HASIL VERSI AMAN (PDO) ===\n";
    echo "Input: $inputBerbahaya\n";
    echo "Hasil: " . ($hasilAman === null ? 'Tidak ditemukan (AMAN!)' : 'Ditemukan') . "\n";

} catch (PDOException $e) {
    echo 'Database error: ' . $e->getMessage();
}