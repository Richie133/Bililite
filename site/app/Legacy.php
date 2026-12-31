<?php
defined('BL') or exit;
// HTML 2 style navigation for pre-CSS browsers. No tables, images, scripts or cookies required.
$q=arg('q');$id=arg('v');$part=partNumber(arg('p','1'));$page=max(1,min(100,(int)arg('page','1')));
if(vid($q)){$id=$q;$q='';}
if(!$part||($id!==''&&!vid($id)))rejectRequest();
$items=$catalog;$next=false;$start=($page-1)*6;
if($q!==''&&!$id){
 $items=array_values(array_filter($catalog,static function($row)use($q){
  return stripos($row['en'].' '.$row['title'].' '.$row['author'],$q)!==false;
 }));
 if(!$items){$items=many(searchapi($q)['result']??[]);}
}
function oldLink($args){return 'legacy.php'.linkto($args);}
?><!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 2.0//EN">
<html><head><title>BiliLite - Basic</title></head><body>
<h1>BiliLite</h1>
<p><a href="legacy.php">Home</a> | <a href="legacy.php?page=2">More videos</a> | <a href="testlii.php">TestLii</a> | <a href="xl.php">TV</a></p>
<form method="GET" action="legacy.php"><p>Title or video ID
<input type="text" name="q" size="18" maxlength="100" value="<?=e($q)?>"> <input type="submit" value="Search"></p></form><hr>
<?php if($id):
 $v=$part===1&&isset($byid[$id])?$byid[$id]:getvideo($id);$args=['v'=>$id,'p'=>$part];?>
<h2><?=e($v['en']??$v['title'])?></h2>
<p><?=e($id)?> | <?=duration($v['duration'])?> | <?=num($v['views'])?> views</p>
<?php if(defined('BL_LAN')&&is_file(dirname(__DIR__,2).'/console/input/'.$id.'-'.$part.'.mp4')):?>
<p><a href="media/<?=$id?>-<?=$part?>.mp4">Open local MP4 in a media player</a></p>
<?php endif ?>
<?php if(flashEnabled()&&flashReady($id,$part)):?><p><a href="<?=runtimeName()==='Flash 10'?'flash10.php':'flash.php'?><?=linkto($args)?>">Open <?=runtimeName()?> player</a></p><?php endif ?>
<?php if(arg('play')==='1'):
 $stream=mediaURL($id,videoCid($v,$part));?>
<p><?php if($stream):?><a href="<?=e($stream)?>">Open MP4 in a media player</a><?php else:?>No public MP4 available.<?php endif ?></p>
<?php else:?><p><a href="<?=oldLink($args+['play'=>1])?>">Check for an MP4</a></p><?php endif ?>
<p><a href="<?=e(original($id,$part))?>">Bilibili original (requires a newer browser)</a></p>
<?php foreach(array_slice($v['pages']??[],0,50) as $i=>$item):?><a href="<?=oldLink(['v'=>$id,'p'=>$i+1])?>">Part <?=$i+1?></a> <?php endforeach ?>
<p><a href="<?=oldLink(['q'=>$q,'page'=>$page])?>">Back to list</a></p>
<?php else:?><h2><?=$q?'Search results':'Videos'?> - page <?=$page?></h2>
<?php if(count($items)<=$start):?><p>No videos here. Try a BV number.</p><?php endif ?>
<?php foreach(array_slice($items,$start,6) as $row):?><p><a href="<?=oldLink(['v'=>$row['id'],'q'=>$q,'page'=>$page])?>"><?=e($row['en']??$row['title'])?></a>
<br><?=duration($row['duration'])?> | <?=num($row['views'])?> views</p>
<?php endforeach ?>
<p><?php if($page>1):?><a href="<?=oldLink(['q'=>$q,'page'=>$page-1])?>">Previous</a> <?php endif ?>
<?php if($start+6<count($items)):?><a href="<?=oldLink(['q'=>$q,'page'=>$page+1])?>">Next</a><?php endif ?></p>
<?php endif ?><hr><p>Basic edition | <a href="index.php?layout=standard">Standard site</a></p>
</body></html>
