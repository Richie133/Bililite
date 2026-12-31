<?php defined('BL') or exit;
$v=$watchData;$part=$watchPart;
if(!empty($v['pages'])&&$part>count($v['pages']))$part=1;
if($part>1&&empty($v['pages']))echo '<p class="notice">'.tr('Part details unavailable. Try the official player.','暂时无法获取分集信息，请尝试官方播放器。').'</p>';
$src=original($v['id'],$part);
$follow=digits($v['mid'])?'https://space.bilibili.com/'.$v['mid']:$src;
?>
<?php if($bv10):?><div id="watch-headline-container"><div id="watch-headline"><?php endif ?>
<?php if($bili10):?><div class="eraHeadline"><div class="eraUploader">
<a class="upFace" href="<?=getchan($v)?>"><?=avatar($v,73)?></a>
<a href="<?=getchan($v)?>"><?=e(creatorName($v['author'],$v['mid']))?></a><hr>
<a href="<?=e($follow)?>"><?=tr('Follow on Bilibili','在哔哩哔哩关注')?></a><br>
<a class="spaceMore" href="<?=getchan($v)?>">space..</a></div><div class="eraHeadlineMain"><?php endif ?>
<h1 class="watchtitle" id="watching" data-item="<?=packed($v,$part)?>"><?=e(nameOf($v))?></h1>
<?php if($era):?>
<div class="eraBy"><a href="index.php"><?=tr('Home','主页')?></a> &gt; <a href="?view=videos&amp;c=<?=(int)($v['cat']??0)?>"><?=e(eraCats()[$v['cat']??0]??tr('Video','视频'))?></a> &gt;
<?php if(!lab('noTimes')):?><?=eraDate($v)?><?php endif ?>　<a href="<?=getchan($v)?>"><?=e(creatorName($v['author'],$v['mid']))?></a> <?=tr('submitted','投稿')?>　<?php if(lab('counts')!=='hidden'):?><?=tr('Plays','点击')?> <?=viewsText($v['views'])?><?php endif ?>　<?php if($bili10):?><a href="#share" id="eraFav" title="<?=tr('Favorite','收藏此视频')?>"><?=tr('Save','收藏')?></a><?php endif ?><a href="#embedPanel" id="eraEmbed" title="<?=tr('Share video','分享视频')?>"><?=tr('Embed','转到论坛')?></a></div>
<?php if($bili10):?></div></div><?php endif ?>
<?php elseif($bv10):?>
<div id="watch-headline-user-info">
 <a id="watch-username" href="<?=getchan($v)?>"><strong><?=e(creatorName($v['author'],$v['mid']))?></strong></a>
 <button id="watch-video-count" data-panel="watch-more-from-user" aria-expanded="false" aria-controls="watch-more-from-user"><?=tr('Videos','视频')?> <i class="yt-uix-expander-arrow"></i></button>
 <button class="yel_btn" id="subscribeDiv" data-store="subs" data-item="<?=packed($v)?>"><?=tr('Subscribe','订阅')?></button>
</div>
<div id="watch-more-from-user" class="hidden">
 <?php foreach($homeFeed as $extra)if($extra['mid']===$v['mid']&&$extra['id']!==$v['id']):?><a href="<?=watch($extra)?>"><?=e(nameOf($extra))?></a> · <?php endif ?>
 <a href="<?=getchan($v)?>"><?=tr('More videos from','更多视频')?> <?=e(creatorName($v['author'],$v['mid']))?></a>
