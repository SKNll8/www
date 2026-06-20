<style>
.lightfall-wrap{position:absolute;inset:0;pointer-events:none;overflow:hidden}
.lightfall-wrap canvas{display:block;width:100%;height:100%}
</style>
<div class="lightfall-wrap" id="lightfallContainer"></div>
<script type="importmap">
{
  "imports": {
    "ogl": "https://cdn.jsdelivr.net/npm/ogl@0.0.58/dist/index.js"
  }
}
</script>
<script type="module">
import { Renderer, Program, Mesh, Triangle } from 'ogl';

var container=document.getElementById('lightfallContainer');
if(!container)throw new Error('no container');

var renderer=new Renderer({alpha:true,antialias:true,dpr:Math.min(window.devicePixelRatio||1,2)});
var gl=renderer.gl;
var canvas=gl.canvas;
canvas.style.width='100%';canvas.style.height='100%';
container.appendChild(canvas);

var vertex=[
  'attribute vec2 position;attribute vec2 uv;',
  'varying vec2 vUv;',
  'void main(){vUv=uv;gl_Position=vec4(position,0.0,1.0);}'
].join('\n');

var fragment=[
  'precision highp float;',
  'uniform vec3 iResolution;uniform vec2 iMouse;uniform float iTime;',
  'uniform vec3 uColor0,uColor1,uColor2,uColor3;',
  'uniform vec3 uColor4,uColor5,uColor6,uColor7;',
  'uniform int uColorCount;uniform vec3 uBgColor;uniform vec3 uMouseColor;',
  'uniform float uSpeed,uStreakWidth,uStreakLength,uGlow;',
  'uniform float uDensity,uTwinkle,uZoom,uBgGlow,uOpacity;',
  'uniform int uStreakCount;uniform float uMouseEnabled,uMouseStrength,uMouseRadius;',
  'varying vec2 vUv;',
  '',
  'vec3 palette(float h){',
  '  int count=uColorCount;if(count<1)count=1;',
  '  int idx=int(floor(clamp(h,0.0,0.999999)*float(count)));',
  '  if(idx==0)return uColor0;if(idx==1)return uColor1;',
  '  if(idx==2)return uColor2;if(idx==3)return uColor3;',
  '  if(idx==4)return uColor4;if(idx==5)return uColor5;',
  '  if(idx==6)return uColor6;return uColor7;',
  '}',
  'vec3 tanhv(vec3 x){vec3 e=exp(-2.0*x);return(1.0-e)/(1.0+e);}',
  'vec2 sceneC(vec2 frag,vec2 r){',
  '  vec2 P=(frag+frag-r)/r.x;float z=0.0;float d=1e3;',
  '  vec4 O=vec4(0.0);',
  '  for(int k=0;k<39;k++){if(d<=1e-4)break;',
  '    O=z*normalize(vec4(P,uZoom,0.0))-vec4(0.0,4.0,1.0,0.0)/4.5;',
  '    d=1.0-sqrt(length(O*O));z+=d;}',
  '  return vec2(O.x,atan(O.z,O.y));',
  '}',
  'void mainImage(out vec4 o,vec2 C){',
  '  vec2 r=iResolution.xy;vec2 uv0=(C+C-r)/r.x;',
  '  float T=0.1*iTime*uSpeed+9.0;',
  '  float angRings=max(1.0,floor(6.28318530718*max(uDensity,0.05)+0.5));',
  '  vec2 Y=vec2(5e-3,6.28318530718/angRings);',
  '  vec2 c0=sceneC(C,r);vec2 cdx=sceneC(C+vec2(1.0,0.0),r);',
  '  vec2 cdy=sceneC(C+vec2(0.0,1.0),r);',
  '  vec2 dCx=cdx-c0;vec2 dCy=cdy-c0;',
  '  dCx.y-=6.28318530718*floor(dCx.y/6.28318530718+0.5);',
  '  dCy.y-=6.28318530718*floor(dCy.y/6.28318530718+0.5);',
  '  vec2 fw=abs(dCx)+abs(dCy);C=c0;',
  '  vec2 P=vec2(2.0,1.0)*uv0-(r/r.x)*vec2(0.0,1.0);',
  '  vec4 O=vec4(uBgColor*90.0*uBgGlow/(1e3*dot(P,P)+6.0),0.0);',
  '  float mGlow=0.0;',
  '  if(uMouseEnabled>0.5){',
  '    vec2 mN=(iMouse+iMouse-r)/r.x;float md=length(uv0-mN);',
  '    mGlow=exp(-md*md/max(uMouseRadius*uMouseRadius,1e-4))*uMouseStrength;',
  '    O.rgb+=uMouseColor*mGlow*0.25;}',
  '  float zr=5e-4*uStreakWidth;vec2 rr=vec2(max(length(fw),1e-5));',
  '  float tail=19.0/max(uStreakLength,0.05);',
  '  for(int m=0;m<16;m++){if(m>=uStreakCount)break;',
  '    float jf=float(m)+1.0;',
  '    float ic=fract(sin(dot(vec2(jf,floor(C.x/Y.x+0.5)),vec2(7.0,11.0))*73.0));',
  '    vec2 Pp=C-(T+T*ic)*vec2(0.0,1.0);Pp-=floor(Pp/Y+0.5)*Y;',
  '    float h=fract(8663.0*ic);vec3 col=palette(h);',
  '    float weight=mix(1.5,1.0+sin(T+7.0*h+4.0),uTwinkle);',
  '    weight*=(1.0+mGlow*2.0);',
  '    vec2 inner=vec2(length(max(Pp,vec2(-1.0,0.0))),length(Pp)-zr)-zr;',
  '    vec2 sm=vec2(1.0)-smoothstep(-rr,rr,inner);',
  '    O.rgb+=dot(sm,vec2(exp(tail*Pp.y),3.0))*col*weight;C.x+=Y.x/8.0;}',
  '  vec3 colr=sqrt(tanhv(max(O.rgb*uGlow-vec3(0.04,0.08,0.02),0.0)));',
  '  o=vec4(colr,uOpacity);',
  '}',
  'void main(){vec4 color;mainImage(color,vUv*iResolution.xy);gl_FragColor=color;}'
].join('\n');

