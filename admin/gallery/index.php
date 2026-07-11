<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

$data = mysqli_query($conn, "
    SELECT *
    FROM gallery
    ORDER BY urutan ASC
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gallery</title>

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

        .button {

            background: #810B38;

            color: white;

            padding: 12px 20px;

            text-decoration: none;

            border-radius: 30px;

        }

        table {

            width: 100%;

            background: white;

            border-collapse: collapse;

            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);

        }

        th {

            background: #810B38;

            color: white;

        }

        th,
        td {

            padding: 15px;

            text-align: center;

            border-bottom: 1px solid #ddd;

        }

        img {

            width: 100px;

            height: 70px;

            object-fit: cover;

            border-radius: 10px;

        }

        .kembali {

            display: inline-block;

            margin-top: 30px;

            color: #810B38;

            text-decoration: none;

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="top">

            <h1>Gallery</h1>

            <a href="tambah.php" class="button">

                + Upload Foto

            </a>

        </div>

        <table>

            <tr>

                <th>No</th>

                <th>Preview</th>

                <th>Nama File</th>

                <th>Urutan</th>

                <th>Aksi</th>

            </tr>

            <?php

            $no = 1;

            while ($row = mysqli_fetch_assoc($data)) {

            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>

                        <?php if (file_exists("../../uploads/gallery/" . $row['foto'])) { ?>

                            <img src="../../uploads/gallery/<?= $row['foto'] ?>">

                        <?php } ?>

                    </td>

                    <td><?= htmlspecialchars($row['foto']) ?></td>

                    <td><?= $row['urutan'] ?></td>

                    <td>

                        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |

                        <a
                            href="hapus.php?id=<?= $row['id']; ?>"
                            onclick="return confirm('Yakin ingin menghapus foto ini?')">

                            Hapus

                        </a>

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