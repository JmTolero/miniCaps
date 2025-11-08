<?php
require "db.php";

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];

    // Fetch the order details
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = :order_id");
    $stmt->execute([':order_id' => $order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        die("Order not found.");
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $quantity = $_POST['quantity'];
    $total_price = $_POST['total_price'];
    $delivery_place = $_POST['delivery_place'];
    $deliver_schedule = $_POST['deliver_schedule'];
    $status = $_POST['status'];

    // Update order
    // $update_stmt = $conn->prepare("UPDATE orders 
    //     SET quantity = :quantity, total_price = :total_price, delivery_place = :delivery_place, 
    //         deliver_schedule = :deliver_schedule, status = :status
    //     WHERE order_id = :order_id");

    $update_stmt = $conn->prepare("UPDATE orders 
        SET  delivery_place = :delivery_place, 
            deliver_schedule = :deliver_schedule, status = :status
        WHERE order_id = :order_id");

    $update_stmt->execute([
        // ':quantity' => $quantity,
        // ':total_price' => $total_price,
        ':delivery_place' => $delivery_place,
        ':deliver_schedule' => $deliver_schedule,
        ':status' => $status,
        ':order_id' => $order_id
    ]);

    header("Location: manage_order.php"); // Redirect back to manage orders
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #73D1DF; /* Background color */
            color: #055C74; /* Text color */
        }
        .edit-order-box {
            background-color: #FEF5C0; /* Edit box color */
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-success {
            background-color: #055C74;
            border-color: #055C74;
        }
        .btn-success:hover {
            background-color: #044d60;
        }
        .btn-secondary {
            background-color: #FEF5C0;
            border-color: #055C74;
            color: #055C74;
        }
        .btn-secondary:hover {
            background-color: #f2e3a8;
        }
        h2 {
            font-weight: bold;
            color: #055C74;
        }
        label {
            color: #055C74;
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
    <title>Edit Order</title>
</head>
<body>

<nav class="navbar">
    <img src="images/LOGO.png" alt="">
</nav>

<div class="container mt-5">
    <div class="edit-order-box mx-auto" style="max-width: 600px;">
        <h2 class="text-center mb-4">Edit Order</h2>
        <form method="POST">
            <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['order_id']); ?>">

            <!-- <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" value="<?= htmlspecialchars($order['quantity']); ?>" class="form-control" required>
            </div> -->
            <!-- <div class="mb-3">
                <label>Total Price</label>
                <input type="text" name="total_price" value="<?= htmlspecialchars($order['total_price']); ?>" class="form-control" required>
            </div> -->
            <div class="mb-3">
                <label>Delivery Place</label>
                <input type="text" name="delivery_place" value="<?= htmlspecialchars($order['delivery_place']); ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Delivery Schedule</label>
                <input type="datetime-local" name="deliver_schedule" value="<?= date('Y-m-d\TH:i', strtotime($order['deliver_schedule'])); ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select" required>
                    <option value="Pending" <?= $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Preparing" <?= $order['status'] == 'Preparing' ? 'selected' : ''; ?>>Preparing</option>
                    <option value="Delivered" <?= $order['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                    <option value="Cancelled" <?= $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    <option value="Out for Delivery" <?= $order['status'] == 'out of delivery' ? 'selected' : ''; ?>>Out of Delivery</option>
                </select>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-success me-2">Save Changes</button>
                <a href="manage_order.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
