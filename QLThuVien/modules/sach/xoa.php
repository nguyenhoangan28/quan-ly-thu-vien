<?php
session_start();
require_once '../../config/db.php';
$id = $_GET['id'];
try {
    $conn->prepare("DELETE FROM Sach WHERE sach_id = ?")->execute([$id]);
    header("Location: index.php");
} catch (Exception $e) {
    echo "Không thể xóa sách này vì đã có dữ liệu mượn trả!";
}
?>