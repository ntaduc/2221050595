<?php
    ob_start();        // Bộ đệm đầu ra: header() trong các trang con vẫn chạy dù menu đã in ra
    session_start();
    include('connect.php');   // Các trang con dùng chung biến $conn này

    // Chưa đăng nhập (chưa có dấu, hoặc dấu khác "sucses") thì quay về trang đăng nhập
    if(!isset($_SESSION['dangNhapThanhCong']) || $_SESSION['dangNhapThanhCong'] != "sucses"){
        header('location: dangnhap.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <style>
        body{
            margin: 0px;
            font-family: Arial, sans-serif;
        }
        nav{
            background-color: lightblue;
        }
        nav ul{
            margin: 0px;
            padding: 0px 10px;
            display: flex;
            gap: 20px;
        }
        nav li{
            list-style: none;
            padding: 10px;
        }
        nav a{
            color: black;
            font-weight: bold;
        }
        nav a:hover{
            background-color: blue;
            color:white;
        }
        main{
            padding: 10px 20px;
        }
        a{
            text-decoration: none;
        }
        table{
            width: 100%;
            border-collapse: collapse;
        }
        tr, th, td{
            border: 1px solid black;
            padding: 6px;
        }
        .xoa{
            color: red;
        }
        .loi{
            color: red;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php?trang=taikhoan">Tài khoản</a></li>
            <li><a href="index.php?trang=phim">Phim</a></li>
            <li><a href="index.php?trang=theloai">Thể loại</a></li>
            <li><a href="index.php?trang=dangxuat">Đăng xuất</a></li>
        </ul>
    </nav>
    <main>
    <?php
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                // ----- Tài khoản -----
                case "taikhoan":
                    include("taikhoan.php");
                    break;
                case "themmoitaikhoan":
                    include("themmoitaikhoan.php");
                    break;
                case "suataikhoan":
                    include("suataikhoan.php");
                    break;
                case "xoataikhoan":
                    include("xoataikhoan.php");
                    break;

                // ----- Phim -----
                case "phim":
                    include("phim.php");
                    break;
                case "themmoiphim":
                    include("themmoiphim.php");
                    break;
                case "suaphim":
                    include("suaphim.php");
                    break;
                case "xoaphim":
                    include("xoaphim.php");
                    break;

                // ----- Thể loại -----
                case "theloai":
                    include("theloai.php");
                    break;
                case "themmoitheloai":
                    include("themmoitheloai.php");
                    break;
                case "suatheloai":
                    include("suatheloai.php");
                    break;
                case "xoatheloai":
                    include("xoatheloai.php");
                    break;

                // ----- Đăng xuất -----
                case "dangxuat":
                    session_destroy();
                    header('location: dangnhap.php');
                    exit;

                default:
                    echo "<p>Không tìm thấy trang.</p>";
            }
        } else {
            echo "<h1>Xin chào!</h1>";
            echo "<p>Chọn một mục trên menu để bắt đầu.</p>";
        }
    ?>
    </main>
</body>
</html>
