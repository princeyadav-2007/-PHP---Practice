<?php
echo"<h2>Quetion:2</h2>";
$marks = 78;

if ($marks >= 90) {
    echo "Grade: A";
} elseif ($marks >= 75) {
    echo "Grade: B";
} elseif ($marks >= 60) {
    echo "Grade: C";
} elseif ($marks >= 40) {
    echo "Grade: D";
} else {
    echo "Grade: Fail";
}
?>