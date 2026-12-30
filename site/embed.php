<?php
// This is the only frameable document. No account context or user-supplied URLs.
define('BL',1);
define('BL_EMBED',true);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD']);
require __DIR__.'/app/base.php';
require __DIR__.'/app/render.php';
header('Content-Type: text/html; charset=UTF-8');
header('X-Robots-Tag: noindex');
$id=arg('v');$part=partNumber(arg('p','1'));
// InfinityFree can append i during its browser check.
if(!vid($id)||!$part||array_diff(array_keys($_GET),['v','p','i']))rejectRequest();
$view='embed';$low=true;$plain=false;$cn=false;
// Never contact the upstream video API on an iframe impression.
$v=$byid[$id]??['id'=>$id,'pic'=>'','duration'=>0,'cid'=>''];
require __DIR__.'/app/previews.php';
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>BiliLite player</title>
<?php if(isset($byid[$id]))pageCard($v,$part);?>
<link rel="stylesheet" href="css/playback.css?v=31"></head>
<body id="embedPlayer" class="low">
<?php player($v,'embedded',$part); ?>
<a class="embedCredit" target="_blank" rel="noopener noreferrer" href="index.php<?=linkto(['view'=>'watch','v'=>$id,'p'=>$part])?>">BiliLite &#8599;</a>
<script src="js/site.js?v=31"></script><script src="js/watch.js?v=36"></script>
</body></html>
