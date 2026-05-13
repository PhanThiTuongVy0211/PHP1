<?php

// =======================
// SWITCH CASE
// =======================

$age = 8;

switch ($age) {

    case 7:
    case 8:
    case 9:
    case 10:
    case 11:
        echo "Học cấp 1";
        break;

    case 12:
        echo "Học cấp 2";
        break;

    case 16:
        echo "Học cấp 3";
        break;

    default:
        echo "Không thuộc trường hợp nào";
}

echo "<hr>";


// =======================
// WHILE
// =======================

$age = false;

while ($age) {
    echo "Không chạy vào đây nhé";
}

echo "<hr>";


// =======================
// DO WHILE
// =======================

do {
    echo "Có chạy vào đây !!!!";
} while ($age);

echo "<hr>";


// =======================
// ARRAY 1 CHIỀU
// =======================

$array = [
    "Táo",
    "Cam",
    "Ổi",
    "Xoài",
    "Sầu Riêng"
];

echo $array[4]; // Sầu Riêng

echo "<hr>";


// =======================
// ARRAY 2 CHIỀU
// =======================

$gio_hang = [

    [
        "Táo",
        "Cam",
        "Ổi"
    ],

    [
        "Xoài",
        "Sầu Riêng"
    ]

];

var_dump($gio_hang);

echo "<hr>";

echo $gio_hang[1][1]; // Sầu Riêng

echo "<hr>";


// =======================
// ARRAY ASSOCIATIVE
// =======================

$classes = [

    [
        "name" => "Luận",
        "age" => 18,
        "address" => "Cần Thơ"
    ],

    [
        "name" => "Quí",
        "age" => 20,
        "address" => "Kiên Giang"
    ],

    [
        "name" => "Vy",
        "age" => 18,
        "address" => "Vĩnh Long"
    ]

];

var_dump($classes);

echo "<hr>";

echo $classes[1]["address"]; // Kiên Giang

?>