<?php
// db_connect.php
$host   = '127.0.0.1';
$user   = 'root';
$pass   = '';           // XAMPP default root password is empty
$dbname = 'php_course';
$port=3307;

// Object-oriented mysqli connection
$conn = new mysqli($host, $user, $pass, $dbname,$port);

// Every mysqli call can fail. Check before you continue.
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
echo 'Connected successfully to ' . $dbname;
?>






