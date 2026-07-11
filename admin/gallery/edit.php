<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

$id = (int)$_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT *
        FROM gallery
        WHERE id='$id'
    ")
);

if (!$data) {
    die("Data tidak ditemukan.");
}

if (isset($_POST['simpan'])) {

    $urutan = (int)$_POST['urutan'];

    // Jika upload foto baru
    if ($_FILES['foto']['error'] == 0) {

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {

            $namaBaru = time() . "_" . uniqid() . "." . $ext;

            move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                "../../uploads/gallery/" . $namaBaru
            );

            // Hapus foto lama
            if (file_exists("../../uploads/gallery/" . $data['foto'])) {
                unlink("../../uploads/gallery/" . $data['foto']);
            }

            mysqli_query($conn, "
                UPDATE gallery
                SET
                    foto='$namaBaru',
                    urutan='$urutan'
                WHERE id='$id'
            ");
        }
    } else {

        mysqli_query($conn, "
            UPDATE gallery
            SET urutan='$urutan'
            WHERE id='$id'
        ");
    }

    header("Location:index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Gallery</title>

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

            margin-bottom: 25px;

            color: #810B38;

        }

        img {

            width: 100%;
            max-height: 250px;

            object-fit: cover;

            border-radius: 15px;

            margin-bottom: 20px;

        }

        input {

            width: 100%;

            padding: 15px;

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

            color: #810B38;

            text-decoration: none;

        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Edit Gallery</h2>

        <img src="../../uploads/gallery/<?= $data['foto']; ?>">

        <form
            method="POST"
            enctype="multipart/form-data">

            <label>Ganti Foto (Opsional)</label>

            <input
                type="file"
                name="foto"
                accept=".jpg,.jpeg,.png,.webp">

            <label>Urutan</label>

            <input
                type="number"
                name="urutan"
                value="<?= $data['urutan']; ?>"
                required>

            <button
                type="submit"
                name="simpan">

                Simpan Perubahan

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