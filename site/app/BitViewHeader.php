<?php defined('BL') or exit; ?>
<div id="bvMasthead">
 <a class="bvMark" href="index.php"><img width="104" height="40" src="img/bitlite.png" alt="BiliLite"></a>
 <form class="bvSearch" action="index.php" method="get">
  <input type="hidden" name="view" value="search">
  <input class="bvTerm" type="text" aria-label="<?=tr('Search videos or paste a video link','搜索视频或粘贴视频链接')?>" name="q" maxlength="120" value="<?=e($q)?>">
  <select name="f" aria-label="<?=tr('Search type','搜索类型')?>"><option value="all"><?=tr('All','全部')?></option><option value="videos" <?=arg('f')==='videos'?'selected':''?>><?=tr('Videos','视频')?></option><option value="channels" <?=arg('f')==='channels'?'selected':''?>><?=tr('Channels','频道')?></option></select>
  <button type="submit"><?=tr('Search','搜索')?></button>
 </form>
 <div class="bvBrowse"><a href="?view=videos"><?=tr('Browse','浏览')?></a><a href="https://member.bilibili.com/platform/upload/video/frame" target="_blank" rel="noopener noreferrer"><?=tr('Upload','投稿')?></a></div>
 <div class="bvUser"><a href="?view=library"><?=tr('My Account','我的收藏')?></a><a href="?view=login"><?=$identity?tr('Connected','已连接'):tr('Sign In','登录')?></a><a href="?view=help"><?=tr('Help','帮助')?></a></div>
 <div class="cl"></div>
 <div class="bvNav">
  <div class="bvPrefs"><a href="?view=testlii">TestLii</a>
  <button type="button" id="theme"><span class="moon"><?=tr('Dark','深色')?></span><span class="sun"><?=tr('Light','浅色')?></span></button>
  <button type="button" id="cpu" aria-pressed="<?=$low?'true':'false'?>"><?=tr('Low CPU','低功耗')?> <?=$low?tr('On','开'):tr('Off','关')?></button>
  <a href="#" data-pref="blcn"><?=tr('中文','EN')?></a></div>
  <?php foreach($nav as $key=>$label):?><a href="?view=<?=$key?>"<?=$active===$key?' class="selected" aria-current="page"':''?>><?=$label?></a><?php endforeach ?>
 </div>
</div>
