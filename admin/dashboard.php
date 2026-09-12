<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include "../config/koneksi.php";

// Total tamu
$totalTamu = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM tamu")
)['total'];

// Total hadir
$totalHadir = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM rsvp WHERE status='Hadir'")
)['total'];

// Total tidak hadir
$totalTidakHadir = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM rsvp WHERE status='Tidak Hadir'")
)['total'];

// Total rsvp
$totalRSVP = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM rsvp")
)['total'];

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {

            margin: 0;

            background: #F8F1EB;

            font-family: 'Poppins', sans-serif;

        }

        /* ===========================
HEADER
=========================== */

        header {

            background: linear-gradient(135deg, #810B38, #B51F59);

            color: white;

            padding: 25px 40px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            flex-wrap: wrap;

            box-shadow: 0 10px 30px rgba(0, 0, 0, .12);

        }

        .header-left h2 {

            font-size: 30px;

            margin-bottom: 8px;

            font-weight: 600;

        }

        .header-left h2 i {

            margin-right: 10px;

            color: #FFD166;

        }

        .header-left p {

            opacity: .9;

            font-size: 15px;

        }

        .header-right {

            display: flex;

            align-items: center;

            gap: 18px;

        }

        #clock {

            background: rgba(255, 255, 255, .18);

            padding: 12px 18px;

            border-radius: 15px;

            font-size: 15px;

            font-weight: 500;

            backdrop-filter: blur(10px);

        }

        .logout {

            text-decoration: none;

            background: white;

            color: #810B38;

            padding: 12px 24px;

            border-radius: 30px;

            font-weight: 600;

            transition: .3s;

        }

        .logout:hover {

            background: #FFE8F1;

            transform: translateY(-3px);

        }

        .logout i {

            margin-right: 8px;

        }

        /* CONTAINER */

        .container {

            padding: 40px;

        }

        /* ===========================
STATISTIK
=========================== */

        .dashboard-title {

            margin-top: 10px;
            margin-bottom: 35px;

        }

        .dashboard-title h1 {

            font-size: 34px;
            color: #810B38;
            margin-bottom: 10px;

        }

        .dashboard-title p {

            color: #777;
            font-size: 16px;

        }

        .stats-wrapper {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));

            gap: 25px;

            margin-bottom: 45px;

        }

        .stat-card {

            background: white;

            border-radius: 24px;

            padding: 30px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            box-shadow: 0 15px 35px rgba(0, 0, 0, .08);

            transition: .35s;

            overflow: hidden;

            position: relative;

        }

        .stat-card::before {

            content: "";

            position: absolute;

            left: 0;
            top: 0;

            width: 6px;
            height: 100%;

            background: #810B38;

        }

        .stat-card:hover {

            transform: translateY(-8px);

            box-shadow: 0 20px 40px rgba(129, 11, 56, .18);

        }

        .stat-left h2 {

            font-size: 42px;

            color: #810B38;

            margin-bottom: 8px;

        }

        .stat-left p {

            color: #666;

            font-size: 16px;

        }

        .stat-icon {

            width: 75px;

            height: 75px;

            border-radius: 50%;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 30px;

            color: white;

        }

        .icon-tamu {

            background: #810B38;

        }

        .icon-hadir {

            background: #2E7D32;

        }

        .icon-tidak {

            background: #D32F2F;

        }

        .icon-rsvp {

            background: #E67E22;

        }

        /* ===========================
MENU DASHBOARD
=========================== */

        .menu-title {

            font-size: 28px;

            color: #810B38;

            margin-bottom: 25px;

            font-weight: 600;

        }

        .card-wrapper {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));

            gap: 25px;

        }

        .card {

            background: white;

            border-radius: 24px;

            padding: 30px;

            text-decoration: none;

            color: #333;

            position: relative;

            overflow: hidden;

            box-shadow: 0 15px 35px rgba(0, 0, 0, .08);

            transition: .35s;

        }

        .card:hover {

            transform: translateY(-8px);

            box-shadow: 0 20px 45px rgba(129, 11, 56, .18);

        }

        .card::before {

            content: "";

            position: absolute;

            left: 0;

            top: 0;

            width: 100%;

            height: 5px;

            background: #810B38;

        }

        .card-icon {

            width: 70px;

            height: 70px;

            border-radius: 50%;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 28px;

            color: white;

            margin-bottom: 25px;

        }

        .bg-maroon {

            background: #810B38;

        }

        .bg-green {

            background: #2E7D32;

        }

        .bg-orange {

            background: #E67E22;

        }

        .bg-blue {

            background: #1565C0;

        }

        .card h3 {

            color: #810B38;

            font-size: 23px;

            margin-bottom: 12px;

        }

        .card p {

            color: #666;

            line-height: 1.7;

            margin-bottom: 30px;

        }

        .card-arrow {

            position: absolute;

            right: 25px;

            bottom: 25px;

            width: 45px;

            height: 45px;

            border-radius: 50%;

            background: #F7EFE8;

            display: flex;

            justify-content: center;

            align-items: center;

            color: #810B38;

            transition: .3s;

        }

        .card:hover .card-arrow {

            background: #810B38;

            color: white;

        }
    </style>

