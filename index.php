<?php
// index.php
// Menampilkan daftar mahasiswa dengan pencarian + pagination + export CSV

require_once __DIR__ . '/db.php';

// --- Konfigurasi pagination ---
$limit = 10; // jumlah data per halaman
$page  = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- Keyword pencarian ---
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// --- Hitung total data ---
if ($keyword !== '') {
    $sql_count = "SELECT COUNT(*) AS total FROM mahasiswa WHERE nim LIKE ? OR nama LIKE ?";
    $stmt = mysqli_prepare($koneksi, $sql_count);
    $like = '%' . $keyword . '%';
    mysqli_stmt_bind_param($stmt, 'ss', $like, $like);
    mysqli_stmt_execute($stmt);
    $res_count = mysqli_stmt_get_result($stmt);
    $row_count = mysqli_fetch_assoc($res_count);
    $total_data = $row_count['total'] ?? 0;
    mysqli_stmt_close($stmt);
} else {
    $sql_count = "SELECT COUNT(*) AS total FROM mahasiswa";
    $res_count = mysqli_query($koneksi, $sql_count);
    $row_count = mysqli_fetch_assoc($res_count);
    $total_data = $row_count['total'] ?? 0;
}

// --- Hitung total halaman ---
$total_pages = ceil($total_data / $limit);

// --- Ambil data mahasiswa ---
if ($keyword !== '') {
    $sql = "SELECT * FROM mahasiswa 
            WHERE nim LIKE ? OR nama LIKE ? 
            ORDER BY id ASC LIMIT ? OFFSET ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    $like = '%' . $keyword . '%';
    mysqli_stmt_bind_param($stmt, 'ssii', $like, $like, $limit, $offset);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM mahasiswa ORDER BY id ASC LIMIT ? OFFSET ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $limit, $offset);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

if ($result === false) {
    die("Query error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Mahasiswa - Kampus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="container">

<?php if (isset($_GET['msg'])): ?>
    <?php
        $msgType = 'info';
        $msgText = 'Aksi berhasil dilakukan.';
        if ($_GET['msg'] === 'added') {
            $msgType = 'success';
            $msgText = 'Data berhasil ditambahkan.';
        } elseif ($_GET['msg'] === 'updated') {
            $msgType = 'success';
            $msgText = 'Data berhasil diperbarui.';
        } elseif ($_GET['msg'] === 'deleted') {
            $msgType = 'error';
            $msgText = 'Data berhasil dihapus.';
        }
    ?>
    <div class="toast <?php echo $msgType; ?>" id="toastBox">
        <span class="icon"></span> <?php echo $msgText; ?>
    </div>
<?php endif; ?>

    <h1>Daftar Mahasiswa</h1>

    <!-- Tombol tambah & export -->
    <p>
        <a class="button" href="tambah.php">+ Tambah Data</a>
        <a class="button" href="export_csv.php<?php echo $keyword !== '' ? '?keyword=' . urlencode($keyword) : ''; ?>">
            ⬇ Export CSV
        </a>
        <a class="button" href="export_excel.php<?php echo $keyword !== '' ? '?keyword=' . urlencode($keyword) : ''; ?>">
            ⬇ Export Excel
        </a>
    </p>

    <!-- Form pencarian -->
    <form method="get" action="index.php" class="search-form">
        <input type="text" name="keyword" placeholder="Cari NIM atau Nama..." value="<?php echo htmlspecialchars($keyword); ?>">
        <button type="submit">Cari</button>
        <?php if ($keyword !== ''): ?>
            <a href="index.php" class="button" style="background:#777; margin-left:8px;">Reset</a>
        <?php endif; ?>
    </form>

    <?php if ($total_data == 0): ?>
        <p class="muted">Tidak ada data mahasiswa<?php echo $keyword ? " untuk pencarian '<strong>" . htmlspecialchars($keyword) . "</strong>'" : ''; ?>.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['nim']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama']); ?></td>
                        <td><?php echo htmlspecialchars($row['prodi']); ?></td>
                        <td>
                            <a class="action" href="edit.php?id=<?php echo urlencode($row['id']); ?>">Edit</a>
                            |
                            <a class="action" href="hapus.php?id=<?php echo urlencode($row['id']); ?>"
                               onclick="return confirm('Yakin ingin menghapus mahasiswa <?php echo addslashes(htmlspecialchars($row['nama'])); ?>?');">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <?php
                $link = "index.php?page=$p";
                if ($keyword !== '') {
                    $link .= "&keyword=" . urlencode($keyword);
                }
                ?>
                <a href="<?php echo $link; ?>" class="<?php echo $p == $page ? 'active' : ''; ?>">
                    <?php echo $p; ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>

</div> <!-- end container -->

<!-- Auto hide toast -->
<script>
    window.onload = function() {
        const toast = document.getElementById("toastBox");
        if (toast) {
            setTimeout(() => {
                toast.classList.add("fade-out");
                setTimeout(() => toast.remove(), 1000);
            }, 3000);
        }
    };
</script>
</body>
</html>