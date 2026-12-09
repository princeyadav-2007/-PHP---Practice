<?php
echo"<h2>Quetion:9</h2>";
$signal = "red";

switch ($signal) {
    case "red":
        echo "Stop";
        break;
    case "yellow":
        echo "Get Ready";
        break;
    case "green":
        echo "Go";
        break;
    default:
        echo "Invalid Signal";
}