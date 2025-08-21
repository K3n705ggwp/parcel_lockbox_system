<div class="lockbox-card">
  <h3><?= htmlspecialchars($lockbox['name']) ?></h3>
  <p><strong>Location:</strong> <?= htmlspecialchars($lockbox['location']) ?></p>
  <p><strong>Serial #:</strong> <?= htmlspecialchars($lockbox['serial_number']) ?></p>

  <form method="POST" action="request-lockbox.php">
    <input type="hidden" name="lockbox_id" value="<?= $lockbox['id'] ?>" />
    <button type="submit" class="request-button">Request Rental</button>
  </form>
</div>
