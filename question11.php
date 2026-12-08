<?php
echo"<h2>Quetion:11</h2>";
$age = 20;

if ($age < 13) {
    echo "Child";
} elseif ($age >= 13 && $age <= 19) {
    echo "Teenager";
} elseif ($age >= 20 && $age <= 59) {
    echo "Adult";
} else {
    echo "Senior";
}