<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    body {
        /* background-image: url(student.jpg); */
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
    form{
        margin-left: 366px;
    }
    td span{
        vertical-align: middle;
    }
    .an{
        width: 157px;
        height: 50px;
        background-color: black;
        color: green;
        border: 1px solid green;
        border-radius: 5px;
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
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        color: green;
        background-color:black;

    }
    /* 日期输入框本体标签样式 */
    .date{
        color: green;
        border: 1px solid green;
        /* 设置圆角的大小 */
        border-radius: 5px;
        width: 100px;
        line-height: 20px;
    }
    /* 日期输入框文字面板 */
    .date::-webkit-datetime-edit{
        background-color: black;
    }
    /* 日期输入框右边小图标 */
    .date::-webkit-calendar-picker-indicator{
        display: block;
        height: 18px;
        background-color: green;
    }

    /* 删除按钮和修改按钮的样式 */
    .sgai{
        color: rgb(0, 160, 0);
        font-size: 19px;
        font-family: 宋体;
    }
    /* 悬于删除按钮上时 */
    .sgai:hover{
        color: rgb(0, 250, 0);
    }
    *{
        color: green;
    }
    </style>
</head>
<body>
    <div class="wrapper">
        <h1>命令查询</h1>
        <form action="" method="post">
        <table border="1" style="text-align: center;">
            <tr>
                <th>命令本身:<input type="text" name="ml"></th>
                <th>命令参数:<input type="text" name="cs"></th>
            </tr>
            <tr>
                <th>运行环境:<input type="text" name="hj"></th>
                <th>命令分类:<input type="text" name="classification"></th>
            </tr>
            <tr>
                <th colspan="2"><span>命令描述:</span><textarea name="miaoshu" id="" cols="54" rows="3" style="vertical-align: middle;"></textarea></th>
            </tr>
            <tr>
                <th colspan="2">记载时间范围:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="date" class="date" name="oldtime">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-->&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="date" class="date" name="neotime"></th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            </tr>
        </table>
        <input type="button" onClick="javascript :history.back(-1);" value="返回" class="an">
        <input type="reset" value="重置" class="an">
        <input type="submit" value="查询" class="an">
        </form>
        <?php
            //这个是控制显示php报错是否显示的语句，取消注释就是显示，使用是注释起来默认隐藏报错为了美观
            //error_reporting(E_ALL);
            //ini_set('display_errors', 1);

            //引入我的数据库专属连接
            include '../conn/conn.php';
    
            // 获取要搜索的命令的信息,(未提交表单时为空值)
            $ml = isset($_POST['ml'])?$_POST['ml']:null;
            $cs = $_POST['cs'];
            $hj = $_POST['hj'];
            $mlcs = $_POST['mlcs'];
            $classification = $_POST['classification'];
            $miaoshu = $_POST['miaoshu'];
            // 获取时间区间信息
            $oldtime=$_POST['oldtime']!=null?$_POST['oldtime']." 00:00:00":$_POST['oldtime'];
            $neotime=$_POST['neotime']!=null?$_POST['neotime']." 00:00:00":$_POST['neotime'];
        
            $sql = "SELECT * FROM `linux`
                WHERE
                命令本身 LIKE '%{$ml}%' AND
                命令参数 LIKE '%{$cs}%' AND
                运行环境 LIKE '%{$hj}%' AND
                命令分类 LIKE '%{$classification}%' AND
                命令描述 LIKE '%{$miaoshu}%';";

            //测试语句
            //echo $sql
            //$sql = "SELECT * FROM `linux`";


            // 在查询语句末尾添加日期区间
            if ($oldtime != null){
                // 去掉分号再连接
                $sql = substr($sql, 0, strlen($sql) - 1);
                $sql=$sql." and 记载时间 >= '{$oldtime}';";
            }
            if ($neotime != null){
                $sql = substr($sql, 0, strlen($sql) - 1);
                $sql=$sql." and 记载时间 <= '{$neotime}';";
            }
            // 执行$sql里的命令查询整张表，返回给$result变量
            $result =  mysqli_query($link,$sql);
        
            if (!$result){
                echo "你的查询语句是：",$sql,"<br>";
                exit('查询sql语句执行失败。错误信息：'.mysqli_error($link));// 获取错误信息
            }

            
            //这个地方因为缺少mysqli库所以用下面这段等价替换$data = mysqli_fetch_all($result,MYSQLI_ASSOC);
            $data = []; 
            // 使用 while 循环遍历结果集
            while ($row = mysqli_fetch_assoc($result)) {
                // 将每一行添加到 $data 数组中
                $data[] = $row;
            }
        ?>
        <div style="height: 40px; text-align: center;">现在查询的是：
        <?php
            if($_POST['ml']!=null){
                echo "命令本身={$_POST['ml']} ";
            }
            if($_POST['cs']!=null){
                echo "命令参数={$_POST['cs']} ";
            }
            if($_POST['hj']!=null){
                echo "运行环境={$_POST['hj']} ";
            }
            if($_POST['classification']!=null){
                echo "命令分类={$_POST['classification']} ";
            }
            if($_POST['miaoshu']!=null){
                echo "命令描述={$_POST['miaoshu']} ";
            }
            if($_POST['oldtime']!=null){
                echo "时间大于={$_POST['oldtime']} ";
            }
            if($_POST['neotime']!=null){
                echo "时间小于={$_POST['neotime']} ";
            }
        ?>
        所有命令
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
                    <a href='javascript:del({$arr['序号']})' class='sgai'>删除</a>
                    <a href='../change/edit.php?id={$arr['序号']}' class='sgai'>修改</a>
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

