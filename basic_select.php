<?php
// 1. Connect to the database
$conn = new mysqli('localhost', 'root', '', 'Market',3307);

// 2. Check the connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// 3. Run a SELECT query
$result = $conn->query('SELECT id, product_name, price, stock_quantity FROM products');

// 4. Loop through the returned rows
while ($row = $result->fetch_assoc()) {
    echo $row['id'] . ' | ' . $row['product_name']
       . ' | $' . number_format($row['price'], 3)
       . ' | ' . $row['stock_quantity'] . "\n"."<br>";
}

// 5. Close the connection
$conn->close();
?>