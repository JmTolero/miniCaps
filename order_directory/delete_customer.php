<?php
require "db.php";

if (isset($_GET['id'])) {
    $customer_id = $_GET['id'];

    try {
        // Delete customer record
        $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = :customer_id");
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        // Redirect back to customer management page with a success message
        header("Location: manage_customer.php?message=Customer deleted successfully!");
        exit();
    } catch (PDOException $e) {
        die("Error deleting customer: " . $e->getMessage());
    }
} else {
    die("Invalid request!");
}
?>
