<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add to Cart</title>
</head>
<body>
    <h1>Add to Cart</h1>
    <form action="add_to_cart.php" method="post">
        <label for="product">Product:</label>
        <input type="text" id="product" name="product" required><br><br>
        
        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" required><br><br>
        
        <input type="submit" value="Add to Cart">
    </form>
    <a href="view_cart.php">View Cart</a>
</body>
</html>