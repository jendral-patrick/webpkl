<?php
// galeri.php
include 'config.php'; // koneksi database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Bidang Pertanahan</title>
    <link rel="icon" href="../img/logo.png" type="image/x-icon">

    <!-- CSS utama -->
    <link rel="stylesheet" href="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'css/style.css' : '../css/style.css'; ?>">

    <!-- Icon FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<?php include 'header.php'; ?>

<section class="gallery-section">
    <div class="container">
        <h2 class="section-title">Galeri Foto</h2>
        <div class="gallery-grid">
            <?php
            $sql_galeri = "SELECT * FROM galeri ORDER BY id ASC";
            $result_galeri = mysqli_query($conn, $sql_galeri);

            if(mysqli_num_rows($result_galeri) > 0){
                while($row = mysqli_fetch_assoc($result_galeri)){
            ?>
            <div class="gallery-item">
                <img src="upload/galeri/<?= htmlspecialchars($row['gambar']); ?>" 
                     alt="<?= htmlspecialchars($row['judul']); ?>" 
                     class="gallery-img">
                <div class="gallery-caption"><?= htmlspecialchars($row['judul']); ?></div>
            </div>
            <?php
                }
            } else {
                echo "<p class='text-center text-gray-600'>Belum ada foto di galeri.</p>";
            }
            ?>
        </div>
    </div>
</section>

<style>
.gallery-section {
    margin: 3rem auto;
    padding: 2rem;
    background-color: white;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(93, 123, 111, 0.1);
}

.section-title {
    text-align: center;
    color: #5D7B6F;
    font-size: 2.5rem;
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 0.5rem;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 3px;
    background-color: #D4B483;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.gallery-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}

.gallery-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-img {
    transform: scale(1.05);
}

.gallery-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: rgba(93,123,111,0.8);
    color: white;
    padding: 1rem;
    text-align: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-item:hover .gallery-caption {
    opacity: 1;
}

@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px,1fr));
    }
    .gallery-img {
        height: 180px;
    }
}
</style>

<?php include 'footer.php'; ?>
</body>
</html>
