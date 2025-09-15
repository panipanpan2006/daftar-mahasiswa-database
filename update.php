<?php
// update.php
// Memproses penyimpanan perubahan data mahasiswa (UPDATE)
// Menggunakan db.php (mysqli procedural)

require_once __DIR__ . '/db.php';

// Pastikan request method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Ambil dan sanitize input
$id    = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nim   = isset($_POST['nim']) ? trim($_POST['nim']) : '';
$nama  = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$prodi = isset($_POST['prodi']) ? trim($_POST['prodi']) : '';

$errors = [];

// Validasi input
if ($id <= 0) {
    $errors[] = 'ID tidak valid.';
}
if ($nim === '') {
    $errors[] = 'NIM wajib diisi.';
}
if ($nama === '') {
    $errors[] = 'Nama wajib diisi.';
}
if ($prodi === '') {
    $errors[] = 'Program studi wajib diisi.';
}

// Jika ada error, tampilkan dan beri link kembali ke edit.php
if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <title>Gagal Update - Mahasiswa</title>
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <style>
            body { font-family: Arial, Helvetica, sans-serif; margin: 20px; }
            .error { background:#ffe6e6; border:1px solid #ffb3b3; padding:10px; margin-bottom:12px; }
            a { text-decoration:none; color:#0b79d0; }
        </style>
    </head>
    <body>
        <h1>Gagal memperbarui data</h1>
        <div class="error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <p><a href="edit.php?id=<?php echo urlencode($id); ?>">Kembali ke form edit</a></p>
    </body>
    </html>
    <?php
    exit;
}

// Cek apakah data dengan id ini ada
$sql_check_id = "SELECT id FROM mahasiswa WHERE id = ?";
$stmt_check_id = mysqli_prepare($koneksi, $sql_check_id);
if (! $stmt_check_id) {
    die('Kesalahan DB: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt_check_id, 'i', $id);
mysqli_stmt_execute($stmt_check_id);
mysqli_stmt_store_result($stmt_check_id);
if (mysqli_stmt_num_rows($stmt_check_id) === 0) {
    mysqli_stmt_close($stmt_check_id);
    die('Data tidak ditemukan. <a href="index.php">Kembali</a>');
}
mysqli_stmt_close($stmt_check_id);

// Cek apakah nim sudah digunakan oleh mahasiswa lain (unik kecuali dirinya sendiri)
$sql_check_nim = "SELECT id FROM mahasiswa WHERE nim = ? AND id != ?";
$stmt_check_nim = mysqli_prepare($koneksi, $sql_check_nim);
if (! $stmt_check_nim) {
    die('Kesalahan DB: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt_check_nim, 'si', $nim, $id);
mysqli_stmt_execute($stmt_check_nim);
mysqli_stmt_store_result($stmt_check_nim);
if (mysqli_stmt_num_rows($stmt_check_nim) > 0) {
    mysqli_stmt_close($stmt_check_nim);
    // NIM sudah dipakai orang lain
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head><meta charset="utf-8"><title>NIM Sudah Dipakai</title></head>
    <body>
        <h1>NIM sudah digunakan</h1>
        <p>NIM <?php echo htmlspecialchars($nim); ?> sudah terdaftar pada mahasiswa lain. Silakan gunakan NIM lain.</p>
        <p><a href="edit.php?id=<?php echo urlencode($id); ?>">Kembali ke form edit</a></p>
    </body>
    </html>
    <?php
    exit;
}
mysqli_stmt_close($stmt_check_nim);

// Lakukan update menggunakan prepared statement
$sql_update = "UPDATE mahasiswa SET nim = ?, nama = ?, prodi = ? WHERE id = ?";
$stmt_update = mysqli_prepare($koneksi, $sql_update);
if (! $stmt_update) {
    die('Gagal mempersiapkan query: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt_update, 'sssi', $nim, $nama, $prodi, $id);
$ok = mysqli_stmt_execute($stmt_update);

if ($ok) {
    mysqli_stmt_close($stmt_update);
    // Berhasil — redirect ke index
    header('Location: index.php');
    exit;
} else {
    $err_msg = mysqli_stmt_error($stmt_update);
    mysqli_stmt_close($stmt_update);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head><meta charset="utf-8"><title>Error Update</title></head>
    <body>
        <h1>Gagal memperbarui data</h1>
        <p>Pesan error: <?php echo htmlspecialchars($err_msg); ?></p>
        <p><a href="edit.php?id=<?php echo urlencode($id); ?>">Kembali ke form edit</a></p>
    </body>
    </html>
    <?php
    exit;
}