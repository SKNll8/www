<?php
session_start();
ob_clean();

// 设置图片格式和大小
header("Content-type:image/jpeg");
$w = 120;
$h = 40;

// 创建画布
$im = imagecreatetruecolor($w, $h);

// 背景色
$bgColor = imagecolorallocate($im, 245, 245, 245);
imagefilledrectangle($im, 0, 0, $w, $h, $bgColor);

// 生成随机验证码（4位数字+字母）
$chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
$code = '';
for ($i = 0; $i < 4; $i++) {
    $code .= $chars[rand(0, strlen($chars) - 1)];
}

// 存储到session（不区分大小写）
$_SESSION["vcode"] = strtolower($code);

// 绘制干扰线（6条）
for ($i = 0; $i < 6; $i++) {
    $lineColor = imagecolorallocate($im, rand(100, 200), rand(100, 200), rand(100, 200));
    imageline($im, rand(0, $w), rand(0, $h), rand(0, $w), rand(0, $h), $lineColor);
}

// 绘制噪点（80个）
for ($i = 0; $i < 80; $i++) {
    $dotColor = imagecolorallocate($im, rand(150, 255), rand(150, 255), rand(150, 255));
    imagesetpixel($im, rand(0, $w), rand(0, $h), $dotColor);
}

// 绘制验证码字符
$fontColors = array(
    imagecolorallocate($im, 50, 80, 180),   // 蓝色
    imagecolorallocate($im, 50, 150, 50),    // 绿色
    imagecolorallocate($im, 200, 50, 50),    // 红色
    imagecolorallocate($im, 150, 80, 150),   // 紫色
);

for ($i = 0; $i < 4; $i++) {
    $x = 15 + $i * 25;
    $y = rand(8, 18);
    $color = $fontColors[$i];
    
    // 绘制字符
    imagechar($im, 5, $x, $y, $code[$i], $color);
}

// 添加边框
$borderColor = imagecolorallocate($im, 180, 180, 180);
imagerectangle($im, 0, 0, $w-1, $h-1, $borderColor);

// 输出图片
imagejpeg($im, null, 90);
imagedestroy($im);
?>