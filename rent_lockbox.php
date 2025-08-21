<?php
session_start();
require 'config.php';
include 'header.php';

// Check if user is logged in
$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    header("Location: http://localhost/cap820/login_customer.php");
    exit();
}

$searchTerm = $_GET['search'] ?? '';

$query = "SELECT * FROM lockboxes WHERE status = 'available'";
$params = [];

if (!empty($searchTerm)) {
    $query .= " AND (name LIKE :term OR location LIKE :term)";
    $params['term'] = '%' . $searchTerm . '%';
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$availableLockboxes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Rent a Lockbox</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="rent-page">
  <div class="container">
    <h1>Rent a Lockbox</h1>
    <form method="GET" class="search-form">
      <input type="text" name="search" placeholder="Search by name or location" value="<?= htmlspecialchars($searchTerm) ?>">
      <button type="submit">Search</button>
    </form>

    <?php if (count($availableLockboxes) === 0): ?>
      <p>No available lockboxes<?= $searchTerm ? " matching '$searchTerm'" : '' ?>.</p>
      <?php if ($searchTerm): ?>
        <a href="rent-lockbox.php">Clear Search</a>
      <?php endif; ?>
    <?php endif; ?>

    <div class="lockbox-grid">
      <?php foreach ($availableLockboxes as $lockbox): ?>
        <?php include 'lockbox-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
