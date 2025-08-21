<?php
$pdo = new PDO("mysql:host=localhost;dbname=parcel_lockbox_system3", "root", "");
$id = $_GET['id'] ?? '';
$pdo->query("UPDATE deliveries SET status = 'delivered', delivered_at = NOW() WHERE id = '$id'");
header("Location: customer_dashboard.php");
exit;