<?php session_start(); include "../includes/security.php"; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>用户注册</title>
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
            background: linear-gradient(135deg, #11998e, #0d8a7a);
            position: relative;
            overflow: hidden;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px;
        }
        @media (min-width: 1024px) { .characters-side { display: flex; } }

        .brand {
            display: flex; align-items: center; gap: 8px;
            color: rgba(255,255,255,0.9); font-weight: 600; font-size: 18px;
            z-index: 2; position: relative;
        }
        .brand-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.15); backdrop-filter: blur(8px);
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .characters-stage {
            flex: 1; display: flex; align-items: flex-end; justify-content: center;
            position: relative; z-index: 2;
        }
        .stage-inner { position: relative; width: 520px; height: 400px; }

        .char-box { position: absolute; bottom: 0; transition: transform 0.6s ease-in-out; }
        .char-box .eyes { position: absolute; display: flex; transition: all 0.6s ease-in-out; }
        .eye { background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: height 0.15s ease; overflow: hidden; }
        .pupil { background: #2D2D2D; border-radius: 50%; transition: transform 0.1s ease-out; }

        .char-purple { left: 70px; width: 170px; height: 400px; background: #6C3FF5; border-radius: 10px 10px 0 0; z-index: 1; }
        .char-purple .eyes { gap: 28px; left: 38px; top: 45px; }
        .char-purple .eye { width: 20px; height: 20px; }
        .char-black { left: 230px; width: 120px; height: 310px; background: #2D2D2D; border-radius: 8px 8px 0 0; z-index: 2; }
        .char-black .eyes { gap: 22px; left: 26px; top: 30px; }
        .char-black .eye { width: 18px; height: 18px; }
        .char-orange { left: 0; width: 220px; height: 190px; background: #FF9B6B; border-radius: 110px 110px 0 0; z-index: 3; }
        .char-orange .eyes { gap: 28px; left: 68px; top: 80px; }
        .char-orange .eye { background: transparent; }
        .char-orange .pupil { width: 14px; height: 14px; }
        .char-yellow { left: 320px; width: 130px; height: 220px; background: #E8D754; border-radius: 65px 65px 0 0; z-index: 4; }
        .char-yellow .eyes { gap: 22px; left: 36px; top: 38px; }
        .char-yellow .eye { background: transparent; }
        .char-yellow .pupil { width: 14px; height: 14px; }
        .char-yellow .mouth { width: 70px; height: 4px; background: #2D2D2D; border-radius: 2px; position: absolute; left: 30px; top: 82px; transition: all 0.2s ease; }

        .deco-grid { position: absolute; inset: 0; background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px); background-size: 20px 20px; }
        .deco-blur-1 { position: absolute; top: 20%; right: 20%; width: 300px; height: 300px; background: rgba(255,255,255,0.08); border-radius: 50%; filter: blur(60px); }
        .deco-blur-2 { position: absolute; bottom: 15%; left: 15%; width: 400px; height: 400px; background: rgba(255,255,255,0.05); border-radius: 50%; filter: blur(80px); }

        .footer-links { display: flex; gap: 24px; color: rgba(255,255,255,0.4); font-size: 13px; z-index: 2; position: relative; }
        .footer-links a { color: inherit; text-decoration: none; }
        .footer-links a:hover { color: rgba(255,255,255,0.8); }

        /* ===== 右侧表单区 ===== */
        .form-side {
            width: 100%; display: flex; align-items: center; justify-content: center;
            padding: 40px 24px; background: #fff;
        }
        @media (min-width: 1024px) { .form-side { width: 50%; } }

        .form-container { width: 100%; max-width: 420px; }

        .mobile-logo {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            font-weight: 600; font-size: 18px; margin-bottom: 32px;
        }
        .mobile-logo .brand-icon { background: rgba(17,153,142,0.1); color: #11998e; }
        @media (min-width: 1024px) { .mobile-logo { display: none; } }

        .form-header { text-align: center; margin-bottom: 28px; }
        .form-header h1 { font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 6px; }
        .form-header p { color: #94a3b8; font-size: 14px; }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; color: #334155; margin-bottom: 6px; }
        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%; height: 44px; padding: 0 14px;
            border: 1px solid #e2e8f0; border-radius: 8px;
            font-size: 15px; color: #1e293b; background: #fff;
            outline: none; transition: border-color 0.2s;
        }
        .form-group input:focus { border-color: #11998e; box-shadow: 0 0 0 3px rgba(17,153,142,0.1); }

        .phone-row { position: relative; }
        .phone-row input { width: 100%; height: 44px; padding-right: 110px; }
        .sms-btn {
            position: absolute; right: 0; top: 0; height: 44px; padding: 0 14px;
            background: #11998e; color: #fff; border: none; border-radius: 0 8px 8px 0;
            font-size: 14px; font-weight: 600; cursor: pointer; white-space: nowrap;
            transition: background 0.2s;
        }
        .sms-btn:hover { background: #0d8a7a; }
        .sms-btn:disabled { background: #94a3b8; cursor: not-allowed; }

        .captcha-row { position: relative; }
        .captcha-row input { width: 100%; height: 44px; padding-right: 140px; }
        .captcha-row img { position: absolute; right: 0; top: 0; height: 44px; width: auto; border: 1px solid #e2e8f0; border-radius: 0 8px 8px 0; cursor: pointer; }

        .agreement {
            display: flex; align-items: center; gap: 8px;
            font-size: 14px; color: #475569; margin-bottom: 16px;
        }
        .agreement input[type="radio"] { width: 16px; height: 16px; accent-color: #11998e; }
        .agreement a { color: #11998e; text-decoration: none; }
        .agreement a:hover { text-decoration: underline; }

        .btn-register {
            width: 100%; height: 44px;
            background: linear-gradient(135deg, #11998e, #0d8a7a);
            color: #fff; border: none; border-radius: 8px;
            font-size: 16px; font-weight: 600; cursor: pointer;
            transition: transform 0.15s, box-shadow 0.2s;
        }
        .btn-register:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(17,153,142,0.35); }
        .btn-register:active { transform: translateY(0); }

        .btn-reset {
            width: 100%; height: 44px; background: #f1f5f9; color: #64748b;
            border: none; border-radius: 8px; font-size: 15px; cursor: pointer;
            margin-top: 8px; transition: background 0.2s;
        }
        .btn-reset:hover { background: #e2e8f0; }

        .login-link { text-align: center; font-size: 14px; color: #94a3b8; margin-top: 20px; }
        .login-link a { color: #1e293b; font-weight: 500; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }

        .error-msg {
            padding: 10px 14px; font-size: 14px; color: #ef4444;
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 8px; margin-bottom: 14px; display: none;
        }
        .error-msg.show { display: block; }
    </style>
    <style>
        @media(max-width:768px){
            .form-side{padding:24px 16px}
            .form-header h1{font-size:24px}
            .form-group{margin-bottom:14px}
            .phone-row input{padding-right:90px}
            .sms-btn{padding:0 10px;font-size:13px}
            .captcha-row input{padding-right:110px}
            .footer-links{flex-wrap:wrap;gap:12px;justify-content:center}
        }
    </style>
</head>
<body>

<div class="characters-side">
    <div class="brand"><div class="brand-icon">✦</div> 我的博客</div>
    <div class="characters-stage">
        <div class="stage-inner">
            <div class="char-box char-purple"><div class="eyes"><div class="eye"><div class="pupil" style="width:8px;height:8px;"></div></div><div class="eye"><div class="pupil" style="width:8px;height:8px;"></div></div></div></div>
            <div class="char-box char-black"><div class="eyes"><div class="eye"><div class="pupil" style="width:7px;height:7px;"></div></div><div class="eye"><div class="pupil" style="width:7px;height:7px;"></div></div></div></div>
            <div class="char-box char-orange"><div class="eyes"><div class="eye"><div class="pupil"></div></div><div class="eye"><div class="pupil"></div></div></div></div>
            <div class="char-box char-yellow"><div class="eyes"><div class="eye"><div class="pupil"></div></div><div class="eye"><div class="pupil"></div></div></div><div class="mouth"></div></div>
        </div>
    </div>
    <div class="footer-links"><a href="#">隐私政策</a><a href="#">服务条款</a><a href="#">联系我们</a></div>
    <div class="deco-grid"></div><div class="deco-blur-1"></div><div class="deco-blur-2"></div>
</div>

<div class="form-side">
    <div class="form-container">
        <div class="mobile-logo"><div class="brand-icon">✦</div> 我的博客</div>
        <div class="form-header"><h1>创建账号</h1><p>注册成为我们的会员</p></div>

        <form action="../doAction.php?a=register" method="post" onsubmit="return validateForm()">
            <?=csrf_field()?>
            <div id="errorMsg" class="error-msg"></div>

            <div class="form-group">
                <label>用户名 *</label>
                <input type="text" name="name" placeholder="请输入用户名" required>
            </div>

            <div class="form-group">
                <label>手机号 *</label>
                <div class="phone-row">
                    <input type="text" name="phone" id="inputPhone" placeholder="请输入手机号" maxlength="11" required>
                    <button type="button" class="sms-btn" id="smsBtn" onclick="sendSms()">获取验证码</button>
                </div>
                <div class="captcha-hint" id="smsStatus"></div>
            </div>

            <div class="form-group">
                <label>短信验证码 *</label>
                <input type="text" name="sms_code" placeholder="请输入短信验证码" maxlength="6" required>
            </div>

            <div class="form-group">
                <label>密码 *</label>
                <input type="password" name="pass" placeholder="请设置登录密码" required>
            </div>

            <div class="form-group">
                <label>确认密码 *</label>
                <input type="password" name="surepass" placeholder="请再次输入密码" required>
            </div>

            <div class="form-group">
                <label>验证码 *</label>
                <div class="captcha-row">
                    <input type="text" name="code" placeholder="请输入验证码" maxlength="4" required>
                    <img id="checkpic" src="../code.php" onclick="this.src='../code.php?'+Math.random()" alt="验证码">
                </div>
                <div class="captcha-hint">点击图片刷新验证码</div>
            </div>

            <div class="agreement">
                <input type="checkbox" checked>
                <span>我已仔细阅读并接受 <a href="RegPro.php" target="_blank">博客注册条款</a></span>
            </div>

            <button type="submit" class="btn-register">注 册</button>
            <button type="reset" class="btn-reset">重 置</button>
        </form>

        <div class="login-link">已有账号？<a href="login.php">立即登录</a></div>
        <div style="text-align:center;font-size:14px;color:#94a3b8;margin-top:8px;">
            <a href="../index.php" style="color:#64748b;text-decoration:none;">← 暂不注册，返回首页</a>
        </div>
    </div>
</div>

<script>
(function(){
    var pupils = document.querySelectorAll('.pupil');
    var maxDist = 6;
    document.addEventListener('mousemove', function(e) {
        pupils.forEach(function(el) {
            var rect = el.getBoundingClientRect();
            var cx = rect.left + rect.width / 2;
            var cy = rect.top + rect.height / 2;
            var dx = e.clientX - cx;
            var dy = e.clientY - cy;
            var dist = Math.min(Math.sqrt(dx*dx + dy*dy), maxDist);
            var angle = Math.atan2(dy, dx);
            el.style.transform = 'translate(' + (Math.cos(angle) * dist) + 'px,' + (Math.sin(angle) * dist) + 'px)';
        });
    });

    function startBlink(selector) {
        var eyes = document.querySelectorAll(selector);
        function blink() {
            eyes.forEach(function(e) { e.style.height = '2px'; });
            setTimeout(function() { eyes.forEach(function(e) { e.style.height = ''; }); }, 150);
            setTimeout(blink, Math.random() * 4000 + 3000);
        }
        setTimeout(blink, Math.random() * 3000);
    }
    startBlink('.char-purple .eye');
    startBlink('.char-black .eye');

    var chars = document.querySelectorAll('.char-box');
    var eyesGroups = document.querySelectorAll('.char-box .eyes');
    document.addEventListener('mousemove', function(e) {
        var side = document.querySelector('.characters-side');
        var sRect = side.getBoundingClientRect();
        var nx = ((e.clientX - sRect.left) / sRect.width) * 2 - 1;
        var ny = ((e.clientY - sRect.top) / sRect.height) * 2 - 1;
        chars.forEach(function(el) {
            if (!el.classList.contains('char-black')) {
                el.style.transform = 'skewX(' + Math.max(-6, Math.min(6, -nx * 4)) + 'deg)';
            }
        });
        eyesGroups.forEach(function(el) {
            el.style.transform = 'translate(' + (nx * 8) + 'px,' + (ny * 5) + 'px)';
        });
    });
})();

// 短信验证码
var smsTimer = null;
var smsCountdown = 60;
function sendSms() {
    var phone = document.getElementById('inputPhone').value.trim();
    var btn = document.getElementById('smsBtn');
    var status = document.getElementById('smsStatus');

    if (!/^1\d{10}$/.test(phone)) {
        status.textContent = '请输入正确的11位手机号';
        status.style.color = '#ef4444';
        return;
    }

    // 模拟发送短信验证码
    var fakeCode = Math.floor(100000 + Math.random() * 900000);
    status.textContent = '验证码已发送至尾号 ' + phone.slice(-4) + '（开发环境验证码：' + fakeCode + '）';
    status.style.color = '#11998e';

    // 存储验证码到 session（通过 AJAX）
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '../doAction.php?a=send_sms', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send('phone=' + encodeURIComponent(phone) + '&sms_code=' + fakeCode + '&csrf_token=<?=urlencode(csrf_token())?>');

    // 倒计时
    btn.disabled = true;
    var count = smsCountdown;
    btn.textContent = count + 's';
    smsTimer = setInterval(function() {
        count--;
        if (count <= 0) {
            clearInterval(smsTimer);
            btn.disabled = false;
            btn.textContent = '重新获取';
        } else {
            btn.textContent = count + 's';
        }
    }, 1000);
}

function validateForm() {
    var pass = document.querySelector('input[name="pass"]');
    var sure = document.querySelector('input[name="surepass"]');
    var phone = document.getElementById('inputPhone');
    var err = document.getElementById('errorMsg');

    if (pass.value !== sure.value) {
        err.textContent = '两次输入的密码不一致';
        err.classList.add('show');
        return false;
    }
    if (pass.value.length < 3) {
        err.textContent = '密码长度不能少于3位';
        err.classList.add('show');
        return false;
    }
    if (!/^1\d{10}$/.test(phone.value.trim())) {
        err.textContent = '请填写正确的手机号';
        err.classList.add('show');
        return false;
    }
    err.classList.remove('show');
    return true;
}
</script>
</body>
</html>
