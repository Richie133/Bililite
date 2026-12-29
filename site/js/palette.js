// When server image processing is unavailable, try the small public avatar.
// The browser enforces CORS. No image data leaves this page.
(function(){
 'use strict';
 var box=document.querySelector('.channel'),img=document.querySelector('.profilePhoto img');
 if(!img||!box)return;
 var backup=img.parentNode.getAttribute('data-backup'),src=img.getAttribute('src');
 if(backup&&src!==backup){
  img.onerror=function(){img.onerror=null;img.src=backup;};
  if(img.complete&&!img.naturalWidth){img.onerror();return;}
 }
 if(box.getAttribute('data-sample')!=='1'||!box.style.setProperty||!/^https:\/\/i[0-9]{1,2}\.hdslb\.com\/bfs\/face\//.test(src))return;
 var photo=new Image();
 if(!('crossOrigin' in photo))return;
 photo.crossOrigin='anonymous';
 photo.onload=function(){
  var c=document.createElement('canvas'),ctx,p,i,bins=[],h=0,weight=0,saturation=0;
  c.width=c.height=32;
  try{ctx=c.getContext('2d');ctx.drawImage(photo,0,0,32,32);p=ctx.getImageData(0,0,32,32).data;}catch(e){return;}
  for(i=0;i<24;i++)bins[i]=0;
  for(i=0;i<p.length;i+=4){
   var r=p[i],g=p[i+1],b=p[i+2],hi=Math.max(r,g,b),lo=Math.min(r,g,b),d=hi-lo;
   if(d<18||hi<48||lo>225)continue;
   var f=hi===r?(g-b)/d:(hi===g?2+(b-r)/d:4+(r-g)/d),k=Math.round((f+6)*4)%24,w=Math.pow(d/255,1.6);
   bins[k]+=w;bins[(k+23)%24]+=.34*w;bins[(k+1)%24]+=.34*w;
   weight+=w;saturation+=d*w;
  }
  for(i=1;i<24;i++)if(bins[i]>bins[h])h=i;
  box.style.setProperty('--h',String(weight<1.4?215:h*15));
  box.style.setProperty('--s',(weight<1.4?12:Math.round(Math.min(85,Math.max(35,30+.32*saturation/weight))))+'%');
 };
 photo.src=src;
}());
