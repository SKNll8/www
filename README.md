# 我的博客 - PHP 博客系统

一个基于 PHP + MySQL 的博客系统，支持用户注册/登录、文章发布、评论互动等功能。

---

## 目录结构

```
www/
├── article/                  # 文章模块
│   ├── file.php              # 写文章
│   ├── file_list.php         # 文章列表（探索文章）
│   ├── file_show.php         # 文章详情
│   ├── edit_article.php      # 编辑文章
│   └── upload_article_image.php  # 文章图片上传
├── assets/                   # 静态资源
│   └── js/initcity.js        # 省市联动数据
├── auth/                     # 登录注册
│   ├── login.php             # 登录（支持用户名或手机号）
│   ├── Register.php          # 注册（手机号+密码+短信验证码）
│   └── RegPro.php            # 注册条款
├── Conn/
│   └── conn.php              # 数据库连接配置
├── images/
│   └── member/               # 用户头像存储
├── includes/                 # 公共组件
│   ├── nav.php               # 导航栏
│   └── page.php              # 分页函数
├── user/                     # 用户模块
│   ├── my_articles.php       # 我的文章
│   ├── myinfo.php            # 个人中心（个人信息 + 安全设置）
│   ├── mypic.php             # 修改头像
│   └── user_more.php         # 博主列表
├── index.php                 # 首页
├── doAction.php              # 统一动作处理器
├── code.php                  # 图片验证码
├── favicon.ico               # 网站图标
└── README.md                 # 本文件
```

---

## 功能列表

### 用户系统
- 注册：用户名 + 手机号 + 短信验证码 + 密码 + 图片验证码
- 登录：支持用户名或手机号 + 密码 + 图片验证码
- 密码修改（需验证原密码 + 图片验证码）
- 手机号修改（需验证密码 + 短信验证码 + 图片验证码）
- 头像上传（支持 JPG/PNG/GIF，限 2MB）
- 个人信息编辑（昵称、邮箱、QQ、生日、性别、省市、签名、介绍）

### 文章系统
- 发表文章（标题 + 内容 + 最多 9 张图片）
- 文章列表（分页浏览）
- 文章详情（含评论功能）
- 编辑/删除自己的文章
- 我的文章管理

### 页面特色
- 首页品牌展示（Hero 横幅 + 功能特性 + FAQ 手风琴 + 联系信息）
- 粗野主义设计风格（粗边框、重投影、高对比度）
- 登录/注册页动画角色（瞳孔跟随鼠标、眨眼、身体倾斜）
- 全站统一导航栏

---

## 环境要求

- PHP 7.4+
- MySQL 5.6+
- Apache（推荐 XAMPP 集成环境）

## 安装

1. 将代码放入 web 目录（如 `C:\xampp\htdocs\www\`）
2. 导入数据库（需自行创建 `db_tmlog` 库及表）
3. 修改 `Conn/conn.php` 中的数据库连接信息

### 数据库表结构

**tb_user**
| 字段 | 类型 | 说明 |
|------|------|------|
| id | int(10) | 主键 |
| username | varchar(32) | 用户名 |
| phone | varchar(20) | 手机号 |
| sms_code | varchar(10) | 预留 |
| userpwd | varchar(64) | 密码（bcrypt 哈希） |
| re_ip | varchar(32) | 注册 IP |
| re_time | int(11) | 注册时间戳 |
| authority | int(1) | 权限 |

**tb_userdetail** — 用户详情（昵称、邮箱、QQ、生日、性别、省市、签名、介绍、头像）

**tb_article** — 文章（标题、内容、作者、时间、图片、浏览数）

**tb_comment** — 评论（文章 ID、用户名、内容、时间）

---

## 开发说明

### 短信验证码
短信发送目前为开发模式，验证码在页面中显示。对接真实 SMS 服务商时：
1. 修改前端 `sendSms()` 函数，移除假码显示
2. 修改 `doAction.php` 的 `send_sms` 分支，调用短信 API

### 发布到外网前必须修改
1. `Conn/conn.php` 中的数据库密码（当前为 `root/123456`）
2. 删除 `/images/` 目录的执行权限
3. 开启 PHP 错误隐藏
4. 配置 HTTPS

### 设计风格
采用"粗野主义"（Brutalist）设计语言：
- 4px 黑色实线边框
- 8px 实体投影
- 直角（`border-radius: 0`）
- 黑、白、紫（`#6C3FF5`）、橙（`#FF9B6B`）配色
- 字号权重以 800/900 为主
