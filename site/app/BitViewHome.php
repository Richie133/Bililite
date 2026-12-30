<?php
defined('BL') or exit;
// BitView home_modules: h_recommended, h_beingwatched, h_featured, h_mostpop.
function bvEntry($video,$class){
 global $plain;
 $to=watch($video);?>
 <div class="<?=e($class)?>">
 <?php if(!$plain):?><div class="videoIconWrapperOuter"><div class="videoIconWrapperInner" data-queue="<?=packed($video)?>">
 <a href="<?=$to?>"><img alt="" width="128" height="72" src="<?=e($video['pic'])?>"><span class="video-time"><?=duration($video['duration'])?></span></a></div></div><?php else:?><span class="qlInline" data-queue="<?=packed($video)?>"></span><?php endif ?>
 <div class="feedmodule-singleform-info">
 <div class="vtitle"><a href="<?=$to?>" title="<?=e(nameOf($video))?>"><?=e(nameOf($video))?></a></div>
 <div class="vfacets"><?php if(!lab('noTimes')&&!($GLOBALS['bv10']&&$class==='normal-size-video')):?><?=datefmt($video)?><br><?php endif ?><?php if(lab('counts')!=='hidden'):?><?=viewsText($video['views'])?> <?=tr('views','次播放')?><br><?php endif ?><a href="<?=getchan($video)?>"><?=e(creatorName($video['author'],$video['mid']))?></a></div>
 </div></div>
<?php }
if($bv10){require __DIR__.'/Home2010.php';return;}
$blocks=[
 ['h_recommended',tr('Recommended for You','为你推荐'),0,8],
 ['h_beingwatched',tr('More Videos','更多视频'),8,4],
 ['h_featured',tr('Featured Videos','精选视频'),12,4],
 ['h_mostpop',tr('Most Popular','最受欢迎'),16,8]
];?>
<div id="homepage-main-content">
<?php if($identity):?><a href="#options" data-show="options"><?=tr('Add / Remove Modules','增删模块')?></a><?php endif ?>
<div id="options" class="hidden"></div><div id="modules">
<?php foreach($blocks as $block):list($key,$heading,$start,$count)=$block;?>
<div class="module homepage-content-block" id="homepage-content-block-<?=$key?>">
<div class="homepage-block-heading"><?php if($key==='h_recommended'):homeTabs($heading);else:?><a href="?view=videos<?=$start===8?'&amp;live=1':''?>"><span><?=$heading?></span></a><?php endif ?>
<span class="feedmodule-updown"><a href="#options" data-show="options"><?=tr('Edit','编辑')?></a>
<button data-move="up" title="Move up">&#9650;</button><button data-move="down" title="Move down">&#9660;</button></span></div>
<div class="homepage-sub-block-contents">
<?php foreach(($key==='h_recommended'?$pickedRows:array_slice($homeFeed,$start,$count)) as $i=>$entry):
 if($start===8)bvEntry($entry,$i===0?'super-large-video':'normal-size-video');
 elseif($start===16){?><div class="most-popular-block"><div class="mp-title"><a href="?view=videos&amp;c=<?=(int)$entry['cat']?>"><?=e($categories[$entry['cat']]??'Videos')?></a></div><?php bvEntry($entry,'normal-size-video');?></div><?php }
 else bvEntry($entry,'homepage-sponsored-video');
endforeach ?><div class="cl"></div></div></div>
<?php endforeach ?></div></div>
<div id="homepage-side-content">
<div class="signInBoxBorder"><div class="signInBoxContent">
<?php if($identity):?><a href="?view=library"><?=e($identity['name'])?></a>
<?php else:?><strong><?=tr('Personalize this homepage','个性化你的首页')?></strong><br><a href="?view=login"><?=tr('Sign In','登录')?></a> <?=tr('to connect your Bilibili profile.','关联哔哩哔哩账号。')?><?php endif ?>
</div></div>
<div class="homepage-side-block">
<div class="homepage-block-heading"><?=tr("What's New",'最新动态')?></div>
<div class="bvNews"><a href="xl.php"><img width="96" src="img/xl.png" alt="BiliLite XL"></a>
<b><a href="testlii.php">BiliLite XL</a></b><br><?=tr('Try the TV layout in TestLii.','在 TestLii 试用电视布局。')?></div>
<p><a href="legacy.php"><?=tr('Basic edition for older browsers','旧浏览器基础版')?></a></p>
</div>
<?php if(!lab('noDoodles')&&($_COOKIE['blny27']??'')!=='hide')require __DIR__.'/Banner.php';?>
<div class="homepage-side-block"><div class="homepage-block-heading"><?=tr('Spotlight','精选推荐')?></div>
<?php $spot=$homeFeed[9]??$homeFeed[0];player($spot,'mini');?><p><b><a href="<?=watch($spot)?>"><?=e(nameOf($spot))?></a></b></p></div>
<div class="homepage-side-block"><div class="homepage-block-heading"><?=tr('My Library','我的收藏')?></div>
<p><a href="?view=library">Favorites</a> &nbsp; <a href="?view=library&amp;tab=later">Watch Later</a> &nbsp; <a href="?view=library&amp;tab=history">History</a></p></div>
<div class="homepage-side-block"><div class="homepage-block-heading"><?=tr('Popular Searches','热门搜索')?></div>
<p id="hot"><a href="?view=videos&amp;q=Minecraft">Minecraft</a> · <a href="?view=videos&amp;q=初音未来">初音未来</a></p><button id="trending">Load trending searches</button></div>
</div>
