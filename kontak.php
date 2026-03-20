<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesan untuk Bidang Pertanahan</title>
  <!-- CSS utama -->
  <link rel="stylesheet" href="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'css/style.css' : '../css/style.css'; ?>">
  <!-- Icon FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- CSS utama (otomatis menyesuaikan path) -->
    <link rel="stylesheet" href="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'css/style.css' : '../css/style.css'; ?>">
</head>
<body>
  <?php include 'header.php'; include 'config.php'; ?>

<main class="container py-5">
  <h2 class="section-title">Kontak</h2>
  <p class="section-desc">Hubungi kami atau sampaikan saran Anda melalui formulir berikut.</p>

  <div class="row g-4">
    <!-- Kolom Kiri: Alamat & Maps -->
    <div class="col-lg-5">
      <div class="p-4 border rounded-3 h-100" style="background-color: white; border-left: 4px solid #5D7B6F; box-shadow: 0 4px 12px rgba(93,123,111,0.1);">
        <h5 class="fw-bold mb-3" style="color:#5D7B6F;">Alamat</h5>
        <p class="mb-2" style="color:#4A4A4A;">Jl. K.H. Abdul Halim No. 69, Majalengka</p>
        <p class="mb-2" style="color:#4A4A4A;">Telepon: (0233) 282223</p>
        <p class="mb-2" style="color:#4A4A4A;">E-Mail: dpkpp69@gmail.com</p>
        <div class="ratio ratio-16x9 rounded overflow-hidden mt-2">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1955.033663350924!2d108.20697764380492!3d-6.830982613789496!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f2f298bcb0243%3A0xaa8420c213ddc01f!2sDINAS%20PERUMAHAN%20KAWASAN%20PERMUKIMAN%20DAN%20PERTANAHAN%20KABUPATEN%20MAJALENGKA!5e1!3m2!1sen!2sid!4v1763015541590!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </div>

    <!-- Kolom Kanan: Form Saran -->
    <div class="col-lg-7">
      <div class="p-4 border rounded-3 h-100" style="background-color:white; border-left: 4px solid #5D7B6F; box-shadow: 0 4px 12px rgba(93,123,111,0.1);">
        <h5 class="fw-bold mb-3" style="color:#5D7B6F;">Kotak Saran</h5>
        <?php if(isset($_GET['s']) && $_GET['s']==='ok'): ?>
          <div class="alert alert-success">Terima kasih, saran Anda telah tersimpan.</div>
        <?php endif; ?>
        
        <form method="post" action="process_saran.php">
          <div class="mb-3">
            <label class="form-label" style="color:#4A4A4A;">Nama</label>
            <input name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label" style="color:#4A4A4A;">Email</label>
            <input name="email" type="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label" style="color:#4A4A4A;">Pesan/Saran</label>
            <textarea name="pesan" class="form-control" rows="5" required></textarea>
          </div>
          <button class="btn btn-outline-success">Kirim</button>
        </form>
      </div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>

<style>
  .container h2 {
    text-align: center;
    color: #5D7B6F;
    font-size: 2rem;
    margin-bottom: 1rem;
    position: relative;
    padding-bottom: 0.5rem;
  }
  .container h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 3px;
    background-color: #D4B483;
  }
  .section-desc {
    text-align: center;
    color:#4A4A4A;
    margin-bottom: 2rem;
    font-size: 1rem;
  }
  .form-control {
    border-radius: 8px;
    font-size: 0.95rem;
  }
  .btn-outline-success {
    border-radius: 8px;
    font-size: 1rem;
    padding: 0.5rem 1.2rem;
  }
  @media(max-width:768px){
    .row.g-4{
      flex-direction: column;
    }
  }
</style>
</body>
</html>
