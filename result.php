<?php

function e($s){
  return htmlspecialchars((string)$s ?? '', ENT_QUOTES, 'UTF-8');
}


$provinsi = $_POST['provinsi'] ?? '';
$kota     = $_POST['kota'] ?? '';
$nama     = $_POST['nama'] ?? '';
$umur     = $_POST['umur'] ?? '';
$waktu    = $_POST['waktu'] ?? '';
$bio      = $_POST['bio'] ?? '';
$gender   = $_POST['gender'] ?? '';
$hobi     = $_POST['hobi'] ?? []; 


$uploadError = '';
$uploadedPath = '';
if (isset($_FILES['berkas']) && is_array($_FILES['berkas'])) {
  if ($_FILES['berkas']['error'] === UPLOAD_ERR_OK && $_FILES['berkas']['size'] > 0) {
    $tmp  = $_FILES['berkas']['tmp_name'];
    $name = basename($_FILES['berkas']['name']);
    $size = (int)$_FILES['berkas']['size'];

    
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $tmp) ?: '';
    finfo_close($finfo);

    if (!isset($allowed[$mime])) {
      $uploadError = 'Tipe file tidak didukung.';
    } elseif ($size > 5*1024*1024) {
      $uploadError = 'Ukuran file terlalu besar (maks 5MB).';
    } else {
      
      $dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
      if (!is_dir($dir)) @mkdir($dir, 0777, true);

      
      $ext = $allowed[$mime];
      $safe = preg_replace('/[^a-zA-Z0-9._-]/','_', pathinfo($name, PATHINFO_FILENAME));
      $dest = $dir . DIRECTORY_SEPARATOR . $safe . '_' . time() . '.' . $ext;

      if (move_uploaded_file($tmp, $dest)) {
        
        $uploadedPath = 'uploads/' . basename($dest);
      } else {
        $uploadError = 'Gagal menyimpan file.';
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Hasil Laporan — Pencatatan Kriminal</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="styles.css" />
</head>
<body class="bg-gradient">
  <header class="container py-5">
    <div class="hero card border-0 shadow-lg p-4 p-md-5 text-center mx-auto">
      <span class="badge rounded-pill text-bg-success mb-2">Hasil</span>
      <h1 class="fw-bold mb-2">Laporan Terkirim</h1>
      <p class="text-muted mb-0">Detail input dari halaman sebelumnya tampil di bawah ini.</p>
    </div>
  </header>

  <main class="container pb-5">
    <div class="row g-4">
      <div class="col-12 col-lg-10 mx-auto">
        <div class="card border-0 shadow-lg">
          <div class="card-header bg-dark text-white">Ringkasan Laporan</div>
          <div class="card-body p-4">
            <div class="row g-4">
              <div class="col-md-7">
                <ul class="list-group shadow-sm">
                  <li class="list-group-item"><strong>Nama Pelapor:</strong> <?= e($nama) ?></li>
                  <li class="list-group-item"><strong>Umur:</strong> <?= e($umur) ?></li>
                  <li class="list-group-item"><strong>Gender:</strong> <?= e($gender) ?></li>
                  <li class="list-group-item"><strong>Waktu Kejadian:</strong> <?= e($waktu) ?></li>
                  <li class="list-group-item"><strong>Provinsi / Kota:</strong> <?= e($provinsi) ?> / <?= e($kota) ?></li>
                  <li class="list-group-item">
                    <strong>Kategori Kasus:</strong>
                    <?= $hobi ? e(implode(', ', (array)$hobi)) : '-' ?>
                  </li>
                  <li class="list-group-item">
                    <strong>Kronologi:</strong><br>
                    <pre class="mb-0"><?= e($bio) ?></pre>
                  </li>
                </ul>
                <div class="mt-3">
                  <a href="index.php" class="btn btn-outline-primary">Kembali ke Form</a>
                </div>
              </div>

              <div class="col-md-5">
                <div class="card border-0 shadow-sm">
                  <div class="card-header">Foto/Bukti</div>
                  <div class="card-body">
                    <?php if ($uploadedPath): ?>
                      <img src="<?= e($uploadedPath) ?>" class="img-fluid rounded border" alt="Bukti">
                      <div class="small text-muted mt-2">Tersimpan di: <?= e($uploadedPath) ?></div>
                    <?php else: ?>
                      <div class="alert alert-warning mb-0">
                        <?= $uploadError ? e($uploadError) : 'Tidak ada file yang diunggah.' ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div> <!-- row -->
          </div>
        </div>
        <div class="text-center small text-muted mt-3">Jaga kerahasiaan data. Demo UI — bukan untuk produksi.</div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
