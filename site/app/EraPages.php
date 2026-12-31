<?php
defined('BL') or exit;
$pages=eraPages();
$pool=eraPool();
$latest=$pool;
usort($latest,function($a,$b){return $b['date']<=>$a['date'];});
eraTitle($pages[$view]);
if($view==='mylist'){
 require __DIR__.'/QuickList.php';
 return;
}
if($view==='ranking'){
 $days=(int)arg('days','1');
 if(!in_array($days,[1,7,30],true))$days=1;
 $ranked=array_filter($pool,function($v)use($days){return $v['date']>=time()-86400*$days;});
 $saved=!$ranked;
 if($saved&&$latest){
  $cut=$latest[0]['date']-86400*$days;
  $ranked=array_filter($pool,function($v)use($cut){return $v['date']>=$cut;});
 }
 usort($ranked,function($a,$b){return $b['views']<=>$a['views'];});
 ?>
 <h2 class="eraRankTitle"><?=$miku?'MikuFans':'哔哩哔哩'?> RANK</h2>
 <div class="eraSort"><?php foreach([1=>tr('Day','日排行'),7=>tr('Week','周排行'),30=>tr('Month','月排行')] as $k=>$label):?><a class="<?=$days===$k?'sel':''?>" href="?view=ranking&amp;days=<?=$k?>"><?=$label?></a><?php endforeach ?>
 <?=tr('By views in this catalog','按目录内视频播放量排序')?> <?=($saved&&$latest)?' · '.eraDate($latest[0],'Y-m-d'):''?></div>
 <table class="eraTable"><thead><tr><th>#</th><?php foreach(eraCats() as $rid=>$label):?><th><a href="?view=videos&amp;c=<?=$rid?>"><?=$label?></a></th><?php endforeach ?></tr></thead>
 <tbody><?php $groups=[];$length=0;foreach(eraCats() as $rid=>$label){$group=eraSection($ranked,$rid);$groups[]=$group;$length=max($length,count($group));}
 for($n=0;$n<min(10,$length);$n++):?><tr><th><?=$n+1?></th><?php foreach($groups as $group):?><td><?php if(isset($group[$n])): $v=$group[$n];?><a href="<?=watch($v)?>"><?php if(!$plain):?><img src="<?=e($v['pic'])?>" loading="lazy" alt=""><br><?php endif ?><?=e(nameOf($v))?></a><?php if(lab('counts')!=='hidden'):?><p><?=viewsText($v['views'])?></p><?php endif;endif ?></td><?php endforeach ?></tr><?php endfor ?></tbody></table>
 <?php if(!$length):?><p><?=tr('No ranked submissions.','暂无上榜视频。')?></p><?php endif;return;
}
if($view==='sitemap'||$view==='rss'){
 foreach([0=>tr('All videos','全部视频')]+eraCats() as $cat=>$label):?>
 <div class="eraBox"><h3><a href="?view=videos&amp;c=<?=$cat?>"><?=$label?></a></h3>
 <p><a href="rss.php?c=<?=$cat?>">RSS 2.0</a>　<?php if($view==='sitemap'):foreach(array_slice($cat?eraSection($pool,$cat):$pool,0,6) as $v):?><a href="<?=watch($v)?>"><?=e(nameOf($v))?></a>　<?php endforeach;endif ?></p></div>
 <?php endforeach; if($view==='sitemap'):?>
 <div class="eraBox"><h3>BiliLite</h3><p><?php foreach($nav+$pages+['library'=>'Library','login'=>'Login','quicklist'=>'QuickList','testlii'=>'TestLii','help'=>'Help'] as $key=>$name):?><a href="?view=<?=$key?>"><?=e($name)?></a>　<?php endforeach ?></p></div>
 <?php endif;return;
}
if($view==='tags'){
 $authors=array_values(array_unique(array_column($latest,'author')));
 foreach([tr('Newest tags','最新标签')=>array_slice($authors,0,12),tr('Popular tags','热门标签')=>eraTags(),tr('All tags','所有标签')=>array_unique(array_merge(eraTags(),$authors))] as $name=>$tags):?>
 <div class="eraBox"><h3><?=$name?></h3><p class="tagCloud"><?php eraTagLinks($tags);?></p></div>
 <?php endforeach;return;
}
?>
<div class="eraLeft">
<?php if($view==='links'):?>
<div class="eraBox"><h3><?=tr('Links','友情链接')?></h3><p><a href="https://www.bilibili.com/">哔哩哔哩</a>　<a href="https://github.com/Richie133/Bililite">BiliLite</a>　<a href="https://github.com/MidLii/MidLii">MidLii</a>　<a href="https://github.com/Syugen/bilibili-api">bilibili-api</a></p></div>
<?php elseif($view==='wallpapers'):?>
<div class="eraBox"><h3>// <?=tr('Wallpapers','壁纸下载')?></h3><p><?=tr('Surviving autumn site artwork','秋季版网站留存素材')?></p>
<?php foreach(['header_bg_fall.gif'=>'1900 × 143','bilibili.png'=>'282 × 139','top-logo.gif'=>'209 × 87'] as $file=>$size):?>
<div class="boardRow"><img style="max-width:100%" src="img/era/<?=$file?>" alt=""><p>DOWN　<a download href="img/era/<?=$file?>"><?=$size?></a></p></div>
<?php endforeach ?><p><a href="https://web.archive.org/web/20101226080610/http://bilibili.us/bizhi.html"><?=tr('Archived wallpaper index','原始壁纸目录')?></a></p></div>
<?php elseif($view==='hall'):?>
<div class="eraBox"><h3><?=tr('Featured creators','推荐创作者')?></h3><?php eraWall(array_values(array_column($pool,null,'mid')),true);?></div>
<?php elseif($view==='series'||$view==='collections'):
$series=$view==='series';
$groups=$series?[tr('Animation','动画')=>[1]]:[tr('Animation & music','动画与音乐')=>[1,3],tr('Games','游戏')=>[4],tr('Daily life','生活')=>[160,211,217],tr('Technology','科技')=>[188,36]];
foreach($groups as $title=>$ids):?>
<div class="eraBox"><h3><?=$title?></h3><?php eraWall(array_filter($latest,function($v)use($ids){return in_array((int)$v['cat'],$ids,true);}));?></div>
<?php endforeach;if($series):?><a href="?view=videos&amp;q=新番"><?=tr('Search for new episodes','搜索新番')?></a>　<a href="https://www.bilibili.com/anime/"><?=tr('Bilibili anime','哔哩哔哩番剧')?></a><?php endif ?>
<?php elseif($view==='forum'):?>
<div class="eraBox"><h3><?=tr('Video discussions','视频讨论区')?></h3>
<?php foreach(eraCats() as $rid=>$name):?><div class="boardRow"><a href="?view=videos&amp;c=<?=$rid?>"><b><?=$name?></b></a><?php eraList(eraSection($latest,$rid),4,true);?></div><?php endforeach ?></div>
<?php elseif($view==='guestbook'):?>
<div class="eraBox"><h3><?=tr('Leave feedback','意见留言簿')?></h3><p><?=tr('Send BiliLite feedback through GitHub Issues. Your message will be public.','通过 GitHub Issues 提交 BiliLite 反馈，留言将公开显示。')?></p><p><a href="https://github.com/Richie133/Bililite/issues/new"><?=tr('New message','我要留言')?></a>　<a href="https://github.com/Richie133/Bililite/issues"><?=tr('Read messages','查看留言')?></a></p></div>
<?php elseif(in_array($view,['register','recover'],true)):?>
<div class="eraBox"><h3><?=tr('Bilibili account','哔哩哔哩账号')?></h3><p><?=tr('Use the official Bilibili account page. BiliLite never handles your password.','请在哔哩哔哩官方网站完成操作。BiliLite 不会收集您的密码。')?></p>
<p><a href="https://passport.bilibili.com/login"><?=$pages[$view]?> · bilibili.com</a>　<a href="?view=login"><?=tr('Return to login','返回登录')?></a></p></div>
<?php elseif($view==='poll'):?>
<div class="eraBox"><h3><?=tr('How did you discover us?','你是从哪儿得知本站的？')?></h3>
<form id="eraPoll"><?php foreach([tr('Friends','朋友介绍'),tr('Google or Baidu','google或百度引擎'),tr('A link from another site','别的网站上的链接'),tr('Just passing through!','劳资是来打酱油的!')] as $i=>$choice):?><p><label><input type="radio" name="vote" value="<?=$i?>"> <?=$choice?></label></p><?php endforeach ?>
<p><?=tr('Recreated poll. Selection stored only on this browser.','复刻投票，仅在本浏览器保存选择。')?></p></form></div>
<?php else:?>
<div class="eraBox"><h3><?=tr('Site updates','站内公告')?></h3>
<?php foreach(['miku'=>['MikuFans · 2009-07',tr('The July archive preserves a five-column video wall, member center and RSS directory.','七月存档保留了五列视频墙、互动中心与 RSS 订阅目录。'),'20090714202042/http://mikufans.cn/'],'bili10'=>['bilibili（秋） · 2010-10',tr('The autumn edition introduced maple leaves, section artwork and a ranking sidebar.','秋季版的枫叶页眉、分区插画与热门视频侧栏。'),'20101001045011/http://bilibili.us/']] as $key=>$post):?>
<div class="boardRow"><h2><a href="?view=news&amp;article=<?=$key?>"><?=$post[0]?></a></h2><p><?=$post[1]?></p>
<?php if(arg('article')===$key):?><p><?=tr('These pages use BiliLite videos and member services. Visit the archive for original submissions.','复刻页面使用 BiliLite 的视频和会员服务。原始投稿请参阅网页存档。')?></p><p><a href="https://web.archive.org/web/<?=$post[2]?>"><?=tr('Original archive','原始存档')?></a>　<a href="?view=testlii#layouts">TestLii</a></p><?php endif ?></div>
<?php endforeach ?></div>
<?php endif ?>
</div>
<div class="eraRight"><div class="eraBox"><h3><?=tr('Directory','站内导航')?></h3><div class="eraCats"><?php foreach($pages as $key=>$name):?><a href="?view=<?=$key?>"><?=$name?></a><?php endforeach ?></div></div>
<div class="eraBox"><h3><?=tr('Latest','最近更新')?></h3><?php eraList($latest,10,true);?></div></div>
