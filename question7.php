<?php
echo"<h2>Quetion:7</h2>";

$a = 12;
$b = 45;
$c = 30;

if ($a > $b) {
    if ($a > $c) {
        echo "$a is the Largest";
    } else {
        echo "$c is the Largest";
    }
} elseif ($b > $c) {
    echo "$b is the Largest";
} else {
    echo "$c is the Largest";
}