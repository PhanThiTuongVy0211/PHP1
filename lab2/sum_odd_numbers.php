<?php

define("LIMIT",50);

$sum = 0;

for ($i = 1; $i <= LIMIT; $i++) {
    if ($i % 2 == 0) {
        continue; // Bỏ qua số chẵn
    }
    $sum += $i; // Cộng số lẻ vào tổng
}
echo "Tổng các số lẻ từ 1 đến " . LIMIT . " là: " . $sum;
