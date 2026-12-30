<?php defined('BL') or exit;
$mode=arg('mode');$items=$catalog;
if($mode==='latest')usort($items,function($a,$b){return $b['date']<=>$a['date'];});
elseif($mode==='live'){$items=feed(1);if(!$items){fallback();$items=$catalog;}}
else shuffle($items);
$items=array_values(array_filter($items,function($v){return visibleRow($v,false);}));
if(!$items){echo '<p>No videos match your filters.</p>';return;}
$v=array_shift($items);?>
<div class="h_l">
<div class="sectionhead"><span style="float:right;font-size:13px;font-weight:400"><a href="?view=community">Random</a> | <a href="?view=community&amp;mode=latest">Latest</a> | <a href="?view=community&amp;mode=live">Discover</a></span><?=$mode==='latest'?'Latest Video':($mode==='live'?'Discover':'Randomly Selected Video')?></div>
<?php player($v,'community');describe($v);
moduleBox('communitylist','More from the Community','pop','#f8a99b',array_slice($items,0,8));?></div>
<div class="h_r"><?php ob_start();?><div class="spotlights"><?php foreach(array_slice($homeFeed,3,2) as $x):?><a href="<?=getchan($x)?>"><?=avatar($x,109)?><br><?=e($x['author'])?></a><?php endforeach ?></div><p><a href="?view=channels" class="search_button">Explore all channels...</a></p><?php sidebox('Channel Spotlight',ob_get_clean(),'#ffeba2');sidebox('Community links','<div class="links"><a href="https://t.bilibili.com/">Bilibili activity feed</a><a href="https://message.bilibili.com/">Bilibili inbox</a><a href="?view=library&amp;tab=subs">My subscriptions</a><a href="?view=login">QR sign-in</a></div>');?></div>
