# 创建数据库
CREATE DATABASE `linuxs`;

# 使用数据库
USE `linuxs`;

#创建数据表
CREATE TABLE `linux` (
  `序号` int(10) NOT NULL AUTO_INCREMENT,
  `命令本身` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `命令参数` varchar(8) COLLATE utf8_unicode_ci DEFAULT NULL,
  `运行环境` varchar(20) COLLATE utf8_unicode_ci DEFAULT 'centos',
  `命令例子` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `命令分类` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `命令描述` text COLLATE utf8_unicode_ci,
  `记载时间` datetime DEFAULT NULL,
  PRIMARY KEY (`序号`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


#导入一些初始数据
INSERT INTO `linux` VALUES (1,"rm","-"  ,"centos","rm /home/txt"   ,"文件类","用于删除一个文件而非文件夹","2024-1-25 21:30:45");
INSERT INTO `linux` VALUES (2,"rm","-r" ,"centos","rm -r /home"	   ,"文件类","用于删除一个文件夹"        ,"2024-1-25 21:33:46");
INSERT INTO `linux` VALUES (3,"rm","-f" ,"centos","rm -f /home/txt","文件类","不弹出提示的删除一个文件"  ,"2024-1-25 21:34:37");
INSERT INTO `linux` VALUES (4,"rm","-rf","centos","rm -rf /home/*" ,"文件类","不弹出提示的删除一个文件夹","2024-1-25 21:35:16");
INSERT INTO `linux` VALUES (5,"cd","-"  ,"centos","cd /home"	   ,"文件类","转到某个文件夹里"          ,"2024-1-25 21:35:52");
INSERT INTO `linux` VALUES (null,"chmod","-"  ,"centos","chmod 777 /home"	   ,"用户及权限类","给某个文件夹以权限"          ,"2024-1-26 21:35:52");

SELECT * FROM linux where 命令本身="rm" and 命令参数="-r";

-- 查看建表命令
SHOW CREATE TABLE linux;

DELETE FROM linux WHERE 序号=13;

-- 序号 自动增长  主键唯一
-- 命令本身  无默认值
-- 命令参数  默认为"null" 前端显示动态标红
-- 运行环境 默认为"centos"
-- 命令例子
-- 命令分类  设置为多选框   文件操作类  服务类 系统类 openstack类 用户以及权限类
-- 命令描述  无默认值
-- 命令记入日期   传入时间戳

SELECT * FROM `linux` WHERE 
命令本身 like "%%" and 
命令参数 like "%%" and 
运行环境 like "%%" and 
命令分类 like "%%" and 
命令描述 like "%%" and
记载时间 > "" and
记载时间 < ""
;

SELECT * FROM `linux` WHERE
记载时间 > "" and
记载时间 < "";

SELECT * FROM `linux` WHERE 
命令本身 like "%%" and 
命令参数 like "%%" and 
运行环境 like "%%" and 
命令分类 like "%%" and 
命令描述 like "%%" 
记载时间 > "" and 
记载时间 < "";