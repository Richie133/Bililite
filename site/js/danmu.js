/* Read-only Bilibili timed comments. ES5, no per-comment timers or HTML. */
window.BiliDanmu=function(video,data,seek,sync){
 'use strict';
 var d=document,zh=d.documentElement.lang==='zh-CN';
 function by(id){return d.getElementById(id);}
 var mode=by('dmMode'),status=by('dmStatus'),list=by('dmRows'),pane=by('dmPane');
 // The 2010 skin hides direct children of the player during initialization.
 // Anchor to the picture, so controls and fullscreen use the same coordinates.
 var picture=d.querySelector('#screen .vlPlayer2010 .vlScreen, #screen .nicoPlayer .vlScreen');
 var layer=d.createElement('div'),host=picture||(data.low?by('screen'):d.querySelector('#screen .vlPlayer'));
 layer.className='dmLayer';layer.setAttribute('aria-hidden','true');host.appendChild(layer);
 var original=null,filter=null,player=d.querySelector("#screen .nicoPlayer");
 var rows=null,dead=false,busy=false,open=false,timer=0,last=-1,cursor=0,lanes=[],page=0;
 var pageSize=data.low?12:24,cap=data.low?2:7,width=0,height=0,playing=false;
 var reduced=(window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches)||!('transform' in layer.style||'webkitTransform' in layer.style);
 function msg(a,b){status.textContent=zh?b:a;}
 function clock(){return Math.floor((video.currentTime||0)*1000);}
 function timeLabel(ms){
  var t=Math.floor(ms/1000),s=t%60;return Math.floor(t/60)+':'+(s<10?'0':'')+s;
 }
 function firstAt(t){
  var lo=0,hi=rows.length;
  while(lo<hi){var mid=(lo+hi)>>1;if(rows[mid][0]<t)lo=mid+1;else hi=mid;}
  return lo;
 }
 function renderPage(n){
  if(!rows||!open)return;
  page=Math.min(Math.max(0,n),Math.max(0,Math.ceil(rows.length/pageSize)-1));
  var start=page*pageSize,end=Math.min(start+pageSize,rows.length),frag=d.createDocumentFragment();
  for(var i=start;i<end;i++){
   var line=d.createElement('button'),stamp=d.createElement('span');
   line.type='button';line.title=rows[i][3];line.setAttribute('data-ms',rows[i][0]);
   stamp.textContent=timeLabel(rows[i][0]);line.appendChild(stamp);
   line.appendChild(d.createTextNode(rows[i][3]));frag.appendChild(line);
  }
  lastRow=-1;list.innerHTML='';list.appendChild(frag);list.scrollTop=0;
  by('dmCount').textContent=rows.length?(start+1)+'–'+end+' / '+rows.length:'0';
  by('dmPrev').disabled=!page;by('dmNext').disabled=end>=rows.length;
 }
 function currentPage(){if(rows)renderPage(Math.floor(Math.max(0,firstAt(clock()+1)-1)/pageSize));}
 var auto=by('ncAuto'),lastRow=-1;
 function follow(){
  if(dead||!open||!auto||!auto.checked||!rows||!rows.length)return;
  var i=Math.max(0,firstAt(clock()+1)-1);
  if(i===lastRow)return;
  if(Math.floor(i/pageSize)!==page)renderPage(Math.floor(i/pageSize));
  var el=list.children[i%pageSize];
  if(!el)return;
  if(lastRow>=0&&list.children[lastRow%pageSize])list.children[lastRow%pageSize].className='';
  lastRow=i;el.className='ncCurrent';
  if(el.offsetTop<list.scrollTop||el.offsetTop+el.offsetHeight>list.scrollTop+list.clientHeight)
   list.scrollTop=Math.max(0,el.offsetTop-list.clientHeight/2);
 }
 if(auto){
  video.addEventListener('timeupdate',follow,false);
  auto.onchange=function(){lastRow=-1;follow();};
 }
 by('dmPrev').onclick=function(){if(auto)auto.checked=false;renderPage(page-1);};
 by('dmNext').onclick=function(){if(auto)auto.checked=false;renderPage(page+1);};
 by('dmNow').onclick=currentPage;
 list.onclick=function(e){
  var el=e.target;if(el.tagName==='SPAN')el=el.parentNode;
  if(el.getAttribute('data-ms')!==null)seek(Number(el.getAttribute('data-ms'))/1000);
 };
 function place(){
  var parent=(window.innerWidth<=780||by('vtbl').className==='expanded')?by('dmSlot'):(by('ncDock')||by('vtbl_desc'));
  if(pane.parentNode!==parent||(parent.id==='vtbl_desc'&&d.querySelector('#screen .nicoPlayer')&&parent.firstChild!==pane)){
   if(parent.id==='dmSlot'||parent.id==='ncDock')parent.appendChild(pane);
   else parent.insertBefore(pane,d.querySelector('#screen .nicoPlayer')?parent.firstChild:by('qlWatch'));
  }
 }
 function show(yes){
  open=yes;place();pane.className=open?'':'hidden';
  by('dmListToggle').setAttribute('aria-expanded',open?'true':'false');
  if(open){currentPage();follow();}
 }
 function measure(){
  width=host.clientWidth;height=Math.max(50,host.clientHeight-(picture?16:54));
  cap=data.low?2:Math.max(2,Math.min(7,Math.floor(height/28)));
 }
 function reset(){
  if(timer)clearTimeout(timer);timer=0;
  layer.innerHTML='';lanes=[];last=-1;
 }
 function scrolling(){return mode.value==='scroll'&&!data.low&&!reduced;}
 function add(row,t){
  var moving=scrolling()&&row[1]!==4&&row[1]!==5;
  var life=moving?7500:4000,age=t-row[0],slot=-1;
  if(age>=life)return;
  for(var k=0;k<cap;k++){
   var j=row[1]===4?cap-k-1:k;
   if(!lanes[j]){slot=j;break;}
  }
  if(slot<0)return;
  var el=d.createElement('span'),color=('000000'+row[2].toString(16)).slice(-6);
  el.textContent=row[3];el.style.color='#'+color;
  if(row[2]<0x303030)el.className='dmInk';
  el.style.top=(slot===cap-1?height-24:slot*26)+'px';
  if(!moving){el.style.left='0';el.style.right='0';el.style.textAlign='center';}
  layer.appendChild(el);
  lanes[slot]={el:el,at:row[0],life:life,move:moving,reverse:row[1]===6};
 }
 function tick(){
  if(dead||!rows||!rows.length||video.seeking||d.hidden||mode.value==='off'||mode.value==='list')return;
  var t=clock(),i,item;
  if(last<0||t<last||t-last>1500){
   reset();measure();cursor=firstAt(Math.max(0,t-(scrolling()?7500:4000)+1));
  }
  last=t;
  for(i=0;i<cap;i++){
   item=lanes[i];
   if(item&&item.at+item.life<=t){layer.removeChild(item.el);lanes[i]=null;}
  }
  while(cursor<rows.length&&rows[cursor][0]<=t)add(rows[cursor++],t);
  if(scrolling()){
   for(i=0;i<cap;i++){
    item=lanes[i];if(!item||!item.move)continue;
    var progress=(t-item.at)/item.life;
    var px=Math.round(width*(item.reverse?progress:1-progress));
    var move='translateX('+px+'px) translateX('+Math.round(-100*(item.reverse?1-progress:progress))+'%)';
    if('transform' in item.el.style)item.el.style.transform=move;else item.el.style.webkitTransform=move;
   }
   if(playing&&!video.paused&&!timer)timer=setTimeout(function(){timer=0;tick();},50);
  }
 }
 function freeze(){playing=false;clearTimeout(timer);timer=0;}
 function restart(){if(dead)return;reset();tick();}
 function load(){
  if(busy)return;
  busy=true;msg('Loading…','加载中…');
  window.blLookup('kind=danmu&cid='+encodeURIComponent(data.cid),function(result){
   busy=false;
   if(dead)return;
   if(!result||!Array.isArray(result.rows)){
    if(mode.value==='off')return;
    mode.value='off';sync();show(false);msg('Unavailable · Retry','暂不可用，请重试');return;
   }
   original=rows=result.rows;
   if(mode.value!=='off')change();
  });
 }
 function change(){
  if(dead)return;
  reset();
  if(mode.value==='off'){show(false);msg('','');return;}
  if(!rows){load();return;}
  if(player){
   var ng=player.getAttribute('data-ng')||'';
   if(ng!==filter){
    filter=ng;
    rows=ng?original.filter(function(row){return row[3].toLowerCase().indexOf(ng)<0;}):original;
   }
  }
  if(mode.value==='scroll'&&reduced)mode.value='fixed';
  sync();show(true);
  if(!rows.length){msg('No comments','暂无弹幕');return;}
  msg(rows.length+' loaded',rows.length+' 条');tick();
 }
 video.addEventListener('playing',function(){playing=true;tick();},false);
 video.addEventListener('timeupdate',function(){if(!timer)tick();},false);
 video.addEventListener('pause',freeze,false);
 video.addEventListener('waiting',freeze,false);
 video.addEventListener('ended',function(){freeze();reset();},false);
 video.addEventListener('seeking',reset,false);
 video.addEventListener('seeked',function(){playing=!video.paused;restart();},false);
 function resize(){if(!dead){place();restart();}}
 window.addEventListener('resize',resize,false);
 d.addEventListener('visibilitychange',function(){if(d.hidden)reset();else restart();},false);
 d.addEventListener('fullscreenchange',restart,false);
 d.addEventListener('webkitfullscreenchange',restart,false);
 playing=!video.paused;
 return {resize:resize,change:change,toggle:function(){show(!open);},stop:function(){dead=true;freeze();reset();}};
};
