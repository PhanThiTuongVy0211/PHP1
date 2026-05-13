<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// BÀI 1: HELLO WORLD


echo "<h1>Bài 1: Hello World</h1>";

echo "<hr>";



// BÀI 2: KIỂU DỮ LIỆU


echo "<h1>Bài 2: Kiểu dữ liệu</h1>";



$string  = "Lap trinh PHP co ban";
$integer = 100;
$float   = 25.75;
$boolean = false;

$array = array(
    "mango",
    "orange",
    "grape"
);



echo "<b>String:</b><br>";
var_dump($string);
echo "<br><br>";

echo "<b>Integer:</b><br>";
var_dump($integer);
echo "<br><br>";

echo "<b>Float:</b><br>";
var_dump($float);
echo "<br><br>";

echo "<b>Boolean:</b><br>";
var_dump($boolean);
echo "<br><br>";

echo "<b>Array:</b><br>";
var_dump($array);
echo "<br><br>";


// BÀI 3: TOÁN TỬ


echo "<h1>Bài 3: Toán tử trong PHP</h1>";

// Toán tử số học
$a = 10;
$b = 3;

echo "Addition: " . ($a + $b) . "<br>";
echo "Subtraction: " . ($a - $b) . "<br>";
echo "Multiplication: " . ($a * $b) . "<br>";
echo "Division: " . ($a / $b) . "<br>";
echo "Modulus: " . ($a % $b) . "<br>";


// Toán tử so sánh

echo "Equal: " . var_dump($a == $b) . "<br>";
echo "Not equal: " . var_dump($a != $b) . "<br>";
echo "Greater than: " . var_dump($a > $b) . "<br>";
echo "Less than: " . var_dump($a < $b) . "<br>";


// Toán tử logic

$x = true;
$y = false;

echo "AND   : " . var_dump($x && $y) . "<br>";
echo "OR: " . var_dump($x || $y) . "<br>";
echo "NOT: " . var_dump(!$x) . "<br>";
