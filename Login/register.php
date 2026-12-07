<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-wrapper">
    <div class="login-box">
    <h2>Register</h2>
    <form action="process_register.php" method="POST">
      <input type="text" name="name" placeholder="enter your name" required>
      <input type="email" name="email" placeholder="enter your email" required>
      <input type="password" name="password" placeholder="enter your password" required>
      <input type="password" name="confirm_password" placeholder="confirm your password" required>
      <button type="submit">Register Now</button>
    </form>
    <p>Already have an account? <a href="login.php">LOGIN NOW</a></p>
  </div>
</body>
</html>
