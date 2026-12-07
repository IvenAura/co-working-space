<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../Login/login.php");
    exit();
}

// Simpan data jika tombol ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_tamu'])) {
    $_SESSION['tamu'] = [
        'nama' => $_POST['nama'],
        'telepon' => $_POST['telepon'],
        'keperluan' => $_POST['keperluan'],
        'mulai' => $_POST['mulai'],
        'selesai' => $_POST['selesai'],
        'tanggal' => date("l, d F Y")
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .guest-entry {
            max-width: 600px;
        }
        /* Hero Section */
    .hero {
      background-size: cover;
      background-position: center;
      height: 450px;
      display: flex; /* FIXED */
      align-items: center;
      color: white;
      position: relative;
    }

    .caption-box {
      background-color: rgba(0, 0, 0, 0.409);
      padding: 10px 20px;
      border-radius: 8px;
      max-width: fit-content;
      display: inline-block;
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

    .card-title {
      font-weight: bold;
    }

    .card-text {
      font-size: 0.95rem;
    }

    .running-text {
      width: 100%;
      overflow: hidden;
      background-color: #212529;
      height: 80px;
      display: flex;
      align-items: center;
      padding-left: 10px;
    }

    .scroll-text {
      display: inline-block;
      animation: scroll-left 15s linear infinite, glow 2.5s ease-in-out infinite alternate;
      font-weight: bold;
      font-size: 4.0rem;
      white-space: nowrap;
      letter-spacing: 1px;
      color: #ffffff;
    }

    @keyframes scroll-left {
      0% { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }

    @keyframes glow {
      0% {
        text-shadow: 0 0 5px #e80000, 0 0 8px #ea61f4, 0 0 10px #ffb6b9;
      }
      100% {
        text-shadow: 0 0 6px #bde0fe, 0 0 10px #caffbf, 0 0 12px #ffd6a5;
      }
    }
    </style>
</head>
<body class="p-4">
     <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top px-4 shadow">
    <a class="navbar-brand" href="#">
      <img src="assets/images/logo.png" alt="Logo" height="40" />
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
         <!-- login-->
         <li class="nav-item">
      <a class="nav-link" href="http://localhost/Co-Workingspace/Login/login.php">Login</a>
    </li>
      </ul>
    </div>
  </nav>

  <!-- Hero Carousel Section -->
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="hero d-flex align-items-end justify-content-start" style="background-image: url('assets/images/background.jpeg');">
          <div class="container caption-box text-white mb-3 ms-3">
            <h2 class="fw-bold">CO-Working Space Tri Lomba Juang<br />Mugas Semarang</h2>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="hero d-flex align-items-end justify-content-start" style="background-image: url('assets/images/background2.jpeg');">
          <div class="container caption-box text-white mb-3 ms-3">
            <h2 class="fw-bold">CO-Working Space Tri Lomba Juang<br />Mugas Semarang</h2>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="hero d-flex align-items-end justify-content-start" style="background-image: url('assets/images/background3.jpeg');">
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
  <div class="running-text">
  <div class="scroll-text">
    🔥 Welcome to Working Space Tri Lomba Juang Mugas Semarang 🔥
  </div>
</div>
  <br>

<div class="container">
    <h3 class="mb-4">Form Buku Tamu</h3>

    <form method="POST" class="mb-4">
        <div class="row g-3 mb-3">
            <div class="col-md-5">
                <input type="text" class="form-control" name="nama" placeholder="Nama" required>
            </div>
            <div class="col-md-5">
                <input type="text" class="form-control" name="telepon" placeholder="No Telepon" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Keperluan:</label><br>
            <input type="radio" name="keperluan" value="Ruang Start-Up" id="startup" required> <label for="startup">Ruang Start-Up</label>
            <input type="radio" name="keperluan" value="UMKM" id="umkm"> <label for="umkm">Ruang UMKM</label>
            <input type="radio" name="keperluan" value="Meeting Room" id="meeting"> <label for="meeting">Meeting Room</label>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-5">
                <input type="time" class="form-control" name="mulai" required>
            </div>
            <div class="col-md-5">
                <input type="time" class="form-control" name="selesai" required>
            </div>
        </div>

        <button type="submit" name="submit_tamu" class="btn btn-success">Daftar Tamu</button>
    </form>

    <?php if (isset($_SESSION['tamu'])): 
        $tamu = $_SESSION['tamu'];
        $gambar = strtolower(str_replace([' ', '&'], '', $tamu['keperluan'])) . ".jpeg";
    ?>
    <div class="guest-entry shadow p-4 rounded-4 mt-4 border">
        <div class="row">
            <div class="col-6">
                <strong>Nama :</strong> <?= htmlspecialchars($tamu['nama']) ?> <br>
                <strong>Ruangan :</strong> <?= htmlspecialchars($tamu['keperluan']) ?> 
            </div>
            <div class="col-6 text-end">
                <strong>Waktu Mulai :</strong> <?= htmlspecialchars($tamu['mulai']) ?> <br>
                <strong>Waktu Selesai :</strong> <?= htmlspecialchars($tamu['selesai']) ?>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <strong>Tanggal :</strong> <?= $tamu['tanggal'] ?>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <strong>Nomor Telepon :</strong> <?= $tamu['telepon'] ?>
            </div>
        </div>
        <img src="assets/images/umkm.jpeg?= $gambar ?>" class="img-fluid mt-3 rounded-4" alt="Ruangan">
    </div>
    <?php endif; ?>
</div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
