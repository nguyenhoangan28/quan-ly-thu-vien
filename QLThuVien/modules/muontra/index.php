<?php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';
check_login();

// Lấy danh sách phiếu mượn, JOIN để lấy tên sách và tên độc giả
$sql = "SELECT mt.*, s.tieu_de, dg.ten_docgia 
        FROM MuonTra mt
        JOIN Sach s ON mt.sach_id = s.sach_id
        JOIN DocGia dg ON mt.docgia_id = dg.docgia_id
        ORDER BY mt.ngay_muon DESC";
$stmt = $conn->query($sql);
$data = $stmt->fetchAll();

$path = "../../";
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Quản lý Mượn Trả</h3>
        <a href="tao_phieu.php" class="btn btn-primary">Tạo phiếu mượn</a>
    </div>
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Độc giả</th>
                <th>Sách</th>
                <th>Ngày mượn</th>
                <th>Hẹn trả</th>
                <th>Ngày trả</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?= $row['ten_docgia'] ?></td>
                <td><?= $row['tieu_de'] ?></td>
                <td><?= $row['ngay_muon'] ?></td>
                <td><?= $row['ngay_tra_du_kien'] ?></td>
                <td><?= $row['ngay_tra_thuc_te'] ?></td>
                <td>
                    <?php 
                    if($row['trang_thai'] == 'dangmuon') echo '<span class="badge bg-warning">Đang mượn</span>';
                    elseif($row['trang_thai'] == 'datra') echo '<span class="badge bg-success">Đã trả</span>';
                    else echo '<span class="badge bg-danger">Quá hạn</span>';
                    ?>
                </td>
                <td>
                    <?php if($row['trang_thai'] != 'datra'): ?>
                        <a href="tra_sach.php?id=<?= $row['muontra_id'] ?>&sach=<?= $row['sach_id'] ?>" class="btn btn-sm btn-info">Hoàn tất trả</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../../includes/footer.php'; ?>