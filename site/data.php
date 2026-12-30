<?php
define('BL',1);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD']);
require __DIR__.'/app/base.php';
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
requireLookup();
header('Cache-Control: private, max-age=120');
header('Vary: Cookie');
function send($x){echo json_encode($x,JSON_INVALID_UTF8_SUBSTITUTE);exit;}
$id=arg('v');$kind=arg('kind');
if($kind==='popular'){
 require_once __DIR__.'/app/Popular.php';
 $fresh=popularFeed();
 header('Cache-Control: private, max-age='.($fresh?900:120));
 $out=[];
 foreach(homeVisible($fresh) as $row)$out[]=['pic'=>$plain?'':$row['pic']]+discoveryItem($row);
 send(['available'=>(bool)$fresh,'items'=>$out]);
}
if($kind==='danmu'){
 if(!digits(arg('cid')))rejectRequest();
 require __DIR__.'/app/danmu.php';
 $rows=danmu(arg('cid'),$low);
 if($rows===null)header('Cache-Control: no-store');
 send(['rows'=>$rows]);
}
if($kind==='suggest'){
 $term=arg('q');
 if(lab('suggest')!=='online'||$low||strlen($term)<2||strlen($term)>180)send([]);
 $d=searchapi($term);
 $out=[];
 foreach(many($d['result']??[],8) as $row)if(visibleRow($row))$out[]=nameOf($row);
 send(array_slice($out,0,5));
}
if($kind==='hot'){
 $d=api('web-interface/search/square?limit=10');send(array_column($d['trending']['list']??[],'keyword'));
}
if($kind==='comments'&&digits(arg('aid'))){
 $a=arg('aid');$page=min(50,max(1,(int)arg('page','1')));
 $d=api("v2/reply?type=1&oid=$a&sort=2&pn=$page");$out=[];
 foreach(($d['replies']??[]) as $r){
 if(lab('commentYear')&&pastCutoff((int)($r['ctime']??0)))continue;
 $out[]=['avatar'=>lab('avatars')&&!$plain?thumb($r['member']['avatar']??'',true):'','image'=>lab('attachments')?thumb($r['content']['pictures'][0]['img_src']??''):'','user'=>$r['member']['uname']??'','text'=>$r['content']['message']??'','likes'=>(int)($r['like']??0)];
 }
 send(['rows'=>$out,'more'=>$page*($d['page']['size']??20)<($d['page']['count']??0)]);
}
if(!vid($id))rejectRequest();
if($kind==='shots'&&digits(arg('cid'))){
 if($low||$plain||!lab('storyboard'))send([]);
 $d=api('player/videoshot?'.refid($id).'&cid='.arg('cid').'&index=1');
 $x=(int)($d['img_x_len']??0);$y=(int)($d['img_y_len']??0);
 if(!$x||!$y||min($x,$y)<1||max($x,$y)>20||!is_array($d['image']??null)||!is_array($d['index']??null))send([]);
 $images=[];$times=[];$last=-1;
 foreach(array_slice($d['image'],0,24) as $url){
  if(!is_string($url))send([]);
  $url=preg_replace('~^(?:http:)?//~','https://',$url);
  if(!publicImage($url))send([]);
  $images[]=$url;
 }
 foreach(array_slice($d['index'],0,$x*$y*count($images)) as $sec){
  if(!is_numeric($sec)||$sec<$last||$sec>86400)send([]);
  $times[]=$last=(float)$sec;
 }
 send($times?compact('x','y','images','times'):[]);
}
if($kind==='captions'&&digits(arg('cid'))){
 require __DIR__.'/app/captions.php';
 send(captionData($id,arg('cid')));
}
if($kind==='part'){
 $part=partNumber(arg('p','1'));
 if(!$part)rejectRequest();
 $v=getvideo($id);
 $cid=videoCid($v,$part);
 send(['cid'=>$cid]);
}
if($kind==='related'){
 $d=api('web-interface/archive/related?'.refid($id));$out=[];
 foreach(many($d,8) as $x)if(visibleRow($x,(bool)lab('relatedYear')))$out[]=['pic'=>$plain?'':$x['pic']]+discoveryItem($x);
 send($out);
}
if($kind==='media'&&digits(arg('cid'))){
 header('Cache-Control: no-store');
 $src=mediaURL($id,arg('cid'));
 send($src?['src'=>$src]:[]);
}
rejectRequest();
