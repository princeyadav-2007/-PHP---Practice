<?php
// pdo_insert.php — same insert using PDO
try {
    $pdo = new PDO(
        'mysql:host=localhost;port=3307;dbname=princes',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare(
        "INSERT INTO products (product_name, price, quantity, description)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute(['USB-C Hub 4 Ports', 45.50, 12, 'Aluminium USB-C hub']);

    echo 'PDO insert successful. Last insert ID = ' . $pdo->lastInsertId();
} catch (PDOException $e) {
    echo 'PDO error: ' . $e->getMessage();
}
?>