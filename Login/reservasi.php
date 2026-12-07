<?php
session_start();
require 'config.php';

// Login
if (!isset($_SESSION['user']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        $log_stmt = $conn->prepare("INSERT INTO log_aktivitas (user_email, aksi) VALUES (?, 'login')");
        $log_stmt->bind_param("s", $user['email']);
        $log_stmt->execute();
    } else {
        $error = "Email atau password salah!";
    }
}

// Logout
if (isset($_GET['logout'])) {
    if (isset($_SESSION['user_email'])) {
        $log_stmt = $conn->prepare("INSERT INTO log_aktivitas (user_email, aksi) VALUES (?, 'logout')");
        $log_stmt->bind_param("s", $_SESSION['user_email']);
        $log_stmt->execute();
    }

    session_destroy();
    header("Location: home.html");
    exit();
}

$loggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Reservasi Ruangan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    body { font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 0; }
    .navbar { background-color: #343a40; color: white; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; }
    .logout-btn { background-color: #dc3545; color: white; padding: 8px 14px; text-decoration: none; border-radius: 4px; font-weight: bold; }
    .container { max-width: 600px; margin: 40px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    .form-label { font-weight: bold; }
    .form-control, .form-select { width: 100%; padding: 10px; margin-top: 6px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; }
    .btn { background-color: #007bff; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; }
    .alert { background-color: #e9f7fe; border-left: 5px solid #007bff; padding: 10px; margin-bottom: 16px; }
    .text-danger { color: red; }
    #roomSelectedText { font-weight: bold; color: #007bff; margin-bottom: 16px; }
  </style>
</head>
<body>

<?php if ($loggedIn): ?>
  <div class="navbar">
    <div>Reservasi Ruangan</div>
    <div>
      👤 <?php echo $_SESSION['user']; ?>
      <a href="?logout=true" class="logout-btn">Logout</a>
    </div>
  </div>

  <div class="container">
    <h3>📅 Booking Room</h3>
    <form onsubmit="return validateForm()">
      <label for="komunitas" class="form-label">Komunitas <span class="text-danger">*</span></label>
      <input type="text" id="komunitas" class="form-control" required />

      <label for="namaKetua" class="form-label">Nama Ketua <span class="text-danger">*</span></label>
      <input type="text" id="namaKetua" class="form-control" required />

      <label for="selectedRoom" class="form-label">Ruangan</label>
      <select id="selectedRoom" class="form-select" required onchange="showSelectedRoom()">
        <option value="">-- Pilih Ruangan --</option>
        <option value="Ruang UMKM">Ruang UMKM</option>
        <option value="Meeting Room">Meeting Room</option>
      </select>

      <!-- Ini akan menampilkan nama ruangan -->
      <p id="roomSelectedText"></p>

      <label for="keperluan" class="form-label">Keperluan</label>
      <input type="text" id="keperluan" class="form-control" placeholder="Misal: Rapat, Workshop" />

      <label for="tanggal" class="form-label">Tanggal</label>
      <input type="date" id="tanggal" class="form-control" required />

      <div class="alert">
        <strong>Catatan:</strong><br />
        - Tanggal minimal H+3 dari hari ini<br />
        - Jam peminjaman: 17.00 - 21.00
      </div>

      <button type="submit" class="btn">📨 Submit Reservasi</button>
    </form>
  </div>

<?php else: ?>
  <div class="container">
    <h3>🔐 Login</h3>
    <?php if (!empty($error)) echo "<p class='text-danger'>$error</p>"; ?>
    <form method="POST">
      <label for="email" class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required />

      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required />

      <button type="submit" class="btn">Login</button>
    </form>
  </div>
<?php endif; ?>

<script>
  function validateForm() {
    const tanggal = document.getElementById('tanggal').value;
    const today = new Date();
    const selected = new Date(tanggal);
    today.setDate(today.getDate() + 3);

    if (selected < today) {
      alert("Tanggal harus minimal H+3 dari hari ini.");
      return false;
    }
    return true;
  }

  function showSelectedRoom() {
    const room = document.getElementById('selectedRoom').value;
    const output = document.getElementById('roomSelectedText');
    if (room) {
      output.textContent = "Ruangan dipilih: " + room;
    } else {
      output.textContent = "";
    }
  }
</script>
</body>
</html>
