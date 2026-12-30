// BitView 2010 screen and transport adapted to MidLii's VLPlayer interface.
// Static DOM, local preview, no BitView backend or remote end-screen code.
function VLPSkin(player,expand,ready){
 'use strict';
 var self=this,root=player.obj.addClass('vlPlayer2010'),video=player.video,media=player.videoObj;
 function part(parent,cls){return $('<div>').addClass(cls).appendTo(parent);}
 function control(parent,cls,label,fn){
  var el=$('<button type="button"><i></i></button>').addClass(cls+' vlButton').attr('title',label).attr('aria-label',label).appendTo(parent);
  el.on('click',function(){fn();root.focus();});return el;
 }
 var screen=part(part(root,'vlScreenContainer'),'vlScreen');
 screen.append(video);var poster=part(screen,'vlPreview');
 var big=control(screen,'vlPlayScreen','Play',player.toggle).removeClass('vlButton');
 video.on('click',player.toggle).on('dblclick',player.toggleFull);
 var controls=part(root,'vlControls'),track=part(controls,'vlProgressAll'),bar=part(track,'vlProgressBar');
 part(bar,'vlEmptyBar');
 var buffer=part(bar,'vlBuffer'),elapsed=$('<b>').appendTo(part(bar,'vlProgress'));
 var seeker=part(part(track,'vlSeekerBar'),'vlSeeker').append('<s><i></i></s>');
 var buttons=part(part(controls,'vlControlsBarContainer'),'vlControlsBar');
 var play=control(buttons,'vlPlay vlButtonsLeft','Play / pause',player.toggle);
 var audio=part(buttons,'vlSound vlButtonsLeft');
 control(audio,'vlMute','Mute / unmute',player.toggleMute);
 var volume=part(audio,'vlSoundBar'),level=part(volume,'vlVolumeBar'),knob=$('<s>').appendTo(level);
 var time=part(part(buttons,'vlTime vlButton vlButtonsLeft'),'vlTimeText');
 var now=$('<span class="vlCurrent">0:00</span>').appendTo(time);
 time.append(' / ');var total=$('<span class="vlDuration">0:00</span>').appendTo(time);
 if(player.toggleFull(true))control(buttons,'vlFullScreen vlButtonsRight','Full screen',player.toggleFull);
 if(expand){
  control(buttons,'vlExpand vlButtonsRight','Change player size',expand);
  var pop=document.getElementById('popPlayer');
  if(pop)control(buttons,'vlPopOut vlButtonsRight','Pop out',function(){pop.click();});
 }
 part(buttons,'vlShadow vlButtonsRight');
 function fmt(n){
  n=Math.floor(n)||0;function pad(x){return (x<10?'0':'')+x;}
  return (n>=3600?Math.floor(n/3600)+':'+pad(Math.floor(n/60)%60):Math.floor(n/60))+':'+pad(n%60);
 }
 function slide(el,apply){
  function move(event){
   var ev=event.originalEvent||event,point=ev.touches?ev.touches[0]:ev;
   if(!point)return;
   event.preventDefault();
   apply(Math.min(1,Math.max(0,(point.pageX-el.offset().left)/el.width())));
  }
  el.on('mousedown touchstart',function(e){
   move(e);$(document).on('mousemove.bvslide touchmove.bvslide',move)
    .one('mouseup.bvslide touchend.bvslide touchcancel.bvslide',function(){$(document).off('.bvslide');});
  });
 }
 slide(track,function(r){if(player.duration){if(!media.readyState&&window.blSeek)window.blSeek(player.duration*r);else player.seek(player.duration*r);}});
 slide(level,player.setVolume);
 this.changeDuration=function(n){total.text(fmt(n));};
 this.changeElapsed=function(n){
  var x=player.duration?Math.min(100,n*100/player.duration):0;
  now.text(fmt(n));seeker.css('margin-left',x+'%');elapsed.css('width',x+'%');
 };
 this.changeVolume=function(v){knob.css('margin-left',(100*v)+'%');level.css('background-position',(-48*(1-v))+'px 0');};
 this.changeBuffer=function(size){buffer.css('width',size);};
 this.changePreview=function(url){if(url)poster.css('background-image','url("'+url+'")');};
 this.setIntervals=this.resize=this.loopChange=this.rateChange=this.toggleHD=function(){};
 video.on('timeupdate',function(){self.changeElapsed(media.currentTime);})
  .on('playing',function(){root.addClass('playing started').removeClass('ended');})
  .on('pause',function(){root.removeClass('playing');})
  .on('ended',player.ended);
 setTimeout(function(){root.addClass('initialized').attr('tabindex',0);ready();},0);
}
