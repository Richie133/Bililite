// ActionScript 2 port of the MidLii 2009HD transport, for Flash 8.
// No JavaScript bridge, URL parameters, external navigation or dynamic code.
import flash.display.BitmapData;
class ConsolePlayer {
 static var stream:NetStream;
 static var connection:NetConnection;
 static var output:Sound;
 static var bitview:Boolean;
 static var ten:Boolean;
 static var nico:Boolean;
 static var zero:Boolean;
 static var june:Boolean;
 static var hideNotes:Boolean;
 static var scrolling:Boolean;
 static var dmText:TextField;
 static var readout:TextField;
 static var knob:MovieClip;
 static var buffer:MovieClip;
 static var volumeBar:MovieClip;
 static var savedVolume:Number;
 static var brand:MovieClip;
 static var movie:Video;
 static var length:Number;
 static var started:Boolean;
 static var paused:Boolean;
 static var file:String;
 static var waiting:Number;
 static var progress:MovieClip;
 static var playBtn:MovieClip;
 static var muteBtn:MovieClip;
 static var startBtn:MovieClip;
 static var clock:TextField;
 static var message:TextField;
 static function box(mc:MovieClip,x:Number,y:Number,w:Number,h:Number,color:Number,alpha:Number){
  mc.beginFill(color,alpha);mc.moveTo(x,y);mc.lineTo(x+w,y);mc.lineTo(x+w,y+h);
  mc.lineTo(x,y+h);mc.lineTo(x,y);mc.endFill();
 }
 static function layer(name:String,depth:Number,x:Number,y:Number):MovieClip{
  var l:MovieClip=_root.createEmptyMovieClip(name,depth);
  l._x=x;l._y=y;return l;
 }
 static function icon(mc:MovieClip,name:String){
  if(nico){
   mc.clear();
   if(name=="start"){
    box(mc,16,9,80,56,0x111111,80);
    box(mc,17,10,78,1,0xffffff,85);
    mc.beginFill(0xffffff);mc.moveTo(48,22);mc.lineTo(70,37);mc.lineTo(48,52);mc.endFill();
   }else{
    box(mc,0,0,32,27,zero&&mc==playBtn?0xAA510D:0x222222,80);
    if(name=="play"){
     mc.beginFill(0xffffff);mc.moveTo(10,6);mc.lineTo(23,13);mc.lineTo(10,21);mc.endFill();
    }else if(name=="pause"){
     box(mc,10,6,4,15,0xffffff,100);box(mc,18,6,4,15,0xffffff,100);
    }else{
     box(mc,5,10,6,7,0xffffff,100);
     mc.beginFill(0xffffff);mc.moveTo(9,13);mc.lineTo(17,5);mc.lineTo(17,22);mc.endFill();
     box(mc,20,10,2,7,0xffffff,100);
     if(name=="mute")box(mc,4,12,23,3,0xff6600,100);else box(mc,24,7,2,13,0xffffff,100);
    }
   }
   return;
  }
  mc.attachBitmap(BitmapData.loadBitmap((ten?"ten":(bitview?"bv":""))+name),1,"auto",false);
 }
 static function label(name:String,depth:Number,x:Number,y:Number,w:Number,size:Number):TextField{
  _root.createTextField(name,depth,x,y,w,30);
  var f:TextField=_root[name];
  f.selectable=false;f.setNewTextFormat(new TextFormat("_sans",size,0xFFFFFF,true,null,null,null,null,"center"));
  f.text="";return f;
 }
 static function timecode(seconds:Number):String{
  var n:Number=Math.floor(seconds);
  return Math.floor(n/60)+":"+(n%60<10?"0":"")+(n%60);
 }
 // Deciseconds, plain text only. Bound the work to 60 records per tick.
 static var notes:Array;
 static var noteText:TextField;
 static var shade:MovieClip;
 static function prepareNotes(encoded:String){
  notes=[];
  var rows:Array=encoded.split("|");
  for(var i:Number=0;i<rows.length&&i<60;i++){
   var cut:Number=rows[i].indexOf(",");
   if(cut>0)notes.push({at:Number(rows[i].substring(0,cut))/10,text:rows[i].substr(cut+1,56)});
  }
  shade=layer("noteShade",6,10,12);
  box(shade,0,0,620,30,0,58);
  noteText=label("timedText",7,10,12,620,19);
  noteText.html=false;
 }
 static function updateNotes(t:Number){
  if(noteText==undefined)return;
  var text:String="";
  var age:Number=0;
  if(started&&!hideNotes)for(var i:Number=notes.length-1;i>=0;i--){
   if(notes[i].at<=t){
    age=t-notes[i].at;if(age<3.5)text=notes[i].text;
    break;
   }
  }
  if(noteText.text!=text)noteText.text=text;
  if(scrolling&&text.length>0){
   noteText._x=320-(620+noteText.textWidth)*age/3.5;
  }
  if(readout!=undefined&&readout.text!=text)readout.text=text;
  shade._visible=text.length>0;
 }
 static function nicoBar(bar:MovieClip){
  // The full-size clip stays 640 x 360. Restrict all controls to the last 40 px.
  for(var k:Number=0;k<40;k++)box(bar,0,k,640,1,0x191919+0x010101*Math.max(0,70-4*k),100);
  var x:Number=zero?0:61, y:Number=zero?361:372, width:Number=zero?640:270;
  box(bar,x,y-360,width,6,0xCCCCCC,100);
  progress=layer("progress",11,x,y);
  box(progress,0,0,width,6,zero?0x108ECA:(june?0xFFFFFF:0x888888),100);
  knob=layer("handle",22,x,y-4);
  box(knob,-3,0,6,14,0,100);box(knob,-2,1,4,12,0xEEEEEE,100);
  var seek:MovieClip=layer("timeline",23,x,y-4);
  box(seek,0,0,width,14,0,0);
  seek.onRelease=function(){
   if(ConsolePlayer.started&&ConsolePlayer.length>0)ConsolePlayer.stream.seek(ConsolePlayer.length*this._xmouse/(ConsolePlayer.zero?640:270));
  };
  var line:Number=zero?370:360;
  playBtn=layer("transport",15,0,line);
  var back:MovieClip=layer("restart",17,33,line);
  box(back,0,0,22,27,0x222222,90);box(back,4,8,2,11,0xFFFFFF,100);
  back.beginFill(0xffffff);back.moveTo(6,13);back.lineTo(17,7);back.lineTo(17,20);back.endFill();
  back.onRelease=function(){if(ConsolePlayer.started)ConsolePlayer.stream.seek(0);else ConsolePlayer.toggle();};
  clock=label("counter",13,zero?57:335,line+4,112,12);
  muteBtn=layer("muteControl",16,449,line);icon(muteBtn,"volume");
  box(bar,485,line-348,67,5,0x888888,100);
  volumeBar=layer("volumeLevel",24,485,line+12);box(volumeBar,0,0,67,5,zero?0x148AD0:0xeeeeee,100);
  var adjust:MovieClip=layer("volumeSelect",25,485,line);
  box(adjust,0,0,67,26,0,0);
  adjust.onRelease=function(){
   ConsolePlayer.output.setVolume(Math.round(100*this._xmouse/67));
   ConsolePlayer.icon(ConsolePlayer.muteBtn,ConsolePlayer.output.getVolume()>0?"volume":"mute");ConsolePlayer.refresh();
  };
  if(!zero){
   box(bar,3,27,634,13,0xf3f3f3,100);
   readout=label("lastComment",30,3,385,634,10);readout.textColor=0x242424;
  }
  if(noteText!=undefined){
   dmText=label("dmText",26,560,line+3,77,12);dmText.text="DM ON";
   var dm:MovieClip=layer("dmToggle",27,560,line);
   box(dm,0,0,77,25,0xFF8800,22);
   dm.onRelease=function(){
    ConsolePlayer.hideNotes=!ConsolePlayer.hideNotes;
    ConsolePlayer.dmText.text=ConsolePlayer.hideNotes?"DM OFF":"DM ON";
    ConsolePlayer.refresh();
   };
  }else label("noteHint",26,560,line+3,77,11).text="Danmu ↓";
  message=label("statusText",14,8,282,624,18);
 }
 static function refresh(){
  if(started&&!paused&&stream.time==0&&getTimer()-waiting>15000)message.text="Still waiting. Try the MP4 or Phone QR link below.";
  var t:Number=started?stream.time:0;
  if(isNaN(t))t=0;
  clock.text=timecode(t)+" / "+(length>0?timecode(length):"--:--");
  if(ten||nico)updateNotes(t);
  if(nico){
   var frac:Number=length>0?Math.min(1,t/length):0;
   knob._x=zero?640*frac:61+270*frac;
   volumeBar._xscale=output.getVolume();
  }else if(ten){
   knob._x=length>0?Math.min(624,624*t/length):0;
   buffer._xscale=started&&stream.bytesTotal>0?Math.min(100,100*stream.bytesLoaded/stream.bytesTotal):0;
   volumeBar._xscale=output.getVolume();
  }
  progress._xscale=length>0?Math.min(100,t*100/length):0;
 }
 static function idle(note:String){
  started=false;paused=false;message.text=note;
  if(ten||nico)updateNotes(0);
  if(bitview)brand._visible=true;
  startBtn._visible=true;icon(playBtn,"play");
 }
 static function toggle(){
  if(file==undefined)return;
  if(!started){
   if(bitview)brand._visible=false;
   waiting=getTimer();started=true;paused=false;startBtn._visible=false;
   message.text="Loading video...";
   stream.play(file);
  }else{
   paused=!paused;stream.pause(paused);startBtn._visible=paused;
  }
  icon(playBtn,paused?"play":"pause");
 }
 static function valid(s:String,chars:String):Boolean{
  if(s.length==0)return false;
  for(var i:Number=0;i<s.length;i++)if(chars.indexOf(s.charAt(i))<0)return false;
  return true;
 }
 static function main(){
  Stage.scaleMode="showAll";Stage.align="";
  var id:String=String(_root.clip),p:String=String(_root.part);
  var nums:String="0123456789";
  var bv:Boolean=id.substr(0,2)=="BV"&&id.length==12&&valid(id.substr(2),nums+"abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ");
  var av:Boolean=id.substr(0,2)=="av"&&id.length<=20&&id.charAt(2)!="0"&&valid(id.substr(2),nums);
  if(!(av||bv)||!valid(p,nums)||p.length>4||p.charAt(0)=="0")return;
  file="media/"+id+"-"+p+".flv";
  length=Number(_root.seconds);
  if(isNaN(length)||length<0||length>86400)length=0;
  connection=new NetConnection();connection.connect(null);
  stream=new NetStream(connection);stream.setBufferTime(2);
  movie=_root.screen;movie.attachVideo(stream);movie.smoothing=false;
  output=new Sound();
  ten=String(_root.skin)=="bv10";
  zero=String(_root.skin)=="nicoZero";june=String(_root.skin)=="nicoJune";
  nico=zero||june||String(_root.skin)=="nicoMarch";
  hideNotes=false;
  scrolling=nico&&String(_root.motion)=="scroll";
  bitview=String(_root.skin)=="bv09";
  if(bitview){
   brand=layer("wordmark",9,255,34);
   box(brand,-7,-5,144,60,0xFFFFFF,100);
   icon(brand,"logo");
  }
  var bar:MovieClip=layer("bar",10,0,360);
  if((ten||nico)&&typeof(_root.notes)=="string")prepareNotes(_root.notes);
  if(nico){
   nicoBar(bar);
  }else if(ten){
   // BitView 2010 — full-width timeline over a silver, left-aligned transport.
   box(bar,0,0,640,10,0x888888,100);
   for(var line:Number=0;line<30;line++)box(bar,0,10+line,640,1,0xFAFAFA-0x010101*Math.floor(line*1.45),100);
   box(bar,38,10,1,30,0xBDBDBD,100);box(bar,152,10,1,30,0xBDBDBD,100);
   buffer=layer("downloaded",21,0,361);box(buffer,0,0,640,9,0x9ACBCB,100);
   progress=layer("progress",22,0,361);box(progress,0,0,640,9,0x09DBE3,100);
   knob=layer("knob",23,0,358);icon(knob,"knob");
   var seek10:MovieClip=layer("rail",24,0,357);box(seek10,0,0,640,15,0,0);
   seek10.onRelease=function(){
    if(ConsolePlayer.started&&ConsolePlayer.length>0)ConsolePlayer.stream.seek(Math.floor(ConsolePlayer.length*this._xmouse/640));
   };
   playBtn=layer("transport",15,2,371);muteBtn=layer("muteControl",16,40,371);icon(muteBtn,"volume");
   box(bar,79,23,64,4,0x999999,100);
   volumeBar=layer("volumeLevel",25,79,383);box(volumeBar,0,0,64,4,0x09DBE3,100);
   var adjust:MovieClip=layer("adjust",26,79,372);box(adjust,0,0,64,28,0,0);
   adjust.onRelease=function(){ConsolePlayer.output.setVolume(Math.round(100*this._xmouse/64));
    ConsolePlayer.icon(ConsolePlayer.muteBtn,ConsolePlayer.output.getVolume()>0?"volume":"mute");ConsolePlayer.refresh();};
   clock=label("counter",13,155,375,132,13);clock.textColor=0x222222;
   var replay:MovieClip=layer("restart",17,578,371);
   box(replay,0,0,62,29,0xCCCCCC,60);box(replay,21,6,3,16,0x333333,100);
   replay.beginFill(0x333333);replay.moveTo(24,14);replay.lineTo(40,6);replay.lineTo(40,22);replay.endFill();
   replay.onRelease=function(){if(ConsolePlayer.started)ConsolePlayer.stream.seek(0);else ConsolePlayer.toggle();};
   message=label("statusText",14,8,282,624,18);
  }else{
  for(var j:Number=0;j<40;j++)box(bar,0,j,640,1,0xffffff-0x010101*Math.floor(j*1.85),100);
  box(bar,0,0,640,1,0x989898,100);
  box(bar,56,16,335,9,0x424242,100);
  box(bar,402,6,142,28,0x101010,100);
  progress=layer("progress",11,56,376);box(progress,0,0,335,9,bitview?0x00A9FF:0x208ADA,100);
  var rail:MovieClip=layer("seek",12,56,360);box(rail,0,0,335,40,0,0);
  rail.onRelease=function(){if(ConsolePlayer.started&&ConsolePlayer.length>0)ConsolePlayer.stream.seek(Math.floor(ConsolePlayer.length*this._xmouse/335));};
  clock=label("counter",13,402,367,142,15);
  message=label("statusText",14,8,282,624,18);
  playBtn=layer("transport",15,4,362);
  muteBtn=layer("muteControl",16,591,362);icon(muteBtn,"volume");
  var back:MovieClip=layer("back",17,549,362);
  box(back,0,0,40,36,0xAAAAAA,60);box(back,7,9,3,17,0x333333,100);
  back.beginFill(0x333333);back.moveTo(10,17);back.lineTo(29,8);back.lineTo(29,26);back.endFill();
  back.onRelease=function(){if(ConsolePlayer.started)ConsolePlayer.stream.seek(0);};
  }
  var area:MovieClip=layer("area",18,0,0);box(area,0,0,640,360,0,0);
  startBtn=layer("startIcon",19,(ten||nico)?264:267,(ten||nico)?142:140);icon(startBtn,"start");
  startBtn.onRelease=area.onRelease=playBtn.onRelease=function(){ConsolePlayer.toggle();};
  muteBtn.onRelease=function(){
   var mute:Boolean=ConsolePlayer.output.getVolume()>0;
   if(mute)ConsolePlayer.savedVolume=ConsolePlayer.output.getVolume();
   ConsolePlayer.output.setVolume(mute?0:(ConsolePlayer.savedVolume>0?ConsolePlayer.savedVolume:100));ConsolePlayer.icon(ConsolePlayer.muteBtn,mute?"mute":"volume");
  };
  stream.onMetaData=function(meta:Object){if(meta.duration>0)ConsolePlayer.length=meta.duration;};
  stream.onStatus=function(event:Object){
   if(event.code=="NetStream.Play.Start"||event.code=="NetStream.Buffer.Full")ConsolePlayer.message.text="";
   if(event.code=="NetStream.Play.Stop")ConsolePlayer.idle("Replay");
   if(event.level=="error")ConsolePlayer.idle("Video unavailable. Check your LAN companion or FLV file.");
  };
  idle((ten||nico)?"":bitview?"Press Play":"BiliLite   /   Press Play");refresh();
  setInterval(refresh,scrolling&&noteText!=undefined?100:500);
 }
}
