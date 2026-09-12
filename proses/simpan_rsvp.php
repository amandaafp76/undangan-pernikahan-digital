<?php
include "../config/koneksi.php"; // Path ke config

// Ambil data dari form
$nama = isset($_POST['nama']) ? mysqli_real_escape_string($conn, $_POST['nama']) : '';
$status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : 'Hadir';
$jumlah = isset($_POST['jumlah']) ? mysqli_real_escape_string($conn, $_POST['jumlah']) : '1';
$pesan = isset($_POST['pesan']) ? mysqli_real_escape_string($conn, $_POST['pesan']) : '';

// Validasi: WAJIB hanya Nama saja (pesan boleh kosong)
if ($nama === '') {
    echo "error";
    exit;
}

// Simpan ke database
$query = "INSERT INTO rsvp (nama, status, jumlah, pesan, created_at) VALUES ('$nama', '$status', '$jumlah', '$pesan', NOW())";

if (mysqli_query($conn, $query)) {
    echo "success";
} else {
    echo "error";
}
