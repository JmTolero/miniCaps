<?php
session_start();

// Check if the user is logged in and is the admin
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    // Redirect non-admin users to the login page
    header("Location: login.php");
    exit();
}

// Admin-specific session details
$adminName = $_SESSION['name']; // Admin's display name
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=RocknRoll+One&display=swap" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css_file/admin_panel.css">
  <title>Admin Control</title>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <img src="images/LOGO.png" alt="Logo">
    <a href="logout.php" class="btn btn-warning mx-5">Log Out</a>
  </nav>

  <!-- Welcome Section -->
  <div class="welcome d-flex justify-content-center align-items-center mt-5">
    <div class="welcome-bg d-flex justify-content-center align-items-center">
      <h1>Welcome Admin</h1>
    </div>
  </div>

  <!-- Admin Buttons -->
  <div class="admin_button container mt-5">
    <div class="row justify-content-center g-4">

      <!-- Manage Order -->
      <div class="col-md-6 col-lg-3">
        <a href="manage_order.php" class="box text-decoration-none">
          <div class="box2">
            <img src="images/manage_order.png" alt="Manage Order" class="icon-img">
            <p>Orders</p>
          </div>
        </a>
      </div>

      <!-- Manage Customer -->
      <div class="col-md-6 col-lg-3">
        <a href="manage_customer.php" class="box text-decoration-none">
          <div class="box2">
            <img src="images/manage_customer.png" alt="Manage Customer" class="icon-img">
            <p>Manage Customer</p>
          </div>
        </a>
      </div>

      <!-- Manage Flavor -->
      <div class="col-md-6 col-lg-3">
        <a href="manage_flavor.php" class="box text-decoration-none">
          <div class="box2">
            <img src="images/manage_flavor.png" alt="Manage Flavor" class="icon-img">
            <p>Manage Flavor</p>
          </div>
        </a>
      </div>

      <!-- Manage Drum -->
      <div class="col-md-6 col-lg-3">
        <a href="manage_drum.php" class="box text-decoration-none">
          <div class="box2">
            <img src="images/manage_drum.png" alt="Manage Drum" class="icon-img">
            <p>Manage Drum</p>
          </div>
        </a>
      </div>

    </div>
  </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>
