<?php
require 'dbdel.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$check = $conn->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
$check->bind_param("i", $id);
$check->execute();
$check->bind_result($order_count);
$check->fetch();
$check->close();

if ($order_count > 0) {
    echo "Refusing delete: product #$id is referenced in $order_count order item(s).";
} else {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo $stmt->affected_rows > 0
        ? "Product #$id deleted successfully."
        : "No product found with id $id.";
    $stmt->close();
}

$conn->close();
?>