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
$sql = "select photo from tb_userdetail where userid='$uid'";
$result = mysqli_query($link,$sql);
$user = mysqli_fetch_assoc($result);

$photo = $user['photo'] ? $user['photo'] : 'nophoto.gif';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>修改头像</title>
    <style>
        .avatar-section {
            max-width: 400px;
            margin: 0 auto;
            text-align: center;
        }
        .current-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--border);
            margin-bottom: 8px;
        }
        .avatar-label {
            display: block;
            color: var(--text-secondary);
            font-size: 13px;
            margin-bottom: 24px;
        }
        .upload-box {
            position: relative;
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 24px;
            background: var(--bg);
            margin-bottom: 20px;
            min-height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .upload-box:hover {
            border-color: var(--primary);
        }
        .upload-box label {
            display: block;
            cursor: pointer;
            width: 100%;
            text-align: center;
        }
        .upload-box input[type="file"] {
            display: none;
        }
        .upload-placeholder {
            text-align: center;
        }
        .upload-icon {
            font-size: 36px;
            margin-bottom: 8px;
        }
        .upload-text {
            color: var(--text);
            font-weight: 500;
            margin-bottom: 4px;
        }
        .upload-hint {
            color: var(--text-secondary);
            font-size: 12px;
        }
        #previewImg {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 10px;
            border-radius: var(--radius);
            background: var(--bg);
        }
        #previewImg.has-image {
            display: block;
        }
        .upload-placeholder.hidden {
            display: none;
        }
        .selected-name {
            color: var(--primary);
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 16px;
            display: none;
        }
        @media(max-width:768px){
            .container{padding:12px 10px}
            .section{padding:20px}
            .btn-group{flex-direction:column}
            .btn-group .btn{width:100%;text-align:center}
            .current-avatar{width:100px;height:100px}
        }
    </style>
</head>
<body>
<?php include "../includes/nav.php"; ?>
    <div class="page-wrapper">
        <main class="main-content">
            <div class="container">
                <div class="section avatar-section">
                    <h2 class="section-title" style="text-align: left;">修改头像</h2>
                    
                    <img id="currentAvatar" class="current-avatar" 
                     src="../images/member/<?php echo htmlspecialchars($photo);?>" 
                     onerror="this.src='../images/member/nophoto.gif'" alt="当前头像">
                    <span class="avatar-label">当前头像</span>

                    <form action="../doAction.php?a=updatepic" method="post" enctype="multipart/form-data">
                        <?=csrf_field()?>
                        <div class="upload-box" id="uploadBox">
                            <label for="fileInput">
                                <div class="upload-placeholder" id="placeholder">
                                    <div class="upload-icon">📷</div>
                                    <div class="upload-text">点击选择新头像</div>
                                    <div class="upload-hint">支持 JPG、PNG、GIF，不超过 2MB</div>
                                </div>
                            </label>
                            <input type="file" id="fileInput" name="upic" accept="image/*" onchange="handleFile(this)">
                            <img id="previewImg" src="" alt="预览">
                        </div>
                        
                        <div id="selectedName" class="selected-name"></div>

                        <div class="btn-group" style="justify-content: center;">
                            <button type="submit" class="btn btn-primary" id="submitBtn">确认修改</button>
                            <a href="myinfo.php" class="btn btn-outline">返回</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <footer class="footer">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> 我的博客. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <script>
    function handleFile(input) {
        if (input.files && input.files[0]) {
            var file = input.files[0];
            
            // 验证文件大小
            if (file.size > 2 * 1024 * 1024) {
                alert('文件大小不能超过 2MB！');
                input.value = '';
                return;
            }
            
            // 显示文件名
            document.getElementById('selectedName').textContent = '已选择：' + file.name;
            document.getElementById('selectedName').style.display = 'block';
            
            // 预览图片覆盖到上传区域
            var reader = new FileReader();
            reader.onload = function(e) {
                var previewImg = document.getElementById('previewImg');
                var placeholder = document.getElementById('placeholder');
                previewImg.src = e.target.result;
                previewImg.classList.add('has-image');
                placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
    </script>
</body>
</html>
