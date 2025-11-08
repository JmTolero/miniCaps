<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $drum_id = $_POST['drum_id'];
    $size = $_POST['size'];
    $price = $_POST['price'];

    try {
        // Update drum data
        $stmt = $conn->prepare("
            UPDATE drums 
            SET size = :size, price = :price
            WHERE drum_id = :drum_id
        ");
        $stmt->bindParam(':size', $size);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':drum_id', $drum_id, PDO::PARAM_INT);
        $stmt->execute();

        // Redirect to the drum management page with a success message
        header("Location: manage_drum.php?message=Drum updated successfully!");
        exit();
    } catch (PDOException $e) {
        die("Error updating drum: " . $e->getMessage());
    }
} else {
    die("Invalid request!");
}
?>
