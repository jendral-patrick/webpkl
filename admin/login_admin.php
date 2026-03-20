<?php
/* ======================================
   Keamanan tambahan session
   (HARUS sebelum session_start)
====================================== */
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.use_strict_mode', 1);

session_start();

/* ======================================
   Cegah caching halaman
====================================== */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

require '../config.php'; // koneksi database

$error = '';

/* ======================================
   Rate Limiting (Anti Brute Force)
====================================== */
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = time();
}

$blocked_time = 30; // blokir 30 detik setelah 5 gagal login
$attempt_limit = 5;

if ($_SESSION['login_attempts'] >= $attempt_limit) {
    if (time() - $_SESSION['last_attempt_time'] < $blocked_time) {
        $sisa = $blocked_time - (time() - $_SESSION['last_attempt_time']);
        die("<p style='color:red; text-align:center; margin-top:40px;'>Terlalu banyak percobaan login.<br>Coba lagi dalam <b>$sisa</b> detik.</p>");
    } else {
        $_SESSION['login_attempts'] = 0; // reset
    }
}

/* ======================================
   LOGIN
====================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    // Sanitasi email
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    // Query user
    $q = $conn->prepare("SELECT * FROM user WHERE email=? LIMIT 1");
    $q->bind_param("s", $email);
    $q->execute();
    $res = $q->get_result()->fetch_assoc();

    // Verifikasi password
    if ($res && password_verify($pass, $res['password'])) {

        session_regenerate_id(true); // keamanan session

        $_SESSION['admin']   = $res['nama_user']; // nama admin
        $_SESSION['user_id'] = $res['id'];        // id user

        // reset percobaan login
        $_SESSION['login_attempts'] = 0;

        header("Location: index.php");
        exit;

    } else {
        // Tambah jumlah gagal login
        $_SESSION['login_attempts'] += 1;
        $_SESSION['last_attempt_time'] = time();

        $sisa_gagal = $attempt_limit - $_SESSION['login_attempts'];

        $error = "Login gagal! Email atau password salah.<br>Sisa percobaan: $sisa_gagal";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Background Gradient */
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #4f46e5, #9333ea, #ec4899);
            background-size: 300% 300%;
            animation: gradientMove 12s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        @keyframes gradientMove {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        /* Card Glassmorphism */
        .glass-card {
            width: 380px;
            padding: 35px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: white;
        }

        .glass-card h3 {
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Input Styling */
        .form-control {
            border-radius: 12px;
            height: 50px;
            border: none;
            padding-left: 15px;
            font-size: 15px;
        }

        .form-control:focus {
            outline: none;
            box-shadow: 0 0 0 2px #fff;
        }

        /* Button Styling */
        .btn-login {
            height: 48px;
            border-radius: 12px;
            background: #ffffff;
            color: #6d28d9;
            font-weight: 600;
            border: none;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #f5f5f5;
            transform: scale(1.03);
        }

        .btn-back {
            height: 48px;
            border-radius: 12px;
            font-weight: 600;
            color: white;
            border: 2px solid white;
            background: transparent;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .alert {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="glass-card">

    <h3>Login Admin</h3>

    <?php if($error): ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>

        <input class="form-control mb-3" type="password" name="password" placeholder="Password" required autocomplete="new-password">

        <button class="btn btn-login w-100 mt-2">Masuk</button>
    </form>

    <a href="../index.php">
        <button class="btn btn-back w-100 mt-3">Kembali</button>
    </a>
</div>

</body>
</html>
