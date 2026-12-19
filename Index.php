<?php

require __DIR__ . '/vendor/autoload.php';

use App\Core\Database;
use App\Repositories\SiswaRepository;

$pesan = '';
$error = '';
$daftarSiswa = [];

try {
    $repo = new SiswaRepository(Database::connect());

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nis = trim($_POST['nis'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $nilai = (int) ($_POST['nilai'] ?? 0);

        if ($nis !== '' && $nama !== '') {
            $repo->save($nis, $nama, $nilai);
            $pesan = "Data siswa {$nama} berhasil ditambahkan.";
        } else {
            $error = 'NIS dan Nama wajib diisi.';
        }
    }

    if (isset($_GET['hapus'])) {
        $hapus = $repo->delete($_GET['hapus']);
        $pesan = $hapus > 0 ? 'Data berhasil dihapus.' : 'Data tidak ditemukan.';
    }

    $daftarSiswa = $repo->findAll();
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - PBO Pertemuan 11</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 720px; margin: 32px auto; padding: 0 16px; }
        .msg { padding: 10px; margin-bottom: 12px; border-radius: 4px; }
        .ok { background: #e6f4ea; color: #1e4620; }
        .err { background: #fce8e6; color: #8c1d18; }
        form { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
        input, button { padding: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h2>Daftar Siswa (PDO Repository)</h2>

    <?php if ($pesan): ?>
        <div class="msg ok"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="msg err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nis" placeholder="NIS" maxlength="10" required>
        <input type="text" name="nama" placeholder="Nama Siswa" required>
        <input type="number" name="nilai" placeholder="Nilai" min="0" max="100" required>
        <button type="submit">Tambah Data</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Nilai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarSiswa as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['nis']) ?></td>
                    <td><?= htmlspecialchars($s['nama']) ?></td>
                    <td><?= (int) $s['nilai'] ?></td>
                    <td>
                        <a href="?hapus=<?= urlencode($s['nis']) ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>