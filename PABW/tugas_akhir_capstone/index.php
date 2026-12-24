<?php
$judul = "Ngumbara Majalengka";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $judul; ?></title>

    <link rel="stylesheet" href="assets/css/style.css?v=4">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">
            NGUMBARA<span>MAJALENGKA</span>
        </div>

        <nav>
            <a href="index.php" class="active">Home</a>
            <a href="paket.php">Paket Wisata</a>
            <a href="booking.php">Booking</a>
            <a href="pesanan.php">Daftar Pemesanan</a>
        </nav>
    </header>

<!-- HERO -->
<section class="hero">

    <div class="hero-slideshow">

        <img src="assets/images/cidewata.jpeg"
             class="hero-slide active"
             alt="Majalengka">
        
        <img src="assets/images/pamoroan.jpeg"
             class="hero-slide"
             alt="Majalengka">

        <img src="assets/images/situmpuk.jpeg"
             class="hero-slide"
             alt="Majalengka">

        <img src="assets/images/benda.jpeg"
             class="hero-slide"
             alt="Majalengka">

        <img src="assets/images/bantaragung.jpeg"
             class="hero-slide"
             alt="Majalengka">

        <img src="assets/images/khayangan.jpeg"
             class="hero-slide"
             alt="Majalengka">

        <img src="assets/images/situ_cikuda.jpeg"
             class="hero-slide"
             alt="Majalengka">

        <img src="assets/images/ciborete.jpeg"
             class="hero-slide"
             alt="Majalengka">

        <img src="assets/images/ibun_pelangi.jpeg"
             class="hero-slide"
             alt="Majalengka">

        <img src="assets/images/cipeundeuy.jpeg"
             class="hero-slide"
             alt="Majalengka">

    </div>

    <div class="hero-overlay"></div>

    <div class="hero-content reveal-item">

        <p class="small-title">EXPLORE MAJALENGKA</p>

        <h1>
            Jelajahi,<br>
            Rasakan,<br>
            Abadikan.
        </h1>

        <p>
            Temukan keindahan alam dan pengalaman perjalanan
            yang tak terlupakan di Majalengka.
        </p>

        <a href="#destinasi" class="btn">
            Jelajahi Sekarang
        </a>

    </div>

</section>

    <!-- INTRO -->
    <section class="intro">
         <div class="reveal-item">
        <p class="section-label">NGUMBARA MAJALENGKA</p>

        <h2>
            Temukan cerita<br>
            di setiap perjalanan.
        </h2>

        <p class="intro-text">
            Majalengka menyimpan berbagai keindahan alam yang menarik
            untuk dijelajahi. Mulai dari pegunungan, air terjun,
            hingga panorama persawahan yang memanjakan mata.
        </p>
        </div>
    </section>


    <!-- DESTINASI -->
<section class="destinasi" id="destinasi">
     <div class="reveal-item">
    <div class="section-heading">
        <div>
            <p class="section-label">DESTINASI</p>
            <h2>Jelajahi Majalengka</h2>
        </div>

        <div class="destination-navigation">
            <button id="destination-prev">←</button>
            <button id="destination-next">→</button>
        </div>

    </div>


     <div class="destination-slider-wrapper">
        <div class="destination-slider">

        <!-- DESTINASI 01 -->
        <div class="destination-card">

            <div class="destination-image">
                <img src="assets/images/cidewata.jpeg" alt="Cidewata">
                <span>01</span>
            </div>

            <div class="destination-info">
                <h3>Cidewata</h3>
                <p>
                    Menikmati panorama perbukitan yang asri dengan suasana sejuk dan pemandangan alam yang menenangkan.
                </p>
                <div class="destination-location">
                    <span>📍 Jl. Sadarehe, Payung, Kec. Rajagaluh, Kabupaten Majalengka, Jawa Barat 45472</span>
                    <a href="https://maps.app.goo.gl/XKzVtvFrNVV89a8r6" target="_blank">
                        Lihat lokasi di Maps →
                    </a>
                </div>
            </div>

        </div>


        <!-- DESTINASI 02 -->
        <div class="destination-card">

            <div class="destination-image">
                <img src="assets/images/situmpuk.jpeg" alt="Situmpuk Hill">
                <span>02</span>
            </div>

            <div class="destination-info">
                <h3>Situmpuk Hill</h3>
                <p>
                    Menikmati panorama perbukitan hijau dengan udara sejuk dan pemandangan alam yang luas.
                </p>
                    <div class="destination-location">
            <span>📍 Blok Jl. Malarhayu, RT.002/RW.11, Bantaragung, Kec. Sindangwangi, Kabupaten Majalengka, Jawa Barat 45474</span>
            <a href="https://maps.app.goo.gl/KoneNYRDWJJyX7aM8" target="_blank">
                Lihat lokasi di Maps →
            </a>
        </div>
            </div>

        </div>


        <!-- DESTINASI 03 -->
        <div class="destination-card">

            <div class="destination-image">
                <img src="assets/images/situ_cikuda.jpeg" alt="Situ Cikuda">
                <span>03</span>
            </div>

            <div class="destination-info">
                <h3>Situ Cikuda</h3>
                <p>
                    Menikmati ketenangan danau dengan pemandangan alam yang asri, cocok untuk bersantai dan melepas penat.
                </p>
                <div class="destination-location">
    <span>📍 Padaherang, Kec. Sindangwangi, Kabupaten Majalengka, Jawa Barat 45474</span>
    <a href="https://maps.app.goo.gl/r8xAaxw6yQs1SLaR9" target="_blank">
        Lihat lokasi di Maps →
    </a>
