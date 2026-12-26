<?php
require_once "koneksi.php";

// Memeriksa ID pesanan
$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    die("ID pesanan tidak valid.");
}

// Memeriksa apakah pesanan tersedia
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id_pemesanan FROM pemesanan
     WHERE id_pemesanan = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    die("Data pesanan tidak ditemukan.");
}

mysqli_stmt_close($stmt);

// Menghapus data pesanan
$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM pemesanan
     WHERE id_pemesanan = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data_pesanan.php?status=deleted");
    exit;
}

die("Gagal menghapus pesanan: " . mysqli_error($koneksi));
?>