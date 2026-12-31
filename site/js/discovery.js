// No sync, tracking requests or third-party scripts. Keep playback separate from page visits.
(function(d,w){
'use strict';
if(!d.addEventListener||!w.JSON)return;
function by(id){return d.getElementById(id);}
function get(key,fallback){try{return JSON.parse(w.localStorage.getItem(key))||fallback;}catch(e){return fallback;}}
function set(key,value){try{w.localStorage.setItem(key,JSON.stringify(value));return true;}catch(e){return false;}}
function add(parent,tag,cls,text){
 var n=d.createElement(tag);if(cls)n.className=cls;
 if(text!=null)n.appendChild(d.createTextNode(String(text)));
 parent.appendChild(n);return n;
}
function link(parent,cls,text,url){var a=add(parent,'a',cls,text);a.href=url;return a;}
if(by('eraPoll')){
 var votes=by('eraPoll').elements.vote,ballot=get('bl2.eraPoll','');
 for(var vi=0;vi<votes.length;vi++){
  votes[vi].checked=ballot===votes[vi].value;
  votes[vi].onchange=function(){if(this.checked)set('bl2.eraPoll',this.value);};
 }
}
if(by('eraFav'))by('eraFav').onclick=function(e){
 e.preventDefault();
 var fav=d.querySelector('.actions [data-store="favorites"]');
 if(fav){fav.click();this.setAttribute('aria-pressed',fav.getAttribute('aria-pressed'));this.title=fav.textContent;}
};
if(by('eraEmbed')&&by('embedShortcut'))by('eraEmbed').onclick=function(e){e.preventDefault();by('embedShortcut').click();};
function idOK(x){return x&&typeof x.id==='string'&&/^(BV[A-Za-z0-9]{10}|av[1-9][0-9]{0,17})$/.test(x.id)&&typeof x.title==='string'&&typeof x.author==='string';}
function validImage(s){return typeof s==='string'&&/^(covers\/BV[a-zA-Z0-9]{10}\.jpg|https:\/\/i\d{1,2}\.hdslb\.com\/bfs\/[a-zA-Z0-9_./-]+@320w_180h_1c\.jpg)$/.test(s);}
var config=JSON.parse(by('discovery').getAttribute('data-config')),opt=config.options,items=config.items,
 zh=d.documentElement.lang==='zh-CN',key='bl34.played',played=false,screen=by('screen'),
 current=by('watching')||screen,videoItem=current?JSON.parse(current.getAttribute('data-item')||'null'):null;
function history(){
 var a=get(key,[]);return Array.isArray(a)?a.slice(0,40).filter(idOK):[];
}
w.blForget=function(){
 played=false;
 try{w.localStorage.removeItem(key);w.localStorage.removeItem('bl34.visits');return true;}catch(e){return false;}
};
if(by('forgetPlayed'))by('forgetPlayed').onclick=function(){by('forgot').textContent=w.blForget()?'Cleared.':'Storage unavailable.';};
if(by('closePromo')){
 var promo=by('iyt-login-suggest-box');
 if(get('bl34.dismiss',false))promo.style.display='none';
 by('closePromo').onclick=function(){promo.style.display='none';set('bl34.dismiss',true);};
}
w.blLearn=function(){
 if(!played||!idOK(videoItem)||opt.pause==='1'||(opt.homeOrder!=='local'&&opt.recent!=='1'))return;
 var a=history().filter(function(v){return v.id!==videoItem.id;});
 if(Array.isArray(w.blRelated))videoItem.related=w.blRelated.filter(idOK).slice(0,6);
 a.unshift(videoItem);
 for(var j=6;j<a.length;j++)delete a[j].related;
 set(key,a.slice(0,40));
};
function terms(s){
 return (String(s).toLowerCase().match(/[a-z0-9]{3,}|[\u3400-\u9fff]/g)||[]).filter(function(t){return !/^(the|and|for|from|what|how|you|your|are|with|为什么|的|了)$/.test(t);}).slice(0,18);
}
function rank(a,fresh){
 var seen={},scores={},pool={},words={},cats={},authors={},order=[];
 function candidate(v){
  if(!idOK(v)||seen[v.id]||pool[v.id])return;
  pool[v.id]=v;order.push(v);scores[v.id]=0;
 }
 a.forEach(function(x,i){
  seen[x.id]=true;
  var weight=1/(1+i*0.3);
  if(x.category)cats['c'+x.category]=(cats['c'+x.category]||0)+6*weight;
  if(x.mid)authors['u'+x.mid]=(authors['u'+x.mid]||0)+12*weight;
  terms(x.title).forEach(function(t){words['w'+t]=(words['w'+t]||0)+weight*3;});
 });
 fresh.forEach(function(v,i){
  candidate(v);
  if(!seen[v.id])scores[v.id]+=2+(fresh.length-i)/fresh.length;
 });
 items.forEach(candidate);
 // Related videos were already displayed on the watch page. No history is sent to the server.
 if(!config.filtered&&opt.noRelated!=='1')a.slice(0,6).forEach(function(x,i){
  if(!Array.isArray(x.related))return;
  x.related.slice(0,6).forEach(function(v,j){
   if(!idOK(v)||seen[v.id])return;
   candidate(v);scores[v.id]+=(10-j)/(1+i);
  });
 });
 order.forEach(function(v,i){
  scores[v.id]+=(cats['c'+v.category]||0)+(authors['u'+v.mid]||0);
  terms(v.title).forEach(function(t){scores[v.id]+=words['w'+t]||0;});
  scores[v.id]+=1/(100+i);
 });
 return order.sort(function(a,b){return scores[b.id]-scores[a.id];});
}
function draw(parent,v){
 var bv=config.bv,box=add(parent,'div',bv?'homepage-sponsored-video':'item'),
  url='?view=watch&v='+encodeURIComponent(v.id),imgWrap,info,thumb;
 if(!config.plain&&validImage(v.pic)){
  imgWrap=bv?add(add(box,'div','videoIconWrapperOuter'),'div','videoIconWrapperInner'):add(box,'div','th');
  thumb=link(imgWrap,'',null,url);thumb.setAttribute('aria-label',v.title);
  var image=add(thumb,'img',bv?'':'vid_th');image.alt='';
  image.setAttribute('loading','lazy');image.src=v.pic;
  if(v.duration)add(thumb,'span',bv?'video-time':'th_t',v.duration);
 }else imgWrap=add(box,'span','qlInline');
 imgWrap.setAttribute('data-queue',JSON.stringify(v));
 info=bv?add(box,'div','feedmodule-singleform-info'):box;
 link(bv?add(info,'div','vtitle'):info,bv?'':'ba',v.title,url).title=v.title;
 if(bv)info=add(info,'div','vfacets');
 if(opt.noTimes!=='1'&&v.date)add(info,'div','vw s',v.date);
 if(opt.counts!=='hidden'&&v.views)add(info,'div','vw s',v.views+(zh?' 次播放':' views'));
 if(/^[1-9][0-9]{0,17}$/.test(v.mid))link(info,'ch_l s',v.author,'?view=channel&mid='+encodeURIComponent(v.mid)+'&v='+v.id);
 else add(info,'span','s',v.author);
 if(!bv){
  var stars=add(add(box,'div','s_r'),'span','stars compactStars'),rating=+get('bl2.rates',{})[v.id]||0;
  stars.textContent='★★★★★'.slice(0,rating)+'☆☆☆☆☆'.slice(rating);
 }
}
function recommend(){
 var target=d.querySelector('#recommended .v_v_bx, #homepage-content-block-h_recommended .homepage-sub-block-contents');
 var picks=by('picksTab'),trends=by('trendsTab');
 if(!target||!picks||!trends)return;
 var trending=trends.getAttribute('aria-pressed')==='true',local=opt.homeOrder==='local';
 var recent=history(),fresh=config.popular||[],live=false,requested=false,offset=0,rows=[];
 var bar=d.createElement('div');
 bar.className='pickTools';bar.setAttribute('aria-live','polite');
 target.parentNode.insertBefore(bar,target);
 function choices(){
  if(trending)return fresh;
  if(!local)return config.picks;
  if(recent.length)return rank(recent,fresh);
  var cats={},first=[],rest=[];
  fresh.forEach(function(v){
   var k='c'+v.category;
   (cats[k]?rest:first).push(v);cats[k]=true;
  });
  return first.concat(rest,items.filter(function(v){return !fresh.some(function(x){return x.id===v.id;});}));
 }
 function show(){
  picks.setAttribute('aria-pressed',trending?'false':'true');
  trends.setAttribute('aria-pressed',trending?'true':'false');
  rows=choices();if(offset>=rows.length)offset=0;
  bar.textContent='';
  bar.className=(!trending&&local&&recent.length)?'pickTools because':'pickTools';
  var count=config.era==='miku'?15:(config.era==='bili10'?4:8);
  if(rows.length>count){
   var more=add(bar,'button','',trending?(zh?'更多热门':'More trending'):(zh?'换一批':'More picks'));
   more.type='button';more.onclick=function(){offset+=count;show();};
  }
  if(trending){
   add(bar,'span','',live?(zh?'哔哩哔哩热门':'Popular on Bilibili'):(zh?'已保存的热门视频':'Saved popular videos'));
  }else if(local&&recent.length){
   link(bar,'',zh?'根据观看记录推荐':'Based on your watch history','?view=library&tab=history');
  }else if(local)add(bar,'span','',zh?'近期热门视频':'Popular new uploads');
  if(!rows.length)add(bar,'span','',zh?' 暂无匹配的视频。':' No matching videos.');
  target.textContent='';
  rows.slice(offset,offset+count).forEach(function(v){draw(target,v);});
  if(config.bv)add(target,'div','cl');
  if(w.blQueueBind)w.blQueueBind(target);
 }
 function update(){
  if(requested||!w.blLookup)return;
  requested=true;
  w.blLookup('kind=popular',function(r){
   if(!r||!r.available||!Array.isArray(r.items))return;
   var unique={};
   fresh=r.items.filter(function(v){
    if(!idOK(v)||unique[v.id])return false;
    unique[v.id]=true;return true;
   }).slice(0,20);
   live=true;
   if(!offset&&(trending||local)&&!target.contains(d.activeElement))show();
  });
 }
 function select(flag){
  return function(e){
   if(e.ctrlKey||e.shiftKey||e.metaKey||e.altKey)return;
   e.preventDefault();
   trending=flag;offset=0;show();
   if(trending||local)update();
  };
 }
 picks.onclick=select(false);trends.onclick=select(true);
 if(trending||local)show();
 if(trending||(local&&!config.low))update();
}
if(config.page==='home')recommend();
function recentLinks(){
 var host=by('modules')||d.querySelector('.vc_r, .eraLeft'),channel=d.querySelector('[data-channel]'),visits=get('bl34.visits',[]);
 if(!Array.isArray(visits))visits=[];
 if(channel&&opt.visited==='1'&&opt.pause!=='1'){
  var uid=channel.getAttribute('data-channel');
  visits=visits.filter(function(v){return v&&v.mid!==uid;});
  visits.unshift({mid:uid,name:channel.querySelector('strong').textContent});
  set('bl34.visits',visits.slice(0,10));
 }
 if(!host||config.filtered)return;
 var channels=config.page==='channels'&&opt.visited==='1',videos=config.page==='home'&&opt.recent==='1';
 if(!channels&&!videos)return;
 var entries=channels?visits:history();
 if(!entries.length)return;
 var box=d.createElement('div');box.className='localRecent';host.parentNode.insertBefore(box,host);
 add(box,'b','',channels?'Recently visited':'Recently played');
 entries.slice(0,5).forEach(function(v){
  if(channels&&v&&/^[1-9][0-9]{0,17}$/.test(v.mid))link(box,'',v.name,'?view=channel&mid='+v.mid);
  if(videos&&idOK(v))link(box,'',v.title,'?view=watch&v='+v.id);
 });
}
recentLinks();
function norm(x){return String(x||'').replace(/^\s+|\s+$/g,'').toLowerCase();}
function suggestions(value,related){
 var q=norm(value),matches=[],keys={};
 if(!q)return [];
 function push(s,kind,score){
  var k=norm(s);
  if(!k||keys['k'+k]||k===q&&related)return;
  keys['k'+k]=true;matches.push({s:s,kind:kind,score:score});
 }
 items.forEach(function(v){
  var values=[v.title,v.alt,v.author,v.cat],matched=false;
  values.forEach(function(s,i){
   var pos=norm(s).indexOf(q);
   if(pos<0)return;
   matched=true;
   push(s,i===2?'author':'term',(pos===0?10:4)-i);
  });
  if(matched&&(related||norm(v.cat).indexOf(q)>=0)){
   push(v.title,'term',2);push(v.author,'author',1);
  }
 });
 if(related)config.matches.forEach(function(name){push(name,'author',2);});
 if(!related&&!config.filtered)history().forEach(function(v){if(norm(v.title).indexOf(q)>=0)push(v.title,'term',8);});
 return matches.sort(function(a,b){return b.score-a.score;}).slice(0,6);
}
function attach(input,i){
 var list=add(d.body,'div','suggestMenu'),active=-1,rows=[],timer,seq=0,composing=false,original='';
 list.id='suggestList'+i;list.setAttribute('role','listbox');
 input.setAttribute('role','combobox');input.setAttribute('aria-autocomplete','list');input.setAttribute('autocomplete','off');
 input.setAttribute('aria-controls',list.id);
 function close(){seq++;clearTimeout(timer);list.style.display='none';active=-1;input.setAttribute('aria-expanded','false');input.removeAttribute('aria-activedescendant');}
 function place(){
  var rect=input.getBoundingClientRect(),left=rect.left,wide=Math.min(Math.max(rect.right-left,260),d.documentElement.clientWidth-12);
  list.style.width=wide+'px';list.style.left=(w.pageXOffset+Math.max(4,Math.min(left,d.documentElement.clientWidth-wide-6)))+'px';
  list.style.top=(w.pageYOffset+rect.bottom)+'px';
 }
 function submit(row){
  input.value=row.s;close();
  if(row.kind==='author'){
   var type=input.form.elements.f||add(input.form,'input');
   if(!type.name){type.type='hidden';type.name='f';}
   type.value='channels';
  }
  input.form.submit();
 }
 function paint(arr){
  rows=arr;active=-1;list.textContent='';input.removeAttribute('aria-activedescendant');
  list.style.display=arr.length?'block':'none';input.setAttribute('aria-expanded',arr.length?'true':'false');
  if(!arr.length)return;
  place();
  arr.forEach(function(row,j){
   var el=add(list,'div');el.id=list.id+'_'+j;el.setAttribute('role','option');
   if(row.kind==='author')add(el,'small','',zh?'频道':'Channel');
   add(el,'span','',row.s);el.onmousedown=function(e){e.preventDefault();};el.onclick=function(){submit(row);};
  });
 }
 function update(){
  if(composing)return;
  close();original=input.value;var term=norm(original),n=seq,local=suggestions(term,false);
  paint(local);
  if(opt.suggest!=='online'||config.low||term.length<2||term.length>60)return;
  timer=setTimeout(function(){
   w.blLookup('kind=suggest&q='+encodeURIComponent(term),function(reply){
    if(!Array.isArray(reply)||n!==seq||active!==-1||d.activeElement!==input)return;
    var combined=local.slice(0,3);
    reply.forEach(function(s){if(typeof s==='string'&&!combined.some(function(x){return x.s===s;}))combined.push({s:s});});
    if(reply.length)paint(combined.slice(0,6));
   });
  },450);
 }
 close();
 input.addEventListener('compositionstart',function(){composing=true;close();},false);
 input.addEventListener('compositionend',function(){composing=false;update();},false);
 input.addEventListener('input',update,false);
 input.addEventListener('focus',update,false);
 input.addEventListener('blur',function(){setTimeout(close,170);},false);
 input.addEventListener('keydown',function(e){
  if(composing||list.style.display==='none')return;
  var k=e.keyCode;
  if(k===27){input.value=original;close();e.preventDefault();return;}
  if(k===13&&active>=0){e.preventDefault();submit(rows[active]);return;}
  if(k!==38&&k!==40)return;
  e.preventDefault();active=(active<0?(k===38?rows.length-1:0):(active+(k===38?-1:1)+rows.length)%rows.length);
  for(var j=0;j<rows.length;j++)list.children[j].setAttribute('aria-selected',j===active?'true':'false');
  input.setAttribute('aria-activedescendant',list.children[active].id);
  input.value=rows[active].s;
 },false);
 w.addEventListener('resize',close,false);
}
if(opt.suggest!=='off'){
 var inputs=d.querySelectorAll('form input[name="q"]');
 for(var i=0;i<inputs.length;i++)attach(inputs[i],i);
 if(by('searchRelated')){
  var results=suggestions(config.q,true),panel=by('searchRelated');
  if(results.length)add(panel,'b','',zh?'相关搜索':'Related searches');
  results.slice(0,3).forEach(function(r){link(panel,'',r.s,'?view=search&q='+encodeURIComponent(r.s));});
 }
}
function dim(on){
 if(opt.lights!=='1'||!screen)return;
 var curtain=by('curtain')||add(d.body,'button');
 curtain.id='curtain';curtain.title='Lights on';curtain.onclick=function(){dim(false);};
 curtain.style.display=on?'block':'none';screen.style.zIndex=on?'902':'';
}
function video(){return screen&&screen.getElementsByTagName('video')[0];}
d.addEventListener('playing',function(e){
 if(e.target!==video())return;
 if(!played){played=true;w.blLearn();}
 if(opt.loop==='1')e.target.loop=true;
 dim(true);
},true);
['ended','pause','error','emptied'].forEach(function(event){d.addEventListener(event,function(e){if(e.target===video())dim(false);},true);});
if((opt.chapters==='1'||opt.redirect==='1')&&screen){
 w.blTimes=function(node,str){
  var re=/\b(?:(\d{1,2}):)?(\d{1,2}):([0-5]\d)\b/g,m,last=0;
  function stamp(text,sec){var btn=add(node,'button','stamp',text);btn.onclick=function(){var v=video();if(v&&v.readyState)v.currentTime=sec;else if(w.blSeek)w.blSeek(sec);};}
  if(opt.redirect==='1')re=/https?:\/\/(?:(?:www|m)\.)?bilibili\.com\/video\/(BV[a-zA-Z0-9]{10}|av[1-9]\d{0,17})\b|\b(?:(\d{1,2}):)?(\d{1,2}):([0-5]\d)\b/g;
  while((m=re.exec(str))){node.appendChild(d.createTextNode(str.slice(last,m.index)));var shift=opt.redirect==='1'?1:0;
   if(shift&&/^http/.test(m[0]))link(node,'',m[0],'?view=watch&v='+m[1]);
   else if(opt.chapters==='1')stamp(m[0],+(m[1+shift]||0)*3600+(+m[2+shift])*60+(+m[3+shift]));
   else node.appendChild(d.createTextNode(m[0]));last=re.lastIndex;}
  node.appendChild(d.createTextNode(str.slice(last)));
 };
 if(by('description')){var desc=by('description'),s=desc.innerText||desc.textContent;desc.textContent='';desc.style.whiteSpace='pre-line';w.blTimes(desc,s);}
}
if(video()&&!video().paused&&!played){played=true;w.blLearn();}
if(opt.shortcuts==='1')d.addEventListener('keydown',function(e){
 var v=video();if(!v||e.altKey||e.metaKey||e.ctrlKey||/^(INPUT|SELECT|TEXTAREA|BUTTON|A)$/.test(e.target.tagName))return;
 if(e.keyCode===75){if(!v.currentSrc&&w.blSeek)w.blSeek(0);else if(v.paused)v.play();else v.pause();}
 if(e.keyCode===77)v.muted=!v.muted;
 if(v.readyState&&(e.keyCode===74||e.keyCode===76))v.currentTime=Math.max(0,v.currentTime+(e.keyCode===74?-10:10));
},false);
if(by('popPlayer'))by('popPlayer').onclick=function(){return !w.open(this.href,'bililitePlayer','width=640,height=390,resizable=yes');};
if(opt.shareFirst==='local'&&by('blVideoURL'))by('share').insertBefore(by('blVideoURL').parentNode,by('videoURL').parentNode);
})(document,window);
