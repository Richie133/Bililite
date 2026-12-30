<?php
defined('BL') or exit;
// A trusted public URL, never derived from Host or query parameters.
// Set BILI_SHARE_PAGES=1 (or change false to true) only after publishing docs/.
function sharePagesReady(){return getenv('BILI_SHARE_PAGES')==='1'||false;}
function publicRoot(){return 'https://bililite.gt.tc/';}
function cardRoot(){return 'https://richie133.github.io/Bililite/';}
function publicWatch($id,$part){
 return publicRoot().'index.php'.url(['view'=>'watch','v'=>$id,'p'=>$part]);
}
function shareLink($id,$part){
 return sharePagesReady()&&isset($GLOBALS['byid'][$id])&&$part===1?cardRoot().$id.'.html':publicWatch($id,$part);
}
function pageCard($clip=null,$part=1,$static=false){
 $base=$static?cardRoot():publicRoot();
 $name='BiliLite';$title='BiliLite • Classic video browsing';
 $desc='Discover Bilibili videos, build a QuickList and watch on your TV with BiliLite XL.';
 $img=$base.'img/preview.jpg';$url=$base.($static?'':'index.php');
 if($clip){
  $id=$clip['id'];$title=nameOf($clip).($part>1?' • Part '.$part:'');
  $desc=$clip['author'].' • '.duration($clip['duration']).' • '.num($clip['views']).' views on Bilibili';
  $url=$static?$base.$id.'.html':publicWatch($id,$part);
  if(isset($GLOBALS['byid'][$id]))$img=$base.'covers/'.$id.'.jpg';
  elseif(publicImage($clip['pic']??''))$img=$clip['pic'];
 }
 echo '<link rel="canonical" href="'.e($url).'">'."\n";
 foreach(['og:site_name'=>$name,'og:type'=>$clip?'video.other':'website','og:title'=>$title,'og:description'=>$desc,'og:url'=>$url,'og:image'=>$img,'og:image:alt'=>$title] as $property=>$content)
  echo '<meta property="'.$property.'" content="'.e($content).'">'."\n";
 foreach(['description'=>$desc,'theme-color'=>'#fb7299','twitter:card'=>'summary_large_image','twitter:title'=>$title,'twitter:description'=>$desc,'twitter:image'=>$img] as $property=>$content)
  echo '<meta name="'.$property.'" content="'.e($content).'">'."\n";
}
