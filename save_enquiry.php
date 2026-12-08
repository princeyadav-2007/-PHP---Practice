<?php

require 'webconnection.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$sql = "INSERT INTO enquiries
        (name, email, phone, subject, message)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssss",
    $name,
    $email,
    $phone,
    $subject,
    $message
);

if ($stmt->execute()) {

    echo "Enquiry submitted successfully!";

} else {

    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>