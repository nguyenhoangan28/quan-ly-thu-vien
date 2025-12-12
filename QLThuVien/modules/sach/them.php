<?php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tieu_de = $_POST['tieu_de'];
    $tac_gia = $_POST['tac_gia'];
    $sl = $_POST['so_luong'];
    $nhxb = $_POST['nha_xuat_ban'];
    $naxb = $_POST['nam_xuat_ban'];
    
    // Xử lý Upload ảnh
    $hinh_anh = "default.jpg"; // Ảnh mặc định nếu không upload
    
    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
        $target_dir = "../../assets/uploads/";
        // Đổi tên file để tránh trùng: time_tenfile
        $filename = time() . "_" . basename($_FILES["hinh_anh"]["name"]);
        $target_file = $target_dir . $filename;
        
        // Cho phép các đuôi file ảnh
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allow_types = array('jpg', 'png', 'jpeg', 'gif');

        if(in_array($imageFileType, $allow_types)){
            if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
                $hinh_anh = $filename;
            }
        }
    }

    $sql = "INSERT INTO Sach (tieu_de, tac_gia, nha_xuat_ban, nam_xuat_ban, tong_so_luong, so_luong_con_lai, hinh_anh) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $conn->prepare($sql)->execute([$tieu_de, $tac_gia, $nhxb, $naxb, $sl, $hinh_anh]);
    header("Location: index.php");
}

$path = "../../";
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>
<div class="main-content">
    <h3>Thêm Sách Mới</h3>
    <form method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label>Tiêu đề</label>
                    <input type="text" name="tieu_de" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tác giả</label>
                    <input type="text" name="tac_gia" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Số lượng</label>
                    <input type="number" name="so_luong" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nhà xuất bản</label>
                    <input type="number" name="nha_xuat_ban" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Năm xuất bản</label>
                    <input type="number" name="nam_xuat_ban" class="form-control" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label>Ảnh bìa sách</label>
                    <input type="file" name="hinh_anh" class="form-control">
                    <small class="text-muted">Chỉ nhận file jpg, png, jpeg</small>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>
<?php require_once '../../includes/footer.php'; ?>