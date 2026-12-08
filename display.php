<?php
include ("db_connection.php");

if ($conn->connect_error) die('Connection failed: ' . $conn->connect_error);

$result = $conn->query("SELECT id, first_name, last_name, email FROM students ORDER BY id");

echo "<table border='1' cellpadding='6'>";
echo "<tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['first_name'] . "</td>";
    echo "<td>" . $row['last_name'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "</tr>";
}
echo "</table>";
$conn->close();
?>