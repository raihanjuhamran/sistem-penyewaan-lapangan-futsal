
<?php
require_once "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"]);
    $noHp = trim($_POST["no_hp"]);
    $email = trim($_POST["email"]);

    if ($nama === "" || $noHp === "") {
        $pesan = "Nama dan nomor HP wajib diisi.";
    } elseif ($email !== "" &&
              !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
    } else {
        $stmt = $db->prepare(
            "INSERT INTO pelanggan (nama, no_hp, email)
             VALUES (?, ?, ?)"
        );
        $stmt->execute([$nama, $noHp, $email ?: null]);
        $pesan = "Pelanggan berhasil disimpan.";
    }
}

$data = $db->query(
    "SELECT * FROM pelanggan ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h1>Data Pelanggan</h1></header>
<nav>
    <a href="index.php">Beranda</a>
    <a href="lapangan.php">Data Lapangan</a>
    <a href="pelanggan.php">Data Pelanggan</a>
    <a href="penyewaan.php">Penyewaan</a>
</nav>

<main>
    <p><?= htmlspecialchars($pesan) ?></p>
    <h2>Tambah Pelanggan</h2>
    <form method="post">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama" required>

        <label>Nomor HP</label>
        <input type="text" name="no_hp" required>

        <label>Email (opsional)</label>
        <input type="email" name="email">

        <button type="submit">Simpan Pelanggan</button>
    </form>

    <h2>Daftar Pelanggan</h2>
    <table>
        <tr><th>Nama</th><th>Nomor HP</th><th>Email</th></tr>
        <?php foreach ($data as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p["nama"]) ?></td>
            <td><?= htmlspecialchars($p["no_hp"]) ?></td>
            <td><?= htmlspecialchars($p["email"] ?? "") ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
