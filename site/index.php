<?php
define('BL',1);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD']);
header('Content-Type: text/html; charset=utf-8');

require __DIR__.'/app/base.php';
$compact=($_COOKIE['blcompact']??'')==='1';
if(arg('view')==='testlii'){
 require __DIR__.'/app/preferences.php';
 if(smartTV()||defined('BL_LAN')||consoleBrowser($_SERVER['HTTP_USER_AGENT']??'')){
  header('Referrer-Policy: same-origin');
  require __DIR__.'/app/ConsoleSettings.php';
  exit;
 }
}
elseif(earlyBrowser()&&arg('layout')!=='standard'){
 require __DIR__.'/app/Legacy.php';exit;
}
elseif($xl&&arg('layout')!=='standard'&&in_array(arg('view','home'),['home','videos','search','watch'],true)){
 require __DIR__.'/app/XL.php';exit;
}
elseif(arg('layout')!=='standard'&&consoleBrowser($_SERVER['HTTP_USER_AGENT']??'')){
 require __DIR__.'/app/Console.php';
 exit;
}
require __DIR__.'/app/render.php';
require __DIR__.'/app/account.php';
readAccount();
// Send the origin on same-origin form posts, including on older engines.
if($canConnect||arg('view')==='testlii')header('Referrer-Policy: same-origin');
$view=arg('view','home');$q=substr(arg('q'),0,360);$id=arg('v');
if($q!==''&&preg_match('~^(?:(?:https?://)?(?:(?:www|m)\.)?bilibili\.com/video/)?(BV[a-z0-9]{10}|av[1-9]\d{0,17}|[1-9]\d{0,17})(?:[/?#].*)?$~iD',$q,$m)&&arg('f')!=='channels'){
 $s=$m[1];$id=strtolower(substr($s,0,2))==='bv'?'BV'.substr($s,2):'av'.preg_replace('/^av/i','',$s);
 header('Location: '.url(['view'=>'watch','v'=>$id,'p'=>preg_match('/[?&]p=(\d+)/',$q,$pm)?(int)$pm[1]:1]));exit;
}
if($view==='watch'&&!vid($id))$view='videos';
if($view==='search')$view=arg('f')==='channels'?'channels':'videos';
$routes=['quicklist'=>'QuickList','testlii'=>'TestLii','home'=>'Home','videos'=>'Browse','channels'=>'Browse','community'=>'Community','channel'=>'Channel','watch'=>'Watch','login'=>'Login','library'=>'Library','help'=>'Help'];
if($era){
 require __DIR__.'/app/Era.php';
 $routes['home']='EraHome';
 foreach(eraPages() as $key=>$label)$routes[$key]='EraPages';
}
if(!isset($routes[$view]))$view='home';
$homeFeed=array_values(array_filter($catalog,function($v){return visibleRow($v,false);}));
$order=lab('homeOrder');
if($view==='home'&&$order==='live'){
 $liveRows=array_values(array_filter(feed(1),function($v){return visibleRow($v,false);}));
 if($liveRows)$homeFeed=array_values(array_column(array_merge($liveRows,$homeFeed),null,'id'));
}
if(in_array($order,['date','views','likes'],true))usort($homeFeed,function($a,$b)use($order){return $b[$order]<=>$a[$order];});
if($view==='home'){
 require_once __DIR__.'/app/Popular.php';
 $trending=arg('feed')==='trending';
 $popular=homeVisible(savedPopular());
 if(!$homeFeed)$homeFeed=$popular;
 $recommendedRows=homeSelection($homeFeed,$popular,$order,false);
 $pickedRows=$trending?homeSelection($homeFeed,$popular,$order,true):$recommendedRows;
}
if($bitview)$routes['home']='BitViewHome';
$page=max(1,min(100,(int)arg('page','1')));
$nav=['home'=>tr('Home','首页'),'videos'=>tr('Videos','视频'),'channels'=>tr('Channels','频道'),'community'=>tr('Community','社区')];
$active=$view==='watch'?'videos':($view==='channel'?'channels':$view);
$basicWatch=$view==='watch'&&(arg('compat')==='1'||(arg('compat')!=='0'&&oldChrome()));
if(oldChrome())$low=true;
$usePlayer=!$basicWatch&&in_array($view,$era?['watch','community']:['home','watch','community','channel'],true);

