<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
session_start();
include "../Conn/conn.php";
include "../includes/page.php";
$link = $conn;
$page = isset($_GET["page"]) ? intval($_GET["page"]) : 1;
$articleCount = mysqli_num_rows(mysqli_query($conn, "select id from tb_article"));
$userCount = mysqli_num_rows(mysqli_query($conn, "select id from tb_user"));
function article_img_src($img) {
    $img = trim($img);
    if($img === '' || preg_match('/^(https?:)?\/\//', $img) || strpos($img, '/') === 0) return $img;
    return '../' . ltrim(preg_replace('/^\.\.\//', '', $img), '/');
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>文章列表 - 我的博客</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "PingFang SC", "Microsoft YaHei", sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            line-height: 1.6;
        }
        a { color: inherit; text-decoration: none; }

        /* ===== 三栏布局 ===== */
        .wrapper { display: flex; gap: 20px; padding: 20px; max-width: 1200px; margin: 0 auto; }
        .sidebar-left { width: 200px; flex-shrink: 0; position: sticky; top: 80px; height: fit-content; }
        .main-content { flex: 1; min-width: 0; }
        .sidebar-right { width: 200px; flex-shrink: 0; position: sticky; top: 80px; height: fit-content; }

        .brutal-card {
            background: #fff; border: 4px solid #000; padding: 20px;
            margin-bottom: 16px; box-shadow: 6px 6px 0 0 rgba(0,0,0,1);
        }
        .brutal-card h3 {
            font-size: 16px; font-weight: 800; margin-bottom: 14px;
            padding-bottom: 10px; border-bottom: 3px solid #000;
        }

        .cat-list { list-style: none; }
        .cat-list li { margin-bottom: 4px; }
        .cat-list a {
            display: block; padding: 8px 10px; font-size: 14px; font-weight: 600;
            border: 2px solid transparent; transition: all 0.15s;
        }
        .cat-list a:hover { border-color: #000; }

        .hot-list { list-style: none; }
        .hot-list li { margin-bottom: 10px; padding-bottom: 10px; border-bottom: 2px solid #e2e8f0; }
        .hot-list li:last-child { border: none; margin: 0; padding: 0; }
        .hot-list a { display: block; font-size: 14px; font-weight: 600; }
        .hot-list a:hover { color: #6C3FF5; }
        .hot-num {
            display: inline-block; width: 22px; height: 22px; line-height: 22px;
            text-align: center; background: #f1f5f9; font-size: 12px; font-weight: 800;
            margin-right: 8px; border: 2px solid #000;
        }
        .hot-num.top { background: #6C3FF5; color: #fff; }

        .user-card { text-align: center; }
        .user-card img {
            width: 72px; height: 72px; border-radius: 0;
            object-fit: cover; border: 3px solid #000;
            margin: 0 auto 12px; display: block;
        }
        .user-card .name { font-size: 16px; font-weight: 800; margin-bottom: 4px; }
        .user-card .sign { font-size: 13px; color: #64748b; margin-bottom: 14px; }
        .user-stats {
            display: flex; justify-content: center; gap: 24px;
            padding-top: 14px; border-top: 3px solid #000;
        }
        .stat-num { font-size: 20px; font-weight: 900; color: #6C3FF5; }
        .stat-label { font-size: 12px; color: #64748b; font-weight: 600; }

        .section {
            background: #fff; border: 4px solid #000; padding: 28px;
            box-shadow: 8px 8px 0 0 rgba(0,0,0,1);
        }
        .section-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px; padding-bottom: 14px; border-bottom: 3px solid #000;
        }
        .section-title {
            font-size: 22px; font-weight: 900; display: flex; align-items: center; gap: 10px;
        }
        .section-title::before {
            content: ''; width: 6px; height: 24px; background: #6C3FF5;
        }

        .article-list { list-style: none; }
        .article-item {
            padding: 20px; margin-bottom: 14px;
            background: #f8fafc; border: 3px solid #e2e8f0;
            transition: all 0.2s;
        }
        .article-item:hover { border-color: #000; box-shadow: 6px 6px 0 0 rgba(0,0,0,0.15); }
        .article-link {
            color: #1e293b; font-size: 18px; font-weight: 800;
            display: block; margin-bottom: 8px;
        }
        .article-link:hover { color: #6C3FF5; }
        .article-meta { display: flex; gap: 16px; color: #64748b; font-size: 13px; margin-bottom: 8px; }
        .article-desc { color: #64748b; font-size: 14px; line-height: 1.7; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .article-thumbs { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
        .article-thumbs img { width: 70px; height: 70px; object-fit: cover; border: 2px solid #000; }

        .author-badge {
            padding: 2px 8px; background: #6C3FF5; color: #fff;
            font-size: 12px; font-weight: 700; border: 2px solid #000;
        }
        .page-count {
            color: #64748b; font-size: 14px; margin-bottom: 16px;
        }
        .pagination {
            display: flex; gap: 8px; list-style: none;
            margin-top: 24px; padding-top: 20px;
            border-top: 3px solid #000; flex-wrap: wrap; align-items: center;
        }
        .pagination li { list-style: none; }
        .pagination .page-info {
            color: #64748b; font-size: 13px; font-weight: 700;
            margin-right: 8px; padding: 8px 0;
        }
        .pagination a, .pagination span.current {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 38px; height: 38px; padding: 0 12px;
            border: 3px solid #000; background: #fff; color: #000;
            font-size: 14px; font-weight: 800; text-decoration: none;
            box-shadow: 4px 4px 0 rgba(0,0,0,1);
            transition: transform .15s, box-shadow .15s, background .15s, color .15s;
        }
        .pagination a:hover {
            background: #6C3FF5; color: #fff;
            transform: translate(-2px,-2px);
            box-shadow: 6px 6px 0 rgba(0,0,0,1);
        }
        .pagination span.current {
            background: #000; color: #fff; cursor: default;
        }

        .footer {
            background: #000; color: #fff; text-align: center;
            padding: 20px; font-size: 13px; border-top: 8px solid #fff;
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 50;
        }
        body { padding-bottom: 80px; }
        .footer a { color: #94a3b8; }
        .footer a:hover { color: #fff; }

        @media(max-width:900px){
            .wrapper{flex-direction:column}
            .sidebar-left,.sidebar-right{width:100%;position:static}
            .main-content{width:100%}
        }
        @media(max-width:768px){
            .article-thumbs img{width:55px;height:55px}
            .pagination{gap:6px}
            .pagination .page-info{width:100%;margin-right:0}
            .pagination a,.pagination span.current{min-width:34px;height:34px;padding:0 9px;font-size:13px}
        }

        .page-toolbar {
            display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; align-items: center;
        }
        .page-toolbar .search-form { display: flex; gap: 0; flex: 1; min-width: 200px; }
        .page-toolbar .search-form input {
            flex: 1; padding: 8px 14px; border: 3px solid #000; font-size: 14px; font-weight: 600;
            outline: none; font-family: inherit;
        }
        .page-toolbar .search-form input:focus { box-shadow: 3px 3px 0 0 #000; }
        .page-toolbar .search-form button {
            padding: 8px 16px; background: #000; color: #fff; border: 3px solid #000;
            font-weight: 700; font-size: 14px; cursor: pointer;
        }
        .page-toolbar .cat-chips { display: flex; gap: 6px; flex-wrap: wrap; }
        .page-toolbar .cat-chip {
            padding: 5px 12px; border: 3px solid #000; font-size: 13px; font-weight: 700;
            background: #fff; cursor: pointer; transition: all 0.15s;
        }
        .page-toolbar .cat-chip:hover, .page-toolbar .cat-chip.active { background: #000; color: #fff; }
    </style>
</head>
<body>

<?php include "../includes/nav.php"; ?>

<div class="wrapper">
    <!-- 左侧栏 -->
    <aside class="sidebar-left">
        <div class="brutal-card">
            <h3>最新博主</h3>
            <?php
            $br = mysqli_query($conn, "select id,username from tb_user order by id desc limit 6");
            if(mysqli_num_rows($br) > 0):
            ?>
                <ul class="cat-list">
                    <?php while($v = mysqli_fetch_assoc($br)): ?>
                        <li><a href="../user/user_home.php?id=<?php echo $v["id"];?>">👤 <?php echo htmlspecialchars($v["username"]);?></a></li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p style="color:#64748b;font-size:14px;">暂无博主</p>
            <?php endif; ?>
        </div>
        <div class="brutal-card">
            <h3>热门文章</h3>
            <?php
            $hr = mysqli_query($conn, "select id,title from tb_article order by id desc limit 6");
            if(mysqli_num_rows($hr) > 0):
            ?>
                <ul class="hot-list">
                    <?php $i = 1; while($v = mysqli_fetch_assoc($hr)): ?>
                        <li><a href="file_show.php?id=<?php echo $v["id"];?>"><span class="hot-num <?php echo $i <= 3 ? 'top' : ''; ?>"><?php echo $i;?></span><?php echo htmlspecialchars(mb_substr($v["title"],0,20));?></a></li>
                    <?php $i++; endwhile; ?>
                </ul>
            <?php else: ?>
                <p style="color:#64748b;font-size:14px;">暂无文章</p>
            <?php endif; ?>
        </div>
    </aside>

    <!-- 中间内容 -->
    <main class="main-content">
        <div class="section">
            <div class="page-toolbar">
                <form class="search-form" method="get" action="file_list.php">
                    <input type="text" name="search" placeholder="🔍 搜索文章..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    <button type="submit">搜索</button>
                </form>
                <div class="cat-chips">
                    <a href="file_list.php?search=PHP" class="cat-chip">PHP</a>
                    <a href="file_list.php?search=JavaScript" class="cat-chip">JavaScript</a>
                    <a href="file_list.php?search=CSS" class="cat-chip">CSS</a>
                    <a href="file_list.php?search=前端" class="cat-chip">前端</a>
                    <a href="file_list.php?search=后端" class="cat-chip">后端</a>
                </div>
            </div>
            <?php
            $search = isset($_GET['search']) ? trim($_GET['search']) : '';
            if ($search):
                $safeSearch = mysqli_real_escape_string($conn, $search);
                $where = "WHERE title LIKE '%$safeSearch%'";
                $order = "id desc";
                $sectionTitle = "🔍 搜索结果：$search";
            else:
                $where = "";
                $order = "views desc";
                $sectionTitle = "🔥 热门文章";
            endif;
            ?>
            <div class="section-header">
                <h2 class="section-title"><?= $sectionTitle ?></h2>
                <?php if ($search): ?>
                <a href="file_list.php" class="btn" style="font-size:13px;padding:6px 14px;">✕ 清除搜索</a>
                <?php endif; ?>
                <?php if(isset($_SESSION["username"])): ?>
                    <a href="file.php" class="btn">+ 发表文章</a>
                <?php endif; ?>
            </div>
            <p class="page-count"><?= $search ? "找到相关文章" : "共 $articleCount 篇文章 · 按热度排序" ?></p>

            <?php
            $sql = "select *, views from tb_article $where order by $order";
            $result = mysqli_query($link, $sql);
            $rows = mysqli_num_rows($result);
            if ($search):
                $pagenav = "";
                $select_from = "limit 30";
            else:
                Page($rows, 10);
            endif;
            $sql = $sql . " $select_from";
            $result = mysqli_query($link, $sql);

            if(mysqli_num_rows($result) == 0):
            ?>
                <div class="empty">
                    <p style="font-size:48px;margin-bottom:16px;">📝</p>
                    <p style="font-size:18px;font-weight:700;margin-bottom:12px;">暂无文章</p>
                    <?php if(isset($_SESSION["username"])): ?>
                        <a href="file.php" class="btn">发表第一篇文章</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <ul class="article-list">
                    <?php while($v = mysqli_fetch_assoc($result)):
                        $isA = isset($_SESSION["username"]) && $_SESSION["username"] === $v["author"];
                    ?>
                        <li class="article-item">
                            <a href="file_show.php?id=<?php echo $v["id"];?>" class="article-link"><?php echo htmlspecialchars($v["title"]);?></a>
                            <div class="article-meta">
                                <span>✍️ <?php echo htmlspecialchars($v["author"]);?></span>
                                <span>📅 <?php echo date("Y-m-d H:i", $v["time"]);?></span>
                                <span>👁 <?php echo $v["views"];?></span>
                                <?php if($isA): ?>
                                    <span class="author-badge">我的文章</span>
                                <?php endif; ?>
                            </div>
                            <div class="article-desc"><?php echo htmlspecialchars(mb_substr(strip_tags($v["content"]),0,150));?></div>
                            <?php
                            $imgs = isset($v["images"]) && $v["images"] ? json_decode($v["images"], true) : array();
                            if(!empty($imgs)):
                            ?>
                                <div class="article-thumbs">
                                    <?php foreach(array_slice($imgs,0,3) as $img): ?>
                                        <img src="<?php echo htmlspecialchars(article_img_src($img));?>" alt="">
                                    <?php endforeach; ?>
                                    <?php if(count($imgs) > 3): ?>
                                        <span style="font-size:12px;color:#64748b;align-self:center;">+<?php echo count($imgs)-3;?>张</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endwhile; ?>
                </ul>
                <?php if(!$search && $rows > 10): ?>
                    <ul class="pagination"><?php echo $pagenav;?></ul>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- 右侧栏 -->
    <aside class="sidebar-right">
        <?php if(isset($_SESSION["username"])):
            $uid = $_SESSION["uid"];
            $ui = mysqli_fetch_assoc(mysqli_query($conn, "select * from tb_userdetail where userid=$uid"));
            $photo = $ui["photo"] ? $ui["photo"] : "nophoto.gif";
        ?>
            <div class="brutal-card user-card">
                <a href="../user/myinfo.php"><img src="../images/member/<?php echo htmlspecialchars($photo);?>" onerror="this.src='../images/member/nophoto.gif'" alt="头像"></a>
                <div class="name"><?php echo htmlspecialchars($_SESSION["username"]);?></div>
                <div class="sign"><?php echo htmlspecialchars($ui["sign"] ? $ui["sign"] : "这个人很懒，什么都没写"); ?></div>
                <div class="user-stats">
                    <div><div class="stat-num"><?php echo $articleCount;?></div><div class="stat-label">文章</div></div>
                    <div><div class="stat-num"><?php echo $userCount;?></div><div class="stat-label">用户</div></div>
                </div>
            </div>
        <?php else: ?>
            <div class="brutal-card user-card">
                <div style="font-size:48px;margin-bottom:12px;">👤</div>
                <div class="name">未登录</div>
                <div class="sign">登录后即可发表文章</div>
                <a href="../auth/login.php" class="btn" style="display:block;text-align:center;">立即登录</a>
            </div>
        <?php endif; ?>
    </aside>
</div>

<footer class="footer">
    <p>&copy; <?php echo date("Y");?> 我的博客. All rights reserved. · <a href="../index.php">首页</a></p>
</footer>

</body>
</html>