var uniforms={
  iResolution:{value:[gl.drawingBufferWidth,gl.drawingBufferHeight,1]},
  iMouse:{value:[99999,0]},
  iTime:{value:0},
  uColor0:{value:[0.651,0.784,1]},
  uColor1:{value:[0.322,0.153,1]},
  uColor2:{value:[1,0.624,0.988]},
  uColor3:{value:[0.651,0.784,1]},
  uColor4:{value:[0.322,0.153,1]},
  uColor5:{value:[1,0.624,0.988]},
  uColor6:{value:[0.651,0.784,1]},
  uColor7:{value:[0.322,0.153,1]},
  uColorCount:{value:3},
  uBgColor:{value:[0.039,0.161,1]},
  uMouseColor:{value:[0.5,0.5,0.5]},
  uSpeed:{value:0.6},
  uStreakCount:{value:6},
  uStreakWidth:{value:1},
  uStreakLength:{value:1},
  uGlow:{value:1},
  uDensity:{value:0.7},
  uTwinkle:{value:1},
  uZoom:{value:2},
  uBgGlow:{value:0.6},
  uOpacity:{value:1},
  uMouseEnabled:{value:1},
  uMouseStrength:{value:0.8},
  uMouseRadius:{value:0.6}
};

var program=new Program(gl,{vertex,fragment,uniforms});
var mesh=new Mesh(gl,{geometry:new Triangle(gl),program});

function resize(){
  var w=container.clientWidth||window.innerWidth;
  var h=container.clientHeight||window.innerHeight;
  renderer.setSize(w,h);
  uniforms.iResolution.value=[gl.drawingBufferWidth,gl.drawingBufferHeight,1];
}
resize();
window.addEventListener('resize',resize);

var mouse={x:99999,y:window.innerHeight};
document.addEventListener('pointermove',function(e){
  var r=container.getBoundingClientRect();
  var scale=renderer.dpr||1;
  mouse.x=(e.clientX-r.left)*scale;
  mouse.y=(r.height-(e.clientY-r.top))*scale;
});

(function loop(t){
  requestAnimationFrame(loop);
  uniforms.iTime.value=t*0.001;
  uniforms.iMouse.value[0]+=(mouse.x-uniforms.iMouse.value[0])*0.12;
  uniforms.iMouse.value[1]+=(mouse.y-uniforms.iMouse.value[1])*0.12;
  renderer.render({scene:mesh});
})();
</script>
