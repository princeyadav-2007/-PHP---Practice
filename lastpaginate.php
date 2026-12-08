<?php

$mysqli = new mysqli('localhost', 'root', '', 'training_db', 3307);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$perPage = 5;

// Check karo last_id diya gaya hai ya nahi
$hasLastId = isset($_GET['last_id']);

if ($hasLastId) {

    // Next page
    $lastId = max(0, (int)$_GET['last_id']);

    $stmt = $mysqli->prepare(
        "SELECT id, name
         FROM products
         WHERE id < ?
         ORDER BY id DESC
         LIMIT ?"
    );

    $stmt->bind_param("ii", $lastId, $perPage);

} else {

    // First page: newest 5 products
    $stmt = $mysqli->prepare(
        "SELECT id, name
         FROM products
         ORDER BY id DESC
         LIMIT ?"
    );

    $stmt->bind_param("i", $perPage);
}

$stmt->execute();

$result = $stmt->get_result();

$products = $result->fetch_all(MYSQLI_ASSOC);


// Products display
if (count($products) > 0) {

    foreach ($products as $product) {

        echo "#" . htmlspecialchars($product['id'])
           . " — "
           . htmlspecialchars($product['name'])
           . "<br>";
    }

} else {

    echo "No products found.";
}


// Next / Older link
if (count($products) === $perPage) {

    // Last visible product ki ID
    $nextId = end($products)['id'];

    echo "<br>";
    echo "<a href='?last_id=$nextId'>Older products →</a>";
}


$stmt->close();
$mysqli->close();

?>