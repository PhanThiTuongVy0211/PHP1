<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$globalGreeting = "Hello";

function greetUser($name = "Guest") {
    $localGreeting = "Welcome";


    global $globalGreeting;

    return "$globalGreeting, $name! $localGreeting to our website.";
}


echo greetUser() . "<br>"; 
echo greetUser("John") . "<br>"; 
?>