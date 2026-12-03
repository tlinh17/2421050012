<?php
    //1.Session
    session_start(); //Bắt đầu session
    $_SESSION['name'] = "user";

    echo "Session name: " .  $_SESSION['name'];

    //2.Cookie
    $cookieName = "user";
    $cookieValue = "ThaoLinh";

    setcookie($cookieName, $cookieValue, time() + 86400, "/"); //Thời gian sống của cookie là 86400h
    if(isset($_COOKIE[$cookieName])) {
        echo "cookie đã tồn tại";
    } else {
        echo "Cookie chưa được thiết lập!";
    }
?>