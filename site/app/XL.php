<?php
defined('BL') or exit;
// Server-rendered adaptation of yt2009/xl. No Flash bridge, trackers or external scripts.
$menu=['featured'=>tr('Featured','精选'),'date'=>tr('Most Recent','最新'),'views'=>tr('Most Viewed','最多播放'),'likes'=>tr('Top Rated','最高评分'),'replies'=>tr('Most Discussed','最多评论')];
$mode=arg('sort','featured');if(!isset($menu[$mode]))$mode='featured';
$q=arg('q');$id=arg('v');$part=partNumber(arg('p','1'));$page=min(100,max(1,(int)arg('page','1')));
if($id===''&&($direct=xlVideoLink($q))){[$id,$part]=$direct;$q='';$page=1;}
if(($id!==''&&!vid($id))||!$part)rejectRequest();
$items=$catalog;$remote=false;$next=false;$unavailable=false;
if($q!==''&&$id===''){
 $batch=intdiv($page-1,4)+1;$search=xlSearch($q,$batch);$unavailable=$search===null;
 $matches=many($search['result']??[],20);
 if($matches){$items=$matches;$remote=true;$next=($search['numPages']??0)>$batch;}
 else{
  $terms=preg_split('/[\s\p{P}]+/u',$q,-1,PREG_SPLIT_NO_EMPTY)?:[$q];
  $items=array_values(array_filter($catalog,static function($entry)use($terms){
   $text=$entry['title'].' '.$entry['author'].' '.($entry['en']??'');
   foreach($terms as $word)if(stripos($text,$word)===false)return false;
   return true;
  }));
 }
}
if($mode!=='featured')usort($items,static function($a,$b)use($mode){return $b[$mode]<=>$a[$mode];});
$start=($remote?(($page-1)%4):($page-1))*5;
$next=$page<100&&($next||count($items)>$start+5);
$opts=['sort'=>$mode,'page'=>$page,'q'=>$q];
function xlurl($params){return 'xl.php'.linkto($params+$GLOBALS['opts']);}
$clip=null;$isFlash=false;$xlBili=false;$src='';
if($id!==''){
 $clip=$part===1&&isset($byid[$id])?$byid[$id]:getvideo($id);
 $isFlash=flashEnabled()&&flashReady($id,$part);
 $xlBili=!$isFlash&&archiveChoice($htmlSkin)&&!$low&&!oldChrome()&&!consoleBrowser($_SERVER['HTTP_USER_AGENT']??'')&&!defined('BL_LAN')&&arg('compat')!=='1';
 if($xlBili){require_once __DIR__.'/render.php';$view='watch';}
 if(!$isFlash&&!$xlBili&&arg('play')==='1'){
  if((oldChrome()||!defined('BL_LAN'))&&preparedVideo($id,$part))$src=preparedVideo($id,$part);
  elseif(defined('BL_LAN')&&is_file(dirname(__DIR__,2).'/console/input/'.$id.'-'.$part.'.mp4'))$src='media/'.$id.'-'.$part.'.mp4';
  elseif(defined('BL_LAN'))$src=preparedVideo($id,$part);
  elseif($cid=videoCid($clip,$part))$src=mediaURL($id,$cid);
 }
}
?><!doctype html>
<html lang="<?=$cn?'zh-CN':'en'?>"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=$clip?e(nameOf($clip)).' - ':''?>BiliLite XL</title>
<link rel="stylesheet" href="css/xl.css?v=39"><?php if($xlBili):?><link rel="stylesheet" href="vlPlayer/skins/bili/skin.css?v=39"><?php endif ?></head>
<body><div class="xl-view-site-browse_site">
<a class="xl-view-default-logo" href="xl.php"><img src="img/xl.png" alt="BiliLite XL"></a>
<div class="xl-view-default-browse-buttons">
<?php foreach($menu as $key=>$label):?><a class="xl-view-menuitem<?=$mode===$key&&$q===''?' active':''?>" href="xl.php?sort=<?=$key?>"><?=$label?></a><?php endforeach ?>
<a id="xlFind" class="xl-view-menuitem special<?=$q!==''?' active':''?>" href="#term"><?=tr('Search','搜索')?></a>
<a class="xl-view-menuitem" href="index.php?view=testlii#players">TestLii</a>
<a class="xl-view-menuitem" href="<?=$xl?'index.php?view=testlii#xlSetting':(defined('BL_LAN')?'console.php?layout=standard':'index.php?layout=standard')?>"><?=tr('Exit XL','退出 XL')?></a>
</div>
<div class="xl-view-default-video-container">
<form action="xl.php" method="get" class="xlSearch"><input id="term" type="text" name="q" maxlength="120" value="<?=e($q)?>" aria-label="Search"><button type="submit"><?=tr('Search','搜索')?></button></form>
<h1 class="xl-view-default-title"><?=e($clip?nameOf($clip):($q!==''?($remote?tr('Results','搜索结果'):tr('Catalog search','本地搜索')):$menu[$mode]))?></h1>
<?php if(!$clip):?>
<div class="xl-view-default-videos">
<?php if($page>1):?><a class="paddle up" href="<?=xlurl(['page'=>$page-1])?>">&#9650; <?=tr('Previous','上一页')?></a><?php endif ?>
<?php if(!$items||$start>=count($items)):?><div class="xlEmpty" role="status">
<p><?=$unavailable?tr('Live search is unavailable. No local matches on this page.','在线搜索暂不可用，本页暂无本地结果。'):tr('No more matches. Try a title, creator or BV number.','没有更多结果，请尝试标题、作者或 BV 号。')?></p>
<a href="<?=xlurl(['page'=>1])?>"><?=tr('Try again','重新搜索')?></a>
<?php if($q!==''):?><a href="https://search.bilibili.com/all?keyword=<?=rawurlencode($q)?>" rel="noreferrer"><?=tr('Search on Bilibili','在哔哩哔哩搜索')?></a><?php endif ?>
</div><?php endif ?>
<?php foreach(array_slice($items,$start,5) as $pos=>$item):?>
<a class="xl-view-default-videolist index-<?=$pos+1?>" href="<?=xlurl(['v'=>$item['id']])?>">
<?php if(!$plain&&$item['pic']):?><img src="<?=e($item['pic'])?>" alt=""><?php endif ?>
<span class="xl-view-browsethumb-title"><?=e(nameOf($item))?></span>
<small><?=e($item['author'])?> &nbsp; &#183; &nbsp; <?=num($item['views'])?> <?=tr('views','次播放')?></small>
<b><?=duration($item['duration'])?></b></a>
<?php endforeach ?>
<?php if($next):?><a class="paddle down" href="<?=xlurl(['page'=>$page+1])?>"><?=tr('Next','下一页')?> &#9660;</a><?php endif ?>
</div>
<?php else:?>
<div class="xlStage">
<?php if($xlBili):player($clip,'full',$part,true);
 elseif($isFlash):flashFrame($id,$part);
