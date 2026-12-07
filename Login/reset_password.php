<!DOCTYPE html>
<html lang="id">
<head>
  <title>Reset Password</title>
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
      .login-box input[type="email"] {
        width: calc(100% - 20px);
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 1rem;
      }
      .login-box button {
        width: 100%;
        background-color: #ffc107; /* Warna kuning untuk reset */
        color: #333;
        border: none;
        padding: 12px;
        font-weight: bold;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1.1rem;
        transition: background-color 0.3s ease;
      }
      .login-box button:hover {
        background-color: #e0a800;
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
        <h2>Reset Password</h2>
        <p>Masukkan email Anda untuk menerima link reset password.</p>
        <form action="process_reset.php" method="POST">
          <input type="email" name="email" placeholder="Enter your email" required>
          <button type="submit">Send Reset Link</button>
        </form>
        <p><a href="login.php">Back to Login</a></p>
    </div>
  </div>
</body>
</html>
