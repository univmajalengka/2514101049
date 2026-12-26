<?php
require_once "koneksi.php";

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM pemesanan
     ORDER BY id_pemesanan DESC"
);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesanan Wisata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">Wisata<span>Nusantara.</span></div>

    <nav>
        <a href="index.php">Beranda</a>
        <a href="pemesanan.php">Pemesanan</a>
        <a href="data_pesanan.php">Data Pesanan</a>
        <a href="index.php" class="btn-kembali">
            ← Kembali ke Beranda
        </a>
        <a href="pemesanan.php" class="btn-kembali">
            + Tambah Pemesanan
        </a>
    </nav>
</header>

<section class="form-section">

<div class="form-container" style="max-width:1200px;">

    <h2>Data Pemesanan Wisata Pantai Melasti</h2>
    <p>Daftar seluruh pesanan pelanggan.</p>

    <div style="overflow-x:auto;">

    <table border="1" cellpadding="10"
           cellspacing="0" width="100%">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pemesan</th>
                <th>Nomor HP</th>
                <th>Paket Wisata</th>
                <th>Harga Paket</th>
                <th>Hari</th>
                <th>Peserta</th>
                <th>Pelayanan Tambahan</th>
                <th>Total Tagihan</th>
                <th>Tanggal Pesan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no = 1;

        if (mysqli_num_rows($query) > 0):

            while ($data = mysqli_fetch_assoc($query)):

                $layanan = [];

                if ($data['penginapan']) {
                    $layanan[] = "Penginapan";
                }

                if ($data['transportasi']) {
                    $layanan[] = "Transportasi";
                }

                if ($data['makanan']) {
                    $layanan[] = "Makanan";
                }

                $daftar_layanan = !empty($layanan)
                    ? implode(", ", $layanan)
                    : "Tidak ada";

        ?>

            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <?= htmlspecialchars($data['nama_pemesan']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($data['nomor_hp']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($data['nama_paket']); ?>
                </td>

                <td>
                    Rp<?= number_format(
                        (float)$data['harga_paket'],
                        0, ',', '.'
                    ); ?>
                </td>

                <td>
                    <?= (int)$data['jumlah_hari']; ?>
                </td>

                <td>
                    <?= (int)$data['jumlah_peserta']; ?>
                </td>

                <td>
                    <?= htmlspecialchars($daftar_layanan); ?>
                </td>

                <td>
                    <strong>
                    Rp<?= number_format(
                        (float)$data['total_tagihan'],
                        0, ',', '.'
                    ); ?>
                    </strong>
                </td>

                <td>
                    <?= htmlspecialchars($data['tanggal_pesan']); ?>
                </td>

                <td>
                    <a class="btn-edit"
                       href="edit_pesanan.php?id=<?= (int)$data['id_pemesanan']; ?>">
                       Edit
                    </a>

                    <a class="btn-hapus"
                       href="hapus_pesanan.php?id=<?= (int)$data['id_pemesanan']; ?>"
                       onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                       Hapus
                    </a>
                </td>
            </tr>

        <?php
            endwhile;

        else:
        ?>

            <tr>
                <td colspan="11" align="center">
                    Belum ada data pemesanan.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>
    </table>

    </div>

</div>
</section>

</body>
</html>