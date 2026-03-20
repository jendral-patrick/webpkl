<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

require '../config.php';

/* ============================
   HAPUS USER
==============================*/
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM user WHERE id=$id");
    header("Location: user.php");
    exit;
}

/* ============================
   TAMBAH USER
==============================*/
if (isset($_POST['tambah'])) {
    $nama_user = $_POST['nama_user'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash password sebelum disimpan
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO user (email, password, nama_user) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $password_hash, $nama_user);
    $stmt->execute();

    header("Location: user.php");
    exit;
}

/* ============================
   EDIT USER
==============================*/
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama_user = $_POST['nama_user'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE user SET email=?, nama_user=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $email, $nama_user, $password_hash, $id);
    } else {
        // Jika password tidak diisi, tetap gunakan password lama
        $stmt = $conn->prepare("UPDATE user SET email=?, nama_user=? WHERE id=?");
        $stmt->bind_param("ssi", $email, $nama_user, $id);
    }

    $stmt->execute();
    header("Location: user.php");
    exit;
}

/* ============================
   AMBIL DATA USER
==============================*/
$result = $conn->query("SELECT * FROM user ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User Admin</title>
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

            <h2 class="mb-4">👤 Kelola User Admin</h2>

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah User
            </button>

            <div class="card p-3 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">ID</th>
                                <th>Nama User</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php $modal_id = "edit_" . $row['id']; ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['nama_user']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td>••••••••</td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#<?= $modal_id ?>">✏️ Edit</button>
                                    <a href="user.php?hapus=<?= $row['id'] ?>"
                                       onclick="return confirm('Hapus user ini?')"
                                       class="btn btn-danger btn-sm">🗑️ Hapus</a>
                                </td>
                            </tr>

                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="<?= $modal_id ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form method="POST">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                                <div class="mb-3">
                                                    <label>Nama User</label>
                                                    <input type="text" name="nama_user" class="form-control" value="<?= htmlspecialchars($row['nama_user']) ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Email</label>
                                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Password (kosongkan jika tidak ingin diubah)</label>
                                                    <input type="password" name="password" class="form-control">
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
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama User</label>
                        <input type="text" name="nama_user" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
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
