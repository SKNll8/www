<?php
session_start();
include "../Conn/conn.php";
include "../includes/security.php";
$link = $conn;

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if($id == 0){ echo "<script>alert('文章不存在');window.location.href='file_list.php'</script>"; exit(); }

// Increment view count
mysqli_query($link, "UPDATE tb_article SET views = views + 1 WHERE id = $id");

$sql = "select * from tb_article where id=\"$id\"";
$result = mysqli_query($link, $sql);
if(mysqli_num_rows($result) == 0){ echo "<script>alert('文章不存在');window.location.href='file_list.php'</script>"; exit(); }
$article = mysqli_fetch_assoc($result);
$isAuthor = isset($_SESSION["username"]) && $_SESSION["username"] === $article["author"];

$images = isset($article["images"]) && $article["images"] ? json_decode($article["images"], true) : array();
if(!is_array($images)) $images = array();
function article_img_src($img) {
    $img = trim($img);
    if($img === '' || preg_match('/^(https?:)?\/\//', $img) || strpos($img, '/') === 0) return $img;
    return '../' . ltrim(preg_replace('/^\.\.\//', '', $img), '/');
}

// Comments
$sql_comment = "select * from tb_comment where art_id=\"$id\" order by time desc";
$result_comment = mysqli_query($link, $sql_comment);
$comments = array();
while($row = mysqli_fetch_assoc($result_comment)){ $comments[] = $row; }
$commentCount = count($comments);

// Author info
$authorInfo = mysqli_fetch_assoc(mysqli_query($link, "select u.id as uid, u.username, d.photo, d.sign from tb_user u left join tb_userdetail d on u.id=d.userid where u.username='" . mysqli_real_escape_string($link, $article['author']) . "' limit 1"));

// Related articles (same author)
$relatedSql = "select id, title, views, time from tb_article where author='" . mysqli_real_escape_string($link, $article['author']) . "' and id != $id order by id desc limit 4";
$relatedResult = mysqli_query($link, $relatedSql);
$relatedArticles = array();
while($row = mysqli_fetch_assoc($relatedResult)){ $relatedArticles[] = $row; }

// Prev / Next
$prevResult = mysqli_query($link, "select id, title from tb_article where id < $id order by id desc limit 1");
$prevArticle = mysqli_fetch_assoc($prevResult);
$nextResult = mysqli_query($link, "select id, title from tb_article where id > $id order by id asc limit 1");
$nextArticle = mysqli_fetch_assoc($nextResult);

