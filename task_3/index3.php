<?php

function sumArray($numbers)
{
    $sum = 0;

    foreach ($numbers as $number) {
        $sum += $number;
    }

    return $sum;
}

$numbers = array(5, 10, 15, 20);

echo sumArray($numbers);