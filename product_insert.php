 <?php
// product_insert.php — processing script (UNSAFE: string concatenation)
$conn = new mysqli('localhost', 'root', '', 'princes',3307);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$product_name = $_POST['product_name'];
$price        = $_POST['price'];
$quantity     = $_POST['quantity'];
$description  = $_POST['description'];

$sql = "INSERT INTO products (product_name, price, quantity, description)
        VALUES ('$product_name', '$price', '$quantity', '$description')";

if ($conn->query($sql) === TRUE) {
    echo "Product '$product_name' inserted successfully (ID " . $conn->insert_id . ").";
} else {
    echo 'Error: ' . $conn->error;
}

$conn->close();
?>