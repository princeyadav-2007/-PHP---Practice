<?php
echo"<h2>Quetion:17</h2>";
$bmi = 23.5;

if ($bmi < 18.5) {
    echo "Underweight";
} elseif ($bmi <= 24.9) {
    echo "Normal";
} elseif ($bmi <= 29.9) {
    echo "Overweight";
} else {
    echo "Obese";
}