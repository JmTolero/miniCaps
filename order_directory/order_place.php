<?php
require "db.php";

// Fetch dropdown options from the database
$customers = $conn->query("SELECT customer_id, name FROM customers")->fetchAll(PDO::FETCH_ASSOC);
$flavors = $conn->query("SELECT flavor_id, flavor_name FROM flavors")->fetchAll(PDO::FETCH_ASSOC);
$drums = $conn->query("SELECT drum_id, size FROM drums")->fetchAll(PDO::FETCH_ASSOC);

// Check if editing an existing order
$order = null;
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->execute([$_GET['id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Save order logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'];
    $flavor_id = $_POST['flavor_id'];
    $drum_id = $_POST['drum_id'];
    $quantity = $_POST['quantity'];
    $delivery_place = $_POST['delivery_place'];
    $status = $_POST['status'];
    $payment_method = $_POST['payment_method'];
    $total_price = $_POST['total_price'];
    $deliver_schedule = $_POST['deliver_schedule'];

    if (isset($_POST['order_id'])) {
        // Update order
        $stmt = $conn->prepare("UPDATE orders SET customer_id = ?, flavor_id = ?, drum_id = ?, quantity = ?, delivery_place = ?, status = ?,payment_method = ?, total_price = ?, deliver_schedule = ? WHERE order_id = ?");
        $stmt->execute([$customer_id, $flavor_id, $drum_id, $quantity, $delivery_place, $status, $total_price, $deliver_schedule, $_POST['order_id']]);
    } else {
        // Insert new order
        $stmt = $conn->prepare("INSERT INTO orders (customer_id, flavor_id, drum_id, quantity, delivery_place, status,payment_method,total_price, deliver_schedule) VALUES (?, ?, ?, ?,?, ?, ?, ?, ?)");
        $stmt->execute([$customer_id, $flavor_id, $drum_id, $quantity, $delivery_place, $status,$payment_method, $total_price, $deliver_schedule]);
    }
    header("Location: manage_order.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?php echo $order ? "Edit Order" : "Add Order"; ?></title>
    <style>
        body {
            background-color: #73D1DF; /* Light blue background for body */
            color: #055C74; /* Text color */
        }
        .container {
            background-color: #FEF5C0; /* Light yellow background for the container */
            padding: 20px;
            border-radius: 8px;
        }
        .form-label, .form-control, select, button {
            color: #055C74; /* Text color for form elements */
        }
        .btn-secondary, .btn-success {
            background-color: #055C74;
            border: none;
        }
        .btn-secondary:hover, .btn-success:hover {
            background-color: #046C5C;
        }
        legend {
            color: #055C74;
        }
    </style>
</head>
<body>
<div class="container mt-5" >
    <h2><?php echo $order ? "Edit Order" : "Add Order"; ?></h2>
    <form method="POST">
        <?php if ($order): ?>
            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
        <?php endif; ?>
        <div class="mb-3">
            <label for="customer_id" class="form-label">Customer</label>
            <select class="form-select" name="customer_id" id="customer_id" required>
                <option value="">Select a customer</option>
                <?php foreach ($customers as $customer): ?>
                    <option value="<?php echo $customer['customer_id']; ?>" <?php echo $order && $order['customer_id'] == $customer['customer_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($customer['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="flavor_id" class="form-label">Flavor</label>
            <select class="form-select" name="flavor_id" id="flavor_id" required>
                <option value="">Select a flavor</option>
                <?php foreach ($flavors as $flavor): ?>
                    <option value="<?php echo $flavor['flavor_id']; ?>" <?php echo $order && $order['flavor_id'] == $flavor['flavor_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($flavor['flavor_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="drum_id" class="form-label">Drum Size</label>
            <select class="form-select" name="drum_id" id="drum_id" required>
                <option value="">Select a drum size</option>
                <?php foreach ($drums as $drum): ?>
                    <option value="<?php echo $drum['drum_id']; ?>" data-price="<?php echo ($drum['size'] == 'small') ? 2000 : (($drum['size'] == 'medium') ? 2500 : 3000); ?>" <?php echo $order && $order['drum_id'] == $drum['drum_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($drum['size']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" class="form-control" name="quantity" id="quantity" value="<?php echo $order['quantity'] ?? ''; ?>" required>
        </div>
        <div class="mb-3">
            <label for="total_price" class="form-label">Total Price</label>
            <input type="number" class="form-control" name="total_price" id="total_price" value="<?php echo $order['total_price'] ?? ''; ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="delivery_place" class="form-label">Delivery Place</label>
            <input type="text" class="form-control" name="delivery_place" id="delivery_place" value="<?php echo htmlspecialchars($order['delivery_place'] ?? ''); ?>" required>
        </div>
        <div class="mb-3">
            <label for="deliver_schedule" class="form-label">Delivery Schedule</label>
            <input type="datetime-local" class="form-control" name="deliver_schedule" id="deliver_schedule" value="<?php echo $order['deliver_schedule'] ?? ''; ?>" required>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" name="status" id="status" required>
                <option value="pending" <?php echo $order && $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="preparing" <?php echo $order && $order['status'] == 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                <option value="out for delivery" <?php echo $order && $order['status'] == 'out for delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                <option value="delivered" <?php echo $order && $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
            </select>
        </div>
        <fieldset class="mb-3">
            <legend>Payment Method</legend>
            
            <div>
                <input type="radio" id="cash_on_delivery" name="payment_method" value="cash_on_delivery">
                <label for="cash_on_delivery">Cash on Delivery</label>
            </div>
            <div>
                <input type="radio" id="paypal" name="payment_method" value="gcash">
                <label for="paypal">Gcash</label>
            </div>
        </fieldset>
        <button type="submit" class="btn btn-success">Save Order</button>
        <a href="user_panel.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const drumSelect = document.getElementById("drum_id");
    const quantityInput = document.getElementById("quantity");
    const totalPriceInput = document.getElementById("total_price");

    function calculateTotalPrice() {
        const drumPrice = parseFloat(drumSelect.options[drumSelect.selectedIndex]?.dataset.price || 0);
        const quantity = parseInt(quantityInput.value || 0, 10);
        totalPriceInput.value = drumPrice * quantity;
    }

    drumSelect.addEventListener("change", calculateTotalPrice);
    quantityInput.addEventListener("input", calculateTotalPrice);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
