<?php
// Include the PDO database connection file
require "db.php";

session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php"); // Redirect to login if session is not active
    exit();
}


// Assuming $customer_id is already set from the session or user input
$customer_id = $_SESSION['customer_id']; 

try {
    // Prepare the SQL query to fetch email and contact number
    $stmt = $conn->prepare("SELECT email, contact_no FROM customers WHERE customer_id = :customer_id");
    $stmt->execute([':customer_id' => $customer_id]);

    // Fetch the result
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($customer) {
        $email = $customer['email'];
        $contact_no = $customer['contact_no'];

        // Display the fetched details
        // echo "Email: " . htmlspecialchars($email) . "<br>";
        // echo "Contact No: " . htmlspecialchars($contact_no) . "<br>";
    } else {
        echo "Customer not found.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$customer_id = $_SESSION['customer_id'];
$name = $_SESSION['name'];
// $email = $_SESSION['email']; // Ensure you set this in your login/session logic
// $contact = $_SESSION['contact']; // Ensure this is also stored during login/session

// Get flavor and drum size from GET request
$flavor_id = isset($_GET['flavor']) ? $_GET['flavor'] : null;
$drum_id = isset($_GET['size']) ? $_GET['size'] : null;

// Initialize flavor and drum variables
$flavor = null;
$drum = null;

// Check if valid flavor and drum are selected
if ($flavor_id && $drum_id) {
  // Fetch flavor name for confirmation
  $stmt_flavor = $conn->prepare("SELECT flavor_name FROM flavors WHERE flavor_id = :flavor_id");
  $stmt_flavor->execute([':flavor_id' => $flavor_id]);
  $flavor = $stmt_flavor->fetch(PDO::FETCH_ASSOC);

  // Fetch drum size and price for confirmation
  $stmt_drum = $conn->prepare("SELECT size, price FROM drums WHERE drum_id = :drum_id");
  $stmt_drum->execute([':drum_id' => $drum_id]);
  $drum = $stmt_drum->fetch(PDO::FETCH_ASSOC);


  // If no flavor or drum is found, redirect to the dashboard
  if (!$flavor || !$drum) {
    header("Location: user_panel.php");
    exit;
  }
} else {
  // Redirect to dashboard if no flavor or drum is selected
  header("Location: user_panel.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <title>Order Form</title>
  <style>
    body {
      background-color: #73D1DF; /* Body color */
      color: #055C74; /* Text color */
    }
    .container {
      background-color: #FEF5C0; /* Edit order box color */
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      margin-top: 20px;
    }
    .btn-primary {
      background-color: #055C74;
      border-color: #055C74;
    }
    .btn-primary:hover {
      background-color: #044c63;
      border-color: #044c63;
    }
    .back button{
      background-color: transparent;
      border:none;
      color:white;
      padding: 4px 0;
      height: 7px;
      width:70px;
  
    }
    .back{
      background-color: #055C74;
      width: 200px;
      padding:7px;
      height: auto;
      color:white;
      text-decoration: none;
    }
    .nah a {
      border-radius: 5px;
    }
    .qr{
      width: 400px;
      height: auto;
      background-color:#055C74;
      display:flex;
      justify-content:center;
      align-items:center;
      padding: 10px 0;
      border-radius: 10px;
    }
    .qr-gcash{
      width: 300px;
    }
  </style>
  <!-- <script>
    // Function to update the total amount based on quantity and drum price
  function updateTotalAmount() {
  let quantity = parseInt(document.getElementById('quantity').value) || 0;
  let price = parseFloat(document.getElementById('drum_price').value) || 0;
  let totalAmount = quantity * price;
  let taxPercent = 0.03;
  let tax_display = totalAmount * taxPercent;
  document.getElementById('total_amount').textContent = totalAmount.toFixed(2);
  document.querySelector('#tax_display').textContent = tax_display.toFixed(2);
  
}
  </script> -->
</head>
<body onload = "updateTotalAmount()">
  <div class="container">
    <h2 class="mt-5">Confirm Your Order</h2>
    <p>Flavor: <?php echo htmlspecialchars($flavor['flavor_name']); ?></p>
    <p>Drum Size: <?php echo htmlspecialchars($drum['size']); ?></p>
    <p class="text-danger">Drum Price: <?php echo htmlspecialchars($drum['price']); ?></p>
    <form action="save_order.php" method="POST">
      <!-- Hidden fields to pass the flavor and drum details -->
      <input type="hidden" name="flavor_id" value="<?php echo htmlspecialchars($flavor_id); ?>">
      <input type="hidden" name="drum_id" value="<?php echo htmlspecialchars($drum_id); ?>">

      <!-- Hidden input to store the drum price -->
      <input type="hidden" id="drum_price" value="<?php echo htmlspecialchars($drum['price']); ?>">

      <div class="mb-3">
        <label for="customer_name" class="form-label">Customer Name</label>
        <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?php echo htmlspecialchars($name); ?>" readonly>
      </div>

      <div class="mb-3">
        <label for="customer_email" class="form-label">Customer Email</label>
        <input type="email" class="form-control" id="customer_email" name="customer_email" value="<?php echo htmlspecialchars($customer['email']); ?>" readonly>
      </div>

      <div class="mb-3">
        <label for="customer_contact" class="form-label">Contact Number</label>
        <input type="text" class="form-control" id="customer_contact" name="customer_contact" value="<?php echo htmlspecialchars($customer['contact_no']); ?>" readonly>
      </div>

      <div class="mb-3">
        <label for="delivery_place" class="form-label">Delivery Place</label>
        <input type="text" class="form-control" id="delivery_place" name="delivery_place" required>
      </div>

      <div class="mb-3">
        <label for="delivery_schedule" class="form-label">Delivery Schedule</label>
        <input type="datetime-local" class="form-control" id="delivery_schedule" name="delivery_schedule" required>
      </div>

      <div class="mb-3">
        <label for="quantity" class="form-label">Quantity</label>
        <input type="number" class="form-control" id="quantity" name="quantity" required min="1" value="0" oninput="updateTotalAmount()">
      </div>

      <div class="mb-3">
        <label for="tax_display" class="form-label">Tax</label>
        <p id="tax_display">0.00</p> <!-- Display total amount here -->
      </div>
      
      <div class="mb-3">
        <label for="total_amount" class="form-label">Total Amount</label>
        <p id="total_amount">0.00</p> <!-- Display total amount here -->
      </div>

      <!-- Payment Method Selection -->
      <fieldset class="mb-3">
        <legend>Payment Method</legend>
        <div>
          <p>Note: This is not refundable.</p>
          <input type="radio" id="cash_on_delivery" name="payment_method" value="cash_on_delivery">
          <label for="cash_on_delivery">Cash on Delivery</label>
        </div>
        <div>
          <input type="radio" id="gcash" name="payment_method" value="gcash">
          <label for="gcash">Gcash</label>
        </div>

        <div id="gcash-details" style="display:none;">
          <label for="gcash_number" class="form-label">Gcash Number</label>
          <div class="qr"> 
            <img src="images/gcash.jpg" alt="" class="qr-gcash">
          </div>
        </div>

      </fieldset>
      <div class="nah">
        <button type="submit" class="btn btn-primary">Place Order</button>
        </form>
        <a href="selecting.php" class="back">Back</a>
      </div>
  </div>
</body>
<script>
  // Function to update the total amount based on quantity and drum price
  function updateTotalAmount() {
    var quantity = document.getElementById('quantity').value;
    var price = document.getElementById('drum_price').value;
    var subtotal = quantity * price;
    const taxPercent = 0.03;
    let tax = subtotal * taxPercent;
    let totalAmount = subtotal + tax;
    document.getElementById('total_amount').textContent = totalAmount.toFixed(2);  
    document.getElementById('tax_display').textContent = tax.toFixed(2);  
  }

  // Listen for changes in the payment method radio buttons
  document.addEventListener('DOMContentLoaded', function() {
    var paymentRadios = document.getElementsByName('payment_method');
    var gcashDiv = document.getElementById('gcash-details'); // Get the div to display for Gcash

    paymentRadios.forEach(function(radio) {
      radio.addEventListener('change', function() {
        if (document.getElementById('gcash').checked) {
          gcashDiv.style.display = 'block'; // Show the Gcash details div
        } else {
          gcashDiv.style.display = 'none'; // Hide the div if not Gcash
        }
      });
    });
  });
</script>

</html> 

