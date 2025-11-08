<?php
include "db.php"; // Assuming this file establishes the DB connection

$successMsg = '';
$errorMsg = '';

if (isset($_POST['submit'])) {

    // Retrieve and trim POST data
    $name = trim($_POST['name'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $cpassword = trim($_POST['cpassword'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validation
    if (empty($name) || empty($contact_no) || empty($username) || empty($password) || empty($email) || empty($address)) {
        $errorMsg = 'All fields are required.';
    } elseif ($password !== $cpassword) {
        $errorMsg = 'Passwords do not match.';
    } else {
        try {
            // Prepared statement to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO customers (name, contact_no, username, password, address, email) VALUES (:name, :contact_no, :username, :password, :address, :email)");
            $stmt->execute([
                ':name' => $name,
                ':contact_no' => $contact_no,
                ':username' => $username,
                ':password' => $password,
                ':address' => $address,
                ':email' => $email,
            ]);

            $successMsg = 'Registration successful!';
        } catch (PDOException $e) {
            $errorMsg = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #73D1DF;
        }
        .form-container {
            max-width: 500px;
            margin: 0 auto;
            background-color: #FEF5C0;
            border-radius: 20px;
            padding: 20px;
        }
        .navbar {
            width: 100%;
            height: 70px;
            background-color: #FEF5C0;
        }
        .login a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <nav class="navbar"></nav>

    <div class="w-100 d-flex justify-content-center align-items-center mt-5">
        <img src="images/LOGO.png" alt="">
    </div>

    <div class="container mt-5 form-container mb-5">
        <h2 class="text-center mb-4">Register</h2>

        <!-- Message Section -->
        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success" role="alert">
                <?php echo $successMsg; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $errorMsg; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="contact_no" class="form-label">Contact No</label>
                <input type="text" class="form-control" id="contact_no" name="contact_no" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="cpassword" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="cpassword" name="cpassword" required>
            </div>
            <div class="login d-flex flex-column justify-content-center align-items-center">
                <button type="submit" name="submit" class="btn btn-primary w-50">Register</button>
                <a href="login.php" class="mt-2">Log In</a>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
