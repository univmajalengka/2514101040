
<?php
include 'config/koneksi.php';

// Mengambil data dari form
$nama = trim($_POST['nama_pemesan'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$id_paket = (int) ($_POST['id_paket'] ?? 0);
$waktu = (int) ($_POST['waktu_perjalanan'] ?? 0);
$peserta = (int) ($_POST['jumlah_peserta'] ?? 0);

$penginapan = isset($_POST['penginapan']) ? 1 : 0;
$transportasi = isset($_POST['transportasi']) ? 1 : 0;
$makanan = isset($_POST['makanan']) ? 1 : 0;

// Validasi data
if (
    $nama === '' ||
    !preg_match('/^[0-9]{10,15}$/', $no_hp) ||
    $id_paket <= 0 ||
    $waktu <= 0 ||
    $peserta <= 0
) {
    die("Data pemesanan belum lengkap atau tidak valid.
    <a href='booking.php'>Kembali ke formulir</a>");
}

// Mengambil data paket sekaligus harga dari database
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id_paket, harga FROM paket_wisata WHERE id_paket = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_paket);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$paket = mysqli_fetch_assoc($hasil);

if (!$paket) {
    die("Paket wisata tidak ditemukan.
    <a href='booking.php'>Kembali</a>");
}

// Mengambil harga dasar paket
$harga_dasar = (int) $paket['harga'];

mysqli_stmt_close($stmt);

// Harga tambahan fasilitas per orang per hari
$biaya_penginapan = 150000;
$biaya_transportasi = 100000;
$biaya_makanan = 75000;

// Menghitung total fasilitas per hari
$total_fasilitas = 0;

if ($penginapan == 1) {
    $total_fasilitas += $biaya_penginapan;
}

if ($transportasi == 1) {
    $total_fasilitas += $biaya_transportasi;
}

if ($makanan == 1) {
    $total_fasilitas += $biaya_makanan;
}

// Harga paket per orang setelah fasilitas
$harga_paket = $harga_dasar + ($waktu * $total_fasilitas);

// Total tagihan seluruh peserta
$jumlah_tagihan = $harga_paket * $peserta;

// Menyimpan pesanan
$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO pemesanan
    (nama_pemesan, no_hp, waktu_perjalanan,
    jumlah_peserta, penginapan, transportasi,
    makanan, harga_paket, jumlah_tagihan, id_paket)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssiiiiiiii",
    $nama,
    $no_hp,
    $waktu,
    $peserta,
    $penginapan,
    $transportasi,
    $makanan,
    $harga_paket,
    $jumlah_tagihan,
    $id_paket
);

if (mysqli_stmt_execute($stmt)) {
    $id_pemesanan = mysqli_insert_id($koneksi);
} else {
    die("Pemesanan gagal disimpan: " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pemesanan Berhasil | Ngumbara Majalengka</title>

    <link rel="stylesheet" href="assets/css/style.css?v=5">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f6f3eb;
            color: #26352b;
        }

        /* HALAMAN BERHASIL */
        .success-section {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
        }

        .hasil-booking {
            width: 100%;
            max-width: 650px;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(38,53,43,0.10);

            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .hasil-booking.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* BAGIAN HEADER */
        .success-header {
            background: #26352b;
            color: white;
            text-align: center;
            padding: 40px 25px;
        }

        .success-icon {
            width: 75px;
            height: 75px;
            background: #e5e8dc;
            color: #26352b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;

            animation: popIn 0.7s ease both;
        }

        .success-icon svg {
            width: 38px;
            height: 38px;
            stroke-dasharray: 40;
            stroke-dashoffset: 40;
            animation: drawCheck 0.8s ease 0.4s forwards;
        }

        @keyframes popIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            70% {
                transform: scale(1.15);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes drawCheck {
            to {
                stroke-dashoffset: 0;
            }
        }

        .success-header h1 {
            font-size: 27px;
            margin: 0 0 12px;
        }

        .success-header p {
            color: #d5dfd2;
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        /* DETAIL PESANAN */
        .booking-detail {
            padding: 30px;
        }

        .booking-detail h3 {
            font-size: 18px;
            margin: 0 0 22px;
        }

        .booking-id {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f2f4ed;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 22px;
        }

        .booking-id span {
            color: #71856f;
            font-size: 13px;
        }

        .booking-id strong {
            color: #26352b;
            font-size: 15px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item {
            border-bottom: 1px solid #eeeae1;
            padding-bottom: 13px;
        }

        .detail-item span {
            display: block;
            color: #888;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .detail-item strong {
            font-size: 14px;
            color: #26352b;
        }

        /* TOTAL */
        .total-box {
            margin-top: 25px;
            padding: 22px;
            background: #26352b;
            color: white;
            border-radius: 10px;
        }

        .total-box span {
            color: #d5dfd2;
            font-size: 13px;
        }

        .total-box h2 {
            font-size: 25px;
            margin: 10px 0 0;
            color: #ffffff;
        }

        .total-box small {
            display: block;
            color: #d5dfd2;
            margin-top: 8px;
        }

        /* TOMBOL */
        .booking-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .booking-actions a {
            flex: 1;
            text-align: center;
            padding: 13px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-paket {
            background: #26352b;
            color: white;
        }

        .btn-pesanan {
            background: #e5e8dc;
            color: #26352b;
        }

        .btn-paket:hover {
            background: #71856f;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(38,53,43,0.15);
        }

        .btn-pesanan:hover {
            background: #d5dccd;
            transform: translateY(-3px);
        }

        .footer-note {
            text-align: center;
            font-size: 12px;
            color: #999;
            margin-top: 25px;
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media (max-width: 500px) {
            .booking-detail {
                padding: 22px;
            }

            .success-header h1 {
                font-size: 23px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .booking-actions {
                flex-direction: column;
            }

            .total-box h2 {
                font-size: 22px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hasil-booking,
            .success-icon,
            .success-icon svg {
                animation: none;
                transition: none;
            }

            .hasil-booking {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

<section class="success-section">

    <div class="hasil-booking" id="hasilBooking">

        <!-- HEADER BERHASIL -->
        <div class="success-header">

            <div class="success-icon">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m5 12 5 5L20 7"/>
                </svg>
            </div>

            <h1>Pemesanan Berhasil!</h1>

            <p>
                Terima kasih telah mempercayakan perjalananmu
                bersama Ngumbara Majalengka.
                Sampai bertemu di perjalanan!
            </p>

        </div>

        <!-- DETAIL PESANAN -->
        <div class="booking-detail">

            <h3>Ringkasan Pemesanan</h3>

            <div class="booking-id">
                <span>ID Pemesanan</span>
                <strong>#<?= $id_pemesanan; ?></strong>
            </div>

            <div class="detail-grid">

                <div class="detail-item">
                    <span>Nama Pemesan</span>
                    <strong><?= htmlspecialchars($nama); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Nomor HP</span>
                    <strong><?= htmlspecialchars($no_hp); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Durasi Perjalanan</span>
                    <strong><?= $waktu; ?> Hari</strong>
                </div>

                <div class="detail-item">
                    <span>Jumlah Peserta</span>
                    <strong><?= $peserta; ?> Orang</strong>
                </div>

                <div class="detail-item">
                    <span>Penginapan</span>
                    <strong><?= $penginapan ? 'Ya' : 'Tidak'; ?></strong>
                </div>

                <div class="detail-item">
                    <span>Transportasi</span>
                    <strong><?= $transportasi ? 'Ya' : 'Tidak'; ?></strong>
                </div>

                <div class="detail-item">
                    <span>Makanan</span>
                    <strong><?= $makanan ? 'Ya' : 'Tidak'; ?></strong>
                </div>

            </div>

            <!-- TOTAL TAGIHAN -->
            <div class="total-box">

                <span>Total Tagihan Pemesanan</span>

                <h2>
                    Rp<?= number_format($jumlah_tagihan, 0, ',', '.'); ?>
                </h2>

                <small>
                    Harga fasilitas:
                    Rp<?= number_format($harga_paket, 0, ',', '.'); ?>
                </small>

            </div>

            <!-- TOMBOL -->
            <div class="booking-actions">

                <a href="pesanan.php" class="btn-pesanan">
                    Lihat Pemesanan
                </a>

                <a href="paket.php" class="btn-paket">
                    Jelajahi Paket Wisata
                </a>

            </div>

            <p class="footer-note">
                NGUMBARA MAJALENGKA<br>
                Jelajahi, Rasakan, Abadikan.
            </p>

        </div>

    </div>

</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const hasilBooking = document.getElementById("hasilBooking");

    setTimeout(function () {
        hasilBooking.classList.add("show");
    }, 100);

});
</script>

</body>
</html>
