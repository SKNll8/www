<?php
session_start();
include "../Conn/conn.php";
include "../includes/page.php";
include "../includes/security.php";
$link = $conn;
if(!isset($_SESSION["username"])){ $m=urlencode("请先登录"); echo "<script>window.location.href=\"../auth/login.php?msg=$m&type=error\"</script>"; exit(); }
$username = $_SESSION["username"];
$search = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$sql = "select * from tb_article where author=\"$username\"";
if(!empty($search)){ $s = mysqli_real_escape_string($link, $search); $sql .= " and (title like \"%$s%\" or content like \"%$s%\")"; }
$sql .= " order by id desc";
$result = mysqli_query($link, $sql);
$rows = mysqli_num_rows($result);
Page($rows, 10);
$sql = $sql . " $select_from";
$result = mysqli_query($link, $sql);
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
    <title>我的文章</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:-apple-system,BlinkMacSystemFont,"PingFang SC","Microsoft YaHei",sans-serif;background:#f1f5f9;color:#1e293b;line-height:1.6;min-height:100vh}
        a{color:#4f46e5;text-decoration:none}a:hover{color:#4338ca}
        .container{max-width:900px;margin:0 auto;padding:24px 20px}
        .section{background:#fff;border-radius:12px;padding:28px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
        .section-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}
        .section-title{font-size:20px;font-weight:600;display:flex;align-items:center;gap:10px}
        .section-title::before{content:"";width:4px;height:22px;background:#4f46e5;border-radius:2px}
        .search-box{display:flex;gap:12px;margin-bottom:20px}
        .search-box input{flex:1;padding:10px 16px;border:1px solid #e2e8f0;border-radius:8px;font-size:14px}.search-box input:focus{outline:none;border-color:#4f46e5}
        .search-box button{padding:10px 20px;background:#4f46e5;color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer}.search-box button:hover{background:#4338ca}
        .article-list{list-style:none}
        .article-item{padding:20px;margin-bottom:16px;background:#f8fafc;border-radius:8px;border:1px solid #e2e8f0;transition:all .2s}
        .article-item:hover{border-color:#818cf8;box-shadow:0 4px 12px rgba(79,70,229,.1)}
        .article-link{color:#1e293b;font-size:17px;font-weight:600;display:block;margin-bottom:10px}.article-link:hover{color:#4f46e5}
        .article-meta{display:flex;gap:16px;color:#64748b;font-size:13px;margin-bottom:10px}
        .article-desc{color:#64748b;font-size:14px;line-height:1.7;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
        .article-thumbs{display:flex;gap:8px;margin-top:12px;flex-wrap:wrap}
        .article-thumbs img{width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0}
        .article-item-actions{display:flex;gap:8px;margin-top:12px;padding-top:12px;border-top:1px solid #e2e8f0}
        .action-btn{padding:6px 14px;border-radius:8px;font-size:13px;font-weight:500;text-decoration:none}
        .action-form{display:inline;margin:0}
        .action-form button{cursor:pointer;font-family:inherit}
        .edit-btn{background:#f0f9ff;color:#0369a1;border:1px solid #bae6fd}.edit-btn:hover{background:#0369a1;color:#fff}
        .delete-btn{background:#fef2f2;color:#dc2626;border:1px solid #fecaca}.delete-btn:hover{background:#dc2626;color:#fff}
        .pagination{display:flex;gap:6px;list-style:none;margin-top:28px;padding-top:24px;border-top:1px solid #e2e8f0;flex-wrap:wrap;align-items:center}
        .pagination a,.pagination span{display:inline-flex;align-items:center;justify-content:center;min-width:38px;height:38px;padding:0 10px;border:1px solid #e2e8f0;border-radius:8px;color:#1e293b;text-decoration:none;font-size:14px;background:#fff}
        .pagination a:hover{background:#4f46e5;color:#fff;border-color:#4f46e5}.pagination .current{background:#4f46e5;color:#fff;border-color:#4f46e5}
        .empty{text-align:center;padding:48px;color:#64748b}
        .btn{display:inline-flex;padding:8px 16px;background:#4f46e5;color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;text-decoration:none}.btn:hover{background:#4338ca;color:#fff}
        .footer{text-align:center;padding:24px 0;color:#64748b;font-size:13px;border-top:1px solid #e2e8f0}
    </style>
    <style>
        @media(max-width:768px){
            .container{padding:12px 10px}
            .section{padding:16px}
            .btn-group{flex-direction:column;gap:10px}
            .btn-group .btn,.btn-group a{width:100%;text-align:center}
            .search-box{flex-direction:column;gap:8px}
            .search-box input{width:100%}
            .search-box .btn{width:100%}
            .article-thumbs img{width:60px;height:60px}
        }
    </style>
</head>
<body>
<?php include "../includes/nav.php"; ?>

    
    <div class="container">
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">我的文章</h2>
                <a href="../article/file.php" class="btn">+ 发表文章</a>
            </div>
            <p style="color:#64748b;font-size:14px;margin-bottom:20px">共 <?=$rows?> 篇文章</p>
            <form class="search-box" method="get">
                <input type="text" name="q" placeholder="搜索我的文章..." value="<?=htmlspecialchars($search)?>">
                <button type="submit">搜索</button>
            </form>
            <?php if(mysqli_num_rows($result) == 0):?>
                <div class="empty">
                    <p style="font-size:48px;margin-bottom:16px">📝</p>
                    <p style="font-size:18px;margin-bottom:8px"><?=empty($search)?"还没有发表文章":"未找到相关文章"?></p>
                    <?php if(empty($search)):?><a href="../article/file.php" class="btn" style="margin-top:16px">发表第一篇文章</a><?php endif;?>
                </div>
            <?php else:?>
                <ul class="article-list">
                    <?php while($v = mysqli_fetch_assoc($result)):?>
                    <li class="article-item">
                        <a href="../article/file_show.php?id=<?=$v["id"]?>" class="article-link"><?=htmlspecialchars($v["title"])?></a>
                        <div class="article-meta">
                            <span><?=date("Y-m-d H:i",$v["time"])?></span>
                            <span>浏览 <?=$v["views"]?></span>
                        </div>
                        <div class="article-desc"><?=htmlspecialchars(mb_substr(strip_tags($v["content"]),0,150))?></div>
                        <?php $imgs=isset($v["images"])&&$v["images"]?json_decode($v["images"],true):array();
                        if(!empty($imgs)):?>
                        <div class="article-thumbs">
                            <?php foreach(array_slice($imgs,0,3) as $img):?><img src="<?=htmlspecialchars(article_img_src($img))?>" alt=""><?php endforeach;?>
                            <?php if(count($imgs)>3):?><span style="font-size:12px;color:#64748b;align-self:center">+<?=count($imgs)-3?></span><?php endif;?>
                        </div>
                        <?php endif;?>
                        <div class="article-item-actions">
                            <a href="../article/edit_article.php?id=<?=$v["id"]?>" class="action-btn edit-btn">编辑</a>
                            <form class="action-form" action="../doAction.php?a=delete_article" method="post" onsubmit="return confirm('删除?');">
                                <?=csrf_field()?>
                                <input type="hidden" name="id" value="<?=$v["id"]?>">
                                <button type="submit" class="action-btn delete-btn">删除</button>
                            </form>
                        </div>
                    </li>
                    <?php endwhile;?>
                </ul>
                <?php if($rows > 10):?><ul class="pagination"><?=$pagenav?></ul><?php endif;?>
            <?php endif;?>
        </div>
    </div>
    <footer class="footer"><p>&copy; <?=date("Y")?> 我的博客. All rights reserved.</p></footer>
</body>
</html>
