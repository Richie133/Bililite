<?php defined('BL') or exit;?>
<div id="masthead-container">
<div id="masthead">
<a id="masthead-logo" href="index.php"><img src="img/bitlite.png" width="104" height="40" alt="BiliLite"></a>
<div id="masthead-utility">
 <a href="?view=videos"><?=tr('Browse','浏览')?></a>
 <a href="https://member.bilibili.com/platform/upload/video/frame" class="upload10"><?=tr('Upload','投稿')?></a>
 <?php if($identity):?><a href="?view=library"><?=e($identity['name'])?></a><?php else:?><a href="?view=login"><?=tr('Sign Up','注册')?></a><?php endif ?>
 <a href="?view=login"><?=$identity?tr('Account','账户'):tr('Sign In','登录')?></a>
</div>
<form id="masthead-search" action="index.php" method="get">
<input type="hidden" name="view" value="search">
<button type="submit"><?=tr('Search','搜索')?></button>
<div><input type="text" aria-label="<?=tr('Search videos','搜索视频')?>" name="q" maxlength="120" value="<?=e($q)?>"></div>
</form><div class="cl"></div></div></div>
