<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$id = (int) ($_GET["id"] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Console</title>
</head>
<body>
    <h1>Detail Console</h1>
<?php
$statement = $pdo->prepare("SELECT * FROM jenis WHERE id = :id");
$statement->execute(["id" => $id]);
$jenis = $statement->fetch();

if ($jenis === false) {
    echo "Buku tidak ditemukan.";
} else {
?>
    <table border="1" cellpadding="6">
        <tr><th>ID</th><td><?= e((string) $jenis["id"]) ?></td></tr>
        <tr><th>Tipe</th><td><?= e($jenis["tipe"]) ?></td></tr>
        <tr><th>Merk</th><td><?= e($jenis["merk"]) ?></td></tr>
        <tr><th>Tahun</th><td><?= e((string) $jenis["tahun"]) ?></td></tr>
        <tr><th>Stok</th><td><?= e((string) $jenis["stok"]) ?></td></tr>
    </table>
<?php } ?>
    <p><a href="index.php">&larr; Kembali ke daftar</a></p>
</body>
</html>
