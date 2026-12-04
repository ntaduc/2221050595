<?php
session_start();
include('connect.php');

if (!isset($_SESSION['dangNhapThanhCong']) || $_SESSION['dangNhapThanhCong'] != "sucses") {
    header('location: dangnhap.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <style>
        body {
            margin: 0px;
            font-family: Arial, sans-serif;
        }
        nav {
            background-color: lightblue;
            color: white;
        }
        ul {
            margin: 0px;
            padding: 0px;
            display: flex;
            gap: 20px;
        }
        li {
            list-style: none;
            padding: 10px;
        }
        li a {
            text-decoration: none;
            font-weight: bold;
            padding: 10px;
        }
        li a:hover {
            background-color: blue;
            color: white;
        }
        .content {
            padding: 20px;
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

    <div class="content">
        <?php
        if (isset($_GET['trang'])) {
            switch ($_GET['trang']) {
                case "taikhoan":
                    include("taikhoan.php");
                    break;
                case "themmoitaikhoan":
                    include("themmoitaikhoan.php");
                    break;
                case "xoataikhoan":
                    include("xoataikhoan.php");
                    break;
                case "phim":
                    echo "<h2>Trang quản lý Phim (Đang phát triển)</h2>";
                    break;
                case "theloai":
                    echo "<h2>Trang quản lý Thể loại (Đang phát triển)</h2>";
                    break;
                case "dangxuat":
                    session_destroy();
                    header('location: dangnhap.php');
                    exit();
                    break;
            }
        } else {
            echo "<h2>Chào mừng đến với trang quản trị! Hãy chọn mục trên menu.</h2>";
        }
        ?>
    </div>
</body>
</html>