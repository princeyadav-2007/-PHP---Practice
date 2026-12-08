<?php
// insert_category.php
$conn = new mysqli('localhost', 'root', '', 'shop',3307 );
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$sql = "INSERT INTO category (category_name) VALUES ('Audio')";

if ($conn->query($sql) === TRUE) {
    echo 'Category inserted. Rows affected: ' . $conn->affected_rows
       . ', new ID: ' . $conn->insert_id;
} else {
    echo 'Error: ' . $conn->error;
}
$conn->close();

?>