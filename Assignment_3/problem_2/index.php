<?php
function calculate($num1, $num2)
{
    echo "Multiplication = " . ($num1 * $num2) . "<br>";
    echo "Subtraction = " . ($num1 - $num2) . "<br>";

    if ($num2 != 0) {
        echo "Division = " . ($num1 / $num2);
    } else {
        echo "Cannot divide by zero";
    }
}

calculate(20, 5);
?>