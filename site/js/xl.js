// ES3 focus navigation. Plain links and forms still work with scripts disabled.
(function(){
 var nodes=document.getElementsByTagName('*'), links=[],i,initial=null;
 for(i=0;i<nodes.length;i++){
  var el=nodes[i];
  if(/^(A|INPUT|BUTTON|VIDEO|IFRAME)$/i.test(el.nodeName))links.push(el);
  if(!initial && /xl-view-default-videolist|xlPlay/.test(el.className))initial=el;
 }
 if(initial && !location.hash)initial.focus();
 document.onkeydown=function(ev){
  var e=ev||window.event,k=e.keyCode,src=e.target||e.srcElement;
  if(k<37||k>40||e.ctrlKey||e.altKey||e.metaKey||src.nodeName=='VIDEO'||(src.nodeName=='INPUT'&&k!=40&&k!=38))return;
  if(!src.getBoundingClientRect)return;
  var box=src.getBoundingClientRect(),best=Infinity,chosen=null;
  for(i=0;i<links.length;i++){
   var r=links[i].getBoundingClientRect(),x=r.left+r.right-box.left-box.right,y=r.top+r.bottom-box.top-box.bottom;
   var along=k==37?-x:k==38?-y:k==39?x:y,across=(k==37||k==39)?y:x;
   if(along<=2||!links[i].offsetWidth)continue;
   var d=along*along+across*across*3;
   if(d<best){chosen=links[i];best=d;}
  }
  if(chosen){chosen.focus();if(e.preventDefault)e.preventDefault();return false;}
 };
 var video=document.getElementById('xlMovie');
 if(video)video.onerror=function(){
  var a=document.createElement('a');a.href=video.src;a.appendChild(document.createTextNode('Open MP4'));a.className='fail';
  video.parentNode.replaceChild(a,video);
 };
}());
