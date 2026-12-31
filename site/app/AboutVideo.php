<?php defined('BL') or exit;?>
<div class="description"><a href="<?=getchan($v)?>"><?=avatar($v,54)?></a>
<?php if(!$bitview):?><button title="Save a local subscription in this browser" class="yel_btn" data-store="subs" data-item="<?=packed($v)?>"><?=tr('Subscribe','订阅')?></button><?php endif ?>
<a class="ba" href="<?=getchan($v)?>"><?=e(creatorName($v['author'],$v['mid']))?></a><br><?=datefmt($v)?><br><a class="s" target="_blank" rel="noopener" href="<?=e($follow)?>"><?=tr('Follow on Bilibili','在哔哩哔哩关注')?></a>
<div class="cl"></div><?php if(!$era):?><p id="description"><?=nl2br(e(lab('cleanDesc')?preg_replace('~https?://[^\s]+~i','',$v['desc']):$v['desc']))?></p><button data-more="description"><?=tr('More / less','展开或收起')?></button><?php endif ?><hr>
<a href="#embedPanel" id="embedShortcut"><?=tr('Embed this video','嵌入视频')?></a>
<noscript><input aria-label="Bilibili embed code" readonly value="<?=e('<iframe width="640" height="360" src="'.e(embed($v['id'],$part)).'" allowfullscreen></iframe>')?>"></noscript>
</div>
