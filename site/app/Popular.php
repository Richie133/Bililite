<?php
defined('BL') or exit;

// The viewer's playback history never leaves the browser.
function savedPopular(){
 static $rows;
 if(!isset($rows))$rows=json_decode(file_get_contents(__DIR__.'/popular.json'),true)?:[];
 return $rows;
}
function popularRows($data){
 $saved=array_column(savedPopular(),null,'id');
 $out=[];
 foreach(many($data['list']??[],20) as $v){
  if(isset($saved[$v['id']])){
   $old=$saved[$v['id']];
   $v['pic']=$old['pic'];$v['cat']=$old['cat'];$v['en']=$old['en'];
  }
  $out[]=$v;
 }
 return $out;
}
function homeVisible($rows){
 return array_values(array_filter($rows,static function($v){return visibleRow($v,false);}));
}
function popularFeed(){
 return popularRows(api('web-interface/popular?pn=1&ps=20'));
}
function homeTabs($label,$icon=''){
 global $trending;
 ?><a id="picksTab" href="?view=home" aria-pressed="<?=$trending?'false':'true'?>"><?php if($icon!==''):?><img src="img/<?=e($icon)?>.png" alt=""><?php endif ?><span><?=e($label)?></span></a>
 <a id="trendsTab" href="?view=home&amp;feed=trending" aria-pressed="<?=$trending?'true':'false'?>"><span><?=tr('Trending','热门')?></span></a><?php
}
function homeSelection($homeFeed,$popular,$order,$trending){
 $size=!empty($GLOBALS['miku'])?15:8;
 if($trending)return array_slice($popular,0,$size);
 if($order!=='local')return array_slice($homeFeed,0,$size);
 // Start with recent popular uploads from different categories.
 $seen=[];$selected=[];$rest=[];
 foreach($popular as $row){
  if(!isset($seen[$row['cat']]))$selected[]=$row;
  else $rest[]=$row;
  $seen[$row['cat']]=true;
 }
 return array_slice(array_merge($selected,$rest,$homeFeed),0,$size);
}
