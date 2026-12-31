<?php
defined('BL') or exit;
$channels=$view==='channels';$cat=(int)arg('c');$live=arg('live')==='1';
$cats=$channels?[0=>'All Channels',1=>'Animators',138=>'Comedians',21=>'Directors',4=>'Gamers',188=>'Tech Creators',3=>'Musicians',202=>'Reporters',211=>'Food Creators']:$categories;
if($era&&!$channels)$cats=[0=>tr('All videos','全部视频')]+eraCats()+$cats;
if(!isset($cats[$cat]))$cat=0;
$tabs=$channels?['views'=>'Most Viewed','alpha'=>'By Name','replies'=>'Most Discussed','likes'=>'Top Rated']:['date'=>'Newest','views'=>'Most Viewed','replies'=>'Most Discussed','likes'=>'Top Rated'];
if(!$channels)$tabs['oldest']='Oldest';
$sort=arg('sort',!$channels&&lab('oldFirst')?'oldest':'views');if(!isset($tabs[$sort]))$sort='views';
$period=(int)arg('days');if(!in_array($period,[0,1,7,30]))$period=0;
$opts=['view'=>$view,'sort'=>$sort,'days'=>$period,'c'=>$cat,'q'=>$q,'live'=>(int)$live];
if($era){
 $catalogForBrowse=eraPool();
 if(arg('f')==='title'&&!$channels)$opts['f']='title';
}else $catalogForBrowse=$catalog;
$lost=false;$rows=[];$results=[];$next=false;$remote=false;
if($q!==''){
 $data=searchapi($q,$page,$channels);$next=($data['numPages']??0)>$page;$remote=is_array($data);$lost=!$remote;
 if($channels){
  foreach(($data['result']??[]) as $r){
   if(!digits($r['mid']??''))continue;
   $results[]=['author'=>clean($r['uname']),'mid'=>(string)$r['mid'],'face'=>thumb($r['upic']??'',true),'id'=>$r['res'][0]['bvid']??'','fans'=>(int)($r['fans']??0),'videos'=>(int)($r['videos']??0),'views'=>0,'likes'=>0,'replies'=>0,'date'=>0];
  }
  if($results){
   $tabs=['views'=>'Most Subscribers','alpha'=>'By Name'];if(!isset($tabs[$sort]))$sort='views';
  }else{
   $backup=searchapi($q,$page);
   $results=many($backup['result']??[]);
   $next=($backup['numPages']??0)>$page;$remote=is_array($backup);$lost=!$remote;
   $fromVideos=(bool)$results;
  }
 }else $results=many($data['result']??[]);
 if(!$results&&$page===1)$results=array_filter($catalogForBrowse,function($v)use($q,$channels){return stripos($v['author'].(' '.$v['title'].' '.($v['en']??'')),$q)!==false;});
 if(isset($opts['f']))$results=array_filter($results,function($v)use($q){return stripos($v['title'].' '.($v['en']??''),$q)!==false;});
}elseif($cat){
 $results=many(api("web-interface/ranking/region?rid=$cat&day=3"));
 $remote=(bool)$results;$lost=!$remote;
 if(!$results)$results=$era?eraSection($catalogForBrowse,$cat):array_filter($catalogForBrowse,function($v)use($cat){return $v['cat']==$cat;});
}elseif($live||$period){
 $results=feed($page);$remote=(bool)$results;$lost=!$remote;$next=$remote&&$page<100;
 if(!$results)$results=$catalog;
}else $results=$catalog;
$results=array_filter($results,'visibleRow');
if($period)$results=array_filter($results,function($v)use($period){return $v['date']>=time()-86400*$period;});
if($channels){foreach($results as $r)if($r['mid']!=='')$rows[$r['mid']]=$r;}
else $rows=$results;
usort($rows,function($a,$b)use($sort){if($sort==='oldest')return $a['date']<=>$b['date'];return $sort==='alpha'?strcasecmp($a['author'],$b['author']):(($b['fans']??$b[$sort])<=>($a['fans']??$a[$sort]));});
if(!$remote){$next=count($rows)>16*$page;$rows=array_slice($rows,($page-1)*16,16);}
if($era){require __DIR__.'/EraBrowse.php';return;}
?>
<div class="vc_l"><div class="vc_cats"><div><?=tr('Categories','分类')?></div><ul>
<?php foreach($cats as $k=>$label):?><li><a href="<?=linkto(['view'=>$view,'c'=>$k,'sort'=>$sort])?>"><?=$k===$cat?'<b>'.e($label).'</b>':e($label)?></a></li><?php endforeach ?>
</ul></div>
<p class="browseLinks"><a href="?view=<?=$view?>&amp;live=1"><?=tr('Live listings','实时列表')?></a> · <a href="?view=<?=$view?>"><?=tr('Catalog','精选')?></a></p>
</div>
<div class="vc_r"><?php if($q!==''):?><div id="searchRelated"></div><?php endif ?><div class="vc_hd"><ul>
<?php foreach($tabs as $k=>$label):?><li><a <?=$k===$sort?'class="current"':''?> href="<?=linkto(['sort'=>$k]+$opts)?>"><?=$label?></a></li><?php endforeach ?>
</ul></div>
<div class="vc_nav"><div style="float:left">in <strong><?=e($q!==''?'“'.$q.'”':($cat?$cats[$cat]:($live?'Live listings':($channels?'All Channels':'All Categories'))))?></strong></div>
<div class="vc_nav_r"><ul><?php if(!$channels||$q===''): foreach([1=>'Today',7=>'This Week',30=>'This Month',0=>'All Time'] as $d=>$label):?><li><a href="<?=linkto(['days'=>$d]+$opts)?>"><?=$d===$period?'<b class="currentDate">'.$label.'</b>':$label?></a></li><?php endforeach;endif ?></ul></div></div>
<?php if($lost)fallback();if(!empty($fromVideos))echo '<p class="s vw">Showing creators of matching videos.</p>';
if($channels):?><div class="vc_channels">
<?php foreach($rows as $v):?><div><a href="<?=getchan($v)?>"><?=e(creatorName($v['author'],$v['mid']))?></a><div><a href="<?=getchan($v)?>"><?=avatar($v,80)?></a><div class="numbers"><?php if(isset($v['fans'])):?><?=num($v['videos'])?><br>Videos<br><br><?=num($v['fans'])?><br>Followers<?php else:?><?=num($v['views'])?><br>Views<br><br><?=num($v['likes'])?><br>Likes<?php endif ?></div></div></div><?php endforeach ?></div>
<?php else:cards($rows);endif ?>
<div class="cl"></div>
<?php if(!$rows):?><p>No results in this selection. <a href="?view=<?=$view?>">Show all</a></p><?php endif ?>
<div class="pagination"><?php if($page>1):?><a href="<?=linkto(['page'=>$page-1]+$opts)?>">‹ Previous</a><?php endif ?> Page <?=$page?> <?php if($next):?><a href="<?=linkto(['page'=>$page+1]+$opts)?>">Next ›</a><?php endif ?></div>
<?php if($q!==''):?><p><a href="https://search.bilibili.com/<?=$channels?'upuser':'all'?>?keyword=<?=rawurlencode($q)?>">Search Bilibili directly</a></p><?php endif ?>
<p class="s vw"><?=isset($rows[0]['fans'])?'Follower counts from channel search.':'Rankings use the current selection. Top Rated sorts by Bilibili likes. Stars show your own ratings.'?></p>
</div>
