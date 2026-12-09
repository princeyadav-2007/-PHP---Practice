<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('This script only accepts POST requests.');
}

$id    = (int)($_POST['id'] ?? 0);
$name  = trim($_POST['product_name'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$qty   = (int)($_POST['quantity'] ?? 0);

// Posted data in this example: id=2, product_name=Wireless Mouse Pro, price=59.99, quantity=10
$stmt = $mysqli->prepare(
    "UPDATE products SET product_name = ?, price = ?, quantity = ? WHERE id = ?"
);
$stmt->bind_param('sdii', $name, $price, $qty, $id);
$stmt->execute();

printf("Product #%d updated. Rows affected: %d\n", $id, $stmt->affected_rows);