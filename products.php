<?php
// delete_bulk.php — several products in one statement
require 'dbdel.php';

$ids = [3, 8, 11];
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$types = str_repeat('i', count($ids));

$stmt = $conn->prepare("DELETE FROM products WHERE id IN ($placeholders)");
$stmt->bind_param($types, ...$ids);
$stmt->execute();

echo "Deleted rows: " . $stmt->affected_rows;

$stmt->close();
$conn->close();
?>