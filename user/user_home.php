<?php
session_start();
include "../Conn/conn.php";
include "../includes/page.php";
$link = $conn;

$uid = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if($uid <= 0){
    $m = urlencode("用户不存在");
    echo "<script>window.location.href='user_more.php?msg=$m&type=error'</script>";
    exit();
}

$userSql = "select u.id,u.username,u.re_time,d.nickname,d.photo,d.sign,d.introduce,d.province,d.city from tb_user u left join tb_userdetail d on u.id=d.userid where u.id=$uid limit 1";
$userResult = mysqli_query($link, $userSql);
if(!$userResult || mysqli_num_rows($userResult) == 0){
    $m = urlencode("用户不存在");
    echo "<script>window.location.href='user_more.php?msg=$m&type=error'</script>";
    exit();
}
$blogger = mysqli_fetch_assoc($userResult);
$author = mysqli_real_escape_string($link, $blogger["username"]);
$page = isset($_GET["page"]) ? intval($_GET["page"]) : 1;
$countResult = mysqli_query($link, "select id from tb_article where author=\"$author\"");
$rows = $countResult ? mysqli_num_rows($countResult) : 0;
Page($rows, 8);
$articleResult = mysqli_query($link, "select * from tb_article where author=\"$author\" order by id desc $select_from");

function article_img_src($img) {
    $img = trim($img);
    if($img === '' || preg_match('/^(https?:)?\/\//', $img) || strpos($img, '/') === 0) return $img;
    return '../' . ltrim(preg_replace('/^\.\.\//', '', $img), '/');
}

