<?php
include("db_connection.php");
$smtp = $conn->prepare("DELETE FROM students WHERE id=?");
$smtp->bind_param("i", $id);

$id=8;
$smtp->execute();
echo $smtp->affected_rows . " row(s) deleted";
$smtp->close();
$conn->close();

