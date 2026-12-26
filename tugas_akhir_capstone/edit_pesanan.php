<?php
require_once "koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM pemesanan WHERE id_pemesanan = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    die("Data pesanan tidak ditemukan.");
}

$paket = mysqli_query(
    $koneksi,
    "SELECT nama_paket, harga_paket
     FROM paket_wisata ORDER BY id_paket ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<section class="form-section">
<div class="form-container">

    <h2>Edit Data Pesanan</h2>
    <p>Silakan ubah informasi pemesanan.</p>

    <form action="update_pesanan.php" method="POST">

        <input type="hidden" name="id"
            value="<?= (int)$data['id_pemesanan']; ?>">

        <label>Nama Pemesan</label>
        <input type="text" name="nama_pemesan"
            value="<?= htmlspecialchars($data['nama_pemesan']); ?>"
            required>

        <label>Nomor HP</label>
        <input type="tel" name="nomor_hp"
            value="<?= htmlspecialchars($data['nomor_hp']); ?>"
            required>

        <label>Paket Wisata</label>
        <select name="nama_paket" required>

            <?php while ($p = mysqli_fetch_assoc($paket)): ?>

                <option
                    value="<?= htmlspecialchars($p['nama_paket']); ?>"
                    <?= $data['nama_paket'] === $p['nama_paket'] ? 'selected' : ''; ?>>

                    <?= htmlspecialchars($p['nama_paket']); ?>
                    - Rp<?= number_format($p['harga_paket'], 0, ',', '.'); ?>

                </option>

            <?php endwhile; ?>

        </select>

        <label>Waktu Perjalanan (Hari)</label>
        <input type="number" name="jumlah_hari"
            min="1" value="<?= (int)$data['jumlah_hari']; ?>"
            required>

        <label>Jumlah Peserta</label>
        <input type="number" name="jumlah_peserta"
            min="1" value="<?= (int)$data['jumlah_peserta']; ?>"
            required>

        <h3>Pilihan Pelayanan</h3>

        <div class="pilihan">

            <label>
                <input type="checkbox" name="penginapan" value="1"
                    <?= $data['penginapan'] ? 'checked' : ''; ?>>
                Penginapan (Rp1.000.000)
            </label>

            <label>
                <input type="checkbox" name="transportasi" value="1"
                    <?= $data['transportasi'] ? 'checked' : ''; ?>>
                Transportasi (Rp1.200.000)
            </label>

            <label>
                <input type="checkbox" name="makanan" value="1"
                    <?= $data['makanan'] ? 'checked' : ''; ?>>
                Makanan (Rp500.000)
            </label>

        </div>

        <button type="submit" class="btn-submit">
            Simpan Perubahan
        </button>

        <a href="data_pesanan.php">
            Kembali ke Data Pesanan
        </a>

    </form>

</div>
</section>

</body>
</html>