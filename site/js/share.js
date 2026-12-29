// Generate a WeChat-compatible public link QR only on demand.
(function(){
 'use strict';
 var d=document,zh=d.documentElement.lang==='zh-CN';
 function by(id){return d.getElementById(id);}
 var btn=by('wechat'),panel=by('wxPanel'),more=by('moreApps'),phone=by('wxPhone');
 var status=by('shareStatus'),link=by('videoURL').value,loading=false;
 function fallback(){status.textContent=zh?'请复制上方链接，在应用中粘贴。':'Copy the link above and paste it into your app.';}
 function share(){
  status.textContent='';
  try{
   navigator.share({title:by('watching').textContent,url:link}).then(function(){},function(err){
    if(!err||err.name!=='AbortError')fallback();
   });
  }catch(e){fallback();}
 }
 if(typeof navigator.share==='function'){
  more.className='';more.onclick=phone.onclick=share;
  phone.textContent=zh?'打开分享菜单，选择微信':'Open share menu and choose WeChat';
 }else{phone.className='hidden';}
 function render(){
  try{
   var qr=window.qrcode(0,'M'),img=d.createElement('img');
   qr.addData(link);qr.make();
   img.alt=zh?'微信分享二维码':'Scan video link with WeChat';
   img.src=qr.createDataURL(4,16);
   by('wxCode').appendChild(img);
  }catch(e){fallback();}
 }
 btn.onclick=function(){
  var show=panel.className==='hidden';
  btn.setAttribute('aria-expanded',show?'true':'false');panel.className=show?'':'hidden';
  if(!show||loading||by('wxCode').firstChild)return;
  if(window.qrcode){render();return;}
  var script=d.createElement('script');loading=true;
  script.onload=function(){loading=false;render();};
  script.onerror=function(){loading=false;fallback();};
  script.src='js/qrcode.js';d.body.appendChild(script);
 };
}());
