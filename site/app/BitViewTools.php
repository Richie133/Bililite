<?php defined('BL') or exit;?>
  <div class="bvPrefs"><a href="?view=testlii">TestLii</a>
  <button type="button" id="theme"><span class="moon"><?=tr('Dark','深色')?></span><span class="sun"><?=tr('Light','浅色')?></span></button>
  <button type="button" id="cpu" aria-pressed="<?=$low?'true':'false'?>"><?=tr('Low CPU','低功耗')?> <?=$low?tr('On','开'):tr('Off','关')?></button>
  <a href="#" data-pref="blcn"><?=tr('中文','EN')?></a></div>
