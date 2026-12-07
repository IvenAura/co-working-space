<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Room</title>
  <link rel="stylesheet" href="style.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<?php if (!$is_logged_in): ?>
  <div class="container mt-5 pt-5">
    <div class="alert alert-warning text-center" role="alert">
      <h4 class="alert-heading">Akses Ditolak</h4>
      <p>Anda harus login terlebih dahulu untuk mengakses halaman ini.</p>
      <hr>
      <a href="../Login/login.php" class="btn btn-primary">Login Sekarang</a>
    </div>
  </div>
<?php else: ?>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top px-4 shadow">
    <a class="navbar-brand" href="#">
      <img src="logo.png" alt="Logo" height="40" />
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../Home/index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="../About/index.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="../Ruangan/index.html">Ruangan</a></li>

        <!-- Komunitas Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="komunitasDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Komunitas
          </a>
          <ul class="dropdown-menu custom-dropdown" aria-labelledby="komunitasDropdown">
            <li><a class="dropdown-item" href="../Komunitasall/index.html">All</a></li>
            <li><a class="dropdown-item" href="../Komunitas/star_up.html">Start Up</a></li>
            <li><a class="dropdown-item" href="../Komunitas/umkm.html">UMKM</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="../Berita/index.html">Berita</a></li>

        <!-- Galeri Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="galeriDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Galeri
          </a>
          <ul class="dropdown-menu custom-dropdown" aria-labelledby="galeriDropdown">
            <li><a class="dropdown-item" href="../Galeri/all.html">ALL</a></li>
            <li><a class="dropdown-item" href="../Galeri/foto.html">Foto</a></li>
            <li><a class="dropdown-item" href="../Galeri/video.html">Video</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="../Reservasi/index.php">Reservasi</a></li>
        <li class="nav-item"><a class="nav-link" href="../project-buku-tamu/index.php">Buku Tamu</a></li>
        <<!-- Login Dropdown -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Login
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="loginDropdown">
          <li><a class="dropdown-item" href="http://localhost/Co-Workingspace/Login/login.php">Login User</a></li>
          <li><a class="dropdown-item" href="http://localhost/Co-Workingspace/LoginAdmin/login.php">Login Admin</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
  <!-- Hero Carousel Section -->
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="hero d-flex align-items-end justify-content-start" style="background-image: url('background.jpeg');">
          <div class="container caption-box text-white mb-3 ms-3">
            <h2 class="fw-bold">CO-Working Space Tri Lomba Juang<br />Mugas Semarang</h2>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="hero d-flex align-items-end justify-content-start" style="background-image: url('background2.jpeg');">
          <div class="container caption-box text-white mb-3 ms-3">
            <h2 class="fw-bold">CO-Working Space Tri Lomba Juang<br />Mugas Semarang</h2>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="hero d-flex align-items-end justify-content-start" style="background-image: url('background3.jpeg');">
          <div class="container caption-box text-white mb-3 ms-3">
            <h2 class="fw-bold">CO-Working Space Tri Lomba Juang<br />Mugas Semarang</h2>
          </div>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
  <br>

  <div class="container">
    <select id="roomSelect">
      <option value="">pilih opsi</option>
      <option value="Ruang UMKM">Ruang UMKM</option>
      <option value="Meeting Room">Meeting Room</option>
    </select>
    <button onclick="showForm()">Reservasi</button>
  </div>

  <div class="container my-4">
    <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel" style="max-width: 500px; margin: 0 auto;">
      <div class="carousel-inner rounded shadow">
        <div class="carousel-item active">
          <img src="umkm.jpeg" class="d-block w-100" alt="Ruang UMKM">
          <div class="carousel-caption d-none d-md-block">
            <p class="bg-dark bg-opacity-50 rounded">Ruang UMKM</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="meeting.jpeg" class="d-block w-100" alt="Meeting Room">
          <div class="carousel-caption d-none d-md-block">
            <p class="bg-dark bg-opacity-50 rounded">Meeting Room</p>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>

  <div id="reservationForm" class="hidden container my-5">
    <div class="card shadow-lg">
      <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Booking Room</h4>
      </div>
      <div class="card-body">
        <form action="proses_reservasi.php" method="POST" onsubmit="return validateForm()">
          <div class="mb-3">
            <label for="id_komunitas" class="form-label">ID Komunitas <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="id_komunitas" name="id_komunitas" placeholder="Masukkan ID komunitas" required>
          </div>

          <div class="mb-3">
            <label for="namaKetua" class="form-label">Nama Ketua <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="namaKetua" name="nama_ketua" placeholder="Masukkan nama ketua" required>
          </div>

           <div class="mb-3">
            <label for="no_telepon" class="form-label">Nomor Telefon <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="no_telepon" name="no_telepon" placeholder="Masukkan Nomor Telefon" required>
          </div>


          <div class="mb-3">
            <label for="id_ruangan" class="form-label">Ruangan</label>
            <select id="id_ruangan" class="form-select" name="id_ruangan" required>
              <option value="1">Ruang UMKM</option>
              <option value="2">Meeting Room</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="keperluan" class="form-label">Keperluan</label>
            <input type="text" class="form-control" id="keperluan" name="keperluan" placeholder="Misal: Rapat, Workshop, dll." required>
          </div>

          <div class="mb-3">
            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
          </div>

          <div class="mb-3">
            <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
            <input type="time" class="form-control" id="waktu_mulai" name="waktu_mulai" required>
          </div>

          <div class="mb-3">
            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
            <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
          </div>

          <div class="mb-3">
            <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
            <input type="time" class="form-control" id="waktu_selesai" name="waktu_selesai" required>
          </div>

          <div class="alert alert-info">
            <strong>Catatan:</strong><br>
            - Tanggal minimal H+3 dari hari ini<br>
            - Jam peminjaman: 17.00 - 21.00
          </div>

          <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-paper-plane me-2"></i>Submit Reservasi
          </button>
        </form>
      </div>
    </div>
  </div>
  <br>
  <h4>Tata Cara Reservasi</h4>
  <div class="video-guide mb-4">
    <video width="100%" height="auto" controls>
      <source src="assets/video/video-tatacara.mp4" type="video/mp4">
      Browser Anda tidak mendukung tag video.
    </video>
  </div>

  <script src="script.js"></script>
<?php endif; ?>

</body>
</html>
