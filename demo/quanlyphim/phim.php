<?php /** @var mysqli $conn */ ?>
<!-- TỰ THÊM: thầy mới đặt link "Phim" trên menu, chưa có code. -->
<!-- Trang này được include trong index.php (index.php?trang=phim) -->
<a href="index.php?trang=themmoiphim">+ Thêm mới</a>
<h1>Danh sách phim</h1>
<table>
    <tr>
        <th>id</th>
        <th>Tên phim</th>
        <th>Đạo diễn</th>
        <th>Năm phát hành</th>
        <th>Thể loại</th>
        <th>Chức năng</th>
    </tr>
    <?php
        // LEFT JOIN: ghép bảng phim với bảng the_loai để lấy tên thể loại.
        // Dùng LEFT JOIN (không dùng JOIN) để phim chưa có thể loại vẫn hiện ra.
        $sql = "SELECT phim.*, the_loai.ten_the_loai
                FROM phim
                LEFT JOIN the_loai ON phim.the_loai_id = the_loai.id
                ORDER BY phim.id";
        $ketQua = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($ketQua)){
    ?>
    <tr>
        <td><?php echo $row['id'] ?></td>
        <td><?php echo $row['ten_phim'] ?></td>
        <td><?php echo $row['dao_dien'] ?></td>
        <td><?php echo $row['nam_phat_hanh'] ?></td>
        <td><?php echo $row['ten_the_loai'] ?? "(chưa phân loại)" ?></td>
        <td>
            <a href="index.php?trang=suaphim&id=<?php echo $row['id'] ?>">Sửa</a>
            <a class="xoa" href="index.php?trang=xoaphim&id=<?php echo $row['id'] ?>"
               onclick="return confirm('Bạn chắc chắn muốn xóa phim này?')">Xóa</a>
        </td>
    </tr>
    <?php
        }
    ?>
</table>
