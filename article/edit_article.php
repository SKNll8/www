<?php
session_start();
include '../Conn/conn.php';
include '../includes/security.php';
$link = $conn;

if(!isset($_SESSION['username'])){
    $m=urlencode('请先登录');
    echo "<script>window.location.href='../auth/login.php?msg=$m&type=error'</script>";
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id == 0){
    echo "<script>alert('文章不存在');window.location.href='file_list.php'</script>";
    exit();
}

// 查询文章并验证权限
$sql = "select * from tb_article where id=$id and author='{$_SESSION['username']}'";
$author = mysqli_real_escape_string($link, $_SESSION['username']);
$sql = "select * from tb_article where id=$id and author='$author'";
$result = mysqli_query($link, $sql);
if(mysqli_num_rows($result) == 0){
    echo "<script>alert('文章不存在或无权编辑');window.location.href='file_list.php'</script>";
    exit();
}
$article = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>编辑文章</title>
    <style>
        :root{--bg:#f1f5f9;--border:#e2e8f0;--radius:8px;--primary:#4f46e5}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:-apple-system,BlinkMacSystemFont,"PingFang SC","Microsoft YaHei",sans-serif;background:#f1f5f9;color:#1e293b;line-height:1.6;min-height:100vh}
        a{color:#4f46e5;text-decoration:none}a:hover{color:#4338ca}
        .container{max-width:900px;margin:0 auto;padding:24px 20px}
        .section{background:#fff;border-radius:12px;padding:28px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
        .section-title{font-size:20px;font-weight:600;margin-bottom:20px}
        .section-title::before{content:"";display:inline-block;width:4px;height:22px;background:#4f46e5;border-radius:2px;margin-right:10px;vertical-align:middle}
        .form-group{margin-bottom:20px}
        .form-group label{display:block;font-weight:500;margin-bottom:8px;font-size:14px}
        .form-group input,.form-group textarea{width:100%;padding:12px 14px;border:1px solid #e2e8f0;border-radius:8px;font-size:15px;font-family:inherit;transition:border-color 0.2s}
        .form-group input:focus,.form-group textarea:focus{outline:none;border-color:#4f46e5;box-shadow:0 0 0 3px rgba(79,70,229,0.1)}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 24px;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;transition:all 0.2s;text-decoration:none}
        .btn-primary{background:#4f46e5;color:#fff}.btn-primary:hover{background:#4338ca;color:#fff}
        .btn-outline{background:transparent;color:#1e293b;border:1px solid #e2e8f0}
        .btn-group{display:flex;gap:12px;margin-top:24px}
        .footer{text-align:center;padding:24px 0;color:#64748b;font-size:13px}
        @media(max-width:768px){
            .container{padding:12px 10px}
            .section{padding:16px}
            .btn-group{flex-direction:column}
            .btn-group .btn,.btn-group a{width:100%;text-align:center;box-sizing:border-box}
        }
    </style>
</head>
<body>
<?php include "../includes/nav.php"; ?>
    <div class="page-wrapper">

        <main class="main-content">
            <div class="container">
                <div class="section" style="max-width: 800px; margin: 0 auto;">
                    <h2 class="section-title">编辑文章</h2>
                    <form action="../doAction.php?a=edit_article" method="post">
                        <?=csrf_field()?>
                        <input type="hidden" name="id" value="<?php echo $article['id'];?>">
                        <div class="form-group">
                            <label>文章标题</label>
                            <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']);?>" required>
                        </div>
                        <div class="form-group">
                            <label>文章内容</label>
                            <textarea name="content" required style="min-height: 350px;"><?php echo htmlspecialchars($article['content']);?></textarea>
                        </div>
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">保存修改</button>
                            <a href="file_show.php?id=<?php echo $article['id'];?>" class="btn btn-outline">取消</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <footer class="footer">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> 我的博客. All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>
