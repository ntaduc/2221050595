<?php
    // Thông tin kết nối mặc định của Laragon (và XAMPP): tài khoản root, mật khẩu để trống.
    // Nếu MySQL của bạn có mật khẩu thì sửa lại $password.
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "quanlyphim";

    // Từ PHP 8.1, mysqli báo lỗi bằng exception (dừng hẳn trang).
    // Tắt đi để mysqli_query() trả về false khi lỗi, đúng với cách viết
    // if(mysqli_query(...)) { ... } else { echo "..."; } trong bài.
    mysqli_report(MYSQLI_REPORT_OFF);

    // Tạo kết nối
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Kiểm tra kết nối
    if (!$conn) {
        die("Kết nối thất bại: " . mysqli_connect_error());
    }

    // Để lưu và hiển thị đúng tiếng Việt
    mysqli_set_charset($conn, "utf8mb4");

    // Không echo "Connected successfully" ở đây: chữ in ra sẽ làm header() bị lỗi.
?>
