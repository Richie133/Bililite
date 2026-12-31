<?php
defined('BL') or exit;
function stars($v,$action=false){
 $n=(int)($v['likes']??0);$id=e($v['id']);
 if(!$action&&!empty($GLOBALS['low'])){
  echo '<span class="stars compactStars" data-stars="'.$id.'">☆☆☆☆☆</span>';
  return;
 }
 echo '<span class="stars" data-stars="'.$id.'" title="Rate on this browser">';
 for($i=1;$i<=5;$i++){
 $img='<img src="img/no_star.png" alt="" width="14" height="13">';
 echo $action?'<button type="button" class="rate" data-n="'.$i.'" title="Rate '.$i.' of 5">'.$img.'</button>':$img;
 }
 echo '</span>';
 if($action)echo ' <span id="rating">'.tr('Your rating','我的评分').'</span> &nbsp; <a class="s" target="_blank" rel="noopener" href="'.e(original($v['id'])).'">'.tr('Like on Bilibili','在哔哩哔哩点赞').($n?' ('.num($n).')':'').'</a>';
}
function card($v,$small=false){
 global $plain;$w=$small?140:176;$h=$small?88:107;?>
<div class="item">
<?php if(!$plain): ?><div class="th" data-queue="<?=packed($v)?>">
<?php if($v['duration']): ?><div class="th_t"><?=duration($v['duration'])?></div><?php endif ?>
<a href="<?=watch($v)?>"><img class="vid_th" alt="" loading="lazy" src="<?=e($v['pic']?:$GLOBALS['brandImage'])?>" width="<?=$w?>" height="<?=$h?>"></a>
</div><?php else:?><span class="qlInline" data-queue="<?=packed($v)?>"></span><?php endif ?>
<a href="<?=watch($v)?>" title="<?=e($v['title'])?>" class="ba"><?=e(nameOf($v))?></a>
<?php if($small&&!lab('noTimes')): ?><div class="s vw"><?=datefmt($v)?></div><?php endif ?>
<?php if(lab('counts')!=='hidden'):?><div class="vw s"><?=viewsText($v['views'])?> <?=!empty($GLOBALS['era'])?tr('views','次播放'):'views'?></div><?php endif ?>
<a class="ch_l s" href="<?=getchan($v)?>"><?=e(creatorName($v['author'],$v['mid']))?></a>
<div class="s_r"><?php stars($v) ?></div></div>
<?php }
function cards($list,$small=false){
 echo '<div class="v_v_bx"'.($small?'':' id="vc_videos"').'>';
 foreach($list as $x)card($x,$small);
 echo '</div>';
}
function moduleBox($key,$label,$icon,$color,$rows){
 ?><div class="wdg module" id="<?=$key?>"><div style="background:<?=$color?>"><?php if($key==='recommended'):homeTabs($label,$icon);else:?><a href="?view=videos"><img src="img/<?=$icon?>.png" alt=""><span><?=e($label)?></span></a><?php endif ?><span class="moves"><button data-move="up" title="Move up"></button><button data-move="down" title="Move down"></button></span></div>
 <div><?php cards($rows,true);?></div></div><?php
}
function player($v,$size,$part=1,$separate=false){
 global $plain,$low,$view,$bv10,$htmlSkin;
 $id=$v['id'];$p=$v['pages'][$part-1]??[];$cid=videoCid($v,$part);
 $config=['danmu'=>$view==='watch'?lab('danmu'):'off','part'=>$part,'low'=>$low,'id'=>$id,'cid'=>(string)$cid,'preview'=>$plain?'':$v['pic'],'duration'=>seconds($p['duration']??$v['duration']),'url'=>original($id,$part),'embed'=>embed($id,$part)];
 if(!$low&&archiveChoice($htmlSkin)){
  $config['archive']=archiveBuilds()[$htmlSkin];
  if($view==='watch')$config['danmu']=archiveDm();
  if(!defined('BL_LAN')&&($local=preparedVideo($id,$part)))$config['local']=$local;
 }
 ?><div class="viewport <?=$size?>" id="screen" data-item="<?=packed($v,$part)?>" data-video="<?=e(json_encode($config))?>">
 <?php if($low):?>
 <video id="simpleVideo" preload="none" playsinline webkit-playsinline<?=!empty($config['preview'])?' poster="'.e($config['preview']).'"':''?>></video>
 <button id="simpleStart" type="button" aria-label="<?=tr('Play video','播放视频')?>"><span></span></button>
 <?php else:?><div class="vlPlayer"></div><?php endif ?>
 <noscript><a target="_blank" rel="noopener noreferrer" href="<?=e(original($id,$part))?>">Play on Bilibili</a></noscript></div>
 <?php if(!$separate&&$view==='watch'&&!$bv10)danmuBar();
}
function danmuBar(){
 global $low;?>
 <div id="dmBar">
 <label for="dmMode"><?=tr('Danmu','弹幕')?></label>
 <select id="dmMode">
 <option value="off"><?=tr('Off','关闭')?></option>
 <option value="fixed"><?=tr('Fixed','静止')?></option>
 <?php if(!$low):?><option value="scroll"><?=tr('Scrolling','滚动')?></option><?php endif ?>
 <option value="list"><?=tr('List only','仅列表')?></option></select>
 <span id="dmStatus" role="status"></span>
 <button type="button" id="dmListToggle" aria-controls="dmPane" aria-expanded="false"><?=tr('Danmu list','弹幕列表')?></button>
 </div>
 <div id="dmSlot"></div>
 <?php
}
function describe($v){echo '<div class="caption"><a class="ba" href="'.watch($v).'">'.e(nameOf($v)).'</a><div>From: <a href="'.getchan($v).'">'.e(creatorName($v['author'],$v['mid'])).'</a></div><div>Uploaded: '.datefmt($v).'</div></div>';}
function packed($v,$part=1){
 return e(json_encode(['category'=>(int)($v['cat']??0),'part'=>(int)$part,'title'=>nameOf($v),'id'=>$v['id'],'author'=>$v['author'],'mid'=>$v['mid'],'pic'=>$v['pic']],JSON_INVALID_UTF8_SUBSTITUTE));
}
function sidebox($title,$html,$color='#edede9'){
 echo '<div class="wdg"><div style="background:'.$color.'"><span>'.e($title).'</span></div><div>'.$html.'</div></div>';
}
function fallback(){
 echo '<p class="notice">'.tr('Live listings unavailable. Showing saved catalog matches.','实时列表暂不可用，正在显示本地匹配。').'</p>';
}
