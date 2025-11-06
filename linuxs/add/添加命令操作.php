<?php
//连接数据库
include '../conn/conn.php';

// 获取要添加的命令的信息
$id=isset($_POST['id'])?$_POST['id']:null;
$ml = $_POST['ml'];
$cs = $_POST['cs'];
$hj = $_POST['hj'];
$mlcs = $_POST['mlcs'];
$classification = $_POST['classification'];
$miaoshu = $_POST['miaoshu'];
$time=date('Y-m-d H:i:s');

// echo $id,$ml,$cs,$hj,$mlcs,$classification,$miaoshu,$time;

//编写预处理sql语句
$sql = "INSERT INTO `linux` VALUES(?, ?, ?, ?, ?, ?, ?, ?)";
//预处理SQL模板
$stmt = mysqli_prepare($link, $sql);
// 参数绑定，并为已经绑定的变量赋值
mysqli_stmt_bind_param($stmt, 'isssssss', $id, $ml, $cs, $hj, $mlcs, $classification, $miaoshu,$time);


if ($ml) {
    // 执行预处理（第1次执行）
    $result = mysqli_stmt_execute($stmt);
    //关闭连接
    mysqli_close($link);

    if ($result) {
        //添加命令成功
        //跳转到提交页
        header("Location:添加命令.html");
    }else{
        exit('添加学生sql语句执行失败。错误信息：' . mysqli_error($link));
    }
}else{
    //添加命令失败
    //输出提示，跳转到首页
    echo "添加学生失败！<br><br>";
    header('Refresh: 3; url=添加命令.html');  //3s后跳转

}



