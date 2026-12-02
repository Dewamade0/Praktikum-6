<?php

function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(int|float $angka): string
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

function hargaSetelahDiskon(int|float $harga, int|float $diskon): int|float
{
    return $harga - ($harga * $diskon / 100);
}

// Diskon belanja: 10% jika total belanja minimal Rp 200.000
function diskonBelanja(int|float $total): int|float
{
    return $total >= 200000 ? $total * 0.10 : 0;
}


function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}


function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = ["pesan" => $pesan, "jenis" => $jenis];
}


function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}


function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}


function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}
