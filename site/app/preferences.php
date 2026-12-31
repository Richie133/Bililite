<?php
defined('BL') or exit;
require_once __DIR__.'/players.php';
$cookieOptions=['path'=>'/','secure'=>secureRequest(),'httponly'=>true,'samesite'=>'Lax'];
$prefKey=$_COOKIE['blprefs']??'';
if(!is_string($prefKey)||!preg_match('/^[a-f0-9]{48}$/D',$prefKey))$prefKey='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 sameSiteAction();
 if($_GET||strtolower(trim(explode(';',$_SERVER['CONTENT_TYPE']??'')[0]))!=='application/x-www-form-urlencoded')rejectRequest();
 $body=file_get_contents('php://input',false,null,0,4097);
 if(!$body||strlen($body)>4096||!validParameters($body))rejectRequest();
 if(!$prefKey||!is_string($_POST['key']??null)||!hash_equals($prefKey,$_POST['key']))rejectRequest(403,'Please allow cookies and reopen TestLii.');
 $pref=$_POST['pref']??'';$val=$_POST['value']??'';
 if($pref==='players'){
  if(!in_array(count($_POST),[4,7],true)||strlen($body)>512)rejectRequest();
  $settings=['blHtmlYear'=>$_POST['htmlYear']??'','blFlashYear'=>$_POST['flashYear']??''];
  foreach($settings as $name=>$value)if(!in_array($value,['auto','classic','biliMiku','2009','2010','nicoMarch','nicoJune','nicoZero'],true)&&!($name==='blHtmlYear'&&archiveChoice($value)))rejectRequest();
  if(count($_POST)===7){
   if(!flashBuild($_POST['tenYear']??'')||!in_array($_POST['runtime']??'',['0','1','10'],true)||!in_array($_POST['archiveDm']??'',['scroll','fixed','off','list'],true))rejectRequest();
   $settings+=['blTenYear'=>$_POST['tenYear'],'blflash'=>$_POST['runtime'],'blArchiveDm'=>$_POST['archiveDm']];
  }
  foreach($settings as $name=>$value)setcookie($name,$value,$cookieOptions+['expires'=>time()+86400*90]);
  header('Location: index.php?view=testlii&saved=players#players',true,303);exit;
 }
 if($pref==='labs'){
  require_once __DIR__.'/labs.php';
  $fields=$_POST;unset($fields['pref'],$fields['key']);
  $reset=($fields['reset']??'')==='1';unset($fields['reset']);
  $values=readLabs($fields,true);
  $raw=json_encode(array_diff_assoc($values,readLabs([])),JSON_UNESCAPED_UNICODE);
  if(strlen(urlencode($raw))>3500)rejectRequest();
  setcookie('blLabs',$reset?'':$raw,$cookieOptions+['expires'=>$reset?1:time()+86400*90]);
  header('Location: index.php?view=testlii&saved=1#labs',true,303);exit;
 }
 if(count($_POST)!==3||strlen($body)>512||!in_array($pref,['blflash','blcompact','blbitview','blxl'],true)||!in_array($val,$pref==='blbitview'?['0','1','2','miku','bili10']:['0','1'],true))rejectRequest();
 setcookie($pref,$val,$cookieOptions+['expires'=>time()+86400*90]);
 if($pref==='blbitview'&&$val!=='0'&&($_COOKIE['blxl']??(smartTV()?'1':'0'))==='1')setcookie('blxl','0',$cookieOptions+['expires'=>time()+86400*90]);
 if($pref==='blxl'&&$val==='1'){header('Location: xl.php',true,303);exit;}
 header('Location: index.php?view=testlii&saved=1',true,303);exit;
}
if(!$prefKey){
 $prefKey=bin2hex(random_bytes(24));
 setcookie('blprefs',$prefKey,$cookieOptions);
}
function experiment($key,$on,$yes,$no,$value='1'){
 global $prefKey;
 echo '<form method="post" action="testlii.php"><input type="hidden" name="key" value="'.e($prefKey).'"><input type="hidden" name="pref" value="'.$key.'"><input type="hidden" name="value" value="'.($on?'0':$value).'"><button type="submit" class="expToggle">'.e($on?$no:$yes).'</button></form>';
}
