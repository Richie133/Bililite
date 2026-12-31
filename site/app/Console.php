<?php
defined('BL') or exit;
// Plain links, a small page and no dependency on JSON, storage or JavaScript.
$id=arg('v');$q=arg('q');$part=partNumber(arg('p','1'));
$page=max(1,min(100,(int)arg('page','1')));
if(vid($q)){$id=$q;$q='';}
if(($id!==''&&!vid($id))||!$part)rejectRequest();
$v=null;$src='';$list=[];$live=false;$next=false;$more=[];
if($id!==''){
 $v=$byid[$id]??getvideo($id);
 if(($part>1||arg('parts')==='1')&&empty($v['pages'])&&isset($byid[$id]))$v=getvideo($id);
 $cid=videoCid($v,$part);
 $src=original($id,$part);
 if(arg('play')==='1'&&$cid!=='')$stream=mediaURL($id,$cid);
 if(arg('dm')==='1'&&$cid!==''){
  require __DIR__.'/danmu.php';
  $more=danmu($cid,true)??[];
 }
}else{
 if($q!==''){
  $batch=(int)floor(($page-1)/4)+1;
  $d=searchapi($q,$batch);
  $list=many($d['result']??[],20);
  if($list){
   $live=true;$offset=(($page-1)%4)*5;
   $next=count($list)>$offset+5||($d['numPages']??0)>$batch;
   $list=array_slice($list,$offset,5);
  }
 }
 if(!$live){
  $list=array_values(array_filter($catalog,static function($item)use($q){
   return $q===''||stripos($item['title'].' '.$item['en'].' '.$item['author'],$q)!==false;
  }));
  $next=count($list)>5*$page;
  $list=array_slice($list,5*($page-1),5);
 }
}
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html><head><title>BiliLite - PS3 / Wii</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="viewport" content="width=640">
<link rel="stylesheet" href="css/console.css?v=33"><link rel="stylesheet" href="css/basic.css"></head>
<body class="<?=$bitview?'tvBit':'tvClassic'?>"><div id="tv">
<div class="head"><a href="console.php"><img src="<?=$brandImage?>" alt="BiliLite" width="130" height="44"></a>
<a class="tab" href="console.php">Videos</a>
<a class="tab" href="testlii.php">TestLii</a>
<span>PS3 / Wii</span></div>
<form method="get" action="console.php"><input name="q" type="text" size="22" maxlength="100" value="<?=e($q)?>"> <input type="submit" value="Search"></form>
<?php if($v):?>
<h1><?=e(nameOf($v))?></h1>
<?php if($bitview):?><div class="tvByline"><?=e($v['author'])?> &middot; <?=num($v['views'])?> views</div><?php endif ?>
<?php if(arg('compat')==='1'||(oldChrome()&&arg('play')!=='1'&&!flashEnabled())):require __DIR__.'/BasicPlayer.php';?>
<?php elseif(arg('play')==='1'):?>
<?php if(!empty($stream)):?>
<p><a class="btn" href="<?=e($stream)?>">Open MP4</a> Use your device's video player.</p>
<?php else:?><p>A public MP4 is unavailable. Try the phone link.</p><?php endif ?>
<?php elseif(flashEnabled()&&flashReady($id,$part)):?>
<?php flashFrame($id,$part);?>
<?php else:?>
<?php if(flashEnabled()):?><p>Flash needs the PC companion or a prepared FLV. <a href="testlii.php">TestLii</a></p><?php endif ?>
<?php if($v['pic']&&!$plain):?><img class="poster" width="240" height="135" alt="" src="<?=e($v['pic'])?>"><?php endif ?>
<?php if(!$bitview):?><p><?=e($v['author'])?><br><?=duration($v['duration'])?> &middot; <?=num($v['views'])?> views</p><?php endif ?>
<?php endif ?>
<div class="clear"></div>
<?php $args=['v'=>$id,'p'=>$part]; ?>
<div class="bar">
<a href="console.php<?=linkto($args+['compat'=>1])?>">Basic player</a>
<a href="console.php<?=linkto($args+['play'=>1])?>">Try MP4</a>
<a href="console.php<?=linkto($args+['qr'=>1])?>#phone">Phone QR</a>
<a href="console.php<?=linkto($args+['dm'=>1])?>#notes">Danmu</a>
<a href="<?=e($src)?>">Bilibili</a>
<a href="console.php<?=linkto($args+['parts'=>1])?>">Parts</a></div>
<?php if(arg('parts')==='1'&&empty($v['pages'])):?><p>No additional parts available.</p><?php endif ?>
<?php if(arg('qr')==='1'):?>
<div id="phone"><a id="publicVideo" href="<?=e($src)?>"><?=e($src)?></a><div id="qr"></div>
<script type="text/javascript" src="js/qrcode.js"></script><script type="text/javascript" src="js/phone.js"></script></div>
<?php endif ?>
<?php if(arg('dm')==='1'):?>
<div id="notes"><?php if(!$more):?><p>No public timed comments available.</p><?php endif ?>
<?php foreach(array_slice($more,($page-1)*10,10) as $row):?><p><b><?=duration((int)($row[0]/1000))?></b> <?=e($row[3])?></p><?php endforeach ?>
<?php if($page>1):?><a class="btn" href="console.php<?=linkto($args+['dm'=>1,'page'=>$page-1])?>#notes">Previous</a><?php endif ?>
<?php if(count($more)>$page*10):?><a class="btn" href="console.php<?=linkto($args+['dm'=>1,'page'=>$page+1])?>#notes">Next</a><?php endif ?></div>
<?php endif ?>
<?php foreach(array_slice($v['pages']??[],0,50) as $i=>$item):?><a href="console.php<?=linkto(['v'=>$id,'p'=>$i+1])?>">P<?=$i+1?></a> <?php endforeach ?>
<?php else:?>
<?php if(!$list):?><p>No results here. Search by title or enter a BV number.</p><?php endif ?>
<?php foreach($list as $item):?>
<a class="row" href="console.php<?=linkto(['v'=>$item['id']])?>"><?php if(!$plain&&$item['pic']):?><img width="108" height="61" src="<?=e($item['pic'])?>" alt=""><?php endif ?>
<b><?=e(nameOf($item))?></b><br><small><?=duration($item['duration'])?> &middot; <?=e($item['author'])?></small></a>
<?php endforeach ?>
<div class="bar">
<?php if($page>1):?><a href="console.php<?=linkto(['q'=>$q,'page'=>$page-1])?>">Previous</a><?php endif ?>
Page <?=$page?> &middot; <?=$live?'Live':'Catalog'?>
<?php if($next&&$page<100):?><a href="console.php<?=linkto(['q'=>$q,'page'=>$page+1])?>">Next</a><?php endif ?>
</div><?php endif ?>
<p class="foot">Player: <?=arg('compat')==='1'?'Basic':(runtimeName())?> &middot; <a href="testlii.php">TestLii settings</a>
<?php if(!defined('BL_LAN')):?><a href="index.php?layout=standard">Main site</a><?php endif ?></p>
</div><?php if(flashEnabled()):?><script src="js/flash-check.js"></script><?php endif ?></body></html>
