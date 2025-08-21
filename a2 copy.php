<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

require 'config.php';

// Fetch users
$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

// Fetch lockboxes
$lockboxes = $pdo->query("SELECT * FROM lockboxes")->fetchAll(PDO::FETCH_ASSOC);

// Fetch deliveries
$deliveries = $pdo->query("SELECT * FROM deliveries")->fetchAll(PDO::FETCH_ASSOC);

// Fetch rental requests
$rentalRequests = $pdo->query("SELECT * FROM rental_requests")->fetchAll(PDO::FETCH_ASSOC);
//COUNTS AVAILABLE
$stmt = $pdo->query("SELECT COUNT(*) as available_count FROM lockboxes WHERE status = 'available'");
$availableCount = $stmt->fetch(PDO::FETCH_ASSOC)['available_count'];
//COUNTS OCCUPIED
$stmt = $pdo->query("SELECT COUNT(*) as occupied_count FROM lockboxes WHERE status = 'occupied'");
$occupiedCount = $stmt->fetch(PDO::FETCH_ASSOC)['occupied_count'];
//COUNTS MAINTAINANCE
$stmt = $pdo->query("SELECT COUNT(*) as maintenance_count FROM lockboxes WHERE status = 'maintenance'");
$maintenanceCount = $stmt->fetch(PDO::FETCH_ASSOC)['maintenance_count'];
//COUNT DELIVERIES
$stmt = $pdo->query("SELECT COUNT(*) as delivery_count FROM deliveries");
$deliveryCount = $stmt->fetch(PDO::FETCH_ASSOC)['delivery_count'];
//COUNT PENDING
$stmt = $pdo->query("SELECT COUNT(*) as pending_count FROM deliveries WHERE status = 'pending'");
$pendingCount = $stmt->fetch(PDO::FETCH_ASSOC)['pending_count'];
//COUNT DELIVERED
$stmt = $pdo->query("SELECT COUNT(*) as delivered_count FROM deliveries WHERE status = 'delivered'");
$deliveredCount = $stmt->fetch(PDO::FETCH_ASSOC)['delivered_count'];
//COUNT USERS
$stmt = $pdo->query("
    SELECT COUNT(*) AS active_users 
    FROM users 
    WHERE role = 'customer' 
      AND rent_paid = 1 
      AND CURDATE() BETWEEN rent_start AND rent_end
");
$activeUserCount = $stmt->fetch(PDO::FETCH_ASSOC)['active_users'];

function getCustomerName($users, $id) {
    foreach ($users as $user) {
        if ($user['id'] === $id) return $user['name'];
    }
    return 'Unknown';
}
//COUNT ALERTS
$stmt = $pdo->query("
    SELECT COUNT(*) AS alert_count 
    FROM lockboxes 
    WHERE wifi_status = 'offline' OR battery_level <= 20
");
$alertCount = $stmt->fetch(PDO::FETCH_ASSOC)['alert_count'];
//COUNT OFFLINE
$stmt = $pdo->query("
    SELECT COUNT(*) AS offline_count 
    FROM lockboxes 
    WHERE wifi_status = 'offline'
");
$offlineCount = $stmt->fetch(PDO::FETCH_ASSOC)['offline_count'];
//COUNT LOW BATTERY
$stmt = $pdo->query("
    SELECT COUNT(*) AS low_battery_count 
    FROM lockboxes 
    WHERE battery_level <= 20
");
$lowBatteryCount = $stmt->fetch(PDO::FETCH_ASSOC)['low_battery_count'];
//count rental request
$stmt = $pdo->query("SELECT COUNT(*) AS rental_request_count FROM rental_requests");
$rentalRequestCount = $stmt->fetch(PDO::FETCH_ASSOC)['rental_request_count'];
//lockboxes
$stmt = $pdo->query("
    SELECT 
        l.name AS lockbox_name,
        l.location,
        u.name AS customer_name,
        l.serial_number,
        l.wifi_status,
        l.last_connected,
        l.battery_level,
        l.status
    FROM lockboxes l
    LEFT JOIN users u ON l.customer_id = u.id
");
$lockboxes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9fafb;
            color: #111827;
            margin: 0;
        }
        .header, .tabs, .section, .card, .list-item {
            background-color: white;
            border-radius: 8px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 16px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .logo span {
            font-weight: bold;
            font-size: 1.2rem;
        }
        .controls {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .tabs {
            display: flex;
            gap: 8px;
        }
        .tab-button {
            padding: 8px 12px;
            border: none;
            background-color: #e5e7eb;
            border-radius: 6px;
            cursor: pointer;
        }
        .tab-button.active {
            background-color: white;
            color: #111827;
            font-weight: bold;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }
        .card p {
            margin: 4px 0;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .list-item {
            border: 1px solid #e5e7eb;
        }
        input[type="text"] {
            padding: 8px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
        }
        button {
            cursor: pointer;
        }
    </style>
    <script>
        function showTab(tabId) {
            document.querySelectorAll(".tab-content").forEach(tab => tab.classList.remove("active"));
            document.getElementById(tabId).classList.add("active");

            document.querySelectorAll(".tab-button").forEach(btn => btn.classList.remove("active"));
            document.getElementById(tabId + '-btn').classList.add("active");
        }

        function filterSearch() {
            const term = document.getElementById("searchInput").value.toLowerCase();
            document.querySelectorAll(".searchable").forEach(el => {
                el.style.display = el.textContent.toLowerCase().includes(term) ? "" : "none";
            });
        }

        window.onload = () => showTab("overview");
    </script>
</head>
<body>
     <?php include 'header.php'; ?>

    <div class="container" style="max-width: 1000px; margin: 24px auto; padding: 0 16px;">
        <h1 style="font-size: 1.8rem; font-weight: bold;">Admin Dashboard</h1>
        <p style="color: gray;">Monitor and manage the parcel delivery system.</p>

        <div class="tabs">
            <button id="overview-btn" class="tab-button" onclick="showTab('overview')">Overview</button>
            <button id="lockboxes-btn" class="tab-button" onclick="showTab('lockboxes')">Lockboxes</button>
            <button id="deliveries-btn" class="tab-button" onclick="showTab('deliveries')">Deliveries</button>
            <button id="customers-btn" class="tab-button" onclick="showTab('customers')">Customers</button>
            <button id="analytics-btn" class="tab-button" onclick="showTab('analytics')">Analytics</button>
        </div>

        <div id="overview" class="tab-content">
            <div class="grid">
                <div class="card">
                    
                    <p><strong>Lockbox Status</strong></p>
                    <p><b><?= count($lockboxes) ?></b> Total</p>
                    <p style="color: green;"><b><?= $availableCount ?></b>  Available</p>
                    <p style="color: blue;"><b><?= $occupiedCount ?></b> Occupied</p>
                    <p style="color: orange;"><b><?= $maintenanceCount ?></b> Maintenance</p>
                </div>
                <div class="card">
                    <p><strong>Deliveries</strong></p>
                    <p> <b><?= $deliveryCount ?></b>    Total</p>
                    <p style="color: orange;"><b><?= $pendingCount ?></b> Pending</p>
                    <p style="color: green;"><b><?= $deliveredCount ?></b> Delivered</p>
                </div>
                <div class="card">
                    <p><strong>Customers</strong></p>
                    <p><b><?= $activeUserCount ?></b> Active Users</p>
                </div>
                <div class="card">
                    <p><strong>Alerts</strong></p>
                    <p><b><?= $alertCount ?></b></p>
                    <p style="color: red;"><b><?= $offlineCount ?></b> Offline</p>
                    <p style="color: orange;"><b><?= $lowBatteryCount ?></b> Low Battery</p>
                    <p style="color: gray;"><b><?= $rentalRequestCount ?></b> Rental Request</p>
                </div>
            </div>

            <div class="section">
                <h2>Delivery Company Performance</h2>
                <p style="color: gray;">Compare delivery times and success rates across different companies.</p>
                <table style="width: 100%; margin-top: 12px; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid #ccc;">
                            <th style="text-align: left;">Company</th>
                            <th style="text-align: left;">Avg. Delivery Time</th>
                            <th style="text-align: left;">On-Time %</th>
                            <th style="text-align: left;">Total Deliveries</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td>LBC Express</td>
                            <td>3h 25m</td>
                            <td>95%</td>
                            <td>24</td>
                        </tr>
                        <tr>
                            <td>J&T Express</td>
                            <td>4h 5m</td>
                            <td>92%</td>
                            <td>48</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="lockboxes" class="tab-content">
          <div style="display: flex; flex-wrap: wrap; gap: 20px;">

<?php foreach ($lockboxes as $box): ?>
<div class="Boxdesign" style="border: 1px solid #d1e7dd; border-radius: 10px; padding: 16px; margin-bottom: 16px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); font-family: Arial, sans-serif; position: relative; width: calc(33.33% - 20px); box-sizing: border-box; min-width: 280px;">

    <!-- Lockbox name and status -->
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2 style="margin: 0; font-size: 1.2em;"><?= htmlspecialchars($box['lockbox_name']) ?></h2>
        <span style="background-color: #d1f1da; color: #2e7d32; font-size: 0.8em; padding: 4px 10px; border-radius: 15px;">
            <?= ucfirst($box['status']) ?>
        </span>
    </div>

    <!-- Location -->
    <div style="color: #6c757d; font-size: 0.9em; margin-bottom: 10px;">
        <?= htmlspecialchars($box['location']) ?>
    </div>

    <!-- Customer and Serial -->
    <div style="margin-bottom: 8px;">
        <b>Customer:</b> <?= htmlspecialchars($box['customer_name'] ?? 'None') ?><br>
        <b>Serial:</b> <?= htmlspecialchars($box['serial_number']) ?>
    </div>

    <!-- WiFi and Battery Status -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
        <div style="color: <?= $box['wifi_status'] === 'online' ? '#28a745' : '#dc3545' ?>;">
            &#128246; <?= ucfirst($box['wifi_status']) ?>
        </div>
        <div style="color: <?= $box['battery_level'] <= 20 ? '#dc3545' : '#28a745' ?>;">
            &#128267; <?= $box['battery_level'] ?>%
        </div>
    </div>

    <!-- Last connected -->
    <div style="font-size: 0.8em; color: #6c757d;">
        Last connected: <?= $box['last_connected'] ? date("M j, h:i A", strtotime($box['last_connected'])) : 'Never' ?>
    </div>
</div>
<?php endforeach; ?>

</div>


        </div>

        <div id="deliveries" class="tab-content">
            <h2>Deliveries</h2>
            <div class="list-item searchable">Rider: Juan Dela Cruz - LBC - Delivered</div>
            <div class="list-item searchable">Rider: Ana Santos - J&T - Pending</div>
        </div>

        <div id="customers" class="tab-content">
    <h2>Customers</h2>
    <div style="display: flex; flex-wrap: wrap; gap: 20px;">

    <?php
    // Fetch customers assigned to this admin (landlord = current admin ID)
    $adminId = $_SESSION['user']['id'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'customer' AND landlord = ?");
    $stmt->execute([$adminId]);
    $assignedCustomers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <?php foreach ($assignedCustomers as $customer): ?>
        <div style="border: 1px solid #d1e7dd; border-radius: 10px; padding: 16px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); font-family: Arial, sans-serif; width: calc(33.33% - 20px); min-width: 280px;">
            <h3 style="margin-top: 0;"><?= htmlspecialchars($customer['name']) ?></h3>
            <p><b>Email:</b> <?= htmlspecialchars($customer['email']) ?></p>
            <p><b>Status:</b> <?= $customer['rent_paid'] ? '<span style="color: green;">Paid</span>' : '<span style="color: red;">Unpaid</span>' ?></p>
        </div>
    <?php endforeach; ?>

    <?php if (empty($assignedCustomers)): ?>
        <p style="color: gray;">No customers assigned to you.</p>
    <?php endif; ?>

    </div>
</div>


        <div id="analytics" class="tab-content">
            <h2>Analytics</h2>
            <p style="color: gray;">Analytics content coming soon...</p>
        </div>
    </div>
</body>
</html>
