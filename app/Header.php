<?php defined('BL') or exit; ?>
<header class="n_head"><div class="pr_hd_wrapper">
<a href="index.php"><img src="img/logo.png" alt="BiliLite" id="hd_vidlii"></a>
<nav><ul><?php foreach($nav as $k=>$txt):?><a href="?view=<?=$k?>"<?=$active===$k?' id="pr_sel"':''?>><li><?=$txt?></li></a><?php endforeach ?></ul></nav>
<nav id="sm_nav"><a class="qlNav" href="?view=quicklist">QuickList <span class="qlCount"></span></a><a href="?view=library"><?=tr('My Account','我的收藏')?></a><a href="?view=help"><?=tr('Help','帮助')?></a><a href="?view=login"><?=$identity?tr('Connected','已连接'):tr('Sign In','登录')?></a><a href="#" data-pref="blcn" title="Switch language"><?=tr('中文','EN')?></a></nav>
<div class="pr_hd_bar"><button type="button" id="theme" title="Switch theme"><span class="moon">☾ <?=tr('Dark','深色')?></span><span class="sun">☀ <?=tr('Light','浅色')?></span></button><button type="button" id="cpu" aria-pressed="<?=$low?'true':'false'?>" title="<?=tr('Simplify playback and reduce CPU use','切换低功耗模式')?>"><?=tr('Low CPU','低功耗')?> <?=$low?tr('On','开'):tr('Off','关')?></button><form action="index.php" method="get">
<input type="hidden" name="view" value="search">
<input type="search" aria-label="Search videos, channels or paste a video link" name="q" class="search_bar" maxlength="120" value="<?=e($q)?>">
<select name="f" aria-label="Search type"><option value="all"><?=tr('All','全部')?></option><option value="videos" <?=arg('f')==='videos'?'selected':''?>><?=tr('Videos','视频')?></option><option value="channels" <?=arg('f')==='channels'?'selected':''?>><?=tr('Channels','频道')?></option></select>
<input type="submit" class="search_button" value="<?=tr('Search','搜索')?>"></form>
<a class="yel_btn" target="_blank" rel="noopener" href="https://member.bilibili.com/platform/upload/video/frame"><?=tr('Upload','投稿')?></a></div></div></header>
