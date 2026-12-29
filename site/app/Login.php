<?php defined('BL') or exit;
$feedback=['expired'=>'This authorization request has expired. Start again in the same browser.','failed'=>'Bilibili could not confirm your profile. Check the application settings and USER_INFO permission.','cancel'=>'Authorization was canceled.','out'=>'Signed out of BiliLite.','disabled'=>'Account connection is unavailable on this host.'];
?>
<h1 class="pagehead">Sign In</h1>
<?php if(isset($feedback[arg('status')])):?><p class="notice"><?=e($feedback[arg('status')])?></p><?php endif ?>
<div class="loginL">
<h3>Connect your Bilibili account</h3>
<p><b>Authorize your profile</b><br>Choose mobile or desktop authorization and approve access on Bilibili. When connected, BiliLite shows your display name and avatar for up to 30 minutes.</p>
<p><b>Sign in by QR code</b><br>Open Bilibili’s login page and scan the code with the Bilibili app. This signs you in on Bilibili. You can then comment, like or follow on the original pages.</p>
<p><b>Your library</b><br>Stars, favorites, subscriptions and history stay in this browser. People sharing this browser profile can see the same library.</p>
</div>
<div class="loginR"><div><div><img src="<?=$brandImage?>" width="108" height="42" alt="BiliLite">
<?php if($identity):?>
<p><?=avatar($identity,48)?><br><strong><?=e($identity['name'])?></strong></p>
<p><a href="?view=library">Open My Account</a></p>
<?php authForm('logout','Sign out of BiliLite');elseif($canConnect):?>
<h3>Authorize with Bilibili</h3>
<?php authForm('mobile','Mobile authorization');authForm('desktop','Desktop authorization'); ?>
<p class="s">Continue in the same browser to finish.</p>
<?php else:?>
<h3>Account authorization</h3>
<p>Mobile and desktop authorization are unavailable here. Use QR sign-in below.</p>
<?php endif ?></div></div>
<div><div><b>Bilibili app scanner</b><p><a class="search_button" target="_blank" rel="noopener noreferrer" href="<?=$login?>">Open QR sign-in</a></p><span class="s">passport.bilibili.com</span></div></div></div>
