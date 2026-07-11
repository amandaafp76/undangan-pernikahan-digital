<?php

include "../../config/koneksi.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Data-RSVP.xls");

echo "
<table border='1'>

<tr>

<th>No</th>
<th>Nama</th>
<th>Status</th>
<th>Jumlah</th>
<th>Ucapan</th>
<th>Tanggal</th>

</tr>

";

$data = mysqli_query($conn, "
SELECT *
FROM rsvp
ORDER BY created_at DESC
");

$no = 1;

while ($row = mysqli_fetch_assoc($data)) {

    echo "

<tr>

<td>" . $no++ . "</td>

<td>" . $row['nama'] . "</td>

<td>" . $row['status'] . "</td>

<td>" . $row['jumlah'] . "</td>

<td>" . $row['pesan'] . "</td>

<td>" . $row['created_at'] . "</td>

</tr>

";
}

echo "</table>";
