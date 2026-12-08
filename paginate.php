<?php
echo"Paginate <br>";
$mysqli = new mysqli('localhost', 'root', '', 'training_db',3307);

$perPage = 5;
$page    = 1; // second page for this demo
$offset  = ($page - 1) * $perPage;

$stmt = $mysqli->prepare('SELECT id, name, price FROM products ORDER BY id LIMIT ? OFFSET ?');
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    printf("#%d %s — $%.2f<br>", $row['id'], $row['name'], $row['price']);
}
?>