<?php
// MidLii src/_templates/_layout/banner.php. Only first-party banner links
// and CSS assets are allowed in this version.
defined('BL') or exit;
$Banner_Links=[['href'=>'?view=community','label'=>tr('Explore the community','浏览社区')]];
?>
<div class="channel_banner newyear" id="newyear">
 <div class="holiday"><span><?=tr('Happy New Year','新年快乐')?></span> <b>2027</b></div>
 <?php foreach($Banner_Links as $l):?><a href="<?=e($l['href'])?>" aria-label="<?=e($l['label'])?>"></a><?php endforeach ?>
 <button type="button" id="dismiss" aria-label="Hide New Year banner" title="Hide banner">×</button>
</div>
