<?php
session_start(); //bắt đầu session
//ktra nếu user đã đăng nhập
if (!isset($_SESSION["username"])){
    // hearder("Location: login.php"); //chuyển hướng về trang chào mừng
    echo "chưa có session";
    exit();
    }
    else{
        echo "đã có ss ".$_SESSION["username"];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chào mừng</title>
</head>
<body>
    <h2>Xin chào, <?php echo $_SESSION["username"]; ?>!</h2>
    <p>Chào mừng bạn đã đăng nhập.</p>
    <a href="logout.php">Đăng xuất</a>
</body>
</html>