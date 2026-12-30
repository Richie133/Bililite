<?php
defined('BL') or exit;
// No credentials ship with this application. A non-public file or host
// environment variables can supply these settings. Never infer the callback
// from a request's Host or forwarded headers.
function appSettings(){
 static $settings;
 if(isset($settings))return $settings;
 $dir=dirname(__DIR__);
 $file=dirname($dir).'/bililite-settings.php';
 if(!@is_file($file))$file=__DIR__.'/private.php';
 $v=is_file($file)?require $file:[];
 $id=trim((string)(getenv('BILI_CLIENT_ID')?:($v['client_id']??'')));
 $secret=trim((string)(getenv('BILI_CLIENT_SECRET')?:($v['secret']??'')));
 $callback=trim((string)(getenv('BILI_REDIRECT_URI')?:($v['callback']??'')));
 $ok=preg_match('/^[A-Za-z0-9_-]{4,128}$/D',$id)&&strlen($secret)>=12&&strlen($secret)<=512&&
     preg_match('~^https://[a-z0-9][a-z0-9.-]+\.[a-z]{2,63}/(?:[a-z0-9_-]+/)*auth\.php$~iD',$callback)&&
     strtolower((string)parse_url($callback,PHP_URL_HOST))===strtolower((string)($_SERVER['HTTP_HOST']??''))&&
     dirname((string)parse_url($callback,PHP_URL_PATH))===dirname((string)($_SERVER['SCRIPT_NAME']??''))&&
     function_exists('curl_init')&&secureRequest();
 return $settings=['id'=>$id,'secret'=>$secret,'callback'=>$callback,'ready'=>(bool)$ok];
}
function readAccount(){
 global $identity,$formKey,$canConnect;
 $identity=null;$formKey='';$canConnect=false;
 if(arg('view')!=='login'&&!isset($_COOKIE['__Host-BiliLite']))return;
 if(!appSettings()['ready']||!startAccount())return;
 $canConnect=true;$identity=$_SESSION['identity']??null;$formKey=$_SESSION['formKey'];
 session_write_close();
}
function oauthAddress($config,$state,$mobile){
 $query=['client_id'=>$config['id'],'gourl'=>$config['callback'],'state'=>$state];
 if($mobile)$query+=['navhide'=>'1','callback'=>'skip'];
 return 'https://account.bilibili.com/'.($mobile?'h5/account-h5':'pc/account-pc').'/auth/oauth?'.http_build_query($query,'','&',PHP_QUERY_RFC3986);
}
function providerRequest($url,$headers,$post=false){
 $ch=curl_init($url);$body='';
 curl_setopt_array($ch,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,
 CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>9,CURLOPT_HTTPHEADER=>$headers,
 CURLOPT_WRITEFUNCTION=>function($ch,$s)use(&$body){if(strlen($s)+strlen($body)>65536)return 0;$body.=$s;return strlen($s);}]);
 if($post)curl_setopt($ch,CURLOPT_POSTFIELDS,'');
 $ok=curl_exec($ch)&&curl_getinfo($ch,CURLINFO_RESPONSE_CODE)===200;
 $result=$ok?json_decode($body,true,15):null;
 return ($result['code']??-1)===0&&is_array($result['data']??null)?$result['data']:null;
}
function authorizeProfile($cfg,$code){
 $params=http_build_query(['client_id'=>$cfg['id'],'client_secret'=>$cfg['secret'],'grant_type'=>'authorization_code','code'=>$code],'','&',PHP_QUERY_RFC3986);
 // The provider specifies a POST with URL parameters. Never log this URL.
 $token=providerRequest('https://api.bilibili.com/x/account-oauth2/v1/token?'.$params,
 ['Content-Type: application/x-www-form-urlencoded','Accept: application/json'],true);
 $access=$token['access_token']??null;
 if(!is_string($access)||!preg_match('/^[\x21-\x7e]{8,2048}$/D',$access))return null;
 $signed=['x-bili-accesskeyid:'.$cfg['id'],'x-bili-content-md5:'.md5(''),
 'x-bili-signature-method:HMAC-SHA256','x-bili-signature-nonce:'.bin2hex(random_bytes(16)),
 'x-bili-signature-version:2.0','x-bili-timestamp:'.time()];
 $headers=array_merge($signed,['Accept: application/json','Content-Type: application/json','Access-Token: '.$access,
 'Authorization: '.hash_hmac('sha256',implode("\n",$signed),$cfg['secret'])]);
 $user=providerRequest('https://member.bilibili.com/arcopen/fn/user/account/info',$headers);
 if(!is_string($user['openid']??null)||$user['openid']===''||!is_string($user['name']??null))return null;
 $life=(int)($token['expires_in']??1800);
 if($life>1000000000)$life-=time();
 if($life<1)return null;
 return ['account'=>hash('sha256',$user['openid']),'name'=>$user['name'],'face'=>thumb($user['face']??'',true),'until'=>time()+min(1800,$life)];
}
function authForm($action,$text){
 global $formKey;
 $attr=$action==='desktop'?' id="desktopAuth" target="_blank" rel="noopener"':'';
 if($action==='mobile'&&arg('phone')==='1')$action='phone';
 echo '<form'.$attr.' action="auth.php" method="post" class="authform"><input type="hidden" name="csrf" value="'.e($formKey).'"><button class="search_button" name="action" value="'.e($action).'">'.e($text).'</button></form>';
}
