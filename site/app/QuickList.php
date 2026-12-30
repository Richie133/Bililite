<?php defined('BL') or exit;?>
<h1 class="pagehead">QuickList <span class="qlCount"></span></h1>
<div id="vm-layout-left" class="vc_l"><div class="vc_cats"><div><?=tr('My Library','我的收藏')?></div><ul>
<li><a href="?view=library&amp;tab=history"><?=tr('History','历史记录')?></a></li>
<li><a href="?view=library&amp;tab=subs"><?=tr('Subscriptions','订阅')?></a></li>
<li><a href="?view=library"><?=tr('Favorites','收藏')?></a></li>
<li><a href="?view=library&amp;tab=later"><?=tr('Watch Later','稍后再看')?></a></li>
<li><b>QuickList</b></li></ul></div></div>
<div id="vm-layout-right" class="vc_r"><div id="qlManager"></div>
<p class="smallprint"><?=tr('Use + on a thumbnail to queue videos in this browser. Watch Later is separate.','点击缩略图上的 + 加入本机队列，与稍后再看分开保存。')?></p>
<noscript>QuickList needs JavaScript and local browser storage.</noscript></div>
