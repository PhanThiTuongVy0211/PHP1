<?php

$productPrices = [
    "Laptop" => 10,
    "Ipad" => 20,
    "Smartphone" => 30
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $address = htmlspecialchars($_POST["address"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $product = $_POST["product"];
    $quantity = intval($_POST["quantity"]);

    if(!empty($name)&& (!empty($address))&& (!empty($phone))&& (!empty($product))&& ($quantity > 0)){
        $totalPrice = $productPrices[$product] * $quantity;
        echo "Order successful!<br>";
        echo "Name: " . $name . "<br>";
        echo "Address: " . $address . "<br>";
        echo "Phone: " . $phone . "<br>";
        echo "Product: " . $product . "<br>";
        echo "Quantity: " . $quantity . "<br>";
        echo "Total Price: $" . $totalPrice . "<br>";
    } else {
        echo "Please fill in all fields and ensure quantity is greater than 0.";
    }

}