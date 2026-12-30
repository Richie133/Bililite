<?php defined('BL') or exit; ?>
<div class="compactBar">
<a href="index.php"><img width="94" height="32" alt="BiliLite" src="img/logo.png"></a>
<?php foreach($nav as $k=>$txt):?><a href="?view=<?=$k?>"><?=$txt?></a><?php endforeach ?>
<form action="index.php" method="get"><input type="hidden" name="view" value="search">
<input type="search" name="q" value="<?=e($q)?>" aria-label="Search"><input type="submit" value="<?=tr('Search','搜索')?>"></form>
<a class="qlNav" href="?view=quicklist">QuickList <span class="qlCount"></span></a><a href="?view=library"><?=tr('My Account','我的收藏')?></a><a href="?view=login"><?=$identity?'Connected':'Sign In'?></a>
<a href="?view=testlii">TestLii</a>
<button type="button" id="theme"><?=tr('Theme','主题')?></button>
<button type="button" id="cpu" aria-pressed="<?=$low?'true':'false'?>">Low CPU <?=$low?'On':'Off'?></button>
</div>
