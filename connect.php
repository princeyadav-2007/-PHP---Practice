<?php
declare(strict_types=1);

$dsn  = 'mysql:host=localhost;dbname=website_db;port=3307;charset=utf8mb4';
$user = 'root';
$pass = '';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo 'Connected to contact_db successfully.';
} catch (PDOException $e) {
    http_response_code(500);
    error_log($e->getMessage());
    die('Database connection failed. Please try again later.');
}
?>
