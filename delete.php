<?php
include ("db_connection.php");

$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $id);

$id = 5;
$stmt->execute();

echo $stmt->affected_rows . " row(s) deleted";

$stmt->close();
$conn->close();
?>