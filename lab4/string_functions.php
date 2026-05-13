<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL); 


$fullName = "PHẠM GIA LUẬN";

// chuyển đổi chữ thường thành chữ hoa 
    echo " tên của bạn sau khi chuyển đổi là: " . strtoupper($fullName) . "<br>";
	echo " tên của bạn sau khi chuyển đổi là: " . mb_strtoupper($fullName,'UTF-8') . "<br>";



// chuyển đổi chữ hoa thành chữ thường
echo " tên của bạn sau khi chuyển đổi là: " . strtolower($fullName) . "<br>";
echo " Tên của bạn sau khi chuyển đổi là " . mb_strtolower($fullName,'UTF-8') . "<br>";

// tìm kiếm và thay thế trong chuỗi 
	echo str_replace("LUẬN", "Lựn", $fullName);

// tách chuổi thành mãng 

$array = explode(" ", $fullName);
echo "Hi,$array[2]  <br>" ;



