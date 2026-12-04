<?php /** @var mysqli $conn */ ?>
<!-- Trang này được include trong index.php (index.php?trang=taikhoan), dùng $conn của index.php -->
<a href="index.php?trang=themmoitaikhoan">+ Thêm mới</a>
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
            <a href="index.php?trang=suataikhoan&id=<?php echo $row['id'] ?>">Sửa</a>
            <a class="xoa" href="index.php?trang=xoataikhoan&id=<?php echo $row['id'] ?>"
               onclick="return confirm('Bạn chắc chắn muốn xóa tài khoản này?')">Xóa</a>
        </td>
    </tr>
    <?php
        }
    ?>
</table>
