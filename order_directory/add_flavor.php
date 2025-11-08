<?php
require "db.php"; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the flavor name from the form
    $flavor_name = $_POST['flavor_name'];

    try {
        // Prepare and execute the query to insert the new flavor
        $stmt = $conn->prepare("INSERT INTO flavors (flavor_name) VALUES (:flavor_name)");
        $stmt->bindParam(':flavor_name', $flavor_name);
        $stmt->execute();

        // Redirect to manage flavors page after successful insertion
        header("Location: manage_flavor.php?message=Flavor added successfully!");
        exit();
    } catch (PDOException $e) {
        // Handle any errors
        die("Error: " . $e->getMessage());
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Add Flavor</title>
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
    .btn-primary {
      background-color: #055C74; /* Dark blue button */
      border-color: #055C74;
    }
    .btn-primary:hover {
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
    <h2>Add Flavor</h2>
    <form method="POST" action="add_flavor.php">
      <div class="mb-3">
        <label for="flavor_name" class="form-label">Flavor Name</label>
        <input type="text" class="form-control" id="flavor_name" name="flavor_name" required>
      </div>
      <button type="submit" class="btn btn-primary">Add Flavor</button>
      <a href="manage_flavor.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>

