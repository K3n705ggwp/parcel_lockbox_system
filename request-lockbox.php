<?php
session_start();
require 'config.php';

// Check session
if (!isset($_SESSION['user_id'])) {
    header("Location: http://localhost/lovable/login_customer.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lockboxId = $_POST['lockbox_id'] ?? null;
    $userId = $_SESSION['user_id']; // ✅ Use session value securely

    if ($lockboxId) {
        $stmt = $pdo->prepare("INSERT INTO rental_requests (user_id, lockbox_id, request_date, status) VALUES (?, ?, NOW(), 'pending')");
        $stmt->execute([$userId, $lockboxId]);

        // Optionally set a success flash message in session
        header("Location: customer_dashboard.php?success=1");
        exit;
    } else {
        die("Missing lockbox ID.");
    }
}
