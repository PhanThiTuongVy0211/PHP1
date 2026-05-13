<?php

if ($_SERVER["REQUEST_METHOD"]== "POST"){
    $username = htmlspecialchars($_POST["username"]);
    $email = htmlspecialchars($_POST["email"]);
    $password = htmlspecialchars($_POST["password"]);

    if (!empty($username) && !empty($email) && !empty($password)){
        echo "Registration successful!<br>";
        echo "Username: " . $username . "<br>";
        echo "Email: " . $email . "<br>";
        echo "Password: " . $password . "<br>";
    } else {
        echo "Please fill in all fields.";
    }
}
