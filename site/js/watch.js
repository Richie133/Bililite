(function(){
 'use strict';
 var d=document,box=d.getElementById('screen');if(!box)return;
 var data=JSON.parse(box.getAttribute('data-video')),inst,started=false,switched=false;
 var simple=d.getElementById('simpleStart'),video=d.getElementById('simpleVideo');
 var button=d.getElementById('official'),bar=d.getElementById('dmBar'),frame,loading=false,pending=null;
 var zh=d.documentElement.lang==='zh-CN',mode=d.getElementById('dmMode'),dm=null;
 function originalLink(){
  box.innerHTML='';
  var link=d.createElement('a');link.className='externalVideo';
  link.href=data.url;link.target='_blank';link.rel='noopener noreferrer';link.textContent=zh?'在哔哩哔哩观看':'Watch on Bilibili';box.appendChild(link);
 }
 function official(){
  if(switched)return;
  switched=true;
  if(dm)dm.stop();
  if(video){video.onerror=null;try{video.pause();video.removeAttribute('src');video.load();}catch(ignore){}}
  box.innerHTML='';
  box.className+=' playing';frame=d.createElement('iframe');frame.title='Bilibili';
  frame.src=data.embed.replace('danmaku=0',mode&&mode.value!=='off'&&mode.value!=='list'?'danmaku=1':'danmaku=0');
  frame.setAttribute('allowfullscreen','');frame.setAttribute('referrerpolicy','no-referrer');frame.frameBorder='0';frame.scrolling='no';
  box.appendChild(frame);
  if(button)button.style.display='none';
  if(bar){
   bar.textContent=zh?'请使用官方播放器内的弹幕开关。':'Use the danmu switch inside the Bilibili player.';
   d.getElementById('dmPane').className='hidden';
  }
 }
 if(button)button.onclick=official;
 function expand(){
  var el=d.getElementById('vtbl');
  if(el){el.className=el.className?'':'expanded';inst.obj.toggleClass('expanded');if(dm)dm.resize();}
 }
 function litePlay(){
  video.controls=true;simple.className='hidden';
  var promise=video.play();
  if(promise&&promise.catch)promise.catch(function(){
   if(!switched&&!video.currentTime)simple.className='';
  });
 }
 var play;
 function start(at){
  if(switched)return;
  if(typeof at==='number')pending=at;
  if(loading)return;
  if(started){
   if(pending!==null&&video.readyState){video.currentTime=pending;pending=null;}
   play();return;
  }
  if(!video.canPlayType||!video.canPlayType('video/mp4')){official();return;}
  // Unknown videos and later parts resolve only after the user presses play.
  if(!data.cid&&d.getElementById('embedPlayer')){
   loading=true;simple.className='busy';simple.firstChild.textContent='…';
   window.blLookup('kind=part&v='+encodeURIComponent(data.id)+'&p='+data.part,function(r){
    loading=false;
    if(switched)return;
    if(!r||!r.cid){official();return;}
    data.cid=r.cid;start();
   });
   return;
  }
  if(!data.cid){official();return;}
  loading=true;
  if(simple){simple.className='busy';simple.firstChild.textContent='…';}else inst.obj.addClass('loadingMedia');
  window.blLookup('kind=media&v='+encodeURIComponent(data.id)+'&cid='+encodeURIComponent(data.cid),function(res){
   if(switched)return;
   loading=false;
   if(!res||typeof res.src!=='string'||res.src.indexOf('https://')!==0){official();return;}
   started=true;
   video.onerror=official;
   if(simple){simple.firstChild.textContent='';video.src=res.src;}
   else{inst.obj.removeClass('loadingMedia');inst.changeURL(res.src);}
   play();
   setTimeout(function(){if(!switched&&!video.readyState)official();},23000);
  });
 }
 try{
  if(simple){
   play=litePlay;
   simple.onclick=function(){start();};
   if(!video.canPlayType){originalLink();return;}
  }else{
   window.vlpv=2;
   if(!window.jQuery||!window.VLPlayer||!window.VLPSkin){official();return;}
   inst=new VLPlayer({src:'',preview:data.preview,duration:data.duration,videoUrl:data.url,skin:'vlPlayer/skins/'+(/\bskin-bv10\b/.test(d.body.className)?'2010':'2009HD'),adjust:false,autoplay:false,expand:button?expand:null});
   video=inst.videoObj;play=inst.play;inst.play=function(){start();};
   setTimeout(function(){if(!switched&&!inst.obj.hasClass('initialized'))official();},11000);
  }
  video.setAttribute('playsinline','');
  if(d.getElementById('embedPlayer')){
   video.addEventListener('playing',function(){box.className='viewport embedded playing';},false);
   video.addEventListener('pause',function(){if(!switched)box.className='viewport embedded';},false);
  }
  video.addEventListener('loadedmetadata',function(){
   if(pending!==null){video.currentTime=Math.min(pending,video.duration||pending);pending=null;}
  },false);
 }catch(err){official();return;}
 if(d.getElementById('watching')&&/(?:^|[?&])queue=1(?:&|$)/.test(location.search)){
  try{var queue=JSON.parse(localStorage.getItem('bl2.quicklist')||'[]');
   if(Array.isArray(queue)&&queue.some(function(v){return v&&v.id===data.id;}))start();
  }catch(ignore){}
 }
 window.blSeek=start;
 if(!mode)return;
 if(!data.cid){
  mode.disabled=true;d.getElementById('dmListToggle').disabled=true;
  d.getElementById('dmStatus').textContent=zh?'分集不可用':'Part unavailable';return;
 }
 var requested=false,status=d.getElementById('dmStatus'),listBtn=d.getElementById('dmListToggle');
 function activate(){
  if(dm){dm.change();return;}
  if(requested||mode.value==='off')return;
  requested=true;status.textContent=zh?'加载中…':'Loading…';
  var script=d.createElement('script');
  script.onload=function(){
   if(switched)return;
   dm=window.BiliDanmu(video,data,start);dm.change();
  };
  script.onerror=function(){requested=false;mode.value='off';status.textContent=zh?'请重试':'Try again';};
  script.src='js/danmu.js?v=30';d.body.appendChild(script);
 }
 mode.onchange=activate;
 listBtn.onclick=function(){
  if(mode.value==='off'){mode.value='list';activate();}
  else if(dm)dm.toggle();
 };
}());