</div>
            </div>

        </div>

         <!-- 04 -->
            <div class="destination-card">

                <div class="destination-image">
                    <img src="assets/images/muara.jpeg" alt="Muara Jaya">
                    <span>04</span>
                </div>

                <div class="destination-info">
                    <h3>Muara Jaya</h3>

                    <p>
                        Menikmati keindahan air terjun bertingkat dengan suasana alam yang sejuk dan asri.
                    </p>

                    <div class="destination-location">
                        <span>📍 Kampung Apuy, Argamukti, Kec. Argapura, Kabupaten Majalengka, Jawa Barat 45462</span>
                        <a href="https://maps.app.goo.gl/RMAvwjCyYSWbG3pk6" target="_blank">
                            Lihat lokasi di Maps →
                        </a>
                    </div>
                </div>
            </div>
         <!-- 05 -->
            <div class="destination-card">

                <div class="destination-image">
                    <img src="assets/images/geulis.jpeg" alt="Cawene Geulis">
                    <span>05</span>
                </div>

                <div class="destination-info">
                    <h3>Cawene Geulis</h3>

                    <p>
                        Menikmati panorama alam yang asri dengan suasana sejuk dan pemandangan perbukitan yang menenangkan.
                    </p>

                    <div class="destination-location">
                        <span>📍 Payung, Kec. Rajagaluh, Kabupaten Majalengka, Jawa Barat 45462</span>
                        <a href="https://maps.app.goo.gl/CrN5H4o36pSFJxkXA" target="_blank">
                            Lihat lokasi di Maps →
                        </a>
                    </div>
                </div>
    </div>
         <!-- 06 -->
            <div class="destination-card">

                <div class="destination-image">
                <img src="assets/images/ibun_pelangi.jpeg" alt="Air Terjun Ibun Pelangi">
                <span>06</span>
            </div>

            <div class="destination-info">
                <h3>Air Terjun Ibun Pelangi</h3>
                <p>
                    Menyaksikan keindahan air terjun di antara tebing batu dengan suasana alam yang segar dan memukau.
                </p>
                    <div class="destination-location">
            <span>📍 Sukadana, Kec. Argapura, Kabupaten Majalengka, Jawa Barat 45462</span>
            <a href="https://maps.app.goo.gl/Ekko3Csjfrkf8MoT8" target="_blank">
                Lihat lokasi di Maps →
            </a>
                    </div>
                </div>
    </div>
    <!-- 07 -->
            <div class="destination-card">

                <div class="destination-image">
                    <img src="assets/images/pamoroan.jpeg" alt="Pamoroan">
                    <span>07</span>
                </div>

                <div class="destination-info">
                    <h3>Bukit Pamoroan</h3>

                    <p>
                        Destinasi hiking santai ramah pemula dengan panorama megah Gunung Ciremai, lautan awan pagi, hingga gemerlap city light di malam hari.
                    </p>

                    <div class="destination-location">
                        <span>📍 Sedaraja, Kec. Cingambul, Kabupaten Majalengka, Jawa Barat 45467</span>
                        <a href="https://maps.app.goo.gl/msRbLDAgv4B37BKn7" target="_blank">
                            Lihat lokasi di Maps →
                        </a>
                    </div>
                </div>
    </div>
