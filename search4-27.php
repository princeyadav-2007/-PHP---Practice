<?php
$pdo = new PDO('mysql:host=localhost;port=3307;dbname=mart;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);


$term = 'usb';
$stmt = $pdo->prepare("SELECT name, price,
                              CASE
                                  WHEN name LIKE :t1 THEN 0
                                  ELSE 1
                              END AS rank
                       FROM products
                       WHERE name LIKE :t2 OR description LIKE :t3
                       ORDER BY rank, price
                       LIMIT 5");
$stmt->execute([
    't1' => '%' . $term . '%',
    't2' => '%' . $term . '%',
    't3' => '%' . $term . '%',
]);

foreach ($stmt->fetchAll() as $p) {
    echo $p['name'] . ' — $' . $p['price'] . "\n <br>";
}