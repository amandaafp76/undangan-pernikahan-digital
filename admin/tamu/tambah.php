<?php

session_start();

if (!isset($_SESSION['login'])) {

    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

if (isset($_POST['simpan'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    // Membuat kode unik 5 karakter
    $kode = strtoupper(substr(md5(uniqid()), 0, 5));

    mysqli_query($conn, "
        INSERT INTO tamu(nama,kode)
        VALUES('$nama','$kode')
    ");

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Tamu</title>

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

            width: 500px;
            max-width: 90%;
            margin: 60px auto;

            background: white;

            padding: 35px;

            border-radius: 20px;

            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);

        }

        h2 {

            color: #810B38;

            margin-bottom: 25px;

        }

        input {

            width: 100%;

            padding: 15px;

            border: 1px solid #ddd;

            border-radius: 10px;

            margin-bottom: 20px;

        }

        button {

            width: 100%;

            padding: 15px;

            border: none;

            border-radius: 30px;

            background: #810B38;

            color: white;

            cursor: pointer;

            font-size: 16px;

        }

        .back {

            display: inline-block;

            margin-top: 20px;

            color: #810B38;

            text-decoration: none;

        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Tambah Tamu</h2>

        <form method="POST">

            <input
                type="text"
                name="nama"
                placeholder="Masukkan Nama Tamu"
                required>

            <button
                type="submit"
                name="simpan">

                Simpan

            </button>

        </form>

        <a
            href="index.php"
            class="back">

            ← Kembali

        </a>

    </div>

</body>

</html>