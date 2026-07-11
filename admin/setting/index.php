<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM setting LIMIT 1")
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Setting Website</title>

    <style>
        .success {

            background: #d4edda;

            color: #155724;

            padding: 15px;

            border-radius: 10px;

            margin-bottom: 20px;

            border: 1px solid #c3e6cb;

        }
    </style>

</head>

<body>

    <h2>Setting Website</h2>

    <?php if (isset($_GET['success'])) { ?>

        <div class="success">

            Data berhasil diperbarui.

        </div>

    <?php } ?>

    <form action="update.php" method="POST">

        <p>Nama Pria</p>

        <input
            type="text"
            name="nama_pria"
            value="<?= $data['nama_pria']; ?>">

        <br><br>

        <p>Nama Wanita</p>

        <input
            type="text"
            name="nama_wanita"
            value="<?= $data['nama_wanita']; ?>">

        <br><br>

        <label>Ayah Mempelai Pria</label>

        <input
            type="text"
            name="ayah_pria"
            value="<?= htmlspecialchars($data['ayah_pria']) ?>">

        <label>Ibu Mempelai Pria</label>

        <input
            type="text"
            name="ibu_pria"
            value="<?= htmlspecialchars($data['ibu_pria']) ?>">

        <br><br>

        <label>Ayah Mempelai Wanita</label>

        <input
            type="text"
            name="ayah_wanita"
            value="<?= htmlspecialchars($data['ayah_wanita']) ?>">

        <label>Ibu Mempelai Wanita</label>

        <input
            type="text"
            name="ibu_wanita"
            value="<?= htmlspecialchars($data['ibu_wanita']) ?>">

        <br><br>

        <label>Tanggal Akad</label>

        <input
            type="date"
            name="tanggal_akad"
            value="<?= $data['tanggal_akad'] ?>">

        <label>Jam Akad</label>

        <input
            type="time"
            name="jam_akad"
            value="<?= $data['jam_akad'] ?>">

        <label>Tanggal Resepsi</label>

        <input
            type="date"
            name="tanggal_resepsi"
            value="<?= $data['tanggal_resepsi'] ?>">

        <label>Jam Resepsi</label>

        <input
            type="time"
            name="jam_resepsi"
            value="<?= $data['jam_resepsi'] ?>">

        <br><br>

        <label>Alamat</label>

        <textarea
            name="alamat"><?= htmlspecialchars($data['alamat']) ?></textarea>

        <label>Google Maps</label>

        <textarea
            name="google_maps"><?= htmlspecialchars($data['google_maps']) ?></textarea>

        <br><br>

        <label>Nama Bank</label>

        <input
            type="text"
            name="bank"
            value="<?= htmlspecialchars($data['bank']) ?>">

        <label>Nomor Rekening</label>

        <input
            type="text"
            name="rekening"
            value="<?= htmlspecialchars($data['rekening']) ?>">

        <label>Atas Nama</label>

        <input
            type="text"
            name="atas_nama"
            value="<?= htmlspecialchars($data['atas_nama']) ?>">

        <br><br>

        <label>Salam Pembuka</label>

        <textarea
            name="salam"><?= htmlspecialchars($data['salam']) ?></textarea>

        <label>Ayat Al-Qur'an</label>

        <textarea
            name="ayat"><?= htmlspecialchars($data['ayat']) ?></textarea>

        <br><br>

        <label>Nama File Musik</label>

        <input
            type="text"
            name="musik"
            value="<?= htmlspecialchars($data['musik']) ?>">

        <button type="submit">

            Simpan

        </button>

    </form>

</body>

</html>