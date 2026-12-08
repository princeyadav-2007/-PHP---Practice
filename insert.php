<?php
include ("db_connection.php");

// The ? marks are placeholders. Data will be bound separately.
$stmt = $conn->prepare("INSERT INTO students (first_name, last_name, email) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $first, $last, $email);

$first = 'Anna';
$last  = 'Rodriguez';
$email = 'anna.r@example.com';
$stmt->execute();

$first = 'Ben';
$last  = 'Carter';
$email = 'ben.c@example.com';
$stmt->execute();

$first = 'Chloe';
$last  = 'Dubois';
$email = 'chloe.d@example.com';
$stmt->execute();

echo $stmt->affected_rows . " records inserted successfully";
$stmt->close();
$conn->close();
?>