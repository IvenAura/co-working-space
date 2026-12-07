<?php
session_start();

// Jika pengguna sudah login, alihkan ke halaman home
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
 
  
</head>
<body>
  <div class="login-wrapper">
    <div class="login-box">
    <h2>Login</h2>
    <form action="process_login.php" method="POST">
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="password" placeholder="Enter your Password" required>
      <button type="submit">Login Now</button>
    </form>
    <p>Don't have an account? <a href="register.php">REGISTER NOW</a></p>
    <p>Forgot your password? <a href="reset_password.php">Reset Password</a></p>
  </div>
</body>
</html>
