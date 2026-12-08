<?php
require 'version.php';   // $conn is ready here

$stmt = $conn->prepare(
    "INSERT INTO users (username, age, email) VALUES (?, ?, ?)"
);
$stmt->bind_param("sis", $username, $age , $email);

$username = 'jdoe';
$email    = 'jdoe@example.com';
$age    = 1282;
$stmt->execute();

echo "Insert successful. New ID: " . $conn->insert_id;
$stmt->close();
?>