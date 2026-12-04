<?php
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)
    // TỰ THÊM. Trang này được include trong index.php (index.php?trang=themmoiphim)
    if(isset($_POST['tenPhim']) &&
        isset($_POST['daoDien']) &&
        isset($_POST['namPhatHanh']) &&
        isset($_POST['theLoaiId'])){
            $tenPhim = mysqli_real_escape_string($conn, $_POST['tenPhim']);
            $daoDien = mysqli_real_escape_string($conn, $_POST['daoDien']);
            $namPhatHanh = (int)$_POST['namPhatHanh'];   // năm là số nguyên
            $theLoaiId = (int)$_POST['theLoaiId'];       // id thể loại là số nguyên

            if(!empty($tenPhim) &&
            !empty($daoDien) &&
            !empty($namPhatHanh) &&
            !empty($theLoaiId)){
                $sql = "INSERT INTO `phim`(`ten_phim`, `dao_dien`, `nam_phat_hanh`, `the_loai_id`) VALUES ('$tenPhim', '$daoDien', $namPhatHanh, $theLoaiId)";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=phim");
                    exit;
                } else {
                    echo "<p class='loi'>Thêm không thành công!</p>";
                }
            } else {
                echo "<p class='loi'>Vui lòng nhập đầy đủ thông tin!</p>";
            }
        }
?>
<h1>Thêm mới phim</h1>
<form action="index.php?trang=themmoiphim" method="POST">
    <div>
        <p>Tên phim</p>
        <input name="tenPhim" type="text">
    </div>
    <div>
        <p>Đạo diễn</p>
        <input name="daoDien" type="text">
    </div>
    <div>
        <p>Năm phát hành</p>
        <input name="namPhatHanh" type="number" min="1900" max="2100">
    </div>
    <div>
        <p>Thể loại</p>
        <!-- Danh sách thể loại lấy từ bảng the_loai: value là id, chữ hiện ra là tên -->
        <select name="theLoaiId">
            <option value="">-- Chọn thể loại --</option>
            <?php
                $sql = "select * from the_loai";
                $ketQua = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($ketQua)){
            ?>
            <option value="<?php echo $row['id'] ?>"><?php echo $row['ten_the_loai'] ?></option>
            <?php
                }
            ?>
        </select>
    </div>
    <div>
        <br>
        <button>Thêm</button>
    </div>
</form>
<p><a href="index.php?trang=phim">Quay lại danh sách</a></p>
