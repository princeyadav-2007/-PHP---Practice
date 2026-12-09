<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect('127.0.0.1', 'root', '', 'training_db',3307);

try {
    $stmt = $conn->prepare("SELECT id, username FROM users WHERE age > ?");
    $stmt->bind_param("i", $minAge);
    $minAge = 21;
    $stmt->execute();
    echo "Prepared statement executed without exceptions.\n";
} catch (mysqli_sql_exception $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
?>