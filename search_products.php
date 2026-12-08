<?php
$conn = new mysqli('localhost', 'root', '', 'Market',3307);

$search = "b"; // typically from a URL parameter: $_GET['q']

$stmt = $conn->prepare('SELECT product_name, category, price
                        FROM products
                        WHERE product_name LIKE ? OR category LIKE ?
                        ORDER BY price DESC
                        LIMIT 5');
$likeTerm = '%' . $search . '%';
$stmt->bind_param('ss', $likeTerm, $likeTerm);
$stmt->execute();

$result = $stmt->get_result();

echo '<ul>';
while ($row = $result->fetch_assoc()) {
    echo '<li>' . htmlspecialchars($row['product_name'])
       . ' (' . htmlspecialchars($row['category']) . ') — $'
       . number_format($row['price'], 2) . '</li>';
}
echo '</ul>';

$stmt->close();
$conn->close();
?>