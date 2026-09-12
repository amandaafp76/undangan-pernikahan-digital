<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

$message = '';

if (isset($_POST['import'])) {
    $nama_list = explode("\n", $_POST['nama_list']);
    $nama_list = array_filter(array_map('trim', $nama_list));

    $sukses = 0;
    foreach ($nama_list as $nama) {
        if (!empty($nama)) {
            $kode = strtoupper(substr(md5(uniqid()), 0, 5));
            $nama = mysqli_real_escape_string($conn, $nama);
            mysqli_query($conn, "INSERT INTO tamu(nama, kode) VALUES('$nama', '$kode')");
            $sukses++;
        }
    }

    $message = "Berhasil import $sukses tamu!";
}

$data = mysqli_query($conn, "SELECT COUNT(*) as total FROM tamu");
$total = mysqli_fetch_assoc($data)['total'];
?>

<!DOCTYPE html>
<html>

<head>
    <title>Import Tamu</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            background: #f5f0eb;
            padding: 40px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #810B38;
            margin-bottom: 20px;
        }

        textarea {
            width: 100%;
            height: 300px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
        }

        .btn {
            background: #810B38;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            margin-top: 15px;
            font-size: 16px;
        }

        .btn:hover {
            background: #5f0729;
        }

        .info {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .total {
            font-size: 18px;
            color: #810B38;
            font-weight: bold;
        }

        .back {
            color: #810B38;
            text-decoration: none;
            margin-left: 15px;
        }

        .tips {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .tips ul {
            margin-left: 20px;
            line-height: 2;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>📥 Import Tamu Massal</h2>

        <div class="info">
            <strong>Total Tamu Saat Ini:</strong> <span class="total"><?= $total ?></span>
            <br>
            <small>Format: satu nama per baris</small>
        </div>

        <?php if ($message): ?>
            <div style="background:#d4edda; padding:15px; border-radius:10px; margin-bottom:20px;">
                ✅ <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <textarea name="nama_list" placeholder="Masukkan nama tamu, satu per baris&#10;Contoh:&#10;Ahmad Fauzi&#10;Siti Rahayu&#10;Budi Santoso"></textarea>
            <br>
            <button type="submit" name="import" class="btn">
                <i class="fa-solid fa-upload"></i> Import Tamu
            </button>
            <a href="index.php" class="back">← Kembali</a>
        </form>

        <div class="tips">
            <h4>💡 Tips:</h4>
            <ul>
                <li>Gunakan format: <strong>Nama Lengkap</strong> (satu per baris)</li>
                <li>Bisa copy dari Excel/Google Sheets</li>
                <li>Maksimal 500 nama per import</li>
                <li>Setiap tamu akan mendapat kode unik otomatis</li>
            </ul>
        </div>
    </div>
</body>

</html>