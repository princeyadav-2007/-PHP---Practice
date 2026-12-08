<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect('localhost', 'root', '', 'training_db',3307  );

try {
    $conn->begin_transaction();

    $insertOrder = $conn->prepare(
        "INSERT INTO orders (user_id, product_id, qty) VALUES (?, ?, ?)"
    );
    $insertOrder->bind_param("iii", $userId, $productId, $qty);
    $userId = 7;
    $productId = 3;
    $qty = 2;
    $insertOrder->execute();

    $reduceStock = $conn->prepare(
        "UPDATE products
            SET stock = stock - ?
          WHERE id = ? AND stock >= ?"
    );
    $reduceStock->bind_param("iii", $qty, $productId, $qty);
    $reduceStock->execute();

    if ($reduceStock->affected_rows === 0) {
        throw new RuntimeException("Insufficient stock");
    }

    $conn->commit();
    echo "Order placed. Order ID: " . $conn->insert_id . "\n";
} catch (Exception $e) {
    $conn->rollback();
    echo "Order failed: " . $e->getMessage() . "\n";
}
?>