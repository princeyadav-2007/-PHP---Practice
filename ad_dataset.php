<?php

$conn = new mysqli('localhost', 'root', '', 'training_db', 3307);

if ($conn->connect_error) {
    die("Connection failed reason: " . $conn->connect_error);
}

$perPage = 20;


// Current page
$page = isset($_GET['page'])
    ? max(1, (int)$_GET['page'])
    : 1;


// Total products
$result = $conn->query("SELECT COUNT(*) AS total FROM products");

$totalRows = (int)$result->fetch_assoc()['total'];


// Total pages
$totalPages = max(1, (int)ceil($totalRows / $perPage));


// Prevent invalid page number
if ($page > $totalPages) {
    $page = $totalPages;
}


// Number of page neighbors
$window = 2;

$startNum = max(1, $page - $window);
$endNum   = min($totalPages, $page + $window);


// Store links
$links = [];


// First
if ($page > 1) {
    $links[] = '<a href="?page=1">« First</a>';
}


// Dots before
if ($startNum > 1) {
    $links[] = '<span>…</span>';
}


// Page numbers
for ($i = $startNum; $i <= $endNum; $i++) {

    if ($i === $page) {
        $links[] = "<strong>$i</strong>";
    } else {
        $links[] = "<a href=\"?page=$i\">$i</a>";
    }
}


// Dots after
if ($endNum < $totalPages) {
    $links[] = '<span>…</span>';
}


// Last
if ($page < $totalPages) {
    $links[] = '<a href="?page=' . $totalPages . '">Last »</a>';
}


// Display pagination
echo implode(' &nbsp; ', $links);


$conn->close();

?>