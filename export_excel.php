<?php
// export_excel.php
// Mengekspor data mahasiswa ke Excel (format sederhana)

require_once __DIR__ . '/db.php';

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Header supaya browser download sebagai Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=mahasiswa.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Cetak header kolom
echo "ID\tNIM\tNama\tProdi\n";

if ($keyword !== '') {
    $sql = "SELECT * FROM mahasiswa WHERE nim LIKE ? OR nama LIKE ? ORDER BY id ASC";
    $stmt = mysqli_prepare($koneksi, $sql);
    $like = '%' . $keyword . '%';
    mysqli_stmt_bind_param($stmt, 'ss', $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM mahasiswa ORDER BY id ASC";
    $result = mysqli_query($koneksi, $sql);
}

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . "\t" . $row['nim'] . "\t" . $row['nama'] . "\t" . $row['prodi'] . "\n";
}

exit;