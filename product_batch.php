<?php
// batch_insert.php — transaction + prepared statement reuse

$products_json = '[
    {
        "product_name": "Bluetooth Speaker",
        "price": 39.90,
        "quantity": 8,
        "category_id": 9
    },
    {
        "product_name": "LED Strip 5m",
        "price": 12.50,
        "quantity": 30,
        "category_id": 9
    },
    {
        "product_name": "Webcam 1080p",
        "price": 59.00,
        "quantity": 4,
        "category_id": 9
    }
]';

// JSON ko PHP array mein convert
$products = json_decode($products_json, true);

// JSON check
if ($products === null) {
    die('Invalid JSON payload.');
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'shop', 3307);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Transaction start
$conn->begin_transaction();

// Prepared statement
$stmt = $conn->prepare(
    "INSERT INTO products 
    (product_name, price, quantity, category_id) 
    VALUES (?, ?, ?, ?)"
);

// Variables bind
$stmt->bind_param(
    'sdii',
    $name,
    $price,
    $quantity,
    $category_id
);

$inserted = 0;

try {

    foreach ($products as $item) {

        // Product name
        $name = trim($item['product_name'] ?? '');

        // Price
        $price = filter_var(
            $item['price'] ?? null,
            FILTER_VALIDATE_FLOAT
        );

        // Quantity
        $quantity = filter_var(
            $item['quantity'] ?? null,
            FILTER_VALIDATE_INT
        );

        // Category ID
        $category_id = filter_var(
            $item['category_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        // Validation
        if (
            $name === '' ||
            $price === false ||
            $quantity === false ||
            $category_id === false
        ) {
            throw new RuntimeException(
                'Invalid product data in JSON.'
            );
        }

        // Insert
        $stmt->execute();

        $inserted++;
    }

    // Everything successful
    $conn->commit();

    echo 'Batch insert completed. Rows inserted: ' . $inserted;

} catch (Exception $e) {

    // Error hone par sab changes undo
    $conn->rollback();

    echo 'Batch aborted. ' . $e->getMessage();
    echo ' Inserted: ' . $inserted;

} finally {

    $stmt->close();
    $conn->close();
}
?>