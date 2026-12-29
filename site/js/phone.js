// Phone handoff is optional. Old browsers can always read the printed link.
(function(){
 try{
  var code=qrcode(0,'M'),img=document.createElement('img');
  code.addData(document.getElementById('publicVideo').href);
  code.make();img.alt='Scan to open this video';img.src=code.createDataURL(5,20);
  document.getElementById('qr').appendChild(img);
 }catch(ignore){}
}());
