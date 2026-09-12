<?php
session_start();
if (!isset($_SESSION['login'])) {
    exit;
}

include "../../config/koneksi.php";

if (isset($_POST['id']) && isset($_POST['status'])) {
    $id = (int)$_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $tgl_kirim = date('Y-m-d H:i:s');

    mysqli_query($conn, "UPDATE tamu SET status_kirim='$status', tgl_kirim='$tgl_kirim' WHERE id=$id");
    echo "success";
} else {
    echo "error";
}
