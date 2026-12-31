<?php defined('BL') or exit;?>
<h1 class="pagehead">TestLii</h1>
<?php if(empty($tvSettings)):?><div class="vc_l"><div class="vc_cats"><div>About BiliLite</div>
<ul><li><a href="?view=help">About Us</a></li>
<li><a href="https://github.com/Richie133/Bililite">GitHub</a></li>
<li><a href="console.php">PS3 / Wii</a></li>
<li><a href="?view=library">My Library</a></li>
<li><b>TestLii</b></li></ul></div></div><?php endif ?>
<div class="vc_r experiments">
<?php if(empty($tvSettings)):?><a class="labJump" href="#labs">yt2009 experiments ↓</a><?php endif ?>
<h2><?=tr("What's TestLii?",'什么是 TestLii？')?></h2>
<p><?=tr('Try experimental features on this browser. You can switch back here at any time.','在此浏览器上试用新功能。你可以随时返回这里切换。')?></p>
<?php if(arg('saved')==='1'):?><p role="status"><?=tr('Preference saved.','设置已保存。')?> <a href="console.php"><?=tr('Console videos','主机视频')?></a><?php if(empty($tvSettings)):?> · <a href="index.php"><?=tr('Home','首页')?></a> · <a href="index.php?view=videos"><?=tr('Videos','视频')?></a><?php endif ?></p><?php endif ?>
<div class="experiment" id="xlSetting">
 <div class="xlPreview"><a href="xl.php"><img src="img/xl.png" width="110" height="37" alt="BiliLite XL"></a></div>
 <h3>BiliLite XL <small><?=$xl?tr('On','开'):tr('Off','关')?></small></h3>
 <p><?=tr('Use the TV layout with arrow keys and Enter. Choose HTML5 or Flash 8 under Flash Player.','电视布局支持方向键和回车键。在下方选择 HTML5 或 Flash 8。')?> <a href="xl.php"><?=tr('Preview XL','预览 XL')?></a></p>
 <?php experiment('blxl',$xl,tr('Switch to BiliLite XL','切换到 BiliLite XL'),tr('Turn off BiliLite XL','关闭 BiliLite XL'));?>
</div>
<div class="experiment layoutChoice" id="layouts">
 <div class="layoutPreview"><?=bitviewLogo()?></div>
 <h3><?=tr('Site layout','网站布局')?> <small><?=$miku?'MikuFans 2009':($bili10?'Bilibili 2010':($bv10?'BitView 2010':($bitview?'BitView 2009':tr('Classic','经典'))))?></small></h3>
 <p><?=tr('Choose the page design here. Pick your player controls separately below.','选择页面布局。切换布局不会更改播放器设置。')?></p>
 <p class="expNote"><?=tr('BitView source code provided by','BitView 源代码由')?> <a href="https://github.com/AaBb2323" rel="noreferrer">AaBb2323</a><?=tr('.',' 提供。')?></p>
 <?php experiment('blbitview',$bitview&&!$bv10,tr('Switch to BitView 2009','切换到 BitView 2009'),tr('Restore classic layout','恢复经典布局'));?>
 <?php experiment('blbitview',$bv10,tr('Switch to BitView 2010','切换到 BitView 2010'),tr('Restore classic layout','恢复经典布局'),'2');?>
</div>
<div class="experiment layoutChoice">
 <div class="layoutPreview"><img alt="MikuFans" width="102" src="img/era/miku.png"></div>
 <h3>MikuFans · 2009</h3>
 <p><?=tr('July 2009 archive layout with the five-column video wall and member center.','2009 年 7 月的五列视频墙、互动中心和会员空间。')?></p>
 <?php experiment('blbitview',$miku,tr('Switch to MikuFans 2009','切换到 MikuFans 2009'),tr('Restore classic layout','恢复经典布局'),'miku');?>
</div>
<div class="experiment layoutChoice">
 <div class="layoutPreview"><img alt="Bilibili" width="102" src="img/era/top-logo.gif"></div>
 <h3>Bilibili · 2010 <?=tr('Autumn','秋季版')?></h3>
 <p><?=tr('October 2010 archive layout with the maple leaf header and illustrated sections.','2010 年 10 月的枫叶页眉、分区插画与排行榜。')?></p>
 <?php experiment('blbitview',$bili10,tr('Switch to Bilibili 2010','切换到 Bilibili 2010'),tr('Restore classic layout','恢复经典布局'),'bili10');?>
