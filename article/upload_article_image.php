<?php
session_start();
include '../includes/security.php';
header('Content-Type: application/json');
if(!isset($_SESSION['username'])){
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit();
}
if(!csrf_valid($_POST['csrf_token'] ?? '')){
    echo json_encode(['success' => false, 'message' => '表单已过期，请刷新后重试']);
    exit();
}
if(!isset($_FILES['image'])){
    echo json_encode(['success' => false, 'message' => '请选择图片']);
    exit();
}
$file = $_FILES['image'];
$path = '../images/article/';
if(!is_dir($path)) mkdir($path, 0777, true);
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if(!in_array($file['type'], $allowedTypes)){
    echo json_encode(['success' => false, 'message' => '只支持 JPG、PNG、GIF、WebP 格式']);
    exit();
}
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
if(!in_array($ext, $allowedExt)){
    echo json_encode(['success' => false, 'message' => '文件扩展名不合法']);
    exit();
}
if($file['size'] > 5*1024*1024){
    echo json_encode(['success' => false, 'message' => '文件大小不能超过 5MB']);
    exit();
}
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$newname = date('YmdHis') . rand(1000, 9999) . '.' . $ext;
$targetFile = $path . $newname;
if(move_uploaded_file($file['tmp_name'], $targetFile)){
    $url = '../images/article/' . $newname;
    echo json_encode(['success' => true, 'url' => $url, 'message' => '上传成功']);
}else{
    echo json_encode(['success' => false, 'message' => '文件上传失败']);
}
?>
