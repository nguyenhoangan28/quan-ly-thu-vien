-- 1. Tạo Database (Nếu chưa có) và chọn sử dụng
CREATE DATABASE IF NOT EXISTS qlthuvien CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qlthuvien;

-- =============================================
-- 2. TẠO CÁC BẢNG (TABLES)
-- =============================================

-- Bảng Users (Quản trị viên)
CREATE TABLE IF NOT EXISTS Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'thuthu') DEFAULT 'admin',
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng Sach (Sách)
CREATE TABLE IF NOT EXISTS Sach (
    sach_id INT AUTO_INCREMENT PRIMARY KEY,
    tieu_de VARCHAR(255) NOT NULL,
    tac_gia VARCHAR(100),
    nha_xuat_ban VARCHAR(100),
    nam_xuat_ban INT,
    tong_so_luong INT NOT NULL DEFAULT 0,
    so_luong_con_lai INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng DocGia (Độc giả)
CREATE TABLE IF NOT EXISTS DocGia (
    docgia_id INT AUTO_INCREMENT PRIMARY KEY,
    ma_the VARCHAR(20) NOT NULL UNIQUE,
    ten_docgia VARCHAR(100) NOT NULL,
    ngay_sinh DATE,
    gioi_tinh ENUM('Nam', 'Nu', 'Khac'),
    dia_chi VARCHAR(255),
    sdt VARCHAR(15),
    ngay_lap_the DATE NOT NULL DEFAULT CURRENT_DATE
);

-- Bảng MuonTra (Quản lý mượn trả)
CREATE TABLE IF NOT EXISTS MuonTra (
    muontra_id INT AUTO_INCREMENT PRIMARY KEY,
    docgia_id INT NOT NULL,
    sach_id INT NOT NULL,
    ngay_muon DATE NOT NULL DEFAULT CURRENT_DATE,
    ngay_tra_du_kien DATE NOT NULL,
    ngay_tra_thuc_te DATE NULL,
    trang_thai ENUM('dangmuon', 'datra', 'quahan') DEFAULT 'dangmuon',
    ghi_chu TEXT,
    
    -- Tạo khóa ngoại
    FOREIGN KEY (docgia_id) REFERENCES DocGia(docgia_id) ON DELETE CASCADE,
    FOREIGN KEY (sach_id) REFERENCES Sach(sach_id) ON DELETE CASCADE
);

-- =============================================
-- 3. THÊM DỮ LIỆU MẪU (SEED DATA)
-- =============================================

-- A. Thêm tài khoản Admin
-- Username: admin
-- Password: 123456 (Hash bên dưới là mã hóa của 123456)
INSERT INTO Users (username, password_hash, full_name, role, email) VALUES 
('admin', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Quản Trị Viên', 'admin', 'admin@library.com');

-- B. Thêm Sách mẫu
INSERT INTO Sach (tieu_de, tac_gia, nha_xuat_ban, nam_xuat_ban, tong_so_luong, so_luong_con_lai) VALUES 
('Lập trình PHP & MySQL', 'Nguyễn Văn A', 'NXB Giáo Dục', 2023, 10, 10),
('Clean Code - Mã Sạch', 'Robert C. Martin', 'NXB Công Nghệ', 2020, 5, 4),
('Nhà Giả Kim', 'Paulo Coelho', 'NXB Văn Học', 2018, 20, 19),
('Dế Mèn Phiêu Lưu Ký', 'Tô Hoài', 'NXB Kim Đồng', 2019, 15, 15),
('Giải tích 1', 'Bộ Giáo Dục', 'NXB Giáo Dục', 2022, 50, 48);

-- C. Thêm Độc giả mẫu
INSERT INTO DocGia (ma_the, ten_docgia, ngay_sinh, gioi_tinh, dia_chi, sdt, ngay_lap_the) VALUES 
('DG001', 'Trần Văn B', '2000-01-01', 'Nam', 'Hà Nội', '0987654321', '2023-01-01'),
('DG002', 'Lê Thị C', '2001-05-20', 'Nu', 'TP.HCM', '0912345678', '2023-02-15'),
('DG003', 'Phạm Văn D', '1999-12-12', 'Nam', 'Đà Nẵng', '0909090909', '2023-03-10');

-- D. Thêm dữ liệu Mượn Trả mẫu
-- Lưu ý: ID sách và ID độc giả phải khớp với dữ liệu bên trên
INSERT INTO MuonTra (docgia_id, sach_id, ngay_muon, ngay_tra_du_kien, trang_thai) VALUES 
(1, 2, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'dangmuon'), -- Đang mượn
(2, 3, '2023-10-01', '2023-10-08', 'quahan'), -- Quá hạn (giả lập ngày cũ)
(3, 5, '2023-11-01', '2023-11-08', 'datra'); -- Đã trả
-- Update ngày trả thực tế cho phiếu đã trả
UPDATE MuonTra SET ngay_tra_thuc_te = '2023-11-05' WHERE trang_thai = 'datra';