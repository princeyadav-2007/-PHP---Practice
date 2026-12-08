<?php

// Database connection
$mysqli = new mysqli('localhost', 'root', '', 'mart', 3307);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}


// How many products per page?
$perPage = 5;


// Current page
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;


// Count total products
$countResult = $mysqli->query("SELECT COUNT(*) AS c FROM products");

$totalRows = (int)$countResult->fetch_assoc()['c'];


// Calculate total pages
$totalPages = max(1, (int)ceil($totalRows / $perPage));


// If user enters a page greater than total pages
if ($page > $totalPages) {
    $page = $totalPages;
}


// Calculate OFFSET
$offset = ($page - 1) * $perPage;


// Calculate "Showing X-Y of Z"
$start = ($totalRows === 0) ? 0 : $offset + 1;

$end = min($offset + $perPage, $totalRows);


// Get products
$stmt = $mysqli->prepare(
    "SELECT id, name, price
     FROM products
     ORDER BY id
     LIMIT ? OFFSET ?"
);

$stmt->bind_param("ii", $perPage, $offset);

$stmt->execute();

$result = $stmt->get_result();

?>

<!-- Showing information -->

<p>
    Showing
    <strong><?= $start ?>–<?= $end ?></strong>
    of
    <strong><?= $totalRows ?></strong>
    products
</p>


<!-- Previous / Next -->

<p>

<?php if ($page > 1): ?>

    <a href="?page=<?= $page - 1 ?>">
        ← Previous
    </a>

<?php else: ?>

    <span>
        ← Previous
    </span>

<?php endif; ?>


&nbsp;&nbsp;


<?php if ($page < $totalPages): ?>

    <a href="?page=<?= $page + 1 ?>">
        Next →
    </a>

<?php else: ?>

    <span>
        Next →
    </span>

<?php endif; ?>

</p>


<!-- Page numbers -->

<p>

<?php for ($i = 1; $i <= $totalPages; $i++): ?>

    <?php if ($i == $page): ?>

        <strong>[<?= $i ?>]</strong>

    <?php else: ?>

        <a href="?page=<?= $i ?>">
            <?= $i ?>
        </a>

    <?php endif; ?>

    &nbsp;

<?php endfor; ?>

</p>


<!-- Products table -->

<table border="1" cellpadding="8" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
    </tr>


<?php while ($row = $result->fetch_assoc()): ?>

    <tr>

        <td>
            <?= htmlspecialchars($row['id']) ?>
        </td>

        <td>
            <?= htmlspecialchars($row['name']) ?>
        </td>

        <td>
            $<?= number_format((float)$row['price'], 2) ?>
        </td>

    </tr>

<?php endwhile; ?>


</table>


<?php

$stmt->close();
$mysqli->close();

?>