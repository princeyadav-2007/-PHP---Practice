<?php
require_once 'db.php';

// The SET clause accepts a per-row arithmetic expression
$mysqli->query("UPDATE products SET price = price * 2.10");
printf("First run  — rows changed: %d\n", $mysqli->affected_rows);

echo"<br>";

$mysqli->query("UPDATE products SET price = price * 1.10");
printf("Second run — rows changed: %d\n", $mysqli->affected_rows);