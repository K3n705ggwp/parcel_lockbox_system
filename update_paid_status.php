<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $userId = (int)$_POST['user_id'];

    // Get current status
    $stmt = $pdo->prepare("SELECT rent_paid FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $currentStatus = (int)$user['rent_paid'];
        $newStatus = $currentStatus === 1 ? 0 : 1;

        // Update status
        $updateStmt = $pdo->prepare("UPDATE users SET rent_paid = ? WHERE id = ?");
        $updateStmt->execute([$newStatus, $userId]);

        echo json_encode(['success' => true, 'new_status' => $newStatus]);
        exit;
    }
}

echo json_encode(['success' => false]);
