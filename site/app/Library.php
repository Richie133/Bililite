<?php defined('BL') or exit;
$tab=arg('tab','favorites');$tabs=['favorites'=>'Favorites','later'=>'Watch Later','subs'=>'Subscriptions','history'=>'History'];if($era&&$cn)$tabs=['favorites'=>'我的收藏','later'=>'稍后再看','subs'=>'订阅','history'=>'播放历史'];
if(!isset($tabs[$tab]))$tab='favorites';?>
<h1 class="pagehead"><?=tr('My Library','我的收藏')?></h1>
<?php if($identity): ?><div class="accountBox"><?=avatar($identity,44)?> <b><?=e($identity['name'])?></b> · Bilibili connected <?php authForm('logout','Sign out'); ?></div><?php endif ?>
<div class="profileTabs"><a href="?view=quicklist">QuickList <span class="qlCount"></span></a> &nbsp; <?php foreach($tabs as $k=>$n):?><a href="?view=library&amp;tab=<?=$k?>"><?=$tab===$k?'<b>'.$n.'</b>':$n?></a> &nbsp; <?php endforeach ?></div>
<div id="library" data-list="<?=$tab?>" data-plain="<?=(int)$plain?>"></div>
<p><?=tr('Stored in this browser.','保存在本浏览器。')?> <a href="?view=help"><?=tr('How it works','使用帮助')?></a></p>
<?php if($tab==='history'):?><button id="clearHistory">Clear watch history</button><?php endif ?>
