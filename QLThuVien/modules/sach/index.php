<?php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';
check_login();

$stmt = $conn->query("SELECT * FROM Sach ORDER BY sach_id DESC");
$books = $stmt->fetchAll();

$path = "../../";
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Quản lý Sách</h3>
        <a href="them.php" class="btn btn-primary">Thêm sách</a>
    </div>
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>ID</th>
                <tH>Bìa sách</tH>
                <th>Tiêu đề</th>
                <th>Tác giả</th>
                <th>Tổng SL</th>
                <th>Còn lại</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
            <tr>
                <td><?= $book['sach_id'] ?></td>
                <td>
                    <?php if($book['hinh_anh']): ?>
                        <img src="../../assets/uploads/<?= $book['hinh_anh'] ?>" width="50">
                    <?php else: ?>
                        <span class="text-muted">No Image</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($book['tieu_de']) ?></td>
                <td><?= htmlspecialchars($book['tac_gia']) ?></td>
                <td><?= $book['tong_so_luong'] ?></td>
                <td><?= $book['so_luong_con_lai'] ?></td>
                <td>
                    <a href="sua.php?id=<?= $book['sach_id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                    <a href="xoa.php?id=<?= $book['sach_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa sách này?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../../includes/footer.php'; ?>