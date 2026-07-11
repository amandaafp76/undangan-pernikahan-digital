<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

if (isset($_POST['simpan'])) {

    $urutan = (int) $_POST['urutan'];

    $namaFile = $_FILES['foto']['name'];
    $tmpFile  = $_FILES['foto']['tmp_name'];
    $error    = $_FILES['foto']['error'];

    if ($error == 0) {

        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {

            $namaBaru = time() . "_" . uniqid() . "." . $ext;

            move_uploaded_file(
                $tmpFile,
                "../../uploads/gallery/" . $namaBaru
            );

            mysqli_query($conn, "
                INSERT INTO gallery(foto, urutan)
                VALUES('$namaBaru','$urutan')
            ");

            header("Location: index.php");
            exit;
        }

        $pesan = "Format file harus JPG, JPEG, PNG, atau WEBP.";
    } else {

        $pesan = "Silakan pilih foto terlebih dahulu.";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Upload Gallery</title>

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

            padding: 14px;

            margin-bottom: 20px;

            border: 1px solid #ddd;

            border-radius: 10px;

        }

        button {

            width: 100%;

            padding: 15px;

            border: none;

            border-radius: 30px;

            background: #810B38;

            color: white;

            cursor: pointer;

        }

        .back {

            display: inline-block;

            margin-top: 20px;

            text-decoration: none;

            color: #810B38;

        }

        .error {

            color: red;

            margin-bottom: 20px;

        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Upload Foto Gallery</h2>

        <?php if (isset($pesan)) { ?>

            <p class="error"><?= $pesan ?></p>

        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <label>Foto</label>

            <input
                type="file"
                name="foto"
                accept=".jpg,.jpeg,.png,.webp"
                required>

            <label>Urutan</label>

            <input
                type="number"
                name="urutan"
                value="1"
                min="1"
                required>

            <button
                type="submit"
                name="simpan">

                Upload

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