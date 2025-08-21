<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=parcel_lockbox_system2", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Use real session data or fallback
$customer_id = $_SESSION['user_id'] ?? 'cust001'; // fallback for testing

// Summary counts
$stmt = $pdo->prepare("SELECT COUNT(*) FROM lockboxes WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$lockboxCount = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM deliveries WHERE customer_id = ? AND status = 'pending'");
$stmt->execute([$customer_id]);
$pendingCount = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM deliveries WHERE customer_id = ? AND status = 'delivered'");
$stmt->execute([$customer_id]);
$completedCount = $stmt->fetchColumn();

// Get data
$stmt = $pdo->prepare("
    SELECT d.*, l.name AS lockbox_name, l.location 
    FROM deliveries d 
    JOIN lockboxes l ON d.lockbox_id = l.id 
    WHERE d.customer_id = ? AND d.status = 'pending'
");
$stmt->execute([$customer_id]);
$pendingDeliveries = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("
    SELECT d.*, l.name AS lockbox_name, l.location 
    FROM deliveries d 
    JOIN lockboxes l ON d.lockbox_id = l.id 
    WHERE d.customer_id = ? AND d.status = 'delivered'
");
$stmt->execute([$customer_id]);
$completedDeliveries = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT * FROM lockboxes WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$myLockboxes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$availableLockboxes = [];
if ($lockboxCount == 0) {
    $stmt = $pdo->prepare("SELECT * FROM lockboxes WHERE status = 'available' LIMIT 3");
    $stmt->execute();
    $availableLockboxes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="dashboard_customer2.css">
    <style>
        /* Minimal styling for tabs */
        .tabs { display: flex; gap: 10px; margin: 20px 0; }
        .tab { padding: 10px 20px; background: #eee; cursor: pointer; border-radius: 5px; }
        .tab.active { background: #5156ffff; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <header>
            <h1>Welcome, <?= htmlspecialchars(explode(' ', $_SESSION['user']['name'])[0]) ?></h1>
            <p>Manage your parcel deliveries easily and securely.</p>
            <div>
                <a href="new_delivery.php" class="setup-button">Setup New Delivery</a>
                <a href="account_settings.php" class="setup-button">Account Settings</a>
                <a href="logout.php" class="setup-button">Logout</a>
            </div>
        </header>

        <!-- Tabs -->
        <div class="tabs">
            <a class="tab active" data-target="overview">Overview</a>
            <a class="tab" data-target="mylockboxes">My Lockboxes</a>
            <a class="tab" data-target="history">History</a>
        </div>

        <!-- Overview -->
        <div id="overview" class="tab-content active">
            <h2>Overview</h2>
            <div class="card-container">
                <div class="card">
                    <h3>My Lockboxes</h3>
                    <div class="count"><?= $lockboxCount ?></div>
                    <div class="subtext"><a href="#mylockboxes">View My Boxes</a></div>
                </div>
                <div class="card">
                    <h3>Pending Deliveries</h3>
                    <div class="count"><?= $pendingCount ?></div>
                    <div class="subtext"><a href="#overview">View Deliveries</a></div>
                </div>
                <div class="card">
                    <h3>Completed Deliveries</h3>
                    <div class="count"><?= $completedCount ?></div>
                    <div class="subtext"><a href="#history">View History</a></div>
                </div>
            </div>

            <h3>Pending Deliveries</h3>
            <?php if (count($pendingDeliveries) > 0): ?>
                <?php foreach ($pendingDeliveries as $d): ?>
                    <div class="delivery-box">
                        <strong><?= $d['lockbox_name'] ?> - <?= $d['location'] ?></strong>
                        <span class="status"><?= $d['status'] ?></span>
                        <div class="delivery-info">
                            <div>Rider: <?= $d['rider_name'] ?> (<?= $d['rider_contact'] ?>)</div>
                            <div>PIN: <?= $d['pin'] ?></div>
                            <div>Amount: ₱<?= $d['amount'] ?></div>
                            <div>Created: <?= $d['created_at'] ?></div>
                            <div>Delivered: <?= $d['delivered_at'] ?? 'N/A' ?></div>
                        </div>
                        <div class="buttons">
                            <a class="button" href="view_evidence.php?delivery_id=<?= $d['id'] ?>">View Evidence</a>
                            <a class="button cancel" href="cancel_delivery.php?id=<?= $d['id'] ?>">Cancel</a>
                            <a class="button mark" href="mark_delivered.php?id=<?= $d['id'] ?>">Mark Delivered</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No pending deliveries. <a href="new_delivery.php">Setup New Delivery</a></p>
            <?php endif; ?>

            <?php if ($lockboxCount == 0 && count($availableLockboxes) > 0): ?>
                <h3>Available Lockboxes</h3>
                <?php foreach ($availableLockboxes as $l): ?>
                    <div class="delivery-box">
                        <strong><?= $l['name'] ?></strong> - <?= $l['location'] ?><br>
                        <a class="button mark" href="rent_lockbox.php?id=<?= $l['id'] ?>">Rent This Lockbox</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- My Lockboxes -->
        <div id="mylockboxes" class="tab-content">
            <h2>My Lockboxes</h2>
            <?php if (count($myLockboxes) > 0): ?>
                <a class="button mark" href="rent_lockbox.php">Rent New Lockbox</a>
                <?php foreach ($myLockboxes as $l): ?>
                    <div class="delivery-box">
                        <strong><?= $l['name'] ?></strong><br>
                        Location: <?= $l['location'] ?><br>
                        Status: <?= $l['status'] ?><br>
                        Serial #: <?= $l['serial_number'] ?><br>
                        WiFi: <?= $l['wifi_status'] ?> | Battery: <?= $l['battery_level'] ?>%<br>
                        <label>Lock:</label> <input type="checkbox">
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>You have no rented lockboxes. <a href="rent_lockbox.php">Browse Available Lockboxes</a></p>
            <?php endif; ?>
        </div>

        <!-- History -->
        <div id="history" class="tab-content">
            <h2>Delivery History</h2>

            <h3>Pending Deliveries</h3>
            <?php if (count($pendingDeliveries) > 0): ?>
                <?php foreach ($pendingDeliveries as $d): ?>
                    <div class="delivery-box">
                        <strong><?= $d['lockbox_name'] ?> - <?= $d['location'] ?></strong><br>
                        Status: <?= $d['status'] ?><br>
                        Rider: <?= $d['rider_name'] ?><br>
                        Amount: ₱<?= $d['amount'] ?><br>
                        <div class="buttons">
                            <a class="button" href="view_evidence.php?delivery_id=<?= $d['id'] ?>">View Evidence</a>
                            <a class="button cancel" href="cancel_delivery.php?id=<?= $d['id'] ?>">Cancel</a>
                            <a class="button mark" href="mark_delivered.php?id=<?= $d['id'] ?>">Mark Delivered</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No pending deliveries.</p>
            <?php endif; ?>

            <h3>Completed Deliveries</h3>
            <?php if (count($completedDeliveries) > 0): ?>
                <?php foreach ($completedDeliveries as $d): ?>
                    <div class="delivery-box">
                        <?= $d['lockbox_name'] ?> - <?= $d['location'] ?><br>
                        Delivered: <?= $d['delivered_at'] ?><br>
                        Rider: <?= $d['rider_name'] ?><br>
                        <a class="button" href="view_evidence.php?delivery_id=<?= $d['id'] ?>">View Evidence</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No completed deliveries. <a href="new_delivery.php">Setup New Delivery</a></p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const tabs = document.querySelectorAll('.tab');
        const contents = document.querySelectorAll('.tab-content');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs
                tabs.forEach(t => t.classList.remove('active'));
                // Hide all tab contents
                contents.forEach(c => c.classList.remove('active'));

                // Activate clicked tab
                tab.classList.add('active');
                const target = document.getElementById(tab.dataset.target);
                if (target) target.classList.add('active');
            });
        });
    </script>
</body>
</html>
