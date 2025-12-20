<?php
    if (isset($_GET['search'])){
        echo "từ khóa: " . htmlspecialchars($_GET['search']);
        }
?>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        echo "Họ tên: " .htmlspecialchars($_POST['fullname']);
        }
?>

<!-- post: lấy dl qua form
get: lấy dl qua url -->