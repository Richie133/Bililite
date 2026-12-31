// Native HTML5 transport. Asset names are selected only from the server manifest.
function VLPSkin(player,expand,ready){
 'use strict';
 var doc=document,zh=doc.documentElement.lang==='zh-CN',self=this;
 var data=JSON.parse(doc.getElementById('screen').getAttribute('data-video'));
 var b=data.archive,icons=b.icons,group=b.group,root=player.obj.addClass('biPlayer bi-'+group),v=player.videoObj;
 if(group==='miku')root.addClass('bi-pad');
 var watch=!!doc.getElementById('dmMode'),tv=!!doc.getElementById('xlBack');
 function tr(a,b){return zh?b:a;}
 function div(parent,c){return $('<div>').addClass(c).appendTo(parent);}
 function icon(bt,key){
  var src=icons[key];
  bt.find('i').css('background-image',src?'url("vlPlayer/skins/bili/'+src+'")':'none').text(src?'':key==='full'?'⛶':key==='wide'?'▭':'');
 }
 function button(parent,c,label,key,action){
  var el=$('<button type="button"><i></i></button>').addClass(c).attr({'title':label,'aria-label':label}).appendTo(parent);
  if(key)icon(el,key);
  el.on('keydown',function(e){if(!tv)e.stopPropagation();}).on('click',function(){action();if(!tv)root.focus();});
  return el;
 }
 function format(s){s=Math.floor(s)||0;return (s<600?'0':'')+Math.floor(s/60)+':'+(s%60<10?'0':'')+s%60;}
 var screen=div(root,'vlScreen').append(player.video),poster=div(screen,'vlPreview');
 var start=button(screen,'vlPlayScreen',tr('Play','播放'),group==='v3'?'cover':null,player.toggle);
 if(group!=='v3')start.find('i').text('▶');
 player.video.on('click',player.toggle).on('dblclick',player.toggleFull);
 var bar=div(root,'vlControlsBar'),play=button(bar,'vlPlay',tr('Play / pause','播放 / 暂停'),'play',player.toggle);
 function slider(name,label,max,action){
  var wrap=div(bar,name),rail=div(wrap,'biRail'),loaded=div(rail,'biBuffer'),fill=div(rail,'biFill');
  $('<i>').appendTo(fill);
  var input=$('<input type="range" min="0" step="1" value="0">').attr({'aria-label':label,max:max}).appendTo(wrap);
  input.on('mousedown keydown touchstart',function(e){e.stopPropagation();});
  input.on('input change',function(){action(Number(this.value)/max);});
  return {el:wrap,loaded:loaded,update:function(n){fill.css('width',100*n+'%');input.val(Math.round(max*n));}};
 }
 var track=slider('vlProgressAll',tr('Seek','进度'),10000,function(r){
  if(!player.duration)return;
  if(!v.readyState&&window.blSeek)window.blSeek(r*player.duration);
  else player.seek(r*player.duration);
 });
 var target=div(track.el,'biTarget').hide();
 track.el.on('mousemove',function(e){
  var x=Math.max(0,Math.min(track.el.width(),e.pageX-track.el.offset().left));
  target.text(format(player.duration*x/track.el.width())).css('left',x+'px').show();
 }).on('mouseleave',function(){target.hide();});
 var clock=div(bar,'biTime'),now=$('<span>00:00</span>').appendTo(clock);
 clock.append(' / ');var total=$('<span>00:00</span>').appendTo(clock);
 var sound=button(bar,'vlMute',tr('Mute','静音'),'sound',player.toggleMute);
 var volume=slider('vlVolumeBar',tr('Volume','音量'),100,player.setVolume);
 if(watch){
  var toggle=button(bar,'biToggle',tr('Show or hide danmu','弹幕开关'),'dm',function(){if(window.biToggle)window.biToggle();});
  window.biSetToggle=function(on){icon(toggle,on?'dm':'nodm');toggle.attr('aria-pressed',String(on));};
 }
 var loop=button(bar,'biLoop',tr('Repeat','循环播放'),'loop',function(){root.toggleClass('loop');self.loopChange();});
 if(expand&&!tv)button(bar,'vlExpand',tr('Wide screen','宽屏'),'wide',function(){expand();icon($(root).find('.vlExpand'),root.hasClass('expanded')&&icons.narrow?'narrow':'wide');});
 if(player.toggleFull(true)||v.webkitEnterFullscreen)button(bar,'vlFullScreen',tr('Fullscreen','全屏'),'full',function(){if(player.toggleFull(true))player.toggleFull();else v.webkitEnterFullscreen();});
 if(watch&&!tv){
  root.addClass('biComposeOn');
  var form=div(root,'biCompose'),panel=div(screen,'biStyle').hide();
  var style=button(form,'biMode',tr('Danmu style','弹幕样式'),icons.style?'style':null,function(){panel.toggle();});
  if(!icons.style)style.text('A ▾');
  function select(label,values){
   var el=$('<select>').attr('aria-label',label).appendTo(panel);
   for(var k in values)if(values.hasOwnProperty(k))$('<option>').val(k).text(values[k]).appendTo(el);
   return el;
  }
  var mode=select(tr('Position','位置'),{1:tr('Scroll','滚动'),4:tr('Bottom','底部'),5:tr('Top','顶部'),6:tr('Reverse','逆向')});
  var size=select(tr('Size','字号'),{18:'18',25:'25',36:'36'}).val(25);
  var color=$('<input type="color" value="#ffffff">').attr('aria-label',tr('Color','颜色')).appendTo(panel);
  var field=$('<input type="text" maxlength="80" autocomplete="off">').attr({'placeholder':tr('Send a danmu on this page only','发送仅本页可见的弹幕'),'aria-label':tr('Local danmu','本地弹幕')}).appendTo(form);
  function send(){
   var text=$.trim(field.val());
   if(!text||!window.biPost)return;
   window.biPost([Math.floor((v.currentTime||0)*1000),Number(mode.val()),parseInt(color.val().slice(1),16),text,Number(size.val()),true]);
   field.val('');panel.hide();
  }
  var submit=button(form,'biSend',tr('Send locally','本地发送'),zh&&icons.send?'send':null,send);
  if(!zh||!icons.send)submit.text(tr('Send ›','发送 ›'));
  panel.add(form).on('mousedown keydown keyup keypress',function(e){e.stopPropagation();});
  field.on('keydown',function(e){if(e.which===13&&!e.originalEvent.isComposing){e.preventDefault();send();}});
 }
 this.changeDuration=function(s){total.text(format(s));};
 this.changeElapsed=function(t){now.text(format(t));track.update(player.duration?Math.min(1,t/player.duration):0);};
 this.changeVolume=function(x){volume.update(x);icon(sound,x?'sound':'mute');sound.attr('aria-pressed',String(!x));};
 this.changeBuffer=function(x){track.loaded.css('width',x);};
 this.changePreview=function(url){if(url)poster.css('background-image','url("'+url+'")');};
 this.loopChange=function(){var on=root.hasClass('loop');loop.attr('aria-pressed',String(on));icon(loop,on?'looping':'loop');};
 this.setIntervals=this.rateChange=this.toggleHD=function(){};
 this.resize=function(){root.toggleClass('biSmall',root.width()<510).toggleClass('biTiny',root.width()<380);};
 $(window).on('resize',this.resize);
 player.video.on('timeupdate',function(){self.changeElapsed(v.currentTime);})
  .on('playing',function(){root.addClass('started playing').removeClass('ended');icon(play,'pause');})
  .on('pause ended',function(){root.removeClass('playing');icon(play,'play');}).on('ended',player.ended);
 if(group==='miku'||group==='pad'||group==='pad2'){
  play.on('mouseenter',function(){icon(play,v.paused?'playover':'pauseover');}).on('mouseleave',function(){icon(play,v.paused?'play':'pause');});
 }
 if(tv)window.biTV={toggle:player.toggle,play:function(){player.play();},pause:player.pause};
 setTimeout(function(){root.addClass('initialized').attr('tabindex',0);ready();},0);
}
