<?php
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)
    // TỰ THÊM. Trang này được include trong index.php (index.php?trang=xoatheloai&id=...)
    // Phim thuộc thể loại bị xóa sẽ tự thành NULL (chưa phân loại), do ON DELETE SET NULL trong database.sql
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $sql = "DELETE FROM `the_loai` WHERE `id` = $id";
    mysqli_query($conn, $sql);

    header("location: index.php?trang=theloai");
    exit;
?>
