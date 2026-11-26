<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // code php viết ở đây
        // in ra màn hình dùng echo
        echo "Hello! <br>";

        // Biến $tên biến = giá trị
        $hoten = "Anh Đức";
        $tuoi = 22;

        echo $hoten . " " . $tuoi . " tuổi <br>" ;

        $sothunhat = 10;
        $sothuhai = 5;

        // + - * /
        $ketquacong = $sothunhat + $sothuhai;
        echo $ketquacong . "<br>";

        // += -= *= /=
        $sothunhat*=$sothuhai;
        echo $sothunhat . "<br> ";

        // if else
        $diem =10;
        if($diem<4){
            echo "Đạt điểm F <br>";
        }
        elseif($diem>=4 && $diem<5){
            echo "Đạt điểm D <br>";
        }
        elseif($diem>=5 && $diem<6){
            echo "Đạt điểm C <br>";
        }
        elseif($diem>=6 && $diem<8){
            echo "Đạt điểm B <br>";
        }
        else{
            echo "Đạt điểm A <br>";
        }

        // switch case
        $color = "orange";
        switch($color){
            case "red";
                echo "It's red <br>";
                break;
            case "blue";
                echo "It's blue <br>";
                break;
            default;
                echo "No color <br>";
                break;
        }

        // for
        for ($i = 0; $i<10; $i++){
            echo $i ."<br>";
        }

    ?>
</body>
</html>