<?php
if (isset($_POST['tenDangNhap']) && 
    isset($_POST['matKhau']) &&
    isset($_POST['email']) &&
    isset($_POST['soDienThoai'])) {
        
    $tenDangNhap = $_POST['tenDangNhap'];
    $matKhau = $_POST['matKhau'];
    $email = $_POST['email'];
    $soDienThoai = $_POST['soDienThoai'];
    
    if (!empty($tenDangNhap) && !empty($matKhau) && !empty($email) && !empty($soDienThoai)) {
        $sql = "INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `email`, `so_dien_thoai`) 
                VALUES ('$tenDangNhap','$matKhau','$email','$soDienThoai')";

        if (mysqli_query($conn, $sql)) {
            header("location: index.php?trang=taikhoan");
            exit();
        } else {
            echo "<p style='color:red;'>Thêm không thành công!</p>";
        }
    } else {
        echo "<p style='color:red;'>Vui lòng nhập đầy đủ thông tin!</p>";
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
    <br>
    <div>
       <button type="submit">Thêm</button>
    </div>
</form>