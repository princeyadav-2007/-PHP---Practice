<?php
echo"<h2>Quetion:15</h2>";
$age = 8;

if ($age < 5) {
    echo "Ticket Price: Free";
} elseif ($age <= 12) {
    echo "Ticket Price: Rs100";
} elseif ($age <= 60) {
    echo "Ticket Price: Rs250";
} else {
    echo "Ticket Price: Rs150";
}