<style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    tr, th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: left;
    }
    a {
        text-decoration: none;
    }
    .xoa {
        color: red;
        margin-left: 10px;
    }
</style>

<a href="index.php?trang=themmoitaikhoan"><b>+ Thêm mới tài khoản</b></a>
<h1>Danh sách tài khoản</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Tên đăng nhập</th>
        <th>Email</th>
        <th>Số điện thoại</th>
        <th>Chức năng</th>
    </tr>
    <?php
        $sql = "SELECT * FROM nguoi_dung";
        $ketQua = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($ketQua)) {
    ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['ten_dang_nhap']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['so_dien_thoai']; ?></td>
        <td>
            <a href="#">Sửa</a>
            <a class="xoa" onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?');" href="index.php?trang=xoataikhoan&id=<?php echo $row['id']; ?>">Xóa</a>
        </td>
    </tr>
    <?php
        }
    ?>
</table>