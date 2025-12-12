<?php
// modules/docgia/sua.php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';
check_login();

// Lấy ID từ URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = $_GET['id'];

// Lấy thông tin độc giả hiện tại
$stmt = $conn->prepare("SELECT * FROM DocGia WHERE docgia_id = ?");
$stmt->execute([$id]);
$dg = $stmt->fetch();

if (!$dg) {
    die("Không tìm thấy độc giả!");
}

// Xử lý khi bấm nút Cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ma_the = $_POST['ma_the'];
    $ten = $_POST['ten_docgia'];
    $ngay_sinh = $_POST['ngay_sinh'];
    $gioi_tinh = $_POST['gioi_tinh'];
    $dia_chi = $_POST['dia_chi'];
    $sdt = $_POST['sdt'];
    // Không cho sửa ngày lập thẻ để đảm bảo tính lịch sử (hoặc cho sửa tùy bạn)
    
    $sql = "UPDATE DocGia SET ma_the=?, ten_docgia=?, ngay_sinh=?, gioi_tinh=?, dia_chi=?, sdt=? WHERE docgia_id=?";
    $conn->prepare($sql)->execute([$ma_the, $ten, $ngay_sinh, $gioi_tinh, $dia_chi, $sdt, $id]);
    
    header("Location: index.php");
    exit();
}

$path = "../../";
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="main-content">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Cập nhật thông tin Độc Giả</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mã thẻ</label>
                        <input type="text" name="ma_the" class="form-control" value="<?= htmlspecialchars($dg['ma_the']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Họ và Tên</label>
                        <input type="text" name="ten_docgia" class="form-control" value="<?= htmlspecialchars($dg['ten_docgia']) ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ngày sinh</label>
                        <input type="date" name="ngay_sinh" class="form-control" value="<?= $dg['ngay_sinh'] ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Giới tính</label>
                        <select name="gioi_tinh" class="form-select">
                            <option value="Nam" <?= $dg['gioi_tinh'] == 'Nam' ? 'selected' : '' ?>>Nam</option>
                            <option value="Nu" <?= $dg['gioi_tinh'] == 'Nu' ? 'selected' : '' ?>>Nữ</option>
                            <option value="Khac" <?= $dg['gioi_tinh'] == 'Khac' ? 'selected' : '' ?>>Khác</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="sdt" class="form-control" value="<?= htmlspecialchars($dg['sdt']) ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="dia_chi" class="form-control" value="<?= htmlspecialchars($dg['dia_chi']) ?>">
                </div>

                <button type="submit" class="btn btn-warning"><i class="fa-solid fa-check"></i> Cập nhật</button>
                <a href="index.php" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>