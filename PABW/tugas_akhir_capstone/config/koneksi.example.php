
<?php
$host_akses = $_SERVER['HTTP_HOST'] ?? 'localhost';

if ($host_akses === 'localhost' || $host_akses === '127.0.0.1') {
    // Konfigurasi database XAMPP
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "ngumbara_majalengka";
    $port = 3307;
} else {
    // Konfigurasi database hosting
    $host = "HOST_DATABASE";
    $user = "USERNAME_DATABASE";
    $password = "PASSWORD_DATABASE";
    $database = "NAMA_DATABASE";
    $port = 3306;
}

$koneksi = mysqli_connect($host, $user, $password, $database, $port);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
