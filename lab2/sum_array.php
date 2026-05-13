<?php

define("MAX_VALUE",100);

$numbers = [10 , 20 , 30 , 40 , 50 , 60 , 70 , 80 , 90 , 100];

$sum = 0;

foreach ($numbers as $number){
    if ($number > MAX_VALUE) {
        continue; // Bỏ qua số lớn hơn MAX_VALUE
    }
    $sum += $number; // Cộng số vào tổng
}

echo "Tổng các giá trị nhỏ hơn hoặc bằng " . MAX_VALUE . " là: " . $sum;