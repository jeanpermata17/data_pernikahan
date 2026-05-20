<?php
include '../koneksi.php';

$error = '';

if(isset($_POST['simpan'])){

    $nama_tamu   = $_POST['nama_tamu'];
    $jumlah_tamu = $_POST['jumlah_tamu'];
    $kehadiran   = $_POST['kehadiran'];
    $pesan       = $_POST['pesan'];

    if($jumlah_tamu == ''){
        $error = "Jumlah tamu tidak boleh kosong!";
    } else {

        mysqli_query($conn, "INSERT INTO tabel_tamu 
        (nama_tamu, jumlah_tamu, kehadiran, pesan) 
        VALUES 
        ('$nama_tamu','$jumlah_tamu','$kehadiran','$pesan')");

        header("Location:data_tamu.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tamu</title>
    <style>
        /* Reset dasar untuk memastikan tampilan seragam */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background-color: #fdf5f7; /* Warna background pink sangat muda seperti di gambar */
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
    color: #333;
}

/* Container utama card */
.card {
    background-color: #ffffff;
    width: 100%;
    max-width: 400px;
    padding: 40px 30px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(233, 56, 93, 0.08); /* Bayangan lembut bernuansa pink */
    text-align: center;
}

/* Bagian Header (Ikon, Judul, Subjudul) */
.icon {
    font-size: 40px;
    margin-bottom: 10px;
}

h2 {
    color: #e9385d; /* Warna pink/merah cerah untuk judul */
    font-size: 24px;
    margin-bottom: 5px;
    font-weight: 700;
}

.subtitle {
    color: #888;
    font-size: 14px;
    margin-bottom: 30px;
}

/* Pesan Error */
.error {
    background-color: #ffeef0;
    color: #d32f2f;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    border: 1px solid #ffcdd2;
}

/* Tata letak Form */
form {
    text-align: left;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #444;
}

/* Wrapper untuk Input (Kotak dengan border) */
.input-wrapper {
    display: flex;
    align-items: center;
    border: 1px solid #f0cadd; /* Border pink memudar */
    border-radius: 10px;
    padding: 12px 15px;
    background-color: #fff;
    transition: all 0.3s ease;
}

/* Efek saat input diklik/fokus */
.input-wrapper:focus-within {
    border-color: #e9385d;
    box-shadow: 0 0 0 3px rgba(233, 56, 93, 0.1);
}

/* Ikon di dalam input */
.input-wrapper span {
    margin-right: 12px;
    font-size: 18px;
    color: #555;
    display: flex;
    align-items: center;
}

/* Penyesuaian khusus untuk area teks agar ikon berada di atas */
.textarea-wrapper {
    align-items: flex-start;
}

.textarea-wrapper span {
    margin-top: 3px;
}

/* Styling Input, Select, Textarea */
.input-wrapper input,
.input-wrapper select,
.input-wrapper textarea {
    border: none;
    outline: none;
    width: 100%;
    font-size: 14px;
    color: #333;
    background: transparent;
}

.input-wrapper input::placeholder,
.input-wrapper textarea::placeholder {
    color: #aaa;
}

textarea {
    resize: vertical;
    min-height: 80px;
}

/* Dropdown select penyesuaian warna */
select {
    cursor: pointer;
    color: #555;
}

/* Tombol Simpan */
.btn {
    width: 100%;
    padding: 14px;
    background-color: #e9385d; /* Pink kemerahan seperti di gambar */
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
    margin-bottom: 25px;
    transition: background-color 0.3s, transform 0.1s;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
}

.btn:hover {
    background-color: #d12e50;
}

.btn:active {
    transform: translateY(2px);
}

/* Garis pemisah imajiner sebelum link kembali */
.btn + .link-kembali {
    position: relative;
    padding-top: 25px;
    margin-top: 10px;
    display: block;
    text-align: center;
}

.btn + .link-kembali::before {
    content: "atau";
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    background-color: #fff;
    padding: 0 10px;
    color: #bbb;
    font-size: 13px;
    z-index: 1;
}

.btn + .link-kembali::after {
    content: "";
    position: absolute;
    top: -2px;
    left: 10%;
    right: 10%;
    height: 1px;
    background-color: #f0ecf0;
    z-index: 0;
}

/* Link Kembali */
.link-kembali {
    color: #e9385d;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
}

.link-kembali:hover {
    text-decoration: underline;
}
    </style>
</head>
<body>

    <div class="card">
        <div class="icon">📝</div>
        <h2>Daftar Tamu</h2>
        <p class="subtitle">Isi daftar tamu anda</p>

        <?php if($error != '') : ?>
            <div class="error">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            
            <div class="form-group">
                <label>Nama</label>
                <div class="input-wrapper">
                    <span>👤</span>
                    <input type="text" name="nama_tamu" placeholder="Masukkan nama" required>
                </div>
            </div>

            <div class="form-group">
                <label>Jumlah Tamu</label>
                <div class="input-wrapper">
                    <span>👥</span>
                    <input type="number" name="jumlah_tamu" placeholder="Masukkan jumlah tamu" required>
                </div>
            </div>

            <div class="form-group">
                <label>Kehadiran</label>
                <div class="input-wrapper">
                    <span>📅</span>
                    <select name="kehadiran" required>
                        <option value="">-- Pilih Kehadiran --</option>
                        <option value="Hadir">Hadir</option>
                        <option value="Tidak Hadir">Tidak Hadir</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Pesan</label>
                <div class="input-wrapper textarea-wrapper">
                    <span>💬</span>
                    <textarea name="pesan" placeholder="Tulis pesan..." required></textarea>
                </div>
            </div>

            <button type="submit" name="simpan" class="btn">
                💾 Simpan
            </button>

            <a href="data_tamu.php" class="link-kembali">
                ← Kembali ke Data Tamu
            </a>

        </form>
    </div>

</body>
</html>