<?php
define('BL',1);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD']);
header('Content-Type: text/html; charset=utf-8');

require __DIR__.'/app/base.php';
require __DIR__.'/app/render.php';
require __DIR__.'/app/account.php';
readAccount();
$view=arg('view','home');$q=substr(arg('q'),0,360);$id=arg('v');
if($q!==''&&preg_match('~^(?:(?:https?://)?(?:(?:www|m)\.)?bilibili\.com/video/)?(BV[a-z0-9]{10}|av[1-9]\d{0,17}|[1-9]\d{0,17})(?:[/?#].*)?$~iD',$q,$m)&&arg('f')!=='channels'){
 $s=$m[1];$id=strtolower(substr($s,0,2))==='bv'?'BV'.substr($s,2):'av'.preg_replace('/^av/i','',$s);
 header('Location: '.url(['view'=>'watch','v'=>$id,'p'=>preg_match('/[?&]p=(\d+)/',$q,$pm)?(int)$pm[1]:1]));exit;
}
if($view==='watch'&&!vid($id))$view='videos';
if($view==='search')$view=arg('f')==='channels'?'channels':'videos';
$routes=['home'=>'Home','videos'=>'Browse','channels'=>'Browse','community'=>'Community','channel'=>'Channel','watch'=>'Watch','login'=>'Login','library'=>'Library','help'=>'Help'];
if(!isset($routes[$view]))$view='home';
$page=max(1,min(100,(int)arg('page','1')));
$nav=['home'=>tr('Home','首页'),'videos'=>tr('Videos','视频'),'channels'=>tr('Channels','频道'),'community'=>tr('Community','社区')];
$active=$view==='watch'?'videos':($view==='channel'?'channels':$view);
$usePlayer=in_array($view,['home','watch','community','channel']);
$login='https://passport.bilibili.com/login';
?><!doctype html>
<html class="<?=($_COOKIE['bldark']??'')==='1'?'dark':''?>" lang="<?=$cn?'zh-CN':'en'?>"><head>
<meta charset="utf-8"><meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>BiliLite - <?=e($nav[$active]??ucfirst($view))?></title>
<link rel="stylesheet" href="css/m.css"><link rel="stylesheet" href="css/lite.css?v=27"><link rel="stylesheet" href="css/edition.css?v=30"><link rel="stylesheet" href="css/playback.css?v=30"></head>
<body class="<?=trim(($plain?'plain ':'').($low?'low':''))?>">
<div class="wrapper">
<?php require __DIR__.'/app/Header.php';
if($view==='home'&&($_COOKIE['blny27']??'')!=='hide')require __DIR__.'/app/Banner.php';?>
<main class="bottom_wrapper">
<?php require __DIR__.'/app/'.$routes[$view].'.php';?>
<div class="cl"></div>
</main>
<footer><form action="index.php" method="get"><input type="hidden" name="view" value="search"><input type="search" aria-label="Search videos" name="q" class="search_bar"> <input type="submit" class="search_button" value="<?=tr('Search','搜索')?>"></form>
<div class="footcols"><div><b>About BiliLite</b><br><a href="?view=help">About &amp; privacy</a> &nbsp; <a href="#" id="resetBanner">Show 2027 banner</a><br><a href="https://www.bilibili.com/">Bilibili</a> &nbsp; <a href="https://github.com/MidLii/MidLii">MidLii source</a></div>
<div><b>Help &amp; Info</b><br><a href="?view=help">Help Center</a> &nbsp; <a href="?view=login">QR sign-in</a><br><a href="#" data-pref="blplain"><?=$plain?'Show thumbnails':'Text only'?></a> &nbsp; <a href="#" data-pref="blcn"><?=tr('中文','English')?></a></div>
<div><b>Your Account</b><br><a href="?view=library">Favorites</a> &nbsp; <a href="?view=library&amp;tab=subs">Subscriptions</a><br><a href="?view=library&amp;tab=history">Watch history</a> &nbsp; <a href="?view=login">Sign In</a></div></div></footer>
</div>
<script src="js/site.js?v=30"></script>
<?php if($view==='channel'&&!$plain&&!$low):?><script src="js/palette.js?v=27"></script><?php endif ?>
<?php if($view==='watch'):?><script src="js/share.js?v=28"></script><?php endif ?>
<?php if($usePlayer):?>
<?php if(!$low):?><script src="js/jquery.js"></script><script src="vlPlayer/main19.js?v=30"></script><script src="vlPlayer/skins/2009HD/skin.js"></script><?php endif ?>
<script src="js/watch.js?v=30"></script>
<?php endif ?>
</body></html>
