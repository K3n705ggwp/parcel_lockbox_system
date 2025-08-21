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
$adminId = $_SESSION['user']['id']; // Get the logged-in admin's ID

// Fetch only lockboxes managed by this admin
$lockboxes = $pdo->prepare("SELECT * FROM lockboxes WHERE admin_id = ?");
$lockboxes->execute([$adminId]);
$lockboxes = $lockboxes->fetchAll(PDO::FETCH_ASSOC);

// Fetch only deliveries managed by this admin
$deliveries = $pdo->prepare("SELECT * FROM deliveries WHERE admin_id = ?");
$deliveries->execute([$adminId]);
$deliveries = $deliveries->fetchAll(PDO::FETCH_ASSOC);

// Fetch rental requests approved by this admin (or pending for manual filtering)
$rentalRequests = $pdo->prepare("
    SELECT * FROM rental_requests 
    WHERE approved_by = ? OR (status = 'pending')
");
$rentalRequests->execute([$adminId]);
$rentalRequests = $rentalRequests->fetchAll(PDO::FETCH_ASSOC);

//COUNTS AVAILABLE
$stmt = $pdo->prepare("
    SELECT COUNT(*) as available_count 
    FROM lockboxes 
    WHERE status = 'available' AND admin_id = ?
");
$stmt->execute([$adminId]);
$availableCount = $stmt->fetch(PDO::FETCH_ASSOC)['available_count'];
//counts occupied
$stmt = $pdo->prepare("
    SELECT COUNT(*) as occupied_count 
    FROM lockboxes 
    WHERE status = 'occupied' AND admin_id = ?
");
$stmt->execute([$adminId]);
$occupiedCount = $stmt->fetch(PDO::FETCH_ASSOC)['occupied_count'];

//maintenance count
$stmt = $pdo->prepare("
    SELECT COUNT(*) as maintenance_count 
    FROM lockboxes 
    WHERE status = 'maintenance' AND admin_id = ?
");
$stmt->execute([$adminId]);
$maintenanceCount = $stmt->fetch(PDO::FETCH_ASSOC)['maintenance_count'];

// Total deliveries for this admin
$stmt = $pdo->prepare("SELECT COUNT(*) FROM deliveries WHERE admin_id = ?");
$stmt->execute([$adminId]);
$deliveryCount = $stmt->fetchColumn();

// Pending deliveries
$stmt = $pdo->prepare("SELECT COUNT(*) FROM deliveries WHERE admin_id = ? AND status = 'pending'");
$stmt->execute([$adminId]);
$pendingCount = $stmt->fetchColumn();

// Delivered deliveries
$stmt = $pdo->prepare("SELECT COUNT(*) FROM deliveries WHERE admin_id = ? AND status = 'delivered'");
$stmt->execute([$adminId]);
$deliveredCount = $stmt->fetchColumn();


//active user count
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS active_users 
    FROM users 
    WHERE role = 'customer' 
      AND rent_paid = 1 
      AND CURDATE() BETWEEN rent_start AND rent_end
      AND landlord = ?
");
$stmt->execute([$adminId]);
$activeUserCount = $stmt->fetch(PDO::FETCH_ASSOC)['active_users'];

function getCustomerName($users, $id) {
    foreach ($users as $user) {
        if ($user['id'] === $id) return $user['name'];
    }
    return 'Unknown';
}
//COUNT ALERTS
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS alert_count 
    FROM lockboxes 
    WHERE admin_id = ?
      AND (wifi_status = 'offline' OR battery_level <= 20)
");
$stmt->execute([$adminId]);
$alertCount = $stmt->fetch(PDO::FETCH_ASSOC)['alert_count'];

// COUNT OFFLINE LOCKBOXES for current admin only
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS offline_count 
    FROM lockboxes 
    WHERE wifi_status = 'offline' AND admin_id = ?
");
$stmt->execute([$adminId]);
$offlineCount = $stmt->fetch(PDO::FETCH_ASSOC)['offline_count'];

// COUNT LOW BATTERY LOCKBOXES (battery_level <= 20) for current admin only
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS low_battery_count 
    FROM lockboxes 
    WHERE battery_level <= 20 AND admin_id = ?
");
$stmt->execute([$adminId]);
$lowBatteryCount = $stmt->fetch(PDO::FETCH_ASSOC)['low_battery_count'];

//count rental request
$stmt = $pdo->prepare("SELECT COUNT(*) AS rental_request_count FROM rental_requests WHERE approved_by = ?");
$stmt->execute([$adminId]);
$rentalRequestCount = $stmt->fetch(PDO::FETCH_ASSOC)['rental_request_count'];

// Fetch lockboxes assigned to the current admin only
$stmt = $pdo->prepare("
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
    WHERE l.admin_id = ?
");
$stmt->execute([$adminId]);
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
            <h2>Lockboxes</h2>
          <div style="display: flex; flex-wrap: wrap; gap: 20px;">

<?php if (empty($lockboxes)): ?>
    <p style="color: #000000; ">No lockboxes assigned to you.</p>
<?php endif; ?>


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

    <?php if (count($deliveries) > 0): ?>
        <!-- Flex container to align cards in 2 columns -->
        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            <?php foreach ($deliveries as $delivery): ?>
                <!-- Each card takes about 48% width to fit 2 per row -->
                <div style="flex: 0 0 48%; box-sizing: border-box; border: 1px solid #ddd; border-radius: 10px; padding: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); background-color: #fff; margin-bottom: 20px;">
                    
                    <!-- Header -->
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="font-size: 20px; font-weight: bold;">
                            ParcelBox <?= htmlspecialchars(strtoupper($delivery['lockbox_id'])) ?>
                        </div>
                        <?php if (!empty($delivery['status']) && $delivery['status'] === 'delivered'): ?>
                            <span style="background-color: #d1fae5; color: #065f46; padding: 5px 10px; border-radius: 15px; font-size: 14px;">
                                Delivered
                            </span>
                        <?php else: ?>
                            <span style="background-color: #fef3c7; color: #92400e; padding: 5px 10px; border-radius: 15px; font-size: 14px;">
                                <?= htmlspecialchars(ucfirst($delivery['status'] ?? 'Unknown')) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Location -->
                    <div style="color: #555; margin: 10px 0;">
                        📍 <?= htmlspecialchars($delivery['location'] ?? 'Location not available') ?>
                    </div>

                    <!-- Rider Info -->
                    <div><strong>Rider:</strong> <?= htmlspecialchars($delivery['rider_name'] ?? 'Unknown') ?></div>
                    <div><strong>Contact:</strong> <?= htmlspecialchars($delivery['rider_contact'] ?? 'N/A') ?></div>
                    <div><strong>Amount Due:</strong> ₱<?= number_format($delivery['amount'] ?? 0, 2) ?></div>

                    <!-- Dates -->
                    <div style="font-size: 13px; color: #888; margin-top: 10px;">
                        Created: <?= isset($delivery['created_at']) ? htmlspecialchars(date('M j, h:i A', strtotime($delivery['created_at']))) : 'N/A' ?><br>
                        Delivered: <?= isset($delivery['delivered_at']) && $delivery['delivered_at'] !== null ? htmlspecialchars(date('M j, h:i A', strtotime($delivery['delivered_at']))) : 'Not yet delivered' ?>
                    </div>

                    <!-- View Evidence -->
                    <div style="margin-top: 15px;">
                        <a href="<?= htmlspecialchars($delivery['evidence_url'] ?? '#') ?>" style="display: inline-block; background-color: #a78bfa; color: #fff; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
                            👁 View Evidence
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No deliveries found for this admin.</p>
    <?php endif; ?>
</div>



        <div id="customers" class="tab-content">
    <?php
$adminId = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'customer' AND landlord = ?");
$stmt->execute([$adminId]);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 style="font-family: Arial, sans-serif;">Customer Management</h2>

<div style="border: 1px solid #ddd; border-radius: 12px; padding: 24px; background: #fff; font-family: Arial, sans-serif;">

  <h3 style="margin-top: 0; font-size: 1.4em;">👥 Customer Rent Information</h3>
  <p style="color: #6c757d; font-size: 0.9em; margin-top: 0;">Manage customer accounts and monitor rental status</p>
  <p><b>Total Customers:</b> <?= count($customers) ?></p>

  <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
      <tr style="background-color: #f8f9fa;">
        <th style="text-align: left; padding: 12px;">Customer</th>
        <th style="text-align: left; padding: 12px;">Email</th>
        <th style="text-align: left; padding: 12px;">Rent Start</th>
        <th style="text-align: left; padding: 12px;">Rent End</th>
        <th style="text-align: center; padding: 12px;">Paid</th>
        <th style="text-align: center; padding: 12px;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($customers as $cust): ?>
        <tr style="border-bottom: 1px solid #e9ecef;">
          <!-- Customer with avatar -->
          <td style="padding: 12px; display: flex; align-items: center;">
            <div style="width: 36px; height: 36px; border-radius: 50%; background-color: #dee2e6; color: #343a40; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 12px;">
              <?= strtoupper(substr($cust['name'], 0, 1)) ?>
            </div>
            <span><?= htmlspecialchars($cust['name']) ?></span>
          </td>

          <!-- Email -->
          <td style="padding: 12px;"><?= htmlspecialchars($cust['email']) ?></td>

          <!-- Rent start/end -->
          <td style="padding: 12px;"><?= date('M d, Y', strtotime($cust['rent_start'] ?? '')) ?></td>
          <td style="padding: 12px;"><?= date('M d, Y', strtotime($cust['rent_end'] ?? '')) ?></td>

          <!-- Paid toggle -->
<td style="padding: 12px; text-align: center;">
  <div onclick="togglePaid(<?= $cust['id'] ?>, this)" 
       style="width: 36px; height: 20px; border-radius: 10px; background-color: <?= $cust['rent_paid'] ? '#212529' : '#e9ecef' ?>; position: relative; cursor: pointer;">
    <div style="width: 16px; height: 16px; border-radius: 50%; background: white; position: absolute; top: 2px; left: <?= $cust['rent_paid'] ? '18px' : '2px' ?>;"></div>
  </div>
</td>


          <!-- View details -->
          <td style="padding: 12px; text-align: center;">
            <a href="customer_details.php?id=<?= $cust['id'] ?>" style="color: #0d6efd; text-decoration: none;">View Details</a>
          </td>
        </tr>
      <?php endforeach; ?>

      <?php if (empty($customers)): ?>
        <tr><td colspan="6" style="padding: 12px; text-align: center; color: gray;">No customers assigned.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <p style="text-align: center; font-size: 0.85em; color: #6c757d; margin-top: 12px;">List of customers with their rental information</p>
</div>

</div>


        <div id="analytics" class="tab-content">
            <h2>Analytics</h2>
            <p style="color: gray;">Analytics content coming soon...</p>
        </div>
    </div>
</body>
</html>


<script>
function togglePaid(userId, toggleElement) {
  fetch('update_paid_status.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: 'user_id=' + encodeURIComponent(userId)
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Toggle the visual
      const isPaid = data.new_status === 1;
      toggleElement.style.backgroundColor = isPaid ? '#212529' : '#e9ecef';
      toggleElement.querySelector('div').style.left = isPaid ? '18px' : '2px';
    } else {
      alert("Failed to update payment status.");
    }
  });
}
</script>

