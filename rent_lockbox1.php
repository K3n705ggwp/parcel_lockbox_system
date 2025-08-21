<?php
$pdo = new PDO("mysql:host=localhost;dbname=parcel_lockbox_system3", "root", "");
$id = $_GET['id'] ?? '';
$customer_id = $_SESSION['user_id'] ?? 'cust001';
$pdo->query("UPDATE lockboxes SET customer_id = '$customer_id', status = 'occupied' WHERE id = '$id'");
header("Location: customer_dashboard.php");
exit;