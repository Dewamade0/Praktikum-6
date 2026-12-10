<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tipe   = trim($_POST["tipe"] ?? "");          // 1. ambil
    $merk = trim($_POST["merk"] ?? "");
    $tahun   = trim($_POST["tahun"] ?? "");
    $stok    = trim($_POST["stok"] ?? "0");

    if ($tipe === "") {                           // 2. validasi
        $errors["tipe"] = "Tipe console wajib diisi.";
    }
    if ($merk === "") {
        $errors["merk"] = "Merk wajib diisi.";
    }
    if (!ctype_digit($tahun)) {
        $errors["tahun"] = "Tahun harus berupa angka.";
    }
    if (!ctype_digit($stok)) {
        $errors["stok"] = "Stok harus berupa angka.";
    }

    if (count($errors) === 0) {                    // 3. proses
        $statement = $pdo->prepare("INSERT INTO jenis (tipe, merk, tahun, stok) VALUES (:tipe, :merk, :tahun, :stok)");
        $statement->execute(["tipe" => $tipe, "merk" => $merk, "tahun" => $tahun, "stok" => $stok]);

        header("Location: index.php?sukses=1");    // PRG
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>
<body>
    <h1>Tambah Buku</h1>
    <form method="post">
        <p>Tipe<br><input type="text" name="tipe" value="<?= e($_POST["tipe"] ?? "") ?>">
            <span style="color:red"><?= e($errors["tipe"] ?? "") ?></span></p>
        <p>Merk<br><input type="text" name="merk" value="<?= e($_POST["merk"] ?? "") ?>">
            <span style="color:red"><?= e($errors["merk"] ?? "") ?></span></p>
        <p>Tahun<br><input type="text" name="tahun" value="<?= e($_POST["tahun"] ?? "") ?>">
            <span style="color:red"><?= e($errors["tahun"] ?? "") ?></span></p>
        <p>Stok<br><input type="text" name="stok" value="<?= e($_POST["stok"] ?? "0") ?>">
            <span style="color:red"><?= e($errors["stok"] ?? "") ?></span></p>
        <button type="submit">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>
