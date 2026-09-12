<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include "../../config/koneksi.php";

// ============================================
// FUNGSI SHORT URL - MEMBUAT LINK PENDEK
// ============================================
function getShortUrl($longUrl)
{
    // Coba dengan TinyURL API (gratis)
    $tinyUrl = "https://tinyurl.com/api-create.php?url=" . urlencode($longUrl);
    $short = @file_get_contents($tinyUrl);

    if ($short && strpos($short, 'http') === 0) {
        return $short;
    }

    // Fallback: coba dengan is.gd
    $isgdUrl = "https://is.gd/create.php?format=simple&url=" . urlencode($longUrl);
    $short2 = @file_get_contents($isgdUrl);

    if ($short2 && strpos($short2, 'http') === 0) {
        return $short2;
    }

    // Jika semua gagal, return link asli
    return $longUrl;
}

// Ambil data setting
$setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM setting LIMIT 1"));

// Ambil data tamu
$data = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id DESC");

// Total tamu
$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tamu - Undangan Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f5f0eb;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: #810B38;
            color: white;
            padding: 20px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
        }

        .header h1 i {
            margin-right: 10px;
        }

        .stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 14px;
        }

        .stat-item strong {
            font-size: 18px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            color: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-primary {
            background: #810B38;
        }

        .btn-primary:hover {
            background: #6a0930;
        }

        .btn-success {
            background: #25D366;
        }

        .btn-success:hover {
            background: #1da851;
        }

        .btn-info {
            background: #17a2b8;
        }

        .btn-info:hover {
            background: #138496;
        }

        .btn-warning {
            background: #ffc107;
            color: #333;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .table-wrapper {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f4f0;
            color: #810B38;
            padding: 15px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            border-bottom: 2px solid #e8e0d8;
        }

        td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #f0ebe5;
            font-size: 14px;
        }

        tr:hover {
            background: #faf8f6;
        }

        .badge {
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .link-input {
            width: 250px;
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 12px;
            background: #faf8f6;
        }

        .link-short {
            font-weight: bold;
            color: #810B38;
        }

        .btn-sm {
            padding: 6px 14px;
            font-size: 12px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-sm-copy {
            background: #810B38;
            color: white;
        }

        .btn-sm-copy:hover {
            background: #5f0729;
        }

        .btn-sm-wa {
            background: #25D366;
            color: white;
        }

        .btn-sm-wa:hover {
            background: #1da851;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            max-width: 650px;
            width: 95%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-content h3 {
            color: #810B38;
            margin-bottom: 15px;
        }

        .modal-content h3 i {
            margin-right: 10px;
        }

        .tamu-list {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #e8e0d8;
            border-radius: 10px;
            padding: 10px;
            margin: 10px 0;
        }

        .tamu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 0;
            border-bottom: 1px solid #f0ebe5;
        }

        .tamu-item:last-child {
            border-bottom: none;
        }

        .tamu-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #810B38;
        }

        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            min-height: 150px;
            font-size: 13px;
            resize: vertical;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .preview-box {
            display: none;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            white-space: pre-wrap;
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 13px;
            max-height: 250px;
            overflow-y: auto;
            line-height: 1.6;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .progress-text {
            font-size: 14px;
            color: #810B38;
            font-weight: 500;
            margin: 10px 0;
            text-align: center;
        }

        .link-info {
            font-size: 11px;
            color: #666;
            margin-top: 3px;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: stretch;
            }

            .stats {
                justify-content: center;
            }

            .btn-group {
                justify-content: center;
            }

            table {
                font-size: 12px;
            }

            .link-input {
                width: 120px;
                font-size: 10px;
            }

            th,
            td {
                padding: 8px 5px;
            }
        }

        @media (max-width: 480px) {
            .link-input {
                width: 80px;
            }

            .btn-sm {
                font-size: 10px;
                padding: 4px 10px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- HEADER -->
        <div class="header">
            <div>
                <h1><i class="fa-solid fa-users"></i> Data Tamu</h1>
                <div class="stats">
                    <span class="stat-item">👥 Total: <strong><?= $total ?></strong></span>
                    <span class="stat-item" id="statBelum">⏳ Belum Kirim: <strong>0</strong></span>
                    <span class="stat-item" id="statSudah">✅ Sudah Kirim: <strong>0</strong></span>
                </div>
            </div>
            <div class="btn-group">
                <a href="tambah.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah</a>
                <a href="import.php" class="btn btn-info"><i class="fa-solid fa-upload"></i> Import</a>
                <button onclick="openBulkModal()" class="btn btn-success"><i class="fa-brands fa-whatsapp"></i> Kirim Massal</button>
                <a href="export.php" class="btn btn-secondary"><i class="fa-solid fa-download"></i> Export</a>
                <a href="../dashboard.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tamu</th>
                        <th>Kode</th>
                        <th>Link Undangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $belumKirim = 0;
                    $sudahKirim = 0;

                    while ($row = mysqli_fetch_assoc($data)):
                        $longLink = "http://" . $_SERVER['HTTP_HOST'] . "/Project_Pribadi/undangan-pernikahan-digital/?to=" . $row['kode'];

                        // BUAT SHORT URL
                        $shortLink = getShortUrl($longLink);

                        $status = $row['status_kirim'] ?? 'Belum';
                        if ($status == 'Belum') $belumKirim++;
                        else $sudahKirim++;
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                            <td><code style="background:#f0ebe5; padding:2px 10px; border-radius:5px;"><?= $row['kode'] ?></code></td>
                            <td>
                                <input type="text" class="link-input" value="<?= $shortLink ?>" readonly>
                                <div class="link-info">🔗 Link pendek (clickable di WA)</div>
                            </td>
                            <td>
                                <span class="badge <?= $status == 'Sudah' ? 'badge-success' : 'badge-warning' ?>">
                                    <?= $status ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn-sm btn-sm-copy" onclick="copyLink('<?= $shortLink ?>', this)">
                                    <i class="fa-regular fa-copy"></i> Copy
                                </button>
                                <a href="https://wa.me/?text=<?= urlencode("Halo " . $row['nama'] . ",\n\nDengan hormat,\nKami mengundang Bapak/Ibu/Saudara/i untuk hadir di acara pernikahan kami.\n\n📅 " . date('d F Y', strtotime($setting['tanggal_akad'])) . "\n📍 " . $setting['alamat'] . "\n\n━━━━━━━━━━━━━━━━━━━━━━━━━━\n🔗 KLIK LINK UNDANGAN DI BAWAH INI:\n" . $shortLink . "\n━━━━━━━━━━━━━━━━━━━━━━━━━━\n\nKlik link di atas untuk membuka undangan digital kami.\n\nMerupakan suatu kehormatan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.\n\nTerima kasih.\n\nSalam,\n" . $setting['nama_pria'] . " & " . $setting['nama_wanita']) ?>"
                                    target="_blank" class="btn-sm btn-sm-wa">
                                    <i class="fa-brands fa-whatsapp"></i> WA
                                </a>
                                <button class="btn-sm btn-sm-copy" style="background:#28a745;" onclick="markSent(<?= $row['id'] ?>, this)">
                                    <i class="fa-regular fa-check-circle"></i> Tandai
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                    <?php if ($no == 1): ?>
                        <tr>
                            <td colspan="6" style="padding: 40px; color: #999;">
                                <i class="fa-regular fa-face-smile" style="font-size: 40px; display:block; margin-bottom:10px;"></i>
                                Belum ada tamu. Klik <strong>Tambah</strong> atau <strong>Import</strong> untuk menambahkan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL KIRIM MASSAL -->
    <div id="bulkModal" class="modal">
        <div class="modal-content">
            <h3><i class="fa-brands fa-whatsapp" style="color:#25D366;"></i> Kirim Massal WhatsApp</h3>

            <!-- Pilih Semua & Batch Size -->
            <div style="margin-bottom:10px;">
                <label style="font-weight:500; display:block; margin-bottom:5px;">
                    <input type="checkbox" id="selectAll" onchange="toggleAll(this)"> Pilih Semua
                </label>
                <label style="font-weight:500; display:block; margin-bottom:5px;">
                    Kirim per batch:
                    <select id="batchSize" style="padding:5px 10px; border-radius:5px; border:1px solid #ddd;">
                        <option value="10">10 tamu (paling aman)</option>
                        <option value="20" selected>20 tamu (aman)</option>
                        <option value="30">30 tamu (risiko sedang)</option>
                        <option value="50">50 tamu (risiko tinggi)</option>
                    </select>
                </label>
            </div>

            <!-- Daftar Tamu -->
            <div class="tamu-list" id="tamuList">
                <?php
                mysqli_data_seek($data, 0);
                while ($row = mysqli_fetch_assoc($data)):
                    $longLink = "http://" . $_SERVER['HTTP_HOST'] . "/Project_Pribadi/undangan-pernikahan-digital/?to=" . $row['kode'];
                    $shortLink = getShortUrl($longLink);
                ?>
                    <div class="tamu-item">
                        <input type="checkbox" class="tamu-check" value="<?= htmlspecialchars($row['nama']) ?>"
                            data-link="<?= $shortLink ?>" data-id="<?= $row['id'] ?>">
                        <span><?= htmlspecialchars($row['nama']) ?></span>
                        <small style="color:#999; margin-left:auto;"><?= $row['kode'] ?></small>
                        <span class="badge <?= ($row['status_kirim'] ?? 'Belum') == 'Sudah' ? 'badge-success' : 'badge-warning' ?>" style="font-size:10px;">
                            <?= $row['status_kirim'] ?? 'Belum' ?>
                        </span>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pesan Otomatis dengan Format Link Jelas -->
            <div style="margin:10px 0;">
                <label style="font-weight:500; display:block; margin-bottom:5px;">Pesan Otomatis:</label>
                <textarea id="pesanMassal">Halo [NAMA],

Dengan hormat,
Kami mengundang Bapak/Ibu/Saudara/i untuk hadir di acara pernikahan kami.

 <?= date('d F Y', strtotime($setting['tanggal_akad'])) ?>
 <?= $setting['alamat'] ?>

━━━━━━━━━━━━━━━━━━━━━━━━━━
 *KLIK LINK DI BAWAH INI UNTUK BUKA UNDANGAN:*

[LINK]

*Link akan otomatis terbuka di browser Anda.*
━━━━━━━━━━━━━━━━━━━━━━━━━━

Merupakan suatu kehormatan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.

Terima kasih.

Salam,
<?= $setting['nama_pria'] ?> & <?= $setting['nama_wanita'] ?></textarea>
            </div>

            <!-- Tombol Preview -->
            <div style="margin:10px 0;">
                <button onclick="previewMessage()" class="btn btn-info" style="padding:8px 20px; font-size:13px;">
                    <i class="fa-regular fa-eye"></i> Preview Pesan
                </button>
                <span style="font-size:12px; color:#999; margin-left:10px;">(Lihat contoh pesan yang akan dikirim)</span>
            </div>

            <!-- Preview Box -->
            <div id="previewBox" class="preview-box"></div>

            <!-- Progress -->
            <div class="progress-text" id="progressText"></div>

            <!-- Footer Modal -->
            <div class="modal-footer">
                <button onclick="closeBulkModal()" class="btn btn-secondary">Batal</button>
                <button onclick="startBulkSend()" class="btn btn-success" id="btnStartBulk">
                    <i class="fa-brands fa-whatsapp"></i> Kirim
                </button>
                <button onclick="pauseBulkSend()" class="btn btn-warning" id="btnPause" style="display:none;">
                    ⏸️ Pause
                </button>
                <button onclick="resumeBulkSend()" class="btn btn-primary" id="btnResume" style="display:none;">
                    ▶️ Lanjut
                </button>
            </div>
        </div>
    </div>

    <script>
        // ============================================
        // VARIABLES
        // ============================================
        let bulkData = [];
        let currentIndex = 0;
        let isPaused = false;
        let isSending = false;
        let batchSize = 20;
        const DELAY = 5000; // 5 detik antar kirim

        // ============================================
        // COPY LINK
        // ============================================
        function copyLink(link, btn) {
            navigator.clipboard.writeText(link);
            const original = btn.innerHTML;
            btn.innerHTML = '<i class="fa-regular fa-check"></i> Tersalin!';
            setTimeout(() => {
                btn.innerHTML = original;
            }, 2000);
        }

        // ============================================
        // MARK AS SENT
        // ============================================
        function markSent(id, btn) {
            if (!confirm('Tandai tamu ini sudah dikirim?')) return;

            fetch('update_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'id=' + id + '&status=Sudah'
                })
                .then(response => response.text())
                .then(data => {
                    if (data === 'success') {
                        btn.innerHTML = '<i class="fa-regular fa-check-circle"></i> ✓';
                        btn.style.background = '#28a745';

                        const row = btn.closest('tr');
                        const statusCell = row.querySelector('.badge');
                        statusCell.textContent = 'Sudah';
                        statusCell.className = 'badge badge-success';

                        updateStats();
                    }
                });
        }

        // ============================================
        // UPDATE STATS
        // ============================================
        function updateStats() {
            const badges = document.querySelectorAll('.badge');
            let belum = 0,
                sudah = 0;
            badges.forEach(b => {
                if (b.textContent.trim() === 'Belum') belum++;
                else if (b.textContent.trim() === 'Sudah') sudah++;
            });
            document.getElementById('statBelum').innerHTML = '⏳ Belum Kirim: <strong>' + belum + '</strong>';
            document.getElementById('statSudah').innerHTML = '✅ Sudah Kirim: <strong>' + sudah + '</strong>';
        }

        // ============================================
        // PREVIEW MESSAGE
        // ============================================
        function previewMessage() {
            const selected = document.querySelectorAll('.tamu-check:checked');
            if (selected.length === 0) {
                alert('Pilih minimal 1 tamu untuk preview!');
                return;
            }

            const firstTamu = selected[0];
            const nama = firstTamu.value;
            const link = firstTamu.dataset.link;

            let pesan = document.getElementById('pesanMassal').value;
            pesan = pesan.replace(/\[NAMA\]/g, nama);
            pesan = pesan.replace(/\[LINK\]/g, link);

            const previewBox = document.getElementById('previewBox');
            previewBox.textContent = pesan;
            previewBox.style.display = 'block';

            previewBox.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        // ============================================
        // BULK MODAL
        // ============================================
        function openBulkModal() {
            document.getElementById('bulkModal').classList.add('active');
            document.getElementById('progressText').textContent = '';
            document.getElementById('previewBox').style.display = 'none';
        }

        function closeBulkModal() {
            if (isSending) {
                if (!confirm('Kirim sedang berjalan. Yakin ingin membatalkan?')) return;
                isSending = false;
            }
            document.getElementById('bulkModal').classList.remove('active');
            document.getElementById('btnStartBulk').style.display = 'inline-flex';
            document.getElementById('btnPause').style.display = 'none';
            document.getElementById('btnResume').style.display = 'none';
            document.getElementById('progressText').textContent = '';
            document.getElementById('previewBox').style.display = 'none';
            isPaused = false;
        }

        function toggleAll(source) {
            document.querySelectorAll('.tamu-check').forEach(cb => {
                cb.checked = source.checked;
            });
        }

        // ============================================
        // START BULK SEND
        // ============================================
        function startBulkSend() {
            const selected = document.querySelectorAll('.tamu-check:checked');
            if (selected.length === 0) {
                alert('Pilih minimal 1 tamu!');
                return;
            }

            batchSize = parseInt(document.getElementById('batchSize').value);

            bulkData = [];
            selected.forEach(cb => {
                bulkData.push({
                    nama: cb.value,
                    link: cb.dataset.link,
                    id: cb.dataset.id
                });
            });

            currentIndex = 0;
            isSending = true;
            isPaused = false;

            document.getElementById('btnStartBulk').style.display = 'none';
            document.getElementById('btnPause').style.display = 'inline-flex';
            document.getElementById('btnResume').style.display = 'none';
            document.getElementById('previewBox').style.display = 'none';

            sendNextBulk();
        }

        // ============================================
        // SEND NEXT
        // ============================================
        function sendNextBulk() {
            if (!isSending || isPaused || currentIndex >= bulkData.length) {
                if (currentIndex >= bulkData.length) {
                    document.getElementById('progressText').textContent = '✅ Selesai! Terkirim ' + bulkData.length + ' WA.';
                    document.getElementById('btnStartBulk').style.display = 'inline-flex';
                    document.getElementById('btnPause').style.display = 'none';
                    isSending = false;
                }
                return;
            }

            const data = bulkData[currentIndex];
            const total = bulkData.length;
            const progress = currentIndex + 1;

            document.getElementById('progressText').textContent =
                `📤 Mengirim ${progress}/${total}... (${Math.round((progress/total)*100)}%)`;

            document.getElementById('btnPause').textContent = `⏸️ Pause (${progress}/${total})`;

            let pesan = document.getElementById('pesanMassal').value;
            pesan = pesan.replace(/\[NAMA\]/g, data.nama);
            pesan = pesan.replace(/\[LINK\]/g, data.link);

            // Buka WhatsApp dengan link clickable
            const url = `https://wa.me/?text=${encodeURIComponent(pesan)}`;
            window.open(url, '_blank');

            // Update status di database
            fetch('update_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id=' + data.id + '&status=Sudah'
            });

            currentIndex++;

            // Pause setelah batch
            if (currentIndex % batchSize === 0 && currentIndex < total) {
                document.getElementById('progressText').textContent =
                    `⏸️ Istirahat 30 detik... (${currentIndex}/${total})`;
                document.getElementById('btnPause').textContent = `⏸️ Pause (${currentIndex}/${total})`;

                setTimeout(() => {
                    if (isSending && !isPaused) {
                        sendNextBulk();
                    }
                }, 30000);
            } else {
                setTimeout(() => {
                    if (isSending && !isPaused) {
                        sendNextBulk();
                    }
                }, DELAY);
            }
        }

        // ============================================
        // PAUSE / RESUME
        // ============================================
        function pauseBulkSend() {
            if (!isSending) return;
            isPaused = true;
            document.getElementById('btnPause').style.display = 'none';
            document.getElementById('btnResume').style.display = 'inline-flex';
            document.getElementById('progressText').textContent =
                `⏸️ DIJEDA (${currentIndex}/${bulkData.length}) - Klik Lanjut untuk melanjutkan`;
        }

        function resumeBulkSend() {
            isPaused = false;
            document.getElementById('btnPause').style.display = 'inline-flex';
            document.getElementById('btnResume').style.display = 'none';
            document.getElementById('progressText').textContent =
                `▶️ Melanjutkan... (${currentIndex}/${bulkData.length})`;
            sendNextBulk();
        }

        // ============================================
        // CLOSE MODAL WITH ESC
        // ============================================
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeBulkModal();
            }
        });

        // ============================================
        // CLICK OUTSIDE MODAL
        // ============================================
        document.getElementById('bulkModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBulkModal();
            }
        });

        // ============================================
        // INIT STATS
        // ============================================
        updateStats();
    </script>

</body>

</html>