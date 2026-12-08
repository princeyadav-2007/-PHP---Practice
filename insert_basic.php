<?php
// insert_basic.php
$conn = new mysqli('localhost', 'root', '', 'princes',3307);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$sql = "INSERT INTO products (product_name, price, quantity, description)
        VALUES ('Wireless Mouse', 29.99, 25, '2.4 GHz ergonomic wireless mouse')";

if ($conn->query($sql) === TRUE) {
    echo 'Query executed successfully. ' . $conn->affected_rows . ' row affected.';
} else {
    echo 'Error: ' . $conn->error;
}

$conn->close();
?>