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
  $query = "SELECT * FROM customers WHERE customer_id = :customer_id";
  $stmt = $conn->prepare($query);

  // Use bindParam or bindValue with PDO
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
  <title>My Profile</title>
  <style>
    body {
      background-color: #73D1DF; /* Background color */
      color: #055C74; /* Text color */
      font-family: Arial, sans-serif;
    }

    table {
      width: 100%;
      max-width: 600px;
      margin: 20px auto;
      border-collapse: collapse;
      background-color: #FEF5C0; /* Edit order box background */
      padding: 15px;
      border-radius: 8px;
    }

    th, td {
      padding: 8px 12px;
      text-align: left;
    }

    th {
      font-weight: bold;
    }

    button {
      background-color: #055C74;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #035A5D;
    }

    a {
      text-decoration: none;
    }
    .div1{
      display:flex;
      justify-content:center;
      align-items: center;
    }

  </style>
</head>
<body>

<nav class="navbar">
    <img src="images/LOGO.png" alt="">
</nav>

  <div class="div1">
    <h1 class="text-center">My Profile</h1>
  </div>
  
  <table>
    <tr>
      <th>Name:</th>
      <td><?php echo htmlspecialchars($customer['name']); ?></td>
    </tr>
    <tr>
      <th>Username:</th>
      <td><?php echo htmlspecialchars($customer['username']); ?></td>
    </tr>
    <tr>
      <th>Email:</th>
      <td><?php echo htmlspecialchars($customer['email']); ?></td>
    </tr>
    <tr>
      <th>Address:</th>
      <td><?php echo htmlspecialchars($customer['address']); ?></td>
    </tr>
    <tr>
      <th>Contact Number:</th>
      <td><?php echo htmlspecialchars($customer['contact_no']); ?></td>
    </tr>
    <tr>
      <th>Date Registered:</th>
      <td><?php echo htmlspecialchars($customer['date_registered']); ?></td>
    </tr>
  </table>

  <!-- Button to redirect to edit profile page -->
  <div style="text-align: center;">
    <a href="edit_profile.php">
      <button>Edit Profile</button>
    </a>

    <a href="user_panel.php">
      <button>Home</button>
    </a>
  </div>
</body>
</html>
