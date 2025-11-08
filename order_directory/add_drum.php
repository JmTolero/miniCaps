<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $size = $_POST['size'];
    $price = $_POST['price'];

    try {
        // Insert the new drum into the database
        $stmt = $conn->prepare("INSERT INTO drums (size, price) VALUES (:size, :price)");
        $stmt->bindParam(':size', $size);
        $stmt->bindParam(':price', $price);
        $stmt->execute();

        // Redirect back to manage_drums.php with a success message
        header("Location: manage_drum.php?message=Drum added successfully!");
        exit();
    } catch (PDOException $e) {
        die("Error adding drum: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Add Drum</title>
    <style>
        body {
            background-color: #73D1DF; /* Light blue background */
            color: #055C74; /* Text color */
        }
        .container {
            background-color: #FEF5C0; /* Light yellow card */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #055C74; /* Dark blue text */
        }
        .btn-success {
            background-color: #055C74; /* Dark blue button */
            border-color: #055C74;
        }
        .btn-success:hover {
            background-color: #044A5F; /* Darker blue on hover */
            border-color: #044A5F;
        }
        .btn-secondary {
            background-color: #E0E0E0; /* Light grey button */
            border-color: #E0E0E0;
        }
        .btn-secondary:hover {
            background-color: #B0B0B0; /* Darker grey on hover */
            border-color: #B0B0B0;
        }
        label {
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Add New Drum</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="size" class="form-label">Drum Size</label>
            <input type="text" class="form-control" id="size" name="size" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" required>
        </div>
        <button type="submit" class="btn btn-success">Add Drum</button>
        <a href="manage_drum.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>

