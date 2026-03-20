<?php
include 'config.php';
include 'header.php';

// Ambil data profil
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil LIMIT 1"));

// Ambil data sejarah
$result_sejarah = mysqli_query($conn, "SELECT * FROM sejarah ORDER BY id ASC");

// Ambil data struktur organisasi
$result_struktur = mysqli_query($conn, "SELECT * FROM struktur_organisasi ORDER BY level ASC, parent_id ASC, id ASC");

// Ambil data capaian
$result_capaian = mysqli_query($conn, "SELECT * FROM capaian ORDER BY tahun ASC");

// Ambil data rencana kegiatan
$result_rencana = mysqli_query($conn, "SELECT * FROM rencana_kegiatan ORDER BY tahun ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($profil['judul']); ?></title>

  <!-- Tailwind & Bootstrap -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-50">

<!-- 🔰 LOGO PROFIL -->
<div class="flex justify-center items-center mb-8 mt-16">
  <div class="flex justify-center items-center bg-green-100 rounded-full p-6">
    <img src="upload/profil/<?= htmlspecialchars($profil['gambar_logo']); ?>" alt="Logo Profil" class="w-32 h-32 object-contain mx-auto">
  </div>
</div>

<!-- 🔰 ISI PROFIL -->
<div class="max-w-5xl mx-auto bg-white shadow-md rounded-lg p-8 mb-12">
  <h1 class="text-4xl font-bold text-green-800 mb-2 text-center"><?= htmlspecialchars($profil['judul']); ?></h1>
  <p class="text-xl text-green-600 text-center mb-6"><?= htmlspecialchars($profil['subjudul']); ?></p>

  <!-- GAMBAR PROFIL UTAMA -->
  <div class="mt-4 mb-8">
    <img src="upload/profil/<?= htmlspecialchars($profil['gambar_utama']); ?>" alt="Gambar Profil Utama" class="rounded-lg shadow-md w-full object-cover">
  </div>

  <!-- DESKRIPSI -->
  <p class="text-gray-700 leading-relaxed text-justify"><?= nl2br(htmlspecialchars($profil['deskripsi'])); ?></p>
</div>

<!-- Bagian Sejarah -->
<section class="mb-16 bg-white rounded-xl shadow-md p-8">
  <h2 class="text-2xl font-bold text-green-800 mb-6 pb-2 border-b-2 border-green-200">Sejarah Pembentukan</h2>

  <?php if(mysqli_num_rows($result_sejarah) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result_sejarah)): ?>
      <div class="grid md:grid-cols-2 gap-8 mb-12 items-center">
        <div>
          <p class="text-gray-700 leading-relaxed text-justify"><?= nl2br(htmlspecialchars($row['isi'])); ?></p>
        </div>
        <?php if(!empty($row['gambar'])): ?>
          <div class="flex justify-center">
            <img src="upload/sejarah/<?= htmlspecialchars($row['gambar']); ?>" alt="Gambar Sejarah" class="rounded-lg shadow-md object-cover" style="width:280px; height:auto;">
          </div>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-gray-600 italic">Belum ada data sejarah yang tersedia.</p>
  <?php endif; ?>
</section>

<!-- Bagian Struktur -->
<section class="mb-16 bg-white rounded-xl shadow-md p-8">
  <h2 class="text-2xl font-bold text-green-800 mb-6 text-center">Struktur DPKPP Juli 2025</h2>
  <div class="max-w-xl mx-auto">
    <?php
    $struktur = [];
    while($row = mysqli_fetch_assoc($result_struktur)) $struktur[] = $row;

    function tampilkanStrukturVertikal($data, $parent_id = 0){
        $children = array_filter($data, fn($item)=>$item['parent_id']==$parent_id);
        if(count($children)>0){
            foreach($children as $child){
                $bg = $child['level']==1?'bg-blue-300 text-blue-900':
                      ($child['level']==2?'bg-blue-300 text-blue-900':'bg-blue-100 text-blue-800');
                echo "<div class='text-center mb-2'>";
                echo "<div class='$bg border border-blue-600 font-bold px-3 py-2 rounded'>";
                echo htmlspecialchars($child['jabatan']);
                echo "</div>";
                echo "<div class='connector-vertical' style='height:20px; width:2px; background-color:#2563eb; margin:0 auto;'></div>";
                tampilkanStrukturVertikal($data, $child['id']);
                echo "</div>";
            }
        }
    }

    tampilkanStrukturVertikal($struktur);
    ?>
  </div>
</section>

<!-- Bagian Capaian -->
<section class="mb-16 bg-white rounded-xl shadow-md overflow-hidden p-8">
  <h2 class="text-2xl font-bold text-green-800 mb-8 text-center">Capaian yang Sudah Dilaksanakan</h2>
  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php if(mysqli_num_rows($result_capaian)>0): ?>
      <?php while($row = mysqli_fetch_assoc($result_capaian)): ?>
        <div class="achievement-card p-6 border hover:bg-gray-50 transition-all rounded-lg">
          <div class="flex items-start mb-3">
            <div class="bg-green-100 p-3 rounded-full mr-4">
              <img src="upload/capaian/<?= htmlspecialchars($row['ikon']); ?>" alt="Ikon capaian" class="w-6 h-6">
            </div>
            <div>
              <h3 class="font-bold text-lg text-gray-800"><?= htmlspecialchars($row['judul']); ?></h3>
              <p class="text-purple-600 font-medium">Tahun <?= htmlspecialchars($row['tahun']); ?></p>
            </div>
          </div>
          <p class="text-gray-600"><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-gray-600 italic">Belum ada data capaian yang tersedia.</p>
    <?php endif; ?>
  </div>
</section>

<!-- Bagian Rencana Kegiatan 2025 -->
<section class="mb-16 p-8">
  <h2 class="text-2xl font-bold text-green-800 mb-8 text-center">Rencana Kegiatan 2025</h2>
  <div class="grid md:grid-cols-2 gap-6">
    <?php if(mysqli_num_rows($result_rencana)>0): ?>
      <?php while($row = mysqli_fetch_assoc($result_rencana)): ?>
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all">
          <div class="flex items-center mb-3">
            <div class="bg-green-100 p-2 rounded-lg mr-4">
              <img src="upload/rencana/<?= htmlspecialchars($row['ikon']); ?>" alt="Ikon rencana" class="w-6 h-6">
            </div>
            <div>
              <h3 class="font-bold text-lg text-gray-800"><?= htmlspecialchars($row['judul']); ?></h3>
              <time class="text-blue-600 text-sm"><?= htmlspecialchars($row['tahun']); ?></time>
            </div>
          </div>
          <p class="text-gray-600"><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-gray-600 italic text-center">Belum ada data rencana kegiatan yang tersedia.</p>
    <?php endif; ?>
  </div>

</section>

<?php include 'footer.php'; ?>
</body>
</html>
