<?php defined('BL') or exit;
require __DIR__.'/colors.php';
$mid=arg('mid');$hint=substr(arg('name'),0,160);
if(!digits($mid)){echo '<p>Choose a creator from <a href="?view=channels">Channels</a>.</p>';return;}
$vs=array_values(array_filter($era?eraPool():$catalog,function($v)use($mid){return $v['mid']===$mid;}));
$profile=api('web-interface/card?mid='.$mid);
$info=$profile['card']??[];
if((string)($info['mid']??'')!==$mid)$info=[];
if(!$vs&&vid($id)){$v=getvideo($id);if($v['mid']===$mid)$vs[]=$v;}
$needle=$info['name']??$vs[0]['author']??$hint;
$d=$needle!==''?searchapi($needle):null;
foreach(many($d['result']??[]) as $v)if($v['mid']===$mid&&!in_array($v['id'],array_column($vs,'id'),true))$vs[]=$v;
$name=$info['name']??$vs[0]['author']??('UID '.$mid);
$name=creatorName($name,$mid);
$vs=array_values(array_filter($vs,'visibleRow'));
$profileURL='https://space.bilibili.com/'.$mid;
$pic=$vs[0]['face']??'';
$face=thumb($info['face']??'',true);
$local=is_file(__DIR__.'/../faces/'.$mid.'.jpg')?'faces/'.$mid.'.jpg':'';
$face=$face?:($local?:$pic);
if($era){require __DIR__."/EraChannel.php";return;}
[$hue,$saturation]=lab('neutral')||lab('defaultFace')?[208,20]:avatarPalette(($plain||$low)?'':$face,$mid);
$pattern=abs(crc32($mid))%3;
?>
<div class="channel design<?=$pattern?>" data-sample="<?=!$plain&&publicImage($face)&&empty($sampledFace)?1:0?>" style="--h:<?=(int)$hue?>;--s:<?=(int)$saturation?>%">
<div class="channel_banner creatorBanner">
<div class="profilePhoto" data-backup="<?=e($local)?>"><?=avatar(['face'=>$face],88)?></div>
<div class="profileIntro" data-channel="<?=e($mid)?>"><strong><?=e($name)?></strong><span>UID <?=e($mid)?><?php if(isset($info['fans'])):?> · <?=num($info['fans'])?> followers<?php endif ?><?php if(isset($profile['archive_count'])):?> · <?=num($profile['archive_count'])?> videos<?php endif ?></span></div>
<div class="followBox"><a class="yel_btn" href="<?=$profileURL?>" target="_blank" rel="noopener">Follow on Bilibili</a></div>
</div>
<div class="profileTabs"><a href="<?=$profileURL?>">Channel</a> | <a href="#videos">Videos</a> | <a href="<?=$profileURL?>/favlist">Favorites</a> | <a href="<?=$profileURL?>/fans/fans">Subscribers</a> | <a href="<?=$profileURL?>/fans/follow">Subscriptions</a></div>
<div class="profileL"><div class="grayTitle">About <?=e($name)?></div><div class="profileBox">
<?php if(!empty($info['sign'])):?><p><?=nl2br(e(preg_replace('~[^[:space:]]+@[^[:space:]]+~u','',$info['sign'])))?></p><?php endif ?>
<a href="<?=$profileURL?>">View full Bilibili profile</a>
<?php if($vs):?><p><button data-store="subs" data-item="<?=packed($vs[0])?>">Subscribe locally</button></p><?php endif ?></div>
<div class="grayTitle">Connect</div><div class="profileBox"><a href="https://message.bilibili.com/#/whisper/mid<?=$mid?>">Send Message</a><br><?php if(!lab('noCommunity')):?><a href="<?=$profileURL?>/dynamic">Channel Updates</a><br><?php endif ?><button data-copy="channelURL">Copy channel link</button><input id="channelURL" aria-label="Channel URL" readonly value="<?=$profileURL?>"></div></div>
<div class="profileR"><?php if($vs){player($vs[0],'full');describe($vs[0]);}?>
<div class="grayTitle" id="videos">Videos</div><div class="profileBox"><?php if($vs)cards(array_slice($vs,0,8),true);?><div class="cl"></div><a href="<?=$profileURL?>/upload/video">All videos on Bilibili</a></div></div>
<div class="cl"></div></div>
