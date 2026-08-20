<?php
function arraySum($numbers)
{
    $sum = 0;

    for ($i = 0; $i < count($numbers); $i++) {
        $sum += $numbers[$i];
    }

    return $sum;
}

$numbers = array(1, 2, 3, 4, 5);
echo arraySum($numbers);
?>