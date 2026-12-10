<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$statement  = $pdo->query("SELECT id, tipe, merk FROM jenis ORDER BY tipe");
$daftarJenis = $statement->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tipe Console</title>
</head>
<body>
    <h1>Daftar Console</h1>

    <?php if (isset($_GET["sukses"])): ?>
        <p><b>Console berhasil ditambahkan.</b></p>
    <?php endif; ?>

    <p><a href="tambah.php">+ Tambah Console</a></p>

    <ul>
<?php foreach ($daftarJenis as $jenis): ?>
    <li><?= e($jenis["tipe"]) ?> oleh <?= e($jenis["merk"]) ?> — <a href="detail.php?id=<?= (int) $jenis["id"] ?>">Detail</a></li>
<?php endforeach; ?>
    </ul>

    <p>Total: <?= count($daftarJenis) ?> Jenis</p>
</body>
</html>
