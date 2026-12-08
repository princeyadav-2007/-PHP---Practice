<?php
echo"<h2>Quetion:5</h2>";
$num = 15;

echo ($num % 2 == 0) ? "$num is Even" : "$num is Odd";

$amount = 1200;

if ($amount > 1000) {
    $final = $amount - ($amount * 10 / 100);
} elseif ($amount > 500) {
    $final = $amount - ($amount * 5 / 100);
} else {
    $final = $amount;
}

echo " ₹" . $final;