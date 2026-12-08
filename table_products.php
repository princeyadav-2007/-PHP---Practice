<?php
$conn = new mysqli('localhost', 'root', '', 'Market',3307);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$result = $conn->query('SELECT id, product_name, category, price, stock_quantity
                        FROM products
                        ORDER BY price DESC');

echo '<table border="1" col="6"  cellpadding=6px>';
echo '<tr>';
echo '<th>ID</th>';
echo '<th>Product</th>';
echo '<th>Category</th>';
echo '<th>Price</th>';
echo '<th>Stock</th>';
echo '</tr>';

while ($row = $result->fetch_assoc()) {
    echo '<tr>';
    echo '<td>' . $row['id'] . '</td>';
    echo '<td>' . htmlspecialchars($row['product_name']) . '</td>';
    echo '<td>' . htmlspecialchars($row['category']) . '</td>';
    echo '<td>$' . number_format($row['price'], 2) . '</td>';
    echo '<td>' . $row['stock_quantity'] . '</td>';
    echo '</tr>';
}

echo '</table>';

$conn->close();
?>