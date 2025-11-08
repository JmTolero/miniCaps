<?php
// Include the PDO database connection file
require "db.php";

session_start(); // Ensure session is started

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture all the form data
    $flavor_id = $_POST['flavor_id'];
    $drum_id = $_POST['drum_id'];
    $customer_name = $_POST['customer_name'];
    $customer_email = $_POST['customer_email'];
    $customer_contact = $_POST['customer_contact'];
    $delivery_place = $_POST['delivery_place'];
    $deliver_schedule = $_POST['delivery_schedule'];
    $quantity = $_POST['quantity'];
    $payment_method = $_POST['payment_method'];
    
    // Get customer_id from the session
    $customer_id = $_SESSION['customer_id'] ?? null; // Replace with actual session key used for logged-in customer

    if (!$customer_id) {
        die("Error: Customer is not logged in.");
    }

    // Calculate the total amount
    $stmt = $conn->prepare("SELECT price FROM drums WHERE drum_id = :drum_id");
    $stmt->execute([':drum_id' => $drum_id]);
    $drum = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$drum) {
        die("Invalid drum selection.");
    }

    $subtotal = $quantity * $drum['price'];
    $tax = 0.03;
    $tax_pay = $subtotal * $tax;
    $total_price = $subtotal + $tax_pay;
    $status = 'pending'; // Default order status
    

    // Insert the order into the database
    $stmt = $conn->prepare("
    INSERT INTO orders 
    (customer_id, flavor_id, drum_id, quantity, total_price, tax_amount, deliver_schedule, delivery_place, status, payment_method)
    VALUES 
    (:customer_id, :flavor_id, :drum_id, :quantity, :total_price, :tax_amount, :deliver_schedule, :delivery_place, :status, :payment_method)
");

    $stmt->execute([
        ':customer_id' => $customer_id,
        ':flavor_id' => $flavor_id,
        ':drum_id' => $drum_id,
        ':quantity' => $quantity,
        ':total_price' => $total_price,
        ':tax_amount' => $tax_pay,
        ':deliver_schedule' => $deliver_schedule,
        ':delivery_place' => $delivery_place,
        ':status' => $status,
        ':payment_method' => $payment_method,
    ]);

    // Redirect to a success page
    header("Location: order_success.php");
    exit;
} else {
    // Redirect back to form if request method is not POST
    header("Location: user_panel.php");
    exit;
}
