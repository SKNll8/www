<?php
session_start();
include "Conn/conn.php";
include "Conn/ai_config.php";
include "includes/security.php";

function requireLogin() {
    if(!isset($_SESSION["username"])){ $m=urlencode("请先登录");echo "<script>window.location.href=\"auth/login.php?msg=$m&type=error\"</script>"; exit(); }
}
function verifyCaptcha($code, $redirect = 'auth/login.php') {
    if(empty($code) || !isset($_SESSION["vcode"]) || strtolower($code) !== $_SESSION["vcode"]){ $m=urlencode("验证码错误");echo "<script>window.location.href=\"{$redirect}?msg=$m&type=error\"</script>"; exit(); }
}
function redirect($url, $msg, $type='error') {
    $m=urlencode($msg); echo "<script>window.location.href=\"{$url}?msg=$m&type=$type\"</script>"; exit();
}
function requireCsrf($redirect = 'index.php') {
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if(!csrf_valid($token)) redirect($redirect, '表单已过期，请刷新后重试');
}
function cleanImages($raw) {
    $imgs = json_decode($raw ?: '[]', true);
    if(!is_array($imgs)) return '[]';
    $out = array();
    foreach($imgs as $img){
        if(!is_string($img)) continue;
        $img = trim($img);
        if($img === '') continue;
        $img = preg_replace('/^\.\.\//', '', ltrim($img, '/'));
        if(strpos($img, '../') !== false) continue;
        if(!preg_match('/^images\/article\/[a-zA-Z0-9._-]+\.(jpg|jpeg|png|gif|webp)$/i', $img)) continue;
        $out[] = $img;
        if(count($out) >= 9) break;
    }
    return json_encode($out, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

$link = $conn;
$a = isset($_GET["a"]) ? $_GET["a"] : "";
switch($a){
    case "send_sms":
        requireCsrf(isset($_POST["from"]) && $_POST["from"] === "profile" ? "user/myinfo.php" : "auth/Register.php");
        $phone = trim($_POST["phone"]);
        $_SESSION["sms_phone"] = $phone;
        $_SESSION["sms_code"] = trim($_POST["sms_code"]);
        $_SESSION["sms_time"] = time();
        echo "ok";
    break;
    case "register":
        requireCsrf("auth/Register.php");
        $name = mysqli_real_escape_string($link, $_POST["name"]);
        $pass = $_POST["pass"];
        $surepass = $_POST["surepass"];
        $code = isset($_POST["code"]) ? trim($_POST["code"]) : ""; verifyCaptcha($code, 'auth/Register.php');
        $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
        $sms_code = isset($_POST["sms_code"]) ? trim($_POST["sms_code"]) : "";
        if(empty($name)||empty($pass)||empty($surepass)){ redirect("auth/Register.php","数据不能为空"); }
        if($pass!=$surepass){ redirect("auth/Register.php","密码不一致"); }
        if(!preg_match("/^1\d{10}$/", $phone)){ redirect("auth/Register.php","请填写正确的手机号"); }
        if(empty($_SESSION["sms_code"]) || $_SESSION["sms_phone"] !== $phone || $_SESSION["sms_code"] !== $sms_code){
            redirect("auth/Register.php","短信验证码错误，请重新获取");
        }
        if(time() - $_SESSION["sms_time"] > 600){
            redirect("auth/Register.php","短信验证码已过期，请重新获取");
        }
        $sql="select * from tb_user where userName=\"{$name}\";";
        $result=mysqli_query($link,$sql);
        if($result && mysqli_num_rows($result)>0){ redirect("auth/Register.php","用户名已存在"); }
        $sql="select * from tb_user where phone=\"{$phone}\";";
        $result=mysqli_query($link,$sql);
        if($result && mysqli_num_rows($result)>0){ redirect("auth/Register.php","该手机号已被注册"); }
        $pass_hash = password_hash($pass, PASSWORD_DEFAULT);
        $re_ip = getenv("REMOTE_ADDR");
        $re_time = time();
        $sql="Insert Into tb_user (username,phone,userpwd,re_ip,re_time,authority) Values (\"$name\",\"$phone\",\"$pass_hash\",\"$re_ip\",\"$re_time\",0)";
        $result = mysqli_query($link,$sql);
        if($result && mysqli_affected_rows($link)>0){
            $uid=mysqli_insert_id($link);
            $sql="insert into \`tb_userdetail\`(\`userid\`)values({$uid});";
            $result=mysqli_query($link,$sql);
            if($result && mysqli_affected_rows($link)>0){
                unset($_SESSION["sms_code"], $_SESSION["sms_phone"], $_SESSION["sms_time"]);
                $_SESSION["username"]=$name;
                $_SESSION["uid"]=$uid;
                redirect("index.php","注册成功","success");
            }else{ redirect("auth/Register.php","注册失败！"); }
        }
    break;
    case "login":
        requireCsrf("auth/login.php");
        $code = isset($_POST["code"]) ? trim($_POST["code"]) : ""; verifyCaptcha($code, 'auth/login.php');
        $name = mysqli_real_escape_string($link, $_POST["name"]);
        $pass = $_POST["pass"];
        if(empty($name)||empty($pass)){ redirect("auth/login.php","账号或密码为空"); }
        $sql="select * from tb_user where username=\"{$name}\" or phone=\"{$name}\";";
        $result=mysqli_query($link,$sql);
        if($result && mysqli_num_rows($result)>0){
            $row=mysqli_fetch_assoc($result);
            if(password_verify($pass, $row["userpwd"])){
                $_SESSION["username"]=$row["username"];
                $_SESSION["uid"]=$row["id"];
                redirect("index.php","登录成功","success");
            }else{ redirect("auth/login.php","账号或密码错误"); }
        }else{ redirect("auth/login.php","账号或密码错误"); }
    break;
    case "loginout":
        if($_SERVER["REQUEST_METHOD"] !== "POST") redirect("index.php","请通过页面操作退出");
        requireCsrf("index.php");
        session_unset(); session_destroy();
        redirect("index.php","退出成功","success");
    break;
    case "updateinfo":
        requireCsrf("user/myinfo.php");
        requireLogin();
        $uid = $_SESSION["uid"];
        $nickname = mysqli_real_escape_string($link, $_POST["nickname"]);
        $email = mysqli_real_escape_string($link, $_POST["email"]);
        $qq = mysqli_real_escape_string($link, $_POST["qq"]);
        $birthdayInput = trim($_POST["birthday"]);
        if(preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthdayInput)){
            $birthday = strtotime($birthdayInput);
        }else{
            $birthday = intval($birthdayInput);
        }
        $sex = mysqli_real_escape_string($link, $_POST["sex"]);
        $province = mysqli_real_escape_string($link, $_POST["province"]);
        $city = mysqli_real_escape_string($link, $_POST["city"]);
        $sign = mysqli_real_escape_string($link, $_POST["sign"]);
        $introduce = mysqli_real_escape_string($link, $_POST["introduce"]);
        $sql="update tb_userdetail set nickname=\"$nickname\",email=\"$email\",qq=\"$qq\",birthday=\"$birthday\",sex=\"$sex\",province=\"$province\",city=\"$city\",sign=\"$sign\",introduce=\"$introduce\" where userid=$uid";
        $result = mysqli_query($link,$sql);
        if($result){ redirect("user/myinfo.php","修改成功","success"); }
        else{ redirect("user/myinfo.php","修改失败"); }
    break;
    case "change_password":
        requireCsrf("user/myinfo.php");
        requireLogin();
        $code = isset($_POST["code"]) ? trim($_POST["code"]) : ""; verifyCaptcha($code, 'user/myinfo.php');
        $oldpass = $_POST["oldpass"];
        $newpass = $_POST["newpass"];
        $newpass2 = $_POST["newpass2"];
        if(strlen($newpass) < 6){ redirect("user/myinfo.php","新密码至少6位"); }
        if($newpass !== $newpass2){ redirect("user/myinfo.php","两次密码不一致"); }
        if($oldpass === $newpass){ redirect("user/myinfo.php","新密码不能与原密码相同"); }
        $uid = intval($_SESSION["uid"]);
        $result = mysqli_query($link, "select userpwd from tb_user where id=$uid");
        $row = $result ? mysqli_fetch_assoc($result) : null;
        if(!$row || !password_verify($oldpass, $row["userpwd"])){ redirect("user/myinfo.php","原密码错误"); }
        $hash = password_hash($newpass, PASSWORD_DEFAULT);
        $hash = mysqli_real_escape_string($link, $hash);
        $result = mysqli_query($link, "update tb_user set userpwd=\"$hash\" where id=$uid");
        if($result){ redirect("user/myinfo.php","密码修改成功","success"); }
        else{ redirect("user/myinfo.php","密码修改失败"); }
    break;
    case "updatepic":
        requireCsrf("user/mypic.php");
        requireLogin();
        if(!isset($_FILES["upic"]) || $_FILES["upic"]["error"] !== UPLOAD_ERR_OK){ redirect("user/mypic.php","请选择头像"); }
        $file = $_FILES["upic"];
        if($file["size"] > 2 * 1024 * 1024){ redirect("user/mypic.php","头像不能超过2MB"); }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file["tmp_name"]);
        finfo_close($finfo);
        $map = array("image/jpeg"=>"jpg","image/png"=>"png","image/gif"=>"gif");
        if(!isset($map[$mime])){ redirect("user/mypic.php","只支持 JPG、PNG、GIF 格式"); }
        $dir = __DIR__ . "/images/member/";
        if(!is_dir($dir)) mkdir($dir, 0777, true);
        $newname = date("YmdHis") . rand(1000,9999) . "." . $map[$mime];
        if(!move_uploaded_file($file["tmp_name"], $dir . $newname)){ redirect("user/mypic.php","头像上传失败"); }
        $uid = intval($_SESSION["uid"]);
        $safeName = mysqli_real_escape_string($link, $newname);
        $result = mysqli_query($link, "update tb_userdetail set photo=\"$safeName\" where userid=$uid");
        if($result){ redirect("user/myinfo.php","头像修改成功","success"); }
        else{ redirect("user/mypic.php","头像保存失败"); }
    break;
    case "fatie":
        requireCsrf("article/file.php");
        requireLogin();
        $title = mysqli_real_escape_string($link, trim($_POST["title"]));
        $content = mysqli_real_escape_string($link, trim($_POST["content"]));
        $images = mysqli_real_escape_string($link, cleanImages(isset($_POST["images"]) ? $_POST["images"] : "[]"));
        if($title === "" || $content === ""){ redirect("article/file.php","标题和内容不能为空"); }
        $author = mysqli_real_escape_string($link, $_SESSION["username"]);
        $time = time();
        $sql = "insert into tb_article(title,content,author,time,images,views) values(\"$title\",\"$content\",\"$author\",$time,\"$images\",0)";
        $result = mysqli_query($link, $sql);
        if($result){ redirect("article/file_show.php?id=".mysqli_insert_id($link),"发表成功","success"); }
        else{ redirect("article/file.php","发表失败"); }
    break;
    case "edit_article":
        requireCsrf("article/file_list.php");
        requireLogin();
        $id = intval($_POST["id"]);
        $title = mysqli_real_escape_string($link, trim($_POST["title"]));
        $content = mysqli_real_escape_string($link, trim($_POST["content"]));
        if($id <= 0 || $title === "" || $content === ""){ redirect("article/file_list.php","数据不完整"); }
        $author = mysqli_real_escape_string($link, $_SESSION["username"]);
        $check = mysqli_query($link, "select id from tb_article where id=$id and author=\"$author\"");
        if(!$check || mysqli_num_rows($check) === 0){ redirect("article/file_list.php","文章不存在或无权编辑"); }
        $result = mysqli_query($link, "update tb_article set title=\"$title\",content=\"$content\" where id=$id");
        if($result){ redirect("article/file_show.php?id=$id","保存成功","success"); }
        else{ redirect("article/edit_article.php?id=$id","保存失败"); }
    break;
    case "delete_article":
        requireLogin();
        if($_SERVER["REQUEST_METHOD"] !== "POST") redirect("article/file_list.php","请通过页面操作删除文章");
        requireCsrf("user/my_articles.php");
        $id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;
        $author = mysqli_real_escape_string($link, $_SESSION["username"]);
        $check = mysqli_query($link, "select id from tb_article where id=$id and author=\"$author\"");
        if($id <= 0 || !$check || mysqli_num_rows($check) === 0){ redirect("article/file_list.php","文章不存在或无权删除"); }
        mysqli_query($link, "delete from tb_comment where art_id=$id");
        $result = mysqli_query($link, "delete from tb_article where id=$id");
        if($result){ redirect("user/my_articles.php","删除成功","success"); }
        else{ redirect("article/file_show.php?id=$id","删除失败"); }
    break;
    case "add_comment":
        requireCsrf("article/file_list.php");
        requireLogin();
        $article_id = intval($_POST["article_id"]);
        $content = mysqli_real_escape_string($link, trim($_POST["content"]));
        if($article_id <= 0 || $content === ""){ redirect("article/file_list.php","评论内容不能为空"); }
        $check = mysqli_query($link, "select id from tb_article where id=$article_id");
        if(!$check || mysqli_num_rows($check) === 0){ redirect("article/file_list.php","文章不存在"); }
        $username = mysqli_real_escape_string($link, $_SESSION["username"]);
        $time = time();
        $result = mysqli_query($link, "insert into tb_comment(art_id,username,content,time) values($article_id,\"$username\",\"$content\",$time)");
        if($result){ redirect("article/file_show.php?id=$article_id","评论成功","success"); }
        else{ redirect("article/file_show.php?id=$article_id","评论失败"); }
    break;
    case "change_phone":
        requireCsrf("user/myinfo.php");
        requireLogin();
        $code = isset($_POST["code"]) ? trim($_POST["code"]) : ""; verifyCaptcha($code, 'user/myinfo.php');
        $oldpass = $_POST["oldpass"];
        $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
        $sms_code = isset($_POST["sms_code"]) ? trim($_POST["sms_code"]) : "";
        if(empty($oldpass)){ redirect("user/myinfo.php","请输入当前密码"); }
        if(!preg_match("/^1\d{10}$/", $phone)){ redirect("user/myinfo.php","请填写正确的手机号"); }
        $uid = $_SESSION["uid"];
        $sql = "select userpwd from tb_user where id=$uid";
        $result = mysqli_query($link, $sql);
        $row = mysqli_fetch_assoc($result);
        if(!password_verify($oldpass, $row["userpwd"])){ redirect("user/myinfo.php","密码验证失败"); }
        if(empty($_SESSION["sms_code"]) || $_SESSION["sms_phone"] !== $phone || $_SESSION["sms_code"] !== $sms_code){
            redirect("user/myinfo.php","短信验证码错误，请重新获取");
        }
        if(time() - $_SESSION["sms_time"] > 600){
            redirect("user/myinfo.php","短信验证码已过期");
        }
        $sql = "select id from tb_user where phone=\"$phone\" and id != $uid";
        $result = mysqli_query($link, $sql);
        if($result && mysqli_num_rows($result) > 0){ redirect("user/myinfo.php","该手机号已被其他账号绑定"); }
        $sql = "update tb_user set phone=\"$phone\" where id=$uid";
        $result = mysqli_query($link, $sql);
        if($result){
            unset($_SESSION["sms_code"], $_SESSION["sms_phone"], $_SESSION["sms_time"]);
            redirect("user/myinfo.php","手机号修改成功","success");
        }else{ redirect("user/myinfo.php","修改失败"); }
    break;
    case "ai_chat":
        header('Content-Type: application/json; charset=utf-8');
        $input = json_decode(file_get_contents('php://input'), true);
        $userMsg = trim($input['message'] ?? '');
        if (empty($userMsg)) { echo json_encode(['reply' => '请说点什么吧！']); exit(); }

        if(!defined('DEEPSEEK_API_KEY') || DEEPSEEK_API_KEY === ''){
            echo json_encode(['reply' => 'AI 配置缺少 API Key，请检查 Conn/ai_config.php。']);
            exit();
        }

        $history = isset($_SESSION['chat_history']) && is_array($_SESSION['chat_history']) ? $_SESSION['chat_history'] : array();
        $messages = array(
            array(
                'role' => 'system',
                'content' => '你是博客网站内置的中文 AI 助手。回答要清晰、友好、实用。'
            )
        );
        $recent = array_slice($history, -12);
        foreach($recent as $msg){
            if(!isset($msg['role'], $msg['content'])) continue;
            if($msg['role'] !== 'user' && $msg['role'] !== 'assistant') continue;
            $messages[] = array('role' => $msg['role'], 'content' => $msg['content']);
        }
        $messages[] = array('role' => 'user', 'content' => $userMsg);

        $payload = array(
            'model' => DEEPSEEK_MODEL,
            'messages' => $messages,
            'max_tokens' => DEEPSEEK_MAX_TOKENS,
            'temperature' => 0.7
        );

        $ch = curl_init(DEEPSEEK_API_URL);
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . DEEPSEEK_API_KEY
            ),
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 40
        ));
        $response = curl_exec($ch);
        $curlErr = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if($response === false || $httpCode < 200 || $httpCode >= 300){
            $msg = $curlErr ? $curlErr : ('HTTP ' . $httpCode);
            echo json_encode(['reply' => 'AI 请求失败，请稍后重试。错误：' . $msg], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $data = json_decode($response, true);
        $reply = trim($data['choices'][0]['message']['content'] ?? '');
        if($reply === ''){
            echo json_encode(['reply' => 'AI 返回为空，请稍后重试。'], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $_SESSION['chat_history'][] = ['role' => 'user', 'content' => $userMsg];
        $_SESSION['chat_history'][] = ['role' => 'assistant', 'content' => $reply];
        echo json_encode(['reply' => $reply], JSON_UNESCAPED_UNICODE);
    break;
    case "clear_chat":
        unset($_SESSION['chat_history']);
        echo json_encode(['ok' => true]);
    break;
}
?>
