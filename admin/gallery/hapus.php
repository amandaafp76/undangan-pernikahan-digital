<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

$id = (int)$_GET['id'];

// Ambil data foto
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT *
        FROM gallery
        WHERE id='$id'
    ")
);

if ($data) {

    // Hapus file gambar
    $file = "../../uploads/gallery/" . $data['foto'];

    if (file_exists($file)) {
        unlink($file);
    }

    // Hapus data dari database
    mysqli_query($conn, "
        DELETE FROM gallery
        WHERE id='$id'
    ");
}

header("Location: index.php");
exit;
