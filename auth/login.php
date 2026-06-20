<?php session_start(); include "../includes/security.php"; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>用户登录</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "PingFang SC", "Microsoft YaHei", sans-serif;
            min-height: 100vh;
            display: flex;
        }

        /* ===== 左侧角色区 ===== */
        .characters-side {
            display: none;
            width: 50%;
            background: linear-gradient(135deg, #6C3FF5, #4f46e5);
            position: relative;
            overflow: hidden;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px;
        }
        @media (min-width: 1024px) { .characters-side { display: flex; } }

        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,0.9);
            font-weight: 600;
            font-size: 18px;
            z-index: 2;
            position: relative;
        }
        .brand-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .characters-stage {
            flex: 1;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            position: relative;
            z-index: 2;
        }
        .stage-inner {
            position: relative;
            width: 520px;
            height: 400px;
        }

        /* ===== 角色通用 ===== */
        .char-box {
            position: absolute;
            bottom: 0;
            transition: transform 0.6s ease-in-out, height 0.6s ease-in-out;
        }
        .char-box .eyes {
            position: absolute;
            display: flex;
            transition: all 0.6s ease-in-out;
        }
        .eye {
            background: #fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            transition: height 0.15s ease;
            overflow: hidden;
        }
        .pupil {
            background: #2D2D2D;
            border-radius: 50%;
            transition: transform 0.1s ease-out;
        }

        /* 紫色角色 */
        .char-purple {
            left: 70px;
            width: 170px; height: 400px;
            background: #6C3FF5;
            border-radius: 10px 10px 0 0;
            z-index: 1;
        }
        .char-purple .eyes { gap: 28px; left: 38px; top: 45px; }
        .char-purple .eye { width: 20px; height: 20px; }

        /* 黑色角色 */
        .char-black {
            left: 230px;
            width: 120px; height: 310px;
            background: #2D2D2D;
            border-radius: 8px 8px 0 0;
            z-index: 2;
        }
        .char-black .eyes { gap: 22px; left: 26px; top: 30px; }
        .char-black .eye { width: 18px; height: 18px; }

        /* 橙色角色（半圆） */
        .char-orange {
            left: 0;
            width: 220px; height: 190px;
            background: #FF9B6B;
            border-radius: 110px 110px 0 0;
            z-index: 3;
        }
        .char-orange .eyes { gap: 28px; left: 68px; top: 80px; }
        .char-orange .eye { background: transparent; }
        .char-orange .pupil { width: 14px; height: 14px; }

        /* 黄色角色 */
        .char-yellow {
            left: 320px;
            width: 130px; height: 220px;
            background: #E8D754;
            border-radius: 65px 65px 0 0;
            z-index: 4;
        }
        .char-yellow .eyes { gap: 22px; left: 36px; top: 38px; }
        .char-yellow .eye { background: transparent; }
        .char-yellow .pupil { width: 14px; height: 14px; }
        .char-yellow .mouth {
            width: 70px; height: 4px;
            background: #2D2D2D;
            border-radius: 2px;
            position: absolute;
            left: 30px; top: 82px;
            transition: all 0.2s ease;
        }

        /* 背景装饰 */
        .deco-grid {
            position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .deco-blur-1 {
            position: absolute; top: 20%; right: 20%;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            filter: blur(60px);
        }
        .deco-blur-2 {
            position: absolute; bottom: 15%; left: 15%;
            width: 400px; height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            filter: blur(80px);
        }

        .footer-links {
            display: flex; gap: 24px;
            color: rgba(255,255,255,0.4);
            font-size: 13px;
            z-index: 2;
            position: relative;
        }
        .footer-links a { color: inherit; text-decoration: none; }
        .footer-links a:hover { color: rgba(255,255,255,0.8); }

        /* ===== 右侧表单区 ===== */
        .form-side {
            width: 100%;
            display: flex; align-items: center; justify-content: center;
            padding: 40px 24px;
            background: #fff;
        }
        @media (min-width: 1024px) { .form-side { width: 50%; } }

        .form-container {
            width: 100%;
            max-width: 400px;
        }

        .mobile-logo {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            font-weight: 600; font-size: 18px; margin-bottom: 48px;
        }
        .mobile-logo .brand-icon {
            background: rgba(108,63,245,0.1);
            color: #6C3FF5;
        }
        @media (min-width: 1024px) { .mobile-logo { display: none; } }

        .form-header {
            text-align: center; margin-bottom: 36px;
        }
        .form-header h1 {
            font-size: 28px; font-weight: 700;
            color: #1e293b; margin-bottom: 6px;
        }
        .form-header p {
            color: #94a3b8; font-size: 14px;
        }

        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 14px; font-weight: 500;
            color: #334155; margin-bottom: 6px;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%; height: 44px;
            padding: 0 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            color: #1e293b;
            background: #fff;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-group input:focus {
            border-color: #6C3FF5;
            box-shadow: 0 0 0 3px rgba(108,63,245,0.1);
        }

        .password-wrap {
            position: relative;
        }
        .password-wrap input { padding-right: 70px !important; }
        .toggle-pass {
            position: absolute; right: 4px; top: 50%;
            transform: translateY(-50%);
            background: #f1f5f9; border: none; border-radius: 6px;
            cursor: pointer; font-size: 13px; font-weight: 500;
            line-height: 1; padding: 6px 10px; color: #64748b;
        }
        .toggle-pass:hover { background: #e2e8f0; color: #1e293b; }

        .captcha-row { position: relative; }
        .captcha-row input { width: 100%; height: 44px; padding-right: 140px; }
        .captcha-row img { position: absolute; right: 0; top: 0; height: 44px; width: auto; border: 1px solid #e2e8f0; border-radius: 0 8px 8px 0; cursor: pointer; }
        .captcha-hint { font-size: 12px; color: #94a3b8; margin-top: 4px; }
        .captcha-hint {
            font-size: 12px; color: #94a3b8; margin-top: 4px;
        }

        .btn-login {
            width: 100%; height: 44px;
            background: #6C3FF5;
            color: #fff;
            border: none; border-radius: 8px;
            font-size: 16px; font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-login:hover { background: #5a32d4; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .signup-link {
            text-align: center;
            font-size: 14px; color: #94a3b8;
            margin-top: 32px;
        }
        .signup-link a {
            color: #1e293b; font-weight: 500;
            text-decoration: none;
        }
        .signup-link a:hover { text-decoration: underline; }

        .error-msg {
            padding: 10px 14px;
            font-size: 14px;
            color: #ef4444;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            margin-bottom: 16px;
            display: none;
        }
        .error-msg.show { display: block; }
    </style>
    <style>
        @media(max-width:768px){
            .form-side{padding:24px 16px}
            .form-header h1{font-size:24px}
            .form-group{margin-bottom:14px}
            .captcha-row input{padding-right:110px}
            .footer-links{flex-wrap:wrap;gap:12px;justify-content:center}
        }
    </style>
</head>
<body>

<!-- 左侧角色区 -->
<div class="characters-side" id="charSide">
    <div class="brand">
        <div class="brand-icon">✦</div>
        我的博客
    </div>

    <div class="characters-stage">
        <div class="stage-inner">
            <!-- 紫色角色 -->
            <div class="char-box char-purple" id="charPurple">
                <div class="eyes" id="eyesPurple">
                    <div class="eye"><div class="pupil" style="width:8px;height:8px;"></div></div>
                    <div class="eye"><div class="pupil" style="width:8px;height:8px;"></div></div>
                </div>
            </div>
            <!-- 黑色角色 -->
            <div class="char-box char-black" id="charBlack">
                <div class="eyes" id="eyesBlack">
                    <div class="eye"><div class="pupil" style="width:7px;height:7px;"></div></div>
                    <div class="eye"><div class="pupil" style="width:7px;height:7px;"></div></div>
                </div>
            </div>
            <!-- 橙色角色 -->
            <div class="char-box char-orange" id="charOrange">
                <div class="eyes" id="eyesOrange">
                    <div class="eye"><div class="pupil"></div></div>
                    <div class="eye"><div class="pupil"></div></div>
                </div>
            </div>
            <!-- 黄色角色 -->
            <div class="char-box char-yellow" id="charYellow">
                <div class="eyes" id="eyesYellow">
                    <div class="eye"><div class="pupil"></div></div>
                    <div class="eye"><div class="pupil"></div></div>
                </div>
                <div class="mouth"></div>
            </div>
        </div>
    </div>

    <div class="footer-links">
        <a href="#">隐私政策</a>
        <a href="#">服务条款</a>
        <a href="#">联系我们</a>
    </div>

    <div class="deco-grid"></div>
    <div class="deco-blur-1"></div>
    <div class="deco-blur-2"></div>
</div>

<!-- 右侧表单区 -->
<div class="form-side">
    <div class="form-container">
        <div class="mobile-logo">
            <div class="brand-icon">✦</div>
            我的博客
        </div>

        <div class="form-header">
            <h1>Welcome back!</h1>
            <p>请登录您的账号</p>
        </div>

        <form action="../doAction.php?a=login" method="post">
            <?=csrf_field()?>
            <div id="errorMsg" class="error-msg"></div>

            <div class="form-group">
                <label>用户名 / 手机号 *</label>
                <input type="text" name="name" placeholder="请输入用户名或手机号" id="inputUser" required>
            </div>

            <div class="form-group">
                <label>密码 *</label>
                <div class="password-wrap">
                    <input type="password" name="pass" placeholder="请输入密码" id="inputPass" required>
                    <button type="button" class="toggle-pass" id="togglePass" tabindex="-1">显示</button>
                </div>
            </div>

            <div class="form-group">
                <label>验证码 *</label>
                <div class="captcha-row">
                    <input type="text" name="code" placeholder="请输入验证码" maxlength="4" required>
                    <img id="checkpic" src="../code.php" onclick="this.src='../code.php?'+Math.random()" alt="验证码">
                </div>
                <div class="captcha-hint">点击图片刷新验证码</div>
            </div>

            <button type="submit" class="btn-login">登 录</button>
        </form>

        <div class="signup-link">
            还没有账号？<a href="Register.php">立即注册</a>
        </div>
        <div style="text-align:center;font-size:14px;color:#94a3b8;margin-top:12px;">
            <a href="../index.php" style="color:#64748b;text-decoration:none;">← 返回首页</a>
        </div>
    </div>
</div>

<script>
(function(){
    // ===== 瞳孔追踪鼠标 =====
    const pupils = document.querySelectorAll('.pupil');
    const maxDist = 6;

    document.addEventListener('mousemove', function(e) {
        pupils.forEach(function(el) {
            const rect = el.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;
            let dx = e.clientX - cx;
            let dy = e.clientY - cy;
            const dist = Math.min(Math.sqrt(dx*dx + dy*dy), maxDist);
            const angle = Math.atan2(dy, dx);
            const x = Math.cos(angle) * dist;
            const y = Math.sin(angle) * dist;
            el.style.transform = 'translate(' + x + 'px,' + y + 'px)';
        });
    });

    // ===== 角色眨眼 =====
    function startBlink(selector) {
        var eyes = document.querySelectorAll(selector);
        function blink() {
            eyes.forEach(function(e) { e.style.height = '2px'; });
            setTimeout(function() {
                eyes.forEach(function(e) { e.style.height = ''; });
            }, 150);
            setTimeout(blink, Math.random() * 4000 + 3000);
        }
        setTimeout(blink, Math.random() * 3000);
    }
    startBlink('.char-purple .eye');
    startBlink('.char-black .eye');

    // ===== 密码显示切换 =====
    var passInput = document.getElementById('inputPass');
    var toggleBtn = document.getElementById('togglePass');
    toggleBtn.addEventListener('click', function() {
        if (passInput.type === 'password') {
            passInput.type = 'text';
            toggleBtn.textContent = '隐藏';
        } else {
            passInput.type = 'password';
            toggleBtn.textContent = '显示';
        }
    });

    // ===== 表单提交前检查验证码 =====
    // (doAction.php 已有后端验证)

    // ===== 角色倾斜跟随鼠标（简化版） =====
    var charPurple = document.getElementById('charPurple');
    var charBlack  = document.getElementById('charBlack');
    var charOrange = document.getElementById('charOrange');
    var charYellow = document.getElementById('charYellow');

    document.addEventListener('mousemove', function(e) {
        var side = document.getElementById('charSide');
        var sRect = side.getBoundingClientRect();
        var mx = e.clientX - sRect.left;
        var my = e.clientY - sRect.top;
        var cw = sRect.width;
        var ch = sRect.height;

        // 相对位置 -1..1
        var nx = (mx / cw) * 2 - 1;
        var ny = (my / ch) * 2 - 1;

        var skewP = Math.max(-6, Math.min(6, -nx * 5));
        var skewB = Math.max(-6, Math.min(6, -nx * 4));
        var skewO = Math.max(-6, Math.min(6, -nx * 3));
        var skewY = Math.max(-6, Math.min(6, -nx * 3));

        charPurple.style.transform = 'skewX(' + skewP + 'deg)';
        charBlack.style.transform  = 'skewX(' + skewB + 'deg)';
        charOrange.style.transform = 'skewX(' + skewO + 'deg)';
        charYellow.style.transform = 'skewX(' + skewY + 'deg)';

        // 眼睛位置微调
        var epX = nx * 8;
        var epY = ny * 5;
        document.getElementById('eyesPurple').style.transform = 'translate(' + epX + 'px,' + epY + 'px)';
        document.getElementById('eyesBlack').style.transform  = 'translate(' + epX + 'px,' + epY + 'px)';
        document.getElementById('eyesOrange').style.transform = 'translate(' + epX + 'px,' + epY + 'px)';
        document.getElementById('eyesYellow').style.transform = 'translate(' + epX + 'px,' + epY + 'px)';
    });

    // ===== 打字时角色互动 =====
    var typingTimer = null;
    var inputUser = document.getElementById('inputUser');
    var inputPass = document.getElementById('inputPass');
    var characterBoxes = document.querySelectorAll('.char-box');

    function onTypingStart() {
        characterBoxes.forEach(function(b) {
            if (b.classList.contains('char-purple')) {
                b.style.height = '430px';
                var eyes = b.querySelector('.eyes');
                if (eyes) { eyes.style.top = '60px'; eyes.style.left = '55px'; }
            }
            if (b.classList.contains('char-black')) {
                b.style.transform = 'skewX(0deg) translateX(10px)';
                var eyes = b.querySelector('.eyes');
                if (eyes) { eyes.style.top = '20px'; }
            }
        });
    }

    function onTypingEnd() {
        characterBoxes.forEach(function(b) {
            if (b.classList.contains('char-purple')) {
                b.style.height = '';
                var eyes = b.querySelector('.eyes');
                if (eyes) { eyes.style.top = ''; eyes.style.left = ''; }
            }
            if (b.classList.contains('char-black')) {
                b.style.transform = '';
                var eyes = b.querySelector('.eyes');
                if (eyes) { eyes.style.top = ''; }
            }
        });
    }

    inputUser.addEventListener('focus', onTypingStart);
    inputUser.addEventListener('blur', onTypingEnd);
    inputPass.addEventListener('focus', onTypingStart);
    inputPass.addEventListener('blur', onTypingEnd);
})();
</script>
</body>
</html>
