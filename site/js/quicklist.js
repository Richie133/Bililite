// BitView QuickList adapted for BiliLite. Keep a local queue separate from Watch Later.
(function(){
 'use strict';
 var d=document,key='bl2.quicklist',zh=d.documentElement.lang==='zh-CN',memory=null,limit=100,
 folded=false,manager=d.getElementById('qlManager'),panel=d.getElementById('qlWatch'),watch=d.getElementById('watching'),
 current=watch?JSON.parse(watch.getAttribute('data-item')).id:'',plain=/(^| )plain( |$)/.test(d.body.className),
 active=/(?:^|[?&])queue=1(?:&|$)/.test(location.search),idRE=/^(BV[a-zA-Z0-9]{10}|av[1-9][0-9]{0,17})$/;
 function t(en,cn){return zh?cn:en;}
 function each(sel,fn){var set=d.querySelectorAll(sel),i;for(i=0;i<set.length;i++)fn(set[i],i);}
 function node(parent,kind,label,cls){
  var el=d.createElement(kind);if(label)el.appendChild(d.createTextNode(label));if(cls)el.className=cls;
  parent.appendChild(el);return el;
 }
 function button(parent,label,fn){var b=node(parent,'button',label);b.type='button';b.onclick=fn;return b;}
 function text(el,label){while(el.firstChild)el.removeChild(el.firstChild);if(label)el.appendChild(d.createTextNode(label));}
 function ok(v){return v&&typeof v.id==='string'&&idRE.test(v.id)&&typeof v.title==='string';}
 function safe(u){return typeof u==='string'&&(/^(covers\/BV[a-zA-Z0-9]{10}\.jpg)$/.test(u)||/^https:\/\/i\d{1,2}\.hdslb\.com\/bfs\/[a-zA-Z0-9_.\/-]+@320w_180h_1c\.jpg$/.test(u));}
 function read(){
  try{
   var a=memory||JSON.parse(localStorage.getItem(key)||'[]');
   if(Array.isArray(a))return a.slice(0,limit).filter(ok);
  }catch(ignore){}
  return [];
 }
 function save(a){
  try{localStorage.setItem(key,JSON.stringify(a));memory=null;}catch(ignore){memory=a;alert(t('Storage is unavailable. This queue lasts only on this page.','无法保存队列，仅在当前页面有效。'));}
  refresh();
 }
 function at(a,id){for(var i=0;i<a.length;i++)if(a[i].id===id)return i;return -1;}
 function play(v){return 'index.php?view=watch&v='+v.id+'&queue=1'+(v.part>1?'&p='+parseInt(v.part,10):'');}
 function toggle(v){
  var a=read(),i=at(a,v.id);
  if(i>=0)a.splice(i,1);
  else if(a.length>=limit){alert('QuickList (100/100)');return;}
  else a.push(v);
  save(a);
 }
 function control(parent,v,kind){
  if(!ok(v))return;
  var btn=button(parent,'+',function(){toggle(v);});
  btn.className='qlButton '+kind;btn.setAttribute('data-ql',v.id);
  if(kind==='qlThumb'){
   var note=node(parent,'a',t('Added to queue','已加入队列'),'qlNote');
   note.href='?view=quicklist';note.style.display='none';
   btn.onclick=function(){toggle(v);if(at(read(),v.id)>=0){note.style.display='block';setTimeout(function(){note.style.display='none';},1600);}else note.style.display='none';};
  }
 }
 function attach(root){
  var list=root.querySelectorAll('[data-queue]'),i;
  for(i=0;i<list.length;i++){
   var box=list[i];if(box.getAttribute('data-bound'))continue;
   box.setAttribute('data-bound','1');
   control(box,JSON.parse(box.getAttribute('data-queue')),box.className==='qlInline'?'qlFull':'qlThumb');
  }
 }
 function draw(box,a,mini){
  text(box,'');if(!a.length&&!mini){node(box,'p',t('Your QuickList is empty.','队列为空。'));node(box,'a',t('Browse videos','浏览视频')).href='?view=videos';return;}
  if(mini){
   var header=node(box,'div',null,'qlHead');
   control(header,JSON.parse(watch.getAttribute('data-item')),'qlFull');
   node(header,'a','QuickList ('+a.length+')').href='?view=quicklist';
   if(!a.length)return;
   var fold=button(header,folded?'▸':'▾',function(){folded=!folded;refresh();});
   fold.setAttribute('aria-expanded',folded?'false':'true');
   fold.title=t('Show or hide queue','展开或收起队列');
   if(folded)return;
  }
  var bar=node(box,'div',null,'qlBar'),pos=at(a,current),checks=[];
  bar.id=mini?'watch-next-list-actions':'vm-video-actions-inner';
  function selected(){return a.filter(function(v,i){return checks[i].checked;});}
  if(!mini){
   var all=node(bar,'input');all.type='checkbox';all.title=t('Select all','全选');all.onclick=function(){for(var j=0;j<checks.length;j++)checks[j].checked=all.checked;};
   button(bar,t('Add to Favorites','加入收藏'),function(){
    var selectedRows=selected(),fav;
    if(!selectedRows.length){text(status,t('Select videos first.','请先选择视频。'));return;}
    try{
     fav=JSON.parse(localStorage.getItem('bl2.favorites')||'[]').filter(ok);
     selectedRows.forEach(function(v){if(at(fav,v.id)<0)fav.unshift(v);});
     localStorage.setItem('bl2.favorites',JSON.stringify(fav));text(status,t('Saved to Favorites.','已加入收藏。'));
    }catch(ignore){text(status,t('Could not save favorites.','保存失败。'));}
   });
   button(bar,t('Remove selected','删除选中项'),function(){save(a.filter(function(v,i){return !checks[i].checked;}));});
   button(bar,t('Sort by title','按标题排序'),function(){a.sort(function(x,y){return x.title.localeCompare(y.title);});save(a);});
  }
  if(mini&&pos>0)node(bar,'a',t('Previous','上一个')).href=play(a[pos-1]);
  node(bar,'a',t('Play all','全部播放'),'qlPlay').href=play(a[0]);
  if(mini&&pos>=0&&pos+1<a.length)node(bar,'a',t('Next','下一个')).href=play(a[pos+1]);
  button(bar,t('Clear queue','清空队列'),function(){if(confirm(t('Clear QuickList?','清空队列？')))save([]);});
  var status=node(box,'div');status.setAttribute('role','status');
  var rows=node(box,'div',null,'qlRows');if(mini)rows.id='watch-passive-QL-body';
  a.forEach(function(v,i){
   var row=node(rows,'div',null,'qlRow'+(current===v.id?' qlCurrent':''));
   if(!mini){var c=node(row,'input');c.type='checkbox';c.setAttribute('aria-label',v.title);checks.push(c);}
   var tools=node(row,'span',null,'qlTools');
   function move(dir){a.splice(i,1);a.splice(i+dir,0,v);save(a);}
   if(!mini){
    button(tools,'▲',function(){move(-1);}).disabled=i===0;
    button(tools,'▼',function(){move(1);}).disabled=i===a.length-1;
   }
   button(tools,'×',function(){a.splice(i,1);save(a);}).title=t('Remove','移除');
   var l=node(row,'a');l.href=play(v);
   if(!plain&&safe(v.pic)){var img=node(l,'img');img.src=v.pic;img.alt='';img.setAttribute('loading','lazy');}
   node(l,'b',(i+1)+'. '+v.title);node(row,'small',v.author||'');
  });
 }
 function refresh(){
  var a=read();
  if(manager)draw(manager,a,false);
  if(panel)draw(panel,a,true);
  each('.qlCount',function(el){text(el,'('+a.length+')');});
  each('[data-ql]',function(b){
   var yes=at(a,b.getAttribute('data-ql'))>=0;
   b.title=yes?t('Remove from QuickList','从队列中移除'):t('Add to QuickList','加入队列');
   b.setAttribute('aria-pressed',yes?'true':'false');
   text(b,(yes?'✓':'+')+(b.className.indexOf('qlFull')>=0?' QuickList':''));
  });
 }
 window.blQueueBind=function(root){attach(root);refresh();};
 window.blQueueBind(d);
 if(window.addEventListener){
  window.addEventListener('storage',function(ev){if(!ev.key||ev.key===key)refresh();},false);
  window.addEventListener('pageshow',function(ev){if(ev.persisted)refresh();},false);
 }
 if(active&&watch&&d.addEventListener){
  d.addEventListener('ended',function(ev){
   if(ev.target.nodeName!=='VIDEO'||!d.getElementById('screen'))return;
   var a=read(),i=at(a,current);if(i>=0&&i+1<a.length)location.href=play(a[i+1]);
  },true);
 }
}());
