<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Your cart is empty.<br>";
    echo "<a href='add_to_cart_list.php'>Add Products</a>";
} else {
    echo "<h1>Your Cart</h1>";
    echo "<ul>";
    
    foreach ($_SESSION['cart'] as $product => $quantity) {
        echo "<li>" . htmlspecialchars($product) . ": " . $quantity . " <a href='remove_from_cart.php?product=" . urlencode($product) . "'>Remove</a></li>";
    }
    
    echo "</ul>";
    echo "<a href='add_to_cart_list.php'>Add More Products</a><br>";
    echo " <a href='clear_cart.php'>Clear Cart</a>";
}
?>