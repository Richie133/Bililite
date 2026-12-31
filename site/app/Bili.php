<?php defined('BL') or exit;
$build=archiveBuilds()[$htmlSkin];?>
<section id="biStage" class="<?=$build['group']==='miku'?'bi-pad ':''?>bi-<?=$build['group']?>" aria-label="<?=e($build['label'])?>">
 <div class="biMain"><?php player($v,'full',$part,true);?></div>
 <aside id="biAside">
  <div class="biInfo"><b><?=tr('Danmu list','弹幕列表')?></b><a href="index.php?view=testlii#players" title="<?=e($build['file'])?>"><?=e($build['label'])?></a></div>
  <div class="biTools"><label><input type="checkbox" id="biAuto" checked> <?=tr('Follow','跟随')?></label>
   <select id="biMatch" aria-label="<?=tr('Filter type','筛选方式')?>"><option value="hide"><?=tr('Hide','屏蔽')?></option><option value="find"><?=tr('Find','搜索')?></option></select>
   <input id="biFilter"  maxlength="48" placeholder="<?=tr('Words…','屏蔽关键词…')?>" aria-label="<?=tr('Keywords','屏蔽关键词')?>">
  </div>
  <div class="biHead"><span><?=tr('Time','时间')?></span><?=tr('Comment','弹幕内容')?></div>
  <div id="biDock"><button type="button" id="biOpen"><?=tr('Load danmu','加载弹幕')?></button></div>
 </aside>
</section>
<?php danmuBar();?>
