<?php
echo"<h2>Quetion:13</h2>";
$num = 30;

if ($num % 3 == 0 && $num % 5 == 0) {
    echo "$num is divisible by both 3 and 5";
} elseif ($num % 3 == 0) {
    echo "$num is divisible only by 3";
} elseif ($num % 5 == 0) {
    echo "$num is divisible only by 5";
} else {
    echo "$num is divisible by neither 3 nor 5";
}