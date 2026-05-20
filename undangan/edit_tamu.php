<?php 
include '../koneksi.php';
$id = $_GET['id'];

// Ambil data berdasarkan id
$query = mysqli_query($conn, "SELECT * FROM tabel_tamu WHERE id='$id'");
$item = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE tabel_tamu SET
       nama_tamu='$_POST[nama_tamu]',
       jumlah_tamu='$_POST[jumlah_tamu]',
       kehadiran='$_POST[kehadiran]',
       pesan='$_POST[pesan]'
       WHERE id='$id'
    ");

    header("location:data_tamu.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <style>
        /* Reset dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #fdf5f7; /* Background pink muda */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        /* Container Card */
        .card {
            background-color: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(233, 56, 93, 0.08);
            text-align: center;
        }

        /* Header */
        .icon-header {
            font-size: 40px;
            margin-bottom: 10px;
        }

        h1 {
            color: #e9385d;
            font-size: 26px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 30px;
        }

        /* Form Layout */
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

        /* Kotak Input dengan Ikon */
        .input-wrapper {
            display: flex;
            align-items: center;
            border: 1px solid #f0cadd;
            border-radius: 10px;
            padding: 12px 15px;
            background-color: #fff;
            transition: all 0.3s ease;
        }

        .input-wrapper:focus-within {
            border-color: #e9385d;
            box-shadow: 0 0 0 3px rgba(233, 56, 93, 0.1);
        }

        .input-wrapper span {
            margin-right: 12px;
            font-size: 18px;
            color: #666;
            display: flex;
            align-items: center;
        }

        .input-wrapper input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
            color: #333;
            background: transparent;
        }

        /* Tombol Submit */
        button[type="submit"] {
            width: 100%;
            padding: 15px;
            background-color: #e9385d;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s, transform 0.1s;
        }

        button[type="submit"]:hover {
            background-color: #d12e50;
        }

        button[type="submit"]:active {
            transform: translateY(2px);
        }

        /* Garis Pemisah "atau" */
        .divider {
            position: relative;
            text-align: center;
            margin: 25px 0;
        }

        .divider::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 5%;
            right: 5%;
            height: 1px;
            background-color: #f0ecf0;
            z-index: 1;
        }

        .divider span {
            background-color: #fff;
            padding: 0 15px;
            color: #bbb;
            font-size: 13px;
            position: relative;
            z-index: 2;
        }

        /* Link Kembali */
        .kembali {
            display: block;
            text-align: center;
            color: #e9385d;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .kembali:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="icon-header">✏️</div>
        <h1>Edit Data</h1>
        <p class="subtitle">Perbarui informasi akun di bawah ini</p>

        <form method="post">

            <div class="form-group">
                <label>Nama</label>
                <div class="input-wrapper">
                    <span>👤</span>
                    <input type="text" name="nama_tamu" value="<?= $item['nama_tamu'] ?? '' ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Jumlah Tamu</label>
                <div class="input-wrapper">
                    <span>👥</span>
                    <input type="number" name="jumlah_tamu" value="<?= $item['jumlah_tamu'] ?? '' ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Kehadiran</label>
                <div class="input-wrapper">
                    <span>📅</span>
                    <input type="text" name="kehadiran" value="<?= $item['kehadiran'] ?? '' ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Pesan</label>
                <div class="input-wrapper">
                    <span>💬</span>
                    <input type="text" name="pesan" value="<?= $item['pesan'] ?? '' ?>">
                </div>
            </div>

            <button type="submit" name="update">
                💾 Update Data
            </button>

            <div class="divider">
                <span>atau</span>
            </div>

            <a href="data_tamu.php" class="kembali">
                ← Kembali ke Halaman Utama
            </a>

        </form>
    </div>

</body>
</html>