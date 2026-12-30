// ES3. Video and retry links work even if this script cannot run.
(function () {
 var v=document.getElementById('basicVideo'),s=document.getElementById('basicStatus'),timer;
 if(!v||!s)return;
 function note(msg){
  while(s.firstChild)s.removeChild(s.firstChild);
  if(msg)s.appendChild(document.createTextNode(msg));
 }
 function failed(){
  clearTimeout(timer);
  note(' Playback failed. Try Open media file or use the PC companion for WebM.');
 }
 function wait(){
  clearTimeout(timer);
  timer=setTimeout(function(){if(!v.readyState)failed();},18000);
 }
 v.onerror=failed;
 v.onloadstart=wait;
 v.onloadeddata=function(){clearTimeout(timer);note('');};
 v.onplaying=v.onloadeddata;
 if(v.error)failed();
 else if(v.autoplay)wait();
}());
