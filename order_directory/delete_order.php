<?php
require "db.php";

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];

    // Delete the order
    $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = :order_id");
    $stmt->execute([':order_id' => $order_id]);

    // Redirect back to manage orders
    header("Location: manage_order.php");
    exit();
} else {
    die("Order ID not provided.");
}
?>
