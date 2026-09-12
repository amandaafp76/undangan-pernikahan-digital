<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=daftar_tamu_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['No', 'Nama Tamu', 'Kode', 'Link Undangan', 'Status Kirim', 'Tanggal Kirim']);

$data = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id DESC");
$no = 1;

while ($row = mysqli_fetch_assoc($data)) {
    $link = "http://" . $_SERVER['HTTP_HOST'] . "/Project_Pribadi/undangan-pernikahan-digital/?to=" . $row['kode'];
    fputcsv($output, [
        $no++,
        $row['nama'],
        $row['kode'],
        $link,
        $row['status_kirim'] ?? 'Belum',
        $row['tgl_kirim'] ?? ''
    ]);
}

fclose($output);
exit;
