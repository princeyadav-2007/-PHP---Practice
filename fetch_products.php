<?php
// db.php — include this at the top of every script
$pdo = new PDO('mysql:host=localhost;port=3307;dbname=shop;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
// products.php


$stmt = $pdo->query('SELECT id, product_name, category_id, price, quantity FROM products');
$products = $stmt->fetchAll();

foreach ($products as $p) {
    echo $p['id'] . ' | ' . $p['product_name'] . ' | ' . $p['category_id']
       . ' | $' . $p['price'] . ' | ' . $p['quantity'] . "<br>\n";
}
