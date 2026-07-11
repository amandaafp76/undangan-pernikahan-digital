<?php

session_start();

if (!isset($_SESSION['login'])) {

    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

$data = mysqli_query($conn, "
SELECT *
FROM tamu
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Tamu</title>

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

        h1 {

            color: #810B38;

            margin-bottom: 25px;

        }

        .top {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;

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

        .kembali {

            display: inline-block;

            margin-top: 30px;

            color: #810B38;

            text-decoration: none;

        }

        .copy-link {

            background: #810B38;

            color: white;

            border: none;

            padding: 10px 18px;

            border-radius: 20px;

            cursor: pointer;

            transition: .3s;

        }

        .copy-link:hover {

            background: #5f0729;

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="top">

            <h1>Data Tamu</h1>

            <a href="tambah.php" class="button">

                + Tambah Tamu

            </a>

        </div>

        <table>

            <tr>

                <th>No</th>

                <th>Nama Tamu</th>

                <th>Kode</th>

                <th>Aksi</th>

            </tr>

            <?php

            $no = 1;

            while ($row = mysqli_fetch_assoc($data)) {

            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= htmlspecialchars($row['nama']) ?></td>

                    <td><?= htmlspecialchars($row['kode']) ?></td>

                    <td>

                        <button
                            class="copy-link"
                            data-kode="<?= $row['kode']; ?>">

                            Copy Link

                        </button>

                    </td>

                </tr>

            <?php } ?>

        </table>

        <a href="../dashboard.php" class="kembali">

            ← Kembali ke Dashboard

        </a>

    </div>

    <script>
        const tombol = document.querySelectorAll(".copy-link");

        tombol.forEach(function(btn) {

            btn.addEventListener("click", function() {

                const kode = this.dataset.kode;

                const link =
                    window.location.origin +
                    "/Project_Pribadi/undangan-pernikahan-digital/?to=" +
                    kode;

                navigator.clipboard.writeText(link);

                this.innerHTML = "✓ Tersalin";

                setTimeout(() => {

                    this.innerHTML = "Copy Link";

                }, 2000);

            });

        });
    </script>

</body>

</html>