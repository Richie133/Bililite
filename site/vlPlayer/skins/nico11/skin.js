// BiliLite's Niconico-style transports. Keep local previews separate from
// public comments. No legacy endpoints, Flash bridge or account credentials.
function VLPSkin(player,expand,ready){
 'use strict';
 var root=player.obj.addClass('nicoPlayer'),media=player.videoObj,video=player.video;
 var zh=document.documentElement.lang==='zh-CN',watch=!!document.getElementById('dmMode');
 var june=/\bskin-nicoJune\b/.test(document.body.className);
 var zero=/\bskin-nicoZero\b/.test(document.body.className);
 if(zero)root.addClass('zero');
 if(june)root.addClass('june');
 function part(parent,name){return $('<div>').addClass(name).appendTo(parent);}
 function button(parent,name,label,fn){
  var b=$('<button type="button"><i></i></button>').attr('title',label).attr('aria-label',label).addClass(name+' vlButton').appendTo(parent);
  b.on('click',function(){fn();root.focus();});
  return b;
 }
 var screen=part(root,'vlScreen');
 screen.append(video);
 var poster=part(screen,'vlPreview');
 button(screen,'vlPlayScreen',zh?'播放':'Play',player.toggle);
 video.on('click',player.toggle).on('dblclick',player.toggleFull);
 var controls=part(root,'vlControls'),bar=part(controls,'vlControlsBar');
 button(bar,'vlPlay',zh?'播放 / 暂停':'Play / pause',player.toggle);
 button(bar,'rewind',zh?'回到开头':'Restart',function(){if(window.blSeek)window.blSeek(0);});
 if(zero)button(bar,'ncSkip',zh?'快进十秒':'Forward 10 seconds',function(){if(window.blSeek)window.blSeek((media.currentTime||0)+10);});
 button(bar,'ncLoop',zh?'循环播放':'Repeat',function(){root.toggleClass('loop');self.loopChange();});
 button(bar,'ncAspect',zh?'切换画幅':'Change aspect ratio',function(){root.toggleClass('nc43');});
 var track=part(bar,'vlProgressAll'),rail=part(track,'rail');
 var buffer=part(rail,'buffer'),position=part(rail,'position');
 $('<s>').appendTo(position);
 var clock=part(bar,'vlTimeText'),now=$('<span>0:00</span>').appendTo(clock);
 clock.append('/');var total=$('<span>0:00</span>').appendTo(clock);
 button(bar,'vlMute',zh?'静音':'Mute / unmute',player.toggleMute);
 var volume=part(bar,'vlVolumeBar'),level=part(part(volume,'rail'),'position');
 $('<s>').appendTo(level);
 if(!zero){
  part(bar,'ncPlaySep ncVolumeSep');
  part(bar,'ncPlaySep ncLoopSep');
  part(bar,'ncPlaySep ncFullSep');
 }
 part(bar,'vlShadow');
 if(watch){
  var filter=part(screen,'ncFilter').hide();
  var words=$('<input type="text" maxlength="60">').attr('aria-label',zh?'屏蔽词':'Hide comments containing').attr('placeholder',zh?'输入屏蔽词':'Hide comments containing…').appendTo(filter);
  words.on('keydown keyup keypress',function(e){
   e.stopPropagation();
   if(e.type==='keydown'&&e.which===13){e.preventDefault();apply();}
  });
  function apply(){
   root[0].setAttribute('data-ng',words.val().toLowerCase());
   filter.hide();
   document.getElementById('dmMode').onchange();
  }
  button(filter,'applyNg',zh?'应用':'Apply',apply).text(zh?'应用':'Apply');
  var ng=button(bar,'ng',zh?'屏蔽词':'Filter comments',function(){filter.toggle();if(filter.is(':visible'))setTimeout(function(){words.focus();},0);});
  if(zero)ng.text('⚙︎');
 }
 if(expand)button(bar,'vlExpand',zh?'宽屏':'Change player size',expand);
 if(player.toggleFull(true))button(bar,'vlFullScreen',zh?'全屏':'Full screen',player.toggleFull);
 if(watch){
  root.addClass('withComposer');
  var compose=part(controls,'ncCompose');
  var list=button(compose,'ncList',zh?'弹幕列表':'Toggle danmu list',function(){document.getElementById('dmListToggle').click();});
  if(zero)list.text(zh?'列表':'List');
  var cmd=$('<input class="ncCmd" type="text" maxlength="24">').attr('aria-label',zh?'弹幕命令':'Danmu commands').attr('title','red, blue, green, yellow, white · ue, shita · big, small').attr('placeholder',zh?'命令':'Command').appendTo(compose);
  cmd.on('keydown keyup keypress',function(e){e.stopPropagation();});
  var field=$('<input class="ncText" type="text" maxlength="48">').attr('aria-label',zh?'本地弹幕':'Local danmu preview').attr('placeholder',zh?'仅在本机预览弹幕':'Preview a comment on this device').appendTo(compose);
  var draft=part(screen,'ncDraft'),at=-1;
  function preview(){
   var text=$.trim(field.val());
   if(!text)return;
   var opt=cmd.val().toLowerCase(),color=opt.match(/\b(red|blue|green|yellow|white|pink|cyan|orange)\b/);
   draft.css({color:color?color[1]:'white',bottom:/\bue\b/.test(opt)?'84%':/\bshita\b/.test(opt)?'4%':'45%',fontSize:/\bbig\b/.test(opt)?'28px':/\bsmall\b/.test(opt)?'16px':'22px'});
   at=media.currentTime||0;draft.text(text).show();field.val('');
  }
  var submit=button(compose,'ncSend',zh?'仅本机显示':'Preview only on this device',preview);
  if(zero)submit.text(zh?'预览':'Preview');
  field.on('keydown keyup keypress',function(e){
   e.stopPropagation();
   if(e.type==='keydown'&&e.which===13){e.preventDefault();preview();}
  });
  video.on('timeupdate seeked',function(){
   if(at>=0&&(media.currentTime<at||media.currentTime>=at+4)){draft.hide();at=-1;}
  });
 }
 function fmt(s){
  s=Math.floor(s)||0;
  return Math.floor(s/60)+':'+(s%60<10?'0':'')+(s%60);
 }
 function slider(el,fn){
  function move(e){
   var event=e.originalEvent||e,point=event.touches?event.touches[0]:event;
   if(!point||!el.width())return;
   e.preventDefault();
   fn(Math.max(0,Math.min(1,(point.pageX-el.offset().left)/el.width())));
  }
  el.on('mousedown touchstart',function(e){
   move(e);$(document).on('mousemove.nico touchmove.nico',move)
    .one('mouseup.nico touchend.nico touchcancel.nico',function(){$(document).off('.nico');});
  });
 }
 // Later controls show the target timestamp while scrubbing.
 if(june||zero){
  var target=part(track,'ncTarget').hide();
  track.on('mousemove',function(e){
   var x=Math.max(0,Math.min(track.width(),e.pageX-track.offset().left));
   target.css('left',x+'px').text(fmt(player.duration*x/track.width())).show();
  }).on('mouseleave',function(){target.hide();});
 }
 slider(track,function(r){
  if(!player.duration)return;
  if(!media.readyState&&window.blSeek)window.blSeek(r*player.duration);
  else player.seek(r*player.duration);
 });
 slider(volume,player.setVolume);
 this.changeDuration=function(s){total.text(fmt(s));};
 this.changeElapsed=function(s){now.text(fmt(s));position.css('width',(player.duration?Math.min(100,100*s/player.duration):0)+'%');};
 this.changeVolume=function(v){level.css('width',100*v+'%');};
 this.changePreview=function(url){if(url)poster.css('background-image','url("'+url+'")');};
 this.changeBuffer=function(v){buffer.css('width',v);};
 this.loopChange=function(){bar.find('.ncLoop').attr('aria-pressed',root.hasClass('loop')?'true':'false');};
 this.setIntervals=this.rateChange=this.toggleHD=function(){};
 this.resize=function(){root.toggleClass('tight',root.width()<(zero?480:465));};
 var self=this;
 $(window).on('resize',this.resize);
 video.on('timeupdate',function(){self.changeElapsed(media.currentTime);})
  .on('playing',function(){root.addClass('started playing').removeClass('ended');})
  .on('pause',function(){root.removeClass('playing');}).on('ended',player.ended);
 setTimeout(function(){root.addClass('initialized').attr('tabindex',0);ready();},0);
}
