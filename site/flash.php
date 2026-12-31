<?php
define('BL',1);
define('BL_FLASH',true);
require __DIR__.'/app/security.php';
require __DIR__.'/app/base.php';
checkMethod(['GET','HEAD']);
$id=arg('v');$part=partNumber(arg('p','1'));
if(!vid($id)||!$part||runtimeName()!=='Flash 8'||!flashReady($id,$part))rejectRequest(404,'Flash mode is unavailable. Open TestLii.');
$seconds=$part===1&&isset($byid[$id])?seconds($byid[$id]['duration']):0;
$mikuPlayer=$flashSkin==='biliMiku';
$mode=$mikuPlayer?archiveDm():lab('danmu');
$hasNotes=$mikuPlayer||$flashSkin==='bv10'||nicoSkin($flashSkin);
$show=$hasNotes&&arg('flashdm',in_array($mode,['scroll','fixed'],true)?'1':'0')==='1';
$scroll=($mikuPlayer||nicoSkin($flashSkin))&&!$low&&arg('motion',$mode)==='scroll';
$notes='';
if($show){
 require_once __DIR__.'/app/danmu.php';
 $clip=$part===1&&isset($byid[$id])?$byid[$id]:getvideo($id);
 $rows=danmu(videoCid($clip,$part),true);
 $notes=flashNotes($rows??[]);
}
$hasNotes=$hasNotes&&(!nicoSkin($flashSkin)||arg('framed')!=='1');
header('Content-Type: text/html; charset=utf-8');
?><!doctype html><html><head><title>BiliLite Flash</title><link rel="stylesheet" href="css/flash.css?v=36"></head><body class="<?=$hasNotes?'withNotes':''?>">
<object type="application/x-shockwave-flash" data="Console8.swf?v=39" width="100%" height="100%">
<param name="movie" value="Console8.swf?v=39">
<param name="flashvars" value="clip=<?=$id?>&amp;part=<?=$part?>&amp;seconds=<?=$seconds?>&amp;skin=<?=$flashSkin?><?php if($notes!==''): ?>&amp;motion=<?=$scroll?'scroll':'fixed'?>&amp;notes=<?=$notes?><?php endif ?>">
<param name="allowScriptAccess" value="never">
<param name="allowNetworking" value="internal">
<param name="menu" value="false"><param name="bgcolor" value="#000000">
<p>Flash 8 unavailable. Select HTML5 in TestLii.</p>
</object>
<?php if($hasNotes): ?>
<div class="flashOptions">
 <?php if($show&&$notes===''): ?><?=is_null($rows)?tr('Danmu unavailable','弹幕不可用'):tr('No comments','暂无弹幕')?> · <?php endif ?>
 <a href="<?=linkto(['v'=>$id,'p'=>$part,'flashdm'=>$show?0:1])?>"><?=$show?tr('Hide danmu','关闭弹幕'):tr('Show danmu','开启弹幕')?></a>
 <?php if(($mikuPlayer||nicoSkin($flashSkin))&&!$low): ?> · <a href="<?=linkto(['v'=>$id,'p'=>$part,'flashdm'=>1,'motion'=>$scroll?'fixed':'scroll'])?>"><?=$scroll?tr('Fixed','静止'):tr('Scrolling','滚动')?></a><?php endif ?>
 <?=tr('(restarts video)','（重新播放）')?>
</div>
<?php endif ?>
</body></html>
