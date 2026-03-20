<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bidang Pertanahan dan PSU Kab. Majalengka</title>
    <link rel="icon" href="img/logo.png" type="image/x-icon">

    <!-- CSS utama (otomatis menyesuaikan path) -->
    <link rel="stylesheet" href="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'css/style.css' : '../css/style.css'; ?>">

    <!-- Icon FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <!-- Header -->
    <?php include 'header.php'; ?>

    <section class="hero" id="home">
        <div class="hero-content fade-in">
            <h2>Selamat Datang di Bidang Pertanahan Prasarana, Sarana, dan Utilitas Umum</h2>
            <a href="layanan.php" class="btn">Lihat Layanan</a>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>
</html>
