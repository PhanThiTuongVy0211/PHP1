<?php
session_start();

unset($_SESSION['cart']);

echo "Cart cleared.<br>";
echo "<a href='add_to_cart.php'>Add Products</a>";
?>