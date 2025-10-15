<?php  ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pencatatan Kriminal — Form Laporan</title>


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <link rel="stylesheet" href="styles.css" />
</head>
<body class="bg-gradient">

  <header class="container py-5">
    <div class="hero card border-0 shadow-lg p-4 p-md-5 text-center mx-auto">
      <span class="badge rounded-pill text-bg-danger mb-2">Pencatatan Kriminal</span>
      <h1 class="fw-bold mb-2">Form Laporan Kasus</h1>
      <p class="text-muted mb-0">Isi detail laporan. Setelah kirim, kamu bakal lihat hasilnya di halaman berikutnya.</p>
    </div>
  </header>

  <main class="container pb-5">
    <div class="row g-4">
      <div class="col-12 col-lg-8 mx-auto">
        <div class="card shadow-lg border-0">
          <div class="card-header bg-dark text-white">
            Data Laporan
          </div>
          <div class="card-body p-4">
   
            <form id="reportForm" class="row g-3" action="result.php" method="POST" enctype="multipart/form-data">
              <!-- Select Provinsi -->
              <div class="col-md-6">
                <label for="provinsi" class="form-label">Provinsi</label>
                <select id="provinsi" name="provinsi" class="form-select" required>
                  <option value="">Pilih provinsi...</option>
                </select>
              </div>

              <div class="col-md-6">
                <label for="kota" class="form-label">Kota/Kabupaten</label>
                <select id="kota" name="kota" class="form-select" required>
                  <option value="">Pilih kota/kab...</option>
                </select>
              </div>

              <div class="col-md-6">
                <label for="nama" class="form-label">Nama Pelapor</label>
                <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama lengkap" required />
              </div>

              <div class="col-md-3">
                <label for="umur" class="form-label">Umur</label>
                <input type="number" id="umur" name="umur" class="form-control" min="1" max="120" placeholder="18" required />
              </div>

              <div class="col-md-3">
                <label for="waktu" class="form-label">Waktu Kejadian</label>
                <input type="datetime-local" id="waktu" name="waktu" class="form-control" required />
              </div>

              <div class="col-12">
                <label for="bio" class="form-label">Kronologi Singkat</label>
                <textarea id="bio" name="bio" class="form-control" rows="3" placeholder="Ringkas, padat, jelas..."></textarea>
              </div>

              <div class="col-md-6">
                <label class="form-label d-block">Jenis Kelamin Pelapor</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="gender" id="genderL" value="Laki-laki" required>
                  <label class="form-check-label" for="genderL">Laki-laki</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="gender" id="genderP" value="Perempuan">
                  <label class="form-check-label" for="genderP">Perempuan</label>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label d-block">Kategori Kasus</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="kat1" name="hobi[]" value="Pencurian">
                  <label class="form-check-label" for="kat1">Pencurian</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="kat2" name="hobi[]" value="Penganiayaan">
                  <label class="form-check-label" for="kat2">Penganiayaan</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="kat3" name="hobi[]" value="Penipuan">
                  <label class="form-check-label" for="kat3">Penipuan</label>
                </div>
              </div>

              <div class="col-12">
                <label for="berkas" class="form-label">Upload Foto/Bukti</label>
                <input class="form-control" type="file" id="berkas" name="berkas" accept="image/*">
                <div class="form-text">Format: JPG/PNG/GIF. Maks. 5MB.</div>
                <img id="previewImg" class="img-thumbnail mt-2 d-none" alt="Preview" style="max-height:200px;">
              </div>

              <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Kirim Laporan</button>
                <button type="reset" class="btn btn-outline-secondary">Reset</button>
              </div>
            </form>
          </div>
        </div>


        <div class="text-center small text-muted mt-3">Powered by Bootstrap 5 • Vanilla JS (AJAX) • PHP</div>
      </div>
    </div>
  </main>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="script.js"></script>
</body>
</html>
