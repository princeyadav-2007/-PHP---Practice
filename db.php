<?php
// db.php — reusable MySQLi connection for every script in this lesson
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$mysqli = new mysqli('localhost', 'root', '', 'shop_db',3307);
$mysqli->set_charset('utf8mb4');