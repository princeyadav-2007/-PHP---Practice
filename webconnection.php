<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "website_db",
    3307
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>