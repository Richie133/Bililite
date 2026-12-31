<?php defined('BL') or exit;
$eraMenu=['home'=>['index.php',tr('Home','主页')]];
foreach(array_combine(['douga','mc','game','happy'],array_keys(eraCats())) as $icon=>$rid)
 $eraMenu[$icon]=['?view=videos&amp;c='.$rid,eraCats()[$rid]];
if($miku){
 $eraMenu['articles']=['?view=articles',tr('Articles','文章')];
 if(!lab('noCommunity'))$eraMenu['forum']=['?view=forum',tr('Forum','论坛')];
}else{
 $eraMenu['jh']=['?view=collections',tr('Collections','合集')];
 $eraMenu['xinp']=['?view=series',tr('Series','新番连载')];
}
?>
<div class="eraHead">
 <a class="eraLogo" href="index.php"><img src="img/era/<?=$miku?'miku.png':'top-logo.gif'?>" alt="<?=$miku?'MikuFans':'bilibili 秋'?> · BiliLite"></a>
 <?php if($miku):?><div class="rlink"><a href="?view=login"><?=tr('Member center','会员中心')?></a><a href="?view=tags"><?=eraPages()['tags']?></a><a href="?view=sitemap"><?=eraPages()['sitemap']?></a><a href="?view=rss"><?=eraPages()['rss']?></a></div><?php endif ?>
 <div id="eraNav"><div><?php foreach($eraMenu as $icon=>$item):?><a class="ei-<?=$icon?>" href="<?=$item[0]?>"><?=$item[1]?></a><?php endforeach ?><?php if($bili10):?><a class="ei-rank" href="?view=ranking" title="<?=eraPages()['ranking']?>" aria-label="<?=eraPages()['ranking']?>"></a><?php endif ?></div></div>
 <div class="eraSearch">
 <form action="index.php" method="get">
 <input type="hidden" name="view" value="search">
 <input type="text" name="q" aria-label="<?=tr('Search','搜索')?>" value="<?=e($q)?>">
 <select name="f" aria-label="<?=tr('Search scope','搜索范围')?>"><option value="all"><?=tr('Smart search','智能模糊搜索')?></option><option value="title" <?=arg('f')==='title'?'selected':''?>><?=tr('Titles','仅搜索标题')?></option><option value="channels" <?=$view==='channels'?'selected':''?>><?=tr('Members','搜索会员')?></option></select>
 <button type="submit" aria-label="<?=tr('Search','搜索')?>"><?=tr('Search','搜索')?></button></form>
 <?php if($miku):?><div class="hotTags"><a href="?view=tags"><b><?=tr('Hot tags','热门标签')?></b></a>　<?php eraTagLinks(array_slice(eraTags(),0,7))?></div><?php endif ?>
 </div>
 <div class="eraTools">
 <span class="eraBullet"><a href="?view=news"><?=tr('Announcements','公告')?>　<?=$miku?'MikuFans 2009':'bilibili（秋）'?></a>　<a href="?view=ranking"><?=tr('Rank','排行榜')?></a></span>
 <a href="?view=videos"><?=tr('Videos','视频')?></a>
 <a href="?view=channels"><?=tr('Members','会员')?></a>
 <?php if(!lab('noCommunity')):?><a href="?view=community"><?=tr('Community','社区')?></a><?php endif ?>
 <a href="?view=quicklist">QuickList <span class="qlCount"></span></a>
 <a href="?view=library"><?=tr('Library','我的收藏')?></a>
 <a href="?view=login"><?=$identity?e($identity['name']):tr('Login','登录')?></a>
 <a href="?view=testlii#layouts">TestLii</a>
 <button type="button" id="theme"><?=tr('Theme','换肤')?></button>
 <button type="button" id="cpu" aria-pressed="<?=$low?'true':'false'?>"><?=tr('Low CPU','低耗')?><?=$low?' ✓':''?></button>
 <a href="#" data-pref="blcn"><?=tr('中文','English')?></a>
 </div>
</div>
<?php if(in_array($view,['login','library','help','quicklist','testlii'],true)):?>
<div class="eraTitle"><a href="index.php"><?=tr('Home','网站主页')?></a> &gt; <a href="?view=login"><?=tr('Member center','会员中心')?></a>　<a href="?view=register"><?=eraPages()['register']?></a>　<a href="?view=recover"><?=eraPages()['recover']?></a>　<a href="?view=help"><?=tr('Help','帮助')?></a></div>
<?php endif ?>
