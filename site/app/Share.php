<?php
defined('BL') or exit;
// Share only the public video and its selected part. Never include local query or session data.
$payload=http_build_query(['url'=>$src,'title'=>nameOf($v)],'','&',PHP_QUERY_RFC3986);
?>
<div class="share" id="share">
<div class="shareLink"><button data-copy="videoURL"><?=tr('Copy link','复制链接')?></button><input readonly id="videoURL" value="<?=e($src)?>" aria-label="<?=tr('Video URL','视频链接')?>"></div>
<div class="shareLink"><button type="button" data-copy="blVideoURL"><?=sharePagesReady()&&isset($byid[$v['id']])&&$part===1?tr('Copy preview link','复制预览链接'):tr('Copy BiliLite link','复制 BiliLite 链接')?></button> <input readonly id="blVideoURL" value="<?=e(shareLink($v['id'],$part))?>" aria-label="BiliLite link"></div>
<div class="shareSites">
<a class="qq" href="https://connect.qq.com/widget/shareqq/index.html?<?=e($payload)?>" target="_blank" rel="noopener noreferrer"><i></i>QQ</a>
<button type="button" id="wechat" aria-expanded="false" aria-controls="wxPanel"><i></i><?=tr('WeChat','微信')?></button>
<a class="zone" href="https://sns.qzone.qq.com/cgi-bin/qzshare/cgi_qzshare_onekey?<?=e($payload)?>" target="_blank" rel="noopener noreferrer"><i></i><?=tr('Qzone','QQ空间')?></a>
<a class="weibo" href="https://service.weibo.com/share/share.php?<?=e($payload)?>" target="_blank" rel="noopener noreferrer"><i></i><?=tr('Weibo','微博')?></a>
<button type="button" id="embedToggle" aria-controls="embedPanel" aria-expanded="false"><?=tr('Embed','嵌入')?></button>
<button class="hidden" type="button" id="moreApps"><?=tr('More apps…','更多应用…')?></button>
</div>
<div id="embedPanel" class="hidden">
<label for="embedSource"><?=tr('Player','播放器')?></label>
<select id="embedSource">
<option value="embed.php<?=linkto(['v'=>$v['id'],'p'=>$part])?>">BiliLite</option>
<option value="<?=e(embed($v['id'],$part))?>">Bilibili</option>
</select>
<button type="button" data-copy="embedCode"><?=tr('Copy code','复制代码')?></button>
<a id="embedPreview" target="_blank" rel="noopener noreferrer"><?=tr('Preview','预览')?></a><br>
<input readonly id="embedCode" aria-label="<?=tr('Embed code','嵌入代码')?>">
<div id="embedHint"><?=tr('Paste into your site’s HTML. If the host blocks frames, choose Bilibili.','复制到网页 HTML 中。若主机禁止嵌入，请选择 Bilibili。')?></div>
</div>
<div id="wxPanel" class="hidden">
<div id="wxCode"></div>
<b><?=tr('Share on WeChat','分享到微信')?></b>
<div><?=tr('Scan in WeChat, then use the menu to send the video to a friend or Moments.','用微信扫一扫打开视频，再点右上角菜单发送给朋友或分享到朋友圈。')?></div>
<button type="button" id="wxPhone"><?=tr('Share from this device','从本机分享')?></button>
<div class="smallprint"><?=tr('You can also copy the link above and paste it into a chat.','也可以复制上方链接，粘贴到聊天窗口。')?></div></div>
<div id="shareStatus" role="status"></div>
</div>
