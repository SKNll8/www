<?php
function Page($rows,$page_size){
    global $page,$select_from,$select_limit,$pagenav;
    
    if($rows == 0){
        $select_from = "limit 0,$page_size";
        $pagenav = "";
        return;
    }

    $page_count = ceil($rows/$page_size);
    if($page <= 1 || $page == "") $page = 1;
    if($page >= $page_count) $page = $page_count;
    
    $select_limit = $page_size;
    $pre_page = max(0, ($page - 1) * $page_size);
    $select_from = "limit $pre_page,$select_limit";

    $pre_page_num = ($page == 1)? 1 : $page - 1;
    $next_page_num = ($page == $page_count)? $page_count : $page + 1;

    $pagenav = '<li class="page-info">共 '.$rows.' 条 · 第 '.$page.'/'.$page_count.' 页</li>';
    
    if($page > 1){
        $pagenav .= '<li><a href="?page=1">首页</a></li>';
        $pagenav .= '<li><a href="?page='.$pre_page_num.'">&laquo; 上一页</a></li>';
    }
    
    // 显示页码
    $start = max(1, $page - 2);
    $end = min($page_count, $page + 2);
    for($i = $start; $i <= $end; $i++){
        if($i == $page){
            $pagenav .= '<li><span class="current">'.$i.'</span></li>';
        }else{
            $pagenav .= '<li><a href="?page='.$i.'">'.$i.'</a></li>';
        }
    }
    
    if($page < $page_count){
        $pagenav .= '<li><a href="?page='.$next_page_num.'">下一页 &raquo;</a></li>';
        $pagenav .= '<li><a href="?page='.$page_count.'">末页</a></li>';
    }
}
?>