</section>
    
    <section class="video-destinasi">
     <div class="reveal-item">
    <div class="section-heading">
        <div>
            <p class="section-label">VIDEO DESTINASI</p>
            <h2>Kenali Majalengka<br>lebih dekat.</h2>
        </div>

        <div class="video-navigation">
            <button id="video-prev">←</button>
            <button id="video-next">→</button>
        </div>
    </div>

    <div class="video-slider-wrapper">
    <div class="video-slider">
        
        <div class="video-card">
            <div class="video-thumbnail">
                <img src="assets/images/cipeundeuy.jpeg" alt="cipeundeuy">
                <a href="https://youtu.be/HPoGKuvc380?si=sxFsOMGqJQTEA7WC" target="_blank" class="play-button">▶</a>
            </div>

            <div class="video-info">
                <p class="video-location">MAJALENGKA</p>
                <h3>Cipeundeuy Endah</h3>
                <a href="https://youtu.be/HPoGKuvc380?si=sxFsOMGqJQTEA7WC" target="_blank">
                    Tonton di YouTube ↗
                </a>
            </div>
        </div>


        <div class="video-card">
            <div class="video-thumbnail">
                <img src="assets/images/bantaragung.jpeg" alt="Pasar Bumi Pakuwon">
                <a href="https://youtu.be/PSInd6-TBp0?si=L3L3CnAmWbPQwAeQ" target="_blank" class="play-button">▶</a>
            </div>

            <div class="video-info">
                <p class="video-location">MAJALENGKA</p>
                <h3>Pasar Bumi Pakuwon</h3>
                <a href="https://youtu.be/PSInd6-TBp0?si=L3L3CnAmWbPQwAeQ" target="_blank">
                    Tonton di YouTube ↗
                </a>
            </div>
        </div>


        <div class="video-card">
            <div class="video-thumbnail">
                <img src="assets/images/ciborete.jpeg" alt="Curug Awul">
                <a href="https://youtu.be/f4t1YvJ2sG0?si=_araV-reC8SzSVxK" target="_blank" class="play-button">▶</a>
            </div>

            <div class="video-info">
                <p class="video-location">MAJALENGKA</p>
                <h3>Curug Awul</h3>
                <a href="https://youtu.be/f4t1YvJ2sG0?si=_araV-reC8SzSVxK" target="_blank">
                    Tonton di YouTube ↗
                </a>
            </div>
        </div>


        <div class="video-card">
            <div class="video-thumbnail">
                <img src="assets/images/khayangan.jpeg" alt="Bukit Khayangan">
                <a href="https://youtu.be/zl2JeFqambY?si=E6dUZ25G-uktjxwu" target="_blank" class="play-button">▶</a>
            </div>

            <div class="video-info">
                <p class="video-location">MAJALENGKA</p>
                <h3>Bukit Khayangan</h3>
                <a href="https://youtu.be/zl2JeFqambY?si=E6dUZ25G-uktjxwu" target="_blank">
                    Tonton di YouTube ↗
                </a>
            </div>
        </div>

    </div>

</section>

    <!-- FOOTER -->
<footer>
    <div class="footer-content reveal-item">

        <div class="footer-brand">
            <h3>NGUMBARA MAJALENGKA</h3>
            <p>Jelajahi, Rasakan, Abadikan.</p>
            <p class="footer-description">
                Temukan keindahan dan pengalaman wisata menarik di Majalengka.
            </p>
        </div>

        <div class="footer-links">
            <h4>Jelajahi</h4>
            <a href="index.php">Home</a>
            <a href="paket.php">Paket Wisata</a>
            <a href="booking.php">Booking</a>
            <a href="pesanan.php">Daftar Pemesanan</a>
        </div>

        <div class="footer-contact">
            <h4>Hubungi Kami</h4>
            <p>Instagram :
                <a href="https://www.instagram.com/intaniaca/"
                   target="_blank">@intaniaca</a>
            </p>
            <p>Email : intaniacantika88@gmail.com</p>
        </div>

        <div class="footer-creator">
            <h4>Developed By</h4>
            <p>Intania Cantika A</p>
            <p>NPM: 2514101040</p>
            <p>3A Informatika - Universitas Majalengka</p>
        </div>

    </div>

    <div class="footer-bottom">
        <small>© 2026 Ngumbara Majalengka. All Rights Reserved.</small>
    </div>
</footer>
        <script src="assets/js/script.js"></script>
</body>
</html>