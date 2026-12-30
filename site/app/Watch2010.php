<?php defined('BL') or exit;
// BitView 2010 watch-actions and watch-info. Public Bilibili figures stay separate from local ratings.
?>
<div id="watch-panel">
<div class="actionbox">
<div id="watch-actions">
 <div id="watch-actions-more">
 <?php if(lab('counts')!=='hidden'):?><span class="watch-view-count"><strong><?=viewsText($v['views'])?></strong> <?=tr('views','次播放')?></span><?php endif ?>
 <button class="yt-uix-button" id="watch-insight-button" data-panel="watch-actions-stats" aria-controls="watch-actions-stats" aria-expanded="false" title="<?=tr('Statistics','统计')?>" aria-label="<?=tr('Statistics','统计')?>"><i></i></button>
 </div>
 <div id="watch-actions-left">
 <span class="yt-uix-button-group" role="group" aria-label="<?=tr('Rate on this browser','在此浏览器上评分')?>">
 <button id="watch-like" type="button" class="yt-uix-button start" title="<?=tr('Like on this browser','本机喜欢')?>" aria-pressed="false"><i class="iconLike"></i><?=tr('Like','喜欢')?></button><button id="watch-unlike" type="button" class="yt-uix-button end" title="<?=tr('Dislike on this browser','本机不喜欢')?>" aria-label="<?=tr('Dislike','不喜欢')?>" aria-pressed="false"><i class="iconUnlike"></i></button></span>
 <button id="watch-save" class="yt-uix-button" data-panel="watch-save-menu" aria-controls="watch-save-menu" aria-expanded="false"><strong>+</strong> <?=tr('Add to','添加到')?> <span class="arrowDown"></span></button>
 <button id="showShare" class="yt-uix-button" aria-controls="share" aria-expanded="false"><?=tr('Share','分享')?></button>
 <button id="embedShortcut" class="yt-uix-button" aria-controls="embedPanel" aria-expanded="false"><?=tr('Embed','嵌入')?></button>
 <a class="yt-uix-button" id="watch-flag" href="<?=e($src)?>" target="_blank" rel="noreferrer noopener" title="<?=tr('Open on Bilibili to report','在哔哩哔哩举报')?>" aria-label="<?=tr('Open on Bilibili to report','在哔哩哔哩举报')?>"><i></i></a>
 </div>
</div>
<div id="watch-save-menu" class="hidden">
 <button data-store="favorites" data-item="<?=packed($v)?>"><?=tr('Favorite','收藏')?></button>
 <button data-store="later" data-item="<?=packed($v)?>"><?=tr('Watch Later','稍后再看')?></button>
 <span class="qlInline" data-queue="<?=packed($v,$part)?>"></span>
</div>
<div id="watch-actions-stats" class="hidden">
 <?=num($v['views'])?> <?=tr('views','次播放')?> · <?=num($v['likes'])?> <?=tr('Bilibili likes','哔哩哔哩点赞')?> · <?=num($v['replies'])?> <?=tr('comments','评论')?> · <?=duration($v['duration'])?>
</div>
<?php require __DIR__.'/Share.php';?>
</div>
<div id="watch-info">
<div id="watch-description">
 <div class="watch-expander-head">
  <button id="moreDescription" class="yt-uix-expander-arrow" data-panel="watch-description-body" aria-expanded="false" aria-controls="watch-description-body" title="<?=tr('Show or hide description','展开或收起简介')?>" aria-label="<?=tr('Show or hide description','展开或收起简介')?>"></button>
  <strong><a href="<?=getchan($v)?>"><?=e(creatorName($v['author'],$v['mid']))?></a></strong>
  <span class="watch-video-date"><?=datefmt($v)?></span>
  <a class="likes" href="<?=e($src)?>" target="_blank" rel="noopener noreferrer" title="<?=tr('Like on Bilibili','在哔哩哔哩点赞')?>"><?=num($v['likes'])?> <?=tr('Bilibili likes','哔哩哔哩点赞')?></a>
  <span id="myVote" role="status"></span>
  <div class="descPreview"><?=e(lab('cleanDesc')?preg_replace('~https?://[^\s]+~i','',$v['desc']):$v['desc'])?></div>
 </div>
 <div id="watch-description-body" class="hidden">
  <p id="description"><?=nl2br(e(lab('cleanDesc')?preg_replace('~https?://[^\s]+~i','',$v['desc']):$v['desc']))?></p>
  <?php if(isset($categories[$v['cat']??0])):?><strong><?=tr('Category','分类')?></strong> <a href="?view=videos&amp;c=<?=(int)$v['cat']?>"><?=e($categories[$v['cat']])?></a> · <?php endif ?>
  <a href="<?=e($follow)?>" target="_blank" rel="noopener"><?=tr('Follow on Bilibili','在哔哩哔哩关注')?></a>
 </div>
</div></div>
</div>
