<?php
session_start();
include "koneksi.php";

// Cek apakah sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$level = $_SESSION['level'];
$sql = "SELECT * FROM news ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Daftar Berita</h2>
        <div>
            <span class="badge bg-primary me-2">Login sebagai: <?= $_SESSION['username']; ?> (<?= $level; ?>)</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>

    <?php if ($level == 'admin') { ?>
        <a href="form_upload.php" class="btn btn-success mb-3">+ Tambah Data</a>
    <?php } ?>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Content</th>
                <th>Author</th>
                <th>Gambar</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        while($row = $result->fetch_assoc()) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['title']; ?></td>
                <td><?= substr(strip_tags($row['content']), 0, 100); ?>...</td>
                <td><?= $row['author']; ?></td>
                <td><img src="upload/<?= $row['image']; ?>" width="80" class="rounded"></td>
                <td><?= $row['date']; ?></td>
                <td>
                    <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                    <?php if ($level == 'admin') { ?>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>