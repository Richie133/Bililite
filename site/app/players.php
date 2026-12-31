<?php
defined('BL') or exit;
function smartTV(){
 return preg_match('~Smart[\s_-]?TV|HbbTV|NetCast|Web0S|webOS[./ ]?TV|Tizen.+TV|TV.+Tizen|Android TV|GoogleTV|BRAVIA|Viera|\bAFT[A-Z0-9]+\b|CrKey|Roku|Hisense|VIDAA|PhilipsTV|TV Safari~i',substr($_SERVER['HTTP_USER_AGENT']??'',0,768))===1;
}
function archiveBuilds(){
 static $data=null;
 if($data===null){
  $data=json_decode(file_get_contents(__DIR__.'/../vlPlayer/skins/bili/builds.json'),true);
  $data['biliMiku']=['group'=>'miku','label'=>'MikuFans 2009 · PAD1','file'=>'PAD1.swf (reconstruction)','icons'=>$data['bili20100601']['icons']];
 }
 return $data;
}
function archiveChoice($s){return is_string($s)&&substr($s,0,4)==='bili'&&isset(archiveBuilds()[$s])?$s:'';}
function flashBuild($s){return $s==='biliMiku'?'':archiveChoice($s);}
function archiveOptions($chosen){
 echo '<optgroup label="Bilibili · 2010–2019">';
 foreach(archiveBuilds() as $id=>$b)if(flashBuild($id))echo '<option value="'.$id.'"'.($id===$chosen?' selected':'').'>'.e($b['label']).'</option>';
 echo '</optgroup>';
}
function runtimeName(){
 if(arg('player')==='html'||arg('compat')==='1')return 'HTML5';
 $value=$_COOKIE['blflash']??'0';
 return $value==='10'?'Flash 10':($value==='1'?'Flash 8':'HTML5');
}
function archiveDm(){
 $mode=$_COOKIE['blArchiveDm']??'';
 return in_array($mode,['off','fixed','list','scroll'],true)?$mode:(lab('danmu')==='off'?'scroll':lab('danmu'));
}
