<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $customer_id = $_POST['customer_id'];
    $name = $_POST['name'];
    $contact_no = $_POST['contact_no'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    try {
        // Update customer data
        $stmt = $conn->prepare("
            UPDATE customers 
            SET name = :name, contact_no = :contact_no, email = :email, address = :address
            WHERE customer_id = :customer_id
        ");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':contact_no', $contact_no);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        // Redirect to customer list with success message
        header("Location: manage_customer.php?message=Customer updated successfully!");
        exit();
    } catch (PDOException $e) {
        die("Error updating customer: " . $e->getMessage());
    }
} else {
    die("Invalid request!");
}
?>
