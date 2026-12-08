<?php
// db.php — creates $conn, outputs nothing
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'prince';
$port = 3307;

$conn = new mysqli($host, $user, $password, $database,$port);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
echo"connection successfully";
?>