<?php
header('Content-type:text/html;charset=utf-8');

$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'change-me';
$db_name = 'db_tmlog';

$conn = mysqli_connect($db_host, $db_user, $db_pass);
mysqli_select_db($conn, $db_name);
mysqli_set_charset($conn, 'utf8');
?>
