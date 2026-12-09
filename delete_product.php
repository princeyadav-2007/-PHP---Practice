<?php
// delete_product.php?id=14 — called from the admin product list
require 'dbdel.php';

if (!isset($_GET['id'])) {
    die("Missing product id.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    header("Location: products.php?message=deleted");
    exit;
} else {
    echo "No product found with id " . $id;
}

$stmt->close();
$conn->close();
?>