<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
function sumThreeNumbers($a, $b, $c) {
    return $a + $b + $c;
}

echo sumThreeNumbers(1, 2, 3) . "<br>"; 
echo sumThreeNumbers(4, 5, 6) . "<br>";
echo sumThreeNumbers(7, 8, 9) . "<br>"; 
