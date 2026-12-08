<?php

// db.php — include this at the top of every script
$pdo = new PDO('mysql:host=localhost;port=3307;dbname=mart;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$category = 'Accessories';
$stmt = $pdo->prepare('SELECT id, name, price, stock
                       FROM products
                       WHERE category = :category
                       ORDER BY price');
$stmt->execute(['category' => $category]);

foreach ($stmt->fetchAll() as $p) {
    echo $p['id'] . '. ' . $p['name'] . ' — $' . $p['price']
       . ' (stock: ' . $p['stock'] . ")\n"."<br>";
}