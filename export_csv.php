<?php
// export_csv.php
// Mengekspor data mahasiswa ke CSV

require_once __DIR__ . '/db.php';

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=mahasiswa.csv');

// Buka output stream
$output = fopen('php://output', 'w');

// Header kolom
fputcsv($output, ['ID', 'NIM', 'Nama', 'Prodi']);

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
    fputcsv($output, [$row['id'], $row['nim'], $row['nama'], $row['prodi']]);
}

fclose($output);
exit;