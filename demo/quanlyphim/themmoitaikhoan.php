<?php
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)
    // Trang này được include trong index.php (index.php?trang=themmoitaikhoan)
    if(isset($_POST['tenDangNhap']) &&
        isset($_POST['matKhau']) &&
        isset($_POST['email']) &&
        isset($_POST['soDienThoai'])){
            $tenDangNhap = mysqli_real_escape_string($conn, $_POST['tenDangNhap']);
            $matKhau = mysqli_real_escape_string($conn, $_POST['matKhau']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $soDienThoai = mysqli_real_escape_string($conn, $_POST['soDienThoai']);

            if(!empty($tenDangNhap) &&
            !empty($matKhau) &&
            !empty($email) &&
            !empty($soDienThoai)){
                $sql = "INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `email`, `so_dien_thoai`) VALUES ('$tenDangNhap','$matKhau','$email','$soDienThoai')";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=taikhoan");
                    exit;
                }
                else{
                    echo "<p class='loi'>Thêm không thành công! Có thể tên đăng nhập đã tồn tại.</p>";
                }
            }else{
                echo "<p class='loi'>Vui lòng nhập đầy đủ thông tin!</p>";
            }
        }
?>
<h1>Thêm mới tài khoản</h1>
<form action="index.php?trang=themmoitaikhoan" method="POST">
    <div>
        <p>Tên đăng nhập</p>
        <input name="tenDangNhap" type="text">
    </div>
    <div>
        <p>Mật khẩu</p>
        <input name="matKhau" type="password">
    </div>
    <div>
        <p>Email</p>
        <input name="email" type="email">
    </div>
    <div>
        <p>Số điện thoại</p>
        <input name="soDienThoai" type="tel">
    </div>
    <div>
        <br>
        <button>Thêm</button>
    </div>
</form>
<p><a href="index.php?trang=taikhoan">Quay lại danh sách</a></p>
