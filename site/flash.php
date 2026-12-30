<?php
define('BL',1);
define('BL_FLASH',true);
require __DIR__.'/app/security.php';
require __DIR__.'/app/base.php';
checkMethod(['GET','HEAD']);
$id=arg('v');$part=partNumber(arg('p','1'));
if(!vid($id)||!$part||!flashEnabled()||!flashReady($id,$part))rejectRequest(404,'Flash mode is unavailable. Open TestLii.');
$seconds=$part===1&&isset($byid[$id])?seconds($byid[$id]['duration']):0;
header('Content-Type: text/html; charset=utf-8');
?><!doctype html><html><head><title>BiliLite Flash</title><link rel="stylesheet" href="css/flash.css"></head><body>
<object type="application/x-shockwave-flash" data="Console8.swf?v=34" width="100%" height="100%">
<param name="movie" value="Console8.swf?v=34">
<param name="flashvars" value="clip=<?=$id?>&amp;part=<?=$part?>&amp;seconds=<?=$seconds?>&amp;skin=<?=$bv10?'bv10':($bitview?'bv09':'classic')?>">
<param name="allowScriptAccess" value="never">
<param name="allowNetworking" value="internal">
<param name="menu" value="false"><param name="bgcolor" value="#000000">
<p>Flash 8 unavailable. Select HTML5 in TestLii.</p>
</object></body></html>
