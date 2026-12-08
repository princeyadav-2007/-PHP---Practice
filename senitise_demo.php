<?php
// What arrives in $_POST / $_GET is NEVER trustworthy.
$rawInput = [
    'full_name' => "  John O'Neal <script>alert('x')</script>  ",
    'email'     => "  JANE.Doe@Example.COM ",
    'subject'   => "Booking <b>urgent</b> please",
    'message'   => "Please call me <u>today</u>.",
];

$clean = [
    // strip_tags removes HTML/JS tags; trim removes surrounding spaces
    'full_name' => trim(strip_tags($rawInput['full_name'])),
    // sanitise removes chars illegal in an email, then normalise case
    'email'     => strtolower(filter_var(trim($rawInput['email']), FILTER_SANITIZE_EMAIL)),
    'subject'   => trim(strip_tags($rawInput['subject'])),
    // htmlspecialchars neutralises any remaining markup characters
    'message'   => htmlspecialchars(trim($rawInput['message']), ENT_QUOTES, 'UTF-8'),
];

$isValid = filter_var($clean['email'], FILTER_VALIDATE_EMAIL);

var_export($clean);
echo PHP_EOL;
var_dump($isValid);
?>