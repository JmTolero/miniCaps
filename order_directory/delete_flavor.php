<?php
require "db.php";

// Check if flavor_id is set in the URL
if (isset($_GET['id'])) {
    $flavor_id = $_GET['id'];

    try {
        // Delete related orders first
        $deleteOrdersStmt = $conn->prepare("DELETE FROM orders WHERE flavor_id = :flavor_id");
        $deleteOrdersStmt->bindParam(':flavor_id', $flavor_id, PDO::PARAM_INT);
        $deleteOrdersStmt->execute();

        // Now, delete the flavor
        $deleteStmt = $conn->prepare("DELETE FROM flavors WHERE flavor_id = :flavor_id");
        $deleteStmt->bindParam(':flavor_id', $flavor_id, PDO::PARAM_INT);
        $deleteStmt->execute();

        // Redirect to manage_flavors page with a success message
        header("Location: manage_flavor.php?message=Flavor deleted successfully!");
        exit();
    } catch (PDOException $e) {
        // Handle any errors (e.g., foreign key constraint violation)
        die("Error deleting flavor: " . $e->getMessage());
    }
} else {
    die("Invalid request.");
}
?>
