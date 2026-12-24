<?php
include 'config/koneksi.php';

// Mengambil ID pemesanan dari URL
$id = (int) ($_GET['id'] ?? 0);

// Validasi ID
if ($id <= 0) {
    die("ID pemesanan tidak valid.");
}

// Menghapus data berdasarkan ID
$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM pemesanan WHERE id_pemesanan = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        header("Location: pesanan.php");
        exit;
    } else {
        mysqli_stmt_close($stmt);
        die("Data pemesanan tidak ditemukan.");
    }

} else {
    mysqli_stmt_close($stmt);
    die("Gagal menghapus data pemesanan.");
}
?>