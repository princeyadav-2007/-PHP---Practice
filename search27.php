<?php
$pdo = new PDO('mysql:host=localhost;port=3307;dbname=mart;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$term='';
if($_SERVER['REQUEST_METHOD'] === "POST"){
    $term=$_POST['search'];
}

if($term !==''){
$stmt = $pdo->prepare('SELECT id, name, price
                       FROM products
                       WHERE name LIKE :name OR description LIKE :desc');
$stmt->execute([
    'name' => '%' . $term . '%',
    'desc' => '%' . $term . '%',
]);

foreach ($stmt->fetchAll() as $p) {
    echo $p['id'] . '. ' . $p['name'] . ' — $' . $p['price'] . "<br>";
}
}
?>
<form method="post">
<input type="text" name="search">
<button name="submit">Seach</button>
</form>