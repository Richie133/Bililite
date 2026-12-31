<?php
defined('BL') or exit;

function eraCats(){
 return [1=>tr('Animation','动画'),3=>tr('Music','音乐'),4=>tr('Games','游戏'),5=>tr('Entertainment','娱乐')];
}
function eraPages(){
 return ['tags'=>tr('Tags','TAG标签'),'sitemap'=>tr('Site map','网站地图'),'rss'=>tr('Subscribe','RSS订阅'),
  'ranking'=>tr('Ranking','排行榜'),'articles'=>tr('Articles','文章'),'news'=>tr('Announcements','公告信息'),
  'hall'=>tr('Hall of Fame','名人堂'),'forum'=>tr('Forum','论坛'),'guestbook'=>tr('Guestbook','意见留言簿'),
  'register'=>tr('Register','注册帐号'),'recover'=>tr('Recover account','找回密码'),
  'links'=>tr('Links','友情链接'),'mylist'=>tr('Playlists','我的播放列表'),'wallpapers'=>tr('Wallpaper','壁纸下载'),
  'series'=>tr('Series','新番连载'),'collections'=>tr('Collections','专辑合集'),'poll'=>tr('Poll','投票调查')];
}
function eraTags(){
 return ['初音未来','东方','MAD','VOCALOID','MMD','鬼畜','游戏','动画','音乐','新番','翻唱','科技','美食','生活','搞笑','怀旧','Windows XP','音MAD','手书','舞蹈','游戏实况','绘画','动漫','数码'];
}
function eraTagLinks($list){
 foreach($list as $tag)echo '<a href="'.linkto(['view'=>'search','q'=>$tag]).'">'.e($tag).'</a> ';
}
function eraTitle($name){
 echo '<div class="eraTitle"><a href="index.php">'.tr('Home','主页').'</a> &gt; <strong>'.e($name).'</strong></div>';
}
function eraDate($v,$format='Y-m-d H:i'){
 return $v['date']?gmdate($format,28800+$v['date']):'Bilibili';
}
function eraGrid($list){
 echo '<div class="eraGrid">';
 cards($list,true);
 echo '</div>';
}
function eraList($rows,$count=10,$dates=false){
 echo '<ol class="eraList">';
 foreach(array_slice($rows,0,$count) as $v){
  echo '<li>';
  if($dates&&!lab('noTimes'))echo '<small>'.eraDate($v,'m-d').'</small>';
  echo '<a title="'.e(nameOf($v)).'" href="'.watch($v).'">'.e(nameOf($v)).'</a></li>';
 }
 echo '</ol>';
}
function eraWall($list,$channels=false){
 global $plain,$miku;
 echo '<div class="eraWall">';
 foreach($list as $v){
  $who=e(creatorName($v['author'],$v['mid']));
  $link=$channels?getchan($v):watch($v);?>
  <div class="eraEntry">
   <?php if($channels):?><a href="<?=$link?>"><?=avatar($v,72)?></a>
   <?php elseif(!$plain):?><div class="eraPic" data-queue="<?=packed($v)?>"><a href="<?=$link?>"><img loading="lazy" alt="" src="<?=e($v['pic']?:$GLOBALS['brandImage'])?>"></a></div>
   <?php else:?><span class="qlInline" data-queue="<?=packed($v)?>"></span><?php endif ?>
   <div class="entryTitle"><a href="<?=$link?>"><?=$channels?$who:e(nameOf($v))?></a></div>
   <?php if(!$channels):?>
   <div class="entryMeta"><?php if(!lab('noTimes')):?><?=eraDate($v)?>　<?php endif ?>Up主 <a href="<?=getchan($v)?>"><?=$who?></a></div>
   <?php if(lab('counts')!=='hidden'):?><div class="entryMeta"><?=tr('Plays','点击')?> <b><?=viewsText($v['views'])?></b>　<?=tr('Replies','评论')?> <b><?=num($v['replies'])?></b></div><?php endif ?>
   <?php if(!empty($v['desc'])):?><div class="entryText"><?=e($v['desc'])?></div><?php endif ?>
   <?php else:?>UID <?=e($v['mid'])?><br><?php if(isset($v['fans'])):?><?=num($v['fans'])?> <?=tr('followers','粉丝')?><?php endif;endif ?>
  </div>
 <?php }
 echo '</div>';
}
function eraFooter(){
 global $miku,$plain;
 ?>
 <div class="eraFoot">
 <?php foreach(['sitemap','tags','rss','ranking','news','guestbook','hall','links','mylist'] as $key):?>
 <a href="?view=<?=$key?>"><?=eraPages()[$key]?></a>　<?php endforeach ?>
 <a href="?view=help"><?=tr('Help &amp; privacy','帮助与隐私')?></a>　<a href="console.php">PS3 / Wii</a>　<a href="#" data-pref="blplain"><?=$plain?tr('Images','显示缩略图'):tr('Text only','纯文字')?></a>
 <p><?=$miku?'MikuFans · PADfans.cn V3.3 · 2009':'bilibili beta2 · bilibili.us level5 · 2009–2010'?>　<?=tr('Recreated by','复刻版')?> <a href="https://github.com/Richie133/Bililite">BiliLite</a>　<a href="?view=testlii#layouts">TestLii</a></p></div>
 <?php
}
// Reuse BiliLite's two bundled indexes, including under network failure.
function eraPool(){
 global $homeFeed;
 require_once __DIR__.'/Popular.php';
 return array_values(array_column(array_merge($homeFeed,homeVisible(savedPopular())),null,'id'));
}
function eraSection($pool,$id){
 return array_values(array_filter($pool,function($v)use($id){
  $category=(int)($v['cat']??0);
  if($id===5)return in_array($category,[5,138,21],true);
  return $id===$category;
 }));
}
