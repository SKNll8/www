<?php
session_start();
include '../Conn/conn.php';
include '../includes/security.php';
$link = $conn;

if(!isset($_SESSION['username'])){
    $m=urlencode('请先登录');
    echo "<script>window.location.href='../auth/login.php?msg=$m&type=error'</script>";
    exit();
}

$uid = $_SESSION['uid'];

// 用户详情
$sql = "select * from tb_userdetail where userid='$uid'";
$result = mysqli_query($link,$sql);
$user = mysqli_fetch_assoc($result);

// 用户账号信息（含手机号）
$sql2 = "select phone from tb_user where id='$uid'";
$result2 = mysqli_query($link,$sql2);
$account = mysqli_fetch_assoc($result2);

$photo = $user['photo'] ? $user['photo'] : 'nophoto.gif';
$phone = $account['phone'] ?? '';
$birthdayValue = '';
if(!empty($user['birthday'])){
    $birthdayValue = is_numeric($user['birthday']) ? date('Y-m-d', intval($user['birthday'])) : $user['birthday'];
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>个人中心 - 我的博客</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "PingFang SC", "Microsoft YaHei", sans-serif;
            background: #f1f5f9; color: #1e293b; line-height: 1.6; min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }

        .page-wrap { max-width: 900px; margin: 24px auto; padding: 0 20px; }

        .brutal-card {
            background: #fff; border: 4px solid #000; padding: 28px;
            margin-bottom: 20px; box-shadow: 8px 8px 0 0 rgba(0,0,0,1);
        }
        .card-header {
            display: flex; align-items: center; gap: 12px;
            padding-bottom: 16px; margin-bottom: 20px;
            border-bottom: 3px solid #000;
        }
        .card-header .icon { font-size: 26px; }
        .card-header h2 { font-size: 22px; font-weight: 900; }

        .avatar-section {
            display: flex; align-items: center; gap: 20px;
            margin-bottom: 24px; padding-bottom: 20px; border-bottom: 3px solid #e2e8f0;
        }
        .avatar-section img {
            width: 80px; height: 80px; object-fit: cover;
            border: 3px solid #000; cursor: pointer; transition: all 0.2s;
        }
        .avatar-section img:hover { transform: scale(1.05); }
        .avatar-section .info h3 { font-size: 20px; font-weight: 800; margin-bottom: 4px; }
        .avatar-section .info a { font-size: 14px; font-weight: 700; color: #6C3FF5; }
        .avatar-section .info a:hover { text-decoration: underline; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 14px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { display: block; font-size: 14px; font-weight: 700; margin-bottom: 6px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 10px 14px;
            border: 3px solid #000; font-size: 14px; font-family: inherit;
            outline: none; transition: box-shadow 0.15s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            box-shadow: 4px 4px 0 0 rgba(0,0,0,1);
        }
        .form-group textarea { min-height: 80px; resize: vertical; }
        .form-group input:disabled { background: #f1f5f9; color: #64748b; }

        .radio-group { display: flex; gap: 20px; padding: 8px 0; }
        .radio-group label { display: flex; align-items: center; gap: 8px; font-weight: 600; cursor: pointer; }
        .radio-group input[type="radio"] { width: 18px; height: 18px; accent-color: #6C3FF5; }

        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 24px; border: 3px solid #000;
            font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none;
            box-shadow: 4px 4px 0 0 rgba(0,0,0,1); transition: all 0.15s;
        }
        .btn:hover { transform: translate(-2px,-2px); box-shadow: 6px 6px 0 0 rgba(0,0,0,1); }
        .btn-primary { background: #6C3FF5; color: #fff; }
        .btn-primary:hover { background: #5a32d4; }
        .btn-outline { background: #fff; color: #000; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 6px 16px; font-size: 13px; }
        .btn-group { display: flex; gap: 12px; margin-top: 20px; grid-column: 1 / -1; }

        .current-info {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 16px; background: #f8fafc; border: 3px solid #e2e8f0;
            margin-bottom: 16px; font-size: 14px;
        }
        .current-info .label { color: #64748b; font-weight: 600; }
        .current-info .value { font-weight: 800; }
        .current-info .badge {
            margin-left: auto; font-size: 12px; font-weight: 700;
            padding: 3px 10px; border: 2px solid #000;
        }
        .badge-green { background: #10b981; color: #fff; }
        .badge-gray { background: #e2e8f0; color: #64748b; }

        .sec-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .sec-box { border: 3px solid #000; padding: 20px; }

        .phone-row { display: flex; gap: 10px; align-items: center; }
        .phone-row input { flex: 1; }
        .sms-btn {
            flex-shrink: 0; height: 42px; padding: 0 14px;
            background: #6C3FF5; color: #fff; border: 3px solid #000;
            font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap;
            box-shadow: 3px 3px 0 0 rgba(0,0,0,1); transition: all 0.15s;
        }
        .sms-btn:hover { transform: translate(-1px,-1px); box-shadow: 4px 4px 0 0 rgba(0,0,0,1); }
        .sms-btn:disabled { background: #94a3b8; cursor: not-allowed; transform: none; box-shadow: none; }
        #smsStatus { font-size: 12px; margin-top: 4px; }

        .captcha-row { display: flex; gap: 10px; align-items: center; }
        .captcha-row input { flex: 1; }
        .captcha-row img { height: 42px; border: 3px solid #000; cursor: pointer; }

        .error-msg {
            padding: 10px 14px; font-size: 14px; color: #ef4444;
            background: #fef2f2; border: 3px solid #fecaca;
            margin-bottom: 14px; display: none;
        }
        .error-msg.show { display: block; }
        .success-msg {
            padding: 10px 14px; font-size: 14px; color: #059669;
            background: #ecfdf5; border: 3px solid #6ee7b7;
            margin-bottom: 14px; display: none;
        }
        .success-msg.show { display: block; }

        .tip-box {
            padding: 12px; background: #fffbeb; border: 3px solid #f59e0b;
            font-size: 13px; color: #92400e; margin-bottom: 16px;
            display: flex; align-items: flex-start; gap: 8px;
        }
        .tip-box .ico { font-size: 18px; flex-shrink: 0; }

        .footer {
            background: #000; color: #fff; text-align: center;
            padding: 20px; font-size: 13px; border-top: 8px solid #fff;
            margin-top: 40px;
        }

        @media(max-width:768px){
            .form-grid, .sec-grid { grid-template-columns: 1fr; }
            .page-wrap { padding: 0 12px; margin: 16px auto; }
            .brutal-card { padding: 20px; }
        }
    </style>
    <script type="text/javascript" src="../assets/js/initcity.js"></script>
</head>
<body>
<?php include "../includes/nav.php"; ?>

<div class="page-wrap">

    <!-- ===== 个人信息 ===== -->
    <div class="brutal-card">
        <div class="card-header">
            <span class="icon">👤</span>
            <h2>个人信息</h2>
        </div>

        <div class="avatar-section">
            <a href="mypic.php">
                <img src="../images/member/<?php echo htmlspecialchars($photo);?>" onerror="this.src='../images/member/nophoto.gif'" alt="头像">
            </a>
            <div class="info">
                <h3><?php echo htmlspecialchars($_SESSION['username']);?></h3>
                <a href="mypic.php">修改头像 →</a>
            </div>
        </div>

        <form action="../doAction.php?a=updateinfo" method="post">
            <?=csrf_field()?>
            <div class="form-grid">
                <div class="form-group">
                    <label>用户名</label>
                    <input type="text" value="<?php echo htmlspecialchars($_SESSION['username']);?>" disabled>
                </div>
                <div class="form-group">
                    <label>昵称</label>
                    <input type="text" name="nickname" value="<?php echo htmlspecialchars($user['nickname']);?>">
                </div>
                <div class="form-group">
                    <label>邮箱</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']);?>">
                </div>
                <div class="form-group">
                    <label>QQ</label>
                    <input type="text" name="qq" value="<?php echo htmlspecialchars($user['qq']);?>">
                </div>
                <div class="form-group">
                    <label>生日</label>
                    <input type="text" name="birthday" value="<?php echo htmlspecialchars($birthdayValue);?>" placeholder="如：1999-01-01">
                </div>
                <div class="form-group">
                    <label>性别</label>
                    <div class="radio-group">
                        <label><input type="radio" name="sex" value="男" <?php if($user['sex']=='男') echo 'checked';?>> 男</label>
                        <label><input type="radio" name="sex" value="女" <?php if($user['sex']=='女') echo 'checked';?>> 女</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>所在省份</label>
                    <select name="province" id="province" onchange="set_city(this,document.getElementById('city'));">
                        <option value="0">请选择</option>
                        <option value="北京市" <?php if($user['province']=='北京市') echo 'selected';?>>北京市</option>
                        <option value="天津市" <?php if($user['province']=='天津市') echo 'selected';?>>天津市</option>
                        <option value="河北省" <?php if($user['province']=='河北省') echo 'selected';?>>河北省</option>
                        <option value="山西省" <?php if($user['province']=='山西省') echo 'selected';?>>山西省</option>
                        <option value="内蒙古自治区" <?php if($user['province']=='内蒙古自治区') echo 'selected';?>>内蒙古自治区</option>
                        <option value="辽宁省" <?php if($user['province']=='辽宁省') echo 'selected';?>>辽宁省</option>
                        <option value="吉林省" <?php if($user['province']=='吉林省') echo 'selected';?>>吉林省</option>
                        <option value="黑龙江省" <?php if($user['province']=='黑龙江省') echo 'selected';?>>黑龙江省</option>
                        <option value="上海市" <?php if($user['province']=='上海市') echo 'selected';?>>上海市</option>
                        <option value="江苏省" <?php if($user['province']=='江苏省') echo 'selected';?>>江苏省</option>
                        <option value="浙江省" <?php if($user['province']=='浙江省') echo 'selected';?>>浙江省</option>
                        <option value="安徽省" <?php if($user['province']=='安徽省') echo 'selected';?>>安徽省</option>
                        <option value="福建省" <?php if($user['province']=='福建省') echo 'selected';?>>福建省</option>
                        <option value="江西省" <?php if($user['province']=='江西省') echo 'selected';?>>江西省</option>
                        <option value="山东省" <?php if($user['province']=='山东省') echo 'selected';?>>山东省</option>
                        <option value="河南省" <?php if($user['province']=='河南省') echo 'selected';?>>河南省</option>
                        <option value="湖北省" <?php if($user['province']=='湖北省') echo 'selected';?>>湖北省</option>
                        <option value="湖南省" <?php if($user['province']=='湖南省') echo 'selected';?>>湖南省</option>
                        <option value="广东省" <?php if($user['province']=='广东省') echo 'selected';?>>广东省</option>
                        <option value="广西壮族自治区" <?php if($user['province']=='广西壮族自治区') echo 'selected';?>>广西壮族自治区</option>
                        <option value="海南省" <?php if($user['province']=='海南省') echo 'selected';?>>海南省</option>
                        <option value="重庆市" <?php if($user['province']=='重庆市') echo 'selected';?>>重庆市</option>
                        <option value="四川省" <?php if($user['province']=='四川省') echo 'selected';?>>四川省</option>
                        <option value="贵州省" <?php if($user['province']=='贵州省') echo 'selected';?>>贵州省</option>
                        <option value="云南省" <?php if($user['province']=='云南省') echo 'selected';?>>云南省</option>
                        <option value="西藏自治区" <?php if($user['province']=='西藏自治区') echo 'selected';?>>西藏自治区</option>
                        <option value="陕西省" <?php if($user['province']=='陕西省') echo 'selected';?>>陕西省</option>
                        <option value="甘肃省" <?php if($user['province']=='甘肃省') echo 'selected';?>>甘肃省</option>
                        <option value="青海省" <?php if($user['province']=='青海省') echo 'selected';?>>青海省</option>
                        <option value="宁夏回族自治区" <?php if($user['province']=='宁夏回族自治区') echo 'selected';?>>宁夏回族自治区</option>
                        <option value="新疆维吾尔自治区" <?php if($user['province']=='新疆维吾尔自治区') echo 'selected';?>>新疆维吾尔自治区</option>
                        <option value="台湾省" <?php if($user['province']=='台湾省') echo 'selected';?>>台湾省</option>
                        <option value="香港特别行政区" <?php if($user['province']=='香港特别行政区') echo 'selected';?>>香港特别行政区</option>
                        <option value="澳门特别行政区" <?php if($user['province']=='澳门特别行政区') echo 'selected';?>>澳门特别行政区</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>所在城市</label>
                    <select name="city" id="city">
                        <option value="0">请选择</option>
                    </select>
                </div>
                <div class="form-group full">
                    <label>个人签名</label>
                    <input type="text" name="sign" value="<?php echo htmlspecialchars($user['sign']);?>" placeholder="一句话介绍自己">
                </div>
                <div class="form-group full">
                    <label>自我介绍</label>
                    <textarea name="introduce" rows="4" placeholder="写点什么让大家认识你..."><?php echo htmlspecialchars($user['introduce']);?></textarea>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">保存修改</button>
                    <button type="reset" class="btn btn-outline">重置</button>
                </div>
            </div>
        </form>
    </div>

    <!-- ===== 安全设置 ===== -->
    <div class="brutal-card">
        <div class="card-header">
            <span class="icon">🔒</span>
            <h2>安全设置</h2>
        </div>

        <div class="sec-grid">
            <!-- 修改密码 -->
            <div class="sec-box">
                <h3 style="font-size:18px;font-weight:800;margin-bottom:14px;">🔑 修改密码</h3>
                <form action="../doAction.php?a=change_password" method="post" onsubmit="return validatePwd()">
                    <?=csrf_field()?>
                    <div id="pwdErr" class="error-msg"></div>

                    <div class="form-group">
                        <label>原密码</label>
                        <input type="password" name="oldpass" placeholder="当前密码" required>
                    </div>
                    <div class="form-group">
                        <label>新密码</label>
                        <input type="password" name="newpass" id="newpass" placeholder="至少6位" required>
                    </div>
                    <div class="form-group">
                        <label>确认新密码</label>
                        <input type="password" name="newpass2" placeholder="再次输入" required>
                    </div>
                    <div class="form-group">
                        <label>验证码</label>
                        <div class="captcha-row">
                            <input type="text" name="code" placeholder="验证码" maxlength="4" required>
                            <img src="../code.php" onclick="this.src='../code.php?'+Math.random()" alt="验证码">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">修改密码</button>
                </form>
            </div>

            <!-- 修改手机号 -->
            <div class="sec-box">
                <h3 style="font-size:18px;font-weight:800;margin-bottom:14px;">📱 修改手机号</h3>

                <div class="current-info">
                    <span class="label">当前：</span>
                    <span class="value">
                        <?php if($phone): ?>
                            <?php echo substr($phone,0,3).'****'.substr($phone,-4); ?>
                        <?php else: ?>
                            <span style="color:#94a3b8;">未绑定</span>
                        <?php endif; ?>
                    </span>
                    <span class="badge <?php echo $phone ? 'badge-green' : 'badge-gray'; ?>">
                        <?php echo $phone ? '已绑定' : '未绑定'; ?>
                    </span>
                </div>

                <div class="tip-box">
                    <span class="ico">⚠️</span>
                    <span>修改需验证当前密码</span>
                </div>

                <form action="../doAction.php?a=change_phone" method="post" onsubmit="return validatePhone()">
                    <?=csrf_field()?>
                    <div id="phoneErr" class="error-msg"></div>
                    <div id="phoneOk" class="success-msg"></div>

                    <div class="form-group">
                        <label>当前密码（身份验证）</label>
                        <input type="password" name="oldpass" placeholder="当前登录密码" required>
                    </div>
                    <div class="form-group">
                        <label>新手机号</label>
                        <div class="phone-row">
                            <input type="text" name="phone" id="newPhone" placeholder="新手机号" maxlength="11" required>
                            <button type="button" class="sms-btn" id="smsBtn" onclick="sendSms()">获取验证码</button>
                        </div>
                        <div id="smsStatus"></div>
                    </div>
                    <div class="form-group">
                        <label>短信验证码</label>
                        <input type="text" name="sms_code" placeholder="6位验证码" maxlength="6" required>
                    </div>
                    <div class="form-group">
                        <label>验证码</label>
                        <div class="captcha-row">
                            <input type="text" name="code" placeholder="验证码" maxlength="4" required>
                            <img src="../code.php" onclick="this.src='../code.php?'+Math.random()" alt="验证码">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">确认修改</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> 我的博客. All rights reserved.</p>
</footer>

<script>
// 密码验证
function validatePwd() {
    var old = document.querySelector('input[name="oldpass"]');
    var np = document.getElementById('newpass');
    var np2 = document.querySelector('input[name="newpass2"]');
    var err = document.getElementById('pwdErr');
    if(old.value.length < 3) { err.textContent='请输入当前密码'; err.classList.add('show'); return false; }
    if(np.value.length < 6) { err.textContent='新密码至少6位'; err.classList.add('show'); return false; }
    if(np.value !== np2.value) { err.textContent='两次密码不一致'; err.classList.add('show'); return false; }
    if(old.value === np.value) { err.textContent='新密码不能与原密码相同'; err.classList.add('show'); return false; }
    err.classList.remove('show'); return true;
}

// 短信验证码
var smsTimer = null;
var smsCountdown = 60;
function sendSms() {
    var phone = document.getElementById('newPhone').value.trim();
    var btn = document.getElementById('smsBtn');
    var status = document.getElementById('smsStatus');
    if(!/^1\d{10}$/.test(phone)) { status.textContent='请输入正确的11位手机号'; status.style.color='#ef4444'; return; }
    var code = Math.floor(100000+Math.random()*900000);
    status.textContent='验证码已发送至尾号 '+phone.slice(-4)+'（开发环境：'+code+'）';
    status.style.color='#6C3FF5';
    var xhr = new XMLHttpRequest();
    xhr.open('POST','../doAction.php?a=send_sms',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.send('phone='+encodeURIComponent(phone)+'&sms_code='+code+'&from=profile&csrf_token=<?=urlencode(csrf_token())?>');
    btn.disabled = true;
    var count = smsCountdown;
    btn.textContent = count+'s';
    smsTimer = setInterval(function() {
        count--;
        if(count<=0) { clearInterval(smsTimer); btn.disabled=false; btn.textContent='重新获取'; }
        else { btn.textContent = count+'s'; }
    },1000);
}

// 手机号验证
function validatePhone() {
    var phone = document.getElementById('newPhone');
    var err = document.getElementById('phoneErr');
    if(!/^1\d{10}$/.test(phone.value.trim())) { err.textContent='请填写正确的11位手机号'; err.classList.add('show'); return false; }
    err.classList.remove('show'); return true;
}

// URL 消息
(function() {
    var p = new URLSearchParams(window.location.search);
    var msg = p.get('msg'), type = p.get('type');
    if(msg && type==='success') { var el=document.getElementById('phoneOk'); if(el) { el.textContent=decodeURIComponent(msg); el.classList.add('show'); } }
    if(msg && type==='error') { var el=document.getElementById('phoneErr'); if(el) { el.textContent=decodeURIComponent(msg); el.classList.add('show'); } }
})();
</script>
<script>
window.onload = function(){
    var province = document.getElementById('province');
    var city = document.getElementById('city');
    set_city(province, city);
    for(var i=0;i<city.options.length;i++){
        if(city.options[i].value == "<?php echo htmlspecialchars($user['city'] ?? '', ENT_QUOTES);?>"){ city.options[i].selected = true; break; }
    }
};
</script>
</body>
</html>
