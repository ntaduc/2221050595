# Quản lý phim: đăng nhập và quản lý tài khoản (PHP + MySQL)

Code dựng lại từ các đoạn code thầy gửi. Đã sửa các lỗi được nêu trong bài giảng và tự thêm những phần còn thiếu.

## Cách chạy trên Laragon

1. Mở Laragon, bấm **Start All** để chạy web server và MySQL.
2. Tạo CSDL: bấm nút **Database** trong Laragon để mở HeidiSQL, chọn **File → Run SQL file...**, chọn file `database.sql`.
   File này tự tạo CSDL `quanlyphim` với 3 bảng và dữ liệu mẫu.
   (Nếu dùng phpMyAdmin: tab **Import** → chọn `database.sql` → **Go**.)
3. Mở trang đăng nhập, dùng `admin` / `123`:
   - Thư mục `quanlyphim` nằm ngay trong Document Root của Laragon: http://localhost/quanlyphim/dangnhap.php
     (hoặc http://quanlyphim.test/dangnhap.php nếu bật Auto virtual hosts).
   - Nằm sâu hơn thì thêm tên các thư mục cha vào đường dẫn.

Laragon mặc định dùng MySQL tài khoản `root`, mật khẩu để trống, đúng như `connect.php`.
Nếu bạn đã đặt mật khẩu cho MySQL thì sửa biến `$password` trong `connect.php`.

## Các file

| File | Nguồn | Vai trò |
| --- | --- | --- |
| database.sql | Tự thêm | Tạo CSDL, 3 bảng `nguoi_dung`, `the_loai`, `phim` và dữ liệu mẫu |
| connect.php | Của thầy, đã sửa | Kết nối MySQL |
| dangnhap.php | Của thầy, đã sửa | Form đăng nhập và kiểm tra tài khoản |
| index.php | Của thầy, đã sửa | Kiểm tra đăng nhập, menu, nạp trang con theo `?trang=` |
| taikhoan.php | Của thầy, đã sửa | Danh sách tài khoản |
| themmoitaikhoan.php | Của thầy, đã sửa | Thêm tài khoản |
| xoataikhoan.php | Của thầy, đã sửa | Xóa tài khoản |
| suataikhoan.php | Tự thêm | Sửa tài khoản (thầy chưa làm, link Sửa đang là `#`) |
| theloai.php, themmoitheloai.php, suatheloai.php, xoatheloai.php | Tự thêm | Danh sách, thêm, sửa, xóa thể loại |
| phim.php, themmoiphim.php, suaphim.php, xoaphim.php | Tự thêm | Danh sách, thêm, sửa, xóa phim |

Các file tự thêm viết theo đúng khuôn của file tài khoản, nên đọc xong phần tài khoản là đọc được phần phim và thể loại.

## Những gì đã sửa so với code của thầy

1. `index.php`: thêm `include('connect.php')` ở đầu. Trước đó các trang con dùng `$conn` mà chưa có.
2. `index.php`: sửa điều kiện kiểm tra session thành `!isset(...) || ... != "sucses"`.
3. `index.php`: đưa `session_start()` và phần kiểm tra lên trên cùng, thêm `ob_start()` để `header()` ở các trang con chạy được dù menu đã in ra.
4. `connect.php`: bỏ `echo "Connected successfully"`; thêm `mysqli_set_charset` để hiện đúng tiếng Việt; thêm `mysqli_report(MYSQLI_REPORT_OFF)` để `mysqli_query()` trả về `false` khi lỗi (từ PHP 8.1 nó dừng hẳn trang).
5. Thêm `exit;` sau mọi `header()`.
6. Chống SQL injection bằng `mysqli_real_escape_string()` cho chữ và `(int)` cho số, vẫn giữ cách viết câu SQL như của thầy.
7. Thêm hộp xác nhận trước khi xóa (`onclick="return confirm(...)"`).
8. Trang con (taikhoan.php, ...) chỉ còn phần nội dung, không còn `<!DOCTYPE html>`, `<head>`, `<body>` riêng, vì chúng được `include` vào giữa trang index.php. CSS dùng chung đặt trong index.php.

Mật khẩu vẫn lưu dạng chữ thường để giống bài của thầy. Làm bài thật thì nên dùng `password_hash()` và `password_verify()`.

## Tài khoản mẫu

| Tên đăng nhập | Mật khẩu |
| --- | --- |
| admin | 123 |
| nguyenvana | 456 |
| tranthib | 789 |
