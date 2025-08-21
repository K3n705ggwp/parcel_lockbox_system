<?php
session_start();
require 'config.php';

$error = "";
$default_email = 'admin@example.com';
$default_password = 'adminpass';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']) ?: '';
    $password = $_POST['password'] ?: '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['user'] = $user;
        header("Location: a2.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Administrator Login</title>
  <link rel="stylesheet" href="login.css" />
  <style>
    .show-password {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      margin-top: 5px;
      font-size: 0.9em;
      width: fit-content;
    }
    .show-password label {
      white-space: nowrap; /* ✅ keep "Show Password" in one line */
    }
    .show-password input {
      margin-right: 5px;
    }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>
  
<div class="container">
  <div class="card">
    <div class="login-header">
      <img src="images/adminicon.png" alt="Admin Icon">
      <h2>Administrator Login</h2>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" name="email" placeholder="<?= htmlspecialchars($default_email) ?>" required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="********" required>
        <!-- 👇 Show/Hide Password Toggle -->
        <div class="show-password">
          <input type="checkbox" id="togglePassword">
          <label for="togglePassword">Show Password</label>
        </div>
      </div>
      <button type="submit" class="btn btn-red">Login</button>
    </form>

    <div class="demo-box admin-box">
      <strong>Demo Account:</strong><br>
      Email: <?= htmlspecialchars($default_email) ?><br>
      Password: <?= htmlspecialchars($default_password) ?>

      <div class="signup-text">
        Don't have an account? <a href="signup.php" class="link">Sign Up</a>
      </div>
      <div class="switch-role">
        <a href="login_customer.php" class="link">Switch to Customer Login</a>
      </div>
    </div>
  </div>
</div>

<script>
  // 👇 JavaScript for Show/Hide Password
  document.getElementById("togglePassword").addEventListener("change", function () {
    const passwordField = document.getElementById("password");
    passwordField.type = this.checked ? "text" : "password";
  });
</script>

</body>
</html>
