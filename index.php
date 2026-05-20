<?php 
include 'koneksi.php';

/* =========================
   PROSES SIMPAN DATA
========================= */

$notif = "";

if(isset($_POST['kirim'])){
    $nama_tamu   = $_POST['nama_tamu'];
    $jumlah_tamu = $_POST['jumlah_tamu'];
    $kehadiran   = $_POST['kehadiran'];
    $pesan       = $_POST['pesan'];

    // INSERT DATA
    mysqli_query($conn, "INSERT INTO tabel_tamu 
    (nama_tamu, jumlah_tamu, kehadiran, pesan)
    VALUES (
        '$nama_tamu',
        '$jumlah_tamu',
        '$kehadiran',
        '$pesan'
    )");

    // NOTIF BERHASIL
    $notif = "Terima kasih, pesan & konfirmasi kehadiran Anda telah terkirim.";
}

// Menangkap nama tamu dari URL (contoh: undangan.php?to=Andi)
$nama_tamu_undangan = isset($_GET['to']) ? htmlspecialchars($_GET['to']) : "Tamu Undangan";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Undangan Pernikahan Riko & Sinta</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    /* Reset & Variabel Tema Mewah */
    :root {
        --gold: #c5a059;
        --gold-light: #e6c887;
        --text-dark: #3a3a3a;
        --bg-cream: #faf7f2;
        --white: #ffffff;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Body dibuat hidden overflow agar tamu tidak bisa scroll sebelum membuka undangan */
    body {
        background-color: var(--bg-cream);
        background-image: url('https://www.transparenttextures.com/patterns/cream-paper.png');
        font-family: 'Poppins', sans-serif;
        color: var(--text-dark);
        overflow-y: hidden; /* Sembunyikan scrollbar awal */
    }

    /* =========================================
       HALAMAN 1 : COVER UNDANGAN (DEPAN)
    ========================================= */
    .cover-page {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background-color: var(--bg-cream);
        background-image: url('https://www.transparenttextures.com/patterns/cream-paper.png');
        z-index: 9999;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 20px;
        transition: transform 1.2s cubic-bezier(0.77, 0, 0.175, 1), opacity 1s;
    }

    /* Bingkai Emas pada Cover */
    .cover-page::before {
        content: '';
        position: absolute;
        top: 20px; right: 20px; bottom: 20px; left: 20px;
        border: 2px solid var(--gold);
        border-radius: 15px;
        pointer-events: none;
        opacity: 0.5;
    }

    /* Class untuk menghilangkan cover ke atas */
    .cover-page.opened {
        transform: translateY(-100vh);
        opacity: 0;
        pointer-events: none;
    }

    .cover-title {
        font-family: 'Playfair Display', serif;
        font-size: 16px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 20px;
    }

    .cover-names {
        font-family: 'Great Vibes', cursive;
        font-size: 60px;
        color: var(--text-dark);
        margin-bottom: 40px;
    }

    .cover-names span {
        color: var(--gold);
        font-size: 45px;
        margin: 0 10px;
    }

    .guest-box {
        margin-top: 20px;
        margin-bottom: 40px;
    }

    .guest-box p {
        font-size: 13px;
        color: #777;
        margin-bottom: 5px;
    }

    .guest-name {
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .btn-open {
        padding: 12px 30px;
        background: var(--gold);
        color: var(--white);
        border: none;
        border-radius: 30px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 500;
        letter-spacing: 1px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(197, 160, 89, 0.4);
        transition: all 0.3s ease;
        animation: pulse 2s infinite;
    }

    .btn-open:hover {
        background: var(--text-dark);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* =========================================
       HALAMAN 2 : ISI UNDANGAN & FORM
    ========================================= */
    .main-content {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
    }

    .card {
        background-color: var(--white);
        width: 100%;
        max-width: 500px;
        padding: 50px 40px;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.06);
        text-align: center;
        border: 1px solid rgba(197, 160, 89, 0.3);
        position: relative;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 15px; right: 15px; bottom: 15px; left: 15px;
        border: 1px solid var(--gold);
        border-radius: 8px;
        pointer-events: none;
        opacity: 0.5;
    }

    .wedding-title {
        font-family: 'Playfair Display', serif;
        font-size: 16px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 20px;
    }

    .intro-text {
        font-size: 13px;
        line-height: 1.8;
        color: #666;
        margin-bottom: 30px;
        font-weight: 300;
    }

    .names {
        font-family: 'Great Vibes', cursive;
        font-size: 56px;
        color: var(--text-dark);
        margin-bottom: 30px;
        line-height: 1.2;
    }

    .names span {
        color: var(--gold);
        font-size: 40px;
        margin: 0 10px;
    }

    .details {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 18px;
        color: var(--text-dark);
        margin-bottom: 40px;
        line-height: 1.8;
    }

    .details hr {
        border: 0;
        height: 1px;
        background: linear-gradient(to right, transparent, var(--gold), transparent);
        margin: 20px 0;
    }

    form {
        text-align: left;
        margin-top: 30px;
        position: relative;
        z-index: 1; 
    }

    .form-title {
        text-align: center;
        font-family: 'Playfair Display', serif;
        color: var(--gold);
        font-size: 20px;
        margin-bottom: 25px;
    }

    label {
        display: block;
        font-size: 13px;
        margin-bottom: 6px;
        color: #555;
        font-weight: 500;
    }

    input, select, textarea {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 20px;
        border: 1px solid #e0d8c8;
        border-radius: 6px;
        background-color: #faf9f6;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: #333;
        transition: border-color 0.3s;
        outline: none;
    }

    input:focus, select:focus, textarea:focus {
        border-color: var(--gold);
        background-color: #fff;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    button[type="submit"] {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        font-weight: 500;
        letter-spacing: 1px;
        cursor: pointer;
        text-transform: uppercase;
        font-family: 'Playfair Display', serif;
        transition: opacity 0.3s, transform 0.2s;
    }

    button[type="submit"]:hover {
        opacity: 0.9;
    }

    button[type="submit"]:active {
        transform: translateY(2px);
    }

    .notif {
        margin-top: 25px;
        padding: 15px;
        background-color: #f4fdf4;
        border: 1px solid #c8e6c9;
        color: #2e7d32;
        border-radius: 6px;
        font-size: 13px;
        text-align: center;
        position: relative;
        z-index: 1;
    }
</style>
</head>
<body>

<audio id="backsound" loop>
    <source src="lagu.mp3" type="audio/mpeg">
    Browser Anda tidak mendukung audio.
</audio>

<div class="cover-page" id="cover">
    <div class="cover-title">The Wedding Of</div>
    
    <div class="cover-names">
        Riko <span>&</span> Aurora
    </div>

    <div class="guest-box">
        <p>Kepada Yth. Bapak/Ibu/Saudara/i</p>
        <div class="guest-name"><?= $nama_tamu_undangan; ?></div>
    </div>

    <button class="btn-open" onclick="bukaUndangan()">
        ✉️ Buka Undangan
    </button>
</div>

<div class="main-content">
    <div class="card">

        <h1 class="wedding-title">Wedding Invitation</h1>

        <p class="intro-text">
            Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam acara pernikahan kami.
        </p>

        <div class="names">
            Riko <span>&</span> Aurora
        </div>

        <div class="details">
            Minggu, 20 Mei 2026<br>
            10.00 WIB
            <hr>
            Gedung Serbaguna Bahagia<br>
            <span style="font-size: 14px; font-style: normal; color: #777;">Jl. Cinta Damai No. 99, Jakarta</span>
        </div>

        <form method="POST">
            <div class="form-title">RSVP & Ucapan</div>

            <label>Nama Lengkap</label>
            <input 
                type="text" 
                name="nama_tamu"
                value="<?= $nama_tamu_undangan !== 'Tamu Undangan' ? $nama_tamu_undangan : '' ?>"
                placeholder="Masukkan nama Anda"
                required
            >

            <label>Jumlah Tamu</label>
            <input 
                type="number" 
                name="jumlah_tamu"
                placeholder="Berapa orang yang hadir?"
                required
            >

            <label>Konfirmasi Kehadiran</label>
            <select name="kehadiran" required>
                <option value="" disabled selected>-- Pilih Konfirmasi --</option>
                <option value="Hadir">Ya, Saya akan hadir</option>
                <option value="Tidak Hadir">Maaf, tidak bisa hadir</option>
            </select>

            <label>Pesan & Doa Restu</label>
            <textarea 
                name="pesan"
                placeholder="Berikan doa terbaik Anda untuk kedua mempelai..."
                required
            ></textarea>

            <button type="submit" name="kirim">
                Kirim Ucapan
            </button>

            <?php if($notif != ""){ ?>
            <div class="notif">
                <?= $notif; ?>
            </div>
            <?php } ?>

        </form>

    </div>
</div>

<script>
    var audio = document.getElementById('backsound');

    function bukaUndangan() {
        // 1. Tambahkan class 'opened' ke cover agar meluncur ke atas
        document.getElementById("cover").classList.add("opened");
        
        // 2. Kembalikan kemampuan scroll pada halaman web
        document.body.style.overflowY = "auto";

        // 3. Mainkan lagu
        audio.play().catch(e => console.log("Audio diblokir oleh browser:", e));
    }

    // Jika user sudah mensubmit form, pastikan halaman tidak tertutup cover lagi
    <?php if($notif != "") { ?>
        document.getElementById("cover").style.display = "none";
        document.body.style.overflowY = "auto";
        
        // Coba putar lagu kembali jika user berinteraksi dengan layar (setelah reload form)
        document.body.addEventListener('click', function() {
            if (audio.paused) {
                audio.play();
            }
        }, { once: true });
    <?php } ?>
</script>

</body>
</html>