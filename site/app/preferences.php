<?php
defined('BL') or exit;
$cookieOptions=['path'=>'/','secure'=>secureRequest(),'httponly'=>true,'samesite'=>'Lax'];
$prefKey=$_COOKIE['blprefs']??'';
if(!is_string($prefKey)||!preg_match('/^[a-f0-9]{48}$/D',$prefKey))$prefKey='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 sameSiteAction();
 if($_GET||strtolower(trim(explode(';',$_SERVER['CONTENT_TYPE']??'')[0]))!=='application/x-www-form-urlencoded')rejectRequest();
 $body=file_get_contents('php://input',false,null,0,513);
 if(!$body||strlen($body)>512||!validParameters($body)||count($_POST)!==3)rejectRequest();
 if(!$prefKey||!is_string($_POST['key']??null)||!hash_equals($prefKey,$_POST['key']))rejectRequest(403,'Please allow cookies and reopen TestLii.');
 $pref=$_POST['pref']??'';$val=$_POST['value']??'';
 if(!in_array($pref,['blflash','blcompact','blbitview','blxl'],true)||!in_array($val,['0','1'],true))rejectRequest();
 setcookie($pref,$val,$cookieOptions+['expires'=>time()+86400*90]);
 if($pref==='blxl'&&$val==='1'){header('Location: xl.php',true,303);exit;}
 header('Location: index.php?view=testlii&saved=1',true,303);exit;
}
if(!$prefKey){
 $prefKey=bin2hex(random_bytes(24));
 setcookie('blprefs',$prefKey,$cookieOptions);
}
function experiment($key,$on,$yes,$no){
 global $prefKey;
 echo '<form method="post" action="testlii.php"><input type="hidden" name="key" value="'.e($prefKey).'"><input type="hidden" name="pref" value="'.$key.'"><input type="hidden" name="value" value="'.($on?'0':'1').'"><button type="submit" class="expToggle">'.e($on?$no:$yes).'</button></form>';
}
