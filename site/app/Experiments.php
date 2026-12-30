<?php defined('BL') or exit;?>
<section id="labs">
<?php if(arg('saved')==='1'):?><span class="labJump" role="status"><?=tr('Settings saved','设置已保存')?></span><?php endif ?>
<h2><?=tr('yt2009 experiments','yt2009 实验功能')?></h2>
<p><?=tr('Applies to Classic, BitView 2009 and BitView 2010.','适用于经典、BitView 2009 和 2010。')?> <a href="https://github.com/ftde0/yt2009">ftde0 / yt2009</a></p>
<p><?=tr('Recommendations learn from videos played here. Viewing data stays in this browser. Online suggestions send what you type to Bilibili.','根据实际播放推荐，观看记录保存在此浏览器。在线建议会向哔哩哔哩发送输入内容。')?></p>
<p>Optional display names and filters are saved in a preference cookie sent to this site. They do not sign you in.</p>
<form action="testlii.php" method="post" id="labForm">
<input type="hidden" name="key" value="<?=e($prefKey)?>"><input type="hidden" name="pref" value="labs">
<?php foreach($labGroups as $title=>$fields):?>
<fieldset><legend><?=e($title)?></legend>
<?php foreach($fields as $key=>$spec):?>
<label><?php if(!is_array($spec)):?><input type="checkbox" name="<?=$key?>" value="1" <?=lab($key)?'checked':''?>> <?=e($spec)?>
<?php elseif($spec[1]===null):?><?=e($spec[0])?> <input name="<?=$key?>" maxlength="60" value="<?=e(lab($key))?>">
<?php else:?><?=e($spec[0])?> <select name="<?=$key?>"><?php foreach($spec[1] as $value=>$label):?><option value="<?=e($value)?>" <?=(string)$value===lab($key)?'selected':''?>><?=e($label)?></option><?php endforeach ?></select><?php endif ?></label>
<?php endforeach ?></fieldset>
<?php endforeach ?>
<p>Higher resolutions depend on the available MP4. Embedded and Flash players use their own controls.</p>
<button class="yel_btn" type="submit">Save settings</button> <button type="submit" name="reset" value="1">Restore defaults</button>
<button id="forgetPlayed" type="button">Clear recommendations and recent channels</button> <span role="status" id="forgot"></span>
</form></section>
