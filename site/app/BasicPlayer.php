<?php
defined('BL') or exit;
// Render the playback controls and all recovery links on the server.
// This path does not require the VL player, jQuery, promises, or modern JS.
$standalone=defined('BL_LAN');
$local=preparedVideo($id,$part);
$play=arg('play')==='1'||arg('queue')==='1';
$videoSource=$local;
if(!$videoSource&&$play&&($cid=videoCid($v,$part)))$videoSource=mediaURL($id,$cid);
$opts=['view'=>'watch','v'=>$id,'p'=>$part,'compat'=>1];
if(arg('queue')==='1')$opts['queue']=1;
$retry='index.php'.linkto($opts+['play'=>1]);
?>
<div id="screen" class="basicScreen">
<?php if($videoSource):?>
<video id="basicVideo" width="640" height="360" controls="controls" <?=$play?'autoplay="autoplay"':'preload="none"'?> src="<?=e($videoSource)?>"<?=!$plain&&$v['pic']?' poster="'.e($v['pic']).'"':''?>>
 <a href="<?=e($videoSource)?>">Open in a media player</a>
</video>
<?php else:?>
<a class="basicCover" href="<?=$retry?>"><?php if(!$plain&&$v['pic']):?><img src="<?=e($v['pic'])?>" alt=""><?php endif ?>
<b><?=$play?tr('Retry video','重试播放'):tr('Play video','播放视频')?></b></a>
<?php endif ?>
</div>
<div class="basicTools">
<b><?=tr('Basic player','基础播放器')?></b>
<?php if($videoSource):?> &nbsp; <a href="<?=e($videoSource)?>" target="_blank" rel="noreferrer noopener"><?=tr('Open media file','打开媒体文件')?></a>
<?php elseif($play):?><p role="status"><?=tr('Bilibili did not return a compatible video for this part. Try the PC companion or open the original.','无法获取兼容的视频，请尝试电脑端局域网服务或打开原视频。')?></p><?php endif ?>
<?php if($videoSource&&!$local):?> &nbsp; <a href="<?=$retry?>"><?=tr('Refresh link','刷新链接')?></a><?php endif ?>
<span id="basicStatus"></span>
 &nbsp; <a href="console.php<?=linkto(['v'=>$id,'p'=>$part,'dm'=>1])?>#notes"><?=tr('Danmu list','弹幕列表')?></a>
 &nbsp; <a href="<?=e(original($id,$part))?>" target="_blank" rel="noreferrer noopener"><?=tr('Original','原视频')?></a>
<?php if(!$standalone):?> &nbsp; <a href="index.php<?=linkto(['view'=>'watch','v'=>$id,'p'=>$part,'compat'=>0])?>"><?=tr('Standard player','标准播放器')?></a><?php endif ?>
</div>
<script type="text/javascript" src="js/basic.js"></script>
