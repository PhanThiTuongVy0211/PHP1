<?php

define("FIB_COUNT", 15);
define("CHECK_DIVISOR", 7);

$fib = [0, 1]; // Khởi tạo hai số Fibonacci đầu tiên
$i = 2; // Bắt đầu từ số Fibonacci thứ 3

do{
    $nextFib = $fib[$i-1]+$fib[$i-2]; // Tính số Fibonacci tiếp theo
    $fib[] = $nextFib; // Thêm số Fibonacci vào mảng
    

    if ($nextFib % CHECK_DIVISOR == 0) {
        echo "Số Fibonacci đầu tiên chia hết cho " . CHECK_DIVISOR . " là: " . $nextFib . "<br>";
        break;
    }
    $i++; // Tăng chỉ số để tính số Fibonacci tiếp theo
} while (count($fib) < FIB_COUNT);

if (count($fib) >= FIB_COUNT) {
    echo "Không tìm thấy số Fibonacci nào trong " . FIB_COUNT . " số đầu tiên chia hết cho " . CHECK_DIVISOR  ;
}