(function(){
 var qr=document.getElementById('pairQR'),waiting=false;
 if(qr&&window.qrcode){
  var code=qrcode(0,'M'),img=document.createElement('img');
  code.addData(qr.getAttribute('data-url'));code.make();img.alt='Open BiliLite sign-in on your phone';img.src=code.createDataURL(4,18);qr.appendChild(img);
 }
 var form=document.getElementById('desktopAuth');
 if(form&&window.addEventListener){
  form.onsubmit=function(){waiting=true;};
  window.addEventListener('focus',function(){
   if(!waiting)return;
   var xhr=new XMLHttpRequest();
   xhr.open('GET','auth.php?connected=1',true);
   xhr.setRequestHeader('X-Requested-With','XMLHttpRequest');
   xhr.onreadystatechange=function(){if(xhr.readyState===4&&xhr.status===200&&xhr.responseText==='1')location.replace('index.php?view=library');};
   xhr.send(null);
  },false);
 }
}());
