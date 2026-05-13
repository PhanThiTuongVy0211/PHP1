<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL); 


$string1 =  "Phạm";
$string2 = " Gia Luận";

echo $string1 . "<br>";

echo $string2. "<br>";

echo $string1 . "" . $string2 . "<br>";

echo "độ dài của chuỗi 1 là " . strlen($string1) . "<br>";

$doDaiChuoi2 = strlen($string2);

echo "độ dài của chuỗi 2 là " . $doDaiChuoi2 . "<br>";
echo 'độ dài của chuỗi 2 là $doDaiChuoi2 <br>';

