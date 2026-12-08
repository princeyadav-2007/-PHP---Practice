<?php
echo"<h2>Quetion:14</h2>";
$password = "abc123";

$length = strlen($password);

if ($length < 6) {
    echo "Weak Password";
} elseif ($length >= 6 && $length <= 9) {
    echo "Medium Password";
} else {
    echo "Strong Password";
}