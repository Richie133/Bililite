// ES3 focus navigation. Plain links and forms still work with scripts disabled.
(function(){
 var nodes=document.getElementsByTagName('*'), links=[],i,initial=null;
 for(i=0;i<nodes.length;i++){
  var el=nodes[i];
  if(/^(A|INPUT|BUTTON|VIDEO|IFRAME|SELECT)$/i.test(el.nodeName))links.push(el);
  if(!initial && /xl-view-default-videolist|xlPlay/.test(el.className))initial=el;
 }
 // Do not reserve an empty image column in text mode or on a blocked CDN.
 function hideCover(){this.style.display='none';this.parentNode.className+=' noCover';}
 var cards=document.getElementsByTagName('a');
 for(i=0;i<cards.length;i++){
  if(!/xl-view-default-videolist/.test(cards[i].className))continue;
  var cover=cards[i].getElementsByTagName('img')[0];
  if(!cover){cards[i].className+=' noCover';continue;}
  cover.onerror=hideCover;
  if(cover.complete&&cover.naturalWidth===0)hideCover.call(cover);
 }
 var term=document.getElementById('term');
 document.getElementById('xlFind').onclick=function(){term.focus();term.select();return false;};
 var video=document.getElementById('xlMovie'),back=document.getElementById('xlBack');
 var root=document.querySelector?document.querySelector('.biPlayer'):null;
 if(root)video=root.getElementsByTagName('video')[0];
 var full=document.getElementById('xlFull');
 if(full)full.onclick=function(){
  var target=root||video,fn=target.requestFullscreen||target.webkitRequestFullscreen||target.msRequestFullscreen;
  target.focus();
  if(fn)fn.call(target);else if(video.webkitEnterFullscreen)video.webkitEnterFullscreen();
  else document.body.className=document.body.className==='xlMax'?'':'xlMax';
 };
 if(video){initial=root||video;initial.tabIndex=0;}
 if(back&&!initial)initial=back;
 if(location.hash==='#term'||(!initial&&term.value))term.focus();
 else if(initial&&!location.hash)initial.focus();
 function remote(ev){
  var e=ev||window.event,k=e.keyCode,src=e.target||e.srcElement;
  if(e.ctrlKey||e.altKey||e.metaKey)return;
  function cancel(){if(e.preventDefault)e.preventDefault();e.returnValue=false;return false;}
  if(k===461||k===10009||k===27||k===8){
   if(src.nodeName==='INPUT')return;
   if(document.body.className==='xlMax'){document.body.className='';return cancel();}
   if(document.fullscreenElement||document.webkitFullscreenElement){
    if(document.exitFullscreen)document.exitFullscreen();else if(document.webkitExitFullscreen)document.webkitExitFullscreen();
    return cancel();
   }
   if(back){location.href=back.href;return cancel();}
  }
  if(video&&video.parentNode){
   var onMovie=src===video||src===root||src===document.body;
   if((onMovie&&k===13)||k===415||k===19||k===413||k===179||e.key==='MediaPlayPause'||e.key==='MediaPlay'||e.key==='MediaPause'){
    if(k===19||k===413||e.key==='MediaPause'||(!video.paused&&k!==415&&e.key!=='MediaPlay'))video.pause();
    else if(window.biTV)window.biTV.play();
    else {var promise=video.play();if(promise&&promise.catch)promise.catch(function(){});}
    if(k===413&&video.readyState)video.currentTime=0;
    return cancel();
   }
   if((onMovie&&(k===37||k===39))||k===412||k===417||e.key==='MediaRewind'||e.key==='MediaFastForward'){
    if(video.readyState)video.currentTime=Math.max(0,Math.min(video.duration||0,video.currentTime+((k===37||k===412||e.key==='MediaRewind')?-10:10)));
    return cancel();
   }
   if(onMovie&&(document.fullscreenElement||document.webkitFullscreenElement||document.body.className==='xlMax')&&(k===38||k===40)){
    if(window.biToggle)window.biToggle();
    return cancel();
   }
   if(onMovie&&k===40&&back){back.focus();return cancel();}
   if(onMovie&&k===38){term.focus();return cancel();}
   if(back&&src.parentNode===back.parentNode&&k===38&&src.nodeName!=='SELECT'){(root||video).focus();return cancel();}
  }
  if(k<37||k>40||(src.nodeName==='INPUT'&&k!==40&&k!==38)||(src.nodeName==='SELECT'&&(k===38||k===40)))return;
  if(!src.getBoundingClientRect)return;
  var box=src.getBoundingClientRect(),best=Infinity,chosen=null;
  for(i=0;i<links.length;i++){
   var r=links[i].getBoundingClientRect(),x=r.left+r.right-box.left-box.right,y=r.top+r.bottom-box.top-box.bottom;
   var along=k==37?-x:k==38?-y:k==39?x:y,across=(k==37||k==39)?y:x;
   if(along<=2||!links[i].offsetWidth||links[i].disabled||(root&&root.contains(links[i])))continue;
   var d=along*along+across*across*3;
   if(d<best){chosen=links[i];best=d;}
  }
  if(chosen){chosen.focus();if(e.preventDefault)e.preventDefault();return false;}
 };
 if(document.addEventListener)document.addEventListener('keydown',function(e){if(remote(e)===false)e.stopPropagation();},true);
 else document.onkeydown=remote;
 if(video&&!root)video.onerror=function(){
  var a=document.createElement('a');a.href=video.src;a.appendChild(document.createTextNode('Open MP4'));a.className='fail';
  video.parentNode.replaceChild(a,video);
 };
}());
