<?php
echo"<h1>Insert</h1> <br>";
require __DIR__ . '/connect.php';

$sql = 'INSERT INTO contact_messages
            (full_name, email, subject, message, ip_address)
        VALUES
            (:full_name, :email, :subject, :message, :ip_address)';

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':full_name'  => 'Jane Doe',
    ':email'      => 'jane.doe@example.com',
    ':subject'    => 'Vacancy enquiry',
    ':message'    => 'Are you hiring in June?',
    ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
]);

echo 'Message saved. Auto-assigned ID: ' . (int) $pdo->lastInsertId() . '.';
?>