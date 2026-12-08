<?php
$conn = new mysqli('localhost', 'root', '', 'market',3307);

$productId = 2; // in a real app this comes from user input

$stmt = $conn->prepare('SELECT product_name, price, stock_quantity
                        FROM products WHERE id = ?');
$stmt->bind_param('i', $productId);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo $row['product_name'] . ' costs $' . number_format($row['price'], 2);
} else {
    echo 'No product found with ID ' . $productId;
}

$stmt->close();
$conn->close();
?>