<?php
// layanan.php
include 'config.php'; // koneksi database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Bidang Pertanahan</title>
    <!-- CSS utama (otomatis menyesuaikan path) -->
    <link rel="stylesheet" href="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'css/style.css' : '../css/style.css'; ?>">

    <!-- Icon FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<?php include 'header.php'; ?>

<section class="layanan-section" id="layanan">
    <h2 class="section-title">Layanan Kami</h2>
    <div class="layanan-grid">
        <?php
        $sql_layanan = "SELECT * FROM layanan ORDER BY id ASC";
        $result_layanan = mysqli_query($conn, $sql_layanan);

        if(mysqli_num_rows($result_layanan) > 0){
            while($row = mysqli_fetch_assoc($result_layanan)){
                // Tentukan ikon
                $ikon_html = htmlspecialchars($row['ikon']);
                // Jika ada file gambar
                if(!empty($row['ikon_file']) && file_exists('../upload/layanan/' . $row['ikon_file'])){
                    $ikon_html = '<img src="../upload/layanan/' . htmlspecialchars($row['ikon_file']) . '" alt="ikon" style="width:40px;height:40px;">';
                } else {
                    $ikon_html = '<i class="' . htmlspecialchars($row['ikon']) . '"></i>';
                }
        ?>
            <div class="layanan-card">
                <?= $ikon_html; ?>
                <h4><?= htmlspecialchars($row['judul']); ?></h4>
                <p><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
            </div>
        <?php
            }
        } else {
            echo "<p class='text-center text-gray-600'>Belum ada layanan yang tersedia.</p>";
        }
        ?>
    </div> 
</section>

<style>
/* CSS sama persis dengan contoh awal */
.layanan-section {
    padding: 3rem 1rem;
    max-width: 1200px;
    margin: 0 auto;
}
.section-title {
    text-align: center;
    color: #5D7B6F;
    font-size: 2rem;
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
.layanan-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}
.layanan-card {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    border-left: 4px solid #5D7B6F;
    box-shadow: 0 4px 12px rgba(93,123,111,0.1);
    transition: all 0.3s ease;
}
.layanan-card:hover {
    background-color: #E9F0EB;
    transform: translateY(-5px);
}
.layanan-card i {
    font-size: 2rem;
    color: #5D7B6F;
    margin-bottom: 1rem;
}
.layanan-card img {
    margin-bottom: 1rem;
}
.layanan-card h4 {
    font-size: 1.2rem;
    margin-bottom: 0.8rem;
    color: #5D7B6F;
}
.layanan-card p {
    font-size: 0.95rem;
    color: #4A4A4A;
    line-height: 1.5;
}
@media (max-width: 768px) {
    .layanan-section {
        padding: 2rem 1rem;
    }
}
</style>

<?php include 'footer.php'; ?>
</body>
</html>
