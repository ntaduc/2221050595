<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM `nguoi_dung` WHERE id = '$id'";
    mysqli_query($conn, $sql);
}
header("location: index.php?trang=taikhoan");
exit();
?>