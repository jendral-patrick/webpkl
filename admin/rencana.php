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

    // Ambil data ikon file jika ada
    $q = $conn->query("SELECT ikon FROM rencana_kegiatan WHERE id=$id");
    $d = $q->fetch_assoc();
    if ($d['ikon'] && file_exists("../upload/rencana/" . $d['ikon'])) {
        unlink("../upload/rencana/" . $d['ikon']);
    }

    $conn->query("DELETE FROM rencana_kegiatan WHERE id=$id");
    header("Location: rencana_kegiatan.php");
    exit;
}

/* ======================================
   TAMBAH DATA
====================================== */
if (isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $tahun = $_POST['tahun'];
    $deskripsi = $_POST['deskripsi'];
    $ikon = $_POST['ikon'] ?? '';

    // Upload ikon file
    $ikon_file = '';
    if (isset($_FILES['ikon_file']) && $_FILES['ikon_file']['error'] == 0) {
        $ikon_file = time() . '_' . $_FILES['ikon_file']['name'];
        move_uploaded_file($_FILES['ikon_file']['tmp_name'], '../upload/rencana/' . $ikon_file);
    }

    $ikon_db = $ikon_file ?: $ikon;

    $conn->query("INSERT INTO rencana_kegiatan (judul, tahun, deskripsi, ikon)
                  VALUES ('$judul', '$tahun', '$deskripsi', '$ikon_db')");
    header("Location: rencana.php");
    exit;
}

/* ======================================
   EDIT DATA
====================================== */
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $judul = $_POST['judul'];
    $tahun = $_POST['tahun'];
    $deskripsi = $_POST['deskripsi'];
    $ikon = $_POST['ikon'] ?? '';

    // Ambil data lama
    $q = $conn->query("SELECT ikon FROM rencana_kegiatan WHERE id=$id");
    $old = $q->fetch_assoc();
    $ikon_db = $old['ikon'];

    // Upload ikon baru
    if (isset($_FILES['ikon_file']) && $_FILES['ikon_file']['error'] == 0) {
        if ($ikon_db && file_exists('../upload/rencana/' . $ikon_db)) {
            unlink('../upload/rencana/' . $ikon_db);
        }
        $ikon_db = time() . '_' . $_FILES['ikon_file']['name'];
        move_uploaded_file($_FILES['ikon_file']['tmp_name'], '../upload/rencana/' . $ikon_db);
    } elseif ($ikon) {
        $ikon_db = $ikon;
    }

    $conn->query("UPDATE rencana_kegiatan SET
                    judul='$judul',
                    tahun='$tahun',
                    deskripsi='$deskripsi',
                    ikon='$ikon_db'
                  WHERE id=$id");
    header("Location: rencana.php");
    exit;
}

/* ======================================
   AMBIL DATA
====================================== */
$result = $conn->query("SELECT * FROM rencana_kegiatan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Rencana Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        i.fas, i.fab { font-size: 1.2rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <main class="col-md-9 col-lg-10 p-4">
            <h2 class="mb-4">📅 Kelola Rencana Kegiatan</h2>

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Rencana Kegiatan
            </button>

            <div class="card p-3 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">ID</th>
                                <th>Judul</th>
                                <th>Tahun</th>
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
                                <td><?= htmlspecialchars($row['judul']) ?></td>
                                <td class="text-center"><?= $row['tahun'] ?></td>
                                <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                                <td class="text-center">
                                    <?php if (file_exists('../upload/rencana/' . $row['ikon'])): ?>
                                        <img src="../upload/rencana/<?= htmlspecialchars($row['ikon']) ?>" class="w-6 h-6" style="max-width:32px;">
                                    <?php else: ?>
                                        <i class="<?= htmlspecialchars($row['ikon']) ?>"></i>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#<?= $modal_id ?>">✏️ Edit</button>
                                    <a href="rencana_kegiatan.php?hapus=<?= $row['id'] ?>"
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
                                                <h5 class="modal-title">Edit Rencana Kegiatan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                                <div class="mb-3">
                                                    <label>Judul</label>
                                                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($row['judul']) ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Tahun</label>
                                                    <input type="number" name="tahun" class="form-control" value="<?= $row['tahun'] ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Deskripsi</label>
                                                    <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($row['deskripsi']) ?></textarea>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Ikon (Gambar atau FontAwesome)</label>
                                                    <input type="text" name="ikon" class="form-control" value="<?= htmlspecialchars($row['ikon']) ?>">
                                                    <input type="file" name="ikon_file" class="form-control mt-2">
                                                    <small class="text-muted">Ketik kelas FontAwesome atau pilih file gambar.</small>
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
                    <h5 class="modal-title">Tambah Rencana Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Tahun</label>
                        <input type="number" name="tahun" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Ikon (Gambar atau FontAwesome)</label>
                        <input type="text" name="ikon" class="form-control" value="fas fa-calendar">
                        <input type="file" name="ikon_file" class="form-control mt-2">
                        <small class="text-muted">Ketik kelas FontAwesome atau pilih file gambar.</small>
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
