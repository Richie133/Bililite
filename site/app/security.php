<?php
defined('BL') or exit;
ini_set('display_errors','0');
ini_set('zend.exception_ignore_args','1');
header('X-Content-Type-Options: nosniff');
// Only the account-free player has a policy which permits embedding.
$playerOnly=defined('BL_EMBED') && BL_EMBED===true;
$flashOnly=defined('BL_FLASH')&&BL_FLASH===true;
if($flashOnly){
 header('X-Frame-Options: SAMEORIGIN');
 header('Cross-Origin-Resource-Policy: same-origin');
}elseif(!$playerOnly){
 header('X-Frame-Options: DENY');
 header('Cross-Origin-Resource-Policy: same-origin');
 header('Cross-Origin-Opener-Policy: same-origin');
}
header('X-Permitted-Cross-Domain-Policies: none');
$ancestors=$playerOnly?'https: http:':"'none'";
$forms=$playerOnly?"'none'":"'self' https://account.bilibili.com";
header('Referrer-Policy: no-referrer');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
$nested=$playerOnly?'':"'self' ";
header("Content-Security-Policy: default-src 'none'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://*.hdslb.com; media-src 'self' https://*.bilivideo.com https://*.bilivideo.cn https://upos-hz-mirrorakam.akamaized.net; frame-src {$nested}https://player.bilibili.com; connect-src 'self'; object-src 'none'; base-uri 'none'; frame-ancestors $ancestors; form-action $forms");
if($flashOnly)header("Content-Security-Policy: default-src 'none'; object-src 'self'; style-src 'self'; frame-ancestors 'self'; base-uri 'none'; form-action 'none'");
header('Cache-Control: private, no-store');
function secureRequest(){
 return in_array(strtolower((string)($_SERVER['HTTPS']??'')),['1','on','https'],true)||($_SERVER['SERVER_PORT']??'')==='443';
}
function rejectRequest($code=400,$msg='Invalid request.'){
 http_response_code($code);header('Content-Type: text/plain; charset=UTF-8');echo $msg;exit;
}
function checkMethod($allowed){
 if(!in_array($_SERVER['REQUEST_METHOD']??'GET',$allowed,true)){
  header('Allow: '.implode(', ',$allowed));rejectRequest(405,'Method not allowed.');
 }
}
if(strlen($_SERVER['QUERY_STRING']??'')>4096)rejectRequest(414,'Please use a shorter URL.');
// Reject ambiguous names before PHP's last-value and dot/space normalization
// can give the URL different semantics from the browser or the OAuth provider.
function validParameters($raw){
 $seen=[];
 foreach(explode('&',$raw) as $pair){
  if($pair==='')continue;
  $key=urldecode(explode('=',$pair,2)[0]);
  if(!preg_match('/^[A-Za-z0-9_-]{1,64}$/D',$key)||isset($seen[$key]))return false;
  $seen[$key]=true;
 }
 return true;
}
if(!validParameters($_SERVER['QUERY_STRING']??''))rejectRequest();
foreach($_GET as $key=>$value){
 if(!is_string($value)||strlen($value)>1200||!preg_match('//u',$value)||preg_match('/[\x00-\x1f\x7f]/',$value))rejectRequest();
}
function sameSiteAction(){
 $s=$_SERVER['HTTP_SEC_FETCH_SITE']??'';
 if($s!==''&&!in_array($s,['same-origin','none'],true))rejectRequest(403,'Open this action from BiliLite.');
}
function requireLookup(){
 sameSiteAction();
 // Same-origin JS supplies the header even on browsers without Fetch Metadata.
 if(($_SERVER['HTTP_X_REQUESTED_WITH']??'')!=='XMLHttpRequest')rejectRequest(403,'Open this video in BiliLite.');
}
function startAccount(){
 if(!secureRequest()||!function_exists('session_start'))return false;
 if(session_status()!==PHP_SESSION_NONE)return false;
 ini_set('session.use_strict_mode','1');
 ini_set('session.use_cookies','1');
 ini_set('session.use_only_cookies','1');
 ini_set('session.use_trans_sid','0');
 session_name('__Host-BiliLite');
 session_set_cookie_params(['lifetime'=>0,'path'=>'/','domain'=>'','secure'=>true,'httponly'=>true,'samesite'=>'Lax']);
 session_cache_limiter('');
 if(session_name()!=='__Host-BiliLite'||!ini_get('session.use_strict_mode')||
    !ini_get('session.use_only_cookies')||ini_get('session.use_trans_sid'))return false;
 $cookie=session_get_cookie_params();
 if(!$cookie['secure']||!$cookie['httponly']||$cookie['path']!=='/'||$cookie['domain']!==''||$cookie['samesite']!=='Lax')return false;
 if(!session_start())return false;
 if(($_SESSION['identity']['until']??0)<time())unset($_SESSION['identity']);
 if(empty($_SESSION['formKey']))$_SESSION['formKey']=bin2hex(random_bytes(32));
 return true;
}
function publicImage($url){
 return is_string($url)&&preg_match('~^https://i[0-9]{1,2}\.hdslb\.com/bfs/(?:[a-zA-Z0-9_-]+/)+[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|webp|gif)(?:@(?:96w_96h|320w_180h)_1c\.jpg)?$~iD',$url);
}
function allowedStream($url){
 return is_string($url)&&strlen($url)<=8192&&
  preg_match('~^https://(?:(?:[a-zA-Z0-9-]+\.)+bilivideo\.(?:com|cn)|upos-hz-mirrorakam\.akamaized\.net)/[^\x00-\x20\x7f\\\\#]+$~D',$url);
}
