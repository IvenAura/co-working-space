<?php
session_start();

// Jika sudah login, redirect
if (isset($_SESSION['user_id'])) {
    header("Location: ../Home/home.php");
    exit();
}

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <style>
    body { margin: 0; padding: 0; font-family: Arial, sans-serif; background: url('background2.jpeg') no-repeat center center fixed; background-size: cover; }
    .container { background-color: rgba(255, 255, 255, 0.9); padding: 30px; border-radius: 10px; width: 300px; margin: 80px auto; box-shadow: 0 0 15px rgba(0,0,0,0.2); text-align: center; }
    input[type="text"], input[type="email"], input[type="password"] { display: block; width: 90%; margin: 10px auto; padding: 10px; border-radius: 5px; border: 1px solid #ccc; }
    button { padding: 10px 20px; background-color: #0b6fa4; color: white; border: none; border-radius: 5px; cursor: pointer; width: calc(90% + 22px); margin-top: 5px; }
    button:hover { background-color: #094f78; }
    a { color: #0b6fa4; text-decoration: none; }
    a:hover { text-decoration: underline; }
    p { margin-top: 20px; }
    .error { color: red; margin-bottom: 10px; }
    .success { color: green; margin-bottom: 10px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Register</h2>
    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>
    <form action="process_register.php" method="POST">
      <input type="text" name="name" placeholder="Enter your name" required>
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="password" placeholder="Enter your password" required>
      <input type="password" name="confirm_password" placeholder="Confirm your password" required>
      <button type="submit">Register Now</button>
    </form>
    <p>Already have an account? <a href="login.php">LOGIN NOW</a></p>
  </div>
</body>
</html>