<?php

require "db.php";

session_start();

if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
  header("Location: login.php"); // Redirect to login page if not an admin
  exit();
}

$cust_stmt = $conn->prepare("SELECT 
    COUNT(customer_id) AS total_customer
    FROM customers");
    $cust_stmt->execute();
    $cust = $cust_stmt->fetch(PDO::FETCH_ASSOC);
    $totalCust  = $cust['total_customer'] ?? 0;

function nameExists($name) {
    global $conn;
    $stmt = $conn->prepare("SELECT COUNT(*) FROM customers WHERE name = :name");
    $stmt->bindParam(':name', $name);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['COUNT(*)'] > 0;  // Returns true if name exists
}

try {
    // Check if a customer name is provided (for example, through a form submission)
    $message = '';  // Initialize message variable

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['name'])) {
            $customer_name = $_POST['name'];  // Get the customer name to check
            
            if (nameExists($customer_name)) {
                $message = "<div class='alert alert-warning'>The customer name '$customer_name' already exists!</div>";
            } else {
                // Insert new customer (this part will be shown in your actual insertion code)
                // $stmt = $conn->prepare("INSERT INTO customers (name, username, password, email, address, contact_no, date_registered) 
                //                         VALUES (:name, :username, :password, :email, :address, :contact_no, :date_registered)");
                // $stmt->bindParam(':name', $customer_name); // And the rest of your bindings here.
                // $stmt->execute();

                $message = "<div class='alert alert-success'>The customer name '$customer_name' is available!</div>";
            }
        }
    }

    // Prepare and execute the stored proced ure to view customers
    $stmt = $conn->prepare('CALL view_customers');
    $stmt->execute();




} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit(); // Stop script execution if there's an error
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css_file/manage_customer.css">
</head>
<body>

<nav class="navbar">
      <img src="images/LOGO.png" alt="Logo">
      <a href="admin_panel.php"><img src="images/homeButton.png" alt="Home Button" class="hb"></a>
  </nav>

<div class="container mt-5">

    <div class="m d-flex just ify-content-center align-items-center">
      <img src="images/manage_order.png" alt="" class="m-customer">
      <h2>Manage Customer</h2>
    </div>

    <div class="addCust btn btn-warning">
        <a href="add_customer.php"><button class="btn btn-warning ">Add Customer</button></a>
      </div>

      <div class="total_cust">
        <p>Total Customer: <span class="custNum"><?php echo $totalCust?></span></p>
      </div>
<div class="container d-flex justify-content-center align-items-center">
<table class="table table-hover text-center mt-5">
  <thead class=" table table-dark">
    <tr>
      <th class="">Customer ID</th>
      <th class="">Name</th>
      <th class="">Contact #</th>
      <th class="">Email</th>
      <th class="">Address</th>
      <th class="">Date Registered</th>
      <th class="">Action</th>
    </tr>
  </thead>
  <tbody>
 
    <?php
    // Fetch rows from the executed statement and display the customer data
    $hasRow = false;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $hasRow = true;
        ?>
        <tr>
          <td><?php echo htmlspecialchars($row['customer_id']); ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['contact_no']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
          <td><?php echo htmlspecialchars($row['address']); ?></td>
          <td><?php echo htmlspecialchars($row['date_registered']); ?></td>
          <td>
            <a href="edit_customer.php?id=<?php echo $row['customer_id']; ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="delete_customer.php?id=<?php echo $row['customer_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
        <?php
        }
        if (!$hasRow){
          echo "<tr><td colspan = '7'>No records </td></tr>";
        }
        ?>

        
        
  </tbody>
</table>
</div>

 




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
