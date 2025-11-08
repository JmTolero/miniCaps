<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require "db.php";

$customer_id = $_SESSION['customer_id'];
$username = $_SESSION['username'];  // Retrieve the username from session
$name = $_SESSION['name'];
try {
    // Query to fetch customer details
    $customerQuery = "SELECT name, contact_no, address FROM customers WHERE customer_id = :customer_id";
    $customerStmt = $conn->prepare($customerQuery);
    $customerStmt->execute([':customer_id' => $customer_id]);
    $customerDetails = $customerStmt->fetch(PDO::FETCH_ASSOC);

    // Query to fetch the orders
    $query = "SELECT o.order_id, f.flavor_name, d.size AS drum_size, o.total_price, 
                     o.deliver_schedule, o.payment_method, o.status
              FROM orders o
              JOIN flavors f ON o.flavor_id = f.flavor_id
              JOIN drums d ON o.drum_id = d.drum_id
              WHERE o.customer_id = :customer_id
              ORDER BY o.deliver_schedule DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute([':customer_id' => $customer_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching data: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Body background color */
       /* Body background color and font styling */
body {
    background-color: #73D1DF;
    color: #055C74;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

/* Header styling */
h1, h2 {
    text-align: center;
    margin: 20px 0;
}

/* Flexbox container for orders */
.container {
    display: flex;
    flex-wrap: wrap; /* Allows wrapping to the next row if necessary */
    justify-content: center; /* Centers the boxes horizontally */
    gap: 20px; /* Space between the boxes */
    padding: 20px;
}

/* Order box styling */
.order-container {
    background-color: #FEF5C0; /* Light yellow background */
    border: 1px solid #7db2cf;
    border-radius: 5px;
    padding: 15px;
    width: 300px; /* Consistent width for each box */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column; /* Stacks content vertically */
    align-items: flex-start;
}

/* Individual text and highlight styles */
.order-container p {
    margin: 5px 0;
    font-size: 14px;
}

.highlight {
    color: #0078d4; /* Highlight text in blue */
    font-weight: bold;
}

/* Back button styling */
.back-btn {
    display: block;
    width: 200px;
    margin: 20px auto;
    text-align: center;
    padding: 10px;
    background-color: #055C74;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    text-decoration: none;
}

.back-btn:hover {
    background-color: #044c63;
}

.navbar{
  width: 100%;
  height: 75px;
  background-color: #FEF5C0;
}
nav img{
  display: flex;
  justify-content: center;
  align-items: center;
  height: auto;
  width: 150px;
  margin-left: 5%;
}

    </style>
</head>
<body>

<nav class="navbar">
    <img src="images/LOGO.png" alt="">
</nav>

<div class="main-container">
    <h1>Welcome, <?= htmlspecialchars($name); ?>!</h1>
    <p class="text-center">Your Contact: <?= htmlspecialchars($customerDetails['contact_no']); ?></p>
    <p class="text-center">Your Address: <?= htmlspecialchars($customerDetails['address']); ?></p>
    <h2>My Orders</h2>

    <div class="container">
        <?php if ($orders): ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-container">
                    <p><strong>Flavor:</strong> <span class="highlight"><?= htmlspecialchars($order['flavor_name']); ?></span></p>
                    <p><strong>Drum Size:</strong> <span class="highlight"><?= htmlspecialchars($order['drum_size']); ?></span></p>
                    <p><strong>Total Payment:</strong> <span class="highlight"><?= number_format($order['total_price'], 2); ?></span></p>
                    <p><strong>Delivery Date:</strong> <?= htmlspecialchars($order['deliver_schedule']); ?></p>
                    <p><strong>Payment Method:</strong> <span class="highlight"><?= htmlspecialchars($order['payment_method']); ?></span></p>
                    <p><strong>Status:</strong> <span class="highlight"><?= htmlspecialchars($order['status']); ?></span></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>

    <!-- Back to Dashboard button -->
    <a href="user_panel.php" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>
