<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL); 

function calculateSumAndAverage($numbers, $default = 0) {
   
    if (empty($numbers)) {
        return array('sum' => $default, 'average' => $default);
    }

    $sum = array_sum($numbers);
   
    $average = $sum / count($numbers);

    return array('sum' => $sum, 'average' => $average);
}

$numbers1 = [1, 2, 3, 4, 5];
$numbers2 = [10, 20, 30, 40, 50];
$numbers3 = [];


$result1 = calculateSumAndAverage($numbers1);
echo "Tổng: " . $result1['sum'] . ", Trung bình: " . $result1['average'] . "<br>"; 

$result2 = calculateSumAndAverage($numbers2);
echo "Tổng: " . $result2['sum'] . ", Trung bình: " . $result2['average'] . "<br>"; 

$result3 = calculateSumAndAverage($numbers3, 5);
echo "Tổng: " . $result3['sum'] . ", Trung bình: " . $result3['average'] . "<br>"; 