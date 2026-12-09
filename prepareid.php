<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = mysqli_connect('localhost', 'root', '', 'training_db',3307);
echo "Connected to " . mysqli_get_server_info($conn) . "\n";

$stmt = $conn->prepare("INSERT INTO users (username, email, age) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $username, $email, $age);

$username = 'alice_w';
$email    = 'alice@example.com';
$age      = 24;
$stmt->execute();

echo "New user ID: " . $conn->insert_id . "\n";
?>