<?php
// edit.php
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die("ID tidak valid.");
}

$sql = "SELECT * FROM mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$mahasiswa = mysqli_fetch_assoc($result);

if (!$mahasiswa) {
    die("Data mahasiswa tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Panggil CSS eksternal -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Mahasiswa</h1>

    <form action="update.php" method="post" class="form-box">
        <input type="hidden" name="id" value="<?php echo $mahasiswa['id']; ?>">

        <label>NIM:</label><br>
        <input type="text" name="nim" value="<?php echo htmlspecialchars($mahasiswa['nim']); ?>" required><br><br>

        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($mahasiswa['nama']); ?>" required><br><br>

        <label>Prodi:</label><br>
        <input type="text" name="prodi" value="<?php echo htmlspecialchars($mahasiswa['prodi']); ?>" required><br><br>

        <button type="submit">Update</button>
        <a href="index.php" class="button reset">Kembali</a>
    </form>
</body>
</html>