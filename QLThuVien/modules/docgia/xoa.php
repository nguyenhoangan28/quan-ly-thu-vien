<?php
// modules/docgia/xoa.php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';
check_login();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $conn->prepare("DELETE FROM DocGia WHERE docgia_id = ?");
        $stmt->execute([$id]);
        
        // Quay về trang danh sách
        header("Location: index.php");
    } catch (PDOException $e) {
        // Lỗi thường gặp: Độc giả này đang mượn sách (ràng buộc khóa ngoại)
        // Hiển thị thông báo lỗi đơn giản rồi quay lại (hoặc bạn có thể làm trang báo lỗi riêng)
        echo "<script>
                alert('Không thể xóa độc giả này vì họ đang có dữ liệu mượn trả trong hệ thống!');
                window.location.href = 'index.php';
              </script>";
    }
} else {
    header("Location: index.php");
}
?>