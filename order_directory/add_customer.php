<?php
require "db.php";

// Initialize the message variable
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data with validation
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $address = htmlspecialchars($_POST['address']);
    $contact_no = htmlspecialchars($_POST['contact_no']);

    try {
        // Prepare the stored procedure call
        $stmt = $conn->prepare("CALL AddCustomer(:name, :email, :address, :contact_no)");

        // Bind parameters
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':contact_no', $contact_no, PDO::PARAM_STR);

        // Execute the stored procedure
        $stmt->execute();

        // Success message
        $message = "<p style='color:green;'>Customer added successfully!</p>";
    } catch (PDOException $e) {
        // Error message
        $message = "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Customer</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        h1 {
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
        .alert {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Add Customer</h1>

        <!-- Display success/error messages -->
        <?php
        if (isset($message) && $message != "") {
            echo "<div class='alert " . (strpos($message, 'Error') !== false ? 'alert-danger' : 'alert-success') . "'>$message</div>";
        }
        ?>

        <form action="add_customer.php" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address:</label>
                <textarea id="address" name="address" rows="3" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label for="contact_no" class="form-label">Contact No:</label>
                <input type="text" id="contact_no" name="contact_no" class="form-control" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Add Customer</button>
                <a href="manage_customer.php" class="btn btn-danger">Cancel</a> <!-- Cancel button -->
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
