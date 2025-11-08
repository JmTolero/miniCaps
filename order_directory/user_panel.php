<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php"); // Redirect to login if session is not active
    exit();
}

$customer_id = $_SESSION['customer_id'];
$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css_file/user_panel.css">
    
    <title>User Dashboard</title>
</head>
<body>

    <nav class="navbar">
        <img src="images/LOGO.png" alt="">
        <a href="logout.php"><button>Logout</button></a>
    </nav>

    <div class="sect">
        <div>
            <img src="images/user.png" alt="">
        </div>

        <div class="usercard">
            <div class="welcome">
                <h1>Welcome, <?= htmlspecialchars($name); ?>! Ready for your Sweet treat?</h1>
                <p>Your ID: <?= htmlspecialchars($customer_id); ?></p>
            </div>
            

            <!-- Example button -->
             <div class="card-userpick">

             <a href="selecting.php">
             <div class="pick">
                <img src="images/ordernow.png" alt="">
                <a href="selecting.php"><button>Order now</button></a>
             </div>
             </a>

             <a href="my_order.php">
                <div  class="pick">
                <img src="images/myorder.png" alt="">
                <a href="my_order.php"><button>View My Orders</button></a>
                </div>
             </a>
            
            <a href="my_profile.php">
                <div  class="pick">
                        <img src="images/profile.png" alt="">
                    <a href="my_profile.php"><button>My Profile</button></a>
                    </div>
            </a>    
                

             </div>
            
        </div>
        
    </div>

</body>

</html>
