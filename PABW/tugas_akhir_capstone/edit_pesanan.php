
<?php
include 'config/koneksi.php';

// Mengambil ID pemesanan
$id = (int) ($_GET['id'] ?? $_POST['id_pemesanan'] ?? 0);

if ($id <= 0) {
    die("ID pemesanan tidak valid.");
}

// Jika tombol simpan ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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
        die("Data tidak valid. <a href='pesanan.php'>Kembali</a>");
    }

    // Mengambil harga dasar paket dari database
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT harga FROM paket_wisata WHERE id_paket = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id_paket);
    mysqli_stmt_execute($stmt);

    $hasil_paket = mysqli_stmt_get_result($stmt);
    $paket_dipilih = mysqli_fetch_assoc($hasil_paket);

    mysqli_stmt_close($stmt);

    if (!$paket_dipilih) {
        die("Paket wisata tidak ditemukan.");
    }

    $harga_dasar = (int) $paket_dipilih['harga'];

    // Harga fasilitas per orang per hari
    $biaya_penginapan = 150000;
    $biaya_transportasi = 100000;
    $biaya_makanan = 75000;

    // Menghitung fasilitas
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

    // Harga per orang setelah fasilitas
    $harga_paket = $harga_dasar + ($waktu * $total_fasilitas);

    // Total tagihan seluruh peserta
    $jumlah_tagihan = $harga_paket * $peserta;

    // Memperbarui data pemesanan
    $stmt = mysqli_prepare($koneksi, "
        UPDATE pemesanan SET
            nama_pemesan = ?,
            no_hp = ?,
            id_paket = ?,
            waktu_perjalanan = ?,
            jumlah_peserta = ?,
            penginapan = ?,
            transportasi = ?,
            makanan = ?,
            harga_paket = ?,
            jumlah_tagihan = ?
        WHERE id_pemesanan = ?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "ssiiiiiiiii",
        $nama,
        $no_hp,
        $id_paket,
        $waktu,
        $peserta,
        $penginapan,
        $transportasi,
        $makanan,
        $harga_paket,
        $jumlah_tagihan,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: pesanan.php");
        exit;
    } else {
        die("Gagal memperbarui pemesanan: " . mysqli_stmt_error($stmt));
    }
}

// Mengambil data pemesanan
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM pemesanan WHERE id_pemesanan = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if (!$data) {
    die("Data pemesanan tidak ditemukan.");
}

