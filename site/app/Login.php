<?php defined('BL') or exit;
require_once __DIR__.'/pair.php';
$feedback=['expired'=>'This authorization request expired. Start again in the same browser.','failed'=>'Bilibili could not verify your profile. Check the app settings and USER_INFO permission.','cancel'=>'Authorization was canceled.','out'=>'Signed out of BiliLite.','disabled'=>'Account connection is unavailable on this host.','invalid'=>'That pairing code is incorrect, used or expired. Generate another code on your phone.'];
?>
<h1 class="pagehead"><?=tr('Sign In','登录')?></h1>
<?php if(isset($feedback[arg('status')])):?><p class="notice"><?=e($feedback[arg('status')])?></p><?php endif ?>
<div class="loginL">
<h3><?=tr('Connect your Bilibili account','关联哔哩哔哩账号')?></h3>
<?php if($canConnect):?>
<p><b><?=tr('On this device','在此设备上')?></b><br><?=tr('Approve access on Bilibili. BiliLite will show your verified display name and avatar for up to 30 minutes.','在哔哩哔哩确认授权后，BiliLite 将显示你的昵称和头像，最长 30 分钟。')?></p>
<?php if(pairingFolder()):?>
<p><b><?=tr('On another device','在另一台设备上')?></b><br><?=tr('Scan with your phone camera. Sign in on the phone, select Get pairing code, then enter that code on your own computer. Never send it to anyone.','用手机相机扫码，在手机上登录，选择获取配对码，再在自己的电脑上输入。请勿转发配对码。')?></p>
<?php endif ?>
<?php else:?><p><?=tr('This site needs an approved Bilibili app before it can connect accounts. The site owner can follow the account setup guide.','站长需要配置已审核的哔哩哔哩应用才能关联账号。')?></p>
<p><a href="https://github.com/Richie133/Bililite/blob/main/SETUP.md">Account setup guide</a></p><?php endif ?>
<p><b><?=tr('Your library','我的收藏')?></b><br><?=tr('QuickList, ratings, favorites and subscriptions stay in this browser. Posting and following happen on Bilibili.','队列、评分、收藏和订阅只保存在本机。评论和关注需在哔哩哔哩完成。')?></p>
</div>
<div class="loginR"><div><div><?php if($bitview):echo bitviewLogo(108,42);else:?><img src="<?=$brandImage?>" width="108" height="42" alt="BiliLite"><?php endif ?>
<?php if($identity):?>
<p><?=avatar($identity,48)?><br><strong><?=e($identity['name'])?></strong></p>
<p><a href="?view=library"><?=tr('Open My Account','进入我的账号')?></a></p>
<?php if(pairingFolder())authForm('issue',tr('Get pairing code','获取配对码'));authForm('logout',tr('Sign out of BiliLite','退出 BiliLite'));elseif($canConnect):?>
<h3><?=tr('Authorize with Bilibili','使用哔哩哔哩授权')?></h3>
<?php authForm('desktop',tr('Desktop authorization','电脑授权'));authForm('mobile',tr('Mobile authorization','手机授权'));?>
<p class="s"><?=tr('Desktop approval opens in a new tab. Return here when done.','电脑授权会在新标签页打开，完成后请返回。')?></p>
<?php if(pairingFolder()&&arg('phone')!=='1'):?>
<hr><b><?=tr('Sign in with your phone','手机扫码登录')?></b>
<div id="pairQR" data-url="<?=e(dirname(appSettings()['callback']).'/index.php?view=login&phone=1')?>"></div>
<form method="post" action="auth.php" class="authform">
<input type="hidden" name="csrf" value="<?=e($formKey)?>">
<label><?=tr('Pairing code','配对码')?> <input name="pair" type="text" size="21" maxlength="24" autocomplete="off" required></label>
<button name="action" value="redeem" class="search_button"><?=tr('Connect','连接')?></button></form>
<script src="js/qrcode.js"></script>
<?php endif ?>
<script src="js/connect.js"></script>
<?php else:?>
<h3><?=tr('Guest mode','访客模式')?></h3>
<p><?=tr('Account connection is not configured. You can still browse and save videos.','尚未配置账号关联，你仍可以浏览和收藏视频。')?></p>
<p><a class="yel_btn" href="?view=library"><?=tr('Open My Library','我的收藏')?></a></p>
<?php endif ?></div></div></div>
