
<?php
include 'config/koneksi.php';

// Mengambil seluruh data pemesanan dan nama paket
$query = mysqli_query($koneksi, "
    SELECT pemesanan.*, paket_wisata.nama_paket
    FROM pemesanan
    JOIN paket_wisata
    ON pemesanan.id_paket = paket_wisata.id_paket
    ORDER BY pemesanan.id_pemesanan DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Pemesanan | Ngumbara Majalengka</title>

    <link rel="stylesheet" href="assets/css/style.css?v=4">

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

        /* SECTION */
        .pesanan-section {
            padding: 38px 7% 70px;
            min-height: 85vh;
        }

        .pesanan-heading {
            margin-bottom: 28px;
        }

        .pesanan-heading .subheading {
            color: #71856f;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .pesanan-heading h1 {
            font-size: 36px;
            line-height: 1.2;
            color: #26352b;
            margin: 0 0 12px;
        }

        .pesanan-heading .deskripsi {
            color: #777;
            font-size: 15px;
            line-height: 1.7;
            margin: 0;
        }

        /* TABEL */
        .tabel-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(38,53,43,0.07);
            border: 1px solid #eeeae1;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th, td {
            padding: 15px 13px;
            border-bottom: 1px solid #eeeae1;
            text-align: left;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            background: #26352b;
            color: white;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        th:first-child {
            border-radius: 7px 0 0 0;
        }

        th:last-child {
            border-radius: 0 7px 0 0;
        }

        td {
            color: #555;
            line-height: 1.6;
        }

        tbody tr {
            transition: background 0.25s ease;
        }

        tbody tr:hover {
            background: #f5f6f0;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* TOMBOL AKSI */
        .tombol {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 2px;
        }

        .edit {
            background: #71856f;
        }

        .edit:hover {
            background: #526b50;
            transform: translateY(-2px);
        }

        .hapus {
            background: #a94442;
        }

        .hapus:hover {
            background: #873331;
            transform: translateY(-2px);
        }

        /* TOMBOL BAWAH */
        .aksi-bawah {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
        }

        .kembali {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            background: #26352b;
            color: white;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .kembali:hover {
            background: #71856f;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(38,53,43,0.12);
        }

        .kosong {
            text-align: center;
            padding: 30px;
            color: #888;
        }

        /* ANIMASI */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.7s ease,
                        transform 0.7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        .data-row {
            opacity: 0;
            transform: translateY(12px);
            transition: opacity 0.5s ease,
                        transform 0.5s ease;
        }

        .data-row.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .pesanan-section {
                padding: 30px 5% 50px;
            }

            .pesanan-heading h1 {
                font-size: 29px;
            }

            .tabel-container {
                padding: 12px;
            }

            .aksi-bawah {
                flex-direction: column;
            }

            .kembali {
                text-align: center;
            }

            header.navbar nav {
                flex-wrap: wrap;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal,
            .data-row {
                transition: none;
                transform: none;
            }
        }

        /* ICON AKSI */
        .aksi-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 7px;
            text-decoration: none;
            margin: 2px;
            transition: all 0.3s ease;
        }

        .aksi-icon svg {
            width: 17px;
            height: 17px;
        }

        .aksi-icon.edit {
            background: #e8eee5;
            color: #526b50;
        }

        .aksi-icon.edit:hover {
            background: #71856f;
            color: white;
            transform: translateY(-2px);
        }

        .aksi-icon.hapus {
            background: #f7e9e7;
            color: #a94442;
        }

        .aksi-icon.hapus:hover {
            background: #a94442;
            color: white;
            transform: translateY(-2px);
        }

                /* MODAL KONFIRMASI HAPUS */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(20, 30, 23, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 9999;

            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-box {
            background: #f6f3eb;
            width: 100%;
            max-width: 400px;
            padding: 35px 30px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0,0,0,0.2);

            transform: translateY(20px) scale(0.95);
            transition: transform 0.3s ease;
        }

        .modal-overlay.active .modal-box {
            transform: translateY(0) scale(1);
        }

        .modal-icon {
            width: 65px;
            height: 65px;
            background: #f7e9e7;
            color: #a94442;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .modal-icon svg {
            width: 32px;
            height: 32px;
        }

        .modal-box h3 {
            color: #26352b;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .modal-box p {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .modal-box p strong {
            color: #26352b;
        }

        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .btn-batal,
        .btn-konfirmasi {
            padding: 11px 22px;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-batal {
            background: #e5e8dc;
            color: #26352b;
        }

        .btn-batal:hover {
            background: #d5dccd;
        }

        .btn-konfirmasi {
            background: #a94442;
            color: white;
        }

        .btn-konfirmasi:hover {
            background: #873331;
            transform: translateY(-2px);
        }

    </style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

    <div class="logo">
        NGUMBARA<span>MAJALENGKA</span>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="paket.php">Paket Wisata</a>
        <a href="booking.php">Booking</a>
        <a href="pesanan.php" class="active">Daftar Pemesanan</a>
    </nav>

</header>

<!-- DAFTAR PEMESANAN -->
<section class="pesanan-section">

    <div class="pesanan-heading reveal">

        <p class="subheading">NGUMBARA MAJALENGKA</p>

        <h1>Daftar Pemesanan</h1>

        <p class="deskripsi">
            Kelola dan lihat informasi pemesanan
            paket wisata Ngumbara Majalengka.
        </p>

    </div>

    <div class="tabel-container reveal">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pemesan</th>
                    <th>No. HP</th>
                    <th>Paket Wisata</th>
                    <th>Durasi</th>
                    <th>Peserta</th>
                    <th>Fasilitas</th>
                    <th>Total Tagihan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($query) > 0): ?>

                    <?php while ($data = mysqli_fetch_assoc($query)): ?>

                        <tr class="data-row">

                            <td>
                                <?= $data['id_pemesanan']; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama_pemesan']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['no_hp']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama_paket']); ?>
                            </td>

                            <td>
                                <?= $data['waktu_perjalanan']; ?> hari
                            </td>

                            <td>
                                <?= $data['jumlah_peserta']; ?> orang
                            </td>

                            <td>
                                <?php
                                $fasilitas = [];

                                if ($data['penginapan']) {
                                    $fasilitas[] = "Penginapan";
                                }

                                if ($data['transportasi']) {
                                    $fasilitas[] = "Transportasi";
                                }

                                if ($data['makanan']) {
                                    $fasilitas[] = "Makanan";
                                }

                                echo !empty($fasilitas)
                                    ? implode(", ", $fasilitas)
                                    : "Tidak ada";
                                ?>
                            </td>

                            <td>
                                <strong>
                                    Rp<?= number_format(
                                        $data['jumlah_tagihan'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </strong>
                            </td>

            <td>
                <a class="aksi-icon edit"
                href="edit_pesanan.php?id=<?= $data['id_pemesanan']; ?>"
                title="Edit Pemesanan"
                aria-label="Edit Pemesanan">

                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                    </svg>

                </a>

                <a class="aksi-icon hapus"
                href="hapus_pesanan.php?id=<?= $data['id_pemesanan']; ?>"
                title="Hapus Pemesanan"
                aria-label="Hapus Pemesanan"
                data-nama="<?= htmlspecialchars($data['nama_pemesan'], ENT_QUOTES, 'UTF-8'); ?>"
                onclick="bukaModalHapus(event, this.href, this.dataset.nama)">

                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18"/>
                        <path d="M8 6V4h8v2"/>
                        <path d="m19 6-1 14H6L5 6"/>
                        <path d="M10 11v5M14 11v5"/>
                    </svg>

                </a>
            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="kosong">
                            Belum ada data pemesanan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <!-- TOMBOL -->
    <div class="aksi-bawah reveal">

        <a href="booking.php" class="kembali">
            + Tambah Pemesanan
        </a>

        <a href="paket.php" class="kembali">
            Kembali ke Paket Wisata
        </a>

    </div>

</section>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal-overlay" id="modalHapus">
    <div class="modal-box">

        <div class="modal-icon">
            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 9v4"/>
                <path d="M12 17h.01"/>
                <path d="M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
            </svg>
        </div>

        <h3>Hapus Pemesanan?</h3>

        <p>
            Apakah kamu yakin ingin menghapus data pemesanan
            <strong id="namaPemesanan"></strong>?
            Data yang sudah dihapus tidak dapat dikembalikan.
        </p>

        <div class="modal-actions">
            <button type="button" class="btn-batal"
                onclick="tutupModalHapus()">
                Batal
            </button>

            <a href="#" class="btn-konfirmasi" id="konfirmasiHapus">
                Ya, Hapus
            </a>
        </div>

    </div>
</div>

<!-- JAVASCRIPT ANIMASI -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const revealElements = document.querySelectorAll(".reveal");
    const rows = document.querySelectorAll(".data-row");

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

    revealElements.forEach((element) => {
        observer.observe(element);
    });

    rows.forEach((row, index) => {

        row.style.transitionDelay = (index * 0.08) + "s";

        observer.observe(row);

    });

    // MODAL KONFIRMASI HAPUS
const modalHapus = document.getElementById("modalHapus");
const namaPemesanan = document.getElementById("namaPemesanan");
const konfirmasiHapus = document.getElementById("konfirmasiHapus");

window.bukaModalHapus = function(event, url, nama) {
    event.preventDefault();

    namaPemesanan.textContent = nama;
    konfirmasiHapus.href = url;

    modalHapus.classList.add("active");
};

window.tutupModalHapus = function() {
    modalHapus.classList.remove("active");
};

// Tutup jika klik area luar modal
modalHapus.addEventListener("click", function(event) {
    if (event.target === modalHapus) {
        tutupModalHapus();
    }
});

// Tutup dengan tombol Escape
document.addEventListener("keydown", function(event) {
    if (event.key === "Escape") {
        tutupModalHapus();
    }
});

});
</script>

</body>
</html>
