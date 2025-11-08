<?php
// Include the PDO database connection file
require "db.php";

// Get the last inserted order's details
$order_id = $conn->lastInsertId(); // Get the last inserted order ID

$stmt = $conn->prepare("SELECT o.order_id, f.flavor_name, d.size, o.quantity, o.total_price, o.deliver_schedule, o.delivery_place, o.payment_method, o.status
                        FROM orders o
                        JOIN flavors f ON o.flavor_id = f.flavor_id
                        JOIN drums d ON o.drum_id = d.drum_id
                        WHERE o.order_id = :order_id");

$stmt->execute([':order_id' => $order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

// If the order is found, display the confirmation message
if ($order) {
    $flavor = $order['flavor_name'];
    $size = $order['size'];
    $quantity = $order['quantity'];
    $total_price = number_format($order['total_price'], 2);
    $delivery_schedule = $order['deliver_schedule'];
    $delivery_place = $order['delivery_place'];
    $payment_method = $order['payment_method'];
    $status = $order['status'];
} else {
    echo "Order not found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Order Confirmation</title>
    <style>
        body {
            background-color: #F3F4F6;
            color: #333;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .btn-primary {
            background-color: #007BFF;
            border-color: #007BFF;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4">Thank You for Your Order!</h2>
    <p>Your order has been successfully placed. Here are your order details:</p>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">Order ID</th>
                <th scope="col">Flavor</th>
                <th scope="col">Size</th>
                <th scope="col">Quantity</th>
                <th scope="col">Total Price</th>
                <th scope="col">Delivery Schedule</th>
                <th scope="col">Delivery Place</th>
                <th scope="col">Payment Method</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                <td><?php echo htmlspecialchars($flavor); ?></td>
                <td><?php echo htmlspecialchars($size); ?></td>
                <td><?php echo htmlspecialchars($quantity); ?></td>
                <td><?php echo htmlspecialchars($total_price); ?></td>
                <td><?php echo htmlspecialchars($delivery_schedule); ?></td>
                <td><?php echo htmlspecialchars($delivery_place); ?></td>
                <td><?php echo htmlspecialchars($payment_method); ?></td>
                <td><?php echo ucfirst($status); ?></td>
            </tr>
        </tbody>
    </table>

    <p>If you need any further assistance, feel free to contact us.</p>

    <a href="user_panel.php" class="btn btn-primary">Go Back to Dashboard</a>
</div>

</body>
</html>
