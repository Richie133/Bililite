// A row is [milliseconds, mode, RGB, text, size, local]. The media clock drives
// both the timeline and moving text, including after a seek or rate change.
window.BiliComments=function(video,data,seek){
 'use strict';
 var d=document,zh=d.documentElement.lang==='zh-CN';
 function by(id){return d.getElementById(id);}
 var mode=by('dmMode'),list=by('dmRows'),status=by('dmStatus'),pane=by('dmPane'),auto=by('biAuto'),tv=!!by('xlBack');
 var host=d.querySelector('#screen .vlScreen'),layer=d.createElement('div');
 layer.className='biLayer';layer.setAttribute('aria-hidden','true');host.appendChild(layer);
 var reduced=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
 var rows=[],local=[],remote=[],busy=false,loaded=false,dead=false,failed=false,previous='scroll';
 var open=true,page=0,pageSize=40,active=-1,last=-1,next=0,items=[],timer=0,width=0,height=0,scale=1;
 function time(){return Math.floor(1000*(video.currentTime||0));}
 function at(ms){
  var l=0,h=rows.length;
  while(l<h){var mid=(l+h)>>1;if(rows[mid][0]<ms)l=mid+1;else h=mid;}
  return l;
 }
 function clear(){
  clearTimeout(timer);timer=0;layer.textContent='';items=[];last=-1;
 }
 function add(row,t){
  var moving=!reduced&&mode.value==='scroll'&&row[1]!==4&&row[1]!==5;
  var duration=moving?8000:4000,age=t-row[0],reverse=row[1]===6;
  if(age>=duration)return;
  var font=Math.round(Math.max(12,Math.min(48,(row[4]||25)*scale)));
  var el=d.createElement('span');el.textContent=row[3];
  el.style.fontSize=font+'px';el.style.color='#'+('00000'+row[2].toString(16)).slice(-6);
  if(row[2]<0x303030)el.className='biInk';
  if(row[5])el.className+=' biMine';
  if(!moving)el.style.maxWidth='99%';
  layer.appendChild(el);
  var w=el.offsetWidth,h=el.offsetHeight+2,y=row[1]===4?height-h:0;
  var speed=(width+w)/duration;
  // A second scrolling comment may share a line only if the first one's
  // tail has cleared the entrance and the new comment cannot catch it.
  while(y>=0&&y+h<=height){
   var blocked=false;
   for(var j=0;j<items.length;j++){
    var other=items[j];
    if(y+h<=other.y||y>=other.y+other.h)continue;
    var delta=row[0]-other.start;
    if(moving&&other.moving&&reverse===other.reverse&&
       delta*other.speed>other.w+9&&speed*(other.life-delta)<width-9)continue;
    blocked=true;y=row[1]===4?other.y-h:other.y+other.h;break;
   }
   if(!blocked)break;
  }
  if(y<0||y+h>height){
   if(!row[5]){layer.removeChild(el);return;}
   y=row[1]===4?height-h:0;
  }
  el.style.top=y+'px';
  if(!moving)el.style.left=Math.max(0,(width-w)/2)+'px';
  items.push({el:el,w:w,h:h,y:y,start:row[0],life:duration,moving:moving,reverse:reverse,speed:speed});
 }
 function tick(){
  clearTimeout(timer);timer=0;
  if(dead||d.hidden||video.seeking||mode.value==='off'||mode.value==='list'||!rows.length)return;
  var t=time(),i,it;
  if(last<0||last>t||t-last>1100){
   clear();width=layer.clientWidth;height=layer.clientHeight;
   scale=Math.max(.65,Math.min(1.8,width/672));
   next=at(Math.max(0,t-7999));
  }
  last=t;
  for(i=items.length-1;i>=0;i--){
   it=items[i];if(t-it.start>=it.life){layer.removeChild(it.el);items.splice(i,1);}
  }
  while(next<rows.length&&rows[next][0]<=t){
   if(items.length<(tv?14:80)||rows[next][5])add(rows[next],t);
   next++;
  }
  for(i=0;i<items.length;i++){
   it=items[i];if(!it.moving)continue;
   var offset=(t-it.start)*it.speed;
   it.el.style.transform='translateX('+(it.reverse?offset-it.w:width-offset)+'px)';
  }
  if(!video.paused&&!video.ended)timer=setTimeout(tick,tv?66:24);
 }
 function render(n){
  if(!list)return;
  page=Math.max(0,Math.min(n,Math.ceil(rows.length/pageSize)-1));
  var from=page*pageSize,to=Math.min(rows.length,from+pageSize);
  list.textContent='';active=-1;
  for(var i=from;i<to;i++){
   var el=d.createElement('button'),stamp=d.createElement('span'),s=Math.floor(rows[i][0]/1000);
   stamp.textContent=Math.floor(s/60)+':'+('0'+s%60).slice(-2);
   el.type='button';el.appendChild(stamp);el.setAttribute('data-ms',rows[i][0]);
   el.appendChild(d.createTextNode(rows[i][3]));el.title=rows[i][3];list.appendChild(el);
  }
  by('dmPrev').disabled=!page;by('dmNext').disabled=to>=rows.length;
  by('dmCount').textContent=rows.length?(from+1)+'–'+to+' / '+rows.length:'0';
  list.scrollTop=0;
 }
 function follow(force){
  if(!list||!open||!rows.length||(!auto.checked&&force!==true))return;
  var i=at(time()+1)-1;
  if(i===active&&force!==true)return;
  if(Math.floor(Math.max(0,i)/pageSize)!==page)render(Math.floor(Math.max(0,i)/pageSize));
  if(active>=0&&list.children[active%pageSize])list.children[active%pageSize].className='';
  active=i;if(i<0)return;
  var el=list.children[i%pageSize];el.className='biCurrent';
  if(el.offsetTop<list.scrollTop||el.offsetTop+el.offsetHeight>list.scrollTop+list.clientHeight)
   list.scrollTop=Math.max(0,el.offsetTop-list.clientHeight/2);
 }
 function show(on){
  open=on;
  if(!pane)return;
  by('biDock').appendChild(pane);pane.className=on?'':'hidden';
  by('biOpen').style.display=on?'none':'block';
  by('dmListToggle').setAttribute('aria-expanded',String(on));
  if(on){render(0);follow(true);}
 }
 function update(){
  if(dead)return;
  var ng=by('biFilter')?by('biFilter').value.trim().toLowerCase().split(/[,，]/):[];
  var find=by('biMatch')&&by('biMatch').value==='find';
  rows=remote.concat(local).filter(function(r){
   var s=r[3].toLowerCase();
   for(var i=0;i<ng.length;i++)if(ng[i].trim()&&s.indexOf(ng[i].trim())!==-1)return find;
   return !find||!by('biFilter').value.trim();
  }).sort(function(a,b){return a[0]-b[0];});
  status.textContent=mode.value==='off'?'':busy?(zh?'加载中…':'Loading…'):failed?(zh?'公共弹幕不可用':'Public danmu unavailable'):(rows.length+(zh?' 条':' loaded'));
  clear();render(0);follow(true);tick();
 }
 function load(){
  if(loaded||busy||dead)return;
  busy=true;failed=false;
  function done(r){
   if(dead)return;
   busy=false;loaded=!!(r&&Array.isArray(r.rows));failed=!loaded;
   if(loaded)remote=r.rows;
   update();
  }
  function fetchRows(){
   if(!data.cid){done(null);return;}
   window.blLookup('kind=danmu&cid='+encodeURIComponent(data.cid),done);
  }
  if(data.cid)fetchRows();
  else window.blLookup('kind=part&v='+encodeURIComponent(data.id)+'&p='+data.part,function(r){
   if(r&&r.cid)data.cid=r.cid;fetchRows();
  });
 }
 function change(){
  if(mode.value==='scroll'&&reduced)mode.value='fixed';
  var on=mode.value==='fixed'||mode.value==='scroll';
  if(on)previous=mode.value;
  window.biSetToggle(on);
  if(mode.value!=='off')load();
  show(mode.value!=='off');update();
 }
 window.biToggle=function(){mode.value=/^(fixed|scroll)$/.test(mode.value)?'off':previous;change();};
 window.biPost=function(row){
  if(local.length===100)local.shift();local.push(row);
  if(!/^(fixed|scroll)$/.test(mode.value)){mode.value=previous;change();}else update();
 };
 if(list){
  by('dmListToggle').onclick=function(){if(mode.value==='off'){mode.value='list';change();}else show(!open);};
  by('biOpen').onclick=function(){if(failed){load();update();}by('dmListToggle').click();};
  by('dmPrev').onclick=function(){auto.checked=false;render(page-1);};
  by('dmNext').onclick=function(){auto.checked=false;render(page+1);};
  by('dmNow').onclick=auto.onchange=function(){follow(true);};
  by('biFilter').oninput=by('biMatch').onchange=update;
  list.onclick=function(e){var el=e.target;if(el.nodeName==='SPAN')el=el.parentNode;if(el.hasAttribute('data-ms'))seek(Number(el.getAttribute('data-ms'))/1000);};
 }
 mode.onchange=change;
 function redraw(){clear();tick();}
 video.addEventListener('timeupdate',function(){if(!timer)tick();follow();});
 video.addEventListener('playing',tick);video.addEventListener('pause',tick);
 video.addEventListener('seeking',clear);video.addEventListener('seeked',redraw);
 video.addEventListener('ended',clear);
 window.addEventListener('resize',redraw);d.addEventListener('fullscreenchange',redraw);
 d.addEventListener('visibilitychange',redraw);change();
 return {resize:redraw,stop:function(){dead=true;clear();}};
};
