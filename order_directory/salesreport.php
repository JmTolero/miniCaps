<?php
// Include the PDO database connection file
require "db.php";

// Fetch the sales report (order history) from the orders table
try {
    // Updated query to include payment method
    $query = "SELECT o.order_id, c.name AS customer_name, f.flavor_name AS flavor_name, d.size AS drum_size, 
    o.quantity, o.total_price, o.deliver_schedule, o.delivery_place, o.status, o.payment_method
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    JOIN flavors f ON o.flavor_id = f.flavor_id
    JOIN drums d ON o.drum_id = d.drum_id
    ORDER BY o.deliver_schedule DESC"; // Sort by delivery date (optional)

    $stmt = $conn->prepare($query);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($orders) {
        // Display the report (this can be formatted as a table or exported as a file)
        echo "<h1>Sales Report / Order History</h1>";
        echo "<table border='1'>";
        echo "<tr><th>Order ID</th><th>Customer Name</th><th>Flavor</th><th>Drum Size</th><th>Quantity</th><th>Total Price</th><th>Delivery Schedule</th><th>Delivery Place</th><th>Status</th><th>Payment Method</th></tr>";
        
        foreach ($orders as $order) {
            echo "<tr>
                    <td>{$order['order_id']}</td>
                    <td>{$order['customer_name']}</td>
                    <td>{$order['flavor_name']}</td>
                    <td>{$order['drum_size']}</td>
                    <td>{$order['quantity']}</td>
                    <td>{$order['total_price']}</td>
                    <td>{$order['deliver_schedule']}</td>
                    <td>{$order['delivery_place']}</td>
                    <td>{$order['status']}</td>
                    <td>{$order['payment_method']}</td> <!-- Added payment method column -->
                  </tr>";
        }
        
        echo "</table>";
    } else {
        echo "No orders found.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
