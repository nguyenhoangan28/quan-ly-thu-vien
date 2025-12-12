<?php
// modules/sach/sua.php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';
check_login();

// 1. Kiểm tra ID và lấy dữ liệu cũ
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM Sach WHERE sach_id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) die("Sách không tồn tại");

$error = "";

// 2. Xử lý khi bấm nút Cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tieu_de = $_POST['tieu_de'];
    $tac_gia = $_POST['tac_gia'];
    $nxb     = $_POST['nha_xuat_ban'];
    $nam_xb  = $_POST['nam_xuat_ban'];
    
    // --- PHẦN XỬ LÝ SỐ LƯỢNG (QUAN TRỌNG) ---
    $tong_sl_moi = intval($_POST['tong_so_luong']);
    
    // Tính số sách đang được mượn dựa trên dữ liệu cũ trong DB
    $dang_muon = $data['tong_so_luong'] - $data['so_luong_con_lai'];
    
    // Kiểm tra: Tổng số lượng mới không được nhỏ hơn số sách đang cho mượn
    if ($tong_sl_moi < $dang_muon) {
        $error = "Lỗi: Đang có $dang_muon cuốn được mượn. Tổng số lượng không thể nhỏ hơn số này!";
    } else {
        // Tính lại số lượng còn lại mới
        $con_lai_moi = $tong_sl_moi - $dang_muon;

        // --- XỬ LÝ ẢNH (Giữ nguyên logic cũ) ---
        $hinh_anh = $data['hinh_anh'];
        if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
            $target_dir = "../../assets/uploads/";
            $filename = time() . "_" . basename($_FILES["hinh_anh"]["name"]);
            $target_file = $target_dir . $filename;
            
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allow_types = array('jpg', 'png', 'jpeg', 'gif', 'webp');

            if(in_array($imageFileType, $allow_types)){
                if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
                    $hinh_anh = $filename;
                }
            }
        }

        // --- CẬP NHẬT VÀO CSDL ---
        $sql = "UPDATE Sach SET 
                tieu_de = ?, 
                tac_gia = ?, 
                nha_xuat_ban = ?, 
                nam_xuat_ban = ?, 
                tong_so_luong = ?, 
                so_luong_con_lai = ?, 
                hinh_anh = ? 
                WHERE sach_id = ?";
                
        $stmt_update = $conn->prepare($sql);
        $stmt_update->execute([$tieu_de, $tac_gia, $nxb, $nam_xb, $tong_sl_moi, $con_lai_moi, $hinh_anh, $id]);
        
        header("Location: index.php");
        exit();
    }
}

$path = "../../";
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="main-content">
    <h3>Cập nhật Sách</h3>
    
    <?php if($error): ?>
        <div class="alert alert-danger">
            <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm text-dark">
        <div class="row">
            <div class="col-md-8">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tiêu đề</label>
                        <input type="text" name="tieu_de" class="form-control" value="<?= htmlspecialchars($data['tieu_de']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tác giả</label>
                        <input type="text" name="tac_gia" class="form-control" value="<?= htmlspecialchars($data['tac_gia']) ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nhà xuất bản</label>
                        <input type="text" name="nha_xuat_ban" class="form-control" value="<?= htmlspecialchars($data['nha_xuat_ban']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Năm xuất bản</label>
                        <input type="number" name="nam_xuat_ban" class="form-control" value="<?= htmlspecialchars($data['nam_xuat_ban']) ?>">
                    </div>
                </div>

                <div class="mb-3 p-3 border rounded bg-light">
                    <label class="form-label fw-bold text-primary">Tổng số lượng (Nhập kho)</label>
                    <input type="number" name="tong_so_luong" class="form-control border-primary" value="<?= $data['tong_so_luong'] ?>" required min="0">
                    
                    <div class="mt-2 small text-muted">
                        <i class="fa-solid fa-info-circle"></i> 
                        Hệ thống sẽ tự động tính lại số lượng còn lại. <br>
                        Hiện tại đang cho mượn: <strong><?= $data['tong_so_luong'] - $data['so_luong_con_lai'] ?></strong> cuốn.
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 text-center">
                <label class="form-label d-block text-start fw-bold">Ảnh hiện tại</label>
                <?php if($data['hinh_anh']): ?>
                    <img src="../../assets/uploads/<?= $data['hinh_anh'] ?>" style="width: 120px; height: 160px; object-fit: cover;" class="border rounded mb-2">
                <?php else: ?>
                    <div class="border rounded d-flex align-items-center justify-content-center bg-secondary text-white" style="width: 120px; height: 160px; margin: 0 auto;">No Image</div>
                <?php endif; ?>
                <input type="file" name="hinh_anh" class="form-control mt-2">
            </div>
        </div>
        
        <div class="mt-3">
            <button type="submit" class="btn btn-warning"><i class="fa-solid fa-check"></i> Cập nhật</button>
            <a href="index.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
<?php require_once '../../includes/footer.php'; ?>