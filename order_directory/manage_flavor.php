<?php
  include "db.php";

  session_start();

if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
  header("Location: login.php"); // Redirect to login page if not an admin
  exit();
}

  try {
    // Prepare and execute the stored procedure to view flavors
    $stmt = $conn->prepare('CALL view_flavors');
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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css_file/manage_flavor.css">
  <title>Manage Flavor</title>
</head>
<body>

<nav class="navbar">
    <img src="images/LOGO.png" alt="">
    <a href="admin_panel.php"><img src="images/homeButton.png" alt="" class="hb"></a>
</nav>


<div class="container mt-5">
  
  <div class="m d-flex justify-content-center align-items-center">
      <img src="images/manage_order.png" alt="" class="m-flavor">
      <h2>Manage Flavor</h2>
    </div>
  <!-- Add Flavor Button -->
  <a href="add_flavor.php" class="btn btn-success mb-3">Add New Flavor</a>
<div class="container d-flex justify-content-center align-items-center">
  <table class="table table-hover text-center">
      <thead class="table table-dark">
        <tr>
          <th class="head">Flavor ID</th>
          <th class="head">Flavor Name</th>
          <th class="head">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        // Fetch rows from the executed statement and display the flavor data
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <tr>
              <td><?php echo htmlspecialchars($row['flavor_id']); ?></td>
              <td><?php echo htmlspecialchars($row['flavor_name']); ?></td>
              <td>
                <!-- Corrected the links to use flavor_id -->
                <a href="edit_flavor.php?id=<?php echo $row['flavor_id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="delete_flavor.php?id=<?php echo $row['flavor_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
              </td>
            </tr>
            <?php
        }
        ?>
      </tbody>
    </table>
</div>
  
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
