<?php
 include '../conn/conn.php';
//  获取修改后的信息
 $id=isset($_POST['id'])?$_POST['id']:null;
 $ml = $_POST['ml'];
 $cs = $_POST['cs'];
 $hj = $_POST['hj'];
 $mlcs = $_POST['mlcs'];
 $classification = $_POST['classification'];
 $miaoshu = $_POST['miaoshu'];
 $time=date('Y-m-d H:i:s');

$sql = "UPDATE `linux` 
			SET 
				`命令本身`= ?, 
				`命令参数`= ?, 
				`运行环境`= ?, 
				`命令例子`= ?, 
				`命令分类`= ?, 
				`命令描述`= ?, 
				`记载时间`= ? 
			WHERE `序号`= ?";
$stmt = mysqli_prepare($link,$sql);
mysqli_stmt_bind_param($stmt,"sssssssi",$ml,$cs,$hj,$mlcs,$classification,$miaoshu,$time,$id);
if ($id){
   $result =  mysqli_stmt_execute($stmt);
   if ($result){
       header("Location:../index.php");
   }else{
       exit('修改命令信息sql语句执行失败。错误信息：' . mysqli_error($link));
   }
}else{
    //修改命令失败
    //输出提示，跳转到首页
    echo "修改命令失败！<br><br>";
    header('Refresh: 3; url=../index.php');  //3s后跳转
}

?>
