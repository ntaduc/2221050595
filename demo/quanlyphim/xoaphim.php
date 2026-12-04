<?php
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)
    // TỰ THÊM. Trang này được include trong index.php (index.php?trang=xoaphim&id=...)
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $sql = "DELETE FROM `phim` WHERE `id` = $id";
    mysqli_query($conn, $sql);

    header("location: index.php?trang=phim");
    exit;
?>
