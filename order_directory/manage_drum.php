<?php
  require "db.php";

  session_start();

if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
  header("Location: login.php"); // Redirect to login page if not an admin
  exit();
}

  try {
    // Prepare and execute the stored procedure to view flavors
    $stmt = $conn->prepare('CALL view_drums');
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
  <link rel="stylesheet" href="css_file/manage_drum.css">
  <title>Manage Drum</title>
</head>
<body>
  <nav class="navbar">
      <img src="images/LOGO.png" alt="Logo">
      <a href="admin_panel.php"><img src="images/homeButton.png" alt="Home Button" class="hb"></a>
  </nav>

 

  <div class="container mt-5">
  <div class="m d-flex justify-content-center align-items-center">
      <img src="images/manage_order.png" alt="" class="m-drum">
      <h2>Manage Drum</h2>
    </div>
    <!-- Add Drum Button -->
    <a href="add_drum.php" class="btn btn-success mb-3">Add New Drum</a>
    
    <!-- Table Section -->
    <div class="table-responsive">
      <table class="table table-hover text-center">
          <thead class="table-dark">
            <tr>
              <th>Drum ID</th>
              <th>Drum Size</th>
              <th>Price</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Fetch rows from the executed statement and display the drum data
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['drum_id']); ?></td>
                  <td><?php echo htmlspecialchars($row['size']); ?></td>
                  <td><?php echo htmlspecialchars($row['price']); ?></td>
                  <td>
                    <a href="edit_drum.php?id=<?php echo $row['drum_id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="delete_drum.php?id=<?php echo $row['drum_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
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
