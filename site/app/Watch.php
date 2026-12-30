<?php defined('BL') or exit;
$v=$watchData;$part=$watchPart;
if(!empty($v['pages'])&&$part>count($v['pages']))$part=1;
if($part>1&&empty($v['pages']))echo '<p class="notice">'.tr('Part details unavailable. Try the official player.','暂时无法获取分集信息，请尝试官方播放器。').'</p>';
$src=original($v['id'],$part);
$follow=digits($v['mid'])?'https://space.bilibili.com/'.$v['mid']:$src;
?>
<h1 class="watchtitle" id="watching" data-item="<?=packed($v,$part)?>"><?=e(nameOf($v))?></h1>
<?php if($bitview):?>
<div class="bvByline"><a href="<?=getchan($v)?>"><b><?=e($v['author'])?></b></a>
<button class="yel_btn" data-store="subs" data-item="<?=packed($v)?>"><?=tr('Subscribe','订阅')?></button>
<span><?=datefmt($v)?></span></div>
<?php endif ?>
<div id="vtbl"><div id="vtbl_pl">
<?php $useFlash=arg('compat')!=='1'&&flashEnabled()&&flashReady($v['id'],$part);
if($useFlash)flashFrame($v['id'],$part);
elseif($basicWatch)require __DIR__.'/BasicPlayer.php';
else player($v,'full',$part);
if(!$basicWatch||$useFlash):?><p class="smallprint"><a href="index.php<?=linkto(['view'=>'watch','v'=>$id,'p'=>$part,'compat'=>1])?>"><?=tr('Basic player for older browsers','旧版浏览器基础播放器')?></a></p><?php endif ?><?php
if(flashEnabled()&&arg('compat')!=='1'):?><p class="smallprint"><?=!$useFlash?tr('No FLV for this part. Using HTML5.','此分集无 FLV，正在使用 HTML5。'):''?> <a href="?view=testlii">TestLii</a></p><?php endif ?>
<div class="actionbox">
<div class="ratingrow"><span style="float:right"><b><?=num($v['views'])?></b> <?=tr('views','次播放')?></span><?php stars($v,true);?></div>
<div class="actions"><a href="#share" id="showShare"><img src="img/share.gif" alt=""><?=tr('Share','分享')?></a><button data-store="favorites" data-item="<?=packed($v)?>"><img src="img/heart0.png" alt=""><?=tr('Favorite','收藏')?></button><button data-store="later" data-item="<?=packed($v)?>"><img src="img/pl0.png" alt=""><?=tr('Watch Later','稍后再看')?></button><a href="<?=e($src)?>" target="_blank" rel="noopener"><?=tr('Bilibili','哔哩哔哩')?></a></div>
<?php require __DIR__.'/Share.php';?>
</div>
<div class="comtabs"><button data-tab="comments" class="chosen"><?=tr('Commentary','评论')?></button><button data-tab="stats"><?=tr('Statistics','统计')?></button></div>
<div id="comments"><p><a href="<?=e($src)?>#reply" target="_blank" rel="noopener"><b><?=tr('Comment on Bilibili','在哔哩哔哩评论')?></b></a> · <a href="?view=login"><?=tr('Sign In','登录')?></a></p>
<div id="replies"></div><button id="loadReplies" data-aid="<?=e($v['aid'])?>"><?=tr('Load comments','加载评论')?> (<?=num($v['replies'])?>)</button></div>
<div id="stats" class="hidden"><p><?=num($v['views'])?> views · <?=num($v['likes'])?> likes · <?=num($v['replies'])?> comments · <?=duration($v['duration'])?></p><p><?=e($v['title'])?></p></div>
<p class="smallprint"><?php if(!$useFlash&&!$basicWatch):?><button id="official"><?=tr('Switch to Bilibili player','切换到哔哩哔哩播放器')?></button> · <?php endif ?><a href="<?=e($src)?>" target="_blank" rel="noopener"><?=tr('Open original','打开原视频')?></a></p>
</div>
<div id="vtbl_desc">
<?php if(!$bitview):?><div class="creator"><?=e($v['author'])?></div><?php else:?><div class="bvHeading"><?=tr('About this video','视频简介')?></div><?php endif ?>
<div class="description"><a href="<?=getchan($v)?>"><?=avatar($v,54)?></a>
<?php if(!$bitview):?><button title="Save a local subscription in this browser" class="yel_btn" data-store="subs" data-item="<?=packed($v)?>"><?=tr('Subscribe','订阅')?></button><?php endif ?>
<a class="ba" href="<?=getchan($v)?>"><?=e($v['author'])?></a><br><?=datefmt($v)?><br><a class="s" target="_blank" rel="noopener" href="<?=e($follow)?>"><?=tr('Follow on Bilibili','在哔哩哔哩关注')?></a>
<div class="cl"></div><p id="description"><?=nl2br(e($v['desc']))?></p><button data-more="description"><?=tr('More / less','展开或收起')?></button><hr>
<a href="#embedPanel" id="embedShortcut"><?=tr('Embed this video','嵌入视频')?></a>
<noscript><input aria-label="Bilibili embed code" readonly value="<?=e('<iframe width="640" height="360" src="'.e(embed($v['id'],$part)).'" allowfullscreen></iframe>')?>"></noscript>
</div>
<?php if(count($v['pages']??[])>1):?><div class="parts"><?php foreach($v['pages'] as $i=>$p):?><a href="<?=linkto(['view'=>'watch','v'=>$id,'p'=>$i+1])?>">P<?=$i+1?> <?=e($p['part'])?></a><br><?php endforeach ?></div><?php endif ?>
<section id="dmPane" class="hidden">
 <div class="sectionhead"><?=tr('Danmu list','弹幕列表')?> <small id="dmCount"></small></div>
 <div id="dmRows"></div>
 <div class="dmPages"><button id="dmPrev" type="button">‹ <?=tr('Previous','上一页')?></button>
 <button type="button" id="dmNow"><?=tr('Current time','当前时间')?></button>
 <button id="dmNext" type="button"><?=tr('Next','下一页')?> ›</button></div>
</section>
<div id="qlWatch" class="watch-passive-list"></div>
<h3><a href="<?=getchan($v)?>">▸ &nbsp;More From: <?=e($v['author'])?></a></h3>
<h3>▾ &nbsp;Related Videos</h3>
<div id="related" data-id="<?=e($v['id'])?>"><?php foreach(array_slice($catalog,0,6) as $x): if($v['id']===$x['id'])continue;?><div class="qlRelated" data-queue="<?=packed($x)?>"><a href="<?=watch($x)?>"><?php if(!$plain):?><img src="<?=e($x['pic'])?>" alt=""><?php endif ?><b><?=e(nameOf($x))?></b><small><?=num($x['views'])?> views</small></a></div><?php endforeach ?></div>
</div></div>
