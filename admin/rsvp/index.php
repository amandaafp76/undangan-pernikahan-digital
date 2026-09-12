<?php

session_start();

if (!isset($_SESSION['login'])) {

    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

$cari = "";

$status = "";

$where = [];

if (isset($_GET['cari']) && $_GET['cari'] != "") {

    $cari = mysqli_real_escape_string($conn, $_GET['cari']);

    $where[] = "nama LIKE '%$cari%'";
}

if (isset($_GET['status']) && $_GET['status'] != "") {

    $status = mysqli_real_escape_string($conn, $_GET['status']);

    $where[] = "status='$status'";
}

$sql = "SELECT * FROM rsvp";

if (count($where) > 0) {

    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY created_at DESC";

$data = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data RSVP</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            background: #f5f5f5;
        }

        .container {
            width: 90%;
            margin: 40px auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            color: #810B38;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        th {
            background: #810B38;
            color: white;
        }

        th,
        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        tr:hover {
            background: #fafafa;
        }

        .badge {
            padding: 8px 14px;
            border-radius: 30px;
            color: white;
            font-size: 14px;
        }

        .hadir {
            background: #28a745;
        }

        .tidak {
            background: #dc3545;
        }

        .kembali {

            display: inline-block;

            margin-top: 30px;

            text-decoration: none;

            color: #810B38;

        }

        .search-box {

            margin-bottom: 25px;

            display: flex;

            gap: 10px;

        }

        .search-box input {

            flex: 1;

            padding: 12px;

            border: 1px solid #ccc;

            border-radius: 10px;

        }

        .search-box button {

            background: #810B38;

            color: white;

            border: none;

            padding: 12px 20px;

            border-radius: 10px;

            cursor: pointer;

        }

        .filter-box {

            display: flex;

            gap: 12px;

            margin-bottom: 25px;

        }

        .filter-box a {

            text-decoration: none;

            background: #ddd;

            color: #333;

            padding: 10px 18px;

            border-radius: 25px;

            transition: .3s;

        }

        .filter-box a:hover {

            background: #810B38;

            color: white;

        }

        .active-filter {

            background: #810B38 !important;

            color: white !important;

        }

        .btn-edit,
        .btn-hapus {
            display: inline-block;
            padding: 8px 12px;
            margin: 0 5px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-edit {
            background: #007bff;
            color: white;
        }

        .btn-edit:hover {
            background: #0056b3;
        }

        .btn-hapus {
            background: #dc3545;
            color: white;
        }

        .btn-hapus:hover {
            background: #a71d2a;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="top">

            <h1>Data RSVP</h1>

            <a href="export.php" class="button">

                📥 Export Excel

            </a>

        </div>

        <form method="GET" class="search-box">

            <input
                type="text"
                name="cari"
                placeholder="Cari nama tamu..."
                value="<?= htmlspecialchars($cari) ?>">

            <button type="submit">

                Cari

            </button>

        </form>

        <div class="filter-box">

            <a href="index.php"
                class="<?= $status == '' ? 'active-filter' : '' ?>">

                Semua

            </a>

            <a
                href="?status=Hadir"
                class="<?= $status == 'Hadir' ? 'active-filter' : '' ?>">

                Hadir

            </a>

            <a
                href="?status=Tidak Hadir"
                class="<?= $status == 'Tidak Hadir' ? 'active-filter' : '' ?>">

                Tidak Hadir

            </a>

        </div>

        <table>

            <tr>

                <th>No</th>

                <th>Nama</th>

                <th>Status</th>

                <th>Jumlah</th>

                <th>Ucapan</th>

                <th>Tanggal</th>

                <th>Aksi</th>

            </tr>

            <?php

            $no = 1;

            while ($row = mysqli_fetch_assoc($data)) {

            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= htmlspecialchars($row['nama']) ?></td>

                    <td>

                        <?php if ($row['status'] == "Hadir") { ?>

                            <span class="badge hadir">Hadir</span>

                        <?php } else { ?>

                            <span class="badge tidak">Tidak Hadir</span>

                        <?php } ?>

                    </td>

                    <td><?= htmlspecialchars($row['jumlah']) ?></td>

                    <td><?= htmlspecialchars($row['pesan']) ?></td>

                    <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>

                    <td>
                        <!-- Tombol Edit -->
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Edit</a>

                        <!-- Tombol Hapus dengan Konfirmasi -->
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                    </td>

                </tr>

            <?php } ?>

        </table>

        <a href="../dashboard.php" class="kembali">

            ← Kembali ke Dashboard

        </a>

    </div>

</body>

</html>