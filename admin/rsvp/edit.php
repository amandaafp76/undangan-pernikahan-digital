<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rsvp WHERE id='$id'"));

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $jumlah = mysqli_real_escape_string($conn, $_POST['jumlah']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    mysqli_query($conn, "UPDATE rsvp SET nama='$nama', status='$status', jumlah='$jumlah', pesan='$pesan' WHERE id='$id'");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit RSVP</title>
    <style>
        body {
            background: #f5f5f5;
            font-family: Arial;
        }

        .container {
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
        }

        h2 {
            color: #810B38;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: 600;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background: #810B38;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #a30e46;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #810B38;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Edit RSVP</h2>
        <form method="POST">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

            <label>Status</label>
            <select name="status">
                <option value="Hadir" <?= $data['status'] == 'Hadir' ? 'selected' : '' ?>>Hadir</option>
                <option value="Tidak Hadir" <?= $data['status'] == 'Tidak Hadir' ? 'selected' : '' ?>>Tidak Hadir</option>
            </select>

            <label>Jumlah Tamu</label>
            <input type="number" name="jumlah" value="<?= htmlspecialchars($data['jumlah']) ?>" min="1" required>

            <label>Ucapan & Doa</label>
            <textarea name="pesan" rows="4" required><?= htmlspecialchars($data['pesan']) ?></textarea>

            <button type="submit" name="update">Simpan Perubahan</button>
        </form>
        <a href="index.php" class="kembali">← Kembali ke Data RSVP</a>
    </div>
</body>

</html>