<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>www.min-lfl.cn</title>
    <link rel="stylesheet" href="./index.css">
    <link type="text/css" rel="stylesheet" href="musices/css/音乐播放器.css" />
    <link type="text/css" rel="stylesheet" href="img-minio/minio.css" />
    <meta name="viewport" content="width=device-width, user-scalable=yes, initial-scale=0.3, maxmum-scale=1.0, minimum-scale=0.3">
</head>
<body>
    <!-- 网站头部导航栏 -->
    <header>
        <a href="#" id="logo">资源共享</a>
        <ul>
            <li><a href="#" class='active' onclick="alert('现在就是首页了')">首页</a></li>
            <li><a href="sub/联系.html">联系</a></li>
            <li><a href="ftp://121.41.65.194/wj100/">资料</a></li>
            <li><a href="sub/日志.html">更新日志</a></li>
        </ul>
    </header>
    <!-- 中间动态图片 -->
    <section>
        <img src="./images/stars.png" alt="" id="stars">
        <img src="./images/moon.png" alt="" id="moon">
        <img src="./images/mountains_behind.png" alt="" id="mountain_behind">
        <div id="text">lfl的个人网站</div>
        <a href="linuxs/index.php" id="btn">linux命令搜索</a>
        <img src="./images/mountains_front.png" alt="" id="mountain_front">
    </section>
    <!-- 下面的内容组 -->
    <div class="sec">
        <h2>常用功能</h2>
        <div class="big-box">
            <div class="small">
            <span>Linux配置文本</span>
            <ul>
                <li><a href="sub/1.1.html">1.用户登入FTP配置模板</a></li>
                <li><a href="sub/1.2.html">2.DNS主正反配置模板</a></li>
                <li><a href="sub/1.3.html">3.主机DHCP配置模板</a></li>
                <li><a href="sub/1.4.html">4.shell脚本配套模板</a></li>
                <li><a href="sub/1.5.html">5.Web网页配置模板</a></li>
            </ul>
            </div>
            <div class="small">
            <span>软件压缩包的下载</span>
            <ul>
                <li><a href="wj/finalshell_install.exe">1.FinalShell软件下载</a></li>
                <li><a href="wj/Xshell-7.0.0141p.exe">2.Xshell 7软件下载</a></li>
                <li><a href="wj/PxCook_v3.9.960_build_202101211055_x64.exe">3.PxCook软件下载</a></li>
                <li><a href="wj/VSCodeUserSetup-x64-1.66.2.exe">4.Visual Studio Code</a></li>
                <li><a href="wj/python-3.7.0-amd64.exe">5.IDLE Python 3.7下载</a></li>
            </ul>
            </div>
            <div class="small">
            <span>学习文档&工具</span>
            <ul>
                <li class="pdf"><a href="sub/3.1.html">1.openstack笔记</a></li>
                <li class="pdf"><a href="sub/3.2.html">2.php的学习笔记</a></li>
                <li class="pdf"><a href="sub/3.3.html">3.web前端学习笔记</a></li>
                <li class="pdf"><a href="sub/3.4.html">4.python中文指南</a></li>
                <li class="pdf"><a href="sub/3.5.html">5.运维脚本语法规则</a></li>
            </ul>
            </div>
        </div>
        <h2>最近常听</h2>
        <div class="music">
            <div class="liebiao">
                <ul>
                    <li class="gq"><a id="gequ1" class="pink">起风了-权三岁</a></li>
                    <li class="gq"><a id="gequ2" >星河万里-欣缔</a></li>
                    <li class="gq"><a id="gequ3" >东西南北中-东南</a></li>
                    <li class="gq"><a id="gequ4" >明月天涯-五音</a></li>
                    <li class="gq"><a id="gequ5" >最初的梦想-范玮琪</a></li>
                    <li class="gq"><a id="gequ6" >只要平凡-张杰</a></li>
                    <li class="gq"><a id="gequ7" >曹操-林俊杰</a></li>
                    <li class="gq"><a id="gequ8" >天秤座-洛少爷</a></li>
                    <li class="gq"><a id="gequ9" >动物世界-薛之谦</a></li>
                    <li class="gq"><a id="gequ10">消愁(live)-毛不易</a></li>
                    <li class="gq"><a id="gequ11">自娱自乐-金志文</a></li>
                    <li class="gq"><a id="gequ12">山楂树之恋-程佳佳</a></li>
                    <li class="gq"><a id="gequ13">启示录-陈旭</a></li>
                    <li class="gq"><a id="gequ14">哥只是个传说-陈旭</a></li>
                    <li class="gq"><a id="gequ15">曾经的你-许巍</a></li>
                </ul>
            </div>
            <div class="left">
                <img src="musices/img/起风了.jpg" alt="" id="picture">
                <h3 id="title">起风了</h3>
                <audio src="musices/music/起风了.mp3" controls loop id="song"></audio>
            </div>
            <div class="right">
                <p id="lyri">起风了 - 买辣椒也用券
                    <br>词：米果
                    <br>曲：高桥优
                    <br>编曲：池洼浩一 (Kouichi Ikekubo)
                    <br>（未经著作人许可，不得翻唱、翻录或使用）
                    <br>这一路上走走停停
                    <br>顺着少年漂流的痕迹
                    <br>迈出车站的前一刻
                    <br>竟有些犹豫
                    <br>不禁笑这近乡情怯
                    <br>仍无可避免
                    <br>而长野的天
                    <br>依旧那么暖
                    <br>风吹起了从前
                    <br>从前初识这世间
                    <br>万般流连
                    <br>看着天边似在眼前
                    <br>也甘愿赴汤蹈火去走它一遍
                    <br>如今走过这世间
                    <br>万般流连
                    <br>翻过岁月不同侧脸
                    <br>措不及防闯入你的笑颜
                    <br>我曾难自拔于世界之大
                    <br>也沉溺于其中梦话
                    <br>不得真假 不做挣扎 不惧笑话
                    <br>我曾将青春翻涌成她
                    <br>也曾指尖弹出盛夏
                    <br>心之所动 且就随缘去吧
                    <br>逆着光行走 任风吹雨打
                    <br>短短的路走走停停
                    <br>也有了几分的距离
                    <br>不知抚摸的是故事 还是段心情
                    <br>也许期待的不过是 与时间为敌
                    <br>再次看到你
                    <br>微凉晨光里
                    <br>笑得很甜蜜
                    <br>从前初识这世间
                    <br>万般流连
                    <br>看着天边似在眼前
                    <br>也甘愿赴汤蹈火去走它一遍
                    <br>如今走过这世间
                    <br>万般流连
                    <br>翻过岁月不同侧脸
                    <br>措不及防闯入你的笑颜
                    <br>我曾难自拔于世界之大
                    <br>也沉溺于其中梦话
                    <br>不得真假 不做挣扎 不惧笑话
                    <br>我曾将青春翻涌成她
                    <br>也曾指尖弹出盛夏
                    <br>心之所动 且就随缘去吧
                    <br>晚风吹起你鬓间的白发
                    <br>抚平回忆留下的疤
                    <br>你的眼中 明暗交杂 一笑生花
                    <br>暮色遮住你蹒跚的步伐
                    <br>走进床头藏起的画
                    <br>画中的你 低着头说话
                    <br>我仍感叹于世界之大
                    <br>也沉醉于儿时情话
                    <br>不剩真假 不做挣扎 无谓笑话
                    <br>我终将青春还给了她
                    <br>连同指尖弹出的盛夏
                    <br>心之所动 就随风去了
                    <br>以爱之名 你还愿意吗
                    </p>
            </div>
        </div>
        <h2>精选图片</h2>
        <a href="http://121.41.65.194:9000" style="color: rgb(203, 206, 30);">图片管理</a>
        <div class="img-minio">
            <ul>
                <?php
                foreach (scandir("/home/minio/img") as $file) {
                  if ($file != "." && $file != "..") {
                    echo "<li><a href=\"http://121.41.65.194:9000/img/{$file}\"><img src=\"http://121.41.65.194:9000/img/{$file}\"></a></li>";                    }
                 }?>
            </ul>
        </div>
    </div>    
