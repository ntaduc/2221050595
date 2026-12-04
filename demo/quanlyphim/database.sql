-- =============================================================
-- CSDL cho bài "Đăng nhập và quản lý tài khoản với PHP + MySQL"
-- Cách dùng: mở phpMyAdmin -> tab "Nhập" (Import) -> chọn file này -> Thực hiện
--           (hoặc tab SQL -> dán toàn bộ nội dung -> Thực hiện)
--
-- Bảng nguoi_dung: suy ra từ code của thầy.
-- Bảng the_loai và phim: tự thêm, vì code thầy gửi chưa có.
-- =============================================================

CREATE DATABASE IF NOT EXISTS quanlyphim
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE quanlyphim;

-- Xóa bảng cũ (nếu chạy lại file này). Xóa phim trước vì phim tham chiếu the_loai.
DROP TABLE IF EXISTS phim;
DROP TABLE IF EXISTS the_loai;
DROP TABLE IF EXISTS nguoi_dung;

-- -------------------------------------------------------------
-- Bảng tài khoản
-- -------------------------------------------------------------
CREATE TABLE nguoi_dung (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    ten_dang_nhap VARCHAR(50)  NOT NULL UNIQUE,
    mat_khau      VARCHAR(255) NOT NULL,
    email         VARCHAR(100),
    so_dien_thoai VARCHAR(15)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- Bảng thể loại phim
-- -------------------------------------------------------------
CREATE TABLE the_loai (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    ten_the_loai VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- Bảng phim: mỗi phim thuộc một thể loại (the_loai_id)
-- Xóa một thể loại thì phim thuộc thể loại đó thành "chưa phân loại" (NULL)
-- -------------------------------------------------------------
CREATE TABLE phim (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    ten_phim      VARCHAR(200) NOT NULL,
    dao_dien      VARCHAR(100),
    nam_phat_hanh INT,
    the_loai_id   INT,
    FOREIGN KEY (the_loai_id) REFERENCES the_loai(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- Dữ liệu mẫu
-- -------------------------------------------------------------
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, email, so_dien_thoai) VALUES
('admin',    '123', 'admin@gmail.com',    '0901234567'),
('nguyenvana', '456', 'nguyenvana@gmail.com', '0912345678'),
('tranthib',   '789', 'tranthib@gmail.com',   '0987654321');

INSERT INTO the_loai (ten_the_loai) VALUES
('Hành động'),
('Hài'),
('Tình cảm'),
('Hoạt hình'),
('Kinh dị'),
('Khoa học viễn tưởng');

INSERT INTO phim (ten_phim, dao_dien, nam_phat_hanh, the_loai_id) VALUES
('Avengers: Endgame', 'Anthony Russo, Joe Russo', 2019, 1),
('Ở nhà một mình',    'Chris Columbus',           1990, 2),
('Titanic',           'James Cameron',            1997, 3),
('Mắt biếc',          'Victor Vũ',                2019, 3),
('Toy Story',         'John Lasseter',            1995, 4),
('Ám ảnh kinh hoàng', 'James Wan',                2013, 5),
('Kẻ đánh cắp giấc mơ', 'Christopher Nolan',      2010, 6);
