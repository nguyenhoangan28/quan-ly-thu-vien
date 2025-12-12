<?php
// modules/docgia/them.php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';
check_login();

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ma_the = $_POST['ma_the'];
    $ten = $_POST['ten_docgia'];
    $ngay_sinh = $_POST['ngay_sinh'];
    $gioi_tinh = $_POST['gioi_tinh'];
    $dia_chi = $_POST['dia_chi'];
    $sdt = $_POST['sdt'];
    $ngay_lap = $_POST['ngay_lap_the'];

    try {
        $sql = "INSERT INTO DocGia (ma_the, ten_docgia, ngay_sinh, gioi_tinh, dia_chi, sdt, ngay_lap_the) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$ma_the, $ten, $ngay_sinh, $gioi_tinh, $dia_chi, $sdt, $ngay_lap]);
        
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) { // Mã lỗi trùng lặp dữ liệu (Duplicate entry)
            $error = "Lỗi: Mã thẻ '$ma_the' đã tồn tại!";
        } else {
            $error = "Lỗi hệ thống: " . $e->getMessage();
        }
    }
}

$path = "../../";
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="main-content">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Thêm Độc Giả Mới</h4>
        </div>
        <div class="card-body">
            <?php if($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mã thẻ <span class="text-danger">*</span></label>
                        <input type="text" name="ma_the" class="form-control" placeholder="VD: DG001" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Họ và Tên <span class="text-danger">*</span></label>
                        <input type="text" name="ten_docgia" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ngày sinh</label>
                        <input type="date" name="ngay_sinh" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Giới tính</label>
                        <select name="gioi_tinh" class="form-select">
                            <option value="Nam">Nam</option>
                            <option value="Nu">Nữ</option>
                            <option value="Khac">Khác</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="sdt" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="dia_chi" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngày lập thẻ</label>
                    <input type="date" name="ngay_lap_the" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-success"><i class="fa-solid fa-save"></i> Lưu lại</button>
                    <a href="index.php" class="btn btn-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>