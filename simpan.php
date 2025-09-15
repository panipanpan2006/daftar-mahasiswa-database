<?php
// simpan.php
// Proses penyimpanan data mahasiswa baru (INSERT) dari form tambah.php
// Menggunakan db.php (mysqli procedural) sederhana.

require_once __DIR__ . '/db.php';

// Pastikan request method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Jika bukan POST, kembalikan ke form tambah
    header('Location: tambah.php');
    exit;
}

// Ambil input dan trim
$nim   = isset($_POST['nim'])   ? trim($_POST['nim'])   : '';
$nama  = isset($_POST['nama'])  ? trim($_POST['nama'])  : '';
$prodi = isset($_POST['prodi']) ? trim($_POST['prodi']) : '';

$errors = [];

// Validasi sederhana
if ($nim === '') {
    $errors[] = 'NIM wajib diisi.';
}
if ($nama === '') {
    $errors[] = 'Nama wajib diisi.';
}
if ($prodi === '') {
    $errors[] = 'Program studi wajib diisi.';
}

// Jika ada error, tampilkan dan beri link kembali
if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <title>Gagal Simpan - Mahasiswa</title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <style>
            body { font-family: Arial, Helvetica, sans-serif; margin: 20px; }
            .error { background:#ffe6e6; border:1px solid #ffb3b3; padding:10px; margin-bottom:12px; }
            a { text-decoration:none; color:#0b79d0; }
        </style>
    </head>
    <body>
        <h1>Gagal menyimpan data</h1>
        <div class="error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <p><a href="tambah.php">Kembali ke form tambah</a></p>
    </body>
    </html>
    <?php
    exit;
}

// Cek apakah NIM sudah ada (unik)
$sql_check = "SELECT id FROM mahasiswa WHERE nim = ?";
$stmt_check = mysqli_prepare($koneksi, $sql_check);
if ($stmt_check) {
    mysqli_stmt_bind_param($stmt_check, 's', $nim);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_store_result($stmt_check);
    if (mysqli_stmt_num_rows($stmt_check) > 0) {
        mysqli_stmt_close($stmt_check);
        // NIM sudah ada
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head><meta charset="utf-8"><title>NIM Sudah Terdaftar</title></head>
        <body>
            <h1>NIM sudah terdaftar</h1>
            <p>Silakan gunakan NIM lain atau periksa data di <a href="index.php">daftar mahasiswa</a>.</p>
            <p><a href="tambah.php">Kembali ke form tambah</a></p>
        </body>
        </html>
        <?php
        exit;
    }
    mysqli_stmt_close($stmt_check);
} else {
    // Query check gagal
    die('Terjadi kesalahan pada pengecekan NIM: ' . mysqli_error($koneksi));
}

// Siapkan INSERT menggunakan prepared statement
$sql_insert = "INSERT INTO mahasiswa (nim, nama, prodi) VALUES (?, ?, ?)";
$stmt_ins = mysqli_prepare($koneksi, $sql_insert);
if (! $stmt_ins) {
    die('Terjadi kesalahan pada persiapan query: ' . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt_ins, 'sss', $nim, $nama, $prodi);
$exec_ok = mysqli_stmt_execute($stmt_ins);

if ($exec_ok) {
    mysqli_stmt_close($stmt_ins);
    // Berhasil — redirect ke index dengan notifikasi
    header('Location: index.php?msg=added');
    exit;
} else {
    $err_msg = mysqli_stmt_error($stmt_ins);
    mysqli_stmt_close($stmt_ins);
    // Tampilkan error sederhana
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head><meta charset="utf-8"><title>Error Simpan</title></head>
    <body>
        <h1>Gagal menyimpan data</h1>
        <p>Pesan error: <?php echo htmlspecialchars($err_msg); ?></p>
        <p><a href="tambah.php">Kembali ke form tambah</a></p>
    </body>
    </html>
    <?php
    exit;
}