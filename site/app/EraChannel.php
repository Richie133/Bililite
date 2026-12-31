<?php defined('BL') or exit;?>
<div class="spaceName" data-channel="<?=e($mid)?>"><strong><?=e($name)?></strong><?=tr("'s space",'的空间')?></div>
<div class="eraSort"><a href="#profile"><?=tr('Home','首页')?></a><a href="<?=$profileURL?>/upload/article"><?=tr('Articles','文章')?></a><a href="<?=$profileURL?>/dynamic"><?=tr('Updates','空间动态')?></a><a href="#videos"><?=tr('Submissions','所有文档')?></a><a href="#profile"><?=tr('Profile','个人资料')?></a><a href="https://message.bilibili.com/#/whisper/mid<?=$mid?>"><?=tr('Message','发送短消息')?></a></div>
<div class="eraRight spaceInfo" id="profile"><div class="eraBox"><h3><?=tr('Profile','个人资料')?></h3><p><?=avatar(['face'=>$face],100)?><br><b><?=e($name)?></b><br>UID <?=$mid?><?php if(isset($info['fans'])):?><br><?=num($info['fans'])?> <?=tr('followers','粉丝')?><?php endif ?></p>
<p><?=nl2br(e(preg_replace('~[^[:space:]]+@[^[:space:]]+~u','',$info['sign']??'')))?></p>
<p><a href="<?=$profileURL?>"><?=tr('Follow on Bilibili','在哔哩哔哩关注')?></a><?php if($vs):?>　<button data-store="subs" data-item="<?=packed($vs[0])?>"><?=tr('Subscribe','订阅')?></button><?php endif ?></p>
<p><button data-copy="channelURL"><?=tr('Copy link','复制地址')?></button> <input id="channelURL" aria-label="URL" readonly value="<?=$profileURL?>"></p></div></div>
<div class="eraLeft"><div class="eraBox"><h3 id="videos"><span><a href="<?=$profileURL?>/upload/video"><?=tr('More','更多')?> &gt;&gt;</a></span><?=tr('Latest uploads','最新投稿')?></h3>
<?php eraWall($vs);if(!$vs):?><p><a href="<?=$profileURL?>/upload/video"><?=tr('All uploads on Bilibili','在哔哩哔哩查看所有投稿')?></a></p><?php endif ?></div></div>