</head>

<body>

    <header>

        <div class="header-left">

            <h2>
                <i class="fa-solid fa-heart"></i>
                Wedding Invitation Admin
            </h2>

            <p>
                Selamat datang di halaman administrator.
                Kelola seluruh data undangan dengan mudah.
            </p>

        </div>

        <div class="header-right">

            <div id="clock"></div>

            <a href="logout.php" class="logout">

                <i class="fa-solid fa-right-from-bracket"></i>
                Logout

            </a>

        </div>

    </header>

    <div class="container">

        <div class="dashboard-title">

            <h1>
                Selamat Datang 👋
            </h1>

            <p>

                Kelola seluruh data undangan digital melalui dashboard ini.

            </p>

        </div>

        <div class="stats-wrapper">

            <div class="stat-card">

                <div class="stat-left">

                    <h2><?= $totalTamu ?></h2>

                    <p>Total Tamu</p>

                </div>

                <div class="stat-icon icon-tamu">

                    <i class="fa-solid fa-users"></i>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-left">

                    <h2><?= $totalHadir ?></h2>

                    <p>Tamu Hadir</p>

                </div>

                <div class="stat-icon icon-hadir">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-left">

                    <h2><?= $totalTidakHadir ?></h2>

                    <p>Tidak Hadir</p>

                </div>

                <div class="stat-icon icon-tidak">

                    <i class="fa-solid fa-circle-xmark"></i>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-left">

                    <h2><?= $totalRSVP ?></h2>

                    <p>Total RSVP</p>

                </div>

                <div class="stat-icon icon-rsvp">

                    <i class="fa-solid fa-envelope-open-text"></i>

                </div>

            </div>

        </div>

        <h2 class="menu-title">

            Menu Administrator

        </h2>

        <div class="card-wrapper">

            <a href="tamu/index.php" class="card">

                <div class="card-icon bg-maroon">

                    <i class="fa-solid fa-users"></i>

                </div>

                <h3>Data Tamu</h3>

                <p>

                    Kelola daftar tamu undangan beserta kode undangan digital.

                </p>

                <div class="card-arrow">

                    <i class="fa-solid fa-arrow-right"></i>

                </div>

            </a>

            <a href="rsvp/index.php" class="card">

                <div class="card-icon bg-green">

                    <i class="fa-solid fa-envelope-open-text"></i>

                </div>

                <h3>RSVP</h3>

                <p>

                    Lihat seluruh konfirmasi kehadiran dan ucapan tamu.

                </p>

                <div class="card-arrow">

                    <i class="fa-solid fa-arrow-right"></i>

                </div>

            </a>

            <a href="setting/index.php" class="card">

                <div class="card-icon bg-orange">

                    <i class="fa-solid fa-gear"></i>

                </div>

                <h3>Setting Website</h3>

                <p>

                    Atur nama mempelai, jadwal acara, lokasi, dan informasi website.

                </p>

                <div class="card-arrow">

                    <i class="fa-solid fa-arrow-right"></i>

                </div>

            </a>

            <a href="gallery/index.php" class="card">

                <div class="card-icon bg-blue">

                    <i class="fa-solid fa-images"></i>

                </div>

                <h3>Gallery</h3>

                <p>

                    Kelola seluruh foto galeri yang akan tampil pada website undangan.

                </p>

                <div class="card-arrow">

                    <i class="fa-solid fa-arrow-right"></i>

                </div>

            </a>

        </div>

        <script>
            function updateClock() {

                const now = new Date();

                const date = now.toLocaleDateString('id-ID', {

                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'

                });

                const time = now.toLocaleTimeString('id-ID');

                document.getElementById("clock").innerHTML =
                    date + "<br>" + time;

            }

            setInterval(updateClock, 1000);

            updateClock();
        </script>

</body>

</html>