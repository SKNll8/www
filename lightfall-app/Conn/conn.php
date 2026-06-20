<?php
header('Content-type:text/html;charset=utf-8');
$conn=mysqli_connect("localhost","root","123456");
mysqli_select_db($conn,"db_tmlog");
mysqli_set_charset($conn,"utf8");
?>