<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_POST['product']) && isset($_POST['quantity'])) {
    $product = htmlspecialchars($_POST['product']);
    $quantity = (int)$_POST['quantity'];

    if (!isset($_SESSION['cart'][$product])) {
        $_SESSION['cart'][$product] = 0;
    }

    $_SESSION['cart'][$product] += $quantity;
    echo "Product added to cart successfully!<br>";
    echo "<a href='add_to_cart_list.php'>Add more products</a><br>";
    echo "<a href='view_cart.php'>View Cart</a>";
} else {
    echo "Product or quantity not set.";
}
?>