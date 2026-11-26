<?php
    // 1. Session
    session_start(); //bắt đàu session
    $_SESSION['Name'] = "user";

    echo "Session Name: " . $_SESSION['Name'];

    // 2.Cookie
    $cookieName = "user";
    $cookieValue = "Anh Đức";

    setcookie($cookieName, $cookieValue, time() + 86400, "/");
    if(isset($_COOKIE[$cookieName])) {
        echo "Cookie đã tồn tại";
    }
    else {
        echo "Cookie chưa được thiết lập";
    }
?>