(function(){
 var items=[],nodes=document.getElementsByTagName('*'),i;
 for(i=0;i<nodes.length;i++)if(/^(BUTTON|SELECT|A)$/.test(nodes[i].nodeName)&&nodes[i].offsetWidth)items.push(nodes[i]);
 var home=document.getElementById('tvHome'),select=document.getElementById('runtime');
 function first(){
  if(location.hash==='#players'&&select)select.focus();
  else if(location.hash==='#xlSetting')document.getElementById('xlSetting').getElementsByTagName('button')[0].focus();
  else if(home)home.focus();
 }
 setTimeout(first,40);
 document.onkeydown=function(event){
  var e=event||window.event,k=e.keyCode,el=e.target||e.srcElement;
  if((k===461||k===10009||k===27)&&home){location.href=home.href;return false;}
  if(k<37||k>40)return;
  if(el.nodeName==='SELECT'&&(k===37||k===39)){
   el.selectedIndex=Math.max(0,Math.min(el.options.length-1,el.selectedIndex+(k===37?-1:1)));
  }else{
   for(var n=0;n<items.length&&items[n]!==el;n++){}
   var to=n+(k===37||k===38?-1:1);
   if(items[to])items[to].focus();
  }
  if(e.preventDefault)e.preventDefault();return false;
 };
}());
