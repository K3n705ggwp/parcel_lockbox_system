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

function getCustomerName($users, $id) {
    foreach ($users as $user) {
        if ($user['id'] === $id) return $user['name'];
    }
    return 'Unknown';
}

$pendingRentalRequests = array_filter($rentalRequests, function($request) {
    return $request['status'] === 'pending';
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard_admin.css">
    <script>
        function showTab(tabId) {
            document.querySelectorAll(".tab-content").forEach(el => el.style.display = "none");
            document.getElementById(tabId).style.display = "block";
            document.querySelectorAll(".tab-button").forEach(el => el.classList.remove("active"));
            document.getElementById(tabId + "-button").classList.add("active");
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

<header class="header">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?> (Admin)</p>
    <p><a href="logout.php">Logout</a></p>
</header>

<main class="main-container">
    <div class="controls">
        <button onclick="window.location.href='create_user.php'" class="create-btn">+ Create Customer Account</button>
        <input type="text" id="searchInput" onkeyup="filterSearch()" placeholder="Search...">
    </div>

    <div class="tabs">
        <button id="overview-button" class="tab-button" onclick="showTab('overview')">Overview</button>
        <button id="lockboxes-button" class="tab-button" onclick="showTab('lockboxes')">Lockboxes</button>
        <button id="deliveries-button" class="tab-button" onclick="showTab('deliveries')">Deliveries</button>
        <button id="customers-button" class="tab-button" onclick="showTab('customers')">Customers</button>
        <button id="analytics-button" class="tab-button" onclick="showTab('analytics')">Analytics</button>
    </div>

    <!-- Overview Tab -->
    <div class="tab-content" id="overview">
        <h2>Overview</h2>
        
        <p>Total Deliveries: <?= count($deliveries) ?></p>
        <p>Pending Rentals: <?= count($pendingRentalRequests) ?></p>

        <h3>Pending Rental Requests</h3>
        <?php if (count($pendingRentalRequests) > 0): ?>
            <ul>
                <?php foreach ($pendingRentalRequests as $request): ?>
                    <li class="searchable">
                        <?= getCustomerName($users, $request['user_id']) ?> - Requested Lockbox ID: <?= htmlspecialchars($request['lockbox_id']) ?> - Status: <?= htmlspecialchars($request['status']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No pending rental requests.</p>
        <?php endif; ?>
    </div>

    <!-- Lockboxes Tab -->
    <div class="tab-content" id="lockboxes" style="display:none">
        <h2>Lockboxes</h2>
        <ul>
            <?php foreach ($lockboxes as $box): ?>
                <li class="searchable">
                    <?= htmlspecialchars($box['name']) ?> - <?= htmlspecialchars($box['location']) ?> - <?= htmlspecialchars($box['serial_number']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Deliveries Tab -->
    <div class="tab-content" id="deliveries" style="display:none">
        <h2>Deliveries</h2>
        <ul>
            <?php foreach ($deliveries as $delivery): ?>
                <li class="searchable">
                    <?= htmlspecialchars($delivery['rider_name']) ?> - <?= htmlspecialchars($delivery['company']) ?> - Status: <?= htmlspecialchars($delivery['status']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Customers Tab -->
    <div class="tab-content" id="customers" style="display:none">
        <h2>Customers</h2>
        <ul>
            <?php foreach ($users as $user): ?>
                <?php if ($user['role'] === 'customer'): ?>
                    <li class="searchable">
                        <?= htmlspecialchars($user['name']) ?> - <?= htmlspecialchars($user['email']) ?> - Rent: <?= $user['rent_paid'] ? 'Paid' : 'Unpaid' ?>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Analytics Tab -->
    <div class="tab-content" id="analytics" style="display:none">
        <h2>Analytics</h2>
        <p>Analytics content coming soon...</p>
    </div>
</main>

</body>
</html>
