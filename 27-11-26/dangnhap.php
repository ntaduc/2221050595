<?php
session_start();
include('connect.php');

$thongBao = "";
if (isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])) {
    $tenDangNhap = $_POST['tenDangNhap'];
    $matKhau = $_POST['matKhau'];

    $sql = "SELECT * FROM `nguoi_dung` WHERE `ten_dang_nhap` = '$tenDangNhap' AND `mat_khau` = '$matKhau'";
    $ketQua = mysqli_query($conn, $sql);

    if (mysqli_num_rows($ketQua) > 0) {
        $_SESSION['dangNhapThanhCong'] = "sucses";
        header('location: index.php');
        exit();
    } else {
        $thongBao = "Tên đăng nhập hoặc mật khẩu không chính xác";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
</head>
<body>
    <h1>Đăng nhập</h1>
    <?php if ($thongBao != "") echo "<p style='color:red;'>$thongBao</p>"; ?>
    <form action="dangnhap.php" method="POST">
        <div>
            <p>Tên đăng nhập</p>
            <input name="tenDangNhap" type="text" required>
        </div>
        <div>
            <p>Mật khẩu</p>
            <input name="matKhau" type="password" required>
        </div>
        <br>
        <div>
           <button type="submit">Đăng nhập</button>
        </div>
    </form>
</body>
</html>