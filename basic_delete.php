<?php
// delete_one.php — hardcoded id for learning only
require 'dbdel.php';

$sql = "DELETE FROM products WHERE id = 3";

if ($conn->query($sql) === TRUE) {
    echo "Product deleted successfully.";
} else {
    echo "Error deleting product: " . $conn->error;
}

$conn->close();
?>