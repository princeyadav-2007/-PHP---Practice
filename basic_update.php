<?php
require_once 'db.php';

// Current value: quantity = 20 for product #2
$mysqli->query("UPDATE products SET quantity = 18 WHERE id = 2");

printf("Rows changed: %d\n", $mysqli->affected_rows);
?>