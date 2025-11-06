<?php
include '../conn/conn.php';
$id = $_GET['id'];
$sql = "DELETE FROM linux where 序号={$id}";
// echo $sql;
$result = mysqli_query($link,$sql);
if (!$result){
    exit('sql语句执行失败。错误信息：'.mysqli_error($link));  // 获取错误信息
}
header("Location:../index.php");

?>