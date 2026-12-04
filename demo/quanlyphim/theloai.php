<?php /** @var mysqli $conn */ ?>
<!-- TỰ THÊM: thầy mới đặt link "Thể loại" trên menu, chưa có code. -->
<!-- Trang này được include trong index.php (index.php?trang=theloai) -->
<a href="index.php?trang=themmoitheloai">+ Thêm mới</a>
<h1>Danh sách thể loại</h1>
<table>
    <tr>
        <th>id</th>
        <th>Tên thể loại</th>
        <th>Chức năng</th>
    </tr>
    <?php
        $sql = "select * from the_loai";
        $ketQua = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($ketQua)){
    ?>
    <tr>
        <td><?php echo $row['id'] ?></td>
        <td><?php echo $row['ten_the_loai'] ?></td>
        <td>
            <a href="index.php?trang=suatheloai&id=<?php echo $row['id'] ?>">Sửa</a>
            <a class="xoa" href="index.php?trang=xoatheloai&id=<?php echo $row['id'] ?>"
               onclick="return confirm('Xóa thể loại này? Các phim thuộc thể loại này sẽ thành chưa phân loại.')">Xóa</a>
        </td>
    </tr>
    <?php
        }
    ?>
</table>
