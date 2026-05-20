<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>data undangan</title>
    <style>
    /* --- RESET & FONT --- */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Background halaman menggunakan warna off-white/pink sangat muda */
    body {
        background-color: #FFF9FA; 
        color: #4a4a4a;
        min-height: 100vh;
    }

    /* --- NAVBAR --- */
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        /* Menggunakan gradasi dari Powder ke pink agak gelap */
        background: linear-gradient(135deg, #EC3460, #ff5e83); 
        padding: 15px 30px;
        color: white;
        box-shadow: 0 4px 12px rgba(236, 52, 96, 0.2);
    }

    .navbar h3 {
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .navbar .right {
        display: flex;
        gap: 15px;
    }

    .navbar a {
        text-decoration: none;
        padding: 8px 18px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .data-uang {
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .data-uang:hover {
        background-color: rgba(255, 255, 255, 0.3);
    }

    .logout-btn {
        background-color: white;
        color: #EC3460; /* Teks menggunakan warna Powder */
    }

    .logout-btn:hover {
        background-color: #FFCDF2; /* Hover menggunakan warna Milk */
        color: #EC3460;
    }

    /* --- CONTAINER & KONTEN --- */
    .container {
        max-width: 900px;
        margin: 40px auto;
        padding: 30px;
        background-color: white;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(236, 52, 96, 0.08);
    }

    .container h1 {
        text-align: center;
        color: #EC3460; /* Menggunakan warna Powder */
        margin-bottom: 25px;
        font-size: 28px;
    }

    .btn-tambah {
        display: inline-block;
        background-color: #EC3460; /* Menggunakan warna Powder */
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 20px;
        transition: 0.3s ease;
        box-shadow: 0 4px 10px rgba(236, 52, 96, 0.3);
    }

    .btn-tambah:hover {
        background-color: #d12650;
        transform: translateY(-2px);
    }

    /* --- TABEL --- */
    .card-table {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid #FFCDF2; /* Border menggunakan warna Milk */
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
    }

    thead th {
        background-color: #FFCDF2; /* Header tabel menggunakan warna Milk */
        color: #EC3460; /* Teks header menggunakan warna Powder agar kontras */
        padding: 15px;
        text-align: left;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    tbody td {
        padding: 15px;
        border-bottom: 1px solid #f9eef5;
        vertical-align: middle;
    }

    tbody tr:hover {
        background-color: #fff9fc;
    }

    /* --- BADGE & TOMBOL AKSI --- */
    .no-badge {
        background-color: #EC3460;
        color: white;
        padding: 4px 10px;
        border-radius: 12px;
        font-weight: bold;
        font-size: 13px;
    }

    .btn-edit {
        display: inline-block;
        background-color: #FFCDF2; /* Menggunakan warna Milk */
        color: #EC3460; /* Teks menggunakan warna Powder */
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-right: 5px;
        transition: 0.3s ease;
    }

    .btn-edit:hover {
        background-color: #f7bce6;
    }

    .btn-hapus {
        display: inline-block;
        background-color: #EC3460; /* Menggunakan warna Powder */
        color: white;
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .btn-hapus:hover {
        background-color: #d12650;
    }

    .empty-row td {
        text-align: center;
        padding: 30px;
        color: #a0a0a0;
        font-style: italic;
    }
</style>
</head>
<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <h3>👋 Welcome, <?= htmlspecialchars($_SESSION['user']); ?></h3>
        <div class="right">
        <a href="../undangan/data_tamu.php" class="data-uang">📈data tamu</a>
        <a href="../logout.php" class="logout-btn">🚪 Logout</a>
        </div>
    </div>

    <!-- CONTAINER -->
    <div class="container">
        <h1>📋 Data user anda</h1>
        <a href="tambah_user.php" class="btn-tambah">+ Tambah Data</a>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = mysqli_query($conn, "SELECT * FROM tabel_user");
                    $no   = 1; // Variabel perulangan nomor
                    
                    if (mysqli_num_rows($data) > 0):
                        while ($item = mysqli_fetch_array($data)):
                    ?>
                    <tr>
                        <td><span class="no-badge"><?= $no++; ?></span></td>
                        <td><?= htmlspecialchars($item['nama']); ?></td>
                        <td><?= htmlspecialchars($item['email']); ?></td>
                        <td><?= htmlspecialchars($item['password']); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?= $item['id']; ?>" class="btn-edit">✏️ Edit</a>
                            <a href="hapus_user.php?id=<?= $item['id']; ?>" class="btn-hapus"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr class="empty-row">
                        <td colspan="5">😔 Belum ada data yang tersedia.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>