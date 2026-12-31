<?php defined('BL') or exit;
$pool=eraPool();
$recent=$pool;
usort($recent,function($a,$b){return $b['date']<=>$a['date'];});
?>
<div class="eraLeft">
 <div id="recommended" class="eraGrid">
 <div class="eraPicks"><?php if($miku):?><a class="madLabel" href="?view=videos">动画/音乐/游戏 <i>Animation/Music/Game</i></a><?php endif ?><?php homeTabs(tr('Recommended','推荐'));?></div>
 <?php cards(array_slice($pickedRows,0,$miku?15:4),true);?>
 </div>
 <?php if($miku):?>
 <div class="madTitle"><a href="?view=videos"><?=tr('Latest submissions','最新投稿')?></a> <i>New Videos</i></div>
 <?php eraGrid(array_slice(array_filter($recent,function($v)use($pickedRows){return !in_array($v['id'],array_column($pickedRows,'id'),true);}),0,20));?>
 <div class="eraBox"><h3><?=tr('Links','友情链接')?></h3><p><a href="https://www.bilibili.com/">哔哩哔哩</a>　<a href="?view=hall"><?=eraPages()['hall']?></a>　<a href="?view=guestbook"><?=eraPages()['guestbook']?></a>　<a href="?view=poll"><?=eraPages()['poll']?></a></p></div>
 <?php else:foreach(['douga'=>1,'music'=>3,'game'=>4,'happy'=>5] as $code=>$cat):?>
 <a class="eraBanner eb-<?=$code?>" href="?view=videos&amp;c=<?=$cat?>" aria-label="<?=eraCats()[$cat]?>"><span><?=eraCats()[$cat]?></span><i></i></a>
 <?php eraGrid(array_slice(eraSection($pool,$cat),0,10));endforeach;endif ?>
</div>
<div class="eraRight">
<?php if($miku):?>
 <div class="eraBox">
 <h3><span><a href="?view=ranking"><?=tr('Rank','排行')?></a>　<a href="?view=community"><?=tr('Discuss','评论')?></a>　<a href="?view=channels"><?=tr('Members','会员')?></a></span><?=tr('Community','互动中心')?></h3>
 <div class="eraUser"><?php if($identity):?><?=avatar($identity,40)?> <?=e($identity['name'])?> · <a href="?view=library"><?=tr('My library','我的收藏')?></a>
 <?php else:?><a class="eraLogin" href="?view=login"><?=tr('Member login','会员登录')?></a> <a href="?view=register"><?=tr('Register','注册帐号')?></a>　<a href="?view=recover"><?=tr('Forgot password?','忘记密码?')?></a><?php endif ?></div>
 <div class="eraFaces"><b><?=tr('Featured members','推荐会员')?></b><div>
 <?php foreach(array_slice(array_filter($homeFeed,function($v){return !empty($v['face']);}),0,4) as $person):?>
 <a href="<?=getchan($person)?>"><?=avatar($person,40)?><br><?=e(creatorName($person['author'],$person['mid']))?></a>
 <?php endforeach ?></div></div>
 </div>
 <div class="eraBox"><h3><?=tr('Latest updates','最近更新')?></h3><?php eraList($recent,14,true);?></div>
 <div class="eraBox"><h3><?=eraPages()['poll']?></h3><p><a href="?view=poll"><?=tr('How did you discover us?','你是从哪儿得知本站的？')?></a></p></div>
<?php else:?>
 <a class="eraHot" href="?view=ranking" aria-label="<?=tr('Hot videos','热门视频')?>"></a>
 <?php foreach(array_slice($popular?:$pool,0,5) as $n=>$v):?>
 <div class="eraRank"><div class="rankTop">
 <?php if(!$plain):?><a class="rankImg" href="<?=watch($v)?>"><img loading="lazy" alt="" src="<?=e($v['pic'])?>"></a><?php endif ?>
 <span><?php if(lab('counts')!=='hidden'):?><?=tr('Replies','评论')?> <b><?=num($v['replies'])?></b><br><?=tr('Views','点击')?> <b><?=viewsText($v['views'])?></b><br><?php endif ?>
 Up主 <a href="<?=getchan($v)?>"><?=e(creatorName($v['author'],$v['mid']))?></a></span>
 <img class="rankNumber" alt="#<?=$n+1?>" src="img/era/<?=$n+1?>.gif"></div>
 <a href="<?=watch($v)?>"><?=e(nameOf($v))?></a><p><?=e($v['desc']??'')?></p>
 </div><?php endforeach ?>
 <a class="eraNew" href="?view=videos&amp;sort=date" aria-label="<?=tr('Latest','最新投稿')?>"></a>
 <?php eraList($recent,14,true);endif ?>
</div>
