<?php
// logout.php
session_start(); // Khởi động session để có thể truy cập
session_unset(); // Xóa tất cả các biến trong session
session_destroy(); // Hủy session hoàn toàn

// Chuyển hướng về trang đăng nhập
header("Location: home.php");
exit();
?>