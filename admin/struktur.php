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
    $conn->query("DELETE FROM struktur_organisasi WHERE id=$id");
    header("Location: struktur.php");
    exit;
}

/* ======================================
   TAMBAH DATA
====================================== */
if (isset($_POST['tambah'])) {
    $jabatan = $_POST['jabatan'];
    $level = intval($_POST['level']);
    $parent_id = intval($_POST['parent_id']);

    $conn->query("INSERT INTO struktur_organisasi (jabatan, level, parent_id)
                  VALUES ('$jabatan', $level, $parent_id)");
    header("Location: struktur.php");
    exit;
}

/* ======================================
   EDIT DATA
====================================== */
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $jabatan = $_POST['jabatan'];
    $level = intval($_POST['level']);
    $parent_id = intval($_POST['parent_id']);

    $conn->query("UPDATE struktur_organisasi SET
                    jabatan='$jabatan',
                    level=$level,
                    parent_id=$parent_id
                  WHERE id=$id");
    header("Location: struktur.php");
    exit;
}

/* ======================================
   AMBIL DATA
====================================== */
$result = $conn->query("SELECT * FROM struktur_organisasi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Struktur Organisasi</title>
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
            <h2 class="mb-4">🏢 Kelola Struktur Organisasi</h2>

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Jabatan
            </button>

            <div class="card p-3 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">ID</th>
                                <th>Jabatan</th>
                                <th>Level</th>
                                <th>Parent ID</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php $modal_id = "edit_" . $row['id']; ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['jabatan'] ?></td>
                                <td class="text-center"><?= $row['level'] ?></td>
                                <td class="text-center"><?= $row['parent_id'] ?></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#<?= $modal_id ?>">✏️ Edit</button>
                                    <a href="struktur.php?hapus=<?= $row['id'] ?>"
                                       onclick="return confirm('Hapus data ini?')"
                                       class="btn btn-danger btn-sm">🗑️ Hapus</a>
                                </td>
                            </tr>

                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="<?= $modal_id ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Jabatan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                                <div class="mb-3">
                                                    <label>Jabatan</label>
                                                    <input type="text" name="jabatan" class="form-control" value="<?= $row['jabatan'] ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Level</label>
                                                    <input type="number" name="level" class="form-control" value="<?= $row['level'] ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Parent ID</label>
                                                    <input type="number" name="parent_id" class="form-control" value="<?= $row['parent_id'] ?>">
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
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jabatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Level</label>
                        <input type="number" name="level" class="form-control" value="0" required>
                    </div>

                    <div class="mb-3">
                        <label>Parent ID</label>
                        <input type="number" name="parent_id" class="form-control" value="0">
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
