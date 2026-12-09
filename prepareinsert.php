<?php
// product_prepared.php — secure version using a prepared statement
$conn = new mysqli('localhost', 'root', '', 'shop');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$stmt = $conn->prepare(
    "INSERT INTO products (product_name, price, quantity, description)
     VALUES (?, ?, ?, ?)"
);

// s = string, d = double, i = integer
$stmt->bind_param('sdis', $product_name, $price, $quantity, $description);

$product_name = $_POST['product_name'];
$price        = $_POST['price'];
$quantity     = $_POST['quantity'];
$description  = $_POST['description'];

if ($stmt->execute()) {
    echo 'INSERT executed. Product \'' . $product_name . "' saved with ID " . $conn->insert_id . '.';
} else {
    echo 'Execute failed: ' . $stmt->error;
}

$stmt->close();
$conn->close();
?>