<?php
define('BL',1);
require __DIR__.'/app/security.php';
require __DIR__.'/app/base.php';
require __DIR__.'/app/account.php';
require __DIR__.'/app/pair.php';
checkMethod(['GET','POST']);
function backTo($dest){
 if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
 header('Location: index.php?view='.$dest, true,303);exit;
}
$config=appSettings();
if(!$config['ready'])backTo('login&status=disabled');
if($_SERVER['REQUEST_METHOD']==='GET'&&arg('connected')==='1'){
 requireLookup();header('Content-Type: text/plain');
 echo isset($_COOKIE['__Host-BiliLite'])&&startAccount()&&isset($_SESSION['identity'])?'1':'0';exit;
}
if($_SERVER['REQUEST_METHOD']==='POST'){
 sameSiteAction();
 $origin=$_SERVER['HTTP_ORIGIN']??'';
 $expected='https://'.strtolower(parse_url($config['callback'],PHP_URL_HOST));
 if($origin!==''&&strtolower($origin)!==$expected)rejectRequest(403);
 if((int)($_SERVER['CONTENT_LENGTH']??0)>2048)rejectRequest(413);
 if(strtolower(trim(explode(';',$_SERVER['CONTENT_TYPE']??'')[0]))!=='application/x-www-form-urlencoded')rejectRequest(415);
 $body=file_get_contents('php://input',false,null,0,2049);
 if(!is_string($body)||strlen($body)>2048||!validParameters($body)||count($_POST)!==((($_POST['action']??'')==='redeem')?3:2)||$_GET)rejectRequest();
 if(!isset($_COOKIE['__Host-BiliLite'])||!startAccount())rejectRequest(403);
 if(!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['formKey'],$_POST['csrf']))rejectRequest(403,'Reopen Sign In to start a new request.');
 $op=$_POST['action']??'';
 if($op==='issue'){
  if(!isset($_SESSION['identity']))backTo('login&status=expired');
  $code=issueCode($_SESSION['identity']);
  if(!$code)backTo('login&status=failed');
  header('Content-Type: text/html; charset=utf-8');
  ?><!doctype html><html><head><meta name="viewport" content="width=device-width, initial-scale=1"><title>BiliLite pairing code</title></head>
  <body style="font:18px Arial;text-align:center;margin:10% auto;max-width:440px"><h2>BiliLite</h2><p>Enter this code only on your own BiliLite sign-in screen.</p><strong style="font:24px monospace"><?=implode('-',str_split($code,4))?></strong><p>Expires in 3 minutes. Never share this code.</p><a href="index.php?view=login">Back to account</a></body></html><?php exit;
 }
 if($op==='redeem'){
  if(!is_string($_POST['pair']??null))rejectRequest();
  $profile=redeemCode($_POST['pair']);
  if(!$profile||!session_regenerate_id(true))backTo('login&status=invalid');
  $_SESSION=['identity'=>$profile,'formKey'=>bin2hex(random_bytes(32))];backTo('library');
 }
 if($op==='logout'){
  if(isset($_SESSION['lastTransfer'])&&pairingFolder())@unlink(pairingFolder().'/'.$_SESSION['lastTransfer']);
  $_SESSION=[];session_destroy();
  setcookie('__Host-BiliLite','',['expires'=>1,'secure'=>true,'httponly'=>true,'path'=>'/','samesite'=>'Lax']);
  backTo('login&status=out');
 }
 if(!in_array($op,['mobile','desktop','phone'],true))rejectRequest();
 $state=bin2hex(random_bytes(32));
 $_SESSION['pending']=['phone'=>$op==='phone','hash'=>hash('sha256',$state),'until'=>time()+600];
 session_write_close();
 header('Location: '.oauthAddress($config,$state,$op!=='desktop'),true,303);exit;
}
if(!isset($_COOKIE['__Host-BiliLite'])||!startAccount())backTo('login&status=expired');
$pending=$_SESSION['pending']??null;
if(!$pending||$pending['until']<time()||!hash_equals($pending['hash'],hash('sha256',arg('state'))))backTo('login&status=expired');
unset($_SESSION['pending']);
if(!arg('code')||arg('error')!=='')backTo('login&status=cancel');
try{$profile=authorizeProfile($config,arg('code'));}catch(Throwable $ignored){$profile=null;}
if(!$profile||!session_regenerate_id(true))backTo('login&status=failed');
$_SESSION=['identity'=>$profile,'formKey'=>bin2hex(random_bytes(32))];
backTo(!empty($pending['phone'])?'login&phone=1':'library');
