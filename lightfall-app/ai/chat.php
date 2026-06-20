<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>AI 聊天</title>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{width:100%;height:100%;overflow:hidden}
body{font-family:-apple-system,BlinkMacSystemFont,"PingFang SC","Microsoft YaHei",sans-serif;-webkit-font-smoothing:antialiased;background:#fff;color:#1a1a1a;line-height:1.5}
input,button{font:inherit;color:inherit;border:none;background:none;outline:none}
button{cursor:pointer}
::selection{background:#dbeafe}
.app{height:100vh;display:flex;flex-direction:column;background:#fff}

/* Header */
.hdr{flex-shrink:0;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;padding:10px 16px;border-bottom:1px solid #f0f0f0}
.hdr-l{display:flex;align-items:center;gap:8px}
.hdr-logo{width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#6366f1,#3b82f6);display:flex;align-items:center;justify-content:center}
.hdr-logo svg{width:14px;height:14px;color:#fff;stroke-width:1.5}
.hdr-title{font-size:14px;font-weight:600;color:#1a1a1a}

.hdr-btn{display:inline-flex;align-items:center;gap:3px;padding:4px 7px;border-radius:6px;font-size:11px;color:#6b7280;transition:all .15s;cursor:pointer}
.hdr-btn:hover{background:#f3f4f6;color:#374151}
.hdr-btn.active{background:#4f46e5;color:#fff;box-shadow:0 2px 8px rgba(79,70,229,.35);position:relative}.hdr-btn.active::after{content:'';position:absolute;bottom:-4px;left:50%;transform:translateX(-50%);width:5px;height:5px;border-radius:50%;background:#4f46e5}
.hdr-btn svg{width:14px;height:14px;stroke-width:1.5;flex-shrink:0}
.hdr-div{width:1px;height:16px;background:#e5e7eb;margin:0 4px}

/* Landing */
.land{flex:1;overflow-y:auto;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px}
.land-in{width:100%;max-width:420px;display:flex;flex-direction:column;align-items:center;gap:24px}
.land-logo{width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,#6366f1,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(99,102,241,.25)}
.land-logo svg{width:24px;height:24px;color:#fff;stroke-width:1.5}
.land-h{text-align:center}
.land-h h1{font-size:18px;font-weight:700;color:#111}
.land-h p{font-size:13px;color:#9ca3af;margin-top:4px}
.land-prompts{width:100%;display:flex;flex-direction:column;gap:6px}
.land-prompt{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;border:1px solid #f0f0f0;font-size:13px;color:#4b5563;transition:all .15s;text-align:left;width:100%}
.land-prompt:hover{border-color:#c7d2fe;background:#f5f3ff;color:#1f2937}
.land-prompt svg{width:14px;height:14px;stroke-width:1.5;color:#6366f1;flex-shrink:0}

/* Messages */
.msgs{flex:1;overflow-y:auto;padding:12px}
.msgs-in{max-width:640px;margin:0 auto;display:flex;flex-direction:column;gap:12px}
.msg{display:flex;gap:8px}
.msg.user{justify-content:flex-end}
.msg.ai{justify-content:flex-start}
.msg-av{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px}
.msg-av.ai{background:linear-gradient(135deg,#6366f1,#3b82f6)}
.msg-av.ai svg{width:14px;height:14px;color:#fff;stroke-width:1.5}
.msg-av.user{background:#374151}
.msg-av.user span{font-size:11px;font-weight:700;color:#fff}
.msg-b{max-width:78%}
.msg-bub{padding:10px 14px;border-radius:14px;font-size:14px;line-height:1.55;word-break:break-word}
.msg.user .msg-bub{background:#4f46e5;color:#fff;border-bottom-right-radius:5px}
.msg.ai .msg-bub{background:#fff;border:1px solid #f0f0f0;border-bottom-left-radius:5px}
.msg-m{display:flex;align-items:center;gap:4px;margin-top:4px;padding:0 4px}
.msg.user .msg-m{justify-content:flex-end}
.msg.ai .msg-m{justify-content:flex-start}
.msg-t{font-size:10px;color:#d4d4d4}
.msg-act{opacity:0;transition:opacity .15s;display:inline-flex;align-items:center;padding:2px;border-radius:4px;color:#d4d4d4}
.msg:hover .msg-act{opacity:1}
.msg-act:hover{color:#6366f1}
.msg-act.danger:hover{color:#ef4444}
.msg-act svg{width:11px;height:11px;stroke-width:1.5}

/* Thinking */
.think{display:flex;align-items:center;gap:8px;padding:4px 0}
.think-d{display:flex;gap:3px}
.think-d span{width:6px;height:6px;border-radius:50%;background:#a5b4fc;animation:bnce 1.4s infinite}
.think-d span:nth-child(2){animation-delay:.15s}
.think-d span:nth-child(3){animation-delay:.3s}
.think-t{font-size:12px;color:#9ca3af}
@keyframes bnce{0%,80%,100%{opacity:.3;transform:scale(.7)}40%{opacity:1;transform:scale(1)}}

/* Input */
.inp-wrap{flex-shrink:0;padding:8px 12px;border-top:1px solid #f0f0f0}
.inp-in{max-width:640px;margin:0 auto;display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:8px 12px;transition:border-color .15s,box-shadow .15s}
.inp-in:focus-within{border-color:#818cf8;box-shadow:0 0 0 3px rgba(129,140,248,.12)}
.inp-in input{flex:1;font-size:14px;background:transparent}
.inp-in input::placeholder{color:#9ca3af}
.inp-s{width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:8px;transition:all .15s;flex-shrink:0}
.inp-s.act{background:#4f46e5;color:#fff}
.inp-s.act:hover{background:#4338ca}
.inp-s.dis{background:#f3f4f6;color:#9ca3af}
.inp-s svg{width:14px;height:14px;stroke-width:1.5}
.inp-s .sp{width:14px;height:14px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:sp .6s linear infinite;display:inline-block}
@keyframes sp{to{transform:rotate(360deg)}}
.inp-stop{display:none;align-items:center;gap:6px;padding:6px 12px;border-radius:8px;font-size:12px;color:#ef4444;background:#fef2f2;transition:all .15s;flex-shrink:0;cursor:pointer}
.inp-stop:hover{background:#fee2e2}
.inp-stop.show{display:inline-flex}
.inp-stop svg{width:14px;height:14px;stroke-width:1.5;flex-shrink:0}

/* Sidebar */
.ss-overlay{position:fixed;inset:0;background:rgba(0,0,0,.15);z-index:99;opacity:0;pointer-events:none;transition:opacity .2s}
.ss-overlay.show{opacity:1;pointer-events:auto}
.ss{position:fixed;top:0;left:0;bottom:0;width:220px;background:#fafafa;border-right:1px solid #f0f0f0;display:flex;flex-direction:column;transform:translateX(-100%);transition:transform .2s cubic-bezier(.4,0,.2,1);z-index:100}
.ss.show{transform:translateX(0)}
.ss-h{padding:12px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;justify-content:space-between}
.ss-h-l{display:flex;align-items:center;gap:8px}
.ss-h-l span{font-size:13px;font-weight:600;color:#374151}
.ss-h button{padding:5px;border-radius:6px;color:#6b7280;transition:all .1s;cursor:pointer;display:inline-flex}
.ss-h button:hover{background:#f3f4f6;color:#4f46e5}
.ss-h button svg{width:14px;height:14px;stroke-width:1.5;display:block}
.ss-list{flex:1;overflow-y:auto;padding:6px}
.ss-item{padding:8px 10px;border-radius:8px;font-size:13px;color:#4b5563;display:flex;align-items:center;gap:8px;cursor:pointer;transition:all .1s;margin-bottom:2px}
.ss-item:hover{background:#f3f4f6}
.ss-item.active{background:#eef2ff;color:#4f46e5;font-weight:500}
.ss-item .tt{flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ss-item .st{font-size:10px;color:#9ca3af;flex-shrink:0}
.ss-item .sd{opacity:0;padding:2px;border-radius:4px;color:#9ca3af;flex-shrink:0;transition:opacity .1s;display:inline-flex}
.ss-item:hover .sd{opacity:1}
.ss-item .sd:hover{color:#ef4444;background:#fef2f2}
.ss-item .sd svg{width:12px;height:12px;stroke-width:1.5;display:block}
.hdr-menu{justify-self:start;padding:5px;border-radius:6px;color:#9ca3af;transition:all .15s;cursor:pointer;display:inline-flex;align-items:center;background:none;border:none}.hdr-menu:hover{color:#4f46e5;background:#f3f4f6}.hdr-menu svg{width:16px;height:16px;stroke-width:1.5;display:block}
.hdr-back{color:#9ca3af;transition:all .15s;cursor:pointer;display:inline-flex;align-items:center;background:none;border:none;text-decoration:none}.hdr-back:hover{color:#4f46e5;background:#f3f4f6;border-radius:6px}.hdr-back svg{width:16px;height:16px;stroke-width:1.5;display:block}
.ss-toggle:hover{color:#4f46e5;background:#f3f4f6}
.ss-toggle svg{width:14px;height:14px;stroke-width:1.5;display:block}

/* Prose */
.prose{line-height:1.6;font-size:14px}
.prose p{margin:4px 0}
.prose pre{background:#0f172a;color:#e2e8f0;padding:10px 14px;border-radius:8px;overflow-x:auto;font-size:13px;line-height:1.5;margin:8px 0}
.prose code{font-family:"JetBrains Mono","Fira Code",monospace;background:#f1f5f9;padding:1px 5px;border-radius:4px;font-size:13px;color:#7c3aed}
.prose pre code{background:none;padding:0;color:inherit}
.prose ul,.prose ol{padding-left:18px;margin:4px 0}
.prose li{margin-bottom:2px}
.prose h1,.prose h2,.prose h3{font-weight:650;margin:10px 0 4px;color:#0f172a}
.prose h1{font-size:17px}.prose h2{font-size:15px}.prose h3{font-size:14px}
.prose blockquote{border-left:3px solid #6366f1;padding:4px 12px;margin:6px 0;background:#f8fafc;color:#475569;font-style:italic;border-radius:0 5px 5px 0}
.prose a{color:#2563eb;text-decoration:underline;text-underline-offset:2px}
.prose strong{font-weight:600;color:#0f172a}
.msg.user .prose,.msg.user .prose strong,.msg.user .prose h1,.msg.user .prose h2,.msg.user .prose h3{color:#fff}
.msg.user .prose code{background:rgba(255,255,255,.15);color:#e2e8f0}
.msg.user .prose a{color:#bfdbfe}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.cb{display:inline-block;width:2px;height:1.1em;background:#6366f1;margin-left:1px;vertical-align:middle;animation:bl .8s step-end infinite}
@keyframes bl{50%{opacity:0}}}
.hdr-t{justify-self:center;font-size:14px;font-weight:600;color:#1a1a1a;white-space:nowrap}.hdr-r{justify-self:end;display:flex;align-items:center;gap:2px}
.hdr-r{justify-self:end;display:flex;align-items:center;gap:2px}.hdr-t{justify-self:center;font-size:14px;font-weight:600;color:#1a1a1a;white-space:nowrap;display:flex;align-items:center;gap:6px}
/* Responsive */
@media(max-width:640px){
  .hdr{padding:8px 6px}
  .hdr-title{font-size:13px}
  .hdr-btn{padding:4px 5px}.hdr-btn.active{padding:4px 6px}
  .hdr-back{padding:4px}
  .hdr-btn span{display:none}
  .hdr-rounds{display:none}
  .hdr-btn svg{width:13px;height:13px}
  .hdr-btn.active svg{color:#fff}
  .hdr-div{margin:0 2px}
  .inp-wrap{padding:6px 8px}
  .inp-in{padding:6px 10px}
  .inp-s{width:30px;height:30px}
  .msgs{padding:8px}
  .msg-bub{padding:8px 12px;font-size:13px}
  .msg-av{width:24px;height:24px}
  .msg-av svg{width:12px;height:12px}
  .msg-av.user span{font-size:10px}
  .msg-b{max-width:85%}
  .land{padding:16px}
  .land-logo{width:40px;height:40px}
  .land-logo svg{width:20px;height:20px}
  .land-h h1{font-size:16px}
  .land-prompt{padding:8px 12px;font-size:12px}
  .inp-stop{padding:4px 8px;font-size:11px}
  .inp-stop span{display:none}
  .ss{width:200px}
}
@media(max-width:380px){
  .hdr{padding:6px 8px}
  .hdr-r{gap:1px}
  .hdr-btn{padding:3px 4px}
  .inp-in{gap:4px;padding:5px 8px}
  .inp-in input{font-size:13px}
  .msg-bub{padding:6px 10px;font-size:12px}
  .msg-m{gap:2px}
  .msg-t{font-size:9px}
  .msg-act svg{width:10px;height:10px}
}
@media(min-width:1200px){
  .msgs-in,.inp-in{max-width:720px}
}
</style>
</head>
<body>
<div id="app"></div>
<script>
// Icons



const I={sp:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 6 6 0 0 0-9-9"/><path d="M20 16c0 2.2-1.8 4-4 4s-4-1.8-4-4 1.8-4 4-4 4 1.8 4 4"/><path d="M4 20c0-2.2 1.8-4 4-4s4 1.8 4 4-1.8 4-4 4-4-1.8-4-4"/><path d="M12 12 8 8"/></svg>',pl:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>',
tr:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>',
au:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>',
cp:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>',
ck:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
gl:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
br:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4a4 4 0 0 1 3.5 2M9 3a4 4 0 0 0-1.5 7M17.5 7A4 4 0 0 1 18 11"/><path d="M12 20a4 4 0 0 1-3.5-2M15 21a4 4 0 0 0 1.5-7M6.5 17A4 4 0 0 1 6 13"/><path d="M12 4v16"/><path d="M8 8v8"/><path d="M16 8v8"/></svg>',
za:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
bo:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="16" y1="16" x2="16" y2="16"/></svg>',
cd:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
bk:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
mu:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',ar:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>',
x:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
st:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>',
re:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>'}

function es(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}
function md(s){let h=es(s);h=h.replace(/```(\w*)\n([\s\S]*?)```/g,(_,l,c)=>'<pre'+(l?' class="lang-'+l+'"':'')+'><code>'+c.trim()+'</code></pre>');h=h.replace(/^### (.+)$/gm,'<h3>$1</h3>');h=h.replace(/^## (.+)$/gm,'<h2>$1</h2>');h=h.replace(/^# (.+)$/gm,'<h1>$1</h1>');h=h.replace(/^> (.+)$/gm,'<blockquote>$1</blockquote>');h=h.replace(/\*\*(.+?)\*\*/g,'<strong>$1</strong>');h=h.replace(/`(.+?)`/g,'<code>$1</code>');h=h.replace(/\[(.+?)\]\((.+?)\)/g,'<a href="$2" target="_blank" rel="noopener">$1</a>');h=h.replace(/^- (.+)$/gm,'<li>$1</li>');h=h.replace(/(<li>.*<\/li>\n?)+/g,'<ul>$&</ul>');h=h.replace(/\n/g,'<br>');return h}
function ft(ts){const d=new Date(ts);return String(d.getHours()).padStart(2,'0')+':'+String(d.getMinutes()).padStart(2,'0')}
function gi(){return Date.now().toString(36)+Math.random().toString(36).slice(2,6)}

// Sessions
let ss=[];let si=-1;let ld=false;let search=false;let deep=false;let reason=false;let copied=null;let ab=null
try{const d=JSON.parse(localStorage.getItem('ac2')||'null');if(d&&d.length){ss=d;si=0}}catch(e){}
if(!ss.length){ss=[{id:gi(),title:'新对话',msgs:[],t:Date.now()}];si=0}
function sv(){localStorage.setItem('ac2',JSON.stringify(ss))}
function cur(){return ss[si]||ss[0]}
function aT(msgs){for(const m of msgs)if(m.role==='user'&&m.text){const t=m.text.trim();return t.length>28?t.slice(0,26)+'…':t}return '新对话'}

const app=document.getElementById('app')
function r(){
  const c=cur(),h=c.msgs.length>0
  app.innerHTML=

    '<div class="ss-overlay" id="sso" onclick="tS()"></div>'+
    '<div class="ss" id="ss"><div class="ss-h"><div class="ss-h-l"><span>历史记录</span></div><button onclick="nS()">'+I.pl+'</button></div><div class="ss-list">'+
    ss.map((s,i)=>'<div class="ss-item'+(i===si?' active':'')+'" onclick="swS('+i+')"><span class="st">'+(i===ss.length-1?'最新':ft(s.t))+'</span><span class="tt">'+es(s.title)+'</span>'+(ss.length>1?'<span class="sd" onclick="event.stopPropagation();dS('+i+')">'+I.x+'</span>':'')+'</div>').join('')+
    '</div></div>'+
    '<div class="app"><div class="hdr"><div class="hdr-l"><button class="hdr-menu" onclick="tS()">'+I.mu+'</button><a class="hdr-back" href="/www/article/file_list.php" title="返回文件列表">'+I.ar+'</a></div><div class="hdr-t">AI 助手'+(h?'<span style="font-size:10px;color:#9ca3af;margin-left:4px">'+c.msgs.filter(m=>m.role==='ai').length+'轮</span>':'')+'</div><div class="hdr-r">'+
    '<button class="hdr-btn'+(search?' active':'')+'" onclick="tM(\'search\',this)">'+I.gl+'<span>搜索</span></button>'+
    '<button class="hdr-btn'+(deep?' active':'')+'" onclick="tM(\'deep\',this)">'+I.br+'<span>深度</span></button>'+
    '<button class="hdr-btn'+(reason?' active':'')+'" onclick="tM(\'reason\',this)">'+I.za+'<span>推理</span></button>'+
    (h?'<div class="hdr-div"></div><button class="hdr-btn" onclick="nC()" title="新对话">'+I.pl+'</button>':'')+
    '</div></div>'+
    (h?mMsg():mLd())+
    '<div class="inp-wrap"><div class="inp-in"><input id="inp" placeholder="'+(h?'追问...':'输入消息...')+'" onkeydown="if(event.key==\'Enter\')s()" oninput="uB()"'+(ld?' disabled style="color:#9ca3af"':'')+'>'+
    '<button class="inp-stop'+(ld?' show':'')+'" id="stpBtn" onclick="stp()">'+I.st+'<span>停止</span></button>'+
    '<button class="inp-s'+(ld?'':' dis')+'" id="sBtn" onclick="s()">'+(ld?'<span class="sp"></span>':I.au)+'</button>'+
    '</div></div></div>'
  setTimeout(()=>{const e=document.getElementById('inp');if(e)e.focus()},100)
  setTimeout(sc,50)
}

function tS(){const e=document.getElementById('ss'),o=document.getElementById('sso');if(e)e.classList.toggle('show');if(o)o.classList.toggle('show')}
function nS(){const n={id:gi(),title:'新对话',msgs:[],t:Date.now()};ss.unshift(n);si=0;sv();tS();r()}
function swS(i){si=i;sv();tS();r();setTimeout(()=>{const e=document.getElementById('inp');if(e)e.focus()},100)}
function dS(i){ss.splice(i,1);if(si>=ss.length)si=ss.length-1;if(!ss.length){ss=[{id:gi(),title:'新对话',msgs:[],t:Date.now()}];si=0}sv();r()}

function mLd(){return '<div class="land"><div class="land-in"><div class="land-logo">'+I.sp+'</div><div class="land-h"><h1>有什么需要帮忙的吗？</h1><p>选择话题或直接输入</p></div><div class="land-prompts">'+['用简单的话解释量子计算','写一段 Python 冒泡排序','帮我润色一段文字','推荐入门编程的书'].map((p,i)=>'<button class="land-prompt" style="animation:fadeUp .3s '+(i*60)+'ms both" onclick="pS(\''+p.replace(/'/g,"\\'")+'\')">'+(i<2?I.cd:I.bk)+p+'</button>').join('')+'</div></div></div>'}

function mMsg(){const c=cur();return '<div class="msgs" id="mC"><div class="msgs-in">'+c.msgs.map((m,i)=>{const ai=m.role==='ai';return '<div class="msg '+m.role+'">'+(ai?'<div class="msg-av ai">'+I.bo+'</div>':'')+'<div class="msg-b"><div class="msg-bub">'+(ai&&!m.text?'<div class="think"><div class="think-d"><span></span><span></span><span></span></div><span class="think-t">思考中...</span></div>':'<div class="prose" id="p'+i+'">'+(md(m.text))+'</div>')+'</div><div class="msg-m"><span class="msg-t">'+ft(m.time)+'</span>'+(ai&&m.text?'<button class="msg-act'+(copied===m.text?'" style="opacity:1;color:#22c55e"':'')+'" onclick="cM('+i+')">'+(copied===m.text?I.ck:I.cp)+'</button>':'')+(ai&&m.text?'<button class="msg-act" onclick="rG('+i+')" title="重新生成">'+I.re+'</button>':'')+(!m._s?'<button class="msg-act danger" onclick="dM('+i+')">'+I.tr+'</button>':'')+'</div></div>'+(ai?'':'<div class="msg-av user"><span>'+(m.text[0]||'U').toUpperCase()+'</span></div>')+'</div>'}).join('')+'</div></div>'}

function tM(k,el){window[k]=!window[k];el.classList.toggle("active",window[k])}
function nC(){if(ab){ab.abort();ab=null;const _c=cur();if(_c&&_c.msgs.length){const _m=_c.msgs[_c.msgs.length-1];if(_m&&_m.role==='ai'&&_m._s){_m._s=false;if(!_m.text)_m.text='已中止。'}}}ld=false;ss.unshift({id:gi(),title:'新对话',msgs:[],t:Date.now()});si=0;sv();r();setTimeout(()=>{const e=document.getElementById('inp');if(e)e.focus()},100)}
function dM(i){const c=cur();c.msgs.splice(i,1);sv();r();setTimeout(sc,50)}
function uB(){const i=document.getElementById('inp'),b=document.getElementById('sBtn');if(!i||!b)return;b.className='inp-s '+(i.value.trim()?'act':'dis')}
function sc(){const c=document.getElementById('mC');if(c)c.scrollTop=c.scrollHeight}
function pS(t){const i=document.getElementById('inp');if(i)i.value=t;s()}
function cM(i){const t=cur().msgs[i].text;navigator.clipboard.writeText(t).then(()=>{copied=t;r();setTimeout(()=>{copied=null;r()},2000)}).catch(()=>{})}
function stp(){if(ab){ab.abort();ab=null;ld=false;let fi=-1;for(let qi=0;qi<ss.length;qi++)if(ss[qi].id===rid){fi=qi;break}if(fi>=0){const c=ss[fi],m=c.msgs[c.msgs.length-1];if(m&&m.role==='ai'){m._s=false;if(!m.text)m.text='已中止。'}}sv();r()}}

function s(txt){
  if(ld)return
  const i=document.getElementById('inp');if(!i&&!txt)return
  const t=txt||i.value.trim();if(!t)return
  if(i)i.value=''
  var rid=ss[si].id;var c=ss[si]
  ld=true;const n=Date.now()
  c.msgs.push({role:'user',text:t,time:n},{role:'ai',text:'',time:n,_s:true})
  if(c.msgs.length===2)c.title=aT(c.msgs)
  sv();r();setTimeout(sc,50)
  ab=new AbortController()
  fetch('../doAction.php?a=ai_chat',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({message:t,search,deep,reason}),signal:ab.signal})
  .then(r=>r.json()).then(d=>{let fi=-1;for(let qi=0;qi<ss.length;qi++)if(ss[qi].id===rid){fi=qi;break}if(fi<0)return;const c2=ss[fi],lm=c2.msgs[c2.msgs.length-1];if(lm&&lm.role==='ai'){lm.text=d.reply;lm._s=false}ld=false;ab=null;sv();r();setTimeout(sc,50);tw(c2.msgs.length-1,d.reply)})
  .catch(e=>{if(e.name==='AbortError')return;let fi=-1;for(let qi=0;qi<ss.length;qi++)if(ss[qi].id===rid){fi=qi;break}if(fi<0)return;const c2=ss[fi],lm=c2.msgs[c2.msgs.length-1];if(lm&&lm.role==='ai'){lm.text='请求失败，请重试。';lm._s=false}ld=false;ab=null;sv();r();setTimeout(sc,50)})
}

function rG(i){const c=cur(),m=c.msgs[i];if(!m||m.role!=='ai'||ld)return;let ut='';for(let j=i-1;j>=0;j--){if(cur().msgs[j].role==='user'){ut=cur().msgs[j].text;break}}if(!ut)return;c.msgs.splice(i,1);sv();r();s(ut)}

function tw(i,t){const e=document.getElementById('p'+i);if(!e||!t)return;let p=0,s=Math.max(1,Math.floor(t.length/100));function tk(){p+=s;if(p>=t.length){e.innerHTML=md(t);return}e.innerHTML=md(t.slice(0,p))+'<span class="cb"></span>';setTimeout(tk,15)};tk()}

r()
</script>
</body>
</html>