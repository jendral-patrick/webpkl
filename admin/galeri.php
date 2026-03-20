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

    $q = $conn->query("SELECT gambar FROM galeri WHERE id=$id");
    $d = $q->fetch_assoc();

    if ($d['gambar'] && file_exists("../upload/galeri/" . $d['gambar'])) {
        unlink("../upload/galeri/" . $d['gambar']);
    }

    $conn->query("DELETE FROM galeri WHERE id=$id");
    header("Location: galeri.php");
    exit;
}

/* ============================
   TAMBAH DATA
==============================*/
if (isset($_POST['tambah'])) {

    $judul = $_POST['judul'];

    // Upload gambar
    $gambar = "";
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = time() . "_" . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../upload/galeri/" . $gambar);
    }

    $conn->query("INSERT INTO galeri (judul, gambar)
                  VALUES ('$judul', '$gambar')");

    header("Location: galeri.php");
    exit;
}

/* ============================
   EDIT DATA
==============================*/
if (isset($_POST['edit'])) {

    $id = $_POST['id'];
    $judul = $_POST['judul'];

    $q = $conn->query("SELECT * FROM galeri WHERE id=$id");
    $old = $q->fetch_assoc();

    $gambar = $old['gambar'];

    // Upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        if ($gambar && file_exists("../upload/galeri/" . $gambar)) {
            unlink("../upload/galeri/" . $gambar);
        }
        $gambar = time() . "_" . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../upload/galeri/" . $gambar);
    }

    $conn->query("UPDATE galeri SET
                    judul='$judul',
                    gambar='$gambar'
                  WHERE id=$id");

    header("Location: galeri.php");
    exit;
}

/* ============================
   AMBIL DATA
==============================*/
$result = $conn->query("SELECT * FROM galeri ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Galeri</title>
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

            <h2 class="mb-4">🖼️ Kelola Galeri</h2>

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Foto
            </button>

            <div class="card p-3 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">ID</th>
                                <th>Judul</th>
                                <th>Gambar</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php $modal_id = "edit_" . $row['id']; ?>

                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['judul'] ?></td>

                                <!-- GAMBAR -->
                                <td>
                                    <?php if ($row['gambar']): ?>
                                        <img src="../upload/galeri/<?= $row['gambar'] ?>" width="120">
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#<?= $modal_id ?>">✏️ Edit</button>

                                    <a href="galeri.php?hapus=<?= $row['id'] ?>"
                                       onclick="return confirm('Hapus data ini?')"
                                       class="btn btn-danger btn-sm">🗑️ Hapus</a>
                                </td>
                            </tr>

                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="<?= $modal_id ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form method="POST" enctype="multipart/form-data">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Foto Galeri</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                                <div class="mb-3">
                                                    <label>Judul</label>
                                                    <input type="text" name="judul" class="form-control" value="<?= $row['judul'] ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Gambar (opsional)</label><br>
                                                    <?php if ($row['gambar']): ?>
                                                        <img src="../upload/galeri/<?= $row['gambar'] ?>" width="120"><br><br>
                                                    <?php endif; ?>
                                                    <input type="file" name="gambar" class="form-control">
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
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" enctype="multipart/form-data">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Foto Galeri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" name="gambar" class="form-control" required>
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
