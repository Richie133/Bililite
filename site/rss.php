<?php
define('BL',1);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD']);
require __DIR__.'/app/base.php';
require __DIR__.'/app/previews.php';
require __DIR__.'/app/Era.php';
$cat=(int)arg('c');
if($cat&&!isset(eraCats()[$cat]))rejectRequest();
$homeFeed=$era?$catalog:array_merge($catalog,json_decode(file_get_contents(__DIR__.'/app/eraCatalog.json'),true)?:[]);
$list=eraPool();
if($cat)$list=eraSection($list,$cat);
usort($list,function($a,$b){return $b['date']<=>$a['date'];});
header('Content-Type: application/rss+xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<rss version="2.0"><channel>
<title>BiliLite · <?=e(eraCats()[$cat]??'Videos')?></title>
<link><?=e(publicRoot())?></link><description>BiliLite video catalog</description>
<?php foreach(array_slice($list,0,20) as $v):?>
<item><title><?=htmlspecialchars(nameOf($v),ENT_XML1|ENT_QUOTES,'UTF-8')?></title><link><?=e(publicWatch($v['id'],1))?></link><guid isPermaLink="false"><?=e($v['id'])?></guid><pubDate><?=gmdate(DATE_RSS,$v['date'])?></pubDate></item>
<?php endforeach ?></channel></rss>