// Mengambil daftar paket wisata
$paket = mysqli_query(
    $koneksi,
    "SELECT * FROM paket_wisata ORDER BY id_paket ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pemesanan | Ngumbara Majalengka</title>

    <link rel="stylesheet" href="assets/css/style.css">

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

        .edit-section {
            min-height: 100vh;
            padding: 55px 20px 70px;
        }

        .edit-wrapper {
            max-width: 760px;
            margin: auto;
        }

        .edit-heading {
            margin-bottom: 25px;
            animation: fadeDown .7s ease both;
        }

        .edit-heading span {
            color: #71856f;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .edit-heading h1 {
            font-size: 32px;
            margin: 10px 0;
            color: #26352b;
        }

        .edit-heading p {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .edit-card {
            background: white;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 10px 35px rgba(38,53,43,.08);
            animation: fadeUp .8s ease both;
        }

        .form-title {
            font-size: 18px;
            margin: 0 0 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eeeae1;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
            color: #26352b;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dedfd6;
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
            color: #26352b;
            outline: none;
            transition: .3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #71856f;
            box-shadow: 0 0 0 3px rgba(113,133,111,.12);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .facility-title {
            font-size: 15px;
            font-weight: bold;
            margin: 28px 0 14px;
        }

        .facility-list {
            display: grid;
            gap: 12px;
        }

        .facility-option {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            background: #f7f8f3;
            border: 1px solid #e5e8dc;
            border-radius: 9px;
            cursor: pointer;
            transition: .3s ease;
        }

        .facility-option:hover {
            border-color: #71856f;
            background: #f0f3eb;
        }

        .facility-option input {
            width: 18px;
            height: 18px;
            accent-color: #26352b;
            cursor: pointer;
            flex-shrink: 0;
        }

        .facility-option div {
            flex: 1;
        }

        .facility-option strong {
            display: block;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .facility-option small {
            color: #81877d;
            font-size: 12px;
        }

        .price-preview {
            margin-top: 28px;
            padding: 22px;
            border-radius: 11px;
            background: #26352b;
            color: white;
        }

        .price-preview span {
            color: #d5dfd2;
            font-size: 13px;
        }

        .price-preview h2 {
            margin: 10px 0;
            font-size: 27px;
        }

        .price-preview p {
            margin: 0;
            font-size: 12px;
            color: #d5dfd2;
            line-height: 1.6;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .form-actions button,
        .form-actions a {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s ease;
        }

        .btn-save {
            background: #26352b;
            color: white;
        }

        .btn-save:hover {
            background: #71856f;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #e5e8dc;
            color: #26352b;
        }

        .btn-cancel:hover {
            background: #d5dccd;
            transform: translateY(-2px);
        }

        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width: 600px) {
            .edit-section {
                padding: 35px 15px 50px;
            }

            .edit-card {
                padding: 23px 18px;
            }

            .edit-heading h1 {
                font-size: 27px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-actions {
                flex-direction: column;
            }

            .price-preview h2 {
                font-size: 23px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<section class="edit-section">
    <div class="edit-wrapper">

        <div class="edit-heading">
            <span>NGUMBARA MAJALENGKA</span>
            <h1>Edit Pemesanan</h1>
            <p>Perbarui informasi perjalanan dan fasilitas pemesananmu.</p>
        </div>

        <div class="edit-card">

            <h3 class="form-title">Informasi Pemesan</h3>

            <form method="POST" action="edit_pesanan.php">

                <input type="hidden" name="id_pemesanan"
                       value="<?= $data['id_pemesanan']; ?>">

                <div class="form-group">
                    <label>Nama Pemesan</label>
                    <input type="text" name="nama_pemesan"
                        value="<?= htmlspecialchars($data['nama_pemesan']); ?>"
                        placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="tel" name="no_hp"
                        value="<?= htmlspecialchars($data['no_hp']); ?>"
                        placeholder="Contoh: 081234567890"
                        pattern="[0-9]{10,15}" required>
                </div>

                <h3 class="form-title">Detail Perjalanan</h3>

                <div class="form-group">
                    <label>Paket Wisata</label>

                    <select name="id_paket" id="id_paket" required>
                        <?php while ($p = mysqli_fetch_assoc($paket)): ?>
                            <option
                                value="<?= $p['id_paket']; ?>"
                                data-harga="<?= (int)$p['harga']; ?>"
                                <?= $p['id_paket'] == $data['id_paket']
                                    ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($p['nama_paket']); ?>
                                - Rp<?= number_format($p['harga'], 0, ',', '.'); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label>Durasi Perjalanan (hari)</label>
                        <input type="number" name="waktu_perjalanan"
                            id="waktu" min="1"
                            value="<?= (int)$data['waktu_perjalanan']; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Peserta</label>
                        <input type="number" name="jumlah_peserta"
                            id="peserta" min="1"
                            value="<?= (int)$data['jumlah_peserta']; ?>"
                            required>
                    </div>

                </div>

                <h3 class="facility-title">Fasilitas Tambahan</h3>

                <div class="facility-list">

                    <label class="facility-option">
                        <input type="checkbox" name="penginapan"
                            id="penginapan" value="1"
                            <?= $data['penginapan'] ? 'checked' : ''; ?>>

                        <div>
                            <strong>Penginapan</strong>
                            <small>Tambahan Rp150.000 / orang / hari</small>
                        </div>
                    </label>

                    <label class="facility-option">
                        <input type="checkbox" name="transportasi"
                            id="transportasi" value="1"
                            <?= $data['transportasi'] ? 'checked' : ''; ?>>

                        <div>
                            <strong>Transportasi</strong>
                            <small>Tambahan Rp100.000 / orang / hari</small>
                        </div>
                    </label>

                    <label class="facility-option">
                        <input type="checkbox" name="makanan"
                            id="makanan" value="1"
                            <?= $data['makanan'] ? 'checked' : ''; ?>>

                        <div>
                            <strong>Makanan</strong>
                            <small>Tambahan Rp75.000 / orang / hari</small>
                        </div>
                    </label>

                </div>

                <div class="price-preview">
                    <span>Perkiraan Total Tagihan</span>
                    <h2 id="totalHarga">Rp0</h2>
                    <p id="rincianHarga">
                        Harga akan diperbarui sesuai pilihan perjalanan.
                    </p>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>

                    <a href="pesanan.php" class="btn-cancel">
                        Batal
                    </a>
                </div>

            </form>
        </div>

    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const paket = document.getElementById("id_paket");
    const waktu = document.getElementById("waktu");
    const peserta = document.getElementById("peserta");

    const penginapan = document.getElementById("penginapan");
    const transportasi = document.getElementById("transportasi");
    const makanan = document.getElementById("makanan");

    const totalHarga = document.getElementById("totalHarga");
    const rincianHarga = document.getElementById("rincianHarga");

    function formatRupiah(angka) {
        return "Rp" + angka.toLocaleString("id-ID");
    }

    function hitungHarga() {

        const hargaDasar = Number(
            paket.options[paket.selectedIndex].dataset.harga
        );

        const durasi = Number(waktu.value) || 0;
        const jumlahPeserta = Number(peserta.value) || 0;

        let fasilitas = 0;

        if (penginapan.checked) fasilitas += 150000;
        if (transportasi.checked) fasilitas += 100000;
        if (makanan.checked) fasilitas += 75000;

        const hargaPerOrang = hargaDasar + (durasi * fasilitas);
        const total = hargaPerOrang * jumlahPeserta;

        totalHarga.textContent = formatRupiah(total);

        rincianHarga.textContent =
            formatRupiah(hargaDasar) +
            " harga dasar + " +
            formatRupiah(fasilitas) +
            " fasilitas per hari × " +
            durasi +
            " hari × " +
            jumlahPeserta +
            " peserta.";
    }

    [paket, waktu, peserta, penginapan, transportasi, makanan]
        .forEach(function (element) {
            element.addEventListener("change", hitungHarga);
            element.addEventListener("input", hitungHarga);
        });

    hitungHarga();

});
</script>

</body>
</html>
