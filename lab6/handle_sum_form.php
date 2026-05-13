<?php
if (isset($_POST['num1']) && isset($_POST['num2'])) {
    $num1 = (int)$_POST['num1'];
    $num2 = (int)$_POST['num2'];
    $sum = $num1 + $num2;

    echo "Sum of " . $num1 . " and " . $num2 . " is: " . $sum;
} else {
    echo "No data received.";
}
?>