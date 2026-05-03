<?php
include "koneksi.php";

$id = $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];
$author = $_POST['author'];
$image_lama = $_POST['image_lama'];

// Cek apakah ada gambar baru yang diupload
if ($_FILES['image']['name'] != '') {
    // Validasi ekstensi
    $image = $_FILES['image']['name'];
    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed)) {
        die("Format gambar tidak valid!");
    }

    // Upload gambar baru
    $image_baru = time() . '_' . basename($image);
    $tmp = $_FILES['image']['tmp_name'];
    $target = "upload/" . $image_baru;

    if (move_uploaded_file($tmp, $target)) {
        // Hapus gambar lama
        if (file_exists("upload/" . $image_lama)) {
            unlink("upload/" . $image_lama);
        }
    } else {
        die("Gagal upload gambar!");
    }
} else {
    // Tidak ada gambar baru, pakai gambar lama
    $image_baru = $image_lama;
}

// Update database
$sql = "UPDATE news SET 
        title = '$title', 
        content = '$content', 
        author = '$author', 
        image = '$image_baru' 
        WHERE id = '$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: tampil.php");
} else {
    echo "Error: " . $conn->error;
}
?>