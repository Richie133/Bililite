<?php defined('BL') or exit;
// Adaptation of BitView's 2010 home layout and h_recommended / h_mostpop modules.
?>
<div id="homepage-main-content">
<?php if(!$identity&&!lab('guest')&&!lab('hidePromo')):?>
<div id="iyt-login-suggest-box"><div class="yt-alert yt-alert-promo">
<button type="button" id="closePromo" title="Dismiss">×</button>
<div class="yt-alert-content"><div class="signup-promo-message"><?=tr('Join BiliLite for a more personal experience!','加入 BiliLite，享受个性化体验！')?></div>
<a class="yel_btn" href="?view=login"><?=tr('Connect your account','关联账户')?></a>
<span><?=tr('Already on Bilibili?','已有哔哩哔哩账号？')?> <a href="?view=login"><?=tr('Sign In','登录')?></a></span>
</div></div></div>
<?php endif ?>
<div id="options" class="hidden"></div>
<div id="modules">
<?php foreach(['h_recommended'=>tr('Recommended for You','为你推荐'),'h_mostpop'=>tr('Most Popular','最受欢迎')] as $key=>$heading):?>
<div class="module homepage-content-block" id="homepage-content-block-<?=$key?>">
<div class="homepage-block-heading"><?php if($key==='h_recommended'):homeTabs($heading);else:?><a href="?view=videos"><span><?=$heading?></span></a><?php endif ?>
<span class="feedmodule-updown"><?php if($key==='h_recommended'):?><span id="homeViews"><button type="button" id="listView" aria-pressed="false" aria-label="<?=tr('List view','列表视图')?>" title="<?=tr('List view','列表视图')?>"></button><button type="button" id="gridView" aria-pressed="true" aria-label="<?=tr('Grid view','网格视图')?>" title="<?=tr('Grid view','网格视图')?>"></button></span><?php endif ?><a href="#options" data-show="options"><?=tr('Edit','编辑')?></a><button data-move="up" title="Move up">▲</button><button data-move="down" title="Move down">▼</button></span></div>
<div class="homepage-sub-block-contents">
<?php if($key==='h_recommended'){
 foreach($pickedRows as $entry)bvEntry($entry,'homepage-sponsored-video');
}else{
 $top=$homeFeed;
 usort($top,function($a,$b){return $b['views']<=>$a['views'];});
 $used=[];
 foreach($top as $entry){
  $cat=$entry['cat'];if(isset($used[$cat]))continue;
  $used[$cat]=1;?>
  <div class="most-popular-block"><div class="mp-title"><a href="?view=videos&amp;c=<?=(int)$cat?>"><?=e($categories[$cat]??'Videos')?></a></div><?php bvEntry($entry,'normal-size-video');?></div>
 <?php if(count($used)>=8)break;}
}?>
<div class="cl"></div></div></div>
<?php endforeach ?></div></div>
<div id="homepage-side-content">
<?php foreach([tr('Spotlight Videos','焦点视频'),tr('Featured Videos','精选视频')] as $idx=>$title):?>
<div class="homepage-side-block spotlight10">
<div class="homepage-block-heading"><?=$title?></div>
<?php if(!$idx):?><h3><?=tr('BiliLite Picks','编辑推荐')?></h3>
<p><?=tr('Animation, games and more from Bilibili creators.','来自哔哩哔哩创作者的动画、游戏等精选视频。')?></p><div class="guest-editor-profile-link"><?=tr('Presented by','推荐者')?> <a href="?view=help">BiliLite</a></div><?php endif ?>
<?php foreach(array_slice($homeFeed,8+4*$idx,4) as $entry)bvEntry($entry,'normal-size-video');?>
<div class="cl"></div></div>
<?php endforeach ?>
<div class="homepage-side-block"><div class="homepage-block-heading"><?=tr("What's New",'最新动态')?></div>
<a href="?view=testlii#labs">TestLii</a> · <a href="?view=library">My Library</a> · <a href="xl.php">BiliLite XL</a></div>
</div>
