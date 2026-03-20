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

    $q = $conn->query("SELECT gambar_utama, gambar_logo FROM profil WHERE id=$id");
    $d = $q->fetch_assoc();

    if ($d['gambar_utama'] && file_exists("../upload/profil/" . $d['gambar_utama'])) {
        unlink("../upload/profil/" . $d['gambar_utama']);
    }
    if ($d['gambar_logo'] && file_exists("../upload/profil/" . $d['gambar_logo'])) {
        unlink("../upload/profil/" . $d['gambar_logo']);
    }

    $conn->query("DELETE FROM profil WHERE id=$id");
    header("Location: profil.php");
    exit;
}

/* ============================
   TAMBAH DATA
==============================*/
if (isset($_POST['tambah'])) {

    $deskripsi = $_POST['deskripsi'];

    // Upload gambar utama
    $gambar_utama = "";
    if (!empty($_FILES['gambar_utama']['name'])) {
        $gambar_utama = time() . "_utama_" . $_FILES['gambar_utama']['name'];
        move_uploaded_file($_FILES['gambar_utama']['tmp_name'], "../upload/profil/" . $gambar_utama);
    }

    // Upload gambar logo
    $gambar_logo = "";
    if (!empty($_FILES['gambar_logo']['name'])) {
        $gambar_logo = time() . "_logo_" . $_FILES['gambar_logo']['name'];
        move_uploaded_file($_FILES['gambar_logo']['tmp_name'], "../upload/profil/" . $gambar_logo);
    }

    $conn->query("INSERT INTO profil (deskripsi, gambar_utama, gambar_logo)
                  VALUES ('$deskripsi', '$gambar_utama', '$gambar_logo')");

    header("Location: profil.php");
    exit;
}

/* ============================
   EDIT DATA
==============================*/
if (isset($_POST['edit'])) {

    $id = $_POST['id'];
    $deskripsi = $_POST['deskripsi'];

    $q = $conn->query("SELECT * FROM profil WHERE id=$id");
    $old = $q->fetch_assoc();

    $gambar_utama = $old['gambar_utama'];
    $gambar_logo  = $old['gambar_logo'];

    // Upload gambar utama baru
    if (!empty($_FILES['gambar_utama']['name'])) {
        if ($gambar_utama && file_exists("../upload/profil/" . $gambar_utama)) {
            unlink("../upload/profil/" . $gambar_utama);
        }
        $gambar_utama = time() . "_utama_" . $_FILES['gambar_utama']['name'];
        move_uploaded_file($_FILES['gambar_utama']['tmp_name'], "../upload/profil/" . $gambar_utama);
    }

    // Upload gambar logo baru
    if (!empty($_FILES['gambar_logo']['name'])) {
        if ($gambar_logo && file_exists("../upload/profil/" . $gambar_logo)) {
            unlink("../upload/profil/" . $gambar_logo);
        }
        $gambar_logo = time() . "_logo_" . $_FILES['gambar_logo']['name'];
        move_uploaded_file($_FILES['gambar_logo']['tmp_name'], "../upload/profil/" . $gambar_logo);
    }

    $conn->query("UPDATE profil SET
                    deskripsi='$deskripsi',
                    gambar_utama='$gambar_utama',
                    gambar_logo='$gambar_logo'
                  WHERE id=$id");

    header("Location: profil.php");
    exit;
}

/* ============================
   AMBIL DATA
==============================*/
$result = $conn->query("SELECT * FROM profil ORDER BY id DESC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Profil</title>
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

            <h2 class="mb-4">📄 Kelola Profil Website</h2>

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Data Profil
            </button>

            <div class="card p-3 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">ID</th>
                                <th>Deskripsi</th>
                                <th>Gambar Utama</th>
                                <th>Logo</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php $modal_id = "edit_" . $row['id']; ?>

                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= nl2br($row['deskripsi']) ?></td>

                                <!-- GAMBAR UTAMA -->
                                <td>
                                    <?php if ($row['gambar_utama']): ?>
                                        <img src="../upload/profil/<?= $row['gambar_utama'] ?>" width="120">
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada</span>
                                    <?php endif; ?>
                                </td>

                                <!-- LOGO -->
                                <td>
                                    <?php if ($row['gambar_logo']): ?>
                                        <img src="../upload/profil/<?= $row['gambar_logo'] ?>" width="120">
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#<?= $modal_id ?>">✏️ Edit</button>

                                    <a href="profil.php?hapus=<?= $row['id'] ?>"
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
                                                <h5 class="modal-title">Edit Profil</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                                <div class="mb-3">
                                                    <label>Deskripsi</label>
                                                    <textarea name="deskripsi" rows="4" class="form-control"
                                                    required><?= $row['deskripsi'] ?></textarea>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Gambar Utama (opsional)</label><br>
                                                    <?php if ($row['gambar_utama']): ?>
                                                        <img src="../upload/profil/<?= $row['gambar_utama'] ?>" width="120"><br><br>
                                                    <?php endif; ?>
                                                    <input type="file" name="gambar_utama" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label>Logo (opsional)</label><br>
                                                    <?php if ($row['gambar_logo']): ?>
                                                        <img src="../upload/profil/<?= $row['gambar_logo'] ?>" width="120"><br><br>
                                                    <?php endif; ?>
                                                    <input type="file" name="gambar_logo" class="form-control">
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
                    <h5 class="modal-title">Tambah Profil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Gambar Utama</label>
                        <input type="file" name="gambar_utama" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Logo</label>
                        <input type="file" name="gambar_logo" class="form-control">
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
