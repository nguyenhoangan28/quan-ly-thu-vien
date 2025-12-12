<?php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';
check_login();

// Lấy list độc giả và sách để hiện select box
$docgia = $conn->query("SELECT * FROM DocGia")->fetchAll();
$sach = $conn->query("SELECT * FROM Sach WHERE so_luong_con_lai > 0")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $docgia_id = $_POST['docgia_id'];
    $sach_id = $_POST['sach_id'];
    $ngay_muon = date('Y-m-d');
    $ngay_hen = $_POST['ngay_hen'];

    try {
        $conn->beginTransaction();
        
        // 1. Insert MuonTra
        $sql1 = "INSERT INTO MuonTra (docgia_id, sach_id, ngay_muon, ngay_tra_du_kien, trang_thai) VALUES (?, ?, ?, ?, 'dangmuon')";
        $conn->prepare($sql1)->execute([$docgia_id, $sach_id, $ngay_muon, $ngay_hen]);

        // 2. Trừ số lượng sách
        $sql2 = "UPDATE Sach SET so_luong_con_lai = so_luong_con_lai - 1 WHERE sach_id = ?";
        $conn->prepare($sql2)->execute([$sach_id]);

        $conn->commit();
        header("Location: index.php");
    } catch (Exception $e) {
        $conn->rollBack();
        echo "Lỗi: " . $e->getMessage();
    }
}

$path = "../../";
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>
<div class="main-content">
    <h3>Tạo Phiếu Mượn</h3>
    <form method="POST" class="bg-white p-4 shadow-sm" style="max-width: 600px">
        <div class="mb-3">
            <label>Chọn Độc giả</label>
            <select name="docgia_id" class="form-control" required>
                <?php foreach($docgia as $dg): ?>
                    <option value="<?= $dg['docgia_id'] ?>"><?= $dg['ten_docgia'] ?> - <?= $dg['ma_the'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Chọn Sách</label>
            <select name="sach_id" class="form-control" required>
                <?php foreach($sach as $s): ?>
                    <option value="<?= $s['sach_id'] ?>"><?= $s['tieu_de'] ?> (Còn: <?= $s['so_luong_con_lai'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Ngày hẹn trả</label>
            <input type="date" name="ngay_hen" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Xác nhận mượn</button>
    </form>
</div>
<?php require_once '../../includes/footer.php'; ?>