</div>
<div class="experiment" id="players">
<h3><?=tr('Player style','播放器样式')?></h3>
<p><?=tr('Choose a style for each player. Automatic follows the site layout.','分别选择播放器样式。自动模式跟随网站布局。')?></p>
<form action="testlii.php" method="post" id="playerYears">
<input type="hidden" name="pref" value="players"><input type="hidden" name="key" value="<?=e($prefKey)?>">
<?php foreach(['htmlYear'=>['HTML5','blHtmlYear'],'flashYear'=>['Flash 8','blFlashYear']] as $field=>$setting):
 $chosen=$_COOKIE[$setting[1]]??'auto';if(!in_array($chosen,['2009','2010','nicoMarch','nicoJune','nicoZero'],true))$chosen='auto'; ?>
<div class="yearRow"><label for="<?=$field?>"><?=$setting[0]?></label>
<select name="<?=$field?>" id="<?=$field?>">
<option value="auto" <?=$chosen==='auto'?'selected':''?>><?=tr('Automatic','自动')?> (<?=$bv10?'2010':($bitview?'2009':tr('Classic','经典'))?>)</option>
<option value="2009" <?=$chosen==='2009'?'selected':''?>>BitView 2009</option>
<option value="2010" <?=$chosen==='2010'?'selected':''?>>BitView 2010</option>
<option value="nicoMarch" <?=$chosen==='nicoMarch'?'selected':''?>>Niconico · 2011-03-31</option>
<option value="nicoJune" <?=$chosen==='nicoJune'?'selected':''?>>Niconico · 2011-06-19</option>
<option value="nicoZero" <?=$chosen==='nicoZero'?'selected':''?>>Niconico · Zero</option>
</select></div>
<?php endforeach ?>
<button type="submit" class="yel_btn"><?=tr('Save player styles','保存播放器样式')?></button>
<?php if(arg('saved')==='players'):?><span role="status"><?=tr('Saved.','已保存。')?> <a href="index.php"><?=tr('Home','首页')?></a></span><?php endif ?>
</form>
<p class="expNote"><?=tr('For danmu, use the speech bubble in Niconico HTML5 or Show danmu beside or below Flash. Save a default under Timed comments.','Niconico 仿制版的 HTML5 播放器可用气泡按钮切换弹幕，Flash 版可点击旁边或下方的“开启弹幕”。可在定时评论设置中保存默认模式。')?></p>
<p class="expNote"><?=tr('Low CPU and Basic mode use browser controls. Flash requires a compatible FLV.','低功耗与基础模式使用浏览器控件。Flash 需要兼容的 FLV 文件。')?></p>
</div>
<div class="experiment"><div class="flashIcon"><img src="<?=$flashSkin==='bv10'?'vlPlayer/skins/2010/img/play.png':($flashSkin==='bv09'?'img/bvplay.png':'vlPlayer/skins/2009HD/img/play.png')?>" alt=""></div>
<h3><?=tr('Flash Player','Flash 播放器')?> <small><?=flashEnabled()?'Flash 8':'HTML5'?></small></h3>
<p><?=tr('Use Flash 8 controls for compatible FLV videos on PS3 and Wii. Other videos keep the standard player.','PS3 和 Wii 可使用 Flash 8 控件播放兼容的 FLV 视频。其他视频仍使用默认播放器。')?></p>
<p class="expNote"><?=tr('Flash is discontinued. Use an isolated legacy setup. For online video, run the LAN companion on a PC.','Flash 已停止支持。请在隔离的旧设备环境中使用。实时转换需要电脑上的局域网服务。')?></p>
<?php experiment('blflash',flashEnabled(),tr('Switch to Flash','切换到 Flash'),tr('Switch to HTML5','切换到 HTML5'));?>
</div>
<?php if(empty($tvSettings)):?><div class="experiment"><img src="img/testlii1.png" width="103" height="74" alt="">
<h3><?=tr('Compact Header','紧凑页眉')?></h3><p><?=tr('Use a smaller header to leave more room for videos.','缩小页眉，留出更多空间来显示视频。')?></p>
<?php experiment('blcompact',$compact,tr('Try it out','试一试'),tr('Restore full header','恢复默认页眉'));?>
</div><?php require __DIR__.'/Experiments.php'; endif ?></div>
