<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';
check_login();

// 1. Thống kê số lượng
$cnt_sach = $conn->query("SELECT COUNT(*) FROM Sach")->fetchColumn();
$cnt_docgia = $conn->query("SELECT COUNT(*) FROM DocGia")->fetchColumn();
$cnt_muon = $conn->query("SELECT COUNT(*) FROM MuonTra WHERE trang_thai='dangmuon'")->fetchColumn();
$cnt_quahan = $conn->query("SELECT COUNT(*) FROM MuonTra WHERE trang_thai='dangmuon' AND ngay_tra_du_kien < CURDATE()")->fetchColumn();

// 2. Lấy Top 5 sách mượn nhiều nhất
$sql_top = "SELECT s.tieu_de, s.tac_gia, COUNT(mt.muontra_id) as so_lan_muon
            FROM MuonTra mt
            JOIN Sach s ON mt.sach_id = s.sach_id
            GROUP BY mt.sach_id, s.tieu_de, s.tac_gia
            ORDER BY so_lan_muon DESC
            LIMIT 5";
$stmt_top = $conn->prepare($sql_top);
$stmt_top->execute();
$top_books = $stmt_top->fetchAll();

// 3. Lấy 5 giao dịch mượn mới nhất
$sql_new = "SELECT dg.ten_docgia, s.tieu_de, mt.ngay_muon 
            FROM MuonTra mt 
            JOIN DocGia dg ON mt.docgia_id = dg.docgia_id
            JOIN Sach s ON mt.sach_id = s.sach_id
            ORDER BY mt.ngay_muon DESC LIMIT 5";
$latest_muon = $conn->query($sql_new)->fetchAll();

// Thiết lập đường dẫn và gọi giao diện
$path = "./";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="main-content">
    <h2 class="mb-4">Tổng quan Hệ thống</h2>
    
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card bg-primary text-white p-3 h-100">
                <h4>Tổng Sách</h4>
                <h2 class="fw-bold"><?php echo $cnt_sach; ?></h2>
                <i class="fa-solid fa-book position-absolute end-0 bottom-0 m-3 opacity-25 fa-3x"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white p-3 h-100">
                <h4>Độc giả</h4>
                <h2 class="fw-bold"><?php echo $cnt_docgia; ?></h2>
                <i class="fa-solid fa-users position-absolute end-0 bottom-0 m-3 opacity-25 fa-3x"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark p-3 h-100">
                <h4>Đang Mượn</h4>
                <h2 class="fw-bold"><?php echo $cnt_muon; ?></h2>
                <i class="fa-solid fa-clipboard-list position-absolute end-0 bottom-0 m-3 opacity-25 fa-3x"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white p-3 h-100">
                <h4>Quá Hạn</h4>
                <h2 class="fw-bold"><?php echo $cnt_quahan; ?></h2>
                <i class="fa-solid fa-triangle-exclamation position-absolute end-0 bottom-0 m-3 opacity-25 fa-3x"></i>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-primary"><i class="fa-solid fa-ranking-star"></i> Top Sách mượn nhiều</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Top</th>
                                <th>Tên Sách</th>
                                <th>Tác Giả</th>
                                <th class="text-center">Lượt mượn</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($top_books) > 0): ?>
                                <?php foreach($top_books as $index => $book): ?>
                                <tr>
                                    <td>
                                        <?php if($index == 0) echo '<span class="badge bg-warning text-dark">1</span>'; 
                                              elseif($index == 1) echo '<span class="badge bg-secondary">2</span>'; 
                                              elseif($index == 2) echo '<span class="badge bg-danger">3</span>'; 
                                              else echo $index + 1; ?>
                                    </td>
                                    <td class="fw-bold"><?= htmlspecialchars($book['tieu_de']) ?></td>
                                    <td><?= htmlspecialchars($book['tac_gia']) ?></td>
                                    <td class="text-center"><span class="badge bg-primary rounded-pill"><?= $book['so_lan_muon'] ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">Chưa có dữ liệu</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-success"><i class="fa-solid fa-clock-rotate-left"></i> Vừa mượn gần đây</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <?php if(count($latest_muon) > 0): ?>
                        <?php foreach($latest_muon as $row): ?>
                        <li class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 text-truncate" style="max-width: 150px;"><?= htmlspecialchars($row['tieu_de']) ?></h6>
                                <small class="text-muted"><?= date('d/m', strtotime($row['ngay_muon'])) ?></small>
                            </div>
                            <small class="text-muted">Bởi: <?= htmlspecialchars($row['ten_docgia']) ?></small>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-center">Chưa có giao dịch nào</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>