// Optional public subtitle reader. Rendering uses text nodes exclusively.
(function(){
 'use strict';
 var d=document,bar=d.getElementById('captionTools'),screen=d.getElementById('screen');
 if(!bar||!screen||!window.blLookup)return;
 var status=d.getElementById('ccStatus'),show=d.getElementById('ccShow'),open=d.getElementById('ccRead'),list=d.getElementById('ccList'),
  video=screen.getElementsByTagName('video')[0],layer=d.createElement('div'),text=d.createElement('span'),cues=[],active=false,busy=false;
 if(!video){bar.style.display='none';return;}
 layer.className='ccLayer';layer.appendChild(text);(screen.querySelector('.vlPlayer')||screen).appendChild(layer);
 function update(){
  var now=video.currentTime,lo=0,hi=cues.length;
  while(lo<hi){var i=(lo+hi)>>1;if(cues[i][0]<=now)lo=i+1;else hi=i;}
  var cue=cues[lo-1];text.textContent=active&&cue&&cue[1]>now?cue[2]:'';
 }
 function load(done){
  if(cues.length){done();return;}
  if(busy)return;
  busy=true;status.textContent='Loading…';
  window.blLookup('kind=captions&v='+bar.getAttribute('data-id')+'&cid='+bar.getAttribute('data-cid'),function(res){
   busy=false;
   if(!res||!res.rows||!res.rows.length){status.textContent='No public captions available.';return;}
   status.textContent=res.label;cues=res.rows;
   video.addEventListener('timeupdate',update,false);done();
  });
 }
 function toggle(){active=!active;show.setAttribute('aria-pressed',active?'true':'false');update();}
 show.onclick=function(){load(toggle);};
 function row(cue){
  var b=d.createElement('button'),sec=Math.floor(cue[0]);b.type='button';
  b.textContent=Math.floor(sec/60)+':'+('0'+sec%60).slice(-2)+'  '+cue[2];
  b.onclick=function(){if(video.readyState)video.currentTime=cue[0];else if(window.blSeek)window.blSeek(cue[0]);};
  list.appendChild(b);
 }
 open.onclick=function(){load(function(){
  if(list.className!=='hidden'){list.className='hidden';return;}
  list.className='';list.textContent='';
  var index=0;
  function next(){
   var end=Math.min(index+75,cues.length);
   while(index<end)row(cues[index++]);
   if(index<cues.length){
    var more=d.createElement('button');more.textContent='More lines';
    more.onclick=function(){list.removeChild(more);next();};list.appendChild(more);
   }
  }
  next();
 });};
 if(bar.getAttribute('data-auto')==='1')load(toggle);
}());
