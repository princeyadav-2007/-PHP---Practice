<?php
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$perPage = 5;
$offset  = ($page - 1) * $perPage;

echo "Will display page $page with offset $offset<br>";

$mysqli = new mysqli('localhost', 'root', '', 'training_db',3307);

$perPage = 5;
$page    = 1;
$offset  = ($page - 1) * $perPage;

$totalResult = $mysqli->query('SELECT COUNT(*) AS total FROM products');
$totalRows   = $totalResult->fetch_assoc()['total'];
$totalPages  = (int)ceil($totalRows / $perPage);

echo "Total rows: $totalRows<br>";
echo "Total pages at $perPage per page: $totalPages<br>";

$stmt = $mysqli->prepare('SELECT id, name, price FROM products ORDER BY id LIMIT ? OFFSET ?');
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo "Rows on this page: " . count($rows);
?>