<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>我的博客 - 创作·分享·连接</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html,body{width:100%;height:100%;overflow:hidden}
        body {
            font-family: -apple-system, BlinkMacSystemFont, "PingFang SC", "Microsoft YaHei", sans-serif;
            background: #0A0A0F;
            color: #fff;
            line-height: 1.6;
        }
        a { color: inherit; text-decoration: none; }

        /* ===== 页面过渡 ===== */
        .page{position:fixed;inset:0;display:flex;flex-direction:column;justify-content:center;transition:transform 0.7s cubic-bezier(.4,0,.2,1),opacity 0.7s cubic-bezier(.4,0,.2,1);will-change:transform,opacity}
        .page.up{transform:translateY(-100%);opacity:0;pointer-events:none}
        .page.down{transform:translateY(100%);opacity:0;pointer-events:none}
        .page.active{transform:translateY(0);opacity:1;pointer-events:auto}

        /* ===== 导航栏 ===== */
        .navbar {
            background: rgba(255,255,255,0.08) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            margin: 12px auto !important;
            padding: 8px 24px !important;
            max-width: 800px !important;
            border-radius: 50px !important;
            width: auto !important;
            border: 1px solid rgba(255,255,255,0.12) !important;
            position: fixed !important; top: 12px; left: 0; right: 0; z-index: 999;
            transition: opacity .5s ease,transform .5s ease;
        }
        .nav-inner { padding: 0 !important; }
        .nav-brand { color: #fff !important; }
        .nav-links a { color: rgba(255,255,255,0.9) !important; }
        .nav-links a:hover { color: #fff !important; border-color: rgba(255,255,255,0.5) !important; }

        @media(max-width:768px){
            .navbar{margin:8px auto !important;padding:10px 16px !important;max-width:96% !important;border-radius:30px !important;top:8px !important}
        }

        /* ===== In-page fade up ===== */
        .active .features-inner,.active .faq-inner,.active .contact-inner,.active .hero-inner{animation:fadeUp .7s ease both}
        .active .footer-wrap{animation:fadeUp .7s ease both}
        @keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
        .scroll-dots{position:fixed;right:24px;top:50%;transform:translateY(-50%);z-index:998;display:flex;flex-direction:column;gap:10px}
        .scroll-dot{width:10px;height:10px;border-radius:50%;border:1px solid rgba(255,255,255,.65);background:rgba(255,255,255,.18);cursor:pointer;transition:all .25s}
        .scroll-dot.active{height:28px;border-radius:999px;background:#fff;box-shadow:0 0 18px rgba(255,255,255,.45)}
        .scroll-hint{position:fixed;left:50%;bottom:22px;transform:translateX(-50%);z-index:998;color:rgba(255,255,255,.82);font-size:12px;font-weight:700;letter-spacing:0;text-align:center;pointer-events:none;transition:opacity .25s}
        .scroll-hint span{display:block;font-size:18px;line-height:1;animation:hintBounce 1.4s ease-in-out infinite}
        @keyframes hintBounce{0%,100%{transform:translateY(0);opacity:.65}50%{transform:translateY(5px);opacity:1}}
        @media(max-width:768px){
            .scroll-dots{right:10px;gap:8px}
            .scroll-dot{width:8px;height:8px}
            .scroll-dot.active{height:22px}
            .scroll-hint{bottom:12px;font-size:11px}
        }
    </style>
</head>
<body>

<?php include "includes/nav.php"; ?>
<?php include "assets/lightfall/include.php"; ?>
<div class="scroll-dots" id="scrollDots" aria-label="首页页面位置"></div>
<div class="scroll-hint" id="scrollHint">向下滚动<span>⌄</span></div>

<script>
window.__INITIAL_DATA__ = {
    loggedIn: <?= json_encode(isset($_SESSION['username'])) ?>
};
</script>

<script>
(function() {
    function setupPages() {
        if (window.__homePagerInitialized) return;
        var pages = document.querySelectorAll('.hero,.features-section,.faq-section,.contact-section,.footer');
        if (!pages.length) { setTimeout(setupPages, 100); return; }
        window.__homePagerInitialized = true;

        var current = 0, animating = false;
        var dots = document.getElementById('scrollDots');
        var hint = document.getElementById('scrollHint');

        function updateIndicator() {
            if (dots) {
                Array.prototype.forEach.call(dots.children, function(dot, i) {
                    dot.className = 'scroll-dot' + (i === current ? ' active' : '');
                });
            }
            if (hint) {
                hint.style.opacity = current >= pages.length - 1 ? '0' : '1';
                hint.innerHTML = current >= pages.length - 1 ? '已到底部<span>⌃</span>' : '向下滚动<span>⌄</span>';
            }
        }

        pages.forEach(function(el, i) {
            el.style.cssText = 'position:fixed;inset:0;display:flex;flex-direction:column;justify-content:center;align-items:center;z-index:' + (pages.length - i) + ';opacity:0;visibility:hidden;pointer-events:none;overflow:auto;transform:scale(0.95);background:rgba(0,0,0,0.15)';
            if (i === 0) {
                el.style.opacity = '1';
                el.style.visibility = 'visible';
                el.style.transform = 'scale(1)';
                el.style.pointerEvents = 'auto';
                el.classList.add('active');
            } else {
                el.classList.remove('active');
            }
        });
        if (dots) {
            dots.innerHTML = '';
            pages.forEach(function(_, i) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'scroll-dot' + (i === 0 ? ' active' : '');
                dot.setAttribute('aria-label', '跳转到第 ' + (i + 1) + ' 屏');
                dot.onclick = function() { goTo(i); };
                dots.appendChild(dot);
            });
        }
        updateIndicator();

        function goTo(idx) {
            if (animating || idx === current || idx < 0 || idx >= pages.length) return;
            animating = true;
            var dir = idx > current ? 1 : -1;
            var out = pages[current];
            var inn = pages[idx];
            pages.forEach(function(el, i) {
                if (i !== current && i !== idx) {
                    el.style.transition = '';
                    el.style.opacity = '0';
                    el.style.visibility = 'hidden';
                    el.style.pointerEvents = 'none';
                    el.style.transform = 'scale(0.95)';
                    el.classList.remove('active');
                }
            });
            out.style.transition = 'transform .9s ease,opacity .9s ease';
            inn.style.transition = 'transform 1s cubic-bezier(.22,1,.36,1),opacity 1s ease';
            out.style.transform = 'translateY(' + (-dir * 40) + 'px) scale(0.95)';
            out.style.opacity = '0';
            inn.style.transform = 'translateY(' + (dir * 60) + 'px) scale(0.92)';
            inn.style.opacity = '0';
            inn.style.visibility = 'visible';
            inn.style.pointerEvents = 'auto';
            requestAnimationFrame(function() {
                requestAnimationFrame(function() {
                    inn.style.transform = 'translateY(0) scale(1)';
                    inn.style.opacity = '1';
                    inn.classList.add('active');
                });
            });
            setTimeout(function() {
                out.style.transform = 'scale(0.95)';
                out.style.transition = '';
                out.classList.remove('active');
                out.style.visibility = 'hidden';
                inn.style.transition = '';
                out.style.pointerEvents = 'none';
                current = idx;
                updateIndicator();
                animating = false;
            }, 1100);
            var nav = document.querySelector('.navbar');
            if (nav) {
                if (idx === 0) { nav.style.opacity = '1'; nav.style.transform = 'translateY(0)'; nav.style.pointerEvents = 'auto'; }
                else { nav.style.opacity = '0'; nav.style.transform = 'translateY(-20px)'; nav.style.pointerEvents = 'none'; }
            }
        }

        window.addEventListener('wheel', function(e) {
            if (e.deltaY > 0) goTo(current + 1);
            else goTo(current - 1);
        }, { passive: true });

        var touchStart = 0;
        window.addEventListener('touchstart', function(e) { touchStart = e.changedTouches[0].screenY; }, { passive: true });
        window.addEventListener('touchend', function(e) {
            var diff = touchStart - e.changedTouches[0].screenY;
            if (Math.abs(diff) > 50) {
                if (diff > 0) goTo(current + 1);
                else goTo(current - 1);
            }
        }, { passive: true });
    }

    window.addEventListener('appMounted', setupPages);
    setTimeout(setupPages, 2000);
})();
</script>
</body>
</html>
