<?php
include 'koneksi.php';
session_start();

$error = '';
$nama = '';

if ($_POST) {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama == '' || $email == '' || $password == '') {
        $error = "Semua field wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM tabel_user WHERE nama = ? AND email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $nama, $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);

        if ($user) {
            // Cek password langsung tanpa hash
            if ($password == $user['password']) {
                $_SESSION['user'] = $user['nama'];
                $_SESSION['id']   = $user['id'];
                header("Location: user/data_user.php ");
                exit;
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "Nama atau email tidak ditemukan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* Reset Dasar */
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
            color: #333;
        }

        /* Container Card */
        .card {
            background-color: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(233, 56, 93, 0.08); /* Shadow lembut bernuansa pink */
            text-align: center;
        }

        /* Bagian Header */
        .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        h2 {
            color: #e9385d; /* Warna pink utama */
            font-size: 26px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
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
            text-align: left;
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

        /* Input Wrapper (Kotak Ikon & Teks) */
        .input-wrapper {
            display: flex;
            align-items: center;
            border: 1px solid #f0cadd;
            border-radius: 10px;
            padding: 12px 15px;
            background-color: #fff;
            transition: all 0.3s ease;
        }

        /* Efek saat input diklik */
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

        .input-wrapper input::placeholder {
            color: #aaa;
        }

        /* Tombol Submit */
        .btn {
            width: 100%;
            padding: 14px;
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

        .btn:hover {
            background-color: #d12e50;
        }

        .btn:active {
            transform: translateY(2px);
        }

        /* Garis Pemisah "Atau" */
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #bbb;
            font-size: 13px;
            margin: 25px 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #f0ecf0;
        }

        .divider::before {
            margin-right: 10px;
        }

        .divider::after {
            margin-left: 10px;
        }

        /* Link Registrasi */
        .register-link {
            font-size: 14px;
            color: #666;
        }

        .register-link a {
            color: #e9385d;
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">

    <div class="icon">🎓</div>
    <h2>Selamat Datang</h2>
    <p class="subtitle">Silakan login untuk melanjutkan</p>

    <?php if ($error != ''): ?>
        <div class="error">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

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

        <div class="form-group">
            <label for="email">Email</label>
            <div class="input-wrapper">
                <span>✉️</span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                >
            </div>
        </div>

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

        <button type="submit" class="btn">🚀 Login</button>
    </form>

    <div class="divider">atau</div>

    <p class="register-link">
        Belum punya akun? <a href="login.php">Daftar di sini</a>
    </p>

</div>
</body>
</html>