</div></div></div>
<?php elseif($bitview):?>
<div class="bvByline"><a href="<?=getchan($v)?>"><b><?=e(creatorName($v['author'],$v['mid']))?></b></a>
<button class="yel_btn" data-store="subs" data-item="<?=packed($v)?>"><?=tr('Subscribe','订阅')?></button>
<span><?=datefmt($v)?></span></div>
<?php endif ?>
<?php $useFlash=arg('compat')!=='1'&&flashEnabled()&&flashReady($v['id'],$part);
$nico=$useFlash?(runtimeName()==='Flash 8'&&nicoSkin($flashSkin)):(!$basicWatch&&!$low&&nicoSkin($htmlSkin));
$bili=!$useFlash&&!$basicWatch&&!$low&&archiveChoice($htmlSkin);
$ten=$useFlash&&runtimeName()==='Flash 10';
if($ten){echo '<div class="tenStage">';flashFrame($id,$part);echo '</div>';}
elseif($bili)require __DIR__.'/Bili.php';
elseif($nico)require __DIR__.'/Nico.php';?>
<div id="vtbl"><div id="vtbl_pl">
<?php if(!$nico&&!$bili&&!$ten){
if($useFlash)flashFrame($v['id'],$part);
elseif($basicWatch)require __DIR__.'/BasicPlayer.php';
else player($v,'full',$part);
}
if($era):?></div>
<?php if($bili10):?><div class="eraTags"><a href="?view=tags"><b>Tag</b></a>　<?php eraTagLinks(array_values(array_filter(eraTags(),function($tag)use($v){return stripos($v['title'],$tag)!==false;})));?><a href="?view=videos&amp;c=<?=(int)($v['cat']??0)?>"><?=e(eraCats()[$v['cat']??0]??tr('Video','视频'))?></a></div><?php endif ?>
<?php if($v['desc']!==''):?><div class="eraIntro"><p id="eraIntro"><?=nl2br(e(lab('cleanDesc')?preg_replace('~https?://[^\s]+~i','',$v['desc']):$v['desc']))?></p>
<button data-more="eraIntro"><?=tr('More / less','展开或收起')?></button></div><?php endif ?>
<div class="eraDiscussion">
<?php endif;
if($bv10){
 require __DIR__.'/Watch2010.php';
 if(!$nico&&!$bili&&!$basicWatch&&!$useFlash)danmuBar();
}
if(!$basicWatch||$useFlash):?><p class="smallprint"><a href="index.php<?=linkto(['view'=>'watch','v'=>$id,'p'=>$part,'compat'=>1])?>"><?=tr('Basic player for older browsers','旧版浏览器基础播放器')?></a></p><?php endif ?><?php
if(flashEnabled()&&arg('compat')!=='1'):?><p class="smallprint"><?php if($useFlash):?><a href="<?=linkto(['view'=>'watch','v'=>$id,'p'=>$part,'player'=>'html','layout'=>'standard'])?>"><?=tr('Use HTML5 for this video','本视频使用 HTML5')?></a> · <?php endif ?><?=!$useFlash?tr('No FLV for this part. Using HTML5.','此分集无 FLV，正在使用 HTML5。'):''?> <a href="?view=testlii">TestLii</a></p><?php endif ?>
<?php if(!$useFlash&&lab('captions')!=='off'&&videoCid($v,$part)):?>
<div id="captionTools" data-id="<?=e($v['id'])?>" data-cid="<?=videoCid($v,$part)?>" data-auto="<?=(int)(lab('captions')==='auto')?>">
<button id="ccShow" aria-pressed="false">CC</button> <button id="ccRead"><?=tr('Transcript','字幕文本')?></button> <span id="ccStatus" role="status"></span><div id="ccList" class="hidden"></div></div>
<?php endif ?>
<?php if(!$bv10):?>
<div class="actionbox">
<div class="ratingrow"><?php if(lab('counts')!=='hidden'):?><span class="watchViews" style="float:right"><b><?=viewsText($v['views'])?></b> <?=tr('views','次播放')?></span><?php endif;if($miku):?><button id="watch-like" type="button" aria-pressed="false"><?=tr('Vote up','顶一下')?></button> <button id="watch-unlike" type="button" aria-pressed="false"><?=tr('Vote down','踩一下')?></button> <span id="myVote"></span> <small><?=tr('On this browser','本机评分')?></small><?php else:stars($v,true);endif;?></div>
<div class="actions"><a href="#share" id="showShare"><img src="img/share.gif" alt=""><?=tr('Share','分享')?></a><button data-store="favorites" data-item="<?=packed($v)?>"><img src="img/heart0.png" alt=""><?=tr('Favorite','收藏')?></button><button data-store="later" data-item="<?=packed($v)?>"><img src="img/pl0.png" alt=""><?=tr('Watch Later','稍后再看')?></button><a href="<?=e($src)?>" target="_blank" rel="noopener"><?=tr('Bilibili','哔哩哔哩')?></a></div>
<?php require __DIR__.'/Share.php';?>
</div>
<?php endif ?>
<?php if(!lab('noComments')):?>
<?php if($bv10):?><div id="watch-discussion"><h3><?=tr('All Comments','所有评论')?> <span>(<?=num($v['replies'])?>)</span></h3><?php else:?><div class="comtabs"><button data-tab="comments" class="chosen"><?=tr('Commentary','评论')?></button><button data-tab="stats"><?=tr('Statistics','统计')?></button></div><?php endif ?>
<div id="comments"><p><a href="<?=e($src)?>#reply" target="_blank" rel="noopener"><b><?=tr('Comment on Bilibili','在哔哩哔哩评论')?></b></a> · <a href="?view=login"><?=tr('Sign In','登录')?></a></p>
<div id="replies"></div><button id="loadReplies" data-aid="<?=e($v['aid'])?>"><?=tr('Load comments','加载评论')?> (<?=num($v['replies'])?>)</button></div>
<?php if($bv10):?></div><?php else:?><div id="stats" class="hidden"><p><?=num($v['views'])?> views · <?=num($v['likes'])?> likes · <?=num($v['replies'])?> comments · <?=duration($v['duration'])?></p><p><?=e($v['title'])?></p></div><?php endif ?>
<?php endif ?>
<p class="smallprint"><?php if($bv10||lab('popout')):?><a id="popPlayer" href="embed.php<?=linkto(['v'=>$id,'p'=>$part])?>" target="_blank" rel="noopener">Pop out</a> · <?php endif ?><?php if(!$useFlash&&!$basicWatch):?><button id="official"><?=tr('Switch to Bilibili player','切换到哔哩哔哩播放器')?></button> · <?php endif ?><a href="<?=e($src)?>" target="_blank" rel="noopener"><?=tr('Open original','打开原视频')?></a></p>
</div>
<div id="vtbl_desc">
<?php if(!$bv10):?><?php if(!$bitview):?><div class="creator"><?=e(creatorName($v['author'],$v['mid']))?></div><?php else:?><div class="bvHeading"><?=tr('About this video','视频简介')?></div><?php endif ?>
<?php require __DIR__.'/AboutVideo.php';endif;?>
<?php if(count($v['pages']??[])>1):?><div class="parts"><?php foreach($v['pages'] as $i=>$p):?><a href="<?=linkto(['view'=>'watch','v'=>$id,'p'=>$i+1])?>">P<?=$i+1?> <?=e($p['part'])?></a><br><?php endforeach ?></div><?php endif ?>
<section id="dmPane" class="hidden">
 <div class="sectionhead"><?=tr('Danmu list','弹幕列表')?> <small id="dmCount"></small></div>
 <div id="dmRows"></div>
 <div class="dmPages"><button id="dmPrev" type="button">‹ <?=tr('Previous','上一页')?></button>
 <button type="button" id="dmNow"><?=tr('Current time','当前时间')?></button>
 <button id="dmNext" type="button"><?=tr('Next','下一页')?> ›</button></div>
