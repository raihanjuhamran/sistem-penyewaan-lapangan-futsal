
<?php
require_once "koneksi.php";

$totalLapangan = $db->query(
    "SELECT COUNT(*) FROM lapangan WHERE status = 'Aktif'"
)->fetchColumn();

$totalPelanggan = $db->query(
    "SELECT COUNT(*) FROM pelanggan"
)->fetchColumn();

$totalPenyewaan = $db->query(
    "SELECT COUNT(*) FROM penyewaan WHERE status_sewa <> 'Dibatalkan'"
)->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Penyewaan Futsal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <h1>Aplikasi Penyewaan Lapangan Futsal</h1>
    <p>Kelola lapangan, pelanggan, dan jadwal sewa</p>
</header>

<nav>
    <a href="index.php">Beranda</a>
    <a href="lapangan.php">Data Lapangan</a>
    <a href="pelanggan.php">Data Pelanggan</a>
    <a href="penyewaan.php">Penyewaan</a>
</nav>

<main>
    <h2>Dashboard</h2>
    <p>Jumlah Lapangan Aktif: <?= $totalLapangan ?></p>
    <p>Jumlah Pelanggan: <?= $totalPelanggan ?></p>
    <p>Jumlah Penyewaan: <?= $totalPenyewaan ?></p>
</main>
</body>
</html>
