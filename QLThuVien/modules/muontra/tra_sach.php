<?php
session_start();
require_once '../../config/db.php';

if (isset($_GET['id']) && isset($_GET['sach'])) {
    $muontra_id = $_GET['id'];
    $sach_id = $_GET['sach'];
    $ngay_tra = date('Y-m-d');

    try {
        $conn->beginTransaction();

        // 1. Cập nhật bảng MuonTra
        // Kiểm tra xem có quá hạn không để set status (bạn có thể code thêm logic so sánh ngày)
        $sql1 = "UPDATE MuonTra SET ngay_tra_thuc_te = ?, trang_thai = 'datra' WHERE muontra_id = ?";
        $conn->prepare($sql1)->execute([$ngay_tra, $muontra_id]);

        // 2. Cộng lại số lượng sách
        $sql2 = "UPDATE Sach SET so_luong_con_lai = so_luong_con_lai + 1 WHERE sach_id = ?";
        $conn->prepare($sql2)->execute([$sach_id]);

        $conn->commit();
        header("Location: index.php");
    } catch (Exception $e) {
        $conn->rollBack();
        echo "Lỗi: " . $e->getMessage();
    }
}
?>