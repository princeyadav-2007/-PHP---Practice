<?php
require_once 'db.php';

$stmt = $mysqli->prepare(
    "UPDATE products SET product_name = ?, price = ?, quantity = ? WHERE id = ?"
);
$stmt->bind_param('sdii', $name, $price, $qty, $id);

// These variables would normally arrive from $_POST, an API payload, or a CSV file
$name  = 'Wireless Mouse Pro';
$price = 59.99;
$qty   = 12;
$id    = 2;

$stmt->execute();

printf("Rows updated: %d\n", $stmt->affected_rows);