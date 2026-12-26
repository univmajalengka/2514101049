<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: pemesanan.php");
    exit;
}

// Mengambil data formulir
$nama = trim($_POST['nama_pemesan'] ?? '');
$nomor = trim($_POST['nomor_hp'] ?? '');
$nama_paket = trim($_POST['nama_paket'] ?? '');

$hari = filter_var($_POST['jumlah_hari'] ?? null, FILTER_VALIDATE_INT);
$peserta = filter_var($_POST['jumlah_peserta'] ?? null, FILTER_VALIDATE_INT);

// Validasi
if (
    $nama === '' ||
    $nomor === '' ||
    $nama_paket === '' ||
    $hari === false || $hari === null || $hari < 1 ||
    $peserta === false || $peserta === null || $peserta < 1
) {
    die("Data pemesanan tidak valid. Silakan periksa kembali formulir.");
}

// Mengambil harga asli dari database
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT harga_paket FROM paket_wisata
     WHERE nama_paket = ?"
);

mysqli_stmt_bind_param($stmt, "s", $nama_paket);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data_paket = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if (!$data_paket) {
    die("Paket wisata tidak ditemukan.");
}

$harga = (int)$data_paket['harga_paket'];

if ($harga <= 0) {
    die("Harga paket belum tersedia.");
}

// Menghitung total harga paket
if ($nama_paket === "Keluarga") {
    $jumlah_paket = (int)ceil($peserta / 4);
    $total_paket = $jumlah_paket * $harga;
} else {
    $total_paket = $peserta * $harga;
}

// Mengambil pilihan pelayanan
$penginapan = isset($_POST['penginapan']) ? 1 : 0;
$transportasi = isset($_POST['transportasi']) ? 1 : 0;
$makanan = isset($_POST['makanan']) ? 1 : 0;

// Menghitung biaya pelayanan
$biaya_layanan = 0;

if ($penginapan) {
    $biaya_layanan += 1000000;
}

if ($transportasi) {
    $biaya_layanan += 1200000;
}

if ($makanan) {
    $biaya_layanan += 500000;
}

$total_layanan = $biaya_layanan * $hari * $peserta;

// Total keseluruhan
$total = $total_paket + $total_layanan;

// Menyimpan pesanan
$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO pemesanan
    (nama_pemesan, nomor_hp, nama_paket,
    jumlah_hari, jumlah_peserta,
    penginapan, transportasi, makanan,
    harga_paket, total_tagihan)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "sssiiiiiii",
    $nama,
    $nomor,
    $nama_paket,
    $hari,
    $peserta,
    $penginapan,
    $transportasi,
    $makanan,
    $harga,
    $total
);

if (mysqli_stmt_execute($stmt)) {

    echo "
    <!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Pemesanan Berhasil</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <section class='form-section'>
            <div class='form-container'>
                <h2 style='color:green;'>Pemesanan Berhasil!</h2>
                <p>Terima kasih, data pemesanan Anda berhasil disimpan.</p>
                <p>Paket: " . htmlspecialchars($nama_paket) . "</p>
                <p>Total Tagihan: Rp" . number_format($total, 0, ',', '.') . "</p>
                <a href='index.php' class='btn'>Kembali ke Beranda</a>
                <a href='data_pesanan.php' class='btn'>Lihat Data Pesanan</a>
            </div>
        </section>
    </body>
    </html>
    ";

} else {
    die("Gagal menyimpan pemesanan: " . mysqli_error($koneksi));
}

mysqli_stmt_close($stmt);
?>