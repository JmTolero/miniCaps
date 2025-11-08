<?php
include "db.php"; // Include the database connection

session_start(); // Start the session to manage login state

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Input validation
    if (empty($username) || empty($password)) {
        $error = "Both username and password are required.";
    } else {
        try {
            // Admin hardcoded credentials check
            if ($username === 'admin' && $password === 'admin123') {
                // Set session variables for the admin
                $_SESSION['customer_id'] = 0; // Special ID for admin
                $_SESSION['username'] = 'admin';
                $_SESSION['name'] = 'Admin';

                // Redirect to the admin panel
                header("Location: admin_panel.php");
                exit();
            } else {
                // Prepare a SQL statement to fetch customer data
                $stmt = $conn->prepare("SELECT * FROM customers WHERE username = :username");
                $stmt->execute([':username' => $username]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                // Validate customer credentials
                if ($user && $password === $user['password']) { // Plain text check, hash if needed
                    // Set session variables for the customer
                    $_SESSION['customer_id'] = $user['customer_id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['name'] = $user['name'];

                    // Redirect to the user panel
                    header("Location: user_panel.php");
                    exit();
                } else {
                    $error = "Invalid username or password.";
                }
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

if (!empty($error)) {
    $error = "<p style='color: red;'>$error</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css_file/login.css">
    <title>Login</title>
</head>
<body>

<nav class="navbar">
    <img src="images/LOGO.png" alt="">
</nav>

<div class="con container d-flex align-items-center">
    <div class="container d-flex justify-content-center align-items-center flex-column">
        <img src="images/logo.png" alt="" class="logo">
        <h3 class="descrip">ENJOY LIFE IT'S DELICIOUS</h3>
        <p class="descrip2">H  A  V  E     S O  M E    I C E   C R E A M !</p>
    </div>
    <div class="container">
    <div class="left-section d-flex flex-column justify-content-center align-items-center">
        <form action="" method="POST" class="logForm p-4">
            <h1 class="wel text-center">Welcome</h1>

            <!-- Display error message inside the Welcome login box -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center"><?= $error; ?></div>
            <?php endif; ?>

            <label for="username" class="form-label">Username</label><br>
            <input type="text" placeholder="Enter username" name="username" id="username" class="form-control" required><br>

            <label for="password" class="form-label">Password</label><br>
            <input type="password" placeholder="Enter password" name="password" id="password" class="form-control" required><br>

            <div class="d-flex justify-content-center flex-column mx-5">
                <input type="submit" name="login" value="Login" class="btn btn-success justify-content-center d-flex">
                <a href="register.php" class="text-center mt-3 noAcc">No Account? Register</a>
            </div>
        </form>
    </div>
</div>

    </div>
</div>  

</body>
<!-- Latest compiled JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.pushState(null, null, location.href);
    };
</script>

</html>
