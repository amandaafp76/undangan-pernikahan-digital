<?php

include "config/koneksi.php";

// Ambil data setting
$setting = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM setting LIMIT 1")
);

// Ambil data tamu jika ada kode
$tamu = null;

if (isset($_GET['to'])) {

    $kode = mysqli_real_escape_string($conn, $_GET['to']);

    $result = mysqli_query($conn, "
        SELECT *
        FROM tamu
        WHERE kode='$kode'
        LIMIT 1
    ");

    if (mysqli_num_rows($result) > 0) {

        $tamu = mysqli_fetch_assoc($result);
    }
}

?>
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Undangan Pernikahan
    </title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <!-- ================= COVER ================= -->

    <section id="cover">

        <div class="cover-overlay"></div>

        <div class="cover-content">

            <img src="assets/images/logo-jawa.png" class="logo">

            <h4>The Wedding Of</h4>

            <h1>
                <?= htmlspecialchars($setting['nama_pria']) ?>
                &
                <?= htmlspecialchars($setting['nama_wanita']) ?>
            </h1>

            <p>
                <?= date('d F Y', strtotime($setting['tanggal_akad'])) ?>
            </p>

            <div class="guest-name">

                <small>Kepada Yth.</small>

                <h3>

                    <?php
                    if ($tamu) {
                        echo htmlspecialchars($tamu['nama']);
                    } else {
                        echo "Bapak/Ibu/Saudara/i";
                    }
                    ?>

                </h3>

            </div>

            <button class="main-button" id="openInvitation">

                Buka Undangan

            </button>

        </div>

    </section>

    <!-- ================= ISI UNDANGAN ================= -->

    <main id="mainContent">

        <!-- HERO -->

        <section id="hero">

            <div class="hero-content">

                <h4>The Wedding Of</h4>

                <h1>
                    <?= htmlspecialchars($setting['nama_pria']) ?>
                    <br>
                    &
                    <br>
                    <?= htmlspecialchars($setting['nama_wanita']) ?>
                </h1>

                <p>
                    <?= date('d F Y', strtotime($setting['tanggal_akad'])) ?>
                </p>

            </div>

        </section>

        <!-- SALAM -->

        <section id="salam" class="fade-section">

            <h2>Assalamu'alaikum Wr. Wb.</h2>

            <p>

                Dengan memohon rahmat dan ridho Allah SWT.

                Kami mengundang Bapak/Ibu/Saudara/i

                untuk hadir dalam acara pernikahan kami.

            </p>

        </section>

        <!-- AYAT -->

        <section id="ayat" class="fade-section">

            <h2>QS. Ar-Rum : 21</h2>

            <p>

                Dan di antara tanda-tanda kekuasaan-Nya

                Dia menciptakan pasangan hidup untukmu.

            </p>

        </section>

        <!-- MEMPELAI -->

        <section id="couple" class="fade-section">

            <h2>Mempelai</h2>

            <div class="couple-wrapper">

                <!-- Groom -->

                <div class="couple-card">

                    <img
                        src="assets/images/pengantin-pria.png"
                        alt="Alif">

                    <h3><?= htmlspecialchars($setting['nama_pria']) ?></h3>

                    <p>Putra Pertama dari</p>

                    <strong>
                        <?= htmlspecialchars($setting['ayah_pria']) ?>
                        &
                        <?= htmlspecialchars($setting['ibu_pria']) ?>
                    </strong>

                    <a href="https://www.instagram.com/mhmdalif_fauzi/?utm_source=ig_web_button_share_sheet" class="instagram">

                        📷 @alif

                    </a>

                </div>

                <div class="love-icon">

                    ❤

                </div>

                <!-- Bride -->

                <div class="couple-card">

                    <img
                        src="assets/images/pengantin-wanita.jpg"
                        alt="Dwi">

                    <h3><?= htmlspecialchars($setting['nama_wanita']) ?></h3>

                    <p>Putri Pertama dari</p>

                    <strong>
                        <?= htmlspecialchars($setting['ayah_wanita']) ?>
                        &
                        <?= htmlspecialchars($setting['ibu_wanita']) ?>
                    </strong>

                    <a href="https://www.instagram.com/_dwikurnia06?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="instagram">

                        📷 @dwi

                    </a>

                </div>

            </div>

        </section>

        <!-- COUNTDOWN -->

        <section id="countdown" class="fade-section">

            <h2>Menuju Hari Bahagia</h2>

            <p class="countdown-text">

                Kami menantikan kehadiran Anda
                pada hari yang istimewa ini.

            </p>

            <div class="countdown-box">

                <div class="count-item">

                    <span id="days">0</span>

                    <small>Hari</small>

                </div>

                <div class="count-item">

                    <span id="hours">0</span>

                    <small>Jam</small>

                </div>

                <div class="count-item">

                    <span id="minutes">0</span>

                    <small>Menit</small>

                </div>

                <div class="count-item">

                    <span id="seconds">0</span>

                    <small>Detik</small>

                </div>

            </div>

        </section>

        <!-- ACARA -->

        <section id="event">

            <h2>Detail Acara</h2>

            <div class="event-wrapper">

                <!-- Akad -->

                <div class="event-card">

                    <div class="event-icon">
                        📿
                    </div>

                    <h3>Akad Nikah</h3>

                    <p>
                        📅
                        <?= date('d F Y', strtotime($setting['tanggal_akad'])) ?>
                    </p>

                    <p>
                        🕗
                        <?= date('H.i', strtotime($setting['jam_akad'])) ?> WIB
                    </p>

                    <p>
                        📍
                        <?= nl2br(htmlspecialchars($setting['alamat'])) ?>
                    </p>

                    <a
                        href="<?= htmlspecialchars($setting['google_maps']) ?>"
                        target="_blank"
                        class="event-button">

                        Lihat Lokasi

                    </a>

                </div>

                <!-- Resepsi -->

                <div class="event-card" class="fade-section">

                    <div class="event-icon">
                        🎉
                    </div>

                    <h3>Resepsi</h3>

                    <p>
                        📅
                        <?= date('d F Y', strtotime($setting['tanggal_resepsi'])) ?>
                    </p>

                    <p>
                        🕚
                        <?= date('H.i', strtotime($setting['jam_resepsi'])) ?> WIB
                    </p>

                    <p>
                        📍
                        <?= nl2br(htmlspecialchars($setting['alamat'])) ?>
                    </p>

                    <a
                        href="<?= htmlspecialchars($setting['google_maps']) ?>"
                        target="_blank"
                        class="event-button">

                        Lihat Lokasi

                    </a>

                </div>

            </div>

        </section>

        <!-- GALERI -->

        <section id="gallery" class="fade-section">

            <h2>Gallery</h2>

            <div class="gallery-wrapper">

                <?php

                $gallery = mysqli_query($conn, "
            SELECT *
            FROM gallery
            ORDER BY urutan ASC
        ");

                while ($g = mysqli_fetch_assoc($gallery)) {

                ?>

                    <img
                        src="uploads/gallery/<?= htmlspecialchars($g['foto']) ?>"
                        class="gallery-item"
                        alt="Gallery">

                <?php } ?>

            </div>

        </section>

        <!-- LIGHTBOX -->

        <div id="lightbox">

            <span id="closeLightbox">✕</span>

            <div class="lightbox-content">

                <button id="prevImage">❮</button>

                <img id="lightboxImage" src="" alt="Gallery">

                <button id="nextImage">❯</button>

            </div>

        </div>

        <!-- LOKASI -->

        <section id="location" class="fade-section">

            <h2>Lokasi Acara</h2>

            <p>

                <?= nl2br(htmlspecialchars($setting['alamat'])) ?>

            </p>

            <div class="map-box">

                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3955.439914610673!2d111.6542056!3d-7.5269022!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e79c70023e80739%3A0xf92ce9f6a82d95b6!2sAMANDA%20fried%20chicken%20(%20AYAM%20GEPREK%20)!5e0!3m2!1sid!2sid!4v1783780199759!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>

            </div>

            <a
                href="https://maps.app.goo.gl/UKfCz4Gy1TGDdfUG9"
                target="_blank"
                class="map-button">

                📍 Buka Google Maps

            </a>

        </section>

        <!-- GIFT -->

        <section id="gift" class="fade-section">

            <h2>Wedding Gift</h2>

            <div class="gift-card">

                <h3>Bank BCA</h3>

                <p id="rekening">
                    1234567890
                </p>

                <button class="main-button"
                    id="copyButton"
                    data-rekening="1234567890">

                    Salin Nomor Rekening

                </button>

            </div>

        </section>

        <!-- RSVP -->

        <section id="rsvp" class="fade-section">

            <h2>RSVP</h2>

            <form id="rsvpForm">

                <input

                    type="text"

                    name="nama"

                    placeholder="Nama"

                    required>

                <br><br>

                <select name="status">

                    <option value="Hadir">Hadir</option>

                    <option value="Tidak Hadir">Tidak Hadir</option>

                </select>

                <br><br>

                <input
                    type="number"
                    name="jumlah"
                    value="1"
                    min="1">

                <br><br>

                <textarea
                    name="pesan"
                    placeholder="Ucapan"></textarea>

                <br><br>

                <button class="main-button" type="submit">

                    Kirim

                </button>

            </form>

        </section>

        <!-- UCAPAN -->

        <?php

        include "config/koneksi.php";

        $data = mysqli_query($conn, "
            SELECT *
            FROM rsvp
            ORDER BY created_at DESC
            ");

        ?>

        <section id="wishes" class="fade-section">

            <h2>Ucapan & Doa</h2>

            <div id="wishContainer">

                <?php while ($row = mysqli_fetch_assoc($data)) { ?>

                    <div class="wish-card">

                        <h4><?= htmlspecialchars($row['nama']) ?></h4>

                        <p><?= htmlspecialchars($row['pesan']) ?></p>

                        <small><?= htmlspecialchars($row['status']) ?></small>

                    </div>

                <?php } ?>

            </div>

        </section>

        <!-- ===========================
        BOTTOM NAVIGATION
        =========================== -->

        <nav id="bottomNav">

            <a href="#hero">
                <span>🏠</span>
                <small>Home</small>
            </a>

            <a href="#couple">
                <span>❤️</span>
                <small>Mempelai</small>
            </a>

            <a href="#event">
                <span>📅</span>
                <small>Acara</small>
            </a>

            <a href="#gallery">
                <span>🖼️</span>
                <small>Galeri</small>
            </a>

            <a href="#location">
                <span>📍</span>
                <small>Lokasi</small>
            </a>

            <a href="#gift">
                <span>🎁</span>
                <small>Gift</small>
            </a>

            <a href="#rsvp">
                <span>💌</span>
                <small>RSVP</small>
            </a>

        </nav>

        <!-- MUSIC -->

        <audio id="music" loop>

            <source src="assets/music/wedding.mp3" type="audio/mp3">

        </audio>

        <div id="musicButton">

            🎵

        </div>

        <script src="assets/js/script.js"></script>

    </main>

</body>

</html>