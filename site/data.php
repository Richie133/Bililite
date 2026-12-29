<?php
define('BL',1);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD']);
require __DIR__.'/app/base.php';
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
sameSiteAction();
header('Cache-Control: private, max-age=120');
header('Vary: Cookie');
function send($x){echo json_encode($x,JSON_INVALID_UTF8_SUBSTITUTE);exit;}
$id=arg('v');$kind=arg('kind');
if($kind==='danmu'){
 if(!digits(arg('cid')))rejectRequest();
 require __DIR__.'/app/danmu.php';
 $rows=danmu(arg('cid'),$low);
 if($rows===null)header('Cache-Control: no-store');
 send(['rows'=>$rows]);
}
if($kind==='hot'){
 $d=api('web-interface/search/square?limit=10');send(array_column($d['trending']['list']??[],'keyword'));
}
if($kind==='comments'&&digits(arg('aid'))){
 $a=arg('aid');$page=min(50,max(1,(int)arg('page','1')));
 $d=api("v2/reply?type=1&oid=$a&sort=2&pn=$page");$out=[];
 foreach(($d['replies']??[]) as $r){
 $out[]=['user'=>$r['member']['uname']??'','text'=>$r['content']['message']??'','likes'=>(int)($r['like']??0)];
 }
 send(['rows'=>$out,'more'=>$page*($d['page']['size']??20)<($d['page']['count']??0)]);
}
if(!vid($id))send([]);
if($kind==='related'){
 $d=api('web-interface/archive/related?'.refid($id));$out=[];
 foreach(many($d,8) as $x)$out[]=['id'=>$x['id'],'pic'=>$plain?'':$x['pic'],'title'=>nameOf($x),'views'=>num($x['views']),'author'=>$x['author']];
 send($out);
}
if($kind==='media'&&digits(arg('cid'))){
 header('Cache-Control: no-store');
 $d=api('player/playurl?'.refid($id).'&cid='.arg('cid').'&qn=16&fnval=1&platform=html5');
 $src=$d['durl'][0]['url']??'';
 if(($d['format']??'')==='mp4'&&count($d['durl']??[])===1&&empty($d['is_preview'])&&allowedStream($src))send(['src'=>$src]);
}
send([]);
