<?php
session_start();
include "../includes/security.php";
if(!isset($_SESSION["username"])){
    $m=urlencode("请先登录");
    echo "<script>window.location.href=\"../auth/login.php?msg=$m&type=error\"</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>发表文章</title>
    <style>
        :root{--bg:#f1f5f9;--border:#e2e8f0;--radius:8px;--primary:#4f46e5;--text-secondary:#64748b}
        *{box-sizing:border-box;margin:0;padding:0}body{font-family:-apple-system,BlinkMacSystemFont,"PingFang SC","Microsoft YaHei",sans-serif;background:#f1f5f9;color:#1e293b;line-height:1.6;min-height:100vh}a{color:#4f46e5;text-decoration:none}a:hover{color:#4338ca}.container{max-width:900px;margin:0 auto;padding:24px 20px}.section{background:#fff;border-radius:12px;padding:28px;box-shadow:0 1px 3px rgba(0,0,0,.08)}.section-title{font-size:20px;font-weight:600;display:flex;align-items:center;gap:10px}.section-title::before{content:"";width:4px;height:22px;background:#4f46e5;border-radius:2px}.footer{text-align:center;padding:24px 0;color:#64748b;font-size:13px;border-top:1px solid #e2e8f0}
        
        .editor-toolbar{display:flex;gap:8px;padding:12px;background:var(--bg);border:1px solid var(--border);border-bottom:none;border-radius:var(--radius) var(--radius) 0 0}
        .toolbar-btn{padding:8px 12px;border:1px solid var(--border);border-radius:var(--radius);background:#fff;cursor:pointer;font-size:14px;transition:all .2s}
        .toolbar-btn:hover{background:var(--primary);color:#fff;border-color:var(--primary)}
        .btn-outline{background:transparent;color:#1e293b;border:1px solid #e2e8f0}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 24px;border:none;border-radius:var(--radius);font-size:15px;font-weight:600;cursor:pointer;transition:all 0.2s;text-decoration:none}
        .btn-primary{background:#4f46e5;color:#fff}
        .btn-primary:hover{background:#4338ca;color:#fff;transform:translateY(-1px)}
        .btn-group{display:flex;gap:12px;margin-top:24px}
        .form-group{margin-bottom:20px}
        .form-group label{display:block;margin-bottom:8px;font-weight:500;font-size:14px}
        .form-group input[type="text"]{width:100%;padding:12px 14px;border:1px solid var(--border);border-radius:var(--radius);font-size:15px;font-family:inherit;transition:border-color 0.2s}
        .form-group input[type="text"]:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(79,70,229,0.1)}
        .link-group{display:flex;gap:16px;margin-top:20px}
        .link-group a{color:#64748b;font-size:14px}
        .editor-content{width:100%;min-height:200px;padding:16px;border:1px solid var(--border);border-radius:0 0 var(--radius) var(--radius);font-size:15px;font-family:inherit;resize:vertical;line-height:1.8}
        .editor-content:focus{outline:none;border-color:var(--primary)}
        .img-section{margin-top:16px}
        .img-section label{display:block;margin-bottom:8px;font-weight:500;font-size:14px}
        .img-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
        .img-slot{position:relative;width:100%;padding-top:100%;border:2px dashed var(--border);border-radius:var(--radius);cursor:pointer;overflow:hidden;transition:all .2s;background:var(--bg)}
        .img-slot:hover{border-color:var(--primary);background:#f8fafc}
        .img-slot.filled{border-style:solid;border-color:var(--border)}
        .img-slot img{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover}
        .img-slot .remove-img{position:absolute;top:4px;right:4px;width:24px;height:24px;background:rgba(0,0,0,.6);color:#fff;border:none;border-radius:50%;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;z-index:2}
        .img-slot .remove-img:hover{background:#dc2626}
        .img-slot .add-icon{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:32px;color:var(--text-secondary)}
        .img-counter{text-align:center;font-size:12px;color:var(--text-secondary);margin-top:8px}
        .img-tip{font-size:12px;color:var(--text-secondary);margin-top:12px;line-height:1.6}
        input[type=file]{display:none}
        @media(max-width:768px){
            .container{padding:12px 10px}
            .section{padding:16px}
            .img-grid{grid-template-columns:repeat(2,1fr)}
            .editor-toolbar{flex-wrap:wrap}
            .btn-group{flex-direction:column}
            .btn-group .btn{width:100%}
        }
    </style>
</head>
<body>
<?php include "../includes/nav.php"; ?>

    <div class="page-wrapper">
        
        <main class="main-content">
            <div class="container">
                <div class="section" style="max-width:800px;margin:0 auto;">
                    <h2 class="section-title">发表新文章</h2>
                    <form action="../doAction.php?a=fatie" method="post" id="articleForm">
                        <?=csrf_field()?>
                        <div class="form-group">
                            <label>文章标题</label>
                            <input type="text" name="title" placeholder="请输入文章标题" required>
                        </div>
                        <div class="form-group">
                            <label>文章内容</label>
                            <div class="editor-toolbar">
                                <button type="button" class="toolbar-btn" onclick="insertBold()">加粗</button>
                                <button type="button" class="toolbar-btn" onclick="insertLink()">链接</button>
                            </div>
                            <textarea name="content" id="editorContent" class="editor-content" placeholder="请输入文章内容..." required></textarea>
                        </div>
                        <div class="img-section">
                            <label>图片 (最多9张，文字在上图片在下)</label>
                            <input type="file" id="fileInput" accept="image/*" multiple>
                            <div class="img-grid" id="imgGrid"></div>
                            <div class="img-counter" id="imgCounter">已选 0/9 张图片</div>
                            <div class="img-tip">提示：图片将显示在文章内容下方。点击空位选择图片，支持拖拽排序。</div>
                        </div>
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">确认发表</button>
                            <button type="reset" class="btn btn-outline" onclick="resetAll()">重置内容</button>
                        </div>
                    </form>
                    <div class="link-group" style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border);">
                        <a href="file_list.php">返回文章列表</a>
                        <a href="../index.php">返回首页</a>
                    </div>
                </div>
            </div>
        </main>
        <footer class="footer">
            <div class="container"><p>&copy; <?=date("Y")?> 我的博客. All rights reserved.</p></div>
        </footer>
    </div>
    <script>
    var imgSlots=[];
    var maxImages=9;
    var fileInput=document.getElementById("fileInput");
    var imgGrid=document.getElementById("imgGrid");
    var imgCounter=document.getElementById("imgCounter");
    var hiddenInput;
    function init(){
        hiddenInput=document.createElement("input");
        hiddenInput.type="hidden";
        hiddenInput.name="images";
        document.getElementById("articleForm").appendChild(hiddenInput);
        renderSlots();
    }
    function renderSlots(){
        imgGrid.innerHTML="";
        for(var i=0;i<maxImages;i++){
            var slot=document.createElement("div");
            slot.className="img-slot"+(imgSlots[i]?" filled":"");
            slot.setAttribute("draggable",imgSlots[i]?"true":"false");
            slot.setAttribute("data-index",i);
            if(imgSlots[i]){
                slot.innerHTML="<img src=\""+imgSlots[i]+"\"><button type=\"button\" class=\"remove-img\" onclick=\"event.stopPropagation();removeImg("+i+")\">x</button>";
                slot.ondragstart=function(e){e.dataTransfer.setData("text/plain",this.getAttribute("data-index"));};
                slot.ondragover=function(e){e.preventDefault();this.style.opacity="0.5";};
                slot.ondragleave=function(e){this.style.opacity="1";};
                slot.ondrop=function(e){
                    e.preventDefault();this.style.opacity="1";
                    var from=parseInt(e.dataTransfer.getData("text/plain"));
                    var to=parseInt(this.getAttribute("data-index"));
                    if(from!==to){var tmp=imgSlots[from];imgSlots.splice(from,1);imgSlots.splice(to,0,tmp);updateHidden();renderSlots();}
                };
            }else{
                slot.innerHTML="<span class=\"add-icon\">+</span>";
                slot.onclick=(function(){return function(){if(imgSlots.length<maxImages)fileInput.click();}})();
            }
            imgGrid.appendChild(slot);
        }
        imgCounter.textContent="已选 "+imgSlots.length+"/"+maxImages+" 张图片";
    }
    fileInput.onchange=function(){
        var files=this.files;
        for(var i=0;i<files.length;i++){
            if(imgSlots.length>=maxImages)break;
            if(!files[i].type.startsWith("image/"))continue;
            if(files[i].size>5*1024*1024){alert("文件超过5MB: "+files[i].name);continue;}
            uploadImg(files[i]);
        }
        this.value="";
    };
    function uploadImg(file){
        var fd=new FormData();fd.append("image",file);fd.append("csrf_token","<?=htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8')?>");
        var xhr=new XMLHttpRequest();
        xhr.onload=function(){
            var r=JSON.parse(xhr.responseText);
            if(r.success){imgSlots.push(r.url);updateHidden();renderSlots();}
            else alert(r.message);
        };
        xhr.onerror=function(){alert("上传失败");};
        xhr.open("POST","upload_article_image.php");xhr.send(fd);
    }
    function removeImg(idx){imgSlots.splice(idx,1);updateHidden();renderSlots();}
    function updateHidden(){hiddenInput.value=JSON.stringify(imgSlots);}
    function resetAll(){imgSlots=[];updateHidden();renderSlots();}
    function insertBold(){var t=document.getElementById("editorContent");var s=t.selectionStart,e=t.selectionEnd,v=t.value;t.value=v.substring(0,s)+"**"+v.substring(s,e)+"**"+v.substring(e);t.focus();}
    function insertLink(){var url=prompt("请输入链接地址：","https://");if(url){var t=document.getElementById("editorContent");var s=t.selectionStart,e=t.selectionEnd,v=t.value;var sel=v.substring(s,e)||"链接文字";t.value=v.substring(0,s)+"["+sel+"]("+url+")"+v.substring(e);t.focus();}}
    init();
    </script>
</body>
</html>
