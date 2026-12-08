<?php
// delete_prepared.php — safe parameterized delete
require 'dbdel.php';

$product_id = 2;

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();

echo "Rows affected: " . $stmt->affected_rows;

$stmt->close();
$conn->close();
?>