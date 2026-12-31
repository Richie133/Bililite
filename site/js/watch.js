(function(){
 'use strict';
 var d=document,box=d.getElementById('screen');if(!box)return;
 var data=JSON.parse(box.getAttribute('data-video')),inst,started=false,switched=false;
 var simple=d.getElementById('simpleStart'),video=d.getElementById('simpleVideo');
 var button=d.getElementById('official'),bar=d.getElementById('dmBar'),frame,loading=false,pending=null;
 var zh=d.documentElement.lang==='zh-CN',mode=d.getElementById('dmMode'),dm=null;
 if(mode&&data.danmu)mode.value=data.low&&data.danmu==='scroll'?'fixed':data.danmu;
 // Share a single part lookup if play and timed comments start together.
 var waiting=[];
 function resolvePart(done){
  waiting.push(done);
  if(waiting.length>1)return;
  window.blLookup('kind=part&v='+encodeURIComponent(data.id)+'&p='+data.part,function(r){
   var callbacks=waiting;waiting=[];
   if(r&&r.cid)data.cid=r.cid;
   for(var i=0;i<callbacks.length&&!switched;i++)callbacks[i]();
  });
 }
 function originalLink(){
  box.innerHTML='';
  var link=d.createElement('a');link.className='externalVideo';
  link.href=data.url;link.target='_blank';link.rel='noopener noreferrer';link.textContent=zh?'在哔哩哔哩观看':'Watch on Bilibili';box.appendChild(link);
 }
 function official(){
  if(switched)return;
  switched=true;
  if(dm)dm.stop();
  if(d.getElementById('biStage'))d.getElementById('biStage').className+=' biWide';
  if(d.getElementById('ncStage'))d.getElementById('ncStage').className+=' ncOfficial';
  if(video){video.onerror=null;try{video.pause();video.removeAttribute('src');video.load();}catch(ignore){}}
  box.innerHTML='';
  box.className+=' playing';frame=d.createElement('iframe');frame.title='Bilibili';
  frame.src=data.embed.replace('danmaku=0',mode&&mode.value!=='off'&&mode.value!=='list'?'danmaku=1':'danmaku=0');
  frame.setAttribute('allowfullscreen','');frame.setAttribute('referrerpolicy','no-referrer');frame.frameBorder='0';frame.scrolling='no';
  box.appendChild(frame);
  if(button)button.style.display='none';
  if(bar){
   bar.textContent=zh?'请使用官方播放器内的弹幕开关。':'Use the danmu switch inside the Bilibili player.';
   var listLink=d.createElement('a');
   listLink.href='console.php?v='+encodeURIComponent(data.id)+'&p='+data.part+'&dm=1#notes';
   listLink.textContent=zh?'弹幕列表':'Danmu list';
   bar.appendChild(d.createTextNode(' '));bar.appendChild(listLink);
   if(d.getElementById('dmPane'))d.getElementById('dmPane').className='hidden';
  }
 }
 if(button)button.onclick=official;
 function expand(){
  var el=d.getElementById('vtbl');
  if(el){el.className=el.className?'':'expanded';inst.obj.toggleClass('expanded');$('#ncStage').toggleClass('ncWide');$('#biStage').toggleClass('biWide');$(window).trigger('resize');if(dm)dm.resize();}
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
  if(data.local&&!simple){
   started=true;video.onerror=official;inst.changeURL(data.local);play();return;
  }
  if(!video.canPlayType||!video.canPlayType('video/mp4')){official();return;}
  if(!data.cid){
   loading=true;
   if(simple){simple.className='busy';simple.firstChild.textContent='…';}
   resolvePart(function(){
    loading=false;
    if(!data.cid){official();return;}
    start();
   });
   return;
  }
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
   inst=new VLPlayer({src:'',preview:data.preview,duration:data.duration,videoUrl:data.url,skin:'vlPlayer/skins/'+(data.archive?'bili':/\bskin-nico(March|June|Zero)\b/.test(d.body.className)?'nico11':/\bskin-bv10\b/.test(d.body.className)?'2010':'2009HD'),adjust:false,autoplay:false,expand:button?expand:null});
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
 // Bind at player creation. Waiting for window.load loses the setting on
 // slow thumbnail requests or when playback falls back to the official iframe.
 var dmSwitch=null,previous=data.low?'fixed':'scroll';
 if(data.archive){
  dm=window.BiliComments(video,data,start);
  return;
 }
 var controls=box.querySelector('.vlPlayer2010 .vlControlsBar, .nicoPlayer .vlControlsBar');
 if(controls){
  dmSwitch=d.createElement('button');dmSwitch.type='button';
  dmSwitch.className='vlDanmu vlButton vlButtonsRight';
  if(box.querySelector('.nicoPlayer')){
   dmSwitch.appendChild(d.createElement('i'));
  }else dmSwitch.textContent=zh?'弹':'DM';
  dmSwitch.title=zh?'显示或隐藏弹幕':'Toggle danmu';
  dmSwitch.setAttribute('aria-label',dmSwitch.title);
  controls.insertBefore(dmSwitch,controls.querySelector('.vlShadow'));
  dmSwitch.onclick=function(){
   mode.value=mode.value==='fixed'||mode.value==='scroll'?'off':previous;
   activate();
  };
 }
 function sync(){
  var active=mode.value==='fixed'||mode.value==='scroll';
  if(active)previous=mode.value;
  if(d.getElementById('ncSelect'))d.getElementById('ncSelect').value=mode.value;
  if(dmSwitch)dmSwitch.setAttribute('aria-pressed',active?'true':'false');
 }
 var requested=false,status=d.getElementById('dmStatus'),listBtn=d.getElementById('dmListToggle');
 function activate(){
  sync();
  if(dm){dm.change();return;}
  if(requested||mode.value==='off')return;
  requested=true;status.textContent=zh?'加载中…':'Loading…';
  if(!data.cid){
   resolvePart(function(){
    requested=false;status.textContent='';
    if(data.cid){activate();return;}
    if(mode.value!=='off'){
     mode.value='off';sync();status.textContent=zh?'分集不可用，请重试':'Part unavailable · Try again';
    }
   });
   return;
  }
  var script=d.createElement('script');
  script.onload=function(){
   if(switched)return;
   dm=window.BiliDanmu(video,data,start,sync);dm.change();
  };
  script.onerror=function(){requested=false;mode.value='off';sync();status.textContent=zh?'请重试':'Try again';};
  script.src='js/danmu.js?v=37';d.body.appendChild(script);
 }
 var select=d.getElementById('ncSelect');
 if(select){
  select.onchange=function(){mode.value=select.value;activate();};
  d.getElementById('ncOpen').onclick=function(){listBtn.click();};
  d.getElementById('ncComments').onclick=function(){
   if(listBtn.getAttribute('aria-expanded')!=='true')listBtn.click();
   else d.getElementById('dmNow').click();
  };
  d.getElementById('ncNg').onclick=function(){var ng=box.querySelector('button.ng');if(ng)ng.click();};
 }
 mode.onchange=activate;
 activate();
 listBtn.onclick=function(){
  if(mode.value==='off'){mode.value='list';activate();}
  else if(dm)dm.toggle();
 };
}());
