<?php
require "db.php";

// Check if the flavor_id is provided via GET method
if (isset($_GET['id'])) {
    $flavor_id = $_GET['id'];

    // Fetch the current details of the flavor from the database
    $stmt = $conn->prepare("SELECT * FROM flavors WHERE flavor_id = :flavor_id");
    $stmt->bindParam(':flavor_id', $flavor_id, PDO::PARAM_INT);
    $stmt->execute();
    $flavor = $stmt->fetch(PDO::FETCH_ASSOC);

    // If no flavor found, terminate the script with an error message
    if (!$flavor) {
        die("Flavor not found.");
    }

    // Update the flavor details when the form is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $flavor_name = $_POST['flavor_name'];

        // Prepare and execute the update query
        $updateStmt = $conn->prepare("UPDATE flavors SET flavor_name = :flavor_name WHERE flavor_id = :flavor_id");
        $updateStmt->bindParam(':flavor_name', $flavor_name);
        $updateStmt->bindParam(':flavor_id', $flavor_id, PDO::PARAM_INT);
        $updateStmt->execute();

        // Redirect back to the manage_flavors page with a success message
        header("Location: manage_flavor.php?message=Flavor updated successfully!");
        exit();
    }
} else {
    die("Invalid request.");
}
?>

<?php
require "db.php";

// Check if the flavor_id is provided via GET method
if (isset($_GET['id'])) {
    $flavor_id = $_GET['id'];

    // Fetch the current details of the flavor from the database
    $stmt = $conn->prepare("SELECT * FROM flavors WHERE flavor_id = :flavor_id");
    $stmt->bindParam(':flavor_id', $flavor_id, PDO::PARAM_INT);
    $stmt->execute();
    $flavor = $stmt->fetch(PDO::FETCH_ASSOC);

    // If no flavor found, terminate the script with an error message
    if (!$flavor) {
        die("Flavor not found.");
    }

    // Update the flavor details when the form is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $flavor_name = $_POST['flavor_name'];

        // Prepare and execute the update query
        $updateStmt = $conn->prepare("UPDATE flavors SET flavor_name = :flavor_name WHERE flavor_id = :flavor_id");
        $updateStmt->bindParam(':flavor_name', $flavor_name);
        $updateStmt->bindParam(':flavor_id', $flavor_id, PDO::PARAM_INT);
        $updateStmt->execute();

        // Redirect back to the manage_flavors page with a success message
        header("Location: manage_flavor.php?message=Flavor updated successfully!");
        exit();
    }
} else {
    die("Invalid request.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Flavor</title>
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
    <h2>Edit Flavor</h2>
    <form method="POST" action="edit_flavor.php?id=<?php echo $flavor['flavor_id']; ?>">
        <div class="mb-3">
            <label for="flavor_name" class="form-label">Flavor Name</label>
            <input type="text" class="form-control" id="flavor_name" name="flavor_name" value="<?php echo htmlspecialchars($flavor['flavor_name']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="manage_flavor.php" class="btn btn-danger">Cancel</a>
    </form>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>