$photo = $blogger["photo"] ? $blogger["photo"] : "nophoto.gif";
$displayName = $blogger["nickname"] ? $blogger["nickname"] : $blogger["username"];
$location = trim(($blogger["province"] ?: "") . " " . ($blogger["city"] ?: ""));
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=htmlspecialchars($displayName)?> - 用户主页</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:-apple-system,BlinkMacSystemFont,"PingFang SC","Microsoft YaHei",sans-serif;background:#f1f5f9;color:#1e293b;line-height:1.6;min-height:100vh}
        a{color:inherit;text-decoration:none}
        .wrap{max-width:980px;margin:24px auto;padding:0 20px}
        .hero-card,.section{background:#fff;border:4px solid #000;box-shadow:8px 8px 0 #000;margin-bottom:22px}
        .hero-card{display:flex;gap:24px;align-items:center;padding:28px}
        .avatar{width:104px;height:104px;object-fit:cover;border:4px solid #000;background:#f8fafc}
        .profile{flex:1;min-width:0}
        .profile h1{font-size:28px;font-weight:900;margin-bottom:4px}
        .username{color:#64748b;font-weight:700;margin-bottom:10px}
        .sign{font-size:16px;font-weight:700;margin-bottom:8px}
        .intro{color:#475569;white-space:pre-line}
        .meta{display:flex;gap:14px;flex-wrap:wrap;margin-top:14px;color:#64748b;font-size:13px;font-weight:700}
        .stat{background:#6C3FF5;color:#fff;border:3px solid #000;padding:8px 14px;font-weight:900;text-align:center}
        .section{padding:26px}
        .section-head{display:flex;justify-content:space-between;gap:12px;align-items:center;border-bottom:3px solid #000;padding-bottom:14px;margin-bottom:18px}
        .section-head h2{font-size:22px;font-weight:900}
        .article-list{list-style:none}
        .article{padding:18px;background:#f8fafc;border:3px solid #e2e8f0;margin-bottom:14px;transition:.2s}
        .article:hover{border-color:#000;box-shadow:5px 5px 0 rgba(0,0,0,.16)}
        .article-title{display:block;font-size:18px;font-weight:900;margin-bottom:8px;color:#0f172a}
        .article-title:hover{color:#6C3FF5}
        .article-meta{display:flex;gap:14px;flex-wrap:wrap;color:#64748b;font-size:13px;margin-bottom:8px}
        .desc{color:#475569;font-size:14px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
        .thumbs{display:flex;gap:8px;margin-top:10px;flex-wrap:wrap}
        .thumbs img{width:70px;height:70px;object-fit:cover;border:2px solid #000}
        .empty{text-align:center;padding:42px;color:#64748b;font-weight:700}
        .pagination{display:flex;gap:6px;list-style:none;margin-top:24px;padding-top:20px;border-top:1px solid #e2e8f0;flex-wrap:wrap;align-items:center}
        .pagination a,.pagination span{display:inline-flex;align-items:center;justify-content:center;min-width:36px;height:36px;padding:0 9px;border:1px solid #e2e8f0;border-radius:8px;background:#fff}
        .pagination .current,.pagination a:hover{background:#6C3FF5;color:#fff;border-color:#6C3FF5}
        .page-info{width:100%;color:#64748b;font-size:13px;margin-bottom:6px}
        .footer{text-align:center;color:#64748b;padding:24px 0;font-size:13px}
        @media(max-width:768px){
            .wrap{padding:0 12px;margin:16px auto}
            .hero-card{flex-direction:column;text-align:center;padding:22px}
            .meta{justify-content:center}
            .section{padding:18px}
            .section-head{flex-direction:column;align-items:flex-start}
        }
    </style>
</head>
<body>
<?php include "../includes/nav.php"; ?>
<div class="wrap">
    <div class="hero-card">
        <img class="avatar" src="../images/member/<?=htmlspecialchars($photo)?>" onerror="this.src='../images/member/nophoto.gif'" alt="头像">
        <div class="profile">
            <h1><?=htmlspecialchars($displayName)?></h1>
            <div class="username">@<?=htmlspecialchars($blogger["username"])?></div>
            <div class="sign"><?=htmlspecialchars($blogger["sign"] ?: "这个人很懒，什么都没写")?></div>
            <div class="intro"><?=htmlspecialchars($blogger["introduce"] ?: "暂无个人介绍")?></div>
            <div class="meta">
                <span>注册：<?=date("Y-m-d", $blogger["re_time"])?></span>
                <?php if($location): ?><span>地区：<?=htmlspecialchars($location)?></span><?php endif; ?>
            </div>
        </div>
        <div class="stat">
            <div style="font-size:26px;line-height:1;"><?=intval($rows)?></div>
            <div style="font-size:12px;">文章</div>
        </div>
    </div>

    <div class="section">
        <div class="section-head">
            <h2>Ta 的文章</h2>
            <a href="user_more.php" style="color:#6C3FF5;font-weight:800;">返回博主列表</a>
        </div>
        <?php if(!$articleResult || mysqli_num_rows($articleResult) == 0): ?>
            <div class="empty">暂无文章</div>
        <?php else: ?>
            <ul class="article-list">
            <?php while($v = mysqli_fetch_assoc($articleResult)): ?>
                <li class="article">
                    <a class="article-title" href="../article/file_show.php?id=<?=$v["id"]?>"><?=htmlspecialchars($v["title"])?></a>
                    <div class="article-meta">
                        <span><?=date("Y-m-d H:i", $v["time"])?></span>
                        <span>浏览 <?=$v["views"]?></span>
                    </div>
                    <div class="desc"><?=htmlspecialchars(mb_substr(strip_tags($v["content"]),0,150))?></div>
                    <?php $imgs=isset($v["images"])&&$v["images"]?json_decode($v["images"],true):array(); if(!empty($imgs)): ?>
                        <div class="thumbs">
                            <?php foreach(array_slice($imgs,0,3) as $img): ?><img src="<?=htmlspecialchars(article_img_src($img))?>" alt=""><?php endforeach; ?>
                            <?php if(count($imgs)>3): ?><span style="font-size:12px;color:#64748b;align-self:center">+<?=count($imgs)-3?></span><?php endif; ?>
                        </div>
                    <?php endif; ?>
                </li>
            <?php endwhile; ?>
            </ul>
            <?php if($rows > 8): ?><ul class="pagination"><?=$pagenav?></ul><?php endif; ?>
        <?php endif; ?>
    </div>
    <footer class="footer">&copy; <?=date("Y")?> 我的博客. All rights reserved.</footer>
</div>
</body>
</html>
