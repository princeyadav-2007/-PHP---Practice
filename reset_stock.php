<?php
require_once 'db.php';

// Seed row #1 has quantity = 5
$mysqli->query("UPDATE products SET quantity = 3 WHERE id = 1");
printf("Run 1 — rows changed: %d\n", $mysqli->affected_rows);

$mysqli->query("UPDATE products SET quantity = 4 WHERE id = 1");
printf("Run 2 — rows changed: %d\n", $mysqli->affected_rows);