<?php
echo"<h2>Quetion:3</h2>";
$year = 2024;

if ($year % 4 == 0) {
    if ($year % 100 == 0) {
        if ($year % 400 == 0) {
            echo "$year is a Leap Year";
        } else {
            echo "$year is Not a Leap Year";
        }
    } else {
        echo "$year is a Leap Year";
    }
} else {
    echo "$year is Not a Leap Year";
}
?>