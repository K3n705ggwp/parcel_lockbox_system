<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

require 'config.php';

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['first_name'];
    $middleInitial = $_POST['middle_initial'];
    $lastName = $_POST['last_name'];
    $email = $_POST['email'];
    $contactNumber = $_POST['contact_number'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $userId = uniqid('cust');

    try {
        $stmt = $pdo->prepare("INSERT INTO users (id, name, email, password, role, phone, address, rent_paid) VALUES (?, ?, ?, ?, 'customer', ?, ?, 0)");
        $stmt->execute([$userId, "$firstName $middleInitial $lastName", $email, $password, $contactNumber, $address]);

        $successMessage = "Customer account for $firstName $lastName has been successfully created.";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate email
            $errorMessage = "Email already exists. Please use a different email.";
        } else {
            $errorMessage = "Error creating user: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Customer Account</title>
    <link rel="stylesheet" href="create_user.css">
</head>
<body>

<header class="header">
    <h1>Create Customer Account</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?> (Admin)</p>
    <p><a href="admin_dashboard.php">Back to Dashboard</a> | <a href="logout.php">Logout</a></p>
</header>

<main class="main-container">
    <?php if ($successMessage): ?>
        <div class="success-message"><?= htmlspecialchars($successMessage) ?></div>
    <?php elseif ($errorMessage): ?>
        <div class="error-message"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <form method="POST" class="create-form">
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" required>
        </div>

        <div class="form-group">
            <label>Middle Initial</label>
            <input type="text" name="middle_initial" maxlength="1">
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Contact Number</label>
            <input type="text" name="contact_number" required>
        </div>

        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required minlength="6">
        </div>

        <button type="submit" class="create-btn">Create Customer Account</button>
    </form>
</main>

</body>
</html>
