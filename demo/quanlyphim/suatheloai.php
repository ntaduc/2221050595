<?php
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)
    // TỰ THÊM. Trang này được include trong index.php (index.php?trang=suatheloai&id=...)
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    // 1. Bấm nút Lưu: cập nhật dữ liệu
    if(isset($_POST['tenTheLoai'])){
        $tenTheLoai = mysqli_real_escape_string($conn, $_POST['tenTheLoai']);

        if(!empty($tenTheLoai)){
            $sql = "UPDATE `the_loai` SET `ten_the_loai` = '$tenTheLoai' WHERE `id` = $id";

            if(mysqli_query($conn, $sql)){
                header("location: index.php?trang=theloai");
                exit;
            } else {
                echo "<p class='loi'>Sửa không thành công!</p>";
            }
        } else {
            echo "<p class='loi'>Vui lòng nhập tên thể loại!</p>";
        }
    }

    // 2. Lấy dữ liệu cũ để điền sẵn vào form
    $sql = "SELECT * FROM `the_loai` WHERE `id` = $id";
    $ketQua = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($ketQua);

    if(!$row){
        echo "<p class='loi'>Không tìm thấy thể loại!</p>";
    } else {
?>
<h1>Sửa thể loại</h1>
<form action="index.php?trang=suatheloai&id=<?php echo $id ?>" method="POST">
    <div>
        <p>Tên thể loại</p>
        <input name="tenTheLoai" type="text" value="<?php echo htmlspecialchars($row['ten_the_loai']) ?>">
    </div>
    <div>
        <br>
        <button>Lưu</button>
    </div>
</form>
<?php
    }
?>
<p><a href="index.php?trang=theloai">Quay lại danh sách</a></p>
