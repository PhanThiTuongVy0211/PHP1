<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

echo "<h1>BÀi 1 </h1>";
include_once 'simple_form_get.php';

echo "<h1>BÀi 2 </h1>";
include_once 'simple_form_post.php';

echo "<h1>BÀi 3 </h1>";
include_once 'sum_form.php';

echo "<h1>BÀi 4 </h1>";
include_once 'validation_form.php';