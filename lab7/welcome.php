<?php
if (!isset($_COOKIE['login_status']) || $_COOKIE['login_status'] !== 'true') {
    header("Location: dangnhap.php");
    exit();
}

echo "Welcome, " . htmlspecialchars($_COOKIE['username']) . "!<br>";
echo "<a href='logout.php'>Logout</a>";
?>