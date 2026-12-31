// ES5 only. Navigation, search and browsing are ordinary server-rendered links.
(function(){
'use strict';
var d=document,zh=d.documentElement.lang==='zh-CN',by=function(id){return d.getElementById(id);},memory={};
function preference(key,value){
 document.cookie=key+'='+value+'; path=/; max-age=31536000; SameSite=Lax'+(location.protocol==='https:'?'; Secure':'');
}
if(by('cpu'))by('cpu').onclick=function(){
 preference('blcpu',this.getAttribute('aria-pressed')==='true'?'0':'1');
 location.reload();
};
if(by('theme'))by('theme').onclick=function(){
 var dark=d.documentElement.className!=='dark';
 d.documentElement.className=dark?'dark':'';
 preference('bldark',dark?'1':'0');
};
if(by('dismiss'))by('dismiss').onclick=function(){preference('blny27','hide');by('newyear').style.display='none';};
if(by('resetBanner'))by('resetBanner').onclick=function(e){e.preventDefault();preference('blny27','show');location.href='index.php';};
function get(k,def){
 var v=memory[k];
 try{if(!v)v=JSON.parse(localStorage.getItem('bl2.'+k));}catch(err){}
 if(!v||typeof v!=='object'||Array.isArray(v)!==Array.isArray(def))return def;
 if(Array.isArray(v))return v.filter(function(x){
  if(k==='order')return typeof x==='string';
  return x&&typeof x==='object'&&typeof x.id==='string'&&/^(BV[a-zA-Z0-9]{10}|av[1-9][0-9]{0,17})$/.test(x.id);
 });
 return v;
}
function put(k,v){memory[k]=v;try{localStorage.setItem('bl2.'+k,JSON.stringify(v));}catch(err){if(!by('storageWarning')){var el=d.createElement('p');el.id='storageWarning';el.innerText='Browser storage unavailable. Changes may be temporary.';d.body.insertBefore(el,d.body.firstChild);}}}
function each(sel,cb){var a=d.querySelectorAll(sel);for(var i=0;i<a.length;i++)cb(a[i],i);}
function on(sel,fn){each(sel,function(x){x.onclick=function(e){(e||window.event).preventDefault();fn(x);};});}
function attr(n,k){return n.getAttribute('data-'+k);}
function txt(n,s){n.textContent=String(s);return n;}
function tag(t,s){var el=d.createElement(t);if(s!=null)txt(el,s);return el;}
function add(parent,t,s){var el=tag(t,s);parent.appendChild(el);return el;}
function lookup(url,cb){
 var req=new XMLHttpRequest(),done=false,deadline;
 function finish(){if(done)return;done=true;clearTimeout(deadline);var data=null;try{if(req.status===200)data=JSON.parse(req.responseText);}catch(e){}cb(data);}
 try{req.open('GET','data.php?'+url,true);req.setRequestHeader('X-Requested-With','XMLHttpRequest');}catch(ignore){finish();return;}
 req.onreadystatechange=function(){if(req.readyState===4)finish();};
 req.onerror=finish;try{req.send(null);}catch(ignore){finish();return;}
 deadline=setTimeout(function(){if(!done){req.abort();finish();}},url.indexOf('kind=danmu')===0?16500:(url.indexOf('kind=media')===0?14500:12000));
}
window.blLookup=lookup;
// A public iframe does not use preferences, history, ratings or the library.
if(by('embedPlayer'))return;
on('[data-pref]',function(x){var k=attr(x,'pref');if(k==='blplain'||k==='blcn'){preference(k,(k==='blcn'?zh:d.cookie.indexOf(k+'=1')!==-1)?'0':'1');location.reload();}});
on('[data-show]',function(x){var y=by(attr(x,'show'));y.className=y.className.indexOf('hidden')<0?y.className+' hidden':y.className.replace('hidden','');});
on('[data-more]',function(x){var y=by(attr(x,'more'));y.className=y.className?'':'all';});
on('[data-tab]',function(x){each('[data-tab]',function(y){y.className=y===x?'chosen':'';by(attr(y,'tab')).className=y===x?'':'hidden';});});
on('[data-copy]',function(x){var i=by(attr(x,'copy'));i.focus();i.select();function copied(){txt(x,zh?'已复制':'Copied');}
 function manual(){i.focus();i.select();txt(x,zh?'手动复制':'Copy manually');}
 if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(i.value).then(copied,manual);return;}
 try{if(d.execCommand('copy'))copied();else manual();}catch(e){manual();}});
each('input[readonly]',function(x){x.onclick=function(){x.select();};});
var rates=get('rates',{});
function paint(){
 each('[data-stars]',function(s){
 var n=rates[attr(s,'stars')]||0,a=s.getElementsByTagName('img');
 if(!a.length){
  if(n)txt(s,'★★★★★'.slice(0,n)+'☆☆☆☆☆'.slice(n));
  return;
 }
 if(n||s.getElementsByTagName('button').length){
  for(var i=0;i<a.length;i++)a[i].src='img/'+(i<n?'full':'no')+'_star.png';
 }
 if(s.getElementsByTagName('button').length)txt(by('rating'),n?n+(zh?'/5 本机评分':'/5 on this browser'):(zh?'我的评分':'Your rating'));
 });
}
// Use BitView's three-star cutoff. Keep the exact previous star value until a vote changes.
if(by('watch-like')){
 var voteId=JSON.parse(attr(by('watching'),'item')).id;
 var displayVote=function(){
  var n=Number(rates[voteId])||0,like=n>=3,dislike=n===1||n===2;
  by('watch-like').setAttribute('aria-pressed',String(like));
  by('watch-unlike').setAttribute('aria-pressed',String(dislike));
  by('myVote').className=like?'likes':dislike?'dislikes':'';
  txt(by('myVote'),like?(zh?'本机已喜欢':'Liked on this browser'):dislike?(zh?'本机不喜欢':'Disliked on this browser'):'');
 };
 on('#watch-like, #watch-unlike',function(x){
  rates=get('rates',{});
  if(x.getAttribute('aria-pressed')==='true')delete rates[voteId];
  else rates[voteId]=x.id==='watch-like'?5:1;
  put('rates',rates);displayVote();paint();
 });
 if(window.addEventListener)window.addEventListener('storage',function(e){
  if(e.key==='bl2.rates'||e.key===null){delete memory.rates;rates=get('rates',{});displayVote();}
 },false);
 displayVote();
}
on('[data-panel]',function(btn){
 var target=by(attr(btn,'panel')),open=btn.getAttribute('aria-expanded')!=='true';
 target.className=open?'':'hidden';btn.setAttribute('aria-expanded',String(open));
 if(btn.id==='moreDescription')by('watch-description').className=open?'descriptionOpen':'';
});
if(by('homeViews')){
 var recommended=by('homepage-content-block-h_recommended').querySelector('.homepage-sub-block-contents');
 var showList=function(list){
  recommended.className='homepage-sub-block-contents'+(list?' list10':'');
  by('listView').setAttribute('aria-pressed',String(list));by('gridView').setAttribute('aria-pressed',String(!list));
 };
 on('#homeViews button',function(b){var list=b.id==='listView';showList(list);put('home2010',{list:list});});
 showList(get('home2010',{}).list===true);
}
if(by('moreDescription'))by('moreDescription').parentNode.onclick=function(e){
 var el=(e||window.event).target;
 if(el.tagName!=='A'&&el.tagName!=='BUTTON')by('moreDescription').click();
};
paint();on('.rate',function(b){var id=attr(b.parentNode,'stars'),n=+attr(b,'n');rates[id]=rates[id]===n?0:n;put('rates',rates);paint();});
function index(k,a,v){var key=k==='subs'?'mid':'id';for(var i=0;i<a.length;i++)if(a[i][key]===v[key])return i;return -1;}
var opts=by('discovery')?JSON.parse(attr(by('discovery'),'config')).options:{};
if(by('watching')&&opts.pause!=='1'){
 var record=JSON.parse(attr(by('watching'),'item')),historyItems=get('history',[]),existing=index('history',historyItems,record);
 if(existing>=0)historyItems.splice(existing,1);
 historyItems.unshift(record);put('history',historyItems.slice(0,60));
}
each('[data-store]',function(x){
 var k=attr(x,'store'),v=JSON.parse(attr(x,'item')),labels=zh?{subs:['订阅','已订阅'],favorites:['收藏','已收藏'],later:['稍后再看','已加入']}:{subs:['Subscribe','Subscribed'],favorites:['Favorite','Favorited'],later:['Watch Later','Queued']},orig=x.innerHTML;
 function update(){var saved=index(k,get(k,[]),v)>=0;x.setAttribute('aria-pressed',String(saved));if(saved)txt(x,labels[k][1]);else x.innerHTML=orig;}
 update();x.onclick=function(){var a=get(k,[]),i=index(k,a,v);if(i<0)a.unshift(v);else a.splice(i,1);put(k,a);update();};
});
function safeImage(u){return typeof u==='string'&&(/^(covers\/BV[a-zA-Z0-9]{10}\.jpg)$/.test(u)||/^https:\/\/i\d{1,2}\.hdslb\.com\/bfs\/[a-zA-Z0-9_.\/-]+@320w_180h_1c\.jpg$/.test(u));}
function library(){
 var box=by('library'),k=attr(box,'list'),a=get(k,[]);box.innerHTML='';
 if(!a.length)txt(box,'Nothing saved here yet. Open a video to get started.');
 a.forEach(function(v,i){
 var row=add(box,'div'),l=add(row,'a');row.className='savedrow';
 l.href=k==='subs'?'?view=channel&mid='+encodeURIComponent(v.mid)+'&name='+encodeURIComponent(v.author)+'&v='+encodeURIComponent(v.id):'?view=watch&v='+encodeURIComponent(v.id);
 if(safeImage(v.pic)&&attr(box,'plain')!=='1')add(l,'img').src=v.pic;
 add(l,'b',k==='subs'?v.author:v.title);add(row,'small',k==='subs'?'Channel':v.author);
 var btn=add(row,'button','Remove');btn.onclick=function(){a.splice(i,1);put(k,a);library();};
 });
}
if(by('library'))library();
on('#clearHistory',function(){if(window.confirm('Clear history on this browser?')){put('history',[]);if(window.blForget)window.blForget();library();}});
if(by('modules')){
 var m=by('modules'),order=get('order',[]),hidden=get('hidden',{});
 order.forEach(function(k){if(by(k)&&by(k).parentNode===m)m.appendChild(by(k));});
 each('.module',function(n){var l=add(by('options'),'label'),c=add(l,'input');c.type='checkbox';c.checked=!hidden[n.id];l.appendChild(d.createTextNode(n.querySelector('a span').textContent+'  '));n.style.display=c.checked?'':'none';c.onchange=function(){hidden[n.id]=!c.checked;n.style.display=c.checked?'':'none';put('hidden',hidden);};});
 on('[data-move]',function(b){var x=b.parentNode.parentNode.parentNode,up=attr(b,'move')==='up',y=up?x.previousElementSibling:x.nextElementSibling;if(y)m.insertBefore(up?x:y,up?y:x);var a=[];each('.module',function(n){a.push(n.id);});put('order',a);});
}
on('#trending',function(b){txt(b,'Loading…');lookup('kind=hot',function(a){if(!a||!a.length){txt(b,'Try again');return;}var box=by('hot');box.innerHTML='';a.forEach(function(s){add(box,'a',s).href='?view=videos&q='+encodeURIComponent(s);add(box,'br');});b.style.display='none';});});
if(opts.noRelated!=='1'&&by('related')&&!/(^| )low( |$)/.test(d.body.className))lookup('kind=related&v='+attr(by('related'),'id'),function(a){
 if(!a||!a.length)return;
 window.blRelated=a;if(window.blLearn)window.blLearn();
 var parent=by('related');parent.innerHTML='';
 a.forEach(function(v){var wrap=add(parent,'div'),row=add(wrap,'a');wrap.className='qlRelated';wrap.setAttribute('data-queue',JSON.stringify(v));row.href='?view=watch&v='+encodeURIComponent(v.id);if(safeImage(v.pic))add(row,'img').src=v.pic;add(row,'b',v.title);
 if(by('watch-panel')){
  add(row,'small',v.author);
  if(v.pic&&v.duration)add(row,'span',v.duration).className='video-time';
 }
 if(v.views)add(row,'small',v.views+' views');});if(window.blQueueBind)window.blQueueBind(parent);
});
var page=1;
on('#loadReplies',function(b){
 b.disabled=true;txt(b,'Loading…');
 lookup('kind=comments&aid='+encodeURIComponent(attr(b,'aid'))+'&page='+page,function(r){
 b.disabled=false;
 if(!r||!r.rows||!r.rows.length){txt(b,'No comments available · Retry');return;}
 r.rows.forEach(function(v){var p=add(by('replies'),'p');if(v.avatar){var av=add(p,'img');av.className='replyAvatar';av.src=v.avatar;}add(p,'b',v.user);add(p,'span',' · '+v.likes+' likes');add(p,'br');if(window.blTimes)window.blTimes(p,v.text);else p.appendChild(d.createTextNode(v.text));
 if(v.image){add(p,'br');var link=add(p,'a','View image');link.href=v.image;link.target='_blank';link.rel='noopener noreferrer';}});
 page++;if(!r.more)b.style.display='none';txt(b,'More comments');
 });
});
}());
