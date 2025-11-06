<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  include '../conn/conn.php';
  $id = $_GET['id'];
  $sql = "SELECT * FROM linux where 序号={$id}";
  $result = mysqli_query($link,$sql);
  if (!$result){
      exit('查询sql语句执行失败。错误信息：'.mysqli_error($link));  // 获取错误信息
  }

  //下面的语句等效替换此行$data = mysqli_fetch_all($result,MYSQLI_ASSOC);
  // 初始化一个空数组来存储所有行
  $data = [];
 
  // 使用 while 循环遍历结果集
  while ($row = mysqli_fetch_assoc($result)) {
      // 将每一行添加到 $data 数组中
      $data[] = $row;
  }

  foreach ($data as $key=>$value){
      foreach ($value as $k=>$v){
          $arr[$k] = $v;
      }
  }
?>


<html>
<head>
    <meta charset="UTF-8">
    <title>linux命令管理系统</title>
    <style type="text/css">
        body {
            /* background-image: url(../student.jpg); */
            background-color:black;
            background-size: 100%;
        }

        .box {
            display: table;
            margin: 0 auto;
        }

        h2 {
            text-align: center;
        }

        .add {
            margin-bottom: 20px;
        }
        *{
            color: green;
            background-color:black;
        }
    </style>
</head>
<body>


<!--输出定制表单-->
<div class="box">
    <h2>修改命令</h2>
    <div class="add">
        <form action="action_editStudent.php" method="post" enctype="multipart/form-data">
            <table border="1">
            <tr>
                <th>ID(主键)： </th>
                <td><input type="text" name="id" size="25" value="<?php echo $arr["序号"]; ?>" placeholder="选填" readonly="readonly"></td>
            </tr>
            <tr>
                <th>命令本身：</th>
                <td><input type="text" name="ml" size="25" value='<?php echo $arr["命令本身"]; ?>' id="ml"></td>
            </tr>
            <tr>
                <th>命令参数：</th>
                <td><input type="text" name="cs" size="25" value="<?php echo $arr["命令参数"]; ?>" id="cs"></td>
            </tr>
            <tr>
                <th>运行环境：</th>
                <td><input type="text" name="hj" size="25" value="<?php echo $arr["运行环境"]; ?>"></td>
            </tr>
            <tr>
                <th>命令例子：</th>
                <td><input type="text" name="mlcs" size="25" value='<?php echo $arr["命令例子"]; ?>' id="mlcs"></td>
            </tr>
            <tr>
                <th>命令分类：</th>
                <td>
                    <select name="classification">
                        <option <?php if (!$arr["命令分类"]) { echo "selected" ; } ?> value="">--请选择--</option>
                        <option <?php if ($arr["命令分类"]=="文件类" ) { echo "selected" ; } ?> value="文件类">文件类</option>
                        <option <?php if ($arr["命令分类"]=="服务类" ) { echo "selected" ; } ?> value="服务类">服务类</option>
                        <option <?php if ($arr["命令分类"]=="系统类" ) { echo "selected" ; } ?> value="系统类">系统类</option>
                        <option <?php if ($arr["命令分类"]=="用户及权限类" ) { echo "selected" ; } ?> value="用户及权限类">用户及权限类</option>
                        <option <?php if ($arr["命令分类"]=="openstack类" ) { echo "selected" ; } ?> value="openstack类">openstack类</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th>命令描述：</th>
                <td><textarea name="miaoshu" id="" cols="25" rows="6"><?php echo $arr["命令描述"]; ?></textarea></td>
            </tr>
            <tr>
                <th></th>
                <td>
                    <input type="button" onClick="javascript :history.back(-1);" value="返回">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <input type="submit" value="修改">
                </td>
            </tr>
            </table>
        </form>
        <!-- <div>由于序号=主键的唯一性</div><br><div>所以不支持修改序号</div> -->
    </div>
</div>
</body>
</html>
