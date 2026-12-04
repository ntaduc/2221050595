<?php
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)
    // TỰ THÊM. Trang này được include trong index.php (index.php?trang=suaphim&id=...)
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    // 1. Bấm nút Lưu: cập nhật dữ liệu
    if(isset($_POST['tenPhim']) &&
        isset($_POST['daoDien']) &&
        isset($_POST['namPhatHanh']) &&
        isset($_POST['theLoaiId'])){
            $tenPhim = mysqli_real_escape_string($conn, $_POST['tenPhim']);
            $daoDien = mysqli_real_escape_string($conn, $_POST['daoDien']);
            $namPhatHanh = (int)$_POST['namPhatHanh'];
            $theLoaiId = (int)$_POST['theLoaiId'];

            if(!empty($tenPhim) &&
            !empty($daoDien) &&
            !empty($namPhatHanh) &&
            !empty($theLoaiId)){
                $sql = "UPDATE `phim` SET `ten_phim` = '$tenPhim', `dao_dien` = '$daoDien', `nam_phat_hanh` = $namPhatHanh, `the_loai_id` = $theLoaiId WHERE `id` = $id";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=phim");
                    exit;
                } else {
                    echo "<p class='loi'>Sửa không thành công!</p>";
                }
            } else {
                echo "<p class='loi'>Vui lòng nhập đầy đủ thông tin!</p>";
            }
        }

    // 2. Lấy dữ liệu cũ để điền sẵn vào form
    $sql = "SELECT * FROM `phim` WHERE `id` = $id";
    $ketQua = mysqli_query($conn, $sql);
    $phim = mysqli_fetch_assoc($ketQua);

    if(!$phim){
        echo "<p class='loi'>Không tìm thấy phim!</p>";
    } else {
?>
<h1>Sửa phim</h1>
<form action="index.php?trang=suaphim&id=<?php echo $id ?>" method="POST">
    <div>
        <p>Tên phim</p>
        <input name="tenPhim" type="text" value="<?php echo htmlspecialchars($phim['ten_phim']) ?>">
    </div>
    <div>
        <p>Đạo diễn</p>
        <input name="daoDien" type="text" value="<?php echo htmlspecialchars($phim['dao_dien'] ?? "") ?>">
    </div>
    <div>
        <p>Năm phát hành</p>
        <input name="namPhatHanh" type="number" min="1900" max="2100" value="<?php echo $phim['nam_phat_hanh'] ?>">
    </div>
    <div>
        <p>Thể loại</p>
        <select name="theLoaiId">
            <option value="">-- Chọn thể loại --</option>
            <?php
                $sql = "select * from the_loai";
                $ketQua = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($ketQua)){
                    // Thể loại hiện tại của phim thì đánh dấu selected để chọn sẵn
                    $chon = ($row['id'] == $phim['the_loai_id']) ? "selected" : "";
            ?>
            <option value="<?php echo $row['id'] ?>" <?php echo $chon ?>><?php echo $row['ten_the_loai'] ?></option>
            <?php
                }
            ?>
        </select>
    </div>
    <div>
        <br>
        <button>Lưu</button>
    </div>
</form>
<?php
    }
?>
<p><a href="index.php?trang=phim">Quay lại danh sách</a></p>
