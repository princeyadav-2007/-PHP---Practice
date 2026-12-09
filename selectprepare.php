<?php
require 'version.php';

$stmt = $conn->prepare(
    "SELECT id, username, email
       FROM users
      WHERE age > ?
      ORDER BY age"
);
$stmt->bind_param("i", $minAge);

$minAge = 10;

$stmt->execute();

$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    echo $row['id'] . " | " . $row['username'] . " | " . $row['email'] . "<hr>";
}
$stmt->close();
?>