<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tamu</title>
    <style>
        /* --- RESET & FONT --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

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

        .logout-btn {
            background-color: white;
            color: #EC3460;
        }

        .logout-btn:hover {
            background-color: #FFCDF2;
            color: #EC3460;
        }

        /* --- CONTAINER & KONTEN --- */
        .container {
            max-width: 1000px; /* Diperlebar sedikit agar tabel lebih lega */
            margin: 40px auto;
            padding: 30px;
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(236, 52, 96, 0.08);
        }

        .container h1 {
            text-align: center;
            color: #EC3460;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .btn-tambah {
            display: inline-block;
            background-color: #EC3460;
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
            border: 1px solid #FFCDF2;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        thead th {
            background-color: #FFCDF2;
            color: #EC3460;
            padding: 15px;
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

        /* Helper Classes untuk Penyelarasan Kolom */
        .text-center {
            text-align: center;
        }
        
        .text-left {
            text-align: left;
        }

        /* --- BADGE & TOMBOL AKSI --- */
        .no-badge {
            background-color: #EC3460;
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            font-weight: bold;
            font-size: 13px;
        }

        /* Wrapper Aksi menggunakan Flexbox agar tombol sejajar horizontal */
        .aksi {
            display: flex;
            gap: 8px;
            justify-content: center;
            align-items: center;
        }

        .btn-edit, .btn-hapus {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s ease;
            white-space: nowrap; /* Mencegah teks tombol patah */
        }

        .btn-edit {
            background-color: #FFCDF2;
            color: #EC3460;
        }

        .btn-edit:hover {
            background-color: #f7bce6;
        }

        .btn-hapus {
            background-color: #EC3460;
            color: white;
        }

        .btn-hapus:hover {
            background-color: #d12650;
        }

        .empty-row td {
            text-align: center;
            padding: 40px;
            color: #a0a0a0;
            font-style: italic;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h3>📋 Data Tamu</h3>
        <a href="../user/data_user.php" class="logout-btn">🚪 Return</a>
    </div>

    <div class="container">
        <h1>Daftar Tamu</h1>

        <a href="tambah_tamu.php" class="btn-tambah">+ Tambah Data</a>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width: 70px;">No</th>
                        <th class="text-left">Nama</th>
                        <th class="text-center" style="width: 100px;">Jumlah</th>
                        <th class="text-center" style="width: 120px;">Kehadiran</th>
                        <th class="text-left">Pesan</th>
                        <th class="text-center" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $data = mysqli_query($conn, "SELECT * FROM tabel_tamu");
                $no = 1;

                if (mysqli_num_rows($data) > 0) {
                    while($item = mysqli_fetch_assoc($data)) {
                    ?>
                    <tr>
                        <td class="text-center"><span class="no-badge"><?= $no++; ?></span></td>
                        <td class="text-left"><strong><?= htmlspecialchars($item['nama_tamu']); ?></strong></td>
                        <td class="text-center"><?= $item['jumlah_tamu']; ?></td>
                        <td class="text-center"><?= $item['kehadiran']; ?></td>
                        <td class="text-left"><?= htmlspecialchars($item['pesan']); ?></td>
                        <td>
                            <div class="aksi">
                                <a href="edit_tamu.php?id=<?= $item['id']; ?>" class="btn-edit">✏️ Edit</a>
                                <a href="hapus_tamu.php?id=<?= $item['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                    } 
                } else { 
                ?>
                    <tr class="empty-row">
                        <td colspan="6">Belum ada data tamu.</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>