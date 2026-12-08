<?php
$pdo = new PDO('mysql:host=localhost;port=3307;dbname=mart;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);


$raw = $_GET['q'] ?? '%';               // imagine a user typed a bare percent sign
$escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $raw);

$stmt = $pdo->prepare("SELECT name, description
                       FROM products
                       WHERE description LIKE :term ESCAPE '\\\\'");
$stmt->execute(['term' => '%' . $escaped . '%']);

foreach ($stmt->fetchAll() as $p) {
    echo $p['name'] . ' — ' . $p['description'] . "\n";
}