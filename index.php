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


// Fungsi untuk mengubah hari ke Bahasa Indonesia
function hari_indo($tanggal)
{
    $hari = array(
        'Sunday'    => 'Minggu',
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu'
    );

    $nama_hari = date('l', strtotime($tanggal));
    return $hari[$nama_hari];
}

// Fungsi untuk mengubah bulan ke Bahasa Indonesia
function bulan_indo($tanggal)
{
    $bulan = array(
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    );

    $bulan_angka = date('n', strtotime($tanggal));
    return $bulan[$bulan_angka];
}

// Fungsi gabungan (Contoh: Sabtu, 19 November 2026)
function tanggal_indo($tanggal)
{
    return hari_indo($tanggal) . ', ' . date('d', strtotime($tanggal)) . ' ' . bulan_indo($tanggal) . ' ' . date('Y', strtotime($tanggal));
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Undangan Pernikahan
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <!-- ================= COVER ================= -->

    <section id="cover">

        <!-- Background Animation -->
        <div class="cover-bg"></div>

        <!-- Overlay -->
        <div class="cover-overlay"></div>

        <!-- Floral Decoration -->
        <div class="cover-flower flower-left flower-1">
            <img src="assets/images/flower-left-1.png" alt="">
        </div>

        <div class="cover-flower flower-left flower-small-1">
            <img src="assets/images/flower-small-left.png" alt="">
        </div>

        <div class="cover-flower flower-left flower-2">
            <img src="assets/images/flower-left-2.png" alt="">
        </div>

        <div class="cover-flower flower-left flower-small-2">
            <img src="assets/images/flower-small-left.png" alt="">
        </div>

        <div class="cover-flower flower-left flower-3">
            <img src="assets/images/flower-left-3.png" alt="">
        </div>

        <div class="cover-flower flower-right flower-1">
            <img src="assets/images/flower-right-1.png" alt="">
        </div>

        <div class="cover-flower flower-right flower-small-1">
            <img src="assets/images/flower-small-right.png" alt="">
        </div>

        <div class="cover-flower flower-right flower-2">
            <img src="assets/images/flower-right-2.png" alt="">
        </div>

        <div class="cover-flower flower-right flower-small-2">
            <img src="assets/images/flower-small-right.png" alt="">
        </div>

        <div class="cover-flower flower-right flower-3">
            <img src="assets/images/flower-right-3.png" alt="">
        </div>

        <!-- Content -->
        <div class="cover-content">

            <!--
                <img src="assets/images/logo-jawa.png" class="logo">
                -->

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

        <!-- ================= OPENING VIDEO ================= -->

        <section id="openingVideo">

            <video
                id="weddingVideo"
                playsinline
                preload="auto"
                loop>

                <source
                    src="assets/video/opening.mp4"
                    type="video/mp4">

            </video>

            <div class="video-fade"></div>

            <div class="scroll-indicator">

                <span>Scroll untuk melanjutkan</span>

                <i class="fa-solid fa-chevron-down"></i>

            </div>

        </section>

        <!-- HERO -->

        <section id="hero">

            <!-- Frame Hero -->
            <div class="hero-frame">
                <img src="assets/images/hero-frame.png" alt="">
            </div>

            <!-- ==================== WAYANG KIRI BAWAH ==================== -->
            <div class="wayang wayang-left">
                <img src="assets/images/wayang-kiri.png" alt="Wayang Kiri">
            </div>

            <!-- ==================== WAYANG KANAN BAWAH ==================== -->
            <div class="wayang wayang-right">
                <img src="assets/images/wayang-kanan.png" alt="Wayang Kanan">
            </div>


            <div class="hero-content">

                <h4>The Wedding Of</h4>

                <div class="hero-divider"></div>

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

        <!-- AYAT -->

        <section id="ayat" class="fade-section">

            <div class="ayat-frame">

                <img
                    src="assets/images/ayat-frame.png"
                    class="ayat-frame-img"
                    alt="Frame Ayat">

                <!-- ==================== WAYANG AYAT KIRI ==================== -->
                <div class="wayang-ayat wayang-ayat-left">
                    <img src="assets/images/ikonwayang-kiri.png" alt="Wayang Ayat Kiri">
                </div>

                <!-- ==================== WAYANG AYAT KANAN ==================== -->
                <div class="wayang-ayat wayang-ayat-right">
                    <img src="assets/images/ikonwayang-kanan.png" alt="Wayang Ayat Kanan">
                </div>

                <div class="ayat-content">

                    <h3>Qs. Ar-Rum : 21</h3>

                    <p>
                        "Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia
                        menciptakan pasangan-pasangan untukmu dari jenismu sendiri,
                        agar kamu cenderung dan merasa tenteram kepadanya,
                        dan Dia menjadikan di antaramu rasa kasih dan sayang."
                    </p>

                </div>

            </div>

        </section>

        <!-- MEMPELAI -->

        <section id="couple" class="fade-section">

            <div class="couple-wrapper-frame">

                <!-- Kartu Mempelai Pria -->
                <div class="couple-frame-container">

                    <!-- 1. Gambar Frame (Diletakkan di atas dulu) -->
                    <img src="assets/images/frame-mempelai-pria.png" class="couple-frame-overlay" alt="Frame Mempelai">
                    <!-- 2. Foto Pria (Diletakkan di BAWAH frame, menimpa frame) - PERBAIKAN INI -->
                    <img src="assets/images/pengantin-pria.png" class="couple-photo-inside" alt="Mempelai Pria" loading="lazy">

                </div>

                <!-- 3. Teks Nama Pria (URUTAN BARU) -->
                <div class="couple-text-below-frame groom-middle-card">
                    <h3 class="groom-title">
                        <?= htmlspecialchars($setting['nama_pria']) ?>
                    </h3>
                    <p class="parent-name">
                        <span>Putra Pertama dari</span>
                        <br>
                        <span>Bapak <?= htmlspecialchars($setting['ayah_pria']) ?></span>
                        <span>&amp; Ibu <?= htmlspecialchars($setting['ibu_pria']) ?></span>
                    </p>
                </div>

            </div>

            <!-- Kartu Mempelai Wanita -->
            <div class="couple-frame-container bride-frame-container">

                <!-- 1. Gambar Frame Wanita -->
                <img src="assets/images/frame-mempelai-wanita.png"
                    class="couple-frame-overlay bride-frame-overlay"
                    alt="Frame Mempelai Wanita">

                <!-- 2. Foto Wanita -->
                <img src="assets/images/pengantin-wanita.jpg"
                    class="couple-photo-inside bride-photo-inside"
                    alt="Mempelai Wanita"
                    loading="lazy">

                <!-- 3. Teks Nama (URUTAN BARU) -->
                <div class="couple-text-below-frame bride-text-below-frame">

                    <h3 class="groom-title">
                        <?= htmlspecialchars($setting['nama_wanita']) ?>
                    </h3>

                    <p class="parent-name">
                        <span>Putri Kedua dari</span>
                        <br>
                        <span>Bapak <?= htmlspecialchars($setting['ayah_wanita']) ?></span>
                        <span>&amp; Ibu <?= htmlspecialchars($setting['ibu_wanita']) ?></span>
                    </p>

                </div>

            </div>

            </div>

        </section>

        <!-- COUNTDOWN -->

        <section id="countdown" class="fade-section">

            <!-- 1. Gambar Frame Latar (Paling bawah) -->
            <div class="countdown-frame-bg">
                <img src="assets/images/frame-countdown.png" alt="Frame Countdown">
            </div>

            <!-- 2. Konten Hitung Mundur (Diletakkan di atas frame) -->
            <div class="countdown-content-wrapper">

                <div class="countdown-box-v2">

                    <!-- Baris 1: Hari dan Jam -->
                    <div class="countdown-row">
                        <div class="count-item-v2">
                            <span id="days">00</span>
                            <small>Hari</small>
                        </div>
                        <div class="count-item-v2">
                            <span id="hours">00</span>
                            <small>Jam</small>
                        </div>
                    </div>

                    <!-- Baris 2: Menit dan Detik -->
                    <div class="countdown-row">
                        <div class="count-item-v2">
                            <span id="minutes">00</span>
                            <small>Menit</small>
                        </div>
                        <div class="count-item-v2">
                            <span id="seconds">00</span>
                            <small>Detik</small>
                        </div>
                    </div>

                    <!-- Tombol Save to Calendar -->
                    <a href="<?= htmlspecialchars($setting['google_maps']) ?>" target="_blank" class="save-calendar-btn">
                        <i class="fa-regular fa-calendar-plus"></i> Save to Calendar
                    </a>

                </div>

            </div>

        </section>

        <!-- ACARA -->

        <section id="event" class="fade-section">

            <!-- 1. Gambar Frame Latar -->
            <div class="event-frame-bg">
                <img src="assets/images/frame-event.png" alt="Frame Acara">
            </div>

            <!-- 2. Konten Acara (Diletakkan di atas frame) -->
            <div class="event-content-wrapper">

                <!-- ========================== -->
                <!-- SECTION AKAD NIKAH        -->
                <!-- ========================== -->
                <div class="event-box-v2 akad-section">

                    <!-- JUDUL ACARA -->
                    <h3 class="event-title">Akad Nikah</h3>

                    <!-- TANGGAL LENGKAP DENGAN HARI -->
                    <p class="event-full-date">
                        <?= strtoupper(tanggal_indo($setting['tanggal_akad'])) ?>
                    </p>

                    <p class="event-time">
                        <?= date('H.i', strtotime($setting['jam_akad'])) ?> - <?= date('H.i', strtotime($setting['jam_akad'] . ' +1 hour')) ?> WIB
                    </p>

                    <div class="event-location">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <p class="event-location-name">BRIDE HOUSE</p>

                    <p class="event-address">
                        <?= nl2br(htmlspecialchars($setting['alamat'])) ?>
                    </p>

                    <a href="<?= htmlspecialchars($setting['google_maps']) ?>" target="_blank" class="event-button">
                        See location
                    </a>

                </div>

                <!-- GARIS PEMBATAS UNDANGAN -->
                <div class="event-divider">
                    <i class="fa-solid fa-angles-left"></i>
                    <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-angles-right"></i>
                </div>

                <!-- ========================== -->
                <!-- SECTION RESEPSI NIKAH      -->
                <!-- ========================== -->
                <div class="event-box-v2 resepsi-section">

                    <!-- JUDUL ACARA -->
                    <h3 class="event-title">Resepsi Nikah</h3>

                    <!-- TANGGAL LENGKAP DENGAN HARI -->
                    <p class="event-full-date">
                        <?= strtoupper(tanggal_indo($setting['tanggal_resepsi'])) ?>
                    </p>

                    <p class="event-time">
                        <?= date('H.i', strtotime($setting['jam_resepsi'])) ?> - <?= date('H.i', strtotime($setting['jam_resepsi'] . ' +1 hour')) ?> WIB
                    </p>

                    <div class="event-location">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <p class="event-location-name">BRIDE HOUSE</p>

                    <p class="event-address">
                        <?= nl2br(htmlspecialchars($setting['alamat'])) ?>
                    </p>

                    <a href="<?= htmlspecialchars($setting['google_maps']) ?>" target="_blank" class="event-button">
                        See location
                    </a>

                </div>

            </div>

        </section>

        <!-- GALERI -->

        <section id="gallery" class="fade-section">

            <!-- 1. Gambar Frame Besar -->
            <div class="gallery-frame-bg">
                <img src="assets/images/frame-gallery.png" alt="Frame Galeri">
            </div>

            <!-- 2. Konten Galeri -->
            <div class="gallery-content-wrapper">

                <!-- Foto Utama -->
                <div class="gallery-main-photo">
                    <img id="mainGalleryImage" src="" alt="Foto Utama">
                </div>

                <!-- Navigasi -->
                <div class="gallery-nav">
                    <button id="prevGalleryBtn" class="nav-btn"><i class="fa-solid fa-chevron-left"></i></button>
                    <button id="nextGalleryBtn" class="nav-btn"><i class="fa-solid fa-chevron-right"></i></button>
                </div>

                <!-- Thumbnail (Di dalam slot kecil frame) -->
                <div class="gallery-thumbnails">
                    <?php
                    $gallery = mysqli_query($conn, "
                        SELECT * FROM gallery ORDER BY urutan ASC
                    ");

                    while ($g = mysqli_fetch_assoc($gallery)) {
                    ?>
                        <img
                            src="uploads/gallery/<?= htmlspecialchars($g['foto']) ?>"
                            class="thumb-item"
                            data-full="uploads/gallery/<?= htmlspecialchars($g['foto']) ?>"
                            alt="Thumbnail">
                    <?php } ?>
                </div>

            </div>

        </section>

        <!-- LIGHTBOX -->

        <div id="lightbox">

            <span id="closeLightbox"><i class="fa-solid fa-xmark"></i></span>

            <div class="lightbox-content">

                <button id="prevImage"><i class="fa-solid fa-chevron-left"></i></button>

                <img id="lightboxImage" src="" alt="Gallery">

                <button id="nextImage"><i class="fa-solid fa-chevron-right"></i></button>

            </div>

        </div>

        <!-- LOKASI & GIFT (DIGABUNG DALAM SATU FRAME) -->

        <section id="lokasi-gift" class="fade-section">

            <!-- 1. Gambar Frame Latar -->
            <div class="frame-lokasi-gift-bg">
                <img src="assets/images/frame-lokasi-gift.png" alt="Frame Lokasi & Gift">
            </div>

            <!-- 2. Konten di dalam frame -->
            <div class="konten-lokasi-gift">

                <!-- Bagian Lokasi Acara -->
                <div class="bagian-lokasi">
                    <h2 class="judul-lokasi">Lokasi Acara</h2>

                    <p class="alamat-lokasi">
                        <?= nl2br(htmlspecialchars($setting['alamat'])) ?>
                    </p>

                    <div class="map-box">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3955.4671484306914!2d111.7153430750022!3d-7.523915992489083!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zN8KwMzEnMjYuMSJTIDExMcKwNDMnMDQuNSJF!5e0!3m2!1sid!2sid!4v1786721099915!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>

                    <a href="<?= htmlspecialchars($setting['google_maps']) ?>" target="_blank" class="tombol-lokasi">
                        <i class="fa-solid fa-location-dot"></i> Buka Google Maps
                    </a>
                </div>

                <!-- Bagian Wedding Gift -->
                <div class="bagian-gift">
                    <h2 class="judul-gift">Wedding Gift</h2>

                    <!-- Kartu Rekening 1 -->
                    <div class="kartu-gift">
                        <h3>Bank BCA</h3>
                        <p class="atas-nama">a.n. Muhammad Alif Fauzi</p>
                        <p class="nomor-rekening" id="rekening-bca">3280400687</p>
                        <button class="main-button btn-copy" data-rekening="3280400687">
                            Salin
                        </button>
                    </div>

                    <!-- Kartu Rekening 2 -->
                    <div class="kartu-gift">
                        <h3>Bank Mandiri</h3>
                        <p class="atas-nama">a.n. Duwi Kurniawati</p>
                        <p class="nomor-rekening" id="rekening-mandiri">1710015351854</p>
                        <button class="main-button btn-copy" data-rekening="1710015351854">
                            Salin
                        </button>
                    </div>
                </div>

            </div>

        </section>

        <!-- RSVP -->

        <section id="rsvp" class="fade-section">

            <!-- 1. Gambar Frame Latar -->
            <div class="rsvp-frame-bg">
                <img src="assets/images/frame-rsvp.png" alt="Frame RSVP">
            </div>

            <!-- 2. Konten RSVP (Form lama dibungkus di atas frame) -->
            <div class="rsvp-content-wrapper">

                <h2 class="judul-rsvp">Rsvp</h2>

                <!-- FORM LAMA (JANGAN DIUBAH) -->
                <form id="rsvpForm" class="rsvp-form">

                    <label>
                        <i class="fa-solid fa-user"></i>
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="nama"
                        placeholder="Masukkan nama Anda"
                        required>

                    <label>
                        <i class="fa-solid fa-circle-check"></i>
                        Konfirmasi Kehadiran
                    </label>

                    <div class="radio-group">

                        <label class="radio-item">

                            <input
                                type="radio"
                                name="status"
                                value="Hadir"
                                checked>

                            Hadir

                        </label>

                        <label class="radio-item">

                            <input
                                type="radio"
                                name="status"
                                value="Tidak Hadir">

                            Tidak Hadir

                        </label>

                    </div>

                    <label>
                        <i class="fa-solid fa-users"></i>
                        Jumlah Tamu
                    </label>

                    <input
                        type="number"
                        name="jumlah"
                        placeholder="Masukkan jumlah tamu"
                        required>

                    <button
                        class="main-button"
                        type="submit">

                        <i class="fa-solid fa-paper-plane"></i>
                        Kirim RSVP

                    </button>

                </form>
                <!-- END FORM LAMA -->

            </div>

        </section>

        <!-- UCAPAN -->

        <?php

        $data = mysqli_query($conn, "
            SELECT *
            FROM rsvp
            ORDER BY created_at DESC
            ");

        ?>

        <!-- UCAPAN (Words for Us) -->

        <section id="wishes" class="fade-section">

            <!-- 1. Gambar Frame Latar -->
            <div class="ucapan-frame-bg">
                <img src="assets/images/frame-ucapan.png" alt="Frame Ucapan">
            </div>

            <!-- 2. Konten Ucapan -->
            <div class="ucapan-content-wrapper">

                <h2 class="judul-ucapan">Words for Us</h2>

                <!-- Form Ucapan (Nama & Ucapan) -->
                <form id="ucapanForm" class="form-ucapan">
                    <input type="text" name="nama" placeholder="Nama Anda" required>
                    <textarea name="pesan" rows="3" placeholder="Tuliskan ucapan dan doa terbaik..." required></textarea>
                    <button type="submit" class="tombol-ucapan">Kirim Ucapan</button>
                </form>

                <!-- Daftar Ucapan -->
                <div id="wishContainer" class="daftar-ucapan">

                    <?php
                    $data = mysqli_query($conn, "
                        SELECT * FROM rsvp ORDER BY created_at DESC
                    ");

                    while ($row = mysqli_fetch_assoc($data)) { ?>

                        <div class="kartu-ucapan">
                            <div class="info-ucapan">
                                <h4>
                                    <i class="fa-solid fa-user-circle"></i>
                                    <?= htmlspecialchars($row['nama']) ?>
                                </h4>
                                <small>
                                    <i class="fa-regular fa-clock"></i>
                                    <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
                                </small>
                            </div>
                            <p class="isi-ucapan">
                                <?= nl2br(htmlspecialchars($row['pesan'])) ?>
                            </p>
                        </div>

                    <?php } ?>

                </div>

            </div>

        </section>

        <!-- FOOTER -->

        <footer id="footer">

            <div class="footer-wrapper">

                <h2>Thank You</h2>

                <p class="footer-subtitle">
                    A Beautiful Day <br>
                    Becomes Even More <br>
                    Meaningful Because Of <br>
                    You
                </p>

                <div class="footer-frame">

                    <img
                        src="assets/images/footer-frame.png"
                        class="footer-bg"
                        alt="Frame">

                    <img
                        src="assets/images/footer-photo.png"
                        class="footer-photo"
                        alt="Bride Groom">

                </div>

                <span class="with-love">
                    With Love,
                </span>

                <h3>

                    Alif

                    &

                    Duwi

                </h3>

            </div>

        </footer>

        <!-- ===========================
        BOTTOM NAVIGATION
        =========================== -->

        <nav id="bottomNav">

            <a href="#hero">
                <span><i class="fa-solid fa-house"></i></span>
                <small>Home</small>
            </a>

            <a href="#couple">
                <span><i class="fa-solid fa-heart"></i></span>
                <small>Mempelai</small>
            </a>

            <a href="#event">
                <span><i class="fa-regular fa-calendar-days"></i> </span>
                <small>Acara</small>
            </a>

            <a href="#gallery">
                <span><i class="fa-regular fa-images"></i></span>
                <small>Galeri</small>
            </a>

            <a href="#lokasi-gift">
                <span><i class="fa-solid fa-location-dot"></i></span>
                <small>Lokasi</small>
            </a>

            <a href="#lokasi-gift">
                <span><i class="fa-solid fa-gift"></i> </span>
                <small>Gift</small>
            </a>

            <a href="#rsvp">
                <span><i class="fa-solid fa-envelope-open-text"></i></span>
                <small>RSVP</small>
            </a>

        </nav>

        <!-- MUSIC -->

        <audio id="music" loop>

            <source src="assets/music/wedding.mp3" type="audio/mp3">

        </audio>

        <div id="musicButton">

            <i class="fa-solid fa-music"></i>

        </div>

        <script src="assets/js/script.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Ambil elemen
                const mainImage = document.getElementById("mainGalleryImage");
                const thumbs = document.querySelectorAll(".thumb-item");
                const prevBtn = document.getElementById("prevGalleryBtn");
                const nextBtn = document.getElementById("nextGalleryBtn");

                let currentIndex = 0;

                // Jika ada thumbnail, isi gambar utama dengan thumbnail pertama
                if (thumbs.length > 0) {
                    mainImage.src = thumbs[0].getAttribute("data-full");
                    thumbs[0].classList.add("active");
                }

                // Fungsi untuk update gambar
                function updateGallery(index) {
                    if (index < 0) index = thumbs.length - 1;
                    if (index >= thumbs.length) index = 0;

                    const newSrc = thumbs[index].getAttribute("data-full");
                    mainImage.src = newSrc;

                    thumbs.forEach((thumb, i) => {
                        if (i === index) {
                            thumb.classList.add("active");
                        } else {
                            thumb.classList.remove("active");
                        }
                    });

                    currentIndex = index;
                }

                // Klik thumbnail
                thumbs.forEach((thumb, index) => {
                    thumb.addEventListener("click", function() {
                        updateGallery(index);
                    });
                });

                // Tombol Kiri
                if (prevBtn) {
                    prevBtn.addEventListener("click", function() {
                        updateGallery(currentIndex - 1);
                    });
                }

                // Tombol Kanan
                if (nextBtn) {
                    nextBtn.addEventListener("click", function() {
                        updateGallery(currentIndex + 1);
                    });
                }
            });
        </script>

        <script>
            // ==========================
            // FORM UCAPAN DI BAWAH "WORDS FOR US"
            // ==========================
            const ucapanForm = document.getElementById("ucapanForm");

            if (ucapanForm) {
                ucapanForm.addEventListener("submit", function(e) {
                    e.preventDefault();

                    const formData = new FormData(ucapanForm);

                    // Tambahkan status default 'Hadir' dan jumlah default jika form ucapan tidak punya
                    formData.append("status", "Hadir");
                    formData.append("jumlah", "1");

                    fetch("proses/simpan_rsvp.php", {
                            method: "POST",
                            body: formData
                        })
                        .then(response => response.text())
                        .then(data => {
                            if (data.trim() === "success") {
                                const nama = ucapanForm.nama.value;
                                const pesan = ucapanForm.pesan.value;

                                const container = document.getElementById("wishContainer");
                                if (container) {
                                    const card = document.createElement("div");
                                    card.className = "kartu-ucapan";
                                    card.innerHTML = `
                            <div class="info-ucapan">
                                <h4><i class="fa-solid fa-user-circle"></i> ${nama}</h4>
                                <small>Baru saja</small>
                            </div>
                            <p class="isi-ucapan">${pesan}</p>
                        `;
                                    container.prepend(card);
                                }

                                ucapanForm.reset();
                                alert("Ucapan berhasil dikirim!");
                            } else {
                                alert("Gagal mengirim ucapan. Coba lagi.");
                            }
                        });
                });
            }
        </script>

    </main>

</body>

</html>