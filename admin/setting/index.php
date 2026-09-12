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

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }

        body {

            font-family: 'Poppins', sans-serif;

            background: #F8F1EB;

            color: #333;

        }

        /* HEADER */

        .page-header {

            background: linear-gradient(135deg, #810B38, #B51F59);

            color: white;

            padding: 30px 45px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            flex-wrap: wrap;

            box-shadow: 0 10px 30px rgba(0, 0, 0, .12);

        }

        .page-header h2 {

            font-size: 30px;

            font-weight: 600;

        }

        .page-header h2 i {

            margin-right: 10px;

            color: #FFD166;

        }

        .page-header p {

            margin-top: 8px;

            opacity: .9;

        }

        .back-button {

            text-decoration: none;

            background: white;

            color: #810B38;

            padding: 12px 22px;

            border-radius: 30px;

            font-weight: 600;

            transition: .3s;

        }

        .back-button:hover {

            background: #FFE8F1;

            transform: translateY(-3px);

        }

        /* CONTAINER */

        .container {

            width: 95%;

            max-width: 1100px;

            margin: 35px auto;

        }

        /* CARD */

        .form-card {

            background: white;

            border-radius: 25px;

            padding: 40px;

            box-shadow: 0 15px 35px rgba(0, 0, 0, .08);

        }

        /* SUCCESS */

        .success {

            background: #EAF7EE;

            color: #2E7D32;

            border-left: 5px solid #2E7D32;

            padding: 18px 22px;

            border-radius: 15px;

            margin-bottom: 30px;

        }

        /* ===========================
FORM
=========================== */

        .form-grid {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 25px;

            margin-bottom: 35px;

        }

        .form-group {

            display: flex;

            flex-direction: column;

        }

        .form-group.full {

            grid-column: 1/3;

        }

        .form-group label {

            margin-bottom: 8px;

            font-weight: 600;

            color: #810B38;

        }

        .form-group input,
        .form-group textarea {

            padding: 14px 18px;

            border: 1px solid #DDD;

            border-radius: 12px;

            font-size: 15px;

            font-family: 'Poppins', sans-serif;

            transition: .3s;

        }

        .form-group textarea {

            resize: vertical;

            min-height: 120px;

        }

        .form-group input:focus,
        .form-group textarea:focus {

            border-color: #810B38;

            box-shadow: 0 0 0 4px rgba(129, 11, 56, .12);

            outline: none;

        }

        /* ===========================
SECTION
=========================== */

        .form-section {

            margin-bottom: 40px;

        }

        .section-title {

            display: flex;

            align-items: center;

            gap: 10px;

            margin-bottom: 20px;

            padding-bottom: 12px;

            border-bottom: 2px solid #F1E2D1;

        }

        .section-title i {

            width: 45px;
            height: 45px;

            background: #810B38;

            color: white;

            border-radius: 50%;

            display: flex;

            justify-content: center;
            align-items: center;

            font-size: 18px;

        }

        .section-title h3 {

            color: #810B38;

            font-size: 22px;

        }

        .section-title p {

            color: #777;

            font-size: 14px;

        }

        /* ===========================
BUTTON
=========================== */

        .button-area {

            display: flex;

            justify-content: flex-end;

            margin-top: 40px;

        }

        button {

            background: linear-gradient(135deg, #810B38, #B51F59);

            color: white;

            border: none;

            padding: 16px 38px;

            border-radius: 50px;

            font-size: 16px;

            font-weight: 600;

            cursor: pointer;

            transition: .35s;

            box-shadow: 0 12px 25px rgba(129, 11, 56, .25);

        }

        button:hover {

            transform: translateY(-4px);

            box-shadow: 0 18px 35px rgba(129, 11, 56, .35);

        }

        button i {

            margin-right: 10px;

        }


        /* ===========================
INPUT SIZE
=========================== */

        input,
        textarea {

            width: 100%;

        }

        textarea {

            line-height: 1.7;

        }


        /* ===========================
RESPONSIVE
=========================== */

        @media(max-width:900px) {

            .form-grid {

                grid-template-columns: 1fr;

            }

            .form-group.full {

                grid-column: auto;

            }

            .page-header {

                padding: 25px;

                flex-direction: column;

                align-items: flex-start;

                gap: 20px;

            }

            .container {

                width: 92%;

            }

            .form-card {

                padding: 25px;

            }

        }

        @media(max-width:600px) {

            .page-header h2 {

                font-size: 24px;

            }

            .section-title h3 {

                font-size: 19px;

            }

            .section-title {

                align-items: flex-start;

            }

            .button-area {

                justify-content: center;

            }

            button {

                width: 100%;

            }

        }
    </style>

</head>

<body>

    <div class="page-header">

        <div>

            <h2>

                <i class="fa-solid fa-gear"></i>

                Setting Website

            </h2>

            <p>

                Kelola seluruh informasi yang ditampilkan pada website undangan.

            </p>

        </div>

        <a href="../dashboard.php" class="back-button">

            <i class="fa-solid fa-arrow-left"></i>

            Dashboard

        </a>

    </div>

    <div class="container">

        <div class="form-card">

            <?php if (isset($_GET['success'])) { ?>

                <div class="success">

                    Data berhasil diperbarui.

                </div>

            <?php } ?>

            <form action="update.php" method="POST">

                <div class="form-section">

                    <div class="section-title">

                        <i class="fa-solid fa-heart"></i>

                        <div>

                            <h3>Data Mempelai</h3>

                            <p>Informasi nama kedua mempelai.</p>

                        </div>

                    </div>

                    <div class="form-grid">

                        <div class="form-group">

                            <label>Nama Mempelai Pria</label>

                            <input
                                type="text"
                                name="nama_pria"
                                value="<?= htmlspecialchars($data['nama_pria']) ?>">

                        </div>

                        <div class="form-group">

                            <label>Nama Mempelai Wanita</label>

                            <input
                                type="text"
                                name="nama_wanita"
                                value="<?= htmlspecialchars($data['nama_wanita']) ?>">

                        </div>

                    </div>

                </div>

                <div class="form-grid">

                    <div class="form-group">

                        <label>Ayah Mempelai Pria</label>

                        <input
                            type="text"
                            name="ayah_pria"
                            value="<?= htmlspecialchars($data['ayah_pria']) ?>">

                    </div>

                    <div class="form-group">

                        <label>Ibu Mempelai Pria</label>

                        <input
                            type="text"
                            name="ibu_pria"
                            value="<?= htmlspecialchars($data['ibu_pria']) ?>">

                    </div>

                    <div class="form-group">

                        <label>Ayah Mempelai Wanita</label>

                        <input
                            type="text"
                            name="ayah_wanita"
                            value="<?= htmlspecialchars($data['ayah_wanita']) ?>">

                    </div>

                    <div class="form-group">

                        <label>Ibu Mempelai Wanita</label>

                        <input
                            type="text"
                            name="ibu_wanita"
                            value="<?= htmlspecialchars($data['ibu_wanita']) ?>">

                    </div>

                </div>

                <div class="form-section">

                    <div class="section-title">

                        <i class="fa-solid fa-calendar-days"></i>

                        <div>

                            <h3>Jadwal Acara</h3>

                            <p>Atur tanggal dan waktu pelaksanaan akad maupun resepsi.</p>

                        </div>

                    </div>

                    <div class="form-grid">

                        <div class="form-group">

                            <label>Tanggal Akad</label>

                            <input
                                type="date"
                                name="tanggal_akad"
                                value="<?= $data['tanggal_akad'] ?>">

                        </div>

                        <div class="form-group">

                            <label>Jam Akad</label>

                            <input
                                type="time"
                                name="jam_akad"
                                value="<?= $data['jam_akad'] ?>">

                        </div>

                        <div class="form-group">

                            <label>Tanggal Resepsi</label>

                            <input
                                type="date"
                                name="tanggal_resepsi"
                                value="<?= $data['tanggal_resepsi'] ?>">

                        </div>

                        <div class="form-group">

                            <label>Jam Resepsi</label>

                            <input
                                type="time"
                                name="jam_resepsi"
                                value="<?= $data['jam_resepsi'] ?>">

                        </div>

                    </div>

                </div>

                <div class="form-section">

                    <div class="section-title">

                        <i class="fa-solid fa-location-dot"></i>

                        <div>

                            <h3>Lokasi Acara</h3>

                            <p>Masukkan alamat lengkap beserta link Google Maps.</p>

                        </div>

                    </div>

                    <div class="form-grid">

                        <div class="form-group full">

                            <label>Alamat Acara</label>

                            <textarea
                                name="alamat"><?= htmlspecialchars($data['alamat']) ?></textarea>

                        </div>

                        <div class="form-group full">

                            <label>Google Maps</label>

                            <textarea
                                name="google_maps"><?= htmlspecialchars($data['google_maps']) ?></textarea>

                        </div>

                    </div>

                </div>

                <div class="form-section">

                    <div class="section-title">

                        <i class="fa-solid fa-wallet"></i>

                        <div>

                            <h3>Amplop Digital</h3>

                            <p>Informasi rekening yang akan ditampilkan pada undangan.</p>

                        </div>

                    </div>

                    <div class="form-grid">

                        <div class="form-group">

                            <label>Nama Bank</label>

                            <input
                                type="text"
                                name="bank"
                                value="<?= htmlspecialchars($data['bank']) ?>">

                        </div>

                        <div class="form-group">

                            <label>Nomor Rekening</label>

                            <input
                                type="text"
                                name="rekening"
                                value="<?= htmlspecialchars($data['rekening']) ?>">

                        </div>

                        <div class="form-group full">

                            <label>Atas Nama</label>

                            <input
                                type="text"
                                name="atas_nama"
                                value="<?= htmlspecialchars($data['atas_nama']) ?>">

                        </div>

                    </div>

                </div>

                <div class="form-section">

                    <div class="section-title">

                        <i class="fa-solid fa-book-open"></i>

                        <div>

                            <h3>Konten Undangan</h3>

                            <p>Isi salam pembuka dan ayat Al-Qur'an yang ditampilkan.</p>

                        </div>

                    </div>

                    <div class="form-grid">

                        <div class="form-group full">

                            <label>Salam Pembuka</label>

                            <textarea
                                name="salam"><?= htmlspecialchars($data['salam']) ?></textarea>

                        </div>

                        <div class="form-group full">

                            <label>Ayat Al-Qur'an</label>

                            <textarea
                                name="ayat"><?= htmlspecialchars($data['ayat']) ?></textarea>

                        </div>

                    </div>

                </div>

                <div class="form-section">

                    <div class="section-title">

                        <i class="fa-solid fa-music"></i>

                        <div>

                            <h3>Musik Undangan</h3>

                            <p>Masukkan nama file musik yang digunakan pada website.</p>

                        </div>

                    </div>

                    <div class="form-grid">

                        <div class="form-group full">

                            <label>Nama File Musik</label>

                            <input
                                type="text"
                                name="musik"
                                placeholder="contoh : musik.mp3"
                                value="<?= htmlspecialchars($data['musik']) ?>">

                        </div>

                    </div>

                </div>

                <div class="button-area">

                    <button type="submit">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>
</body>

</html>