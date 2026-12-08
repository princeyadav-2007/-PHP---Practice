<?php
require_once('db.php');
$mysqli -> query("UPDATE products SET product_name ='keyboard' WHERE id=2");
printf("Row changed  %d\n", $mysqli->affected_rows);