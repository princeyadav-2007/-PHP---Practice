<?php
$conn = new mysqli('localhost', 'root', '', 'php_course', 3307);

$stmt = $conn->prepare("UPDATE students SET first_name = ? WHERE email = ?");
$stmt->bind_param("ss", $first, $new_email);

$new_email = 'anna.rodriguez@example.com';
$first     = 'PRINCE';


$stmt->execute();
echo $stmt->affected_rows . " row(s) updated";

$stmt->close();
$conn->close();
?>