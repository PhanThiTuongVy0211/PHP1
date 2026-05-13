<?php

define("PRIME_COUNT",10);

$primes = array();
$num = 2; // Số nguyên dương đầu tiên

while (count($primes) < PRIME_COUNT) {
    $isPrime = true;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) {
            $isPrime = false;
            break; // Không phải số nguyên dương, dừng kiểm tra
        }
    }
    if ($isPrime) {
        $primes[] = $num; // Thêm số nguyên dương vào mảng
    }
    $num++; // Kiểm tra số tiếp theo
}

echo "10 số nguyên dương đầu tiên là: " . implode(", ", $primes);