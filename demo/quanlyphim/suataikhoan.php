<?php
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)
    // TỰ THÊM: thầy chưa làm chức năng Sửa (link Sửa đang là href="#").
    // Trang này được include trong index.php (index.php?trang=suataikhoan&id=...)
    // (int) ép id thành số nguyên, nên không thể chèn câu SQL lạ qua URL.
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    // 1. Bấm nút Lưu: cập nhật dữ liệu
    if(isset($_POST['tenDangNhap']) &&
        isset($_POST['matKhau']) &&
        isset($_POST['email']) &&
        isset($_POST['soDienThoai'])){
            $tenDangNhap = mysqli_real_escape_string($conn, $_POST['tenDangNhap']);
            $matKhau = mysqli_real_escape_string($conn, $_POST['matKhau']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $soDienThoai = mysqli_real_escape_string($conn, $_POST['soDienThoai']);

            if(!empty($tenDangNhap) && !empty($email) && !empty($soDienThoai)){
                if(!empty($matKhau)){
                    // Có nhập mật khẩu mới thì đổi cả mật khẩu
                    $sql = "UPDATE `nguoi_dung` SET `ten_dang_nhap` = '$tenDangNhap', `mat_khau` = '$matKhau', `email` = '$email', `so_dien_thoai` = '$soDienThoai' WHERE `id` = $id";
                } else {
                    // Bỏ trống ô mật khẩu thì giữ mật khẩu cũ
                    $sql = "UPDATE `nguoi_dung` SET `ten_dang_nhap` = '$tenDangNhap', `email` = '$email', `so_dien_thoai` = '$soDienThoai' WHERE `id` = $id";
                }

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=taikhoan");
                    exit;
                } else {
                    echo "<p class='loi'>Sửa không thành công! Có thể tên đăng nhập đã tồn tại.</p>";
                }
            } else {
                echo "<p class='loi'>Vui lòng nhập đầy đủ thông tin!</p>";
            }
        }

    // 2. Lấy dữ liệu cũ để điền sẵn vào form
    $sql = "SELECT * FROM `nguoi_dung` WHERE `id` = $id";
    $ketQua = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($ketQua);

    if(!$row){
        echo "<p class='loi'>Không tìm thấy tài khoản!</p>";
    } else {
?>
<h1>Sửa tài khoản</h1>
<!-- htmlspecialchars: để dấu " trong dữ liệu không làm hỏng thuộc tính value -->
<form action="index.php?trang=suataikhoan&id=<?php echo $id ?>" method="POST">
    <div>
        <p>Tên đăng nhập</p>
        <input name="tenDangNhap" type="text" value="<?php echo htmlspecialchars($row['ten_dang_nhap']) ?>">
    </div>
    <div>
        <p>Mật khẩu mới (bỏ trống nếu không đổi)</p>
        <input name="matKhau" type="password">
    </div>
    <div>
        <p>Email</p>
        <input name="email" type="email" value="<?php echo htmlspecialchars($row['email']) ?>">
    </div>
    <div>
        <p>Số điện thoại</p>
        <input name="soDienThoai" type="tel" value="<?php echo htmlspecialchars($row['so_dien_thoai']) ?>">
    </div>
    <div>
        <br>
        <button>Lưu</button>
    </div>
</form>
<?php
    }
?>
<p><a href="index.php?trang=taikhoan">Quay lại danh sách</a></p>
