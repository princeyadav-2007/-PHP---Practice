<?php
include ("db_connection.php");

if ($conn->connect_error) die('Connection failed: ' . $conn->connect_error);

$search = $_GET['search'] ?? 'p';

// The wildcard must be part of the bound VALUE, never the SQL skeleton.
$stmt = $conn->prepare("SELECT id, first_name, last_name, email FROM students WHERE last_name LIKE ? ORDER BY last_name");

$like = "%" . $search . "%";
$stmt->bind_param("s", $like);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "No students found matching '<strong>" . htmlspecialchars($search) . "</strong>'.";
} else {
    while ($row = $result->fetch_assoc()) {
        echo $row['id'] . " | " . $row['first_name'] . " " . $row['last_name'] . " | " . $row['email'] . "<br> <hr>";
    }
}

$stmt->close();
$conn->close();
?>