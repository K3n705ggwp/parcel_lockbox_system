<?php
session_start();

// DATABASE CONNECTION
$host = 'localhost';
$db = 'parcel_lockbox_system3';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$currentUser = $_SESSION['user_id'] ?? null;

if (!$currentUser) {
    header("Location: http://localhost/cap820/login_customer.php");
    exit;
}

$step = $_POST['step'] ?? 1;
$showCodSetup = $_POST['show_cod_setup'] ?? false;

$formData = [
    'lockboxId' => $_POST['lockboxId'] ?? '',
    'riderName' => $_POST['riderName'] ?? '',
    'riderContact' => $_POST['riderContact'] ?? '',
    'company' => $_POST['company'] ?? '',
    'deliveryMethod' => $_POST['deliveryMethod'] ?? 'cod',
    'amount' => $_POST['amount'] ?? 0
];

function getUserLockboxes($userId, $conn) {
    $stmt = $conn->prepare("SELECT id, name FROM lockboxes WHERE customer_id = ?");
    $stmt->bind_param("s", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function createDelivery($data, $conn) {
    $stmt = $conn->prepare("INSERT INTO deliveries (customer_id, lockbox_id, rider_name, rider_contact, company, delivery_method, amount, expected_items) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sissssii",
        $data['customerId'],
        $data['lockboxId'],
        $data['riderName'],
        $data['riderContact'],
        $data['company'],
        $data['deliveryMethod'],
        $data['amount'],
        $data['expectedItems']
    );
    return $stmt->execute();
}

if (isset($_POST['submit_delivery'])) {
    if ($formData['lockboxId'] && $formData['riderName'] && $formData['riderContact'] && $formData['company']) {
        $deliveryData = array_merge($formData, [
            'customerId' => $currentUser,
            'expectedItems' => 1
        ]);
        if (createDelivery($deliveryData, $conn)) {
            header("Location: customer_dashboard.php");
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

$userLockboxes = getUserLockboxes($currentUser, $conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Setup Delivery</title>
  <link rel="stylesheet" href="new_delivery.css">
</head>
<body class="setup-page">

<?php include 'header.php'; ?>

<main class="container">
  <form method="POST" class="setup-form">
    <input type="hidden" name="step" value="<?= $step ?>">
    <input type="hidden" name="show_cod_setup" value="<?= $showCodSetup ? '1' : '' ?>">

<a href="dashboard_customer.php" class="back-btn">← <?= $step == 1 ? 'Back to Dashboard' : 'Previous Step' ?></a>


    <h1 class="step-title">
      Setup Delivery - <?= $step == 1 ? "Select Lockbox" : ($step == 2 ? "Connect to Lockbox" : "Setup Delivery") ?>
    </h1>

    <?php if ($showCodSetup): ?>
      <div class="card">
        <h2>Cash on Delivery Setup</h2>
        <label>Amount (₱):</label>
        <input type="number" name="amount" value="<?= $formData['amount'] ?>" required>
        <button type="submit" name="submit_delivery" class="btn">Complete</button>
      </div>
    <?php else: ?>
      <?php if ($step == 1): ?>
        <div class="card">
          <h2>Select Lockbox</h2>
          <select name="lockboxId" required>
            <option value="">-- Choose Lockbox --</option>
            <?php foreach ($userLockboxes as $box): ?>
              <option value="<?= $box['id'] ?>" <?= $formData['lockboxId'] == $box['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($box['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" name="step_next" class="btn">Next</button>
        </div>
      <?php elseif ($step == 2): ?>
        <div class="card">
          <h2>Connect to Lockbox</h2>
          <p>Simulate lockbox setup step here.</p>
          <button type="submit" name="step_next" class="btn">Next</button>
        </div>
      <?php elseif ($step == 3): ?>
        <div class="card">
          <h2>Delivery Details</h2>
          <label>Rider Name:</label>
          <input type="text" name="riderName" value="<?= $formData['riderName'] ?>" required>

          <label>Rider Contact:</label>
          <input type="text" name="riderContact" value="<?= $formData['riderContact'] ?>" required>

          <label>Company:</label>
          <input type="text" name="company" value="<?= $formData['company'] ?>" required>

          <label>Delivery Method:</label>
          <select name="deliveryMethod" required>
            <option value="cod" <?= $formData['deliveryMethod'] == 'cod' ? 'selected' : '' ?>>Cash on Delivery</option>
            <option value="paid" <?= $formData['deliveryMethod'] == 'paid' ? 'selected' : '' ?>>Already Paid</option>
          </select>

          <button type="submit" name="<?= $formData['deliveryMethod'] === 'cod' ? 'show_cod' : 'submit_delivery' ?>" class="btn">
            <?= $formData['deliveryMethod'] === 'cod' ? 'Next' : 'Submit' ?>
          </button>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </form>
</main>
</body>
</html>
