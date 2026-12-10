
<?php
require_once "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pelangganId = (int) $_POST["pelanggan_id"];
    $lapanganId = (int) $_POST["lapangan_id"];
    $tanggal = $_POST["tanggal"];
    $jam = $_POST["jam_mulai"];
    $durasi = (int) $_POST["durasi"];

    try {
        if ($pelangganId <= 0 || $lapanganId <= 0 ||
            $tanggal < date("Y-m-d") ||
            $durasi < 1 || $durasi > 12) {
            throw new InvalidArgumentException(
                "Periksa pelanggan, lapangan, tanggal, dan durasi."
            );
        }

        $stmt = $db->prepare(
            "SELECT harga_per_jam FROM lapangan
             WHERE id = ? AND status = 'Aktif'"
        );
        $stmt->execute([$lapanganId]);
        $harga = $stmt->fetchColumn();

        if ($harga === false) {
            throw new InvalidArgumentException(
                "Lapangan tidak ditemukan atau tidak aktif."
            );
        }

        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM penyewaan
             WHERE lapangan_id = ?
             AND tanggal = ?
             AND status_sewa <> 'Dibatalkan'
             AND jam_mulai < ADDTIME(?, SEC_TO_TIME(? * 3600))
             AND ADDTIME(jam_mulai, SEC_TO_TIME(durasi * 3600)) > ?"
        );
        $stmt->execute([
            $lapanganId, $tanggal, $jam, $durasi, $jam
        ]);

        if ($stmt->fetchColumn() > 0) {
            throw new InvalidArgumentException(
                "Jadwal bertabrakan. Pilih jam lain."
            );
        }

        $total = $harga * $durasi;

        $stmt = $db->prepare(
            "INSERT INTO penyewaan
             (pelanggan_id, lapangan_id, tanggal, jam_mulai,
              durasi, harga_total)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $pelangganId, $lapanganId, $tanggal,
            $jam, $durasi, $total
        ]);

        $pesan = "Penyewaan berhasil. Total biaya: Rp " .
                 number_format($total, 0, ',', '.');
    } catch (InvalidArgumentException $e) {
        $pesan = $e->getMessage();
    } catch (PDOException $e) {
        $pesan = "Penyewaan gagal disimpan. Periksa kembali data.";
    }
}

$pelanggan = $db->query(
    "SELECT id, nama FROM pelanggan ORDER BY nama"
)->fetchAll(PDO::FETCH_ASSOC);

$lapangan = $db->query(
    "SELECT id, nama_lapangan, harga_per_jam
     FROM lapangan WHERE status = 'Aktif' ORDER BY nama_lapangan"
)->fetchAll(PDO::FETCH_ASSOC);

$data = $db->query(
    "SELECT s.*, p.nama, l.nama_lapangan
     FROM penyewaan s
     JOIN pelanggan p ON s.pelanggan_id = p.id
     JOIN lapangan l ON s.lapangan_id = l.id
     ORDER BY s.tanggal DESC, s.jam_mulai DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penyewaan Lapangan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h1>Penyewaan Lapangan</h1></header>
<nav>
    <a href="index.php">Beranda</a>
    <a href="lapangan.php">Data Lapangan</a>
    <a href="pelanggan.php">Data Pelanggan</a>
    <a href="penyewaan.php">Penyewaan</a>
</nav>

<main>
    <p><?= htmlspecialchars($pesan) ?></p>
    <h2>Form Penyewaan</h2>
    <form method="post">
        <label>Pelanggan</label>
        <select name="pelanggan_id" required>
            <option value="">Pilih Pelanggan</option>
            <?php foreach ($pelanggan as $p): ?>
            <option value="<?= $p["id"] ?>">
                <?= htmlspecialchars($p["nama"]) ?>
            </option>
            <?php endforeach; ?>
        </select>

        <label>Lapangan</label>
        <select name="lapangan_id" required>
            <option value="">Pilih Lapangan</option>
            <?php foreach ($lapangan as $l): ?>
            <option value="<?= $l["id"] ?>">
                <?= htmlspecialchars($l["nama_lapangan"]) ?>
                - Rp <?= number_format($l["harga_per_jam"], 0, ',', '.') ?>/jam
            </option>
            <?php endforeach; ?>
        </select>

        <label>Tanggal Sewa</label>
        <input type="date" name="tanggal"
               min="<?= date('Y-m-d') ?>" required>

        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai" required>

        <label>Durasi (jam)</label>
        <input type="number" name="durasi"
               min="1" max="12" required>

        <button type="submit">Simpan Penyewaan</button>
    </form>

    <h2>Riwayat Penyewaan</h2>
    <table>
        <tr>
            <th>Pelanggan</th><th>Lapangan</th><th>Tanggal</th>
            <th>Jam</th><th>Durasi</th><th>Total</th><th>Status</th>
        </tr>
        <?php foreach ($data as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s["nama"]) ?></td>
            <td><?= htmlspecialchars($s["nama_lapangan"]) ?></td>
            <td><?= htmlspecialchars($s["tanggal"]) ?></td>
            <td><?= htmlspecialchars(substr($s["jam_mulai"], 0, 5)) ?></td>
            <td><?= (int) $s["durasi"] ?> jam</td>
            <td>Rp <?= number_format($s["harga_total"], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($s["status_sewa"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
