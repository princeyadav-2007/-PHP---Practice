<?php
$mysqli = new mysqli('localhost', 'root', '', 'training_db',3307);
$perPage = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 2;
$totalRows = (int)$mysqli->query('SELECT COUNT(*) AS c FROM products')->fetch_assoc()['c'];
$totalPages = max(1, (int)ceil($totalRows / $perPage));

if ($page > $totalPages) { 
    $page = $totalPages; 
    }
    
$offset = ($page - 1) * $perPage;
?>

<div>
<?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <a href="?page=<?= $i ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>
</div>

<table border="1" cellpadding="6">
<tr><th>ID</th><th>Name</th><th>Price</th></tr>
<?php
$stmt = $mysqli->prepare('SELECT id, name, price FROM products ORDER BY id LIMIT ? OFFSET ?');
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()):
?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td>$<?= number_format($row['price'], 2) ?></td>
    </tr>
<?php endwhile; ?>
</table>