
<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Siswa Baru</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="container">
        <header>
            <h2>Formulir Pendaftaran</h2>
            <p>Silakan lengkapi data diri Anda</p>
        </header>

        <form action="proses-pendaftaran-2.php" method="POST">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama"
                       placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat"
                          placeholder="Masukkan alamat lengkap"
                          required></textarea>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="jenis_kelamin"
                               value="laki-laki" required>
                        Laki-laki
                    </label>
                    <label>
                        <input type="radio" name="jenis_kelamin"
                               value="perempuan">
                        Perempuan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>Agama</label>
                <select name="agama" required>
                    <option value="">Pilih Agama</option>
                    <option>Islam</option>
                    <option>Kristen</option>
                    <option>Hindu</option>
                    <option>Budha</option>
                    <option>Atheis</option>
                </select>
            </div>

            <div class="form-group">
                <label>Sekolah Asal</label>
                <input type="text" name="sekolah_asal"
                       placeholder="Masukkan nama sekolah" required>
            </div>

            <button type="submit" name="daftar">Daftar Sekarang</button>

        </form>
    </div>

</body>
</html>
