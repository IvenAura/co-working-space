<?php
require 'config.php';
$token = $_GET['token'] ?? '';
$isValidToken = false;
$error = $_GET['error'] ?? '';

if (!empty($token)) {
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $isValidToken = true;
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Set Password Baru</title>
   <style>
    body { margin: 0; padding: 0; font-family: Arial, sans-serif; background: url('background2.jpeg') no-repeat center center fixed; background-size: cover; }
    .container { background-color: rgba(255, 255, 255, 0.9); padding: 30px; border-radius: 10px; width: 300px; margin: 100px auto; box-shadow: 0 0 15px rgba(0,0,0,0.2); text-align: center; }
    input[type="password"] { display: block; width: 90%; margin: 10px auto; padding: 10px; border-radius: 5px; border: 1px solid #ccc; }
    button { padding: 10px 20px; background-color: #0b6fa4; color: white; border: none; border-radius: 5px; cursor: pointer; width: calc(90% + 22px); margin-top: 5px; }
    button:hover { background-color: #094f78; }
    p { margin-top: 20px; }
    .error { color: red; margin-bottom: 10px; }
    a { color: #0b6fa4; text-decoration: none; }
    a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Set Password Baru</h2>
    <?php if ($isValidToken): ?>
      <?php if ($error): ?>
          <p class="error"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>
      <form action="process_reset_submit.php" method="POST">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <input type="password" name="password" placeholder="Password Baru" required>
        <input type="password" name="confirm_password" placeholder="Konfirmasi Password Baru" required>
        <button type="submit">Update Password</button>
      </form>
    <?php else: ?>
      <p class="error">Token tidak valid atau sudah kedaluwarsa.</p>
      <p><a href="reset_password.php">Minta link reset baru</a></p>
    <?php endif; ?>
  </div>
</body>
</html>