</section>
<div id="qlWatch" class="watch-passive-list"></div>
<?php if(!$bv10):?><h3><a href="<?=getchan($v)?>">▸ &nbsp;<?=tr('More From','更多投稿')?> <?=e(creatorName($v['author'],$v['mid']))?></a></h3>
<h3>▾ &nbsp;<?=tr('Related Videos','相关视频')?></h3><?php else:?><h4><?=tr('Suggestions','推荐视频')?></h4><?php endif ?>
<div id="related" aria-label="Related videos" data-id="<?=e($v['id'])?>"><?php foreach(array_slice($homeFeed,0,7) as $x): if($v['id']===$x['id']||(lab('relatedYear')&&pastCutoff($x['date'])))continue;?><div class="qlRelated" data-queue="<?=packed($x)?>"><a href="<?=watch($x)?>"><?php if(!$plain):?><img src="<?=e($x['pic'])?>" alt=""><?php endif ?><b><?=e(nameOf($x))?></b><?php if($bv10):?><small><?=e(creatorName($x['author'],$x['mid']))?></small><?php if(!$plain):?><span class="video-time"><?=duration($x['duration'])?></span><?php endif;endif ?><?php if(lab('counts')!=='hidden'):?><small><?=viewsText($x['views'])?> views</small><?php endif ?></a></div><?php endforeach ?></div>
</div></div>
