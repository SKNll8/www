<?php
session_start();
include '../Conn/conn.php';
include '../includes/page.php';
$link = $conn;

$page = isset($_GET['page']) ? intval($_GET['page']) : (isset($_GET['p']) ? intval($_GET['p']) : 1);
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>博主列表</title>
    <style>
        :root{--bg:#f1f5f9;--border:#e2e8f0;--radius:8px;--primary:#4f46e5}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:-apple-system,BlinkMacSystemFont,"PingFang SC","Microsoft YaHei",sans-serif;background:#f1f5f9;color:#1e293b;line-height:1.6;min-height:100vh}
        a{color:#4f46e5;text-decoration:none}a:hover{color:#4338ca}
        .container{max-width:900px;margin:0 auto;padding:24px 20px}
        .section{background:#fff;border-radius:12px;padding:28px;box-shadow:0 1px 3px rgba(0,0,0,.08);margin-bottom:20px}
        .section-title{font-size:20px;font-weight:600;margin-bottom:20px}
        .section-title::before{content:"";display:inline-block;width:4px;height:22px;background:#4f46e5;border-radius:2px;margin-right:10px;vertical-align:middle}
        .search-box{display:flex;gap:12px;margin-bottom:20px}
        .search-box input{flex:1;padding:10px 14px;border:1px solid #e2e8f0;border-radius:8px;font-size:15px;outline:none}
        .search-box input:focus{border-color:#4f46e5}
        .btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 20px;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;text-decoration:none}
        .btn-primary{background:#4f46e5;color:#fff}.btn-primary:hover{background:#4338ca}
        .user-list{list-style:none}
        .user-item{padding:16px 0;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center}
        .user-item:last-child{border-bottom:none}
        .user-name{font-weight:600;font-size:15px}
        .user-time{font-size:13px;color:#64748b}
        .pagination{display:flex;gap:6px;list-style:none;margin-top:24px;padding-top:20px;border-top:1px solid #e2e8f0;flex-wrap:wrap;align-items:center;justify-content:center}
        .pagination a,.pagination span{display:inline-flex;align-items:center;justify-content:center;min-width:36px;height:36px;padding:0 8px;border:1px solid #e2e8f0;border-radius:8px;color:#1e293b;text-decoration:none;font-size:14px;background:#fff}
        .pagination a:hover{background:#4f46e5;color:#fff;border-color:#4f46e5}
        .pagination .current{background:#4f46e5;color:#fff;border-color:#4f46e5}
        .pagination .page-info{margin-right:auto;font-size:13px;color:#64748b;width:100%;text-align:center;margin-bottom:8px}
        .footer{text-align:center;padding:24px 0;color:#64748b;font-size:13px}
        @media(max-width:768px){
            .container{padding:12px 10px}
            .section{padding:16px}
            .search-box{flex-direction:column;gap:8px}
            .search-box input{width:100%}
            .search-box .btn{width:100%}
            .user-item{flex-direction:column;align-items:flex-start;gap:4px}
            .pagination .page-info{text-align:center}
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
<?php include "../includes/nav.php"; ?>

        <main class="main-content">
            <div class="container">
                <div class="section">
                    <h2 class="section-title">博主列表</h2>
                    
                    <form action="./user_more.php" method="get" class="search-box">
                        <input type="text" name="search" placeholder="搜索博主..." value="<?php echo htmlspecialchars($search);?>">
                        <button type="submit" class="btn btn-primary">搜索</button>
                    </form>

                    <?php
                    $s = $search ? mysqli_real_escape_string($link, $search) : "";
                    if(empty($s)){
                        $sql="select * from tb_user order by id desc";
                    }else{
                        $sql="select * from tb_user where userName like '%{$s}%' order by id desc";
                    }

                    $result=mysqli_query($link,$sql);
                    $rows = mysqli_num_rows($result);
                    Page($rows, 8);

                    $sql = $sql." $select_from";
                    $result=mysqli_query($link,$sql);

                    if(mysqli_num_rows($result) == 0):
                    ?>
                        <div class="empty-state">
                            <p>暂无博主</p>
                        </div>
                    <?php else: ?>
                        <ul class="user-list">
                            <?php while($v = mysqli_fetch_assoc($result)): ?>
                                <li class="user-item">
                                    <div class="user-info">
                                        <span class="user-name"><a href="user_home.php?id=<?=$v['id']?>"><?php echo htmlspecialchars($v['username']);?></a></span>
                                        <span class="user-time">注册时间：<?php echo date("Y-m-d H:i:s",$v['re_time']);?></span>
                                    </div>
                                    <a href="user_home.php?id=<?=$v['id']?>" class="btn btn-primary" style="padding:6px 14px;font-size:13px;">查看主页</a>
                                </li>
                            <?php endwhile; ?>
                        </ul>

                        <ul class="pagination">
                            <?php echo $pagenav;?>
                        </ul>
                    <?php endif; ?>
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
