
<?php
include("koneksi.php");

if (isset($_POST['daftar'])) {

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah = $_POST['sekolah_asal'];

    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Gagal menyiapkan query: " . mysqli_error($db));
    }

    mysqli_stmt_bind_param(
        $stmt, "sssss",
        $nama, $alamat, $jk, $agama, $sekolah
    );

    if (mysqli_stmt_execute($stmt)) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Pendaftaran Berhasil</title>
            <link rel="stylesheet" href="css/style.css">
        </head>
        <body>

            <div class="container success-container">

                <div class="success-icon">&#10003;</div>

                <h2>Pendaftaran Berhasil!</h2>

                <p class="success-message">
                    Terima kasih telah melakukan pendaftaran.
                    Data Anda berhasil disimpan.
                </p>

                <div class="data-box">
                    <h3>Detail Pendaftaran</h3>

                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($nama); ?></p>
                    <p><strong>Alamat:</strong> <?php echo htmlspecialchars($alamat); ?></p>
                    <p><strong>Jenis Kelamin:</strong> <?php echo htmlspecialchars($jk); ?></p>
                    <p><strong>Agama:</strong> <?php echo htmlspecialchars($agama); ?></p>
                    <p><strong>Sekolah Asal:</strong> <?php echo htmlspecialchars($sekolah); ?></p>
                </div>

                <a href="Form-daftar.php" class="back-button">
                    Kembali ke Formulir
                </a>

            </div>

        </body>
        </html>
        <?php
    } else {
        echo "Pendaftaran gagal: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);

} else {
    die("Akses dilarang...");
}
?>
