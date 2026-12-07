<?php
session_start(); 

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Login/login.php");
    exit();
}

// Opsional: Jika home HANYA untuk user biasa
// if ($_SESSION['user_role'] !== 'user') {
//     header("Location: ../Dashboard_Panel_Admin/Panel.php"); // Arahkan admin ke panelnya
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Co-Working Space Tri Lomba Juang</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

  <link rel="stylesheet" href="styles.css" />
  <style>
    /* Hero Section */
.hero {
  background-image: url('background.jpeg'); /* Ganti sesuai gambar hero */
  background-size: cover;
  background-position: center;
  height: 450px;
  display: fixed;
  align-items: center;
  color: white;
  position: relative;
}

.caption-box {
  background-color: rgba(0, 0, 0, 0.409);
  padding: 10px 20px;
  border-radius: 8px;
  max-width: fit-content; /* Menyesuaikan lebar dengan ukuran teks */
  display: inline-block; /* Agar box mengikuti ukuran teks */
}

.navbar {
  background-color: rgba(0, 0, 0, 0.6) !important;
  backdrop-filter: blur(5px);
}

.hero .container {
  background-color: rgba(0, 0, 0, 0.313);
  padding: 10px;
  border-radius: 5px;
}

.hero h2 {
  font-size: 200%;
  text-align: left;
}

/* Optional Card Customizations */
.card-title {
  font-weight: bold;
}

.card-text {
  font-size: 0.95rem;
}
.running-text {
  white-space: nowrap;
  width: 100%;
  position: relative;
  background-color: #212529;
  overflow: hidden;
}

.scroll-text {
  display: inline-block;
  padding-left: 100%;
  animation: scroll-left 15s linear infinite;
  color: white;
  font-weight: bold;
  font-size: 1.6rem; /* Ukuran lebih besar */
}

@keyframes scroll-left {
  0% {
    transform: translateX(0%);
  }
  100% {
    transform: translateX(-100%);
  }
}


  </style>
</head>
<body>

 <nav class="navbar navbar-expand-lg navbar-dark fixed-top px-4 shadow">
    <a class="navbar-brand" href="#">
      <img src="logo.png" alt="Logo" height="40" />
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li> <li class="nav-item"><a class="nav-link" href="../About/index.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="../Ruangan/index.html">Ruangan</a></li>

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

        <?php if (isset($_SESSION['user_name'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-user me-1"></i> 
              <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li>
                <a class="dropdown-item d-flex justify-content-between align-items-center" href="logout.php">
                  <span>Logout</span>
                  <i class="fas fa-sign-out-alt"></i> </a>
              </li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Login
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="loginDropdown">
              <li><a class="dropdown-item" href="login.php">Login User</a></li>
              <li><a class="dropdown-item" href="login_admin.php">Login Admin</a></li>
            </ul>
          </li>
        <?php endif; ?>
    </ul>
  </div>
</nav>
</nav>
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
    <div class="running-text">
      <div class="scroll-text">
        Welcome to Working Space Tri Lomba Juang Mugas Semarang
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <section class="py-5 bg-light text-center">
    <div class="container">
      <h2 class="mb-4">Fasilitas Umum</h2>
      <div class="row g-4 justify-content-center">
        <div class="col-6 col-md-3">
          <div class="p-4 border rounded bg-white h-100">
            <i class="fas fa-wifi fa-3x mb-3"></i>
            <p class="fw-bold">High Speed Wifi Connection</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="p-4 border rounded bg-white h-100">
            <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
            <p class="fw-bold">Strategic Location</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="p-4 border rounded bg-white h-100">
            <i class="fas fa-car fa-3x mb-3"></i>
            <p class="fw-bold">Spacious Parking Space</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="p-4 border rounded bg-white h-100">
            <i class="fas fa-mug-hot fa-3x mb-3"></i>
            <p class="fw-bold">Food & Drink</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 text-center">
    <div class="container">
      <h2 class="mb-4">Why Choose Co-Working Space Tri Lomba Juang...?</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100">
            <img src="lokasi.png" class="card-img-top" alt="Strategic Location" />
            <div class="card-body">
              <h5 class="card-title">Strategic Location</h5>
              <p class="card-text">It is strategically located in the heart of Semarang City, Jalan  Mugassari, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50249</p>
              <a href="https://maps.app.goo.gl/ysarbRRMdH3zj3if8" class="btn btn-primary">Maps</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100">
            <img src="umkm.jpeg" class="card-img-top" alt="UMKM Space" />
            <div class="card-body">
              <h5 class="card-title">UMKM Space</h5>
              <p class="card-text">Ruangan ini dapat digunakan untuk pelaku UMKM...</p>
              <a href="login.php" class="btn btn-primary">Reservasi</a> </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100">
            <img src="meeting.jpeg" class="card-img-top" alt="Meeting Room" />
            <div class="card-body">
              <h5 class="card-title">Meeting Room</h5>
              <p class="card-text">Sebuah tempat untuk ruangan meeting, seminar, dll.</p>
              <a href="login.php" class="btn btn-primary">Reservasi</a> </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
