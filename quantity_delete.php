<?php
require 'dbdel.php';

$stmt = $conn->prepare(
    "DELETE FROM products
     WHERE quantity_in_stock = 0
       AND added_at < DATE_SUB(NOW(), INTERVAL 30 DAY)"
);
$stmt->execute();

echo "Deleted " . $stmt->affected_rows . " stale products.";

$stmt->close();
$conn->close();
?>