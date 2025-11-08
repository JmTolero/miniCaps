<?php
  require "db.php";

  // Start the session to track the logged-in user
  session_start();

  // Check if the user is logged in, if not redirect to the login page
  if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
  }

  // Fetch the user profile data from the database
  $customer_id = $_SESSION['customer_id'];

  // Handle the form submission when the user updates their profile
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $contact_no = $_POST['contact_no'];
    $password = $_POST['password'];

    // Prepare the update query
    $query = "UPDATE customers SET name = :name, username = :username, email = :email, address = :address, contact_no = :contact_no, password = :password WHERE customer_id = :customer_id";
    $stmt = $conn->prepare($query);

    // Bind the parameters to the query
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':contact_no', $contact_no);
    $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
    $stmt->bindParam(':password', $password);

    // Execute the query and check if the update was successful
    if ($stmt->execute()) {
      header("Location: my_profile.php"); // Redirect back to my_profile.php
      exit();
    } else {
      echo "Error updating profile!";
    }

    // Close the statement
    $stmt = null;
  }

  // Fetch the current profile data for pre-filling the form
  $query = "SELECT * FROM customers WHERE customer_id = :customer_id";
  $stmt = $conn->prepare($query);
  $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
  $stmt->execute();
  $customer = $stmt->fetch(PDO::FETCH_ASSOC);

  // Check if the user exists
  if (!$customer) {
    echo "No profile found!";
    exit();
  }

  // Close the connection
  $stmt = null;
  $conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile</title>
  <style>
    body {
      background-color: #73D1DF; /* Background color */
      color: #055C74; /* Text color */
      font-family: Arial, sans-serif;
      margin: 0;
    }

    h1 {
      text-align: center;
    }

    form {
      background-color: #FEF5C0; /* Edit order box background */
      max-width: 600px;
      margin: 0 auto;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    label {
      font-size: 16px;
      margin-bottom: 8px;
      display: block;
    }

    input {
      width: 100%;
      padding: 8px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    button {
      background-color: #055C74;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      width: 100%;
    }

    button:hover {
      background-color: #035A5D;
    }

    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 75px;
      background-color: #FEF5C0;
      padding: 0 5%;
    }


    .navbar img {
      height: 50px;
      width: auto;
    }
  </style>
</head>
<body>
<nav class="navbar">
        <img src="images/LOGO.png" alt="">
        <a href="logout.php"><button>Logout</button></a>
    </nav>
  <h1>Edit Profile</h1>
  <form action="edit_profile.php" method="POST">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required><br><br>

    <label for="username">Username:</label>
    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($customer['username']); ?>" required><br><br>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required><br><br>

    <label for="address">Address:</label>
    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($customer['address']); ?>" required><br><br>

    <label for="contact_no">Contact Number:</label>
    <input type="text" id="contact_no" name="contact_no" value="<?php echo htmlspecialchars($customer['contact_no']); ?>" required><br><br>

    <label for="contact_no">Password:</label>
    <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($customer['password']); ?>" required>

    <button type="submit">Update Profile</button>
  </form>
</body>
</html>
