<?php
$validUsername = "gialuan";
$validPassword = "1234";

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    if ($username === $validUsername && $password === $validPassword) {
        if (isset($_POST['remember'])) {
            setcookie('username', $username, time() + (84400 * 30), "/"); // 86400 = 1 day
            setcookie('login_status', 'true', time() + (84400 * 30), "/");
        } else {
            setcookie('username', "", time() - 3600, "/");
            setcookie('login_status', "", time() - 3600, "/");
        }

        header("Location: welcome.php");
        exit();
    } else {
        echo "Invalid username or password.<br>";
        echo "<a href='dangnhap.php'>Try again</a>";
    }
} else {
    echo "Username or password not set.";
}
?>