<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

require '../config.php';

/* ============================
   HAPUS DATA
==============================*/
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM saran WHERE id=$id");
    header("Location: saran.php");
    exit;
}

/* ============================
   AMBIL DATA
==============================*/
$result = $conn->query("SELECT * FROM saran ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Saran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background: #2e7d32;
            color: white;
        }
        .sidebar a {
            color: #e8e8e8;
            padding: 12px;
            display: block;
            text-decoration: none;
        }
        .sidebar a:hover { background: #1b5e20; }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">
<?php include 'sidebar.php'; ?>

        <!-- CONTENT -->
        <main class="col-md-9 col-lg-10 p-4">

            <h2 class="mb-4">📬 Kelola Saran</h2>

            <div class="card p-3 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= nl2br(htmlspecialchars($row['pesan'])) ?></td>
                                <td class="text-center"><?= $row['created_at'] ?></td>
                                <td class="text-center">
                                    <a href="saran.php?hapus=<?= $row['id'] ?>"
                                       onclick="return confirm('Hapus saran ini?')"
                                       class="btn btn-danger btn-sm">🗑️ Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
