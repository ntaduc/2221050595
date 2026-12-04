<?php
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)
    // Trang này được include trong index.php (index.php?trang=xoataikhoan&id=...)
    // (int) ép id thành số nguyên, nên không thể chèn câu SQL lạ qua URL.
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $sql = "DELETE FROM `nguoi_dung` WHERE `id` = $id";
    mysqli_query($conn, $sql);

    header("location: index.php?trang=taikhoan");
    exit;
?>
