<?php
declare(strict_types=1);
require __DIR__ . '/connect.php';

// ---------- helper functions ----------
function cleanText(string $value): string {
    return trim(strip_tags($value));
}

function hasDuplicateEmail(PDO $pdo, string $email): bool {
    $stmt = $pdo->prepare('SELECT id FROM contact_messages WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    return $stmt->fetch() !== false;
}

// ---------- handle POST ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName = cleanText((string) ($_POST['full_name'] ?? ''));
    $email    = strtolower(filter_var((string) ($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL));
    $subject  = cleanText((string) ($_POST['subject'] ?? ''));
    $message  = htmlspecialchars(trim((string) ($_POST['message'] ?? '')), ENT_QUOTES, 'UTF-8');

    $errors = [];

    if (mb_strlen($fullName) < 2)                   $errors[] = 'Full name must be at least 2 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))  $errors[] = 'A valid email address is required.';
    if (mb_strlen($subject) < 3)                    $errors[] = 'Subject must be at least 3 characters.';
    if (mb_strlen($message) < 10)                   $errors[] = 'Message must be at least 10 characters.';

    if ($errors !== []) {
        http_response_code(422);
        echo 'Validation failed:' . PHP_EOL;
        echo '- ' . implode(PHP_EOL . '- ', array_map('htmlspecialchars', $errors));
        exit;
    }

    if (hasDuplicateEmail($pdo, $email)) {
        http_response_code(409);
        echo 'A message from this email address has already been submitted.';
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (full_name, email, subject, message, ip_address)
         VALUES (:fn, :em, :sub, :msg, :ip)'
    );

    $stmt->execute([
        ':fn'  => $fullName,
        ':em'  => $email,
        ':sub' => $subject,
        ':msg' => $message,
        ':ip'  => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    echo 'Thank you, ' . htmlspecialchars($fullName) . '. Your message was saved (ID: '
         . (int) $pdo->lastInsertId() . ').';
}
?>