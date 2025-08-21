<?php
$features = [
  ["icon" => "📦", "title" => "Smart Lockboxes", "desc" => "Arduino-powered lockboxes with ESP32 connectivity for real-time monitoring and control."],
  ["icon" => "🛡️", "title" => "Secure PIN Access", "desc" => "Unique 4-digit PINs generated for each delivery ensure only authorized riders can access the box."],
  ["icon" => "📸", "title" => "Photo Evidence", "desc" => "ESP32-CAM captures photos and videos when a delivery is made for security and verification."],
  ["icon" => "🚚", "title" => "Delivery Management", "desc" => "Track deliveries from setup to completion with rider information and company details."],
  ["icon" => "⏱️", "title" => "Performance Analysis", "desc" => "Compare delivery companies' performance to identify which provides the fastest service."]
];

foreach ($features as $feature) {
  echo '
    <div class="feature-card">
      <div class="feature-icon">' . $feature["icon"] . '</div>
      <h3 class="feature-title">' . $feature["title"] . '</h3>
      <p class="feature-description">' . $feature["desc"] . '</p>
    </div>
  ';
}
?>

<!-- CTA Card -->
<div class="feature-cta">
  <a href="signup.php" class="feature-cta-button">Get Started Today</a>
</div>
