<?php
session_start();
require "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST["username"] ?? "";
    $pass = $_POST["password"] ?? "";

    // SIMPLE DEMO LOGIN
    // Username: admin
    // Password: admin123
    if ($user === "admin" && $pass === "admin123") {
        $_SESSION["admin"] = "admin";
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Admin Login</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .login-card{
      max-width:420px;
      margin:80px auto;
      padding:24px;
    }
    .error-msg{color:#c62828;margin-bottom:10px;}
  </style>
</head>
<body>
  <div class="container">
    <section class="card login-card">
      <h2>Admin Login</h2>
      <?php if ($error): ?>
        <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="field">
          <label>Username</label>
          <input name="username" required>
        </div>
        <div class="field">
          <label>Password</label>
          <input name="password" type="password" required>
        </div>
        <div class="field actions">
          <button type="submit" class="btn primary">Login</button>
        </div>
      </form>
      <p style="font-size:12px;margin-top:8px;color:#555;">
        Demo credentials – Username: <b>admin</b>, Password: <b>admin123</b>
      </p>
    </section>
  </div>
</body>
</html>
