<?php
include '../koneksi.php';

$nama  = '';
$email = '';
$error = '';
$success = '';

if (isset($_POST['simpan'])) {

    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama == '' || $email == '' || $password == '') {

        $error = "Semua field wajib diisi.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak valid.";

    } else {

        // SIMPAN DATA
        $stmt = mysqli_prepare($conn, "INSERT INTO tabel_user (nama, email, `password`) VALUES (?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $password);

        if (mysqli_stmt_execute($stmt)) {

            $success = "✅ Data berhasil disimpan!";

            // KOSONGKAN INPUT
            $nama  = '';
            $email = '';

        } else {

            $error = "❌ Data gagal disimpan.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <style>
    /* --- RESET & DASAR --- */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        /* Background off-white/pink lembut */
        background-color: #FFF9FA; 
        color: #4a4a4a;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    /* --- CARD KONTINER --- */
    .card {
        background: #FFFFFF;
        width: 100%;
        max-width: 450px;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(236, 52, 96, 0.1);
        text-align: center;
    }

    .icon {
        font-size: 45px;
        margin-bottom: 10px;
    }

    .card h2 {
        color: #EC3460; /* Warna Powder */
        font-size: 26px;
        margin-bottom: 5px;
    }

    .subtitle {
        color: #888;
        font-size: 14px;
        margin-bottom: 25px;
    }

    /* --- PESAN NOTIFIKASI --- */
    .error {
        background-color: #FFCDF2; /* Warna Milk */
        color: #EC3460; /* Warna Powder */
        padding: 12px 15px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
        text-align: left;
        border: 1px solid #f7bce6;
    }

    .success {
        background-color: #e6ffed;
        color: #28a745;
        padding: 12px 15px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
        text-align: left;
        border: 1px solid #c3e6cb;
    }

    /* --- FORM INPUT --- */
    .form-group {
        text-align: left;
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
        font-size: 14px;
    }

    .input-wrapper {
        display: flex;
        align-items: center;
        background: #fff;
        border: 2px solid #FFCDF2; /* Border warna Milk */
        border-radius: 10px;
        padding: 0 15px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .input-wrapper:focus-within {
        border-color: #EC3460; /* Border berubah jadi Powder saat diklik */
        box-shadow: 0 0 0 3px rgba(255, 205, 242, 0.5);
    }

    .input-wrapper span {
        font-size: 18px;
        margin-right: 10px;
    }

    .input-wrapper input {
        border: none;
        outline: none;
        width: 100%;
        padding: 12px 0;
        font-size: 15px;
        color: #333;
        background: transparent;
    }

    .input-wrapper input::placeholder {
        color: #bbb;
    }

    /* --- TOMBOL --- */
    .btn {
        display: block;
        width: 100%;
        background: #EC3460; /* Warna Powder */
        color: #fff;
        border: none;
        padding: 14px;
        border-radius: 10px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(236, 52, 96, 0.25);
        margin-top: 10px;
        text-decoration: none;
    }

    .btn:hover {
        background: #d12650;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(236, 52, 96, 0.35);
    }

    .btn-kembali {
        display: block;
        width: 100%;
        background: #FFCDF2; /* Warna Milk untuk tombol sekunder */
        color: #EC3460;
        text-decoration: none;
        padding: 12px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        margin-top: 15px;
        transition: all 0.3s ease;
    }

    .btn-kembali:hover {
        background: #f7bce6;
        color: #d12650;
    }

    /* --- NAVIGASI BAWAH --- */
    .divider {
        margin: 25px 0;
        color: #aaa;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .divider::before,
    .divider::after {
        content: "";
        flex: 1;
        border-bottom: 1px solid #FFCDF2;
        margin: 0 10px;
    }

    .login-link {
        font-size: 14px;
        color: #666;
    }

    .login-link a {
        color: #EC3460;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .login-link a:hover {
        color: #d12650;
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="card">

    <div class="icon">📝</div>

    <h2>Daftar Akun</h2>

    <p class="subtitle">
        Isi form berikut untuk membuat akun baru
    </p>

    <!-- ERROR -->
    <?php if ($error != ''): ?>

        <div class="error">
            ⚠️ <?php echo htmlspecialchars($error); ?>
        </div>

    <?php endif; ?>

    <!-- SUCCESS -->
    <?php if ($success != ''): ?>

        <div class="success">
            <?php echo $success; ?>
        </div>

    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <!-- NAMA -->
        <div class="form-group">

            <label for="nama">Nama</label>

            <div class="input-wrapper">

                <span>👤</span>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama"
                    value="<?php echo htmlspecialchars($nama); ?>"
                >

            </div>

        </div>

        <!-- EMAIL -->
        <div class="form-group">

            <label for="email">Email</label>

            <div class="input-wrapper">

                <span>✉️</span>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="<?php echo htmlspecialchars($email); ?>"
                >

            </div>

        </div>

        <!-- PASSWORD -->
        <div class="form-group">

            <label for="password">Password</label>

            <div class="input-wrapper">

                <span>🔒</span>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                >

            </div>

        </div>

        <!-- BUTTON -->
        <button type="submit" name="simpan" class="btn">
            💾 Simpan
        </button>

        <!-- TOMBOL KEMBALI -->
        <a href="data_user.php" class="btn-kembali">
            ⬅ Kembali ke Halaman Utama
        </a>

    </form>

    <div class="divider">
        atau
    </div>

    <p class="login-link">
        Sudah punya akun?
        <a href="tambah_user.php">Login di sini</a>
    </p>

</div>

</body>
</html>