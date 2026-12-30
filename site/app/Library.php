<?php defined('BL') or exit;
$tab=arg('tab','favorites');$tabs=['favorites'=>'Favorites','later'=>'Watch Later','subs'=>'Subscriptions','history'=>'History'];if(!isset($tabs[$tab]))$tab='favorites';?>
<h1 class="pagehead">My Library</h1>
<?php if($identity): ?><div class="accountBox"><?=avatar($identity,44)?> <b><?=e($identity['name'])?></b> · Bilibili connected <?php authForm('logout','Sign out'); ?></div><?php endif ?>
<div class="profileTabs"><a href="?view=quicklist">QuickList <span class="qlCount"></span></a> &nbsp; <?php foreach($tabs as $k=>$n):?><a href="?view=library&amp;tab=<?=$k?>"><?=$tab===$k?'<b>'.$n.'</b>':$n?></a> &nbsp; <?php endforeach ?></div>
<div id="library" data-list="<?=$tab?>" data-plain="<?=(int)$plain?>"></div>
<p>Stored in this browser. <a href="?view=help">How it works</a></p>
<?php if($tab==='history'):?><button id="clearHistory">Clear watch history</button><?php endif ?>
