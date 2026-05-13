<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

echo "<h1>BÀi 1 </h1>";

include 'function_structure.php';

echo "<h1>BÀi 2 </h1>";
include 'default_value.php';

echo "<h1>BÀi 3 </h1>";
include_once 'sum_and_average.php';

echo "<h1>BÀi 4 </h1>";
include_once 'palindrome.php';
