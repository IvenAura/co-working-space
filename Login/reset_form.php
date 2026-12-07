<?php
require 'config.php';
$token = $_GET['token'] ?? '';

$isValidToken = false;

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
<html>
<head>
  <title>Set New Password</title>
  <link rel="stylesheet" href="style.css">
   <style>
      body {
        font-family: sans-serif;
        background-color: #f4f6f8;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
      }
      .login-wrapper {
        background-color: white;
        padding: 30px 40px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
        text-align: center;
      }
      .login-box h2 {
        margin-bottom: 25px;
        color: #333;
      }
       .login-box .error {
          color: red;
          margin-bottom: 15px;
       }
      .login-box input[type="password"] {
        width: calc(100% - 20px);
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 1rem;
      }
      .login-box button {
        width: 100%;
        background-color: #007bff;
        color: white;
        border: none;
        padding: 12px;
        font-weight: bold;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1.1rem;
        transition: background-color 0.3s ease;
      }
      .login-box button:hover {
        background-color: #0056b3;
      }
      .login-box p {
        margin-top: 20px;
        color: #555;
      }
      .login-box a {
        color: #007bff;
        text-decoration: none;
      }
       .login-box a:hover {
        text-decoration: underline;
       }
  </style>
</head>
<body>
  <div class="login-wrapper">
      <div class="login-box">
          <h2>Set New Password</h2>
          <?php if ($isValidToken): ?>
              <form action="reset_submit.php" method="POST">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <input type="password" name="password" placeholder="New Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
                <button type="submit">Update Password</button>
              </form>
          <?php else: ?>
              <p class="error">Token tidak valid atau sudah kedaluwarsa.</p>
              <p><a href="reset_password.php">Minta link reset baru</a></p>
          <?php endif; ?>
      </div>
  </div>
</body>
</html>
