<?php
    $tenDangNhap = $_POST['tenDangNhap'];
    $matKhau = $_POST['matKhau'];
    
    if($tenDangNhap == "admin" && $matKhau == "123"){
        echo "Đăng nhập thành công";
    }else{
        echo "Tên đăng nhập hoặc mật khẩu không chính xác";
    }
?>


<?php
    if(isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])){
        $tenDangNhap = $_POST['tenDangNhap'];
        $matKhau = $_POST['matKhau'];
    
        if($tenDangNhap == "admin" && $matKhau == "123"){
            // echo "Đăng nhập thành công";
            header('location: index.php');
        } else {
            echo "Tên đăng nhập hoặc mật khẩu không chính xác";
        }
    }
?>


<?php
    if(isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])){
        $tenDangNhap = $_POST['tenDangNhap'];
        $matKhau = $_POST['matKhau'];
    
        if($tenDangNhap == "admin" && $matKhau == "123"){
            //echo "Đăng nhập thành công";
            session_start();
            $_SESSION['dangNhapThanhCong'] = "sucses";
            header('location: index.php');
        } else {
            echo "Tên đăng nhập hoặc mật khẩu không chính xác";
        }
    }
?>


<?php
    if(isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])){
        $tenDangNhap = $_POST['tenDangNhap'];
        $matKhau = $_POST['matKhau'];
    
        if($tenDangNhap == "admin" && $matKhau == "123"){
            //echo "Đăng nhập thành công";
            session_start();
            $_SESSION['dangNhapThanhCong'] = "sucses";
            header('location: index.php');
        } else {
            echo "Tên đăng nhập hoặc mật khẩu không chính xác";
        }
    }
?>


<?php
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "mydb";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";
?>


<?php
    include('connect.php');
    if(isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])){
        $tenDangNhap = $_POST['tenDangNhap'];
        $matKhau = $_POST['matKhau'];

        $sql = "SELECT * FROM `nguoi_dung` WHERE `ten_dang_nhap` = '$tenDangNhap'  and `mat_khau`= '$matKhau'";
        if(mysqli_query($conn, $sql)){
            //echo "Đăng nhập thành công";
            session_start();
            $_SESSION['dangNhapThanhCong'] = "sucses";
            header('location: index.php');
        } else {
            echo "Tên đăng nhập hoặc mật khẩu không chính xác";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
</head>
<body>
    <h1>Đăng nhập</h1>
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
           <button>Đăng nhập</button>
        </div>
    </form>
</body>
</html>


<?php
    include('connect.php');
    if(isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])){
        $tenDangNhap = $_POST['tenDangNhap'];
        $matKhau = $_POST['matKhau'];

        $sql = "SELECT * FROM `nguoi_dung` WHERE `ten_dang_nhap` = '$tenDangNhap' and `mat_khau`= '$matKhau'";
        $ketQua = mysqli_query($conn, $sql);
        
        if(mysqli_num_rows($ketQua) > 0){
            //echo "Đăng nhập thành công";
            session_start();
            $_SESSION['dangNhapThanhCong'] = "sucses";
            header('location: index.php');
        } else {
            echo "Tên đăng nhập hoặc mật khẩu không chính xác";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
</head>
<body>
    <h1>Đăng nhập</h1>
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
           <button>Đăng nhập</button>
        </div>
    </form>
</body>
</html>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <style>
        body{
            margin: 0px;
        }
        ul{
            margin: 0px;
        }
        nav{
            background-color: pink;
        }
        ul{
            display: flex;
            gap: 20px;
        }
        li{
            list-style: none;
            padding: 10px;
            a{
                text-decoration: none;
                color: black;
                font-weight: bold;
            }
            a:hover{
                background-color: grey;
            }
        }
    </style>
</head>
<body>
    <?php
        session_start();
        if(!isset($_SESSION['dangNhapThanhCong']) && !$_SESSION['dangNhapThanhCong'] == "sucses"){
            header('location: dangnhap.php');
        }
    ?>
    <nav>
        <ul>
            <li><a href="index.php?trang=taikhoan">Tài khoản</a></li>
            <li><a href="index.php?trang=phim">Phim</a></li>
            <li><a href="index.php?trang=theloai">Thể loại</a></li>
           <li><a href="index.php?trang=dangxuat">Đăng xuất</a></li>
        </ul>
    </nav>
    <?php
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                case "taikhoan":
                    include("taikhoan.php");
                    break;
                case "phim":
                    include("phim.php");
                    break;
                case "theloai":
                    include("theloai.php");
                    break;
                case "dangxuat":
                    session_destroy();
                    header('location: dangnhap.php');
                    break;
            } 
        }
    ?>
</body>
</html>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <h1>Danh sách tài khoản</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Số điện thoại</th>
        </tr>
        <?php
            $sql = "select * from nguoi_dung";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_dang_nhap'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['so_dien_thoai'] ?></td>
        </tr>
        <?php 
             }
        ?>
    </table>
</body>
</html>


<?php
    if(isset($_POST['tenDangNhap']) && 
        isset($_POST['matKhau']) &&
        isset($_POST['email']) &&
        isset($_POST['soDienThoai'])){
            $tenDangNhap = $_POST['tenDangNhap'];
            $matKhau = $_POST['matKhau'];
            $email = $_POST['email'];
            $soDienThoai = $_POST['soDienThoai'];
            if(!empty($tenDangNhap) &&
            !empty($matKhau) &&
            !empty($email) &&
            !empty($soDienThoai)){
                $sql = "INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `email`, `so_dien_thoai`) VALUES ('$tenDangNhap','$matKhau','$email','$soDienThoai')";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=taikhoan");
                }
                else{
                    echo "thêm không thành công!";
                }
            }else{
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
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
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>



case "themmoitaikhoan":
                    include("themmoitaikhoan.php");
                    break;

                    <?php
    $id = $_GET['id'];
    $sql ="DELETE FROM `nguoi_dung` where id = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=taikhoan");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }

        a{
            text-decoration: none;
        }

        .xoa{
            color: red;
        }
    </style>
</head>
<body>
    <a href="index.php?trang=themmoitaikhoan">Thêm mới</a>
    <h1>Danh sách tài khoản</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Số điện thoại</th>
            <th>Chức năng</th>
        </tr>
        <?php
            $sql = "select * from nguoi_dung";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_dang_nhap'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['so_dien_thoai'] ?></td>
            <td>
                <a href="#">Sửa</a>
                <a class="xoa" href="index.php?trang=xoataikhoan&id=<?php echo $row['id'] ?>">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>


case "xoataikhoan":
                    include("xoataikhoan.php");
                    break;