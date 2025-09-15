<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Tambah Mahasiswa</h1>
        <div class="card">
            <form action="simpan.php" method="post">
                <label for="nim">NIM:</label>
                <input type="text" name="nim" id="nim" required>

                <label for="nama">Nama:</label>
                <input type="text" name="nama" id="nama" required>

                <label for="prodi">Prodi:</label>
                <input type="text" name="prodi" id="prodi" required>

                <button type="submit" class="btn-primary">Simpan</button>
                <a href="index.php" class="btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>