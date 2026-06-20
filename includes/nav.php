<?php
if(session_status() === PHP_SESSION_NONE) session_start();
require_once dirname(__FILE__).'/security.php';

// 自动计算路径前缀：从当前页面到网站根目录
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$depth = substr_count($scriptDir, '/') - 1;
$p = $depth > 0 ? str_repeat('../', $depth) : './';

if(!isset($_SESSION["username"])){
    $navLinks = "<a href=\"{$p}index.php\">首页</a><a href=\"{$p}ai/chat.php\">🤖 与AI聊天</a><a href=\"{$p}auth/login.php\">登录</a><a href=\"{$p}auth/Register.php\">注册</a>";
} else {
    $navLinks = "<a href=\"{$p}index.php\">首页</a><a href=\"{$p}article/file_list.php\">探索文章</a><a href=\"{$p}article/file.php\">发表文章</a><a href=\"{$p}ai/chat.php\">🤖 与AI聊天</a><a href=\"{$p}user/myinfo.php\">个人中心</a><form class=\"nav-form\" action=\"{$p}doAction.php?a=loginout\" method=\"post\">".csrf_field()."<button type=\"submit\">退出</button></form>";
}
?>
<style>
.toast{position:fixed;top:20px;left:50%;transform:translateX(-50%) translateY(-80px);z-index:99999;padding:14px 24px;border-radius:8px;font-size:15px;font-weight:500;box-shadow:0 8px 30px rgba(0,0,0,.15);transition:transform .4s ease;max-width:90%;text-align:center;pointer-events:none;border:1px solid}
.toast.show{transform:translateX(-50%) translateY(0)}
.toast-success{background:#ecfdf5;color:#065f46;border-color:#6ee7b7}
.toast-error{background:#fef2f2;color:#991b1b;border-color:#fecaca}
.navbar {
    background: #fff;
    border-bottom: 4px solid #000;
    padding: 14px 0;
    position: sticky; top: 0; z-index: 100;
}
.nav-inner {
    max-width: 1200px; margin: 0 auto; padding: 0 20px;
    display: flex; justify-content: space-between; align-items: center;
}
.nav-brand { font-size: 22px; font-weight: 900; color: #000; text-decoration: none; }
.nav-links { display: flex; gap: 8px; flex-wrap: wrap; }
.nav-links a, .nav-form button {
    color: #475569; font-weight: 600; padding: 6px 12px;
    border: 2px solid transparent; transition: all 0.2s; text-decoration: none;
    white-space: nowrap;
    background: transparent; cursor: pointer; font: inherit;
}
.nav-form{display:inline;margin:0}
.nav-links a:hover, .nav-form button:hover {
    color: #000; border-color: #000;
}
@media(max-width:768px){
    .nav-inner{flex-direction:column;gap:12px}
    .nav-links{justify-content:center;gap:4px}
}
</style>
<nav class="navbar">
    <div class="nav-inner">
        <a href="<?=$p?>index.php" class="nav-brand">我的博客</a>
        <div class="nav-links">
 <?=$navLinks?>
        </div>
    </div>
</nav>
<div id="toast" class="toast"></div>
<?php if(isset($_SESSION['username'])) include dirname(__FILE__).'/../assets/floating-menu.php'; ?>
<script>
(function(){
    var t=document.getElementById('toast');
    var p=new URLSearchParams(window.location.search);
    var msg=p.get('msg'),type=p.get('type');
    if(msg&&type){
        t.textContent=decodeURIComponent(msg);
        t.className='toast toast-'+type+' show';
        setTimeout(function(){t.className='toast'},3500);
        if(window.history.replaceState) window.history.replaceState({},'',window.location.pathname);
    }
})();
</script>
