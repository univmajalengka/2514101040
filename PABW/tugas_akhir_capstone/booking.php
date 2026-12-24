
<?php
include 'config/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM paket_wisata ORDER BY id_paket ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking | Ngumbara Majalengka</title>

    <link rel="stylesheet" href="assets/css/style.css?v=3">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f6f3eb;
        }

        /* NAVBAR */
        header.navbar nav {
            display: flex !important;
            align-items: center;
            gap: 10px !important;
        }

        header.navbar nav a {
            display: inline-block !important;
            padding: 11px 17px !important;
            border-radius: 8px !important;
            color: #26352b !important;
            background: transparent !important;
            text-decoration: none !important;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        header.navbar nav a:hover {
            background: #e5e8dc !important;
            transform: translateY(-2px);
        }

        header.navbar nav a.active {
            background: #26352b !important;
            color: white !important;
            box-shadow: 0 3px 8px rgba(38,53,43,0.15);
        }

        /* BOOKING SECTION */
        .booking-section {
            background: #f6f3eb;
            padding: 38px 8% 70px;
            min-height: 85vh;
        }

        .booking-heading {
            max-width: 750px;
            margin: 0 auto 28px;
        }

        .booking-heading .subheading {
            color: #71856f;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .booking-heading h1 {
            color: #26352b;
            font-size: 36px;
            line-height: 1.2;
            margin: 0 0 12px;
        }

        .booking-heading .description {
            color: #777;
            font-size: 15px;
            line-height: 1.7;
            margin: 0;
        }

        /* FORM */
        .booking-form {
            max-width: 750px;
            margin: auto;
            background: #fff;
            padding: 35px 38px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(38,53,43,0.08);
            border: 1px solid #eeeae1;
        }

        .form-title {
            color: #26352b;
            font-size: 20px;
            font-weight: 600;
            margin: 0 0 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eeeae1;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: #26352b;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group input[type="text"],
        .form-group input[type="tel"],
        .form-group input[type="number"],
        .form-group select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #d9dcd3;
            border-radius: 7px;
            background: #fdfdfb;
            color: #333;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #71856f;
            box-shadow: 0 0 0 3px rgba(113,133,111,0.12);
            background: white;
        }

        /* FASILITAS */
        .fasilitas {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .fasilitas label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            background: #f8f8f4;
            border: 1px solid #e8e9e1;
            border-radius: 7px;
            color: #444;
            font-size: 14px;
            font-weight: 400;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .fasilitas label:hover {
            background: #eef1e9;
            border-color: #aab7a4;
        }

        .fasilitas input {
            accent-color: #26352b;
            width: 16px;
            height: 16px;
            margin: 0;
        }

        .catatan {
            color: #888;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 10px;
        }

        /* BUTTON */
        .booking-button {
            width: 100%;
            padding: 15px;
            margin-top: 8px;
            background: #26352b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .booking-button:hover {
            background: #71856f;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(38,53,43,0.15);
        }

        @media (max-width: 768px) {
            .booking-section {
                padding: 30px 5% 50px;
            }

            .booking-heading h1 {
                font-size: 29px;
            }

            .booking-form {
                padding: 25px 20px;
            }

            header.navbar nav {
                flex-wrap: wrap;
            }
        }

        /* ANIMASI BOOKING */
        .booking-heading,
        .booking-form {
            opacity: 0;
            transform: translateY(25px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .booking-heading.show,
        .booking-form.show {
            opacity: 1;
            transform: translateY(0);
        }

        .booking-form {
            transition-delay: 0.15s;
        }

        .booking-form .form-title,
        .booking-form .form-group,
        .booking-button {
            opacity: 0;
            transform: translateY(15px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .booking-form.show .form-title,
        .booking-form.show .form-group,
        .booking-form.show .booking-button {
            opacity: 1;
            transform: translateY(0);
        }

        .booking-form.show .form-group:nth-of-type(1) {
            transition-delay: 0.2s;
        }

        .booking-form.show .form-group:nth-of-type(2) {
            transition-delay: 0.3s;
        }

        .booking-form.show .form-group:nth-of-type(3) {
            transition-delay: 0.4s;
        }

        .booking-form.show .form-group:nth-of-type(4) {
            transition-delay: 0.5s;
        }

        .booking-form.show .form-group:nth-of-type(5) {
            transition-delay: 0.6s;
        }

        .booking-form.show .form-group:nth-of-type(6) {
            transition-delay: 0.7s;
        }

        .booking-form.show .booking-button {
            transition-delay: 0.8s;
        }

    </style>
</head>

<body>

<header class="navbar">
    <div class="logo">
        NGUMBARA<span>MAJALENGKA</span>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="paket.php">Paket Wisata</a>
        <a href="booking.php" class="active">Booking</a>
        <a href="pesanan.php">Daftar Pemesanan</a>
    </nav>
</header>

<section class="booking-section">

    <div class="booking-heading">
        <p class="subheading">NGUMBARA MAJALENGKA</p>
        <h1>Formulir Pemesanan</h1>
        <p class="description">
            Rencanakan perjalananmu bersama Ngumbara Majalengka.
            Lengkapi informasi berikut untuk melakukan pemesanan paket wisata.
        </p>
    </div>

    <form action="proses_booking.php" method="POST" class="booking-form">

        <h2 class="form-title">Informasi Pemesanan</h2>

        <div class="form-group">
            <label>Nama Pemesan</label>
            <input type="text" name="nama_pemesan"
                   placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
            <label>Nomor HP</label>
            <input type="tel" name="no_hp"
                   placeholder="Contoh: 081234567890"
                   pattern="[0-9]{10,15}" required>
        </div>

        <div class="form-group">
            <label>Pilih Paket Wisata</label>
            <select name="id_paket" required>
                <option value="">-- Pilih Paket Wisata --</option>

                <?php while ($paket = mysqli_fetch_assoc($query)): ?>
                    <option value="<?php echo $paket['id_paket']; ?>">
                        <?php echo htmlspecialchars($paket['nama_paket']); ?>
                        - Rp <?php echo number_format($paket['harga'], 0, ',', '.'); ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <div class="form-group">
            <label>Durasi Perjalanan (Hari)</label>
            <input type="number" name="waktu_perjalanan"
                   min="1" value="1" required>
        </div>

        <div class="form-group">
            <label>Jumlah Peserta</label>
            <input type="number" name="jumlah_peserta"
                   min="1" value="1" required>
        </div>

        <div class="form-group">
            <label>Fasilitas Tambahan</label>

            <div class="fasilitas">
                <label>
                    <input type="checkbox" name="penginapan" value="1">
                    Penginapan (Rp1.000.000)
                </label>

                <label>
                    <input type="checkbox" name="transportasi" value="1">
                    Transportasi (Rp1.200.000)
                </label>

                <label>
                    <input type="checkbox" name="makanan" value="1">
                    Makanan (Rp500.000)
                </label>
            </div>

            <p class="catatan">
                Harga fasilitas akan diperhitungkan dalam total tagihan.
            </p>
        </div>

        <button type="submit" class="booking-button">
            Lanjutkan Pemesanan
        </button>

    </form>

</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const elements = document.querySelectorAll(
        ".booking-heading, .booking-form"
    );

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("show");
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });

    elements.forEach((element) => {
        observer.observe(element);
    });

});
</script>

</body>
</html>
