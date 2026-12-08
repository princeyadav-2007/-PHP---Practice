<?php
echo"<h2>Quetion:18</h2>";
$num1 = 10;
$num2 = 5;
$operator = "*";

switch ($operator) {
    case "+":
        echo "Result = " . ($num1 + $num2);
        break;

    case "-":
        echo "Result = " . ($num1 - $num2);
        break;

    case "*":
        echo "Result = " . ($num1 * $num2);
        break;

    case "/":
        if ($num2 != 0) {
            echo "Result = " . ($num1 / $num2);
        } else {
            echo "Error: Division by zero";
        }
        break;

    default:
        echo "Invalid Operator";
}