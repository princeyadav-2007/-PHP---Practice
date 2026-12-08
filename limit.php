<?php
declare(strict_types=1);
require __DIR__ . '/connect.php';

function secondsSinceLastMessage(PDO $pdo, string $ip): int {
    $stmt = $pdo->prepare(
        'SELECT TIMESTAMPDIFF(SECOND, MAX(created_at), NOW())
         FROM contact_messages
         WHERE ip_address = :ip'
    );
    $stmt->execute([':ip' => $ip]);
    $diff = $stmt->fetchColumn();
    return $diff === null ? PHP_INT_MAX : (int) $diff;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

if (secondsSinceLastMessage($pdo, $ip) < 60) {
    http_response_code(429);
    echo 'Please wait 60 seconds before sending another message.';
    exit;
}

// No recent submission: continue with the normal INSERT logic here.
?>