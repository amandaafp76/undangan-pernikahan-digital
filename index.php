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

        <img src="assets/images/logo-jawa.png" class="logo">

        <h4>The Wedding Of</h4>

        <h1>Alif & Dwi</h1>

        <p>19 November 2026</p>

        <button class="main-button" id="openInvitation">

            Buka Undangan

        </button>

    </section>

    <!-- ================= ISI UNDANGAN ================= -->

    <main id="mainContent">

        <!-- HERO -->

        <section id="hero">

            <h1>Alif & Dwi</h1>

            <p>19 November 2026</p>

        </section>

        <!-- SALAM -->

        <section id="salam">

            <h2>Assalamu'alaikum Wr. Wb.</h2>

            <p>

                Dengan memohon rahmat dan ridho Allah SWT.

                Kami mengundang Bapak/Ibu/Saudara/i

                untuk hadir dalam acara pernikahan kami.

            </p>

        </section>

        <!-- AYAT -->

        <section id="ayat">

            <h2>QS. Ar-Rum : 21</h2>

            <p>

                Dan di antara tanda-tanda kekuasaan-Nya

                Dia menciptakan pasangan hidup untukmu.

            </p>

        </section>

        <!-- MEMPELAI -->

        <section id="couple">

            <h2>Mempelai</h2>

            <h3>M. Alif Fauzi</h3>

            <p>Putra dari Bapak ... & Ibu ...</p>

            <br>

            <h3>Dwi</h3>

            <p>Putri dari Bapak ... & Ibu ...</p>

        </section>

        <!-- COUNTDOWN -->

        <section id="countdown">

            <h2>Menuju Hari Bahagia</h2>

            <div class="countdown-box">

                <div>
                    <span id="days">0</span>
                    <p>Hari</p>
                </div>

                <div>
                    <span id="hours">0</span>
                    <p>Jam</p>
                </div>

                <div>
                    <span id="minutes">0</span>
                    <p>Menit</p>
                </div>

                <div>
                    <span id="seconds">0</span>
                    <p>Detik</p>
                </div>

            </div>

        </section>

        <!-- ACARA -->

        <section id="event">

            <h2>Detail Acara</h2>

            <p>Akad Nikah</p>

            <p>19 November 2026</p>

            <p>08.00 WIB</p>

            <br>

            <p>Resepsi</p>

            <p>11.00 WIB</p>

        </section>

        <!-- GALERI -->

        <section id="gallery">

            <h2>Gallery</h2>

            <div class="gallery-wrapper">

                <img
                    src="assets/images/gallery-1.jpg"
                    class="gallery-item">

                <img
                    src="assets/images/gallery-2.jpg"
                    class="gallery-item">

                <img
                    src="assets/images/gallery-3.jpg"
                    class="gallery-item">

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

        <section id="location">

            <h2>Lokasi</h2>

            <p>

                Ds. Kedungrejo

                Kecamatan Pilangkenceng

                Kabupaten Madiun

            </p>

        </section>

        <!-- GIFT -->

        <section id="gift">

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

        <section id="rsvp">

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

        <section id="wishes">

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

    </main>

    <!-- MUSIC -->

    <audio id="music" loop>

        <source src="assets/music/wedding.mp3" type="audio/mp3">

    </audio>

    <script src="assets/js/script.js"></script>

</body>

</html>