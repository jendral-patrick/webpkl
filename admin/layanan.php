<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

require '../config.php';

/* ======================================
   HAPUS DATA
====================================== */
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM layanan WHERE id=$id");
    header("Location: layanan.php");
    exit;
}

/* ======================================
   TAMBAH DATA
====================================== */
if (isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $ikon = $_POST['ikon'];

    $conn->query("INSERT INTO layanan (judul, deskripsi, ikon)
                  VALUES ('$judul', '$deskripsi', '$ikon')");
    header("Location: layanan.php");
    exit;
}

/* ======================================
   EDIT DATA
====================================== */
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $ikon = $_POST['ikon'];

    $conn->query("UPDATE layanan SET
                    judul='$judul',
                    deskripsi='$deskripsi',
                    ikon='$ikon'
                  WHERE id=$id");
    header("Location: layanan.php");
    exit;
}

/* ======================================
   AMBIL DATA
====================================== */
$result = $conn->query("SELECT * FROM layanan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Layanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        i.fas { font-size: 1.2rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <main class="col-md-9 col-lg-10 p-4">
            <h2 class="mb-4">⚙️ Kelola Layanan</h2>

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Layanan
            </button>

            <div class="card p-3 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">ID</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Ikon</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php $modal_id = "edit_" . $row['id']; ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['judul'] ?></td>
                                <td><?= nl2br($row['deskripsi']) ?></td>
                                <td class="text-center"><i class="<?= $row['ikon'] ?>"></i></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#<?= $modal_id ?>">✏️ Edit</button>
                                    <a href="layanan.php?hapus=<?= $row['id'] ?>"
                                       onclick="return confirm('Hapus data ini?')"
                                       class="btn btn-danger btn-sm">🗑️ Hapus</a>
                                </td>
                            </tr>

                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="<?= $modal_id ?>">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <form method="POST">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Layanan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                                <div class="mb-3">
                                                    <label>Judul</label>
                                                    <input type="text" name="judul" class="form-control" value="<?= $row['judul'] ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Deskripsi</label>
                                                    <textarea name="deskripsi" class="form-control" rows="4" required><?= $row['deskripsi'] ?></textarea>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Ikon (FontAwesome)</label>
                                                    <input type="text" name="ikon" class="form-control" value="<?= $row['ikon'] ?>">
                                                    <small class="text-muted">Contoh: fas fa-cog, fas fa-tools</small>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" name="edit" class="btn btn-success">Simpan</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Ikon (FontAwesome)</label>
                        <input type="text" name="ikon" class="form-control" value="fas fa-cog">
                        <small class="text-muted">Contoh: fas fa-cog, fas fa-tools</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
