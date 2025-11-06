<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  include 'conn/conn.php';

  $sql = "SELECT * FROM `linux`";
//   执行$sql里的命令查询整张表，返回给$result变量
  $result =  mysqli_query($link,$sql);
  if (!$result){
      exit('查询sql语句执行失败。错误信息：'.mysqli_error($link));  // 获取错误信息
  }
// 假设 $result 是一个有效的 mysqli 结果集对象
  $data = []; // 初始化一个空数组来存储所有行的关联数组
  
 
// 使用 while 循环和 mysqli_fetch_assoc() 函数逐行获取结果
  while ($row = mysqli_fetch_assoc($result)) {
      $data[] = $row; // 将每一行（关联数组）添加到 $data 数组中
  }
  //print_r($data);
//  查询语句条数, 返回一个结果集
  $sql = "SELECT COUNT(*) FROM `linux`";
  $n =  mysqli_query($link,$sql);
  if (!$n){
      exit('查询数量sql语句执行失败。错误信息：'.mysqli_error($link));  // 获取错误信息
  }
// 从结果集取出一行，作为数组赋值给$num
  $num = mysqli_fetch_assoc($n);
//  print_r($num);
// 把num数组（虽然只存了一个值）转换成变量
  $num = implode($num);
//  echo $num;
?>

<html>
<head>
    <meta charset="UTF-8">
    <title>信息管理系统</title>
</head>
<style type="text/css">
    body {
        /* background-image: url(student.jpg); */
        background-color:black;
        background-size: 100%;
        padding-bottom: 60px;
    }

    .wrapper {
        width: 1200px;
        margin: 20px auto;
    }

    h1 {
        text-align: center;
    }

    .add {
        margin-bottom: 20px;
    }

    .add a {
        text-decoration: none;
        color: #000;
        /* background-color: #00CCFF; */
        background-color:#116e2a;
        padding: 6px;
        border-radius: 5px;
    }
    tr:hover{
        background-color: rgb(25,25,25);
    }
    td {
        text-align: center;
    }

    /* 把描述框控制在两行，鼠标悬停时变大 */
    td .miao{
        max-width: 250px;
        max-height: 41px;
        overflow: hidden;
        transition: max-height 5000ms,color 5000ms;
    }
    td .miao:hover{
        max-height: 2000px;
        color: rgb(0, 180, 0);
    }

    /* 删除按钮和修改按钮的样式 */
    .an{
        color: rgb(0, 160, 0);
        font-size: 19px;
        font-family: 宋体;
    }
    /* 悬于删除按钮上时 */
    .an:hover{
        color: rgb(0, 250, 0);
    }
    *{
        color: green;
    }
</style>
<body>
<div class="wrapper">
    <h1>命令管理系统</h1>
    <div class="add">
        <a href="add/添加命令.html">添加命令</a> 共<?php echo$num ?>条
        <a href="lookup/look.php">查找命令</a>
    </div>
    <table width="1200" border="1">
        <tr>
            <th>序号</th>
            <th>命令本身</th>
            <th>命令参数</th>
            <th>运行环境</th>
            <th>命令例子</th>
            <th>命令分类</th>
            <th>命令描述</th>
            <th>记载时间</th>
            <th>操作</th>
        </tr>
        <?php
          foreach ($data as $key=>$value){
              foreach ($value as $k=>$v){
                  $arr[$k] = $v;
              }
              echo "<tr>";
              echo "<td>{$arr['序号']}</td>";
              echo "<td>{$arr['命令本身']}</td>";
              echo "<td>{$arr['命令参数']}</td>";
              echo "<td>{$arr['运行环境']}</td>";
              echo "<td>{$arr['命令例子']}</td>";
              echo "<td>{$arr['命令分类']}</td>";
              echo "<td><div class='miao'>{$arr['命令描述']}</div></td>";
              echo "<td>{$arr['记载时间']}</td>";
              echo "<td style='width: 100px;'>
                      <a href='javascript:del({$arr['序号']})' class='an'>删除</a>
                      <a href='change/edit.php?id={$arr['序号']}' class='an'>修改</a>
                    </td>";
              echo "</tr>";
          }
          mysqli_close($link);
        ?>

    </table>
</div>
<script type="text/javascript">
    function del(id) {
        let pass = +prompt('删除请输入管理员密码')
        if (pass==197811){
            window.location = "del/action_del.php?id="+id;
        }else{
            alert('密码错误')
        }
    }
    
</script>



</body>
</html>
