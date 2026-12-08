<?php
// product_create.php — validated insert + PRG redirect
$conn = new mysqli('localhost', 'root', '', 'princes',3307);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$errors = [];

$product_name = trim($_POST['product_name'] ?? '');
$price        = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
$quantity     = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
$description  = trim($_POST['description'] ?? '');

if ($product_name === '') {
    $errors[] = 'Product name is required.';
}
if ($price === false || $price <= 0) {
    $errors[] = 'Price must be a positive number.';
}
if ($quantity === false || $quantity < 0) {
    $errors[] = 'Quantity must be zero or more.';
}

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo '<p>Validation error: ' . htmlspecialchars($error) . '</p>';
    }
    $conn->close();
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO products (product_name, price, quantity, description)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param('sdis', $product_name, $price, $quantity, $description);

if ($stmt->execute()) {
  
    $new_id = $conn->insert_id;

    echo "<script>
        alert('Product inserted successfully!  ID: " . $new_id . " PRODUCT NAME: " . $product_name . " PRISE: " . $price . " Quantity " . $quantity . "');
        window.location.href = 'product_createinsert.php';
    </script>";

    exit;
} else {
      echo "<script>
        alert('Insert failed: " . addslashes($stmt->error) . "');
        window.history.back();
    </script>";

    exit;
}

$stmt->close();
$conn->close();
?>