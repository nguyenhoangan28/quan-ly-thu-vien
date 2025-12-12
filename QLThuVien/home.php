<?php
// home.php
session_start();
require_once 'config/db.php';

// Xử lý tìm kiếm
$keyword = "";
$sql = "SELECT * FROM Sach ORDER BY sach_id DESC"; // Mặc định lấy hết

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $keyword = $_GET['q'];
    // SỬA: Dùng 2 tên tham số khác nhau (:k1 và :k2)
    $sql = "SELECT * FROM Sach WHERE tieu_de LIKE :k1 OR tac_gia LIKE :k2";
}

$stmt = $conn->prepare($sql);

if ($keyword) {
    // SỬA: Truyền giá trị vào cho cả 2 tham số
    $search_str = "%$keyword%";
    $stmt->execute([
        'k1' => $search_str,
        'k2' => $search_str
    ]);
} else {
    $stmt->execute();
}
$books = $stmt->fetchAll();

// Gọi Header khách
require_once 'includes/guest_header.php';
?>

<section class="hero-section">
    <div class="container">
        <h1 class="display-4 fw-bold">Chào mừng đến với Thư viện</h1>
        <p class="lead mb-4">Khám phá kho tàng tri thức với hàng ngàn cuốn sách hấp dẫn</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="home.php" method="GET" class="d-flex">
                    <input type="text" name="q" class="form-control form-control-lg me-2" placeholder="Nhập tên sách hoặc tác giả..." value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>

<div class="container my-5">
    <h2 class="text-center mb-4 text-primary"><i class="fa-solid fa-book"></i> Sách Mới Cập Nhật</h2>
    
    <?php if (count($books) == 0): ?>
        <div class="alert alert-warning text-center">Không tìm thấy cuốn sách nào!</div>
    <?php endif; ?>

    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($books as $book): ?>
        <div class="col">
            <div class="card h-100 book-card border-0 shadow-sm">
                <?php 
                    // Kiểm tra nếu có ảnh trong DB thì lấy, nếu không thì lấy ảnh placeholder
                    $img_url = !empty($book['hinh_anh']) 
                               ? "assets/uploads/" . $book['hinh_anh'] 
                               : "https://placehold.co/300x400/2c3e50/FFF?text=" . urlencode(substr($book['tieu_de'], 0, 15));
                ?>
                <img src="<?= $img_url ?>" class="card-img-top book-cover" alt="Bìa sách">
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-truncate" title="<?= htmlspecialchars($book['tieu_de']) ?>">
                        <?= htmlspecialchars($book['tieu_de']) ?>
                    </h5>
                    <p class="card-text text-muted mb-1"><i class="fa-solid fa-user-pen"></i> <?= htmlspecialchars($book['tac_gia']) ?></p>
                    <p class="card-text small text-secondary"><i class="fa-solid fa-calendar"></i> <?= $book['nam_xuat_ban'] ?></p>
                    
                    <div class="mt-auto">
                        <?php if($book['so_luong_con_lai'] > 0): ?>
                            <span class="badge bg-success mb-2">Còn <?= $book['so_luong_con_lai'] ?> cuốn</span>
                        <?php else: ?>
                            <span class="badge bg-danger mb-2">Hết sách</span>
                        <?php endif; ?>
                        
                        <a href="chi_tiet_sach.php?id=<?= $book['sach_id'] ?>" class="btn btn-outline-primary w-100 btn-sm">Xem chi tiết</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">© 2025 Hệ thống Quản lý Thư viện</p>
</footer>

<script src="/QLThuVien/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>