<?php defined('BL') or exit;
$section=$q!==''?tr('Search','搜索').' “'.$q.'”':($cats[$cat]??tr('Videos','视频'));
$sortLabels=['views'=>tr('Views','点击'),'alpha'=>tr('Name','名称'),'replies'=>tr('Replies','评论'),'likes'=>tr('Likes','点赞'),'date'=>tr('Newest','最新'),'oldest'=>tr('Oldest','最早')];
eraTitle($section);?>
<div class="eraLeft">
<?php if($q!==''):?><div id="searchRelated"></div><?php endif ?>
<?php if($bili10&&!$channels&&$q===''&&$rows):?><div class="eraGrid listHot"><?php cards(array_slice($rows,0,4),true);?></div><?php endif ?>
<div class="eraSort"><?php foreach($tabs as $key=>$label):?><a <?=$sort===$key?'class="sel"':''?> href="<?=linkto(['sort'=>$key]+$opts)?>"><?=$sortLabels[$key]?></a><?php endforeach ?>
<?php foreach([1=>tr('Day','今日'),7=>tr('Week','本周'),30=>tr('Month','本月'),0=>tr('All','全部')] as $day=>$label):?><a <?=$period===$day?'class="sel"':''?> href="<?=linkto(['days'=>$day]+$opts)?>"><?=$label?></a><?php endforeach ?></div>
<?php if($lost):?><p class="entryMeta"><?=tr('Live listings unavailable. Searching saved videos.','实时列表暂不可用，正在使用本地目录。')?></p><?php endif ?>
<?php eraWall($rows,$channels);if(!$rows):?><p><?=tr('No matching results.','未找到相关内容。')?> <a href="?view=videos"><?=tr('All videos','全部视频')?></a></p><?php endif ?>
<div class="pagination"><?php if($page>1):?><a href="<?=linkto(['page'=>$page-1]+$opts)?>"><?=tr('Previous','上一页')?></a><?php endif ?> <?=$page?> <?php if($next):?><a href="<?=linkto(['page'=>$page+1]+$opts)?>"><?=tr('Next','下一页')?></a><?php endif ?></div>
<?php if($q!==''):?><a href="https://search.bilibili.com/<?=$channels?'upuser':'all'?>?keyword=<?=rawurlencode($q)?>"><?=tr('Search Bilibili','在哔哩哔哩搜索')?></a><?php endif ?>
</div>
<div class="eraRight">
<div class="eraBox"><h3><?=tr('Categories','栏目分类')?></h3><div class="eraCats"><?php foreach($cats as $k=>$label):?><a href="<?=linkto(['view'=>$view,'c'=>$k])?>"><?=e($label)?></a><?php endforeach ?></div></div>
<div class="eraBox"><h3><span><a href="?view=videos&amp;live=1"><?=tr('Live listings','实时列表')?></a></span><?=tr('Recommended','推荐内容')?></h3><?php eraList($homeFeed,8);?></div>
<div class="eraBox"><h3><?=tr('Hot topics','热点内容')?></h3><p><?php eraTagLinks(eraTags());?></p></div>
</div>
