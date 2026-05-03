<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Hanya admin yang boleh akses
if ($_SESSION['level'] != 'admin') {
    header("Location: tampil.php");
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
    <title>Edit Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Berita</h4>
        </div>
        <div class="card-body">
            <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                <input type="hidden" name="image_lama" value="<?= $row['image']; ?>">

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" value="<?= $row['title']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Konten</label>
                    <textarea name="content" class="form-control" rows="5" required><?= $row['content']; ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control" value="<?= $row['author']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Sekarang</label><br>
                    <img src="upload/<?= $row['image']; ?>" width="150" class="rounded mb-2"><br>
                    <label class="form-label">Ganti Gambar (kosongkan jika tidak ingin ganti)</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <a href="tampil.php" class="btn btn-secondary">← Kembali</a>
                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>