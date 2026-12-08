<?php
echo"<h2>Quetion:19</h2>";
$age = 17;
$isCitizen = true;

if ($age >= 18 && $isCitizen) {
    echo "Eligible to Vote";
} else {
    echo "Not Eligible";
}