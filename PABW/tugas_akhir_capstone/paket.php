
<?php
include 'config/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM paket_wisata ORDER BY id_paket ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Wisata | Ngumbara Majalengka</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .paket-section {
            padding: 30px 8% 70px;
            background: #f6f3eb;
            min-height: 80vh;
        }

        /* Judul halaman */
        .paket-heading {
            margin-bottom: 28px;
        }

        .paket-heading p:first-child {
            color: #71856f;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .paket-heading h1 {
            color: #26352b;
            font-size: 36px;
            line-height: 1.2;
            margin: 0 0 12px;
            letter-spacing: -0.5px;
        }

        .paket-heading p:last-child {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin: 0;
        }

        /* Susunan kartu */
        .paket-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
            align-items: stretch;
        }

        /* Kartu paket */
        .paket-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .paket-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        }

        /* Gambar */
        .paket-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        /* Informasi paket */
        .paket-info {
            padding: 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .paket-info h2 {
            color: #26352b;
            font-size: 22px;
            line-height: 1.3;
            margin: 0 0 12px;
        }

        .paket-info p {
            color: #666;
            font-size: 15px;
            line-height: 1.7;
            margin: 0 0 10px;
        }

        .paket-harga {
            color: #71856f;
            font-size: 21px;
            font-weight: bold;
            margin-top: auto;
            padding-top: 15px;
        }

        /* Tombol video */
        .paket-info a {
            display: inline-block;
            align-self: flex-start;
            margin-top: 12px;
            padding: 11px 17px;
            background: #26352b;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            transition: background 0.3s ease;
        }

        .paket-info a:hover {
            background: #71856f;
        }

        /* Tablet */
        @media (max-width: 992px) {
            .paket-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* HP */
        @media (max-width: 600px) {
            .paket-section {
                padding: 25px 5% 50px;
            }

            .paket-heading h1 {
                font-size: 29px;
            }

            .paket-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .paket-card img {
                height: 210px;
            }
}
        
/* Perbaikan tampilan navbar */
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
    box-shadow: 0 3px 8px rgba(38, 53, 43, 0.15);
}


/* ANIMASI KARTU PAKET WISATA */
.paket-card {
    opacity: 0;
    transform: translateY(25px);
    transition:
        opacity 0.7s ease,
        transform 0.7s ease,
        box-shadow 0.3s ease;
}

.paket-card.show-card {
    opacity: 1;
    transform: translateY(0);
}

.paket-card:nth-child(2) {
    transition-delay: 0.15s;
}

.paket-card:nth-child(3) {
    transition-delay: 0.3s;
}

.reveal-text {
    opacity: 0;
    transform: translateY(15px);
    transition: opacity 0.7s ease, transform 0.7s ease;
}

.reveal-text.show-text {
    opacity: 1;
    transform: translateY(0);
}

/* TOMBOL BOOKING */
.paket-info .btn-booking {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 12px 17px;
    margin-top: 18px;
    background: #26352b;
    color: #fff;
    border: 1px solid #26352b;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.paket-info .btn-booking:hover {
    background: #71856f;
    border-color: #71856f;
    transform: translateY(-2px);
}

/* TOMBOL YOUTUBE */
.paket-info .btn-video {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 11px 17px;
    margin-top: 10px;
    background: #e9ede4;
    color: #26352b;
    border: 1px solid #e1e6d9;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.paket-info .btn-video:hover {
    background: #26352b;
    color: #fff;
    border-color: #26352b;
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
            <a href="paket.php" class="active">Paket Wisata</a>
            <a href="booking.php">Booking</a>
            <a href="pesanan.php">Daftar Pemesanan</a>
        </nav>
</header>

<section class="paket-section">

    <div class="paket-heading reveal-text">
        <p>NGUMBARA MAJALENGKA</p>
        <h1>Pilihan Paket Wisata</h1>
        <p>Temukan pengalaman perjalanan terbaik
        untuk menjelajahi keindahan Majalengka.</p>
    </div>

    <div class="paket-container">

        <?php if (mysqli_num_rows($query) > 0): ?>

            <?php while ($paket = mysqli_fetch_assoc($query)): ?>

                <div class="paket-card">

                    <img
                        src="assets/images/<?php echo htmlspecialchars($paket['gambar']); ?>"
                        alt="<?php echo htmlspecialchars($paket['nama_paket']); ?>"
                    >

                    <div class="paket-info">

                        <h2>
                            <?php echo htmlspecialchars($paket['nama_paket']); ?>
                        </h2>

                        <p>
                            <?php echo htmlspecialchars($paket['deskripsi']); ?>
                        </p>

                        <p>
                            Durasi:
                            <?php echo (int)$paket['durasi']; ?> hari
                        </p>

                        <div class="paket-harga">
                            Rp <?php echo number_format($paket['harga'], 0, ',', '.'); ?>
                        </div>

                        <!-- Tombol Booking -->
                    <a href="booking.php" class="btn-booking">
                        Pesan Paket 
                    </a>

                    <!-- Tombol YouTube -->
                    <?php if (!empty($paket['link_youtube'])): ?>
                        <a href="<?php echo htmlspecialchars($paket['link_youtube']); ?>"
                        target="_blank" rel="noopener noreferrer"
                        class="btn-video">
                            ▶ Tonton Video
                        </a>
                    <?php endif; ?>

                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>Belum ada paket wisata tersedia.</p>

        <?php endif; ?>

    </div>

</section>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const elements = document.querySelectorAll(
        ".paket-card, .reveal-text"
    );

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add(
                    entry.target.classList.contains("paket-card")
                        ? "show-card"
                        : "show-text"
                );

                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15
    });

    elements.forEach((element) => {
        observer.observe(element);
    });

});
</script>
</body>
</html>