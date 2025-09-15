<?php
// hapus.php
// Konfirmasi & proses hapus mahasiswa (safe, menggunakan prepared statements)

require_once __DIR__ . '/db.php';

// Ambil id dari query string (GET) atau dari form (POST)
$id_get = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$id_post = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Jika form dikirim (konfirmasi hapus), proses DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id_post > 0) {
    $sql_delete = "DELETE FROM mahasiswa WHERE id = ?";
    $stmt_del = mysqli_prepare($koneksi, $sql_delete);
    if (! $stmt_del) {
        die('Gagal mempersiapkan query delete: ' . mysqli_error($koneksi));
    }
    mysqli_stmt_bind_param($stmt_del, 'i', $id_post);
    $ok = mysqli_stmt_execute($stmt_del);
    mysqli_stmt_close($stmt_del);

    if ($ok) {
        // Redirect ke index dengan pesan sukses
        header('Location: index.php?msg=deleted');
        exit;
    } else {
        $err = mysqli_error($koneksi);
        die('Gagal menghapus data: ' . htmlspecialchars($err));
    }
}

// Jika bukan POST, tampilkan form konfirmasi. Pastikan ada id lewat GET.
$id = $id_get;
if ($id <= 0) {
    // id tidak valid
    echo '<p>ID tidak valid. <a href="index.php">Kembali ke daftar</a></p>';
    exit;
}

// Ambil data mahasiswa berdasarkan id
$sql = "SELECT * FROM mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
if (! $stmt) {
    die('Kesalahan DB: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$mahasiswa = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (! $mahasiswa) {
    echo '<p>Data mahasiswa tidak ditemukan. <a href="index.php">Kembali ke daftar</a></p>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Konfirmasi Hapus - Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- pastikan style.css ada di folder yang sama -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Konfirmasi Hapus</h1>

    <div class="card">
        <p>Apakah Anda yakin ingin menghapus data mahasiswa berikut?</p>
        <ul>
            <li><strong>NIM:</strong> <?php echo htmlspecialchars($mahasiswa['nim']); ?></li>
            <li><strong>Nama:</strong> <?php echo htmlspecialchars($mahasiswa['nama']); ?></li>
            <li><strong>Prodi:</strong> <?php echo htmlspecialchars($mahasiswa['prodi']); ?></li>
        </ul>

        <form method="post" action="hapus.php">
            <input type="hidden" name="id" value="<?php echo (int)$mahasiswa['id']; ?>">
            <button type="submit" class="btn-danger">Ya, Hapus</button>
            <a href="index.php" class="btn-secondary">Batal</a>
        </form>
    </div>
</div>
</body>
</html>