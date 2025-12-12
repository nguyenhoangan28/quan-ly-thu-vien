<?php
// chi_tiet_sach.php
session_start();
require_once 'config/db.php';

if (!isset($_GET['id'])) header("Location: home.php");
$id = $_GET['id'];

// Lưu ý: Dùng biến $conn (theo file config/db.php đã làm ở các bước trước)
// Nếu bạn đổi tên biến kết nối là $conn thì sửa $conn thành $conn
$stmt = $conn->prepare("SELECT * FROM Sach WHERE sach_id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) die("Sách không tồn tại");

require_once 'includes/guest_header.php';
?>

<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="home.php">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($book['tieu_de']) ?></li>
        </ol>
    </nav>

    <div class="card shadow-lg border-0">
        <div class="row g-0">
            <div class="col-md-4">
                <?php 
                    // --- LOGIC XỬ LÝ ẢNH ---
                    // 1. Tạo đường dẫn ảnh mặc định (Placeholder)
                    $img_url = "https://placehold.co/400x600/2c3e50/FFF?text=" . urlencode(substr($book['tieu_de'], 0, 20));

                    // 2. Kiểm tra nếu trong CSDL có tên ảnh VÀ file ảnh tồn tại trên server
                    if (!empty($book['hinh_anh']) && file_exists('assets/uploads/' . $book['hinh_anh'])) {
                        $img_url = 'assets/uploads/' . $book['hinh_anh'];
                    }
                ?>
                <img src="<?= $img_url ?>" class="img-fluid rounded-start w-100" style="height: 100%; object-fit: cover; min-height: 400px;" alt="<?= htmlspecialchars($book['tieu_de']) ?>">
            </div>
            
            <div class="col-md-8">
                <div class="card-body p-5">
                    <h1 class="card-title fw-bold text-primary mb-3"><?= htmlspecialchars($book['tieu_de']) ?></h1>
                    
                    <table class="table table-borderless mt-4">
                        <tr>
                            <th style="width: 150px;">Tác giả:</th>
                            <td><?= htmlspecialchars($book['tac_gia']) ?></td>
                        </tr>
                        <tr>
                            <th>Nhà xuất bản:</th>
                            <td><?= htmlspecialchars($book['nha_xuat_ban']) ?></td>
                        </tr>
                        <tr>
                            <th>Năm xuất bản:</th>
                            <td><?= $book['nam_xuat_ban'] ?></td>
                        </tr>
                        <tr>
                            <th>Tình trạng:</th>
                            <td>
                                <?php if($book['so_luong_con_lai'] > 0): ?>
                                    <span class="badge bg-success fs-6">Có sẵn tại thư viện</span>
                                    <span class="ms-2 text-muted small">(Còn <?= $book['so_luong_con_lai'] ?> cuốn)</span>
                                <?php else: ?>
                                    <span class="badge bg-danger fs-6">Tạm hết</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>

                    <div class="alert alert-info mt-3">
                        <i class="fa-solid fa-info-circle"></i> 
                        Bạn muốn mượn sách này? Hãy mang thẻ độc giả đến thư viện để mượn trực tiếp nhé!
                    </div>

                    <a href="home.php" class="btn btn-secondary mt-3"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="/QLThuVien/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>