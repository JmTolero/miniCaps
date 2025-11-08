<?php
require "db.php";

if (isset($_GET['id'])) {
    $drum_id = $_GET['id'];

    try {
        // Begin transaction to handle multiple queries
        $conn->beginTransaction();

        // Delete related orders first
        $deleteOrdersStmt = $conn->prepare("DELETE FROM orders WHERE drum_id = :drum_id");
        $deleteOrdersStmt->bindParam(':drum_id', $drum_id, PDO::PARAM_INT);
        $deleteOrdersStmt->execute();

        // Now delete the drum
        $deleteDrumStmt = $conn->prepare("DELETE FROM drums WHERE drum_id = :drum_id");
        $deleteDrumStmt->bindParam(':drum_id', $drum_id, PDO::PARAM_INT);
        $deleteDrumStmt->execute();

        // Commit the transaction
        $conn->commit();

        // Redirect to manage drums page with success message
        header("Location: manage_drum.php?message=Drum deleted successfully!");
        exit();
    } catch (PDOException $e) {
        // Rollback transaction in case of error
        $conn->rollBack();
        echo "Error deleting drum: " . $e->getMessage();
    }
} else {
    echo "Drum ID not provided.";
}
?>
