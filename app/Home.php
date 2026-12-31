<?php defined('BL') or exit; $feat=$homeFeed[9]??$homeFeed[0];?>
<section class="h_l">
<div class="custom"><a href="#options" data-show="options"><img src="img/addh.png" alt="+"> <?=tr('Add / Remove Modules','增删模块')?></a></div>
<div id="options" class="hidden"></div>
<div id="modules">
<?php moduleBox('recommended',tr('Recommended Videos','推荐视频'),'rec','#edede9',$pickedRows);
moduleBox('featured',tr('Featured Videos','精选视频'),'ft','#dceaff',array_slice($homeFeed,8,8));
moduleBox('popular',tr('More Videos','更多视频'),'pop','#f9dbd5',array_slice($homeFeed,16,8));?>
</div></section>
<aside class="h_r">
<?php if($bitview):?><div class="bvHeading"><?=tr('Spotlight','精选推荐')?></div><?php endif ?>
<div class="spot"><?php player($feat,'mini');?><div class="spotinfo"><?=avatar($feat,49)?><a class="ba" href="<?=watch($feat)?>"><?=e(nameOf($feat))?></a><br><?php stars($feat)?></div></div>
<?php if($bitview&&($_COOKIE['blny27']??'')!=='hide')require __DIR__.'/Banner.php';
sidebox(tr('My Library','我的收藏'),'<div class="links"><a href="?view=library"><i class="lib-fav" aria-hidden="true"></i>Favorites</a><a href="?view=library&amp;tab=subs"><i class="lib-subs" aria-hidden="true"></i>Subscriptions</a><a href="?view=library&amp;tab=history"><i class="lib-history" aria-hidden="true"></i>Watch history</a><a href="?view=library&amp;tab=later"><i class="lib-later" aria-hidden="true"></i>Watch later</a><a href="https://message.bilibili.com/"><i class="lib-mail" aria-hidden="true"></i>Bilibili inbox</a><a class="center" href="?view=login">Sign in with Bilibili</a></div>');
sidebox(tr('Popular Searches','热门搜索'),'<div id="hot"><a href="?view=videos&amp;q=Minecraft">Minecraft</a> · <a href="?view=videos&amp;q=初音未来">初音未来</a> · <a href="?view=videos&amp;q=动画">动画</a></div><p><button id="trending">Load trending searches</button></p>');
sidebox(tr('Quick Links','快捷方式'),'<a href="?view=videos&amp;live=1">Discover live videos</a><br><a href="#" data-pref="blplain">'.($plain?'Show thumbnails':'Text only').'</a>');?>
</aside>
