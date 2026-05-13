<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

function isPalindrome($string) {

    $string = strtolower(str_replace(' ', '', $string));

    return $string === strrev($string);
}


echo isPalindrome("Madam") ? "Madam là từ đối xứng.<br>" : "Madam không phải là từ đối xứng.<br>";
echo isPalindrome("Hello") ? "Hello là từ đối xứng.<br>" : "Hello không phải là từ đối xứng.<br>";
echo isPalindrome("A man a plan a canal Panama") ? "Chuỗi này là từ đối xứng.<br>" : "Chuỗi này không phải là từ đối xứng.<br>"; 
?>