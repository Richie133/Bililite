<?php
defined('BL') or exit;
$zero=($useFlash?$flashSkin:$htmlSkin)==='nicoZero';
$queue=[];
if($zero)foreach($homeFeed as $entry){
 if($entry['id']!==$v['id']&&(!lab('relatedYear')||!pastCutoff($entry['date'])))$queue[]=$entry;
 if(count($queue)===7)break;
}
if($useFlash){
 $showNotes=arg('flashdm',in_array(lab('danmu'),['scroll','fixed'],true)?'1':'0')==='1';
 $motion=!$low&&arg('motion',lab('danmu'))==='scroll'?'scroll':'fixed';
 $args=['v'=>$v['id'],'p'=>$part,'flashdm'=>(int)$showNotes,'motion'=>$motion];
 $timeline=[];
 if($showNotes){
  require_once __DIR__.'/danmu.php';
  $timeline=danmu(videoCid($v,$part),true);
 }
}
?>
<div id="ncStage" class="ncStage<?=$zero?' ncZero':''?><?=$useFlash?' ncFlash':''?><?=$zero&&!$queue?' noQueue':''?>">
 <div class="ncLeft">
  <div class="ncMarquee"><?php if($zero&&$queue):?>
   <a href="<?=watch(end($queue))?>" title="<?=e(nameOf(end($queue)))?>" aria-label="Previous"></a>
   <a href="<?=watch($queue[0])?>" title="<?=e(nameOf($queue[0]))?>" aria-label="Next"></a>
   <b><?=e(nameOf($v))?></b>
  <?php endif ?></div>
  <?php if($useFlash):?>
   <div class="ncMovie"><iframe class="flashFrame" title="BiliLite Flash 8" frameborder="0" scrolling="no" src="flash.php<?=linkto($args+['framed'=>1])?>"></iframe></div>
  <?php else:player($v,'full',$part,true);endif ?>
 </div>
 <div class="ncSide">
  <?php if(!$zero):?>
  <div class="ncStats">
   <div><strong><?=e(viewsText($v['views']))?></strong><?=tr('Views','播放')?><br><strong><?=e(viewsText($v['replies']))?></strong><?=tr('Comments','评论')?><br><strong><?=e(viewsText($v['likes']))?></strong><?=tr('Likes','点赞')?></div>
   <a href="?view=testlii#players"><?=tr('Settings','设置')?></a><b><?=tr('Comments','评论')?></b>
   <small><?=e(datefmt($v))?></small>
  </div>
  <?php endif ?>
  <div class="ncTabs">
   <?php if(!$useFlash):?><button type="button" id="ncComments"><?=tr('Comments','弹幕')?></button><button type="button" id="ncNg"><?=tr('NG settings','屏蔽设置')?></button><?php else:?><b><?=tr('Comments','弹幕')?></b><?php endif ?>
   <a href="<?=$zero&&$queue?'#ncQueue':'#related'?>"><?=tr('Related','推荐')?></a>
  </div>
  <div class="ncTools">
   <?php if($useFlash):?>
   <a href="<?=linkto(['view'=>'watch','flashdm'=>(int)!$showNotes]+$args)?>"><?=$showNotes?tr('Hide danmu','关闭弹幕'):tr('Show danmu','开启弹幕')?></a>
   <?php if(!$low):?><a href="<?=linkto(['view'=>'watch','flashdm'=>1,'motion'=>$motion==='scroll'?'fixed':'scroll']+$args)?>"><?=$motion==='scroll'?tr('Fixed','静止'):tr('Scrolling','滚动')?></a><?php endif ?>
   <?php else:?>
   <select id="ncSelect" aria-label="<?=tr('Danmu mode','弹幕模式')?>"><option value="off"><?=tr('Off','关闭')?></option><option value="scroll"><?=tr('Scrolling','滚动')?></option><option value="fixed"><?=tr('Fixed','静止')?></option><option value="list"><?=tr('List only','仅列表')?></option></select>
   <label><input id="ncAuto" type="checkbox" checked><?=tr('Auto-scroll','自动滚动')?></label>
   <?php endif ?>
  </div>
  <div class="ncHead"><span><?=tr('Time','时间')?></span><?=tr('Comment','弹幕内容')?></div>
  <div id="ncDock">
  <?php if($useFlash):?>
   <div class="ncNotes"><?php foreach($timeline??[] as $note):?><div><span><?=gmdate($note[0]>=3600000?'G:i:s':'i:s',intdiv($note[0],1000))?></span><?=e($note[3])?></div><?php endforeach ?>
   <?php if(!$timeline)echo $showNotes?tr('No danmu available','暂无弹幕'):tr('Danmu off','弹幕已关闭');?></div>
  <?php else:?><button type="button" id="ncOpen"><?=tr('Load comments','加载弹幕')?></button><?php endif ?>
  </div>
 </div>
 <?php if($zero&&$queue):?><div id="ncQueue"><div><?=tr('Playlist','播放列表')?> · <?=tr('Recommended','推荐')?></div>
 <?php foreach($queue as $entry):?><a href="<?=watch($entry)?>"><?php if(!$plain):?><img loading="lazy" src="<?=e($entry['pic'])?>" alt=""><?php endif ?><?=e(nameOf($entry))?></a><?php endforeach ?>
 </div><?php endif ?>
</div>
<?php if(!$useFlash):danmuBar();else:?>
<p class="smallprint"><?=tr('Changing Flash danmu restarts the video.','切换 Flash 弹幕会重新播放视频。')?></p>
<?php endif ?>
