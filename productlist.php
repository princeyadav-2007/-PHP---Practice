<?php
$conn = new mysqli('localhost', 'root', '', 'shop',);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$result = $conn->query('SELECT product_name, price FROM products');

echo '<ul>';
while ($row = $result->fetch_assoc()) {
    echo '<li>' . htmlspecialchars($row['product_name'])
       . ' — $' . number_format($row['price'], 2) . '</li>';
}
echo '</ul>';

$conn->close();
?>