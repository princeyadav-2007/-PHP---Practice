<?php
$conn = new mysqli('localhost', 'root', '', 'market',3307);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$perPage = 3;
$offset = ($page - 1) * $perPage;

// Total count for pagination math
$countResult = $conn->query('SELECT COUNT(*) AS total FROM products');
$total = $countResult->fetch_assoc()['total'];
$totalPages = (int)ceil($total / $perPage);

// Page slice with a prepared statement
$stmt = $conn->prepare('SELECT product_name, price, stock_quantity
                        FROM products
                        ORDER BY id
                        LIMIT ? OFFSET ?');
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$result = $stmt->get_result();

echo '<ul>';
while ($row = $result->fetch_assoc()) {
    echo '<li>' . htmlspecialchars($row['product_name'])
       . ' — $' . number_format($row['price'], 2)
       . ' (stock: ' . $row['stock_quantity'] . ')</li>';
}
echo '</ul>';

echo '<p>Page ' . $page . ' of ' . $totalPages
   . ' | Total products: ' . $total . '</p>';

for ($p = 1; $p <= $totalPages; $p++) {
    echo '<a href="?page=' . $p . '">' . $p . '</a> ';
}

$stmt->close();
$conn->close();
?>