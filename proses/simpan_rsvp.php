<?php

include "../config/koneksi.php";

$nama   = $_POST['nama'];
$status = $_POST['status'];
$jumlah = $_POST['jumlah'];
$pesan  = $_POST['pesan'];

$query = mysqli_query($conn, "
INSERT INTO rsvp
(nama,status,jumlah,pesan)
VALUES
('$nama','$status','$jumlah','$pesan')
");

if ($query) {

    echo "success";
} else {

    echo "error";
}
