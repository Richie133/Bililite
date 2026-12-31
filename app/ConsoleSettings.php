<?php defined('BL') or exit;$tvSettings=true;?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html><head><meta name="viewport" content="width=device-width, initial-scale=1"><title>TestLii</title><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<link rel="stylesheet" href="css/console.css?v=38"><?php if(smartTV()):?><link rel="stylesheet" href="css/tv.css"><?php endif ?></head><body class="<?=$bitview?'tvBit':'tvClassic'?>">
<div id="tv"><div class="head"><a href="<?=smartTV()?'xl.php':'console.php'?>"><img src="<?=$brandImage?>" width="130" height="44" alt="BiliLite"></a>
<a class="tab" id="tvHome" href="<?=smartTV()?'xl.php':'console.php'?>">Videos</a> <?=smartTV()?'Smart TV':'PS3 / Wii'?></div>
<?php require __DIR__.'/TestLii.php';?>
</div><script src="js/tv-settings.js"></script></body></html>
