<?php
// Include the PDO database connection file
require "db.php";

session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php"); 
    exit();
}

// Fetch flavors and drum sizes from the database
$query_flavors = "SELECT * FROM flavors";
$stmt_flavors = $conn->query($query_flavors);

$query_drums = "SELECT * FROM drums";
$stmt_drums = $conn->query($query_drums);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css_file/selecting.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <title>Select Flavor and Drum Size</title>
  <style>
    body {
      background-color: #73D1DF; 
      color: #055C74; 
    }
    .container {
      background-color: #FEF5C0; 
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      margin-top: 20px;
    }
  </style>
  <script>
    function showDrumSelection() {
      var flavor = document.getElementById("flavor").value;
      var drumSelect = document.getElementById("drum");
      if (flavor !== "select") {
        drumSelect.style.display = "block";
      } else {
        drumSelect.style.display = "none";
      }
    }
  </script>
</head>
<body>

<nav class="navbar">
    <img src="images/sundae.png" alt="" class="sundae">
    <img src="images/LOGO.png" alt="" class="logo ">
</nav>

<div class="container">
  <form action="order_form.php" method="GET">
    <div class="mb-3">
      <label for="flavor" class="form-label">Select Flavor</label>
      <select class="form-select" id="flavor" name="flavor" onchange="showDrumSelection()" required>
        <option value="select" selected>Select flavor</option>
        <?php
        while ($row = $stmt_flavors->fetch(PDO::FETCH_ASSOC)) {
          echo '<option value="' . $row['flavor_id'] . '">' . $row['flavor_name'] . '</option>';
        }
        ?>
      </select>
      <div class="flavor-container">
        <div class="flavor-box">
            <img src="images/choco.png" alt="choco" class="choco-pic">
            <p>Choco</p>
        </div>

        <div class="flavor-box">
            <img src="images/ube.png" alt="ube" class="choco-pic">
            <p>Ube</p>
        </div>

        <div class="flavor-box">
            <img src="images/mango.png" alt="choco" class="choco-pic">
            <p>Mango</p>
        </div>
        
      </div>
      <div class="line mt-4"></div>
    </div>

    <div class="mb-3" id="drum" style="display: none;">
      <label for="drum_size" class="form-label">Select Drum Size</label>
      <select class="form-select" name="size" required>
        <?php
        while ($row = $stmt_drums->fetch(PDO::FETCH_ASSOC)) { 
          echo '<option value="' . $row['drum_id'] . '">' . $row['size'] . '</option>';
        }
        ?>
      </select>
      <div class="flavor-container">
        <div class="drum-box">
            <img src="images/smalldrum.png" alt="choco" class="choco-pic">
            <p>Small Drum(3 gal.)</p>
            <p class="pricedrum">₱2000</p>
        </div>

        <div class="drum-box">
            <img src="images/mediumdrum.png" alt="ube" class="choco-pic">
            <p>Medium Drum(5 gal.)</p>
            <p class="pricedrum">₱2500</p>
        </div>

        <div class="drum-box">
            <img src="images/largedrum.png" alt="choco" class="choco-pic">
            <p>Large Drum(8 gal.)</p>
            <p class="pricedrum">₱3000</p>
        </div>
      </div>

    </div>
    <span class="hoi">
    <button type="submit" class="btn btn-primary">Next</button>
    </form>
  <a href="user_panel.php"><button class="btn btn-primary">Back</button></a>
  </span>
</div>
</body>
</html>
