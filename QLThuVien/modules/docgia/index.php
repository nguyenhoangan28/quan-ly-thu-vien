<?php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';
check_login();

$stmt = $conn->query("SELECT * FROM DocGia ORDER BY docgia_id DESC");
$readers = $stmt->fetchAll();

$path = "../../";
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Quản lý Độc giả</h3>
        <a href="them.php" class="btn btn-primary">Thêm độc giả</a>
    </div>
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Mã thẻ</th>
                <th>Tên độc giả</th>
                <th>SĐT</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($readers as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['ma_the']) ?></td>
                <td><?= htmlspecialchars($r['ten_docgia']) ?></td>
                <td><?= htmlspecialchars($r['sdt']) ?></td>
                <td>
                    <a href="sua.php?id=<?= $r['docgia_id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                    <a href="xoa.php?id=<?= $r['docgia_id'] ?>" class="btn btn-sm btn-danger">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../../includes/footer.php'; ?>