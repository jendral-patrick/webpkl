<?php
// agenda.php
include 'config.php'; // koneksi database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Bidang Pertanahan</title>
    <link rel="icon" href="../img/logo.png" type="image/x-icon">
    <!-- CSS utama (otomatis menyesuaikan path) -->
    <link rel="stylesheet" href="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'css/style.css' : '../css/style.css'; ?>">

    <!-- Icon FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<?php include 'header.php'; ?>

<section class="agenda-section">
    <h2 class="section-title">Agenda Kegiatan</h2>
    <div class="agenda-grid">
        <?php
        $sql_agenda = "SELECT * FROM agenda ORDER BY tanggal ASC";
        $result_agenda = mysqli_query($conn, $sql_agenda);

        if(mysqli_num_rows($result_agenda) > 0){
            while($row = mysqli_fetch_assoc($result_agenda)){
                $tanggal = strtotime($row['tanggal']);
                $day = date('d', $tanggal);
                $month = strtoupper(date('M', $tanggal));
        ?>
        <div class="agenda-card">
            <div class="agenda-card-date">
                <div class="day"><?= $day; ?></div>
                <div class="month"><?= $month; ?></div>
            </div>
            <div class="agenda-card-content">
                <h4><?= htmlspecialchars($row['judul']); ?></h4>
                <p><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
            </div>
        </div>
        <?php
            }
        } else {
            echo "<p class='text-center text-gray-600'>Belum ada agenda yang tersedia.</p>";
        }
        ?>
    </div>
</section>

<style>
.agenda-section {
    max-width: 1200px;
    margin: 0 auto;
    padding: 3rem 1rem;
}

.section-title {
    text-align: center;
    font-size: 2rem;
    color: #5D7B6F;
    position: relative;
    padding-bottom: 0.5rem;
    margin-bottom: 2rem;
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

.agenda-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}

.agenda-card {
    display: flex;
    background-color: #ffffff;
    border-left: 4px solid #5D7B6F;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(93, 123, 111, 0.1);
    gap: 1.5rem;
    transition: all 0.3s ease;
}

.agenda-card:hover {
    background-color: #E9F0EB;
    transform: translateY(-5px);
}

.agenda-card-date {
    min-width: 60px;
    text-align: center;
}

.agenda-card-date .day {
    font-size: 2rem;
    font-weight: bold;
    color: #5D7B6F;
}

.agenda-card-date .month {
    font-size: 1rem;
    text-transform: uppercase;
    color: #D4B483;
}

.agenda-card-content h4 {
    margin: 0 0 0.5rem;
    color: #5D7B6F;
}

.agenda-card-content p {
    margin: 0;
    font-size: 0.95rem;
    color: #4A4A4A;
}

@media (max-width: 768px) {
    .agenda-card {
        flex-direction: column;
        align-items: flex-start;
    }

    .agenda-card-date {
        text-align: left;
        margin-bottom: 0.5rem;
    }
}
</style>

<?php include 'footer.php'; ?>
</body>
</html>
