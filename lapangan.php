
<?php
require_once "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"]);
    $jenis = trim($_POST["jenis"]);
    $harga = (float) $_POST["harga"];

    if ($nama === "" || $jenis === "" || $harga <= 0) {
        $pesan = "Isi data dengan benar dan harga harus lebih dari nol.";
    } else {
        $stmt = $db->prepare(
            "INSERT INTO lapangan (nama_lapangan, jenis, harga_per_jam)
             VALUES (?, ?, ?)"
        );
        $stmt->execute([$nama, $jenis, $harga]);
        $pesan = "Lapangan berhasil ditambahkan.";
    }
}

$data = $db->query(
    "SELECT * FROM lapangan ORDER BY id"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Lapangan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h1>Data Lapangan</h1></header>
<nav>
    <a href="index.php">Beranda</a>
    <a href="lapangan.php">Data Lapangan</a>
    <a href="pelanggan.php">Data Pelanggan</a>
    <a href="penyewaan.php">Penyewaan</a>
</nav>

<main>
    <p><?= htmlspecialchars($pesan) ?></p>
    <h2>Tambah Lapangan</h2>
    <form method="post">
        <label>Nama Lapangan</label>
        <input type="text" name="nama" required>

        <label>Jenis Lapangan</label>
        <select name="jenis" required>
            <option value="Vinyl">Vinyl</option>
            <option value="Rumput Sintetis">Rumput Sintetis</option>
            <option value="Premium">Premium</option>
        </select>

        <label>Harga per Jam (Rp)</label>
        <input type="number" name="harga" min="1" required>

        <button type="submit">Simpan Lapangan</button>
    </form>

    <h2>Daftar Lapangan</h2>
    <table>
        <tr>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Harga per Jam</th>
            <th>Status</th>
        </tr>
        <?php foreach ($data as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l["nama_lapangan"]) ?></td>
            <td><?= htmlspecialchars($l["jenis"]) ?></td>
            <td>Rp <?= number_format($l["harga_per_jam"], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($l["status"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
