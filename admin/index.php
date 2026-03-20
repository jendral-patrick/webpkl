<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

$nama_admin = $_SESSION['admin'];

// Koneksi DB
require '../config.php';

// Contoh ambil data (silakan ganti sesuai tabel kamu)
$jumlah_galeri = $conn->query("SELECT COUNT(*) AS total FROM galeri")->fetch_assoc()['total'] ?? 0;
$jumlah_user   = $conn->query("SELECT COUNT(*) AS total FROM user")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - DPKPP Majalengka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }

        .sidebar {
            min-height: 100vh;
            background: #2e7d32; /* hijau dinas */
            color: white;
        }
        .sidebar a {
            color: #e8e8e8;
            display: block;
            padding: 12px 18px;
            text-decoration: none;
            font-size: 15px;
        }
        .sidebar a:hover {
            background: #1b5e20;
        }
        .content {
            padding: 25px;
        }
        .card {
            border-radius: 15px;
        }
        .dashboard-title {
            font-weight: 600;
        }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">

        <?php include 'sidebar.php'; ?>

        <!-- Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 content">

            <h2 class="dashboard-title mb-4">
                Selamat Datang, <?= htmlspecialchars($nama_admin) ?> 👋
            </h2>

            <!-- MENU UTAMA -->
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card shadow-sm text-center p-4">
                        <h5 class="card-title">🖼️ Galeri</h5>
                        <p class="card-text">Kelola dokumentasi & foto kegiatan.</p>
                        <a href="galeri.php" class="btn btn-success">Kelola Galeri</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm text-center p-4">
                        <h5 class="card-title">📞 Kontak & Saran</h5>
                        <p class="card-text">Lihat dan kelola pesan saran masyarakat.</p>
                        <a href="kontak.php" class="btn btn-warning">Kelola Kontak</a>
                    </div>
                </div>

            </div>

            <!-- RINGKASAN DATA -->
            <div class="mt-5">
                <h4>📊 Ringkasan Data</h4>

                <div class="row mt-3">

                    <div class="col-md-4">
                        <div class="card text-bg-success shadow-sm text-center p-3">
                            <h5>Total Galeri</h5>
                            <h2><?= $jumlah_galeri ?></h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card text-bg-warning shadow-sm text-center p-3">
                            <h5>Total User</h5>
                            <h2><?= $jumlah_user ?></h2>
                        </div>
                    </div>

                </div>
            </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
