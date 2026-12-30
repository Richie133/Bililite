// Fetch the public sprite index once, on first hover. Low CPU and text mode skip it.
(function(){
 'use strict';
 var screen=document.getElementById('screen');
 if(!screen||!screen.getAttribute('data-video')||!window.blLookup)return;
 var data=JSON.parse(screen.getAttribute('data-video')),root=screen.querySelector('.vlPlayer'),
  bar=screen.querySelector('.vlProgressAll,.vlProgressBar'),video=screen.querySelector('video');
 if(!data.cid||!root||!bar||!video)return;
 var tip=document.createElement('div'),requested=false,shots=null,hover=false,frac=0;
 tip.className='seekShot';root.appendChild(tip);
 function draw(){
  if(!hover||!shots)return;
  var time=(video.duration||data.duration)*frac,lo=0,hi=shots.times.length;
  while(lo<hi){var mid=(lo+hi)>>1;if(shots.times[mid]<=time)lo=mid+1;else hi=mid;}
  var i=Math.max(0,lo-1),x=shots.x,y=shots.y,url=shots.images[Math.floor(i/(x*y))];
  if(!url){tip.style.visibility='hidden';return;}
  tip.style.backgroundImage='url("'+url+'")';
  tip.style.backgroundSize=(x*128)+'px '+(y*72)+'px';
  tip.style.backgroundPosition=(-128*(i%x))+'px '+(-72*(Math.floor(i/x)%y))+'px';
  var pos=bar.getBoundingClientRect().left-root.getBoundingClientRect().left+frac*bar.offsetWidth;
  tip.style.left=Math.max(0,Math.min(root.offsetWidth-132,pos-66))+'px';
  tip.style.visibility='visible';
 }
 bar.addEventListener('mousemove',function(e){
  hover=true;frac=Math.max(0,Math.min(1,(e.clientX-bar.getBoundingClientRect().left)/bar.offsetWidth));
  if(!requested){
   requested=true;
   window.blLookup('kind=shots&v='+encodeURIComponent(data.id)+'&cid='+encodeURIComponent(data.cid),function(res){
    if(res&&res.images&&res.images.length){shots=res;draw();}
   });
  }
  draw();
 },false);
 bar.addEventListener('mouseleave',function(){hover=false;tip.style.visibility='hidden';},false);
}());
