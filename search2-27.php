<?php
$pdo = new PDO('mysql:host=localhost;port=3307;dbname=mart;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$term = '';
if($_SERVER['REQUEST_METHOD']=== "POST"){
    $term= $_POST['search'];
}

$category = 'Accessories';
$min = 20;
$max = 70;

if($term !== ''){
$stmt = $pdo->prepare('SELECT name, price, stock
                       FROM products
                       WHERE category = :cat
                         AND price BETWEEN :min AND :max
                         AND (name LIKE :t1 OR description LIKE :t2)
                       ORDER BY price');
$stmt->execute([
    'cat' => $category,
    'min' => $min,
    'max' => $max,
    't1'  => '%' . $term . '%',
    't2'  => '%' . $term . '%',
]);

foreach ($stmt->fetchAll() as $p) {
    echo $p['name'] . ' — $' . $p['price'] . ' (stock: ' . $p['stock'] . ")\n";
}
}
?>
<form action="" method="post">
    <input type="text" name="search">
    <button name="submit">search</button>
</form>