<?php

$conn = new mysqli('localhost', 'root', '', 'market', 3307);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$result = $conn->query(
    "SELECT product_name, price, stock_quantity
     FROM products
     ORDER BY stock_quantity ASC"
);

echo '<table border="1">';

echo '<tr>';
echo '<th>Product</th>';
echo '<th>Price</th>';
echo '<th>Stock</th>';
echo '</tr>';

while ($row = $result->fetch_assoc()) {

    if ($row['stock_quantity'] < 30) {
        $stockStyle = 'color: red; font-weight: bold;';
    } else {
        $stockStyle = 'color: black;';
    }

    echo '<tr>';

    echo '<td>' . htmlspecialchars($row['product_name']) . '</td>';

    echo '<td>$' . number_format($row['price'], 2) . '</td>';

    // IMPORTANT: style yahan apply ho raha hai
    echo '<td style="' . $stockStyle . '">'
       . $row['stock_quantity']
       . '</td>';

    echo '</tr>';
}

echo '</table>';

$conn->close();

?>