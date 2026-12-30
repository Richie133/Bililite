<?php
// Generate a static landing page and one share page for each catalog video.
if(PHP_SAPI!=='cli')exit;
define('BL',1);
require __DIR__.'/../site/app/base.php';
require __DIR__.'/../site/app/previews.php';
$dest=__DIR__.'/../docs';
foreach(['','/img','/covers'] as $sub)if(!is_dir($dest.$sub))mkdir($dest.$sub,0755,true);
copy(__DIR__.'/../site/img/preview.jpg',$dest.'/img/preview.jpg');
foreach(array_merge([null],$catalog) as $clip){
 $name=$clip?$clip['id']:'index';
 if($clip&&!vid($name))throw new Exception('Invalid catalog identifier');
 $target=$clip?publicWatch($name,1):publicRoot().'index.php';
 $img=$clip?'covers/'.$name.'.jpg':'img/preview.jpg';
 if($clip)copy(__DIR__.'/../site/'.$img,$dest.'/'.$img);
 ob_start();
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($clip?nameOf($clip).' | BiliLite':'BiliLite')?></title>
<?php pageCard($clip,1,true); ?>
<style>body{background:#081628;color:#fff;font:16px/1.45 Arial,sans-serif;margin:5% auto;max-width:670px;padding:0 18px}a{color:#64d8ff}img{width:100%;border-radius:7px}h1{font-size:26px}b{color:#ff94b3}a.go{background:#f775a0;padding:10px 16px;border-radius:5px;color:#091326;font-weight:bold;text-decoration:none;display:inline-block;margin:4px 16px 4px 0}</style></head>
<body><p><b>BiliLite</b> &nbsp; / &nbsp; <?=e($clip?$clip['author']:'Classic video browsing')?></p>
<a href="<?=e($target)?>"><img src="<?=e($img)?>" alt="Open BiliLite"></a>
<h1><?=e($clip?nameOf($clip):'Watch Bilibili on older PCs, phones and TVs')?></h1>
<p><?php if($clip):?><?=duration($clip['duration'])?> &middot; <?=num($clip['views'])?> views<?php else:?>Browse classic layouts, save videos in QuickList and try BiliLite XL.<?php endif ?></p>
<a class="go" href="<?=e($target)?>"><?=$clip?'Watch on BiliLite':'Open BiliLite'?></a>
<?php if($clip):?><a href="<?=e(original($name))?>">Watch on Bilibili</a><?php else:?><a href="https://github.com/Richie133/Bililite">GitHub</a><?php endif ?>
</body></html>
<?php file_put_contents($dest.'/'.$name.'.html',ob_get_clean());
}
