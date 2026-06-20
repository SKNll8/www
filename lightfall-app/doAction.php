<?php
session_start();
include "Conn/conn.php";

function requireLogin() {
    if(!isset($_SESSION["username"])){ $m=urlencode("请先登录");echo "<script>window.location.href=\"auth/login.php?msg=$m&type=error\"</script>"; exit(); }
}
function verifyCaptcha($code, $redirect = 'auth/login.php') {
    if(empty($code) || strtolower($code) !== $_SESSION["vcode"]){ $m=urlencode("验证码错误");echo "<script>window.location.href=\"{$redirect}?msg=$m&type=error\"</script>"; exit(); }
}
function redirect($url, $msg, $type='error') {
    $m=urlencode($msg); echo "<script>window.location.href=\"{$url}?msg=$m&type=$type\"</script>"; exit();
}

$link = $conn;
$a = isset($_GET["a"]) ? $_GET["a"] : "";
switch($a){
    case "send_sms":
        $phone = trim($_POST["phone"]);
        $_SESSION["sms_phone"] = $phone;
        $_SESSION["sms_code"] = trim($_POST["sms_code"]);
        $_SESSION["sms_time"] = time();
        echo "ok";
    break;
    case "register":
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
        session_unset(); session_destroy();
        redirect("index.php","退出成功","success");
    break;
    case "updateinfo":
        requireLogin();
        $uid = $_SESSION["uid"];
        $nickname = mysqli_real_escape_string($link, $_POST["nickname"]);
        $email = mysqli_real_escape_string($link, $_POST["email"]);
        $qq = mysqli_real_escape_string($link, $_POST["qq"]);
        $birthday = mysqli_real_escape_string($link, $_POST["birthday"]);
        $sex = mysqli_real_escape_string($link, $_POST["sex"]);
        $sql="update tb_userdetail set nickname=\"$nickname\",email=\"$email\",qq=\"$qq\",birthday=\"$birthday\",sex=\"$sex\" where userid=$uid";
        $result = mysqli_query($link,$sql);
        if($result){ redirect("user/myinfo.php","修改成功","success"); }
        else{ redirect("user/myinfo.php","修改失败"); }
    break;
    case "change_phone":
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
        $_SESSION['chat_history'][] = ['role' => 'user', 'content' => $userMsg];
        $reply = "收到你的消息了！当前为离线模式，未连接AI服务器。\n\n你说的是：" . $userMsg;
        $_SESSION['chat_history'][] = ['role' => 'assistant', 'content' => $reply];
        echo json_encode(['reply' => $reply]);
    break;
    case "clear_chat":
        unset($_SESSION['chat_history']);
        echo json_encode(['ok' => true]);
    break;
}
?>