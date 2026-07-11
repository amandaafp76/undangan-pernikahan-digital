<?php

session_start();

if (!isset($_SESSION['login'])) {

    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

$nama_pria      = mysqli_real_escape_string($conn, $_POST['nama_pria']);
$nama_wanita    = mysqli_real_escape_string($conn, $_POST['nama_wanita']);

$ayah_pria      = mysqli_real_escape_string($conn, $_POST['ayah_pria']);
$ibu_pria       = mysqli_real_escape_string($conn, $_POST['ibu_pria']);

$ayah_wanita    = mysqli_real_escape_string($conn, $_POST['ayah_wanita']);
$ibu_wanita     = mysqli_real_escape_string($conn, $_POST['ibu_wanita']);

$tanggal_akad   = $_POST['tanggal_akad'];
$jam_akad       = $_POST['jam_akad'];

$tanggal_resepsi = $_POST['tanggal_resepsi'];
$jam_resepsi     = $_POST['jam_resepsi'];

$alamat         = mysqli_real_escape_string($conn, $_POST['alamat']);
$google_maps    = mysqli_real_escape_string($conn, $_POST['google_maps']);

$bank           = mysqli_real_escape_string($conn, $_POST['bank']);
$rekening       = mysqli_real_escape_string($conn, $_POST['rekening']);
$atas_nama      = mysqli_real_escape_string($conn, $_POST['atas_nama']);

$salam          = mysqli_real_escape_string($conn, $_POST['salam']);
$ayat           = mysqli_real_escape_string($conn, $_POST['ayat']);

$musik          = mysqli_real_escape_string($conn, $_POST['musik']);

mysqli_query($conn, "
UPDATE setting SET

nama_pria='$nama_pria',
nama_wanita='$nama_wanita',

ayah_pria='$ayah_pria',
ibu_pria='$ibu_pria',

ayah_wanita='$ayah_wanita',
ibu_wanita='$ibu_wanita',

tanggal_akad='$tanggal_akad',
jam_akad='$jam_akad',

tanggal_resepsi='$tanggal_resepsi',
jam_resepsi='$jam_resepsi',

alamat='$alamat',
google_maps='$google_maps',

bank='$bank',
rekening='$rekening',
atas_nama='$atas_nama',

salam='$salam',
ayat='$ayat',

musik='$musik'

WHERE id=1
");

header("Location: index.php?success=1");
exit;
