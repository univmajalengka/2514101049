<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_pesanan.php");
    exit;
}

// Ambil data dari form
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$nama = trim($_POST['nama_pemesan'] ?? '');
$nomor = trim($_POST['nomor_hp'] ?? '');
$paket = trim($_POST['nama_paket'] ?? '');

$hari = filter_var($_POST['jumlah_hari'] ?? null, FILTER_VALIDATE_INT);
$peserta = filter_var($_POST['jumlah_peserta'] ?? null, FILTER_VALIDATE_INT);

// Validasi data
if (
    !$id || $nama === '' || $nomor === '' || $paket === '' ||
    $hari === false || $hari === null || $hari < 1 ||
    $peserta === false || $peserta === null || $peserta < 1
) {
    die("Data tidak valid. Silakan periksa kembali.");
}

// Periksa apakah pesanan tersedia
$cek = mysqli_prepare(
    $koneksi,
    "SELECT id_pemesanan FROM pemesanan WHERE id_pemesanan = ?"
);
mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);

if (mysqli_stmt_get_result($cek)->num_rows === 0) {
    die("Pesanan tidak ditemukan.");
}
mysqli_stmt_close($cek);

// Ambil harga paket dari database
$cekPaket = mysqli_prepare(
    $koneksi,
    "SELECT harga_paket FROM paket_wisata WHERE nama_paket = ?"
);
mysqli_stmt_bind_param($cekPaket, "s", $paket);
mysqli_stmt_execute($cekPaket);

$resultPaket = mysqli_stmt_get_result($cekPaket);
$dataPaket = mysqli_fetch_assoc($resultPaket);
mysqli_stmt_close($cekPaket);

if (!$dataPaket) {
    die("Paket wisata tidak tersedia.");
}

$hargaPaket = (int)$dataPaket['harga_paket'];

// Hitung harga paket
if ($paket === "Keluarga") {
    // Satu paket keluarga berlaku untuk 4 orang
    $jumlahPaket = ceil($peserta / 4);
    $totalPaket = $jumlahPaket * $hargaPaket;
} else {
    $totalPaket = $hargaPaket * $peserta;
}

// Pelayanan tambahan
$penginapan = isset($_POST['penginapan']) ? 1 : 0;
$transportasi = isset($_POST['transportasi']) ? 1 : 0;
$makanan = isset($_POST['makanan']) ? 1 : 0;

// Harga layanan tambahan
$hargaLayanan = ($penginapan * 1000000)
              + ($transportasi * 1200000)
              + ($makanan * 500000);

// Total layanan berdasarkan hari dan peserta
$totalLayanan = $hargaLayanan * $hari * $peserta;

// Total keseluruhan
$total = $totalPaket + $totalLayanan;

// Update database
$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE pemesanan SET
        nama_pemesan = ?,
        nomor_hp = ?,
        nama_paket = ?,
        jumlah_hari = ?,
        jumlah_peserta = ?,
        penginapan = ?,
        transportasi = ?,
        makanan = ?,
        harga_paket = ?,
        total_tagihan = ?
     WHERE id_pemesanan = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "sssiiiiiiii",
    $nama,
    $nomor,
    $paket,
    $hari,
    $peserta,
    $penginapan,
    $transportasi,
    $makanan,
    $hargaPaket,
    $total,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data_pesanan.php?status=updated");
    exit;
}

die("Gagal memperbarui data: " . mysqli_error($koneksi));
?>