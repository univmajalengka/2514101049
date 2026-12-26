<?php
require_once "koneksi.php";

// Mengambil daftar paket dari database
$daftar = mysqli_query(
    $koneksi,
    "SELECT * FROM paket_wisata ORDER BY id_paket ASC"
);

$paket_terpilih = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Wisata Pantai Melasti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">Wisata<span>Nusantara.</span></div>

    <nav>
        <a href="index.php">Beranda</a>
        <a href="index.php#paket">Paket Wisata</a>
        <a href="pemesanan.php">Pemesanan</a>
        <a href="data_pesanan.php">Data Pesanan</a>
        <a href="index.php" class="btn-kembali">
            ← Kembali ke Beranda
        </a>
    </nav>
</header>

<section class="form-section">
<div class="form-container">

    <h2>Form Pemesanan Wisata</h2>
    <p>Silakan lengkapi data perjalanan Anda.</p>

    <form action="proses_simpan.php" method="POST">

        <label>Nama Pemesan</label>
        <input type="text" name="nama_pemesan"
            placeholder="Masukkan nama lengkap" required>

        <label>Nomor HP</label>
        <input type="tel" name="nomor_hp"
            placeholder="Masukkan nomor HP" required>

        <label>Paket Wisata</label>
        <select name="nama_paket" id="nama_paket" required>
            <option value="">-- Pilih Paket Wisata --</option>

            <?php while ($item = mysqli_fetch_assoc($daftar)): ?>

            <option
                value="<?php echo htmlspecialchars($item['nama_paket']); ?>"
                data-harga="<?php echo (int)$item['harga_paket']; ?>"
                <?php echo ($paket_terpilih == $item['id_paket']) ? 'selected' : ''; ?>
            >
                <?php echo htmlspecialchars($item['nama_paket']); ?>
                - Rp<?php echo number_format($item['harga_paket'], 0, ',', '.'); ?>
            </option>

            <?php endwhile; ?>
        </select>

        <label>Waktu Perjalanan (Hari)</label>
        <input type="number" name="jumlah_hari"
            id="jumlah_hari" min="1" value="1" required>

        <label>Jumlah Peserta</label>
        <input type="number" name="jumlah_peserta"
            id="jumlah_peserta" min="1" value="1" required>

        <h3>Pilih Pelayanan Tambahan</h3>

        <div class="pilihan">

            <label>
                <input type="checkbox" name="penginapan"
                    value="1" class="layanan">
                Penginapan (Rp1.000.000)
            </label>

            <label>
                <input type="checkbox" name="transportasi"
                    value="1" class="layanan">
                Transportasi (Rp1.200.000)
            </label>

            <label>
                <input type="checkbox" name="makanan"
                    value="1" class="layanan">
                Makanan (Rp500.000)
            </label>

        </div>

        <label>Harga Paket</label>
        <input type="text" id="harga_tampil"
            value="Rp0" readonly>

        <label>Jumlah Tagihan</label>
        <input type="text" id="tagihan_tampil"
            value="Rp0" readonly>

        <input type="hidden" name="harga_paket"
            id="harga_paket" value="0">

        <input type="hidden" name="total_tagihan"
            id="total_tagihan" value="0">

        <button type="submit" class="btn-submit">
            Pesan Sekarang
        </button>

    </form>

</div>
</section>

<script src="script.js"></script>
</body>
</html>