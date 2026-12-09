<?php
include ("db_connection.php");
if ($conn->connect_error) die('Connection failed: ' . $conn->connect_error);

function insertStudent($conn, $first, $last, $email) {
    $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $first, $last, $email);
    $stmt->execute();
    $newId = $stmt->insert_id;
    $stmt->close();
    return $newId;
}

$id1 = insertStudent($conn, 'Carla', 'Mendez', 'carla.m@example.com');
$id2 = insertStudent($conn, 'David', 'Kim', 'david.k@example.com');
$id3 = insertStudent($conn, 'Elena', 'Perez', 'elena.p@example.com');

echo "New IDs: $id1, $id2, $id3";
$conn->close();
?>