<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM news WHERE id = '$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">Detail Berita</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="150">Judul</th>
                    <td><?= $row['title']; ?></td>
                </tr>
                <tr>
                    <th>Content</th>
                    <td><?= $row['content']; ?></td>
                </tr>
                <tr>
                    <th>Author</th>
                    <td><?= $row['author']; ?></td>
                </tr>
                <tr>
                    <th>Gambar</th>
                    <td><img src="upload/<?= $row['image']; ?>" width="300" class="rounded"></td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td><?= $row['date']; ?></td>
                </tr>
            </table>
            <a href="tampil.php" class="btn btn-secondary">← Kembali</a>
            <?php if ($_SESSION['level'] == 'admin') { ?>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>