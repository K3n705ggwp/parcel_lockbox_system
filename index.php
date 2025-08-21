<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Parcel Lockbox</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="page">

  <?php include 'header.php'; ?>

  <main class="main-content">
    <!-- Hero Section -->
    <section class="hero">
      <div class="container">
        <div class="hero-inner">
          <h1 class="hero-title">Smart Parcel Delivery, Secured.</h1>
          <p class="hero-description">
            The secure, intelligent lockbox system that keeps your deliveries safe until you're ready to collect them.
          </p>
          <div class="hero-buttons">
            <a href="login_customer.php" class="btn btn-primary">Customer Login</a>
            <a href="login_admin.php" class="btn btn-outline">Administrator Login</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
      <div class="container">
        <div class="features-header">
          <h2 class="features-title">Smart Features for Modern Deliveries</h2>
          <p class="features-subtitle">
            Our system combines hardware and software to provide a seamless and secure delivery experience.
          </p>
        </div>
        <div class="features-grid">
          <?php include 'feature-cards.php'; ?>
        </div>
      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>

</body>
</html>
