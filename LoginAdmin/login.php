<?php
session_start();

// Jika sudah login, redirect ke home.php (atau dashboard jika Anda mau)
if (isset($_SESSION['user_id'])) {
    // Anda bisa menambahkan logika di sini: jika role admin, ke dashboard, jika user, ke home
    header("Location: ../login/home.php"); // Ganti jika perlu
    exit();
}

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: url('background2.jpeg') no-repeat center center fixed;
      background-size: cover;
    }
    .container {
      background-color: rgba(255, 255, 255, 0.9);
      padding: 30px;
      border-radius: 10px;
      width: 300px;
      margin: 100px auto;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      text-align: center;
    }
    input[type="email"], input[type="password"] {
      display: block;
      width: 90%;
      margin: 10px auto;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      padding: 10px 20px;
      background-color: #0b6fa4;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      width: calc(90% + 22px); /* Samakan lebar dengan input */
      margin-top: 5px;
    }
    button:hover {
      background-color: #094f78;
    }
    a {
      color: #0b6fa4;
      text-decoration: none;
      display: inline-block; /* Agar margin bekerja */
      margin-top: 15px;
    }
    a:hover {
      text-decoration: underline;
    }
    p { margin-top: 20px; }
    .error { color: red; margin-bottom: 10px; }
    .success { color: green; margin-bottom: 10px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Login</h2>
    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>
    <form action="process_login.php" method="POST">
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="password" placeholder="Enter your password" required>
      <button type="submit">Login Now</button>
    </form>

    <a href="reset_password.php">Forgot your password?</a>
    <p>Don't have an account? <a href="register.php">REGISTER NOW</a></p>
  </div>
</body>
</html>