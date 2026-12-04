<?php
    session_start();
    include('connect.php');
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)

    // Đã đăng nhập rồi thì vào thẳng trang chủ
    if(isset($_SESSION['dangNhapThanhCong']) && $_SESSION['dangNhapThanhCong'] == "sucses"){
        header('location: index.php');
        exit;
    }

    $thongBao = "";

    if(isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])){
        // mysqli_real_escape_string: thêm dấu \ trước ký tự đặc biệt như ' để chống SQL injection
        $tenDangNhap = mysqli_real_escape_string($conn, $_POST['tenDangNhap']);
        $matKhau = mysqli_real_escape_string($conn, $_POST['matKhau']);

        $sql = "SELECT * FROM `nguoi_dung` WHERE `ten_dang_nhap` = '$tenDangNhap' and `mat_khau` = '$matKhau'";
        $ketQua = mysqli_query($conn, $sql);

        if(mysqli_num_rows($ketQua) > 0){
            $_SESSION['dangNhapThanhCong'] = "sucses";
            header('location: index.php');
            exit;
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
    <style>
        body{ font-family: Arial, sans-serif; margin: 40px; }
        .loi{ color: red; }
    </style>
</head>
<body>
    <h1>Đăng nhập</h1>
    <?php if($thongBao != ""){ ?>
        <p class="loi"><?php echo $thongBao ?></p>
    <?php } ?>
    <form action="dangnhap.php" method="POST">
        <div>
            <p>Tên đăng nhập</p>
            <input name="tenDangNhap" type="text">
        </div>
        <div>
            <p>Mật khẩu</p>
            <input name="matKhau" type="password">
        </div>
        <div>
            <br>
            <button>Đăng nhập</button>
        </div>
    </form>
</body>
</html>
