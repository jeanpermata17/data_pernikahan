<?php
include '../koneksi.php';

$error   = '';
$success = '';
$user    = [];

// Ambil data berdasarkan ID
if (isset($_GET['id'])) {
    $id   = $_GET['id'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM tabel_user WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);

    if (!$user) {
        header("Location: data_user.php");
        exit;
    }
} else {
    header("Location: data_user.php");
    exit;
}

// Proses update
if (isset($_POST['update'])) {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $id       = $_POST['id'];

    if ($nama == '' || $email == '' || $password == '') {
        $error = "Semua field wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE tabel_user SET nama = ?, email = ?, `password` = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $nama, $email, $password, $id);

        if (mysqli_stmt_execute($stmt)) {
            // Refresh data setelah update
            $stmt2  = mysqli_prepare($conn, "SELECT * FROM tabel_user WHERE id = ?");
            mysqli_stmt_bind_param($stmt2, "i", $id);
            mysqli_stmt_execute($stmt2);
            $result2 = mysqli_stmt_get_result($stmt2);
            $user    = mysqli_fetch_assoc($result2);

            $success = "Data berhasil diperbarui.";
        } else {
            $error = "Data gagal diperbarui.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <style>
    /* --- RESET & DASAR --- */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        /* Background sangat lembut menyesuaikan tema */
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
        color: #EC3460; /* Powder */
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
        background-color: #FFCDF2; /* Milk background */
        color: #EC3460; /* Powder text */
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

    /* Efek saat input sedang diklik/fokus */
    .input-wrapper:focus-within {
        border-color: #EC3460; /* Border berubah jadi Powder */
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
    .btn-update {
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
    }

    .btn-update:hover {
        background: #d12650;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(236, 52, 96, 0.35);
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

    /* Garis pada bagian "atau" */
    .divider::before,
    .divider::after {
        content: "";
        flex: 1;
        border-bottom: 1px solid #FFCDF2; /* Garis warna Milk */
        margin: 0 10px;
    }

    .btn-back {
        display: inline-block;
        color: #EC3460; /* Warna Powder */
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: color 0.3s ease;
    }

    .btn-back:hover {
        color: #d12650;
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="card">

    <div class="icon">✏️</div>
    <h2>Edit Data</h2>
    <p class="subtitle">Perbarui informasi akun di bawah ini</p>

    <!-- Pesan Error -->
    <?php if ($error != ''): ?>
        <div class="error">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Pesan Sukses -->
    <?php if ($success != ''): ?>
        <div class="success">✅ <?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <!-- ID tersembunyi -->
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

        <!-- Nama -->
        <div class="form-group">
            <label for="nama">Nama</label>
            <div class="input-wrapper">
                <span>👤</span>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama"
                    value="<?php echo htmlspecialchars($user['nama']); ?>"
                >
            </div>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <div class="input-wrapper">
                <span>✉️</span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="<?php echo htmlspecialchars($user['email']); ?>"
                >
            </div>
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrapper">
                <span>🔒</span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password baru"
                    value="<?php echo htmlspecialchars($user['password']); ?>"
                >
            </div>
        </div>

        <button type="submit" name="update" class="btn-update">💾 Update Data</button>
    </form>

    <div class="divider">atau</div>

    <a href="data_user.php" class="btn-back">← Kembali ke Halaman Utama</a>

</div>

</body>
</html>