// Reading time
$contentStr = strip_tags($article["content"]);
$charCount = mb_strlen($contentStr);
$readingTime = max(1, ceil($charCount / 300));
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=htmlspecialchars($article["title"])?> - 我的博客</title>
    <style>
        :root {
            --primary: #4f46e5; --primary-dark: #4338ca; --primary-light: #818cf8;
            --primary-bg: #eef2ff; --bg: #f8fafc; --card: #ffffff;
            --border: #e2e8f0; --text: #0f172a; --text-secondary: #64748b;
            --text-muted: #94a3b8; --radius: 12px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "PingFang SC", "Microsoft YaHei", "Noto Sans SC", sans-serif;
            background: var(--bg); color: var(--text); line-height: 1.8;
        }
        a { color: var(--primary); text-decoration: none; }
        a:hover { color: var(--primary-dark); }

        /* Progress bar */
        #reading-progress {
            position: fixed; top: 0; left: 0; width: 0; height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            z-index: 9999; transition: width 0.1s;
        }

        /* Container */
        .page-wrap { max-width: 900px; margin: 0 auto; padding: 24px 20px 40px; }

        /* Breadcrumb */
        .breadcrumb {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: var(--text-muted); margin-bottom: 20px;
        }
        .breadcrumb a { color: var(--text-muted); }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb span { color: var(--text-secondary); }

        /* Article card */
        .article-card {
            background: var(--card); border-radius: var(--radius);
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            padding: 40px; margin-bottom: 24px;
        }

        /* Article header */
        .article-header { margin-bottom: 32px; }
        .article-header h1 {
            font-size: 32px; font-weight: 800; line-height: 1.3;
            margin-bottom: 20px; letter-spacing: -0.5px;
        }
        .article-meta {
            display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
            padding-bottom: 20px; border-bottom: 1px solid var(--border);
        }
        .author-badge {
            display: flex; align-items: center; gap: 10px; text-decoration: none;
        }
        .author-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-size: 16px; font-weight: 700; flex-shrink: 0;
        }
        .author-avatar img {
            width: 100%; height: 100%; border-radius: 50%; object-fit: cover;
        }
        .author-name { font-weight: 600; font-size: 14px; color: var(--text); }
        .meta-divider { width: 4px; height: 4px; border-radius: 50%; background: var(--border); }
        .meta-item {
            display: flex; align-items: center; gap: 4px;
            font-size: 13px; color: var(--text-secondary);
        }
        .meta-item svg { width: 14px; height: 14px; }

        /* Article content */
        .article-content {
            font-size: 16px; line-height: 1.9; color: var(--text);
            margin-bottom: 32px;
        }
        .article-content p { margin-bottom: 1.2em; }
        .article-content img {
            max-width: 100%; border-radius: 8px; margin: 24px auto; display: block;
            cursor: pointer; transition: transform .2s, box-shadow .2s;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }
        .article-content img:hover { transform: scale(1.01); box-shadow: 0 4px 20px rgba(0,0,0,.12); }
        .article-content a { text-decoration: underline; text-underline-offset: 2px; }
        .article-content blockquote {
            border-left: 4px solid var(--primary); background: var(--primary-bg);
            padding: 16px 20px; margin: 20px 0; border-radius: 0 8px 8px 0;
            color: var(--text-secondary); font-style: italic;
        }
        .article-content pre {
            background: #1e293b; color: #e2e8f0; padding: 20px;
            border-radius: 8px; overflow-x: auto; font-size: 14px;
            line-height: 1.6; margin: 20px 0; font-family: 'JetBrains Mono', 'Fira Code', monospace;
        }
        .article-content code {
            font-family: 'JetBrains Mono', 'Fira Code', monospace;
            background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 14px;
        }
        .article-content pre code { background: none; padding: 0; color: inherit; }
        .article-content ul, .article-content ol { padding-left: 24px; margin-bottom: 1.2em; }
        .article-content li { margin-bottom: 0.4em; }
        .article-content h2, .article-content h3 {
            margin-top: 1.5em; margin-bottom: 0.6em; font-weight: 700;
        }
        .article-content h2 { font-size: 24px; }
        .article-content h3 { font-size: 20px; }

        .article-tags { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; }
        .article-tag {
            display: inline-flex; align-items: center; gap: 4px;
            background: var(--primary-bg); color: var(--primary);
            padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 500;
        }

        /* Article stats bar */
        .article-stats {
            display: flex; gap: 24px; padding: 16px 0; margin-bottom: 24px;
            border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);
            font-size: 13px; color: var(--text-secondary);
        }
        .article-stats span { display: flex; align-items: center; gap: 6px; }

        /* Actions */
        .article-actions { display: flex; gap: 10px; margin-bottom: 24px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 8px 18px; border: none; border-radius: 8px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            text-decoration: none; transition: all 0.2s;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); color: #fff; }
        .btn-outline {
            background: transparent; color: var(--text-secondary);
            border: 1px solid var(--border);
        }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); }
        .btn-delete { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .btn-delete:hover { background: #dc2626; color: #fff; }

        /* Author card */
        .author-card {
            display: flex; gap: 20px; align-items: center;
            background: var(--bg); border-radius: 8px; padding: 20px 24px;
            margin-bottom: 24px;
        }
        .author-card .avatar {
            width: 56px; height: 56px; border-radius: 50%; flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-size: 22px; font-weight: 700; overflow: hidden;
        }
        .author-card .avatar img { width: 100%; height: 100%; object-fit: cover; }
        .author-card .info { flex: 1; }
        .author-card .name { font-weight: 700; font-size: 16px; margin-bottom: 2px; }
        .author-card .sign { font-size: 13px; color: var(--text-secondary); }
        .author-card .stats { display: flex; gap: 16px; margin-top: 8px; font-size: 13px; color: var(--text-secondary); }

        /* Prev/Next */
        .prev-next {
            display: flex; gap: 16px; margin-bottom: 24px;
        }
        .prev-next a {
            flex: 1; display: block; padding: 16px 20px;
            background: var(--bg); border-radius: 8px;
            transition: all 0.2s; border: 1px solid transparent;
        }
        .prev-next a:hover { border-color: var(--primary); }
        .prev-next .label { font-size: 12px; color: var(--text-muted); margin-bottom: 4px; }
        .prev-next .title { font-size: 14px; font-weight: 600; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .prev-next a:only-child { text-align: center; }
        .prev-next .disabled {
            flex: 1; padding: 16px 20px; background: var(--bg);
            border-radius: 8px; opacity: 0.4; cursor: default;
        }

        /* Related articles */
        .related-section { margin-bottom: 24px; }
        .related-title {
            font-size: 18px; font-weight: 700; margin-bottom: 16px;
            display: flex; align-items: center; gap: 8px;
        }
        .related-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;
        }
        .related-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 8px; padding: 16px; transition: all 0.2s;
        }
        .related-card:hover { border-color: var(--primary); box-shadow: 0 2px 8px rgba(79,70,229,.1); }
        .related-card .r-title {
            font-size: 14px; font-weight: 600; margin-bottom: 8px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .related-card .r-title a { color: var(--text); }
        .related-card .r-title a:hover { color: var(--primary); }
        .related-card .r-meta { font-size: 12px; color: var(--text-muted); display: flex; gap: 12px; }

        /* Comments */
        .comments-card {
            background: var(--card); border-radius: var(--radius);
            box-shadow: 0 1px 3px rgba(0,0,0,.06); padding: 32px 40px;
        }
        .comments-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px;
        }
        .comments-header h2 {
            font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 8px;
        }
        .comment-count-badge {
            background: var(--primary); color: #fff; padding: 2px 10px;
            border-radius: 12px; font-size: 13px; font-weight: 600;
        }
        .comment-form-wrap {
            background: var(--bg); border-radius: 8px; padding: 20px; margin-bottom: 24px;
        }
        .comment-form-wrap textarea {
            width: 100%; min-height: 100px; padding: 12px 14px;
            border: 1px solid var(--border); border-radius: 8px; font-size: 14px;
            font-family: inherit; resize: vertical; margin-bottom: 12px;
            transition: border-color 0.2s;
        }
        .comment-form-wrap textarea:focus { outline: none; border-color: var(--primary); }
        .comment-form-wrap .btn-submit {
            background: var(--primary); color: #fff; padding: 10px 24px;
            border: none; border-radius: 8px; font-size: 14px; font-weight: 600;
            cursor: pointer; transition: background 0.2s;
        }
        .comment-form-wrap .btn-submit:hover { background: var(--primary-dark); }
        .comment-login-tip {
            background: #fff7ed; border: 1px solid #fed7aa;
            padding: 16px 20px; border-radius: 8px; margin-bottom: 24px;
            color: #c2410c; font-size: 14px;
        }
        .comment-login-tip a { font-weight: 600; color: var(--primary); }
        .comment-list { list-style: none; }
        .comment-item {
            padding: 20px 0; border-bottom: 1px solid var(--border);
        }
        .comment-item:last-child { border-bottom: none; }
        .comment-item-header {
            display: flex; align-items: center; gap: 12px; margin-bottom: 10px;
        }
        .comment-avatar {
            width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 600;
        }
        .comment-user-info .c-name { font-weight: 600; font-size: 14px; }
        .comment-user-info .c-time { font-size: 12px; color: var(--text-muted); }
        .comment-body { font-size: 14px; line-height: 1.7; padding-left: 48px; }
        .comment-empty {
            text-align: center; padding: 40px 20px; color: var(--text-secondary);
        }
        .comment-empty .empty-icon { font-size: 40px; margin-bottom: 12px; }
        .comment-empty .empty-text { font-size: 15px; }
        .comment-empty .empty-sub { font-size: 13px; color: var(--text-muted); margin-top: 4px; }

        /* Lightbox */
        .lightbox {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,.92); z-index: 9999;
            justify-content: center; align-items: center; cursor: pointer;
        }
        .lightbox.active { display: flex; }
        .lightbox img { max-width: 90%; max-height: 90%; object-fit: contain; border-radius: 4px; }
        .lightbox .close-btn {
            position: absolute; top: 20px; right: 30px; color: #fff;
            font-size: 40px; cursor: pointer; z-index: 10000; line-height: 1;
        }
        .lightbox .close-btn:hover { opacity: 0.7; }

        /* Back to top */
        .back-top {
            position: fixed; bottom: 30px; right: 30px; width: 44px; height: 44px;
            background: var(--card); color: var(--text); border: 1px solid var(--border);
            border-radius: 50%; font-size: 20px; cursor: pointer; display: none;
            z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,.1);
            transition: all 0.3s; align-items: center; justify-content: center;
        }
        .back-top:hover { background: var(--primary); color: #fff; border-color: var(--primary); }

        /* Footer */
        .page-footer {
            text-align: center; padding: 32px 0 0;
            color: var(--text-muted); font-size: 13px;
        }

        @media(max-width:768px){
            .page-wrap { padding: 12px 10px 24px; }
            .article-card { padding: 20px; }
            .comments-card { padding: 20px; }
            .article-header h1 { font-size: 24px; }
            .article-content { font-size: 15px; }
            .related-grid { grid-template-columns: 1fr; }
            .prev-next { flex-direction: column; }
            .author-card { flex-direction: column; text-align: center; }
            .article-meta { gap: 10px; }
            .meta-divider { display: none; }
            .article-stats { flex-wrap: wrap; gap: 12px; }
        }
    </style>
</head>
<body>
<div id="reading-progress"></div>
<?php include "../includes/nav.php"; ?>

<div class="page-wrap">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="../index.php">首页</a>
        <span>/</span>
        <a href="file_list.php">文章列表</a>
        <span>/</span>
        <span><?=htmlspecialchars(mb_substr($article["title"], 0, 20))?></span>
    </div>

    <!-- Article -->
    <article class="article-card">
        <header class="article-header">
            <h1><?=htmlspecialchars($article["title"])?></h1>
            <div class="article-meta">
                <a href="../user/user_home.php?id=<?=intval($authorInfo["uid"] ?? 0)?>" class="author-badge">
                    <div class="author-avatar">
                        <?php if($authorInfo && $authorInfo["photo"] && $authorInfo["photo"] != "nophoto.gif"): ?>
                            <img src="../images/member/<?=htmlspecialchars($authorInfo["photo"])?>" alt="">
                        <?php else: ?>
                            <?=mb_substr($article["author"], 0, 1)?>
                        <?php endif; ?>
                    </div>
                    <span class="author-name"><?=htmlspecialchars($article["author"])?></span>
                </a>
                <span class="meta-divider"></span>
                <span class="meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <?=date("Y-m-d", $article["time"])?>
                </span>
                <span class="meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    <?=$article["views"]?> 次
                </span>
                <span class="meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <?=$readingTime?> 分钟
                </span>
            </div>
        </header>

        <div class="article-content"><?=nl2br(htmlspecialchars($article["content"]))?></div>

        <?php if(!empty($images)): ?>
        <div class="article-tags">
            <?php foreach($images as $img): ?>
                <span class="article-tag">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    图片
                </span>
            <?php endforeach; ?>
        </div>
        <div class="article-images" style="margin-bottom:24px;">
            <?php foreach($images as $img): ?>
                <img src="<?=htmlspecialchars(article_img_src($img))?>" alt="文章图片" onclick="openLightbox(this.src)" style="max-width:100%;border-radius:8px;margin-bottom:12px;display:block;cursor:pointer;transition:transform .2s;box-shadow:0 2px 8px rgba(0,0,0,.08);">
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="article-stats">
            <span>📝 字数 <?=$charCount?></span>
            <span>⏱ 阅读约 <?=$readingTime?> 分钟</span>
            <span>👁 浏览 <?=$article["views"]?> 次</span>
        </div>

        <?php if($isAuthor): ?>
        <div class="article-actions">
            <a href="edit_article.php?id=<?=$article["id"]?>" class="btn btn-primary">✏️ 编辑文章</a>
            <form id="deleteForm" action="../doAction.php?a=delete_article" method="post" style="display:inline;">
                <?=csrf_field()?>
                <input type="hidden" name="id" value="<?=$article["id"]?>">
                <button type="button" onclick="confirmDelete()" class="btn btn-delete">🗑 删除文章</button>
            </form>
        </div>
        <?php endif; ?>

        <!-- Author card -->
        <div class="author-card">
            <div class="avatar">
                <?php if($authorInfo && $authorInfo["photo"] && $authorInfo["photo"] != "nophoto.gif"): ?>
                    <img src="../images/member/<?=htmlspecialchars($authorInfo["photo"])?>" alt="">
                <?php else: ?>
                    <?=mb_substr($article["author"], 0, 1)?>
                <?php endif; ?>
            </div>
            <div class="info">
                <div class="name"><?=htmlspecialchars($article["author"])?></div>
                <div class="sign"><?=htmlspecialchars($authorInfo["sign"] ?? "这个人很懒，什么都没写")?></div>
                <div class="stats">
                    <span>📄 文章数 <?=count($relatedArticles)+1?></span>
                </div>
            </div>
            <a href="../user/user_home.php?id=<?=intval($authorInfo["uid"] ?? 0)?>" class="btn btn-outline" style="flex-shrink:0;">查看主页</a>
        </div>

        <!-- Prev / Next -->
        <?php if($prevArticle || $nextArticle): ?>
        <div class="prev-next">
            <?php if($prevArticle): ?>
            <a href="file_show.php?id=<?=$prevArticle["id"]?>">
                <div class="label">← 上一篇</div>
                <div class="title"><?=htmlspecialchars($prevArticle["title"])?></div>
            </a>
            <?php else: ?>
            <div class="disabled"><div class="label">← 上一篇</div><div class="title">没有了</div></div>
            <?php endif; ?>
            <?php if($nextArticle): ?>
            <a href="file_show.php?id=<?=$nextArticle["id"]?>">
                <div class="label">下一篇 →</div>
                <div class="title"><?=htmlspecialchars($nextArticle["title"])?></div>
            </a>
            <?php else: ?>
            <div class="disabled"><div class="label">下一篇 →</div><div class="title">没有了</div></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </article>

    <!-- Related -->
    <?php if(!empty($relatedArticles)): ?>
    <div class="related-section">
        <div class="related-title">📌 更多来自 <strong><?=htmlspecialchars($article["author"])?></strong> 的文章</div>
        <div class="related-grid">
            <?php foreach($relatedArticles as $ra): ?>
            <div class="related-card">
                <div class="r-title"><a href="file_show.php?id=<?=$ra["id"]?>"><?=htmlspecialchars($ra["title"])?></a></div>
                <div class="r-meta">
                    <span>👁 <?=$ra["views"]?></span>
                    <span>📅 <?=date("Y-m-d", $ra["time"])?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Comments -->
    <div class="comments-card">
        <div class="comments-header">
            <h2>💬 评论 <span class="comment-count-badge"><?=$commentCount?></span></h2>
        </div>

        <?php if(isset($_SESSION["username"])): ?>
        <div class="comment-form-wrap">
            <form action="../doAction.php?a=add_comment" method="post">
                <?=csrf_field()?>
                <input type="hidden" name="article_id" value="<?=$article["id"]?>">
                <textarea name="content" placeholder="写下你的评论..." required></textarea>
                <button type="submit" class="btn-submit">发表评论</button>
            </form>
        </div>
        <?php else: ?>
        <div class="comment-login-tip">💡 请先 <a href="../auth/login.php">登录</a> 后再发表评论</div>
        <?php endif; ?>

        <?php if(empty($comments)): ?>
        <div class="comment-empty">
            <div class="empty-icon">💬</div>
            <div class="empty-text">暂无评论</div>
            <div class="empty-sub">快来抢沙发吧！</div>
        </div>
        <?php else: ?>
        <ul class="comment-list">
            <?php foreach($comments as $comment): ?>
            <li class="comment-item">
                <div class="comment-item-header">
                    <div class="comment-avatar"><?=mb_substr($comment["username"], 0, 1)?></div>
                    <div class="comment-user-info">
                        <div class="c-name"><?=htmlspecialchars($comment["username"])?></div>
                        <div class="c-time"><?=date("Y-m-d H:i", $comment["time"])?></div>
                    </div>
                </div>
                <div class="comment-body"><?=nl2br(htmlspecialchars($comment["content"]))?></div>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>

    <footer class="page-footer">
        <p>&copy; <?=date("Y")?> 我的博客</p>
    </footer>
</div>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <span class="close-btn">&times;</span>
    <img id="lightboxImg" src="" alt="">
</div>

<button class="back-top" id="backTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

<script>
// Reading progress
window.addEventListener('scroll', function() {
    var scrollTop = window.scrollY;
    var docHeight = document.documentElement.scrollHeight - window.innerHeight;
    var progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    document.getElementById('reading-progress').style.width = progress + '%';
    
    var btn = document.getElementById('backTop');
    btn.style.display = scrollTop > 400 ? 'flex' : 'none';
});

function confirmDelete() {
    if(confirm('确定要删除这篇文章吗？此操作不可恢复！')) {
        document.getElementById('deleteForm').submit();
    }
}

function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') closeLightbox();
});
</script>
</body>
</html>
