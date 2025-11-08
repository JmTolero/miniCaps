    <?php
require "db.php";

session_start();

if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
  header("Location: login.php"); // Redirect to login page if not an admin
  exit();
}

// Fetch all orders from the database
$stmt = $conn->prepare("SELECT o.*, c.name AS customer_name, f.flavor_name, d.size AS drum_size, o.payment_method
FROM orders o 
JOIN customers c ON o.customer_id = c.customer_id 
JOIN flavors f ON o.flavor_id = f.flavor_id
JOIN drums d ON o.drum_id = d.drum_id
");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

//total sales
$stmt = $conn->prepare("SELECT 
    SUM(total_price) AS total_delivered_sales,
    SUM(tax_amount) AS total_delivered_tax,
    COUNT(customer_id) AS total_order
    FROM orders 
    WHERE status = 'delivered'");
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$totalSales = $row['total_delivered_sales'] ?? 0;
$totalTax   = $row['total_delivered_tax'] ?? 0;

$stmt = $conn->prepare("SELECT 
    COUNT(customer_id) AS total_order
    FROM orders");
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$totalOrder  = $row['total_order'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css_file/manage_order.css">
    <title>Manage Orders</title>
</head>
<body>

<nav class="navbar">
    <img src="images/LOGO.png" alt="">
    <a href="admin_panel.php"><img src="images/homeButton.png" alt="" class="hb"></a>
</nav>

<div class="container mt-5">

    <div class="m d-flex justify-content-center align-items-center">
    <img src="images/manage_order.png" alt="" class="m-order">
     <h2>Orders</h2>
    </div>

    <div class="salesReport">
        <p>Total sales &nbsp;&nbsp;: <span class="salesNum"><?php echo "₱".$totalSales;?></span></p>
        <p>Total Tax &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <span class="salesNum"><?php echo "₱".$totalTax;?></span></p>
        <p>Total Order &nbsp;: <span class="salesNum"><?php echo $totalOrder;?></span></p>
    </div>

    <table class="table table-hover text-center">
        <thead class=" table-dark head">
            <tr>
                <th class="">Order ID</th>
                <th class="">Customer</th>
                <th class="">Flavor</th>
                <th class="">Drum</th>
                <th class="">Quantity</th>
                <th class="">Total Pay</th>
                <th class="">Tax paid</th>
                <th class="">Delivery Place</th>
                <th class="">Delivery Schedule</th>
                <th class="">Status</th>
                <th class="">Payment Method</th>
                <th class="">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($orders)):?>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?php echo $order['order_id']; ?></td>
                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($order['flavor_name']); ?></td>
                    <td><?php echo htmlspecialchars($order['drum_size']); ?></td>
                    <td><?php echo $order['quantity']; ?></td>
                    <td><?php echo $order['total_price']; ?></td>
                    <td><?php echo $order['tax_amount']; ?></td>
                    <td><?php echo htmlspecialchars($order['delivery_place']); ?></td>
                    <td><?php echo date('Y-m-d H:i:s', strtotime($order['deliver_schedule'])); ?></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                    <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                    <td>
                        <a href="edit_order.php?id=<?php echo $order['order_id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="delete_order.php?id=<?php echo $order['order_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan = '12'>No records Found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    
</div>


</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>
