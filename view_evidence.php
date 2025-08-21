<?php
$pdo = new PDO("mysql:host=localhost;dbname=parcel_lockbox_system", "root", "");
$delivery_id = $_GET['delivery_id'] ?? '';
$evidence = $pdo->query("SELECT * FROM delivery_evidence WHERE delivery_id = '$delivery_id'")->fetchAll();
?>

<h2>Evidence for Delivery ID: <?= htmlspecialchars($delivery_id) ?></h2>
<?php if ($evidence): ?>
    <?php foreach ($evidence as $i => $e): ?>
        <div>
            <p><?= $e['file_type'] ?> <?= $i + 1 ?>:</p>
            <?php if ($e['file_type'] === 'image'): ?>
                <img src="<?= $e['file_url'] ?>" width="300"><br>
            <?php else: ?>
                <video width="320" height="240" controls>
                    <source src="<?= $e['file_url'] ?>" type="video/mp4">
                </video><br>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No evidence uploaded for this delivery.</p>
<?php endif; ?>
<a href="dashboard_customer.php">Back</a>