elseif($src):?><video id="xlMovie" controls autoplay playsinline src="<?=e($src)?>"><a href="<?=e($src)?>">MP4</a></video>
<?php elseif(oldChrome()&&arg('play')==='1'):?><a class="fail" href="console.php<?=linkto(['v'=>$id,'p'=>$part,'compat'=>1])?>">Basic player</a>
<?php elseif(arg('play')==='1'):?><iframe title="Bilibili" frameborder="0" allowfullscreen src="<?=e(embed($id,$part))?>"></iframe>
<?php else:?><a class="xlPlay" href="<?=xlurl(['v'=>$id,'p'=>$part,'play'=>1])?>"><?php if(!$plain&&$clip['pic']):?><img src="<?=e($clip['pic'])?>" alt=""><?php endif ?><strong>&#9654; <?=tr('Play','播放')?></strong></a>
<?php endif ?></div>
<div class="xlControls"><a id="xlBack" href="<?=xlurl([])?>">&#9664;&#xfe0e; <?=tr('Back','返回')?></a>
<?php if($xlBili||$src):?><button id="xlFull" type="button"><?=tr('Fullscreen','全屏')?></button><?php endif ?>
<a href="index.php?view=testlii#players"><?=runtimeName()?> &#9662;</a>
<?php if($isFlash||$xlBili):?><a href="<?=xlurl(['v'=>$id,'p'=>$part,'player'=>'html','compat'=>1,'play'=>1])?>"><?=tr('Basic','基础')?></a><?php endif ?>
<?php if($part>1):?><a href="<?=xlurl(['v'=>$id,'p'=>$part-1])?>">P<?=$part-1?></a><?php endif ?>
<?php if(!empty($clip['pages'][$part])):?><a href="<?=xlurl(['v'=>$id,'p'=>$part+1])?>">P<?=$part+1?></a><?php endif ?>
<?php if($xlBili):?><span id="dmBar"><select id="dmMode" aria-label="Danmu"><option value="off"><?=tr('Danmu off','关弹幕')?></option><option value="scroll"><?=tr('Scrolling','滚动')?></option><option value="fixed"><?=tr('Fixed','固定')?></option><option value="list"><?=tr('List only','仅列表')?></option></select> <small id="dmStatus" role="status"></small></span><?php endif ?>
<a href="console.php<?=linkto(['v'=>$id,'p'=>$part,'dm'=>1])?>#notes"><?=tr('Danmu','弹幕')?></a>
<?php if(!$xlBili):?><a href="<?=e(original($id,$part))?>">Bilibili</a><?php endif ?></div>
<?php if(flashEnabled()&&!$isFlash):?><div class="xlHint">No FLV available. Using HTML5.</div><?php endif ?>
<?php endif ?></div>
<div class="xlFoot"><?=$clip?tr('OK · Play / pause   |   ← → 10s   |   ↓ Controls','确认键 播放/暂停　左右 快进/退　下 设置'):tr('Arrows to move · Enter to select','方向键选择 · 回车确认')?> <span><?=$clip?e($clip['author']):tr('Page ','第 ').$page?></span></div>
</div>
<?php if($xlBili):?>
<script src="js/site.js?v=35"></script><script src="js/jquery.js"></script><script src="vlPlayer/main19.js?v=31"></script>
<script src="vlPlayer/skins/bili/skin.js?v=39"></script><script src="vlPlayer/skins/bili/comments.js?v=39"></script><script src="js/watch.js?v=39"></script>
<?php endif ?>
<?php if($isFlash):?><script src="js/flash-check.js"></script><?php endif ?>
<script src="js/xl.js?v=39"></script></body></html>
