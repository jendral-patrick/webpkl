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

    $q = $conn->query("SELECT gambar FROM sejarah WHERE id=$id");
    $d = $q->fetch_assoc();

    if ($d['gambar'] && file_exists("../upload/sejarah/" . $d['gambar'])) {
        unlink("../upload/sejarah/" . $d['gambar']);
    }

    $conn->query("DELETE FROM sejarah WHERE id=$id");
    header("Location: sejarah.php");
    exit;
}

/* ======================================
   TAMBAH DATA
====================================== */
if (isset($_POST['tambah'])) {

    $isi = $_POST['isi'];

    $gambar = "";
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = time() . "_" . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../upload/sejarah/" . $gambar);
    }

    $conn->query("INSERT INTO sejarah (isi, gambar)
                  VALUES ('$isi', '$gambar')");

    header("Location: sejarah.php");
    exit;
}


/* ======================================
   EDIT DATA
====================================== */
if (isset($_POST['edit'])) {

    $id = $_POST['id'];
    $isi = $_POST['isi'];

    $q = $conn->query("SELECT * FROM sejarah WHERE id=$id");
    $old = $q->fetch_assoc();

    $gambar = $old['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        if ($gambar && file_exists("../upload/sejarah/" . $gambar)) {
            unlink("../upload/sejarah/" . $gambar);
        }

        $gambar = time() . "_" . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../upload/sejarah/" . $gambar);
    }

    $conn->query("UPDATE sejarah SET
                    isi='$isi',
                    gambar='$gambar'
                  WHERE id=$id");

    header("Location: sejarah.php");
    exit;
}


/* ======================================
   AMBIL DATA
====================================== */
$result = $conn->query("SELECT * FROM sejarah ORDER BY id DESC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Sejarah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">

        <?php include 'sidebar.php'; ?>

        <main class="col-md-9 col-lg-10 p-4">
            <h2 class="mb-4">📜 Kelola Sejarah</h2>

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Data Sejarah
            </button>

            <div class="card p-3 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">ID</th>
                                <th>Isi</th>
                                <th>Gambar</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php $modal_id = "edit_" . $row['id']; ?>

                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= nl2br($row['isi']) ?></td> 

                                <td>
                                    <?php if ($row['gambar']): ?>
                                        <img src="../upload/sejarah/<?= $row['gambar'] ?>" width="120">
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#<?= $modal_id ?>">✏️ Edit</button>

                                    <a href="sejarah.php?hapus=<?= $row['id'] ?>"
                                       onclick="return confirm('Hapus data ini?')"
                                       class="btn btn-danger btn-sm">🗑️ Hapus</a>
                                </td>
                            </tr>

                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="<?= $modal_id ?>">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <form method="POST" enctype="multipart/form-data">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Sejarah</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                                <div class="mb-3">
                                                    <label>Isi</label>
                                                    <textarea name="isi" rows="4" class="form-control"
                                                    required><?= $row['isi'] ?></textarea>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Gambar (opsional)</label><br>
                                                    <?php if ($row['gambar']): ?>
                                                        <img src="../upload/sejarah/<?= $row['gambar'] ?>" width="150"><br><br>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form method="POST" enctype="multipart/form-data">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Sejarah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Isi</label>
                        <textarea name="isi" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" name="gambar" class="form-control">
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
