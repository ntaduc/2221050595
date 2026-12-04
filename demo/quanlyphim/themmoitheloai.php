<?php
    /** @var mysqli $conn */  // Cho VS Code biết $conn có sẵn (tạo trong connect.php)
    // TỰ THÊM. Trang này được include trong index.php (index.php?trang=themmoitheloai)
    if(isset($_POST['tenTheLoai'])){
        $tenTheLoai = mysqli_real_escape_string($conn, $_POST['tenTheLoai']);

        if(!empty($tenTheLoai)){
            $sql = "INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('$tenTheLoai')";

            if(mysqli_query($conn, $sql)){
                header("location: index.php?trang=theloai");
                exit;
            } else {
                echo "<p class='loi'>Thêm không thành công!</p>";
            }
        } else {
            echo "<p class='loi'>Vui lòng nhập tên thể loại!</p>";
        }
    }
?>
<h1>Thêm mới thể loại</h1>
<form action="index.php?trang=themmoitheloai" method="POST">
    <div>
        <p>Tên thể loại</p>
        <input name="tenTheLoai" type="text">
    </div>
    <div>
        <br>
        <button>Thêm</button>
    </div>
</form>
<p><a href="index.php?trang=theloai">Quay lại danh sách</a></p>
