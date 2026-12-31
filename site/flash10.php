<?php
define('BL',1);
define('BL_FLASH',true);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD']);
require __DIR__.'/app/base.php';
if(runtimeName()!=='Flash 10')rejectRequest(403,'Select Flash 10 in TestLii first.');
$b=archiveBuilds()[$flash10];
// Only the allowlisted, verified SWF can be served. No caller paths.
if(arg('movie')!==''){
 if(arg('movie')!==$flash10)rejectRequest(404);
 $path=__DIR__.'/vlPlayer/skins/bili/movies/'.$flash10.'.dat';
 if(!is_file($path)||filesize($path)!==$b['length'])rejectRequest(503);
 $data=file_get_contents($path);
 if(!$data||!hash_equals($b['sha256'],hash('sha256',$data))||strlen($data)!==$b['length']||!in_array(substr($data,0,3),['CWS','FWS'],true))rejectRequest(503);
 header('Content-Type: application/x-shockwave-flash');
 header('Content-Length: '.strlen($data));
 echo $data;exit;
}
$id=arg('v');$part=partNumber(arg('p','1'));
if(!vid($id)||!$part)rejectRequest();
$v=$part===1&&isset($byid[$id])?$byid[$id]:getvideo($id);
$cid=videoCid($v,$part);
$vars=['aid'=>$v['aid']??'','cid'=>$cid,'vid'=>$cid,'page'=>$part,'p'=>$part,'autoplay'=>0,'danmaku'=>in_array(archiveDm(),['fixed','scroll'],true)?1:0];
if(substr($id,0,2)==='BV')$vars['bvid']=$id;
if(is_file(__DIR__.'/media/'.$id.'-'.$part.'.flv'))$vars['file']='media/'.$id.'-'.$part.'.flv';
elseif(!defined('BL_LAN')&&($src=preparedVideo($id,$part)))$vars['file']=$src;
$movie='flash10.php?movie='.$flash10;
?><!doctype html><html><head><meta charset="utf-8"><title><?=e($b['label'])?></title>
<link rel="stylesheet" href="css/flash.css"></head><body>
<object type="application/x-shockwave-flash" data="<?=$movie?>" width="100%" height="100%">
<param name="movie" value="<?=$movie?>">
<param name="flashvars" value="<?=e(http_build_query($vars,'','&',PHP_QUERY_RFC3986))?>">
<param name="allowScriptAccess" value="never"><param name="allowNetworking" value="internal">
<param name="allowFullScreen" value="true"><param name="bgcolor" value="#000000">
<p>Flash 10 unavailable. Choose HTML5 in TestLii.</p></object></body></html>
