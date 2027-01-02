<?php
session_start();

// wajib login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$jenis = $_GET['jenis'] ?? 'PS4';

if (!in_array($jenis, ['PS4', 'PS5'])) {
    $jenis = 'PS4';
}

$harga = ($jenis == 'PS4') ? 10000 : 15000;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $durasi = (int) $_POST['durasi'];
    $total = $harga * $durasi;

    // simpan pesanan ke MySQL
    try {
        $db = new mysqli("localhost", "root", "", "playzone");
        $stmt = $db->prepare("INSERT INTO pesanan (nama, jenis, durasi, total) VALUES (?, ?, ?, ?)");
        $namaAsli = $_POST['nama'];
        $stmt->bind_param("ssii", $namaAsli, $jenis, $durasi, $total);
        $stmt->execute();
        $pesan = "Pesanan berhasil disimpan.";
    } catch (mysqli_sql_exception $e) {
        $pesan = "Pesanan belum tersimpan. Periksa MySQL dan database playzone.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Playzone</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="pemesanan">
    <h2>Pemesanan Playzone</h2>

    <p>Jenis PlayStation: <b><?php echo $jenis; ?></b></p>
    <p>Harga per jam: <b>Rp<?php echo number_format($harga, 0, ',', '.'); ?></b></p>

    <form method="POST">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama" required>

        <label>Jenis PlayStation</label>
        <select name="jenis" onchange="location.href='pemesanan.php?jenis='+this.value">
            <option value="PS4" <?php if($jenis == 'PS4') echo 'selected'; ?>>PS4</option>
            <option value="PS5" <?php if($jenis == 'PS5') echo 'selected'; ?>>PS5</option>
        </select>

        <label>Durasi Bermain (Jam)</label>
        <input type="number" name="durasi" min="1" required>

        <button type="submit">Pesan Sekarang</button>
    </form>

    <?php if (isset($total)) : ?>
        <div class="hasil">
            <h3>Detail Pemesanan</h3>
            <p><?php echo $pesan; ?></p>
            <p>Nama: <?php echo $nama; ?></p>
            <p>Jenis: <?php echo $jenis; ?></p>
            <p>Durasi: <?php echo $durasi; ?> Jam</p>
            <p>Total Bayar:
                <b>Rp<?php echo number_format($total, 0, ',', '.'); ?></b>
            </p>
        </div>
    <?php endif; ?>

    <p><a href="index.html">Kembali ke Beranda</a></p>
</div>

<script>
const form = document.querySelector(".pemesanan form");

["nama", "durasi"].forEach(function (field) {
    const input = form.elements[field];

    // isi kembali setelah halaman reload (misalnya saat ganti PS4/PS5)
    input.value = localStorage.getItem(field) || "";

    // simpan setiap kali diketik
    input.addEventListener("input", function () {
        localStorage.setItem(field, input.value);
    });
});

// hapus data tersimpan setelah pesanan dikirim
form.addEventListener("submit", function () {
    localStorage.removeItem("nama");
    localStorage.removeItem("durasi");
});
</script>

</body>
</html>
```