require __DIR__.'/app/previews.php';
$watchPart=partNumber(arg('p','1'))?:1;
// Reserve the request budget for media lookup on the basic player's second request.
$skipDetails=$basicWatch&&$watchPart===1&&isset($byid[$id])&&(arg('play')==='1'||arg('queue')==='1');
$watchData=$view==='watch'?($skipDetails?$byid[$id]:getvideo($id)):null;
if(!empty($watchData['pages'])&&$watchPart>count($watchData['pages']))$watchPart=1;
?><!doctype html>
<html class="<?=($_COOKIE['bldark']??'')==='1'?'dark':''?>" lang="<?=$cn?'zh-CN':'en'?>"><head>
<meta charset="utf-8"><meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>BiliLite - <?=e($watchData?nameOf($watchData):($nav[$active]??ucfirst($view)))?></title>
<?php if($view==='home'||$watchData)pageCard($watchData,$watchPart); ?>
<link rel="stylesheet" href="css/m.css"><link rel="stylesheet" href="css/lite.css?v=37"><link rel="stylesheet" href="css/edition.css?v=33"><link rel="stylesheet" href="css/playback.css?v=31">
<?php if($bitview):?><link rel="stylesheet" href="css/bitview.css?v=36"><?php endif ?><?php if($basicWatch):?><link rel="stylesheet" href="css/basic.css"><?php endif ?><link rel="stylesheet" href="css/quicklist.css?v=33"><link rel="stylesheet" href="css/labs.css?v=39"><?php if((nicoSkin($htmlSkin)&&$usePlayer&&!$low)||($view==='watch'&&flashEnabled()&&nicoSkin($flashSkin))):?><link rel="stylesheet" href="vlPlayer/skins/nico11/skin.css?v=37"><?php endif;if($htmlSkin==='bv10'&&$usePlayer&&!$low):?><link rel="stylesheet" href="vlPlayer/skins/2010/skin.css?v=36"><?php endif ?><?php if($bv10):?><link rel="stylesheet" href="css/ten.css?v=35"><?php endif ?><?php if(archiveChoice($htmlSkin)&&$usePlayer&&!$low):?><link rel="stylesheet" href="vlPlayer/skins/bili/skin.css?v=39"><?php endif ?><?php if($era):?><link rel="stylesheet" href="css/era.css?v=39"><?php endif ?></head>
<body class="<?=trim(($era?'era '.($miku?'miku09 ':'bili10 ').'era-'.$view.' ':'').'skin-'.$htmlSkin.' '.($bv10?'bv10 ':'').(lab('stay')?'stay ':'').(lab('noBanner')?'noBanner ':'').(lab('list')||($bv10&&$q!=='')?'listResults ':'').($bitview?('bitview '.($compact?'bvCompact ':'')):'').($plain?'plain ':'').($low?'low':''))?>">
<div class="wrapper<?=$view==='watch'&&((!$basicWatch&&!$low&&nicoSkin($htmlSkin))||(flashEnabled()&&nicoSkin($flashSkin)))?' ncWrapper':''?>">
<?php if($era)require __DIR__.'/app/EraHeader.php';elseif($bv10)require __DIR__.'/app/Header2010.php';else require __DIR__.($bitview?'/app/BitViewHeader.php':($compact?'/app/Compact.php':'/app/Header.php'));
if(!lab('noDoodles')&&!$bitview&&!$era&&$view==='home'&&($_COOKIE['blny27']??'')!=='hide')require __DIR__.'/app/Banner.php';?>
<?php if($bitview):?><div id="bvExtras"><?php require __DIR__.'/app/BitViewTools.php';?><a href="?view=channels">Channels</a> &nbsp; <a href="?view=community">Community</a></div><?php endif ?>
<?php if($bv10):?><a class="quick10" href="?view=quicklist">QuickList <span class="qlCount"></span></a><?php endif ?>
<?php if(lab('shows')):?><a class="showsLink" href="?view=videos&amp;q=系列">Shows</a><?php endif ?>
<a class="qlMobile" href="?view=quicklist">QuickList <span class="qlCount"></span></a>
<main class="bottom_wrapper">
<?php if(!$identity&&lab('guest')!==''):?><div class="guestProfile"><a href="?view=library"><?=e(lab('guest'))?></a> · <?=tr('Local profile','本地昵称')?></div><?php endif ?>
<?php if($view==='home'&&!$homeFeed)echo '<p class="notice">No videos match your filters. <a href="?view=testlii#labs">Change filters</a></p>';else require __DIR__.'/app/'.$routes[$view].'.php';?>
<div class="cl"></div>
</main>
<?php if($era):eraFooter();else:?><footer><form action="index.php" method="get"><input type="hidden" name="view" value="search"><input type="search" aria-label="Search videos" name="q" class="search_bar"> <input type="submit" class="search_button" value="<?=tr('Search','搜索')?>"></form>
<div class="footcols"><div><b>About BiliLite</b><br><?php if(sharePagesReady()):?><a href="<?=e(cardRoot())?>">Share BiliLite</a> &nbsp; <?php endif ?><a href="?view=help">About &amp; privacy</a> &nbsp; <a href="#" id="resetBanner">Show 2027 banner</a><br><a href="https://www.bilibili.com/">Bilibili</a> &nbsp; <a href="https://github.com/MidLii/MidLii">MidLii source</a> &nbsp; <a href="?view=testlii">TestLii</a></div>
<div><b>Help &amp; Info</b><br><a href="?view=help">Help Center</a><br><a href="console.php">PS3 / Wii</a> &nbsp; <a href="?view=login">Account sign-in</a><br><a href="#" data-pref="blplain"><?=$plain?'Show thumbnails':'Text only'?></a> &nbsp; <a href="#" data-pref="blcn"><?=tr('中文','English')?></a></div>
<div><b>Your Account</b><br><a href="?view=quicklist">QuickList</a> &nbsp; <a href="?view=library">Favorites</a> &nbsp; <a href="?view=library&amp;tab=subs">Subscriptions</a><br><a href="?view=library&amp;tab=history">Watch history</a> &nbsp; <a href="?view=login">Sign In</a></div></div></footer><?php endif ?>
</div>
<?php require __DIR__.'/app/Discovery.php';?>
<script src="js/site.js?v=39"></script>
<script src="js/quicklist.js?v=33"></script>
<script src="js/discovery.js?v=39"></script>
<?php if($view==='channel'&&!$era&&!lab('neutral')&&!lab('defaultFace')&&!$plain&&!$low):?><script src="js/palette.js?v=27"></script><?php endif ?>
<?php if($view==='watch'):?><script src="js/share.js?v=35"></script><?php endif ?>
<?php if($view==='watch'&&lab('captions')!=='off'):?><script defer src="js/captions.js?v=34"></script><?php endif ?>
<?php if($usePlayer):?>
<?php if(!$low):?><script src="js/jquery.js"></script><script src="vlPlayer/main19.js?v=31"></script><script src="vlPlayer/skins/<?=archiveChoice($htmlSkin)?'bili':(nicoSkin($htmlSkin)?'nico11':($htmlSkin==='bv10'?'2010':'2009HD'))?>/skin.js?v=39"></script><?php endif ?>
<?php if(archiveChoice($htmlSkin)&&$view==='watch'&&!$low):?><script src="vlPlayer/skins/bili/comments.js?v=39"></script><?php endif ?>
<script src="js/watch.js?v=39"></script>
<?php endif ?>
<?php if($usePlayer&&!$low&&!$plain&&lab('storyboard')):?><script src="js/storyboard.js?v=34"></script><?php endif ?>
<?php if($view==='watch'&&flashEnabled()):?><script src="js/flash-check.js"></script><?php endif ?></body></html>
