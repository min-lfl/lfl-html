<?php
$host = "121.41.65.194";
$userName = "root";
$password = "197811";
$database = "linuxs";
$link = mysqli_connect($host,$userName,$password,$database);
if (mysqli_connect_error()){
    echo "连接错误：".mysqli_connect_error();
}
$link->set_charset("utf8");
?>