</body>

<script src="musices/js/music.js"></script>
<script>
    // 辅助函数
    function $(id){
        return document.getElementById(id);
    }
    //获取到一些关键元素
    let stars=$('stars');
    let moon=$('moon');
    let mountain_behind=$('mountain_behind');
    let text=$('text');
    let btn=$('btn');
    let mountain_front=$('mountain_front');
    //给窗口添加鼠标滚动事件
    window.addEventListener('scroll',function(){
        let value=window.scrollY
        stars.style.left=value*0.25+'px';
        moon.style.top=value*1.2+'px';
        mountain_behind.style.top=value*0.5+'px';
        text.style.marginRight=value*4+'px';
        text.style.marginTop=value*0.5+'px';
        btn.style.marginRight=value*1.5+'px';
        btn.style.marginTop=value*0.5+'px';
    })
</script>
<!-- 3.1页面到3.5页面ppt判断是否为手机用户 -->
<script>
    function isMobileDevice() {
      var userAgent = navigator.userAgent || navigator.vendor || window.opera;
      return /Mobile|iP(hone|od)|Android/i.test(userAgent);
    }

    let pdfs = document.querySelectorAll(".pdf a")
    for (let i=0; i<pdfs.length; i++){
        pdfs[i].addEventListener("click",function(){
            if(isMobileDevice()){
                alert("pdf的在线预览请移步电脑")
        }})}
</script>
</html>

