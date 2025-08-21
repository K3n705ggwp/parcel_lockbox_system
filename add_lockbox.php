<?php
session_start();
require 'config.php';

// Redirect if not admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

$step = $_POST['step'] ?? 'scan';
$lockboxId = '';
$lockboxName = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup_lockbox'])) {
    $lockboxId = $_POST['lockbox_id'];
    $lockboxName = $_POST['lockbox_name'];
    $location = $_POST['location'];
    $serial = $_POST['serial_number'];

    try {
        $stmt = $pdo->prepare("INSERT INTO lockboxes (id, name, location, serial_number, status, wifi_status, battery_level) 
                               VALUES (?, ?, ?, ?, 'available', 'offline', 100)");
        $stmt->execute([$lockboxId, $lockboxName, $location, $serial]);

        $success = "Lockbox successfully added!";
        $step = 'scan';
    } catch (PDOException $e) {
        $success = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Lockbox</title>
    <link rel="stylesheet" href="add_lockbox.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>ParcelPal Admin</h1>
            <a href="dashboard_admin.php" class="back-btn">← Back to Dashboard</a>
        </header>

        <main>
            <h2><?= $step === 'scan' ? 'Detect New Lockbox' : 'Set Up New Lockbox' ?></h2>
            <p>
                <?= $step === 'scan' 
                    ? 'Scan for nearby lockboxes to add to the system.' 
                    : 'Configure the detected lockbox for rental purposes.' ?>
            </p>

            <?php if ($success): ?>
                <div class="alert"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <?php if ($step === 'scan'): ?>
                <!-- Simulated Lockbox Detection -->
                <form method="post">
                    <input type="hidden" name="step" value="setup">
                    <input type="hidden" name="lockbox_id" value="lock<?= rand(100, 999) ?>">
                    <input type="hidden" name="lockbox_name" value="Lockbox <?= chr(rand(65,90)) ?>">
                    <button type="submit" class="detect-btn">Simulate Lockbox Detection</button>
                </form>
            <?php else: ?>
                <!-- Lockbox Setup Form -->
                <form method="post">
                    <input type="hidden" name="setup_lockbox" value="1">
                    <input type="hidden" name="lockbox_id" value="<?= htmlspecialchars($_POST['lockbox_id']) ?>">
                    <input type="hidden" name="lockbox_name" value="<?= htmlspecialchars($_POST['lockbox_name']) ?>">

                    <div class="form-group">
                        <label>Lockbox ID</label>
                        <input type="text" value="<?= htmlspecialchars($_POST['lockbox_id']) ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label>Lockbox Name</label>
                        <input type="text" value="<?= htmlspecialchars($_POST['lockbox_name']) ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" required>
                    </div>

                    <div class="form-group">
                        <label>Serial Number</label>
                        <input type="text" name="serial_number" required>
                    </div>

                    <button type="submit" class="setup-btn">Add Lockbox</button>
                </form>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>