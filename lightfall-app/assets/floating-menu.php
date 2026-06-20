<?php
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$depth = substr_count($scriptDir, '/') - 1;
$p = $depth > 0 ? str_repeat('../', $depth) : './';
?>
<style>
.fab-wrap{position:fixed;bottom:24px;right:24px;z-index:9999}
.fab-btn{width:52px;height:52px;border-radius:50%;background:rgba(17,17,17,0.6);border:none;color:#fff;font-size:24px;cursor:pointer;box-shadow:0 0 20px rgba(0,0,0,.2);transition:background .2s;display:flex;align-items:center;justify-content:center;position:relative}
.fab-btn:hover{background:rgba(17,17,17,0.82)}
.fab-icon{display:inline-block;transition:transform .3s cubic-bezier(.4,0,.2,1)}
.fab-icon.open{transform:rotate(45deg)}
.fab-menu{position:absolute;bottom:60px;right:0;display:flex;flex-direction:column;align-items:flex-end;gap:8px;pointer-events:none;opacity:0;transform:translateY(10px);transition:all .4s cubic-bezier(.4,0,.2,1)}
.fab-menu.open{pointer-events:auto;opacity:1;transform:translateY(0)}
.fab-item{display:flex;align-items:center;gap:8px;padding:8px 16px;background:rgba(17,17,17,0.6);border:none;border-radius:12px;color:#fff;font-size:14px;cursor:pointer;white-space:nowrap;backdrop-filter:blur(8px);box-shadow:0 0 20px rgba(0,0,0,.2);transform:translateX(20px);opacity:0;transition:all .3s cubic-bezier(.4,0,.2,1)}
.fab-menu.open .fab-item{transform:translateX(0);opacity:1}
.fab-menu.open .fab-item:nth-child(1){transition-delay:.05s}
.fab-menu.open .fab-item:nth-child(2){transition-delay:.1s}
.fab-menu.open .fab-item:nth-child(3){transition-delay:.15s}
.fab-menu.open .fab-item:nth-child(4){transition-delay:.2s}
.fab-menu.open .fab-item:nth-child(5){transition-delay:.25s}
.fab-item:hover{background:rgba(17,17,17,0.82)}
.fab-overlay{position:fixed;inset:0;z-index:-1;display:none}
.fab-overlay.show{display:block}
</style>

<div class="fab-wrap">
  <button class="fab-btn" id="fabBtn" onclick="toggleFab()">
    <span class="fab-icon" id="fabIcon">+</span>
  </button>
  <div class="fab-menu" id="fabMenu">
    <button class="fab-item" onclick="fabAction('写文章');toggleFab()">✍️ 写文章</button>
    <button class="fab-item" onclick="fabAction('我的文章');toggleFab()">📄 我的文章</button>
    <button class="fab-item" onclick="fabAction('个人中心');toggleFab()">👤 个人中心</button>
  </div>
  <div class="fab-overlay" id="fabOverlay" onclick="toggleFab()"></div>
</div>

<script>
function toggleFab(){
  document.getElementById('fabMenu').classList.toggle('open');
  document.getElementById('fabIcon').classList.toggle('open');
  document.getElementById('fabOverlay').classList.toggle('show');
}
function fabAction(action){
  var map={'写文章':'<?=$p?>article/file.php','我的文章':'<?=$p?>user/my_articles.php','个人中心':'<?=$p?>user/myinfo.php'};
  if(map[action]) window.location.href=map[action];
}
</script>
