<?php
session_start();

// Handle toggling between "create" and "contact"
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['show_contact'])) {
  $_SESSION['show_contact'] = true;
}
$showContact = $_SESSION['show_contact'] ?? false;

// Database connection
$conn = new mysqli("localhost", "root", "", "parcel_lockbox_system2");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Auto-generate unique ID
function generateUserId($conn) {
    $prefix = "usr";
    $random = rand(100, 999);
    $id = $prefix . $random;

    // ensure no duplicate
    $check = $conn->query("SELECT id FROM users WHERE id='$id'");
    if ($check && $check->num_rows > 0) {
        return generateUserId($conn); // retry
    }
    return $id;
}

// Handle registration form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['show_contact'])) {
    $id = generateUserId($conn);
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']); // plain text (testing only)
    $role = "admin"; // fixed as admin
    $phone = $conn->real_escape_string($_POST['phone']);

    // Handle avatar upload
    $avatarPath = null;
    if (!empty($_FILES['avatar']['name'])) {
        $uploadDir = "uploads/avatars/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $filename = uniqid() . "_" . basename($_FILES["avatar"]["name"]);
        $targetFile = $uploadDir . $filename;
        if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetFile)) {
            $avatarPath = $targetFile;
        }
    }

    // Insert into DB
    $sql = "INSERT INTO users (id, name, email, password, role, avatar, phone) 
            VALUES ('$id', '$name', '$email', '$password', '$role', '$avatarPath', '$phone')";

    if ($conn->query($sql)) {
        $message = "<p style='color:green;'>Admin account created successfully!</p>";
    } else {
        $message = "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Sign Up</title>
<link rel="stylesheet" href="signup-style2.css">
  
</head>
<?php include 'header.php'; ?>
<body>


  <div class="container">
    <main class="card">
      <?php if (!$showContact): ?>
        <div class="card-header">
          <div class="icon-wrapper bg-primary">👤</div>
          <h2>Create Account</h2>
          <p>Create Your Administrator Account to Rent Out</p>
        </div>
        <form method="post" class="card-footer">
          <input type="hidden" name="show_contact" value="1" />
          <button type="submit" class="btn btn-outline-red">Create Admin Account for Rental</button>
        </form>
        <div class="footer-text">
          Already have an account? <a href="login_customer.php">Log In</a>
        </div>
      <?php else: ?>
        <?php if (!empty($message)) echo $message; ?>
        <!-- Registration Form -->
        <div class="card-header">
          <h2>Create Admin Account</h2>
          <p>Fill out the form to register an admin account</p>
        </div>
        <div class="card-content">
          <form method="post" enctype="multipart/form-data">
            <div class="form-group">
              <label>Name:</label>
              <input type="text" name="name" required>
            </div>
            <div class="form-group">
              <label>Email:</label>
              <input type="email" name="email" required>
            </div>
            <div class="form-group">
              <label>Password:</label>
              <input type="text" name="password" required>
            </div>
            <div class="form-group">
              <label>Phone:</label>
              <input type="text" name="phone">
            </div>
            <div class="form-group">
              <label>Avatar (photo):</label>
              <input type="file" name="avatar" accept="image/*">
            </div>
            <button type="submit" class="btn">Register Admin</button>
            <button type="button" class="btn2" onclick="window.location.href='login_admin.php'">Login as Admin</button>
            

          </form>
        </div>
      <?php endif; ?>
    </main>
  </div>
</body>
</html>
