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

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {

            background: #F5F5F5;

        }

        /* HEADER */

        header {

            background: #810B38;

            color: white;

            padding: 20px 40px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }

        header h2 {

            font-size: 24px;

        }

        .logout {

            text-decoration: none;

            color: white;

            background: #A51C50;

            padding: 10px 20px;

            border-radius: 30px;

        }

        /* CONTAINER */

        .container {

            padding: 40px;

        }

        /* ==========================
STATISTIK
========================== */

        .stats-wrapper {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));

            gap: 25px;

            margin: 35px 0;

        }

        .stat-card {

            background: white;

            border-radius: 20px;

            padding: 30px;

            text-align: center;

            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);

            transition: .3s;

        }

        .stat-card:hover {

            transform: translateY(-5px);

        }

        .stat-icon {

            font-size: 45px;

            margin-bottom: 15px;

        }

        .stat-card h2 {

            font-size: 40px;

            color: #810B38;

            margin-bottom: 10px;

        }

        .stat-card p {

            color: #666;

            font-size: 16px;

        }

        /* CARD */

        .card-wrapper {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));

            gap: 25px;

            margin-top: 30px;

        }

        .card {

            background: white;

            border-radius: 20px;

            padding: 30px;

            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);

            transition: .3s;

            text-align: center;

        }

        .card:hover {

            transform: translateY(-5px);

        }

        .icon {

            font-size: 50px;

            margin-bottom: 20px;

        }

        .card h3 {

            margin-bottom: 15px;

            color: #810B38;

        }

        .card p {

            color: #666;

        }

        .card {

            text-decoration: none;

            color: black;

        }
    </style>

</head>

<body>

    <header>

        <h2>Dashboard Admin</h2>

        <a href="logout.php" class="logout">

            Logout

        </a>

    </header>

    <div class="container">

        <h1>Selamat Datang 👋</h1>

        <p>
            Silakan pilih menu yang ingin dikelola.
        </p>

        <div class="stats-wrapper">

            <div class="stat-card">

                <div class="stat-icon">👥</div>

                <h2><?= $totalTamu ?></h2>

                <p>Total Tamu</p>

            </div>

            <div class="stat-card">

                <div class="stat-icon">✅</div>

                <h2><?= $totalHadir ?></h2>

                <p>Hadir</p>

            </div>

            <div class="stat-card">

                <div class="stat-icon">❌</div>

                <h2><?= $totalTidakHadir ?></h2>

                <p>Tidak Hadir</p>

            </div>

            <div class="stat-card">

                <div class="stat-icon">💌</div>

                <h2><?= $totalRSVP ?></h2>

                <p>Total RSVP</p>

            </div>

        </div>

        <div class="card-wrapper">

            <a href="tamu/index.php" class="card">

                <div class="icon">👥</div>

                <h3>Data Tamu</h3>

                <p>Kelola daftar tamu undangan.</p>

            </a>

            <a href="rsvp/index.php" class="card">

                <div class="icon">💌</div>

                <h3>RSVP</h3>

                <p>Lihat daftar konfirmasi kehadiran.</p>

            </a>

            <a href="setting/index.php" class="card">

                <div class="icon">⚙️</div>

                <h3>Setting</h3>

                <p>Kelola informasi website undangan.</p>

            </a>

            <a href="gallery/index.php" class="card">

                <div class="icon">🖼️</div>

                <h3>Gallery</h3>

                <p>Kelola foto gallery website.</p>

            </a>

        </div>

    </div>

</body>

</html>